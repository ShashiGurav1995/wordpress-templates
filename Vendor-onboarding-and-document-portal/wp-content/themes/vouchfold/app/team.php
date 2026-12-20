<?php defined('ABSPATH') || exit;
$members=vf_members($org);
$manage=vf_can('team.manage');
$invites=vf_pending_invites($org);
$used=vf_seats_used($org);
$cap=(int)vf_limit($org,'seats');
$counts=[];
foreach(vf_posts('vendor',$org,['meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]) as $v)$counts[(int)$v->post_author]=($counts[(int)$v->post_author]??0)+1;
?>
<div class="team-top" data-reveal>
    <div class="seats card">
        <p class="muted">Teammates on <?=esc_html(VF_PLANS[vf_plan($org)]['name'])?></p>
        <p class="seats-num"><b data-count="<?=(int)$used?>"><?=(int)$used?></b> <span>of <?=(int)$cap?></span></p>
        <div class="meter" style="--p:<?=min(100,round($used/max(1,$cap)*100))?>%"><i></i></div>
        <p class="small muted"><?=count($members)?> active<?=$invites?', '.count($invites).' invited':''?>. Pending invites count toward the limit. Vendors never take a seat.</p>
        <?php if($used>=$cap && vf_can('team.manage')):?><a class="btn sm wax" href="<?=esc_url(vf_app_url('billing'))?>">Make room for more</a><?php endif?>
    </div>
    <?php if($manage):?>
    <section class="card invite" id="invite">
        <h2 class="card-h"><?=vft_icon('user-plus',19)?>Invite a teammate</h2>
        <form method="post" class="inline-form">
            <?php vft_nonce('invite'); vft_error('invite')?>
            <label class="grow">Work email<input type="email" name="invite_email" required value="<?=esc_attr(vf_old('invite_email'))?>" placeholder="name@yourbusiness.com" autocomplete="off"></label>
            <label>Role<select name="invite_role" data-role-pick>
                <?php foreach(VF_ROLES as $k=>$r): if($k==='owner' && vf_role()!=='owner')continue;?>
                    <option value="<?=esc_attr($k)?>" <?=selected(vf_old('invite_role','reviewer'),$k,false)?> data-role-desc="<?=esc_attr($r[1])?>"><?=esc_html($r[0])?></option>
                <?php endforeach?>
            </select></label>
            <button class="btn primary" type="submit"><?=vft_icon('send',17)?>Send invite</button>
        </form>
        <p class="small muted" data-role-desc-out><?=esc_html(VF_ROLES['reviewer'][1])?></p>
    </section>
    <?php endif?>
</div>

<section class="card roster" data-reveal style="--d:.06s">
    <div class="card-head"><h2>Everyone</h2><span class="muted"><?=count($members)?> <?=count($members)===1?'person':'people'?></span></div>
    <?php vft_error('member_update'); vft_error('member_remove')?>
    <ul class="roster-list" data-stagger>
    <?php foreach($members as $i=>$m):
        $r=vf_role($m->ID);
        $editable=$manage && ($r!=='owner' || vf_role()==='owner');?>
        <li style="--i:<?=(int)$i?>">
            <span class="who-cell"><?=vft_avatar($m->display_name,$m->ID,38)?><span><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' <small class="you">you</small>':''?></b><small><?=esc_html($m->user_email)?></small></span></span>
            <span class="role-chip r-<?=esc_attr($r)?>"><?=esc_html(VF_ROLES[$r][0])?></span>
            <span class="muted small"><?=(int)($counts[$m->ID]??0)?> vendors invited</span>
            <?php if($editable):?>
            <details class="row-edit">
                <summary class="btn sm ghost">Edit</summary>
                <div class="pop">
                    <form method="post" class="stack-form">
                        <?php vft_nonce('member_update')?><input type="hidden" name="member" value="<?=(int)$m->ID?>">
                        <label>Role<select name="member_role"><?php foreach(VF_ROLES as $k=>$rr): if($k==='owner' && vf_role()!=='owner')continue;?><option value="<?=esc_attr($k)?>" <?=selected($r,$k,false)?>><?=esc_html($rr[0])?></option><?php endforeach?></select></label>
                        <button class="btn sm primary" type="submit">Save</button>
                    </form>
                    <?php if($m->ID!==$uid):?>
                    <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from <?=esc_attr(vf_name($org))?>? The vendors they invited move to you."><?php vft_nonce('member_remove')?><input type="hidden" name="member" value="<?=(int)$m->ID?>"><button class="btn sm ghost danger" type="submit"><?=vft_icon('user-minus',15)?>Remove</button></form>
                    <?php endif?>
                </div>
            </details>
            <?php endif?>
        </li>
    <?php endforeach?>
    </ul>
</section>

<?php if($manage && $invites):?>
<section class="card invites" data-reveal>
    <div class="card-head"><h2>Waiting to join</h2><span class="muted"><?=count($invites)?></span></div>
    <?php vft_error('invite_revoke')?>
    <ul class="inv-list">
    <?php foreach($invites as $token=>$inv): $link=vf_url('signup',['invite'=>$token]);?>
        <li>
            <span class="avatar ghost" aria-hidden="true"><?=vft_icon('mail',16)?></span>
            <span class="grow"><b><?=esc_html($inv['email'])?></b><small><?=esc_html(VF_ROLES[$inv['role']][0]??'Requester')?> · sent <?=esc_html(vf_ago($inv['date']))?></small></span>
            <button class="btn sm ghost" type="button" data-copy="<?=esc_attr($link)?>"><?=vft_icon('link',15)?>Copy invite link</button>
            <form method="post"><?php vft_nonce('invite_revoke')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn sm ghost danger" type="submit">Revoke</button></form>
        </li>
    <?php endforeach?>
    </ul>
</section>
<?php endif?>

<section class="card perms" data-reveal>
    <div class="card-head"><h2>Who can do what</h2><span class="muted">Roles are set per person</span></div>
    <div class="table-wrap">
    <table class="perm-t">
        <thead><tr><th>Permission</th><?php foreach(VF_ROLES as $k=>$r):?><th class="<?=vf_role()===$k?'mine':''?>"><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
        <tbody>
        <?php foreach(VF_PERMISSIONS as $perm=>$label):?>
            <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(VF_ROLES as $k=>$r):?><td class="<?=vf_role()===$k?'mine':''?>"><?=vft_check(in_array($perm,$r[2],true))?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
    <p class="small muted"><?=vft_icon('users',14)?><b>Two-person rule:</b> whoever invited a vendor can't also give the final approval, as long as someone else in the workspace can approve.</p>
</section>
