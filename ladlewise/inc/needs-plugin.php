<?php
/**
 * Shown until Carebench is active.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="cbt-narrow">
	<h1><?php bloginfo( 'name' ); ?></h1>
	<?php if ( current_user_can( 'activate_plugins' ) ) : ?>
		<p><?php esc_html_e( 'One step left: switch on the booking tools.', 'ladlewise' ); ?></p>
		<p><a href="<?php echo esc_url( admin_url( 'themes.php?page=cbt-setup' ) ); ?>"><?php esc_html_e( 'Open theme setup', 'ladlewise' ); ?></a></p>
	<?php else : ?>
		<p><?php esc_html_e( 'This site is being set up. Please come back soon.', 'ladlewise' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
