<?php
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="lce-sec"><?php if ( have_comments() ) : ?><h2><?php esc_html_e( 'Comments', 'fridgeworthy' ); ?></h2><ol class="comments"><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?></ol><?php the_comments_navigation(); endif; comment_form( array( 'class_submit' => 'lce-btn' ) ); ?></section>
