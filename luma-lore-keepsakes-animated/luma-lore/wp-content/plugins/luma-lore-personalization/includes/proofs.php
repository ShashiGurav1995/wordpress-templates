<?php
/**
 * Proof approvals for personalized order lines.
 *
 * queued   → order placed, studio is preparing the proof
 * sent     → proof emailed, waiting on the customer
 * changes  → customer asked for an edit (studio updates the text and re-sends)
 * approved → customer signed off, ready to make
 * made     → made and handed to shipping
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_proof_statuses() {
	return array(
		'queued'   => __( 'Preparing proof', 'luma-lore-personalization' ),
		'sent'     => __( 'Awaiting your approval', 'luma-lore-personalization' ),
		'changes'  => __( 'Changes requested', 'luma-lore-personalization' ),
		'approved' => __( 'Approved — being made', 'luma-lore-personalization' ),
		'made'     => __( 'Made & packed', 'luma-lore-personalization' ),
	);
}

function llp_proof_label( $s ) {
	$all = llp_proof_statuses();
	return isset( $all[ $s ] ) ? $all[ $s ] : $s;
}

/** Create a proof row for every personalized line on an order (idempotent). */
function llp_proofs_sync_order( $order ) {
	global $wpdb;
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order ) return 0;
	$made = 0;
	foreach ( $order->get_items() as $item_id => $item ) {
		$text = $item->get_meta( '_luma_personalization' );
		if ( ! $text ) $text = $item->get_meta( __( 'Personalization', 'luma-lore-personalization' ) );
		if ( ! $text ) continue;
		$now = llp_now();
		$made += (int) $wpdb->query( $wpdb->prepare(
			'INSERT IGNORE INTO ' . llp_table( 'proofs' ) . ' (created_at,updated_at,order_id,item_id,product_id,product_name,text,status,studio_note,customer_note,token) VALUES (%s,%s,%d,%d,%d,%s,%s,%s,%s,%s,%s)',
			$now, $now, $order->get_id(), $item_id, $item->get_product_id(), $item->get_name(), $text, 'queued', '', '', llp_token()
		) );
	}
	return $made;
}
add_action( 'woocommerce_checkout_order_processed', 'llp_proofs_sync_order', 20, 1 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'llp_proofs_sync_order', 20, 1 );

function llp_proofs_for_order( $order_id ) {
	global $wpdb;
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . llp_table( 'proofs' ) . ' WHERE order_id=%d ORDER BY id', $order_id ) );
}

function llp_proof_url( $proof ) {
	return add_query_arg( 't', $proof->token, llp_page_url( 'proof', '/proof/' ) );
}

/** Studio action: email the proof to the customer. */
function llp_proof_send( $proof_id, $studio_note = '', $new_text = null ) {
	global $wpdb;
	$table = llp_table( 'proofs' );
	$p     = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id=%d", $proof_id ) );
	if ( ! $p ) return false;
	$data = array( 'status' => 'sent', 'updated_at' => llp_now(), 'studio_note' => $studio_note );
	if ( null !== $new_text && '' !== $new_text ) $data['text'] = $new_text;
	$wpdb->update( $table, $data, array( 'id' => $p->id ) );
	$p = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id=%d", $proof_id ) );
	$order = wc_get_order( $p->order_id );
	if ( $order ) {
		$order->add_order_note( sprintf( 'Proof sent for "%s": %s', $p->product_name, $p->text ) );
		llp_mail( $order->get_billing_email(), sprintf( __( 'Your proof for order #%s is ready', 'luma-lore-personalization' ), $order->get_order_number() ), array(
			sprintf( 'Hi %s,', $order->get_billing_first_name() ),
			'',
			sprintf( 'Here is exactly how "%s" will read on your %s:', $p->text, $p->product_name ),
			'',
			'    ' . $p->text,
			'',
			$studio_note ? 'A note from the studio: ' . $studio_note : '',
			'Approve it or ask for a change here: ' . llp_proof_url( $p ),
			'Nothing is made until you approve.',
		) );
	}
	return true;
}

function llp_proof_set_status( $proof_id, $status ) {
	global $wpdb;
	if ( ! array_key_exists( $status, llp_proof_statuses() ) ) return false;
	return false !== $wpdb->update( llp_table( 'proofs' ), array( 'status' => $status, 'updated_at' => llp_now() ), array( 'id' => (int) $proof_id ) );
}

/* ------------------------------------------------ Customer side: /proof/?t=TOKEN */

