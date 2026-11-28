<?php
/**
 * My Account: "Swap sessions" (the customer's bookings) and "My pack" (pet profiles with product picks).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_register_endpoints() {
	add_rewrite_endpoint( 'swap-sessions', EP_ROOT | EP_PAGES );
	add_rewrite_endpoint( 'my-pack', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'mmc_register_endpoints' );

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	$vars['swap-sessions'] = 'swap-sessions';
	$vars['my-pack']       = 'my-pack';
	return $vars;
} );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$out = array();
	foreach ( $items as $k => $label ) {
		if ( 'customer-logout' === $k ) {
			$out['my-pack']       = __( 'My pack', 'moss-mutt-core' );
			$out['swap-sessions'] = __( 'Swap sessions', 'moss-mutt-core' );
		}
		$out[ $k ] = $label;
	}
	return $out;
} );

add_filter( 'woocommerce_endpoint_swap-sessions_title', function () { return __( 'Eco Swap Sessions', 'moss-mutt-core' ); } );
add_filter( 'woocommerce_endpoint_my-pack_title', function () { return __( 'My pack', 'moss-mutt-core' ); } );

add_action( 'woocommerce_account_swap-sessions_endpoint', function () {
	global $wpdb;
	$u    = wp_get_current_user();
	$t    = mmc_table( 'bookings' );
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d OR email = %s ORDER BY session_date DESC, session_time DESC LIMIT 50", $u->ID, $u->user_email ) );
	$page = get_page_by_path( 'eco-swap-session' );
	echo mmc_notice_html( 'booking' ); // phpcs:ignore
	if ( ! $rows ) {
		echo '<div class="mm-empty"><p>' . esc_html__( 'No sessions yet. A free 15-minute chat is the easiest way to find your first swap.', 'moss-mutt-core' ) . '</p>';
		if ( $page ) echo '<a class="btn btn--ink" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html__( 'Book a session →', 'moss-mutt-core' ) . '</a>';
		echo '</div>';
		return;
	}
	$formats  = mmc_booking_formats();
	$statuses = mmc_booking_statuses();
	echo '<table class="shop_table shop_table_responsive mm-account-table"><thead><tr><th>' . esc_html__( 'When', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Format', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Status', 'moss-mutt-core' ) . '</th><th></th></tr></thead><tbody>';
	$today = wp_date( 'Y-m-d' );
	foreach ( $rows as $b ) {
		echo '<tr><td data-title="' . esc_attr__( 'When', 'moss-mutt-core' ) . '"><strong>' . esc_html( mmc_format_slot( $b->session_date, $b->session_time ) ) . '</strong><br><small>' . esc_html( $b->ref ) . '</small></td>';
		echo '<td data-title="' . esc_attr__( 'Format', 'moss-mutt-core' ) . '">' . esc_html( $formats[ $b->format ] ?? $b->format ) . '</td>';
		echo '<td data-title="' . esc_attr__( 'Status', 'moss-mutt-core' ) . '"><span class="mm-status mm-status--' . esc_attr( $b->status ) . '">' . esc_html( $statuses[ $b->status ] ?? $b->status ) . '</span></td><td>';
		if ( 'confirmed' === $b->status && $b->session_date >= $today ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mmc_cancel_booking"><input type="hidden" name="ref" value="' . esc_attr( $b->ref ) . '"><input type="hidden" name="_mmnonce" value="' . esc_attr( wp_create_nonce( 'mmc_cancel_' . $b->ref ) ) . '"><button class="button" type="submit">' . esc_html__( 'Cancel', 'moss-mutt-core' ) . '</button></form>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	if ( $page ) echo '<p><a class="btn btn--outline" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html__( 'Book another session', 'moss-mutt-core' ) . '</a></p>';
} );

/* ---------- My pack ---------- */

function mmc_species() {
	return array( 'dog' => __( 'Dog', 'moss-mutt-core' ), 'cat' => __( 'Cat', 'moss-mutt-core' ), 'other' => __( 'Other', 'moss-mutt-core' ) );
}

function mmc_sizes() {
	return array( '' => __( '—', 'moss-mutt-core' ), 'small' => __( 'Small', 'moss-mutt-core' ), 'medium' => __( 'Medium', 'moss-mutt-core' ), 'large' => __( 'Large', 'moss-mutt-core' ) );
}

function mmc_user_pets( $user_id ) {
	global $wpdb;
	$t = mmc_table( 'pets' );
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d ORDER BY id", $user_id ) );
}

/** Days until the next birthday, or null. */
function mmc_days_to_birthday( $birthday ) {
	if ( ! $birthday ) return null;
	$tz    = wp_timezone();
	$today = new DateTimeImmutable( 'today', $tz );
	$next  = DateTimeImmutable::createFromFormat( 'Y-m-d', $today->format( 'Y' ) . substr( $birthday, 4 ), $tz );
	if ( ! $next ) return null;
	$next = $next->setTime( 0, 0 );
	if ( $next < $today ) $next = $next->modify( '+1 year' );
	return (int) $today->diff( $next )->days;
}

