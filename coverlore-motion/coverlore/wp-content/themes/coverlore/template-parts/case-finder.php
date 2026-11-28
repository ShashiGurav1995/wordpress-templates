<?php
/**
 * Case finder: three questions → a filtered shop URL.
 * Works without JavaScript: the form submits ?device, ?style and ?want to the shop,
 * which coverlore_product_query() turns into filters.
 *
 * @package Coverlore
 */

$coverlore_carry = array(
	'slim'     => __( 'Slim, barely there', 'coverlore' ),
	'everyday' => __( 'Everyday knocks', 'coverlore' ),
	'rugged'   => __( 'Rough and tumble', 'coverlore' ),
	'wallet'   => __( 'With my cards', 'coverlore' ),
);
?>
<section class="section finder" id="case-finder" aria-labelledby="finder-title">
	<div class="container">
		<div class="finder__card">
			<div class="finder__intro">
				<p class="eyebrow"><?php esc_html_e( 'Case finder', 'coverlore' ); ?></p>
				<h2 id="finder-title"><?php esc_html_e( 'Find your case in three questions', 'coverlore' ); ?></h2>
				<p><?php esc_html_e( 'Tell us your phone, how you carry it and what you are after. We will show you the cases and extras that fit.', 'coverlore' ); ?></p>
			</div>
			<form class="finder__form" method="get" action="<?php echo esc_url( coverlore_shop_url() ); ?>" data-finder>
				<fieldset class="finder__q">
					<legend><span class="finder__n">1</span><?php esc_html_e( 'Which phone do you have?', 'coverlore' ); ?></legend>
					<div class="option-grid">
						<?php foreach ( coverlore_devices() as $coverlore_slug => $coverlore_device ) : ?>
							<label class="option">
								<input type="radio" name="device" value="<?php echo esc_attr( $coverlore_slug ); ?>">
								<span><i class="swatch" style="background:<?php echo esc_attr( $coverlore_device[2] ); ?>" aria-hidden="true"></i><?php echo esc_html( $coverlore_device[0] ); ?></span>
							</label>
						<?php endforeach; ?>
						<label class="option"><input type="radio" name="device" value="any"><span><?php esc_html_e( 'Something else', 'coverlore' ); ?></span></label>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">2</span><?php esc_html_e( 'How do you carry it?', 'coverlore' ); ?></legend>
					<div class="option-grid">
						<?php foreach ( $coverlore_carry as $coverlore_key => $coverlore_label ) : ?>
							<label class="option">
								<input type="radio" name="style" value="<?php echo esc_attr( $coverlore_key ); ?>">
								<span><?php echo esc_html( $coverlore_label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">3</span><?php esc_html_e( 'What are you after?', 'coverlore' ); ?></legend>
					<div class="option-grid">
						<label class="option"><input type="radio" name="want" value="case"><span><?php esc_html_e( 'A great case', 'coverlore' ); ?></span></label>
						<label class="option"><input type="radio" name="want" value="custom"><span><?php esc_html_e( 'Something personalised', 'coverlore' ); ?></span></label>
						<label class="option"><input type="radio" name="want" value="extras"><span><?php esc_html_e( 'Straps and little extras', 'coverlore' ); ?></span></label>
					</div>
				</fieldset>
				<input type="hidden" name="post_type" value="product">
				<p class="form-note form-note--error" data-finder-error hidden role="alert"></p>
				<button class="button button--dark button--lg" type="submit"><?php esc_html_e( 'Show my matches', 'coverlore' ); ?> <?php coverlore_the_icon( 'arrow' ); ?></button>
			</form>
		</div>
	</div>
</section>
