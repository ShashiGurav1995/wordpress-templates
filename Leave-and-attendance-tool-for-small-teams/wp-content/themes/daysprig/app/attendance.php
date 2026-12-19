<?php defined('ABSPATH') || exit;
$wkd=ds_date(ds_query('wk'))??ds_now()->setTime(0,0);
$mon=$wkd->modify('-'.((int)$wkd->format('N')-1).' days');
$days=[];for($i=0;$i<7;$i++)$days[]=$mon->modify("+$i days");
$from=$days[0]->format('Y-m-d');$to=$days[6]->format('Y-m-d');
$visible=array_values(array_filter(ds_members($org),fn($m)=>ds_can_see_attendance($m->ID)));
$member=(int)ds_query('member',(string)$uid);
if(!ds_can_see_attendance($member) || ds_org($member)!==$org)$member=$uid;
$mu=get_userdata($member);
$can_edit=ds_can('attendance.edit');
$hmap=ds_holiday_map($org);
// Records for everyone visible this week, keyed by person and date.
$recs=[];
foreach(ds_posts('day',$org,['meta_query'=>[['key'=>'_ds_date','value'=>[$from,$to],'compare'=>'BETWEEN']]]) as $d)$recs[(int)$d->post_author][ds_meta($d,'date')]=$d;
$offs=[];
foreach(ds_off_between($org,$from,$to) as $l)for($d=ds_date(max($from,ds_meta($l,'start')));$d && $d<=ds_date(min($to,ds_meta($l,'end')));$d=$d->modify('+1 day'))$offs[(int)$l->post_author][$d->format('Y-m-d')]=$l;
$today=ds_now()->format('Y-m-d');
$edit=$can_edit && ds_query('edit')?ds_get('day',(int)ds_query('edit')):null;
$add=$can_edit && ds_date(ds_query('add'))?ds_query('add'):'';
$nav=fn($w,$m=null)=>ds_app_url('attendance',0,['wk'=>$w,'member'=>$m??($member!==$uid?$member:'')]);
?>
<div class="cal-bar" data-reveal>
    <div class="cal-nav">
        <a class="icon-btn" href="<?=esc_url($nav($mon->modify('-7 days')->format('Y-m-d')))?>" title="Previous week"><?=dst_icon('chevron-left',20)?><span class="sr">Previous week</span></a>
        <h2>Week of <?=esc_html($mon->format('M j'))?></h2>
        <a class="icon-btn" href="<?=esc_url($nav($mon->modify('+7 days')->format('Y-m-d')))?>" title="Next week"><?=dst_icon('chevron-right',20)?><span class="sr">Next week</span></a>
        <a class="btn sm ghost" href="<?=esc_url($nav(''))?>">This week</a>
    </div>
    <?php if(count($visible)>1):?>
    <form class="cal-filters" data-autosubmit><input type="hidden" name="wk" value="<?=esc_attr($from)?>"><label><span class="sr">Person</span><select name="member"><?php foreach($visible as $m):?><option value="<?=(int)$m->ID?>" <?=selected($member,$m->ID,false)?>><?=esc_html($m->display_name.($m->ID===$uid?' (you)':''))?></option><?php endforeach?></select></label><noscript><button class="btn sm ghost">Show</button></noscript></form>
    <?php endif?>
</div>

<?php if(count($visible)>1):?>
<section class="card week-grid-card" data-reveal>
    <h2 class="card-h"><?=ds_can('attendance.view_all')?'Everyone':'Your team'?> this week</h2>
    <div class="table-wrap">
    <table class="week-grid">
        <thead><tr><th>Person</th><?php foreach($days as $d):?><th class="<?=$d->format('Y-m-d')===$today?'is-today':''?>"><?=esc_html($d->format('D'))?><small><?=esc_html($d->format('j'))?></small></th><?php endforeach?><th class="num">Total</th></tr></thead>
        <tbody>
        <?php foreach($visible as $m): $tot=0;?>
            <tr class="<?=$m->ID===$member?'sel':''?>">
                <th scope="row"><a class="who-cell" href="<?=esc_url($nav($from,$m->ID))?>"><?=dst_avatar($m->display_name,$m->ID,26)?><span><b><?=esc_html($m->display_name)?></b><small><?=esc_html(ds_team_of($m->ID))?></small></span></a></th>
                <?php foreach($days as $d): $k=$d->format('Y-m-d'); $r=$recs[$m->ID][$k]??null; $off=$offs[$m->ID][$k]??null; $w=$r?ds_worked($r):0; $tot+=$w;
                    $t=$off?ds_type($org,ds_meta($off,'type')):null;?>
                    <td class="wg <?=$r?($r && ds_meta($r,'out')===''?'live':'has'):''?> <?=$r && ds_meta($r,'late')?'late':''?> <?=!ds_is_workday($org,$k,$hmap)?'rest':''?>">
                        <?php if($r):?><span title="<?=esc_attr(ds_time_label(ds_meta($r,'in')).' to '.(ds_meta($r,'out')!==''?ds_time_label(ds_meta($r,'out')):'now'))?>"><?=esc_html(ds_hm($w))?></span>
                        <?php elseif($off):?><span class="wg-off" style="--c:<?=esc_attr(ds_color($t['color']??'slate'))?>"><?=esc_html($t['label']??'Off')?></span>
                        <?php elseif(isset($hmap[$k])):?><span class="wg-hol" title="<?=esc_attr($hmap[$k])?>">Holiday</span>
                        <?php elseif(ds_is_workday($org,$k,$hmap) && $k<$today):?><span class="wg-miss">–</span><?php endif?>
                    </td>
                <?php endforeach?>
                <td class="num"><b><?=esc_html(ds_hm($tot))?></b></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