add_action( 'woocommerce_account_my-pack_endpoint', function () {
	$pets    = mmc_user_pets( get_current_user_id() );
	$species = mmc_species();
	$sizes   = mmc_sizes();
	echo mmc_notice_html( 'pack' ); // phpcs:ignore
	echo '<p>' . esc_html__( 'Add the pets you shop for and we’ll suggest the swaps that suit them.', 'moss-mutt-core' ) . '</p>';
	if ( $pets ) {
		echo '<div class="mm-pets">';
		foreach ( $pets as $p ) {
			$days = mmc_days_to_birthday( $p->birthday );
			echo '<article class="mm-pet mm-card"><header><span class="mm-pet-icon mm-pet-icon--' . esc_attr( $p->species ) . '" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $p->name, 0, 1 ) ) ) . '</span><div><h3>' . esc_html( $p->name ) . '</h3><small>' . esc_html( trim( ( $sizes[ $p->size ] ?? '' ) . ' ' . ( $species[ $p->species ] ?? '' ), ' —' ) ) . '</small></div>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mmc_pet_delete"><input type="hidden" name="pet" value="' . esc_attr( $p->id ) . '"><input type="hidden" name="_mmnonce" value="' . esc_attr( wp_create_nonce( 'mmc_pet_delete_' . $p->id ) ) . '"><button class="mm-link" type="submit" aria-label="' . esc_attr( sprintf( __( 'Remove %s', 'moss-mutt-core' ), $p->name ) ) . '">' . esc_html__( 'Remove', 'moss-mutt-core' ) . '</button></form></header>';
			if ( null !== $days && $days <= 30 ) {
				echo '<p class="moss-impact"><strong>' . esc_html__( 'Birthday coming up', 'moss-mutt-core' ) . '</strong>' . esc_html( 0 === $days ? sprintf( __( 'Happy birthday, %s!', 'moss-mutt-core' ), $p->name ) : sprintf( _n( '%1$s turns another year older in %2$d day.', '%1$s turns another year older in %2$d days.', $days, 'moss-mutt-core' ), $p->name, $days ) ) . '</p>';
			}
			$cat   = 'cat' === $p->species ? 'cats' : 'dogs';
			$picks = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'category' => array( $cat ), 'limit' => 3, 'status' => 'publish', 'orderby' => 'rand' ) ) : array();
			if ( $picks ) {
				echo '<p class="mm-small">' . esc_html( sprintf( __( 'Picks for %s', 'moss-mutt-core' ), $p->name ) ) . '</p><ul class="mm-picks">';
				foreach ( $picks as $prod ) echo '<li><a href="' . esc_url( $prod->get_permalink() ) . '">' . $prod->get_image( 'woocommerce_gallery_thumbnail' ) . '<span>' . esc_html( $prod->get_name() ) . '</span></a></li>'; // phpcs:ignore
				echo '</ul>';
			}
			echo '</article>';
		}
		echo '</div>';
	}
	?>
	<form class="mm-form mm-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<h3><?php esc_html_e( 'Add a pet', 'moss-mutt-core' ); ?></h3>
		<div class="mm-grid-2">
			<p><label for="mm-p-name"><?php esc_html_e( 'Name', 'moss-mutt-core' ); ?></label><input id="mm-p-name" name="name" required maxlength="80"></p>
			<p><label for="mm-p-species"><?php esc_html_e( 'Species', 'moss-mutt-core' ); ?></label><select id="mm-p-species" name="species"><?php foreach ( $species as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select></p>
			<p><label for="mm-p-size"><?php esc_html_e( 'Size', 'moss-mutt-core' ); ?></label><select id="mm-p-size" name="size"><?php foreach ( $sizes as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select></p>
			<p><label for="mm-p-bday"><?php esc_html_e( 'Birthday (optional)', 'moss-mutt-core' ); ?></label><input id="mm-p-bday" name="birthday" type="date" max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"></p>
		</div>
		<input type="hidden" name="action" value="mmc_pet_add">
		<input type="hidden" name="_mmnonce" value="<?php echo esc_attr( wp_create_nonce( 'mmc_pet_add' ) ); ?>">
		<button class="btn btn--ink" type="submit"><?php esc_html_e( 'Add to my pack', 'moss-mutt-core' ); ?></button>
	</form>
	<?php
} );

add_action( 'admin_post_mmc_pet_add', function () {
	global $wpdb;
	$uid = get_current_user_id();
	if ( ! $uid || ! wp_verify_nonce( mmc_post( '_mmnonce' ), 'mmc_pet_add' ) ) wp_die( esc_html__( 'Please sign in again.', 'moss-mutt-core' ) );
	$name = mmc_post( 'name' );
	if ( '' === $name ) mmc_respond( 'pack', 'invalid' );
	if ( count( mmc_user_pets( $uid ) ) >= 8 ) mmc_respond( 'pack', 'full' );
	$species = mmc_post( 'species', 'key' );
	$size    = mmc_post( 'size', 'key' );
	$bday    = mmc_post( 'birthday' );
	$wpdb->insert( mmc_table( 'pets' ), array(
		'user_id'    => $uid,
		'name'       => mb_substr( $name, 0, 80 ),
		'species'    => isset( mmc_species()[ $species ] ) ? $species : 'dog',
		'size'       => isset( mmc_sizes()[ $size ] ) ? $size : '',
		'birthday'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $bday ) && $bday <= wp_date( 'Y-m-d' ) ? $bday : null,
		'created_at' => current_time( 'mysql', true ),
	) );
	mmc_respond( 'pack', 'added' );
} );

add_action( 'admin_post_mmc_pet_delete', function () {
	global $wpdb;
	$id = absint( mmc_post( 'pet' ) );
	if ( ! get_current_user_id() || ! wp_verify_nonce( mmc_post( '_mmnonce' ), 'mmc_pet_delete_' . $id ) ) wp_die( esc_html__( 'Please sign in again.', 'moss-mutt-core' ) );
	$wpdb->delete( mmc_table( 'pets' ), array( 'id' => $id, 'user_id' => get_current_user_id() ) );
	mmc_respond( 'pack', 'removed' );
} );
