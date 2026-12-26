<?php
/**
 * Footer.
 *
 * @package Lamplane
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="ll-foot"><div class="ll-wrap ll-foot-in">
	<div><?php cbt_logo(); ?><p><?php esc_html_e( 'If you are in danger right now, do not wait for a session.', 'lamplane' ); ?> <a href="<?php echo esc_url( cbt_url( 'resources' ) ); ?>"><?php esc_html_e( 'Get help right now', 'lamplane' ); ?></a></p></div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'lamplane' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
