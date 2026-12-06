<?php
/**
 * Template Name: Compare — crafts, fabrics & pieces side by side
 * Template Post Type: page
 *
 * SEO intent: "Ajrakh vs Dabu", "ikat vs printed", "handloom vs powerloom", "Chanderi vs Banarasi".
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$weftmark_guides = array(
	'ajrakh-vs-dabu'         => array(
		__( 'Ajrakh vs Dabu block print', 'weftmark' ),
		array( __( 'Ajrakh (Kutch)', 'weftmark' ), __( 'Dabu (Bagru)', 'weftmark' ) ),
		array(
			__( 'Technique', 'weftmark' )   => array( __( 'Resist and mordant printing, up to 14 stages, often both sides', 'weftmark' ), __( 'Mud-resist paste printed, then dipped in indigo', 'weftmark' ) ),
			__( 'Look', 'weftmark' )        => array( __( 'Dense geometric stars in madder red and indigo', 'weftmark' ), __( 'Soft, crackled pale motifs on deep indigo', 'weftmark' ) ),
			__( 'Time', 'weftmark' )        => array( __( '2–3 weeks per length', 'weftmark' ), __( '7–10 days per length', 'weftmark' ) ),
			__( 'Best for', 'weftmark' )    => array( __( 'Statement kurtas, stoles, sarees', 'weftmark' ), __( 'Everyday kurtas, dresses, shirts', 'weftmark' ) ),
			__( 'Care', 'weftmark' )        => array( __( 'Cold wash alone; madder softens to rust', 'weftmark' ), __( 'Cold wash alone; indigo mellows beautifully', 'weftmark' ) ),
		),
		'block-print',
	),
	'ikat-vs-printed'        => array(
		__( 'Ikat vs printed “ikat”', 'weftmark' ),
		array( __( 'True ikat (Pochampally, Odisha)', 'weftmark' ), __( 'Printed ikat look', 'weftmark' ) ),
		array(
			__( 'How it’s made', 'weftmark' ) => array( __( 'Yarn is tie-dyed before weaving; the pattern forms on the loom', 'weftmark' ), __( 'Pattern printed onto finished cloth', 'weftmark' ) ),
			__( 'How to tell', 'weftmark' )   => array( __( 'Same colour on both sides; feathered motif edges', 'weftmark' ), __( 'Pale reverse side; crisp, identical repeats', 'weftmark' ) ),
			__( 'Time', 'weftmark' )          => array( __( '2–6 weeks', 'weftmark' ), __( 'Minutes', 'weftmark' ) ),
			__( 'Price', 'weftmark' )         => array( __( '₹3,500 and up for a dress', 'weftmark' ), __( 'Often under ₹1,000', 'weftmark' ) ),
		),
		'ikat',
	),
	'handloom-vs-powerloom'  => array(
		__( 'Handloom vs powerloom', 'weftmark' ),
		array( __( 'Handloom', 'weftmark' ), __( 'Powerloom', 'weftmark' ) ),
		array(
			__( 'Feel', 'weftmark' )       => array( __( 'Softer, more breathable, slight irregularities', 'weftmark' ), __( 'Uniform, flatter, often stiffer', 'weftmark' ) ),
			__( 'Selvedge', 'weftmark' )   => array( __( 'Slightly uneven edges', 'weftmark' ), __( 'Perfectly straight edges', 'weftmark' ) ),
			__( 'Mark', 'weftmark' )       => array( __( 'Handloom Mark or a named weaver', 'weftmark' ), __( 'No maker information', 'weftmark' ) ),
			__( 'Livelihoods', 'weftmark' ) => array( __( 'Sustains a weaving household', 'weftmark' ), __( 'Factory output', 'weftmark' ) ),
		),
		'handloom',
	),
	'chanderi-vs-banarasi'   => array(
		__( 'Chanderi vs Banarasi silk', 'weftmark' ),
		array( __( 'Chanderi (Madhya Pradesh)', 'weftmark' ), __( 'Banarasi (Varanasi)', 'weftmark' ) ),
		array(
			__( 'Weight', 'weftmark' )   => array( __( 'Feather-light, sheer silk-cotton', 'weftmark' ), __( 'Heavier silk with dense zari brocade', 'weftmark' ) ),
			__( 'Season', 'weftmark' )   => array( __( 'Summer days, office, daytime functions', 'weftmark' ), __( 'Weddings, winter evenings, heirloom pieces', 'weftmark' ) ),
			__( 'Motifs', 'weftmark' )   => array( __( 'Small coin buttis, gold borders', 'weftmark' ), __( 'Mughal florals, jaal, kalga', 'weftmark' ) ),
			__( 'Care', 'weftmark' )     => array( __( 'Gentle hand wash or dry clean', 'weftmark' ), __( 'Dry clean only; store in muslin', 'weftmark' ) ),
		),
		'brocade',
	),
);
?>
<main id="main" class="wm-main wm-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="wm-landing-hero">
			<div class="wm-wrap wm-narrow-left">
				<p class="wm-eyebrow"><?php esc_html_e( 'Compare', 'weftmark' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<nav class="wm-jump" aria-label="<?php esc_attr_e( 'Comparison guides', 'weftmark' ); ?>">
					<a href="#your-comparison"><?php esc_html_e( 'Your comparison', 'weftmark' ); ?></a>
					<?php foreach ( $weftmark_guides as $weftmark_id => $weftmark_g ) : ?>
						<a href="#<?php echo esc_attr( $weftmark_id ); ?>"><?php echo esc_html( $weftmark_g[0] ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
		</section>

		<section class="wm-section wm-section--flush" id="your-comparison">
			<div class="wm-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="wm-prose wm-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( shortcode_exists( 'weftmark_compare' ) ) {
					echo do_shortcode( '[weftmark_compare skus="WM-KUR-DAB01,WM-KUR-AJR02,WM-KUR-CHK03" title="' . esc_attr__( 'Three bestselling kurtas, side by side', 'weftmark' ) . '"]' );
				}
				?>
			</div>
		</section>

		<?php foreach ( $weftmark_guides as $weftmark_id => $weftmark_g ) : ?>
			<section class="wm-section wm-guide" id="<?php echo esc_attr( $weftmark_id ); ?>">
				<div class="wm-wrap wm-guide__grid">
					<div class="wm-guide__art" aria-hidden="true">
						<svg viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg"><defs><?php echo weftmark_craft_pattern( 'wm-g-' . $weftmark_id, $weftmark_g[3], '#26305a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></defs><rect width="160" height="160" rx="12" fill="#f1e8d8"/><rect width="160" height="160" rx="12" fill="url(#wm-g-<?php echo esc_attr( $weftmark_id ); ?>)"/></svg>
					</div>
					<div>
						<h2><?php echo esc_html( $weftmark_g[0] ); ?></h2>
						<div class="wm-table-scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr( $weftmark_g[0] ); ?>">
							<table class="wm-compare-table wm-compare-table--guide">
								<thead><tr><th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Aspect', 'weftmark' ); ?></span></th><th scope="col"><?php echo esc_html( $weftmark_g[1][0] ); ?></th><th scope="col"><?php echo esc_html( $weftmark_g[1][1] ); ?></th></tr></thead>
								<tbody>
									<?php foreach ( $weftmark_g[2] as $weftmark_label => $weftmark_cells ) : ?>
										<tr><th scope="row"><?php echo esc_html( $weftmark_label ); ?></th><td><?php echo esc_html( $weftmark_cells[0] ); ?></td><td><?php echo esc_html( $weftmark_cells[1] ); ?></td></tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
						<?php if ( taxonomy_exists( 'wm_craft' ) && get_term_by( 'slug', $weftmark_g[3], 'wm_craft' ) ) : ?>
							<?php $weftmark_term_link = get_term_link( $weftmark_g[3], 'wm_craft' ); ?>
							<?php if ( ! is_wp_error( $weftmark_term_link ) ) : ?>
								<a class="wm-link-arrow" href="<?php echo esc_url( $weftmark_term_link ); ?>"><?php esc_html_e( 'Shop this craft', 'weftmark' ); ?> <?php echo weftmark_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</div>
			</section>
		<?php endforeach; ?>

		<section class="wm-section wm-section--tint">
			<div class="wm-wrap wm-narrow">
				<h2><?php esc_html_e( 'Comparison questions', 'weftmark' ); ?></h2>
				<?php
				weftmark_faq(
					array(
						__( 'How do I compare my own picks?', 'weftmark' )         => __( 'Tap “Compare” on up to four pieces anywhere in the shop. A tray appears at the bottom of the screen — tap “Compare now” to line them up here by price, craft, fabric, fit, sizes, hand-work days and the makers’ share.', 'weftmark' ),
						__( 'Is block print the same as screen print?', 'weftmark' ) => __( 'No. Hand block printing uses carved wooden blocks pressed by hand, one impression at a time; you’ll see tiny overlaps where blocks meet. Screen printing is faster and perfectly even.', 'weftmark' ),
						__( 'Why do natural dyes fade differently?', 'weftmark' )   => __( 'Natural dyes like indigo and madder soften rather than fade flat. With cold washes and shade drying they develop a lived-in depth that many people prefer to the original.', 'weftmark' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
