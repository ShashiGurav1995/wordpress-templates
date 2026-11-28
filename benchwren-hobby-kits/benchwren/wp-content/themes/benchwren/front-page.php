<?php
/**
 * Home page.
 *
 * @package Benchwren
 */

get_header();

$benchwren_cats   = benchwren_default_categories();
$benchwren_has_wc = class_exists( 'WooCommerce' );
?>

<section class="hero">
	<div class="container hero__grid">
		<div class="hero__copy">
			<p class="eyebrow"><?php echo esc_html( benchwren_opt( 'hero_eyebrow' ) ); ?></p>
			<h1 class="hero__title"><?php echo esc_html( benchwren_opt( 'hero_title' ) ); ?></h1>
			<p class="hero__text"><?php echo esc_html( benchwren_opt( 'hero_text' ) ); ?></p>
			<div class="button-row">
				<a class="button button--accent button--lg" href="<?php echo esc_url( benchwren_shop_url() ); ?>"><?php esc_html_e( 'Shop all kits', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></a>
				<a class="button button--ghost button--lg" href="#kit-finder"><?php esc_html_e( 'Find your kit in 3 questions', 'benchwren' ); ?></a>
			</div>
			<ul class="hero__trust">
				<li><?php benchwren_the_icon( 'shield' ); ?><?php esc_html_e( 'Missing-parts promise, for life', 'benchwren' ); ?></li>
				<li><?php benchwren_the_icon( 'video' ); ?><?php esc_html_e( 'Free live build-along', 'benchwren' ); ?></li>
				<li><?php benchwren_the_icon( 'leaf' ); ?><?php esc_html_e( 'Plastic-free packaging', 'benchwren' ); ?></li>
			</ul>
		</div>
		<div class="hero__art">
			<?php echo benchwren_hero_art(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
			<div class="hero__note">
				<strong><?php esc_html_e( 'Kit No. 07 · Brass-gear orrery', 'benchwren' ); ?></strong>
				<span><?php esc_html_e( '312 parts · 9 hrs · Weekend maker', 'benchwren' ); ?></span>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="crafts-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Shop by craft', 'benchwren' ); ?></p>
				<h2 id="crafts-title"><?php esc_html_e( 'Eight crafts. One very good box.', 'benchwren' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( benchwren_shop_url() ); ?>"><?php esc_html_e( 'All kits', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></a>
		</div>
		<div class="craft-grid">
			<?php
			$benchwren_i = 0;
			foreach ( $benchwren_cats as $benchwren_slug => $benchwren_cat ) :
				?>
				<a class="craft-tile<?php echo 0 === $benchwren_i ? ' craft-tile--lead' : ''; ?>" href="<?php echo esc_url( benchwren_category_url( $benchwren_slug ) ); ?>">
					<?php echo benchwren_kit_art( $benchwren_cat[2], '', 'craft-tile__art' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="craft-tile__body">
						<strong><?php echo esc_html( $benchwren_cat[0] ); ?></strong>
						<span><?php echo esc_html( $benchwren_cat[1] ); ?></span>
					</span>
				</a>
				<?php
				++$benchwren_i;
			endforeach;
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/kit-finder' ); ?>

<?php if ( $benchwren_has_wc ) : ?>
	<section class="section" aria-labelledby="best-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Most built this month', 'benchwren' ); ?></p>
					<h2 id="best-title"><?php esc_html_e( 'Bestselling kits', 'benchwren' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', benchwren_shop_url() ) ); ?>"><?php esc_html_e( 'See bestsellers', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="4" columns="4" orderby="popularity" visibility="visible"]' ); ?>
		</div>
	</section>
<?php endif; ?>

<section class="section section--tint" aria-labelledby="skill-title">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow"><?php esc_html_e( 'Shop by skill level', 'benchwren' ); ?></p>
			<h2 id="skill-title"><?php esc_html_e( 'Start where you are. Grow from there.', 'benchwren' ); ?></h2>
		</div>
		<div class="skill-grid">
			<?php
			$benchwren_n = 1;
			foreach ( benchwren_skill_levels() as $benchwren_slug => $benchwren_level ) :
				?>
				<a class="skill-card" href="<?php echo esc_url( benchwren_skill_url( $benchwren_slug ) ); ?>">
					<span class="skill-bars" aria-hidden="true">
						<?php for ( $benchwren_b = 1; $benchwren_b <= 3; $benchwren_b++ ) : ?>
							<span class="<?php echo $benchwren_b <= $benchwren_n ? 'on' : ''; ?>"></span>
						<?php endfor; ?>
					</span>
					<h3><?php echo esc_html( $benchwren_level[0] ); ?></h3>
					<p><?php echo esc_html( $benchwren_level[1] ); ?></p>
					<span class="skill-card__time"><?php benchwren_the_icon( 'clock' ); ?><?php echo esc_html( $benchwren_level[2] ); ?></span>
					<span class="text-link"><?php esc_html_e( 'Browse kits', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></span>
				</a>
				<?php
				++$benchwren_n;
			endforeach;
			?>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="how-title">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow"><?php esc_html_e( 'How a Benchwren kit works', 'benchwren' ); ?></p>
			<h2 id="how-title"><?php esc_html_e( 'From unboxing to the shelf', 'benchwren' ); ?></h2>
		</div>
		<ol class="how-grid">
			<li>
				<span class="how-num">01</span>
				<?php benchwren_the_icon( 'search' ); ?>
				<h3><?php esc_html_e( 'Choose your kit', 'benchwren' ); ?></h3>
				<p><?php esc_html_e( 'Filter by craft, skill and build time, or compare up to four kits side by side.', 'benchwren' ); ?></p>
			</li>
			<li>
				<span class="how-num">02</span>
				<?php benchwren_the_icon( 'box' ); ?>
				<h3><?php esc_html_e( 'Unbox, sorted', 'benchwren' ); ?></h3>
				<p><?php esc_html_e( 'Parts come in numbered bags that match the steps in your illustrated booklet.', 'benchwren' ); ?></p>
			</li>
			<li>
				<span class="how-num">03</span>
				<?php benchwren_the_icon( 'video' ); ?>
				<h3><?php esc_html_e( 'Build along live', 'benchwren' ); ?></h3>
				<p><?php esc_html_e( 'Join a free online session with the designer, or a bench night at our studio.', 'benchwren' ); ?></p>
			</li>
			<li>
				<span class="how-num">04</span>
				<?php benchwren_the_icon( 'refresh' ); ?>
				<h3><?php esc_html_e( 'Keep it going', 'benchwren' ); ?></h3>
				<p><?php esc_html_e( 'Refill paints, threads and blades, and order spare parts for any kit we have sold.', 'benchwren' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<section class="mission" aria-labelledby="mission-title">
	<div class="container mission__grid">
		<div>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'The bench promise', 'benchwren' ); ?></p>
			<h2 id="mission-title"><?php esc_html_e( 'Made to be finished, not forgotten in a cupboard.', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'Most kits fail at step 14, with a lost part or a confusing diagram. We design for that moment: numbered parts, clear steps, real people to ask and spare parts for as long as the kit exists.', 'benchwren' ); ?></p>
			<a class="button button--light" href="<?php echo esc_url( benchwren_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the promise', 'benchwren' ); ?></a>
		</div>
		<ul class="mission__list">
			<li><strong><?php esc_html_e( 'Parts for life', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Missing, warped or broken parts are replaced free. Just send the part number.', 'benchwren' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Help in one working day', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Send a photo of where you are stuck and a maker replies with a fix.', 'benchwren' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Fair pay for designers', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Independent studios earn royalties on every kit sold, not a one-off fee.', 'benchwren' ); ?></span></li>
			<li><strong><?php esc_html_e( 'No foam, no plastic trays', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Paper-pulp trays and card parts bags that you can recycle at home.', 'benchwren' ); ?></span></li>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="book-title">
	<div class="container duo-grid">
		<div class="feature-card feature-card--booking">
			<?php benchwren_the_icon( 'calendar' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Build-along sessions', 'benchwren' ); ?></p>
			<h2 id="book-title"><?php esc_html_e( 'Never build alone (unless you want to).', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'Free live online sessions come with every kit. In-studio bench nights and private group workshops are perfect for birthdays and team socials.', 'benchwren' ); ?></p>
			<a class="button button--accent" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'See dates & book', 'benchwren' ); ?></a>
		</div>
		<div class="feature-card feature-card--club">
			<?php benchwren_the_icon( 'gift' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Bench Club', 'benchwren' ); ?></p>
			<?php /* translators: %s: monthly price */ ?>
			<h2><?php echo esc_html( sprintf( __( 'A new kit every month from %s.', 'benchwren' ), wp_strip_all_tags( function_exists( 'wc_price' ) ? wc_price( benchwren_opt( 'club_price' ), array( 'decimals' => 0 ) ) : '$' . benchwren_opt( 'club_price' ) ) ) ); ?></h2>
			<p><?php esc_html_e( 'A surprise signature kit, members-only sessions and 10% off refills. Skip or pause any month.', 'benchwren' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( benchwren_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Compare plans & prices', 'benchwren' ); ?></a>
		</div>
	</div>
</section>

<section class="section section--tint" aria-labelledby="makers-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Designed by independent studios', 'benchwren' ); ?></p>
				<h2 id="makers-title"><?php esc_html_e( 'Meet the people behind the parts', 'benchwren' ); ?></h2>
			</div>
		</div>
		<div class="maker-grid">
			<?php
			$benchwren_makers = apply_filters(
				'benchwren_home_makers',
				array(
					array( 'gear', __( 'Cog & Quill', 'benchwren' ), __( 'Two clockmakers in a converted barn who design gears you can hear tick.', 'benchwren' ), 'mechanical-wood-models' ),
					array( 'ship', __( 'Halyard & Pine', 'benchwren' ), __( 'A retired shipwright and his daughter, drawing hulls from real archive plans.', 'benchwren' ), 'ship-scale-models' ),
					array( 'hoop', __( 'Thimble North', 'benchwren' ), __( 'Hand-dyed threads and patterns inspired by northern wildflowers.', 'benchwren' ), 'embroidery-stitch' ),
				)
			);
			foreach ( $benchwren_makers as $benchwren_maker ) :
				?>
				<article class="maker-card">
					<div class="maker-card__art"><?php echo benchwren_kit_art( $benchwren_maker[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<div class="maker-card__body">
						<h3><?php echo esc_html( $benchwren_maker[1] ); ?></h3>
						<p><?php echo esc_html( $benchwren_maker[2] ); ?></p>
						<a class="text-link" href="<?php echo esc_url( benchwren_category_url( $benchwren_maker[3] ) ); ?>"><?php esc_html_e( 'Shop their kits', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
// Latest real product reviews (only shown if the store has any).
$benchwren_reviews = $benchwren_has_wc ? get_comments(
	array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => 3,
		'parent'    => 0,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
if ( $benchwren_reviews ) :
	?>
	<section class="section" aria-labelledby="reviews-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'From the builders', 'benchwren' ); ?></p>
					<h2 id="reviews-title"><?php esc_html_e( 'What people made this month', 'benchwren' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( benchwren_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'All reviews', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></a>
			</div>
			<div class="review-grid">
				<?php foreach ( $benchwren_reviews as $benchwren_review ) : ?>
					<figure class="review-card">
						<?php echo benchwren_stars( (int) get_comment_meta( $benchwren_review->comment_ID, 'rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $benchwren_review->comment_content, 34 ) ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $benchwren_review->comment_author ); ?></strong>
							<a href="<?php echo esc_url( get_permalink( $benchwren_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $benchwren_review->comment_post_ID ) ); ?></a>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$benchwren_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $benchwren_posts->have_posts() ) :
	?>
	<section class="section" aria-labelledby="journal-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'Build notes', 'benchwren' ); ?></p>
					<h2 id="journal-title"><?php esc_html_e( 'Guides, tips and studio stories', 'benchwren' ); ?></h2>
				</div>
			</div>
			<div class="post-grid">
				<?php
				while ( $benchwren_posts->have_posts() ) :
					$benchwren_posts->the_post();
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
