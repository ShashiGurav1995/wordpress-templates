<?php
/**
 * Template Name: Consultation booking
 *
 * SEO angle: booking ("low-waste home consultation", "zero-waste cleaning workshop near me").
 *
 * @package Brimloop
 */

get_header();

$brimloop_currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
$brimloop_price    = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( brimloop_opt( 'session_price' ), array( 'decimals' => 0 ) ) ) : '$' . brimloop_opt( 'session_price' );
$brimloop_faqs     = array(
	array( __( 'Is the refill-plan call really free?', 'brimloop' ), __( 'Yes. It is a relaxed 30-minute video call with no obligation to buy anything. We look at what you use now and suggest the simplest swaps, room by room.', 'brimloop' ) ),
	array( __( 'What happens at a refill bar workshop?', 'brimloop' ), __( 'You mix three cleaners of your own (surface spray, glass cleaner and a scrub) using our concentrates, and take them home in forever bottles. All materials and a cup of tea are included.', 'brimloop' ) ),
	array( __( 'Can you set up refills for our office or co-op?', 'brimloop' ), __( 'Yes. For groups of six or more we plan a shared refill station, deliver it and show everyone how it works. Choose the setup option in the form and tell us a little about your space.', 'brimloop' ) ),
	array( __( 'What if I need to cancel?', 'brimloop' ), __( 'Reply to your confirmation email at least 24 hours before and we will move or refund your booking.', 'brimloop' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php brimloop_breadcrumbs(); ?>
	<header class="landing-hero">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Low-waste home consultations', 'brimloop' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Switching to refills is easier with a plan. Book a free video call, mix your own cleaners at our refill bar, or let us set up refills for your whole team.', 'brimloop' ); ?></p>
		</div>
		<ul class="landing-facts">
			<li><?php brimloop_the_icon( 'video' ); ?><span><strong><?php esc_html_e( 'Free', 'brimloop' ); ?></strong><?php esc_html_e( '30-minute refill-plan call', 'brimloop' ); ?></span></li>
			<li><?php brimloop_the_icon( 'pin' ); ?><span><strong><?php echo esc_html( $brimloop_price ); ?></strong><?php esc_html_e( 'per person, refill bar workshop', 'brimloop' ); ?></span></li>
			<li><?php brimloop_the_icon( 'home' ); ?><span><strong><?php esc_html_e( '6–30', 'brimloop' ); ?></strong><?php esc_html_e( 'people for an office or co-op setup', 'brimloop' ); ?></span></li>
		</ul>
	</header>

	<div class="session-grid">
		<article class="session-card">
			<?php brimloop_the_icon( 'video' ); ?>
			<h2><?php esc_html_e( 'Refill-plan call', 'brimloop' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free · 30 minutes', 'brimloop' ); ?></p>
			<p><?php esc_html_e( 'Show us under your sink (cameras optional) and leave with a simple, room-by-room switching plan.', 'brimloop' ); ?></p>
		</article>
		<article class="session-card session-card--feature">
			<?php brimloop_the_icon( 'drop' ); ?>
			<h2><?php esc_html_e( 'Refill bar workshop', 'brimloop' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s per person · 1 hour', 'brimloop' ), $brimloop_price ) ); ?></p>
			<p><?php esc_html_e( 'Mix three cleaners of your own and take them home in forever bottles. Everything is provided.', 'brimloop' ); ?></p>
		</article>
		<article class="session-card">
			<?php brimloop_the_icon( 'home' ); ?>
			<h2><?php esc_html_e( 'Office & co-op setup', 'brimloop' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Groups of 6 or more', 'brimloop' ); ?></p>
			<p><?php esc_html_e( 'A shared refill station for workplaces, schools and housing co-ops, with a quick team walkthrough.', 'brimloop' ); ?></p>
		</article>
	</div>

	<section class="booking-panel" id="book" aria-labelledby="book-form-title">
		<h2 id="book-form-title"><?php esc_html_e( 'Pick a time', 'brimloop' ); ?></h2>
		<?php brimloop_render_feature( 'brimloop_booking' ); ?>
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
		<h2 id="faq-title"><?php esc_html_e( 'Booking questions', 'brimloop' ); ?></h2>
		<?php foreach ( $brimloop_faqs as $brimloop_faq ) : ?>
			<details><summary><?php echo esc_html( $brimloop_faq[0] ); ?></summary><p><?php echo esc_html( $brimloop_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
brimloop_faq_schema( $brimloop_faqs );
if ( ! brimloop_seo_plugin_active() ) {
	brimloop_print_schema(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Low-waste home cleaning consultations', 'brimloop' ),
			'serviceType' => __( 'Sustainable cleaning consultation', 'brimloop' ),
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'areaServed'  => __( 'Online and at our refill bar', 'brimloop' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Refill-plan video call', 'brimloop' ),
					'price'         => '0',
					'priceCurrency' => $brimloop_currency,
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Refill bar workshop', 'brimloop' ),
					'price'         => (string) brimloop_opt( 'session_price' ),
					'priceCurrency' => $brimloop_currency,
				),
			),
		)
	);
}
get_footer();
