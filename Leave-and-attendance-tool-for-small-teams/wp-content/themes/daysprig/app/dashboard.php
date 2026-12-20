<?php defined('ABSPATH') || exit;
$now=ds_now();
$y=(int)$now->format('Y');
$hour=(int)$now->format('G');
$greet=$hour<12?'Good morning':($hour<17?'Good afternoon':'Good evening');
$members=ds_members($org);
$types=ds_types($org);
$off_today=ds_off_between($org,$today,$today);
$off_ids=array_map(fn($l)=>(int)$l->post_author,$off_today);
$week_end=$now->modify('+7 days')->format('Y-m-d');
$off_week=array_filter(ds_off_between($org,$now->modify('+1 day')->format('Y-m-d'),$week_end),fn($l)=>ds_meta($l,'start')>$today || !in_array((int)$l->post_author,$off_ids,true));
$is_workday=ds_is_workday($org,$today);
// Who's working today: everyone visible to me, by status.
$board=[];
foreach($members as $m){
    if(!ds_can_see_attendance($m->ID))continue;
    $d=ds_day_record($org,$m->ID,$today);
    $st='notin';
    if(in_array($m->ID,$off_ids,true))$st='off';
    elseif($d && ds_meta($d,'out')==='')$st=ds_meta($d,'late')?'late':'in';
    elseif($d)$st='done';
    elseif(!$is_workday)$st='rest';
    $board[]=[$m,$st,$d];
}
$counts=array_count_values(array_column($board,1));
$pending=[];
if(ds_is_approver())foreach(ds_posts('leave',$org,['meta_query'=>[['key'=>'_ds_state','value'=>'pending']],'order'=>'ASC']) as $l)if(ds_can_approve_for((int)$l->post_author))$pending[]=$l;
$mine_next=ds_posts('leave',$org,['author'=>$uid,'numberposts'=>4,'orderby'=>'meta_value','meta_key'=>'_ds_start','order'=>'ASC','meta_query'=>[['key'=>'_ds_end','value'=>$today,'compare'=>'>='],['key'=>'_ds_state','value'=>['approved','pending'],'compare'=>'IN']]]);
$hols=array_slice(array_values(array_filter(ds_holidays($org),fn($h)=>$h['date']>=$today)),0,3);
// This week's hours for me.
$wk=$now->modify('monday this week');
$week_min=0;
foreach(ds_posts('day',$org,['author'=>$uid,'meta_query'=>[['key'=>'_ds_date','value'=>[$wk->format('Y-m-d'),$wk->modify('+6 days')->format('Y-m-d')],'compare'=>'BETWEEN']]]) as $d)$week_min+=ds_worked($d);
// Setup checklist for owners and admins of a new workspace.
$checks=[];
if(ds_can('team.manage') && !ds_meta($org,'sample')){
    $checks=[
        ['Check your leave types and allowances',ds_meta($org,'types_seen') || count($types)!==count(DS_DEFAULT_TYPES) || $types!==DS_DEFAULT_TYPES,ds_app_url('policies')],
        ['Invite your first teammate',count($members)>1 || ds_pending_invites($org),ds_app_url('team')],
        ['Set your work week and start time',ds_oset($org,'start_time','09:00')!=='09:00' || ds_oset($org,'work_days')!==['Mon','Tue','Wed','Thu','Fri'],ds_app_url('policies',0,['tab'=>'rules'])],
        ['Clock in once to see how it works',(bool)ds_posts('day',$org,['fields'=>'ids','numberposts'=>1]),''],
        ['Make your first leave request',(bool)ds_posts('leave',$org,['fields'=>'ids','numberposts'=>1]),ds_app_url('request')],
    ];
    if(!array_filter($checks,fn($c)=>!$c[1]))$checks=[];
}
$status_labels=['in'=>'Working','late'=>'Late','done'=>'Finished','notin'=>'Not in yet','off'=>'On leave','rest'=>'Day off'];
?>
<section class="dash-hello" data-reveal>
    <div>
        <p class="muted"><?=esc_html($now->format('l, F j'))?><?=$is_workday?'':' · not a work day'?></p>
        <h2 class="h-dash"><?=esc_html($greet.', '.strtok($me->display_name,' '))?></h2>
    </div>
    <?php if(ds_can('clock')):?>
    <div class="clock-card<?=$clocked?' on':''?>">
        <div class="cc-face" aria-hidden="true"><div class="clock-face small"><i class="h"></i><i class="m"></i><i class="sec"></i></div></div>
        <div class="cc-text">
            <?php if($clocked):?>
                <p><b>Clocked in at <?=esc_html(ds_time_label(ds_meta($myday,'in')))?></b><?=ds_meta($myday,'late')?' <span class="tag late">Late</span>':''?></p>
                <p class="muted">Today <b data-clocktimer><?=esc_html(ds_hm(ds_worked($myday)))?></b> · This week <?=esc_html(ds_hm($week_min))?></p>
            <?php elseif($myday):?>
                <p><b>Clocked out at <?=esc_html(ds_time_label(ds_meta($myday,'out')))?></b></p>
                <p class="muted">Today <?=esc_html(ds_hm(ds_worked($myday)))?> · This week <?=esc_html(ds_hm($week_min))?></p>
            <?php else:?>
                <p><b>You haven't clocked in today</b></p>
                <p class="muted">Start time <?=esc_html(ds_time_label(ds_oset($org,'start_time','09:00')))?> · This week <?=esc_html(ds_hm($week_min))?></p>
            <?php endif?>
        </div>
        <form method="post"><?php dst_nonce('clock')?><button class="btn <?=$clocked?'ghost':'primary'?>" type="submit"><?=dst_icon($clocked?'log-out':'log-in',18)?><?=$clocked?'Clock out':($myday?'Clock back in':'Clock in')?></button></form>
    </div>
    <?php endif?>
