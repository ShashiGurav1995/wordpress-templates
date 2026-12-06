<?php
/**
 * Home page.
 *
 * @package Fretkeep
 */

get_header();

$fretkeep_has_wc = class_exists( 'WooCommerce' );
$fretkeep_cats   = fretkeep_default_categories();
$fretkeep_money  = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => floor( $n ) == $n ? 0 : 2 ) ) ) : '$' . $n; // phpcs:ignore Universal.Operators.StrictComparisons
};
$fretkeep_club   = (int) fretkeep_opt( 'club_discount' );
?>

<section class="hero" aria-labelledby="hero-title">
	<div class="container hero__inner">
		<?php $fretkeep_hero_img = fretkeep_theme_image( 'hero.jpg', __( 'String sets, picks, a coiled string and a clip-on tuner laid out next to a guitar neck', 'fretkeep' ), 1600, 1100, 'hero__img', false ); ?>
		<?php if ( $fretkeep_hero_img ) : ?>
			<figure class="hero__photo"><?php echo $fretkeep_hero_img; // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
		<?php endif; ?>
		<h1 id="hero-title" class="hero__title"><?php echo esc_html( fretkeep_opt( 'hero_title' ) ); ?></h1>
		<div class="hero__side">
			<p class="hero__text"><?php echo esc_html( fretkeep_opt( 'hero_text' ) ); ?></p>
			<div class="button-row">
				<a class="button button--accent button--lg" href="<?php echo esc_url( fretkeep_category_url( 'strings' ) ); ?>"><?php esc_html_e( 'Shop strings', 'fretkeep' ); ?></a>
				<a class="button button--ghost button--lg" href="<?php echo esc_url( fretkeep_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a setup', 'fretkeep' ); ?></a>
			</div>
		</div>
	</div>

	<nav class="fretboard" aria-label="<?php esc_attr_e( 'Shop by category', 'fretkeep' ); ?>">
		<div class="fretboard__neck">
			<span class="fretboard__nut" aria-hidden="true"></span>
			<span class="fretboard__dots" aria-hidden="true"><i></i><i></i><i></i><i class="is-double"></i></span>
			<ul class="fretboard__strings">
				<?php
				foreach ( fretkeep_string_rack() as $fretkeep_slug => $fretkeep_gauge ) :
					if ( ! isset( $fretkeep_cats[ $fretkeep_slug ] ) ) {
						continue;
					}
					$fretkeep_count = fretkeep_category_count( $fretkeep_slug );
					?>
					<li class="fret-string<?php echo $fretkeep_gauge >= 17 ? ' is-wound' : ''; ?>" style="--gauge:<?php echo (int) $fretkeep_gauge; ?>">
						<a href="<?php echo esc_url( fretkeep_category_url( $fretkeep_slug ) ); ?>">
							<span class="fret-string__gauge" aria-hidden="true"><?php echo esc_html( '.0' . str_pad( (string) (int) $fretkeep_gauge, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="fret-string__wire" aria-hidden="true"></span>
							<span class="fret-string__name"><?php echo esc_html( $fretkeep_cats[ $fretkeep_slug ][0] ); ?></span>
							<?php if ( $fretkeep_count ) : ?>
								<?php /* translators: %d: number of products */ ?>
								<span class="fret-string__count"><?php echo esc_html( sprintf( _n( '%d product', '%d products', $fretkeep_count, 'fretkeep' ), $fretkeep_count ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<p class="fretboard__caption container"><?php esc_html_e( 'Gauges of a standard 10–46 electric set, low E at the top.', 'fretkeep' ); ?> <a href="<?php echo esc_url( fretkeep_shop_url() ); ?>"><?php esc_html_e( 'See every category', 'fretkeep' ); ?></a></p>
	</nav>
</section>

<section class="section" aria-labelledby="instruments-title">
	<div class="container">
		<div class="section-head">
			<h2 id="instruments-title"><?php esc_html_e( 'What do you play?', 'fretkeep' ); ?></h2>
			<p><?php esc_html_e( 'Everything in the shop is tagged by instrument, so you only see what fits.', 'fretkeep' ); ?></p>
		</div>
		<ul class="instrument-grid">
			<?php foreach ( fretkeep_instruments() as $fretkeep_slug => $fretkeep_inst ) : ?>
				<li class="instrument-tile">
					<a href="<?php echo esc_url( fretkeep_instrument_url( $fretkeep_slug ) ); ?>">
						<span class="instrument-tile__art">
							<?php
							$fretkeep_tile = fretkeep_theme_image( 'instrument-' . $fretkeep_inst[2] . '.jpg', '', 900, 900 );
							echo $fretkeep_tile ? $fretkeep_tile : fretkeep_art( $fretkeep_inst[2] ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</span>
						<span class="instrument-tile__name"><?php echo esc_html( $fretkeep_inst[0] ); ?></span>
						<span class="instrument-tile__blurb"><?php echo esc_html( $fretkeep_inst[1] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php if ( $fretkeep_has_wc ) : ?>
	<section class="section section--tight" aria-labelledby="best-title">
		<div class="container">
			<div class="section-head">
				<h2 id="best-title"><?php esc_html_e( 'What players reorder most', 'fretkeep' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', fretkeep_shop_url() ) ); ?>"><?php esc_html_e( 'All best sellers', 'fretkeep' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="4" columns="4" orderby="popularity"]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
<?php endif; ?>

<section class="club-band" aria-labelledby="club-title">
	<div class="container club-band__inner">
		<div class="club-band__intro">
			<h2 id="club-title"><?php esc_html_e( 'The Restring Club', 'fretkeep' ); ?></h2>
			<?php /* translators: %d: discount percent */ ?>
			<p><?php echo esc_html( sprintf( __( 'Fresh strings when you need them, %d%% off every set, and no subscription charges. We just remind you, and you decide.', 'fretkeep' ), $fretkeep_club ) ); ?></p>
			<a class="button button--accent" href="<?php echo esc_url( add_query_arg( 'club', '1', fretkeep_category_url( 'strings' ) ) ); ?>"><?php esc_html_e( 'Choose your set', 'fretkeep' ); ?></a>
		</div>
		<ol class="club-steps">
			<li><strong><?php esc_html_e( 'Pick your set and gauge', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'Choose “Join the Restring Club” on any string set.', 'fretkeep' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Choose how often', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'Every 6, 8 or 12 weeks, depending on how much you play.', 'fretkeep' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Reorder in one click', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'We email a link that puts the same set in your cart at the club price.', 'fretkeep' ); ?></span></li>
		</ol>
	</div>
</section>

<?php
$fretkeep_lists = array();
if ( $fretkeep_has_wc ) {
	foreach ( fretkeep_player_lists() as $fretkeep_list ) {
		$fretkeep_items = array();
		foreach ( $fretkeep_list['skus'] as $fretkeep_sku ) {
			$fretkeep_pid = wc_get_product_id_by_sku( $fretkeep_sku );
			$fretkeep_p   = $fretkeep_pid ? wc_get_product( $fretkeep_pid ) : null;
			if ( $fretkeep_p && $fretkeep_p->is_visible() ) {
				$fretkeep_items[] = $fretkeep_p;
			}
		}
		if ( count( $fretkeep_items ) >= 2 ) {
			$fretkeep_list['items'] = $fretkeep_items;
			$fretkeep_lists[]       = $fretkeep_list;
		}
	}
}
if ( $fretkeep_lists ) :
	?>
	<section class="section" aria-labelledby="lists-title">
		<div class="container">
			<div class="section-head">
				<h2 id="lists-title"><?php esc_html_e( 'Setlists from players', 'fretkeep' ); ?></h2>
				<p><?php esc_html_e( 'Short kits put together by working musicians and teachers.', 'fretkeep' ); ?></p>
			</div>
			<div class="setlist-grid">
				<?php foreach ( $fretkeep_lists as $fretkeep_list ) : ?>
					<?php
					$fretkeep_total = 0;
					foreach ( $fretkeep_list['items'] as $fretkeep_p ) {
						$fretkeep_total += (float) wc_get_price_to_display( $fretkeep_p );
					}
					?>
					<article class="setlist">
						<h3><?php echo esc_html( $fretkeep_list['title'] ); ?></h3>
						<p class="setlist__by"><?php echo esc_html( $fretkeep_list['by'] ); ?></p>
						<p><?php echo esc_html( $fretkeep_list['blurb'] ); ?></p>
						<ol class="setlist__items">
							<?php foreach ( $fretkeep_list['items'] as $fretkeep_p ) : ?>
								<li><a href="<?php echo esc_url( $fretkeep_p->get_permalink() ); ?>"><?php echo esc_html( $fretkeep_p->get_name() ); ?></a><span><?php echo esc_html( wp_strip_all_tags( wc_price( wc_get_price_to_display( $fretkeep_p ) ) ) ); ?></span></li>
							<?php endforeach; ?>
						</ol>
						<p class="setlist__total"><span><?php esc_html_e( 'Kit total', 'fretkeep' ); ?></span><strong><?php echo esc_html( wp_strip_all_tags( wc_price( $fretkeep_total ) ) ); ?></strong></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="bench" aria-labelledby="bench-title">
	<div class="container bench__inner">
		<?php $fretkeep_bench_img = fretkeep_theme_image( 'bench.jpg', __( 'A guitar neck on the setup bench with a steel rule, hex keys and a string winder', 'fretkeep' ), 1400, 1000, 'bench__img' ); ?>
		<?php if ( $fretkeep_bench_img ) : ?>
			<figure class="bench__photo"><?php echo $fretkeep_bench_img; // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
		<?php endif; ?>
		<div class="bench__text">
			<h2 id="bench-title"><?php esc_html_e( 'There is a setup bench behind the shop.', 'fretkeep' ); ?></h2>
			<p><?php esc_html_e( 'Buzzing frets, strings too high, a guitar that will not stay in tune: bring it in, or show us on a free video call. The people who pack your orders are the people who set up guitars.', 'fretkeep' ); ?></p>
			<a class="button button--dark" href="<?php echo esc_url( fretkeep_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book the Setup Bench', 'fretkeep' ); ?></a>
		</div>
		<dl class="price-list">
			<div><dt><?php esc_html_e( 'Video gear consult, 15 minutes', 'fretkeep' ); ?></dt><dd><?php esc_html_e( 'Free', 'fretkeep' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Restring and clean while you wait', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_money( fretkeep_opt( 'restring_price' ) ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Full setup: action, intonation, neck relief, fret polish', 'fretkeep' ); ?></dt><dd><?php echo esc_html( $fretkeep_money( fretkeep_opt( 'setup_price' ) ) ); ?></dd></div>
		</dl>
	</div>
</section>

<?php
$fretkeep_handmade = $fretkeep_has_wc ? get_posts(
	array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => '_fk_maker',
				'value'   => '',
				'compare' => '!=',
			),
		),
	)
) : array();
if ( $fretkeep_handmade ) :
	?>
	<section class="section section--mint" aria-labelledby="makers-title">
		<div class="container">
			<div class="section-head">
				<h2 id="makers-title"><?php esc_html_e( 'Made by hand, in small workshops', 'fretkeep' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'maker', '1', fretkeep_shop_url() ) ); ?>"><?php esc_html_e( 'All handmade gear', 'fretkeep' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products ids="' . esc_attr( implode( ',', array_map( 'absint', $fretkeep_handmade ) ) ) . '" columns="4" orderby="post__in"]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
<?php endif; ?>

<?php
// Latest product reviews (only shown if the store has any).
$fretkeep_reviews = $fretkeep_has_wc ? get_comments(
	array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => 3,
		'parent'    => 0,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
if ( $fretkeep_reviews ) :
	?>
	<section class="section" aria-labelledby="reviews-title">
		<div class="container">
			<div class="section-head">
				<h2 id="reviews-title"><?php esc_html_e( 'From the people who play it', 'fretkeep' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( fretkeep_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'All reviews', 'fretkeep' ); ?></a>
			</div>
			<div class="review-grid">
				<?php foreach ( $fretkeep_reviews as $fretkeep_review ) : ?>
					<figure class="review-card">
						<?php echo fretkeep_stars( (int) get_comment_meta( $fretkeep_review->comment_ID, 'rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $fretkeep_review->comment_content, 34 ) ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $fretkeep_review->comment_author ); ?></strong>
							<a href="<?php echo esc_url( get_permalink( $fretkeep_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $fretkeep_review->comment_post_ID ) ); ?></a>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$fretkeep_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $fretkeep_posts->have_posts() ) :
	?>
	<section class="section section--tight" aria-labelledby="journal-title">
		<div class="container">
			<div class="section-head">
				<h2 id="journal-title"><?php esc_html_e( 'Notes from the bench', 'fretkeep' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Read the journal', 'fretkeep' ); ?></a>
			</div>
			<div class="post-grid">
				<?php
				while ( $fretkeep_posts->have_posts() ) :
					$fretkeep_posts->the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/newsletter' ); ?>

<?php
get_footer();
