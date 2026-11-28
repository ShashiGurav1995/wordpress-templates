<?php
/**
 * Comments.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="lh-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="lh-comments__title">
			<?php
			$lh_count = get_comments_number();
			/* translators: %s: comment count */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $lh_count, 'lullhaven-motion' ), number_format_i18n( $lh_count ) ) );
			?>
		</h2>
		<ol class="lh-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="lh-muted"><?php esc_html_e( 'Comments are closed.', 'lullhaven-motion' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit' => 'button lh-btn lh-btn--primary',
		)
	);
	?>
</section>
