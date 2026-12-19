<?php defined('ABSPATH') || exit;
$members=ds_members($org);
$manage=ds_can('team.manage');
$invites=ds_pending_invites($org);
$used=ds_seats_used($org);
$cap=(int)ds_limit($org,'people');
$teams=ds_teams($org);
$y=(int)ds_query('yr',ds_now()->format('Y'));
if($y<2020 || $y>2100)$y=(int)ds_now()->format('Y');
$sel=(int)ds_query('member');
$selu=$sel && ds_org($sel)===$org && ($manage || ds_can('policy.edit') || ds_can_see_attendance($sel))?get_userdata($sel):null;
$today=ds_now()->format('Y-m-d');
$off_ids=array_map(fn($l)=>(int)$l->post_author,ds_off_between($org,$today,$today));
?>
<div class="team-top" data-reveal>
    <div class="seats card">
        <p class="muted">People on <?=esc_html(DS_PLANS[ds_plan($org)]['name'])?></p>
        <p class="seats-num"><b data-count="<?=(int)$used?>"><?=(int)$used?></b> <span>of <?=(int)$cap?></span></p>
        <div class="meter" style="--p:<?=min(100,round($used/max(1,$cap)*100))?>%"><i></i></div>
        <p class="small muted"><?=count($members)?> active<?=$invites?', '.count($invites).' invited':''?>. Pending invites count toward the limit.</p>
        <?php if($used>=$cap && ds_can('billing.manage')):?><a class="btn sm sun" href="<?=esc_url(ds_app_url('billing'))?>">Make room for more</a><?php endif?>
    </div>
    <?php if($manage):?>
    <section class="card invite" id="invite">
        <h2 class="card-h"><?=dst_icon('user-plus',19)?>Invite someone</h2>
        <form method="post" class="inline-form">
            <?php dst_nonce('invite'); dst_error('invite')?>
            <label class="grow">Work email<input type="email" name="invite_email" required value="<?=esc_attr(ds_old('invite_email'))?>" placeholder="name@yourbusiness.com" autocomplete="off"></label>
            <label>Role<select name="invite_role">
                <?php foreach(DS_ROLES as $k=>$r): if($k==='owner' && ds_role()!=='owner')continue;?>
                    <option value="<?=esc_attr($k)?>" <?=selected(ds_old('invite_role','member'),$k,false)?>><?=esc_html($r[0])?></option>
                <?php endforeach?>
            </select></label>
            <label>Team<select name="invite_team"><?php foreach($teams as $t):?><option <?=selected(ds_old('invite_team'),$t,false)?>><?=esc_html($t)?></option><?php endforeach?></select></label>
            <button class="btn primary" type="submit"><?=dst_icon('send',17)?>Send invite</button>
        </form>
        <?php if(!ds_limit($org,'managers')):?><p class="small muted"><?=dst_icon('info',14)?> On Sprout, managers act like members. Team and Grove let them approve for their own team.</p><?php endif?>
    </section>
    <?php endif?>
</div>

<?php if($selu): $sid=$selu->ID;?>
<section class="card person" data-reveal id="person">
    <div class="card-head">
        <div class="who-cell big"><?=dst_avatar($selu->display_name,$sid,48)?><span><b><?=esc_html($selu->display_name)?></b><small><?=esc_html(DS_ROLES[ds_role($sid)][0].' · '.ds_team_of($sid))?></small></span></div>
        <div class="row-btns">
            <form data-autosubmit class="yr-form"><input type="hidden" name="member" value="<?=(int)$sid?>"><label><span class="sr">Year</span><select name="yr"><?php for($i=(int)ds_now()->format('Y')+1;$i>=(int)ds_now()->format('Y')-2;$i--):?><option <?=selected($y,$i,false)?>><?=$i?></option><?php endfor?></select></label></form>
            <?php if(ds_can_see_attendance($sid)):?><a class="btn sm ghost" href="<?=esc_url(ds_app_url('attendance',0,['member'=>$sid]))?>"><?=dst_icon('clock',15)?>Timesheet</a><?php endif?>
            <a class="icon-btn" href="<?=esc_url(ds_app_url('team'))?>" title="Close"><?=dst_icon('x',18)?><span class="sr">Close</span></a>
        </div>
    </div>
    <table class="list bal-t">
        <thead><tr><th>Leave type</th><th class="num">Allowance</th><th class="num">Carried</th><th class="num">Adjusted</th><th class="num">Taken</th><th class="num">Pending</th><th class="num">Left</th><?php if(ds_can('policy.edit')):?><th>Adjust</th><?php endif?></tr></thead>
        <tbody>
        <?php foreach(ds_types($org) as $k=>$t): $b=ds_balance($org,$sid,$k,$y); $adj=ds_adjustment($sid,$y,$k);?>
            <tr>
                <th scope="row"><?=dst_type_chip($org,$k)?></th>
                <td class="num"><?=$b['limited']?esc_html(rtrim(rtrim(number_format((float)$t['days'],1),'0'),'.')):'No limit'?></td>
                <td class="num"><?=$b['carry']?esc_html('+'.$b['carry']):'–'?></td>
                <td class="num"><?=$adj?esc_html(($adj>0?'+':'').$adj):'–'?></td>
                <td class="num"><?=esc_html(ds_days_label($b['taken']))?></td>
                <td class="num"><?=$b['pending']?esc_html(ds_days_label($b['pending'])):'–'?></td>
                <td class="num"><b><?=$b['limited']?esc_html(ds_days_label($b['left'])):'–'?></b></td>
                <?php if(ds_can('policy.edit')):?>
                <td><form method="post" class="adj-form">
                    <?php dst_nonce('adjust_save')?>
                    <input type="hidden" name="member" value="<?=(int)$sid?>"><input type="hidden" name="adj_type" value="<?=esc_attr($k)?>"><input type="hidden" name="adj_year" value="<?=(int)$y?>">
                    <label><span class="sr">Adjustment in days for <?=esc_html($t['label'])?></span><input type="number" name="adj_days" step="0.5" min="-60" max="60" value="<?=esc_attr((string)$adj)?>"></label>
                    <button class="btn sm ghost" type="submit">Save</button>
                </form></td>
                <?php endif?>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    <?php dst_error('adjust_save')?>
    <p class="small muted">Adjustments add or remove days for <?=(int)$y?> only: use them for a new starter's pro-rated allowance, a long-service bonus or a correction. Balances are worked out from approved requests, so they always add up.</p>
