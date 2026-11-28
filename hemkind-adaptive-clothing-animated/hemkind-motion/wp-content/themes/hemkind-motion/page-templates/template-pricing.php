<?php
/**
 * Template Name: Pricing, shipping & returns
 * Description: SEO landing page with live category price ranges, membership tiers, shipping and returns.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hemkind_threshold = (int) hemkind_option( 'hemkind_free_shipping' );
$hemkind_days      = (int) hemkind_option( 'hemkind_return_days' );
$hemkind_money     = function ( $amount ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0 ) ) ) : '$' . number_format_i18n( $amount );
};

/**
 * Live min/max price per category, with fallbacks for an empty store.
 */
$hemkind_fallback = array(
	'tops'          => array( 32, 68 ),
	'bottoms'       => array( 54, 78 ),
	'dresses-wraps' => array( 62, 88 ),
	'footwear'      => array( 69, 109 ),
	'outerwear'     => array( 96, 139 ),
	'accessories'   => array( 12, 46 ),
);
$hemkind_rows     = array();
foreach ( hemkind_categories() as $hemkind_slug => $hemkind_cat ) {
	$hemkind_range = $hemkind_fallback[ $hemkind_slug ];
	$hemkind_count = 0;
	if ( function_exists( 'wc_get_products' ) && term_exists( $hemkind_slug, 'product_cat' ) ) {
		$hemkind_prices = array();
		$hemkind_items  = wc_get_products( array( 'status' => 'publish', 'limit' => 200, 'category' => array( $hemkind_slug ) ) );
		foreach ( $hemkind_items as $hemkind_item ) {
			$hemkind_p = (float) $hemkind_item->get_price();
			if ( $hemkind_p > 0 ) {
				$hemkind_prices[] = $hemkind_p;
			}
		}
		if ( $hemkind_prices ) {
			$hemkind_range = array( min( $hemkind_prices ), max( $hemkind_prices ) );
			$hemkind_count = count( $hemkind_prices );
		}
	}
	$hemkind_rows[ $hemkind_slug ] = array( $hemkind_cat['label'], $hemkind_range, $hemkind_count );
}

