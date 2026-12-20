<?php defined('ABSPATH') || exit;
global $wpdb;
$manage=cw_can('team.manage');
$owner=cw_role()==='owner';
$members=cw_members($org);
$invites=cw_pending_invites($org);
$max=(int)cw_limit($org,'seats');
$used=cw_seats_used($org);
$load=[];
foreach($wpdb->get_results($wpdb->prepare('SELECT assignee, COUNT(*) n FROM '.cw_table()." WHERE org=%d AND status IN ('new','triaged','progress') AND assignee>0 GROUP BY assignee",$org)) as $x)$load[(int)$x->assignee]=(int)$x->n;
$roles=array_filter(CW_ROLES,fn($k)=>$owner || $k!=='owner',ARRAY_FILTER_USE_KEY);
?>
<div class="team-grid">
<div class="team-main">
    <section class="card" data-reveal>
        <header class="card-head">
            <h2><?=cwt_icon('users',19)?>Team <span class="muted"><?=count($members)?></span></h2>
            <?php if($max):?><div class="seat-meter" title="Seats used, counting pending invites"><span><?=$used?> of <?=$max?> seats</span><i style="--p:<?=min(100,round($used/$max*100))?>%" class="<?=$used>=$max?'full':''?>"></i></div><?php endif?>
        </header>
        <?php cwt_error('member_update'); cwt_error('member_remove');?>
        <ul class="member-list">
        <?php foreach($members as $i=>$m): $r=cw_role($m->ID); $can_edit=$manage && ($owner || $r!=='owner') && $m->ID!==$uid;?>
            <li style="--i:<?=$i?>">
                <?=cwt_avatar($m->display_name,$m->ID,40)?>
                <div class="m-who"><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' <em class="you">You</em>':''?></b><span><?=esc_html($m->user_email)?></span></div>
                <span class="m-load hide-s"><?php if(!empty($load[$m->ID])):?><a href="<?=esc_url(cw_app_url('feedback',0,['assignee'=>$m->ID,'status'=>'open']))?>"><?=$load[$m->ID]?> open</a><?php elseif(cw_can('feedback.triage_own',$m->ID)):?><span class="muted">No open items</span><?php endif?></span>
                <?php if($can_edit):?>
                <form method="post" class="m-role">
                    <?php cwt_nonce('member_update')?><input type="hidden" name="member" value="<?=$m->ID?>">
                    <label><span class="sr">Role for <?=esc_html($m->display_name)?></span><select name="role" data-autosubmit><?php foreach($roles as $k=>[$l]):?><option value="<?=$k?>" <?=selected($r,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <noscript><button class="btn ghost small" type="submit">Save</button></noscript>
                </form>
                <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from the workspace? Their open feedback becomes unassigned.">
                    <?php cwt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>">
                    <button class="icon-btn" type="submit" title="Remove"><?=cwt_icon('user-minus',17)?><span class="sr">Remove <?=esc_html($m->display_name)?></span></button>
                </form>
                <?php else:?>
                <span class="role-tag r-<?=esc_attr($r)?>"><?=esc_html(CW_ROLES[$r][0])?></span><span></span>
                <?php endif?>
            </li>
        <?php endforeach?>
        </ul>
    </section>

    <?php if($invites && $manage):?>
    <section class="card" data-reveal style="--d:.06s">
        <h2><?=cwt_icon('mail',19)?>Waiting to join</h2>
        <?php cwt_error('invite_revoke')?>
        <ul class="member-list invites">
        <?php foreach($invites as $t=>$inv):?>
            <li>
                <span class="avatar ghost" style="--s:40px" aria-hidden="true"><?=cwt_icon('mail',17)?></span>
                <div class="m-who"><b><?=esc_html($inv['email'])?></b><span>Invited <?=esc_html(cw_ago($inv['at']))?> as <?=esc_html(CW_ROLES[$inv['role']][0]??'')?></span></div>
                <span class="hide-s"><input type="text" readonly class="sr-input" id="inv-<?=esc_attr($t)?>" value="<?=esc_attr(cw_url('signup',['invite'=>$t]))?>" tabindex="-1" aria-label="Invite link"><button class="btn ghost small" type="button" data-copy="#inv-<?=esc_attr($t)?>"><?=cwt_icon('copy',14)?><span>Copy invite link</span></button></span>
                <form method="post"><?php cwt_nonce('invite_revoke')?><input type="hidden" name="token" value="<?=esc_attr($t)?>"><button class="link-btn danger" type="submit">Revoke</button></form>
            </li>
        <?php endforeach?>
        </ul>
    </section>
    <?php endif?>

    <section class="card perm-card" data-reveal style="--d:.1s">
        <h2><?=cwt_icon('shield-check',19)?>What each role can do</h2>
        <div class="perm-scroll">
        <table class="perm-table">
            <thead><tr><th scope="col"><span class="sr">Permission</span></th><?php foreach(CW_ROLES as $k=>[$l]):?><th scope="col" class="<?=cw_role()===$k?'mine':''?>"><?=esc_html($l)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(CW_PERMISSIONS as $p=>$label):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(CW_ROLES as $k=>[,,$perms]):?><td class="<?=cw_role()===$k?'mine':''?>"><?=in_array($p,$perms,true)?'<span class="yes">'.cwt_icon('check',17,'Yes').'</span>':'<span class="no" aria-label="No">–</span>'?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <p class="small muted">Agents can only change feedback that's assigned to them or to nobody. Admins can do everything except change the plan.</p>
    </section>
</div>

<aside class="team-side">
    <?php if($manage):?>
    <form method="post" class="card invite-form" data-reveal style="--d:.04s">
        <?php cwt_nonce('invite')?>
        <h2><?=cwt_icon('user-plus',19)?>Invite a teammate</h2>
        <?php cwt_error('invite')?>
        <label class="field"><span>Email</span><input type="email" name="invite_email" required value="<?=esc_attr(cw_old('invite_email'))?>" placeholder="name@yourbusiness.com"></label>
        <fieldset class="role-pick">
            <legend>Role</legend>
            <?php foreach($roles as $k=>[$l,$d]):?><label><input type="radio" name="role" value="<?=$k?>" <?=checked(cw_old('role','agent'),$k,false)?>><span><b><?=esc_html($l)?></b><small><?=esc_html($d)?></small></span></label><?php endforeach?>
        </fieldset>
        <?php if($max && $used>=$max):?><p class="lock-note"><?=cwt_icon('lock',15)?>All <?=$max?> seats are in use. <a href="<?=esc_url(cw_app_url('billing'))?>">Upgrade</a> or revoke an invite.</p><?php endif?>
        <button class="btn primary wide" type="submit" <?=$max && $used>=$max?'disabled':''?>><?=cwt_icon('send',16)?>Send invite</button>
        <p class="small muted">They get an email with a link to join. You can also copy the link from the list.</p>
    </form>
    <?php else:?>
    <div class="card" data-reveal><h2>Your role</h2><p><span class="role-tag r-<?=esc_attr(cw_role())?>"><?=esc_html(CW_ROLES[cw_role()][0])?></span></p><p class="muted"><?=esc_html(CW_ROLES[cw_role()][1])?></p><p class="small muted">Owners and admins invite teammates and change roles.</p></div>
    <?php endif?>
</aside>
</div>
