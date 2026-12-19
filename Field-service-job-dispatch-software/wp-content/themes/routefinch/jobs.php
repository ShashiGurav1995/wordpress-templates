<?php defined('ABSPATH') || exit;
$today=wp_date('Y-m-d');
$board=$tab==='dashboard';
if ($board):
    $counts=[0,0,0];
    foreach($jobs as $job){
        if (str_starts_with($job->scheduled,$today)) $counts[0]++;
        if ($job->state==='Completed') $counts[2]++; else $counts[1]++;
    }
?>
<div class="stats"><?php foreach(['Visits today','Open jobs','Completed'] as $i=>$label):?>
<a class="panel" href="<?=fin_tab('jobs',['filter'=>['today','open','Completed'][$i]])?>"><?=$label?><strong><?=$counts[$i]?></strong></a>
<?php endforeach?></div>
<?php if ($manage):?>
<section class="panel">
    <h3>Customer booking link</h3><p>Share this link to collect service requests for <?=esc_html($org['name'])?>.</p>
    <?php fin_copy(rf_url('request-service',['org'=>$wid,'key'=>$org['key']]))?>
</section>
<?php endif; endif;
$filter=$board ? 'open' : rf_value('filter',$_GET);
$search=$board ? '' : rf_value('find',$_GET);
$visible=array_filter($jobs,function($job) use ($filter,$search,$today){
    if ($search!=='' && stripos(implode(' ',[$job->service,$job->customer,$job->address,$job->id]),$search)===false) return false;
    return match($filter){
        'today'=>str_starts_with($job->scheduled,$today),
        'open'=>$job->state!=='Completed',
        ''=>true,
        default=>$job->state===$filter
    };
});
?>
<section class="panel">
    <div class="bar"><h3><?=$board?'Open jobs':'Job list'?></h3><?php if($board):?><a href="<?=fin_tab('jobs')?>">All jobs →</a><?php endif?></div>
    <?php if(!$board):?>
    <form method="get" class="filters">
        <?php if(!get_option('permalink_structure')):?><input type="hidden" name="page_id" value="<?=get_queried_object_id()?>"><?php endif?>
        <input type="hidden" name="tab" value="jobs">
        <input name="find" placeholder="Search jobs, customers or addresses" aria-label="Search jobs" value="<?=esc_attr($search)?>">
        <select name="filter" aria-label="Job filter"><?php foreach([''=>'All jobs','today'=>'Today','open'=>'Open jobs']+array_combine(RF_STATES,RF_STATES) as $key=>$label):?><option value="<?=$key?>" <?php selected($key,$filter)?>><?=$label?></option><?php endforeach?></select>
        <button class="btn outline">Filter</button>
    </form>
    <?php endif?>
    <p><small><?=esc_html(wp_timezone_string())?> · <?=count($visible)?> <?=count($visible)===1?'job':'jobs'?></small></p>
    <?php if(!$visible):?>
    <div class="empty"><?php fin_icon('calendar-check',36)?><h3><?=$jobs?'No matching jobs':'Your schedule is clear'?></h3>
        <p><?=$jobs?'Check another filter or open all jobs.':($manage?'Create a job or share your booking link to get started.':'Your assigned visits will appear here.')?></p>
        <?php if($jobs):?><a href="<?=fin_tab('jobs')?>">Show all jobs</a><?php endif?>
    </div>
    <?php endif;
    foreach ($board?array_slice($visible,0,6):$visible as $job):
        $next=RF_STATES[array_search($job->state,RF_STATES,true)+1]??null;
    ?>
    <details class="item job">
        <summary><span><strong><?=esc_html($job->service)?></strong><small>#<?=(int)$job->id?> · <?=esc_html($job->customer)?></small></span>
            <span><?=esc_html(mysql2date('M j, Y · g:i A',$job->scheduled))?><small><?=esc_html($people[$job->technician]??'Unassigned')?></small></span>
            <span class="status <?=strtolower(str_replace(' ','-',$job->state))?>"><?=esc_html($job->state)?></span><?php fin_icon('chevron-down',18)?>
        </summary>
        <div class="detail"><div class="meta"><?php fin_icon('map-pin',17)?><?=esc_html($job->address)?></div>
        <div class="meta"><?php fin_icon('circle-user-round',17)?><?=esc_html($job->contact)?></div>
        <p><?=nl2br(esc_html($job->notes))?></p>
        <div class="row">
            <?php if($manage):?><a class="btn outline" href="<?=fin_tab('edit',['job'=>$job->id])?>">Edit job</a><?php endif?>
            <?php if ($job->technician && $next):?><form method="post"><?php rf_form('advance');fin_job_key($job)?><button class="btn">Mark <?=strtolower($next)?></button></form><?php endif?>
        </div></div>
    </details>
    <?php endforeach?>
</section>
