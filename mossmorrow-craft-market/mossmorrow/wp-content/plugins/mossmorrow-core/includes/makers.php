<?php
/**
 * Makers: a public "mossmorrow_maker" post type (archive at /makers/), maker
 * details on products, and the "Made with care" facts box on product pages.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_register_makers() {
	register_post_type(
		'mossmorrow_maker',
		array(
			'labels'       => array(
				'name'          => 'Makers',
				'singular_name' => 'Maker',
				'add_new_item'  => 'Add maker',
				'edit_item'     => 'Edit maker',
				'all_items'     => 'All makers',
				'menu_name'     => 'Makers',
			),
			'public'       => true,
			'has_archive'  => 'makers',
			'rewrite'      => array( 'slug' => 'makers', 'with_front' => false ),
			'menu_icon'    => 'dashicons-art',
			'menu_position'=> 56,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'mossmorrow_register_makers' );

/** Show makers in menu order on the archive. */
function mossmorrow_makers_archive_order( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'mossmorrow_maker' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$query->set( 'posts_per_page', 24 );
	}
}
add_action( 'pre_get_posts', 'mossmorrow_makers_archive_order' );

function mossmorrow_maker_meta( $maker_id ) {
	return array(
		'location'  => (string) get_post_meta( $maker_id, '_mm_location', true ),
		'craft'     => (string) get_post_meta( $maker_id, '_mm_craft', true ),
		'since'     => (string) get_post_meta( $maker_id, '_mm_since', true ),
		'signature' => (string) get_post_meta( $maker_id, '_mm_signature', true ),
	);
}

/* ---------- Maker details box (wp-admin) ---------- */

function mossmorrow_maker_metabox() {
	add_meta_box( 'mm-maker-details', 'Studio details', 'mossmorrow_maker_metabox_html', 'mossmorrow_maker', 'side' );
}
add_action( 'add_meta_boxes', 'mossmorrow_maker_metabox' );

