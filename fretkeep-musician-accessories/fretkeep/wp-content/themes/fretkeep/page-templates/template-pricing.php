<?php
/**
 * Template Name: Prices & Restring Club
 *
 * SEO angle: pricing ("guitar setup cost", "how much are guitar strings", "guitar string subscription").
 *
 * @package Fretkeep
 */

get_header();

$fretkeep_money = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n ) ) : '$' . number_format_i18n( $n, 2 );
};
$fretkeep_off   = (float) fretkeep_opt( 'club_discount' );
$fretkeep_sets  = array();
if ( class_exists( 'WooCommerce' ) ) {
	$fretkeep_ids  = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_fk_club', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'yes', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$fretkeep_sets = array_filter(
		array_map( 'wc_get_product', $fretkeep_ids ),
		static function ( $p ) {
			return $p && $p->is_visible();
		}
	);
	usort(
		$fretkeep_sets,
		static function ( $a, $b ) {
			return (float) $a->get_price() <=> (float) $b->get_price();
		}
	);
}
$fretkeep_faqs = array(
	array( __( 'How much does a guitar setup cost?', 'fretkeep' ), sprintf( /* translators: %s: price */ __( 'A full setup at the Fretkeep Setup Bench is %s per instrument, strings included. It covers neck relief, action, nut, intonation and a fret polish.', 'fretkeep' ), $fretkeep_money( fretkeep_opt( 'setup_price' ) ) ) ),
	array( __( 'Is the Restring Club a subscription?', 'fretkeep' ), __( 'No. Nothing is charged automatically. We email you a one-click reorder link at the interval you choose, and the set goes in your cart at the club price. You check out only if you want it.', 'fretkeep' ) ),
	array( __( 'Can I change gauge in the club?', 'fretkeep' ), __( 'Yes. Stop the reminder from your email or account, then join again on the new set. Your club price applies straight away.', 'fretkeep' ) ),
	array( __( 'How much is shipping?', 'fretkeep' ), sprintf( /* translators: %s: amount */ __( 'Tracked shipping is a flat rate, and free on orders over %s. A single string set ships in a letter-size envelope.', 'fretkeep' ), $fretkeep_money( fretkeep_opt( 'free_ship' ) ) ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php fretkeep_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<h1><?php the_title(); ?></h1>
			<?php /* translators: %s: discount percent */ ?>
			<p class="lede"><?php echo esc_html( sprintf( __( 'Plain prices for strings and setups. Restring Club members save %s%% on every set they reorder, with no automatic charges.', 'fretkeep' ), number_format_i18n( $fretkeep_off ) ) ); ?></p>
		</div>
	</header>

	<?php if ( $fretkeep_sets ) : ?>
		<section class="price-section" aria-labelledby="sets-title">
			<h2 id="sets-title"><?php esc_html_e( 'String set prices', 'fretkeep' ); ?></h2>
			<div class="table-scroll">
				<table class="price-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Set', 'fretkeep' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Gauges', 'fretkeep' ); ?></th>
							<th scope="col"><?php esc_html_e( 'One-time', 'fretkeep' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Club price', 'fretkeep' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $fretkeep_sets as $fretkeep_p ) : ?>
							<?php
							$fretkeep_price = (float) wc_get_price_to_display( $fretkeep_p );
							$fretkeep_meta  = fretkeep_item_meta( $fretkeep_p->get_id() );
							?>
							<tr>
								<th scope="row"><a href="<?php echo esc_url( $fretkeep_p->get_permalink() ); ?>"><?php echo esc_html( $fretkeep_p->get_name() ); ?></a></th>
								<td><?php echo esc_html( $fretkeep_meta['choices'] ? implode( ', ', $fretkeep_meta['choices'] ) : '–' ); ?></td>
								<td><?php echo esc_html( $fretkeep_money( $fretkeep_price ) ); ?></td>
								<td class="is-best"><?php echo esc_html( $fretkeep_money( round( $fretkeep_price * ( 1 - $fretkeep_off / 100 ), 2 ) ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	<?php endif; ?>

	<section class="price-section price-section--split" aria-labelledby="bench-prices-title">
		<div>
			<h2 id="bench-prices-title"><?php esc_html_e( 'Setup Bench prices', 'fretkeep' ); ?></h2>
			<p><?php esc_html_e( 'Per instrument. Electric, acoustic, bass and ukulele all cost the same.', 'fretkeep' ); ?></p>
			<a class="button button--accent" href="<?php echo esc_url( fretkeep_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book the Setup Bench', 'fretkeep' ); ?></a>
		</div>
		<dl class="price-list">
			<div><dt><?php esc_html_e( 'Video gear consult, 15 minutes', 'fretkeep' ); ?></dt><dd><?php esc_html_e( 'Free', 'fretkeep' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Restring and clean (strings extra)', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_money( fretkeep_opt( 'restring_price' ) ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Full setup (strings included)', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_money( fretkeep_opt( 'setup_price' ) ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Engraving on picks', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_money( fretkeep_opt( 'personal_fee' ) ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Initials on handmade straps', 'fretkeep' ); ?></dt><dd><?php esc_html_e( 'Free', 'fretkeep' ); ?></dd></div>
		</dl>
	</section>

	<section class="price-section" aria-labelledby="club-how-title">
		<h2 id="club-how-title"><?php esc_html_e( 'How the Restring Club works', 'fretkeep' ); ?></h2>
		<ol class="club-steps club-steps--light">
			<?php /* translators: %s: discount percent */ ?>
			<li><strong><?php esc_html_e( 'Choose “Join the Restring Club”', 'fretkeep' ); ?></strong><span><?php echo esc_html( sprintf( __( 'On any string set. Your first order is %s%% off too.', 'fretkeep' ), number_format_i18n( $fretkeep_off ) ) ); ?></span></li>
			<li><strong><?php esc_html_e( 'Pick a reminder interval', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'Every 6, 8 or 12 weeks. We email a few days early so the new set arrives in time.', 'fretkeep' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Reorder or skip', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'One click fills your cart with the same set at the club price. Ignore the email and nothing happens.', 'fretkeep' ); ?></span></li>
		</ol>
	</section>

	<section class="price-section" aria-labelledby="includes-title">
		<h2 id="includes-title"><?php esc_html_e( 'Every order includes', 'fretkeep' ); ?></h2>
		<ul class="check-list check-list--columns">
			<?php /* translators: %s: amount */ ?>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php echo esc_html( sprintf( __( 'Free tracked shipping over %s', 'fretkeep' ), $fretkeep_money( fretkeep_opt( 'free_ship' ) ) ) ); ?></li>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( '60-day returns, even on opened string sets', 'fretkeep' ); ?></li>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Free gauge or size swaps', 'fretkeep' ); ?></li>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Lifetime cable guarantee and strap repairs', 'fretkeep' ); ?></li>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Old strings recycled when you post them back', 'fretkeep' ); ?></li>
			<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'A real person at the bench to answer questions', 'fretkeep' ); ?></li>
		</ul>
	</section>

	<section class="faq" aria-labelledby="faq-title">
		<h2 id="faq-title"><?php esc_html_e( 'Price questions', 'fretkeep' ); ?></h2>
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
get_footer();
