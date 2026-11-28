<?php
/**
 * Launch setup: shipping zones, payments, legal + contact pages, menus and account
 * options. Idempotent — safe to re-run from Lullhaven → Store setup → "Finish launch setup".
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run every launch step.
 *
 * @return string[] Log lines.
 */
function lhc_setup_store() {
	$log = array();
	if ( ! lhc_wc_active() ) {
		return array( __( 'WooCommerce is not active — nothing done.', 'lullhaven-core' ) );
	}
	$log = array_merge( $log, lhc_setup_identity(), lhc_setup_shipping(), lhc_setup_payments(), lhc_setup_pages(), lhc_setup_menus(), lhc_setup_accounts() );
	update_option( 'lhc_store_setup_done', time(), false );
	return $log;
}

/**
 * Store name without the "Animated" build suffix.
 *
 * @return string[]
 */
function lhc_setup_identity() {
	$log  = array();
	$name = get_option( 'blogname' );
	if ( false !== stripos( $name, 'animated' ) || '' === trim( $name ) ) {
		update_option( 'blogname', 'Lullhaven Baby-Safe Home' );
		$log[] = 'Site title set to “Lullhaven Baby-Safe Home”.';
	}
	if ( '' === trim( (string) get_option( 'blogdescription' ) ) ) {
		update_option( 'blogdescription', 'Safety-checked essentials for the nursery and beyond' );
		$log[] = 'Tagline added.';
	}
	return $log;
}

/**
 * Shipping: US zone (flat + free over the theme's threshold) and a rest-of-world rate.
 *
 * @return string[]
 */
function lhc_setup_shipping() {
	$log       = array();
	$threshold = (float) get_theme_mod( 'lh_free_ship_threshold', 75 );
	$threshold = $threshold > 0 ? $threshold : 75;

	$us = null;
	foreach ( WC_Shipping_Zones::get_zones() as $z ) {
		if ( 'United States' === $z['zone_name'] ) {
			$us = new WC_Shipping_Zone( $z['id'] );
		}
	}
	if ( ! $us ) {
		$us = new WC_Shipping_Zone();
		$us->set_zone_name( 'United States' );
		$us->set_zone_order( 1 );
		$us->add_location( 'US', 'country' );
		$us->save();
		$log[] = 'Created shipping zone “United States”.';
	}
	$have = array();
	foreach ( $us->get_shipping_methods() as $m ) {
		$have[ $m->id ] = true;
	}
	if ( empty( $have['flat_rate'] ) ) {
		$iid = $us->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $iid . '_settings',
			array(
				'title'      => 'Standard tracked shipping (3–5 days)',
				'tax_status' => 'taxable',
				'cost'       => '6.95',
			)
		);
		$log[] = 'US: Standard shipping $6.95.';
	}
	if ( empty( $have['free_shipping'] ) ) {
		$iid = $us->add_shipping_method( 'free_shipping' );
		update_option(
			'woocommerce_free_shipping_' . $iid . '_settings',
			array(
				'title'            => 'Free tracked shipping',
				'requires'         => 'min_amount',
				'min_amount'       => wc_format_decimal( $threshold ),
				'ignore_discounts' => 'no',
			)
		);
		$log[] = sprintf( 'US: Free shipping over $%s (matches the cart progress bar).', $threshold );
	}

	$rest = new WC_Shipping_Zone( 0 );
	if ( ! $rest->get_shipping_methods() ) {
		$iid = $rest->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $iid . '_settings',
			array(
				'title'      => 'International tracked shipping',
				'tax_status' => 'taxable',
				'cost'       => '24.00',
			)
		);
		$log[] = 'Rest of world: International shipping $24.';
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
	return $log;
}

/**
 * Payments: keep Cash on delivery for testing, add Direct bank transfer.
 *
 * @return string[]
 */
