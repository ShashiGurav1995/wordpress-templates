<?php
/**
 * Template Name: Case Studio booking
 *
 * SEO angle: booking ("custom phone case design session", "design your own phone case online").
 *
 * @package Coverlore
 */

get_header();

$coverlore_currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
$coverlore_price    = function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( coverlore_opt( 'session_price' ), array( 'decimals' => 0 ) ) ) : '$' . coverlore_opt( 'session_price' );
$coverlore_faqs     = array(
	array( __( 'Is the design session really free?', 'coverlore' ), __( 'Yes. It is a relaxed 20-minute video call with no obligation to buy. Bring a photo, an idea or nothing at all, and we sketch options with you on screen.', 'coverlore' ) ),
	array( __( 'What happens at a studio print night?', 'coverlore' ), __( 'You design your case with our team, watch it print, and take it home the same evening. Your case, snacks and all materials are included in the ticket.', 'coverlore' ) ),
	array( __( 'Can you make cases for our team, club or event?', 'coverlore' ), __( 'Yes. For 10 or more cases we design one look that works across every phone model, send proofs and ship everything together. Choose the team option in the form.', 'coverlore' ) ),
	array( __( 'What if I need to cancel?', 'coverlore' ), __( 'Reply to your confirmation email at least 24 hours before and we will move or refund your booking.', 'coverlore' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php coverlore_breadcrumbs(); ?>
	<header class="landing-hero">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Case Studio', 'coverlore' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Bring your idea, your favourite photo or no clue at all. Design one-to-one on a free video call, make your own at a studio print night, or kit out a whole team.', 'coverlore' ); ?></p>
		</div>
		<ul class="landing-facts">
			<li><?php coverlore_the_icon( 'video' ); ?><span><strong><?php esc_html_e( 'Free', 'coverlore' ); ?></strong><?php esc_html_e( '20-minute design session', 'coverlore' ); ?></span></li>
			<li><?php coverlore_the_icon( 'pin' ); ?><span><strong><?php echo esc_html( $coverlore_price ); ?></strong><?php esc_html_e( 'per person, studio print night', 'coverlore' ); ?></span></li>
			<li><?php coverlore_the_icon( 'gift' ); ?><span><strong><?php esc_html_e( '10–50', 'coverlore' ); ?></strong><?php esc_html_e( 'cases for teams, clubs and events', 'coverlore' ); ?></span></li>
		</ul>
	</header>

	<div class="session-grid">
		<article class="session-card">
			<?php coverlore_the_icon( 'video' ); ?>
			<h2><?php esc_html_e( 'Design session', 'coverlore' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free · 20 minutes', 'coverlore' ); ?></p>
			<p><?php esc_html_e( 'Share your screen or a photo, and we mock up two or three designs on your exact phone while we talk.', 'coverlore' ); ?></p>
		</article>
		<article class="session-card session-card--feature">
			<?php coverlore_the_icon( 'pen' ); ?>
			<h2><?php esc_html_e( 'Studio print night', 'coverlore' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s per person · 90 minutes', 'coverlore' ), $coverlore_price ) ); ?></p>
			<p><?php esc_html_e( 'Design your case with our team, watch it print and take it home the same evening. Your case is included.', 'coverlore' ); ?></p>
		</article>
		<article class="session-card">
			<?php coverlore_the_icon( 'gift' ); ?>
			<h2><?php esc_html_e( 'Team & event cases', 'coverlore' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( '10 cases or more', 'coverlore' ); ?></p>
			<p><?php esc_html_e( 'One design across every phone model for teams, clubs, weddings and launches, with proofs before we print.', 'coverlore' ); ?></p>
		</article>
	</div>

	<section class="booking-panel" id="book" aria-labelledby="book-form-title">
		<h2 id="book-form-title"><?php esc_html_e( 'Pick a time', 'coverlore' ); ?></h2>
		<?php coverlore_render_feature( 'coverlore_booking' ); ?>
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
		<h2 id="faq-title"><?php esc_html_e( 'Booking questions', 'coverlore' ); ?></h2>
		<?php foreach ( $coverlore_faqs as $coverlore_faq ) : ?>
			<details><summary><?php echo esc_html( $coverlore_faq[0] ); ?></summary><p><?php echo esc_html( $coverlore_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
coverlore_faq_schema( $coverlore_faqs );
if ( ! coverlore_seo_plugin_active() ) {
	coverlore_print_schema(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Custom phone case design sessions', 'coverlore' ),
			'serviceType' => __( 'Custom phone case design', 'coverlore' ),
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'areaServed'  => __( 'Online and at the Coverlore studio', 'coverlore' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Video design session', 'coverlore' ),
					'price'         => '0',
					'priceCurrency' => $coverlore_currency,
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Studio print night', 'coverlore' ),
					'price'         => (string) coverlore_opt( 'session_price' ),
					'priceCurrency' => $coverlore_currency,
				),
			),
		)
	);
}
get_footer();
