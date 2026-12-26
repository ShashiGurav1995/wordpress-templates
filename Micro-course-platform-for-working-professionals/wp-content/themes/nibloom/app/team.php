<?php defined('ABSPATH') || exit;
$t=$team?get_post($team):null;
if(!$t):
    $default_seats=(int)nb_old('seats','5');?>
<div class="page-head"><div><h1 class="h-app">Set up a team</h1><p class="muted">Seats for colleagues, courses assigned with a due date, and a progress report you can export.</p></div></div>
<div class="cols wide-first">
<section class="panel">
    <form method="post" class="form" data-calc-team data-month="<?=NB_TEAM['month']?>" data-year="<?=NB_TEAM['year']?>">
        <?php nbt_nonce('team_create');nbt_error('team_create')?>
        <label class="field"><span>Team or company name</span><input name="team_name" required minlength="2" maxlength="80" value="<?=esc_attr(nb_old('team_name'))?>" placeholder="Larkfield Logistics"></label>
        <label class="field"><span>Seats</span><input name="seats" type="number" min="<?=NB_TEAM['min']?>" max="<?=NB_TEAM['max']?>" value="<?=$default_seats?>" required data-in="seats"><small>You take one seat. <?=NB_TEAM['min']?> to <?=NB_TEAM['max']?> seats.</small></label>
        <fieldset class="cycle-pick"><legend>Billing</legend>
            <label><input type="radio" name="cycle" value="year" checked data-in="cycle"><span><b>Yearly</b><em>$<?=NB_TEAM['year']?> a seat a month</em></span></label>
            <label><input type="radio" name="cycle" value="month" data-in="cycle"><span><b>Monthly</b><em>$<?=NB_TEAM['month']?> a seat a month</em></span></label>
        </fieldset>
        <p class="total-line">Total <b data-out="total"><?=esc_html(nb_money(nb_team_charge($default_seats,'year')))?></b> <span data-out="per">a year</span></p>
        <button class="btn bloom" type="submit"><?=nbt_icon('building-2',18)?>Create team</button>
        <p class="small muted">Test mode: no card is charged. <?=nb_plus_active($uid)?'Your own Plus ends at the end of its period, since your seat includes it.':''?></p>
    </form>
</section>
<aside class="panel tips">
    <h2 class="h-sub small">What managers get</h2>
    <ul class="ticks"><li><?=nbt_icon('check',16)?>Invite people by email, swap seats any time</li><li><?=nbt_icon('check',16)?>Assign courses to everyone or a group, with a due date and reminders</li><li><?=nbt_icon('check',16)?>A progress table and CSV export for reviews</li><li><?=nbt_icon('check',16)?>Everything in Plus for every seat</li></ul>
</aside>
</div>
<?php return;endif;

$members=nb_team_members($t->ID);
$invites=nb_team_invites($t->ID);
$assign=nb_team_assignments($t->ID);
$seats=(int)nb_meta($t,'seats');
$used=nb_team_used($t->ID);
$owner=(int)nb_meta($t,'owner');
$managers=array_map('intval',(array)nb_meta($t,'managers'));
$active=nb_team_active($t);
$tabs=$manager?['progress'=>'Progress','assign'=>'Assigned courses','members'=>'People','billing'=>'Billing']:[];
$tab=nb_query('tab');
if(!isset($tabs[$tab]))$tab='progress';
// Progress of one person on one course: null when not enrolled.
$prog=function($m,$cid){$e=nb_enrollment($m,$cid);return $e?(nb_meta($e,'finished')?100:nb_progress($e)):null;};
?>
<div class="page-head"><div><h1 class="h-app"><?=esc_html(nb_name($t->ID))?></h1><p class="muted"><?=count($members)?> people · <?=$seats?> seats · <?=$active?($manager?'renews '.esc_html(nb_date_label(nb_meta($t,'period_end'))):'every course included'):'plan ended'?></p></div>
<?php if($manager):?><a class="btn ghost" href="<?=esc_url(nb_app_url('team-export'))?>"><?=nbt_icon('download',17)?>Export CSV</a><?php endif?></div>
<?php if(!$active):?><p class="note warn"><?=nbt_icon('triangle-alert',17)?><span>This team's plan has ended. Seats no longer open paid courses<?=$owner===$uid?'. Restart it in Billing.':'. Ask your manager to restart it.'?></span></p><?php endif?>