function lhc_setup_payments() {
	$log = array();
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	if ( 'yes' !== ( $cod['enabled'] ?? '' ) ) {
		$cod['enabled'] = 'yes';
		$cod['title']   = $cod['title'] ?? 'Cash on delivery';
		update_option( 'woocommerce_cod_settings', $cod );
		$log[] = 'Enabled Cash on delivery.';
	}
	$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
	if ( 'yes' !== ( $bacs['enabled'] ?? '' ) ) {
		update_option(
			'woocommerce_bacs_settings',
			array_merge(
				$bacs,
				array(
					'enabled'      => 'yes',
					'title'        => 'Direct bank transfer',
					'description'  => 'Pay by bank transfer. Use your order number as the reference — we ship as soon as the payment clears.',
					'instructions' => 'Please use your order number as the payment reference. Your order ships as soon as the funds clear (usually 1–2 business days).',
				)
			)
		);
		$log[] = 'Enabled Direct bank transfer (add your account details in WooCommerce → Settings → Payments).';
	}
	return $log;
}

/**
 * Create or publish a page by slug.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Block content.
 * @param array  $log     Log (by ref).
 * @return int Page ID.
 */
function lhc_setup_ensure_page( $slug, $title, $content, &$log ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'trash' !== $page->post_status ) {
		if ( 'publish' !== $page->post_status ) {
			wp_update_post(
				array(
					'ID'          => $page->ID,
					'post_status' => 'publish',
				)
			);
			$log[] = sprintf( 'Published “%s”.', $title );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		$log[] = sprintf( 'Created page “%s”.', $title );
		return (int) $id;
	}
	return 0;
}

/**
 * Block-markup helpers.
 *
 * @param string $text Heading.
 * @return string
 */
function lhc_b_h( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
}

/**
 * Paragraph block.
 *
 * @param string $html Inline HTML.
 * @return string
 */
