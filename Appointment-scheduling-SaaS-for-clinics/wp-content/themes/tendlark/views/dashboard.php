<?php
$all=tl_can('view_all_calendars');
$scope=$all?[]:['staff'=>$uid];
$today=tl_today($ws);
$d0=tl_day_start($today,$ws);
$d1=tl_day_start(tl_shift_date($today,1),$ws);
$now=time();
$todays=tl_appts($ws,$scope+['from'=>$d0,'to'=>$d1,'not_status'=>['cancelled']]);
$checked=count(array_filter($todays,fn($a)=>in_array(tl_meta($a,'status'),['checked_in','completed'],true)));
$week=tl_appts($ws,$scope+['from'=>$now,'to'=>$now+7*DAY_IN_SECONDS,'not_status'=>['cancelled']]);
$range=function($from,$to)use($ws,$scope){
    $rows=tl_appts($ws,$scope+['from'=>$from,'to'=>$to]);
    $live=array_filter($rows,fn($a)=>tl_meta($a,'status')!=='cancelled');
    $online=count(array_filter($live,fn($a)=>tl_meta($a,'source')==='online'));
    $done=count(array_filter($rows,fn($a)=>in_array(tl_meta($a,'status'),['completed','no_show'],true)));
    $ns=count(array_filter($rows,fn($a)=>tl_meta($a,'status')==='no_show'));
    return ['n'=>count($live),'online'=>count($live)?round($online/count($live)*100):0,'noshow'=>$done?round($ns/$done*100,1):0];
};
$cur=$range($d0-30*DAY_IN_SECONDS,$d1);
$prev=$range($d0-60*DAY_IN_SECONDS,$d0-30*DAY_IN_SECONDS);
// Compare with the 30 days before, but only when there were appointments then to compare with.
$delta=function($a,$b,$unit='',$good='up')use($prev){
    if(!$prev['n'])return '';
    $d=round($a-$b,1);
    $up=$d>=0;
    $ok=$good==='up'?$up:!$up;
    return '<span class="delta '.($ok?'good':'bad').'">'.tt_icon($up?'trending-up':'trending-down',14).($up?'+':'').esc_html($d.$unit).'</span>';
};
// Bookings per day: two weeks back, one week ahead.
$chart=[];
for($i=-13;$i<=7;$i++)$chart[tl_shift_date($today,$i)]=0;
foreach(tl_appts($ws,$scope+['from'=>tl_day_start(tl_shift_date($today,-13),$ws),'to'=>tl_day_start(tl_shift_date($today,8),$ws),'not_status'=>['cancelled']]) as $a){
    $k=tl_fmt(tl_meta($a,'start'),$ws,'Y-m-d');
    if(isset($chart[$k]))$chart[$k]++;
}
$max=max(1,max($chart));
$wd=(int)wp_date('w',$d0+43200,tl_tz($ws));
$people=$all?$bookables:array_filter($bookables,fn($u)=>$u->ID===$uid);
$alerts=tl_alerts($uid,6);
// Getting-started checklist for owners and admins.
$checks=[];
if(in_array($role,['owner','admin'],true)){
    $any_hours=(bool)array_filter($bookables,fn($u)=>get_user_meta($u->ID,'tl_hours',true));
    $online=get_posts(['post_type'=>'tl_appt','post_parent'=>$ws->ID,'numberposts'=>1,'fields'=>'ids','meta_key'=>'_tl_source','meta_value'=>'online']);
    $checks=[
        ['Add your services',count($services)>0,tl_app_url('services')],
        ['Check working hours',$any_hours,tl_app_url('availability')],
        ['Invite your team',count(tl_members($ws))>1,tl_app_url('team')],
        ['Take your first online booking',(bool)$online,tl_url('book/'.$ws->post_name)],
        ['Choose a plan',$state==='active',tl_app_url('billing')],
    ];
    if(!in_array(false,array_column($checks,1),true))$checks=[];
}
?>
<?php if($checks): $done=count(array_filter(array_column($checks,1)));?>
<section class="card onboard">
    <div class="ring" style="--p:<?=round($done/count($checks)*100)?>"><b><?=$done?>/<?=count($checks)?></b></div>
    <div><h2>Get <?=esc_html($ws->post_title)?> booking online</h2>
    <ol class="checklist"><?php foreach($checks as [$l,$ok,$url]):?><li class="<?=$ok?'ok':''?>"><a href="<?=esc_url($url)?>"><?=tt_icon($ok?'circle-check':'chevron-right',17)?><?=esc_html($l)?></a></li><?php endforeach?></ol></div>
</section>
<?php endif?>

<section class="kpi-grid">
    <article class="card kpi-card"><p><?=tt_icon('calendar-check',18)?>Today<?=$all?'':', yours'?></p><b data-count="<?=count($todays)?>"><?=count($todays)?></b><small><?=$checked?> checked in or done</small></article>
    <article class="card kpi-card"><p><?=tt_icon('calendar-days',18)?>Next 7 days</p><b data-count="<?=count($week)?>"><?=count($week)?></b><small>appointments booked</small></article>
    <article class="card kpi-card"><p><?=tt_icon('globe',18)?>Booked online</p><b><span data-count="<?=$cur['online']?>"><?=$cur['online']?></span>%</b><small>last 30 days <?=$delta($cur['online'],$prev['online'],' pts')?></small></article>
    <article class="card kpi-card"><p><?=tt_icon('user-x',18)?>No-show rate</p><b><span data-count="<?=$cur['noshow']?>" data-decimals="1"><?=$cur['noshow']?></span>%</b><small>last 30 days <?=$delta($cur['noshow'],$prev['noshow'],' pts','down')?></small></article>
