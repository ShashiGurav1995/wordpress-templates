<?php
/**
 * Tools → Hemkind setup → "Launch settings": everything a fresh store needs before it can take orders.
 * Idempotent — every step checks what already exists, so it is safe to run again.
 *
 * - Payments: Pay on delivery + Bank transfer / invoice (care organisations).
 * - Shipping (matches the Pricing page): US Standard $6 (free over the Customizer threshold, $75),
 *   Express $12, and free Standard delivery for Hemkind Circle members (see circle.php).
 * - WELCOME15 coupon promised by the newsletter block.
 * - Privacy, Returns & refunds, Terms and Contact pages; Help menu links; Sample Page / Hello world trashed.
 * - Starter reviews (wearer / carer / clinician with dressing-ease scores) so Reviews pages have content.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run every launch step.
 *
 * @return array Report lines.
 */
function hemkind_core_setup_store() {
	hemkind_core_db_install();
	return array_filter(
		array(
			hemkind_core_store_payments(),
			hemkind_core_store_shipping(),
			hemkind_core_store_coupon(),
			hemkind_core_store_pages(),
			hemkind_core_store_reviews(),
			hemkind_core_store_options(),
		)
	);
}

/**
 * Payment gateways.
 *
 * @return string
 */
function hemkind_core_store_payments() {
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	if ( 'yes' !== ( $cod['enabled'] ?? '' ) ) {
		update_option(
			'woocommerce_cod_settings',
			array_merge(
				$cod,
				array(
					'enabled'            => 'yes',
					'title'              => __( 'Pay on delivery', 'hemkind-core' ),
					'description'        => __( 'Pay by card or cash when your parcel arrives.', 'hemkind-core' ),
					'instructions'       => __( 'Please have payment ready when the courier arrives. Need help at the door? Tell us in the order notes.', 'hemkind-core' ),
					'enable_for_methods' => array(),
					'enable_for_virtual' => 'yes',
				)
			)
		);
	}
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	if ( 'yes' !== ( $bacs['enabled'] ?? '' ) ) {
		update_option(
			'woocommerce_bacs_settings',
			array_merge(
				$bacs,
				array(
					'enabled'      => 'yes',
					'title'        => __( 'Bank transfer / invoice', 'hemkind-core' ),
					'description'  => __( 'For care homes, clinics and anyone who prefers to pay by transfer. We ship as soon as payment arrives.', 'hemkind-core' ),
					'instructions' => __( 'Use your order number as the payment reference. Care organisations can reply to the order email with a purchase-order number.', 'hemkind-core' ),
				)
			)
		);
	}
	if ( ! get_option( 'woocommerce_bacs_accounts' ) ) {
		update_option(
			'woocommerce_bacs_accounts',
			array(
				array(
					'account_name'   => 'Hemkind Studio',
					'account_number' => '000123456',
					'bank_name'      => 'Example Community Bank',
					'sort_code'      => '',
					'iban'           => '',
					'bic'            => '',
				),
			)
		);
	}
	update_option( 'woocommerce_gateway_order', array( 'cod' => 0, 'bacs' => 1 ) );
	return __( 'Payments: Pay on delivery and Bank transfer / invoice enabled.', 'hemkind-core' );
}

/**
 * Shipping zone for the US with Standard, Express and free delivery.
 *
 * @return string
 */
