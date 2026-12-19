<?php defined('ABSPATH') || exit;
$inv=tl_get('invoice',(int)get_query_var('tl_id'));
if(!$inv){ status_header(404); echo '<p class="empty-state">That invoice doesn\'t exist in this workspace. <a href="'.esc_url(tl_app_url('invoices')).'">Back to invoices</a></p>'; return; }
$st=tl_meta($inv,'status');
$cust=(int)tl_meta($inv,'customer');
$sub=(int)tl_meta($inv,'sub');
$unpaid=in_array($st,['open','failed','uncollectible'],true);
$manage=tl_can('sub.manage');
$events=array_reverse((array)get_post_meta($inv->ID,'_tl_event'));
?>
<div class="record">
    <header class="rec-head panel">
        <div class="rec-title">
            <span class="rec-ico i-<?=esc_attr($st)?>"><?=tlt_icon($st==='paid'?'circle-check':($st==='failed'?'triangle-alert':'receipt-text'),24)?></span>
            <div>
                <h2><span class="mono"><?=esc_html(tl_meta($inv,'number'))?></span> <?=tlt_inv_status($st)?></h2>
                <p><?=esc_html(tl_name($cust))?>, issued <?=esc_html(tl_date_label(tl_meta($inv,'issued'),'M j, Y'))?></p>
            </div>
        </div>
        <div class="rec-figs">
            <div><span>Total</span><b class="mono"><?=esc_html(tl_money(tl_meta($inv,'total')))?></b></div>
            <div><span>Attempts</span><b><?=(int)tl_meta($inv,'attempts')?></b></div>
        </div>
        <?php if($manage && $unpaid):?>
        <div class="rec-actions">
            <?php if($st!=='uncollectible'):?><form method="post"><?php tlt_nonce('invoice_retry')?><input type="hidden" name="inv_id" value="<?=(int)$inv->ID?>"><button class="btn primary" type="submit"><?=tlt_icon('refresh-cw',17)?>Retry payment now</button></form><?php endif?>
            <form method="post"><?php tlt_nonce('invoice_remind')?><input type="hidden" name="inv_id" value="<?=(int)$inv->ID?>"><button class="btn ghost" type="submit"><?=tlt_icon('send',17)?>Email pay link</button></form>
            <details class="more">
                <summary class="btn ghost"><?=tlt_icon('banknote',17)?>Mark paid</summary>
                <form method="post" class="pop stack">
                    <?php tlt_nonce('invoice_paid')?><input type="hidden" name="inv_id" value="<?=(int)$inv->ID?>">
                    <p>Use this when the customer paid another way, such as a bank transfer.</p>
                    <label class="field"><span>Note <em>Optional</em></span><input name="paid_note" placeholder="Bank transfer, ref 20931"></label>
                    <button class="btn primary" type="submit">Mark <?=esc_html(tl_money(tl_meta($inv,'total')))?> as paid</button>
                </form>
            </details>
            <?php if(tl_can('invoice.void')):?><form method="post" data-confirm="Void <?=esc_attr(tl_meta($inv,'number'))?>? The customer won't be asked to pay it."><?php tlt_nonce('invoice_void')?><input type="hidden" name="inv_id" value="<?=(int)$inv->ID?>"><button class="btn ghost danger" type="submit"><?=tlt_icon('ban',17)?>Void</button></form><?php endif?>
        </div>
        <?php endif?>
    </header>
    <?php foreach(['invoice_retry','invoice_remind','invoice_paid','invoice_void'] as $a)tlt_error($a)?>
    <?php if($st==='failed'):?><p class="banner bad"><?=tlt_icon('triangle-alert',19)?><span><?=esc_html(tl_meta($inv,'fail_reason'))?>. <?=tl_meta($inv,'next_retry')?'Next automatic try on '.esc_html(tl_date_label(tl_meta($inv,'next_retry'),'l, M j')).'.':(tl_dunning_on($org)?'No retries left.':'Automatic retries are off on this plan, so retry it yourself or send the pay link.')?></span></p><?php endif?>
    <div class="rec-grid">
        <section class="panel">
            <h2>Invoice</h2>
            <table class="lines">
                <thead><tr><th scope="col">Description</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Unit</th><th scope="col" class="num">Amount</th></tr></thead>
                <tbody>
                <?php foreach((array)tl_meta($inv,'lines') as $l):?><tr><td><?=esc_html($l['label'])?></td><td class="num"><?=(int)$l['qty']?></td><td class="num mono"><?=esc_html(tl_money($l['unit']))?></td><td class="num mono"><?=esc_html(tl_money($l['amount']))?></td></tr><?php endforeach?>
                </tbody>
                <tfoot>
                    <tr><td colspan="3">Subtotal</td><td class="num mono"><?=esc_html(tl_money(tl_meta($inv,'subtotal')))?></td></tr>
                    <tr><td colspan="3">Tax (<?=esc_html((float)tl_meta($inv,'tax_rate'))?>%)</td><td class="num mono"><?=esc_html(tl_money(tl_meta($inv,'tax')))?></td></tr>
                    <tr class="total"><td colspan="3">Total</td><td class="num mono"><?=esc_html(tl_money(tl_meta($inv,'total')))?></td></tr>
                </tfoot>
            </table>
            <?php if($unpaid || $st==='paid'):?>
            <div class="copy-row">
                <label class="field"><span>Customer's pay link</span><input readonly value="<?=esc_attr(tl_pay_link($inv))?>" data-copy-src></label>
                <button type="button" class="btn ghost" data-copy><?=tlt_icon('copy',17)?><span>Copy</span></button>
                <a class="btn ghost" href="<?=esc_url(tl_pay_link($inv))?>" target="_blank" rel="noopener"><?=tlt_icon('external-link',17)?>Open</a>
            </div>
            <?php endif?>
        </section>
        <aside class="rec-side">
            <section class="panel">
                <h2>Details</h2>
                <dl class="facts">
                    <div><dt>Customer</dt><dd><a href="<?=esc_url(tl_app_url('customers',0,['open'=>$cust]))?>"><?=esc_html(tl_name($cust))?></a></dd></div>
                    <div><dt>Subscription</dt><dd><?=$sub && get_post($sub)?'<a href="'.esc_url(tl_app_url('subscription',$sub)).'">'.esc_html(tl_meta($sub,'plan_name')).'</a>':'Deleted'?></dd></div>
                    <div><dt>Period</dt><dd><?php $p=(array)tl_meta($inv,'period'); echo esc_html(tl_date_label($p[0]??'','M j').' to '.tl_date_label($p[1]??'','M j, Y'))?></dd></div>
                    <div><dt>Due</dt><dd><?=esc_html(tl_date_label(tl_meta($inv,'due'),'M j, Y'))?></dd></div>
                    <?php if($st==='paid'):?><div><dt>Paid</dt><dd><?=esc_html(mysql2date('M j, Y',tl_meta($inv,'paid_at')))?>, <?=esc_html(['card'=>'by card','link'=>'through the pay link','manual'=>'recorded by hand'][tl_meta($inv,'paid_by')]??'')?></dd></div><?php endif?>
                </dl>
            </section>
            <section class="panel">
                <h2>History</h2>
                <ol class="timeline compact"><?php foreach($events as $e):?><li><time><?=esc_html(mysql2date('M j, g:i a',$e['t']))?></time><span><?=esc_html($e['text'])?></span></li><?php endforeach?></ol>
            </section>
        </aside>
    </div>
</div>
