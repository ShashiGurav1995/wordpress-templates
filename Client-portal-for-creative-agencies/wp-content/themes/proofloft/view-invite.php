<?php defined('ABSPATH') || exit;
$wsid=pfl_query('ws',pfl_old('ws')); $token=pfl_query('token',pfl_old('token'));
[$ws,$inv]=pfl_invite_find($wsid,$token);
$existing=$inv?get_user_by('email',$inv['email']):null;
?>
<section class="auth">
  <div class="wrap auth-grid">
    <div class="auth-main" data-reveal>
      <?php if(!$inv): ?>
        <p class="eyebrow">Invitation</p>
        <h1 class="h1">This invitation has expired</h1>
        <p class="muted">Invitations work for 14 days, and can be withdrawn. Ask whoever invited you to send a new one.</p>
        <a class="btn btn-ink" href="<?php echo esc_url(pfl_url('login')); ?>">Go to log in</a>
      <?php else: ?>
        <p class="eyebrow">You're invited</p>
        <h1 class="h1">Join <?php echo esc_html($ws->post_title); ?></h1>
        <p class="muted"><?php echo esc_html(pfl_user_name($inv['by'])); ?> invited <strong><?php echo esc_html($inv['email']); ?></strong> as <strong><?php echo esc_html(PFL_ROLES[$inv['role']]); ?></strong><?php if($inv['role']==='client'&&($c=get_post($inv['client']))): ?> for <?php echo esc_html($c->post_title); ?><?php endif; ?>. <?php echo esc_html(PFL_ROLE_NOTES[$inv['role']]); ?></p>
        <?php echo pft_error_box(); ?>
        <form method="post" action="<?php echo esc_url(pfl_url('invite',['ws'=>(string)$ws->ID,'token'=>$token])); ?>" class="form">
          <?php echo pft_form('invite_accept'); ?>
          <input type="hidden" name="ws" value="<?php echo (int)$ws->ID; ?>"><input type="hidden" name="token" value="<?php echo esc_attr($token); ?>">
          <?php if($existing): ?>
            <p>You already have a Proofloft login for this email.</p>
            <?php if(get_current_user_id()!==$existing->ID): ?><a class="btn btn-ink" href="<?php echo esc_url(pfl_url('login',['redirect_to'=>pfl_url('invite',['ws'=>(string)$ws->ID,'token'=>$token])])); ?>">Log in to accept</a>
            <?php else: ?><button class="btn btn-red btn-block btn-lg">Accept and join</button><?php endif; ?>
          <?php else: ?>
            <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?php echo esc_attr(pfl_old('your_name')); ?>"></label>
            <label class="field"><span>Choose a password <small>At least 10 characters</small></span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
            <button class="btn btn-red btn-block btn-lg">Join the workspace</button>
          <?php endif; ?>
        </form>
      <?php endif; ?>
    </div>
    <?php get_template_part('part','auth-aside'); ?>
  </div>
</section>
