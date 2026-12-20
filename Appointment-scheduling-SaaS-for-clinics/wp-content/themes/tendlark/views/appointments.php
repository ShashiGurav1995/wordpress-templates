<?php
$all=tl_can('view_all_calendars');
$today=tl_today($ws);
$f_from=tl_valid_date(tl_query('from'))?tl_query('from'):tl_shift_date($today,-7);
$f_to=tl_valid_date(tl_query('to'))?tl_query('to'):tl_shift_date($today,14);
$f_status=isset(TL_STATUSES[tl_query('status')])?tl_query('status'):'';
$f_staff=$all?(int)tl_query('staff'):$uid;
$q=mb_strtolower(tl_query('q'));
$rows=tl_appts($ws,['from'=>tl_day_start($f_from,$ws),'to'=>tl_day_start(tl_shift_date($f_to,1),$ws),'staff'=>$f_staff,'status'=>$f_status?[$f_status]:[]]);
if($q)$rows=array_values(array_filter($rows,fn($a)=>str_contains(mb_strtolower(get_the_title(tl_meta($a,'patient'))),$q)));
$total=count($rows);
$rows=array_slice($rows,0,300);
$export=tl_can('export');
?>
<form class="filters card" method="get" action="<?=esc_url(tl_url('app'))?>">
    <input type="hidden" name="view" value="appointments">
    <label class="field"><span>Patient</span><input type="search" name="q" value="<?=esc_attr(tl_query('q'))?>" placeholder="Search by name"></label>
    <label class="field"><span>From</span><input type="date" name="from" value="<?=esc_attr($f_from)?>"></label>
    <label class="field"><span>To</span><input type="date" name="to" value="<?=esc_attr($f_to)?>"></label>
    <label class="field"><span>Status</span><select name="status"><option value="">Any</option><?php foreach(TL_STATUSES as $k=>$l):?><option value="<?=esc_attr($k)?>" <?php selected($f_status,$k)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <?php if($all):?><label class="field"><span>Practitioner</span><select name="staff"><option value="0">Everyone</option><?php foreach($bookables as $u):?><option value="<?=(int)$u->ID?>" <?php selected($f_staff,$u->ID)?>><?=esc_html($u->display_name)?></option><?php endforeach?></select></label><?php endif?>
    <div class="filter-acts">
    <button class="btn btn-outline btn-sm"><?=tt_icon('filter',16)?><span>Filter</span></button>
    <?php if($export):?>
        <?php if($plan['export']):?><a class="btn btn-ghost btn-sm" href="<?=esc_url(wp_nonce_url(add_query_arg(['tl_get'=>'export','from'=>$f_from,'to'=>$f_to],tl_url('app')),'tl_export'))?>"><?=tt_icon('download',16)?><span>Export CSV</span></a>
        <?php else:?><span class="locked" title="CSV export is on the Clinic and Group plans"><?=tt_icon('lock',15)?>CSV export on Clinic</span><?php endif?>
    <?php endif?>
    </div>
</form>
<p class="muted small"><?=$total?> appointment<?=$total===1?'':'s'?><?=$total>300?', showing the first 300':''?>.</p>
<div class="card table-card">
<table class="table">
    <thead><tr><th>When</th><th>Patient</th><th>Service</th><?php if($all):?><th>Practitioner</th><?php endif?><th>Status</th><th>Via</th><th><span class="sr">Actions</span></th></tr></thead>
    <tbody>
    <?php foreach($rows as $a): $v=tl_appt_view($a);?>
    <tr>
        <td><a href="<?=esc_url(tl_app_url('calendar',['date'=>tl_fmt($v['start'],$ws,'Y-m-d'),'open'=>$a->ID]))?>"><b><?=esc_html(tl_fmt($v['start'],$ws,'D j M'))?></b> <?=esc_html(tl_fmt($v['start'],$ws,'g:i a'))?></a></td>
        <td><?=esc_html(get_the_title($v['patient']))?></td>
        <td><span class="dot" style="--c:<?=esc_attr(tl_meta($v['service'],'color','#13A08A'))?>"></span><?=esc_html(get_the_title($v['service']))?></td>
        <?php if($all):?><td><?=esc_html(get_the_author_meta('display_name',$v['staff']))?></td><?php endif?>
        <td><?=tt_status($v['status'])?></td>
        <td title="<?=$v['source']==='online'?'Booked online':'Booked by staff'?>"><?=$v['source']==='online'?tt_icon('globe',15).'<span class="sr">Online</span>':tt_icon('user',15).'<span class="sr">Staff</span>'?></td>
        <td><?php tt_appt_actions($a,true)?></td>
    </tr>
    <?php endforeach?>
    <?php if(!$rows):?><tr><td colspan="7" class="muted center">No appointments match these filters.</td></tr><?php endif?>
    </tbody>
</table>
</div>
