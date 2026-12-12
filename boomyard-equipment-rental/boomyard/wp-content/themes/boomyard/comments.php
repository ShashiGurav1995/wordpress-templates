<?php
/**
 * Comments.
 *
 * @package Boomyard
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="by-comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php /* translators: %d: count */ echo esc_html( sprintf( _n( '%d comment', '%d comments', get_comments_number(), 'boomyard' ), get_comments_number() ) ); ?></h2>
		<ol class="by-comments__list"><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40, 'short_ping' => true ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'class_submit' => 'by-btn by-btn--primary' ) ); ?>
</section>
