<?php
/**
 * One-click demo setup (Pairloom → Dashboard → Run setup). Idempotent: anything with the same
 * slug or SKU is left alone. Also removes sample reviews.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once PAIRLOOM_CORE_DIR . 'includes/setup-data.php';

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function pairloom_sample_review_ids() {
	return array_map(
		'intval',
		get_comments(
			array(
				'fields'     => 'ids',
				'status'     => 'all',
				'meta_key'   => '_pl_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		)
	);
}

add_action(
	'admin_post_pairloom_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'pairloom_setup' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'pairloom-core' ) );
		}
		if ( ! pairloom_has_wc() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=pairloom&pl_msg=nowc' ) );
			exit;
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		pairloom_run_setup( ! empty( $_POST['with_reviews'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=pairloom&pl_msg=setup' ) );
		exit;
	}
);

add_action(
	'admin_post_pairloom_remove_samples',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'pairloom_remove_samples' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'pairloom-core' ) );
		}
		pairloom_remove_sample_reviews();
		wp_safe_redirect( admin_url( 'admin.php?page=pairloom&pl_msg=reviews' ) );
		exit;
	}
);

/**
 * Delete sample reviews and refresh product ratings.
 */
function pairloom_remove_sample_reviews() {
	$products = array();
	foreach ( pairloom_sample_review_ids() as $cid ) {
		$c = get_comment( $cid );
		if ( $c ) {
			$products[] = (int) $c->comment_post_ID;
		}
		wp_delete_comment( $cid, true );
	}
	foreach ( array_unique( $products ) as $pid ) {
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
	pairloom_flush_rating_cache();
}

/**
 * Run everything.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function pairloom_run_setup( $with_reviews = true ) {
	pairloom_setup_settings();
	$cats  = pairloom_setup_categories();
	$terms = pairloom_setup_terms();
	$files = pairloom_setup_sample_files();
	$ids   = pairloom_setup_products( $cats, $files );
	$pages = pairloom_setup_pages();
	pairloom_setup_posts();
	pairloom_setup_menus( $pages, $cats, $terms );
	pairloom_setup_shipping();
	pairloom_setup_payments();
	pairloom_setup_coupon();
	pairloom_brand_wc_emails();
	if ( $with_reviews ) {
		pairloom_setup_reviews( $ids );
	}
	update_option( 'pairloom_setup_done', time() );
	flush_rewrite_rules();
}

/**
 * Core and WooCommerce settings.
 */
function pairloom_setup_settings() {
	$opts = array(
		'blogname'                                    => 'Pairloom',
		'blogdescription'                             => 'Personalised gifts with two halves: one to hold, one to play.',
		'permalink_structure'                         => '/%postname%/',
		'woocommerce_currency'                        => 'USD',
		'woocommerce_default_country'                 => 'US:OR',
		'woocommerce_store_address'                   => '214 Loom Street',
		'woocommerce_store_city'                      => 'Portland',
		'woocommerce_store_postcode'                  => '97209',
		'woocommerce_calc_taxes'                      => 'no',
		'woocommerce_enable_coupons'                  => 'yes',
		'woocommerce_enable_guest_checkout'           => 'yes',
		'woocommerce_enable_checkout_login_reminder'  => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_reviews'                  => 'yes',
		'woocommerce_review_rating_verification_label' => 'yes',
		'woocommerce_enable_review_rating'            => 'yes',
		'woocommerce_review_rating_required'          => 'yes',
		'woocommerce_enable_ajax_add_to_cart'         => 'yes',
		'woocommerce_cart_redirect_after_add'         => 'no',
		'woocommerce_weight_unit'                     => 'lbs',
		'woocommerce_dimension_unit'                  => 'in',
		'woocommerce_downloads_require_login'         => 'no',
		'woocommerce_downloads_grant_access_after_payment' => 'yes',
		'woocommerce_downloads_add_hash_to_filename'  => 'yes',
		'woocommerce_coming_soon'                     => 'no',
		'woocommerce_store_pages_only'                => 'no',
		'woocommerce_catalog_columns'                 => 3,
		'woocommerce_catalog_rows'                    => 4,
		'woocommerce_ship_to_countries'               => '',
		'woocommerce_specific_allowed_countries'      => array(),
		'woocommerce_allowed_countries'               => 'all',
		'woocommerce_task_list_hidden'                => 'yes',
		'posts_per_page'                              => 9,
	);
	foreach ( $opts as $key => $value ) {
		update_option( $key, $value );
	}
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
}

/**
 * Import a bundled demo image once.
 *
 * @param string $key   File key in assets/demo.
 * @param string $title Title / alt text.
 * @return int Attachment ID or 0.
 */
function pairloom_setup_image( $key, $title ) {
	$map = (array) get_option( 'pairloom_demo_images', array() );
	if ( ! empty( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		return (int) $map[ $key ];
	}
	$file = PAIRLOOM_CORE_DIR . 'assets/demo/' . $key . '.jpg';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$upload = wp_upload_bits( 'pairloom-' . $key . '.jpg', null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$att = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $att || is_wp_error( $att ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $upload['file'] ) );
	update_post_meta( $att, '_wp_attachment_image_alt', $title );
	$map[ $key ] = $att;
	update_option( 'pairloom_demo_images', $map, false );
	return (int) $att;
}

/**
 * Product categories.
 *
 * @return array slug => term ID
 */
function pairloom_setup_categories() {
	$ids = array();
	$i   = 0;
	foreach ( pairloom_demo_categories() as $slug => $def ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$made = wp_insert_term(
				$def[0],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $def[1],
				)
			);
			$tid  = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
		} else {
			$tid = (int) $term->term_id;
		}
		if ( $tid ) {
			$ids[ $slug ] = $tid;
			if ( ! get_term_meta( $tid, 'thumbnail_id', true ) ) {
				$img = pairloom_setup_image( $def[2], $def[0] );
				if ( $img ) {
					update_term_meta( $tid, 'thumbnail_id', $img );
				}
			}
			update_term_meta( $tid, 'order', $i++ );
		}
	}
	// Keep "Uncategorized" out of the way.
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat ) {
		update_term_meta( $uncat->term_id, 'order', 99 );
	}
	return $ids;
}

