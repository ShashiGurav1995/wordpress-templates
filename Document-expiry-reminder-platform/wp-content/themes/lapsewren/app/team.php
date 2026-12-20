<?php defined('ABSPATH') || exit;
$members=lw_members($org);
$invites=lw_pending_invites($org);
$can=lw_can('team.manage');
$seats=lw_limit($org,'seats');
$owner_me=lw_role()==='owner';
?>
<div class="page-head">
    <div><h1 class="h-app">Team</h1><p class="sub"><?=count($members)?> <?=count($members)===1?'person':'people'?><?=$invites?', '.count($invites).' invited':''?><?=$seats?' · '.lw_seats_used($org).' of '.$seats.' seats used':''?></p></div>
</div>
<?php lwt_error('team_role')?>
<div class="team-grid">
    <section class="panel">
        <h2 class="h-panel">People</h2>
        <ul class="people">
            <?php foreach($members as $m):$r=lw_role($m->ID);
                $owned=count(lw_posts('doc',$org,['fields'=>'ids','meta_query'=>[['key'=>'_lw_owner','value'=>$m->ID],['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]));?>
            <li>
                <?=lwt_avatar($m->display_name,40)?>
                <span class="p-main"><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' <small class="you">You</small>':''?></b><small><?=esc_html($m->user_email)?> · owns <?=$owned?> <?=$owned===1?'document':'documents'?></small></span>
                <?php if($can && $m->ID!==$uid && ($owner_me || $r!=='owner')):?>
                <form method="post" class="role-form" data-autosubmit><?php lwt_nonce('member_role')?><input type="hidden" name="member" value="<?=$m->ID?>">
                    <label class="sr" for="role-<?=$m->ID?>">Role for <?=esc_html($m->display_name)?></label>
                    <select id="role-<?=$m->ID?>" name="role"><?php foreach(LW_ROLES as $k=>[$label]): if($k==='owner' && !$owner_me)continue;?><option value="<?=$k?>" <?=selected($r,$k,false)?>><?=esc_html($label)?></option><?php endforeach?></select>
                    <noscript><button class="btn ghost small" type="submit">Save</button></noscript>
                </form>
                <form method="post"><?php lwt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="btn ghost small icon-only" type="submit" aria-label="Remove <?=esc_attr($m->display_name)?>" data-confirm="Remove <?=esc_attr($m->display_name)?>? Their documents move to you."><?=lwt_icon('user-minus',16)?></button></form>
                <?php else:?><span class="role-tag r-<?=$r?>"><?=esc_html(LW_ROLES[$r][0])?></span><?php endif?>
            </li>
            <?php endforeach?>
            <?php foreach($invites as $tok=>$i):?>
            <li class="pending">
                <span class="avatar ghost" style="--s:40px"><?=lwt_icon('mail',17)?></span>
                <span class="p-main"><b><?=esc_html($i['email'])?></b><small>Invited <?=esc_html(lw_ago($i['at']))?> as <?=esc_html(LW_ROLES[$i['role']][0])?></small></span>
                <?php if($can):?><form method="post"><?php lwt_nonce('invite_cancel')?><input type="hidden" name="token" value="<?=esc_attr($tok)?>"><button class="btn ghost small" type="submit">Cancel invite</button></form><?php endif?>
            </li>
            <?php endforeach?>
        </ul>
    </section>
    <?php if($can):?>
    <section class="panel">
        <h2 class="h-panel"><?=lwt_icon('user-plus',18)?>Invite someone</h2>
        <?php lwt_error('team_invite')?>
        <form method="post" class="stack">
            <?php lwt_nonce('team_invite')?>
            <label>Email<input type="email" name="invite_email" required value="<?=esc_attr(lw_old('invite_email'))?>" placeholder="name@yourbusiness.com"></label>
            <fieldset class="role-pick"><legend>Role</legend>
                <?php foreach(LW_ROLES as $k=>[$label,$desc]): if($k==='owner' && !$owner_me)continue;?>
                <label class="pick-card"><input type="radio" name="role" value="<?=$k?>" <?=checked(lw_old('role','manager'),$k,false)?>><span><b><?=esc_html($label)?></b><small><?=esc_html($desc)?></small></span></label>
                <?php endforeach?>
            </fieldset>
            <button class="btn primary" type="submit"><?=lwt_icon('send',16)?>Send invite</button>
            <p class="small-print">They get an email with a link to join. The link only works for this address.</p>
        </form>
    </section>
    <?php endif?>
</div>
<section class="panel" data-reveal>
    <h2 class="h-panel">What each role can do</h2>
    <div class="table-wrap">
        <table class="perm-table">
            <thead><tr><th scope="col">Permission</th><?php foreach(LW_ROLES as $k=>[$label]):?><th scope="col"><?=esc_html($label)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(LW_PERMISSIONS as $p=>$label):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(LW_ROLES as $k=>$role):$has=in_array($p,$role[2],true) || (str_ends_with($p,'_own') && in_array(substr($p,0,-4),$role[2],true));?><td><?=lwt_check($has)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
    <p class="small-print">Permissions are checked on the server for every action, not only by hiding buttons.</p>
</section>
