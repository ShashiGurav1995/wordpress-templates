<?php defined('ABSPATH') || exit;
$seen=(int)get_user_meta($uid,'tl_seen_alert',true);
$alerts=tl_alerts($org,60);
$kind=tl_query('kind');
$groups=['money'=>['Payments',['failed','recovered','paid','churned']],'subs'=>['Subscriptions',['new','converted','canceled','paused','trial','renewal']],'team'=>['Team and plan',['team','billing']]];
if($kind && isset($groups[$kind]))$alerts=array_filter($alerts,fn($a)=>in_array(tl_meta($a,'kind'),$groups[$kind][1],true));
?>
<div class="list-head">
    <nav class="chips" aria-label="Filter alerts">
        <a href="<?=esc_url(tl_app_url('alerts'))?>" <?=!$kind?'aria-current="true"':''?>>All</a>
        <?php foreach($groups as $k=>[$label]):?><a href="<?=esc_url(tl_app_url('alerts',0,['kind'=>$k]))?>" <?=$kind===$k?'aria-current="true"':''?>><?=esc_html($label)?></a><?php endforeach?>
    </nav>
    <?php if($unread):?><form method="post"><?php tlt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=tlt_icon('check',17)?>Mark all as read</button></form><?php endif?>
</div>
<section class="panel">
    <?php tlt_feed($alerts,$seen,'No alerts here yet.')?>
</section>
