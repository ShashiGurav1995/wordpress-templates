<?php defined('ABSPATH') || exit;
$seen=(int)get_user_meta($uid,'lw_seen_alert',true);
$tab=lw_query('tab');
$tabs=[''=>'All','unread'=>'Unread','expiring'=>'Expiring','upload'=>'Uploads and renewals','team'=>'Team and billing'];
$groups=['expiring'=>['expiring','expired','overdue'],'upload'=>['upload','renewed','assigned'],'team'=>['team','billing','import']];
$all=lw_alerts($org,$uid,120);
$list=array_filter($all,function($a) use($tab,$seen,$groups){
    if($tab==='unread')return $a->ID>$seen;
    if(isset($groups[$tab]))return in_array(lw_meta($a,'kind'),$groups[$tab],true);
    return true;
});
$by=[];
foreach($list as $a){
    $d=get_post_time('Y-m-d',false,$a);
    $label=$d===lw_today()?'Today':($d===lw_now()->modify('-1 day')->format('Y-m-d')?'Yesterday':lw_date_label($d,'l, F j'));
    $by[$label][]=$a;
}
?>
<div class="page-head">
    <div><h1 class="h-app">Alerts</h1><p class="sub"><?=$unread?$unread.' unread':'You\'re all caught up'?>. Reminders, uploads, renewals and changes to the team.</p></div>
    <?php if($unread):?><form method="post"><?php lwt_nonce('alerts_read')?><button class="btn ghost" type="submit"><?=lwt_icon('check-check',17)?>Mark all as read</button></form><?php endif?>
</div>
<nav class="tabs-line" aria-label="Filter alerts">
    <?php foreach($tabs as $k=>$l):?><a href="<?=esc_url(lw_app_url('alerts',0,['tab'=>$k]))?>" <?=$tab===$k?'aria-current="page"':''?>><?=esc_html($l)?><?=$k==='unread' && $unread?' <em class="count">'.$unread.'</em>':''?></a><?php endforeach?>
</nav>
<?php if(!$list):?>
    <div class="empty big"><?=lwt_icon('inbox',40)?><h2 class="h-panel">Nothing here</h2><p>When a reminder goes out, a holder uploads a renewal or someone joins the team, it shows up here.</p></div>
<?php else:?>
<div class="inbox">
    <?php foreach($by as $day=>$items):?>
    <h2 class="day-h"><?=esc_html($day)?></h2>
    <ul class="inbox-list">
        <?php foreach($items as $i=>$a):?>
        <li class="<?=$a->ID>$seen?'unread':''?>" style="--i:<?=min($i,10)?>">
            <?=lwt_alert_icon(lw_meta($a,'kind'))?>
            <a href="<?=esc_url(lwt_alert_link($a))?>"><?=esc_html(lw_name($a->ID))?></a>
            <time datetime="<?=esc_attr(get_post_time('c',true,$a))?>"><?=esc_html(get_post_time('g:i a',false,$a))?></time>
        </li>
        <?php endforeach?>
    </ul>
    <?php endforeach?>
</div>
<?php endif?>
