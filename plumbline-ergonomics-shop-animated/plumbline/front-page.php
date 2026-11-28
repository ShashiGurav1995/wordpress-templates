<?php
/**
 * Front page.
 *
 * @package Plumbline
 */

get_header();

$plumbline_has_wc = class_exists( 'WooCommerce' );
$plumbline_stats  = function_exists( 'plumbline_core_review_stats' ) ? plumbline_core_review_stats() : array( 'average' => 0, 'count' => 0 );
?>

<section class="hero">
	<div class="container hero-grid">
		<div class="hero-copy">
			<span class="eyebrow"><?php echo esc_html( plumbline_opt( 'hero_eyebrow' ) ); ?></span>
			<h1><?php echo wp_kses( plumbline_hero_title_html(), array( 'em' => array() ) ); ?></h1>
			<p class="lede"><?php echo esc_html( plumbline_opt( 'hero_text' ) ); ?></p>
			<div class="hero-actions">
				<a class="button button--primary" href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'Shop the range', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow' ); ?></a>
				<a class="button button--ghost" href="#fit-quiz"><?php esc_html_e( 'Take the 60-second fit quiz', 'plumbline' ); ?></a>
			</div>
			<div class="hero-proof">
				<?php if ( $plumbline_stats['count'] > 0 ) : ?>
					<span><?php echo plumbline_stars( $plumbline_stats['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<strong><?php echo esc_html( number_format_i18n( $plumbline_stats['average'], 1 ) ); ?></strong>
					<?php
					/* translators: %s: number of reviews */
					printf( esc_html( _n( 'from %s review', 'from %s reviews', $plumbline_stats['count'], 'plumbline' ) ), esc_html( number_format_i18n( $plumbline_stats['count'] ) ) );
					?>
					</span>
				<?php else : ?>
					<span><?php plumbline_the_icon( 'spark' ); ?> <strong><?php esc_html_e( 'Ergonomist-reviewed', 'plumbline' ); ?></strong> <?php esc_html_e( 'range', 'plumbline' ); ?></span>
				<?php endif; ?>
				<span><?php plumbline_the_icon( 'return' ); ?>
				<?php
				/* translators: %d: nights */
				printf( wp_kses( __( '<strong>%d-night</strong> home trial', 'plumbline' ), array( 'strong' => array() ) ), (int) plumbline_opt( 'trial_nights' ) );
				?>
				</span>
				<span><?php plumbline_the_icon( 'shield' ); ?> <?php echo wp_kses( __( 'Up to <strong>12-year</strong> warranty', 'plumbline' ), array( 'strong' => array() ) ); ?></span>
			</div>
		</div>
		<div class="hero-visual">
			<div class="hero-scene"><?php echo plumbline_hero_scene(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="hero-tag hero-tag--a"><span class="dot"><?php plumbline_the_icon( 'ruler', 'icon--sm' ); ?></span><span><strong><?php esc_html_e( 'Sized to you', 'plumbline' ); ?></strong><?php esc_html_e( 'Fit range on every page', 'plumbline' ); ?></span></div>
			<div class="hero-tag hero-tag--b"><span class="dot"><?php plumbline_the_icon( 'video', 'icon--sm' ); ?></span><span><strong><?php esc_html_e( 'Free fit session', 'plumbline' ); ?></strong><?php esc_html_e( '20 min, on video', 'plumbline' ); ?></span></div>
			<div class="pl-level" aria-hidden="true">
				<span class="pl-level__vial"><span class="pl-level__marks"></span><span class="pl-level__bubble"></span></span>
				<span class="pl-level__label"><?php esc_html_e( 'Level me', 'plumbline' ); ?></span>
			</div>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="<?php esc_attr_e( 'Why shop with us', 'plumbline' ); ?>">
	<ul class="container trust-list">
		<li><?php plumbline_the_icon( 'truck' ); ?><span><strong>
		<?php
		/* translators: %s: amount */
		printf( esc_html__( 'Free over %s', 'plumbline' ), esc_html( plumbline_opt( 'free_shipping' ) ) );
		?>
		</strong><?php esc_html_e( 'Arrives mostly assembled', 'plumbline' ); ?></span></li>
		<li><?php plumbline_the_icon( 'return' ); ?><span><strong><?php esc_html_e( 'Try it at home', 'plumbline' ); ?></strong><?php esc_html_e( 'Free pickup if it is not right', 'plumbline' ); ?></span></li>
		<li><?php plumbline_the_icon( 'wrench' ); ?><span><strong><?php esc_html_e( 'Repair, don’t replace', 'plumbline' ); ?></strong><?php esc_html_e( 'Spare parts for life', 'plumbline' ); ?></span></li>
		<li><?php plumbline_the_icon( 'chat' ); ?><span><strong><?php esc_html_e( 'Real setup help', 'plumbline' ); ?></strong><?php esc_html_e( 'Humans, not chatbots', 'plumbline' ); ?></span></li>
	</ul>
</section>

<section class="section section--tight" aria-labelledby="focus-title">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Shop by what aches', 'plumbline' ); ?></span>
				<h2 id="focus-title"><?php esc_html_e( 'Start where you feel it.', 'plumbline' ); ?></h2>
			</div>
			<p><?php esc_html_e( 'Most discomfort at a desk traces back to one or two heights being wrong. Pick an area and we will show only what helps.', 'plumbline' ); ?></p>
		</div>
		<div class="focus-row">
			<?php foreach ( plumbline_default_focus() as $plumbline_slug => $plumbline_focus ) : ?>
				<a class="focus-card" href="<?php echo esc_url( plumbline_focus_url( $plumbline_slug ) ); ?>">
					<span class="focus-icon"><?php plumbline_the_icon( $plumbline_focus[2] ); ?></span>
					<strong><?php echo esc_html( $plumbline_focus[0] ); ?></strong>
					<small><?php echo esc_html( $plumbline_focus[1] ); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tight" aria-labelledby="cat-title">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'The range', 'plumbline' ); ?></span>
				<h2 id="cat-title"><?php esc_html_e( 'Seven categories. No filler.', 'plumbline' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'Shop everything', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></a>
		</div>
		<div class="cat-grid">
			<?php foreach ( array_slice( plumbline_default_categories(), 0, 5, true ) as $plumbline_slug => $plumbline_cat ) : ?>
				<a class="cat-tile" href="<?php echo esc_url( plumbline_category_url( $plumbline_slug ) ); ?>">
					<div>
						<h3><?php echo esc_html( $plumbline_cat[0] ); ?></h3>
						<p><?php echo esc_html( $plumbline_cat[1] ); ?></p>
					</div>
					<span class="cat-link"><?php esc_html_e( 'Shop', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></span>
					<span class="cat-art"><?php echo plumbline_illustration( $plumbline_cat[2] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $plumbline_has_wc ) : ?>
	<?php
	$plumbline_products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 8,
			'featured' => true,
			'visibility' => 'catalog',
		)
	);
	if ( count( $plumbline_products ) < 4 ) {
		$plumbline_products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 8,
				'orderby' => 'menu_order',
				'order'   => 'ASC',
				'visibility' => 'catalog',
			)
		);
	}
	?>
	<?php if ( $plumbline_products ) : ?>
	<section class="section" aria-labelledby="best-title">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Most-loved', 'plumbline' ); ?></span>
					<h2 id="best-title"><?php esc_html_e( 'The pieces people keep for a decade.', 'plumbline' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'View all products', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></a>
			</div>
			<ul class="products product-grid">
				<?php foreach ( $plumbline_products as $plumbline_product ) : ?>
					<li class="product"><?php plumbline_product_card( $plumbline_product ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php endif; ?>
<?php endif; ?>

<section class="section section--ink" id="fit-quiz" aria-labelledby="quiz-title">
	<div class="container quiz">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Find your fit', 'plumbline' ); ?></span>
			<h2 id="quiz-title"><?php esc_html_e( 'Three questions. A shorter shopping list.', 'plumbline' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Tell us where it hurts, how you work and how tall you are. We will point you to the two or three pieces that make the biggest difference — not the whole catalogue.', 'plumbline' ); ?></p>
		</div>
		<div class="quiz-card" data-quiz>
			<div class="quiz-progress" aria-hidden="true"><span class="is-done"></span><span></span><span></span></div>

			<div class="quiz-step" data-step="focus">
				<h3><?php esc_html_e( 'Where do you feel it most?', 'plumbline' ); ?></h3>
				<div class="quiz-options">
					<?php foreach ( plumbline_default_focus() as $plumbline_slug => $plumbline_focus ) : ?>
						<button type="button" class="quiz-option" data-value="<?php echo esc_attr( $plumbline_slug ); ?>"><?php plumbline_the_icon( $plumbline_focus[2] ); ?><?php echo esc_html( $plumbline_focus[0] ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="quiz-step" data-step="setup" hidden>
				<h3><?php esc_html_e( 'What does your setup look like?', 'plumbline' ); ?></h3>
				<div class="quiz-options">
					<button type="button" class="quiz-option" data-value="laptop"><?php plumbline_the_icon( 'box' ); ?><?php esc_html_e( 'Laptop only', 'plumbline' ); ?></button>
					<button type="button" class="quiz-option" data-value="single"><?php plumbline_the_icon( 'eye' ); ?><?php esc_html_e( 'One monitor', 'plumbline' ); ?></button>
					<button type="button" class="quiz-option" data-value="dual"><?php plumbline_the_icon( 'compare' ); ?><?php esc_html_e( 'Two monitors', 'plumbline' ); ?></button>
					<button type="button" class="quiz-option" data-value="kitchen"><?php plumbline_the_icon( 'spark' ); ?><?php esc_html_e( 'Kitchen table, honestly', 'plumbline' ); ?></button>
				</div>
			</div>

			<div class="quiz-step" data-step="height" hidden>
				<h3><?php esc_html_e( 'How tall are you?', 'plumbline' ); ?></h3>
				<div class="quiz-options">
					<button type="button" class="quiz-option" data-value="short"><?php plumbline_the_icon( 'ruler' ); ?><?php esc_html_e( 'Under 165 cm / 5′5″', 'plumbline' ); ?></button>
					<button type="button" class="quiz-option" data-value="mid"><?php plumbline_the_icon( 'ruler' ); ?><?php esc_html_e( '165–185 cm', 'plumbline' ); ?></button>
					<button type="button" class="quiz-option" data-value="tall"><?php plumbline_the_icon( 'ruler' ); ?><?php esc_html_e( 'Over 185 cm / 6′1″', 'plumbline' ); ?></button>
				</div>
			</div>

			<div class="quiz-step quiz-result" data-step="result" hidden aria-live="polite">
				<span class="eyebrow"><?php esc_html_e( 'Your starting point', 'plumbline' ); ?></span>
				<h3 data-quiz-headline></h3>
				<ul class="quiz-recs" data-quiz-recs></ul>
				<div class="quiz-actions">
					<a class="button button--primary" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Confirm with a free fit session', 'plumbline' ); ?></a>
				</div>
			</div>

			<button type="button" class="quiz-back" data-quiz-restart hidden><?php esc_html_e( 'Start again', 'plumbline' ); ?></button>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="session-title">
	<div class="container">
		<div class="band">
			<div class="band__copy">
				<span class="eyebrow"><?php esc_html_e( 'Free · 20 minutes · on video', 'plumbline' ); ?></span>
				<h2 id="session-title"><?php esc_html_e( 'Let a setup specialist look at your desk.', 'plumbline' ); ?></h2>
				<p class="lede"><?php esc_html_e( 'Show us your space on a call. We will measure what matters and often fix it with what you already own.', 'plumbline' ); ?></p>
				<ol class="band__steps">
					<li><span><strong><?php esc_html_e( 'Pick a time', 'plumbline' ); ?></strong> — <?php esc_html_e( 'weekday slots, booked in a minute.', 'plumbline' ); ?></span></li>
					<li><span><strong><?php esc_html_e( 'Show your setup', 'plumbline' ); ?></strong> — <?php esc_html_e( 'we check desk, seat and screen heights.', 'plumbline' ); ?></span></li>
					<li><span><strong><?php esc_html_e( 'Get a written plan', 'plumbline' ); ?></strong> — <?php esc_html_e( 'free tweaks first, products only if needed.', 'plumbline' ); ?></span></li>
				</ol>
				<a class="button button--light" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php plumbline_the_icon( 'calendar' ); ?> <?php esc_html_e( 'Book a fit session', 'plumbline' ); ?></a>
			</div>
			<div class="band__visual"><?php echo plumbline_illustration( 'session' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
</section>

<?php if ( shortcode_exists( 'plumbline_compare' ) ) : ?>
<section class="section section--cream" aria-labelledby="compare-title">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Side by side', 'plumbline' ); ?></span>
				<h2 id="compare-title"><?php esc_html_e( 'Compare chairs without the spec-sheet fog.', 'plumbline' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( plumbline_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Open the full comparison', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></a>
		</div>
		<?php echo do_shortcode( '[plumbline_compare group="chairs" limit="3" tabs="0"]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
<?php endif; ?>

<section class="section section--ink" aria-labelledby="mission-title">
	<div class="container mission">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Built to outlast the job', 'plumbline' ); ?></span>
			<h2 id="mission-title"><?php esc_html_e( 'Buy it once. Fix it forever.', 'plumbline' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Every Plumbline piece is designed to be repaired: standard fixings, swappable casters, gas lifts and pads, and a parts shop that never closes. When you are truly done with it, we take it back and give you credit.', 'plumbline' ); ?></p>
			<div class="mission-stats">
				<div><strong>12 yr</strong><span><?php esc_html_e( 'Chair warranty', 'plumbline' ); ?></span></div>
				<div><strong><?php echo esc_html( (int) plumbline_opt( 'trial_nights' ) ); ?></strong><span><?php esc_html_e( 'Nights to try it at home', 'plumbline' ); ?></span></div>
				<div><strong>100%</strong><span><?php esc_html_e( 'Parts sold separately', 'plumbline' ); ?></span></div>
				<div><strong>0</strong><span><?php esc_html_e( 'Foam fill in our packaging', 'plumbline' ); ?></span></div>
			</div>
		</div>
		<div class="mission-visual"><?php echo plumbline_illustration( 'mark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>

<?php
$plumbline_reviews = array();
if ( $plumbline_has_wc ) {
	$plumbline_reviews = get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'number'     => 3,
			'type'       => 'review',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'rating',
					'value'   => 4,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}
?>
<?php if ( $plumbline_reviews ) : ?>
<section class="section" aria-labelledby="reviews-title">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Verified reviews', 'plumbline' ); ?></span>
				<h2 id="reviews-title"><?php esc_html_e( 'What changes after week one.', 'plumbline' ); ?></h2>
			</div>
			<div class="review-summary">
				<?php if ( $plumbline_stats['count'] ) : ?>
					<span class="big"><?php echo esc_html( number_format_i18n( $plumbline_stats['average'], 1 ) ); ?></span>
					<span><?php echo plumbline_stars( $plumbline_stats['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><br>
					<?php
					/* translators: %s: count */
					printf( esc_html__( '%s reviews', 'plumbline' ), esc_html( number_format_i18n( $plumbline_stats['count'] ) ) );
					?>
					</span>
				<?php endif; ?>
				<a class="text-link" href="<?php echo esc_url( plumbline_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'plumbline' ); ?></a>
			</div>
		</div>
		<div class="review-grid">
			<?php foreach ( $plumbline_reviews as $plumbline_review ) : ?>
				<?php $plumbline_rating = (int) get_comment_meta( $plumbline_review->comment_ID, 'rating', true ); ?>
				<article class="review-card">
					<?php echo plumbline_stars( $plumbline_rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<blockquote><?php echo esc_html( wp_trim_words( $plumbline_review->comment_content, 40, '…' ) ); ?></blockquote>
					<a class="on-product" href="<?php echo esc_url( get_permalink( $plumbline_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $plumbline_review->comment_post_ID ) ); ?></a>
					<footer>
						<strong><?php echo esc_html( $plumbline_review->comment_author ); ?></strong>
						<?php if ( get_comment_meta( $plumbline_review->comment_ID, 'verified', true ) ) : ?>
							<span class="verified"><?php plumbline_the_icon( 'check', 'icon--sm' ); ?><?php esc_html_e( 'Verified buyer', 'plumbline' ); ?></span>
						<?php endif; ?>
					</footer>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$plumbline_posts = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<?php if ( $plumbline_posts->have_posts() ) : ?>
<section class="section section--tight" aria-labelledby="journal-title">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Setup guides', 'plumbline' ); ?></span>
				<h2 id="journal-title"><?php esc_html_e( 'Free fixes before you buy anything.', 'plumbline' ); ?></h2>
			</div>
			<?php if ( get_option( 'page_for_posts' ) ) : ?>
				<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="post-grid">
			<?php
			while ( $plumbline_posts->have_posts() ) :
				$plumbline_posts->the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<section class="section section--tight">
			<div class="container--narrow entry-content"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;
?>

<section class="section section--cream" aria-labelledby="faq-title">
	<div class="container faq-grid">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Good questions', 'plumbline' ); ?></span>
			<h2 id="faq-title"><?php esc_html_e( 'Before you sit down with us.', 'plumbline' ); ?></h2>
			<p class="lede"><?php esc_html_e( 'Still unsure? Our setup team answers every message within one working day.', 'plumbline' ); ?></p>
			<a class="button button--ghost" href="mailto:<?php echo esc_attr( antispambot( plumbline_opt( 'support_email' ) ) ); ?>"><?php plumbline_the_icon( 'mail' ); ?> <?php esc_html_e( 'Email the team', 'plumbline' ); ?></a>
		</div>
		<?php plumbline_faq_list( 'home' ); ?>
	</div>
</section>

<section class="section section--tight">
	<div class="container">
		<?php get_template_part( 'template-parts/newsletter' ); ?>
	</div>
</section>

<?php
get_footer();
