<?php
/**
 * Saved fit profiles ({prefix}hk_fit_profiles): My Account → "Fit profiles" lets a wearer or
 * carer save who they shop for (needs, preferred closures, sizes, seated or not). Product pages
 * then say which profiles an item suits and pre-select that person's size. The same tab lists
 * the account's fit-consultation requests.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HEMKIND_FIT_ENDPOINT = 'fit-profiles';
const HEMKIND_FIT_MAX      = 8;

/**
 * Size vocabulary shared with the store setup (pa_size terms).
 *
 * @param string $group clothing|shoe.
 * @return array slug => label
 */
function hemkind_core_size_options( $group = 'clothing' ) {
	if ( 'shoe' === $group ) {
		$out = array();
		foreach ( array( '5', '6', '7', '8', '9', '10', '11', '12' ) as $n ) {
			$out[ 'us-' . $n ] = 'US ' . $n;
		}
		return $out;
	}
	return array(
		'xs'  => 'XS',
		's'   => 'S',
		'm'   => 'M',
		'l'   => 'L',
		'xl'  => 'XL',
		'2xl' => '2XL',
		'3xl' => '3XL',
	);
}

/**
 * Relationship options.
 *
 * @return array
 */
function hemkind_core_fit_relationships() {
	return array(
		'self'   => __( 'Me', 'hemkind-core' ),
		'family' => __( 'Someone I care for', 'hemkind-core' ),
		'client' => __( 'A client or resident', 'hemkind-core' ),
	);
}

/**
 * Profiles for a user.
 *
 * @param int $user_id User.
 * @return array of objects
 */
