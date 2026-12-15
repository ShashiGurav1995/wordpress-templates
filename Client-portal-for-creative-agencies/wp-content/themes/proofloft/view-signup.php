<?php defined('ABSPATH') || exit;
$plan=pfl_query('plan',pfl_old('plan','studio')); if(!isset(PFL_PLANS[$plan]))$plan='studio';
?>
<section class="auth">
  <div class="wrap auth-grid">
    <div class="auth-main" data-reveal>
      <p class="eyebrow">14 days free · no card</p>
      <h1 class="h1">Start your agency's portal</h1>
      <p class="muted">You'll be the workspace owner. Invite your team and your first client once you're in.</p>
      <?php echo pft_error_box(); ?>
      <form method="post" action="<?php echo esc_url(pfl_url('signup')); ?>" class="form">
        <?php echo pft_form('signup',pft_human_fields()); ?>
        <label class="field"><span>Agency or studio name</span><input name="f_agency" required maxlength="80" autocomplete="organization" value="<?php echo esc_attr(pfl_old('f_agency')); ?>" placeholder="Hollow Pine Studio"></label>
        <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?php echo esc_attr(pfl_old('your_name')); ?>"></label>
        <label class="field"><span>Work email</span><input type="email" name="email" required autocomplete="email" value="<?php echo esc_attr(pfl_old('email')); ?>"></label>
        <label class="field"><span>Password <small>At least 10 characters</small></span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
        <fieldset class="plan-pick"><legend>Trial plan <small>Switch any time</small></legend>
          <?php foreach(PFL_PLANS as $k=>$p): ?>
            <label><input type="radio" name="plan" value="<?php echo esc_attr($k); ?>" <?php checked($plan,$k); ?>><span><b><?php echo esc_html($p['label']); ?></b><small><?php echo esc_html(pfl_money($p['month'])); ?>/mo after trial</small></span></label>
          <?php endforeach; ?>
        </fieldset>
        <button class="btn btn-red btn-block btn-lg" data-magnetic>Create my workspace</button>
        <p class="small muted">Already have a login? <a href="<?php echo esc_url(pfl_url('login')); ?>">Log in</a>. Joining a team? Use the link in your invitation email.</p>
      </form>
    </div>
    <?php get_template_part('part','auth-aside'); ?>
  </div>
</section>
