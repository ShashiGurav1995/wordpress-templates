<?php defined('ABSPATH') || exit;
$all=vf_alerts($org,$uid,60);
$labels=['invited'=>'Invites','opened'=>'Vendors','submitted'=>'Reviews','renewal'=>'Documents','ready'=>'Reviews','approved'=>'Decisions','changes'=>'Decisions','rejected'=>'Decisions',
    'expiring'=>'Documents','expired'=>'Documents','overdue'=>'Vendors','kickoff'=>'Kickoff calls','team'=>'Team','billing'=>'Billing'];
$groups=[];
$now=vf_now()->setTime(0,0);
foreach($all as $a){
    $d=vf_date(substr($a->post_date,0,10));
    $diff=$d?(int)$d->diff($now)->format('%a'):99;
    $g=$diff===0?'Today':($diff===1?'Yesterday':($diff<7?'This week':'Earlier'));
    $groups[$g][]=$a;
}
$unread=count(array_filter($all,fn($a)=>$a->ID>$seen));
?>
<div class="alerts-bar" data-reveal>
    <p class="muted"><?=$unread?'<b>'.(int)$unread.' unread</b> · ':''?>The last <?=count($all)?> alerts you can see</p>
    <?php if($unread):?><form method="post"><?php vft_nonce('alerts_read')?><button class="btn sm ghost" type="submit"><?=vft_icon('check-check',16)?>Mark all as read</button></form><?php endif?>
</div>
<?php foreach($groups as $g=>$list):?>
<section class="card feed-group" data-reveal>
    <h2 class="mini-h"><?=esc_html($g)?></h2>
    <ul class="feed roomy" data-stagger>
    <?php foreach($list as $i=>$a): $k=vf_meta($a,'kind');?>
        <li class="k-<?=esc_attr($k)?><?=$a->ID>$seen?' unread':''?>" style="--i:<?=(int)$i?>">
            <?=vft_alert_icon($k)?>
            <span class="grow"><a href="<?=esc_url(vft_alert_link($a))?>"><?=esc_html(vf_name($a->ID))?></a><small><?=esc_html($labels[$k]??'Workspace')?> · <?=esc_html(mysql2date('D M j, g:i a',$a->post_date))?></small></span>
            <time><?=esc_html(vf_ago($a->post_date))?></time>
        </li>
    <?php endforeach?>
    </ul>
</section>
<?php endforeach; if(!$all):?>
<div class="empty-state big" data-reveal><?=vft_icon('bell',40)?><h2>No alerts yet</h2><p>Opened portals, uploads, expiring documents and decisions show up here as they happen.</p></div>
<?php endif?>
