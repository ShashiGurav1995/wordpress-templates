<?php
/**
 * Footer.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="gb-foot"><div class="cbn-wrap gb-foot-in">
	<div><?php cbt_logo(); ?><p><?php bloginfo( 'description' ); ?></p></div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'gatebell' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p class="gb-legal">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
