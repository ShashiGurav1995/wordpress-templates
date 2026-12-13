<?php
/**
 * Comments.
 *
 * @package Sayhold
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="sh-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="sh-h3">
			<?php
			/* translators: %d: number of comments. */
			echo esc_html( sprintf( _n( '%d comment', '%d comments', get_comments_number(), 'sayhold' ), get_comments_number() ) );
			?>
		</h2>
		<ol class="sh-comments__list">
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
	<?php
	comment_form(
		array(
			'class_submit' => 'sh-btn',
			'title_reply'  => __( 'Leave a comment', 'sayhold' ),
		)
	);
	?>
</section>