</section>

<div class="dash-grid">
    <section class="card chart-card">
        <div class="card-head"><h2>Appointments per day</h2><span class="legend"><i class="past"></i>Past <i class="future"></i>Booked ahead</span></div>
        <div class="chart" role="img" aria-label="Appointments per day for the last two weeks and the week ahead">
            <?php $i=0; foreach($chart as $d=>$n): $ts=tl_day_start($d,$ws)+43200;?>
            <div class="col<?=$d===$today?' today':($d>$today?' future':'')?>" style="--h:<?=round($n/$max*100)?>%;--i:<?=$i++?>"><span class="val"><?=$n?></span><i></i><small><?=esc_html(wp_date($d===$today?'\T\o\d\a\y':'D j',$ts,tl_tz($ws)))?></small></div>
            <?php endforeach?>
        </div>
    </section>
    <section class="card util-card">
        <div class="card-head"><h2>How full is today</h2></div>
        <?php foreach($people as $u):
            $h=tl_staff_hours($u->ID,$ws)[$wd]??null;
            $avail=$h?$h[1]-$h[0]:0;
            $booked=array_sum(array_map(fn($a)=>((int)tl_meta($a,'end')-(int)tl_meta($a,'start'))/60,array_filter($todays,fn($a)=>(int)tl_meta($a,'staff')===$u->ID)));
            $pct=$avail?min(100,round($booked/$avail*100)):0;?>
        <div class="util"><?=tt_avatar($u->ID,30)?><span><b><?=esc_html($u->display_name)?></b><small><?=$h?esc_html(tl_minutes_label($h[0]).' to '.tl_minutes_label($h[1])):'Not working today'?></small></span><span class="ubar"><i style="--w:<?=$pct?>%;--c:<?=esc_attr(tl_umeta($u->ID,'color','#13A08A'))?>"></i></span><em><?=$avail?$pct.'%':'Off'?></em></div>
        <?php endforeach?>
        <?php if(!$people):?><p class="muted">Nobody takes appointments yet. <a href="<?=esc_url(tl_app_url('team'))?>">Add a practitioner</a>.</p><?php endif?>
    </section>
</div>

<div class="dash-grid">
    <section class="card">
        <div class="card-head"><h2><?=$all?'Today\'s list':'Your day'?></h2><a class="text-link" href="<?=esc_url(tl_app_url('calendar'))?>">Open calendar<?=tt_icon('arrow-right',15)?></a></div>
        <?php if(!$todays):?><div class="empty-mini"><?=tt_icon('coffee',22)?><p>No appointments today.</p></div><?php endif?>
        <ul class="day-list">
        <?php foreach($todays as $a): $v=tl_appt_view($a); $past=$v['end']<$now;?>
            <li class="<?=$past?'past':''?><?=$v['start']<=$now&&$v['end']>$now?' now':''?>">
                <a class="dl-main" href="<?=esc_url(tl_app_url('calendar',['date'=>$today,'open'=>$a->ID]))?>">
                    <b class="dl-time"><?=esc_html(tl_fmt($v['start'],$ws,'g:i'))?><small><?=esc_html(tl_fmt($v['start'],$ws,'a'))?></small></b>
                    <i class="dl-bar" style="--c:<?=esc_attr(tl_meta($v['service'],'color','#13A08A'))?>"></i>
                    <span><b><?=esc_html(get_the_title($v['patient']))?></b><small><?=esc_html(get_the_title($v['service']))?><?=$all?' · '.esc_html(get_the_author_meta('display_name',$v['staff'])):''?><?=$v['source']==='online'?' · online':''?></small></span>
                </a>
                <?=tt_status($v['status'])?>
                <?php tt_appt_actions($a,true)?>
            </li>
        <?php endforeach?>
        </ul>
    </section>
    <div class="dash-side">
        <section class="card">
            <div class="card-head"><h2>Latest alerts</h2><a class="text-link" href="<?=esc_url(tl_app_url('alerts'))?>">All<?=tt_icon('arrow-right',15)?></a></div>
            <?php if(!$alerts):?><p class="muted small">Nothing yet.</p><?php endif?>
            <ul class="alert-list"><?php foreach($alerts as $i=>$a):?><li class="<?=$a->seen?'':'unread'?>" style="--i:<?=$i?>"><span class="al-ic al-<?=esc_attr($a->kind)?>"><?=tt_icon(['booked'=>'calendar-plus','cancelled'=>'calendar-x','moved'=>'repeat','no_show'=>'user-x','team'=>'user-plus','billing'=>'credit-card','limit'=>'gauge','welcome'=>'sparkles'][$a->kind]??'bell',15)?></span><a href="<?=esc_url($a->url?:'#')?>"><?=esc_html($a->msg)?><small><?=esc_html(human_time_diff($a->created).' ago')?></small></a></li><?php endforeach?></ul>
        </section>
        <?php if(tl_can('view_billing')):?>
        <section class="card plan-card">
            <div class="card-head"><h2><?=esc_html($plan['label'])?> plan</h2><a class="text-link" href="<?=esc_url(tl_app_url('billing'))?>">Billing<?=tt_icon('arrow-right',15)?></a></div>
            <?php tt_meter(tl_seats_used($ws),$plan['seats'],'Practitioner seats')?>
            <?php tt_meter(tl_bookings_this_month($ws),$plan['bookings'],$plan['bookings']?'Appointments this month':'Appointments this month (unlimited)')?>
        </section>
        <?php endif?>
    </div>
</div>
