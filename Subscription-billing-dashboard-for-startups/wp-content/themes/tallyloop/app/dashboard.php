<?php defined('ABSPATH') || exit;
$now=tl_now();
$subs=tl_posts('sub',$org);
$mrr=tl_mrr($org);
$series=tl_mrr_series($org,12);
$vals=array_values($series);
$prev=$vals[count($vals)-2]??0;
$change=$prev>0?round(($mrr-$prev)/$prev*100,1):null;
$month_start=$now->modify('first day of this month')->setTime(0,0)->format('Y-m-d H:i:s');
$moves=tl_movements($org,$month_start,$now->format('Y-m-d H:i:s'));
$net_new=array_sum($moves);
$paying=[];$churned30=0;$trials=[];$renewals=[];
$cut30=$now->modify('-30 days')->format('Y-m-d');
$in14=$now->modify('+14 days')->format('Y-m-d');
foreach($subs as $s){
    $st=tl_meta($s,'status');
    if(in_array($st,['active','past_due'],true))$paying[(int)tl_meta($s,'customer')]=1;
    if($st==='canceled' && tl_meta($s,'canceled_at')>=$cut30)$churned30++;
    if($st==='trialing')$trials[]=$s;
    if($st==='active' && tl_meta($s,'period_end')<=$in14)$renewals[]=$s;
}
$paying_n=count($paying);
$churn=$paying_n+$churned30?round($churned30/($paying_n+$churned30)*100,1):null;
$arpa=$paying_n?$mrr/$paying_n:0;
$failed=tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'failed']]]);
$at_risk=array_sum(array_map(fn($i)=>(float)tl_meta($i,'total'),$failed));
$recovered=array_sum(array_map(fn($i)=>(float)tl_meta($i,'total'),tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_recovered','value'=>1],['key'=>'_tl_paid_at','value'=>$now->format('Y-m-01'),'compare'=>'>=']]])));
usort($trials,fn($a,$b)=>strcmp(tl_meta($a,'period_end'),tl_meta($b,'period_end')));
usort($renewals,fn($a,$b)=>strcmp(tl_meta($a,'period_end'),tl_meta($b,'period_end')));
$board=['trialing'=>[],'active'=>[],'past_due'=>[],'paused'=>[],'canceled'=>[]];
foreach($subs as $s){
    $st=tl_meta($s,'status');
    if($st==='canceled' && tl_meta($s,'canceled_at')<$cut30)continue;
    if(isset($board[$st]))$board[$st][]=$s;
}
usort($board['active'],fn($a,$b)=>(float)tl_meta($b,'mrr')<=>(float)tl_meta($a,'mrr'));
$plans=count(tl_posts('plan',$org,['fields'=>'ids']));
$checklist=[
    ['Check your plans and prices',$plans>0 && tl_query('done')!=='welcome',tl_app_url('plans')],
    ['Start your first subscription',(bool)$subs,tl_app_url('subscription')],
    ['Set your retry schedule',(bool)tl_meta($org,'automations_seen') || count($subs)>3,tl_app_url('automations')],
    ['Invite your team',count(tl_members($org))>1,tl_app_url('team')],
    ['Choose a Recurveil plan',tl_meta($org,'status')==='active',tl_app_url('billing')],
];
$todo=count(array_filter($checklist,fn($c)=>!$c[1]));
$first=strtok(wp_get_current_user()->display_name,' ');
[$line,$area,$pts]=tlt_line_path($vals,640,200,14);
$peak=max(1,max($vals));
$mv_max=max(1,max(array_map('abs',$moves)));
?>
<div class="dash">
    <div class="dash-hello">
        <h2>Good <?=esc_html((int)$now->format('G')<12?'morning':((int)$now->format('G')<17?'afternoon':'evening'))?>, <?=esc_html($first)?></h2>
        <p><?php if($failed):?><?=count($failed)?> failed payment<?=count($failed)===1?'':'s'?> being retried. <?php endif?><?=count($trials)?> trial<?=count($trials)===1?'':'s'?> running, <?=count($renewals)?> renewal<?=count($renewals)===1?'':'s'?> in the next two weeks.</p>
    </div>

    <?php if($todo>1):?>
    <section class="panel setup">
        <h2>Get set up <span><?=count($checklist)-$todo?> of <?=count($checklist)?> done</span></h2>
        <ol class="setup-list">
            <?php foreach($checklist as [$label,$isdone,$url]):?>
            <li class="<?=$isdone?'done':''?>"><a href="<?=esc_url($url)?>"><span class="tick"><?=tlt_icon('check',15)?></span><?=esc_html($label)?></a></li>
            <?php endforeach?>
        </ol>
    </section>
    <?php endif?>

    <section class="kpi-row" data-count-scope>
        <div class="kpi lead-kpi"><span>MRR</span><b data-count="<?=(int)round($mrr)?>" data-prefix="$"><?=esc_html(tl_money($mrr,false))?></b>
            <small class="<?=$change!==null && $change<0?'down':'up'?>"><?php if($change!==null):?><?=tlt_icon($change<0?'trending-down':'trending-up',15)?><?=esc_html(($change>=0?'+':'').$change.'%')?> since last month<?php else:?>ARR <?=esc_html(tl_money($mrr*12,false))?><?php endif?></small></div>
        <div class="kpi"><span>Net new MRR, <?=esc_html($now->format('F'))?></span><b data-count="<?=(int)round($net_new)?>" data-prefix="<?=$net_new<0?'-$':'$'?>" data-abs><?=esc_html(($net_new<0?'-':'').tl_money(abs($net_new),false))?></b><small>ARR <?=esc_html(tl_money($mrr*12,false))?></small></div>
        <div class="kpi"><span>Customer churn, 30 days</span><b><?=$churn!==null?esc_html($churn.'%'):'No data yet'?></b><small><?=(int)$churned30?> canceled of <?=(int)($paying_n+$churned30)?> <?=($paying_n+$churned30===1?'customer':'customers')?></small></div>
        <div class="kpi"><span>Average revenue per account</span><b data-count="<?=(int)round($arpa)?>" data-prefix="$"><?=esc_html(tl_money($arpa,false))?></b><small><?=(int)$paying_n?> paying <?=((int)$paying_n===1?'customer':'customers')?></small></div>
        <div class="kpi risk<?=$at_risk>0?' hot':''?>"><span>At risk from failed payments</span><b data-count="<?=(int)round($at_risk)?>" data-prefix="$"><?=esc_html(tl_money($at_risk,false))?></b><small><?=esc_html(tl_money($recovered,false))?> recovered this month</small></div>
    </section>

    <div class="dash-grid">
        <section class="panel chart-panel">
            <h2>MRR, last 12 months</h2>
            <figure class="mrr-chart" data-draw>
                <svg viewBox="0 0 640 200" preserveAspectRatio="none" role="img" aria-label="MRR by month: <?=esc_attr(implode(', ',array_map(fn($k,$v)=>date('M',strtotime($k.'-01')).' '.tl_money($v,false),array_keys($series),$vals)))?>">
                    <defs><linearGradient id="mrrfill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#7959ee" stop-opacity=".28"/><stop offset="1" stop-color="#7959ee" stop-opacity="0"/></linearGradient></defs>
                    <?php foreach([.25,.5,.75] as $g):?><line class="grid" x1="0" x2="640" y1="<?=round(14+(172)*$g,1)?>" y2="<?=round(14+(172)*$g,1)?>"/><?php endforeach?>
                    <path class="area" d="<?=esc_attr($area)?>" fill="url(#mrrfill)"/>
                    <path class="line" d="<?=esc_attr($line)?>" pathLength="1"/>
                    <?php foreach($pts as $i=>[$x,$y]):?><circle class="pt" cx="<?=$x?>" cy="<?=$y?>" r="4" style="--i:<?=$i?>"><title><?=esc_html(date('F Y',strtotime(array_keys($series)[$i].'-01')).': '.tl_money($vals[$i],false))?></title></circle><?php endforeach?>
                </svg>
                <figcaption class="x-axis"><?php foreach(array_keys($series) as $k):?><span><?=esc_html(date('M',strtotime($k.'-01')))?></span><?php endforeach?></figcaption>
                <span class="y-top"><?=esc_html(tl_money($peak,false))?></span>
            </figure>
        </section>
        <section class="panel">
            <h2>Why MRR moved in <?=esc_html($now->format('F'))?></h2>
            <ul class="moves">
                <?php foreach($moves as $k=>$v):?>
                <li class="mv-<?=esc_attr($k)?>"><span><?=esc_html(TL_MOVES[$k])?></span><i style="--w:<?=round(abs($v)/$mv_max*100)?>%"></i><b><?=esc_html(($v>0?'+':($v<0?'-':'')).tl_money(abs($v)))?></b></li>
                <?php endforeach?>
                <li class="mv-net"><span>Net new MRR</span><b><?=esc_html(($net_new>=0?'+':'-').tl_money(abs($net_new)))?></b></li>
            </ul>
        </section>
    </div>

    <div class="dash-grid three">
        <section class="panel">
            <h2>Failed payments <a href="<?=esc_url(tl_app_url('invoices',0,['status'=>'failed']))?>">See all</a></h2>
            <?php if($failed):?>
            <ul class="mini-list">
                <?php foreach(array_slice($failed,0,5) as $inv):?>
                <li><a href="<?=esc_url(tl_app_url('invoice',$inv->ID))?>"><span class="ml-ico bad"><?=tlt_icon('triangle-alert',16)?></span><span><b><?=esc_html(tl_name((int)tl_meta($inv,'customer')))?></b><?=tl_meta($inv,'next_retry')?'Retry '.esc_html(tl_date_label(tl_meta($inv,'next_retry'),'D, M j')).', try '.((int)tl_meta($inv,'attempts')+1):'No retries scheduled'?></span><em><?=esc_html(tl_money(tl_meta($inv,'total')))?></em></a></li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty"><?=tlt_icon('circle-check',18)?>No failed payments. Nice.</p><?php endif?>
        </section>
        <section class="panel">
            <h2>Trials ending</h2>
            <?php if($trials):?>
            <ul class="mini-list">
                <?php foreach(array_slice($trials,0,5) as $s): $card=tl_meta((int)tl_meta($s,'customer'),'card');?>
                <li><a href="<?=esc_url(tl_app_url('subscription',$s->ID))?>"><span class="date-chip"><small><?=esc_html(tl_date_label(tl_meta($s,'period_end'),'M'))?></small><b><?=esc_html(tl_date_label(tl_meta($s,'period_end'),'j'))?></b></span><span><b><?=esc_html(tl_name((int)tl_meta($s,'customer')))?></b><?=$card==='ok'?'Card on file':'No card yet'?></span><em><?=esc_html(tl_money(tl_sub_amount($s),false))?></em></a></li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty">Subscriptions started with a trial show up here.</p><?php endif?>
        </section>
        <section class="panel">
            <h2>Renewing in 14 days</h2>
            <?php if($renewals):?>
            <ul class="mini-list">
                <?php foreach(array_slice($renewals,0,5) as $s):?>
                <li><a href="<?=esc_url(tl_app_url('subscription',$s->ID))?>"><span class="date-chip"><small><?=esc_html(tl_date_label(tl_meta($s,'period_end'),'M'))?></small><b><?=esc_html(tl_date_label(tl_meta($s,'period_end'),'j'))?></b></span><span><b><?=esc_html(tl_name((int)tl_meta($s,'customer')))?></b><?=esc_html(tl_meta($s,'plan_name'))?><?=tl_meta($s,'cancel_at_end')?', then cancels':''?></span><em><?=esc_html(tl_money(tl_sub_amount($s),false))?></em></a></li>
                <?php endforeach?>
            </ul>
            <?php else:?><p class="empty">Nothing renews in the next two weeks.</p><?php endif?>
        </section>
    </div>

    <section class="board-wrap">
        <h2 class="panel-title">Every subscription by status <a href="<?=esc_url(tl_app_url('subscriptions',0,['view'=>'board']))?>">Open the board</a></h2>
        <div class="board">
        <?php foreach($board as $state=>$cards):?>
            <div class="col c-<?=esc_attr($state)?>">
                <h3><?=tlt_status($state)?><span><?=count($cards)?></span></h3>
                <?php foreach(array_slice($cards,0,5) as $s):?>
                <a class="scard" href="<?=esc_url(tl_app_url('subscription',$s->ID))?>">
                    <span class="sc-top"><b><?=esc_html(tl_name((int)tl_meta($s,'customer')))?></b><em><?=esc_html(tl_money(tl_meta($s,'interval')==='year'?tl_sub_amount($s)/12:tl_sub_amount($s),false))?>/mo</em></span>
                    <span class="sc-plan"><?=esc_html(tl_meta($s,'plan_name').' x'.tl_meta($s,'qty'))?></span>
                    <span class="sc-foot"><?php
                        if($state==='trialing')echo tlt_icon('timer',14).'Trial ends '.esc_html(tl_date_label(tl_meta($s,'period_end')));
                        elseif($state==='past_due')echo tlt_icon('triangle-alert',14).'Payment failed';
                        elseif($state==='paused')echo tlt_icon('circle-pause',14).'Paused '.esc_html(tl_date_label(tl_meta($s,'paused_at')));
                        elseif($state==='canceled')echo tlt_icon('circle-x',14).esc_html(tl_meta($s,'involuntary')?'Failed payments':(tl_meta($s,'cancel_reason')?:'Canceled'));
                        else echo tlt_icon('calendar-clock',14).(tl_meta($s,'cancel_at_end')?'Cancels ':'Renews ').esc_html(tl_date_label(tl_meta($s,'period_end')));
                    ?></span>
                </a>
                <?php endforeach; if(count($cards)>5):?><a class="col-more" href="<?=esc_url(tl_app_url('subscriptions',0,['status'=>$state]))?>"><?=count($cards)-5?> more</a><?php endif; if(!$cards):?><p class="col-empty">Nothing here</p><?php endif?>
            </div>
        <?php endforeach?>
        </div>
    </section>

    <section class="panel">
        <h2>Latest alerts <a href="<?=esc_url(tl_app_url('alerts'))?>">See all</a></h2>
        <?php tlt_feed(tl_alerts($org,7),(int)get_user_meta($uid,'tl_seen_alert',true),'Start a subscription and you\'ll see renewals, failed payments and trials here.')?>
    </section>
</div>
