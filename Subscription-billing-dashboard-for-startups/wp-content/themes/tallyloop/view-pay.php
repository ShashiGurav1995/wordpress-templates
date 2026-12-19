<?php defined('ABSPATH') || exit;
$inv=tl_invoice_by_token(get_query_var('tl_token'));
if(!$inv){ status_header(404); }
$org=$inv?(int)tl_meta($inv,'org'):0;
$status=$inv?tl_meta($inv,'status'):'';
$color=$org && tl_limit($org,'branding')?tl_oset($org,'color','#0E766B'):'#0E766B';
$done=tl_query('done');
$payable=in_array($status,['open','failed','uncollectible'],true);
$cust=$inv?(int)tl_meta($inv,'customer'):0;
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($inv?'Invoice '.tl_meta($inv,'number').' from '.tl_name($org):'Invoice not found')?></title>
<?php wp_head()?>
</head>
<body class="pay-body" style="--brand:<?=esc_attr($color)?>">
<main class="pay-wrap">
<?php if(!$inv):?>
    <section class="pay-card"><h1>This invoice link doesn't work</h1><p>It may have been mistyped or replaced by a newer invoice. Ask the company that billed you for a fresh link.</p></section>
<?php else:?>
    <section class="pay-card<?=$status==='paid'?' is-paid':''?>" data-stamp>
        <header class="pay-head">
            <span class="pay-brand"><i></i><?=esc_html(tl_name($org))?></span>
            <span class="pay-num"><?=esc_html(tl_meta($inv,'number'))?></span>
        </header>
        <?php if($done==='paid'):?><p class="pay-note ok" role="status"><?=tlt_icon('circle-check',20)?>Payment received. Thank you, a receipt is on its way.</p>
        <?php elseif($done==='declined'):?><p class="pay-note bad" role="status"><?=tlt_icon('triangle-alert',20)?>The card was declined. Nothing was charged. Try again, or use a different card.</p><?php endif?>
        <?php tlt_error('pay_now'); tlt_error('pay_decline')?>
        <div class="pay-amount">
            <span><?=$status==='paid'?'Paid':($status==='void'?'Voided':'Amount due')?></span>
            <b><?=esc_html(tl_money(tl_meta($inv,'total')))?></b>
            <small><?=$status==='paid'?'Paid on '.esc_html(tl_date_label(substr((string)tl_meta($inv,'paid_at'),0,10),'F j, Y')):($payable?'Due '.esc_html(tl_date_label(tl_meta($inv,'due'),'F j, Y')):'')?></small>
        </div>
        <dl class="pay-meta">
            <div><dt>Billed to</dt><dd><?=esc_html(tl_name($cust))?><br><?=esc_html(tl_meta($cust,'email'))?></dd></div>
            <div><dt>From</dt><dd><?=esc_html(tl_name($org))?><?php if(tl_meta($org,'address')):?><br><?=nl2br(esc_html(tl_meta($org,'address')))?><?php endif?></dd></div>
            <div><dt>Issued</dt><dd><?=esc_html(tl_date_label(tl_meta($inv,'issued'),'M j, Y'))?></dd></div>
        </dl>
        <table class="pay-lines">
            <thead><tr><th scope="col">Description</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Amount</th></tr></thead>
            <tbody>
            <?php foreach((array)tl_meta($inv,'lines') as $l):?><tr><td><?=esc_html($l['label'])?></td><td class="num"><?=(int)$l['qty']?></td><td class="num"><?=esc_html(tl_money($l['amount']))?></td></tr><?php endforeach?>
            <tr class="sum"><td colspan="2">Tax (<?=esc_html(rtrim(rtrim(number_format((float)tl_meta($inv,'tax_rate'),2),'0'),'.'))?>%)</td><td class="num"><?=esc_html(tl_money(tl_meta($inv,'tax')))?></td></tr>
            <tr class="sum total"><td colspan="2">Total</td><td class="num"><?=esc_html(tl_money(tl_meta($inv,'total')))?></td></tr>
            </tbody>
        </table>
        <?php if($payable):?>
        <form method="post" class="pay-form">
            <?php tlt_nonce('pay_now')?>
            <button class="btn primary big block brand-btn" type="submit"><?=tlt_icon('credit-card',20)?>Pay <?=esc_html(tl_money(tl_meta($inv,'total')))?></button>
        </form>
        <div class="test-box">
            <p><?=tlt_icon('info',17)?><span><b>Test mode.</b> No card details are collected here and no money moves. The button above marks the invoice paid. A connected payment provider replaces it with its own secure checkout.</span></p>
            <form method="post"><?php tlt_nonce('pay_decline')?><button class="link-btn" type="submit">Simulate a declined card</button></form>
        </div>
        <?php endif?>
        <?php if(tl_limit($org,'branding') && tl_meta($org,'footer')):?><p class="pay-foot"><?=nl2br(esc_html(tl_meta($org,'footer')))?></p><?php endif?>
        <span class="stamp" aria-hidden="true">Paid</span>
    </section>
    <p class="pay-by">Billing by <a href="<?=esc_url(home_url('/'))?>"><img src="<?=esc_url(tlt_asset('mark.svg'))?>" width="18" height="18" alt="">Recurveil</a></p>
<?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
