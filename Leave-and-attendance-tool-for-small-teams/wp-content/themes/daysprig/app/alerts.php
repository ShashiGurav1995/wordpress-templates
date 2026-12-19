<?php defined('ABSPATH') || exit;
$seen=(int)get_user_meta($uid,'ds_seen_alert',true);
$all=ds_alerts($org,$uid,60);
$kinds=['requested'=>'Requests','approved'=>'Decisions','declined'=>'Decisions','cancelled'=>'Requests','logged'=>'Requests','late'=>'Attendance','missed'=>'Attendance','timesheet'=>'Attendance','team'=>'Team','billing'=>'Billing'];
$groups=[];
$now=ds_now();
foreach($all as $a){
    $d=ds_date(substr($a->post_date,0,10));
    $diff=$d?(int)$now->setTime(0,0)->diff($d)->format('%a'):99;
    $g=$diff===0?'Today':($diff===1?'Yesterday':($diff<7?'This week':'Earlier'));
    $groups[$g][]=$a;
}
$unread=count(array_filter($all,fn($a)=>$a->ID>$seen));
?>
<div class="alerts-bar" data-reveal>
    <p class="muted"><?=$unread?'<b>'.(int)$unread.' unread</b> · ':''?>Showing the last <?=count($all)?> alerts you can see</p>
    <?php if($unread):?><form method="post"><?php dst_nonce('alerts_read')?><button class="btn sm ghost" type="submit"><?=dst_icon('check-check',16)?>Mark all as read</button></form><?php endif?>
</div>
<?php foreach($groups as $g=>$list):?>
<section class="card feed-group" data-reveal>
    <h2 class="mini-h"><?=esc_html($g)?></h2>
    <ul class="feed roomy" data-stagger>
    <?php foreach($list as $i=>$a): $k=ds_meta($a,'kind');?>
        <li class="k-<?=esc_attr($k)?><?=$a->ID>$seen?' unread':''?>" style="--i:<?=(int)$i?>">
            <?=dst_alert_icon($k)?>
            <span class="grow"><a href="<?=esc_url(dst_alert_link($a))?>"><?=esc_html(dst_alert_text($a))?></a><small><?=esc_html($kinds[$k]??'Workspace')?> · <?=esc_html(mysql2date('D M j, g:i a',$a->post_date))?></small></span>
            <time><?=esc_html(ds_ago($a->post_date))?></time>
        </li>
    <?php endforeach?>
    </ul>
</section>
<?php endforeach; if(!$all):?>
<div class="empty-state big" data-reveal><?=dst_icon('bell',40)?><h2>No alerts yet</h2><p>Requests, decisions, late clock-ins and plan changes show up here as they happen.</p></div>
<?php endif?>
