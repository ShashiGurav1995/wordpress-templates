<?php
/**
 * Home page.
 *
 * @package Limbary
 */

get_header();
$limbary_try = array(
	'knee-extension' => __( 'Knee extension', 'limbary' ),
	'sit-to-stand'   => __( 'Sit to stand', 'limbary' ),
	'arm-raise'      => __( 'Arm raise', 'limbary' ),
	'bridge'         => __( 'Bridge', 'limbary' ),
	'elbow-curl'     => __( 'Elbow curl', 'limbary' ),
);
$limbary_bands = array(
	'yellow' => array( __( 'Yellow', 'limbary' ), __( 'First days back, or after surgery', 'limbary' ) ),
	'red'    => array( __( 'Red', 'limbary' ), __( 'Everyday strength', 'limbary' ) ),
	'green'  => array( __( 'Green', 'limbary' ), __( 'Steady progress', 'limbary' ) ),
	'blue'   => array( __( 'Blue', 'limbary' ), __( 'Return to work or sport', 'limbary' ) ),
	'black'  => array( __( 'Black', 'limbary' ), __( 'Strong and pain-free', 'limbary' ) ),
);
?>
<section class="hero"><div class="wrap hero__in">
	<div class="hero__text">
		<h1><?php limbary_e( 'hero_title' ); ?></h1>
		<p><?php limbary_e( 'hero_text' ); ?></p>
		<p class="hero__do"><a class="btn" href="<?php echo esc_url( limbary_url( 'cpk_resource' ) ); ?>"><?php limbary_e( 'hero_cta' ); ?></a> <a href="<?php echo esc_url( limbary_url( 'book' ) ); ?>"><?php limbary_e( 'hero_cta2' ); ?></a></p>
	</div>
	<div class="hero__stage">
		<?php limbary_figure( 'knee-extension', 'yellow', 'fig--big', __( 'Knee extension', 'limbary' ) ); ?>
		<div class="hero__pick" role="group" aria-label="<?php esc_attr_e( 'Choose a movement', 'limbary' ); ?>">
			<?php foreach ( $limbary_try as $limbary_key => $limbary_name ) : ?>
				<button type="button" data-show="<?php echo esc_attr( $limbary_key ); ?>" aria-pressed="<?php echo 'knee-extension' === $limbary_key ? 'true' : 'false'; ?>"><?php echo esc_html( $limbary_name ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>
</div></section>

<?php if ( limbary_portal() ) : ?>
<section class="finder"><div class="wrap finder__in">
	<div class="finder__body"><h2><?php limbary_e( 'body_title' ); ?></h2><p><?php limbary_e( 'body_text' ); ?></p><?php get_template_part( 'parts/bodymap' ); ?></div>
	<div class="shelf" aria-live="polite">
		<div class="cards cards--resource">
			<?php
			foreach ( limbary_items( 'cpk_resource', 24 ) as $limbary_item ) {
				cpk_card( $limbary_item->ID );
			}
			?>
		</div>
		<p><a href="<?php echo esc_url( limbary_url( 'cpk_resource' ) ); ?>"><?php esc_html_e( 'See the whole library', 'limbary' ); ?></a></p>
	</div>
</div></section>
<?php endif; ?>

<section class="bands">
	<figure class="bands__pic"><?php limbary_photo( 'bands_photo', 'class', __( 'A physiotherapist leads a seated class stretching green, blue and red bands', 'limbary' ) ); ?></figure>
	<div class="wrap bands__in">
		<div class="bands__text"><h2><?php limbary_e( 'bands_title' ); ?></h2><p><?php limbary_e( 'bands_text' ); ?></p></div>
		<ul>
			<?php foreach ( $limbary_bands as $limbary_key => $limbary_b ) : ?>
				<li><a class="strip band-<?php echo esc_attr( $limbary_key ); ?>" href="<?php echo esc_url( limbary_url( 'cpk_resource', array( 'f_band' => $limbary_b[0] ) ) ); ?>"><strong><?php echo esc_html( $limbary_b[0] ); ?></strong><span><?php echo esc_html( $limbary_b[1] ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="wrap block fridge"><div><h2><?php limbary_e( 'plan_title' ); ?></h2><p><?php limbary_e( 'plan_text' ); ?></p><a class="btn" href="<?php echo esc_url( limbary_url( 'plan' ) ); ?>"><?php esc_html_e( 'Open my plan', 'limbary' ); ?></a></div>
	<ol class="fridge__list" aria-hidden="true">
		<?php foreach ( array( array( 'heel-slide', __( 'Before you get up', 'limbary' ), __( 'Heel slide, 3 × 10', 'limbary' ) ), array( 'calf-raise', __( 'While the kettle boils', 'limbary' ), __( 'Calf raise, 3 × 12', 'limbary' ) ), array( 'sit-to-stand', __( 'Before lunch', 'limbary' ), __( 'Sit to stand, 3 × 8', 'limbary' ) ) ) as $limbary_f ) : ?>
			<li><?php limbary_figure( $limbary_f[0], '', '', $limbary_f[2] ); ?><div><strong><?php echo esc_html( $limbary_f[1] ); ?></strong><br><?php echo esc_html( $limbary_f[2] ); ?></div></li>
		<?php endforeach; ?>
	</ol>
</section>

<?php if ( limbary_portal() ) : ?>
<section class="wrap block block--tight">
	<div class="lead"><h2><?php limbary_e( 'people_title' ); ?></h2><p><a href="<?php echo esc_url( limbary_url( 'cpk_provider' ) ); ?>"><?php esc_html_e( 'See all physiotherapists', 'limbary' ); ?></a></p></div>
	<div class="cards cards--provider">
		<?php
		foreach ( limbary_items( 'cpk_provider', 4 ) as $limbary_item ) {
			cpk_card( $limbary_item->ID );
		}
		?>
	</div>
</section>
<?php endif; ?>

<section class="clinic"><div class="wrap clinic__in"><figure><?php limbary_photo( 'end_photo', 'weights', __( 'A physiotherapist steadies a patient’s wrist as she lifts a small weight', 'limbary' ), '(max-width: 900px) 100vw, 50vw' ); ?></figure><div><h2><?php limbary_e( 'end_title' ); ?></h2><p><?php limbary_e( 'end_text' ); ?></p><a class="btn" href="<?php echo esc_url( limbary_url( 'join' ) ); ?>"><?php esc_html_e( 'Use it in your clinic', 'limbary' ); ?></a></div></div></section>
<?php if ( limbary_portal() ) : ?>
<section class="wrap block asks"><h2><?php esc_html_e( 'Good questions', 'limbary' ); ?></h2><div><?php limbary_questions( 5 ); ?></div></section>
<?php endif; ?>
<?php
get_footer();
