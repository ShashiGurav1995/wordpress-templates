<?php defined('ABSPATH') || exit;
$brand=pfl_plan_info($ws)['brand']; $me=wp_get_current_user();
?>
<div class="page-head"><div><p class="eyebrow">Settings</p><h1 class="h1 app-h1">Settings</h1></div></div>
<?php echo pft_error_box(); ?>
<div class="settings-grid">
  <section class="panel" data-reveal>
    <h2 class="h4">Your profile</h2>
    <form method="post" class="form tight" action="<?php echo esc_url(pfl_app_url('settings')); ?>"><?php echo pft_form('profile_save'); ?>
      <label class="field"><span>Name</span><input name="your_name" required value="<?php echo esc_attr(pfl_old('your_name',$me->display_name)); ?>"></label>
      <label class="field"><span>Job title <small>Optional</small></span><input name="job_title" value="<?php echo esc_attr(pfl_umeta($uid,'title')); ?>"></label>
      <label class="field"><span>Email</span><input value="<?php echo esc_attr($me->user_email); ?>" disabled></label>
      <label class="check"><input type="checkbox" name="mail" value="1" <?php checked(pfl_umeta($uid,'mail','1'),'1'); ?>> Email me alerts as well as showing them here</label>
      <button class="btn btn-ink">Save profile</button>
      <p class="small"><a href="<?php echo esc_url(wp_lostpassword_url()); ?>">Change your password</a></p>
    </form>
  </section>
  <?php if(pfl_can('manage_settings')): ?>
  <section class="panel" data-reveal style="--d:.08s">
    <h2 class="h4">Workspace</h2>
    <form method="post" class="form tight" action="<?php echo esc_url(pfl_app_url('settings')); ?>"><?php echo pft_form('settings_save'); ?>
      <label class="field"><span>Agency name</span><input name="f_agency" required value="<?php echo esc_attr(pfl_old('f_agency',$ws->post_title)); ?>"></label>
      <fieldset class="colors<?php echo $brand?'':' locked'; ?>"><legend>Portal accent color <?php if(!$brand): ?><small>Studio and Agency plans</small><?php endif; ?></legend>
        <?php foreach(PFL_COLORS as $c): ?><label style="--c:<?php echo esc_attr($c); ?>"><input type="radio" name="color" value="<?php echo esc_attr($c); ?>" <?php checked(pfl_meta($ws,'color','#FF4D1F'),$c); disabled(!$brand); ?> data-brand-pick><span class="sr"><?php echo esc_html($c); ?></span></label><?php endforeach; ?>
      </fieldset>
      <label class="field"><span>Welcome note for clients <small>Shown on their dashboard</small></span><textarea name="welcome" rows="3" maxlength="300"><?php echo esc_textarea(pfl_meta($ws,'welcome','')); ?></textarea></label>
      <button class="btn btn-brand">Save workspace</button>
    </form>
  </section>
  <?php endif; ?>
</div>
