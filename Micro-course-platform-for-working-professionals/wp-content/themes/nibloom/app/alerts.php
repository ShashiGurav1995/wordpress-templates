<?php defined('ABSPATH') || exit;
$alerts=nb_alerts($uid,60);
$seen=(int)get_user_meta($uid,'nb_seen_alert',true);
$icons=['certificate'=>'award','finished'=>'party-popper','enrolled'=>'user-plus','sale'=>'banknote','refund'=>'undo-2','review'=>'star','reply'=>'message-circle','submitted'=>'notebook-pen','graded'=>'badge-check','revise'=>'undo-2',
    'hour'=>'calendar-clock','hour_cancel'=>'calendar-x','approved'=>'circle-check','returned'=>'pencil-line','review_queue'=>'shield-check','team'=>'users','assigned'=>'calendar-check','due'=>'hourglass','billing'=>'credit-card','quiz'=>'list-checks'];
?>
<div class="page-head"><div><h1 class="h-app">Notifications</h1><p class="muted">Course updates, marking, office hours and your team.</p></div>
<?php if($unread):?><form method="post"><?php nbt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=nbt_icon('check',17)?>Mark all as read</button></form><?php endif?></div>
<?php if(!$alerts):?><div class="empty big"><?=nbt_icon('bell',40)?><h2 class="h-sub">Nothing yet</h2><p>We'll tell you when work is marked, a booking changes or your team assigns a course.</p></div>
<?php else:?>
<ul class="alerts">
    <?php foreach($alerts as $a):$k=(string)nb_meta($a,'kind');?>
    <li class="<?=$a->ID>$seen?'new':''?>">
        <span class="a-ico a-<?=esc_attr($k)?>"><?=nbt_icon($icons[$k]??'bell',18)?></span>
        <a href="<?=esc_url((string)nb_meta($a,'link')?:nb_app_url())?>"><span><?=esc_html(nb_name($a->ID))?></span><small><?=esc_html(nb_ago($a->post_date))?></small></a>
    </li>
    <?php endforeach?>
</ul>
<?php endif?>