</section>
<?php endif?>

<section class="card roster" data-reveal style="--d:.06s">
    <div class="card-head"><h2>Everyone</h2><span class="muted"><?=count($members)?> <?=count($members)===1?'person':'people'?></span></div>
    <?php dst_error('member_update'); dst_error('member_remove')?>
    <ul class="roster-list" data-stagger>
    <?php foreach($members as $i=>$m):
        $r=ds_role($m->ID);
        $editable=$manage && ($r!=='owner' || ds_role()==='owner');
        $d=ds_day_record($org,$m->ID,$today);
        $st=in_array($m->ID,$off_ids,true)?['off','On leave']:($d && ds_meta($d,'out')===''?['in','Working']:($d?['done','Finished']:['notin','Not in']));?>
        <li style="--i:<?=(int)$i?>">
            <a class="who-cell" href="<?=esc_url(ds_app_url('team',0,['member'=>$m->ID]).'#person')?>"><?=dst_avatar($m->display_name,$m->ID,38)?><span><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' <small class="you">you</small>':''?></b><small><?=$manage?esc_html($m->user_email):esc_html(ds_team_of($m->ID))?></small></span></a>
            <span class="role-chip r-<?=esc_attr($r)?>"><?=esc_html(DS_ROLES[$r][0])?></span>
            <span class="team-name"><?=esc_html(ds_team_of($m->ID))?></span>
            <span class="pstat ps-<?=$st[0]?>"><?=esc_html($st[1])?></span>
            <?php if($manage):?><span class="pin-state" title="<?=get_user_meta($m->ID,'ds_pin',true)?'Has a kiosk PIN':'No kiosk PIN yet'?>"><?=dst_icon(get_user_meta($m->ID,'ds_pin',true)?'key-round':'minus',16)?></span><?php endif?>
            <?php if($editable):?>
            <details class="row-edit">
                <summary class="btn sm ghost">Edit</summary>
                <div class="pop">
                    <form method="post" class="stack-form">
                        <?php dst_nonce('member_update')?><input type="hidden" name="member" value="<?=(int)$m->ID?>">
                        <label>Role<select name="member_role"><?php foreach(DS_ROLES as $k=>$rr): if($k==='owner' && ds_role()!=='owner')continue;?><option value="<?=esc_attr($k)?>" <?=selected($r,$k,false)?>><?=esc_html($rr[0])?></option><?php endforeach?></select></label>
                        <label>Team<select name="member_team"><?php foreach($teams as $t):?><option <?=selected(ds_team_of($m->ID),$t,false)?>><?=esc_html($t)?></option><?php endforeach?></select></label>
                        <button class="btn sm primary" type="submit">Save</button>
                    </form>
                    <?php if($m->ID!==$uid):?>
                    <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from <?=esc_attr(ds_name($org))?>? Their leave history stays for your records."><?php dst_nonce('member_remove')?><input type="hidden" name="member" value="<?=(int)$m->ID?>"><button class="btn sm ghost danger" type="submit"><?=dst_icon('user-minus',15)?>Remove</button></form>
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
    <?php dst_error('invite_revoke')?>
    <ul class="inv-list">
    <?php foreach($invites as $token=>$inv): $link=ds_url('signup',['invite'=>$token]);?>
        <li>
            <span class="avatar ghost" aria-hidden="true"><?=dst_icon('mail',16)?></span>
            <span class="grow"><b><?=esc_html($inv['email'])?></b><small><?=esc_html(DS_ROLES[$inv['role']][0]??'Member')?> · <?=esc_html($inv['team'])?> · sent <?=esc_html(ds_ago($inv['date']))?></small></span>
            <button class="btn sm ghost" type="button" data-copy="<?=esc_attr($link)?>"><?=dst_icon('link',15)?>Copy invite link</button>
            <form method="post"><?php dst_nonce('invite_revoke')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn sm ghost danger" type="submit">Revoke</button></form>
        </li>
    <?php endforeach?>
    </ul>
</section>
<?php endif?>

<section class="card perms" data-reveal>
    <div class="card-head"><h2>Who can do what</h2><span class="muted">Roles are set per person</span></div>
    <div class="table-wrap">
    <table class="perm-t">
        <thead><tr><th>Permission</th><?php foreach(DS_ROLES as $k=>$r):?><th class="<?=ds_role()===$k?'mine':''?>"><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
        <tbody>
        <?php foreach(DS_PERMISSIONS as $p=>$label):?>
            <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(DS_ROLES as $k=>$r):?><td class="<?=ds_role()===$k?'mine':''?>"><?=dst_check(in_array($p,$r[2],true)?(in_array($p,['leave.approve_team','attendance.view_team'],true) && !ds_limit($org,'managers')?'partial':true):false)?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
    <p class="small muted"><?php foreach(DS_ROLES as $r):?><b><?=esc_html($r[0])?>:</b> <?=esc_html($r[1])?> <?php endforeach?></p>
</section>
