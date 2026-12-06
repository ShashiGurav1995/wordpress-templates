<?php
/**
 * Front page.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$panforge_has_wc   = class_exists( 'WooCommerce' );
$panforge_booking  = panforge_page_url_by_template( 'page-templates/template-booking.php' );
$panforge_pricing  = panforge_page_url_by_template( 'page-templates/template-pricing.php' );
$panforge_reviews  = panforge_page_url_by_template( 'page-templates/template-reviews.php' );
$panforge_compare  = panforge_page_url_by_template( 'page-templates/template-compare.php' );
$panforge_sourcing = get_page_by_path( 'our-makers' );
$panforge_sourcing = $panforge_sourcing ? get_permalink( $panforge_sourcing ) : '';
$panforge_hero_tag = $panforge_has_wc ? panforge_products_by_sku( array( 'PF-KNF-GYU210' ) ) : array();
?>
<main id="main" class="pf-main pf-home">

	<section class="pf-hero">
		<div class="pf-wrap pf-hero__grid">
			<div class="pf-hero__copy">
				<p class="pf-eyebrow"><?php echo esc_html( panforge_mod( 'panforge_hero_eyebrow' ) ); ?></p>
				<h1><?php echo esc_html( panforge_mod( 'panforge_hero_title' ) ); ?></h1>
				<p class="pf-lede"><?php echo esc_html( panforge_mod( 'panforge_hero_text' ) ); ?></p>
				<div class="pf-hero__ctas">
					<a class="pf-btn" href="<?php echo esc_url( panforge_shop_url() ); ?>"><?php esc_html_e( 'Shop the tools', 'panforge' ); ?></a>
					<a class="pf-btn pf-btn--ghost" href="<?php echo esc_url( $panforge_booking ); ?>"><?php esc_html_e( 'Book a sharpening slot', 'panforge' ); ?></a>
				</div>
				<ul class="pf-hero__proof">
					<li><?php echo panforge_icon( 'knife' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Free sharpening for life', 'panforge' ); ?></li>
					<li><?php echo panforge_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Every maker named', 'panforge' ); ?></li>
					<li><?php echo panforge_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '60-day returns, even used', 'panforge' ); ?></li>
				</ul>
			</div>
			<div class="pf-hero__art" aria-hidden="true">
				<div class="pf-hero__tile pf-hero__tile--a"><?php echo panforge_sku_media( 'PF-KNF-GYU210', 'knife', 'woocommerce_single', 'meet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="pf-hero__tile pf-hero__tile--b"><?php echo panforge_sku_media( 'PF-PAN-CS28', 'skillet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="pf-hero__tile pf-hero__tile--c"><?php echo panforge_sku_media( 'PF-SHP-WS1060', 'stone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $panforge_hero_tag ) : ?>
					<?php $panforge_tag_product = $panforge_hero_tag[0]; ?>
					<a class="pf-hero__tag" href="<?php echo esc_url( $panforge_tag_product->get_permalink() ); ?>">
						<span><?php echo esc_html( $panforge_tag_product->get_meta( '_pf_origin' ) ); ?></span>
						<strong><?php echo esc_html( $panforge_tag_product->get_name() ); ?></strong>
						<code><?php echo esc_html( $panforge_tag_product->get_meta( '_pf_keyspec' ) ); ?></code>
						<?php echo wp_kses_post( panforge_weight( $panforge_tag_product ) ); ?>
					</a>
				<?php else : ?>
					<div class="pf-hero__tag"><span><?php esc_html_e( 'Seki, Japan', 'panforge' ); ?></span><strong><?php esc_html_e( 'Hand-forged gyuto', 'panforge' ); ?></strong><code>VG-10 · 61 HRC · 210 mm</code></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $panforge_has_wc ) : ?>
		<?php
		$panforge_departments = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		?>
		<?php if ( $panforge_departments && ! is_wp_error( $panforge_departments ) ) : ?>
			<section class="pf-section">
				<div class="pf-wrap">
					<?php panforge_section_head( __( 'Departments', 'panforge' ), __( 'A short rack of very good tools', 'panforge' ), panforge_shop_url(), __( 'Shop all', 'panforge' ) ); ?>
					<ul class="pf-depts">
						<?php foreach ( $panforge_departments as $panforge_term ) : ?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $panforge_term ) ); ?>">
									<span class="pf-depts__media"><?php echo panforge_category_media( $panforge_term ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<strong><?php echo esc_html( $panforge_term->name ); ?></strong>
									<?php /* translators: %d: number of products */ ?>
									<span><?php echo esc_html( sprintf( _n( '%d tool', '%d tools', $panforge_term->count, 'panforge' ), $panforge_term->count ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php
		$panforge_makers = taxonomy_exists( 'pf_maker' ) ? get_terms(
			array(
				'taxonomy'   => 'pf_maker',
				'hide_empty' => true,
				'exclude'    => array_filter( array( get_term_by( 'slug', 'panforge-workshop', 'pf_maker' ) ? get_term_by( 'slug', 'panforge-workshop', 'pf_maker' )->term_id : 0 ) ),
				'number'     => 8,
			)
		) : array();
		?>
		<?php if ( $panforge_makers && ! is_wp_error( $panforge_makers ) ) : ?>
			<section class="pf-section pf-section--tint">
				<div class="pf-wrap">
					<?php panforge_section_head( __( 'Shop by maker', 'panforge' ), __( 'Small forges, foundries and workshops — all named', 'panforge' ), $panforge_sourcing, __( 'Meet our makers', 'panforge' ) ); ?>
					<ul class="pf-bakes pf-makers">
						<?php foreach ( $panforge_makers as $panforge_term ) : ?>
							<?php
							$panforge_words    = preg_split( '/[\s&]+/', $panforge_term->name, -1, PREG_SPLIT_NO_EMPTY );
							$panforge_initials = strtoupper( substr( $panforge_words[0], 0, 1 ) . ( isset( $panforge_words[1] ) ? substr( $panforge_words[1], 0, 1 ) : '' ) );
							?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $panforge_term ) ); ?>">
									<span class="pf-bakes__emoji pf-makers__mono" aria-hidden="true"><?php echo esc_html( $panforge_initials ); ?></span>
									<strong><?php echo esc_html( $panforge_term->name ); ?></strong>
									<span><?php echo esc_html( wp_trim_words( $panforge_term->description, 12 ) ); ?></span>
									<?php /* translators: %d: number of products */ ?>
									<em class="pf-makers__count"><?php echo esc_html( sprintf( _n( '%d tool', '%d tools', $panforge_term->count, 'panforge' ), $panforge_term->count ) ); ?></em>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<section class="pf-section">
			<div class="pf-wrap">
				<?php panforge_section_head( __( 'Cooks’ favourites', 'panforge' ), __( 'The tools that never go back in the drawer', 'panforge' ), panforge_shop_url() ); ?>
				<?php echo do_shortcode( '[products limit="8" columns="4" visibility="featured" orderby="popularity"]' ); ?>
			</div>
		</section>

		<section class="pf-band">
			<div class="pf-wrap pf-band__grid">
				<div>
					<p class="pf-eyebrow"><?php esc_html_e( 'Keep Sharp plans', 'panforge' ); ?></p>
					<h2><?php esc_html_e( 'A dull knife is the dangerous one.', 'panforge' ); ?></h2>
					<p><?php esc_html_e( 'Every knife we sell is sharpened free for life. For the rest of your block, a Keep Sharp plan sends a prepaid sleeve when your knives are due and returns them whetstone-sharp within five working days. From $9 a month.', 'panforge' ); ?></p>
					<a class="pf-btn pf-btn--light" href="<?php echo esc_url( $panforge_pricing ); ?>"><?php esc_html_e( 'See plans & pricing', 'panforge' ); ?></a>
				</div>
				<ul class="pf-band__steps">
					<li><strong>1</strong><span><?php esc_html_e( 'Pick a plan: Home Edge, Cook’s Edge or Line Cook.', 'panforge' ); ?></span></li>
					<li><strong>2</strong><span><?php esc_html_e( 'We email a prepaid, padded sleeve when they’re due.', 'panforge' ); ?></span></li>
					<li><strong>3</strong><span><?php esc_html_e( 'Sharpened on stones, inspected, and home in 5 days.', 'panforge' ); ?></span></li>
				</ul>
			</div>
		</section>

		<?php
		$panforge_lists = array(
			array(
				'who'   => __( 'Ama · Workshop sharpener', 'panforge' ),
				'title' => __( 'The only three knives you need', 'panforge' ),
				'note'  => __( 'A chef’s knife, a petty and a bread knife — plus the stone to keep them that way.', 'panforge' ),
				'skus'  => array( 'PF-KNF-GYU210', 'PF-KNF-PET135', 'PF-KNF-BRD24', 'PF-SHP-WS1060' ),
			),
			array(
				'who'   => __( 'Theo · Line cook', 'panforge' ),
				'title' => __( 'Sear everything', 'panforge' ),
				'note'  => __( 'Steel that gets screaming hot and the tools to know when to stop.', 'panforge' ),
				'skus'  => array( 'PF-PAN-CS28', 'PF-PAN-CI26', 'PF-MSR-THERM', 'PF-PRP-FISH' ),
			),
			array(
				'who'   => __( 'Giulia · Pasta lead', 'panforge' ),
				'title' => __( 'The Sunday pasta bench', 'panforge' ),
				'note'  => __( 'Board, pin, stamps and a scale for the flour. Eggs not included.', 'panforge' ),
				'skus'  => array( 'PF-PST-BOARD', 'PF-PST-BRASS', 'PF-PST-GARG', 'PF-MSR-SCALE' ),
			),
		);
		?>
		<section class="pf-section">
			<div class="pf-wrap">
				<?php panforge_section_head( __( 'Cook lists', 'panforge' ), __( 'Kits picked by the people who use them all day', 'panforge' ) ); ?>
				<div class="pf-lists">
					<?php foreach ( $panforge_lists as $panforge_list ) : ?>
						<?php $panforge_list_products = panforge_products_by_sku( $panforge_list['skus'] ); ?>
						<article class="pf-list-card">
							<p class="pf-list-card__who"><?php echo panforge_icon( 'chef' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $panforge_list['who'] ); ?></p>
							<h3><?php echo esc_html( $panforge_list['title'] ); ?></h3>
							<p><?php echo esc_html( $panforge_list['note'] ); ?></p>
							<?php if ( $panforge_list_products ) : ?>
								<ul>
									<?php foreach ( $panforge_list_products as $panforge_p ) : ?>
										<li>
											<a href="<?php echo esc_url( $panforge_p->get_permalink() ); ?>">
												<span class="pf-list-card__thumb"><?php echo panforge_product_media( $panforge_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
												<span><?php echo esc_html( $panforge_p->get_name() ); ?></span>
												<span class="pf-list-card__price"><?php echo wp_kses_post( $panforge_p->get_price_html() ); ?></span>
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

	<section class="pf-section pf-section--origin">
		<div class="pf-wrap">
			<?php panforge_section_head( __( 'Know your metal', 'panforge' ), __( 'Pick by how much care you want to give', 'panforge' ), $panforge_compare, __( 'Compare materials', 'panforge' ) ); ?>
			<?php
			$panforge_metals = array(
				'stainless'    => array( __( 'Stainless steel', 'panforge' ), __( 'Forgiving', 'panforge' ), 1, __( 'Rust-resistant, dishwasher-tolerant pans and tough German knives. Hone often, sharpen yearly.', 'panforge' ) ),
				'carbon-steel' => array( __( 'Carbon steel', 'panforge' ), __( 'A little love', 'panforge' ), 2, __( 'Sharper knives and lighter pans that season like cast iron. Wipe dry and they last a lifetime.', 'panforge' ) ),
				'cast-iron'    => array( __( 'Cast iron', 'panforge' ), __( 'A little love', 'panforge' ), 2, __( 'Unmatched heat retention for searing and baking. Bare iron seasons; enamel needs nothing.', 'panforge' ) ),
				'copper-brass' => array( __( 'Copper', 'panforge' ), __( 'Devoted', 'panforge' ), 3, __( 'The fastest-reacting metal in the kitchen — for sauces, sugar and custards. Polish if you like the shine.', 'panforge' ) ),
			);
			?>
			<div class="pf-origins pf-metals">
				<?php foreach ( $panforge_metals as $panforge_slug => $panforge_m ) : ?>
					<?php
					$panforge_mterm = taxonomy_exists( 'pf_material' ) ? get_term_by( 'slug', $panforge_slug, 'pf_material' ) : false;
					$panforge_mlink = $panforge_mterm ? get_term_link( $panforge_mterm ) : '';
					?>
					<article>
						<p class="pf-origin"><span class="pf-care-meter" aria-hidden="true" data-level="<?php echo esc_attr( $panforge_m[2] ); ?>"><i></i><i></i><i></i></span><?php echo esc_html( sprintf( /* translators: %s: care level */ __( 'Care: %s', 'panforge' ), $panforge_m[1] ) ); ?></p>
						<h3><?php if ( $panforge_mlink && ! is_wp_error( $panforge_mlink ) ) : ?><a href="<?php echo esc_url( $panforge_mlink ); ?>"><?php echo esc_html( $panforge_m[0] ); ?></a><?php else : ?><?php echo esc_html( $panforge_m[0] ); ?><?php endif; ?></h3>
						<p><?php echo esc_html( $panforge_m[3] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="pf-section">
		<div class="pf-wrap pf-split">
			<div>
				<p class="pf-eyebrow"><?php esc_html_e( 'The workshop', 'panforge' ); ?></p>
				<h2><?php esc_html_e( 'Sharpening and classes, booked in a minute', 'panforge' ); ?></h2>
				<p><?php esc_html_e( 'Drop knives off for whetstone sharpening while you browse, learn to use them at Knife Skills 101, bring a rusty skillet back to life, or roll pasta by hand. Small groups, tools provided.', 'panforge' ); ?></p>
				<a class="pf-btn" href="<?php echo esc_url( $panforge_booking ); ?>"><?php echo panforge_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'See dates & book', 'panforge' ); ?></a>
			</div>
			<ul class="pf-sessions">
				<?php
				$panforge_services = function_exists( 'panforge_core_booking_services' ) ? array_slice( panforge_core_booking_services(), 0, 4, true ) : array();
				foreach ( $panforge_services as $panforge_slug => $panforge_svc ) :
					?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( 'service', $panforge_slug, $panforge_booking ) . '#pf-booking' ); ?>">
							<span class="pf-sessions__price"><?php echo esc_html( $panforge_svc[2] ); ?></span>
							<strong><?php echo esc_html( $panforge_svc[0] ); ?></strong>
							<span><?php echo esc_html( $panforge_svc[1] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="pf-section pf-section--tint">
		<div class="pf-wrap">
			<?php panforge_section_head( __( 'Compare before you buy', 'panforge' ), __( 'The choices cooks ask about most', 'panforge' ), $panforge_compare, __( 'All comparisons', 'panforge' ) ); ?>
			<div class="pf-vs-grid">
				<a class="pf-vs" href="<?php echo esc_url( $panforge_compare . '#knives' ); ?>"><span><?php esc_html_e( 'Carbon steel', 'panforge' ); ?></span><em>vs</em><span><?php esc_html_e( 'Stainless knives', 'panforge' ); ?></span></a>
				<a class="pf-vs" href="<?php echo esc_url( $panforge_compare . '#pans' ); ?>"><span><?php esc_html_e( 'Cast iron', 'panforge' ); ?></span><em>vs</em><span><?php esc_html_e( 'Carbon-steel pans', 'panforge' ); ?></span></a>
				<a class="pf-vs" href="<?php echo esc_url( $panforge_compare . '#sharpening' ); ?>"><span><?php esc_html_e( 'Whetstone', 'panforge' ); ?></span><em>vs</em><span><?php esc_html_e( 'Pull-through sharpener', 'panforge' ); ?></span></a>
			</div>
		</div>
	</section>

	<?php
	$panforge_rating = function_exists( 'panforge_core_store_rating' ) ? panforge_core_store_rating() : null;
	$panforge_latest = function_exists( 'panforge_core_latest_reviews' ) ? panforge_core_latest_reviews( 3 ) : array();
	?>
	<?php if ( $panforge_latest ) : ?>
		<section class="pf-section">
			<div class="pf-wrap">
				<?php
				panforge_section_head(
					__( 'Cook reviews', 'panforge' ),
					/* translators: 1: average rating, 2: number of reviews */
					sprintf( __( '%1$s out of 5 from %2$s cooks', 'panforge' ), number_format_i18n( $panforge_rating['avg'], 1 ), number_format_i18n( $panforge_rating['count'] ) ),
					$panforge_reviews,
					__( 'Read all reviews', 'panforge' )
				);
				?>
				<div class="pf-review-grid">
					<?php
					foreach ( $panforge_latest as $panforge_c ) {
						echo panforge_core_review_card( $panforge_c ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="pf-stats">
		<div class="pf-wrap">
			<p><strong>8</strong><span><?php esc_html_e( 'named makers, visited in person', 'panforge' ); ?></span></p>
			<p><strong>30 days</strong><span><?php esc_html_e( 'of daily cooking before we list a tool', 'panforge' ); ?></span></p>
			<p><strong>∞</strong><span><?php esc_html_e( 'free sharpenings on our knives', 'panforge' ); ?></span></p>
			<p><strong>60 days</strong><span><?php esc_html_e( 'to change your mind — even used', 'panforge' ); ?></span></p>
		</div>
	</section>

	<?php
	$panforge_posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	?>
	<?php if ( $panforge_posts->have_posts() ) : ?>
		<section class="pf-section">
			<div class="pf-wrap">
				<?php panforge_section_head( __( 'From the workshop', 'panforge' ), __( 'Journal', 'panforge' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '' ); ?>
				<div class="pf-post-grid">
					<?php
					while ( $panforge_posts->have_posts() ) :
						$panforge_posts->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="pf-section pf-newsletter-band">
		<div class="pf-wrap pf-split">
			<div>
				<p class="pf-eyebrow"><?php esc_html_e( 'The Sharp Letter', 'panforge' ); ?></p>
				<h2><?php esc_html_e( 'One technique. One maker story. Twice a month.', 'panforge' ); ?></h2>
				<p><?php esc_html_e( 'Plus first dibs on class seats and small-batch knife drops. No spam, unsubscribe in one click.', 'panforge' ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/newsletter-form' ); ?>
		</div>
	</section>

	<?php
	if ( is_page() && have_posts() ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<section class="pf-section"><div class="pf-wrap pf-prose">';
				the_content();
				echo '</div></section>';
			}
		}
	}
	?>
</main>
<?php
get_footer();
