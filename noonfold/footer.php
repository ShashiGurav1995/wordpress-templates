<?php
/**
 * Site footer.
 *
 * @package Noonfold
 */

?>
</main>
<footer class="site-foot">
	<div class="wrap site-foot__in">
		<div class="site-foot__brand">
			<?php noonfold_brand( 'brand brand--foot' ); ?>
			<p><?php noonfold_e( 'foot_note' ); ?></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'noonfold' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
	<div class="wrap site-foot__end"><p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p><p><?php noonfold_e( 'foot_care' ); ?></p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
