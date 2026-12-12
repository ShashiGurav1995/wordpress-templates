<?php
/**
 * Site footer.
 *
 * @package Wyndwares
 */

$wynd_cols = array(
	'footer-explore' => __( 'Shop by craft', 'wyndwares' ),
	'footer-sell'    => __( 'For makers', 'wyndwares' ),
	'footer-help'    => __( 'Help', 'wyndwares' ),
);
?>
</main>

<footer class="site-foot">
	<div class="wrap site-foot__grid">
		<div class="site-foot__about">
			<?php wyndwares_logo( 'footer' ); ?>
			<p><?php echo esc_html( wyndwares_mod( 'footer_note' ) ); ?></p>
			<?php if ( wyndwares_core() ) : ?>
				<p class="site-foot__label"><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Neighbourhoods in %s', 'wyndwares' ), wynd_city() ) ); ?></p>
				<?php echo wyndwares_area_plates( is_tax( 'wynd_area' ) ? get_queried_object()->slug : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</div>
		<?php foreach ( $wynd_cols as $wynd_loc => $wynd_title ) : ?>
			<?php if ( has_nav_menu( $wynd_loc ) ) : ?>
				<nav class="site-foot__col" aria-label="<?php echo esc_attr( $wynd_title ); ?>">
					<h2 class="site-foot__label"><?php echo esc_html( $wynd_title ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $wynd_loc,
							'container'      => false,
							'menu_class'     => 'foot-menu',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<div class="wrap site-foot__base">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Made by hand, sold close to home.', 'wyndwares' ); ?></p>
		<div class="wy-motion-row">
			<?php if ( function_exists( 'the_privacy_policy_link' ) ) : ?>
				<p><?php the_privacy_policy_link(); ?></p>
			<?php endif; ?>
			<p><button class="motion-toggle" type="button" data-motion-toggle><span class="motion-toggle__icon" aria-hidden="true">❚❚</span> <span data-motion-label><?php esc_html_e( 'Pause animations', 'wyndwares' ); ?></span></button></p>
		</div>
	</div>
</footer>

<div class="compare-tray" data-compare-tray hidden>
	<div class="wrap compare-tray__row">
		<p class="compare-tray__text"><strong data-compare-count>0</strong> <?php esc_html_e( 'of 3 picked to compare', 'wyndwares' ); ?></p>
		<ul class="compare-tray__list" data-compare-list></ul>
		<div class="compare-tray__actions">
			<button type="button" class="link-quiet" data-compare-clear><?php esc_html_e( 'Clear', 'wyndwares' ); ?></button>
			<a class="btn btn--primary btn--small" href="<?php echo esc_url( wyndwares_page_url( 'compare' ) ); ?>" data-compare-go><?php esc_html_e( 'Compare side by side', 'wyndwares' ); ?></a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