</section>
<?php endif?>

<div class="att-grid">
<section class="card sheet" data-reveal style="--d:.06s">
    <div class="card-head"><h2><?=$member===$uid?'Your timesheet':esc_html($mu->display_name.'\'s timesheet')?></h2><span class="muted"><?=esc_html($mon->format('M j').' to '.$days[6]->format('M j'))?></span></div>
    <table class="list sheet-t">
        <thead><tr><th>Day</th><th>In</th><th>Out</th><th class="num">Break</th><th class="num">Hours</th><th><span class="sr">Notes and actions</span></th></tr></thead>
        <tbody>
        <?php $total=0; foreach($days as $d): $k=$d->format('Y-m-d'); $r=$recs[$member][$k]??null; $off=$offs[$member][$k]??null; $w=$r?ds_worked($r):0; $total+=$w;?>
            <tr class="<?=$k===$today?'is-today':''?><?=!ds_is_workday($org,$k,$hmap)?' rest':''?>">
                <th scope="row"><?=esc_html($d->format('D M j'))?></th>
                <?php if($r):?>
                    <td><?=esc_html(ds_time_label(ds_meta($r,'in')))?><?=ds_meta($r,'late')?' <span class="tag late">Late</span>':''?></td>
                    <td><?=ds_meta($r,'out')!==''?esc_html(ds_time_label(ds_meta($r,'out'))):'<span class="tag live">Working</span>'?><?=ds_meta($r,'auto_out')?' <span class="tag warn" title="Closed automatically because nobody clocked out">Auto</span>':''?></td>
                    <td class="num"><?=(int)ds_meta($r,'break')?> min</td>
                    <td class="num"><b><?=esc_html(ds_hm($w))?></b></td>
                    <td class="row-act">
                        <?php if(ds_meta($r,'source')==='kiosk'):?><span class="tag" title="Clocked in at the kiosk"><?=dst_icon('tablet-smartphone',13)?></span><?php endif?>
                        <?php if(ds_meta($r,'edited_by')):?><span class="tag" title="Edited by <?=esc_attr(get_userdata((int)ds_meta($r,'edited_by'))->display_name??'an admin')?>"><?=dst_icon('pencil',13)?></span><?php endif?>
                        <?php if(ds_meta($r,'note')):?><span class="tag" title="<?=esc_attr(ds_meta($r,'note'))?>"><?=dst_icon('message-square',13)?></span><?php endif?>
                        <?php if($can_edit):?><a class="btn sm ghost" href="<?=esc_url(ds_app_url('attendance',0,['wk'=>$from,'member'=>$member,'edit'=>$r->ID]).'#fix')?>">Fix</a><?php endif?>
                    </td>
                <?php else:?>
                    <td colspan="4" class="muted"><?php
                        if($off){ $t=ds_type($org,ds_meta($off,'type')); echo dst_type_chip($org,ds_meta($off,'type')).(ds_meta($off,'half')?' half day':''); }
                        elseif(isset($hmap[$k]))echo esc_html($hmap[$k]);
                        elseif(!ds_is_workday($org,$k,$hmap))echo 'Day off';
                        elseif($k>$today)echo '';
                        else echo 'No clock-in';?></td>
                    <td class="row-act"><?php if($can_edit && $k<=$today):?><a class="btn sm ghost" href="<?=esc_url(ds_app_url('attendance',0,['wk'=>$from,'member'=>$member,'add'=>$k]).'#fix')?>">Add</a><?php endif?></td>
                <?php endif?>
            </tr>
        <?php endforeach?>
        </tbody>
        <tfoot><tr><th colspan="4">Week total</th><td class="num"><b><?=esc_html(ds_hm($total))?></b></td><td></td></tr></tfoot>
    </table>
