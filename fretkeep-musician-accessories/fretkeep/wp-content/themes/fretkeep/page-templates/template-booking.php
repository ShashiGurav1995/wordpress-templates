<?php
/**
 * Template Name: Setup Bench booking
 *
 * SEO angle: booking ("guitar setup near me", "book a guitar restring", "guitar string gauge advice").
 *
 * @package Fretkeep
 */

get_header();

$fretkeep_money    = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
$fretkeep_restring = $fretkeep_money( fretkeep_opt( 'restring_price' ) );
$fretkeep_setup    = $fretkeep_money( fretkeep_opt( 'setup_price' ) );
$fretkeep_faqs     = array(
	array( __( 'What does a full setup include?', 'fretkeep' ), __( 'We check and adjust neck relief, string height (action), nut slots and intonation, tighten loose hardware, clean and condition the fretboard, polish the frets and fit fresh strings. It takes about an hour, or you can leave the instrument with us for the day.', 'fretkeep' ) ),
	array( __( 'Are strings included?', 'fretkeep' ), __( 'Strings are included in a full setup. For a restring, bring your own set or buy one at the bench at the shop price, and Restring Club members pay the club price.', 'fretkeep' ) ),
	array( __( 'What happens on the free video consult?', 'fretkeep' ), __( 'Fifteen minutes on a video call with one of our techs. Show us the problem, ask about gauges or picks, or get help choosing a setup. No obligation to buy anything.', 'fretkeep' ) ),
	array( __( 'Do you work on basses and ukuleles?', 'fretkeep' ), __( 'Yes. We set up electric and acoustic guitars, 4- and 5-string basses and ukuleles. Twelve-strings and classical guitars are welcome too; tell us in the booking notes.', 'fretkeep' ) ),
	array( __( 'What if I need to cancel?', 'fretkeep' ), __( 'Reply to your confirmation email at least 24 hours before and we will move or cancel your booking. Nothing is charged until the work is done.', 'fretkeep' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php fretkeep_breadcrumbs(); ?>
	<header class="landing-hero">
		<div>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'The Setup Bench is the workshop behind the shop. Bring your instrument in for a restring or a full setup, or show us the problem on a free video call.', 'fretkeep' ); ?></p>
		</div>
		<dl class="price-list price-list--compact">
			<div><dt><?php esc_html_e( 'Video gear consult', 'fretkeep' ); ?></dt><dd><?php esc_html_e( 'Free', 'fretkeep' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Restring and clean', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_restring ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Full setup', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_setup ); ?></dd></div>
		</dl>
	</header>

	<div class="session-grid">
		<article class="session-card">
			<?php fretkeep_the_icon( 'video' ); ?>
			<h2><?php esc_html_e( 'Video gear consult', 'fretkeep' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free, 15 minutes', 'fretkeep' ); ?></p>
			<p><?php esc_html_e( 'Not sure which gauge, which capo or why the G string buzzes? Show us on camera and we will talk you through it.', 'fretkeep' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'service', 'consult' ) ); ?>#book"><?php esc_html_e( 'Book a consult', 'fretkeep' ); ?></a>
		</article>
		<article class="session-card">
			<?php fretkeep_the_icon( 'strings' ); ?>
			<h2><?php esc_html_e( 'Restring and clean', 'fretkeep' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s per instrument, about 20 minutes', 'fretkeep' ), $fretkeep_restring ) ); ?></p>
			<p><?php esc_html_e( 'Fresh strings stretched and tuned, fretboard cleaned and conditioned, hardware wiped down. Wait at the bench or grab a coffee.', 'fretkeep' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'service', 'restring' ) ); ?>#book"><?php esc_html_e( 'Book a restring', 'fretkeep' ); ?></a>
		</article>
		<article class="session-card session-card--feature">
			<?php fretkeep_the_icon( 'wrench' ); ?>
			<h2><?php esc_html_e( 'Full setup', 'fretkeep' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s per instrument, strings included', 'fretkeep' ), $fretkeep_setup ) ); ?></p>
			<p><?php esc_html_e( 'Neck relief, action, nut, intonation and a fret polish, so your guitar plays easier and stays in tune up the neck.', 'fretkeep' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'service', 'setup' ) ); ?>#book"><?php esc_html_e( 'Book a setup', 'fretkeep' ); ?></a>
		</article>
	</div>

	<section class="booking-panel" id="book" aria-labelledby="book-form-title">
		<h2 id="book-form-title"><?php esc_html_e( 'Pick a time at the bench', 'fretkeep' ); ?></h2>
		<?php fretkeep_render_feature( 'fretkeep_booking' ); ?>
		<?php if ( fretkeep_opt( 'studio_address' ) ) : ?>
			<p class="booking-panel__where"><?php fretkeep_the_icon( 'pin' ); ?><?php echo esc_html( fretkeep_opt( 'studio_address' ) ); ?></p>
		<?php endif; ?>
	</section>

	<section class="faq" aria-labelledby="faq-title">
		<h2 id="faq-title"><?php esc_html_e( 'Questions players ask', 'fretkeep' ); ?></h2>
		<?php foreach ( $fretkeep_faqs as $fretkeep_faq ) : ?>
			<details>
				<summary><?php echo esc_html( $fretkeep_faq[0] ); ?></summary>
				<p><?php echo esc_html( $fretkeep_faq[1] ); ?></p>
			</details>
		<?php endforeach; ?>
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
</div>
<?php
fretkeep_faq_schema( $fretkeep_faqs );
if ( ! fretkeep_seo_plugin_active() ) {
	fretkeep_print_schema(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Guitar setup and restringing', 'fretkeep' ),
			'serviceType' => __( 'Musical instrument setup and repair', 'fretkeep' ),
			'provider'    => array(
				'@type' => 'Store',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'areaServed'  => fretkeep_opt( 'studio_address' ),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Video gear consult', 'fretkeep' ),
					'price'         => '0',
					'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Restring and clean', 'fretkeep' ),
					'price'         => (string) (int) fretkeep_opt( 'restring_price' ),
					'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Full setup', 'fretkeep' ),
					'price'         => (string) (int) fretkeep_opt( 'setup_price' ),
					'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
				),
			),
		)
	);
}
get_footer();
