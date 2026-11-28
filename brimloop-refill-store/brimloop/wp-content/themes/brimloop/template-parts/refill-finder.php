<?php
/**
 * Refill finder: three questions → a filtered shop URL.
 * Works without JavaScript: the shop query maps ?room / ?have to categories (see brimloop_product_query()).
 *
 * @package Brimloop
 */

$brimloop_rooms = array(
	'kitchen'  => __( 'The kitchen', 'brimloop' ),
	'bathroom' => __( 'The bathroom', 'brimloop' ),
	'laundry'  => __( 'Laundry day', 'brimloop' ),
	'floors'   => __( 'Floors & surfaces', 'brimloop' ),
	'hands'    => __( 'Hand washing', 'brimloop' ),
	'whole'    => __( 'The whole home', 'brimloop' ),
);
?>
<section class="section finder" id="refill-finder" aria-labelledby="finder-title">
	<div class="container">
		<div class="finder__card">
			<div class="finder__intro">
				<p class="eyebrow"><?php esc_html_e( 'Refill finder', 'brimloop' ); ?></p>
				<h2 id="finder-title"><?php esc_html_e( 'Find your refills in three questions', 'brimloop' ); ?></h2>
				<p><?php esc_html_e( 'Tell us where you clean, what you like to smell and how you like to refill. We will show you the products that fit.', 'brimloop' ); ?></p>
			</div>
			<form class="finder__form" method="get" action="<?php echo esc_url( brimloop_shop_url() ); ?>" data-finder>
				<fieldset class="finder__q">
					<legend><span class="finder__n">1</span><?php esc_html_e( 'Where do you want to start?', 'brimloop' ); ?></legend>
					<div class="option-grid">
						<?php foreach ( $brimloop_rooms as $brimloop_key => $brimloop_label ) : ?>
							<label class="option">
								<input type="radio" name="room" value="<?php echo esc_attr( $brimloop_key ); ?>">
								<span><?php echo esc_html( $brimloop_label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">2</span><?php esc_html_e( 'Which scent sounds like home?', 'brimloop' ); ?></legend>
					<div class="option-grid">
						<?php foreach ( brimloop_scents() as $brimloop_slug => $brimloop_scent ) : ?>
							<label class="option">
								<input type="radio" name="scent" value="<?php echo esc_attr( $brimloop_slug ); ?>">
								<span><i class="swatch" style="background:<?php echo esc_attr( $brimloop_scent[2] ); ?>" aria-hidden="true"></i><?php echo esc_html( $brimloop_scent[0] ); ?></span>
							</label>
						<?php endforeach; ?>
						<label class="option"><input type="radio" name="scent" value="any"><span><?php esc_html_e( 'Surprise me', 'brimloop' ); ?></span></label>
					</div>
				</fieldset>
				<fieldset class="finder__q">
					<legend><span class="finder__n">3</span><?php esc_html_e( 'What do you need right now?', 'brimloop' ); ?></legend>
					<div class="option-grid">
						<label class="option"><input type="radio" name="have" value="bottles"><span><?php esc_html_e( 'Forever bottles', 'brimloop' ); ?></span></label>
						<label class="option"><input type="radio" name="have" value="refills"><span><?php esc_html_e( 'Refills for my bottles', 'brimloop' ); ?></span></label>
						<label class="option"><input type="radio" name="have" value="kit"><span><?php esc_html_e( 'A starter kit', 'brimloop' ); ?></span></label>
					</div>
				</fieldset>
				<input type="hidden" name="post_type" value="product">
				<p class="form-note form-note--error" data-finder-error hidden role="alert"></p>
				<button class="button button--dark button--lg" type="submit"><?php esc_html_e( 'Show my refills', 'brimloop' ); ?> <?php brimloop_the_icon( 'arrow' ); ?></button>
			</form>
		</div>
	</div>
</section>
