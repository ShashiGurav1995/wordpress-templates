<?php
$tz=tl_tz($ws);
$mode=tl_query('mode')==='week'?'week':'day';
$date=tl_valid_date(tl_query('date'))?tl_query('date'):tl_today($ws);
$all=tl_can('view_all_calendars');
$visible=$all?$bookables:array_values(array_filter($bookables,fn($u)=>$u->ID===$uid));
$who=(int)tl_query('who');
if(!in_array($who,array_map(fn($u)=>$u->ID,$visible),true))$who=$visible[0]->ID??0;
$can_move=tl_can('manage_appointments');
$clinic=tl_clinic_hours($ws);
$wdOf=fn($ymd)=>(int)wp_date('w',tl_day_start($ymd,$ws)+43200,$tz);
if($mode==='week'){
    $monday=tl_shift_date($date,-((($wdOf($date))+6)%7));
    $cols=[];
    for($i=0;$i<7;$i++){$d=tl_shift_date($monday,$i);$cols[]=['date'=>$d,'staff'=>$who,'label'=>wp_date('D j',tl_day_start($d,$ws)+43200,$tz),'today'=>$d===tl_today($ws)];}
    $days=array_column($cols,'date');
    $prev=tl_shift_date($date,-7);$next=tl_shift_date($date,7);
    $title=wp_date('j M',tl_day_start($monday,$ws)+43200,$tz).' to '.wp_date('j M Y',tl_day_start(tl_shift_date($monday,6),$ws)+43200,$tz);
}else{
    $cols=array_map(fn($u)=>['date'=>$date,'staff'=>$u->ID,'label'=>$u->display_name,'today'=>$date===tl_today($ws)],$visible);
    $days=[$date];
    $prev=tl_shift_date($date,-1);$next=tl_shift_date($date,1);
    $title=wp_date('l j F Y',tl_day_start($date,$ws)+43200,$tz);
}
// Hours to draw: the clinic's opening hours on these days, widened to fit any appointment outside them.
$from=24*60;$to=0;
foreach($days as $d)if($h=$clinic[$wdOf($d)]??null){$from=min($from,$h[0]);$to=max($to,$h[1]);}
if($from>=$to){$from=480;$to=1080;}
$appts=[];
$staff_ids=array_unique(array_column($cols,'staff'));
foreach(tl_appts($ws,['from'=>tl_day_start($days[0],$ws),'to'=>tl_day_start(tl_shift_date(end($days),1),$ws)]) as $a){
    $v=tl_appt_view($a);
    if(!in_array($v['staff'],$staff_ids,true))continue;
    $v['date']=tl_fmt($v['start'],$ws,'Y-m-d');
    $v['min']=(int)tl_fmt($v['start'],$ws,'G')*60+(int)tl_fmt($v['start'],$ws,'i');
    $v['len']=max(15,($v['end']-$v['start'])/60);
    $from=min($from,intdiv($v['min'],60)*60);
    $to=max($to,(int)ceil(($v['min']+$v['len'])/60)*60);
    $appts[]=$v;
}
$from=intdiv($from,60)*60;$to=(int)ceil($to/60)*60;
$rows=($to-$from)/15;
$nav=fn($d,$extra=[])=>tl_app_url('calendar',array_filter(['date'=>$d,'mode'=>$mode==='week'?'week':null,'who'=>$mode==='week'?$who:null]+$extra));
$now_min=(int)wp_date('G',time(),$tz)*60+(int)wp_date('i',time(),$tz);
$open=(int)tl_query('open');
?>
<div class="cal-toolbar">
    <div class="cal-nav">
        <a class="icon-btn" href="<?=esc_url($nav($prev))?>" aria-label="Previous <?=$mode?>"><?=tt_icon('chevron-left',19)?></a>
        <a class="btn btn-outline btn-sm" href="<?=esc_url($nav(tl_today($ws)))?>"><span>Today</span></a>
        <a class="icon-btn" href="<?=esc_url($nav($next))?>" aria-label="Next <?=$mode?>"><?=tt_icon('chevron-right',19)?></a>
        <h2><?=esc_html($title)?></h2>
    </div>
    <form class="cal-filters" method="get" action="<?=esc_url(tl_url('app'))?>">
        <input type="hidden" name="view" value="calendar">
        <label class="sr" for="cal-date">Go to date</label><input id="cal-date" type="date" name="date" value="<?=esc_attr($date)?>" data-autosubmit>
        <div class="seg">
            <label><input type="radio" name="mode" value="day" <?php checked($mode,'day')?> data-autosubmit><span>Day</span></label>
            <label><input type="radio" name="mode" value="week" <?php checked($mode,'week')?> data-autosubmit><span>Week</span></label>
        </div>
        <?php if($mode==='week'&&count($visible)>1):?><label class="sr" for="cal-who">Practitioner</label><select id="cal-who" name="who" data-autosubmit><?php foreach($visible as $u):?><option value="<?=(int)$u->ID?>" <?php selected($who,$u->ID)?>><?=esc_html($u->display_name)?></option><?php endforeach?></select><?php endif?>
        <noscript><button class="btn btn-sm btn-outline">Go</button></noscript>
    </form>
