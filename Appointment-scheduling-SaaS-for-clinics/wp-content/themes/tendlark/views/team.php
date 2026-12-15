<?php
$members=tl_members($ws);
$invites=array_filter((array)tl_meta($ws,'invites',[]),fn($i)=>$i['created']>=time()-7*DAY_IN_SECONDS);
$is_owner=$role==='owner';
?>
<div class="team-top">
    <div class="card meters"><?php tt_meter(tl_seats_used($ws),$plan['seats'],'Practitioner seats')?><?php tt_meter(tl_staff_used($ws),$plan['staff'],'Front-desk and admin logins')?></div>
    <form class="card form invite" method="post">
        <?php tt_nonce('team_invite')?>
        <h2 class="h4"><?=tt_icon('user-plus',18)?>Invite someone</h2>
        <div class="invite-row">
            <label class="field"><span>Email</span><input type="email" name="inv_email" required value="<?=tt_old('inv_email')?>"></label>
            <label class="field"><span>Role</span><select name="inv_role" data-role-select><?php foreach(TL_ROLES as $k=>$l): if($k==='owner'&&!$is_owner)continue;?><option value="<?=esc_attr($k)?>" <?php selected(tt_old('inv_role','practitioner'),$k)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <label class="check"><input type="checkbox" name="inv_bookable" value="1" data-bookable><span>Takes appointments</span></label>
            <button class="btn btn-primary btn-sm"><span>Send invite</span></button>
        </div>
    </form>
</div>

<div class="card table-card">
<table class="table team-table">
    <thead><tr><th>Person</th><th>Role</th><th>Job title</th><th>Takes appointments</th><th><span class="sr">Actions</span></th></tr></thead>
    <tbody>
    <?php foreach($members as $m): $r=tl_role($m->ID); $self=$m->ID===$uid; $protected=!$is_owner&&$r==='owner'; $fid='m'.$m->ID;?>
    <tr>
        <td><span class="person"><?=tt_avatar($m->ID,34)?><span><b><?=esc_html($m->display_name)?><?=$self?' (you)':''?></b><small><?=esc_html($m->user_email)?></small></span></span></td>
        <td><?php if($self||$protected):?><span class="role-badge role-<?=esc_attr($r)?>"><?=esc_html(TL_ROLES[$r])?></span><input type="hidden" name="m_role" value="<?=esc_attr($r)?>" form="<?=$fid?>">
            <?php else:?><select name="m_role" form="<?=$fid?>" aria-label="Role for <?=esc_attr($m->display_name)?>"><?php foreach(TL_ROLES as $k=>$l): if($k==='owner'&&!$is_owner)continue;?><option value="<?=esc_attr($k)?>" <?php selected($r,$k)?>><?=esc_html($l)?></option><?php endforeach?></select><?php endif?></td>
        <td><input name="m_title" form="<?=$fid?>" value="<?=esc_attr(tl_umeta($m->ID,'title'))?>" aria-label="Job title for <?=esc_attr($m->display_name)?>" <?=$protected?'disabled':''?>></td>
        <td><label class="switch"><input type="checkbox" name="m_bookable" value="1" form="<?=$fid?>" <?php checked((bool)tl_umeta($m->ID,'bookable'))?> <?=$protected?'disabled':''?>><i></i><span class="sr">Takes appointments</span></label>
            <?php if(tl_umeta($m->ID,'bookable')):?> <a class="text-link small" href="<?=esc_url(tl_app_url('availability',['member'=>$m->ID]))?>">Hours</a><?php endif?></td>
        <td class="row-acts">
            <?php if(!$protected):?><form id="<?=$fid?>" method="post"><?php tt_nonce('team_update')?><input type="hidden" name="member" value="<?=(int)$m->ID?>"><button class="btn btn-outline btn-sm"><span>Save</span></button></form><?php endif?>
            <?php if(!$self&&!$protected):?><form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?>? Their login will be closed."><?php tt_nonce('team_remove')?><input type="hidden" name="member" value="<?=(int)$m->ID?>"><button class="icon-btn danger" aria-label="Remove <?=esc_attr($m->display_name)?>"><?=tt_icon('trash-2',16)?></button></form><?php endif?>
        </td>
    </tr>
    <?php endforeach?>
    <?php foreach($invites as $key=>$inv):?>
    <tr class="pending"><td><span class="person"><span class="avatar ghost" style="--s:34px"><?=tt_icon('mail',16)?></span><span><b><?=esc_html($inv['email'])?></b><small>Invited <?=esc_html(human_time_diff($inv['created']))?> ago. The link works for 7 days.</small></span></span></td><td><?=esc_html(TL_ROLES[$inv['role']])?></td><td></td><td><?=$inv['bookable']?'Yes':'No'?></td>
    <td class="row-acts"><form method="post"><?php tt_nonce('invite_revoke')?><input type="hidden" name="key" value="<?=esc_attr($key)?>"><button class="btn btn-ghost btn-sm"><span>Withdraw</span></button></form></td></tr>
    <?php endforeach?>
    </tbody>
</table>
</div>

<section class="card">
    <div class="card-head"><h2>What each role can do</h2><span class="muted small">Checked on the server for every action</span></div>
    <div class="table-scroll">
    <table class="matrix compact">
        <thead><tr><th scope="col">Permission</th><?php foreach(TL_ROLES as $k=>$l):?><th scope="col" class="<?=$k===$role?'me':''?>"><?=esc_html($l)?><?=$k===$role?' <small>(you)</small>':''?></th><?php endforeach?></tr></thead>
        <tbody><?php foreach(TL_PERM_LABELS as $perm=>$label):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach(TL_ROLES as $k=>$x):?><td class="<?=$k===$role?'me':''?>"><?=in_array($k,TL_PERMS[$perm],true)?'<span class="yes">'.tt_icon('check',15).'<span class="sr">Yes</span></span>':'<span class="no"><span class="sr">No</span></span>'?></td><?php endforeach?></tr><?php endforeach?></tbody>
    </table>
    </div>
</section>
