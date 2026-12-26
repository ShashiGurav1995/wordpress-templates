<?php
/**
 * Footer.
 *
 * @package Farstill
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="fs-foot"><div class="fs-wrap">
	<?php cbt_logo(); ?>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'farstill' ); ?>"><?php cbt_menu( 'footer' ); ?></nav>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?> <?php the_privacy_policy_link(); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