</div>
<?php if(!$cols||!$who):?>
<div class="empty-state"><span class="es-ic"><?=tt_icon('calendar',28)?></span><h2>No calendars to show</h2><p>Nobody in this workspace takes appointments yet.<?php if(tl_can('manage_team')):?> Turn on appointments for someone in Team and roles.<?php endif?></p></div>
<?php else:?>
<div class="calendar <?=$mode?>" style="--rows:<?=$rows?>;--cols:<?=count($cols)?>" data-from="<?=$from?>" data-can-move="<?=$can_move?1:0?>">
    <div class="calendar-head">
        <span></span>
        <?php foreach($cols as $c):?><span class="<?=$c['today']&&$mode==='week'?'is-today':''?>"><?php if($mode==='day'):?><?=tt_avatar($c['staff'],24)?><?php endif?><?=esc_html($c['label'])?></span><?php endforeach?>
    </div>
    <div class="calendar-body">
        <div class="rail"><?php for($m=$from;$m<$to;$m+=60):?><small style="--r:<?=($m-$from)/15?>"><?=esc_html(tl_minutes_label($m))?></small><?php endfor?></div>
        <?php foreach($cols as $ci=>$c):
            $h=tl_staff_hours($c['staff'],$ws)[$wdOf($c['date'])]??null;?>
        <div class="day-col" data-staff="<?=(int)$c['staff']?>" data-date="<?=esc_attr($c['date'])?>" data-staff-name="<?=esc_attr(get_the_author_meta('display_name',$c['staff']))?>">
            <?php if(!$h):?><i class="off" style="--a:0;--b:<?=$rows?>"><span>Not working</span></i>
            <?php else: if($h[0]>$from):?><i class="off" style="--a:0;--b:<?=($h[0]-$from)/15?>"></i><?php endif; if($h[1]<$to):?><i class="off" style="--a:<?=($h[1]-$from)/15?>;--b:<?=$rows?>"></i><?php endif; endif?>
            <?php if($c['today']&&$now_min>=$from&&$now_min<=$to):?><span class="now" style="--m:<?=($now_min-$from)/15?>"></span><?php endif?>
            <?php foreach($appts as $v): if($v['staff']!==$c['staff']||$v['date']!==$c['date'])continue;
                $movable=$can_move&&in_array($v['status'],['requested','confirmed'],true);
                $color=tl_meta($v['service'],'color','#13A08A');?>
            <a class="appt st-<?=esc_attr($v['status'])?><?=$v['len']<=15?' short':''?><?=$open===$v['id']?' is-open':''?>" href="<?=esc_url($nav($date,['open'=>$v['id']]))?>" style="--top:<?=($v['min']-$from)/15?>;--len:<?=$v['len']/15?>;--c:<?=esc_attr($color)?>" data-appt="<?=(int)$v['id']?>" data-min="<?=(int)$v['min']?>" data-len="<?=(int)$v['len']?>" <?=$movable?'data-move':''?>>
                <b><?=esc_html(get_the_title($v['patient']))?></b>
                <small><?=esc_html(tl_fmt($v['start'],$ws,'g:i').' · '.get_the_title($v['service']))?></small>
                <?php if($v['status']!=='confirmed'):?><em><?=esc_html(TL_STATUSES[$v['status']])?></em><?php endif?>
                <?php if($v['source']==='online'):?><i class="src" title="Booked online"><?=tt_icon('globe',12)?></i><?php endif?>
            </a>
            <?php endforeach?>
        </div>
        <?php endforeach?>
    </div>
