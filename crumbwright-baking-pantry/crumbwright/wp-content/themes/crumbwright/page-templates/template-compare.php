<?php
/**
 * Template Name: Compare — ingredient comparisons
 * Template Post Type: page
 *
 * SEO intent: "dutch process vs natural cocoa", "vanilla paste vs extract", "bread flour vs 00 flour vs T65".
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$crumbwright_has_core = shortcode_exists( 'crumbwright_compare' );
$crumbwright_guides   = array(
	'cocoa'   => array(
		'title'   => __( 'Dutch-process vs natural cocoa', 'crumbwright' ),
		'verdict' => __( 'Follow the leavening. Baking soda in the recipe? Use natural cocoa — its acidity is what makes the soda work. Baking powder only? Use Dutch-process for a darker, smoother, rounder chocolate flavour. In brownies and ganache (no leavening), use whichever tastes better to you.', 'crumbwright' ),
		'skus'    => 'CW-CHO-DUTCH,CW-CHO-NAT,CW-CHO-70',
	),
	'vanilla' => array(
		'title'   => __( 'Vanilla bean vs paste vs extract', 'crumbwright' ),
		'verdict' => __( 'Beans give the most complex flavour and the seeds you can see — worth it for custards, ice cream and crème brûlée. Paste gives you the seeds for a fraction of the effort and is the best value per teaspoon. Double-fold extract is for long bakes like pound cake and cookies, where flavour has to survive the oven.', 'crumbwright' ),
		'skus'    => 'CW-VAN-BEAN5,CW-VAN-PASTE,CW-VAN-EXT2',
	),
	'flour'   => array(
		'title'   => __( 'Bread flour vs “00” vs T65', 'crumbwright' ),
		'verdict' => __( 'Bread flour (13%+ protein) builds strong gluten for open-crumb sourdough. Tipo “00” is milled extra-fine for silky pizza and pasta that bakes fast at high heat. French T65 sits in between, with a little more ash for flavour — the classic choice for baguettes and croissants.', 'crumbwright' ),
		'skus'    => 'CW-FLR-BREAD,CW-FLR-00,CW-FLR-T65',
	),
);
?>
<main id="main" class="cw-main cw-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="cw-landing-hero cw-landing-hero--center">
			<div class="cw-wrap cw-narrow">
				<p class="cw-eyebrow"><?php esc_html_e( 'Compare', 'crumbwright' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="cw-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<nav class="cw-jump" aria-label="<?php esc_attr_e( 'Comparisons on this page', 'crumbwright' ); ?>">
					<a href="#yours"><?php esc_html_e( 'Your comparison', 'crumbwright' ); ?></a>
					<?php foreach ( $crumbwright_guides as $crumbwright_id => $crumbwright_g ) : ?>
						<a href="#<?php echo esc_attr( $crumbwright_id ); ?>"><?php echo esc_html( $crumbwright_g['title'] ); ?></a>
					<?php endforeach; ?>
					<a href="#labels"><?php esc_html_e( 'Label guide', 'crumbwright' ); ?></a>
				</nav>
			</div>
		</section>

		<section class="cw-section" id="yours">
			<div class="cw-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="cw-prose cw-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( $crumbwright_has_core ) {
					echo do_shortcode( '[crumbwright_compare]' );
				}
				?>
			</div>
		</section>

		<?php foreach ( $crumbwright_guides as $crumbwright_id => $crumbwright_g ) : ?>
			<section class="cw-section cw-guide" id="<?php echo esc_attr( $crumbwright_id ); ?>">
				<div class="cw-wrap">
					<div class="cw-guide__head">
						<h2><?php echo esc_html( $crumbwright_g['title'] ); ?></h2>
						<p class="cw-verdict"><strong><?php esc_html_e( 'Our verdict:', 'crumbwright' ); ?></strong> <?php echo esc_html( $crumbwright_g['verdict'] ); ?></p>
					</div>
					<?php
					if ( $crumbwright_has_core ) {
						echo do_shortcode( '[crumbwright_compare shopper="no" skus="' . esc_attr( $crumbwright_g['skus'] ) . '"]' );
					}
					?>
				</div>
			</section>
		<?php endforeach; ?>

		<section class="cw-section cw-section--tint" id="labels">
			<div class="cw-wrap cw-narrow">
				<h2><?php esc_html_e( 'Label guide: the numbers bakers check', 'crumbwright' ); ?></h2>
				<dl class="cw-glossary">
					<div><dt><?php esc_html_e( 'Protein %', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Higher protein = stronger gluten. 12.5–14% for bread, 9–11% for cakes and pastry.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'W rating', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Italian flour strength. W250–320 suits pizza with 24–48 h fermentation; higher for panettone.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'T number (France)', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Ash content: T45 is very white, T65 a little more whole-grain flavour, T110+ is near whole-wheat.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Cacao %', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Everything from the cacao bean (solids + butter). Higher = less sweet, more intense.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Cocoa butter %', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'More cocoa butter = more fluid when melted. Couverture has 31%+, ideal for tempering and thin shells.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Bloom (gelatin)', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Gel strength. Swapping bloom strengths? Adjust weight: grams × (old bloom ÷ new bloom).', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Fold (vanilla extract)', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Concentration. Double-fold has twice the beans of standard single-fold — use half as much.', 'crumbwright' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'DE (glucose syrup)', 'crumbwright' ); ?></dt><dd><?php esc_html_e( 'Dextrose equivalent: lower DE is less sweet and thicker. DE 38–42 is the pastry standard.', 'crumbwright' ); ?></dd></div>
				</dl>

				<h2><?php esc_html_e( 'Comparison questions', 'crumbwright' ); ?></h2>
				<?php
				crumbwright_faq(
					array(
						__( 'Can I swap Dutch-process cocoa for natural cocoa?', 'crumbwright' )   => __( 'Only if you also adjust the leavening: for each 3 tbsp of natural cocoa replaced with Dutch-process, swap ⅛ tsp baking soda for ½ tsp baking powder (or vice versa).', 'crumbwright' ),
						__( 'How much vanilla paste equals one vanilla bean?', 'crumbwright' )     => __( 'One teaspoon of paste replaces one bean or one teaspoon of single-fold extract.', 'crumbwright' ),
						__( 'Can I use bread flour instead of “00” for pizza?', 'crumbwright' )     => __( 'Yes, but expect a chewier, breadier crust. Lower the hydration slightly and bake as hot as your oven goes.', 'crumbwright' ),
						__( 'How do I compare products myself?', 'crumbwright' )                   => __( 'Tap “Compare” on up to four products anywhere in the shop, then “Compare now” in the tray at the bottom of the screen.', 'crumbwright' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
