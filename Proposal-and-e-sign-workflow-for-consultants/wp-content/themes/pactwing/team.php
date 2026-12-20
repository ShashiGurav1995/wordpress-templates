<?php defined('ABSPATH') || exit;
$owner=$role==='Owner';
$members=get_user_meta($space,'pw_team',true)?:[];
$spaces=array_unique(array_merge([$uid],get_user_meta($uid,'pw_spaces',true)?:[]));
?>
<section class="panel"><h3>Workspaces</h3>
<?php if($owner): wing_form('rename',null,'copy'); ?><input required aria-label="Workspace name" maxlength="120" name="pw_name" value="<?=esc_attr(pw_name($space))?>"><button class="btn small second">Rename</button></form><?php endif;
foreach($spaces as $sid):
    if(!pw_role($sid)) continue;
    ?><div class="row"><span><?=esc_html(pw_name($sid))?> · <?=pw_role($sid)?></span>
    <?php if($sid==$space) echo '<small>Active</small>'; else {wing_form('switch');?><button name="destination" class="text-link" value="<?=(int)$sid?>">Switch</button></form><?php } ?></div>
<?php endforeach; ?></section>
<section class="panel"><h3>Members · <?=count($members)+1?> / <?=pw_plans()[pw_plan($space)][2]?></h3>
<p>Editors manage proposals and signing links. Viewers can read proposals and alerts.</p>
<?php foreach([$space=>'Owner']+$members as $mid=>$level):
    $u=get_userdata($mid);
    if(!$u)continue;
    ?><div class="row member"><span><?=esc_html($u->display_name)?><small><?=esc_html($u->user_email)?></small></span>
    <?php if(!$owner || $mid===$space)echo esc_html($level);else{wing_form('role',null,'copy'); ?>
    <input type="hidden" name="member" value="<?=(int)$mid?>">
    <select name="level" aria-label="Access level"><?php foreach(['Editor','Viewer','Remove'] as $choice)echo '<option '.selected($level,$choice,false).'>'.$choice.'</option>'; ?></select><button class="btn small second">Save</button></form>
    <?php } ?></div>
<?php endforeach; ?></section>
<?php if($owner): ?>
<section class="panel"><h3>Invite a teammate</h3>
<p>Share their invitation link privately. Links expire after seven days.</p>
<?php wing_form('invite'); ?>
<div class="pair"><label>Email<input name="email" type="email" required></label><label>Role<select name="level"><option>Viewer</option><option>Editor</option></select></label></div>
<button class="btn small">Create invitation</button></form>
<?php foreach(get_user_meta($space,'pw_invites',true)?:[] as $token=>$invite):
if($invite['expires']<time()) continue; ?>
<div class="row"><?=esc_html($invite['email'].' · '.$invite['role'])?><?php wing_form('revoke'); ?><button class="danger" name="token" value="<?=esc_attr($token)?>">Revoke</button></form></div>
<?php wing_copy(pw_url('join',['space'=>$space,'invite'=>$token])); endforeach; ?></section>
<?php endif; ?>