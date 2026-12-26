<?php defined('ABSPATH') || exit;
$days=rf_query('days')==='30'?30:7;
$locked=!rf_limit($org,'reports');
$s=$locked?null:rf_stats($org,$days);
$target=RF_SLA_TARGETS[(int)rf_oset($org,'sla',15)];
// One bar chart: a single series, so one hue and no legend. Each bar carries its value for hover and screen readers, and a table follows.
$bars=function($data,$label_fn,$caption,$unit){
    $max=max(1,max($data));
    echo '<figure class="bars" style="--n:'.count($data).'"><div class="bars-plot" role="img" aria-label="'.esc_attr($caption).'">';
    foreach($data as $k=>$v){
        $l=$label_fn($k);
        echo '<span class="bar" style="--h:'.round($v/$max*100,1).'%" data-tip="'.esc_attr($l.': '.$v.' '.$unit).'" tabindex="0"><i></i><small>'.esc_html($l).'</small></span>';
    }
    echo '</div><figcaption class="sub small">'.esc_html($caption).'</figcaption>';
    echo '<details class="table-view"><summary>Show as a table</summary><table class="list"><thead><tr><th>'.esc_html(ucfirst($unit==='messages'?'when':'')).'</th><th class="num">'.esc_html(ucfirst($unit)).'</th></tr></thead><tbody>';
    foreach($data as $k=>$v)echo '<tr><td>'.esc_html($label_fn($k)).'</td><td class="num">'.(int)$v.'</td></tr>';
    echo '</tbody></table></details></figure>';
};
?>
<header class="app-head">
    <div><h1 class="h-app">Reports</h1><p class="sub">First replies count from the customer's first unanswered message to the next reply from a person. Away replies and rating requests don't count.</p></div>
    <?php if(!$locked):?>
    <div class="head-tools">
        <div class="seg-tabs small" role="group" aria-label="Period"><a href="<?=esc_url(rf_app_url('reports',0,['days'=>7]))?>" aria-current="<?=$days===7?'true':'false'?>">7 days</a><a href="<?=esc_url(rf_app_url('reports',0,['days'=>30]))?>" aria-current="<?=$days===30?'true':'false'?>">30 days</a></div>
        <?php if(rf_can('data.export')):?><a class="btn ghost" href="<?=esc_url(rf_app_url('export',0,['what'=>'conversations']))?>"><?=rft_icon('download',17)?>CSV</a><?php endif?>
    </div>
    <?php endif?>
</header>
<?php if($locked):?>
    <div class="empty"><?=rft_icon('chart-line',40)?><h2 class="h-card">Reports are on Growth and Scale</h2><p>See how fast you answer, how often you meet your target and how customers rate each conversation.</p><?php if(rf_can('billing.manage')):?><a class="btn primary" href="<?=esc_url(rf_app_url('billing'))?>">Compare plans</a><?php endif?></div>
<?php else:?>
<section class="tiles">
    <div class="tile"><span>Conversations</span><b><?=$s['convs']?></b><small><?=$s['in']?> messages in, <?=$s['out']?> replies out</small></div>
    <div class="tile"><span>Median first reply</span><b><?=$s['median']!==null?esc_html(rf_duration($s['median'])):'None'?></b><small><?=$s['p90']!==null?'9 in 10 within '.esc_html(rf_duration($s['p90'])):'No replies yet'?></small></div>
    <div class="tile<?=$s['met_pct']!==null && $s['met_pct']<80?' bad':''?>"><span>Inside the <?=esc_html($target)?> target</span><b><?=$s['met_pct']!==null?$s['met_pct'].'%':'None'?></b><small><?=$s['met']?> of <?=count($s['resp'])?> first replies</small></div>
    <div class="tile"><span>Average rating</span><b><?=$s['csat_avg']!==null?esc_html($s['csat_avg']):'None'?></b><small><?=count($s['csat'])?> ratings, <?=$s['resolved']?> resolved</small></div>
</section>
<div class="split">
    <section class="card">
        <h2 class="h-card">Messages from customers by day</h2>
        <?php $bars($s['by_day'],fn($d)=>rf_date_label($d,$days===7?'D':'j'),'Customer messages per day, last '.$days.' days','messages')?>
    </section>
    <section class="card">
        <h2 class="h-card">Busiest hours</h2>
        <?php $bars($s['by_hour'],fn($h)=>(new DateTimeImmutable('2000-01-01 '.str_pad((string)$h,2,'0',STR_PAD_LEFT).':00'))->format('ga'),'Customer messages by hour of the day, '.wp_timezone_string(),'messages')?>
    </section>
</div>
<div class="split wide-first">
    <section class="card">
        <h2 class="h-card">By teammate</h2>
        <?php if(!$s['agents']):?><p class="empty-line">No replies in this period.</p><?php else:?>
        <div class="table-scroll"><table class="list">
            <thead><tr><th>Teammate</th><th class="num">Replies</th><th class="num">Median first reply</th><th class="num">Resolved</th><th class="num">Rating</th></tr></thead>
            <tbody>
            <?php uasort($s['agents'],fn($a,$b)=>$b['replies']<=>$a['replies']);foreach($s['agents'] as $aid=>$x):?>
            <tr><td><span class="row-link"><?=rft_avatar(rf_member_name($aid),26)?><?=esc_html(rf_member_name($aid))?></span></td><td class="num"><?=$x['replies']?></td><td class="num"><?=$x['resp']?esc_html(rf_duration(rf_median($x['resp']))):'None'?></td><td class="num"><?=$x['resolved']?></td><td class="num"><?=$x['csat']?esc_html(number_format(array_sum($x['csat'])/count($x['csat']),1)).' ('.count($x['csat']).')':'None'?></td></tr>
            <?php endforeach?>
            </tbody>
        </table></div>
        <?php endif?>
    </section>
    <section class="card">
        <h2 class="h-card">Ratings</h2>
        <?php $dist=array_fill(1,5,0);foreach($s['csat'] as $r)$dist[$r]++;$tot=max(1,count($s['csat']));?>
        <ul class="rating-rows">
            <?php for($r=5;$r>=1;$r--):?><li><span><?=$r?> <span aria-hidden="true">★</span><span class="sr">stars</span></span><span class="meter"><i style="width:<?=round($dist[$r]/$tot*100)?>%"></i></span><b><?=$dist[$r]?></b></li><?php endfor?>
        </ul>
        <p class="sub small">Ratings are asked for when a conversation is resolved while the reply window is open.</p>
    </section>
</div>
<?php endif?>
