<?php
get_header();
?>
<main id="main" class="lce-page page-body"><h1><?php esc_html_e( 'This page isn’t here', 'houselights' ); ?></h1><p class="lce-lead"><?php esc_html_e( 'The address may have changed. Search, or go back to the full list.', 'houselights' ); ?></p><?php get_search_form(); ?><p><a class="lce-btn" href="<?php echo esc_url( hsl_archive() ); ?>"><?php esc_html_e( 'See everything', 'houselights' ); ?></a></p></main>
<?php
get_footer();
