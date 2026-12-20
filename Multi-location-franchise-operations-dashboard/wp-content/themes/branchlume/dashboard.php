<?php defined('ABSPATH') || exit;
$selected=absint(bl_value('branch',$_GET));
if (!isset($locations[$selected])) $selected=0;
$days=absint(bl_value('period',$_GET));
if (!in_array($days,[7,30,90],true)) $days=0;
$today=current_datetime();
$from=$today->modify('-'.max($days-1,0).' days')->format('Y-m-d');
$today=$today->format('Y-m-d');
$scope=$selected?[$selected=>$locations[$selected]]:$locations;
$totals=[];
foreach($scope as $n=>$label) $totals[$n]=['tasks'=>0,'done'=>0,'issues'=>0,'completed'=>0,'count'=>0];
$list=[];
$byDate=[];
foreach ($checks as $check) {
    if (!isset($scope[$check->location])) continue;
    if ($days && ($check->due<$from || $check->due>$today)) continue;
    $list[]=$check;
    $items=json_decode($check->items,true);
    $byDate[$check->due]??=['done'=>0,'tasks'=>0];
    $byDate[$check->due]['tasks']+=count($items);
    $byDate[$check->due]['done']+=array_sum(array_column($items,'done'));
    $totals[$check->location]['tasks']+=count($items);
    $totals[$check->location]['done']+=array_sum(array_column($items,'done'));
    $totals[$check->location]['issues']+=($check->state==='Issue');
    $totals[$check->location]['completed']+=($check->state==='Completed');
    $totals[$check->location]['count']++;
}
$sum=fn($field)=>array_sum(array_column($totals,$field));
$percent=fn($a,$b)=>$b?round(100*$a/$b).'%':'—';
$args=['branch'=>$selected,'period'=>$days];
if ($tab==='locations'):?>
    <?php if($manage):?>
    <section class="panel"><h3>Add location</h3><form method="post" class="row rename">
        <?php bl_form('location');lume_field('location_name','Location name','','text','maxlength="100"')?><button class="btn">Add location</button>
    </form></section>
    <?php endif?>
    <section class="panel"><h3>Locations · <?=count($locations)?></h3>
    <?php foreach($locations as $key=>$loc):?>
        <div class="item">
            <div class="bar"><strong><?=esc_html($loc)?></strong><a href="<?=lume_tab('checks',['branch'=>$key])?>">View checklists →</a></div>
            <?php if($manage):?><details><summary>Rename location</summary>
            <form method="post" class="row rename">
                <?php bl_form('location');lume_field('location_name','New name',$loc,'text','maxlength="100"')?><input type="hidden" name="location" value="<?=(int)$key?>"><button class="btn">Save</button>
            </form></details><?php endif?>
        </div>
    <?php endforeach?>
    </section>
<?php return; endif;?>
<form class="filters" method="get">
    <?php if(!get_option('permalink_structure')):?><input type="hidden" name="page_id" value="<?=get_queried_object_id()?>"><?php endif?>
    <input type="hidden" name="tab" value="<?=esc_attr($tab)?>">
    <select aria-label="Filter locations" name="branch"><option value="0">All locations</option><?php foreach ($locations as $id=>$name):?><option value="<?=$id?>" <?php selected($id,$selected)?>><?=esc_html($name)?></option><?php endforeach?></select>
    <select aria-label="Filter due dates" name="period"><option value="0">All due dates</option><?php foreach ([7,30,90] as $n):?><option value="<?=$n?>" <?php selected($n,$days)?>>Due in last <?=$n?> days</option><?php endforeach?></select>
    <button class="btn outline">Apply filters</button>
</form>
<?php if (in_array($tab,['dashboard','reports'],true)):?>
<div class="stats">
    <?php foreach ([['store','Locations',count($scope),'locations'],['circle-check','Tasks done',$percent($sum('done'),$sum('tasks')),'checks'],['triangle-alert','Open issues',$sum('issues'),'issues'],['shield-check','Compliance',$percent($sum('completed'),$sum('count')),'reports']] as $i=>[$icon,$label,$count,$dest]):?>
    <a class="panel m<?=$i?>" href="<?=lume_tab($dest,$args)?>"><span class="row"><span class="tile"><?php lume_icon($icon,18)?></span><?=$label?></span><strong><?=$count?></strong></a>
    <?php endforeach?>
</div>
<section class="panel">
    <div class="bar"><h3>Location performance</h3><?php if($manage):?><a href="<?=lume_tab('locations')?>">Manage locations</a><?php endif?></div>
    <p>Compliance is the percentage of checklists approved for the selected due dates.</p>
    <?php foreach($scope as $key=>$name): $info=$totals[$key];?>
    <a class="branch-line item" href="<?=lume_tab('checks',['branch'=>$key,'period'=>$days])?>">
        <div class="bar"><strong><?=esc_html($name)?></strong><small><?=$info['completed']?> / <?=$info['count']?> approved</small></div>
        <progress aria-label="Task completion" max="<?=max(1,$info['tasks'])?>" value="<?=$info['done']?>"></progress>
        <small><?=$info['done']?> of <?=$info['tasks']?> tasks done · <?=$info['issues']?> open issues</small>
    </a>
    <?php endforeach?>
</section>
<?php endif;
if ($tab==='reports'): ?>
<section class="panel">
    <h3>Task completion by due date</h3>
    <p>Current progress on tasks grouped by checklist due date.</p>
    <?php if(!$byDate):?><div class="empty">No checklists in this period.</div><?php endif?>
    <?php foreach(array_reverse($byDate,true) as $due=>$point):?>
        <div class="item">
            <div class="bar"><strong><?=esc_html(mysql2date('M j, Y',$due))?></strong><small><?=$point['done']?> / <?=$point['tasks']?> · <?=$percent($point['done'],$point['tasks'])?></small></div>
            <progress aria-label="Tasks done" max="<?=max(1,$point['tasks'])?>" value="<?=$point['done']?>"></progress>
        </div>
    <?php endforeach?>
</section>
<?php return; endif;
if ($tab==='issues') $list=array_filter($list,fn($row)=>$row->state==='Issue');
if ($tab==='dashboard') $list=array_slice(array_filter($list,fn($row)=>$row->state!=='Completed'),0,6);
?>
<section class="panel">
    <div class="bar"><h3><?=match($tab){'issues'=>'Flagged checklists','dashboard'=>'Next due',default=>'All checklists'}?></h3>
    <?php if($tab!=='checks'):?><a href="<?=lume_tab('checks',$args)?>">All checklists →</a><?php endif?></div>
    <?php if(!$list):?>
        <div class="empty"><?php lume_icon('clipboard-check',36)?><h3><?=$tab==='issues'?'No open issues':'No checklists here yet'?></h3>
            <p><?=$tab==='issues'?'Flagged work will appear here.':($manage?'Create a checklist for a location or adjust your filters.':'Checklists for your store will appear here.')?></p>
        </div>
    <?php endif;
    foreach ($list as $row):
        $items=json_decode($row->items,true);
    ?>
    <a class="item bar record" href="<?=lume_tab('check',['record'=>$row->id])?>">
        <span><strong><?=esc_html($row->title)?></strong><small><?=esc_html($locations[$row->location])?> · <?=array_sum(array_column($items,'done'))?>/<?=count($items)?> tasks</small></span>
        <span><small class="<?=$row->due<$today && $row->state!=='Completed'?'late':''?>">Due <?=esc_html(mysql2date('M j, Y',$row->due))?></small><?php lume_badge($row->state)?></span>
        <?php lume_icon('chevron-right',17)?>
    </a>
    <?php endforeach?>
</section>