function llp_get_proof_by_token( $token ) {
	global $wpdb;
	$token = preg_replace( '/[^A-Za-z0-9]/', '', (string) $token );
	if ( 32 !== strlen( $token ) ) return null;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . llp_table( 'proofs' ) . ' WHERE token=%s', $token ) );
}

function llp_handle_proof_response() {
	global $wpdb;
	if ( empty( $_POST['llp_proof_action'] ) ) return;
	$token = isset( $_POST['t'] ) ? sanitize_text_field( wp_unslash( $_POST['t'] ) ) : '';
	$p     = llp_get_proof_by_token( $token );
	if ( ! $p || ! isset( $_POST['_llp_proof'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_llp_proof'] ) ), 'llp_proof_' . $p->id ) ) {
		wp_safe_redirect( add_query_arg( array( 't' => $token, 'r' => 'expired' ), llp_page_url( 'proof', '/proof/' ) ) );
		exit;
	}
	$action = sanitize_key( $_POST['llp_proof_action'] );
	$note   = isset( $_POST['customer_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['customer_note'] ) ) : '';
	$r      = 'nochange';
	if ( 'sent' === $p->status && 'approve' === $action ) {
		$wpdb->update( llp_table( 'proofs' ), array( 'status' => 'approved', 'customer_note' => $note, 'updated_at' => llp_now() ), array( 'id' => $p->id ) );
		$r = 'approved';
	} elseif ( 'sent' === $p->status && 'changes' === $action && $note ) {
		$wpdb->update( llp_table( 'proofs' ), array( 'status' => 'changes', 'customer_note' => $note, 'updated_at' => llp_now() ), array( 'id' => $p->id ) );
		$r = 'changes';
	} elseif ( 'changes' === $action && ! $note ) {
		$r = 'need_note';
	}
	if ( in_array( $r, array( 'approved', 'changes' ), true ) ) {
		$order = wc_get_order( $p->order_id );
		if ( $order ) $order->add_order_note( sprintf( 'Customer %s the proof for "%s".%s', 'approved' === $r ? 'approved' : 'requested changes to', $p->product_name, $note ? ' Note: ' . $note : '' ) );
		llp_mail( llp_notify_email(), sprintf( 'Proof %s: order #%d, %s', 'approved' === $r ? 'approved' : 'needs changes', $p->order_id, $p->product_name ), array( 'Text: ' . $p->text, $note ? 'Customer note: ' . $note : '', admin_url( 'admin.php?page=llp-proofs' ) ) );
	}
	wp_safe_redirect( add_query_arg( array( 't' => $token, 'r' => $r ), llp_page_url( 'proof', '/proof/' ) ) );
	exit;
}
add_action( 'template_redirect', 'llp_handle_proof_response', 5 );

function llp_sc_proof() {
	$token = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : '';
	$p     = llp_get_proof_by_token( $token );
	if ( ! $p ) {
		return '<div class="llp-card"><p>' . esc_html__( 'We couldn’t find that proof. Please use the link in your proof email, or find your proofs under My account → Proofs.', 'luma-lore-personalization' ) . '</p><p><a class="button button--dark" href="' . esc_url( wc_get_account_endpoint_url( 'keepsake-proofs' ) ) . '">' . esc_html__( 'Go to my proofs', 'luma-lore-personalization' ) . '</a></p></div>';
	}
	$notes = array(
		'approved'  => __( 'Thank you! Your proof is approved and the studio is making your piece.', 'luma-lore-personalization' ),
		'changes'   => __( 'Got it — we’ll update the proof and send a fresh one shortly.', 'luma-lore-personalization' ),
		'need_note' => __( 'Please tell us what you’d like changed.', 'luma-lore-personalization' ),
		'expired'   => __( 'That form expired. Please try again.', 'luma-lore-personalization' ),
		'nochange'  => __( 'This proof has already been answered.', 'luma-lore-personalization' ),
	);
	$r = isset( $_GET['r'] ) ? sanitize_key( $_GET['r'] ) : '';
	ob_start(); ?>
	<div class="llp-card llp-proof">
		<?php if ( $r && isset( $notes[ $r ] ) ) : ?><div class="llp-status" data-state="<?php echo in_array( $r, array( 'need_note', 'expired' ), true ) ? 'error' : 'ok'; ?>" role="status"><?php echo esc_html( $notes[ $r ] ); ?></div><?php endif; ?>
		<span class="eyebrow"><?php printf( esc_html__( 'Order #%d', 'luma-lore-personalization' ), (int) $p->order_id ); ?> · <?php echo esc_html( $p->product_name ); ?></span>
		<div class="luma-preview luma-preview--large"><span class="luma-preview__label"><?php esc_html_e( 'Your proof', 'luma-lore-personalization' ); ?></span><span class="luma-preview__text"><?php echo esc_html( $p->text ); ?></span></div>
		<p class="llp-proof__status"><strong><?php esc_html_e( 'Status:', 'luma-lore-personalization' ); ?></strong> <span class="llp-pill llp-pill--<?php echo esc_attr( $p->status ); ?>"><?php echo esc_html( llp_proof_label( $p->status ) ); ?></span></p>
		<?php if ( $p->studio_note ) : ?><p><strong><?php esc_html_e( 'From the studio:', 'luma-lore-personalization' ); ?></strong> <?php echo esc_html( $p->studio_note ); ?></p><?php endif; ?>
		<?php if ( 'sent' === $p->status ) : ?>
			<form method="post" class="llp-form llp-proof__form">
				<?php wp_nonce_field( 'llp_proof_' . $p->id, '_llp_proof' ); ?>
				<input type="hidden" name="t" value="<?php echo esc_attr( $p->token ); ?>">
				<p class="llp-field"><label for="llp-proof-note"><?php esc_html_e( 'Anything to change? (needed if you request changes)', 'luma-lore-personalization' ); ?></label><textarea id="llp-proof-note" name="customer_note" rows="3" maxlength="1000"></textarea></p>
				<p class="llp-actions"><button class="button button--dark" name="llp_proof_action" value="approve"><?php esc_html_e( 'Approve — make it!', 'luma-lore-personalization' ); ?></button><button class="button button--line" name="llp_proof_action" value="changes"><?php esc_html_e( 'Request changes', 'luma-lore-personalization' ); ?></button></p>
			</form>
		<?php elseif ( 'queued' === $p->status ) : ?>
			<p><?php esc_html_e( 'Our studio is preparing your proof. You’ll get an email as soon as it’s ready to review.', 'luma-lore-personalization' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'luma_proof', 'llp_sc_proof' );

/** Proof progress on the customer's order view and the order emails' sibling: the thank-you page. */
function llp_order_proofs_table( $order_id ) {
	$rows = llp_proofs_for_order( $order_id );
	if ( ! $rows ) return;
	echo '<section class="llp-order-proofs"><h2>' . esc_html__( 'Personalization proofs', 'luma-lore-personalization' ) . '</h2><ul>';
	foreach ( $rows as $p ) {
		echo '<li><strong>' . esc_html( $p->product_name ) . '</strong> — “' . esc_html( $p->text ) . '” <span class="llp-pill llp-pill--' . esc_attr( $p->status ) . '">' . esc_html( llp_proof_label( $p->status ) ) . '</span>';
		if ( 'sent' === $p->status ) echo ' <a href="' . esc_url( llp_proof_url( $p ) ) . '">' . esc_html__( 'Review proof', 'luma-lore-personalization' ) . '</a>';
		echo '</li>';
	}
	echo '</ul><p class="llp-muted">' . esc_html__( 'We email you a proof for every personalized piece before it is made.', 'luma-lore-personalization' ) . '</p></section>';
}
add_action( 'woocommerce_view_order', 'llp_order_proofs_table', 5 );
add_action( 'woocommerce_thankyou', 'llp_order_proofs_table', 5 );

/** Admin order screen: proof status per item. */
function llp_admin_order_proofs( $order ) {
	$rows = llp_proofs_for_order( $order->get_id() );
	if ( ! $rows ) return;
	echo '<div class="form-field form-field-wide"><h3>' . esc_html__( 'Proofs', 'luma-lore-personalization' ) . '</h3><ul style="margin:0">';
	foreach ( $rows as $p ) echo '<li>' . esc_html( $p->product_name ) . ': <em>' . esc_html( $p->text ) . '</em> — <strong>' . esc_html( llp_proof_label( $p->status ) ) . '</strong></li>';
	echo '</ul><p><a href="' . esc_url( admin_url( 'admin.php?page=llp-proofs&order=' . $order->get_id() ) ) . '">' . esc_html__( 'Manage proofs →', 'luma-lore-personalization' ) . '</a></p></div>';
}
add_action( 'woocommerce_admin_order_data_after_order_details', 'llp_admin_order_proofs' );
