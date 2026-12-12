<?php
/**
 * Journal index, archives and the fallback template.
 *
 * @package Sayhold
 */

get_header();

$sh_title = __( 'Journal', 'sayhold' );
$sh_lede  = '';
if ( is_home() && get_option( 'page_for_posts' ) ) {
	$sh_blog  = (int) get_option( 'page_for_posts' );
	$sh_title = get_the_title( $sh_blog );
	$sh_lede  = get_post_meta( $sh_blog, '_sh_meta_desc', true );
} elseif ( is_archive() ) {
	$sh_title = wp_strip_all_tags( get_the_archive_title() );
	$sh_lede  = wp_strip_all_tags( get_the_archive_description() );
}
?>
<main id="main" class="sh-main">
	<?php sayhold_page_head( $sh_title, $sh_lede ); ?>
	<div class="sh-wrap sh-section--tight">
		<?php if ( have_posts() ) : ?>
			<div class="sh-postgrid">
				<?php
				while ( have_posts() ) {
					the_post();
					sayhold_post_card( get_post() );
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => '←',
					'next_text' => '→',
					'class'     => 'sh-pagination',
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing here yet.', 'sayhold' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