/**
 * Occasion, recipient and format terms.
 *
 * @return array taxonomy => [slug => term ID]
 */
function pairloom_setup_terms() {
	$out = array();
	foreach ( pairloom_demo_terms() as $tax => $terms ) {
		foreach ( $terms as $slug => $def ) {
			$term = get_term_by( 'slug', $slug, $tax );
			if ( ! $term ) {
				$made = wp_insert_term(
					$def[0],
					$tax,
					array(
						'slug'        => $slug,
						'description' => $def[1],
					)
				);
				if ( ! is_wp_error( $made ) ) {
					$out[ $tax ][ $slug ] = (int) $made['term_id'];
				}
			} else {
				$out[ $tax ][ $slug ] = (int) $term->term_id;
			}
		}
	}
	return $out;
}

/**
 * Sample digital files in uploads/pairloom-samples: a PDF guide, a phone wallpaper and an audio chime.
 *
 * @return array key => [name, url]
 */
function pairloom_setup_sample_files() {
	$up  = wp_upload_dir();
	$dir = trailingslashit( $up['basedir'] ) . 'pairloom-samples';
	$url = trailingslashit( $up['baseurl'] ) . 'pairloom-samples';
	wp_mkdir_p( $dir );
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	// PDF guide.
	$pdf = $dir . '/pairloom-digital-half-sample.pdf';
	if ( ! file_exists( $pdf ) ) {
		$lines = array(
			array( 24, 'Pairloom: your digital half' ),
			array( 12, 'This sample file stands in for the real digital half of a Pair.' ),
			array( 12, 'Replace it on each product: Products > Edit > General > Downloadable files.' ),
			array( 12, 'Ideas: a video link card, printable pages, an e-book or a planner.' ),
		);
		$text = "BT\n";
		$y    = 760;
		foreach ( $lines as $l ) {
			$text .= sprintf( "/F1 %d Tf 1 0 0 1 60 %d Tm (%s) Tj\n", $l[0], $y, str_replace( array( '\\', '(', ')' ), array( '\\\\', '\\(', '\\)' ), $l[1] ) );
			$y    -= ( 24 === $l[0] ) ? 44 : 22;
		}
		$text   .= "ET\n";
		$objects = array(
			'<< /Type /Catalog /Pages 2 0 R >>',
			'<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
			'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
			'<< /Length ' . strlen( $text ) . " >>\nstream\n" . $text . 'endstream',
			'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
		);
		$out     = "%PDF-1.4\n";
		$offsets = array();
		foreach ( $objects as $i => $obj ) {
			$offsets[] = strlen( $out );
			$out      .= ( $i + 1 ) . " 0 obj\n" . $obj . "\nendobj\n";
		}
		$xref = strlen( $out );
		$out .= "xref\n0 " . ( count( $objects ) + 1 ) . "\n0000000000 65535 f \n";
		foreach ( $offsets as $o ) {
			$out .= sprintf( "%010d 00000 n \n", $o );
		}
		$out .= 'trailer << /Size ' . ( count( $objects ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";
		file_put_contents( $pdf, $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	// Wallpaper PNG.
	$png = $dir . '/pairloom-wallpaper-sample.png';
	if ( ! file_exists( $png ) && function_exists( 'imagecreatetruecolor' ) ) {
		$w  = 1080;
		$h  = 1920;
		$im = imagecreatetruecolor( $w, $h );
		for ( $y = 0; $y < $h; $y++ ) {
			$t = $y / $h;
			$c = imagecolorallocate( $im, (int) ( 30 + ( 22 - 30 ) * $t ), (int) ( 91 + ( 35 - 91 ) * $t ), (int) ( 74 + ( 31 - 74 ) * $t ) );
			imageline( $im, 0, $y, $w, $y, $c );
		}
		imagesetthickness( $im, 36 );
		$paper = imagecolorallocate( $im, 245, 240, 231 );
		$cobalt = imagecolorallocate( $im, 53, 87, 214 );
		$pers  = imagecolorallocate( $im, 226, 85, 45 );
		imagefilledellipse( $im, 640, 900, 420, 420, $cobalt );
		imagefilledrectangle( $im, 250, 760, 560, 1070, $paper );
		imagefilledellipse( $im, 560, 900, 120, 120, $pers );
		imagepng( $im, $png );
		imagedestroy( $im );
	}

	// Audio chime WAV (2 seconds, two-note).
	$wav = $dir . '/pairloom-voice-sample.wav';
	if ( ! file_exists( $wav ) ) {
		$rate = 22050;
		$data = '';
		$n    = (int) ( $rate * 2 );
		for ( $i = 0; $i < $n; $i++ ) {
			$t     = $i / $rate;
			$f     = $t < 0.6 ? 659.25 : 880.0;
			$start = $t < 0.6 ? 0 : 0.6;
			$env   = exp( -3 * ( $t - $start ) );
			$data .= pack( 'v', (int) ( 0.35 * 32767 * $env * sin( 2 * M_PI * $f * $t ) ) & 0xFFFF );
		}
		$hdr = 'RIFF' . pack( 'V', 36 + strlen( $data ) ) . 'WAVEfmt ' . pack( 'VvvVVvv', 16, 1, 1, $rate, $rate * 2, 2, 16 ) . 'data' . pack( 'V', strlen( $data ) );
		file_put_contents( $wav, $hdr . $data ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	return array(
		'guide'     => array( __( 'Your digital half (sample PDF)', 'pairloom-core' ), $url . '/pairloom-digital-half-sample.pdf' ),
		'wallpaper' => array( __( 'Phone wallpaper (sample)', 'pairloom-core' ), $url . '/pairloom-wallpaper-sample.png' ),
		'audio'     => array( __( 'Voice recording (sample)', 'pairloom-core' ), $url . '/pairloom-voice-sample.wav' ),
	);
}

/**
 * Products.
 *
 * @param array $cats  slug => term ID.
 * @param array $files Sample files.
 * @return int[] Product IDs.
 */
function pairloom_setup_products( $cats, $files ) {
	$ids = array();
	foreach ( pairloom_demo_products() as $i => $d ) {
		$existing = wc_get_product_id_by_sku( $d['sku'] );
		if ( $existing ) {
			$ids[] = (int) $existing;
			continue;
		}
		$p = new WC_Product_Simple();
		$p->set_name( $d['name'] );
		$p->set_slug( sanitize_title( $d['name'] ) );
		$p->set_sku( $d['sku'] );
		$p->set_status( 'publish' );
		$p->set_regular_price( $d['price'] );
		if ( ! empty( $d['sale'] ) ) {
			$p->set_sale_price( $d['sale'] );
		}
		$p->set_short_description( $d['short'] );
		$p->set_description( pairloom_blocks( array( array( 'p', $d['about'] ) ) ) );
		$p->set_category_ids( isset( $cats[ $d['cat'] ] ) ? array( $cats[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_menu_order( $i );
		$p->set_weight( $d['weight'] );
		$p->set_reviews_allowed( true );
		$p->set_manage_stock( false );
		$p->set_stock_status( 'instock' );

		$img = pairloom_setup_image( $d['image'], $d['name'] );
		if ( $img ) {
			$p->set_image_id( $img );
		}
		$gallery = array();
		foreach ( isset( $d['gallery'] ) ? $d['gallery'] : array() as $g ) {
			$gid = pairloom_setup_image( $g, $d['name'] );
			if ( $gid ) {
				$gallery[] = $gid;
			}
		}
		$p->set_gallery_image_ids( $gallery );

		$downloads = array();
		foreach ( $d['files'] as $fkey ) {
			if ( isset( $files[ $fkey ] ) ) {
				$dl = new WC_Product_Download();
				$dl->set_id( wp_generate_uuid4() );
				$dl->set_name( $files[ $fkey ][0] );
				$dl->set_file( $files[ $fkey ][1] );
				$downloads[ $dl->get_id() ] = $dl;
			}
		}
		if ( $downloads ) {
			$p->set_downloadable( true );
			$p->set_downloads( $downloads );
			$p->set_download_limit( -1 );
			$p->set_download_expiry( -1 );
		}

		$meta = array(
			'_pl_physical'      => $d['physical'],
			'_pl_digital'       => $d['digital'],
			'_pl_digital_note'  => $d['note'],
			'_pl_lead_days'     => (int) $d['lead'],
			'_pl_proof'         => 'yes',
			'_pl_ask_name'      => empty( $d['ask_name'] ) ? 'no' : 'yes',
			'_pl_name_label'    => empty( $d['ask_name'] ) ? '' : $d['ask_name'],
			'_pl_name_max'      => empty( $d['name_max'] ) ? '' : (int) $d['name_max'],
			'_pl_ask_date'      => empty( $d['ask_date'] ) ? 'no' : 'yes',
			'_pl_date_label'    => empty( $d['ask_date'] ) ? '' : $d['ask_date'],
			'_pl_ask_message'   => empty( $d['message'] ) ? 'no' : 'yes',
			'_pl_message_max'   => empty( $d['message'] ) ? '' : (int) $d['message'],
			'_pl_message_label' => empty( $d['message_l'] ) ? '' : $d['message_l'],
			'_pl_styles'        => empty( $d['styles'] ) ? '' : $d['styles'],
			'_pl_wrap_price'    => empty( $d['wrap'] ) ? '' : $d['wrap'],
			'_pl_rush_price'    => empty( $d['rush'] ) ? '' : $d['rush'],
			'_pl_schedule'      => empty( $d['schedule'] ) ? 'no' : 'yes',
		);
		foreach ( $meta as $k => $v ) {
			$p->update_meta_data( $k, $v );
		}
		$id = $p->save();
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $d['occasion'], 'pl_occasion' );
		wp_set_object_terms( $id, $d['recipient'], 'pl_recipient' );
		wp_set_object_terms( $id, $d['format'], 'pl_format' );
		update_post_meta( $id, '_pl_demo', 1 );
		$ids[] = $id;
	}
	return $ids;
}

/**
 * Pages.
 *
 * @return array key => page ID
 */
function pairloom_setup_pages() {
	$ids = array();
	foreach ( pairloom_demo_pages() as $key => $d ) {
		list( $title, $slug, $content, $template, $excerpt ) = $d;
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$id = (int) $page->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => $content,
					'post_excerpt' => $excerpt,
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			if ( $template ) {
				update_post_meta( $id, '_wp_page_template', 'page-templates/' . $template );
			}
		}
		update_option( 'pairloom_page_' . $key, $id );
		$ids[ $key ] = $id;
	}
	add_post_type_support( 'page', 'excerpt' );

	// Journal (posts page).
	$journal = get_page_by_path( 'journal' );
	if ( ! $journal ) {
		$jid = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Journal',
				'post_name'    => 'journal',
				'post_excerpt' => 'Gift ideas, how-tos and stories behind Pairloom personalised digital-physical gifts.',
			)
		);
	} else {
		$jid = (int) $journal->ID;
	}
	$ids['journal'] = $jid;

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $jid );

	// WooCommerce pages, with classic shortcodes so the theme styles them consistently.
	$wc_pages = array(
		'shop'      => array( 'Shop', 'shop', '' ),
		'cart'      => array( 'Cart', 'cart', "<!-- wp:shortcode -->\n[woocommerce_cart]\n<!-- /wp:shortcode -->" ),
		'checkout'  => array( 'Checkout', 'checkout', "<!-- wp:shortcode -->\n[woocommerce_checkout]\n<!-- /wp:shortcode -->" ),
		'myaccount' => array( 'My account', 'my-account', "<!-- wp:shortcode -->\n[woocommerce_my_account]\n<!-- /wp:shortcode -->" ),
	);
	foreach ( $wc_pages as $key => $d ) {
		$pid = (int) get_option( 'woocommerce_' . $key . '_page_id' );
		if ( ! $pid || ! get_post( $pid ) ) {
			$existing = get_page_by_path( $d[1] );
			$pid      = $existing ? (int) $existing->ID : wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $d[0],
					'post_name'    => $d[1],
					'post_content' => $d[2],
				)
			);
			update_option( 'woocommerce_' . $key . '_page_id', $pid );
		}
		if ( $d[2] && $pid ) {
			$post = get_post( $pid );
			if ( $post && false === strpos( $post->post_content, '[woocommerce_' ) ) {
				wp_update_post(
					array(
						'ID'           => $pid,
						'post_content' => $d[2],
					)
				);
			}
		}
		$ids[ $key ] = $pid;
	}
	if ( ! empty( $ids['terms'] ) ) {
		update_option( 'woocommerce_terms_page_id', $ids['terms'] );
	}
	// Privacy policy page.
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $privacy && get_post( $privacy ) && 'publish' !== get_post_status( $privacy ) ) {
		wp_update_post(
			array(
				'ID'          => $privacy,
				'post_status' => 'publish',
			)
		);
	}
	$ids['privacy'] = $privacy;
	return $ids;
}

/**
 * Journal posts.
 */
function pairloom_setup_posts() {
	$cat = get_term_by( 'slug', 'gift-guides', 'category' );
	if ( ! $cat ) {
		$made   = wp_insert_term( 'Gift guides', 'category', array( 'slug' => 'gift-guides' ) );
		$cat_id = is_wp_error( $made ) ? 1 : (int) $made['term_id'];
	} else {
		$cat_id = (int) $cat->term_id;
	}
	foreach ( pairloom_demo_posts() as $i => $d ) {
		if ( get_page_by_path( $d[1], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $d[0],
				'post_name'     => $d[1],
				'post_excerpt'  => $d[3],
				'post_content'  => $d[4],
				'post_category' => array( $cat_id ),
				'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $i + 1 ) * 6 * DAY_IN_SECONDS ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$img = pairloom_setup_image( $d[2], $d[0] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
	}
	// Remove the default "Hello world!" post if untouched.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && false !== strpos( $hello->post_content, 'Welcome to WordPress' ) ) {
		wp_trash_post( $hello->ID );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && false !== strpos( $sample->post_content, 'This is an example page' ) ) {
		wp_trash_post( $sample->ID );
	}
}

/**
 * Menus.
 *
 * @param array $pages Page IDs.
 * @param array $cats  Category IDs.
 * @param array $terms Custom terms.
 */
function pairloom_setup_menus( $pages, $cats, $terms ) {
	$make = function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( (int) $menu->term_id, false );
		}
		return array( (int) wp_create_nav_menu( $name ), true );
	};
	$page = function ( $menu, $key, $parent = 0, $title = '' ) use ( $pages ) {
		if ( empty( $pages[ $key ] ) ) {
			return 0;
		}
		return (int) wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-object-id' => $pages[ $key ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
				'menu-item-title'     => $title,
			)
		);
	};
	$term = function ( $menu, $tid, $tax, $parent = 0 ) {
		return (int) wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-object-id' => $tid,
				'menu-item-object'    => $tax,
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
			)
		);
	};
	$custom = function ( $menu, $title, $url, $parent = 0 ) {
		return (int) wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-url'       => $url,
				'menu-item-type'      => 'custom',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
			)
		);
	};

	$locations = get_theme_mod( 'nav_menu_locations', array() );

	list( $primary, $new ) = $make( 'Pairloom primary' );
	if ( $new ) {
		$shop = $page( $primary, 'shop', 0, 'Shop all' );
		foreach ( $cats as $tid ) {
			$term( $primary, $tid, 'product_cat', $shop );
		}
		$occ = $custom( $primary, 'Occasions', '#' );
		foreach ( isset( $terms['pl_occasion'] ) ? $terms['pl_occasion'] : array() as $tid ) {
			$term( $primary, $tid, 'pl_occasion', $occ );
		}
		$page( $primary, 'how' );
		$page( $primary, 'pricing' );
		$page( $primary, 'reviews' );
		$page( $primary, 'booking', 0, 'Book a call' );
	}
	$locations['primary'] = $primary;

	list( $fshop, $new ) = $make( 'Pairloom footer: shop' );
	if ( $new ) {
		$page( $fshop, 'shop', 0, 'All Pairs' );
		foreach ( array_slice( $cats, 0, 4, true ) as $tid ) {
			$term( $fshop, $tid, 'product_cat' );
		}
		$page( $fshop, 'compare', 0, 'Compare Pairs' );
	}
	$locations['footer-shop'] = $fshop;

	list( $fhelp, $new ) = $make( 'Pairloom footer: help' );
	if ( $new ) {
		$page( $fhelp, 'order_status' );
		$page( $fhelp, 'shipping' );
		$page( $fhelp, 'faq' );
		$page( $fhelp, 'booking' );
		$page( $fhelp, 'myaccount' );
	}
	$locations['footer-help'] = $fhelp;

	list( $fco, $new ) = $make( 'Pairloom footer: company' );
	if ( $new ) {
		$page( $fco, 'about' );
		$page( $fco, 'how' );
		$page( $fco, 'journal' );
		$page( $fco, 'pricing' );
		$page( $fco, 'terms' );
		if ( ! empty( $pages['privacy'] ) ) {
			$page( $fco, 'privacy' );
		}
	}
	$locations['footer-company'] = $fco;

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Shipping zones: US (free over $75, standard, express) and the rest of the world.
 */
