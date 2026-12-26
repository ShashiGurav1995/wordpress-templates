<?php defined('ABSPATH') || exit;
$alerts=rf_alerts($org,$uid,60);
$seen=(int)get_user_meta($uid,'rf_seen_alert',true);
?>
<header class="app-head">
    <div><h1 class="h-app">Alerts</h1><p class="sub">New conversations, chats assigned to you, customer replies, mentions, missed response targets, closing reply windows, ratings and team changes.</p></div>
    <?php if($unread):?><form method="post"><?php rft_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=rft_icon('check-check',17)?>Mark all as read</button></form><?php endif?>
</header>
<?php if(!$alerts):?>
    <div class="empty"><?=rft_icon('bell',40)?><h2 class="h-card">No alerts yet</h2><p>They show up here as customers write and teammates hand conversations to you.</p></div>
<?php else:?>
<ul class="alerts">
    <?php foreach($alerts as $a):?>
    <li class="<?=$a->ID>$seen?'new':''?>"><?=rft_alert_icon((string)rf_meta($a,'kind'))?><a href="<?=esc_url(rft_alert_link($a))?>"><?=esc_html(rf_name($a->ID))?></a><small><?=esc_html(rf_ago($a->post_date))?></small></li>
    <?php endforeach?>
</ul>
<?php endif?>
