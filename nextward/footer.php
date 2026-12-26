<?php
/**
 * Footer.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="nw-foot"><div class="nw-wrap">
	<?php cbt_logo(); ?>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'nextward' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
