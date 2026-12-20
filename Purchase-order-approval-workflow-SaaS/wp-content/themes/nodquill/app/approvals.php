<?php defined('ABSPATH') || exit;
$queue=nq_approval_queue($org,$uid);
$signed=array_filter(nq_visible_pos($org,$uid,['numberposts'=>200]),fn($p)=>nq_acted($p,$uid));
$away=nq_delegate($uid);
$covering=[];
foreach(nq_members($org) as $m)if($m->ID!==$uid && nq_delegate($m->ID)===$uid)$covering[]=$m->display_name;
?>
<header class="app-head">
    <div><h1 class="h-app">Waiting for you</h1><p class="sub">Orders where it's your turn to sign, oldest first.</p></div>
</header>
<?php if($away):?><p class="notice warn"><?=nqt_icon('palmtree',18)?><span>You're marked away until <?=esc_html(nq_date_label(get_user_meta($uid,'nq_away_until',true),'M j'))?>. Your approvals go to <?=esc_html(nq_member_name($away))?>. <a href="<?=esc_url(nq_app_url('settings'))?>#profile">Change</a></span></p><?php endif?>
<?php if($covering):?><p class="notice ok"><?=nqt_icon('palmtree',18)?><span>You're covering for <?=esc_html(implode(' and ',$covering))?> while they're away.</span></p><?php endif?>
<?php if(!$queue):?>
    <div class="empty"><?=nqt_icon('stamp',40)?><h2 class="h-card">Nothing to sign</h2><p>When an order reaches a step you approve, it shows up here and you get an email.</p></div>
<?php else: usort($queue,fn($a,$b)=>strcmp((string)nq_meta($a,'submitted_at'),(string)nq_meta($b,'submitted_at')));?>
<ul class="queue">
    <?php foreach($queue as $p): $i=nq_current_step($p);$s=nq_chain($p)[$i];$w=nq_hours_since($s['since']?:(string)nq_meta($p,'submitted_at'));$note=nq_budget_note($org,(string)nq_meta($p,'dept'),nq_total($p));?>
    <li class="q-card">
        <a href="<?=esc_url(nq_app_url('order',$p->ID))?>">
            <span class="q-top"><b><?=esc_html(nq_number($p))?></b><span class="q-step"><?=esc_html($s['name'])?>, step <?=$i+1?> of <?=count(nq_chain($p))?></span><span class="q-wait<?=$w>=NQ_SLA_HOURS?' late':''?>"><?=nqt_icon('hourglass',14)?><?=esc_html(nq_duration($w))?></span></span>
            <span class="q-title"><?=esc_html(nq_name($p->ID))?></span>
            <span class="q-meta"><?=esc_html(nq_name((int)nq_meta($p,'vendor')))?>, <?=esc_html(nq_meta($p,'dept'))?>, from <?=esc_html(nq_member_name((int)nq_meta($p,'requester')))?></span>
            <span class="q-amt"><?=esc_html(nq_money(nq_total($p),true))?></span>
            <?php if($note):?><span class="q-warn"><?=nqt_icon('piggy-bank',14)?><?=esc_html($note)?></span><?php endif?>
        </a>
    </li>
    <?php endforeach?>
</ul>
<?php endif?>
<?php if($signed):?>
<section class="card">
    <header><h2 class="h-card"><?=nqt_icon('history',20)?>You signed recently</h2></header>
    <ul class="po-rows">
        <?php foreach(array_slice(array_values($signed),0,8) as $p):?>
        <li><a href="<?=esc_url(nq_app_url('order',$p->ID))?>"><span class="pr-main"><b><?=esc_html(nq_number($p))?></b> <?=esc_html(nq_name($p->ID))?><small><?=esc_html(nq_name((int)nq_meta($p,'vendor')))?></small></span><span class="pr-amt"><?=esc_html(nq_money(nq_total($p)))?><?=nqt_status($p)?></span></a></li>
        <?php endforeach?>
    </ul>
</section>
<?php endif?>
