<?php
$code=get_user_meta($org,'rl_invite',true);
$inv=rl_invite($code);
?>
<div class="panel stack">
<h3>Workspace settings</h3>
<form method="post" class="fields"><?php rl_form('rename'); ?><label>Workspace name<input name="workspace_name" required maxlength="100" value="<?=esc_attr(get_user_meta($org,'rl_name',true))?>"></label><button class="btn compact">Save name</button></form>
</div>
<div class="panel stack">
<h3>Invite a teammate</h3>
<p>Managers can create, change and complete all jobs. Technicians can view and complete only their assignments. Only you can manage members and billing.</p>
<?php if($inv): ?>
<label>Private <?=esc_html($inv['role'])?> signup link<input id="invite-link" readonly value="<?=esc_attr(rl_url('signup',['invite'=>$code]))?>"></label>
<p>For one new account. Expires 24 hours after creation.</p>
<div class="row"><button id="copy" class="btn compact">Copy link</button><form method="post"><?php rl_form('revoke'); ?><button class="textlink">Revoke invitation</button></form></div>
<?php else: ?>
<form method="post" class="fields"><?php rl_form('invite'); ?><label>Role<select name="role"><option value="technician">Technician</option><option value="manager">Manager</option></select></label><button class="btn compact">Create invite link</button></form>
<?php endif; ?>
</div>
<div class="panel"><h3>Members</h3>
<?php foreach($members as $member): $role=get_user_meta($member->ID,'rl_role',true); ?>
<div class="row member">
<div><strong><?=esc_html($member->display_name)?></strong><p><?=esc_html($member->user_email)?></p></div>
<?php if ($role==='owner'): ?><span class="pill">Owner</span><?php else: ?>
<div class="tools"><form method="post" class="tools"><?php rl_form('member'); ?><input type="hidden" name="member" value="<?=(int)$member->ID?>"><select name="role" aria-label="Member role"><option value="manager" <?php selected($role,'manager'); ?>>Manager</option><option value="technician" <?php selected($role,'technician'); ?>>Technician</option></select><button class="textlink">Save</button></form>
<form method="post" data-confirm="Remove this teammate? Their jobs will be reassigned to you."><?php rl_form('remove'); ?><input type="hidden" name="member" value="<?=(int)$member->ID?>"><button>Remove</button></form></div>
<?php endif; ?></div>
<?php endforeach; ?></div>
