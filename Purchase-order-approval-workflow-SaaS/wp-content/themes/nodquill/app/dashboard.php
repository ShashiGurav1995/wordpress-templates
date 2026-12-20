<?php defined('ABSPATH') || exit;
$all=nq_visible_pos($org,$uid);
$queue=nq_approval_queue($org,$uid);
$mine=array_values(array_filter($all,fn($p)=>(int)nq_meta($p,'requester')===$uid && in_array(nq_status($p),['draft','pending','changes','approved','issued','partial'],true)));
$pending=array_filter($all,fn($p)=>nq_status($p)==='pending');
$month=nq_month_key();
$approved_month=array_filter($all,fn($p)=>in_array(nq_status($p),NQ_COMMITTED,true) && nq_month_key((string)nq_meta($p,'approved_at'))===$month);
$times=[];
foreach($all as $p){
    $a=(string)nq_meta($p,'approved_at');$s=(string)nq_meta($p,'submitted_at');
    if($a && $s && nq_chain($p) && strtotime($a)>strtotime('-60 days'))$times[]=(strtotime($a)-strtotime($s))/3600;
}
$avg=$times?array_sum($times)/count($times):null;
$to_send=nq_can('po.issue')?array_filter($all,fn($p)=>nq_status($p)==='approved'):[];
$incoming=array_filter($all,fn($p)=>in_array(nq_status($p),['issued','partial'],true));
usort($incoming,fn($a,$b)=>strcmp((string)nq_meta($a,'needed_by')?:'9',(string)nq_meta($b,'needed_by')?:'9'));
$hour=(int)nq_now()->format('G');
$hello=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
$fresh=!nq_posts('po',$org,['fields'=>'ids','numberposts'=>1]);
?>
<header class="app-head">
    <div>
        <h1 class="h-app"><?=esc_html($hello.', '.strtok($user->display_name,' '))?></h1>
        <p class="sub"><?=esc_html(nq_now()->format('l, F j'))?>. <?=$queue?count($queue).' '.(count($queue)===1?'order is':'orders are').' waiting for your signature.':'Nothing is waiting for your signature.'?></p>
    </div>
    <?php if(nq_can('po.create')):?><a class="btn primary" href="<?=esc_url(nq_app_url('new'))?>"><?=nqt_icon('plus',18)?>New purchase order</a><?php endif?>
</header>

<?php if($fresh && nq_can('settings.edit')):
    $steps=[
        ['Add your first vendor','store',nq_app_url('vendor'),(bool)nq_vendors($org)],
        ['Check your approval rules','git-branch',nq_app_url('rules'),(bool)nq_meta($org,'rules_seen')],
        ['Set up departments'.(nq_limit($org,'budgets')?' and budgets':''),'piggy-bank',nq_app_url('budgets'),array_keys(nq_departments($org))!==array_keys(NQ_DEPARTMENTS)],
        ['Invite the people who buy and approve','user-plus',nq_app_url('team'),count(nq_members($org))>1 || nq_pending_invites($org)],
        ['Raise your first purchase order','receipt',nq_app_url('new'),false],
    ];
    $n=count(array_filter(array_column($steps,3)));?>
<section class="card setup">
    <header><h2 class="h-card">Set up <?=esc_html(nq_name($org))?></h2><span class="sub"><?=$n?> of <?=count($steps)?> done</span></header>
    <ol class="setup-list">
        <?php foreach($steps as [$t,$ic,$url,$ok]):?><li class="<?=$ok?'ok':''?>"><a href="<?=esc_url($url)?>"><span class="s-ico"><?=nqt_icon($ok?'check':$ic,18)?></span><?=esc_html($t)?><?=nqt_icon('chevron-right',16)?></a></li><?php endforeach?>
    </ol>
</section>
<?php endif?>

<section class="kpis">
    <a class="kpi<?=$queue?' hot':''?>" href="<?=esc_url(nq_app_url('approvals'))?>"><span>Waiting for you</span><b><?=count($queue)?></b><small><?=esc_html(nq_money(array_sum(array_map('nq_total',$queue))))?></small></a>
    <a class="kpi" href="<?=esc_url(nq_app_url('orders',0,['status'=>'pending']))?>"><span>In approval</span><b><?=count($pending)?></b><small><?=esc_html(nq_money(array_sum(array_map('nq_total',$pending))))?></small></a>
    <a class="kpi" href="<?=esc_url(nq_app_url('orders',0,['status'=>'approved']))?>"><span>Approved in <?=esc_html(nq_now()->format('F'))?></span><b><?=esc_html(nq_money(array_sum(array_map('nq_total',$approved_month))))?></b><small><?=count($approved_month)?> orders</small></a>
    <div class="kpi"><span>Average time to approve</span><b><?=$avg===null?'None yet':esc_html(nq_duration($avg))?></b><small>Last 60 days</small></div>
</section>