<?php if(!$manager):
    $mine=nb_assigned_to($t->ID,$uid);?>
<section class="panel">
    <h2 class="h-sub small">Assigned to you</h2>
    <?php if(!$mine):?><p class="muted">Nothing assigned right now. Every course is open on your seat.</p><?php endif?>
    <ul class="assign-list">
    <?php foreach($mine as $a):$c=nb_get_course((int)$a['course']);if(!$c)continue;$p=$prog($uid,$c->ID);$d=nb_days_until($a['due']);?>
        <li><?=nbt_cover($c,'cover mini')?><div><b><?=esc_html(nb_name($c->ID))?></b><small class="<?=$p!==100 && $d<0?'late':''?>"><?=$p===100?'Done':'Due '.esc_html(nb_date_label($a['due'],'M j')).' · '.esc_html(nb_when($d))?></small><span class="mini-bar"><i style="--p:<?=(int)$p?>%"></i></span></div><a class="btn <?=$p===100?'ghost':'ink'?> sm" href="<?=esc_url(nb_learn_url($c))?>"><?=$p===100?'Review':($p?'Continue':'Start')?></a></li>
    <?php endforeach?>
    </ul>
</section>
<section class="panel"><h2 class="h-sub small">People</h2>
    <ul class="people"><?php foreach($members as $m):?><li><?=nbt_avatar($m->display_name,32)?><span><b><?=esc_html($m->display_name)?></b><small><?=in_array($m->ID,$managers,true)?'Manager':esc_html(nb_headline($m->ID))?></small></span></li><?php endforeach?></ul>
    <p class="small muted">To leave the team, go to <a href="<?=esc_url(nb_app_url('account').'#plan')?>">Account and plan</a>.</p>
</section>
<?php return;endif?>

<nav class="tabs" aria-label="Team"><?php foreach($tabs as $k=>$label):?><a href="<?=esc_url(nb_app_url('team',0,$k==='progress'?[]:['tab'=>$k]))?>" <?=$tab===$k?'aria-current="page"':''?>><?=$label?><?php if($k==='members' && $invites):?><em class="count"><?=count($invites)?></em><?php endif?></a><?php endforeach?></nav>

<?php if($tab==='progress'):
    $cids=array_values(array_unique(array_map(fn($a)=>(int)$a['course'],$assign)));
    $cids=array_values(array_filter($cids,fn($id)=>nb_get_course($id)));
    $total_done=0;$total_cells=0;?>
<section class="panel">
    <?php if(!$cids):?><p class="muted">Assign a course to see who has started and who has finished. <a href="<?=esc_url(nb_app_url('team',0,['tab'=>'assign']))?>">Assign one</a>.</p>
    <?php else:?>
    <div class="table-wrap"><table class="table matrix">
        <thead><tr><th>Person</th><?php foreach($cids as $cid):?><th><span class="mx-head"><?=esc_html(nb_name($cid))?></span></th><?php endforeach?><th>Minutes this week</th></tr></thead>
        <tbody><?php foreach($members as $m):?>
        <tr><td><span class="who"><?=nbt_avatar($m->display_name,28)?><b><?=esc_html($m->display_name)?></b></span></td>
            <?php foreach($cids as $cid):
                $for=array_filter($assign,fn($a)=>(int)$a['course']===$cid && ($a['users']==='all' || in_array($m->ID,array_map('intval',(array)$a['users']),true)));
                if(!$for){echo '<td class="mx-na">–</td>';continue;}
                $a=reset($for);$p=$prog($m->ID,$cid);$late=$p!==100 && nb_days_until($a['due'])<0;$total_cells++;if($p===100)$total_done++;?>
            <td><span class="mx <?=$p===100?'done':($late?'late':($p?'going':'new'))?>" title="<?=$p===null?'Not started':$p.'%'?>"><?=$p===100?nbt_icon('check',14):($p===null?'0%':$p.'%')?></span></td>
            <?php endforeach?>
            <td><?=array_sum(nb_week($m->ID))?></td></tr>
        <?php endforeach?></tbody>
    </table></div>
    <p class="legend small"><span><i class="mx done"></i>Finished</span><span><i class="mx going"></i>In progress</span><span><i class="mx late"></i>Overdue</span><span><i class="mx new"></i>Not started</span> · <?=$total_cells?round($total_done/$total_cells*100):0?>% of assigned courses finished</p>
    <?php endif?>
</section>

