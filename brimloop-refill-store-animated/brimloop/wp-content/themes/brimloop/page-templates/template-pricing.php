<?php
/**
 * Template Name: Pricing & Refill Club
 *
 * SEO angle: pricing ("refillable cleaning products price", "cleaning refill subscription cost").
 *
 * @package Brimloop
 */

get_header();

$brimloop_money = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
$brimloop_shop  = brimloop_shop_url();
$brimloop_club  = get_page_by_path( 'refill-club', OBJECT, 'product' );
$brimloop_club  = $brimloop_club ? get_permalink( $brimloop_club ) : brimloop_category_url( 'refills' );

$brimloop_plans = apply_filters(
	'brimloop_pricing_plans',
	array(
		array(
			'name'     => __( 'Forever bottles', 'brimloop' ),
			'price'    => $brimloop_money( 12 ) . '–' . $brimloop_money( 18 ),
			'per'      => __( 'once', 'brimloop' ),
			'blurb'    => __( 'Aluminium and glass bottles that come filled and ready to use. Buy each one once.', 'brimloop' ),
			'features' => array( __( 'First fill included', 'brimloop' ), __( 'Replaced free if it breaks', 'brimloop' ), __( 'Plastic-free shipping', 'brimloop' ) ),
			'cta'      => array( __( 'Shop bottles', 'brimloop' ), add_query_arg( 'format', 'spray,liquid', $brimloop_shop ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Refills as you go', 'brimloop' ),
			'price'    => $brimloop_money( 9 ) . '–' . $brimloop_money( 34 ),
			'per'      => __( 'per pack', 'brimloop' ),
			'blurb'    => __( 'Tablets, pouches and boxes when you need them. Tablets work out at about $1.60 a bottle.', 'brimloop' ),
			'features' => array( __( 'Letterbox-friendly tablets', 'brimloop' ), __( 'Pouches back free', 'brimloop' ), __( 'Free shipping over the threshold', 'brimloop' ) ),
			'cta'      => array( __( 'Shop refills', 'brimloop' ), brimloop_category_url( 'refills' ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Refill Club', 'brimloop' ),
			'price'    => $brimloop_money( brimloop_opt( 'club_price' ) ),
			'per'      => __( 'from, every 8 weeks', 'brimloop' ),
			'blurb'    => __( 'Pick your refills once. They arrive before you run out, at 15% off, with free shipping.', 'brimloop' ),
			'features' => array( __( '15% off every refill', 'brimloop' ), __( 'Free shipping on every delivery', 'brimloop' ), __( 'Free return mailer', 'brimloop' ), __( 'Skip, swap or pause online', 'brimloop' ), __( 'Early access to new scents', 'brimloop' ) ),
			'cta'      => array( __( 'Join Refill Club', 'brimloop' ), $brimloop_club ),
			'featured' => true,
		),
		array(
			'name'     => __( 'Starter kits', 'brimloop' ),
			'price'    => $brimloop_money( 32 ) . '–' . $brimloop_money( 64 ),
			'per'      => __( 'once', 'brimloop' ),
			'blurb'    => __( 'Forever bottles plus first refills, bundled at a saving. Our favourite housewarming gift.', 'brimloop' ),
			'features' => array( __( '2–3 forever bottles', 'brimloop' ), __( '2–6 refill tablets', 'brimloop' ), __( 'Gift-ready card box', 'brimloop' ), __( 'Free shipping on the whole-home kit', 'brimloop' ) ),
			'cta'      => array( __( 'Shop starter kits', 'brimloop' ), brimloop_category_url( 'starter-kits' ) ),
			'featured' => false,
		),
	)
);

$brimloop_included = array(
	array( __( 'Plant-powered, cruelty-free formulas', 'brimloop' ), true, true, true ),
	array( __( 'Plastic-free shipping', 'brimloop' ), true, true, true ),
	array( __( 'Free pouch return mailer', 'brimloop' ), true, true, true ),
	array( __( '30-day happy home promise', 'brimloop' ), true, true, true ),
	array( __( '15% off refills', 'brimloop' ), false, true, false ),
	array( __( 'Free shipping on every order', 'brimloop' ), false, true, true ),
	array( __( 'Reminders before you run out', 'brimloop' ), false, true, false ),
);

$brimloop_faqs = array(
	array( __( 'How much do refillable cleaning products cost?', 'brimloop' ), __( 'A forever bottle costs $12 to $18 and comes filled. After that, refills cost $9 to $34 a pack, and our surface tablets work out at about $1.60 per bottle. Refill Club members save a further 15%.', 'brimloop' ) ),
	array( __( 'Are refills cheaper than buying new bottles?', 'brimloop' ), __( 'Usually, yes. You pay for the bottle once, and refills skip the cost of shipping water and new plastic. Compare prices per bottle on the compare page.', 'brimloop' ) ),
	array( __( 'How does Refill Club work?', 'brimloop' ), __( 'Choose the refills you want and we send them every 8 weeks at 15% off with free shipping. You can skip, swap products or pause from your account at any time.', 'brimloop' ) ),
	array( __( 'What do I do with empty pouches?', 'brimloop' ), __( 'Put them back in the box your order came in and post it with the prepaid label. We clean and reuse pouches where we can and recycle the rest.', 'brimloop' ) ),
	array( __( 'Can I return a product?', 'brimloop' ), __( 'Yes. Tell us within 30 days if you are not happy and we will refund or swap it, even if it has been opened.', 'brimloop' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php brimloop_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Pricing', 'brimloop' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Buy the bottle once, then pay only for what goes inside. Here is exactly what everything costs.', 'brimloop' ); ?></p>
		</div>
	</header>

	<div class="plan-grid">
		<?php foreach ( $brimloop_plans as $brimloop_plan ) : ?>
			<article class="plan-card<?php echo ! empty( $brimloop_plan['featured'] ) ? ' plan-card--featured' : ''; ?>">
				<?php if ( ! empty( $brimloop_plan['featured'] ) ) : ?>
					<span class="badge badge--accent"><?php esc_html_e( 'Best value', 'brimloop' ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $brimloop_plan['name'] ); ?></h2>
				<p class="plan-card__price"><strong><?php echo esc_html( $brimloop_plan['price'] ); ?></strong> <span><?php echo esc_html( $brimloop_plan['per'] ); ?></span></p>
				<p><?php echo esc_html( $brimloop_plan['blurb'] ); ?></p>
				<ul class="check-list">
					<?php foreach ( $brimloop_plan['features'] as $brimloop_feature ) : ?>
						<li><?php brimloop_the_icon( 'check' ); ?><?php echo esc_html( $brimloop_feature ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="button <?php echo ! empty( $brimloop_plan['featured'] ) ? 'button--accent' : 'button--ghost'; ?> button--block" href="<?php echo esc_url( $brimloop_plan['cta'][1] ); ?>"><?php echo esc_html( $brimloop_plan['cta'][0] ); ?></a>
			</article>
		<?php endforeach; ?>
	</div>

	<section class="included" aria-labelledby="included-title">
		<h2 id="included-title"><?php esc_html_e( 'What every order includes', 'brimloop' ); ?></h2>
		<div class="table-scroll">
			<table class="compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'brimloop' ); ?></span></th>
						<th scope="col"><?php esc_html_e( 'One-off order', 'brimloop' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Refill Club', 'brimloop' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Whole-home kit', 'brimloop' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $brimloop_included as $brimloop_row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $brimloop_row[0] ); ?></th>
							<?php for ( $brimloop_c = 1; $brimloop_c <= 3; $brimloop_c++ ) : ?>
								<td>
									<?php if ( $brimloop_row[ $brimloop_c ] ) : ?>
										<span class="yes"><?php brimloop_the_icon( 'check' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Included', 'brimloop' ); ?></span></span>
									<?php else : ?>
										<span class="no" aria-hidden="true">–</span><span class="screen-reader-text"><?php esc_html_e( 'Not included', 'brimloop' ); ?></span>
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
			<?php brimloop_the_icon( 'calendar' ); ?>
			<h2><?php esc_html_e( 'Free refill-plan call', 'brimloop' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p><?php echo esc_html( sprintf( __( 'Not sure where to start? A 30-minute call is free. Refill bar workshops cost %s per person, with every bottle and ingredient included.', 'brimloop' ), $brimloop_money( brimloop_opt( 'session_price' ) ) ) ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( brimloop_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a time', 'brimloop' ); ?></a>
		</div>
		<div class="feature-card">
			<?php brimloop_the_icon( 'columns' ); ?>
			<h2><?php esc_html_e( 'Compare cost per bottle', 'brimloop' ); ?></h2>
			<p><?php esc_html_e( 'See price, refills per pack and plastic saved side by side, then choose the format that suits your home.', 'brimloop' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( brimloop_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare refills', 'brimloop' ); ?></a>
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
		<h2 id="faq-title"><?php esc_html_e( 'Pricing questions', 'brimloop' ); ?></h2>
		<?php foreach ( $brimloop_faqs as $brimloop_faq ) : ?>
			<details><summary><?php echo esc_html( $brimloop_faq[0] ); ?></summary><p><?php echo esc_html( $brimloop_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
brimloop_faq_schema( $brimloop_faqs );
get_footer();