function hemkind_core_store_shipping() {
	$threshold = function_exists( 'hemkind_option' ) ? (float) hemkind_option( 'hemkind_free_shipping' ) : 75;
	$threshold = $threshold > 0 ? $threshold : 75;

	$zone = null;
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			$zone = new WC_Shipping_Zone( $z['id'] );
			break;
		}
	}
	if ( ! $zone ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'United States' );
		$zone->set_zone_order( 0 );
		$zone->add_location( 'US', 'country' );
		$zone->save();
	}

	$have = array();
	foreach ( $zone->get_shipping_methods() as $m ) {
		$have[ $m->id . ':' . $m->get_title() ] = $m->get_instance_id();
		$have[ $m->id ]                          = $m->get_instance_id();
	}

	$set = function ( $instance_id, $method, $settings ) {
		update_option( 'woocommerce_' . $method . '_' . $instance_id . '_settings', $settings );
	};

	// Free delivery first, so it is pre-selected when it applies.
	if ( empty( $have['free_shipping'] ) ) {
		$id = $zone->add_shipping_method( 'free_shipping' );
		$set( $id, 'free_shipping', array( 'title' => __( 'Free delivery (3–5 business days)', 'hemkind-core' ), 'requires' => 'min_amount', 'min_amount' => (string) $threshold, 'ignore_discounts' => 'no' ) );
	}
	$standard = 0;
	foreach ( $zone->get_shipping_methods() as $m ) {
		if ( 'flat_rate' === $m->id && 0 === stripos( $m->get_title(), 'Standard' ) ) {
			$standard = $m->get_instance_id();
		}
	}
	if ( ! $standard ) {
		$standard = $zone->add_shipping_method( 'flat_rate' );
		$set( $standard, 'flat_rate', array( 'title' => __( 'Standard (3–5 business days)', 'hemkind-core' ), 'tax_status' => 'taxable', 'cost' => '6' ) );
	}
	$express = false;
	foreach ( $zone->get_shipping_methods() as $m ) {
		if ( 'flat_rate' === $m->id && 0 === stripos( $m->get_title(), 'Express' ) ) {
			$express = true;
		}
	}
	if ( ! $express ) {
		$id = $zone->add_shipping_method( 'flat_rate' );
		$set( $id, 'flat_rate', array( 'title' => __( 'Express (1–2 business days)', 'hemkind-core' ), 'tax_status' => 'taxable', 'cost' => '12' ) );
	}
	update_option( 'hemkind_standard_rate_ids', array( (int) $standard ) );

	// Sell and ship to the US only (the zone above), so no address ends up with "no shipping options".
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'US' ) );
	update_option( 'woocommerce_ship_to_countries', '' );
	WC_Cache_Helper::get_transient_version( 'shipping', true );

	/* translators: %s: threshold */
	return sprintf( __( 'Shipping: US Standard $6 (free over $%s), Express $12, free for Circle members.', 'hemkind-core' ), number_format_i18n( $threshold ) );
}

/**
 * Newsletter welcome coupon.
 *
 * @return string
 */
function hemkind_core_store_coupon() {
	$code = hemkind_core_welcome_code();
	if ( wc_get_coupon_id_by_code( $code ) ) {
		return '';
	}
	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_description( __( 'Newsletter welcome: 15% off a first order (one use per customer).', 'hemkind-core' ) );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 15 );
	$coupon->set_individual_use( true );
	$coupon->set_usage_limit_per_user( 1 );
	$coupon->save();
	/* translators: %s: code */
	return sprintf( __( 'Coupon %s created.', 'hemkind-core' ), $code );
}

/**
 * Create / publish a page.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Content.
 * @param int    $id      Existing page to update instead (e.g. WooCommerce's draft).
 * @return int
 */
function hemkind_core_store_page( $slug, $title, $content, $id = 0 ) {
	$page = $id ? get_post( $id ) : get_page_by_path( $slug );
	if ( ! $page || 'trash' === $page->post_status ) {
		return (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			)
		);
	}
	// Replace WooCommerce/WordPress boilerplate drafts; leave pages a person already edited and published.
	if ( 'publish' !== $page->post_status ) {
		wp_update_post(
			array(
				'ID'           => $page->ID,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			)
		);
	}
	return (int) $page->ID;
}

/**
 * Wrap paragraphs/headings as blocks.
 *
 * @param array $parts List of [tag, text].
 * @return string
 */
function hemkind_core_store_blocks( $parts ) {
	$out = '';
	foreach ( $parts as $p ) {
		if ( 'h2' === $p[0] ) {
			$out .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $p[1] ) . '</h2><!-- /wp:heading -->';
		} elseif ( 'ul' === $p[0] ) {
			$out .= '<!-- wp:list --><ul class="wp-block-list">';
			foreach ( $p[1] as $li ) {
				$out .= '<!-- wp:list-item --><li>' . esc_html( $li ) . '</li><!-- /wp:list-item -->';
			}
			$out .= '</ul><!-- /wp:list -->';
		} elseif ( 'raw' === $p[0] ) {
			$out .= $p[1];
		} else {
			$out .= '<!-- wp:paragraph --><p>' . esc_html( $p[1] ) . '</p><!-- /wp:paragraph -->';
		}
	}
	return $out;
}

/**
 * Legal + contact pages, menus, sample content clean-up.
 *
 * @return string
 */