<?php elseif($tab==='assign'):?>
<div class="cols">
<section class="panel">
    <h2 class="h-sub small">Assign a course</h2>
    <form method="post" class="form" data-assign>
        <?php nbt_nonce('team_assign');nbt_error('team_assign')?>
        <label class="field"><span>Course</span><select name="course" required><option value="">Choose…</option><?php foreach(nb_public_courses() as $c):?><option value="<?=$c->ID?>" <?=selected((int)nb_old('course'),$c->ID,false)?>><?=esc_html(nb_name($c->ID))?> · <?=esc_html(nb_minutes_label(nb_course_minutes($c)))?></option><?php endforeach?></select></label>
        <label class="field"><span>Due</span><input type="date" name="due" required min="<?=esc_attr(nb_now()->modify('+1 day')->format('Y-m-d'))?>" value="<?=esc_attr(nb_old('due',nb_now()->modify('+14 days')->format('Y-m-d')))?>"></label>
        <fieldset><legend>For</legend>
            <label class="check"><input type="radio" name="who" value="all" checked data-who><span>Everyone on the team</span></label>
            <label class="check"><input type="radio" name="who" value="some" data-who><span>Some people</span></label>
            <div class="who-list" data-who-list hidden><?php foreach($members as $m):?><label class="check"><input type="checkbox" name="members[]" value="<?=$m->ID?>"><span><?=esc_html($m->display_name)?></span></label><?php endforeach?></div>
        </fieldset>
        <button class="btn bloom" type="submit">Assign and notify</button>
    </form>
</section>
<section class="panel">
    <h2 class="h-sub small">Assigned</h2>
    <?php if(!$assign):?><p class="muted">Nothing assigned yet.</p><?php endif?>
    <ul class="assign-list">
    <?php foreach($assign as $key=>$a):$c=nb_get_course((int)$a['course']);if(!$c)continue;
        $people=$a['users']==='all'?$members:array_filter($members,fn($m)=>in_array($m->ID,array_map('intval',(array)$a['users']),true));
        $fin=count(array_filter($people,fn($m)=>$prog($m->ID,$c->ID)===100));$d=nb_days_until($a['due']);?>
        <li><?=nbt_cover($c,'cover mini')?><div><b><?=esc_html(nb_name($c->ID))?></b><small class="<?=$d<0 && $fin<count($people)?'late':''?>"><?=$a['users']==='all'?'Everyone':count($people).' people'?> · due <?=esc_html(nb_date_label($a['due'],'M j'))?> · <?=$fin?>/<?=count($people)?> finished</small><span class="mini-bar"><i style="--p:<?=count($people)?round($fin/count($people)*100):0?>%"></i></span></div>
            <form method="post"><?php nbt_nonce('assign_remove')?><input type="hidden" name="assign" value="<?=esc_attr($key)?>"><button class="icon-btn" type="submit" aria-label="Remove assignment"><?=nbt_icon('x',16)?></button></form></li>
    <?php endforeach?>
    </ul>
</section>
</div>

<?php elseif($tab==='members'):?>
<div class="cols">
<section class="panel">
    <h2 class="h-sub small">Invite people</h2>
    <p class="muted small"><?=$seats-$used?> of <?=$seats?> seats free.</p>
    <form method="post" class="form"><?php nbt_nonce('team_invite');nbt_error('team_invite')?>
        <label class="field"><span>Email addresses <em>separate with commas or new lines</em></span><textarea name="emails" rows="4" required><?=esc_textarea(nb_old_text('emails'))?></textarea></label>
        <button class="btn bloom" type="submit" <?=$used>=$seats?'disabled':''?>><?=nbt_icon('send',17)?>Send invites</button>
    </form>
    <?php if($invites):?>
    <h3 class="h-mini">Waiting to join</h3>
    <?php nbt_error('invite_cancel')?>
    <ul class="people"><?php foreach($invites as $tok=>$inv):?><li><span class="avatar ghost" style="--s:32px" aria-hidden="true"><?=nbt_icon('mail',15)?></span><span><b><?=esc_html($inv['email'])?></b><small>Invited <?=esc_html(nb_ago($inv['at']))?></small></span>
        <form method="post"><?php nbt_nonce('invite_cancel')?><input type="hidden" name="token" value="<?=esc_attr($tok)?>"><button class="link-btn" type="submit">Cancel</button></form></li><?php endforeach?></ul>
    <?php endif?>
