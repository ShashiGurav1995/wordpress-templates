<?php
/**
 * Template Name: Prices & Upgrade Pass
 *
 * SEO angle: pricing ("custom phone case price", "how much is a personalised phone case").
 *
 * @package Coverlore
 */

get_header();

$coverlore_money = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) : '$' . $n;
};
$coverlore_shop  = coverlore_shop_url();
$coverlore_pass  = get_page_by_path( 'upgrade-pass', OBJECT, 'product' );
$coverlore_pass  = $coverlore_pass ? get_permalink( $coverlore_pass ) : coverlore_category_url( 'custom-cases' );
$coverlore_fee   = (int) coverlore_opt( 'personal_fee' );

$coverlore_plans = apply_filters(
	'coverlore_pricing_plans',
	array(
		array(
			'name'     => __( 'Everyday & slim cases', 'coverlore' ),
			'price'    => $coverlore_money( 32 ) . '–' . $coverlore_money( 44 ),
			'per'      => __( 'per case', 'coverlore' ),
			'blurb'    => __( 'Soft-touch, clear and printed cases, cut for your exact phone and drop-tested to 6–12 ft.', 'coverlore' ),
			'features' => array( __( 'Magnet ring on most styles', 'coverlore' ), __( 'Raised camera and screen lip', 'coverlore' ), __( 'Free model swap for 30 days', 'coverlore' ) ),
			'cta'      => array( __( 'Shop everyday cases', 'coverlore' ), coverlore_category_url( 'everyday-cases' ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Personalised cases', 'coverlore' ),
			'price'    => $coverlore_money( 44 ) . '–' . $coverlore_money( 54 ),
			'per'      => __( 'per case', 'coverlore' ),
			/* translators: %s: personalisation price */
			'blurb'    => sprintf( __( 'Monograms, names and photo prints, made in our studio. Add initials to most other cases for %s.', 'coverlore' ), $coverlore_money( $coverlore_fee ) ),
			'features' => array( __( 'Printed by hand in 3 working days', 'coverlore' ), __( 'Free digital proof for photo cases', 'coverlore' ), __( 'One-year wear warranty', 'coverlore' ), __( 'Free model swap for 30 days', 'coverlore' ) ),
			'cta'      => array( __( 'Make it your own', 'coverlore' ), coverlore_category_url( 'custom-cases' ) ),
			'featured' => true,
		),
		array(
			'name'     => __( 'Upgrade Pass', 'coverlore' ),
			'price'    => $coverlore_money( coverlore_opt( 'club_price' ) ),
			'per'      => __( 'for two years', 'coverlore' ),
			'blurb'    => __( 'Change phones and get the same design in your new size, free. We recycle the old case.', 'coverlore' ),
			'features' => array( __( 'One free case swap per phone upgrade', 'coverlore' ), __( 'Personalisation copied across', 'coverlore' ), __( 'Free return label for the old case', 'coverlore' ), __( '20% off extras while it lasts', 'coverlore' ) ),
			'cta'      => array( __( 'Add the Upgrade Pass', 'coverlore' ), $coverlore_pass ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Rugged & wallet cases', 'coverlore' ),
			'price'    => $coverlore_money( 48 ) . '–' . $coverlore_money( 58 ),
			'per'      => __( 'per case', 'coverlore' ),
			'blurb'    => __( 'Two-layer rugged cases drop-tested up to 20 ft, and vegan leather folios with room for cards and cash.', 'coverlore' ),
			'features' => array( __( 'Up to 20 ft drop protection', 'coverlore' ), __( 'Free initials on folios', 'coverlore' ), __( 'Free model swap for 30 days', 'coverlore' ) ),
			'cta'      => array( __( 'Shop rugged cases', 'coverlore' ), coverlore_category_url( 'rugged-cases' ) ),
			'featured' => false,
		),
	)
);

$coverlore_included = array(
	array( __( 'Cut for your exact phone model', 'coverlore' ), true, true, true ),
	array( __( 'Free model swap within 30 days', 'coverlore' ), true, true, true ),
	array( __( 'One-year wear warranty', 'coverlore' ), true, true, true ),
	array( __( 'Recyclable card packaging', 'coverlore' ), true, true, true ),
	array( __( 'Personalised in our studio', 'coverlore' ), false, true, true ),
	array( __( 'Free case when you change phones', 'coverlore' ), false, false, true ),
	array( __( '20% off straps, chargers and protectors', 'coverlore' ), false, false, true ),
);

$coverlore_faqs = array(
	array( __( 'How much does a custom phone case cost?', 'coverlore' ), __( 'Our monogram cases cost $46 with personalisation included, name cases $44 and photo print cases $54. You can also add initials to most everyday cases for a small fee shown on the product page.', 'coverlore' ) ),
	array( __( 'How long does a personalised case take?', 'coverlore' ), __( 'We print personalised cases in our studio within three working days, then ship them with tracking. Ready-made cases leave within one working day.', 'coverlore' ) ),
	array( __( 'What if I order the wrong phone model?', 'coverlore' ), __( 'Tell us within 30 days and we send the right size free, even for personalised cases. We include a free return label for the wrong one.', 'coverlore' ) ),
	array( __( 'How does the Upgrade Pass work?', 'coverlore' ), __( 'Add the pass when you buy a case. If you change phones within two years, choose your new model in your account and we send the same design in the new size, free.', 'coverlore' ) ),
	array( __( 'Do you offer discounts for teams or events?', 'coverlore' ), __( 'Yes. Orders of 10 or more custom cases get tiered pricing and a free design session. Request a team order on the Case Studio page.', 'coverlore' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php coverlore_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Prices', 'coverlore' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Clear prices for every case, with personalisation, swaps and warranty spelled out. No surprises at checkout.', 'coverlore' ); ?></p>
		</div>
	</header>

	<div class="plan-grid">
		<?php foreach ( $coverlore_plans as $coverlore_plan ) : ?>
			<article class="plan-card<?php echo ! empty( $coverlore_plan['featured'] ) ? ' plan-card--featured' : ''; ?>">
				<?php if ( ! empty( $coverlore_plan['featured'] ) ) : ?>
					<span class="badge badge--accent"><?php esc_html_e( 'Most loved', 'coverlore' ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $coverlore_plan['name'] ); ?></h2>
				<p class="plan-card__price"><strong><?php echo esc_html( $coverlore_plan['price'] ); ?></strong> <span><?php echo esc_html( $coverlore_plan['per'] ); ?></span></p>
				<p><?php echo esc_html( $coverlore_plan['blurb'] ); ?></p>
				<ul class="check-list">
					<?php foreach ( $coverlore_plan['features'] as $coverlore_feature ) : ?>
						<li><?php coverlore_the_icon( 'check' ); ?><?php echo esc_html( $coverlore_feature ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="button <?php echo ! empty( $coverlore_plan['featured'] ) ? 'button--accent' : 'button--ghost'; ?> button--block" href="<?php echo esc_url( $coverlore_plan['cta'][1] ); ?>"><?php echo esc_html( $coverlore_plan['cta'][0] ); ?></a>
			</article>
		<?php endforeach; ?>
	</div>

	<section class="included" aria-labelledby="included-title">
		<h2 id="included-title"><?php esc_html_e( 'What every order includes', 'coverlore' ); ?></h2>
		<div class="table-scroll">
			<table class="compare-table">
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'coverlore' ); ?></span></th>
						<th scope="col"><?php esc_html_e( 'Ready-made case', 'coverlore' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Personalised case', 'coverlore' ); ?></th>
						<th scope="col"><?php esc_html_e( 'With Upgrade Pass', 'coverlore' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $coverlore_included as $coverlore_row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $coverlore_row[0] ); ?></th>
							<?php for ( $coverlore_c = 1; $coverlore_c <= 3; $coverlore_c++ ) : ?>
								<td>
									<?php if ( $coverlore_row[ $coverlore_c ] ) : ?>
										<span class="yes"><?php coverlore_the_icon( 'check' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Included', 'coverlore' ); ?></span></span>
									<?php else : ?>
										<span class="no" aria-hidden="true">–</span><span class="screen-reader-text"><?php esc_html_e( 'Not included', 'coverlore' ); ?></span>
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
			<?php coverlore_the_icon( 'calendar' ); ?>
			<h2><?php esc_html_e( 'Free Case Studio session', 'coverlore' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p><?php echo esc_html( sprintf( __( 'Design a case with us on a free 20-minute video call. Studio print nights cost %s per person, with your finished case included.', 'coverlore' ), $coverlore_money( coverlore_opt( 'session_price' ) ) ) ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( coverlore_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a time', 'coverlore' ); ?></a>
		</div>
		<div class="feature-card">
			<?php coverlore_the_icon( 'columns' ); ?>
			<h2><?php esc_html_e( 'Compare cases side by side', 'coverlore' ); ?></h2>
			<p><?php esc_html_e( 'See price, drop protection, recycled content and features next to each other, then pick the one that suits how you carry your phone.', 'coverlore' ); ?></p>
			<a class="button button--ghost" href="<?php echo esc_url( coverlore_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare cases', 'coverlore' ); ?></a>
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
		<h2 id="faq-title"><?php esc_html_e( 'Pricing questions', 'coverlore' ); ?></h2>
		<?php foreach ( $coverlore_faqs as $coverlore_faq ) : ?>
			<details><summary><?php echo esc_html( $coverlore_faq[0] ); ?></summary><p><?php echo esc_html( $coverlore_faq[1] ); ?></p></details>
		<?php endforeach; ?>
	</section>
</div>
<?php
coverlore_faq_schema( $coverlore_faqs );
get_footer();
