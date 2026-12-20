<?php defined('ABSPATH') || exit;
$alerts=nq_alerts($org,$uid,60);
$seen=(int)get_user_meta($uid,'nq_seen_alert',true);
?>
<header class="app-head">
    <div><h1 class="h-app">Alerts</h1><p class="sub">Orders waiting for you, decisions on your requests, deliveries, invoice holds and team changes.</p></div>
    <?php if($unread):?><form method="post"><?php nqt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=nqt_icon('check-check',17)?>Mark all as read</button></form><?php endif?>
</header>
<?php if(!$alerts):?>
    <div class="empty"><?=nqt_icon('bell',40)?><h2 class="h-card">No alerts yet</h2><p>They show up here as orders move through approval.</p></div>
<?php else:?>
<ul class="alerts">
    <?php foreach($alerts as $a):?>
    <li class="<?=$a->ID>$seen?'new':''?>"><?=nqt_alert_icon((string)nq_meta($a,'kind'))?><a href="<?=esc_url(nqt_alert_link($a))?>"><?=esc_html(nq_name($a->ID))?></a><small><?=esc_html(nq_ago($a->post_date))?></small></li>
    <?php endforeach?>
</ul>
<?php endif?>
