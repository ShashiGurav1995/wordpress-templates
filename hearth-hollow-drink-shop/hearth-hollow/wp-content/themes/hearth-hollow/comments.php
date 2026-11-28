<?php
if ( ! defined( 'ABSPATH' ) || post_password_required() ) return;
?>
<section class="comments-area" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title"><?php echo esc_html( sprintf( _n( '%d reply', '%d replies', get_comments_number(), 'hearth-hollow' ), get_comments_number() ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php if ( comments_open() ) comment_form( array( 'title_reply' => __( 'Join the conversation', 'hearth-hollow' ), 'class_submit' => 'button button--dark' ) ); ?>
</section>