</section>

<aside class="att-side">
<?php if($edit || $add):
    $r=$edit; $date=$r?ds_meta($r,'date'):$add;?>
    <section class="card fix" id="fix" data-reveal>
        <h2 class="card-h"><?=$r?'Fix':'Add'?> <?=esc_html($mu->display_name)?>, <?=esc_html(ds_date_label($date,'D M j'))?></h2>
        <form method="post" class="stack-form">
            <?php dst_nonce('day_save'); dst_error('day_save')?>
            <?php if($r):?><input type="hidden" name="day_id" value="<?=(int)$r->ID?>"><?php else:?><input type="hidden" name="member" value="<?=(int)$member?>"><input type="hidden" name="work_date" value="<?=esc_attr($date)?>"><?php endif?>
            <div class="two">
                <label>Clock in<input type="time" name="time_in" value="<?=esc_attr(ds_old('time_in',$r?ds_meta($r,'in'):ds_oset($org,'start_time','09:00')))?>" required></label>
                <label>Clock out<input type="time" name="time_out" value="<?=esc_attr(ds_old('time_out',$r?ds_meta($r,'out'):ds_oset($org,'end_time','17:00')))?>"></label>
            </div>
            <label>Break (minutes)<input type="number" name="break_min" min="0" max="600" value="<?=esc_attr(ds_old('break_min',$r?(string)(int)ds_meta($r,'break'):'30'))?>"></label>
            <label>Note <span class="opt">Shown to them</span><input name="day_note" maxlength="300" value="<?=esc_attr(ds_old('day_note',$r?ds_meta($r,'note'):''))?>" placeholder="e.g. Forgot to clock out, confirmed with Kenji"></label>
            <div class="row-btns">
                <a class="btn ghost" href="<?=esc_url($nav($from))?>">Cancel</a>
                <button class="btn primary" type="submit">Save</button>
            </div>
        </form>
        <?php if($r):?><form method="post" data-confirm="Delete this timesheet entry?"><?php dst_nonce('day_delete'); dst_error('day_delete')?><input type="hidden" name="day_id" value="<?=(int)$r->ID?>"><button class="btn sm ghost danger" type="submit"><?=dst_icon('trash-2',15)?>Delete entry</button></form>
            <ol class="timeline"><?php foreach(array_reverse(get_post_meta($r->ID,'_ds_event')) as $e):?><li><time><?=esc_html(ds_ago($e['t']))?></time><?=esc_html($e['text'])?></li><?php endforeach?></ol><?php endif?>
    </section>
<?php endif?>
    <section class="card rules" data-reveal style="--d:.1s">
        <h2 class="card-h">How hours are counted</h2>
        <ul class="ticks small">
            <li><?=dst_icon('clock',16)?>Start time <?=esc_html(ds_time_label(ds_oset($org,'start_time','09:00')))?>, with <?=(int)ds_oset($org,'grace',10)?> minutes' grace before it counts as late.</li>
            <li><?=dst_icon('coffee',16)?>Clock out and back in, and the gap counts as a break.</li>
            <li><?=dst_icon('triangle-alert',16)?>Shifts left open close at <?=esc_html(ds_time_label(ds_oset($org,'end_time','17:00')))?> and are marked <b>Auto</b>.</li>
        </ul>
    </section>
<?php if(ds_can('reports.export')):?>
    <section class="card export" data-reveal style="--d:.14s">
        <h2 class="card-h">Export for payroll</h2>
        <?php if(ds_limit($org,'export')):?>
        <form method="get" action="<?=esc_url(home_url('/app/export/'))?>" class="stack-form">
            <input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('ds_export'))?>">
            <div class="two">
                <label>From<input type="date" name="from" value="<?=esc_attr(ds_now()->modify('first day of this month')->format('Y-m-d'))?>"></label>
                <label>To<input type="date" name="to" value="<?=esc_attr($today)?>"></label>
            </div>
            <label>What<select name="what"><option value="attendance">Hours by person and day</option><option value="leave">Leave by person and type</option></select></label>
            <button class="btn ghost" type="submit"><?=dst_icon('download',17)?>Download CSV</button>
        </form>
        <?php else:?>
            <p class="muted">CSV exports of hours and leave are part of Team and Grove.</p>
            <?php if(ds_can('billing.manage')):?><a class="btn ghost" href="<?=esc_url(ds_app_url('billing'))?>">See plans</a><?php endif?>
        <?php endif?>
    </section>
<?php endif?>
</aside>
</div>
