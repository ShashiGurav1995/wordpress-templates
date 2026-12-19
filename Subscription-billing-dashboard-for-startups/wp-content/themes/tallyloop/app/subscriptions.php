<?php defined('ABSPATH') || exit;
$all=tl_posts('sub',$org);
$status=tl_query('status');
$q=mb_strtolower(tl_query('q'));
$view=tl_query('view')==='board'?'board':'list';
$counts=array_fill_keys(array_keys(TL_SUB_STATES),0);
foreach($all as $s)$counts[tl_meta($s,'status')]=($counts[tl_meta($s,'status')]??0)+1;
$rows=array_filter($all,function($s)use($status,$q){
    if($status && tl_meta($s,'status')!==$status)return false;
    if($q && !str_contains(mb_strtolower(tl_name((int)tl_meta($s,'customer')).' '.tl_meta($s,'plan_name')),$q))return false;
    return true;
});
$mrr_of=fn($s)=>tl_meta($s,'interval')==='year'?tl_sub_amount($s)/12:tl_sub_amount($s);
?>
<div class="list-head">
    <form class="search" method="get" action="<?=esc_url(tl_app_url('subscriptions'))?>">
        <label><span class="sr">Search subscriptions</span><?=tlt_icon('search',18)?><input type="search" name="q" value="<?=esc_attr(tl_query('q'))?>" placeholder="Search by customer or plan"></label>
        <?php if($status):?><input type="hidden" name="status" value="<?=esc_attr($status)?>"><?php endif?>
        <input type="hidden" name="view" value="<?=esc_attr($view)?>">
    </form>
    <div class="seg-toggle" role="group" aria-label="Layout">
        <a href="<?=esc_url(tl_app_url('subscriptions',0,['status'=>$status,'q'=>tl_query('q')]))?>" <?=$view==='list'?'aria-current="true"':''?>><?=tlt_icon('list',17)?>List</a>
        <a href="<?=esc_url(tl_app_url('subscriptions',0,['view'=>'board','q'=>tl_query('q')]))?>" <?=$view==='board'?'aria-current="true"':''?>><?=tlt_icon('kanban-square',17)?>Board</a>
    </div>
    <?php if(tl_can('sub.manage')):?>
    <form method="post" class="run-form"><?php tlt_nonce('billing_run')?><button class="btn ghost" type="submit" title="Renew everything that's due today"><?=tlt_icon('refresh-cw',17)?>Run billing now</button></form>
    <?php endif?>
</div>
<?php tlt_error('billing_run')?>
<?php if($view==='list'):?>
<nav class="chips" aria-label="Filter by status">
    <a href="<?=esc_url(tl_app_url('subscriptions',0,['q'=>tl_query('q')]))?>" <?=!$status?'aria-current="true"':''?>>All <span><?=count($all)?></span></a>
    <?php foreach(TL_SUB_STATES as $k=>$label):?><a class="ch-<?=esc_attr($k)?>" href="<?=esc_url(tl_app_url('subscriptions',0,['status'=>$k,'q'=>tl_query('q')]))?>" <?=$status===$k?'aria-current="true"':''?>><?=esc_html($label)?> <span><?=(int)$counts[$k]?></span></a><?php endforeach?>
</nav>
<section class="panel flush">
<?php if($rows):?>
    <div class="table-scroll">
    <table class="data">
        <thead><tr><th scope="col">Customer</th><th scope="col">Plan</th><th scope="col" class="num">MRR</th><th scope="col">Status</th><th scope="col">Next renewal</th><th scope="col">Started</th></tr></thead>
        <tbody>
        <?php foreach($rows as $s): $st=tl_meta($s,'status');?>
            <tr>
                <td><a class="row-link" href="<?=esc_url(tl_app_url('subscription',$s->ID))?>"><b><?=esc_html(tl_name((int)tl_meta($s,'customer')))?></b></a></td>
                <td><?=esc_html(tl_meta($s,'plan_name'))?><small> x<?=(int)tl_meta($s,'qty')?><?=tl_meta($s,'discount')>0?', '.esc_html((float)tl_meta($s,'discount')).'% off':''?></small></td>
                <td class="num mono"><?=in_array($st,['active','past_due'],true)?esc_html(tl_money($mrr_of($s))):'<span class="muted">'.esc_html(tl_money(0)).'</span>'?></td>
                <td><?=tlt_status($st)?><?=tl_meta($s,'cancel_at_end')?' <small class="warn">cancels at period end</small>':''?></td>
                <td><?=in_array($st,['canceled','paused'],true)?'<span class="muted">None</span>':esc_html(tl_date_label(tl_meta($s,'period_end'),'M j, Y'))?></td>
                <td><?=esc_html(tl_date_label(tl_meta($s,'started'),'M j, Y'))?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
<?php else:?>
    <div class="empty-state">
        <?=tlt_icon('repeat',28)?>
        <p><?=$all?'No subscriptions match that filter.':'No subscriptions yet. Start one for your first customer and Tallyloop handles every renewal after it.'?></p>
        <?php if(!$all && tl_can('sub.manage')):?><a class="btn primary" href="<?=esc_url(tl_app_url('subscription'))?>"><?=tlt_icon('plus',18)?>New subscription</a><?php endif?>
    </div>
<?php endif?>
</section>
<?php else: $cut=tl_now()->modify('-30 days')->format('Y-m-d');?>
<div class="board full">
<?php foreach(TL_SUB_STATES as $state=>$label):
    $cards=array_filter($rows,fn($s)=>tl_meta($s,'status')===$state && ($state!=='canceled' || tl_meta($s,'canceled_at')>=$cut));
    $sum=array_sum(array_map(fn($s)=>in_array($state,['active','past_due'],true)?$mrr_of($s):0,$cards));?>
    <div class="col c-<?=esc_attr($state)?>">
        <h3><?=tlt_status($state)?><span><?=count($cards)?></span></h3>
        <p class="col-sum"><?=in_array($state,['active','past_due'],true)?esc_html(tl_money($sum,false)).' MRR':($state==='canceled'?'Last 30 days':'&nbsp;')?></p>
        <?php foreach($cards as $s):?>
        <a class="scard" href="<?=esc_url(tl_app_url('subscription',$s->ID))?>">
            <span class="sc-top"><b><?=esc_html(tl_name((int)tl_meta($s,'customer')))?></b><em><?=esc_html(tl_money($mrr_of($s),false))?>/mo</em></span>
            <span class="sc-plan"><?=esc_html(tl_meta($s,'plan_name').' x'.tl_meta($s,'qty'))?></span>
            <span class="sc-foot"><?=tlt_avatar(get_the_author_meta('display_name',$s->post_author),$s->post_author,20)?><?php
                if($state==='trialing')echo 'Trial ends '.esc_html(tl_date_label(tl_meta($s,'period_end')));
                elseif($state==='canceled')echo esc_html(tl_date_label(tl_meta($s,'canceled_at')));
                elseif($state==='paused')echo 'Since '.esc_html(tl_date_label(tl_meta($s,'paused_at')));
                else echo (tl_meta($s,'cancel_at_end')?'Cancels ':'Renews ').esc_html(tl_date_label(tl_meta($s,'period_end')));
            ?></span>
        </a>
        <?php endforeach; if(!$cards):?><p class="col-empty">Nothing here</p><?php endif?>
    </div>
<?php endforeach?>
</div>
<?php endif?>
