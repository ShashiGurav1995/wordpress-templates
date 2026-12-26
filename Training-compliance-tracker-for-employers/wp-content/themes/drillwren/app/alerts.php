<?php defined('ABSPATH') || exit;
$list=dw_alerts($org,$uid,60);
$seen=(int)get_user_meta($uid,'dw_seen_alert',true);
$groups=[];
foreach($list as $a){
    $d=substr($a->post_date,0,10);
    $k=$d===dw_today()?'Today':($d===dw_add_days(dw_today(),-1)?'Yesterday':dw_date_label($d,'l, M j'));
    $groups[$k][]=$a;
}
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Alerts</h1>
        <p class="muted"><?=$unread?$unread.' new':'Nothing new'?>. Drillwren checks every requirement each hour and tells you once when something starts expiring, expires, or is missed.</p>
    </div>
    <?php if($unread):?><form method="post" class="head-actions"><?php dwt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=dwt_icon('check-check',17)?>Mark all read</button></form><?php endif?>
</header>
<?php if(!$list):?>
    <div class="card empty"><?=dwt_icon('bell',40)?><h2 class="h-card">No alerts yet</h2><p>You'll see expiring training, uploads to check, bookings and plan changes here.</p></div>
<?php else:?>
<?php foreach($groups as $label=>$items):?>
<section class="alert-group">
    <h2 class="h-sec"><?=esc_html($label)?></h2>
    <ul class="alert-list card">
    <?php foreach($items as $i=>$a):?>
        <li class="<?=$a->ID>$seen?'new':''?>" style="--i:<?=$i?>">
            <?=dwt_alert_icon(dw_meta($a,'kind'))?>
            <a href="<?=esc_url(dwt_alert_link($a))?>"><span><?=esc_html(dw_name($a->ID))?></span><small><?=esc_html(dw_ago($a->post_date))?></small></a>
            <?=$a->ID>$seen?'<span class="new-dot" aria-label="New"></span>':''?>
        </li>
    <?php endforeach?>
    </ul>
</section>
<?php endforeach?>
<?php endif?>
<p class="muted small">Email alerts go to the address on your login. <a href="<?=esc_url(dw_app_url('settings'))?>#profile">Turn them off in your profile.</a></p>
