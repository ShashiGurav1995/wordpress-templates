<?php defined('ABSPATH') || exit;
$courses=dw_courses($org);
$site=dw_query('site');$pos=dw_query('position');$mgr=(int)dw_query('manager');$state=dw_query('state');
$people=array_values(array_filter(dw_visible_people($org,$uid),fn($p)=>(!$site || dw_meta($p,'site')===$site) && (!$pos || dw_meta($p,'position')===$pos) && (!$mgr || (int)dw_meta($p,'manager')===$mgr)));
$want=match($state){'bad'=>['expired','overdue'],'expiring'=>['expiring'],'due'=>['due'],'pending'=>['pending'],default=>[]};
$grid=[];
foreach($people as $p){
    $row=[];$hit=!$want;
    foreach($courses as $c){
        $row[$c->ID]=dw_course_applies($c,$p)?dw_requirement($p,$c):null;
        if($want && $row[$c->ID] && in_array($row[$c->ID]['state'],$want,true))$hit=true;
    }
    if($hit)$grid[$p->ID]=[$p,$row];
}
// Hide courses nobody on screen needs.
$cols=array_values(array_filter($courses,function($c)use($grid){foreach($grid as [$p,$row])if($row[$c->ID])return true;return false;}));
$sum=dw_summary($org,array_column($grid,0),$cols);
$filters=['site'=>$site,'position'=>$pos,'manager'=>$mgr?:'','state'=>$state];
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Training matrix</h1>
        <p class="muted"><?=count($grid)?> <?=count($grid)===1?'person':'people'?>, <?=count($cols)?> courses, <?=$sum['rate']?>% in date</p>
    </div>
    <div class="head-actions">
        <button class="btn ghost" type="button" data-print><?=dwt_icon('printer',18)?>Print</button>
        <?php if(dw_can('data.export') && dw_limit($org,'custom')):?><a class="btn ghost" href="<?=esc_url(dw_app_url('report',0,$filters))?>"><?=dwt_icon('file-text',18)?>Audit report</a><?php endif?>
        <?php if(dw_can('data.export') && dw_limit($org,'csv')):?><a class="btn ghost" href="<?=esc_url(dw_app_url('export'))?>"><?=dwt_icon('download',18)?>CSV</a><?php endif?>
    </div>
</header>
<form class="filters card" method="get" action="<?=esc_url(dw_app_url('matrix'))?>" data-autosubmit>
    <label>Site<select name="site"><option value="">All sites</option><?php foreach(dw_sites($org) as $s):?><option <?=selected($site,$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
    <label>Position<select name="position"><option value="">All positions</option><?php foreach(dw_positions($org) as $s):?><option <?=selected($pos,$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
    <?php if(dw_can('train.view')):?><label>Manager<select name="manager"><option value="">Anyone</option><?php foreach(dw_managers($org) as $m):?><option value="<?=$m->ID?>" <?=selected($mgr,$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label><?php endif?>
    <label>Show<select name="state"><option value="">Everyone</option><option value="bad" <?=selected($state,'bad',false)?>>With expired or overdue</option><option value="expiring" <?=selected($state,'expiring',false)?>>With training expiring</option><option value="pending" <?=selected($state,'pending',false)?>>With uploads to check</option><option value="due" <?=selected($state,'due',false)?>>New starters with training due</option></select></label>
    <noscript><button class="btn ghost" type="submit">Filter</button></noscript>
    <?php if(array_filter($filters)):?><a class="linkish" href="<?=esc_url(dw_app_url('matrix'))?>">Clear</a><?php endif?>
</form>
<?php if(!$courses || !dw_people($org)):?>
    <div class="card empty">
        <?=dwt_icon('table-2',40)?>
        <h2 class="h-card">The matrix fills in once you have courses and people</h2>
        <p><?=!$courses?'Start with the course library: it adds common courses with their usual renewal intervals.':'Add your people, or paste your roster in one go.'?></p>
        <a class="btn primary" href="<?=esc_url(dw_app_url(!$courses?'courses':'people'))?>"><?=!$courses?'Add courses':'Add people'?></a>
    </div>
<?php elseif(!$grid):?>
    <div class="card empty-line"><?=dwt_icon('search-x',18)?>Nobody matches these filters.</div>
<?php else:?>
<div class="matrix-wrap card" data-matrix>
    <table class="matrix">
        <thead><tr><th scope="col" class="m-corner">Person</th><?php foreach($cols as $c):?><th scope="col" title="<?=esc_attr(dw_name($c->ID).', '.strtolower(dw_renew_label(dw_meta($c,'renew'))))?>"><a href="<?=esc_url(dw_app_url('course',$c->ID))?>"><span class="m-code"><?=esc_html(dw_meta($c,'code')?:'?')?></span><span class="m-cname"><?=esc_html(dw_name($c->ID))?></span></a></th><?php endforeach?><th scope="col" class="m-rate">In date</th></tr></thead>
        <tbody>
        <?php $ri=0;foreach($grid as [$p,$row]):$need=array_filter($row);$okn=count(array_filter($need,fn($r)=>in_array($r['state'],DW_COMPLIANT,true)));?>
            <tr style="--r:<?=$ri++?>">
                <th scope="row"><a href="<?=esc_url(dw_app_url('person',$p->ID))?>"><?=dwt_avatar(dw_name($p->ID),28)?><span><b><?=esc_html(dw_name($p->ID))?></b><small><?=esc_html(dw_meta($p,'position'))?>, <?=esc_html(dw_meta($p,'site'))?></small></span></a></th>
                <?php foreach($cols as $c):$r=$row[$c->ID];?>
                <td><?php if(!$r):?><span class="mc na" title="Not required"></span><?php else:
                    $lbl=match($r['state']){'valid','expiring','expired'=>$r['expires']?dw_date_label($r['expires'],'M ’y'):'Done','pending'=>'Check','due'=>'Due','overdue'=>'Missing'};?>
                    <a class="mc st-<?=esc_attr($r['state'])?><?=$want && !in_array($r['state'],$want,true)?' dim':''?>" href="<?=esc_url(dw_app_url('person',$p->ID))?>#c<?=$c->ID?>" title="<?=esc_attr(dw_name($c->ID).': '.DW_STATES[$r['state']][0].'. '.dwt_req_note($r))?>"><?=esc_html($lbl)?></a>
                <?php endif?></td>
                <?php endforeach?>
                <td class="m-rate"><b><?=$need?(int)floor($okn/count($need)*100):100?>%</b></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
</div>
<p class="legend app-legend"><?php foreach(DW_STATES as $k=>[$l,$d]):?><span title="<?=esc_attr($d)?>"><i class="st-<?=esc_attr($k)?>"></i><?=esc_html($l)?></span><?php endforeach?><span><i class="na"></i>Not required</span></p>
<?php endif?>
