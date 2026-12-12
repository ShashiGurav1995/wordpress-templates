<?php
/**
 * Comments on journal posts.
 *
 * @package Wyndwares
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php /* translators: %s: count */ echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'wyndwares' ), number_format_i18n( get_comments_number() ) ) ); ?>
		</h2>
		<ol class="comments__list">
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
			'class_submit' => 'btn btn--primary',
			'title_reply'  => __( 'Leave a comment', 'wyndwares' ),
		)
	);
	?>
</section>