</div>
<p class="muted small cal-hint"><?=$can_move?tt_icon('grip-vertical',14).'Drag a requested or confirmed appointment to move it. Click an empty time to book it.':tt_icon('info',14).'You can update the status of your own appointments.'?></p>
<?php endif?>

<?php
// The open appointment, as a side drawer.
$a=$open?tl_appt($open):null;
if($a&&tl_in_ws($a,$ws)&&($all||(int)tl_meta($a,'staff')===$uid)):
$v=tl_appt_view($a);$p=get_post($v['patient']);?>
<div class="drawer-scrim"></div>
<aside class="drawer" aria-labelledby="drawer-h">
    <div class="drawer-head"><span class="drawer-color" style="--c:<?=esc_attr(tl_meta($v['service'],'color','#13A08A'))?>"></span><h2 id="drawer-h"><?=esc_html($p?$p->post_title:'Patient')?></h2><a class="icon-btn" href="<?=esc_url($nav($date))?>" aria-label="Close"><?=tt_icon('x',20)?></a></div>
    <?=tt_status($v['status'])?>
    <dl class="appt-dl">
        <div><dt><?=tt_icon('clipboard-list',16)?>Service</dt><dd><?=esc_html(get_the_title($v['service']))?> · <?=esc_html(tl_duration_label(($v['end']-$v['start'])/60))?><?=$v['price']>0?' · '.esc_html(tl_money($v['price'])):''?></dd></div>
        <div><dt><?=tt_icon('clock',16)?>When</dt><dd><?=esc_html(tl_fmt($v['start'],$ws,'D j M, g:i').' to '.tl_fmt($v['end'],$ws,'g:i a'))?></dd></div>
        <div><dt><?=tt_icon('user-round',16)?>With</dt><dd><?=esc_html(get_the_author_meta('display_name',$v['staff']))?></dd></div>
        <?php if($p&&tl_can('manage_patients')):?><div><dt><?=tt_icon('phone',16)?>Contact</dt><dd><?=esc_html(tl_meta($p,'phone')?:'No phone')?><br><?=esc_html(tl_meta($p,'email')?:'No email')?></dd></div><?php endif?>
        <div><dt><?=tt_icon('globe',16)?>Booked</dt><dd><?=$v['source']==='online'?'Online by the patient':'By '.esc_html(get_the_author_meta('display_name',$a->post_author)?:'the team')?>, <?=esc_html(get_the_date('j M',$a))?></dd></div>
        <?php if($v['note']):?><div><dt><?=tt_icon('message-square',16)?>Note</dt><dd><?=esc_html($v['note'])?></dd></div><?php endif?>
    </dl>
    <?php tt_appt_actions($a)?>
    <div class="drawer-foot">
        <?php if($can_move&&in_array($v['status'],['requested','confirmed'],true)):?>
        <button class="btn btn-outline btn-sm" data-edit-appt='<?=esc_attr(wp_json_encode(['appt'=>$a->ID,'service'=>$v['service'],'staff'=>$v['staff'],'date'=>tl_fmt($v['start'],$ws,'Y-m-d'),'time'=>tl_fmt($v['start'],$ws,'H:i'),'patient'=>$v['patient'],'patient_label'=>$p?$p->post_title:'','note'=>$v['note']]))?>'><?=tt_icon('pencil',15)?><span>Edit</span></button>
        <?php endif?>
        <?php if($p&&tl_can('manage_patients')):?><a class="btn btn-ghost btn-sm" href="<?=esc_url(tl_app_url('patients',['pid'=>$p->ID]))?>"><?=tt_icon('user',15)?><span>Patient record</span></a><?php endif?>
    </div>
</aside>
<?php endif?>