</section>
<section class="panel">
    <h2 class="h-sub small">People</h2>
    <?php nbt_error('member_remove');nbt_error('member_manager')?>
    <ul class="people">
    <?php foreach($members as $m):$is_m=in_array($m->ID,$managers,true);?>
        <li><?=nbt_avatar($m->display_name,32)?><span><b><?=esc_html($m->display_name)?></b><small><?=$m->ID===$owner?'Owner':($is_m?'Manager':'Learner')?> · <?=esc_html($m->user_email)?></small></span>
        <?php if($m->ID!==$owner):?><span class="row-actions">
            <form method="post"><?php nbt_nonce('member_manager')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="link-btn" type="submit"><?=$is_m?'Remove manager':'Make manager'?></button></form>
            <form method="post"><?php nbt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>"><button class="link-btn danger" type="submit" data-confirm="Remove <?=esc_attr($m->display_name)?> from the team?">Remove</button></form>
        </span><?php endif?></li>
    <?php endforeach?>
    </ul>
</section>
</div>

<?php else:
    $is_owner=$owner===$uid;$cyc=(string)nb_meta($t,'cycle')?:'year';
    $orders=array_filter(nb_find('order',['team'=>$t->ID]),fn($o)=>true);?>
<div class="cols">
<section class="panel">
    <h2 class="h-sub small">Plan</h2>
    <p><b><?=$seats?> seats</b>, <?=$cyc==='year'?'yearly':'monthly'?>: <?=esc_html(nb_money(nb_team_charge($seats,$cyc)))?> <?=$cyc==='year'?'a year':'a month'?>.
        <?=nb_meta($t,'cancel_at')?'Ends on '.esc_html(nb_date_label(nb_meta($t,'cancel_at'))).'.':($active?'Renews on '.esc_html(nb_date_label(nb_meta($t,'period_end'))).'.':'Ended.')?></p>
    <?php if(!$is_owner):?><p class="muted small">Only <?=esc_html(nb_user_name($owner))?>, the owner, can change billing.</p>
    <?php else:?>
    <form method="post" class="form" data-calc-team data-month="<?=NB_TEAM['month']?>" data-year="<?=NB_TEAM['year']?>">
        <?php nbt_nonce('team_seats');nbt_error('team_seats')?>
        <div class="grid-2">
            <label class="field"><span>Seats</span><input name="seats" type="number" min="<?=max(NB_TEAM['min'],$used)?>" max="<?=NB_TEAM['max']?>" value="<?=$seats?>" data-in="seats"></label>
            <label class="field"><span>Billing</span><select name="cycle" data-in="cycle"><option value="year" <?=selected($cyc,'year',false)?>>Yearly</option><option value="month" <?=selected($cyc,'month',false)?>>Monthly</option></select></label>
        </div>
        <p class="total-line">New total <b data-out="total"><?=esc_html(nb_money(nb_team_charge($seats,$cyc)))?></b> <span data-out="per"><?=$cyc==='year'?'a year':'a month'?></span></p>
        <button class="btn ink" type="submit"><?=$active?'Update seats':'Restart plan'?></button>
    </form>
    <?php if($active):?>
    <form method="post" class="cancel-line"><?php nbt_nonce('team_cancel');nbt_error('team_cancel')?><button class="link-btn <?=nb_meta($t,'cancel_at')?'':'danger'?>" type="submit"><?=nb_meta($t,'cancel_at')?'Keep the plan renewing':'Cancel at the end of this period'?></button></form>
    <?php endif?>
    <?php endif?>
</section>
<section class="panel">
    <h2 class="h-sub small">Invoices</h2>
    <?php if(!$orders):?><p class="muted">No invoices yet.</p><?php else:?>
    <div class="table-wrap"><table class="table"><thead><tr><th>Order</th><th>Date</th><th class="num">Amount</th></tr></thead>
        <tbody><?php foreach($orders as $o):?><tr><td><code><?=esc_html(nb_meta($o,'number'))?></code><br><small class="muted"><?=esc_html(nb_name($o->ID))?></small></td><td><?=esc_html(nb_date_label(substr($o->post_date,0,10)))?></td><td class="num"><?=esc_html(nb_money(nb_meta($o,'amount')))?></td></tr><?php endforeach?></tbody></table></div>
    <?php endif?>
    <p class="small muted">Test mode: invoices are created without charging a card.</p>
</section>
</div>
<?php endif?>
