<?php
get_header();
?>
<main id="main" class="lce-page page-body"><h1><?php esc_html_e( 'This page isn’t here', 'cardamemo' ); ?></h1><p class="lce-lead"><?php esc_html_e( 'The address may have changed. Search, or go back to the full list.', 'cardamemo' ); ?></p><?php get_search_form(); ?><p><a class="lce-btn" href="<?php echo esc_url( cdm_archive() ); ?>"><?php esc_html_e( 'See everything', 'cardamemo' ); ?></a></p></main>
<?php
get_footer();
