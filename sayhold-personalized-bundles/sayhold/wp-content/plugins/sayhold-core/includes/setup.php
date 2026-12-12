<?php
/**
 * One-click demo setup and sample removal.
 *
 * Running setup again is safe: every step looks for what it would create and skips it if it exists.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once SAYHOLD_CORE_DIR . 'includes/setup-data.php';

add_action(
	'admin_post_sayhold_setup',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'sayhold-core' ) );
		}
		check_admin_referer( 'sayhold_setup' );
		if ( ! sayhold_has_wc() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=sayhold&sh_msg=nowc' ) );
			exit;
		}
		sayhold_run_setup( ! empty( $_POST['with_samples'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=sayhold&sh_msg=setup' ) );
		exit;
	}
);

add_action(
	'admin_post_sayhold_remove_samples',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'sayhold-core' ) );
		}
		check_admin_referer( 'sayhold_remove_samples' );
		sayhold_remove_samples();
		wp_safe_redirect( admin_url( 'admin.php?page=sayhold&sh_msg=samples' ) );
		exit;
	}
);

/**
 * Run the whole setup.
 *
 * @param bool $with_samples Also add sample reviews, orders, Say pages and sessions.
 */
function sayhold_run_setup( $with_samples = true ) {
	if ( ! sayhold_has_wc() ) {
		return;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	// No customer or admin email goes out while demo orders are created.
	add_filter( 'pre_wp_mail', '__return_false', 99 );

	sayhold_setup_settings();
	$cats  = sayhold_setup_categories();
	$terms = sayhold_setup_terms();
	$ids   = sayhold_setup_products( $cats );
	$pages = sayhold_setup_pages();
	sayhold_setup_posts();
	sayhold_setup_menus( $pages, $cats );
	sayhold_setup_shipping();
	sayhold_setup_payments();
	sayhold_setup_coupon();
	if ( function_exists( 'sayhold_brand_wc_emails' ) ) {
		sayhold_brand_wc_emails();
	}
	if ( $with_samples ) {
		sayhold_setup_sample_reviews( $ids );
		sayhold_setup_sample_orders( $ids );
		sayhold_setup_sample_bookings();
	}

	remove_filter( 'pre_wp_mail', '__return_false', 99 );
	delete_transient( 'sayhold_store_rating' );
	update_option( 'sayhold_setup_done', time() );
	sayhold_register_taxonomies();
	sayhold_say_rewrite();
	flush_rewrite_rules();
	unset( $terms );
}

/**
 * Site and WooCommerce settings.
 */
function sayhold_setup_settings() {
	$opts = array(
		'blogname'                                  => 'Sayhold',
		'blogdescription'                           => __( 'Personalised gifts that play your voice', 'sayhold-core' ),
		'permalink_structure'                       => '/%postname%/',
		'timezone_string'                           => 'America/Los_Angeles',
		'woocommerce_currency'                      => 'USD',
		'woocommerce_currency_pos'                  => 'left',
		'woocommerce_price_num_decimals'            => 2,
		'woocommerce_default_country'               => 'US:OR',
		'woocommerce_store_address'                 => '214 Larkspur Street',
		'woocommerce_store_city'                    => 'Portland',
		'woocommerce_store_postcode'                => '97209',
		'woocommerce_allowed_countries'             => 'all',
		'woocommerce_ship_to_countries'             => '',
		'woocommerce_weight_unit'                   => 'kg',
		'woocommerce_dimension_unit'                => 'cm',
		'woocommerce_calc_taxes'                    => 'no',
		'woocommerce_coming_soon'                   => 'no',
		'woocommerce_store_pages_only'              => 'no',
		'woocommerce_enable_guest_checkout'         => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration' => 'yes',
		'woocommerce_enable_reviews'                => 'yes',
		'woocommerce_review_rating_verification_label' => 'yes',
		'woocommerce_review_rating_verification_required' => 'no',
		'woocommerce_enable_review_rating'          => 'yes',
		'woocommerce_review_rating_required'        => 'yes',
		'woocommerce_manage_stock'                  => 'no',
		'woocommerce_cart_redirect_after_add'       => 'no',
		'woocommerce_enable_ajax_add_to_cart'       => 'no',
		'woocommerce_task_list_hidden'              => 'yes',
		'woocommerce_extended_task_list_hidden'     => 'yes',
		'woocommerce_show_marketplace_suggestions'  => 'no',
		'woocommerce_allow_tracking'                => 'no',
		'woocommerce_email_from_name'               => 'Sayhold',
		'woocommerce_catalog_columns'               => 3,
		'woocommerce_catalog_rows'                  => 4,
		'thread_comments'                           => 0,
		'posts_per_page'                            => 9,
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	$profile                       = (array) get_option( 'woocommerce_onboarding_profile', array() );
	$profile['skipped']            = true;
	$profile['completed']          = true;
	update_option( 'woocommerce_onboarding_profile', $profile );
	update_option( 'woocommerce_task_list_complete', 'yes' );
	update_option( 'woocommerce_default_catalog_orderby', 'popularity' );
}

/**
 * Import a bundled demo image into the media library once.
 *
 * @param string $key   Image key (file name without .jpg).
 * @param string $title Attachment title / alt text.
 * @return int Attachment ID or 0.
 */
function sayhold_setup_image( $key, $title = '' ) {
	if ( ! $key ) {
		return 0;
	}
	$map = (array) get_option( 'sayhold_demo_images', array() );
	if ( ! empty( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		return (int) $map[ $key ];
	}
	$file = SAYHOLD_CORE_DIR . 'assets/demo/' . $key . '.jpg';
	if ( ! file_exists( $file ) ) {
		$file = get_template_directory() . '/assets/img/' . $key . '.jpg';
	}
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( 'sayhold-' . $key . '.jpg' );
	if ( ! $tmp || ! copy( $file, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => 'sayhold-' . $key . '.jpg',
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	if ( $title ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}
	$map[ $key ] = $id;
	update_option( 'sayhold_demo_images', $map, false );
	return (int) $id;
}

/**
 * Get or create a term.
 *
 * @param string $name     Name.
 * @param string $slug     Slug.
 * @param string $taxonomy Taxonomy.
 * @param string $desc     Description.
 * @param int    $parent   Parent term ID.
 * @return int Term ID or 0.
 */
function sayhold_setup_term( $name, $slug, $taxonomy, $desc = '', $parent = 0 ) {
	$t = get_term_by( 'slug', $slug, $taxonomy );
	if ( $t ) {
		return (int) $t->term_id;
	}
	$r = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'slug'        => $slug,
			'description' => $desc,
			'parent'      => $parent,
		)
	);
	return is_wp_error( $r ) ? 0 : (int) $r['term_id'];
}

/**
 * Product categories with thumbnails.
 *
 * @return array slug => term ID
 */
function sayhold_setup_categories() {
	$images = array(
		'wood-stone'     => 'plaque',
		'ceramics'       => 'tile',
		'books-paper'    => 'book',
		'keepsake-boxes' => 'babybox',
		'small-tokens'   => 'keys2',
	);
	$out = array();
	foreach ( sayhold_demo_categories() as $slug => $c ) {
		$id = sayhold_setup_term( $c[0], $slug, 'product_cat', $c[1] );
		if ( ! $id ) {
			continue;
		}
		$out[ $slug ] = $id;
		if ( ! get_term_meta( $id, 'thumbnail_id', true ) && isset( $images[ $slug ] ) ) {
			$img = sayhold_setup_image( $images[ $slug ], $c[0] );
			if ( $img ) {
				update_term_meta( $id, 'thumbnail_id', $img );
			}
		}
	}
	// Leave WooCommerce's default category empty and out of the way.
	$unc = (int) get_option( 'default_product_cat' );
	if ( $unc ) {
		wp_update_term( $unc, 'product_cat', array( 'name' => __( 'Other', 'sayhold-core' ) ) );
	}
	return $out;
}

/**
 * Occasions and Say formats with SEO titles and banners.
 *
 * @return array taxonomy => [ slug => term ID ]
 */
function sayhold_setup_terms() {
	$out = array();
	foreach ( sayhold_demo_terms() as $tax => $terms ) {
		foreach ( $terms as $slug => $t ) {
			$id = sayhold_setup_term( $t[0], $slug, $tax, $t[2] );
			if ( ! $id ) {
				continue;
			}
			$out[ $tax ][ $slug ] = $id;
			if ( ! get_term_meta( $id, 'sh_seo_title', true ) ) {
				update_term_meta( $id, 'sh_seo_title', $t[1] );
			}
			if ( $t[3] && ! get_term_meta( $id, 'sh_banner_id', true ) ) {
				$img = sayhold_setup_image( $t[3], $t[0] );
				if ( $img ) {
					update_term_meta( $id, 'sh_banner_id', $img );
				}
			}
		}
	}
	return $out;
}

/**
 * Products.
 *
 * @param array $cats slug => term ID.
 * @return array sku => product ID
 */
function sayhold_setup_products( $cats ) {
	$studios = sayhold_demo_studios();
	$out     = array();
	foreach ( sayhold_demo_products() as $p ) {
		$existing = wc_get_product_id_by_sku( $p['sku'] );
		if ( $existing ) {
			$out[ $p['sku'] ] = $existing;
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $p['name'] );
		$product->set_slug( sanitize_title( $p['name'] ) );
		$product->set_sku( $p['sku'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_regular_price( (string) $p['price'] );
		if ( ! empty( $p['sale'] ) ) {
			$product->set_sale_price( (string) $p['sale'] );
		}
		$product->set_description( $p['desc'] );
		$product->set_short_description( $p['short'] );
		$product->set_featured( ! empty( $p['featured'] ) );
		$product->set_reviews_allowed( true );
		$product->set_stock_status( 'instock' );
		$product->set_weight( (string) $p['weight'] );
		if ( isset( $cats[ $p['cat'] ] ) ) {
			$product->set_category_ids( array( $cats[ $p['cat'] ] ) );
		}
		$img = sayhold_setup_image( $p['img'], $p['name'] );
		if ( $img ) {
			$product->set_image_id( $img );
		}
		$gallery = array();
		foreach ( $p['gallery'] as $g ) {
			$gid = sayhold_setup_image( $g, $p['name'] );
			if ( $gid ) {
				$gallery[] = $gid;
			}
		}
		$product->set_gallery_image_ids( $gallery );

		$meta = $p['meta'];
		if ( isset( $studios[ $meta['studio'] ] ) ) {
			$meta['studio_place'] = $studios[ $meta['studio'] ][1];
			$meta['studio']       = $studios[ $meta['studio'] ][0];
		}
		$meta['enabled'] = 'yes';
		$meta['tag']     = 'nfc';
		foreach ( $meta as $k => $v ) {
			$product->update_meta_data( '_sh_' . $k, $v );
		}
		$id = $product->save();
		if ( ! $id ) {
			continue;
		}
		update_post_meta( $id, 'total_sales', (int) $p['sales'] );
		wp_set_object_terms( $id, $p['occasions'], 'sh_occasion' );
		wp_set_object_terms( $id, $p['formats'], 'sh_format' );
		$out[ $p['sku'] ] = $id;
	}
	return $out;
}

/**
 * Pages, WooCommerce pages, front page and posts page.
 *
 * @return array key => page ID
 */
function sayhold_setup_pages() {
	$out = (array) get_option( 'sayhold_pages', array() );
	foreach ( sayhold_demo_pages() as $key => $pg ) {
		list( $title, $slug, $template, $content, $desc ) = $pg;
		$id = ! empty( $out[ $key ] ) && get_post( $out[ $key ] ) ? (int) $out[ $key ] : 0;
		if ( ! $id ) {
			$found = get_page_by_path( $slug );
			$id    = $found ? (int) $found->ID : 0;
		}
		if ( ! $id ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => $content,
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			if ( $template ) {
				update_post_meta( $id, '_wp_page_template', $template );
			}
			if ( $desc ) {
				update_post_meta( $id, '_sh_meta_desc', $desc );
			}
		}
		$out[ $key ] = (int) $id;
	}
	update_option( 'sayhold_pages', $out );

	// WooCommerce pages, with classic shortcodes so the theme and plugin hooks apply.
	if ( class_exists( 'WC_Install' ) ) {
		WC_Install::create_pages();
	}
	$wc = array(
		'cart'      => array( 'woocommerce_cart_page_id', '[woocommerce_cart]', __( 'Your bag: personalised pieces, extras and shipping. Free US shipping over $75.', 'sayhold-core' ) ),
		'checkout'  => array( 'woocommerce_checkout_page_id', '[woocommerce_checkout]', '' ),
		'myaccount' => array( 'woocommerce_myaccount_page_id', '[woocommerce_my_account]', '' ),
	);
	foreach ( $wc as $w ) {
		$pid = (int) get_option( $w[0] );
		if ( $pid && get_post( $pid ) ) {
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_content' => "<!-- wp:shortcode -->\n" . $w[1] . "\n<!-- /wp:shortcode -->",
				)
			);
		}
	}
	$shop = (int) get_option( 'woocommerce_shop_page_id' );
	if ( $shop ) {
		wp_update_post(
			array(
				'ID'         => $shop,
				'post_title' => __( 'Shop', 'sayhold-core' ),
			)
		);
		update_post_meta( $shop, '_sh_meta_desc', __( 'Shop personalised gifts with a video message or voice note inside: walnut boards, ceramics, albums and keepsakes, each with a tap tag. Filter by occasion, format, price and delivery time.', 'sayhold-core' ) );
	}

	if ( ! empty( $out['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $out['home'] );
	}
	if ( ! empty( $out['journal'] ) ) {
		update_option( 'page_for_posts', $out['journal'] );
	}
	// Bin the WordPress samples.
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p ) {
			wp_trash_post( $p->ID );
		}
	}
	$priv = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $priv && 'draft' === get_post_status( $priv ) ) {
		wp_update_post(
			array(
				'ID'          => $priv,
				'post_status' => 'publish',
			)
		);
	}
	return $out;
}

/**
 * Journal posts.
 */
function sayhold_setup_posts() {
	$cat = sayhold_setup_term( __( 'Guides', 'sayhold-core' ), 'guides', 'category' );
	$i   = 0;
	foreach ( sayhold_demo_posts() as $p ) {
		++$i;
		if ( get_page_by_path( $p['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $p['title'],
				'post_name'     => $p['slug'],
				'post_content'  => sayhold_blocks( $p['body'] ),
				'post_excerpt'  => $p['body'][0][1],
				'post_date'     => wp_date( 'Y-m-d H:i:s', time() - $i * 9 * DAY_IN_SECONDS ),
				'post_category' => $cat ? array( $cat ) : array(),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$img = sayhold_setup_image( $p['img'], $p['title'] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
	}
}

/**
 * Menus for the theme locations.
 *
 * @param array $pages key => page ID.
 * @param array $cats  slug => term ID.
 */
function sayhold_setup_menus( $pages, $cats ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$shop      = (int) get_option( 'woocommerce_shop_page_id' );
	$page      = function ( $key ) use ( $pages ) {
		return isset( $pages[ $key ] ) ? array( 'page', $pages[ $key ] ) : null;
	};
	$occ = function ( $slug ) {
		$t = get_term_by( 'slug', $slug, 'sh_occasion' );
		return $t ? array( 'sh_occasion', $t->term_id ) : null;
	};
	$menus = array(
		'primary'     => array(
			__( 'Main menu', 'sayhold-core' ),
			array(
				array( __( 'Shop all', 'sayhold-core' ), array( 'page', $shop ), array() ),
				array(
					__( 'Occasions', 'sayhold-core' ),
					array( 'custom', '#' ),
					array_filter( array( $occ( 'wedding' ), $occ( 'anniversary' ), $occ( 'birthday' ), $occ( 'new-baby' ), $occ( 'memorial' ), $occ( 'graduation' ) ) ),
				),
				array( __( 'How it works', 'sayhold-core' ), $page( 'how' ), array() ),
				array( __( 'Pricing', 'sayhold-core' ), $page( 'pricing' ), array() ),
				array( __( 'Reviews', 'sayhold-core' ), $page( 'reviews' ), array() ),
				array( __( 'Book a session', 'sayhold-core' ), $page( 'booking' ), array() ),
			),
		),
		'footer_shop' => array(
			__( 'Footer: shop', 'sayhold-core' ),
			array_map(
				function ( $id ) {
					return array( '', array( 'product_cat', $id ), array() );
				},
				array_values( $cats )
			),
		),
		'footer_help' => array(
			__( 'Footer: help', 'sayhold-core' ),
			array(
				array( '', $page( 'order-status' ), array() ),
				array( '', $page( 'shipping' ), array() ),
				array( '', $page( 'compare' ), array() ),
				array( '', $page( 'booking' ), array() ),
				array( '', $page( 'contact' ), array() ),
			),
		),
		'footer_about' => array(
			__( 'Footer: about', 'sayhold-core' ),
			array(
				array( '', $page( 'about' ), array() ),
				array( '', $page( 'how' ), array() ),
				array( '', $page( 'pricing' ), array() ),
				array( '', $page( 'reviews' ), array() ),
				array( '', $page( 'journal' ), array() ),
			),
		),
	);
	foreach ( $menus as $loc => $m ) {
		if ( ! empty( $locations[ $loc ] ) && wp_get_nav_menu_object( $locations[ $loc ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $m[0] );
		$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $m[1] as $item ) {
				$parent = sayhold_setup_menu_item( $menu_id, $item[0], $item[1], 0 );
				foreach ( $item[2] as $child ) {
					sayhold_setup_menu_item( $menu_id, '', $child, $parent );
				}
			}
		}
		$locations[ $loc ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Add one menu item.
 *
 * @param int        $menu_id Menu.
 * @param string     $title   Title ('' to use the object's own).
 * @param array|null $target  [ type, id-or-url ].
 * @param int        $parent  Parent item.
 * @return int Item ID.
 */
function sayhold_setup_menu_item( $menu_id, $title, $target, $parent ) {
	if ( ! $target || empty( $target[1] ) ) {
		return 0;
	}
	$args = array(
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent,
	);
	if ( $title ) {
		$args['menu-item-title'] = $title;
	}
	if ( 'custom' === $target[0] ) {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url']  = $target[1];
	} elseif ( 'page' === $target[0] ) {
		$args['menu-item-type']      = 'post_type';
		$args['menu-item-object']    = 'page';
		$args['menu-item-object-id'] = (int) $target[1];
	} else {
		$args['menu-item-type']      = 'taxonomy';
		$args['menu-item-object']    = $target[0];
		$args['menu-item-object-id'] = (int) $target[1];
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Shipping zones: US (free over the threshold, standard, express) and the rest of the world.
 */
function sayhold_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			return;
		}
	}
	$free_over = (float) sayhold_setting( 'free_ship_over' );
	$zone      = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United States' );
	$zone->set_zone_order( 1 );
	$zone->add_location( 'US', 'country' );
	$zone->save();
	$methods = array(
		array( 'free_shipping', array( 'title' => __( 'Free standard shipping', 'sayhold-core' ), 'requires' => 'min_amount', 'min_amount' => (string) $free_over, 'ignore_discounts' => 'no' ) ),
		array( 'flat_rate', array( 'title' => __( 'Standard (3–5 days)', 'sayhold-core' ), 'cost' => '6.95', 'tax_status' => 'none' ) ),
		array( 'flat_rate', array( 'title' => __( 'Express (1–2 days)', 'sayhold-core' ), 'cost' => '14.95', 'tax_status' => 'none' ) ),
	);
	foreach ( $methods as $m ) {
		$iid = $zone->add_shipping_method( $m[0] );
		if ( $iid ) {
			update_option( 'woocommerce_' . $m[0] . '_' . $iid . '_settings', array_merge( array( 'enabled' => 'yes' ), $m[1] ) );
		}
	}
	$world = new WC_Shipping_Zone( 0 );
	if ( ! $world->get_shipping_methods() ) {
		$iid = $world->add_shipping_method( 'flat_rate' );
		if ( $iid ) {
			update_option(
				'woocommerce_flat_rate_' . $iid . '_settings',
				array(
					'enabled'    => 'yes',
					'title'      => __( 'International tracked', 'sayhold-core' ),
					'cost'       => '18',
					'tax_status' => 'none',
				)
			);
		}
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * Offline payment methods for the demo. Add a card gateway before launch.
 */
function sayhold_setup_payments() {
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	update_option(
		'woocommerce_bacs_settings',
		array_merge(
			$bacs,
			array(
				'enabled'      => 'yes',
				'title'        => __( 'Bank transfer', 'sayhold-core' ),
				'description'  => __( 'We email our bank details with your order. Your proof is sent as soon as the payment arrives.', 'sayhold-core' ),
				'instructions' => __( 'Use your order number as the payment reference. We send your proof as soon as the payment arrives.', 'sayhold-core' ),
			)
		)
	);
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$cod,
			array(
				'enabled'      => 'yes',
				'title'        => __( 'Pay on collection', 'sayhold-core' ),
				'description'  => __( 'Collect from our Portland studio and pay when you pick it up.', 'sayhold-core' ),
				'instructions' => __( 'We will email you when your piece is ready to collect.', 'sayhold-core' ),
			)
		)
	);
}

/**
 * First-order coupon.
 */
function sayhold_setup_coupon() {
	if ( wc_get_coupon_id_by_code( 'firstsay10' ) ) {
		return;
	}
	$c = new WC_Coupon();
	$c->set_code( 'firstsay10' );
	$c->set_description( __( '10% off a first order.', 'sayhold-core' ) );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
}

/**
 * Sample reviews (marked so they can be removed in one click).
 *
 * @param array $ids sku => product ID.
 */
function sayhold_setup_sample_reviews( $ids ) {
	$pool  = sayhold_demo_review_pool();
	$names = $pool['names'];
	$n     = 0;
	foreach ( sayhold_demo_products() as $p ) {
		if ( empty( $ids[ $p['sku'] ] ) ) {
			continue;
		}
		$pid = (int) $ids[ $p['sku'] ];
		if ( get_comments(
			array(
				'post_id'    => $pid,
				'meta_key'   => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'count'      => true,
			)
		) ) {
			continue;
		}
		foreach ( $p['reviews'] as $i => $rating ) {
			$texts = $pool[ $rating ];
			$name  = $names[ ( $n * 3 + $i ) % count( $names ) ];
			$cid   = wp_insert_comment(
				array(
					'comment_post_ID'      => $pid,
					'comment_author'       => $name,
					'comment_author_email' => sanitize_title( $name ) . '@example.com',
					'comment_content'      => $texts[ ( $n + $i ) % count( $texts ) ],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - ( 6 + ( $n * 11 + $i * 17 ) % 150 ) * DAY_IN_SECONDS ),
				)
			);
			if ( $cid ) {
				update_comment_meta( $cid, 'rating', $rating );
				update_comment_meta( $cid, 'verified', 1 );
				update_comment_meta( $cid, '_sh_sample', 1 );
			}
		}
		++$n;
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
}

/**
 * Sample orders in every stage, with personalisation and Say pages.
 *
 * @param array $ids sku => product ID.
 */
function sayhold_setup_sample_orders( $ids ) {
	$existing = wc_get_orders(
		array(
			'limit'      => 1,
			'meta_key'   => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => 'yes', // phpcs:ignore WordPress.DB.SlowDBQuery
			'return'     => 'ids',
		)
	);
	if ( $existing ) {
		return;
	}
	$orders = array(
		array(
			'sku'    => 'SH-BOARD',
			'status' => 'processing',
			'days'   => 1,
			'who'    => array( 'Priya', 'Natarajan', 'priya.sample@example.com', 'Seattle', 'WA', '98103' ),
			'sh'     => array( 'finish' => 'Natural oil', 'lines' => array( 'Arun & Priya', 'Est. 2016' ), 'for' => 'Arun', 'from' => 'Priya', 'format' => 'voice-note', 'message' => 'Ten years. Tap this whenever you need reminding.' ),
		),
		array(
			'sku'    => 'SH-VOWDISH',
			'status' => 'sh-proof',
			'days'   => 3,
			'who'    => array( 'Marcus', 'Taylor', 'marcus.sample@example.com', 'Denver', 'CO', '80205' ),
			'sh'     => array( 'finish' => 'Sage glaze', 'lines' => array( 'Jess & Marcus', '06.14.27' ), 'for' => 'Jess', 'from' => 'Marcus', 'format' => 'video-message', 'message' => 'Our vows, so we never forget what we promised.', 'wrap' => 1 ),
			'note'   => 'Your names are centred on the rim in our serif. The date sits under them in small caps.',
		),
		array(
			'sku'    => 'SH-CHEST',
			'status' => 'sh-making',
			'days'   => 6,
			'who'    => array( 'Elena', 'Ruiz', 'elena.sample@example.com', 'Austin', 'TX', '78704' ),
			'sh'     => array( 'finish' => 'Honey', 'lines' => array( 'Mateo', 'Born 03.02.2027' ), 'for' => 'Mateo', 'from' => 'Mum, Dad and the abuelos', 'format' => 'timed-letters', 'message' => 'Open on your 18th birthday. We love you.', 'reveal' => wp_date( 'Y-m-d', strtotime( '+18 years' ) ) ),
		),
		array(
			'sku'    => 'SH-PRINT',
			'status' => 'sh-shipped',
			'days'   => 9,
			'who'    => array( 'Jonah', 'Walsh', 'jonah.sample@example.com', 'Boston', 'MA', '02118' ),
			'sh'     => array( 'finish' => 'Oak frame', 'lines' => array( 'And I love you so', '' ), 'for' => 'Ruth', 'from' => 'Jonah', 'format' => 'playlist', 'message' => 'Our first dance, forty years on.' ),
			'track'  => array( 'usps', '9400 1000 0000 0000 0000 00' ),
		),
		array(
			'sku'    => 'SH-ORNAMENT',
			'status' => 'completed',
			'days'   => 16,
			'who'    => array( 'Aisha', 'Khan', 'aisha.sample@example.com', 'Chicago', 'IL', '60614' ),
			'sh'     => array( 'finish' => 'Forest green', 'lines' => array( 'Baby Zara', 'First Christmas' ), 'for' => 'Zara', 'from' => 'Grandma and Grandpa', 'format' => 'voice-note', 'message' => 'Merry first Christmas, little one. We sang you this song when you were two days old, and we will sing it every year.' ),
			'live'   => true,
		),
	);
	foreach ( $orders as $o ) {
		if ( empty( $ids[ $o['sku'] ] ) ) {
			continue;
		}
		$product = wc_get_product( $ids[ $o['sku'] ] );
		if ( ! $product ) {
			continue;
		}
		$sh = array_merge(
			array(
				'finish'       => '',
				'finish_price' => 0,
				'lines'        => array(),
				'for'          => '',
				'from'         => '',
				'format'       => 'voice-note',
				'message'      => '',
				'link'         => '',
				'reveal'       => '',
				'notify'       => '',
				'wrap'         => 0,
				'rush'         => 0,
				'session'      => 0,
				'shape'        => sayhold_bundle( $product )['shape'],
			),
			$o['sh']
		);
		$sh['lines'] = array_values( array_filter( $sh['lines'] ) );

		$order = wc_create_order( array( 'created_via' => 'sayhold-sample' ) );
		if ( is_wp_error( $order ) ) {
			continue;
		}
		$item_id = $order->add_product( $product, 1 );
		$item    = $order->get_item( $item_id );
		if ( $item ) {
			$extra = ( $sh['wrap'] ? (float) sayhold_setting( 'wrap_price' ) : 0 );
			if ( $extra ) {
				$item->set_subtotal( (float) $product->get_price() + $extra );
				$item->set_total( (float) $product->get_price() + $extra );
			}
			foreach ( sayhold_describe( $sh ) as $row ) {
				$item->add_meta_data( $row[0], $row[1] );
			}
			$item->add_meta_data( '_sh_data', $sh );
			$item->save();
		}
		list( $first, $last, $email, $city, $state, $zip ) = $o['who'];
		$addr = array(
			'first_name' => $first,
			'last_name'  => $last,
			'email'      => $email,
			'address_1'  => '100 Sample Street',
			'city'       => $city,
			'state'      => $state,
			'postcode'   => $zip,
			'country'    => 'US',
		);
		$order->set_address( $addr, 'billing' );
		unset( $addr['email'] );
		$order->set_address( $addr, 'shipping' );
		$order->set_payment_method( 'bacs' );
		$order->set_payment_method_title( __( 'Bank transfer', 'sayhold-core' ) );
		$ship = new WC_Order_Item_Shipping();
		$ship->set_method_title( $product->get_price() >= (float) sayhold_setting( 'free_ship_over' ) ? __( 'Free standard shipping', 'sayhold-core' ) : __( 'Standard (3–5 days)', 'sayhold-core' ) );
		$ship->set_method_id( $product->get_price() >= (float) sayhold_setting( 'free_ship_over' ) ? 'free_shipping' : 'flat_rate' );
		$ship->set_total( $product->get_price() >= (float) sayhold_setting( 'free_ship_over' ) ? 0 : 6.95 );
		$order->add_item( $ship );
		$order->calculate_totals( false );
		$order->update_meta_data( '_sh_sample', 'yes' );
		$created = time() - $o['days'] * DAY_IN_SECONDS;
		$order->set_date_created( $created );
		$order->set_date_paid( $created + HOUR_IN_SECONDS );
		if ( ! empty( $o['note'] ) ) {
			$order->update_meta_data( '_sh_proof_note', $o['note'] );
		}
		if ( ! empty( $o['track'] ) ) {
			$order->update_meta_data( '_sh_carrier', $o['track'][0] );
			$order->update_meta_data( '_sh_tracking', $o['track'][1] );
		}
		$order->save();

		// Walk the order through the stages so the timeline has a time for each.
		$path = array( 'processing', 'sh-proof', 'sh-making', 'sh-shipped', 'completed' );
		$stop = array_search( $o['status'], $path, true );
		foreach ( $path as $i => $st ) {
			if ( $i > $stop ) {
				break;
			}
			$order->update_status( $st );
			$order->update_meta_data( '_sh_at_' . $st, $created + ( $i * 2 + 1 ) * DAY_IN_SECONDS / 2 );
		}
		$order->save();
		sayhold_ensure_say_pages( $order );

		foreach ( sayhold_order_say_ids( $order ) as $say_id ) {
			update_post_meta( $say_id, '_sh_sample', 1 );
			if ( ! empty( $o['live'] ) ) {
				sayhold_publish_say( $say_id );
				update_post_meta( $say_id, '_sh_views', 23 );
			}
		}
	}
}

/**
 * Two upcoming sample sessions.
 */
function sayhold_setup_sample_bookings() {
	$has = get_posts(
		array(
			'post_type'   => 'sh_booking',
			'meta_key'    => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $has ) {
		return;
	}
	$types = sayhold_session_types();
	$rows  = array(
		array( 'voice', 2, '10:00', 'Hannah S.', 'hannah.sample@example.com', 'Recording a message for my grandfather\'s 90th.' ),
		array( 'wedding', 5, '14:00', 'Diego M.', 'diego.sample@example.com', 'Guest voice book for a September wedding, about 120 guests.' ),
	);
	foreach ( $rows as $r ) {
		$ts = strtotime( '+' . $r[1] . ' days' );
		while ( (int) wp_date( 'N', $ts ) > 5 ) {
			$ts += DAY_IN_SECONDS;
		}
		$date = wp_date( 'Y-m-d', $ts );
		$label = isset( $types[ $r[0] ] ) ? $types[ $r[0] ][0] : $r[0];
		$id    = wp_insert_post(
			array(
				'post_type'   => 'sh_booking',
				'post_status' => 'publish',
				'post_title'  => $label . ' — ' . $r[3] . ' — ' . $date . ' ' . $r[2],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		foreach ( array(
			'_sh_type'   => $r[0],
			'_sh_date'   => $date,
			'_sh_time'   => $r[2],
			'_sh_name'   => $r[3],
			'_sh_email'  => $r[4],
			'_sh_order'  => '',
			'_sh_notes'  => $r[5],
			'_sh_state'  => 'confirmed',
			'_sh_token'  => wp_generate_password( 24, false ),
			'_sh_sample' => 1,
		) as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
	}
}

/**
 * Delete every sample review, order, Say page and session.
 */
function sayhold_remove_samples() {
	$products = array();
	$reviews  = get_comments(
		array(
			'meta_key' => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'status'   => 'all',
			'fields'   => 'ids',
		)
	);
	foreach ( $reviews as $cid ) {
		$c = get_comment( $cid );
		if ( $c ) {
			$products[ (int) $c->comment_post_ID ] = true;
		}
		wp_delete_comment( $cid, true );
	}
	if ( class_exists( 'WC_Comments' ) ) {
		foreach ( array_keys( $products ) as $pid ) {
			WC_Comments::clear_transients( $pid );
		}
	}
	if ( sayhold_has_wc() ) {
		$orders = wc_get_orders(
			array(
				'limit'      => -1,
				'meta_key'   => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => 'yes', // phpcs:ignore WordPress.DB.SlowDBQuery
				'status'     => array_keys( wc_get_order_statuses() ),
			)
		);
		foreach ( $orders as $order ) {
			foreach ( sayhold_order_say_ids( $order ) as $say_id ) {
				wp_delete_post( $say_id, true );
			}
			$order->delete( true );
		}
	}
	foreach ( array( 'sh_say', 'sh_booking' ) as $type ) {
		$posts = get_posts(
			array(
				'post_type'   => $type,
				'post_status' => 'any',
				'meta_key'    => '_sh_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'numberposts' => -1,
				'fields'      => 'ids',
			)
		);
		foreach ( $posts as $id ) {
			wp_delete_post( $id, true );
		}
	}
	delete_transient( 'sayhold_store_rating' );
}
