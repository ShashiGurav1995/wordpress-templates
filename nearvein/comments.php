<?php
/**
 * Comments.
 *
 * @package Nearvein
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="comments">
	<h2><?php esc_html_e( 'Comments', 'nearvein' ); ?></h2>
	<ol><?php wp_list_comments( array( 'style' => 'ol' ) ); ?></ol>
	<?php the_comments_pagination(); ?>
	<?php comment_form(); ?>
</section>
