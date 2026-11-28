<?php
/**
 * Home page.
 *
 * @package Coverlore
 */

get_header();

$coverlore_cats   = coverlore_default_categories();
$coverlore_has_wc = class_exists( 'WooCommerce' );
$coverlore_money  = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
?>

<section class="hero">
	<div class="container">
		<div class="hero__card">
			<div class="hero__copy">
				<p class="eyebrow"><?php echo esc_html( coverlore_opt( 'hero_eyebrow' ) ); ?></p>
				<h1 class="hero__title"><?php echo esc_html( coverlore_opt( 'hero_title' ) ); ?></h1>
				<p class="hero__text"><?php echo esc_html( coverlore_opt( 'hero_text' ) ); ?></p>
				<div class="button-row">
					<a class="button button--dark button--lg" href="<?php echo esc_url( coverlore_category_url( 'custom-cases' ) ); ?>"><?php esc_html_e( 'Shop custom cases', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
					<a class="button button--light button--lg" href="<?php echo esc_url( coverlore_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a design session', 'coverlore' ); ?></a>
				</div>
				<p class="hero__note"><?php coverlore_the_icon( 'shield' ); ?><?php esc_html_e( 'Designed to protect. Made to be seen.', 'coverlore' ); ?></p>
			</div>
			<div class="hero__art">
				<?php echo coverlore_hero_art(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
			</div>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="<?php esc_attr_e( 'Why Coverlore', 'coverlore' ); ?>">
	<div class="container trust-strip__list">
		<p><?php coverlore_the_icon( 'refresh' ); ?><?php esc_html_e( '30-day easy returns', 'coverlore' ); ?></p>
		<p><?php coverlore_the_icon( 'phone' ); ?><?php esc_html_e( 'Built for your device', 'coverlore' ); ?></p>
		<p><?php coverlore_the_icon( 'pen' ); ?><?php esc_html_e( 'Personalise in minutes', 'coverlore' ); ?></p>
		<p><?php coverlore_the_icon( 'leaf' ); ?><?php esc_html_e( 'Small-batch, recycled materials', 'coverlore' ); ?></p>
	</div>
</section>

<section class="section" aria-labelledby="rooms-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Find your fit', 'coverlore' ); ?></p>
				<h2 id="rooms-title"><?php esc_html_e( 'Good looking, hard working.', 'coverlore' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( coverlore_shop_url() ); ?>"><?php esc_html_e( 'Shop all collections', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
		</div>
		<div class="room-grid">
			<?php
			$coverlore_i = 0;
			foreach ( $coverlore_cats as $coverlore_slug => $coverlore_cat ) :
				?>
				<a class="room-tile<?php echo 0 === $coverlore_i ? ' room-tile--lead' : ''; ?>" href="<?php echo esc_url( coverlore_category_url( $coverlore_slug ) ); ?>">
					<?php echo coverlore_art( $coverlore_cat[2], '', 'room-tile__art' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="room-tile__body">
						<strong><?php echo esc_html( $coverlore_cat[0] ); ?></strong>
						<span><?php echo esc_html( $coverlore_cat[1] ); ?></span>
					</span>
				</a>
				<?php
				++$coverlore_i;
			endforeach;
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/case-finder' ); ?>

<?php if ( $coverlore_has_wc ) : ?>
	<section class="section section--ink" aria-labelledby="best-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow eyebrow--lime"><?php esc_html_e( 'Carry favourites', 'coverlore' ); ?></p>
					<h2 id="best-title"><?php esc_html_e( 'The everyday lineup.', 'coverlore' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', coverlore_shop_url() ) ); ?>"><?php esc_html_e( 'Shop all bestsellers', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="4" columns="4" orderby="popularity" visibility="visible"]' ); ?>
		</div>
	</section>
<?php endif; ?>

<section class="section how" id="how-custom-works" aria-labelledby="how-title">
	<div class="container how__grid">
		<div class="how__visual" aria-hidden="true">
			<?php echo coverlore_art( 'custom' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="how__ring"></span>
		</div>
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Make it your own', 'coverlore' ); ?></p>
			<h2 id="how-title"><?php esc_html_e( 'Your case, three steps away.', 'coverlore' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Protective cases, clever add-ons and a little room for personality, made to fit your everyday.', 'coverlore' ); ?></p>
			<ol class="how-steps">
				<li><span class="how-num">01</span><div><strong><?php esc_html_e( 'Pick your phone and case', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Every case is cut for your exact model, from slim to rugged.', 'coverlore' ); ?></span></div></li>
				<li><span class="how-num">02</span><div><strong><?php esc_html_e( 'Add your initials, a name or a photo', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Type it on the product page, or design it with us in a free Case Studio call.', 'coverlore' ); ?></span></div></li>
				<li><span class="how-num">03</span><div><strong><?php esc_html_e( 'We print it, you carry it', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Printed by hand in our studio and shipped in three working days.', 'coverlore' ); ?></span></div></li>
			</ol>
			<a class="button button--dark" href="<?php echo esc_url( coverlore_category_url( 'custom-cases' ) ); ?>"><?php esc_html_e( 'Make it your own', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>

<section class="section section--tint" aria-labelledby="device-title">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow"><?php esc_html_e( 'Shop by phone', 'coverlore' ); ?></p>
			<h2 id="device-title"><?php esc_html_e( 'Made for your model.', 'coverlore' ); ?></h2>
		</div>
		<div class="device-grid">
			<?php foreach ( coverlore_devices() as $coverlore_slug => $coverlore_device ) : ?>
				<a class="device-card" href="<?php echo esc_url( coverlore_device_url( $coverlore_slug ) ); ?>" style="--swatch:<?php echo esc_attr( $coverlore_device[2] ); ?>">
					<span class="device-card__swatch" aria-hidden="true"></span>
					<h3><?php echo esc_html( $coverlore_device[0] ); ?></h3>
					<p><?php echo esc_html( $coverlore_device[1] ); ?></p>
					<span class="text-link"><?php esc_html_e( 'Shop this phone', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mission" aria-labelledby="mission-title">
	<div class="container mission__grid">
		<div>
			<p class="eyebrow eyebrow--lime"><?php esc_html_e( 'The Coverlore promise', 'coverlore' ); ?></p>
			<h2 id="mission-title"><?php esc_html_e( 'Built to fit. Made to last.', 'coverlore' ); ?></h2>
			<p><?php esc_html_e( 'A case should not be something you replace every few months. Ours are cut to the millimetre, made with recycled materials and backed by a year-long warranty, and we take the old ones back.', 'coverlore' ); ?></p>
			<a class="button button--lime" href="<?php echo esc_url( coverlore_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the promise', 'coverlore' ); ?></a>
		</div>
		<ul class="mission__list">
			<li><strong><?php esc_html_e( 'Perfect fit, or a free swap', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Ordered the wrong model? We send the right one free within 30 days.', 'coverlore' ); ?></span></li>
			<li><strong><?php esc_html_e( 'One-year wear warranty', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Seams, prints and magnets are covered for a full year.', 'coverlore' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Old cases back', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Send any case back and we recycle it, with 15% off your next one.', 'coverlore' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Honest materials', 'coverlore' ); ?></strong><span><?php esc_html_e( 'What each case is made of, and how much is recycled, on every page.', 'coverlore' ); ?></span></li>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="club-title">
	<div class="container duo-grid">
		<div class="feature-card feature-card--club">
			<?php coverlore_the_icon( 'refresh' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Upgrade Pass', 'coverlore' ); ?></p>
			<?php /* translators: %s: price */ ?>
			<h2 id="club-title"><?php echo esc_html( sprintf( __( 'New phone? Same case, free. %s for two years.', 'coverlore' ), $coverlore_money( coverlore_opt( 'club_price' ) ) ) ); ?></h2>
			<p><?php esc_html_e( 'Add the Upgrade Pass to any case. When you change phones, we send the same design in your new size and recycle the old one.', 'coverlore' ); ?></p>
			<a class="button button--dark" href="<?php echo esc_url( coverlore_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See prices & the pass', 'coverlore' ); ?></a>
		</div>
		<div class="feature-card feature-card--booking">
			<?php coverlore_the_icon( 'calendar' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Case Studio', 'coverlore' ); ?></p>
			<h2><?php esc_html_e( 'One-to-one in the Case Studio.', 'coverlore' ); ?></h2>
			<p><?php esc_html_e( 'Bring your idea, your favourite photo or no clue at all. Book a friendly 20-minute video session and we will help you build a case you want to keep.', 'coverlore' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( coverlore_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free session', 'coverlore' ); ?></a>
		</div>
	</div>
</section>

<?php
// Latest real product reviews (only shown if the store has any).
$coverlore_reviews = $coverlore_has_wc ? get_comments(
	array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => 3,
		'parent'    => 0,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
if ( $coverlore_reviews ) :
	?>
	<section class="section section--clay" aria-labelledby="reviews-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'People are talking', 'coverlore' ); ?></p>
					<h2 id="reviews-title"><?php esc_html_e( 'Carried every day.', 'coverlore' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( coverlore_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'All reviews', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
			</div>
			<div class="review-grid">
				<?php foreach ( $coverlore_reviews as $coverlore_review ) : ?>
					<figure class="review-card">
						<?php echo coverlore_stars( (int) get_comment_meta( $coverlore_review->comment_ID, 'rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $coverlore_review->comment_content, 34 ) ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $coverlore_review->comment_author ); ?></strong>
							<a href="<?php echo esc_url( get_permalink( $coverlore_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $coverlore_review->comment_post_ID ) ); ?></a>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$coverlore_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $coverlore_posts->have_posts() ) :
	?>
	<section class="section" aria-labelledby="journal-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'A closer look', 'coverlore' ); ?></p>
					<h2 id="journal-title"><?php esc_html_e( 'Carried well.', 'coverlore' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit the journal', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></a>
			</div>
			<div class="post-grid">
				<?php
				while ( $coverlore_posts->have_posts() ) :
					$coverlore_posts->the_post();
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
