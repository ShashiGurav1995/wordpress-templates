<?php
$pid=(int)tl_query('pid');
$p=$pid?get_post($pid):null;
if($p&&($p->post_type!=='tl_patient'||!tl_in_ws($p,$ws)))$p=null;
$adding=tl_query('new')==='1'||(($GLOBALS['tl_failed']??'')==='patient_save'&&!$pid);
$q=tl_query('q');
if($p||$adding):
    $hist=$p?tl_appts($ws,['patient'=>$p->ID,'order'=>'DESC']):[];
    $visits=count(array_filter($hist,fn($a)=>tl_meta($a,'status')==='completed'));
    $missed=count(array_filter($hist,fn($a)=>tl_meta($a,'status')==='no_show'));?>
<a class="text-link back" href="<?=esc_url(tl_app_url('patients'))?>"><?=tt_icon('chevron-left',16)?>All patients</a>
<div class="two-col">
    <form class="card form" method="post">
        <?php tt_nonce('patient_save')?><input type="hidden" name="pid" value="<?=(int)($p->ID??0)?>">
        <h2><?=$p?esc_html($p->post_title):'New patient'?></h2>
        <label class="field"><span>Full name</span><input name="pt_name" required value="<?=tt_old('pt_name',$p->post_title??'')?>"></label>
        <div class="grid2"><label class="field"><span>Email</span><input type="email" name="pt_email" value="<?=tt_old('pt_email',$p?tl_meta($p,'email'):'')?>"></label><label class="field"><span>Phone</span><input name="pt_phone" value="<?=tt_old('pt_phone',$p?tl_meta($p,'phone'):'')?>"></label></div>
        <label class="field"><span>Admin notes <small>scheduling only: preferences and access needs, no clinical notes</small></span><textarea name="pt_notes" rows="3"><?=esc_textarea($p?tl_meta($p,'notes'):'')?></textarea></label>
        <div class="form-foot"><button class="btn btn-primary"><span>Save patient</span></button>
        <?php if($p&&tl_can('manage_appointments')):?><button type="button" class="btn btn-outline" data-new-appt data-patient="<?=(int)$p->ID?>" data-patient-label="<?=esc_attr($p->post_title)?>"><?=tt_icon('calendar-plus',16)?><span>Book an appointment</span></button><?php endif?></div>
    </form>
    <?php if($p):?>
    <div>
        <div class="mini-stats"><span><b><?=count($hist)?></b><small>appointments</small></span><span><b><?=$visits?></b><small>completed</small></span><span><b><?=$missed?></b><small>no-shows</small></span></div>
        <div class="card">
            <h2 class="h4">History</h2>
            <ul class="history"><?php foreach($hist as $a): $v=tl_appt_view($a);?><li><a href="<?=esc_url(tl_app_url('calendar',['date'=>tl_fmt($v['start'],$ws,'Y-m-d'),'open'=>$a->ID]))?>"><b><?=esc_html(tl_fmt($v['start'],$ws,'j M Y, g:i a'))?></b><small><?=esc_html(get_the_title($v['service']).' · '.get_the_author_meta('display_name',$v['staff']))?></small></a><?=tt_status($v['status'])?></li><?php endforeach?>
            <?php if(!$hist):?><li class="muted">No appointments yet.</li><?php endif?></ul>
        </div>
        <form method="post" class="danger-zone" data-confirm="Delete <?=esc_attr($p->post_title)?> and all their appointments? This can't be undone.">
            <?php tt_nonce('patient_delete')?><input type="hidden" name="pid" value="<?=(int)$p->ID?>">
            <button class="btn btn-ghost danger btn-sm"><?=tt_icon('trash-2',15)?><span>Delete patient and history</span></button>
        </form>
    </div>
    <?php endif?>
</div>
<?php else:
    $list=tl_patients($ws,$q);
    $next=[];$last=[];
    foreach(tl_appts($ws,['not_status'=>['cancelled']]) as $a){
        $pt=(int)tl_meta($a,'patient');$t=(int)tl_meta($a,'start');
        if($t>time()){if(!isset($next[$pt])||$t<$next[$pt])$next[$pt]=$t;}
        elseif(!isset($last[$pt])||$t>$last[$pt])$last[$pt]=$t;
    }?>
<div class="list-head">
    <form method="get" action="<?=esc_url(tl_url('app'))?>" class="search-inline"><input type="hidden" name="view" value="patients"><?=tt_icon('search',17)?><input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="Search patients" aria-label="Search patients"></form>
    <a class="btn btn-primary btn-sm" href="<?=esc_url(tl_app_url('patients',['new'=>1]))?>"><?=tt_icon('user-plus',16)?><span>Add patient</span></a>
</div>
<div class="card table-card">
<table class="table">
    <thead><tr><th>Name</th><th>Contact</th><th>Last visit</th><th>Next appointment</th></tr></thead>
    <tbody>
    <?php foreach($list as $pt):?>
    <tr><td><a href="<?=esc_url(tl_app_url('patients',['pid'=>$pt->ID]))?>"><b><?=esc_html($pt->post_title)?></b></a></td><td class="muted"><?=esc_html(tl_meta($pt,'phone'))?><br><small><?=esc_html(tl_meta($pt,'email'))?></small></td>
    <td><?=isset($last[$pt->ID])?esc_html(tl_fmt($last[$pt->ID],$ws,'j M Y')):'<span class="muted">—</span>'?></td><td><?=isset($next[$pt->ID])?esc_html(tl_fmt($next[$pt->ID],$ws,'D j M, g:i a')):'<span class="muted">None booked</span>'?></td></tr>
    <?php endforeach?>
    <?php if(!$list):?><tr><td colspan="4" class="muted center"><?=$q?'No patients match that search.':'No patients yet. They\'re added when someone books online, or here.'?></td></tr><?php endif?>
    </tbody>
</table>
</div>
<?php endif;
