<?php
/**
 * Homepage.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();

$lh_wc      = class_exists( 'WooCommerce' );
$lh_shop    = $lh_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$lh_book    = function_exists( 'lhc_booking_page_url' ) ? lhc_booking_page_url() : '';
$lh_stats   = lullhaven_review_stats();
$lh_has_std = taxonomy_exists( 'lh_standard' );
?>

<section class="lh-hero">
	<div class="lh-container lh-hero__grid">
		<div class="lh-hero__copy">
			<p class="lh-eyebrow"><?php echo lullhaven_icon( 'shield', 16 ); // phpcs:ignore ?><?php echo esc_html( lullhaven_mod( 'lh_hero_eyebrow' ) ); ?></p>
			<h1 class="lh-hero__title"><?php echo esc_html( lullhaven_mod( 'lh_hero_title' ) ); ?></h1>
			<p class="lh-hero__text"><?php echo esc_html( lullhaven_mod( 'lh_hero_text' ) ); ?></p>
			<div class="lh-hero__ctas">
				<a class="button lh-btn lh-btn--primary lh-btn--lg" href="<?php echo esc_url( $lh_shop ); ?>"><?php echo esc_html( lullhaven_mod( 'lh_hero_cta' ) ); ?></a>
				<?php if ( $lh_book ) : ?>
					<a class="button lh-btn lh-btn--ghost lh-btn--lg" href="<?php echo esc_url( $lh_book ); ?>"><?php echo lullhaven_icon( 'cal', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Free safety consult', 'lullhaven-motion' ); ?></a>
				<?php endif; ?>
			</div>
			<ul class="lh-hero__proof">
				<?php if ( $lh_stats['total'] ) : ?>
					<li>
						<?php echo function_exists( 'lhc_stars' ) ? lhc_stars( $lh_stats['avg'] ) : ''; // phpcs:ignore ?>
						<span>
							<?php
							/* translators: 1: average rating, 2: review count */
							echo esc_html( sprintf( __( '%1$s from %2$s parent reviews', 'lullhaven-motion' ), number_format_i18n( $lh_stats['avg'], 1 ), number_format_i18n( $lh_stats['total'] ) ) );
							?>
						</span>
					</li>
				<?php endif; ?>
				<li><?php echo lullhaven_icon( 'flask', 18 ); // phpcs:ignore ?><span><?php esc_html_e( 'Third-party tested', 'lullhaven-motion' ); ?></span></li>
				<li><?php echo lullhaven_icon( 'return', 18 ); // phpcs:ignore ?><span><?php esc_html_e( '60-day returns', 'lullhaven-motion' ); ?></span></li>
			</ul>
		</div>
		<div class="lh-hero__media">
			<img src="<?php echo esc_url( lullhaven_mod( 'lh_hero_image' ) ); ?>" alt="<?php esc_attr_e( 'Baby resting under a soft organic blanket', 'lullhaven-motion' ); ?>" width="700" height="700" fetchpriority="high">
			<div class="lh-passport-card" aria-hidden="true">
				<p class="lh-passport-card__title"><?php echo lullhaven_icon( 'shield', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Safety passport', 'lullhaven-motion' ); ?></p>
				<p class="lh-passport-card__chips"><span>GOTS organic</span><span>OEKO-TEX 100</span></p>
				<p class="lh-passport-card__row"><strong><?php esc_html_e( 'Made without', 'lullhaven-motion' ); ?></strong> <?php esc_html_e( 'flame retardants, formaldehyde', 'lullhaven-motion' ); ?></p>
			</div>
		</div>
	</div>
</section>

<?php
// Shop by room & routine (category circles).
if ( $lh_wc ) :
	$lh_cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'number'     => 8,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $lh_cats && ! is_wp_error( $lh_cats ) ) :
		?>
		<section class="lh-section lh-cats">
			<div class="lh-container">
				<div class="lh-section__head">
					<h2 class="lh-section__title"><?php esc_html_e( 'Shop by room & routine', 'lullhaven-motion' ); ?></h2>
					<a class="lh-arrow-link" href="<?php echo esc_url( $lh_shop ); ?>"><?php esc_html_e( 'Shop all', 'lullhaven-motion' ); ?></a>
				</div>
				<ul class="lh-cat-grid">
					<?php foreach ( $lh_cats as $lh_cat ) : ?>
						<li>
							<a class="lh-cat" href="<?php echo esc_url( get_term_link( $lh_cat ) ); ?>">
								<span class="lh-cat__img"><img src="<?php echo esc_url( lullhaven_term_image_url( $lh_cat ) ); ?>" alt="" width="240" height="240" loading="lazy"></span>
								<span class="lh-cat__name"><?php echo esc_html( $lh_cat->name ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
		<?php
	endif;
endif;

// Product tabs.
if ( $lh_wc ) :
	$lh_tabs = array(
		'best' => array( __( 'Parent favourites', 'lullhaven-motion' ), '[products limit="8" columns="4" best_selling="true"]' ),
		'new'  => array( __( 'New arrivals', 'lullhaven-motion' ), '[products limit="8" columns="4" orderby="date" order="DESC"]' ),
		'sale' => array( __( 'Bundles & deals', 'lullhaven-motion' ), '[products limit="8" columns="4" on_sale="true"]' ),
	);
	$lh_panels = array();
	foreach ( $lh_tabs as $lh_key => $lh_tab ) {
		$lh_html = do_shortcode( $lh_tab[1] );
		if ( false !== strpos( $lh_html, 'li class' ) || false !== strpos( $lh_html, 'product type-product' ) ) {
			$lh_panels[ $lh_key ] = array( $lh_tab[0], $lh_html );
		}
	}
	if ( $lh_panels ) :
		?>
		<section class="lh-section lh-products-tabs" data-lh-tabs>
			<div class="lh-container">
				<div class="lh-section__head">
					<h2 class="lh-section__title"><?php esc_html_e( 'Safe picks, loved by parents', 'lullhaven-motion' ); ?></h2>
					<div class="lh-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Product collections', 'lullhaven-motion' ); ?>">
						<?php
						$lh_i = 0;
						foreach ( $lh_panels as $lh_key => $lh_panel ) :
							?>
							<button type="button" role="tab" id="lh-tab-<?php echo esc_attr( $lh_key ); ?>" aria-controls="lh-panel-<?php echo esc_attr( $lh_key ); ?>" aria-selected="<?php echo 0 === $lh_i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $lh_i ? '0' : '-1'; ?>"><?php echo esc_html( $lh_panel[0] ); ?></button>
							<?php
							$lh_i++;
						endforeach;
						?>
					</div>
				</div>
				<?php
				$lh_i = 0;
				foreach ( $lh_panels as $lh_key => $lh_panel ) :
					?>
					<div role="tabpanel" id="lh-panel-<?php echo esc_attr( $lh_key ); ?>" aria-labelledby="lh-tab-<?php echo esc_attr( $lh_key ); ?>" <?php echo 0 === $lh_i ? '' : 'hidden'; ?>>
						<?php echo $lh_panel[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce shortcode output. ?>
					</div>
					<?php
					$lh_i++;
				endforeach;
				?>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<section class="lh-section lh-promise">
	<div class="lh-container">
		<div class="lh-section__head lh-section__head--center">
			<p class="lh-eyebrow"><?php esc_html_e( 'What “baby-safe” means here', 'lullhaven-motion' ); ?></p>
			<h2 class="lh-section__title"><?php esc_html_e( 'Fewer products. Better checked. Fully explained.', 'lullhaven-motion' ); ?></h2>
		</div>
		<div class="lh-promise__grid">
			<article class="lh-promise__item">
				<span class="lh-promise__icon"><?php echo lullhaven_icon( 'flask', 28 ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'Proof, not promises', 'lullhaven-motion' ); ?></h3>
				<p><?php esc_html_e( 'We ask makers for current third-party test reports — CPSIA, ASTM F963, GREENGUARD Gold, OEKO-TEX — before anything reaches the shop.', 'lullhaven-motion' ); ?></p>
			</article>
			<article class="lh-promise__item">
				<span class="lh-promise__icon"><?php echo lullhaven_icon( 'eye', 28 ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'Every material disclosed', 'lullhaven-motion' ); ?></h3>
				<p><?php esc_html_e( 'Each product carries a safety passport: what it’s made of, what it’s made without, the ages it suits and how to use it safely.', 'lullhaven-motion' ); ?></p>
			</article>
			<article class="lh-promise__item">
				<span class="lh-promise__icon"><?php echo lullhaven_icon( 'heart', 28 ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'Parent-tested at home', 'lullhaven-motion' ); ?></h3>
				<p><?php esc_html_e( 'Our team washes, drops, chews (well, our kids do) and lives with every product before we recommend it.', 'lullhaven-motion' ); ?></p>
			</article>
		</div>
		<?php
		$lh_std_page = get_page_by_path( 'safety-standards' );
		if ( $lh_std_page ) :
			?>
			<p class="lh-center"><a class="lh-arrow-link" href="<?php echo esc_url( get_permalink( $lh_std_page ) ); ?>"><?php esc_html_e( 'Read our safety standards', 'lullhaven-motion' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>

<?php
// Shop by age + certification (internal links to SEO landing pages).
if ( $lh_has_std ) :
	$lh_ages = get_terms(
		array(
			'taxonomy'   => 'lh_age',
			'hide_empty' => true,
		)
	);
	$lh_stds = get_terms(
		array(
			'taxonomy'   => 'lh_standard',
			'hide_empty' => true,
		)
	);
	if ( ( $lh_ages && ! is_wp_error( $lh_ages ) ) || ( $lh_stds && ! is_wp_error( $lh_stds ) ) ) :
		?>
		<section class="lh-section lh-finder">
			<div class="lh-container lh-finder__grid">
				<?php if ( $lh_ages && ! is_wp_error( $lh_ages ) ) : ?>
					<div>
						<h2 class="lh-section__title lh-section__title--sm"><?php esc_html_e( 'Shop by age', 'lullhaven-motion' ); ?></h2>
						<ul class="lh-pill-row">
							<?php foreach ( function_exists( 'lhc_sort_age_terms' ) ? lhc_sort_age_terms( $lh_ages ) : $lh_ages as $lh_t ) : ?>
								<li><a class="lh-pill lh-pill--lg" href="<?php echo esc_url( get_term_link( $lh_t ) ); ?>"><?php echo esc_html( $lh_t->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php if ( $lh_stds && ! is_wp_error( $lh_stds ) ) : ?>
					<div>
						<h2 class="lh-section__title lh-section__title--sm"><?php esc_html_e( 'Shop by certification', 'lullhaven-motion' ); ?></h2>
						<ul class="lh-pill-row">
							<?php foreach ( $lh_stds as $lh_t ) : ?>
								<li><a class="lh-pill lh-pill--lg" href="<?php echo esc_url( get_term_link( $lh_t ) ); ?>"><?php echo lullhaven_icon( 'shield', 16 ); // phpcs:ignore ?><?php echo esc_html( $lh_t->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endif;
endif;

// Safety consult banner.
if ( $lh_book ) :
	?>
	<section class="lh-section">
		<div class="lh-container">
			<div class="lh-consult">
				<img class="lh-consult__img" src="<?php echo esc_url( lullhaven_mod( 'lh_consult_image' ) ); ?>" alt="<?php esc_attr_e( 'Parent holding a smiling baby at home', 'lullhaven-motion' ); ?>" width="600" height="450" loading="lazy">
				<div class="lh-consult__copy">
					<p class="lh-eyebrow lh-eyebrow--light"><?php echo lullhaven_icon( 'cal', 16 ); // phpcs:ignore ?><?php esc_html_e( 'Free · 20 minutes · On video', 'lullhaven-motion' ); ?></p>
					<h2><?php echo esc_html( lullhaven_mod( 'lh_consult_title' ) ); ?></h2>
					<p><?php echo esc_html( lullhaven_mod( 'lh_consult_text' ) ); ?></p>
					<div class="lh-hero__ctas">
						<a class="button lh-btn lh-btn--peach lh-btn--lg" href="<?php echo esc_url( $lh_book ); ?>"><?php esc_html_e( 'Book my free consult', 'lullhaven-motion' ); ?></a>
						<?php
						$lh_pricing = get_page_by_path( 'bundles-pricing' );
						if ( $lh_pricing ) :
							?>
							<a class="lh-arrow-link lh-arrow-link--light" href="<?php echo esc_url( get_permalink( $lh_pricing ) ); ?>"><?php esc_html_e( 'See in-home audits & bundles', 'lullhaven-motion' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
endif;

// Editorial comparisons (SEO pages built with [lullhaven_compare ids=...]).
global $wpdb;
$lh_compare_pages = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->prepare(
		"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY menu_order, post_date DESC LIMIT 3",
		'%' . $wpdb->esc_like( '[lullhaven_compare ids=' ) . '%'
	)
);
if ( $lh_compare_pages ) :
	?>
	<section class="lh-section lh-guides">
		<div class="lh-container">
			<div class="lh-section__head">
				<div>
					<p class="lh-eyebrow"><?php echo lullhaven_icon( 'scale', 16 ); // phpcs:ignore ?><?php esc_html_e( 'Side-by-side', 'lullhaven-motion' ); ?></p>
					<h2 class="lh-section__title"><?php esc_html_e( 'Compare before you buy', 'lullhaven-motion' ); ?></h2>
				</div>
				<?php if ( function_exists( 'lhc_compare_page_url' ) ) : ?>
					<a class="lh-arrow-link" href="<?php echo esc_url( lhc_compare_page_url() ); ?>"><?php esc_html_e( 'Build your own comparison', 'lullhaven-motion' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="lh-guide-grid">
				<?php foreach ( $lh_compare_pages as $lh_pid ) : ?>
					<a class="lh-guide" href="<?php echo esc_url( get_permalink( $lh_pid ) ); ?>">
						<span class="lh-guide__tag"><?php esc_html_e( 'Comparison', 'lullhaven-motion' ); ?></span>
						<h3><?php echo esc_html( get_the_title( $lh_pid ) ); ?></h3>
						<p><?php echo esc_html( wp_trim_words( get_post_field( 'post_excerpt', $lh_pid ), 22 ) ); ?></p>
						<span class="lh-arrow-link"><?php esc_html_e( 'Read the comparison', 'lullhaven-motion' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endif;

// Reviews.
if ( shortcode_exists( 'lullhaven_reviews' ) && $lh_stats['total'] ) :
	$lh_reviews_page = get_page_by_path( 'reviews' );
	?>
	<section class="lh-section lh-section--tint">
		<div class="lh-container">
			<div class="lh-section__head">
				<h2 class="lh-section__title"><?php esc_html_e( 'Real reviews from real parents', 'lullhaven-motion' ); ?></h2>
				<?php if ( $lh_reviews_page ) : ?>
					<a class="lh-arrow-link" href="<?php echo esc_url( get_permalink( $lh_reviews_page ) ); ?>"><?php esc_html_e( 'Read all reviews', 'lullhaven-motion' ); ?></a>
				<?php endif; ?>
			</div>
			<?php echo do_shortcode( '[lullhaven_reviews limit="3" min_rating="4"]' ); ?>
		</div>
	</section>
	<?php
endif;

// Journal.
$lh_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $lh_posts->have_posts() ) :
	?>
	<section class="lh-section">
		<div class="lh-container">
			<div class="lh-section__head">
				<h2 class="lh-section__title"><?php esc_html_e( 'From the journal', 'lullhaven-motion' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="lh-arrow-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides', 'lullhaven-motion' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="lh-post-grid">
				<?php
				while ( $lh_posts->have_posts() ) :
					$lh_posts->the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
