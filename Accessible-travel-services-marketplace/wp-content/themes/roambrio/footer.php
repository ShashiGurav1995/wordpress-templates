<?php if(function_exists('rb_url')){ ?>
<footer><div class="wrap foot"><?php rb_logo(); ?><a href="<?=esc_url(rb_url())?>">All services</a><a href="<?=esc_url(rb_url('booking'))?>">Booking guide</a><a href="<?=esc_url(rb_url('pricing'))?>">Pricing</a><a href="<?=esc_url(rb_url('reviews'))?>">Reviews</a>
<?php if(!is_user_logged_in()){ ?><button data-auth="host">Become a provider <?=rb_icon('arrow-up-right')?></button><?php } ?>
</div></footer>
<?php if(!is_user_logged_in()){ ?>
<dialog id="auth" aria-labelledby="auth-heading"><?php rb_close(); ?>
<h2 id="auth-heading">Join Roambrio</h2>
<form class="stack" action="<?=rb_action_url()?>" method="post">
<?php rb_form('signup'); ?>
<input type="hidden" name="return_activity" value="<?=rb_screen()==='activity'?get_queried_object_id():0?>">
<input type="hidden" name="return_guests" value="<?=max(1,absint(rb_get('guests')))?>">
<input type="hidden" name="return_date" value="<?=esc_attr(rb_get('trip_date'))?>">
<div class="switch register"><label><input type="radio" name="role" value="guest" checked>I'm a traveler</label><label><input type="radio" name="role" value="host">I'm a provider</label></div>
<label class="register">Your name<input name="name" autocomplete="name" required maxlength="80"></label>
<label>Email address<input type="email" name="email" autocomplete="email" required></label>
<label>Password<input type="password" name="password" minlength="10" placeholder="At least 10 characters" autocomplete="new-password" required></label>
<input hidden name="website" tabindex="-1" autocomplete="off">
<button class="btn">Create account</button>
<a class="login" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a>
</form>
<button class="register link" data-auth="login">Already a member? Log in</button><button class="login link" data-auth="signup">New here? Sign up</button>
</dialog>
<?php } } wp_footer(); ?>
</body></html>
