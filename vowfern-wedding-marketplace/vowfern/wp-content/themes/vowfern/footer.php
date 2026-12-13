<?php if(function_exists('vf_url')){ ?>
<footer><div class="wrap foot"><?php vf_logo(); ?><a href="<?=esc_url(vf_url())?>">All vendors</a><a href="<?=esc_url(vf_url('booking'))?>">Booking guide</a><a href="<?=esc_url(vf_url('pricing'))?>">Pricing</a><a href="<?=esc_url(vf_url('reviews'))?>">Reviews</a>
<?php if(!is_user_logged_in()){ ?><button data-auth="provider">Become a vendor <?=vf_icon('arrow-up-right')?></button><?php } ?>
</div></footer>
<?php if(!is_user_logged_in()){ ?>
<dialog id="auth"><?php vf_close(); ?>
<h2>Join Vowfern</h2>
<form class="stack" action="<?=vf_action_url()?>" method="post">
<?php vf_form('signup'); ?>
<input type="hidden" name="return_vendor" value="<?=vf_screen()==='vendor'?get_queried_object_id():0?>">
<input type="hidden" name="return_date" value="<?=esc_attr(vf_get('wedding_date'))?>">
<div class="switch register"><label><input type="radio" name="role" value="couple" checked>I'm planning a wedding</label><label><input type="radio" name="role" value="provider">I'm a vendor</label></div>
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