<div class="dash-grid">
    <div class="dash-main">
        <section class="card">
            <header><h2 class="h-card"><?=nqt_icon('stamp',20)?>Waiting for your signature</h2><a class="text-link" href="<?=esc_url(nq_app_url('approvals'))?>">All</a></header>
            <?php if(!$queue):?><p class="empty-line"><?=nqt_icon('circle-check',18)?>You're all caught up.</p><?php else:?>
            <ul class="po-rows">
                <?php foreach(array_slice($queue,0,5) as $p): $i=nq_current_step($p);$step=nq_chain($p)[$i];$waited=nq_hours_since($step['since']?:(string)nq_meta($p,'submitted_at'));?>
                <li><a href="<?=esc_url(nq_app_url('order',$p->ID))?>">
                    <span class="pr-main"><b><?=esc_html(nq_number($p))?></b> <?=esc_html(nq_name($p->ID))?><small><?=esc_html(nq_member_name((int)nq_meta($p,'requester')))?>, <?=esc_html(nq_meta($p,'dept'))?>, <?=esc_html($step['name'])?></small></span>
                    <span class="pr-amt"><?=esc_html(nq_money(nq_total($p)))?><small class="<?=$waited>=NQ_SLA_HOURS?'late':''?>">waiting <?=esc_html(nq_duration($waited))?></small></span>
                </a></li>
                <?php endforeach?>
            </ul>
            <?php endif?>
        </section>
        <?php if(nq_can('po.create')):?>
        <section class="card">
            <header><h2 class="h-card"><?=nqt_icon('receipt',20)?>Your requests</h2><a class="text-link" href="<?=esc_url(nq_app_url('orders',0,['mine'=>1]))?>">All of yours</a></header>
            <?php if(!$mine):?><p class="empty-line">No open requests. <a href="<?=esc_url(nq_app_url('new'))?>">Raise one</a>.</p><?php else:?>
            <ul class="po-rows">
                <?php foreach(array_slice($mine,0,6) as $p): $i=nq_current_step($p);?>
                <li><a href="<?=esc_url(nq_app_url('order',$p->ID))?>">
                    <span class="pr-main"><b><?=esc_html(nq_number($p))?></b> <?=esc_html(nq_name($p->ID))?><small><?=nq_status($p)==='pending' && $i!==null?'With '.esc_html(nq_who_label(nq_chain($p)[$i]['who'],$org,(string)nq_meta($p,'dept'))):esc_html(nq_name((int)nq_meta($p,'vendor')))?></small></span>
                    <span class="pr-amt"><?=esc_html(nq_money(nq_total($p)))?><?=nqt_status($p)?></span>
                </a></li>
                <?php endforeach?>
            </ul>
            <?php endif?>
        </section>
        <?php endif?>
        <?php if($to_send || $incoming):?>
        <section class="card">
            <header><h2 class="h-card"><?=nqt_icon('truck',20)?>Ready to send and on the way</h2></header>
            <ul class="po-rows">
                <?php foreach(array_slice(array_merge(array_values($to_send),$incoming),0,6) as $p): $need=(string)nq_meta($p,'needed_by');$d=nq_days_until($need);$ack=nq_meta($p,'ack');?>
                <li><a href="<?=esc_url(nq_app_url('order',$p->ID))?>">
                    <span class="pr-main"><b><?=esc_html(nq_number($p))?></b> <?=esc_html(nq_name($p->ID))?><small><?=esc_html(nq_name((int)nq_meta($p,'vendor')))?><?=is_array($ack)?', ships '.esc_html(nq_date_label($ack['ship'])):''?></small></span>
                    <span class="pr-amt"><?=nqt_status($p)?><?php if($need && nq_status($p)!=='approved'):?><small class="<?=$d!==null && $d<0?'late':''?>"><?=$d!==null && $d<0?'late, ':''?>needed <?=esc_html(nq_date_label($need))?></small><?php endif?></span>
                </a></li>
                <?php endforeach?>
            </ul>
        </section>
        <?php endif?>
    </div>
    <div class="dash-side">
        <section class="card">
            <header><h2 class="h-card"><?=nqt_icon('piggy-bank',20)?><?=esc_html(nq_now()->format('F'))?> budgets</h2><a class="text-link" href="<?=esc_url(nq_app_url('budgets'))?>">Details</a></header>
            <?php if(!nq_limit($org,'budgets')):?>
                <p class="sub">Monthly department budgets are on Team and Business.</p>
                <?php if(nq_can('billing.manage')):?><a class="btn ghost small" href="<?=esc_url(nq_app_url('billing'))?>">See plans</a><?php endif?>
            <?php else: $spend=nq_spend($org);?>
                <?php foreach(nq_departments($org) as $d=>$cfg): if((float)$cfg['budget']<=0)continue; $c=$spend[$d]['committed'];$pp=$spend[$d]['pending'];$b=(float)$cfg['budget'];?>
                <div class="bud">
                    <p><b><?=esc_html($d)?></b><span class="<?=$c>$b?'over':''?>"><?=esc_html(nq_money($c))?> of <?=esc_html(nq_money($b))?></span></p>
                    <div class="bud-bar" style="--c:<?=min(100,round($c/$b*100))?>%;--p:<?=min(100-min(100,round($c/$b*100)),round($pp/$b*100))?>%"><i class="c"></i><i class="p"></i></div>
                </div>
                <?php endforeach?>
                <p class="bud-key"><span class="k-c"></span>Approved <span class="k-p"></span>In approval</p>
            <?php endif?>
        </section>
        <section class="card">
            <header><h2 class="h-card"><?=nqt_icon('bell',20)?>Recent activity</h2><a class="text-link" href="<?=esc_url(nq_app_url('alerts'))?>">All</a></header>
            <ul class="feed">
                <?php $alerts=nq_alerts($org,$uid,7);if(!$alerts):?><li class="sub">Activity shows up here as orders move.</li><?php endif?>
                <?php foreach($alerts as $a):?><li><?=nqt_alert_icon((string)nq_meta($a,'kind'))?><a href="<?=esc_url(nqt_alert_link($a))?>"><?=esc_html(nq_name($a->ID))?><small><?=esc_html(nq_ago($a->post_date))?></small></a></li><?php endforeach?>
            </ul>
        </section>
    </div>
</div>
