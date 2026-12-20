<?php defined('ABSPATH') || exit;
$all=tl_posts('invoice',$org);
$status=tl_query('status');
$q=mb_strtolower(tl_query('q'));
$counts=array_fill_keys(array_keys(TL_INV_STATES),0);
$totals=array_fill_keys(array_keys(TL_INV_STATES),0.0);
foreach($all as $i){ $s=tl_meta($i,'status'); $counts[$s]=($counts[$s]??0)+1; $totals[$s]=($totals[$s]??0)+(float)tl_meta($i,'total'); }
$rows=array_filter($all,function($i)use($status,$q){
    if($status && tl_meta($i,'status')!==$status)return false;
    if($q && !str_contains(mb_strtolower(tl_meta($i,'number').' '.tl_name((int)tl_meta($i,'customer'))),$q))return false;
    return true;
});
$paid_month=array_sum(array_map(fn($i)=>(float)tl_meta($i,'total'),array_filter($all,fn($i)=>tl_meta($i,'status')==='paid' && substr((string)tl_meta($i,'paid_at'),0,7)===tl_now()->format('Y-m'))));
$can_export=tl_can('export');
$export_on=tl_limit($org,'export');
?>
<section class="kpi-row small">
    <div class="kpi"><span>Collected in <?=esc_html(tl_now()->format('F'))?></span><b class="mono"><?=esc_html(tl_money($paid_month))?></b></div>
    <div class="kpi"><span>Open, waiting on customers</span><b class="mono"><?=esc_html(tl_money($totals['open']))?></b><small><?=(int)$counts['open']?> invoices</small></div>
    <div class="kpi risk<?=$counts['failed']?' hot':''?>"><span>Payment failed, retrying</span><b class="mono"><?=esc_html(tl_money($totals['failed']))?></b><small><?=(int)$counts['failed']?> invoices</small></div>
    <div class="kpi"><span>Uncollectible</span><b class="mono"><?=esc_html(tl_money($totals['uncollectible']))?></b><small><?=(int)$counts['uncollectible']?> invoices</small></div>
</section>
<div class="list-head">
    <form class="search" method="get" action="<?=esc_url(tl_app_url('invoices'))?>">
        <label><span class="sr">Search invoices</span><?=tlt_icon('search',18)?><input type="search" name="q" value="<?=esc_attr(tl_query('q'))?>" placeholder="Search by number or customer"></label>
        <?php if($status):?><input type="hidden" name="status" value="<?=esc_attr($status)?>"><?php endif?>
    </form>
    <?php if($can_export):?>
        <?php if($export_on):?><a class="btn ghost" href="<?=esc_url(tl_app_url('export',0,['k'=>wp_create_nonce('tl_export')]))?>"><?=tlt_icon('download',17)?>Export CSV</a>
        <?php else:?><a class="btn ghost locked" href="<?=esc_url(tl_app_url('billing'))?>" title="CSV export is on Growth and Scale"><?=tlt_icon('lock',17)?>Export CSV</a><?php endif?>
    <?php endif?>
</div>
<?php if(tl_query('locked')==='export'):?><p class="banner warn"><?=tlt_icon('lock',19)?><span>CSV export is included in Growth and Scale. <a href="<?=esc_url(tl_app_url('billing'))?>">See plans</a></span></p><?php endif?>
<nav class="chips" aria-label="Filter by status">
    <a href="<?=esc_url(tl_app_url('invoices',0,['q'=>tl_query('q')]))?>" <?=!$status?'aria-current="true"':''?>>All <span><?=count($all)?></span></a>
    <?php foreach(TL_INV_STATES as $k=>$label):?><a class="ch-i-<?=esc_attr($k)?>" href="<?=esc_url(tl_app_url('invoices',0,['status'=>$k,'q'=>tl_query('q')]))?>" <?=$status===$k?'aria-current="true"':''?>><?=esc_html($label)?> <span><?=(int)$counts[$k]?></span></a><?php endforeach?>
</nav>
<section class="panel flush">
<?php if($rows):?>
    <div class="table-scroll"><table class="data">
        <thead><tr><th scope="col">Invoice</th><th scope="col">Customer</th><th scope="col">Issued</th><th scope="col" class="num">Total</th><th scope="col">Status</th><th scope="col">Next step</th></tr></thead>
        <tbody>
        <?php foreach(array_slice($rows,0,200) as $i): $s=tl_meta($i,'status');?>
            <tr>
                <td><a class="row-link mono" href="<?=esc_url(tl_app_url('invoice',$i->ID))?>"><?=esc_html(tl_meta($i,'number'))?></a></td>
                <td><?=esc_html(tl_name((int)tl_meta($i,'customer')))?></td>
                <td><?=esc_html(tl_date_label(tl_meta($i,'issued'),'M j, Y'))?></td>
                <td class="num mono"><?=esc_html(tl_money(tl_meta($i,'total')))?></td>
                <td><?=tlt_inv_status($s)?><?=tl_meta($i,'recovered')?' <small class="ok">recovered</small>':''?></td>
                <td class="muted"><?php
                    if($s==='failed')echo tl_meta($i,'next_retry')?'Retry '.esc_html(tl_date_label(tl_meta($i,'next_retry'),'D, M j')):'No retries left';
                    elseif($s==='open')echo 'Due '.esc_html(tl_date_label(tl_meta($i,'due'),'M j'));
                    elseif($s==='paid')echo 'Paid '.esc_html(tl_date_label(substr((string)tl_meta($i,'paid_at'),0,10),'M j'));
                    else echo 'None';
                ?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table></div>
<?php else:?>
    <div class="empty-state"><?=tlt_icon('receipt-text',28)?><p><?=$all?'No invoices match that filter.':'No invoices yet. The first one is issued when a subscription starts or a trial ends.'?></p></div>
<?php endif?>
</section>
