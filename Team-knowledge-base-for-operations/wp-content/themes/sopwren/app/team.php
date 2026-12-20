<?php defined('ABSPATH') || exit;
$members=sw_members($org);
$invites=sw_pending_invites($org);
$manage=sw_can('team.manage');
$cap=sw_limit($org,'seats');
?>
<header class="app-head">
    <div><h1 class="h-app">Team</h1><p class="sub"><?=count($members)?> <?=count($members)===1?'person':'people'?><?=$invites?' and '.count($invites).' open '.(count($invites)===1?'invite':'invites'):''?><?=$cap?', '.$cap.' seats on '.esc_html(SW_PLANS[sw_plan($org)]['name']):''?>.</p></div>
</header>
<div class="split wide-first">
    <section class="card">
        <?php swt_error('team_role')?>
        <ul class="people">
            <?php foreach($members as $m): $r=sw_role($m->ID);?>
            <li>
                <?=swt_avatar($m->display_name,40)?>
                <span class="p-who"><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' (you)':''?></b><small><?=esc_html($m->user_email)?></small><?php $led=array_keys(array_filter($spaces,fn($s)=>(int)$s['lead']===$m->ID));if($led):?><small class="leads">Leads <?=esc_html(implode(', ',$led))?></small><?php endif?></span>
                <?php if($manage && $m->ID!==$uid && ($r!=='owner' || sw_role()==='owner')):?>
                <form method="post" class="p-role"><?php swt_nonce('member_role')?><input type="hidden" name="member" value="<?=$m->ID?>">
                    <label class="sr" for="role-<?=$m->ID?>">Role for <?=esc_html($m->display_name)?></label>
                    <select id="role-<?=$m->ID?>" name="role" data-autosubmit><?php foreach(SW_ROLES as $k=>[$l]): if($k==='owner' && sw_role()!=='owner')continue;?><option value="<?=$k?>" <?=selected($r,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select>
                    <noscript><button class="btn ghost small" type="submit">Save</button></noscript>
                </form>
                <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from the workspace? Their documents pass to you."><?php swt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="icon-btn" type="submit" aria-label="Remove <?=esc_attr($m->display_name)?>"><?=swt_icon('user-minus',17)?></button></form>
                <?php else:?><span class="chip role-<?=esc_attr($r)?>"><?=esc_html(SW_ROLES[$r][0])?></span><?php endif?>
            </li>
            <?php endforeach?>
            <?php foreach($invites as $token=>$i):?>
            <li class="pending">
                <span class="avatar ghost" aria-hidden="true"><?=swt_icon('mail',16)?></span>
                <span class="p-who"><b><?=esc_html($i['email'])?></b><small>Invited as <?=esc_html(SW_ROLES[$i['role']][0])?>, <?=esc_html(sw_ago($i['at']))?></small></span>
                <?php if($manage):?>
                <div class="copy-box small"><input readonly value="<?=esc_attr(sw_url('signup',['invite'=>$token]))?>" aria-label="Invite link" data-copy-src><button class="btn ghost small" type="button" data-copy><?=swt_icon('copy',14)?>Copy link</button></div>
                <form method="post"><?php swt_nonce('invite_cancel')?><input type="hidden" name="token" value="<?=esc_attr($token)?>"><button class="icon-btn" type="submit" aria-label="Cancel invite"><?=swt_icon('x',17)?></button></form>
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
                <?php swt_nonce('team_invite')?><?php swt_error('team_invite')?>
                <label>Email<input type="email" name="invite_email" required value="<?=esc_attr(sw_old('invite_email'))?>"></label>
                <label>Role<select name="role"><?php foreach(SW_ROLES as $k=>[$l]): if($k==='owner' && sw_role()!=='owner')continue;?><option value="<?=$k?>" <?=selected(sw_old('role','member'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <button class="btn primary" type="submit"><?=swt_icon('user-plus',18)?>Send invite</button>
            </form>
        </section>
        <?php endif?>
        <section class="card">
            <h2 class="h-card">What each role can do</h2>
            <div class="table-scroll">
            <table class="perm">
                <thead><tr><th scope="col"><span class="sr">Permission</span></th><?php foreach(SW_ROLES as [$l]):?><th scope="col"><?=esc_html($l)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(SW_PERMISSIONS as $k=>$label):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach(SW_ROLES as [,,$perms]):?><td><?=in_array($k,$perms,true)?swt_icon('check',16,'Yes'):'<span class="sr">No</span>'?></td><?php endforeach?></tr><?php endforeach?>
                </tbody>
            </table>
            </div>
        </section>
    </div>
</div>
