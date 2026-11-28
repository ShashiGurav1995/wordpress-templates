<?php
/**
 * /makers/ — every maker in the market.
 */
get_header();
$crafts = function_exists( 'mossmorrow_crafts' ) ? mossmorrow_crafts() : array();
?>
<header class="page-hero page-hero--makers"><div class="wrap"><span class="tag">The people behind the pieces</span><h1>Meet the makers.</h1><p>Every studio in our market is visited in person before we list a single piece. These are the hands behind your favourite things.</p></div></header>
<div class="wrap section-sm">
	<?php if ( have_posts() ) : ?>
		<div class="maker-list">
			<?php
			while ( have_posts() ) :
				the_post();
				$craft    = get_post_meta( get_the_ID(), '_mm_craft', true );
				$location = get_post_meta( get_the_ID(), '_mm_location', true );
				$since    = get_post_meta( get_the_ID(), '_mm_since', true );
				$count    = function_exists( 'mossmorrow_maker_products' ) ? count( mossmorrow_maker_products( get_the_ID(), 50 ) ) : 0;
				?>
				<a class="maker-row" href="<?php the_permalink(); ?>">
					<span class="maker-row__img"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?></span>
					<span class="maker-row__body">
						<span class="tag"><?php echo esc_html( ( $crafts[ $craft ] ?? '' ) . ( $location ? ' · ' . $location : '' ) ); ?></span>
						<strong><?php the_title(); ?></strong>
						<span class="maker-row__sig"><?php echo esc_html( get_post_meta( get_the_ID(), '_mm_signature', true ) ); ?></span>
						<span class="maker-row__meta"><?php echo esc_html( ( $since ? 'Making since ' . $since : '' ) . ( $count ? ' · ' . $count . ' piece' . ( 1 === $count ? '' : 's' ) . ' in the market' : '' ) ); ?></span>
					</span>
				</a>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p class="mm-empty">Maker profiles are on their way.</p>
	<?php endif; ?>
	<aside class="cta-band">
		<div><span class="tag">Are you a maker?</span><h2>Sell with Mossmorrow.</h2><p>Keep 75% of every sale, get paid within seven days, and let us handle photos, packaging and customer care.</p></div>
		<a class="btn" href="<?php echo esc_url( mossmorrow_url( 'sell-with-us' ) ); ?>">Apply to sell →</a>
	</aside>
</div>
<?php
get_footer();
