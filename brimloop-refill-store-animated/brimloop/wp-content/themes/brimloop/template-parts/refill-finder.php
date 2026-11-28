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
				<div class="finder__bottle" aria-hidden="true" data-finder-bottle>
					<svg viewBox="0 0 120 180" focusable="false">
						<defs><clipPath id="finder-clip"><path d="M44 22h32v18l14 16v104a10 10 0 01-10 10H40a10 10 0 01-10-10V56l14-16z"/></clipPath></defs>
						<g clip-path="url(#finder-clip)">
							<rect x="20" y="10" width="80" height="170" fill="#fffdf8"/>
							<g class="finder__liquid"><path class="finder__wave" d="M-80 0q20-8 40 0t40 0 40 0 40 0 40 0 40 0v200h-240z" fill="#d7ff7a"/></g>
						</g>
						<path d="M44 22h32v18l14 16v104a10 10 0 01-10 10H40a10 10 0 01-10-10V56l14-16z" fill="none" stroke="#173b36" stroke-width="3.5" stroke-linejoin="round"/>
						<path d="M30 92h8M30 122h8M30 152h8" stroke="#173b36" stroke-width="2.5" stroke-linecap="round"/>
						<path d="M60 22c-1-12 7-20 19-21-1 12-8 20-19 21z" fill="#34765f" stroke="#173b36" stroke-width="2.5" stroke-linejoin="round"/>
					</svg>
					<span class="finder__level" data-finder-level>0 / 3</span>
				</div>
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