function lhc_b_p( $html ) {
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Legal + contact pages.
 *
 * @return string[]
 */
function lhc_setup_pages() {
	$log   = array();
	$name  = 'Lullhaven';
	$email = get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) );

	$privacy = lhc_b_p( '<em>Last updated: ' . esc_html( wp_date( 'F j, Y' ) ) . '. Please review this template with your own advisor before launch.</em>' )
		. lhc_b_h( 'What we collect' )
		. lhc_b_p( 'When you order, we collect your name, delivery and billing address, email, phone number and order details so we can ship your order, keep you updated and handle returns. Card payments are handled by our payment provider; we never see or store full card numbers.' )
		. lhc_b_p( 'When you book a free safety consult, we store your name, contact details, preferred date and time, your baby’s stage and any notes you share, so a specialist can prepare and contact you. When you message us, we store your message so we can reply. When you join our newsletter, we store your email address and when you joined.' )
		. lhc_b_h( 'How we use it' )
		. lhc_b_p( 'Only to run the store and the services you asked for: fulfilling orders, order and tracking emails, consult confirmations, answering messages and — if you subscribed — one monthly email. We never sell your data or share it for advertising.' )
		. lhc_b_h( 'Reviews' )
		. lhc_b_p( 'If you leave a product review, your first name, rating, review text and the age range you choose are shown publicly next to the product.' )
		. lhc_b_h( 'Cookies' )
		. lhc_b_p( 'We use essential cookies for your cart, checkout and account, and your browser’s local storage to remember products you add to “Compare”. We don’t use advertising cookies.' )
		. lhc_b_h( 'How long we keep it' )
		. lhc_b_p( 'Order records are kept as long as tax law requires. Consult requests and messages are kept for up to two years. Newsletter details are kept until you unsubscribe — every email has a one-click unsubscribe link.' )
		. lhc_b_h( 'Your rights' )
		. lhc_b_p( 'You can ask for a copy of your data, or for it to be corrected or deleted, at any time by emailing <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>. We’ll respond within 30 days.' );

	$terms = lhc_b_p( '<em>Last updated: ' . esc_html( wp_date( 'F j, Y' ) ) . '. Please review this template with your own advisor before launch.</em>' )
		. lhc_b_h( 'Orders and pricing' )
		. lhc_b_p( 'Prices are shown in US dollars and include any discounts shown at checkout. Your order is a request to buy; we confirm it by email when it is accepted. If an item is unavailable or mispriced, we’ll contact you before charging or shipping.' )
		. lhc_b_h( 'Shipping' )
		. lhc_b_p( 'We ship with tracked delivery. Delivery estimates are shown at checkout and on our <a href="' . esc_url( home_url( '/shipping-returns/' ) ) . '">Shipping &amp; Returns</a> page.' )
		. lhc_b_h( 'Returns' )
		. lhc_b_p( 'Unused items in their original packaging can be returned within 60 days. For hygiene reasons, opened feeding, bath and personal-care items can only be returned if faulty.' )
		. lhc_b_h( 'Product safety' )
		. lhc_b_p( 'Every product page shows the age range, safety standards and care guidance in its Safety Passport. Always follow the manufacturer’s instructions and age guidance, and supervise children when they use any product. If you believe a product is unsafe, stop using it and contact us right away.' )
		. lhc_b_h( 'Safety consults' )
		. lhc_b_p( 'Free safety consults give general product-safety and babyproofing guidance. They are not medical advice and do not replace guidance from your pediatrician or a certified child passenger safety technician.' )
		. lhc_b_h( 'Contact' )
		. lhc_b_p( 'Questions about these terms? <a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact us</a> or email <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>.' );

	$contact = lhc_b_p( 'Questions about an order, a product or something in your home? Our small team of parents and safety specialists reads every message and usually replies within one business day.' )
		. "<!-- wp:shortcode -->\n[lullhaven_contact]\n<!-- /wp:shortcode -->\n\n"
		. lhc_b_h( 'Prefer to talk it through?' )
		. lhc_b_p( '<a href="' . esc_url( lhc_booking_page_url() ) . '">Book a free 20-minute safety consult</a> — we’ll look at your nursery or home with you on a video call.' );

	$privacy_id = lhc_setup_ensure_page( 'privacy-policy', 'Privacy Policy', $privacy, $log );
	$terms_id   = lhc_setup_ensure_page( 'terms', 'Terms & Conditions', $terms, $log );
	lhc_setup_ensure_page( 'contact', 'Contact us', $contact, $log );

	if ( $privacy_id && (int) get_option( 'wp_page_for_privacy_policy' ) !== $privacy_id ) {
		update_option( 'wp_page_for_privacy_policy', $privacy_id );
		$log[] = 'Privacy page linked in Settings → Privacy (checkout shows it).';
	}
	if ( $terms_id && (int) get_option( 'woocommerce_terms_page_id' ) !== $terms_id ) {
		update_option( 'woocommerce_terms_page_id', $terms_id );
		$log[] = 'Terms page linked — checkout now asks shoppers to accept it.';
	}

	// WooCommerce's sample "Refund and Returns Policy" draft duplicates Shipping & Returns.
	$refund = get_page_by_path( 'refund_returns' );
	if ( $refund && 'draft' === $refund->post_status && get_page_by_path( 'shipping-returns' ) ) {
		wp_trash_post( $refund->ID );
		$log[] = 'Moved the unused WooCommerce sample returns draft to the trash.';
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && 'publish' === $sample->post_status ) {
		wp_trash_post( $sample->ID );
		$log[] = 'Trashed “Sample Page”.';
	}
	return $log;
}

/**
 * Menu fixes: Shop all → Shop page object; Contact in the Help column.
 *
 * @return string[]
 */
