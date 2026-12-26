<?php
/**
 * Comments on articles.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section class="cbt-comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comments', 'ladlewise' ); ?></h2>
		<ol><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