function hemkind_core_store_pages() {
	$email = function_exists( 'hemkind_option' ) ? hemkind_option( 'hemkind_support_email' ) : get_option( 'admin_email' );
	$phone = function_exists( 'hemkind_option' ) ? hemkind_option( 'hemkind_support_phone' ) : '';
	$hours = function_exists( 'hemkind_option' ) ? hemkind_option( 'hemkind_support_hours' ) : '';
	$days  = function_exists( 'hemkind_option' ) ? (int) hemkind_option( 'hemkind_return_days' ) : 60;

	$privacy = hemkind_core_store_page(
		'privacy-policy',
		__( 'Privacy policy', 'hemkind-core' ),
		hemkind_core_store_blocks(
			array(
				array( 'p', __( 'Hemkind sells adaptive clothing, and some of what you share with us — like the reason you need an easier closure — can be personal. This page explains what we collect, why, and how to have it removed.', 'hemkind-core' ) ),
				array( 'h2', __( 'What we collect', 'hemkind-core' ) ),
				array( 'ul', array( __( 'Order details: name, delivery and billing address, email, phone and what you bought.', 'hemkind-core' ), __( 'Fit consultation requests: preferred date, the needs you tick and any notes or access requirements you add.', 'hemkind-core' ), __( 'Messages you send through the contact form.', 'hemkind-core' ), __( 'Your email address if you join the newsletter.', 'hemkind-core' ), __( 'Display settings (text size, contrast, reduced motion) stored only in your browser.', 'hemkind-core' ) ) ),
				array( 'h2', __( 'How we use it', 'hemkind-core' ) ),
				array( 'p', __( 'Only to fulfil your order, arrange and run your consultation, answer your questions and — if you opt in — send the newsletter. We never sell your data and never use health-related details for advertising.', 'hemkind-core' ) ),
				array( 'h2', __( 'How long we keep it', 'hemkind-core' ) ),
				array( 'p', __( 'Order records are kept for 7 years for tax purposes. Consultation notes and messages are deleted after 24 months. You can unsubscribe from the newsletter with one click in any email.', 'hemkind-core' ) ),
				array( 'h2', __( 'Your rights', 'hemkind-core' ) ),
				/* translators: %s: email */
				array( 'p', sprintf( __( 'Ask for a copy of your data, a correction or deletion at any time by emailing %s. We answer within 30 days.', 'hemkind-core' ), $email ) ),
			)
		),
		(int) get_option( 'wp_page_for_privacy_policy' )
	);
	update_option( 'wp_page_for_privacy_policy', $privacy );

	$returns = hemkind_core_store_page(
		'returns',
		__( 'Returns & refunds', 'hemkind-core' ),
		hemkind_core_store_blocks(
			array(
				/* translators: %d: days */
				array( 'p', sprintf( __( 'Getting dressed is personal, so you get %d days to try everything at home — worn is fine.', 'hemkind-core' ), $days ) ),
				array( 'h2', __( 'How to return', 'hemkind-core' ) ),
				array( 'ul', array( __( 'Email or call us with your order number — or use the contact form.', 'hemkind-core' ), __( 'Choose a free prepaid label (print it or show a QR code) or a free courier pickup from your door.', 'hemkind-core' ), __( 'Pack the items in any bag or box. Original packaging is not needed.', 'hemkind-core' ) ) ),
				array( 'h2', __( 'Refunds', 'hemkind-core' ) ),
				array( 'p', __( 'We refund to the original payment method within 3 business days of receiving your return (bank transfers within 5). Delivery charges are refunded if the item was faulty or we sent the wrong size.', 'hemkind-core' ) ),
				array( 'h2', __( 'Exchanges', 'hemkind-core' ) ),
				array( 'p', __( 'Need a different size or closure? We send the replacement as soon as the courier collects your return, so you are never left without.', 'hemkind-core' ) ),
				array( 'h2', __( 'Exceptions', 'hemkind-core' ) ),
				array( 'p', __( 'For hygiene reasons, opened dressing aids that touch skin (such as elastic laces) can be returned only if faulty.', 'hemkind-core' ) ),
			)
		),
		(int) get_option( 'woocommerce_refund_returns_page_id' )
	);
	update_option( 'woocommerce_refund_returns_page_id', $returns );

	$terms = hemkind_core_store_page(
		'terms',
		__( 'Terms & conditions', 'hemkind-core' ),
		hemkind_core_store_blocks(
			array(
				array( 'p', __( 'These terms apply to orders placed on this website. By placing an order you agree to them.', 'hemkind-core' ) ),
				array( 'h2', __( 'Orders and prices', 'hemkind-core' ) ),
				array( 'p', __( 'Prices are shown in US dollars and include any discounts you are entitled to (for example, Hemkind Circle member pricing). We confirm every order by email. If an item turns out to be unavailable we refund you in full.', 'hemkind-core' ) ),
				array( 'h2', __( 'Payment', 'hemkind-core' ) ),
				array( 'p', __( 'Pay on delivery, or by bank transfer / invoice. Orders paid by transfer ship once payment arrives.', 'hemkind-core' ) ),
				array( 'h2', __( 'Delivery', 'hemkind-core' ) ),
				array( 'p', __( 'We deliver within the United States. Standard delivery takes 3–5 business days and Express 1–2 business days after dispatch.', 'hemkind-core' ) ),
				array( 'h2', __( 'Returns', 'hemkind-core' ) ),
				/* translators: %d: days */
				array( 'p', sprintf( __( 'You can return items within %d days. See our Returns & refunds page for details.', 'hemkind-core' ), $days ) ),
				array( 'h2', __( 'Fit consultations', 'hemkind-core' ) ),
				array( 'p', __( 'Consultations are free advice about clothing and dressing aids. They are not medical advice; please follow guidance from your own clinician.', 'hemkind-core' ) ),
				array( 'h2', __( 'Hemkind Circle', 'hemkind-core' ) ),
				array( 'p', __( 'Membership is free with a customer account. Member pricing (10% off full-price items) cannot be combined with coupon codes. We may change member benefits with 30 days’ notice.', 'hemkind-core' ) ),
			)
		)
	);
	update_option( 'woocommerce_terms_page_id', $terms );

	$contact = hemkind_core_store_page(
		'contact',
		__( 'Contact us', 'hemkind-core' ),
		hemkind_core_store_blocks(
			array(
				/* translators: 1: phone, 2: hours, 3: email */
				array( 'p', sprintf( __( 'Real people, no phone trees. Call %1$s (%2$s), email %3$s, or use the form below — tell us how you’d like us to reply.', 'hemkind-core' ), $phone, $hours, $email ) ),
				array( 'raw', '<!-- wp:html --><div id="contact-form"></div><!-- /wp:html --><!-- wp:shortcode -->[hemkind_contact]<!-- /wp:shortcode -->' ),
			)
		)
	);

	// Clean up WordPress samples.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && 'publish' === $sample->post_status ) {
		wp_trash_post( $sample->ID );
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}

	// Help menu links.
	$menu = wp_get_nav_menu_object( 'Hemkind help' );
	if ( $menu ) {
		$in = wp_list_pluck( (array) wp_get_nav_menu_items( $menu->term_id ), 'object_id' );
		foreach ( array( $returns, $contact ) as $pid ) {
			if ( $pid && ! in_array( (string) $pid, array_map( 'strval', $in ), true ) ) {
				wp_update_nav_menu_item(
					$menu->term_id,
					0,
					array(
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $pid,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}
	return __( 'Pages: Privacy, Returns & refunds, Terms and Contact published; Help menu updated; samples trashed.', 'hemkind-core' );
}

/**
 * Starter reviews.
 *
 * @return string
 */
function hemkind_core_store_reviews() {
	$reviews = array(
		array( 'magnet-oxford', 'Daniel R.', 'wearer', 5, 5, 'I have MS and buttons had become a twenty-minute job. The magnets line up on their own and it still looks like a proper shirt at work.' ),
		array( 'magnet-oxford', 'Priya S.', 'carer', 5, 5, 'Bought three for my dad after his stroke. He can close it himself with his good hand, which matters a lot to him.' ),
		array( 'magnet-oxford', 'Jo M., OT', 'clinician', 4, 5, 'I recommend these to clients with arthritis. Magnets are strong enough to stay closed but release easily. Sizes run slightly large.' ),
		array( 'seated-chino', 'Marcus T.', 'wearer', 5, 4, 'First trousers in years that don’t dig in at the front or slide down at the back in my chair. The side zips make transfers easier.' ),
		array( 'seated-chino', 'Elena V.', 'wearer', 4, 4, 'Great cut for sitting all day. I’d love a darker colour option.' ),
		array( 'side-zip-jogger', 'Hannah K.', 'wearer', 5, 5, 'Wore these over a full leg cast for six weeks. Zip all the way down means no wrestling. Soft too.' ),
		array( 'wrap-dress', 'Margaret L.', 'carer', 5, 5, 'My mum can stay seated while I dress her and she feels like herself again. The neck tabs are easy and don’t scratch.' ),
		array( 'zip-trainer', 'Sam W.', 'wearer', 5, 5, 'Fits over my AFO without removing the insole. The heel zip is genius — I can put them on one-handed.' ),
		array( 'zip-trainer', 'Dr. A. Okafor', 'clinician', 4, 4, 'Good option for patients with oedema. Wide opening, padded collar. Width runs standard, so size up for very swollen feet.' ),
		array( 'cloud-tee', 'Leo P.', 'carer', 5, 4, 'My son is autistic and refuses most tops. No labels and the seams are outside — he wears this one every day.' ),
		array( 'recovery-top', 'Grace N.', 'wearer', 5, 4, 'After shoulder surgery this was the only top I could get on without help. Nurses liked the access too.' ),
		array( 'wrap-cardigan', 'Ruth D.', 'wearer', 5, 5, 'Arthritic hands and I can close this in a second. Not itchy at all.' ),
		array( 'elastic-laces', 'Tom B.', 'wearer', 4, 5, 'Simple and they work. Took five minutes to set up, never tied a shoe since.' ),
		array( 'button-hook', 'Ayesha F., OT', 'clinician', 4, 4, 'Chunky handle is easy to grip. I give this to clients as a first dressing aid.' ),
	);
	$added = 0;
	foreach ( $reviews as $i => $r ) {
		$ids = get_posts(
			array(
				'post_type'   => 'product',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_hk_starter_key', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $r[0], // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( ! $ids ) {
			continue;
		}
		$exists = get_comments(
			array(
				'post_id'    => $ids[0],
				'meta_key'   => '_hk_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => (string) $i, // phpcs:ignore WordPress.DB.SlowDBQuery
				'count'      => true,
			)
		);
		if ( $exists ) {
			continue;
		}
		$cid = wp_insert_comment(
			array(
				'comment_post_ID'      => $ids[0],
				'comment_author'       => $r[1],
				'comment_author_email' => 'reviews+' . $i . '@example.com',
				'comment_content'      => $r[5],
				'comment_type'         => 'review',
				'comment_approved'     => 1,
				'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( 3 + $i * 4 ) * DAY_IN_SECONDS ),
				'comment_date_gmt'     => gmdate( 'Y-m-d H:i:s', time() - ( 3 + $i * 4 ) * DAY_IN_SECONDS ),
			)
		);
		if ( $cid ) {
			update_comment_meta( $cid, 'rating', $r[3] );
			update_comment_meta( $cid, 'hk_role', $r[2] );
			update_comment_meta( $cid, 'hk_ease', $r[4] );
			update_comment_meta( $cid, 'verified', 1 );
			update_comment_meta( $cid, '_hk_seed', (string) $i );
			++$added;
		}
		WC_Comments::clear_transients( $ids[0] );
	}
	delete_transient( 'hemkind_review_stats' );
	/* translators: %d: count */
	return $added ? sprintf( __( '%d starter reviews added.', 'hemkind-core' ), $added ) : '';
}

/**
 * Store options.
 *
 * @return string
 */
function hemkind_core_store_options() {
	$name = get_option( 'blogname' );
	if ( ! $name || false !== stripos( $name, 'animated' ) || false !== stripos( $name, 'adaptive clothing' ) ) {
		update_option( 'blogname', 'Hemkind' );
	}
	$set_if_empty = array(
		'woocommerce_store_address'  => '410 Seam Street',
		'woocommerce_store_city'     => 'Oakland',
		'woocommerce_store_postcode' => '94607',
		'woocommerce_email_from_name' => 'Hemkind',
	);
	foreach ( $set_if_empty as $k => $v ) {
		if ( ! get_option( $k ) || ( 'woocommerce_email_from_name' === $k && false !== stripos( (string) get_option( $k ), 'animated' ) ) ) {
			update_option( $k, $v );
		}
	}
	update_option( 'woocommerce_default_country', 'US:CA' );
	update_option( 'woocommerce_currency', 'USD' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' ); // Hemkind Circle needs open sign-up.
	update_option( 'woocommerce_registration_generate_password', 'yes' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	return __( 'Store options: name, address, account sign-up and reviews configured.', 'hemkind-core' );
}
