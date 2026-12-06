<?php
/**
 * Home page: hero, regions, categories, featured, Home Try-On, curated lists,
 * craft guide, studio sessions, price transparency, reviews, journal, newsletter.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$weftmark_wc     = class_exists( 'WooCommerce' );
$weftmark_hero   = $weftmark_wc ? weftmark_products_by_sku( array( 'WM-SAR-AJR01', 'WM-KUR-DAB01', 'WM-FTW-KOL01' ) ) : array();
$weftmark_rating = function_exists( 'weftmark_core_store_rating' ) ? weftmark_core_store_rating() : array();
$weftmark_shop   = weftmark_shop_url();
?>
<main id="main" class="wm-main wm-home">

	<section class="wm-hero">
		<div class="wm-wrap wm-hero__grid">
			<div class="wm-hero__copy">
				<p class="wm-eyebrow"><?php echo esc_html( weftmark_mod( 'weftmark_hero_eyebrow' ) ); ?></p>
				<h1><?php echo esc_html( weftmark_mod( 'weftmark_hero_title' ) ); ?></h1>
				<p class="wm-lede"><?php echo esc_html( weftmark_mod( 'weftmark_hero_text' ) ); ?></p>
				<div class="wm-hero__ctas">
					<a class="wm-btn" href="<?php echo esc_url( $weftmark_shop ); ?>"><?php esc_html_e( 'Shop the edit', 'weftmark' ); ?></a>
					<a class="wm-btn wm-btn--ghost" href="<?php echo esc_url( weftmark_booking_url( 'home-tryon' ) ); ?>"><?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Try at home, free', 'weftmark' ); ?></a>
				</div>
				<ul class="wm-hero__proof">
					<?php if ( ! empty( $weftmark_rating['count'] ) ) : ?>
						<?php /* translators: 1: average rating, 2: review count */ ?>
						<li><strong><?php echo esc_html( number_format_i18n( $weftmark_rating['avg'], 1 ) ); ?>★</strong> <?php echo esc_html( sprintf( _n( 'from %s review', 'from %s reviews', $weftmark_rating['count'], 'weftmark' ), number_format_i18n( $weftmark_rating['count'] ) ) ); ?></li>
						<?php if ( ! empty( $weftmark_rating['truefit'] ) ) : ?>
							<?php /* translators: %d: percent */ ?>
							<li><strong><?php echo esc_html( $weftmark_rating['truefit'] . '%' ); ?></strong> <?php esc_html_e( 'say it fits true to size', 'weftmark' ); ?></li>
						<?php endif; ?>
					<?php endif; ?>
					<li><strong>33–45%</strong> <?php esc_html_e( 'of every price goes to the makers', 'weftmark' ); ?></li>
				</ul>
			</div>
			<div class="wm-hero__art">
				<?php if ( $weftmark_hero ) : ?>
					<?php foreach ( $weftmark_hero as $weftmark_i => $weftmark_p ) : ?>
						<a class="wm-hero__piece wm-hero__piece--<?php echo esc_attr( $weftmark_i + 1 ); ?>" href="<?php echo esc_url( $weftmark_p->get_permalink() ); ?>">
							<?php echo weftmark_product_media( $weftmark_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="wm-hero__tag">
								<strong><?php echo esc_html( $weftmark_p->get_name() ); ?></strong>
								<span><?php echo esc_html( $weftmark_p->get_meta( '_wm_origin' ) ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="wm-hero__piece wm-hero__piece--1"><?php echo weftmark_illustration( 'saree', '#b8452f', 'block-print', '', '#2b3a6b' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="wm-hero__piece wm-hero__piece--2"><?php echo weftmark_illustration( 'kurta', '#2b3a6b', 'block-print', '', '#e0a63a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="wm-hero__piece wm-hero__piece--3"><?php echo weftmark_illustration( 'footwear', '#8a5a3b', 'leather', '', '#e0a63a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<?php
				$weftmark_trace = array();
				if ( $weftmark_hero ) {
					$weftmark_first = $weftmark_hero[0];
					$weftmark_trace = array_filter(
						array(
							'pin'  => $weftmark_first->get_meta( '_wm_origin' ),
							'hand' => function_exists( 'weftmark_core_days_label' ) ? weftmark_core_days_label( $weftmark_first ) : '',
							/* translators: %d: percent */
							'loom' => (int) $weftmark_first->get_meta( '_wm_share' ) ? sprintf( __( '%d%% to the makers', 'weftmark' ), (int) $weftmark_first->get_meta( '_wm_share' ) ) : '',
						)
					);
				}
				?>
				<?php if ( $weftmark_trace ) : ?>
					<div class="wm-hero__trace" aria-hidden="true">
						<?php foreach ( $weftmark_trace as $weftmark_icon_key => $weftmark_text ) : ?>
							<span><?php echo weftmark_icon( $weftmark_icon_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $weftmark_text ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="wm-promise-strip" aria-label="<?php esc_attr_e( 'Why Weftmark', 'weftmark' ); ?>">
		<div class="wm-wrap">
			<ul>
				<li><?php echo weftmark_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Traced to the loom', 'weftmark' ); ?></strong> <?php esc_html_e( 'Region, maker & hand-work days on every piece', 'weftmark' ); ?></span></li>
				<li><?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Free Home Try-On', 'weftmark' ); ?></strong> <?php esc_html_e( 'Up to 4 pieces, 5 days, 9 cities', 'weftmark' ); ?></span></li>
				<li><?php echo weftmark_icon( 'needle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Hemmed to your height', 'weftmark' ); ?></strong> <?php esc_html_e( 'By our studio tailor, from ₹249', 'weftmark' ); ?></span></li>
				<li><?php echo weftmark_icon( 'repeat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><strong><?php esc_html_e( 'Fair Fit Promise', 'weftmark' ); ?></strong> <?php esc_html_e( 'Free size exchange within 15 days', 'weftmark' ); ?></span></li>
			</ul>
		</div>
	</section>

	<?php
	$weftmark_regions = taxonomy_exists( 'wm_region' ) ? get_terms(
		array(
			'taxonomy'   => 'wm_region',
			'hide_empty' => true,
			'number'     => 10,
		)
	) : array();
	?>
	<?php if ( $weftmark_regions && ! is_wp_error( $weftmark_regions ) ) : ?>
		<section class="wm-section" id="regions">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Shop by region', 'weftmark' ), __( 'Ten regions, one signature craft each', 'weftmark' ), weftmark_page_url( 'our-makers' ), __( 'Meet the makers', 'weftmark' ) ); ?>
				<ul class="wm-region-grid">
					<?php foreach ( $weftmark_regions as $weftmark_region ) : ?>
						<li>
							<a class="wm-region" href="<?php echo esc_url( get_term_link( $weftmark_region ) ); ?>">
								<span class="wm-region__swatch"><?php echo weftmark_region_swatch( $weftmark_region->slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<strong><?php echo esc_html( $weftmark_region->name ); ?></strong>
								<span><?php echo esc_html( wp_trim_words( $weftmark_region->description, 9, '…' ) ); ?></span>
								<small>
									<?php
									/* translators: %d: number of pieces */
									echo esc_html( sprintf( _n( '%d piece', '%d pieces', $weftmark_region->count, 'weftmark' ), $weftmark_region->count ) );
									?>
								</small>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $weftmark_wc ) : ?>
		<?php
		$weftmark_cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		?>
		<?php if ( $weftmark_cats && ! is_wp_error( $weftmark_cats ) ) : ?>
			<section class="wm-section wm-section--tint" id="categories">
				<div class="wm-wrap">
					<?php weftmark_section_head( __( 'Shop by category', 'weftmark' ), __( 'A short edit, not an endless rail', 'weftmark' ), $weftmark_shop, __( 'Shop everything', 'weftmark' ) ); ?>
					<ul class="wm-cat-grid">
						<?php foreach ( $weftmark_cats as $weftmark_cat ) : ?>
							<li>
								<a class="wm-cat" href="<?php echo esc_url( get_term_link( $weftmark_cat ) ); ?>">
									<span class="wm-cat__media"><?php echo weftmark_category_media( $weftmark_cat ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<strong><?php echo esc_html( $weftmark_cat->name ); ?></strong>
									<span><?php /* translators: %d: count */ echo esc_html( sprintf( _n( '%d piece', '%d pieces', $weftmark_cat->count, 'weftmark' ), $weftmark_cat->count ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<section class="wm-section" id="featured">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Curator’s picks', 'weftmark' ), __( 'This season from the looms', 'weftmark' ), $weftmark_shop ); ?>
				<?php echo do_shortcode( '[products limit="8" columns="4" visibility="featured" orderby="menu_order" order="ASC"]' ); ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="wm-band wm-band--indigo" id="try-at-home">
		<div class="wm-wrap wm-twocol">
			<div>
				<p class="wm-eyebrow"><?php esc_html_e( 'Home Try-On', 'weftmark' ); ?></p>
				<h2><?php esc_html_e( 'Feel the handloom before you buy it', 'weftmark' ); ?></h2>
				<p><?php esc_html_e( 'Handwoven cloth is hard to judge on a screen. Tap “Try at home” on up to four pieces, pick a delivery day, and keep them for five days. Pay only for what you keep — we collect the rest.', 'weftmark' ); ?></p>
				<p class="wm-cities">
					<?php
					$weftmark_cities = function_exists( 'weftmark_core_tryon_cities' ) ? weftmark_core_tryon_cities() : array();
					echo esc_html( $weftmark_cities ? implode( ' · ', $weftmark_cities ) : __( 'Bengaluru · Mumbai · Delhi NCR · Pune · Hyderabad · Chennai · Kolkata · Ahmedabad · Jaipur', 'weftmark' ) );
					?>
				</p>
				<div class="wm-hero__ctas">
					<a class="wm-btn wm-btn--saffron" href="<?php echo esc_url( add_query_arg( 'tryon', 1, $weftmark_shop ) ); ?>"><?php esc_html_e( 'Browse Try-On pieces', 'weftmark' ); ?></a>
					<a class="wm-btn wm-btn--light" href="<?php echo esc_url( weftmark_booking_url( 'home-tryon' ) ); ?>"><?php esc_html_e( 'How it works', 'weftmark' ); ?></a>
				</div>
			</div>
			<ol class="wm-steps">
				<li><span>1</span><strong><?php esc_html_e( 'Pick up to 4 pieces', 'weftmark' ); ?></strong><?php esc_html_e( 'Look for the house icon. Mix sizes if you’re unsure.', 'weftmark' ); ?></li>
				<li><span>2</span><strong><?php esc_html_e( 'Choose a delivery window', 'weftmark' ); ?></strong><?php esc_html_e( 'Morning or evening, any day in the next two months.', 'weftmark' ); ?></li>
				<li><span>3</span><strong><?php esc_html_e( 'Wear them for 5 days', 'weftmark' ); ?></strong><?php esc_html_e( 'Tags on. Show your mother. Check the drape in daylight.', 'weftmark' ); ?></li>
				<li><span>4</span><strong><?php esc_html_e( 'Keep what you love', 'weftmark' ); ?></strong><?php esc_html_e( 'Pay by UPI or cash; our courier collects the rest.', 'weftmark' ); ?></li>
			</ol>
		</div>
	</section>

	<?php
	$weftmark_lists = array(
		array( __( 'The Kutch wardrobe', 'weftmark' ), __( 'Madder and indigo Ajrakh, mirror-work and hand-stitched juttis — one region, head to toe.', 'weftmark' ), array( 'WM-KUR-AJR02', 'WM-DRP-AJR02', 'WM-FTW-JUT03', 'WM-ACC-AJR02' ), 'kutch' ),
		array( __( 'Wedding guest, made to keep', 'weftmark' ), __( 'Banarasi silk and brocade you’ll wear to the next ten weddings, not rent for one.', 'weftmark' ), array( 'WM-SAR-BNR04', 'WM-KUR-BAN05', 'WM-DRP-BAN03', 'WM-ACC-BNR03' ), 'varanasi' ),
		array( __( 'Monsoon office', 'weftmark' ), __( 'Quick-dry handloom, a Kullu layer for the AC and Kolhapuris that don’t mind puddles.', 'weftmark' ), array( 'WM-SHT-KAL01', 'WM-JKT-KUL01', 'WM-DRS-CHN03', 'WM-FTW-KOL01' ), 'kullu' ),
	);
	?>
	<?php if ( $weftmark_wc ) : ?>
		<section class="wm-section" id="curated">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Curated edits', 'weftmark' ), __( 'Put together by our stylists', 'weftmark' ) ); ?>
				<div class="wm-edits">
					<?php foreach ( $weftmark_lists as $weftmark_list ) : ?>
						<?php $weftmark_items = weftmark_products_by_sku( $weftmark_list[2] ); ?>
						<?php
						if ( ! $weftmark_items ) {
							continue;
						}
						?>
						<article class="wm-edit">
							<div class="wm-edit__head">
								<span class="wm-edit__swatch"><?php echo weftmark_region_swatch( $weftmark_list[3] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div>
									<h3><?php echo esc_html( $weftmark_list[0] ); ?></h3>
									<p><?php echo esc_html( $weftmark_list[1] ); ?></p>
								</div>
							</div>
							<ul class="wm-edit__items">
								<?php foreach ( $weftmark_items as $weftmark_p ) : ?>
									<li>
										<a href="<?php echo esc_url( $weftmark_p->get_permalink() ); ?>">
											<span class="wm-edit__media"><?php echo weftmark_product_media( $weftmark_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
											<span class="wm-edit__name"><?php echo esc_html( $weftmark_p->get_name() ); ?></span>
											<span class="wm-edit__price"><?php echo wp_kses_post( $weftmark_p->get_price_html() ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
							<?php $weftmark_ids = implode( ',', array_map( static function ( $p ) { return $p->get_id(); }, $weftmark_items ) ); ?>
							<p class="wm-edit__foot">
								<a class="wm-link-arrow" href="<?php echo esc_url( add_query_arg( 'compare', $weftmark_ids, weftmark_page_url_by_template( 'page-templates/template-compare.php' ) ) ); ?>"><?php esc_html_e( 'Compare these', 'weftmark' ); ?> <?php echo weftmark_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$weftmark_crafts = taxonomy_exists( 'wm_craft' ) ? get_terms(
		array(
			'taxonomy'   => 'wm_craft',
			'hide_empty' => true,
			'number'     => 8,
		)
	) : array();
	?>
	<?php if ( $weftmark_crafts && ! is_wp_error( $weftmark_crafts ) ) : ?>
		<section class="wm-section wm-section--tint" id="crafts">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Craft guide', 'weftmark' ), __( 'Know what you’re wearing', 'weftmark' ), weftmark_page_url_by_template( 'page-templates/template-compare.php' ), __( 'Compare crafts', 'weftmark' ) ); ?>
				<ul class="wm-craft-grid">
					<?php foreach ( $weftmark_crafts as $weftmark_craft ) : ?>
						<li>
							<a class="wm-craft" href="<?php echo esc_url( get_term_link( $weftmark_craft ) ); ?>">
								<span class="wm-craft__pattern" aria-hidden="true">
									<svg viewBox="0 0 120 60" xmlns="http://www.w3.org/2000/svg"><defs><?php echo weftmark_craft_pattern( 'wm-c-' . $weftmark_craft->slug, $weftmark_craft->slug, '#26305a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></defs><rect width="120" height="60" fill="url(#wm-c-<?php echo esc_attr( $weftmark_craft->slug ); ?>)"/></svg>
								</span>
								<strong><?php echo esc_html( $weftmark_craft->name ); ?></strong>
								<span><?php echo esc_html( wp_trim_words( $weftmark_craft->description, 18, '…' ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( function_exists( 'weftmark_core_booking_services' ) ) : ?>
		<section class="wm-section" id="studio">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Studio sessions', 'weftmark' ), __( 'Fittings, drapes and print workshops', 'weftmark' ), weftmark_booking_url(), __( 'Book a session', 'weftmark' ) ); ?>
				<ul class="wm-service-grid">
					<?php foreach ( weftmark_core_booking_services() as $weftmark_slug => $weftmark_svc ) : ?>
						<li>
							<a class="wm-service-card" href="<?php echo esc_url( weftmark_booking_url( $weftmark_slug ) . '#wm-booking' ); ?>">
								<span class="wm-service-card__price"><?php echo esc_html( $weftmark_svc[2] ); ?></span>
								<strong><?php echo esc_html( $weftmark_svc[0] ); ?></strong>
								<span><?php echo esc_html( $weftmark_svc[1] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$weftmark_example = $weftmark_hero ? $weftmark_hero[0] : null;
	?>
	<?php if ( $weftmark_example && function_exists( 'weftmark_core_breakdown_html' ) ) : ?>
		<section class="wm-section wm-section--oat" id="transparency">
			<div class="wm-wrap wm-twocol">
				<div>
					<p class="wm-eyebrow"><?php esc_html_e( 'Price transparency', 'weftmark' ); ?></p>
					<h2><?php esc_html_e( 'See where every rupee goes', 'weftmark' ); ?></h2>
					<p><?php esc_html_e( 'Every product page splits its price between the artisans, materials, finishing, shipping and us. Makers are paid in full before the cloth leaves the loom — never on sale-or-return.', 'weftmark' ); ?></p>
					<a class="wm-link-arrow" href="<?php echo esc_url( weftmark_page_url_by_template( 'page-templates/template-pricing.php' ) ); ?>"><?php esc_html_e( 'How we price & membership', 'weftmark' ); ?> <?php echo weftmark_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<div class="wm-breakdown wm-breakdown--card">
					<p class="wm-breakdown__title"><a href="<?php echo esc_url( $weftmark_example->get_permalink() ); ?>"><?php echo esc_html( $weftmark_example->get_name() ); ?></a> <span><?php echo wp_kses_post( $weftmark_example->get_price_html() ); ?></span></p>
					<?php echo weftmark_core_breakdown_html( $weftmark_example, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $weftmark_reviews = function_exists( 'weftmark_core_latest_reviews' ) ? weftmark_core_latest_reviews( 3 ) : array(); ?>
	<?php if ( $weftmark_reviews ) : ?>
		<section class="wm-section" id="reviews">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'Reviews & fit notes', 'weftmark' ), __( 'Worn, washed and reviewed', 'weftmark' ), weftmark_page_url_by_template( 'page-templates/template-reviews.php' ), __( 'Read all reviews', 'weftmark' ) ); ?>
				<div class="wm-review-grid">
					<?php
					foreach ( $weftmark_reviews as $weftmark_c ) {
						echo weftmark_core_review_card( $weftmark_c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$weftmark_posts = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post_status'    => 'publish',
		)
	);
	?>
	<?php if ( $weftmark_posts ) : ?>
		<section class="wm-section wm-section--tint" id="journal">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'The Journal', 'weftmark' ), __( 'Craft guides & care', 'weftmark' ), get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '', __( 'All stories', 'weftmark' ) ); ?>
				<div class="wm-post-grid">
					<?php
					global $post;
					foreach ( $weftmark_posts as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/content-card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="wm-section wm-letter" id="letter">
		<div class="wm-wrap wm-twocol">
			<div>
				<p class="wm-eyebrow"><?php esc_html_e( 'The Loom Letter', 'weftmark' ); ?></p>
				<h2><?php esc_html_e( 'First look at new drops from the looms', 'weftmark' ); ?></h2>
				<p><?php esc_html_e( 'Small batches sell out. Tell us your favourite region and we’ll write when its next batch lands.', 'weftmark' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/newsletter-form', null, array( 'source' => 'home' ) ); ?>
		</div>
	</section>

	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<section class="wm-section"><div class="wm-wrap wm-prose">';
				the_content();
				echo '</div></section>';
			}
		}
	}
	?>
</main>
<?php
get_footer();
