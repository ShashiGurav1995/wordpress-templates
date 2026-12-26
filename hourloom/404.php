<?php
/**
 * Page not found.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="cbt-page cbt-narrow">
	<header class="cbt-page-head"><h1><?php esc_html_e( 'That page is not here', 'hourloom' ); ?></h1></header>
	<p><?php esc_html_e( 'It may have moved. Search for it, or go to the catalogue.', 'hourloom' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="cbn-btn" href="<?php echo esc_url( cbt_catalogue() ); ?>"><?php esc_html_e( 'Open the catalogue', 'hourloom' ); ?></a></p>
</main>
<?php
get_footer();
