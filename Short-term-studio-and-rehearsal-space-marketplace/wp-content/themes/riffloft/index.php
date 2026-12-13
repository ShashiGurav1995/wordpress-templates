<?php
defined('ABSPATH') || exit;
if(!function_exists('rl_spaces')) wp_die('Riffloft requires the Riffloft Market plugin. Install and activate it under Plugins.');
$view=riff_view();
$user=get_current_user_id();
$member=rl_url(['view'=>'dashboard']);
$list=rl_url(['view'=>'list']);
$target=$view==='detail'?get_queried_object_id():absint(rl_field('target'));
$auth=rl_field('account');
$notices=['submitted'=>'Your listing is awaiting admin review.','updated'=>'Changes saved.','requested'=>'Booking request sent. Your host will confirm the time here.','sent'=>'Message sent.','review'=>'Thank you. Your review is awaiting approval.','busy'=>'This request has changed. Please check its status.','unavailable'=>'That time is no longer available. Please choose another session.','exists'=>'That email is already registered. Try logging in.','login'=>'Check your email and password and try again.','invalid'=>'Enter a valid name, email and password.'];
$notice=$notices[rl_field('notice')]??'';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="<?= esc_url(riff_asset('mark.svg')) ?>">
<link rel="preload" href="<?= esc_url(riff_asset('dm-sans-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header><div class="wrap bar">
    <?php riff_logo(); ?>
    <nav id="nav">
        <a class="<?= $view==='explore'?'active':'' ?>" href="<?= esc_url(rl_url()) ?>">Explore spaces</a>
        <button data-open="how">How it works</button>
        <span class="spacer"></span>
        <?php if($user): ?><a href="<?= esc_url($list) ?>">List your space</a>
        <?php else: riff_auth_button('List your space','signup','plain','host'); endif; ?>
        <a class="saved-link" href="<?= esc_url(rl_url(['view'=>'saved'])) ?>"><?= riff_icon('heart') ?> Saved</a>
        <?php if($user): ?><a class="btn dark" href="<?= esc_url($member) ?>">Dashboard</a><a href="<?= esc_url(wp_logout_url(rl_url())) ?>">Log out</a>
        <?php else: riff_auth_button('Log in','login','plain'); riff_auth_button('Sign up','signup','btn dark'); endif; ?>
    </nav>
    <div class="mobile">
        <a href="<?= esc_url(rl_url(['view'=>'saved'])) ?>" aria-label="Saved spaces"><?= riff_icon('heart',23) ?></a>
        <button aria-expanded="false" aria-label="Menu" aria-controls="nav" id="toggle"><?= riff_icon('menu',26) ?></button>
    </div>
</div></header>
<main>
<?php
if($notice && !$auth) echo '<p role="status" class="wrap alert">'.esc_html($notice).'</p>';
if($view==='detail') require __DIR__.'/detail.php';
elseif(in_array($view,['list','dashboard'],true)) require __DIR__.'/member.php';
else require __DIR__.'/explore.php';
?>
</main>
<footer><div class="wrap">
    <?php riff_logo(); ?>
    <a href="<?= esc_url(rl_url()) ?>">Explore spaces</a>
    <a href="<?= esc_url(rl_url(['view'=>'pricing'])) ?>">Pricing & reviews</a>
    <button data-open="how">How it works</button>
    <a href="<?= esc_url($list) ?>">List your space</a>
    <small>© <?= wp_date('Y') ?> Riffloft</small>
</div></footer>
<dialog id="how" aria-labelledby="howTitle">
    <button class="x" aria-label="Close" data-close><?= riff_icon('close') ?></button>
    <h2 id="howTitle">How it works</h2>
    <h3>1. Find a room</h3><p>Choose a neighborhood, space type and day. Compare hourly rates, equipment and reviews.</p>
    <h3>2. Talk to your host</h3><p>Sign up to ask a question or request a session. Your host confirms the time in your dashboard. Arrange payment directly with them.</p>
    <h3>3. Create and review</h3><p>After your session, open the booking in your dashboard to leave a rating and review.</p>
    <h3>Have a studio?</h3><p>Choose “List your space” to add a photo, prices and hours. An administrator reviews each listing before it goes live.</p>
    <a href="<?= esc_url(rl_url(['view'=>'pricing'])) ?>" class="btn">Compare hourly rates <?= riff_icon('arrow') ?></a>
</dialog>
<?php if(!$user): ?>
<dialog id="auth" data-start="<?= esc_attr($auth ?: (in_array($view,['list','dashboard'])? 'signup':'')) ?>" data-role="<?= esc_attr($view==='list'?'host':rl_field('role','guest')) ?>" aria-labelledby="authTitle">
    <button class="x" aria-label="Close" data-close><?= riff_icon('close') ?></button>
    <h2 id="authTitle">Join Riffloft</h2>
    <?php if($notice && $auth) echo '<p class="alert" role="alert">'.esc_html($notice).'</p>'; ?>
    <?php riff_post('signup',['target'=>$target]); ?>
        <div class="roles join"><label><input type="radio" name="role" value="guest" checked> Book spaces</label><label><input type="radio" name="role" value="host"> List a space</label></div>
        <label class="join">Display name<input name="full_name" autocomplete="name" maxlength="70" required></label>
        <label>Email<input type="email" name="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" minlength="8" placeholder="At least 8 characters" autocomplete="new-password" required></label>
        <button class="btn submit">Sign up</button>
    </form>
    <p class="join">Already a member? <?php riff_auth_button('Log in','login','link'); ?></p>
    <p class="return">New to Riffloft? <?php riff_auth_button('Sign up','signup','link'); ?> &nbsp; <a class="link" href="<?= esc_url(wp_lostpassword_url()) ?>">Forgot password?</a></p>
</dialog>
<?php endif; ?>
<?php wp_footer(); ?></body></html>