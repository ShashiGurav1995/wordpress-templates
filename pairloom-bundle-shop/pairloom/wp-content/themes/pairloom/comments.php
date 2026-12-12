<?php
/**
 * Comments.
 *
 * @package Pairloom
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="pl-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="pl-h3">
			<?php
			/* translators: %s: count */
			printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'pairloom' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="pl-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'class_submit' => 'pl-btn pl-btn--primary' ) ); ?>
</section>
