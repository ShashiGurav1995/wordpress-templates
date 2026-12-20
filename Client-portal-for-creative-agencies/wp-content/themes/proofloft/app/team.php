<?php defined('ABSPATH') || exit;
$members=pfl_members($ws); $invites=pfl_invites($ws); $clients=pfl_clients($ws); $info=pfl_plan_info($ws);
$manage=pfl_can('manage_team'); $pre_client=(int)pfl_query('client');
$roles_avail=PFL_ROLES; if($role!=='owner')unset($roles_avail['owner']);
?>
<div class="page-head"><div><p class="eyebrow">Team</p><h1 class="h1 app-h1">People and permissions</h1><p class="muted"><?php echo pfl_seats_used($ws); ?> of <?php echo (int)$info['seats']; ?> agency seats used. Clients don't use seats.</p></div></div>
<div class="split-app">
  <div class="panel">
    <table class="tbl">
      <thead><tr><th scope="col">Person</th><th scope="col">Role</th><?php if($manage): ?><th scope="col"><span class="sr">Actions</span></th><?php endif; ?></tr></thead>
      <tbody>
      <?php foreach($members as $m): $r=pfl_role($m); $u=get_userdata($m); $cl=$r==='client'?get_post(pfl_user_client($m)):null; ?>
        <tr>
          <th scope="row"><span class="co"><?php echo pft_avatar($m); ?><span><b><?php echo esc_html(pfl_user_name($m)); ?><?php if($m===$uid)echo ' <span class="tag">You</span>'; ?></b><small><?php echo esc_html($u->user_email); ?><?php if($t=pfl_umeta($m,'title'))echo ' · '.esc_html($t); ?></small></span></span></th>
          <td><?php if($manage&&$m!==$uid&&($r!=='owner'||$role==='owner')): ?>
            <form method="post" class="inline-role" data-role-form><?php echo pft_form('team_role'); ?><input type="hidden" name="member" value="<?php echo (int)$m; ?>">
              <label class="sr" for="role-<?php echo (int)$m; ?>">Role for <?php echo esc_html(pfl_user_name($m)); ?></label>
              <select id="role-<?php echo (int)$m; ?>" name="role" data-role-select><?php foreach($roles_avail as $k=>$l): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($r,$k); ?>><?php echo esc_html($l); ?></option><?php endforeach; ?></select>
              <select name="client" data-client-select <?php if($r!=='client')echo 'hidden'; ?> aria-label="Client company"><?php foreach($clients as $c): ?><option value="<?php echo (int)$c->ID; ?>" <?php selected($cl?->ID,$c->ID); ?>><?php echo esc_html($c->post_title); ?></option><?php endforeach; ?></select>
              <button class="btn btn-ghost btn-xs">Save</button>
            </form>
          <?php else: ?><span class="role-pill role-<?php echo esc_attr($r); ?>"><?php echo esc_html(PFL_ROLES[$r]??''); ?></span><?php if($cl)echo ' <small class="muted">'.esc_html($cl->post_title).'</small>'; ?><?php endif; ?></td>
          <?php if($manage): ?><td class="row-actions"><?php if($m!==$uid&&($r!=='owner'||$role==='owner')): ?><form method="post"><?php echo pft_form('team_remove'); ?><input type="hidden" name="member" value="<?php echo (int)$m; ?>"><button class="link-btn danger" data-confirm="<?php echo esc_attr('Remove '.pfl_user_name($m).' from this workspace?'); ?>"><?php echo pft_icon('trash-2'); ?><span class="sr">Remove</span></button></form><?php endif; ?></td><?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php if($invites&&$manage): ?>
      <h2 class="panel-sub">Pending invitations</h2>
      <ul class="invites">
        <?php foreach($invites as $token=>$inv): $link=pfl_url('invite',['ws'=>(string)$ws->ID,'token'=>$token]); ?>
          <li><span><b><?php echo esc_html($inv['email']); ?></b><small><?php echo esc_html(PFL_ROLES[$inv['role']]); ?><?php if($inv['role']==='client'&&($c=get_post($inv['client'])))echo ' · '.esc_html($c->post_title); ?> · sent <?php echo esc_html(pfl_ago((int)$inv['at'])); ?></small></span>
            <button type="button" class="link-btn" data-copy="<?php echo esc_attr($link); ?>"><?php echo pft_icon('link'); ?> Copy link</button>
            <form method="post"><?php echo pft_form('invite_revoke'); ?><input type="hidden" name="token" value="<?php echo esc_attr($token); ?>"><button class="link-btn danger"><?php echo pft_icon('x'); ?> Withdraw</button></form></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <?php if($manage): ?>
  <aside class="panel side-form">
    <h2 class="h4">Invite someone</h2>
    <?php echo pft_error_box(); ?>
    <form method="post" class="form tight" data-invite action="<?php echo esc_url(pfl_app_url('team')); ?>">
      <?php echo pft_form('team_invite'); ?>
      <label class="field"><span>Email</span><input type="email" name="email" required value="<?php echo esc_attr(pfl_old('email')); ?>"></label>
      <label class="field"><span>Role</span><select name="role" data-role-select><?php $sel=pfl_old('role',$pre_client?'client':'creative'); foreach($roles_avail as $k=>$l): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($sel,$k); ?>><?php echo esc_html($l); ?></option><?php endforeach; ?></select></label>
      <label class="field" data-client-field <?php if($sel!=='client')echo 'hidden'; ?>><span>Client company</span><select name="client" data-client-select><?php foreach($clients as $c): ?><option value="<?php echo (int)$c->ID; ?>" <?php selected((int)pfl_old('client',$pre_client),$c->ID); ?>><?php echo esc_html($c->post_title); ?></option><?php endforeach; ?></select></label>
      <p class="small muted" data-role-note><?php echo esc_html(PFL_ROLE_NOTES[$sel]??''); ?></p>
      <button class="btn btn-brand btn-block"><?php echo pft_icon('user-plus'); ?> Send invitation</button>
    </form>
    <script type="application/json" id="role-notes"><?php echo wp_json_encode(PFL_ROLE_NOTES); ?></script>
  </aside>
  <?php endif; ?>
</div>
<section class="panel" data-reveal>
  <div class="panel-head"><h2>What each role can do</h2></div>
  <div class="table-wrap">
    <table class="tbl matrix">
      <thead><tr><th scope="col">Permission</th><?php foreach(PFL_ROLES as $l): ?><th scope="col"><?php echo esc_html($l); ?></th><?php endforeach; ?></tr></thead>
      <tbody><?php foreach(PFL_PERMS as $perm=>$who): ?><tr><th scope="row"><?php echo esc_html(PFL_PERM_LABELS[$perm]); ?></th><?php foreach(array_keys(PFL_ROLES) as $k): ?><td><?php echo in_array($k,$who,true)?pft_icon('check','yes').'<span class="sr">Yes</span>':'<span class="no" aria-hidden="true">–</span><span class="sr">No</span>'; ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table>
  </div>
</section>