function hemkind_core_fit_profiles( $user_id ) {
	global $wpdb;
	if ( ! $user_id ) {
		return array();
	}
	$table = hemkind_core_table( 'fit_profiles' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE user_id = %d ORDER BY id ASC", $user_id ) ); // phpcs:ignore WordPress.DB
	foreach ( (array) $rows as $row ) {
		$row->needs    = array_filter( explode( ',', (string) $row->needs ) );
		$row->features = array_filter( explode( ',', (string) $row->features ) );
	}
	return (array) $rows;
}

/* ------------------------------------------------------------------------
 * Endpoint
 * --------------------------------------------------------------------- */

/**
 * Register the endpoint with WooCommerce (it adds the rewrite endpoint).
 *
 * @param array $vars Query vars.
 * @return array
 */
function hemkind_core_fit_query_vars( $vars ) {
	$vars[ HEMKIND_FIT_ENDPOINT ] = HEMKIND_FIT_ENDPOINT;
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'hemkind_core_fit_query_vars' );

/**
 * Flush rewrites once after the endpoint is introduced (flag set by the DB upgrade/setup).
 */
function hemkind_core_fit_maybe_flush() {
	if ( get_option( 'hemkind_core_flush_rewrites' ) ) {
		delete_option( 'hemkind_core_flush_rewrites' );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'hemkind_core_fit_maybe_flush', 99 );

/**
 * Menu item.
 *
 * @param array $items Items.
 * @return array
 */
function hemkind_core_fit_menu_item( $items ) {
	$out = array();
	foreach ( $items as $key => $label ) {
		if ( 'edit-address' === $key ) {
			$out[ HEMKIND_FIT_ENDPOINT ] = __( 'Fit profiles', 'hemkind-core' );
		}
		$out[ $key ] = $label;
	}
	if ( ! isset( $out[ HEMKIND_FIT_ENDPOINT ] ) ) {
		$out[ HEMKIND_FIT_ENDPOINT ] = __( 'Fit profiles', 'hemkind-core' );
	}
	return $out;
}
add_filter( 'woocommerce_account_menu_items', 'hemkind_core_fit_menu_item' );

/**
 * Endpoint title.
 *
 * @return string
 */
function hemkind_core_fit_title() {
	return __( 'Fit profiles', 'hemkind-core' );
}
add_filter( 'woocommerce_endpoint_' . HEMKIND_FIT_ENDPOINT . '_title', 'hemkind_core_fit_title' );

/**
 * Shop URL filtered for a profile's needs.
 *
 * @param object $profile Profile.
 * @return string
 */
function hemkind_core_fit_shop_url( $profile ) {
	$url = wc_get_page_permalink( 'shop' );
	$q   = array();
	foreach ( $profile->needs as $slug ) {
		$q[] = 'hk_need[]=' . rawurlencode( $slug );
	}
	return $q ? $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . implode( '&', $q ) : $url;
}

/**
 * Endpoint content.
 */
function hemkind_core_fit_endpoint() {
	$user_id  = get_current_user_id();
	$profiles = hemkind_core_fit_profiles( $user_id );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$edit_id = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
	$notice  = isset( $_GET['fit'] ) ? sanitize_key( $_GET['fit'] ) : '';
	// phpcs:enable
	$editing = null;
	foreach ( $profiles as $p ) {
		if ( (int) $p->id === $edit_id ) {
			$editing = $p;
		}
	}
	$needs    = taxonomy_exists( 'hk_need' ) ? get_terms( array( 'taxonomy' => 'hk_need', 'hide_empty' => false ) ) : array();
	$features = taxonomy_exists( 'hk_feature' ) ? get_terms( array( 'taxonomy' => 'hk_feature', 'hide_empty' => false ) ) : array();
	$need_map = ( $needs && ! is_wp_error( $needs ) ) ? wp_list_pluck( $needs, 'name', 'slug' ) : array();
	$rels     = hemkind_core_fit_relationships();
	$base     = wc_get_account_endpoint_url( HEMKIND_FIT_ENDPOINT );

	$notices = array(
		'saved'   => array( 'ok', __( 'Fit profile saved. Product pages will now suggest sizes for this person.', 'hemkind-core' ) ),
		'deleted' => array( 'ok', __( 'Fit profile removed.', 'hemkind-core' ) ),
		'missing' => array( 'err', __( 'Please give the profile a name.', 'hemkind-core' ) ),
		'limit'   => array( 'err', __( 'You can save up to 8 fit profiles. Remove one to add another.', 'hemkind-core' ) ),
	);
	if ( isset( $notices[ $notice ] ) ) {
		printf( '<div class="hk-form-msg hk-form-msg--%1$s" role="%2$s">%3$s</div>', esc_attr( $notices[ $notice ][0] ), 'ok' === $notices[ $notice ][0] ? 'status' : 'alert', esc_html( $notices[ $notice ][1] ) );
	}

	echo '<p class="hk-fit-intro">' . esc_html__( 'Save the people you shop for — yourself, a parent, a partner or a client. We use these profiles to point out styles that suit their needs and to pre-select their size.', 'hemkind-core' ) . '</p>';

	if ( $profiles ) {
		echo '<ul class="hk-fit-list">';
		foreach ( $profiles as $p ) {
			$need_labels = array_values( array_intersect_key( $need_map, array_flip( $p->needs ) ) );
			echo '<li class="hk-fit-card">';
			echo '<div class="hk-fit-card-head"><h3>' . esc_html( $p->label ) . '</h3><span class="hk-fit-rel">' . esc_html( isset( $rels[ $p->relationship ] ) ? $rels[ $p->relationship ] : '' ) . ( $p->seated ? ' · ' . esc_html__( 'Seated', 'hemkind-core' ) : '' ) . '</span></div>';
			if ( $need_labels ) {
				echo '<ul class="hk-chips">';
				foreach ( $need_labels as $label ) {
					echo '<li>' . esc_html( $label ) . '</li>';
				}
				echo '</ul>';
			}
			$sizes = array_filter(
				array(
					__( 'Tops', 'hemkind-core' )    => $p->size_top ? strtoupper( $p->size_top ) : '',
					__( 'Bottoms', 'hemkind-core' ) => $p->size_bottom ? strtoupper( $p->size_bottom ) : '',
					__( 'Shoes', 'hemkind-core' )   => $p->size_shoe ? str_replace( 'US-', 'US ', strtoupper( $p->size_shoe ) ) : '',
				)
			);
			if ( $sizes ) {
				echo '<p class="hk-fit-sizes">';
				$parts = array();
				foreach ( $sizes as $k => $v ) {
					$parts[] = '<span>' . esc_html( $k ) . ' <strong>' . esc_html( $v ) . '</strong></span>';
				}
				echo implode( ' ', $parts ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo '</p>';
			}
			echo '<p class="hk-fit-actions">';
			echo '<a class="button button--small button--dark" href="' . esc_url( hemkind_core_fit_shop_url( $p ) ) . '">' . esc_html( sprintf( /* translators: %s: profile name */ __( 'Shop for %s', 'hemkind-core' ), $p->label ) ) . '</a> ';
			echo '<a class="button button--small" href="' . esc_url( add_query_arg( 'edit', $p->id, $base ) . '#fit-form' ) . '">' . esc_html__( 'Edit', 'hemkind-core' ) . '</a> ';
			echo '<a class="hk-fit-delete" href="' . esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'hemkind_fit_delete', 'id' => $p->id ), admin_url( 'admin-post.php' ) ), 'hemkind_fit_delete_' . $p->id ) ) . '" onclick="return confirm(\'' . esc_js( __( 'Remove this fit profile?', 'hemkind-core' ) ) . '\')">' . esc_html__( 'Remove', 'hemkind-core' ) . '</a>';
			echo '</p></li>';
		}
		echo '</ul>';
	}

	if ( $editing || count( $profiles ) < HEMKIND_FIT_MAX ) {
		$v = $editing ? $editing : (object) array(
			'id'           => 0,
			'label'        => $profiles ? '' : __( 'Me', 'hemkind-core' ),
			'relationship' => $profiles ? 'family' : 'self',
			'needs'        => array(),
			'features'     => array(),
			'size_top'     => '',
			'size_bottom'  => '',
			'size_shoe'    => '',
			'seated'       => 0,
			'notes'        => '',
		);
		?>
		<form id="fit-form" class="hk-form hk-fit-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h3><?php echo $editing ? esc_html( sprintf( /* translators: %s: name */ __( 'Edit %s', 'hemkind-core' ), $editing->label ) ) : esc_html__( 'Add a fit profile', 'hemkind-core' ); ?></h3>
			<input type="hidden" name="action" value="hemkind_fit_save">
			<input type="hidden" name="id" value="<?php echo esc_attr( $v->id ); ?>">
			<?php wp_nonce_field( 'hemkind_fit_save', 'hk_fit_nonce' ); ?>
			<div class="hk-field-row">
				<p class="hk-field"><label for="hkf_label"><?php esc_html_e( 'Name for this profile', 'hemkind-core' ); ?> <span aria-hidden="true">*</span></label><input id="hkf_label" type="text" name="label" maxlength="80" required aria-required="true" value="<?php echo esc_attr( $v->label ); ?>" placeholder="<?php esc_attr_e( 'e.g. Me, Dad, Room 12', 'hemkind-core' ); ?>"></p>
				<p class="hk-field"><label for="hkf_rel"><?php esc_html_e( 'Who is it?', 'hemkind-core' ); ?></label>
					<select id="hkf_rel" name="relationship">
						<?php foreach ( $rels as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $v->relationship, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>
			<?php if ( $need_map ) : ?>
				<div class="hk-field"><fieldset><legend><?php esc_html_e( 'What makes dressing tricky?', 'hemkind-core' ); ?></legend><div class="hk-checks hk-checks--2">
					<?php foreach ( $need_map as $slug => $label ) : ?>
						<label class="hk-check"><input type="checkbox" name="needs[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $v->needs, true ) ); ?>><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</div></fieldset></div>
			<?php endif; ?>
			<?php if ( $features && ! is_wp_error( $features ) ) : ?>
				<div class="hk-field"><fieldset><legend><?php esc_html_e( 'Closures that work well', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(optional)', 'hemkind-core' ); ?></span></legend><div class="hk-checks hk-checks--2">
					<?php foreach ( $features as $term ) : ?>
						<label class="hk-check"><input type="checkbox" name="features[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $v->features, true ) ); ?>><span><?php echo esc_html( $term->name ); ?></span></label>
					<?php endforeach; ?>
				</div></fieldset></div>
			<?php endif; ?>
			<div class="hk-field-row hk-field-row--3">
				<?php
				foreach ( array( 'size_top' => array( __( 'Top size', 'hemkind-core' ), 'clothing' ), 'size_bottom' => array( __( 'Bottom size', 'hemkind-core' ), 'clothing' ), 'size_shoe' => array( __( 'Shoe size', 'hemkind-core' ), 'shoe' ) ) as $field => $def ) :
					?>
					<p class="hk-field"><label for="hkf_<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $def[0] ); ?></label>
						<select id="hkf_<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $field ); ?>">
							<option value=""><?php esc_html_e( 'Not sure', 'hemkind-core' ); ?></option>
							<?php foreach ( hemkind_core_size_options( $def[1] ) as $slug => $label ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $v->$field, $slug ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				<?php endforeach; ?>
			</div>
			<label class="hk-check"><input type="checkbox" name="seated" value="1" <?php checked( (int) $v->seated, 1 ); ?>><span><?php esc_html_e( 'Mostly seated or uses a wheelchair (we’ll suggest seated cuts)', 'hemkind-core' ); ?></span></label>
			<p class="hk-field"><label for="hkf_notes"><?php esc_html_e( 'Notes for our fit team', 'hemkind-core' ); ?> <span class="hint"><?php esc_html_e( '(shared only if you book a fit call)', 'hemkind-core' ); ?></span></label><textarea id="hkf_notes" name="notes" maxlength="1000"><?php echo esc_textarea( $v->notes ); ?></textarea></p>
			<p><button type="submit" class="button button--dark"><?php esc_html_e( 'Save fit profile', 'hemkind-core' ); ?></button>
			<?php if ( $editing ) : ?> <a class="button" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'Cancel', 'hemkind-core' ); ?></a><?php endif; ?></p>
		</form>
		<?php
	}

	hemkind_core_fit_bookings_list( $user_id );
}
add_action( 'woocommerce_account_' . HEMKIND_FIT_ENDPOINT . '_endpoint', 'hemkind_core_fit_endpoint' );

/**
 * The account's fit-consultation requests.
 *
 * @param int $user_id User.
 */
function hemkind_core_fit_bookings_list( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'   => 'hk_booking',
			'post_status' => 'publish',
			'numberposts' => 20,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array( 'key' => '_hk_user_id', 'value' => $user_id ),
				array( 'key' => '_hk_email', 'value' => $user->user_email ),
			),
		)
	);
	echo '<section class="hk-fit-calls"><h3>' . esc_html__( 'Your fit consultations', 'hemkind-core' ) . '</h3>';
	if ( ! $ids ) {
		$booking = function_exists( 'hemkind_url' ) ? hemkind_url( 'booking' ) : home_url( '/fit-consultation/' );
		echo '<p>' . esc_html__( 'No consultations yet. A free 20-minute call with our fit team can save a lot of returns.', 'hemkind-core' ) . ' <a href="' . esc_url( $booking ) . '">' . esc_html__( 'Book a free fit call', 'hemkind-core' ) . '</a></p></section>';
		return;
	}
	$slots    = hemkind_core_booking_options( 'slots' );
	$formats  = hemkind_core_booking_options( 'formats' );
	$statuses = hemkind_core_booking_options( 'statuses' );
	echo '<table class="shop_table shop_table_responsive"><thead><tr><th>' . esc_html__( 'Date', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Time window', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Format', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Status', 'hemkind-core' ) . '</th></tr></thead><tbody>';
	foreach ( $ids as $id ) {
		$date   = get_post_meta( $id, '_hk_date', true );
		$slot   = get_post_meta( $id, '_hk_slot', true );
		$format = get_post_meta( $id, '_hk_format', true );
		$status = get_post_meta( $id, '_hk_status', true );
		$ts     = $date ? strtotime( $date ) : 0;
		printf(
			'<tr><td data-title="%1$s">%2$s</td><td data-title="%3$s">%4$s</td><td data-title="%5$s">%6$s</td><td data-title="%7$s"><span class="hk-status hk-status--%8$s">%9$s</span></td></tr>',
			esc_attr__( 'Date', 'hemkind-core' ),
			esc_html( $ts ? wp_date( get_option( 'date_format' ), $ts ) : $date ),
			esc_attr__( 'Time window', 'hemkind-core' ),
			esc_html( isset( $slots[ $slot ] ) ? $slots[ $slot ] : '' ),
			esc_attr__( 'Format', 'hemkind-core' ),
			esc_html( isset( $formats[ $format ] ) ? $formats[ $format ] : '' ),
			esc_attr__( 'Status', 'hemkind-core' ),
			esc_attr( $status ),
			esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status )
		);
	}
	echo '</tbody></table></section>';
}

