<?php defined('ABSPATH') || exit;
$now=nb_now();
$months=[];
for($i=5;$i>=0;$i--){$m=$now->modify('first day of this month')->modify('-'.$i.' months');$months[$m->format('Y-m')]=$m->format('M');}
$by=[];
foreach($months as $k=>$label)$by[$k]=nb_earnings($uid,$k);
$all=nb_earnings($uid);
$max=max(1,max(array_map(fn($e)=>$e['total'],$by)));
$cur=$by[$now->format('Y-m')];
$sales=array_slice($all['sales'],0,12);
?>
<div class="page-head"><div><h1 class="h-app">Earnings</h1><p class="muted">You keep <?=round(NB_SHARE*100)?>% of each sale, plus $<?=number_format(NB_MINUTE_RATE,2)?> for every lesson minute Plus and Teams learners finish in your paid courses. Test mode: nothing is paid out.</p></div></div>
<div class="kpis">
    <div class="kpi big"><small>This month</small><b><?=esc_html(nb_money($cur['total']))?></b></div>
    <div class="kpi"><small>Direct sales</small><b><?=esc_html(nb_money($cur['direct']))?></b><span class="muted small"><?=count($cur['sales'])?> sales</span></div>
    <div class="kpi"><small>Plus and Teams minutes</small><b><?=number_format($cur['minutes'])?></b><span class="muted small"><?=esc_html(nb_money($cur['pass']))?></span></div>
    <div class="kpi"><small>All time</small><b><?=esc_html(nb_money($all['total']))?></b></div>
</div>
<section class="panel">
    <h2 class="h-sub small">Last six months</h2>
    <div class="earn-chart" role="img" aria-label="Earnings by month">
        <?php foreach($by as $k=>$e):?>
        <div class="ec-col"><span class="ec-v"><?=esc_html(nb_money($e['total']))?></span>
            <span class="ec-bar"><i class="ec-d" style="--h:<?=round($e['direct']/$max*100)?>%"></i><i class="ec-p" style="--h:<?=round($e['pass']/$max*100)?>%"></i></span>
            <small><?=esc_html($months[$k])?></small></div>
        <?php endforeach?>
    </div>
    <p class="legend small"><span><i class="ec-d"></i>Direct sales</span><span><i class="ec-p"></i>Plus and Teams minutes</span></p>
</section>
<section class="panel">
    <h2 class="h-sub small">Recent sales</h2>
    <?php if(!$sales):?><p class="muted">No sales yet.</p><?php else:?>
    <div class="table-wrap"><table class="table">
        <thead><tr><th>Date</th><th>Course</th><th class="num">Price</th><th class="num">Your share</th></tr></thead>
        <tbody><?php foreach($sales as $o):?><tr><td><?=esc_html(nb_date_label(substr($o->post_date,0,10)))?></td><td><?=esc_html(nb_name((int)nb_meta($o,'course')))?></td><td class="num"><?=esc_html(nb_money(nb_meta($o,'amount')))?></td><td class="num"><b><?=esc_html(nb_money(nb_meta($o,'share')))?></b></td></tr><?php endforeach?></tbody>
    </table></div>
    <?php endif?>
</section>
