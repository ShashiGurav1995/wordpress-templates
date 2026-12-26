<?php
/**
 * Footer.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="lw-foot"><div class="lw-wrap">
	<p class="lw-foot-big"><?php bloginfo( 'name' ); ?></p>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'ladlewise' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
