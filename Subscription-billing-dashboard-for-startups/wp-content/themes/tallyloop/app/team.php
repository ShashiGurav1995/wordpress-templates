<?php defined('ABSPATH') || exit;
$members=tl_members($org);
$invites=tl_pending_invites($org);
$manage=tl_can('team.manage');
$me_owner=tl_role()==='owner';
?>
<div class="team-grid">
    <section class="panel flush">
        <h2 class="pad-h">People <span class="muted"><?=tl_seats_used($org)?> of <?=tl_limit($org,'seats')?> seats used</span></h2>
        <?php foreach(['member_role','member_remove','invite_revoke'] as $a)tlt_error($a)?>
        <ul class="people">
        <?php foreach($members as $m): $r=tl_role($m->ID); $can=$manage && $m->ID!==get_current_user_id() && ($r!=='owner' || $me_owner);?>
            <li>
                <?=tlt_avatar($m->display_name,$m->ID,40)?>
                <span class="who"><b><?=esc_html($m->display_name)?><?=$m->ID===get_current_user_id()?' <small>(you)</small>':''?></b><?=esc_html($m->user_email)?></span>
                <?php if($can):?>
                <form method="post" class="inline" data-autosubmit>
                    <?php tlt_nonce('member_role')?><input type="hidden" name="member" value="<?=(int)$m->ID?>">
                    <label><span class="sr">Role for <?=esc_html($m->display_name)?></span><select name="member_role"><?php foreach(TL_ROLES as $k=>$rr): if($k==='owner' && !$me_owner)continue;?><option value="<?=esc_attr($k)?>" <?=selected($r,$k,false)?>><?=esc_html($rr[0])?></option><?php endforeach?></select></label>
                    <noscript><button class="btn ghost small" type="submit">Save</button></noscript>
                </form>
                <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from the workspace?"><?php tlt_nonce('member_remove')?><input type="hidden" name="member" value="<?=(int)$m->ID?>"><button class="icon-btn" type="submit" title="Remove"><?=tlt_icon('trash-2',17)?><span class="sr">Remove <?=esc_html($m->display_name)?></span></button></form>
                <?php else:?><span class="role-tag r-<?=esc_attr($r)?>"><?=esc_html(TL_ROLES[$r][0])?></span><?php endif?>
            </li>
        <?php endforeach?>
        <?php foreach($invites as $token=>$inv):?>
            <li class="pending">
                <span class="avatar ghost" style="--s:40px" aria-hidden="true"><?=tlt_icon('mail',18)?></span>
                <span class="who"><b><?=esc_html($inv['email'])?></b>Invited as <?=esc_html(TL_ROLES[$inv['role']][0])?>, <?=esc_html(tl_ago($inv['date']))?></span>
                <?php if($manage):?>
                <span class="copy-row invite-copy"><input type="hidden" value="<?=esc_attr(tl_url('signup',['invite'=>$token]))?>" data-copy-src><button type="button" class="btn ghost small" data-copy><?=tlt_icon('copy',15)?><span>Copy link</span></button></span>
                <form method="post"><?php tlt_nonce('invite_revoke')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn ghost small" type="submit">Revoke</button></form><?php endif?>
            </li>
        <?php endforeach?>
        </ul>
    </section>
    <aside>
        <?php if($manage):?>
        <section class="panel">
            <h2>Invite someone</h2>
            <form method="post" class="stack">
                <?php tlt_nonce('invite'); tlt_error('invite')?>
                <label class="field"><span>Email</span><input type="email" name="invite_email" required value="<?=esc_attr(tl_old('invite_email'))?>"></label>
                <label class="field"><span>Role</span><select name="invite_role"><?php foreach(TL_ROLES as $k=>$r): if($k==='owner' && !$me_owner)continue;?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('invite_role','finance'),$k,false)?>><?=esc_html($r[0])?></option><?php endforeach?></select></label>
                <button class="btn primary block" type="submit"><?=tlt_icon('send',17)?>Send invite</button>
            </form>
        </section>
        <?php endif?>
        <section class="panel">
            <h2>What each role can do</h2>
            <dl class="roles-list"><?php foreach(TL_ROLES as $k=>$r):?><div><dt><span class="role-tag r-<?=esc_attr($k)?>"><?=esc_html($r[0])?></span></dt><dd><?=esc_html($r[1])?></dd></div><?php endforeach?></dl>
        </section>
    </aside>
</div>
<section class="panel flush">
    <h2 class="pad-h">Permissions</h2>
    <div class="table-scroll"><table class="matrix app-matrix">
        <thead><tr><th scope="col">Permission</th><?php foreach(TL_ROLES as $r):?><th scope="col"><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
        <tbody><?php foreach(TL_PERMS as $perm=>$label):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach(TL_ROLES as $r):?><td><?=in_array($perm,$r[2],true)?tlt_icon('check',18,'Yes'):'<span class="dash" aria-label="No">–</span>'?></td><?php endforeach?></tr><?php endforeach?></tbody>
    </table></div>
</section>
