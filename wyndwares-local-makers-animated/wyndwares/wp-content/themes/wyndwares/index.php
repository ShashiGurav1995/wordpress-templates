<?php
/**
 * Fallback and journal (posts page) template.
 *
 * @package Wyndwares
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$wynd_title = get_the_title( (int) get_option( 'page_for_posts' ) );
	$wynd_lead  = __( 'Guides to buying handmade locally, stories from the makers, and workshop news.', 'wyndwares' );
} elseif ( is_archive() ) {
	$wynd_title = wp_strip_all_tags( get_the_archive_title() );
	$wynd_lead  = wp_strip_all_tags( get_the_archive_description() );
} else {
	$wynd_title = __( 'Journal', 'wyndwares' );
	$wynd_lead  = '';
}
?>
<header class="page-head">
	<div class="wrap">
		<?php wyndwares_breadcrumbs(); ?>
		<h1><?php echo esc_html( $wynd_title ); ?></h1>
		<?php if ( $wynd_lead ) : ?>
			<div class="page-head__lead"><p><?php echo esc_html( $wynd_lead ); ?></p></div>
		<?php endif; ?>
	</div>
</header>

<div class="wrap section section--flush">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				wyndwares_post_card( get_the_ID() );
			}
			?>
		</div>
		<?php wyndwares_pagination(); ?>
	<?php else : ?>
		<div class="empty"><h2><?php esc_html_e( 'Nothing here yet', 'wyndwares' ); ?></h2><p><?php esc_html_e( 'New guides and maker stories are on their way.', 'wyndwares' ); ?></p></div>
	<?php endif; ?>
</div>
<?php
get_footer();
