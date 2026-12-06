<?php
/**
 * Comments (journal posts and pages).
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) || post_password_required() ) {
	return;
}
?>
<section class="wm-wrap wm-narrow wm-comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			/* translators: %s: number of comments */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'weftmark' ), number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="wm-comment-list">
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
	<?php comment_form( array( 'class_submit' => 'wm-btn' ) ); ?>
</section>
