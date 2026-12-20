<?php defined('ABSPATH') || exit;
$po=nq_vendor_po();
if(!$po)status_header(404);
$org=$po?(int)nq_meta($po,'org'):0;
$st=$po?nq_status($po):'';
$color=$org && nq_limit($org,'brand')?nq_oset($org,'color',NQ_COLORS[0]):NQ_COLORS[0];
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-vendor')?> style="--brand:<?=esc_attr($color)?>">
<main class="vendor-page">
<?php if(!$po):?>
    <section class="vendor-gone">
        <?=nqt_mark(56)?>
        <h1 class="h-page">This link no longer works</h1>
        <p>The order may have been replaced with a new link. Ask the business that sent it for a fresh one.</p>
    </section>
<?php else:
    $vendor=(int)nq_meta($po,'vendor');
    $lines=nq_lines($po);
    $sub=nq_subtotal_of($lines);
    $tax=(float)nq_meta($po,'tax');
    $ack=nq_meta($po,'ack');
    $done=nq_query('done');
    $approvers=array_filter(nq_chain($po),fn($s)=>$s['state']==='approved');?>
    <div class="vendor-bar no-print">
        <p><b><?=esc_html(nq_name($org))?></b> sent you a purchase order.</p>
        <button class="btn ghost small" type="button" data-print><?=nqt_icon('printer',16)?>Print or save as PDF</button>
    </div>
    <?php if($st==='cancelled'):?><p class="notice warn no-print"><?=nqt_icon('circle-x',18)?>This order was cancelled<?=nq_meta($po,'cancel_note')?': '.esc_html(nq_meta($po,'cancel_note')):''?>. Please don't ship it.</p><?php endif?>
    <?php if($done==='ack'):?><p class="notice ok no-print" role="status"><?=nqt_icon('circle-check',18)?>Thanks. <?=esc_html(nq_name($org))?> can see your acknowledgement.</p><?php endif?>
    <article class="po-doc">
        <header class="po-doc-head">
            <div>
                <p class="po-from"><?=esc_html(nq_name($org))?></p>
                <?php if(nq_meta($org,'address')):?><p class="addr"><?=nl2br(esc_html((string)nq_meta($org,'address')))?></p><?php endif?>
            </div>
            <div class="po-id">
                <h1>Purchase order</h1>
                <p class="po-no"><?=esc_html(nq_number($po))?></p>
                <p>Date <?=esc_html(nq_date_label((string)nq_meta($po,'issued_at'),'M j, Y'))?></p>
                <?php if(nq_meta($po,'needed_by')):?><p>Needed by <?=esc_html(nq_date_label(nq_meta($po,'needed_by'),'M j, Y'))?></p><?php endif?>
            </div>
        </header>
        <div class="po-parties">
            <div><h2>Vendor</h2><p><b><?=esc_html(nq_name($vendor))?></b><?php if(nq_meta($vendor,'address')):?><br><?=nl2br(esc_html((string)nq_meta($vendor,'address')))?><?php endif?></p></div>
            <div><h2>Ship to</h2><p><?=nl2br(esc_html((string)nq_meta($po,'ship_to')?:nq_name($org)))?></p></div>
            <div><h2>Terms</h2><p><?=esc_html(nq_meta($vendor,'terms')?:'As agreed')?></p></div>
        </div>
        <table class="po-lines">
            <thead><tr><th>Item</th><th>SKU</th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Amount</th></tr></thead>
            <tbody>
            <?php foreach($lines as $l):?>
                <tr><td><?=esc_html($l['desc'])?></td><td><?=esc_html($l['sku'])?></td><td class="num"><?=esc_html(rtrim(rtrim(number_format((float)$l['qty'],2),'0'),'.'))?></td><td class="num"><?=esc_html(nq_money($l['price'],true))?></td><td class="num"><?=esc_html(nq_money((float)$l['qty']*(float)$l['price'],true))?></td></tr>
            <?php endforeach?>
            </tbody>
            <tfoot>
                <tr><th colspan="4">Subtotal</th><td class="num"><?=esc_html(nq_money($sub,true))?></td></tr>
                <?php if($tax):?><tr><th colspan="4">Sales tax <?=esc_html($tax)?>%</th><td class="num"><?=esc_html(nq_money($sub*$tax/100,true))?></td></tr><?php endif?>
                <?php if((float)nq_meta($po,'shipping')):?><tr><th colspan="4">Shipping</th><td class="num"><?=esc_html(nq_money(nq_meta($po,'shipping'),true))?></td></tr><?php endif?>
                <tr class="grand"><th colspan="4">Total</th><td class="num"><?=esc_html(nq_money(nq_total($po),true))?></td></tr>
            </tfoot>
        </table>
        <?php if(nq_meta($po,'notes')):?><div class="po-notes"><h2>Notes</h2><p><?=nl2br(esc_html((string)nq_meta($po,'notes')))?></p></div><?php endif?>
        <?php if(nq_limit($org,'brand') && nq_meta($org,'terms_text')):?><div class="po-notes"><h2>Terms and conditions</h2><p><?=nl2br(esc_html((string)nq_meta($org,'terms_text')))?></p></div><?php endif?>
        <footer class="po-sign">
            <?php foreach($approvers as $s):?><p><span class="sig"><?=esc_html($s['sig'])?></span><small><?=esc_html($s['name'])?>, <?=esc_html(nq_date_label($s['at'],'M j, Y'))?></small></p><?php endforeach?>
            <?php if(!$approvers):?><p><small>Approved automatically under <?=esc_html(nq_name($org))?>'s approval limits.</small></p><?php endif?>
        </footer>
    </article>
    <section class="ack-box no-print">
        <?php if(is_array($ack)):?>
            <p class="ack-done"><?=nqt_icon('handshake',22)?><span><b>Acknowledged by <?=esc_html($ack['name'])?></b> on <?=esc_html(nq_date_label($ack['at'],'M j'))?>. Expected to ship <?=esc_html(nq_date_label($ack['ship'],'l, M j'))?>.</span></p>
        <?php elseif(in_array($st,['issued','partial'],true)):?>
            <h2 class="h-card">Acknowledge this order</h2>
            <p>Let <?=esc_html(nq_name($org))?> know you have it and when you expect to ship.</p>
            <form method="post" class="form ack-form">
                <?php nqt_nonce('vendor_ack')?><?php nqt_error('vendor_ack')?>
                <label>Your name<input name="ack_name" required autocomplete="name" value="<?=esc_attr(nq_old('ack_name'))?>"></label>
                <label>Expected ship date<input type="date" name="ship_date" required min="<?=esc_attr(nq_today())?>" value="<?=esc_attr(nq_old('ship_date'))?>"></label>
                <label class="full"><span>Note <small>Optional</small></span><textarea name="ack_note" rows="2"><?=esc_textarea(nq_old_text('ack_note'))?></textarea></label>
                <button class="btn primary" type="submit"><?=nqt_icon('handshake',18)?>Acknowledge order</button>
            </form>
        <?php endif?>
    </section>
    <p class="vendor-foot no-print">Sent with <?=nqt_mark(18)?> Nodquill purchase order approvals</p>
<?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
