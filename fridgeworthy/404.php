<?php
get_header();
?>
<main id="main" class="lce-page page-body"><h1><?php esc_html_e( 'This page isn’t here', 'fridgeworthy' ); ?></h1><p class="lce-lead"><?php esc_html_e( 'The address may have changed. Search, or go back to the full list.', 'fridgeworthy' ); ?></p><?php get_search_form(); ?><p><a class="lce-btn" href="<?php echo esc_url( frw_archive() ); ?>"><?php esc_html_e( 'See everything', 'fridgeworthy' ); ?></a></p></main>
<?php
get_footer();
