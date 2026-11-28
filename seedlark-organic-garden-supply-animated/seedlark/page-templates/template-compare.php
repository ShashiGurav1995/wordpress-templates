<?php
/**
 * Template Name: Compare — Side-by-side supplies + label guide
 * Template Post Type: page
 *
 * SEO angle: "OMRI vs USDA organic", "compost vs worm castings", "best organic fertilizer comparison".
 *
 * @package Seedlark
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<span class="sl-eyebrow"><?php esc_html_e( 'Compare', 'seedlark' ); ?></span>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p class="sl-lead">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Line up organic fertilizers, soils and seed-starting supplies side by side — NPK, coverage, certification and price per use — then add the winner to your cart.', 'seedlark' );
				?>
			</p>
		</div>
	</section>

	<section class="sl-section">
		<div class="sl-container">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content sl-content" style="margin-bottom:24px"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php
			if ( shortcode_exists( 'seedlark_compare' ) ) {
				echo do_shortcode( '[seedlark_compare category="organic-fertilizers"]' );
			} elseif ( current_user_can( 'activate_plugins' ) ) {
				echo '<p class="sl-notice sl-notice--error">' . esc_html__( 'Activate the Seedlark Core plugin to enable comparisons.', 'seedlark' ) . '</p>';
			}
			?>
			<p style="margin-top:14px;color:var(--sl-muted);font-size:.9rem"><?php esc_html_e( 'Tip: tap “+ Compare” on any product card to build your own comparison of up to 4 products.', 'seedlark' ); ?></p>
		</div>
	</section>

	<section class="sl-section sl-section--cream">
		<div class="sl-container">
			<div class="sl-section-head"><div><span class="sl-eyebrow"><?php esc_html_e( 'Label guide', 'seedlark' ); ?></span><h2><?php esc_html_e( 'Organic labels compared', 'seedlark' ); ?></h2></div></div>
			<div class="sl-table-wrap">
				<table class="sl-table">
					<thead><tr><th><?php esc_html_e( 'Label', 'seedlark' ); ?></th><th><?php esc_html_e( 'Who certifies', 'seedlark' ); ?></th><th><?php esc_html_e( 'What it means', 'seedlark' ); ?></th><th><?php esc_html_e( 'Look for it on', 'seedlark' ); ?></th></tr></thead>
					<tbody>
						<tr><th>OMRI Listed</th><td><?php esc_html_e( 'Organic Materials Review Institute', 'seedlark' ); ?></td><td><?php esc_html_e( 'Input is allowed for use in certified organic production.', 'seedlark' ); ?></td><td><?php esc_html_e( 'Fertilizers, soil amendments, pest controls', 'seedlark' ); ?></td></tr>
						<tr><th>USDA Organic</th><td><?php esc_html_e( 'USDA-accredited certifiers', 'seedlark' ); ?></td><td><?php esc_html_e( 'Grown and handled to the National Organic Program standard.', 'seedlark' ); ?></td><td><?php esc_html_e( 'Seeds, cover crops, some soils', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Peat-free', 'seedlark' ); ?></th><td><?php esc_html_e( 'Manufacturer declaration', 'seedlark' ); ?></td><td><?php esc_html_e( 'No sphagnum peat — protects carbon-storing bogs.', 'seedlark' ); ?></td><td><?php esc_html_e( 'Potting and seed-starting mixes', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Non-GMO', 'seedlark' ); ?></th><td><?php esc_html_e( 'Third-party verification programs', 'seedlark' ); ?></td><td><?php esc_html_e( 'Not genetically engineered; does not by itself mean organic.', 'seedlark' ); ?></td><td><?php esc_html_e( 'Seed packets', 'seedlark' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<section class="sl-section">
		<div class="sl-container">
			<div class="sl-section-head"><div><span class="sl-eyebrow"><?php esc_html_e( 'Quick answers', 'seedlark' ); ?></span><h2><?php esc_html_e( 'Common head-to-heads', 'seedlark' ); ?></h2></div></div>
			<div class="sl-table-wrap">
				<table class="sl-table">
					<thead><tr><th><?php esc_html_e( 'Matchup', 'seedlark' ); ?></th><th><?php esc_html_e( 'Choose the first if…', 'seedlark' ); ?></th><th><?php esc_html_e( 'Choose the second if…', 'seedlark' ); ?></th></tr></thead>
					<tbody>
						<tr><th><?php esc_html_e( 'Compost vs worm castings', 'seedlark' ); ?></th><td><?php esc_html_e( 'You need volume to build new beds.', 'seedlark' ); ?></td><td><?php esc_html_e( 'You want a rich top-dress for containers and seedlings.', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Granular vs liquid feed', 'seedlark' ); ?></th><td><?php esc_html_e( 'You prefer slow release every 6–8 weeks.', 'seedlark' ); ?></td><td><?php esc_html_e( 'Plants need a quick boost or you grow in pots.', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Neem oil vs insecticidal soap', 'seedlark' ); ?></th><td><?php esc_html_e( 'You’re preventing fungal issues and chewing pests.', 'seedlark' ); ?></td><td><?php esc_html_e( 'You need a fast knock-down of aphids or mites.', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Fabric pots vs raised beds', 'seedlark' ); ?></th><td><?php esc_html_e( 'You rent, or garden on a patio or balcony.', 'seedlark' ); ?></td><td><?php esc_html_e( 'You have ground space and want a permanent setup.', 'seedlark' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<?php
endwhile;

seedlark_faq(
	array(
		array( __( 'Is OMRI Listed the same as USDA Organic?', 'seedlark' ), __( 'No. OMRI reviews inputs (like fertilizers) for use in organic growing, while USDA Organic certifies the way a product such as seed was grown and handled. Many products carry both.', 'seedlark' ) ),
		array( __( 'How should I compare organic fertilizers?', 'seedlark' ), __( 'Compare the N-P-K ratio against what your plants need, then compare coverage — the square feet a bag treats — to find the real price per use.', 'seedlark' ) ),
		array( __( 'Can I compare any products?', 'seedlark' ), __( 'Yes. Tap “+ Compare” on up to four product cards anywhere in the shop, then press “Compare now”.', 'seedlark' ) ),
	),
	__( 'Comparison questions', 'seedlark' )
);
get_footer();
