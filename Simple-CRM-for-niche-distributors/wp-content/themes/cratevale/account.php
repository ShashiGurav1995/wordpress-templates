<?php defined('ABSPATH') || exit;
$login=is_page('login');
$join=is_page('join');
$token=cv_query('token');
$invite=$join ? cv_invite($token) : null;
$plan=cv_query('plan');
$logged=is_user_logged_in();
?>
<main class="auth">
<a href="<?= cv_link() ?>"><?= cv_logo() ?></a>
<section class="card">
<?php if ($join && (!$invite || cv_wid())): ?>
<h1>Invitation unavailable</h1><p><?= cv_wid()?'Your account is already in a workspace.':'Ask your workspace owner for a new invitation link.' ?></p>
<a class="text-link" href="<?= cv_link('workspace') ?>">Go to workspace <?= cv_icon('arrow-right') ?></a>
<?php else: ?>
<h1><?= $login?'Welcome back':($join?'Join '.esc_html(get_option('cv_org_'.$invite['workspace'])):'Create your workspace') ?></h1>
<p><?php if ($login): ?>Log in to your Cratevale workspace.<?php elseif ($join): ?>Your role will be <?= esc_html($invite['role']) ?>.<?php elseif (in_array($plan,['team','business'],true)): ?>Start free. Confirm the <?= CV_PLANS[$plan][0] ?> plan in Billing after signup.<?php else: ?>Two users free. No credit card required.<?php endif; ?></p>
<?php if (isset($GLOBALS['cv_error'])): ?><div role="alert" class="error"><?= esc_html($GLOBALS['cv_error']) ?></div><?php endif; ?>
<form method="post" class="stack">
<?php cv_form($login?'login':($join?'join':'signup')); ?>
<input type="hidden" name="plan" value="<?= esc_attr($plan) ?>">
<input type="hidden" name="token" value="<?= esc_attr($token) ?>">
<?php if (!$login && !$logged): ?>
<label>Full name<input autocomplete="name" name="full_name" maxlength="80" value="<?= esc_attr(cv_value('full_name')) ?>" required></label>
<?php if (!$join): ?><label>Company name<input autocomplete="organization" name="organization" maxlength="100" value="<?= esc_attr(cv_value('organization')) ?>" required></label><?php endif; endif; ?>
<?php if (!$logged): ?>
<label>Work email<input type="email" name="email" autocomplete="email" value="<?= esc_attr(cv_value('email')) ?>" required></label>
<label>Password<input type="password" autocomplete="<?= $login?'current':'new' ?>-password" name="password" <?= $login?'':'minlength="10" placeholder="At least 10 characters"' ?> maxlength="256" required></label>
<?php if ($login): ?><div class="between"><label class="inline"><input type="checkbox" name="remember">Remember me</label><a class="text-link" href="<?= esc_url(wp_lostpassword_url(cv_url('login'))) ?>">Forgot password?</a></div><?php endif; ?>
<?php endif; ?>
<button class="button"><?= $login?'Log in':($join?'Join workspace':'Create free workspace') ?> <?= cv_icon('arrow-right') ?></button>
</form>
<?php if (!$logged): ?><div class="center"><?= $login?'New to Cratevale?':'Already have an account?' ?> <a class="text-link" href="<?= cv_link($login?'signup':'login') ?>"><?= $login?'Sign up':'Log in' ?></a></div>
<?php if ($join): ?><small>If you already have an account, log in and reopen your invitation link.</small><?php endif; endif; endif; ?>
</section>
<a class="text-link" href="<?= cv_link() ?>"><?= cv_icon('arrow-left',16) ?>Back to home</a>
</main>