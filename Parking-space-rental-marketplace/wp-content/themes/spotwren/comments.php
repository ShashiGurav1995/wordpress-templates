<?php
/**
 * Comments are off for marketplace content; reviews come from bookings.
 *
 * @package Spotwren
 */

if ( post_password_required() || ! have_comments() && ! comments_open() ) {
	return;
}
?>
<div class="wrap--narrow section--tight"><?php wp_list_comments(); comment_form(); ?></div>
