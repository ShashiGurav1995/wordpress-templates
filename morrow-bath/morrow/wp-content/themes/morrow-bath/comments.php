<?php
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title"><?php echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'morrow-bath' ), number_format_i18n( get_comments_number() ) ) ); ?></h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'    => 'ol',
					'callback' => 'morrow_bath_comment',
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'title_reply'        => 'Share a tip or question',
			'label_submit'       => 'Post comment',
			'class_submit'       => 'button',
			'comment_notes_before' => '<p class="comment-notes">Your email is never published.</p>',
		)
	);
	?>
</section>
