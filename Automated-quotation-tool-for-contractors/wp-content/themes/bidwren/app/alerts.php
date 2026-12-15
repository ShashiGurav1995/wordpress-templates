<?php defined('ABSPATH') || exit;
$seen=(int)get_user_meta($uid,'bw_seen_alert',true);
$alerts=bw_alerts($org,100);
$kinds=['viewed'=>'Opened','accepted'=>'Accepted','declined'=>'Declined','changes'=>'Changes','expiring'=>'Expiring','expired'=>'Expired','team'=>'Team','billing'=>'Billing'];
?>
<div class="list-head">
    <p class="muted"><?=(int)$unread?> unread. Alerts cover quote activity, expiry warnings, team changes and billing.</p>
    <?php if($unread):?><form method="post"><?php bwt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=bwt_icon('check',17)?>Mark all as read</button></form><?php endif?>
</div>
<section class="panel flush">
    <ul class="feed big">
    <?php foreach($alerts as $a): $k=bw_meta($a,'kind');?>
        <li class="k-<?=esc_attr($k)?><?=$a->ID>$seen?' unread':''?>">
            <?=bwt_alert_icon($k)?>
            <span class="feed-kind"><?=esc_html($kinds[$k]??'Alert')?></span>
            <?php if(bw_meta($a,'quote')):?><a href="<?=esc_url(bw_app_url('quote',bw_meta($a,'quote')))?>"><?=esc_html($a->post_title)?></a><?php else:?><span><?=esc_html($a->post_title)?></span><?php endif?>
            <time datetime="<?=esc_attr(mysql2date('c',$a->post_date))?>"><?=esc_html(mysql2date('M j, g:i a',$a->post_date))?></time>
        </li>
    <?php endforeach; if(!$alerts):?><li class="empty">No alerts yet. Send a quote and you'll see when the client opens it.</li><?php endif?>
    </ul>
</section>
