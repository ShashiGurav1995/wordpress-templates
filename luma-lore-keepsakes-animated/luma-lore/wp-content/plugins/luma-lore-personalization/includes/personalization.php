<?php
/**
 * Made-to-order personalization: product fields, the product-page input with a live
 * preview, cart validation, cart/order meta.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function luma_lore_product_fields() {
	woocommerce_wp_checkbox( array( 'id' => '_luma_personalized', 'label' => __( 'Accept personalization', 'luma-lore-personalization' ), 'description' => __( 'Require a personalization message before this product can be added to cart.', 'luma-lore-personalization' ) ) );
	woocommerce_wp_text_input( array( 'id' => '_luma_personal_label', 'label' => __( 'Personalization input label', 'luma-lore-personalization' ), 'description' => __( 'Example: Engraving text or Name and date.', 'luma-lore-personalization' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_luma_personal_limit', 'label' => __( 'Character limit', 'luma-lore-personalization' ), 'type' => 'number', 'custom_attributes' => array( 'min' => 1, 'step' => 1 ), 'description' => __( 'Example: 22', 'luma-lore-personalization' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_luma_badge', 'label' => __( 'Product badge', 'luma-lore-personalization' ), 'description' => __( 'Example: Best seller or Made to order.', 'luma-lore-personalization' ), 'desc_tip' => true ) );
	woocommerce_wp_text_input( array( 'id' => '_luma_detail', 'label' => __( 'Product detail', 'luma-lore-personalization' ), 'description' => __( 'Example: Gold vermeil · custom engraving.', 'luma-lore-personalization' ), 'desc_tip' => true ) );
}
add_action( 'woocommerce_product_options_general_product_data', 'luma_lore_product_fields' );

function luma_lore_save_fields( $post_id ) {
	update_post_meta( $post_id, '_luma_personalized', isset( $_POST['_luma_personalized'] ) ? 'yes' : 'no' );
	foreach ( array( '_luma_personal_label', '_luma_personal_limit', '_luma_badge', '_luma_detail' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
	}
}
add_action( 'woocommerce_process_product_meta', 'luma_lore_save_fields' );

function luma_lore_is_personalized( $product ) {
	return $product && 'yes' === get_post_meta( $product->get_id(), '_luma_personalized', true );
}

/** Product page input, character counter and a live engraving-style preview. */
function luma_lore_personalization_field() {
	global $product;
	if ( ! luma_lore_is_personalized( $product ) ) return;
	$label = get_post_meta( $product->get_id(), '_luma_personal_label', true ) ?: __( 'Your personalization', 'luma-lore-personalization' );
	$limit = absint( get_post_meta( $product->get_id(), '_luma_personal_limit', true ) );
	$value = isset( $_POST['luma_personalization'] ) ? sanitize_text_field( wp_unslash( $_POST['luma_personalization'] ) ) : '';
	?>
	<div class="luma-personalization" data-limit="<?php echo esc_attr( $limit ); ?>">
		<label for="luma_personalization"><?php echo esc_html( $label ); ?> <abbr class="required" title="<?php esc_attr_e( 'required', 'luma-lore-personalization' ); ?>">*</abbr></label>
		<input id="luma_personalization" name="luma_personalization" type="text" required autocomplete="off" value="<?php echo esc_attr( $value ); ?>" <?php if ( $limit ) echo 'maxlength="' . esc_attr( $limit ) . '"'; ?> aria-describedby="luma_personalization_help">
		<div class="luma-personalization__row">
			<small id="luma_personalization_help"><?php echo $limit ? esc_html( sprintf( __( 'Up to %d characters. Please check spelling; personalized pieces are made to order.', 'luma-lore-personalization' ), $limit ) ) : esc_html__( 'Please check spelling; personalized pieces are made to order.', 'luma-lore-personalization' ); ?></small>
			<?php if ( $limit ) : ?><span class="luma-count" aria-live="polite"><span class="luma-count__n">0</span>/<?php echo esc_html( $limit ); ?></span><?php endif; ?>
		</div>
		<div class="luma-preview" aria-hidden="true">
			<span class="luma-preview__label"><?php esc_html_e( 'Preview', 'luma-lore-personalization' ); ?></span>
			<span class="luma-preview__text" data-empty="<?php esc_attr_e( 'Their story here', 'luma-lore-personalization' ); ?>"><?php echo $value ? esc_html( $value ) : esc_html__( 'Their story here', 'luma-lore-personalization' ); ?></span>
		</div>
		<p class="luma-proof-note"><?php esc_html_e( 'We email a proof before anything is made — nothing is engraved until you approve it.', 'luma-lore-personalization' ); ?></p>
	</div>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'luma_lore_personalization_field' );

