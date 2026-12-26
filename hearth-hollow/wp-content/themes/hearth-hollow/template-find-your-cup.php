<?php
/* Template Name: Find Your Cup Comparison */
get_header();

/*
 * Flavour → product matches. Each entry links to a real product by slug; entries whose
 * product is missing or unpublished are skipped so the page never links to a dead end.
 */
$hh_matches = array(
	array( 'love' => 'Chocolate & caramel', 'tags' => 'coffee', 'slug' => 'hearthside-house-blend', 'profile' => 'Comforting, round, sweet', 'best' => 'Drip, French press or milk drinks' ),
	array( 'love' => 'Dark cocoa & a bold shot', 'tags' => 'coffee', 'slug' => 'ember-espresso', 'profile' => 'Heavy body, long finish', 'best' => 'Espresso & moka pot' ),
	array( 'love' => 'Stone fruit & honey', 'tags' => 'coffee', 'slug' => 'narino-single-origin', 'profile' => 'Juicy, balanced, bright', 'best' => 'Pour-over' ),
	array( 'love' => 'Citrus & florals', 'tags' => 'coffee', 'slug' => 'yirgacheffe-washed', 'profile' => 'Tea-like, lifted, delicate', 'best' => 'Pour-over or iced' ),
	array( 'love' => 'Coffee, minus the buzz', 'tags' => 'coffee calm', 'slug' => 'midnight-decaf', 'profile' => 'Cocoa, brown sugar, gentle', 'best' => 'Evenings, any brewer' ),
	array( 'love' => 'Malt & warm spice', 'tags' => 'tea', 'slug' => 'hollow-breakfast-black', 'profile' => 'Rich, structured, cozy', 'best' => 'Breakfast or milk tea' ),
	array( 'love' => 'Soft florals & melon', 'tags' => 'tea', 'slug' => 'silver-needle-white', 'profile' => 'Delicate, sweet, airy', 'best' => 'Afternoon reset' ),
	array( 'love' => 'Butter & orchid', 'tags' => 'tea', 'slug' => 'alishan-high-mountain-oolong', 'profile' => 'Creamy, layered, long', 'best' => 'Gongfu or teapot' ),
	array( 'love' => 'Something calm before bed', 'tags' => 'tea calm', 'slug' => 'chamomile-honeybush', 'profile' => 'Apple, honey, vanilla', 'best' => 'Caffeine-free evenings' ),
	array( 'love' => 'Umami & sweet cream', 'tags' => 'matcha', 'slug' => 'ceremonial-uji-matcha', 'profile' => 'Vivid, savoury, smooth', 'best' => 'Whisked, straight' ),
	array( 'love' => 'A creamy green latte', 'tags' => 'matcha', 'slug' => 'everyday-latte-matcha', 'profile' => 'Nutty, grassy, forgiving', 'best' => 'Lattes & baking' ),
);
$hh_filters = array( 'all' => 'Everything', 'coffee' => 'Coffee', 'tea' => 'Tea', 'matcha' => 'Matcha', 'calm' => 'Low / no caffeine' );
?>
<section class="page-hero"><div class="wrap">
	<span class="eyebrow">Less guessing, more enjoying</span>
	<h1>Find the one that feels like you.</h1>
	<p>Start with a flavour you already love. Each match links straight to the bag or tin &mdash; tasting notes, origin and a brew guide are on every product page.</p>
</div></section>
<section class="section"><div class="wrap">
	<div class="cup-filters" role="group" aria-label="Filter matches">
		<?php foreach ( $hh_filters as $hh_k => $hh_l ) : ?>
			<button type="button" class="cup-filter<?php echo 'all' === $hh_k ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr( $hh_k ); ?>" aria-pressed="<?php echo 'all' === $hh_k ? 'true' : 'false'; ?>"><?php echo esc_html( $hh_l ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="cup-table" role="table" aria-label="Flavour matches">
		<div class="cup-row cup-row--head" role="row"><span role="columnheader">If you love&hellip;</span><span role="columnheader">Try this</span><span role="columnheader">Taste profile</span><span role="columnheader">Best for</span></div>
		<?php foreach ( $hh_matches as $hh_m ) :
			$hh_post = get_page_by_path( $hh_m['slug'], OBJECT, 'product' );
			$hh_p    = $hh_post && function_exists( 'wc_get_product' ) ? wc_get_product( $hh_post->ID ) : null;
			if ( ! $hh_p || 'publish' !== $hh_p->get_status() ) continue;
			?>
			<div class="cup-row" role="row" data-tags="<?php echo esc_attr( $hh_m['tags'] ); ?>">
				<span role="cell" class="cup-love"><?php echo esc_html( $hh_m['love'] ); ?></span>
				<span role="cell" class="cup-product"><a href="<?php echo esc_url( $hh_p->get_permalink() ); ?>"><?php echo $hh_p->get_image( 'woocommerce_gallery_thumbnail' ); // phpcs:ignore ?><span><strong><?php echo esc_html( $hh_p->get_name() ); ?></strong><em><?php echo wp_kses_post( $hh_p->get_price_html() ); ?></em></span></a></span>
				<span role="cell" data-label="Taste"><?php echo esc_html( $hh_m['profile'] ); ?></span>
				<span role="cell" data-label="Best for"><?php echo esc_html( $hh_m['best'] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="hero-actions" style="margin-top:34px">
		<a class="button button--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">Shop your next cup &rarr;</a>
		<a class="button button--line" href="<?php echo esc_url( hearth_hollow_page_url( 'tasting-table' ) ); ?>">Still unsure? Book a free tasting</a>
	</div>
	<?php while ( have_posts() ) : the_post(); if ( get_the_content() ) : ?><div class="entry-content" style="margin-top:40px"><?php the_content(); ?></div><?php endif; endwhile; ?>
</div></section>
<?php get_footer(); ?>
