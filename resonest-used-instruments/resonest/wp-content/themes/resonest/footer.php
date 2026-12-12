<?php
/**
 * Site footer.
 *
 * @package Resonest
 */

$cols = array(
	'footer_buy'  => __( 'Buy', 'resonest' ),
	'footer_sell' => __( 'Sell and offer services', 'resonest' ),
	'footer_help' => __( 'Help', 'resonest' ),
);
$social = array_filter(
	array(
		'Instagram' => resonest_mod( 'resonest_instagram' ),
		'YouTube'   => resonest_mod( 'resonest_youtube' ),
		'Facebook'  => resonest_mod( 'resonest_facebook' ),
	)
);
?>
</main>

<footer class="rn-footer">
	<div class="rn-wrap rn-footer__grid">
		<div class="rn-footer__about">
			<a class="rn-logo rn-logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo resonest_mark( 44 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="rn-logo__word"><?php echo esc_html( strtolower( get_bloginfo( 'name' ) ) ); ?></span></a>
			<p><?php echo esc_html( resonest_mod( 'resonest_footer_text' ) ); ?></p>
			<?php if ( $social ) : ?>
				<ul class="rn-footer__social">
					<?php foreach ( $social as $name => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" rel="me noopener"><?php echo esc_html( $name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php foreach ( $cols as $loc => $title ) : ?>
			<?php if ( has_nav_menu( $loc ) ) : ?>
				<nav class="rn-footer__col" aria-label="<?php echo esc_attr( $title ); ?>">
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
	<div class="rn-wrap rn-footer__base">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
		<?php if ( get_privacy_policy_url() ) : ?>
			<p><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy', 'resonest' ); ?></a></p>
		<?php endif; ?>
	</div>
</footer>

<div class="rn-comparebar" data-rn-comparebar hidden>
	<div class="rn-wrap">
		<ul class="rn-comparebar__items" data-rn-compare-items></ul>
		<div class="rn-comparebar__actions">
			<button type="button" class="rn-linkbtn" data-rn-compare-clear><?php esc_html_e( 'Clear', 'resonest' ); ?></button>
			<a class="rn-btn rn-btn--primary" data-rn-compare-go href="#"><?php esc_html_e( 'Compare', 'resonest' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
