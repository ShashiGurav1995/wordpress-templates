<?php defined('ABSPATH') || exit;
$alerts=sw_alerts($org,$uid,60);
$seen=(int)get_user_meta($uid,'sw_seen_alert',true);
?>
<header class="app-head">
    <div><h1 class="h-app">Alerts</h1><p class="sub">Reviews waiting for you, decisions on your changes, required reading, flags, review dates and team changes.</p></div>
    <?php if($unread):?><form method="post"><?php swt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=swt_icon('check-check',17)?>Mark all as read</button></form><?php endif?>
</header>
<?php if(!$alerts):?>
    <div class="empty"><?=swt_icon('bell',40)?><h2 class="h-card">No alerts yet</h2><p>They show up here as documents are written, reviewed and read.</p></div>
<?php else:?>
<ul class="alerts">
    <?php foreach($alerts as $a):?>
    <li class="<?=$a->ID>$seen?'new':''?>"><?=swt_alert_icon((string)sw_meta($a,'kind'))?><a href="<?=esc_url(swt_alert_link($a))?>"><?=esc_html(sw_name($a->ID))?></a><small><?=esc_html(sw_ago($a->post_date))?></small></li>
    <?php endforeach?>
</ul>
<?php endif?>
