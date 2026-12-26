<?php defined('ABSPATH') || exit;
$members=rf_members($org);
$invites=rf_pending_invites($org);
$manage=rf_can('team.manage');
$cap=rf_limit($org,'seats');
?>
<header class="app-head">
    <div><h1 class="h-app">Team</h1><p class="sub"><?=count($members)?> <?=count($members)===1?'person':'people'?><?=$invites?' and '.count($invites).' open '.(count($invites)===1?'invite':'invites'):''?><?=$cap?', '.$cap.' seats on '.esc_html(RF_PLANS[rf_plan($org)]['name']):''?>.</p></div>
</header>
<div class="split wide-first">
    <section class="card">
        <?php rft_error('team_role')?>
        <ul class="people">
            <?php foreach($members as $m): $r=rf_role($m->ID);?>
            <li>
                <?=rft_avatar($m->display_name,40)?>
                <span class="p-who"><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' (you)':''?></b><small><?=esc_html($m->user_email)?></small><?php if(rf_away($m->ID)):?><small class="leads away">Away</small><?php endif?></span>
                <?php if($manage && $m->ID!==$uid && ($r!=='owner' || rf_role()==='owner')):?>
                <form method="post" class="p-role"><?php rft_nonce('member_role')?><input type="hidden" name="member" value="<?=$m->ID?>">
                    <label class="sr" for="role-<?=$m->ID?>">Role for <?=esc_html($m->display_name)?></label>
                    <select id="role-<?=$m->ID?>" name="role" data-autosubmit><?php foreach(RF_ROLES as $k=>[$l]): if($k==='owner' && rf_role()!=='owner')continue;?><option value="<?=$k?>" <?=selected($r,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select>
                    <noscript><button class="btn ghost small" type="submit">Save</button></noscript>
                </form>
                <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from the workspace? Their conversations go back to unassigned."><?php rft_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="icon-btn" type="submit" aria-label="Remove <?=esc_attr($m->display_name)?>"><?=rft_icon('user-minus',17)?></button></form>
                <?php else:?><span class="chip role-<?=esc_attr($r)?>"><?=esc_html(RF_ROLES[$r][0])?></span><?php endif?>
            </li>
            <?php endforeach?>
            <?php foreach($invites as $token=>$i):?>
            <li class="pending">
                <span class="avatar ghost" aria-hidden="true"><?=rft_icon('mail',16)?></span>
                <span class="p-who"><b><?=esc_html($i['email'])?></b><small>Invited as <?=esc_html(RF_ROLES[$i['role']][0])?>, <?=esc_html(rf_ago($i['at']))?></small></span>
                <?php if($manage):?>
                <div class="copy-box small"><input readonly value="<?=esc_attr(rf_url('signup',['invite'=>$token]))?>" aria-label="Invite link" data-copy-src><button class="btn ghost small" type="button" data-copy><?=rft_icon('copy',14)?>Copy link</button></div>
                <form method="post"><?php rft_nonce('invite_cancel')?><input type="hidden" name="token" value="<?=esc_attr($token)?>"><button class="icon-btn" type="submit" aria-label="Cancel invite"><?=rft_icon('x',17)?></button></form>
                <?php endif?>
            </li>
            <?php endforeach?>
        </ul>
    </section>
    <div>
        <?php if($manage):?>
        <section class="card">
            <h2 class="h-card">Invite a teammate</h2>
            <form method="post" class="form">
                <?php rft_nonce('team_invite')?><?php rft_error('team_invite')?>
                <label>Email<input type="email" name="invite_email" required value="<?=esc_attr(rf_old('invite_email'))?>"></label>
                <label>Role<select name="role"><?php foreach(RF_ROLES as $k=>[$l]): if($k==='owner' && rf_role()!=='owner')continue;?><option value="<?=$k?>" <?=selected(rf_old('role','agent'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <button class="btn primary" type="submit"><?=rft_icon('user-plus',18)?>Send invite</button>
            </form>
        </section>
        <?php endif?>
        <section class="card">
            <h2 class="h-card">What each role can do</h2>
            <div class="table-scroll">
            <table class="perm">
                <thead><tr><th scope="col"><span class="sr">Permission</span></th><?php foreach(RF_ROLES as [$l]):?><th scope="col"><?=esc_html($l)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(RF_PERMISSIONS as $k=>$label):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach(RF_ROLES as [,,$perms]):?><td><?=in_array($k,$perms,true)?rft_icon('check',16,'Yes'):'<span class="sr">No</span>'?></td><?php endforeach?></tr><?php endforeach?>
                </tbody>
            </table>
            </div>
        </section>
    </div>
</div>