function pairloom_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			return; // Already set up.
		}
	}
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United States' );
	$zone->set_zone_order( 1 );
	$zone->add_location( 'US', 'country' );
	$zone->save();
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option(
		'woocommerce_free_shipping_' . $free . '_settings',
		array(
			'title'            => 'Free standard shipping (3–5 days)',
			'requires'         => 'min_amount',
			'min_amount'       => '75',
			'ignore_discounts' => 'no',
		)
	);
	$std = $zone->add_shipping_method( 'flat_rate' );
	update_option(
		'woocommerce_flat_rate_' . $std . '_settings',
		array(
			'title'      => 'Standard (3–5 days)',
			'tax_status' => 'taxable',
			'cost'       => '6.95',
		)
	);
	$exp = $zone->add_shipping_method( 'flat_rate' );
	update_option(
		'woocommerce_flat_rate_' . $exp . '_settings',
		array(
			'title'      => 'Express (1–2 days)',
			'tax_status' => 'taxable',
			'cost'       => '14.95',
		)
	);

	$world = new WC_Shipping_Zone( 0 );
	if ( ! $world->get_shipping_methods() ) {
		$intl = $world->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $intl . '_settings',
			array(
				'title'      => 'International tracked',
				'tax_status' => 'taxable',
				'cost'       => '18',
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * Offline payment methods so the demo can take orders. Add WooPayments or Stripe before launch.
 */
function pairloom_setup_payments() {
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	update_option(
		'woocommerce_bacs_settings',
		array_merge(
			$bacs,
			array(
				'enabled'      => 'yes',
				'title'        => 'Bank transfer',
				'description'  => 'Pay by bank transfer. Use your order number as the reference; we start your proof as soon as it clears.',
				'instructions' => 'Use your order number as the payment reference. Your proof is sent once payment clears.',
			)
		)
	);
	update_option(
		'woocommerce_bacs_accounts',
		array(
			array(
				'account_name'   => 'Pairloom Studio LLC',
				'account_number' => '00000000',
				'bank_name'      => 'Replace with your bank',
				'sort_code'      => '',
				'iban'           => '',
				'bic'            => '',
			),
		)
	);
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	update_option(
		'woocommerce_cod_settings',
		array_merge(
			$cod,
			array(
				'enabled'     => 'yes',
				'title'       => 'Pay on delivery',
				'description' => 'Pay the courier in cash or by card when your Pair arrives (US only).',
			)
		)
	);
}

/**
 * Welcome coupon.
 */
function pairloom_setup_coupon() {
	if ( wc_get_coupon_id_by_code( 'FIRSTPAIR' ) ) {
		return;
	}
	$c = new WC_Coupon();
	$c->set_code( 'FIRSTPAIR' );
	$c->set_description( 'Welcome offer: 10% off a first Pair.' );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
}

/**
 * Sample reviews (flagged so they can be removed in one click).
 *
 * @param int[] $ids Product IDs.
 */
function pairloom_setup_reviews( $ids ) {
	$pool  = pairloom_demo_review_pool();
	$data  = pairloom_demo_products();
	$n     = 0;
	$bysku = array();
	foreach ( $data as $d ) {
		$bysku[ $d['sku'] ] = $d['reviews'];
	}
	foreach ( $ids as $pid ) {
		$product = wc_get_product( $pid );
		if ( ! $product || get_comments(
			array(
				'post_id' => $pid,
				'count'   => true,
			)
		) ) {
			continue;
		}
		$ratings = isset( $bysku[ $product->get_sku() ] ) ? $bysku[ $product->get_sku() ] : array( 5, 4, 5 );
		foreach ( $ratings as $j => $rating ) {
			$texts  = $pool[ 5 === $rating ? 5 : 4 ];
			$author = $pool['names'][ ( $n * 7 + $j ) % count( $pool['names'] ) ];
			$cid    = wp_insert_comment(
				array(
					'comment_post_ID'      => $pid,
					'comment_author'       => $author,
					'comment_author_email' => sanitize_title( $author ) . '@example.com',
					'comment_content'      => $texts[ ( $n + $j ) % count( $texts ) ],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - ( ( $n * 3 + $j * 5 ) % 90 + 2 ) * DAY_IN_SECONDS ),
				)
			);
			if ( $cid ) {
				add_comment_meta( $cid, 'rating', $rating );
				add_comment_meta( $cid, 'verified', 0 );
				add_comment_meta( $cid, '_pl_sample', '1' );
			}
		}
		++$n;
		WC_Comments::clear_transients( $pid );
	}
	pairloom_flush_rating_cache();
}
