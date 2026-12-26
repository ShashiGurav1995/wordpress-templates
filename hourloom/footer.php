<?php
/**
 * Footer.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="hl-foot"><div class="hl-stripes" aria-hidden="true"></div><div class="hl-wrap hl-foot-in">
	<?php cbt_logo(); ?>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'hourloom' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