/* ------------------------------------------------------------------------
 * Save / delete
 * --------------------------------------------------------------------- */

/**
 * Save a profile.
 */
function hemkind_core_fit_save() {
	global $wpdb;
	$user_id = get_current_user_id();
	$base    = wc_get_account_endpoint_url( HEMKIND_FIT_ENDPOINT );
	if ( ! $user_id || ! isset( $_POST['hk_fit_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_fit_nonce'] ) ), 'hemkind_fit_save' ) ) {
		wp_safe_redirect( $base );
		exit;
	}
	$table = hemkind_core_table( 'fit_profiles' );
	$id    = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$label = isset( $_POST['label'] ) ? substr( sanitize_text_field( wp_unslash( $_POST['label'] ) ), 0, 80 ) : '';
	if ( '' === $label ) {
		wp_safe_redirect( add_query_arg( 'fit', 'missing', $base ) );
		exit;
	}
	$valid_terms = function ( $key, $taxonomy ) {
		$raw   = isset( $_POST[ $key ] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_POST[ $key ] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'id=>slug' ) );
		return implode( ',', array_intersect( $raw, is_wp_error( $terms ) ? array() : array_values( $terms ) ) );
	};
	$size = function ( $key, $group ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_title( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return isset( hemkind_core_size_options( $group )[ $value ] ) ? $value : '';
	};
	$rel  = isset( $_POST['relationship'] ) ? sanitize_key( wp_unslash( $_POST['relationship'] ) ) : 'self';
	$data = array(
		'label'        => $label,
		'relationship' => isset( hemkind_core_fit_relationships()[ $rel ] ) ? $rel : 'self',
		'needs'        => $valid_terms( 'needs', 'hk_need' ),
		'features'     => $valid_terms( 'features', 'hk_feature' ),
		'size_top'     => $size( 'size_top', 'clothing' ),
		'size_bottom'  => $size( 'size_bottom', 'clothing' ),
		'size_shoe'    => $size( 'size_shoe', 'shoe' ),
		'seated'       => empty( $_POST['seated'] ) ? 0 : 1,
		'notes'        => isset( $_POST['notes'] ) ? substr( sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ), 0, 1000 ) : '',
		'updated_at'   => current_time( 'mysql', true ),
	);
	if ( $id ) {
		$wpdb->update( $table, $data, array( 'id' => $id, 'user_id' => $user_id ) ); // phpcs:ignore WordPress.DB
	} else {
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE user_id = %d", $user_id ) ); // phpcs:ignore WordPress.DB
		if ( $count >= HEMKIND_FIT_MAX ) {
			wp_safe_redirect( add_query_arg( 'fit', 'limit', $base ) );
			exit;
		}
		$wpdb->insert( $table, array_merge( $data, array( 'user_id' => $user_id, 'created_at' => $data['updated_at'] ) ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( add_query_arg( 'fit', 'saved', $base ) );
	exit;
}
add_action( 'admin_post_hemkind_fit_save', 'hemkind_core_fit_save' );

/**
 * Delete a profile.
 */
function hemkind_core_fit_delete() {
	global $wpdb;
	$user_id = get_current_user_id();
	$id      = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $user_id && $id && check_admin_referer( 'hemkind_fit_delete_' . $id ) ) {
		$wpdb->delete( hemkind_core_table( 'fit_profiles' ), array( 'id' => $id, 'user_id' => $user_id ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( add_query_arg( 'fit', 'deleted', wc_get_account_endpoint_url( HEMKIND_FIT_ENDPOINT ) ) );
	exit;
}
add_action( 'admin_post_hemkind_fit_delete', 'hemkind_core_fit_delete' );

/* ------------------------------------------------------------------------
 * Product page: matching profiles + size pre-selection
 * --------------------------------------------------------------------- */

/**
 * Which size field applies to a product.
 *
 * @param WC_Product $product Product.
 * @return string size_top|size_bottom|size_shoe|''
 */
function hemkind_core_fit_size_field( $product ) {
	$cats = wc_get_product_term_ids( $product->get_id(), 'product_cat' );
	foreach ( $cats as $cat_id ) {
		$term = get_term( $cat_id, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		if ( 'bottoms' === $term->slug ) {
			return 'size_bottom';
		}
		if ( 'footwear' === $term->slug ) {
			return 'size_shoe';
		}
		if ( in_array( $term->slug, array( 'tops', 'outerwear', 'dresses-wraps' ), true ) ) {
			return 'size_top';
		}
	}
	return '';
}

/**
 * Profiles that suit a product (share a need, or a seated wearer + seated-cut item).
 *
 * @param WC_Product $product Product.
 * @return array
 */
function hemkind_core_fit_matches( $product ) {
	static $cache = array();
	$pid = $product->get_id();
	if ( isset( $cache[ $pid ] ) ) {
		return $cache[ $pid ];
	}
	$profiles = hemkind_core_fit_profiles( get_current_user_id() );
	if ( ! $profiles ) {
		$cache[ $pid ] = array();
		return array();
	}
	$needs    = wp_get_post_terms( $pid, 'hk_need', array( 'fields' => 'slugs' ) );
	$features = wp_get_post_terms( $pid, 'hk_feature', array( 'fields' => 'slugs' ) );
	$needs    = is_wp_error( $needs ) ? array() : $needs;
	$features = is_wp_error( $features ) ? array() : $features;
	$out      = array();
	foreach ( $profiles as $p ) {
		if ( array_intersect( $p->needs, $needs ) || array_intersect( $p->features, $features ) || ( $p->seated && in_array( 'seated-cut', $features, true ) ) ) {
			$out[] = $p;
		}
	}
	$cache[ $pid ] = $out;
	return $out;
}

/**
 * "Suits …" note on the product page.
 */
function hemkind_core_fit_product_note() {
	global $product;
	if ( ! is_user_logged_in() || ! $product instanceof WC_Product ) {
		return;
	}
	$matches = hemkind_core_fit_matches( $product );
	if ( ! $matches ) {
		return;
	}
	$field = hemkind_core_fit_size_field( $product );
	$items = array();
	foreach ( $matches as $p ) {
		$size    = ( $field && $p->$field ) ? str_replace( 'US-', 'US ', strtoupper( $p->$field ) ) : '';
		$items[] = '<strong>' . esc_html( $p->label ) . '</strong>' . ( $size ? ' <span class="hk-fit-size">' . esc_html( sprintf( /* translators: %s: size */ __( 'size %s', 'hemkind-core' ), $size ) ) . '</span>' : '' );
	}
	echo '<p class="hk-fit-match">' . esc_html__( 'A good match for', 'hemkind-core' ) . ' ' . implode( ', ', $items ) . ' · <a href="' . esc_url( wc_get_account_endpoint_url( HEMKIND_FIT_ENDPOINT ) ) . '">' . esc_html__( 'fit profiles', 'hemkind-core' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'hemkind_core_fit_product_note', 16 );

/**
 * Pre-select the first matching profile's size in the variation dropdown.
 *
 * @param array $args Dropdown args.
 * @return array
 */
function hemkind_core_fit_preselect_size( $args ) {
	// Respect an explicit choice in the URL; otherwise the profile size beats the store default.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! is_user_logged_in() || empty( $args['attribute'] ) || 'pa_size' !== $args['attribute'] || empty( $args['product'] ) || ! ( $args['product'] instanceof WC_Product ) || isset( $_GET['attribute_pa_size'] ) ) {
		return $args;
	}
	$field = hemkind_core_fit_size_field( $args['product'] );
	if ( ! $field ) {
		return $args;
	}
	foreach ( hemkind_core_fit_matches( $args['product'] ) as $p ) {
		if ( $p->$field && in_array( $p->$field, isset( $args['options'] ) ? (array) $args['options'] : array(), true ) ) {
			$args['selected'] = $p->$field;
			break;
		}
	}
	return $args;
}
add_filter( 'woocommerce_dropdown_variation_attribute_options_args', 'hemkind_core_fit_preselect_size', 20 );

/**
 * Front-end styles for plugin UI (profiles, contact, notes).
 */
function hemkind_core_front_assets() {
	if ( is_account_page() || is_product() || is_page() ) {
		wp_enqueue_style( 'hemkind-core', HEMKIND_CORE_URL . 'assets/hk-core.css', array(), HEMKIND_CORE_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'hemkind_core_front_assets', 20 );
