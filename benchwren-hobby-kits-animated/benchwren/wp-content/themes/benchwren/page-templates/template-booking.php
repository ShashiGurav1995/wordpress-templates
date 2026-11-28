<?php
/**
 * Template Name: Build-along booking
 *
 * SEO angle: booking ("hobby kit workshop near me", "online model building class").
 *
 * @package Benchwren
 */

get_header();

$benchwren_currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
$benchwren_price    = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( benchwren_opt( 'session_price' ), array( 'decimals' => 0 ) ) ) : '$' . benchwren_opt( 'session_price' );
$benchwren_faqs     = array(
	array( __( 'Is the online build-along really free?', 'benchwren' ), __( 'Yes. Every kit includes a seat at a live online group session for that kit. Book it with the email you used at checkout.', 'benchwren' ) ),
	array( __( 'What do I need for an online session?', 'benchwren' ), __( 'Your kit, the tools listed on the product page, a laptop or tablet with a camera, and a well-lit table. We email the joining link once your seat is confirmed.', 'benchwren' ) ),
	array( __( 'Can I bring friends to a bench night?', 'benchwren' ), __( 'Yes. Book up to six seats at once. For larger groups, choose a private workshop and we will tailor the kit and date.', 'benchwren' ) ),
	array( __( 'What if I need to cancel?', 'benchwren' ), __( 'Reply to your confirmation email at least 24 hours before the session and we will move or refund your seat.', 'benchwren' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php benchwren_breadcrumbs(); ?>
	<header class="landing-hero">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Build-along sessions', 'benchwren' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Build your kit with a designer at your side: live online group sessions, cosy bench nights at our studio, or a private workshop for your team or party.', 'benchwren' ); ?></p>
		</div>
		<ul class="landing-facts">
			<li><?php benchwren_the_icon( 'video' ); ?><span><strong><?php esc_html_e( 'Free', 'benchwren' ); ?></strong><?php esc_html_e( 'online with every kit', 'benchwren' ); ?></span></li>
			<li><?php benchwren_the_icon( 'pin' ); ?><span><strong><?php echo esc_html( $benchwren_price ); ?></strong><?php esc_html_e( 'per seat, in studio', 'benchwren' ); ?></span></li>
			<li><?php benchwren_the_icon( 'clock' ); ?><span><strong><?php esc_html_e( '2.5 hrs', 'benchwren' ); ?></strong><?php esc_html_e( 'per session', 'benchwren' ); ?></span></li>
		</ul>
	</header>

	<div class="session-grid">
		<article class="session-card">
			<?php benchwren_the_icon( 'video' ); ?>
			<h2><?php esc_html_e( 'Online build-along', 'benchwren' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free with your kit', 'benchwren' ); ?></p>
			<p><?php esc_html_e( 'A live group call with the kit designer. Cameras optional, questions encouraged.', 'benchwren' ); ?></p>
		</article>
		<article class="session-card session-card--feature">
			<?php benchwren_the_icon( 'pin' ); ?>
			<h2><?php esc_html_e( 'Studio bench night', 'benchwren' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s per seat', 'benchwren' ), $benchwren_price ) ); ?></p>
			<p><?php esc_html_e( 'Bring your kit (or buy one there). Tools, lamps, tea and a maker to help are provided.', 'benchwren' ); ?></p>
		</article>
		<article class="session-card">
			<?php benchwren_the_icon( 'gift' ); ?>
			<h2><?php esc_html_e( 'Private workshop', 'benchwren' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Groups of 6 or more', 'benchwren' ); ?></p>
			<p><?php esc_html_e( 'Birthdays, team socials and clubs. We choose a kit for the group and run it online or in studio.', 'benchwren' ); ?></p>
		</article>
	</div>

	<section class="booking-panel" id="book" aria-labelledby="book-form-title">
		<h2 id="book-form-title"><?php esc_html_e( 'Book your seat', 'benchwren' ); ?></h2>
		<?php benchwren_render_feature( 'benchwren_booking' ); ?>
	</section>

	<?php
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) {
			echo '<div class="entry-content">';
			the_content();
			echo '</div>';
		}
	endwhile;
	?>

	<section class="faq" aria-labelledby="faq-title">
		<h2 id="faq-title"><?php esc_html_e( 'Session questions', 'benchwren' ); ?></h2>
		<?php foreach ( $benchwren_faqs as $benchwren_faq ) : ?>
			<details><summary><?php echo esc_html( $benchwren_faq[0] ); ?></summary><p><?php echo esc_html( $benchwren_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
benchwren_faq_schema( $benchwren_faqs );
if ( ! benchwren_seo_plugin_active() ) {
	benchwren_print_schema(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Hobby kit build-along sessions', 'benchwren' ),
			'serviceType' => __( 'Craft workshop', 'benchwren' ),
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'areaServed'  => __( 'Online and in studio', 'benchwren' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Online build-along (included with a kit)', 'benchwren' ),
					'price'         => '0',
					'priceCurrency' => $benchwren_currency,
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Studio bench night', 'benchwren' ),
					'price'         => (string) benchwren_opt( 'session_price' ),
					'priceCurrency' => $benchwren_currency,
				),
			),
		)
	);
}
get_footer();
