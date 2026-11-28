<?php
/**
 * Template Name: Pricing & Bench Club
 *
 * SEO angle: pricing ("how much do hobby kits cost", "monthly craft kit subscription price").
 *
 * @package Benchwren
 */

get_header();

$benchwren_money = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
$benchwren_shop  = benchwren_shop_url();
$benchwren_club  = get_page_by_path( 'bench-club-membership', OBJECT, 'product' );
$benchwren_club  = $benchwren_club ? get_permalink( $benchwren_club ) : benchwren_page_url( 'booking' );

$benchwren_plans = apply_filters(
	'benchwren_pricing_plans',
	array(
		array(
			'name'     => __( 'Starter kits', 'benchwren' ),
			'price'    => $benchwren_money( 29 ) . '–' . $benchwren_money( 59 ),
			'per'      => __( 'one-off', 'benchwren' ),
			'blurb'    => __( 'One evening, one lovely finished piece. Ideal first builds and gifts.', 'benchwren' ),
			'features' => array( __( '2–5 hour builds', 'benchwren' ), __( 'All tools included', 'benchwren' ), __( 'Free online build-along', 'benchwren' ), __( 'Parts for life', 'benchwren' ) ),
			'cta'      => array( __( 'Shop starter kits', 'benchwren' ), add_query_arg( 'price', 'under-50', $benchwren_shop ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Signature kits', 'benchwren' ),
			'price'    => $benchwren_money( 69 ) . '–' . $benchwren_money( 149 ),
			'per'      => __( 'one-off', 'benchwren' ),
			'blurb'    => __( 'Our most-loved weekend projects with moving parts, fine detail and a display base.', 'benchwren' ),
			'features' => array( __( '6–15 hour builds', 'benchwren' ), __( 'Designer-signed booklet', 'benchwren' ), __( 'Free online build-along', 'benchwren' ), __( 'Parts for life', 'benchwren' ), __( 'Free shipping', 'benchwren' ) ),
			'cta'      => array( __( 'Shop signature kits', 'benchwren' ), add_query_arg( 'price', '50-100', $benchwren_shop ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Bench Club', 'benchwren' ),
			'price'    => $benchwren_money( benchwren_opt( 'club_price' ) ),
			'per'      => __( 'per month', 'benchwren' ),
			'blurb'    => __( 'A surprise signature kit every month, chosen for your skill level. Skip or pause any time.', 'benchwren' ),
			'features' => array( __( 'One signature kit a month', 'benchwren' ), __( 'Members-only live sessions', 'benchwren' ), __( '10% off refills & tools', 'benchwren' ), __( 'Free shipping on everything', 'benchwren' ), __( 'Skip, pause or cancel online', 'benchwren' ) ),
			'cta'      => array( __( 'Join Bench Club', 'benchwren' ), $benchwren_club ),
			'featured' => true,
		),
		array(
			'name'     => __( 'Heirloom kits', 'benchwren' ),
			'price'    => $benchwren_money( 159 ) . '+',
			'per'      => __( 'one-off', 'benchwren' ),
			'blurb'    => __( 'Museum-grade ships and mechanisms with hundreds of parts, made to be handed down.', 'benchwren' ),
			'features' => array( __( '15–60 hour builds', 'benchwren' ), __( 'Brass & hardwood fittings', 'benchwren' ), __( 'Two studio bench nights', 'benchwren' ), __( 'Parts for life', 'benchwren' ), __( 'Free shipping', 'benchwren' ) ),
			'cta'      => array( __( 'Shop heirloom kits', 'benchwren' ), add_query_arg( 'price', '150-plus', $benchwren_shop ) ),
			'featured' => false,
		),
	)
);

$benchwren_included = array(
	array( __( 'Numbered, pre-sorted parts bags', 'benchwren' ), true, true, true ),
	array( __( 'Illustrated step-by-step booklet', 'benchwren' ), true, true, true ),
	array( __( 'Online build-along session', 'benchwren' ), true, true, true ),
	array( __( 'Lifetime missing-parts replacement', 'benchwren' ), true, true, true ),
	array( __( 'Display base or frame', 'benchwren' ), false, true, true ),
	array( __( 'Studio bench nights included', 'benchwren' ), false, false, true ),
	array( __( 'Free shipping', 'benchwren' ), false, true, true ),
);

$benchwren_faqs = array(
	array( __( 'How much does a good hobby kit cost?', 'benchwren' ), __( 'Our starter kits cost under $60 and take an evening. Signature weekend kits cost $69 to $149, and heirloom ship and mechanism kits start at $159. Every price includes the tools, parts and a free online build-along.', 'benchwren' ) ),
	array( __( 'Is Bench Club worth it?', 'benchwren' ), __( 'If you build at least one kit a month, yes. Members get a signature kit, free shipping, members-only sessions and 10% off refills, and can skip or pause any month.', 'benchwren' ) ),
	array( __( 'Do I need to buy tools separately?', 'benchwren' ), __( 'Usually not. Each product page lists exactly what is in the box and anything extra you might want, like a hobby knife or a desk lamp.', 'benchwren' ) ),
	array( __( 'What if a part is missing or breaks?', 'benchwren' ), __( 'Send us the part number from your booklet and we post a replacement for free, for the life of the kit.', 'benchwren' ) ),
	array( __( 'Can I return a kit?', 'benchwren' ), __( 'Unopened kits can be returned within 30 days for a full refund.', 'benchwren' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php benchwren_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Pricing', 'benchwren' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Clear prices, no surprise tool lists. Every kit includes numbered parts, a free build-along and spare parts for life.', 'benchwren' ); ?></p>
		</div>
	</header>

	<div class="plan-grid">
		<?php foreach ( $benchwren_plans as $benchwren_plan ) : ?>
			<article class="plan-card<?php echo ! empty( $benchwren_plan['featured'] ) ? ' plan-card--featured' : ''; ?>">
				<?php if ( ! empty( $benchwren_plan['featured'] ) ) : ?>
					<span class="badge badge--accent"><?php esc_html_e( 'Best value', 'benchwren' ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $benchwren_plan['name'] ); ?></h2>
				<p class="plan-card__price"><strong><?php echo esc_html( $benchwren_plan['price'] ); ?></strong> <span><?php echo esc_html( $benchwren_plan['per'] ); ?></span></p>
				<p><?php echo esc_html( $benchwren_plan['blurb'] ); ?></p>
				<ul class="check-list">
					<?php foreach ( $benchwren_plan['features'] as $benchwren_feature ) : ?>
						<li><?php benchwren_the_icon( 'check' ); ?><?php echo esc_html( $benchwren_feature ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="button <?php echo ! empty( $benchwren_plan['featured'] ) ? 'button--accent' : 'button--ghost'; ?> button--block" href="<?php echo esc_url( $benchwren_plan['cta'][1] ); ?>"><?php echo esc_html( $benchwren_plan['cta'][0] ); ?></a>
			</article>
		<?php endforeach; ?>
	</div>

	<section class="included" aria-labelledby="included-title">
		<h2 id="included-title"><?php esc_html_e( 'What every kit includes', 'benchwren' ); ?></h2>
		<div class="table-scroll">
			<table class="compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'benchwren' ); ?></span></th>
						<th scope="col"><?php esc_html_e( 'Starter', 'benchwren' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Signature', 'benchwren' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Heirloom', 'benchwren' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $benchwren_included as $benchwren_row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $benchwren_row[0] ); ?></th>
							<?php for ( $benchwren_c = 1; $benchwren_c <= 3; $benchwren_c++ ) : ?>
								<td>
									<?php if ( $benchwren_row[ $benchwren_c ] ) : ?>
										<span class="yes"><?php benchwren_the_icon( 'check' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Included', 'benchwren' ); ?></span></span>
									<?php else : ?>
										<span class="no" aria-hidden="true">–</span><span class="screen-reader-text"><?php esc_html_e( 'Not included', 'benchwren' ); ?></span>
									<?php endif; ?>
								</td>
							<?php endfor; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>

	<section class="duo-grid">
		<div class="feature-card">
			<?php benchwren_the_icon( 'calendar' ); ?>
			<h2><?php esc_html_e( 'Build-along sessions', 'benchwren' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p><?php echo esc_html( sprintf( __( 'Online sessions are free with any kit. Studio bench nights cost %s per seat, with tools, lamps and tea included.', 'benchwren' ), $benchwren_money( benchwren_opt( 'session_price' ) ) ) ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'See session dates', 'benchwren' ); ?></a>
		</div>
		<div class="feature-card">
			<?php benchwren_the_icon( 'refresh' ); ?>
			<h2><?php esc_html_e( 'Refills & spare parts', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'Paints, threads, blades and glue from a few dollars. Lost or broken kit parts are always free.', 'benchwren' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( benchwren_category_url( 'refills-tools' ) ); ?>"><?php esc_html_e( 'Shop refills', 'benchwren' ); ?></a>
		</div>
	</section>

	<?php
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) {
			echo '<div class="entry-content">';
			the_content();
			echo '</div>';
		}
	endwhile;
	?>

	<section class="faq" aria-labelledby="faq-title">
		<h2 id="faq-title"><?php esc_html_e( 'Pricing questions', 'benchwren' ); ?></h2>
		<?php foreach ( $benchwren_faqs as $benchwren_faq ) : ?>
			<details><summary><?php echo esc_html( $benchwren_faq[0] ); ?></summary><p><?php echo esc_html( $benchwren_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
benchwren_faq_schema( $benchwren_faqs );
get_footer();
