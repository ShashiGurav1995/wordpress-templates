<?php
/**
 * Template Name: Compare — tool comparisons
 * Template Post Type: page
 *
 * SEO intent: "carbon steel vs stainless knife", "cast iron vs carbon steel pan", "whetstone vs pull through sharpener".
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$panforge_has_core = shortcode_exists( 'panforge_compare' );
$panforge_guides   = array(
	'knives'     => array(
		'title'   => __( 'Carbon steel vs stainless knives', 'panforge' ),
		'verdict' => __( 'Carbon steel takes a finer edge, holds it longer and is easier to sharpen — but it must be wiped dry and will patina. Stainless forgives a wet sink and the dishwasher-adjacent life, at the cost of more honing. Clad (Damascus) knives put a hard core inside a protective jacket: our pick for most home cooks.', 'panforge' ),
		'skus'    => 'PF-KNF-SAN165,PF-KNF-DE20,PF-KNF-GYU210',
	),
	'pans'       => array(
		'title'   => __( 'Cast iron vs carbon steel vs tri-ply', 'panforge' ),
		'verdict' => __( 'Cast iron holds the most heat — unbeatable for steaks, cornbread and oven work — but it’s heavy and slow to react. Carbon steel sears nearly as well at half the weight and heats in a minute; it’s the restaurant line-cook pan. Tri-ply stainless needs no seasoning, handles acidic sauces and goes in the dishwasher.', 'panforge' ),
		'skus'    => 'PF-PAN-CI26,PF-PAN-CS28,PF-PAN-TP28',
	),
	'sharpening' => array(
		'title'   => __( 'Whetstone vs honing rod vs pull-through', 'panforge' ),
		'verdict' => __( 'A honing rod straightens a rolled edge in seconds — use it weekly. A whetstone actually removes steel to make a new edge — once or twice a year. Pull-through sharpeners grind a coarse, uneven bevel and chip hard Japanese steel; we don’t sell them. No time for stones? Our Keep Sharp plans do it for you.', 'panforge' ),
		'skus'    => 'PF-SHP-WS1060,PF-SHP-HONE,PF-SHP-FLAT',
	),
);
?>
<main id="main" class="pf-main pf-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="pf-landing-hero pf-landing-hero--center">
			<div class="pf-wrap pf-narrow">
				<p class="pf-eyebrow"><?php esc_html_e( 'Compare', 'panforge' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="pf-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<nav class="pf-jump" aria-label="<?php esc_attr_e( 'Comparisons on this page', 'panforge' ); ?>">
					<a href="#yours"><?php esc_html_e( 'Your comparison', 'panforge' ); ?></a>
					<?php foreach ( $panforge_guides as $panforge_id => $panforge_g ) : ?>
						<a href="#<?php echo esc_attr( $panforge_id ); ?>"><?php echo esc_html( $panforge_g['title'] ); ?></a>
					<?php endforeach; ?>
					<a href="#labels"><?php esc_html_e( 'Label guide', 'panforge' ); ?></a>
				</nav>
			</div>
		</section>

		<section class="pf-section" id="yours">
			<div class="pf-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="pf-prose pf-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( $panforge_has_core ) {
					echo do_shortcode( '[panforge_compare]' );
				}
				?>
			</div>
		</section>

		<?php foreach ( $panforge_guides as $panforge_id => $panforge_g ) : ?>
			<section class="pf-section pf-guide" id="<?php echo esc_attr( $panforge_id ); ?>">
				<div class="pf-wrap">
					<div class="pf-guide__head">
						<h2><?php echo esc_html( $panforge_g['title'] ); ?></h2>
						<p class="pf-verdict"><strong><?php esc_html_e( 'Our verdict:', 'panforge' ); ?></strong> <?php echo esc_html( $panforge_g['verdict'] ); ?></p>
					</div>
					<?php
					if ( $panforge_has_core ) {
						echo do_shortcode( '[panforge_compare shopper="no" skus="' . esc_attr( $panforge_g['skus'] ) . '"]' );
					}
					?>
				</div>
			</section>
		<?php endforeach; ?>

		<section class="pf-section pf-section--tint" id="labels">
			<div class="pf-wrap pf-narrow">
				<h2><?php esc_html_e( 'Spec guide: the numbers cooks check', 'panforge' ); ?></h2>
				<dl class="pf-glossary">
					<div><dt><?php esc_html_e( 'HRC (Rockwell hardness)', 'panforge' ); ?></dt><dd><?php esc_html_e( 'How hard the steel is. 56–58 HRC (German) is tough and easy to hone; 60–63 HRC (Japanese) holds a finer edge longer but can chip if twisted.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'VG-10, Aogami, Shirogami', 'panforge' ); ?></dt><dd><?php esc_html_e( 'Japanese steels. VG-10 is stainless and low-fuss; Aogami (blue paper) and Shirogami (white paper) are carbon steels that get extremely sharp.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Full tang', 'panforge' ); ?></dt><dd><?php esc_html_e( 'The steel runs the whole length of the handle — heavier, sturdier, and balanced further back.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Clad / Damascus', 'panforge' ); ?></dt><dd><?php esc_html_e( 'A hard cutting core forge-welded between softer layers. Tougher than a solid hard blade; the ripples are a by-product, not a gimmick.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Ply (tri-ply, 5-ply)', 'panforge' ); ?></dt><dd><?php esc_html_e( 'Bonded layers in cookware. An aluminium or copper core spreads heat; stainless outside is durable and induction-ready.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Gauge (bakeware)', 'panforge' ); ?></dt><dd><?php esc_html_e( 'Sheet thickness — lower is thicker. 18-gauge sheet pans resist warping at high heat; 22-gauge pans buckle.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Grit (whetstones)', 'panforge' ); ?></dt><dd><?php esc_html_e( '#200–400 repairs chips, #1000 sets an edge, #3000–8000 polishes it. One #1000/#6000 stone covers most kitchens.', 'panforge' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Induction-ready', 'panforge' ); ?></dt><dd><?php esc_html_e( 'The base is magnetic. Test at home: if a fridge magnet sticks firmly to the bottom of a pan, it works on induction.', 'panforge' ); ?></dd></div>
				</dl>

				<h2><?php esc_html_e( 'Comparison questions', 'panforge' ); ?></h2>
				<?php
				panforge_faq(
					array(
						__( 'Is carbon steel better than stainless for a chef’s knife?', 'panforge' ) => __( 'Sharper and easier to sharpen, yes — but only if you’ll wipe it dry after use. If knives tend to sit wet in the sink in your house, a stainless or clad blade will be happier.', 'panforge' ),
						__( 'Cast iron or carbon steel: which should be my first pan?', 'panforge' )   => __( 'Carbon steel for most people: it’s lighter, heats faster and does eggs, stir-fries and steaks. Choose cast iron if you bake cornbread and pizza or cook mostly in the oven.', 'panforge' ),
						__( 'Do pull-through sharpeners ruin knives?', 'panforge' )                     => __( 'They remove a lot of steel unevenly and can chip hard Japanese edges. A honing rod plus an annual whetstone sharpening keeps a knife far longer.', 'panforge' ),
						__( 'How do I compare products myself?', 'panforge' )                   => __( 'Tap “Compare” on up to four products anywhere in the shop, then “Compare now” in the tray at the bottom of the screen.', 'panforge' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