hemkind_page_hero(
	array(
		'eyebrow' => __( 'Transparent pricing', 'hemkind' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Adaptive clothing shouldn’t cost more just because it’s easier to wear. Here’s exactly what you’ll pay — for clothes, delivery and returns.', 'hemkind' ),
		'tone'    => 'butter',
		'actions' => array( array( hemkind_shop_url(), __( 'Shop the range', 'hemkind' ), 'button--dark' ) ),
		'art'     => hemkind_illustration( 'bag', 2 ),
	)
);
?>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Price guide', 'hemkind' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'What adaptive clothing costs here', 'hemkind' ); ?></h2>
			</div>
			<p class="section-intro"><?php esc_html_e( 'Ranges update automatically from the live catalogue. Adaptive details — magnets, side zips, open backs — are included in the price, never charged as extras.', 'hemkind' ); ?></p>
		</div>
		<div class="price-guide">
			<?php foreach ( $hemkind_rows as $hemkind_slug => $hemkind_row ) : ?>
				<a class="price-row" href="<?php echo esc_url( hemkind_term_url( 'product_cat', $hemkind_slug ) ); ?>">
					<span class="price-row-name"><?php echo esc_html( $hemkind_row[0] ); ?></span>
					<span class="price-row-range"><?php echo esc_html( $hemkind_money( $hemkind_row[1][0] ) . ' – ' . $hemkind_money( $hemkind_row[1][1] ) ); ?></span>
					<span class="price-row-count"><?php echo $hemkind_row[2] ? esc_html( sprintf( /* translators: %d: count */ _n( '%d style', '%d styles', $hemkind_row[2], 'hemkind' ), $hemkind_row[2] ) ) : esc_html__( 'Guide price', 'hemkind' ); ?></span>
					<?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--cream">
	<div class="wrap">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Ways to save', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Choose how you shop', 'hemkind' ); ?></h2>
		</div>
		<div class="plan-grid">
			<div class="plan">
				<h3><?php esc_html_e( 'Everyday', 'hemkind' ); ?></h3>
				<p class="plan-price"><?php esc_html_e( 'Free', 'hemkind' ); ?></p>
				<p class="plan-sub"><?php esc_html_e( 'For anyone, no account needed', 'hemkind' ); ?></p>
				<ul class="tick-list">
					<?php /* translators: %s: amount */ ?>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( sprintf( __( 'Free delivery over %s', 'hemkind' ), $hemkind_money( $hemkind_threshold ) ) ); ?></li>
					<?php /* translators: %d: days */ ?>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( sprintf( __( '%d-day free returns', 'hemkind' ), $hemkind_days ) ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Free fit consultations', 'hemkind' ); ?></li>
				</ul>
				<a class="button" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Start shopping', 'hemkind' ); ?></a>
			</div>
			<div class="plan plan--featured">
				<span class="plan-flag"><?php esc_html_e( 'Most popular', 'hemkind' ); ?></span>
				<h3><?php esc_html_e( 'Hemkind Circle', 'hemkind' ); ?></h3>
				<p class="plan-price"><?php esc_html_e( 'Free', 'hemkind' ); ?></p>
				<p class="plan-sub"><?php esc_html_e( 'Membership with a free account', 'hemkind' ); ?></p>
				<ul class="tick-list">
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( '10% off every full-price order', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Free delivery on every order', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Shop for someone you care for from one account', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Early access to new adaptive styles', 'hemkind' ); ?></li>
				</ul>
				<a class="button button--dark" href="<?php echo esc_url( hemkind_wc_url( 'myaccount' ) ); ?>"><?php esc_html_e( 'Create a free account', 'hemkind' ); ?></a>
			</div>
			<div class="plan">
				<h3><?php esc_html_e( 'Care & clinics', 'hemkind' ); ?></h3>
				<p class="plan-price"><?php esc_html_e( 'Volume pricing', 'hemkind' ); ?></p>
				<p class="plan-sub"><?php esc_html_e( 'Care homes, OT practices, charities', 'hemkind' ); ?></p>
				<ul class="tick-list">
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Tiered discounts from 10 items', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Invoice and purchase-order payment', 'hemkind' ); ?></li>
					<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Named account manager and staff training', 'hemkind' ); ?></li>
				</ul>
				<a class="button" href="mailto:<?php echo esc_attr( antispambot( hemkind_option( 'hemkind_support_email' ) ) ); ?>"><?php esc_html_e( 'Talk to us', 'hemkind' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split split--top">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Delivery', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Shipping costs', 'hemkind' ); ?></h2>
			<div class="table-wrap">
				<table class="hk-table">
					<thead><tr><th scope="col"><?php esc_html_e( 'Service', 'hemkind' ); ?></th><th scope="col"><?php esc_html_e( 'Arrives', 'hemkind' ); ?></th><th scope="col"><?php esc_html_e( 'Cost', 'hemkind' ); ?></th></tr></thead>
					<tbody>
						<?php /* translators: %s: amount */ ?>
						<tr><th scope="row"><?php esc_html_e( 'Standard', 'hemkind' ); ?></th><td><?php esc_html_e( '3–5 business days', 'hemkind' ); ?></td><td><?php echo esc_html( $hemkind_money( 6 ) . ' · ' . sprintf( __( 'free over %s', 'hemkind' ), $hemkind_money( $hemkind_threshold ) ) ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Express', 'hemkind' ); ?></th><td><?php esc_html_e( '1–2 business days', 'hemkind' ); ?></td><td><?php echo esc_html( $hemkind_money( 12 ) ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Hemkind Circle', 'hemkind' ); ?></th><td><?php esc_html_e( '3–5 business days', 'hemkind' ); ?></td><td><?php esc_html_e( 'Free', 'hemkind' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Returns', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Returns cost nothing', 'hemkind' ); ?></h2>
			<div class="table-wrap">
				<table class="hk-table">
					<thead><tr><th scope="col"><?php esc_html_e( 'Option', 'hemkind' ); ?></th><th scope="col"><?php esc_html_e( 'How', 'hemkind' ); ?></th><th scope="col"><?php esc_html_e( 'Cost', 'hemkind' ); ?></th></tr></thead>
					<tbody>
						<tr><th scope="row"><?php esc_html_e( 'Prepaid label', 'hemkind' ); ?></th><td><?php esc_html_e( 'Print or show QR code', 'hemkind' ); ?></td><td><?php esc_html_e( 'Free', 'hemkind' ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Home pickup', 'hemkind' ); ?></th><td><?php esc_html_e( 'Courier collects from your door', 'hemkind' ); ?></td><td><?php esc_html_e( 'Free', 'hemkind' ); ?></td></tr>
						<?php /* translators: %d: days */ ?>
						<tr><th scope="row"><?php esc_html_e( 'Window', 'hemkind' ); ?></th><td><?php echo esc_html( sprintf( __( '%d days, worn is fine', 'hemkind' ), $hemkind_days ) ); ?></td><td><?php esc_html_e( 'Full refund', 'hemkind' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>

<?php hemkind_editor_content(); ?>

<section class="section section--cream">
	<div class="wrap narrow">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Questions', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Pricing FAQs', 'hemkind' ); ?></h2>
		</div>
		<?php
		hemkind_faq(
			array(
				array( __( 'Why is adaptive clothing often more expensive?', 'hemkind' ), __( 'Specialist closures and small production runs add cost. We design adaptive features into core styles and produce them at scale, so our prices sit close to standard high-street equivalents.', 'hemkind' ) ),
				array( __( 'Can I get an itemised invoice for funding, insurance or tax relief?', 'hemkind' ), __( 'Yes. Every order includes an itemised invoice in your account, and our team can add wording for care budgets or reimbursement claims. Eligibility rules vary by country and scheme.', 'hemkind' ) ),
				array( __( 'Do you price-match?', 'hemkind' ), __( 'If you find the same adaptive item cheaper from another authorised retailer, contact us within 14 days of purchase and we’ll refund the difference.', 'hemkind' ) ),
				array( __( 'Which payment methods do you accept?', 'hemkind' ), __( 'Pay on delivery (card or cash at the door), or bank transfer. Care organisations can pay by invoice with a purchase-order number.', 'hemkind' ) ),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
