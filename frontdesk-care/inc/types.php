<?php
/** Content types: providers, classes, reviews; services and cities as crawlable taxonomies. */
defined( 'ABSPATH' ) || exit;

function fdc_labels( $n ) {
	$one  = ucfirst( $n['one'] );
	$many = ucfirst( $n['many'] );
	return array(
		'name'          => $many,
		'singular_name' => $one,
		/* translators: %s: item name */
		'add_new_item'  => sprintf( __( 'Add %s', 'frontdesk-care' ), $n['one'] ),
		/* translators: %s: item name */
		'edit_item'     => sprintf( __( 'Edit %s', 'frontdesk-care' ), $n['one'] ),
		'all_items'     => $many,
		'search_items'  => __( 'Search', 'frontdesk-care' ),
		'not_found'     => __( 'Nothing here yet.', 'frontdesk-care' ),
		'menu_name'     => $many,
	);
}

function fdc_register_types() {
	$p = fdc_profile( 'provider' );
	$s = fdc_profile( 'service' );
	$c = fdc_profile( 'city' );
	$k = fdc_profile( 'class' );

	register_post_type( 'fdc_provider', array(
		'labels'       => fdc_labels( $p ),
		'public'       => true,
		'has_archive'  => $p['slug'],
		'rewrite'      => array( 'slug' => $p['slug'], 'with_front' => false ),
		'menu_icon'    => 'dashicons-id-alt',
		'menu_position'=> 26,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );
	if ( fdc_profile( 'classes' ) ) {
		register_post_type( 'fdc_class', array(
			'labels'       => fdc_labels( $k ),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => $k['slug'], 'with_front' => false ),
			'menu_icon'    => 'dashicons-calendar-alt',
			'menu_position'=> 27,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		) );
	}
	register_post_type( 'fdc_review', array(
		'labels'       => fdc_labels( array( 'one' => 'review', 'many' => 'reviews' ) ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => 'edit.php?post_type=fdc_provider',
		'supports'     => array( 'title', 'editor' ),
	) );

	$types = fdc_profile( 'classes' ) ? array( 'fdc_provider', 'fdc_class' ) : array( 'fdc_provider' );
	register_taxonomy( 'fdc_service', $types, array(
		'labels'            => fdc_labels( $s ),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => $s['slug'], 'with_front' => false ),
	) );
	register_taxonomy( 'fdc_city', $types, array(
		'labels'            => fdc_labels( $c ),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => $c['slug'], 'with_front' => false ),
	) );
	add_image_size( 'fdc-portrait', 640, 760, true );
}
add_action( 'init', 'fdc_register_types', 5 );

function fdc_days() {
	return array( 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday' );
}

/** "09:00-13:00, 14:00-18:00" <-> array of pairs */
function fdc_parse_hours( $text ) {
	$out = array();
	foreach ( explode( ',', (string) $text ) as $part ) {
		if ( preg_match( '/^\s*([01]?\d|2[0-3]):([0-5]\d)\s*[-–]\s*([01]?\d|2[0-3]):([0-5]\d)\s*$/u', $part, $m ) ) {
			$out[] = array( sprintf( '%02d:%s', $m[1], $m[2] ), sprintf( '%02d:%s', $m[3], $m[4] ) );
		}
	}
	return $out;
}
function fdc_format_hours( $pairs ) {
	return implode( ', ', array_map( function ( $p ) { return $p[0] . '-' . $p[1]; }, (array) $pairs ) );
}

function fdc_provider_fields() {
	return array(
		'headline'   => array( 'One-line summary', 'text' ),
		'credential' => array( 'Qualifications', 'text' ),
		'reg'        => array( 'Registration or certificate number', 'text' ),
		'area'       => array( 'Neighbourhood', 'text' ),
		'address'    => array( 'Address', 'text' ),
		'phone'      => array( 'Phone', 'text' ),
		'languages'  => array( 'Languages (comma separated)', 'text' ),
		'since'      => array( 'Practising since (year)', 'number' ),
		'price'      => array( 'Price from', 'number' ),
		'unit'       => array( 'Price is per… (blank uses the site default)', 'text' ),
		'slot'       => array( 'Appointment length (minutes)', 'number' ),
		'off'        => array( 'Days off (one YYYY-MM-DD per line)', 'textarea' ),
	);
}
function fdc_class_fields() {
	return array(
		'time'     => array( 'Start time (HH:MM)', 'text' ),
		'minutes'  => array( 'Length (minutes)', 'number' ),
		'weeks'    => array( 'Number of weekly sessions', 'number' ),
		'capacity' => array( 'Places', 'number' ),
		'price'    => array( 'Price', 'number' ),
		'from'     => array( 'Suitable from week', 'number' ),
		'to'       => array( 'Suitable to week', 'number' ),
		'level'    => array( 'Level', 'text' ),
		'place'    => array( 'Place', 'text' ),
	);
}

function fdc_meta( $id, $key, $default = '' ) {
	$v = get_post_meta( $id, '_fdc_' . $key, true );
	return '' === $v ? $default : $v;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'fdc_details', __( 'Listing details', 'frontdesk-care' ), 'fdc_provider_box', 'fdc_provider', 'normal', 'high' );
	add_meta_box( 'fdc_class', __( 'Schedule and places', 'frontdesk-care' ), 'fdc_class_box', 'fdc_class', 'normal', 'high' );
	add_meta_box( 'fdc_review', __( 'Review', 'frontdesk-care' ), 'fdc_review_box', 'fdc_review', 'side', 'high' );
} );