</section>

<?php if($checks):?>
<section class="card setup" data-reveal>
    <div class="card-head"><h2>Get set up</h2><span class="muted"><?=count(array_filter($checks,fn($c)=>$c[1]))?> of <?=count($checks)?> done</span></div>
    <div class="setup-bar"><i style="--p:<?=round(count(array_filter($checks,fn($c)=>$c[1]))/count($checks)*100)?>%"></i></div>
    <ol class="checklist">
        <?php foreach($checks as [$label,$ok,$link]):?>
            <li class="<?=$ok?'ok':''?>"><?=dst_icon($ok?'circle-check':'circle-help',19)?><?php if($link && !$ok):?><a href="<?=esc_url($link)?>"><?=esc_html($label)?></a><?php else:?><span><?=esc_html($label)?></span><?php endif?></li>
        <?php endforeach?>
    </ol>
</section>
<?php endif?>

<div class="dash-grid">
    <section class="card balances" data-reveal>
        <div class="card-head"><h2>Your balances</h2><span class="muted"><?=esc_html($y)?></span></div>
        <div class="bal-list">
        <?php foreach($types as $k=>$t): $b=ds_balance($org,$uid,$k,$y);?>
            <div class="bal" style="--c:<?=esc_attr(ds_color($t['color']))?>;--v:<?=$b['limited'] && $b['allowance']>0?round(max(0,$b['left'])/$b['allowance']*100):100?>">
                <svg viewBox="0 0 44 44" aria-hidden="true"><circle class="track" cx="22" cy="22" r="18"/><circle class="fill" cx="22" cy="22" r="18" pathLength="100"/></svg>
                <span class="bal-ico"><?=dst_icon($t['icon']??'sun',16)?></span>
                <div><b><?=$b['limited']?esc_html(ds_days_label($b['left'])):esc_html(ds_days_label($b['taken']).' taken')?></b><small><?=esc_html($t['label'])?><?=$b['limited']?' · allowance of '.esc_html(rtrim(rtrim(number_format($b['allowance'],1),'0'),'.')):' · no limit'?><?=$b['pending']?' · '.esc_html(ds_days_label($b['pending'])).' pending':''?><?=$b['carry']?' · incl. '.esc_html(ds_days_label($b['carry'])).' carried over':''?></small></div>
            </div>
        <?php endforeach?>
        </div>
        <a class="btn ghost wide" href="<?=esc_url(ds_app_url('request'))?>"><?=dst_icon('calendar-plus',17)?>Request time off</a>
    </section>

    <section class="card today" data-reveal style="--d:.06s">
        <div class="card-head"><h2>Today</h2><a href="<?=esc_url(ds_app_url('attendance'))?>">Attendance</a></div>
        <?php if($board):?>
        <div class="today-bar" aria-hidden="true"><?php foreach(['in','late','done','notin','off','rest'] as $s):if(empty($counts[$s]))continue;?><i class="tb-<?=$s?>" style="flex:<?=(int)$counts[$s]?>"></i><?php endforeach?></div>
        <p class="today-legend"><?php foreach(['in','late','done','notin','off','rest'] as $s):if(empty($counts[$s]))continue;?><span class="tl-<?=$s?>"><i></i><?=(int)$counts[$s]?> <?=esc_html(strtolower($status_labels[$s]))?></span><?php endforeach?></p>
        <ul class="people">
            <?php foreach($board as [$m,$st,$d]):?>
            <li><?=dst_avatar($m->display_name,$m->ID,30)?><span><b><?=esc_html($m->display_name)?></b><small><?=esc_html(ds_team_of($m->ID))?></small></span>
                <span class="pstat ps-<?=$st?>"><?=esc_html($status_labels[$st])?><?=$d && in_array($st,['in','late'],true)?' · '.esc_html(ds_time_label(ds_meta($d,'in'))):''?><?=$st==='done'?' · '.esc_html(ds_hm(ds_worked($d))):''?></span></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
    </section>

    <section class="card offnow" data-reveal style="--d:.12s">
        <div class="card-head"><h2>Who's off</h2><a href="<?=esc_url(ds_app_url('calendar'))?>">Calendar</a></div>
        <h3 class="mini-h">Today</h3>
        <ul class="offlist">
            <?php foreach($off_today as $l): $u=get_userdata($l->post_author); if(!$u)continue;?>
                <li><?=dst_avatar($u->display_name,$u->ID,30)?><span><b><?=esc_html($u->display_name)?></b><small><?=ds_meta($l,'half')?esc_html(ds_meta($l,'half')==='am'?'Off this morning':'Off this afternoon'):(ds_meta($l,'end')===$today?'Back next work day':'Off until '.esc_html(ds_date_label(ds_meta($l,'end'),'D M j')))?></small></span><?=dst_type_chip($org,ds_meta($l,'type'))?></li>
            <?php endforeach; if(!$off_today):?><li class="empty">No leave booked today.</li><?php endif?>
        </ul>
        <h3 class="mini-h">Next 7 days</h3>
        <ul class="offlist">
            <?php foreach(array_slice($off_week,0,5) as $l): $u=get_userdata($l->post_author); if(!$u)continue;?>
                <li><?=dst_avatar($u->display_name,$u->ID,30)?><span><b><?=esc_html($u->display_name)?></b><small><?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?></small></span><?=dst_type_chip($org,ds_meta($l,'type'))?></li>
            <?php endforeach; if(!$off_week):?><li class="empty">No leave booked in the next seven days.</li><?php endif?>
        </ul>
    </section>

    <?php if(ds_is_approver()):?>
    <section class="card approvals" data-reveal>
        <div class="card-head"><h2>Waiting for you</h2><a href="<?=esc_url(ds_app_url('leave',0,['tab'=>'approvals']))?>">All requests</a></div>
        <ul class="appr-list">
        <?php foreach(array_slice($pending,0,4) as $l): $u=get_userdata($l->post_author); $clash=ds_coverage_clash($org,$l);?>
            <li>
                <?=dst_avatar($u->display_name,$u->ID,34)?>
                <div class="ap-main">
                    <a href="<?=esc_url(ds_app_url('leave',$l->ID))?>"><b><?=esc_html($u->display_name)?></b></a>
                    <p><?=dst_type_chip($org,ds_meta($l,'type'))?> <?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?> · <?=esc_html(ds_days_label(ds_meta($l,'days')))?></p>
                    <?php if($clash):?><p class="warn"><?=dst_icon('triangle-alert',14)?>Coverage limit reached on <?=esc_html(implode(', ',array_map(fn($d)=>ds_date_label($d,'D j'),array_slice(array_keys($clash),0,3))))?></p><?php endif?>
                </div>
                <div class="ap-act">
                    <?php if(!$clash):?>
                    <form method="post"><?php dst_nonce('leave_decide')?><input type="hidden" name="leave_id" value="<?=(int)$l->ID?>"><input type="hidden" name="decision" value="approve"><button class="btn sm primary" type="submit"><?=dst_icon('check',16)?>Approve</button></form>
                    <?php endif?>
                    <a class="btn sm ghost" href="<?=esc_url(ds_app_url('leave',$l->ID))?>"><?=$clash?'Review':'Details'?></a>
                </div>
            </li>
        <?php endforeach; if(!$pending):?><li class="empty"><?=dst_icon('sparkles',18)?>No requests waiting for approval.</li><?php endif?>
        </ul>
        <?php dst_error('leave_decide')?>
    </section>
    <?php endif?>

    <section class="card mine" data-reveal style="--d:.06s">
        <div class="card-head"><h2>Your upcoming leave</h2><a href="<?=esc_url(ds_app_url('leave'))?>">Your requests</a></div>
        <ul class="offlist">
            <?php foreach($mine_next as $l):?>
                <li><span class="date-tile"><small><?=esc_html(ds_date_label(ds_meta($l,'start'),'M'))?></small><b><?=esc_html(ds_date_label(ds_meta($l,'start'),'j'))?></b></span><span><a href="<?=esc_url(ds_app_url('leave',$l->ID))?>"><b><?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?></b></a><small><?=esc_html(ds_days_label(ds_meta($l,'days')))?></small></span><?=dst_type_chip($org,ds_meta($l,'type'))?><?=dst_state(ds_meta($l,'state'))?></li>
            <?php endforeach; if(!$mine_next):?><li class="empty">Nothing booked. <a href="<?=esc_url(ds_app_url('request'))?>">Plan some time off</a></li><?php endif?>
        </ul>
        <h3 class="mini-h">Coming holidays</h3>
        <ul class="hol-list">
            <?php foreach($hols as $h):?><li><span><?=esc_html(ds_date_label($h['date'],'D, M j'))?></span><b><?=esc_html($h['name'])?></b></li><?php endforeach; if(!$hols):?><li class="empty">No holidays on the calendar.</li><?php endif?>
        </ul>
    </section>

    <section class="card feedcard" data-reveal style="--d:.12s">
        <div class="card-head"><h2>Recent alerts</h2><a href="<?=esc_url(ds_app_url('alerts'))?>">See all</a></div>
        <ul class="feed">
            <?php foreach($recent as $a):?>
                <li class="k-<?=esc_attr(ds_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=dst_alert_icon(ds_meta($a,'kind'))?><a href="<?=esc_url(dst_alert_link($a))?>"><?=esc_html(dst_alert_text($a))?></a><time><?=esc_html(ds_ago($a->post_date))?></time></li>
            <?php endforeach; if(!$recent):?><li class="empty">Requests and decisions will appear here.</li><?php endif?>
        </ul>
    </section>
</div>
