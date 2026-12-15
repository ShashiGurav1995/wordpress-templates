<?php defined('ABSPATH') || exit;
$to=pfl_query('redirect_to',pfl_old('redirect_to'));
?>
<section class="auth">
  <div class="wrap auth-grid">
    <div class="auth-main" data-reveal>
      <p class="eyebrow">Welcome back</p>
      <h1 class="h1">Log in to Proofloft</h1>
      <p class="muted">Agency teams and clients use the same login page.</p>
      <?php echo pft_error_box(); ?>
      <form method="post" action="<?php echo esc_url(pfl_url('login')); ?>" class="form">
        <?php echo pft_form('login'); ?>
        <input type="hidden" name="redirect_to" value="<?php echo esc_attr($to); ?>">
        <label class="field"><span>Email</span><input type="text" name="email" required autocomplete="username" value="<?php echo esc_attr(pfl_old('email')); ?>"></label>
        <label class="field"><span>Password <a class="small" href="<?php echo esc_url(wp_lostpassword_url(pfl_url('login'))); ?>">Forgot it?</a></span><input type="password" name="password" required autocomplete="current-password"></label>
        <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me logged in on this device</label>
        <button class="btn btn-ink btn-block btn-lg">Log in</button>
        <p class="small muted">New here? <a href="<?php echo esc_url(pfl_url('signup')); ?>">Start a free trial</a>.</p>
      </form>
    </div>
    <?php get_template_part('part','auth-aside'); ?>
  </div>
</section>
