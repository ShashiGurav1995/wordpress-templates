<?php
/**
 * Kit finder: three questions → a filtered shop URL.
 * Works without JavaScript (falls back to the shop with the skill filter).
 *
 * @package Benchwren
 */

$benchwren_interests = array(
	'mechanical' => array( __( 'Things that move', 'benchwren' ), 'gear' ),
	'ships'      => array( __( 'Ships & history', 'benchwren' ), 'ship' ),
	'paint'      => array( __( 'Painting tiny details', 'benchwren' ), 'mini' ),
	'stitch'     => array( __( 'Calm, slow stitching', 'benchwren' ), 'hoop' ),
	'leather'    => array( __( 'Useful things to carry', 'benchwren' ), 'leather' ),
	'living'     => array( __( 'Plants & small worlds', 'benchwren' ), 'jar' ),
	'art'        => array( __( 'Colour on paper', 'benchwren' ), 'palette' ),
);
?>
<section class="section finder" id="kit-finder" aria-labelledby="finder-title">
	<div class="container">
		<div class="finder__card">
			<div class="finder__intro">
				<p class="eyebrow"><?php esc_html_e( 'Kit finder', 'benchwren' ); ?></p>
				<h2 id="finder-title"><?php esc_html_e( 'Find your kit in three questions', 'benchwren' ); ?></h2>
				<p><?php esc_html_e( 'Tell us what you enjoy and how much time you have. We will show you kits that fit, starting with the right skill level.', 'benchwren' ); ?></p>
				<div class="finder__tray" aria-hidden="true" data-finder-tray>
					<span class="finder__lid"></span>
					<span class="finder__slot" data-slot="interest"><em>A1</em><b></b></span>
					<span class="finder__slot" data-slot="skill"><em>B2</em><b></b></span>
					<span class="finder__slot" data-slot="build"><em>C3</em><b></b></span>
					<span class="finder__packed" data-finder-packed></span>
				</div>
			</div>
			<form class="finder__form" method="get" action="<?php echo esc_url( benchwren_shop_url() ); ?>" data-kit-finder>
				<fieldset class="finder__q">
					<legend><span class="finder__n">1</span><?php esc_html_e( 'What sounds most fun?', 'benchwren' ); ?></legend>
					<div class="option-grid option-grid--interest">
						<?php foreach ( $benchwren_interests as $benchwren_key => $benchwren_item ) : ?>
							<label class="option">
								<input type="radio" name="interest" value="<?php echo esc_attr( $benchwren_key ); ?>">
								<span><?php echo esc_html( $benchwren_item[0] ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">2</span><?php esc_html_e( 'How much have you built before?', 'benchwren' ); ?></legend>
					<div class="option-grid">
						<label class="option"><input type="radio" name="skill" value="first-build"><span><?php esc_html_e( 'Nothing yet', 'benchwren' ); ?></span></label>
						<label class="option"><input type="radio" name="skill" value="weekend-maker"><span><?php esc_html_e( 'A few kits', 'benchwren' ); ?></span></label>
						<label class="option"><input type="radio" name="skill" value="master-bench"><span><?php esc_html_e( 'Lots. Bring it on', 'benchwren' ); ?></span></label>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">3</span><?php esc_html_e( 'How much time do you have?', 'benchwren' ); ?></legend>
					<div class="option-grid">
						<label class="option"><input type="radio" name="build" value="quick"><span><?php esc_html_e( 'An evening', 'benchwren' ); ?></span></label>
						<label class="option"><input type="radio" name="build" value="weekend"><span><?php esc_html_e( 'A weekend', 'benchwren' ); ?></span></label>
						<label class="option"><input type="radio" name="build" value="project"><span><?php esc_html_e( 'A long project', 'benchwren' ); ?></span></label>
					</div>
				</fieldset>
				<input type="hidden" name="post_type" value="product">
				<p class="form-note form-note--error" data-finder-error hidden role="alert"></p>
				<button class="button button--accent button--lg" type="submit"><?php esc_html_e( 'Show my kits', 'benchwren' ); ?> <?php benchwren_the_icon( 'arrow' ); ?></button>
			</form>
		</div>
	</div>
</section>
