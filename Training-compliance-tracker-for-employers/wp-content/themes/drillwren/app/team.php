<?php defined('ABSPATH') || exit;
$members=dw_members($org);
$inv=dw_pending_invites($org);
$can=dw_can('team.manage');
$owner=dw_role()==='owner';
$cap=dw_limit($org,'seats');
$used=dw_seats_used($org);
$staff_m=array_values(array_filter($members,fn($m)=>dw_is_staff($m->ID)));
$emp_m=array_values(array_filter($members,fn($m)=>!dw_is_staff($m->ID)));
$teams=[];
foreach(dw_people($org) as $p){$m=(int)dw_meta($p,'manager');if($m)$teams[$m]=($teams[$m]??0)+1;}
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Team</h1>
        <p class="muted">People who log in. Staff seats: <b><?=$used?></b><?=$cap?' of '.$cap:''?> used. Employee logins are free.</p>
    </div>
</header>
<?php dwt_error('team_role')?>

<div class="cols-2-1">
<div class="stack">
<section class="card">
    <header class="card-head"><h2 class="h-card">Staff</h2><span class="muted"><?=count($staff_m)?></span></header>
    <div class="table-wrap">
    <table class="list-table">
        <thead><tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col">Manages</th><th scope="col"><span class="sr">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach($staff_m as $m):$r=dw_role($m->ID);$self=$m->ID===$uid;$locked=!$can || $self || (!$owner && $r==='owner');?>
            <tr>
                <td><span class="person-cell"><?=dwt_avatar($m->display_name,32)?><span><b><?=esc_html($m->display_name)?><?=$self?' <small class="muted">(you)</small>':''?></b><small><?=esc_html($m->user_email)?></small></span></span></td>
                <td>
                    <?php if($locked):?><span class="chip plain sm role-<?=esc_attr($r)?>"><?=esc_html(DW_ROLES[$r][0])?></span>
                    <?php else:?>
                    <form method="post" class="role-form" data-autosubmit>
                        <?php dwt_nonce('member_role')?><input type="hidden" name="member" value="<?=$m->ID?>">
                        <label class="sr" for="role<?=$m->ID?>">Role for <?=esc_html($m->display_name)?></label>
                        <select id="role<?=$m->ID?>" name="role"><?php foreach(DW_ROLES as $k=>[$l]): if($k==='owner' && !$owner)continue;?><option value="<?=esc_attr($k)?>" <?=selected($r,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select>
                        <noscript><button class="btn sm ghost" type="submit">Save</button></noscript>
                    </form>
                    <?php endif?>
                </td>
                <td><?=($teams[$m->ID]??0)?($teams[$m->ID].' '.($teams[$m->ID]===1?'person':'people')):'<span class="muted">Nobody</span>'?></td>
                <td class="row-actions"><?php if(!$locked):?><form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?>'s login? The people they manage move to you."><?php dwt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="icon-btn danger" type="submit" title="Remove login"><?=dwt_icon('user-x',16,'Remove '.$m->display_name)?></button></form><?php endif?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
</section>

<section class="card">
    <header class="card-head"><h2 class="h-card">Employee logins</h2><span class="muted"><?=count($emp_m)?>, free</span></header>
    <?php if(!$emp_m):?><p class="empty-line"><?=dwt_icon('id-card',18)?><?=dw_limit($org,'self')?'Invite an employee from their page on the roster. They see their own training and nothing else.':'Employee logins are on the Team and Business plans.'?></p><?php else:?>
    <ul class="who-list">
    <?php foreach($emp_m as $m):$pp=dw_my_person($m->ID);?>
        <li><?php if($pp):?><a href="<?=esc_url(dw_app_url('person',$pp->ID))?>"><?php else:?><span class="person-cell"><?php endif?><?=dwt_avatar($m->display_name,30)?><span><b><?=esc_html($m->display_name)?></b><small><?=esc_html($m->user_email)?></small></span><?=$pp?'</a>':'</span>'?>
            <?php if($can):?><form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?>'s login? Their training records stay on the roster."><?php dwt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="icon-btn danger" type="submit" title="Remove login"><?=dwt_icon('user-x',16,'Remove '.$m->display_name)?></button></form><?php endif?>
        </li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>
</div>

<aside class="stack">
    <?php if($can):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('user-plus',20)?>Invite staff</h2>
        <?php if($cap && $used>=$cap):?><p class="banner warn"><?=dwt_icon('triangle-alert',18)?><span>All <?=$cap?> staff seats are used.<?php if(dw_can('billing.manage')):?> <a href="<?=esc_url(dw_app_url('billing'))?>">Upgrade</a><?php endif?></span></p><?php endif?>
        <form method="post" class="form">
            <?php dwt_nonce('team_invite')?><?php dwt_error('team_invite')?>
            <label>Email<input type="email" name="invite_email" required value="<?=esc_attr(dw_old('invite_email'))?>"></label>
            <label>Role<select name="role"><?php foreach(DW_ROLES as $k=>[$l,$d]): if($k==='employee' || ($k==='owner' && !$owner))continue;?><option value="<?=esc_attr($k)?>" <?=selected(dw_old('role','manager'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <button class="btn primary" type="submit" <?=$cap && $used>=$cap?'disabled':''?>><?=dwt_icon('send',16)?>Send invite</button>
        </form>
    </section>
    <?php endif?>
    <?php if($inv):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('mail',20)?>Open invites</h2>
        <ul class="mini-list">
        <?php foreach($inv as $tok=>$i):?>
            <li class="inv-row"><span><b><?=esc_html($i['email'])?></b><small><?=esc_html(DW_ROLES[$i['role']][0]??$i['role'])?> · sent <?=esc_html(dw_ago($i['at']))?></small></span>
            <?php if($can):?><form method="post"><?php dwt_nonce('invite_cancel')?><input type="hidden" name="token" value="<?=esc_attr($tok)?>"><button class="linkish danger" type="submit">Cancel</button></form><?php endif?></li>
        <?php endforeach?>
        </ul>
    </section>
    <?php endif?>
    <section class="card roles-card">
        <h2 class="h-card"><?=dwt_icon('shield',20)?>What each role can do</h2>
        <dl class="roles-dl"><?php foreach(DW_ROLES as $k=>[$l,$d]):?><div><dt><span class="chip plain sm role-<?=esc_attr($k)?>"><?=esc_html($l)?></span></dt><dd><?=esc_html($d)?></dd></div><?php endforeach?></dl>
    </section>
</aside>
</div>