function luma_lore_validate_personalization( $passed, $product_id ) {
	if ( 'yes' !== get_post_meta( $product_id, '_luma_personalized', true ) ) return $passed;
	$value  = isset( $_POST['luma_personalization'] ) ? sanitize_text_field( wp_unslash( $_POST['luma_personalization'] ) ) : '';
	$limit  = absint( get_post_meta( $product_id, '_luma_personal_limit', true ) );
	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $value ) : strlen( $value );
	if ( '' === $value ) {
		wc_add_notice( __( 'Please enter the personalization for this made-to-order item.', 'luma-lore-personalization' ), 'error' );
		return false;
	}
	if ( $limit && $length > $limit ) {
		wc_add_notice( sprintf( __( 'Please keep personalization to %d characters or fewer.', 'luma-lore-personalization' ), $limit ), 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'luma_lore_validate_personalization', 10, 2 );

function luma_lore_cart_item_data( $data, $product_id ) {
	if ( isset( $_POST['luma_personalization'] ) && '' !== $_POST['luma_personalization'] ) {
		$data['luma_personalization'] = sanitize_text_field( wp_unslash( $_POST['luma_personalization'] ) );
		$data['luma_unique']          = wp_generate_uuid4();
	}
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'luma_lore_cart_item_data', 10, 2 );

function luma_lore_cart_item_display( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['luma_personalization'] ) ) $item_data[] = array( 'name' => __( 'Personalization', 'luma-lore-personalization' ), 'value' => $cart_item['luma_personalization'] );
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'luma_lore_cart_item_display', 10, 2 );

/** Visible meta for the customer + a hidden copy the proof workflow reads reliably. */
function luma_lore_order_item_meta( $item, $cart_item_key, $values, $order ) {
	if ( ! empty( $values['luma_personalization'] ) ) {
		$item->add_meta_data( __( 'Personalization', 'luma-lore-personalization' ), $values['luma_personalization'], true );
		$item->add_meta_data( '_luma_personalization', $values['luma_personalization'], true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'luma_lore_order_item_meta', 10, 4 );

/**
 * Personalized items need text before they can go in the cart, so loop / quick-add buttons
 * link to the product page ("Personalize") instead of a bare ?add-to-cart= that always fails validation.
 */
function luma_lore_loop_add_to_cart_url( $url, $product ) { return luma_lore_is_personalized( $product ) ? get_permalink( $product->get_id() ) : $url; }
add_filter( 'woocommerce_product_add_to_cart_url', 'luma_lore_loop_add_to_cart_url', 10, 2 );
function luma_lore_loop_add_to_cart_text( $text, $product ) { return luma_lore_is_personalized( $product ) ? __( 'Personalize', 'luma-lore-personalization' ) : $text; }
add_filter( 'woocommerce_product_add_to_cart_text', 'luma_lore_loop_add_to_cart_text', 10, 2 );
function luma_lore_loop_ajax_support( $supports, $feature, $product ) { return ( 'ajax_add_to_cart' === $feature && luma_lore_is_personalized( $product ) ) ? false : $supports; }
add_filter( 'woocommerce_product_supports', 'luma_lore_loop_ajax_support', 10, 3 );