function lhc_setup_menus() {
	$log  = array();
	$main = wp_get_nav_menu_object( 'Lullhaven — Main' );
	$shop = wc_get_page_id( 'shop' );
	if ( $main && $shop > 0 ) {
		foreach ( (array) wp_get_nav_menu_items( $main->term_id ) as $item ) {
			if ( 'custom' === $item->type && 'Shop all' === $item->title ) {
				wp_update_nav_menu_item(
					$main->term_id,
					$item->ID,
					array(
						'menu-item-title'     => 'Shop all',
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $shop,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $item->menu_order,
					)
				);
				$log[] = '“Shop all” now links to the Shop page (survives permalink changes).';
			}
		}
	}

	$help    = wp_get_nav_menu_object( 'Lullhaven — Footer Help' );
	$contact = get_page_by_path( 'contact' );
	if ( $help && $contact ) {
		$linked = false;
		foreach ( (array) wp_get_nav_menu_items( $help->term_id ) as $item ) {
			if ( (int) $item->object_id === (int) $contact->ID ) {
				$linked = true;
			}
		}
		if ( ! $linked ) {
			wp_update_nav_menu_item(
				$help->term_id,
				0,
				array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $contact->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
			$log[] = 'Added “Contact us” to the footer Help menu.';
		}
	}
	return $log;
}

/**
 * Accounts: let shoppers create an account at checkout / My account.
 *
 * @return string[]
 */
function lhc_setup_accounts() {
	$log  = array();
	$want = array(
		'woocommerce_enable_guest_checkout'                 => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'         => 'yes',
		'woocommerce_registration_generate_password'        => 'yes',
	);
	foreach ( $want as $k => $v ) {
		if ( get_option( $k ) !== $v ) {
			update_option( $k, $v );
			$log[] = 'Set ' . $k . ' = ' . $v . '.';
		}
	}
	return $log;
}

/**
 * When free shipping unlocks, don't also offer the paid flat rate in that zone.
 */
add_filter(
	'woocommerce_package_rates',
	function ( $rates ) {
		$free = array_filter(
			$rates,
			function ( $r ) {
				return 'free_shipping' === $r->get_method_id();
			}
		);
		if ( ! $free ) {
			return $rates;
		}
		return array_filter(
			$rates,
			function ( $r ) {
				return 'flat_rate' !== $r->get_method_id();
			}
		);
	},
	100
);

/**
 * Admin card + handler.
 */
add_action(
	'lhc_setup_page_cards',
	function () {
		$done = (int) get_option( 'lhc_store_setup_done' );
		?>
		<div class="card" style="max-width:none">
			<h2><?php esc_html_e( 'Finish launch setup', 'lullhaven-core' ); ?></h2>
			<p><?php esc_html_e( 'Adds US + international shipping (free over your progress-bar threshold), enables bank transfer, creates Privacy, Terms and Contact pages and links them to checkout and the footer, and turns on account sign-up at checkout. Safe to run again — existing settings are kept.', 'lullhaven-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><span class="dashicons dashicons-yes-alt" style="color:#24564f"></span> <?php echo esc_html( sprintf( __( 'Last run %s.', 'lullhaven-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $done ) ) ); ?></p>
			<?php endif; ?>
			<?php if ( 'setup' === ( isset( $_GET['lhc_msg'] ) ? sanitize_key( wp_unslash( $_GET['lhc_msg'] ) ) : '' ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<ul style="list-style:disc;margin-left:20px">
					<?php foreach ( (array) get_transient( 'lhc_setup_log' ) as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="lhc_setup_store">
				<?php wp_nonce_field( 'lhc_setup_store' ); ?>
				<?php submit_button( $done ? __( 'Run again', 'lullhaven-core' ) : __( 'Finish launch setup', 'lullhaven-core' ), 'primary', 'submit', false ); ?>
			</form>
			<h3><?php esc_html_e( 'Customer data', 'lullhaven-core' ); ?></h3>
			<p>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=lhc-consults' ) ); ?>"><?php esc_html_e( 'Consults', 'lullhaven-core' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=lhc-messages' ) ); ?>"><?php esc_html_e( 'Messages', 'lullhaven-core' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=lhc-subscribers' ) ); ?>"><?php esc_html_e( 'Subscribers', 'lullhaven-core' ); ?></a>
			</p>
		</div>
		<?php
	}
);

add_action(
	'admin_post_lhc_setup_store',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lullhaven-core' ), 403 );
		}
		check_admin_referer( 'lhc_setup_store' );
		$log = lhc_setup_store();
		set_transient( 'lhc_setup_log', $log ? $log : array( __( 'Everything was already set up — no changes needed.', 'lullhaven-core' ) ), 300 );
		wp_safe_redirect( admin_url( 'admin.php?page=lullhaven&lhc_msg=setup' ) );
		exit;
	}
);
