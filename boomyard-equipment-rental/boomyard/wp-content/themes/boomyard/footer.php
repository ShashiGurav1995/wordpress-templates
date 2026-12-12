<?php
/**
 * Site footer.
 *
 * @package Boomyard
 */

$cols = array(
	'footer_buy'  => __( 'Buy', 'boomyard' ),
	'footer_sell' => __( 'Sell and offer services', 'boomyard' ),
	'footer_help' => __( 'Help', 'boomyard' ),
);
$social = array_filter(
	array(
		'Instagram' => boomyard_mod( 'boomyard_instagram' ),
		'YouTube'   => boomyard_mod( 'boomyard_youtube' ),
		'Facebook'  => boomyard_mod( 'boomyard_facebook' ),
	)
);
?>
</main>

<footer class="by-footer">
	<div class="by-wrap by-footer__grid">
		<div class="by-footer__about">
			<a class="by-logo by-logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo boomyard_mark( 44 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="by-logo__word"><?php echo esc_html( strtolower( get_bloginfo( 'name' ) ) ); ?></span></a>
			<p><?php echo esc_html( boomyard_mod( 'boomyard_footer_text' ) ); ?></p>
			<?php if ( $social ) : ?>
				<ul class="by-footer__social">
					<?php foreach ( $social as $name => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" rel="me noopener"><?php echo esc_html( $name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php foreach ( $cols as $loc => $title ) : ?>
			<?php if ( has_nav_menu( $loc ) ) : ?>
				<nav class="by-footer__col" aria-label="<?php echo esc_attr( $title ); ?>">
					<h2><?php echo esc_html( $title ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $loc,
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<div class="by-wrap by-footer__base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
		<?php if ( get_privacy_policy_url() ) : ?>
			<p><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy', 'boomyard' ); ?></a></p>
		<?php endif; ?>
	</div>
</footer>

<div class="by-comparebar" data-by-comparebar hidden>
	<div class="by-wrap">
		<ul class="by-comparebar__items" data-by-compare-items></ul>
		<div class="by-comparebar__actions">
			<button type="button" class="by-linkbtn" data-by-compare-clear><?php esc_html_e( 'Clear', 'boomyard' ); ?></button>
			<a class="by-btn by-btn--primary" data-by-compare-go href="#"><?php esc_html_e( 'Compare', 'boomyard' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