function mossmorrow_maker_metabox_html( $post ) {
	$m = mossmorrow_maker_meta( $post->ID );
	wp_nonce_field( 'mm_maker_save', 'mm_maker_nonce' );
	echo '<p><label>Based in<br><input class="widefat" name="mm_location" value="' . esc_attr( $m['location'] ) . '" placeholder="Hollow Creek"></label></p>';
	echo '<p><label>Craft<br><select class="widefat" name="mm_craft">';
	foreach ( mossmorrow_crafts() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $m['craft'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></label></p>';
	echo '<p><label>Making since<br><input class="widefat" name="mm_since" value="' . esc_attr( $m['since'] ) . '" placeholder="2016"></label></p>';
	echo '<p><label>One-line signature<br><input class="widefat" name="mm_signature" value="' . esc_attr( $m['signature'] ) . '" placeholder="Wheel-thrown stoneware for slow mornings"></label></p>';
}

function mossmorrow_maker_save( $post_id ) {
	if ( ! isset( $_POST['mm_maker_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_maker_nonce'] ) ), 'mm_maker_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'location', 'craft', 'since', 'signature' ) as $k ) {
		update_post_meta( $post_id, '_mm_' . $k, mossmorrow_post( 'mm_' . $k ) );
	}
}
add_action( 'save_post_mossmorrow_maker', 'mossmorrow_maker_save' );

/* ---------- Product fields ---------- */

function mossmorrow_fields() {
	if ( ! function_exists( 'woocommerce_wp_text_input' ) ) {
		return;
	}
	$options = array( '' => '— No linked maker —' );
	foreach ( get_posts( array( 'post_type' => 'mossmorrow_maker', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $maker ) {
		$options[ $maker->ID ] = $maker->post_title;
	}
	echo '<div class="options_group">';
	woocommerce_wp_select( array( 'id' => '_mossmorrow_maker_id', 'label' => 'Maker profile', 'options' => $options, 'desc_tip' => true, 'description' => 'Links the product to a maker page and shows it in their shop.' ) );
	woocommerce_wp_text_input( array( 'id' => '_mossmorrow_maker', 'label' => 'Maker / studio', 'desc_tip' => true, 'description' => 'Shown when no maker profile is linked.' ) );
	woocommerce_wp_text_input( array( 'id' => '_mossmorrow_place', 'label' => 'Made in' ) );
	woocommerce_wp_text_input( array( 'id' => '_mossmorrow_material', 'label' => 'Primary material' ) );
	woocommerce_wp_text_input( array( 'id' => '_mossmorrow_care', 'label' => 'Care note', 'placeholder' => 'Hand wash, dry fully' ) );
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'mossmorrow_fields' );

function mossmorrow_save( $id ) {
	foreach ( array( '_mossmorrow_maker', '_mossmorrow_place', '_mossmorrow_material', '_mossmorrow_care' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the product nonce.
			update_post_meta( $id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ); // phpcs:ignore
		}
	}
	if ( isset( $_POST['_mossmorrow_maker_id'] ) ) { // phpcs:ignore
		update_post_meta( $id, '_mossmorrow_maker_id', absint( $_POST['_mossmorrow_maker_id'] ) ); // phpcs:ignore
	}
}
add_action( 'woocommerce_process_product_meta', 'mossmorrow_save' );

/**
 * The maker behind a product: linked profile first, then the free-text field.
 *
 * @return array{name:string,url:string,place:string,id:int}|null
 */
function mossmorrow_product_maker( $product_id ) {
	$maker_id = (int) get_post_meta( $product_id, '_mossmorrow_maker_id', true );
	if ( $maker_id && 'publish' === get_post_status( $maker_id ) ) {
		$meta = mossmorrow_maker_meta( $maker_id );
		return array(
			'id'    => $maker_id,
			'name'  => get_the_title( $maker_id ),
			'url'   => get_permalink( $maker_id ),
			'place' => $meta['location'],
		);
	}
	$name = (string) get_post_meta( $product_id, '_mossmorrow_maker', true );
	if ( ! $name ) {
		return null;
	}
	return array(
		'id'    => 0,
		'name'  => $name,
		'url'   => '',
		'place' => (string) get_post_meta( $product_id, '_mossmorrow_place', true ),
	);
}

/** "By Etta Clay" line under product titles in shop loops. */
function mossmorrow_loop_maker() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$maker = mossmorrow_product_maker( $product->get_id() );
	if ( $maker ) {
		echo '<span class="mm-loop-maker">By ' . esc_html( $maker['name'] ) . '</span>';
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'mossmorrow_loop_maker', 4 );

function mossmorrow_facts() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$id    = $product->get_id();
	$maker = mossmorrow_product_maker( $id );
	$facts = array_filter(
		array(
			'Made in'  => $maker && $maker['place'] ? $maker['place'] : get_post_meta( $id, '_mossmorrow_place', true ),
			'Material' => get_post_meta( $id, '_mossmorrow_material', true ),
			'Care'     => get_post_meta( $id, '_mossmorrow_care', true ),
		)
	);
	if ( ! $maker && ! $facts ) {
		return;
	}
	echo '<section class="mossmorrow-facts"><h2>Made with care</h2>';
	if ( $maker ) {
		$name = $maker['url'] ? '<a href="' . esc_url( $maker['url'] ) . '">' . esc_html( $maker['name'] ) . '</a>' : esc_html( $maker['name'] );
		$thumb = $maker['id'] ? get_the_post_thumbnail( $maker['id'], 'thumbnail', array( 'class' => 'mm-maker-avatar', 'alt' => '' ) ) : '';
		echo '<div class="mm-maker-line">' . $thumb . '<div><small>Made by</small><strong>' . $name . '</strong>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		if ( $maker['url'] ) {
			echo '<a class="mm-maker-more" href="' . esc_url( $maker['url'] ) . '">Meet the maker →</a>';
		}
		echo '</div></div>';
	}
	if ( $facts ) {
		echo '<ul>';
		foreach ( $facts as $label => $value ) {
			echo '<li><strong>' . esc_html( $label ) . ':</strong> ' . esc_html( $value ) . '</li>';
		}
		echo '</ul>';
	}
	echo '</section>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'mossmorrow_facts' );

/** Published products linked to a maker profile. */
function mossmorrow_maker_products( $maker_id, $limit = 8 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	return wc_get_products(
		array(
			'status'     => 'publish',
			'limit'      => $limit,
			'meta_key'   => '_mossmorrow_maker_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => (int) $maker_id, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/** [mossmorrow_makers limit="6"] — maker cards. */
function mossmorrow_makers_shortcode( $atts ) {
	$atts   = shortcode_atts( array( 'limit' => 6 ), $atts, 'mossmorrow_makers' );
	$makers = get_posts( array( 'post_type' => 'mossmorrow_maker', 'numberposts' => (int) $atts['limit'], 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	if ( ! $makers ) {
		return '';
	}
	$crafts = mossmorrow_crafts();
	$html   = '<div class="mm-maker-grid">';
	foreach ( $makers as $maker ) {
		$m     = mossmorrow_maker_meta( $maker->ID );
		$html .= '<a class="mm-maker-card" href="' . esc_url( get_permalink( $maker ) ) . '">';
		$html .= '<span class="mm-maker-card__img">' . get_the_post_thumbnail( $maker, 'medium_large', array( 'alt' => '' ) ) . '</span>';
		$html .= '<span class="mm-maker-card__body"><small>' . esc_html( isset( $crafts[ $m['craft'] ] ) ? $crafts[ $m['craft'] ] : '' ) . ( $m['location'] ? ' · ' . esc_html( $m['location'] ) : '' ) . '</small>';
		$html .= '<strong>' . esc_html( $maker->post_title ) . '</strong><span>' . esc_html( $m['signature'] ) . '</span></span></a>';
	}
	return $html . '</div>';
}
add_shortcode( 'mossmorrow_makers', 'mossmorrow_makers_shortcode' );
