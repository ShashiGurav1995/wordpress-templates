<?php
/**
 * Home page.
 *
 * @package Brimloop
 */

get_header();

$brimloop_cats   = brimloop_default_categories();
$brimloop_has_wc = class_exists( 'WooCommerce' );
$brimloop_money  = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
?>

<section class="hero">
	<div class="container">
		<div class="hero__card">
			<div class="hero__copy">
				<p class="eyebrow"><?php echo esc_html( brimloop_opt( 'hero_eyebrow' ) ); ?></p>
				<h1 class="hero__title"><?php echo esc_html( brimloop_opt( 'hero_title' ) ); ?></h1>
				<p class="hero__text"><?php echo esc_html( brimloop_opt( 'hero_text' ) ); ?></p>
				<div class="button-row">
					<a class="button button--dark button--lg" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', brimloop_shop_url() ) ); ?>"><?php esc_html_e( 'Shop bestsellers', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
					<a class="button button--light button--lg" href="#how-refills-work"><?php esc_html_e( 'How refills work', 'brimloop' ); ?></a>
				</div>
				<p class="hero__note"><?php brimloop_the_icon( 'spark' ); ?><?php esc_html_e( 'First-time customers save 15% with code HELLO15', 'brimloop' ); ?></p>
			</div>
			<div class="hero__art">
				<?php echo brimloop_hero_art(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
			</div>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="<?php esc_attr_e( 'Why Brimloop', 'brimloop' ); ?>">
	<div class="container trust-strip__list">
		<p><?php brimloop_the_icon( 'leaf' ); ?><?php esc_html_e( 'Plant-powered formulas', 'brimloop' ); ?></p>
		<p><?php brimloop_the_icon( 'refresh' ); ?><?php esc_html_e( 'Refill, not landfill', 'brimloop' ); ?></p>
		<p><?php brimloop_the_icon( 'box' ); ?><?php esc_html_e( 'Plastic-free shipping', 'brimloop' ); ?></p>
		<p><?php brimloop_the_icon( 'heart' ); ?><?php esc_html_e( '30-day happy home promise', 'brimloop' ); ?></p>
	</div>
</section>

<section class="section" aria-labelledby="rooms-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Small rituals, big difference', 'brimloop' ); ?></p>
				<h2 id="rooms-title"><?php esc_html_e( 'Find your feel-good clean.', 'brimloop' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( brimloop_shop_url() ); ?>"><?php esc_html_e( 'Shop all essentials', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
		</div>
		<div class="room-grid">
			<?php
			$brimloop_i = 0;
			foreach ( $brimloop_cats as $brimloop_slug => $brimloop_cat ) :
				?>
				<a class="room-tile<?php echo 0 === $brimloop_i ? ' room-tile--lead' : ''; ?>" href="<?php echo esc_url( brimloop_category_url( $brimloop_slug ) ); ?>">
					<?php echo brimloop_art( $brimloop_cat[2], '', 'room-tile__art' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="room-tile__body">
						<strong><?php echo esc_html( $brimloop_cat[0] ); ?></strong>
						<span><?php echo esc_html( $brimloop_cat[1] ); ?></span>
					</span>
				</a>
				<?php
				++$brimloop_i;
			endforeach;
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/refill-finder' ); ?>

<?php if ( $brimloop_has_wc ) : ?>
	<section class="section section--ink" aria-labelledby="best-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow eyebrow--lime"><?php esc_html_e( 'Loved by clean freaks', 'brimloop' ); ?></p>
					<h2 id="best-title"><?php esc_html_e( 'The everyday heroes.', 'brimloop' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', brimloop_shop_url() ) ); ?>"><?php esc_html_e( 'Shop all bestsellers', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="4" columns="4" orderby="popularity" visibility="visible"]' ); ?>
		</div>
	</section>
<?php endif; ?>

<section class="section how" id="how-refills-work" aria-labelledby="how-title">
	<div class="container how__grid">
		<div class="how__visual" aria-hidden="true">
			<?php echo brimloop_art( 'pouch' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="how__ring"></span>
		</div>
		<div>
			<p class="eyebrow"><?php esc_html_e( 'A cleaner kind of clean', 'brimloop' ); ?></p>
			<h2 id="how-title"><?php esc_html_e( 'One bottle. Years of refills.', 'brimloop' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Thoughtful products that make it easy to choose less waste, every single day.', 'brimloop' ); ?></p>
			<ol class="how-steps">
				<li><span class="how-num">01</span><div><strong><?php esc_html_e( 'Choose your forever bottle', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Durable aluminium and glass, designed to live on your counter, not under the sink.', 'brimloop' ); ?></span></div></li>
				<li><span class="how-num">02</span><div><strong><?php esc_html_e( 'Keep the good stuff coming', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Letterbox-friendly tablets and light pouches arrive when you need them.', 'brimloop' ); ?></span></div></li>
				<li><span class="how-num">03</span><div><strong><?php esc_html_e( 'Refill, return, repeat', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Post empty pouches back free in your box. We reuse or recycle them.', 'brimloop' ); ?></span></div></li>
			</ol>
			<a class="button button--dark" href="<?php echo esc_url( brimloop_category_url( 'starter-kits' ) ); ?>"><?php esc_html_e( 'Build your first kit', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>

<section class="section section--tint" aria-labelledby="scent-title">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow"><?php esc_html_e( 'Shop by scent', 'brimloop' ); ?></p>
			<h2 id="scent-title"><?php esc_html_e( 'Four scents. Zero headaches.', 'brimloop' ); ?></h2>
		</div>
		<div class="scent-grid">
			<?php foreach ( brimloop_scents() as $brimloop_slug => $brimloop_scent ) : ?>
				<a class="scent-card" href="<?php echo esc_url( brimloop_scent_url( $brimloop_slug ) ); ?>" style="--swatch:<?php echo esc_attr( $brimloop_scent[2] ); ?>">
					<span class="scent-card__swatch" aria-hidden="true"></span>
					<h3><?php echo esc_html( $brimloop_scent[0] ); ?></h3>
					<p><?php echo esc_html( $brimloop_scent[1] ); ?></p>
					<span class="text-link"><?php esc_html_e( 'Shop this scent', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mission" aria-labelledby="mission-title">
	<div class="container mission__grid">
		<div>
			<p class="eyebrow eyebrow--lime"><?php esc_html_e( 'The refill promise', 'brimloop' ); ?></p>
			<h2 id="mission-title"><?php esc_html_e( 'Made to stay out of the bin.', 'brimloop' ); ?></h2>
			<p><?php esc_html_e( 'Most cleaning products are 90% water in a plastic bottle that gets thrown away. We ship the clean, not the water, and we take our packaging back.', 'brimloop' ); ?></p>
			<a class="button button--lime" href="<?php echo esc_url( brimloop_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the promise', 'brimloop' ); ?></a>
		</div>
		<ul class="mission__list">
			<li><strong><?php esc_html_e( 'Bottles for life', 'brimloop' ); ?></strong><span><?php esc_html_e( 'A bottle or trigger breaks with normal use? We replace it free.', 'brimloop' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Pouches back free', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Every box doubles as a prepaid return mailer for your empties.', 'brimloop' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Honest ingredients', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Every key ingredient listed on every product page, in plain words.', 'brimloop' ); ?></span></li>
			<li><strong><?php esc_html_e( 'Plastic-free shipping', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Card, paper tape and paper padding. All of it recyclable at home.', 'brimloop' ); ?></span></li>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="club-title">
	<div class="container duo-grid">
		<div class="feature-card feature-card--club">
			<?php brimloop_the_icon( 'refresh' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Refill Club', 'brimloop' ); ?></p>
			<?php /* translators: %s: price per delivery */ ?>
			<h2 id="club-title"><?php echo esc_html( sprintf( __( 'Never run out. Refills from %s every 8 weeks.', 'brimloop' ), $brimloop_money( brimloop_opt( 'club_price' ) ) ) ); ?></h2>
			<p><?php esc_html_e( 'Choose your refills once and save 15% on every delivery, with free shipping. Skip, swap or pause any time.', 'brimloop' ); ?></p>
			<a class="button button--dark" href="<?php echo esc_url( brimloop_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See plans & prices', 'brimloop' ); ?></a>
		</div>
		<div class="feature-card feature-card--booking">
			<?php brimloop_the_icon( 'calendar' ); ?>
			<p class="eyebrow"><?php esc_html_e( 'Free consultation', 'brimloop' ); ?></p>
			<h2><?php esc_html_e( 'Plan your whole-home switch in 30 minutes.', 'brimloop' ); ?></h2>
			<p><?php esc_html_e( 'A friendly video call to look at what you use now and map out the simplest swaps. Or join a make-your-own-cleaners workshop at our refill bar.', 'brimloop' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( brimloop_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free call', 'brimloop' ); ?></a>
		</div>
	</div>
</section>

<?php
// Latest real product reviews (only shown if the store has any).
$brimloop_reviews = $brimloop_has_wc ? get_comments(
	array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => 3,
		'parent'    => 0,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
if ( $brimloop_reviews ) :
	?>
	<section class="section section--clay" aria-labelledby="reviews-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'The word on the counter', 'brimloop' ); ?></p>
					<h2 id="reviews-title"><?php esc_html_e( 'From homes like yours', 'brimloop' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( brimloop_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'All reviews', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
			</div>
			<div class="review-grid">
				<?php foreach ( $brimloop_reviews as $brimloop_review ) : ?>
					<figure class="review-card">
						<?php echo brimloop_stars( (int) get_comment_meta( $brimloop_review->comment_ID, 'rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $brimloop_review->comment_content, 34 ) ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $brimloop_review->comment_author ); ?></strong>
							<a href="<?php echo esc_url( get_permalink( $brimloop_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $brimloop_review->comment_post_ID ) ); ?></a>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$brimloop_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $brimloop_posts->have_posts() ) :
	?>
	<section class="section" aria-labelledby="journal-title">
		<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'A little less, a lot better', 'brimloop' ); ?></p>
					<h2 id="journal-title"><?php esc_html_e( 'Good clean reads.', 'brimloop' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit the journal', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></a>
			</div>
			<div class="post-grid">
				<?php
				while ( $brimloop_posts->have_posts() ) :
					$brimloop_posts->the_post();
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