function fdc_field_rows( $post, $fields ) {
	foreach ( $fields as $k => $f ) {
		$v = fdc_meta( $post->ID, $k );
		echo '<p><label><strong>' . esc_html( $f[0] ) . '</strong><br>';
		if ( 'textarea' === $f[1] ) {
			echo '<textarea class="widefat" rows="3" name="fdc[' . esc_attr( $k ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="' . esc_attr( $f[1] ) . '" step="any" name="fdc[' . esc_attr( $k ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo '</label></p>';
	}
}

function fdc_provider_box( $post ) {
	wp_nonce_field( 'fdc_save', 'fdc_nonce' );
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:0 24px">';
	fdc_field_rows( $post, fdc_provider_fields() );
	echo '</div><h4>' . esc_html__( 'Weekly hours', 'frontdesk-care' ) . '</h4><p>' . esc_html__( 'Example: 09:00-13:00, 14:00-18:00. Leave blank for closed.', 'frontdesk-care' ) . '</p>';
	$h = (array) fdc_meta( $post->ID, 'hours', array() );
	foreach ( fdc_days() as $i => $d ) {
		echo '<p><label style="display:inline-block;width:110px">' . esc_html( $d ) . '</label><input name="fdc_hours[' . (int) $i . ']" size="40" value="' . esc_attr( fdc_format_hours( isset( $h[ $i ] ) ? $h[ $i ] : array() ) ) . '"></p>';
	}
	echo '<h4>' . esc_html__( 'Ways to meet', 'frontdesk-care' ) . '</h4>';
	$on = (array) fdc_meta( $post->ID, 'modes', array() );
	foreach ( fdc_profile( 'modes' ) as $k => $l ) {
		echo '<label style="margin-right:16px"><input type="checkbox" name="fdc_modes[]" value="' . esc_attr( $k ) . '"' . checked( in_array( $k, $on, true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
	}
	echo '<h4>' . esc_html__( 'Comparison points', 'frontdesk-care' ) . '</h4>';
	$on = (array) fdc_meta( $post->ID, 'features', array() );
	foreach ( (array) fdc_profile( 'features' ) as $k => $l ) {
		echo '<label style="display:block;margin:4px 0"><input type="checkbox" name="fdc_features[]" value="' . esc_attr( $k ) . '"' . checked( in_array( $k, $on, true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
	}
	echo '<h4>' . esc_html__( 'Own prices', 'frontdesk-care' ) . '</h4><p>' . esc_html__( 'Tick the services in the sidebar and save first, then set a price for each.', 'frontdesk-care' ) . '</p>';
	$prices = (array) fdc_meta( $post->ID, 'prices', array() );
	foreach ( wp_get_post_terms( $post->ID, 'fdc_service' ) as $t ) {
		echo '<p><label style="display:inline-block;width:240px">' . esc_html( $t->name ) . '</label><input type="number" step="any" name="fdc_prices[' . (int) $t->term_id . ']" value="' . esc_attr( isset( $prices[ $t->term_id ] ) ? $prices[ $t->term_id ] : '' ) . '"></p>';
	}
	echo '<h4>' . esc_html__( 'Who runs this listing', 'frontdesk-care' ) . '</h4>';
	wp_dropdown_users( array( 'name' => 'fdc[user]', 'selected' => (int) fdc_meta( $post->ID, 'user', 0 ), 'show_option_none' => __( 'Nobody yet', 'frontdesk-care' ), 'option_none_value' => 0, 'capability' => array( 'fdc_workspace' ) ) );
	echo '<p><label><input type="checkbox" name="fdc_sample" value="1"' . checked( (int) fdc_meta( $post->ID, 'sample', 0 ), 1, false ) . '> ' . esc_html__( 'Sample listing. Shows a “Sample” tag and asks search engines not to index it.', 'frontdesk-care' ) . '</label></p>';
}

function fdc_class_box( $post ) {
	wp_nonce_field( 'fdc_save', 'fdc_nonce' );
	$pid = (int) fdc_meta( $post->ID, 'provider', 0 );
	echo '<p><label><strong>' . esc_html__( 'Led by', 'frontdesk-care' ) . '</strong><br><select name="fdc[provider]">';
	foreach ( get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) ) as $p ) {
		echo '<option value="' . (int) $p->ID . '"' . selected( $pid, $p->ID, false ) . '>' . esc_html( $p->post_title ) . '</option>';
	}
	echo '</select></label></p><p><label><strong>' . esc_html__( 'Day', 'frontdesk-care' ) . '</strong><br><select name="fdc[day]">';
	foreach ( fdc_days() as $i => $d ) {
		echo '<option value="' . (int) $i . '"' . selected( (int) fdc_meta( $post->ID, 'day', 1 ), $i, false ) . '>' . esc_html( $d ) . '</option>';
	}
	echo '</select></label></p><p><label><strong>' . esc_html__( 'Format', 'frontdesk-care' ) . '</strong><br><select name="fdc[mode]">';
	foreach ( fdc_profile( 'modes' ) as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( fdc_meta( $post->ID, 'mode' ), $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></label></p>';
	fdc_field_rows( $post, fdc_class_fields() );
}

function fdc_review_box( $post ) {
	$ref = (int) fdc_meta( $post->ID, 'booking', 0 );
	echo '<p>' . esc_html( str_repeat( '★', (int) fdc_meta( $post->ID, 'rating', 0 ) ) ) . '</p>';
	echo '<p>' . esc_html( get_the_title( (int) fdc_meta( $post->ID, 'provider', 0 ) ) ) . '</p>';
	echo '<p>' . ( $ref ? esc_html__( 'Written from a completed booking.', 'frontdesk-care' ) : esc_html__( 'Not linked to a booking.', 'frontdesk-care' ) ) . '</p>';
}

add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['fdc_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fdc_nonce'] ), 'fdc_save' ) || ! current_user_can( 'edit_post', $id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}
	if ( ! in_array( $post->post_type, array( 'fdc_provider', 'fdc_class' ), true ) ) {
		return;
	}
	$in = isset( $_POST['fdc'] ) ? (array) wp_unslash( $_POST['fdc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( $in as $k => $v ) {
		update_post_meta( $id, '_fdc_' . sanitize_key( $k ), 'off' === $k ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ) );
	}
	if ( 'fdc_provider' === $post->post_type ) {
		$hours = array();
		foreach ( isset( $_POST['fdc_hours'] ) ? (array) wp_unslash( $_POST['fdc_hours'] ) : array() as $d => $t ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$hours[ (int) $d ] = fdc_parse_hours( sanitize_text_field( $t ) );
		}
		update_post_meta( $id, '_fdc_hours', $hours );
		foreach ( array( 'modes', 'features' ) as $k ) {
			update_post_meta( $id, '_fdc_' . $k, isset( $_POST[ 'fdc_' . $k ] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST[ 'fdc_' . $k ] ) ) : array() );
		}
		if ( isset( $_POST['fdc_prices'] ) ) {
			update_post_meta( $id, '_fdc_prices', array_filter( array_map( 'floatval', (array) wp_unslash( $_POST['fdc_prices'] ) ), function ( $v ) { return $v > 0; } ) );
		}
		update_post_meta( $id, '_fdc_sample', isset( $_POST['fdc_sample'] ) ? 1 : 0 );
	}
}, 10, 2 );

/** Price guide fields on services. */
function fdc_term_fields() {
	return array( 'low' => 'Usual price, low end', 'high' => 'Usual price, high end', 'unit' => 'Price is per… (hour, month; blank for one-off)', 'minutes' => 'Usual length (minutes)', 'affects' => 'What changes the price' );
}
add_action( 'fdc_service_edit_form_fields', function ( $t ) {
	wp_nonce_field( 'fdc_term', 'fdc_term_nonce' );
	foreach ( fdc_term_fields() as $k => $l ) {
		echo '<tr class="form-field"><th><label for="fdc_' . esc_attr( $k ) . '">' . esc_html( $l ) . '</label></th><td><input id="fdc_' . esc_attr( $k ) . '" name="fdc_term[' . esc_attr( $k ) . ']" value="' . esc_attr( get_term_meta( $t->term_id, 'fdc_' . $k, true ) ) . '"></td></tr>';
	}
} );
add_action( 'edited_fdc_service', function ( $id ) {
	if ( isset( $_POST['fdc_term'], $_POST['fdc_term_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['fdc_term_nonce'] ), 'fdc_term' ) && current_user_can( 'manage_categories' ) ) {
		foreach ( (array) wp_unslash( $_POST['fdc_term'] ) as $k => $v ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			update_term_meta( $id, 'fdc_' . sanitize_key( $k ), sanitize_text_field( $v ) );
		}
	}
} );
