<?php
/**
 * Template Name: Model number lookup
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fb_where = array(
	'laundry'      => array( __( 'Washers and dryers', 'fettlebox' ), __( 'Inside the door rim or under the lid on top-loaders. Dryers: inside the door frame or on the back panel.', 'fettlebox' ) ),
	'dishwasher'   => array( __( 'Dishwashers', 'fettlebox' ), __( 'Along the top or side edge of the inner door, visible when it is open.', 'fettlebox' ) ),
	'refrigerator' => array( __( 'Fridges and freezers', 'fettlebox' ), __( 'Inside on a side wall near the top, or behind the salad drawer.', 'fettlebox' ) ),
	'cooking'      => array( __( 'Ovens and ranges', 'fettlebox' ), __( 'Behind the storage drawer, or on the frame when the oven door is open.', 'fettlebox' ) ),
	'vacuum'       => array( __( 'Vacuums', 'fettlebox' ), __( 'Under the base, or behind the dust bin on cordless sticks.', 'fettlebox' ) ),
	'plumbing'     => array( __( 'Faucets and toilets', 'fettlebox' ), __( 'Taps: on the packaging or the underside of the body. Toilets: stamped inside the tank.', 'fettlebox' ) ),
	'outdoor'      => array( __( 'Mowers and trimmers', 'fettlebox' ), __( 'On a sticker on the deck or the motor housing.', 'fettlebox' ) ),
	'tools'        => array( __( 'Still cannot find it?', 'fettlebox' ), __( 'Take a photo of any sticker on the machine and show us on a free fit-check call.', 'fettlebox' ) ),
);
$fb_faqs  = array(
	array( __( 'What is the difference between the model and serial number?', 'fettlebox' ), __( 'The model number identifies the design and decides which parts fit. The serial number identifies your individual machine. We only need the model number, though some makers change parts mid-run, so keep the serial handy.', 'fettlebox' ) ),
	array( __( 'My model is not listed. Can I still buy a part?', 'fettlebox' ), __( 'Yes. Search by the part number printed on the old part, or book a free fit-check call and we will confirm the right part before you order.', 'fettlebox' ) ),
	array( __( 'Do I need the letters at the end of the model number?', 'fettlebox' ), __( 'Type it as printed. Suffix letters often mark a colour, and our lookup ignores spaces, dashes and dots, so AWT 5200-B and AWT5200B match the same model.', 'fettlebox' ) ),
);
add_action(
	'wp_head',
	function () use ( $fb_faqs ) {
		fettlebox_faq_schema( $fb_faqs );
	},
	30
);

get_header();
$fb_reg = function_exists( 'fettlebox_core_model_registry' ) ? fettlebox_core_model_registry() : array();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap lookup-hero">
			<div>
				<?php fettlebox_breadcrumbs(); ?>
				<h1><?php the_title(); ?></h1>
				<p class="lede"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Type the model number from the rating label and we will show only the parts that fit.', 'fettlebox' ) ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/model-finder', null, array( 'id' => 'lookup', 'hint' => false ) ); ?>
		</div>
	</header>

	<section class="wrap" id="where" style="padding-bottom:56px">
		<div class="section__head">
			<h2><?php esc_html_e( 'Where to find the model number', 'fettlebox' ); ?></h2>
			<p><?php esc_html_e( 'Look for a sticker or metal plate marked "Model" or "Mod.", usually next to the serial number and electrical rating.', 'fettlebox' ); ?></p>
		</div>
		<ul class="label-guide">
			<?php foreach ( $fb_where as $fb_icon => $fb_w ) : ?>
				<li><?php fettlebox_the_icon( $fb_icon ); ?><h3><?php echo esc_html( $fb_w[0] ); ?></h3><p><?php echo esc_html( $fb_w[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php if ( $fb_reg ) : ?>
		<?php
		$fb_by_app = array();
		foreach ( $fb_reg as $fb_m ) {
			$fb_by_app[ $fb_m['appliance'] ? $fb_m['appliance'] : __( 'Other', 'fettlebox' ) ][] = $fb_m;
		}
		ksort( $fb_by_app );
		?>
		<section class="section section--blue">
			<div class="wrap">
				<div class="section__head">
					<h2><?php esc_html_e( 'Every model we stock parts for', 'fettlebox' ); ?></h2>
					<?php /* translators: %s: count */ ?>
					<p><?php echo esc_html( sprintf( _n( '%s model number on file.', '%s model numbers on file.', count( $fb_reg ), 'fettlebox' ), number_format_i18n( count( $fb_reg ) ) ) ); ?></p>
				</div>
				<div class="model-index">
					<?php foreach ( $fb_by_app as $fb_app => $fb_models ) : ?>
						<section>
							<h3><?php fettlebox_the_icon( fettlebox_appliance_icon( sanitize_title( $fb_app ) ) ); ?><?php echo esc_html( $fb_app ); ?></h3>
							<ul>
								<?php foreach ( $fb_models as $fb_m ) : ?>
									<?php /* translators: %d: number of parts */ ?>
									<li><a href="<?php echo esc_url( fettlebox_core_model_url( $fb_m['display'] ) ); ?>"><code><?php echo esc_html( trim( $fb_m['brand'] . ' ' . $fb_m['display'] ) ); ?></code><span><?php echo esc_html( sprintf( _n( '%d part', '%d parts', $fb_m['count'], 'fettlebox' ), $fb_m['count'] ) ); ?></span></a></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section">
		<div class="wrap wrap--narrow">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-bottom:40px"><?php the_content(); ?></div>
			<?php endif; ?>
			<h2><?php esc_html_e( 'Questions about model numbers', 'fettlebox' ); ?></h2>
			<div class="faq">
				<?php foreach ( $fb_faqs as $fb_f ) : ?>
					<details><summary><?php echo esc_html( $fb_f[0] ); ?></summary><div><?php echo esc_html( $fb_f[1] ); ?></div></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
