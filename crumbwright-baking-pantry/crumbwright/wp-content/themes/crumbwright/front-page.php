<?php
/**
 * Front page.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$crumbwright_has_wc   = class_exists( 'WooCommerce' );
$crumbwright_booking  = crumbwright_page_url_by_template( 'page-templates/template-booking.php' );
$crumbwright_pricing  = crumbwright_page_url_by_template( 'page-templates/template-pricing.php' );
$crumbwright_reviews  = crumbwright_page_url_by_template( 'page-templates/template-reviews.php' );
$crumbwright_compare  = crumbwright_page_url_by_template( 'page-templates/template-compare.php' );
$crumbwright_sourcing = get_page_by_path( 'our-sourcing' );
$crumbwright_sourcing = $crumbwright_sourcing ? get_permalink( $crumbwright_sourcing ) : '';
$crumbwright_hero_tag = $crumbwright_has_wc ? crumbwright_products_by_sku( array( 'CW-VAN-BEAN5' ) ) : array();
?>
<main id="main" class="cw-main cw-home">

	<section class="cw-hero">
		<div class="cw-wrap cw-hero__grid">
			<div class="cw-hero__copy">
				<p class="cw-eyebrow"><?php echo esc_html( crumbwright_mod( 'crumbwright_hero_eyebrow' ) ); ?></p>
				<h1><?php echo esc_html( crumbwright_mod( 'crumbwright_hero_title' ) ); ?></h1>
				<p class="cw-lede"><?php echo esc_html( crumbwright_mod( 'crumbwright_hero_text' ) ); ?></p>
				<div class="cw-hero__ctas">
					<a class="cw-btn" href="<?php echo esc_url( crumbwright_shop_url() ); ?>"><?php esc_html_e( 'Shop the pantry', 'crumbwright' ); ?></a>
					<a class="cw-btn cw-btn--ghost" href="<?php echo esc_url( $crumbwright_booking ); ?>"><?php esc_html_e( 'Book a baking class', 'crumbwright' ); ?></a>
				</div>
				<ul class="cw-hero__proof">
					<li><?php echo crumbwright_icon( 'scale' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Price per 100 g on everything', 'crumbwright' ); ?></li>
					<li><?php echo crumbwright_icon( 'snow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Cold-packed chocolate', 'crumbwright' ); ?></li>
					<li><?php echo crumbwright_icon( 'chef' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Free chef advice', 'crumbwright' ); ?></li>
				</ul>
			</div>
			<div class="cw-hero__art" aria-hidden="true">
				<div class="cw-hero__tile cw-hero__tile--a"><?php echo crumbwright_illustration( 'bar', 'meet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="cw-hero__tile cw-hero__tile--b"><?php echo crumbwright_illustration( 'bottle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="cw-hero__tile cw-hero__tile--c"><?php echo crumbwright_illustration( 'sack' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $crumbwright_hero_tag ) : ?>
					<?php $crumbwright_tag_product = $crumbwright_hero_tag[0]; ?>
					<div class="cw-hero__tag">
						<span><?php echo esc_html( $crumbwright_tag_product->get_meta( '_cw_origin' ) ); ?></span>
						<strong><?php echo esc_html( $crumbwright_tag_product->get_name() ); ?></strong>
						<?php echo wp_kses_post( crumbwright_unit_price( $crumbwright_tag_product ) ); ?>
					</div>
				<?php else : ?>
					<div class="cw-hero__tag"><span><?php esc_html_e( 'Sambava, Madagascar', 'crumbwright' ); ?></span><strong><?php esc_html_e( 'Grade A vanilla', 'crumbwright' ); ?></strong></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $crumbwright_has_wc ) : ?>
		<?php
		$crumbwright_departments = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		?>
		<?php if ( $crumbwright_departments && ! is_wp_error( $crumbwright_departments ) ) : ?>
			<section class="cw-section">
				<div class="cw-wrap">
					<?php crumbwright_section_head( __( 'Departments', 'crumbwright' ), __( 'A short shelf of very good things', 'crumbwright' ), crumbwright_shop_url(), __( 'Shop all', 'crumbwright' ) ); ?>
					<ul class="cw-depts">
						<?php foreach ( $crumbwright_departments as $crumbwright_term ) : ?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $crumbwright_term ) ); ?>">
									<span class="cw-depts__media"><?php echo crumbwright_category_media( $crumbwright_term ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<strong><?php echo esc_html( $crumbwright_term->name ); ?></strong>
									<?php /* translators: %d: number of products */ ?>
									<span><?php echo esc_html( sprintf( _n( '%d ingredient', '%d ingredients', $crumbwright_term->count, 'crumbwright' ), $crumbwright_term->count ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$crumbwright_bakes = taxonomy_exists( 'cw_bake' ) ? get_terms(
			array(
				'taxonomy'   => 'cw_bake',
				'hide_empty' => true,
			)
		) : array();
		$crumbwright_bake_icons = array(
			'bread-sourdough'    => '🥖',
			'viennoiserie'       => '🥐',
			'cakes'              => '🎂',
			'cookies-bars'       => '🍪',
			'macarons-meringues' => '🫧',
			'chocolate-work'     => '🍫',
		);
		?>
		<?php if ( $crumbwright_bakes && ! is_wp_error( $crumbwright_bakes ) ) : ?>
			<section class="cw-section cw-section--tint">
				<div class="cw-wrap">
					<?php crumbwright_section_head( __( 'Shop by bake', 'crumbwright' ), __( 'What are you baking this weekend?', 'crumbwright' ) ); ?>
					<ul class="cw-bakes">
						<?php foreach ( $crumbwright_bakes as $crumbwright_term ) : ?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $crumbwright_term ) ); ?>">
									<span class="cw-bakes__emoji" aria-hidden="true"><?php echo esc_html( isset( $crumbwright_bake_icons[ $crumbwright_term->slug ] ) ? $crumbwright_bake_icons[ $crumbwright_term->slug ] : '✦' ); ?></span>
									<strong><?php echo esc_html( $crumbwright_term->name ); ?></strong>
									<span><?php echo esc_html( wp_trim_words( $crumbwright_term->description, 10 ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<section class="cw-section">
			<div class="cw-wrap">
				<?php crumbwright_section_head( __( 'Pantry favourites', 'crumbwright' ), __( 'What bakers reorder most', 'crumbwright' ), crumbwright_shop_url() ); ?>
				<?php echo do_shortcode( '[products limit="8" columns="4" visibility="featured" orderby="popularity"]' ); ?>
			</div>
		</section>

		<section class="cw-band">
			<div class="cw-wrap cw-band__grid">
				<div>
					<p class="cw-eyebrow"><?php esc_html_e( 'Pantry Box & Restock', 'crumbwright' ); ?></p>
					<h2><?php esc_html_e( 'Never run out of the good vanilla again.', 'crumbwright' ); ?></h2>
					<p><?php esc_html_e( 'A monthly box of specialty ingredients with a recipe from our pastry team — or set any staple to restock on your schedule and save 10%. Skip or cancel any time.', 'crumbwright' ); ?></p>
					<a class="cw-btn cw-btn--light" href="<?php echo esc_url( $crumbwright_pricing ); ?>"><?php esc_html_e( 'See plans & pricing', 'crumbwright' ); ?></a>
				</div>
				<ul class="cw-band__steps">
					<li><strong>1</strong><span><?php esc_html_e( 'Pick a box: Weekend Baker, Bread Bench or Pastry Pro.', 'crumbwright' ); ?></span></li>
					<li><strong>2</strong><span><?php esc_html_e( 'We ship on the first business day of each month.', 'crumbwright' ); ?></span></li>
					<li><strong>3</strong><span><?php esc_html_e( 'Bake along with the recipe card — and share what you made.', 'crumbwright' ); ?></span></li>
				</ul>
			</div>
		</section>

		<?php
		$crumbwright_lists = array(
			array(
				'who'   => __( 'Inès · Head pastry chef', 'crumbwright' ),
				'title' => __( 'My croissant pantry', 'crumbwright' ),
				'note'  => __( 'The four things I won’t laminate without.', 'crumbwright' ),
				'skus'  => array( 'CW-FLR-T65', 'CW-LEV-GOLD', 'CW-LEV-MALT', 'CW-NUT-PIST' ),
			),
			array(
				'who'   => __( 'Dev · Bread lead', 'crumbwright' ),
				'title' => __( 'First sourdough, done right', 'crumbwright' ),
				'note'  => __( 'Start here and you’ll be baking open crumb in two weeks.', 'crumbwright' ),
				'skus'  => array( 'CW-LEV-SOUR', 'CW-FLR-BREAD', 'CW-FLR-EINK', 'CW-CHO-NIBS' ),
			),
			array(
				'who'   => __( 'Maren · Chocolate work', 'crumbwright' ),
				'title' => __( 'The bonbon starter shelf', 'crumbwright' ),
				'note'  => __( 'Temper, colour, fill — everything for your first box.', 'crumbwright' ),
				'skus'  => array( 'CW-CHO-70', 'CW-PAS-CBUT', 'CW-NUT-PRAL', 'CW-PAS-GLUC' ),
			),
		);
		?>
		<section class="cw-section">
			<div class="cw-wrap">
				<?php crumbwright_section_head( __( 'Baker lists', 'crumbwright' ), __( 'Shelves picked by the people who bake with them', 'crumbwright' ) ); ?>
				<div class="cw-lists">
					<?php foreach ( $crumbwright_lists as $crumbwright_list ) : ?>
						<?php $crumbwright_list_products = crumbwright_products_by_sku( $crumbwright_list['skus'] ); ?>
						<article class="cw-list-card">
							<p class="cw-list-card__who"><?php echo crumbwright_icon( 'chef' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $crumbwright_list['who'] ); ?></p>
							<h3><?php echo esc_html( $crumbwright_list['title'] ); ?></h3>
							<p><?php echo esc_html( $crumbwright_list['note'] ); ?></p>
							<?php if ( $crumbwright_list_products ) : ?>
								<ul>
									<?php foreach ( $crumbwright_list_products as $crumbwright_p ) : ?>
										<li>
											<a href="<?php echo esc_url( $crumbwright_p->get_permalink() ); ?>">
												<span class="cw-list-card__thumb"><?php echo crumbwright_product_media( $crumbwright_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
												<span><?php echo esc_html( $crumbwright_p->get_name() ); ?></span>
												<span class="cw-list-card__price"><?php echo wp_kses_post( $crumbwright_p->get_price_html() ); ?></span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="cw-section cw-section--origin">
		<div class="cw-wrap">
			<?php crumbwright_section_head( __( 'Know where it grew', 'crumbwright' ), __( 'Every ingredient has an address', 'crumbwright' ), $crumbwright_sourcing, __( 'Our sourcing', 'crumbwright' ) ); ?>
			<div class="cw-origins">
				<article>
					<p class="cw-origin"><?php echo crumbwright_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Sambava, Madagascar', 'crumbwright' ); ?></p>
					<h3><?php esc_html_e( 'Vanilla, cured slowly by a growers’ co-op', 'crumbwright' ); ?></h3>
					<p><?php esc_html_e( 'Hand-pollinated, sun-cured for months and bought at a published price above the market floor.', 'crumbwright' ); ?></p>
				</article>
				<article>
					<p class="cw-origin"><?php echo crumbwright_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Tumaco, Colombia', 'crumbwright' ); ?></p>
					<h3><?php esc_html_e( 'Cacao from a farmer-owned fermentary', 'crumbwright' ); ?></h3>
					<p><?php esc_html_e( 'Red-fruit, roasted-nut couverture made from beans fermented where they’re grown.', 'crumbwright' ); ?></p>
				</article>
				<article>
					<p class="cw-origin"><?php echo crumbwright_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Skagit Valley, Washington', 'crumbwright' ); ?></p>
					<h3><?php esc_html_e( 'Heritage wheat, stone-milled to order', 'crumbwright' ); ?></h3>
					<p><?php esc_html_e( 'Milled weeks — not months — before it reaches you, so it still tastes of the grain.', 'crumbwright' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="cw-section">
		<div class="cw-wrap cw-split">
			<div>
				<p class="cw-eyebrow"><?php esc_html_e( 'Bake Lab', 'crumbwright' ); ?></p>
				<h2><?php esc_html_e( 'Classes and chef advice, booked in a minute', 'crumbwright' ); ?></h2>
				<p><?php esc_html_e( 'Small-group classes in our kitchen, a sourdough starter clinic, and free 20-minute video calls with a pastry chef when a recipe goes sideways.', 'crumbwright' ); ?></p>
				<a class="cw-btn" href="<?php echo esc_url( $crumbwright_booking ); ?>"><?php echo crumbwright_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'See dates & book', 'crumbwright' ); ?></a>
			</div>
			<ul class="cw-sessions">
				<?php
				$crumbwright_services = function_exists( 'crumbwright_core_booking_services' ) ? array_slice( crumbwright_core_booking_services(), 0, 3, true ) : array();
				foreach ( $crumbwright_services as $crumbwright_slug => $crumbwright_svc ) :
					?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'service', $crumbwright_slug, $crumbwright_booking ) . '#cw-booking' ); ?>">
							<span class="cw-sessions__price"><?php echo esc_html( $crumbwright_svc[2] ); ?></span>
							<strong><?php echo esc_html( $crumbwright_svc[0] ); ?></strong>
							<span><?php echo esc_html( $crumbwright_svc[1] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="cw-section cw-section--tint">
		<div class="cw-wrap">
			<?php crumbwright_section_head( __( 'Compare before you buy', 'crumbwright' ), __( 'The swaps bakers ask about most', 'crumbwright' ), $crumbwright_compare, __( 'All comparisons', 'crumbwright' ) ); ?>
			<div class="cw-vs-grid">
				<a class="cw-vs" href="<?php echo esc_url( $crumbwright_compare . '#cocoa' ); ?>"><span><?php esc_html_e( 'Dutch-process', 'crumbwright' ); ?></span><em>vs</em><span><?php esc_html_e( 'Natural cocoa', 'crumbwright' ); ?></span></a>
				<a class="cw-vs" href="<?php echo esc_url( $crumbwright_compare . '#vanilla' ); ?>"><span><?php esc_html_e( 'Vanilla bean', 'crumbwright' ); ?></span><em>vs</em><span><?php esc_html_e( 'Paste vs extract', 'crumbwright' ); ?></span></a>
				<a class="cw-vs" href="<?php echo esc_url( $crumbwright_compare . '#flour' ); ?>"><span><?php esc_html_e( 'Bread flour', 'crumbwright' ); ?></span><em>vs</em><span><?php esc_html_e( '“00” vs T65', 'crumbwright' ); ?></span></a>
			</div>
		</div>
	</section>

	<?php
	$crumbwright_rating = function_exists( 'crumbwright_core_store_rating' ) ? crumbwright_core_store_rating() : null;
	$crumbwright_latest = function_exists( 'crumbwright_core_latest_reviews' ) ? crumbwright_core_latest_reviews( 3 ) : array();
	?>
	<?php if ( $crumbwright_latest ) : ?>
		<section class="cw-section">
			<div class="cw-wrap">
				<?php
				crumbwright_section_head(
					__( 'Baker reviews', 'crumbwright' ),
					/* translators: 1: average rating, 2: number of reviews */
					sprintf( __( '%1$s out of 5 from %2$s bakers', 'crumbwright' ), number_format_i18n( $crumbwright_rating['avg'], 1 ), number_format_i18n( $crumbwright_rating['count'] ) ),
					$crumbwright_reviews,
					__( 'Read all reviews', 'crumbwright' )
				);
				?>
				<div class="cw-review-grid">
					<?php
					foreach ( $crumbwright_latest as $crumbwright_c ) {
						echo crumbwright_core_review_card( $crumbwright_c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="cw-stats">
		<div class="cw-wrap">
			<p><strong>40+</strong><span><?php esc_html_e( 'small mills, co-ops & producers', 'crumbwright' ); ?></span></p>
			<p><strong>100%</strong><span><?php esc_html_e( 'of lots tested in our kitchen', 'crumbwright' ); ?></span></p>
			<p><strong>1–2 days</strong><span><?php esc_html_e( 'to weigh, pack and ship', 'crumbwright' ); ?></span></p>
			<p><strong>0</strong><span><?php esc_html_e( 'artificial vanillin, ever', 'crumbwright' ); ?></span></p>
		</div>
	</section>

	<?php
	$crumbwright_posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	?>
	<?php if ( $crumbwright_posts->have_posts() ) : ?>
		<section class="cw-section">
			<div class="cw-wrap">
				<?php crumbwright_section_head( __( 'From the test kitchen', 'crumbwright' ), __( 'Journal', 'crumbwright' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '' ); ?>
				<div class="cw-post-grid">
					<?php
					while ( $crumbwright_posts->have_posts() ) :
						$crumbwright_posts->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="cw-section cw-newsletter-band">
		<div class="cw-wrap cw-split">
			<div>
				<p class="cw-eyebrow"><?php esc_html_e( 'The baker’s letter', 'crumbwright' ); ?></p>
				<h2><?php esc_html_e( 'One recipe. One ingredient story. Twice a month.', 'crumbwright' ); ?></h2>
				<p><?php esc_html_e( 'Plus first dibs on class seats and new-harvest flours. No spam, unsubscribe in one click.', 'crumbwright' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/newsletter-form' ); ?>
		</div>
	</section>

	<?php
	if ( is_page() && have_posts() ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<section class="cw-section"><div class="cw-wrap cw-prose">';
				the_content();
				echo '</div></section>';
			}
		}
	}
	?>
</main>
<?php
get_footer();
