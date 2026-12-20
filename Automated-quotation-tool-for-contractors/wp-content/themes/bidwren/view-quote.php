<?php defined('ABSPATH') || exit;
$q=bw_quote_by_token(get_query_var('bw_token'));
$org=$q?(int)bw_meta($q,'org'):0;
$team=$q && is_user_logged_in() && bw_org()===$org;
if(!$q || (bw_meta($q,'state')==='draft' && !$team))status_header(404);
$state=$q?bw_meta($q,'state'):'';
$open=$q && in_array($state,BW_OPEN,true) && bw_meta($q,'valid_until')>=bw_now()->format('Y-m-d');
$t=$q?bw_quote_totals($q):[];
$color=$org && bw_limit($org,'branding')?bw_oset($org,'color','#2354D3'):'#2354D3';
$dates=$open && bw_limit($org,'booking')?bw_start_dates($org,12):[];
$done=bw_query('done');
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($q?'Quote '.bw_meta($q,'number').' from '.bw_name($org):'Quote not found')?></title>
<?php wp_head()?>
</head>
<body class="view-quote" style="--brand:<?=esc_attr($color)?>">
<main class="cq" id="main">
<?php if(!$q || ($state==='draft' && !$team)):?>
    <section class="cq-card cq-empty">
        <h1>This quote link isn't active</h1>
        <p>The link may be mistyped, or the contractor hasn't sent the quote yet. Ask them to send it again.</p>
    </section>
<?php else:?>
    <?php if($team):?><p class="cq-preview"><?=bwt_icon('eye',17)?>You're previewing what your client sees. Your visits don't count as views. <a href="<?=esc_url(bw_app_url('quote',$q->ID))?>">Back to the quote</a></p><?php endif?>
    <header class="cq-head">
        <div>
            <p class="cq-company"><?=esc_html(bw_name($org))?></p>
            <p class="cq-contact"><?=esc_html(implode(', ',array_filter([bw_meta($org,'city'),bw_meta($org,'phone'),bw_meta($org,'license')])))?></p>
        </div>
        <?=bwt_status($state)?>
    </header>
    <?php if($done==='accepted' || ($state==='accepted' && !$team)):?>
    <section class="cq-banner ok" role="status">
        <span class="stamp" aria-hidden="true"><?=bwt_icon('circle-check',34)?></span>
        <div>
            <h1>Quote accepted. Thank you, <?=esc_html(bw_meta($q,'signer'))?>.</h1>
            <p><?php if(bw_meta($q,'start')):?>Work is booked to start <b><?=esc_html(bw_date_label(bw_meta($q,'start'),'l, F j'))?></b>. <?php endif?><?=esc_html(bw_name($org))?> will be in touch about the <?=esc_html(bw_money($t['deposit']))?> deposit.</p>
        </div>
    </section>
    <?php elseif($done==='declined' || $state==='declined'):?>
    <section class="cq-banner" role="status"><div><h1>You declined this quote</h1><p><?=esc_html(bw_name($org))?> has been told. If anything changes, ask them for an updated quote.</p></div></section>
    <?php elseif($done==='changes' || $state==='changes'):?>
    <section class="cq-banner" role="status"><div><h1>Your change request was sent</h1><p><?=esc_html(bw_name($org))?> will send an updated quote. You can still accept this one below.</p></div></section>
    <?php elseif(!$open && $state!=='accepted'):?>
    <section class="cq-banner warn" role="status"><div><h1>This quote has expired</h1><p>It was valid until <?=esc_html(bw_date_label(bw_meta($q,'valid_until'),'F j, Y'))?>. Prices may have changed; ask <?=esc_html(bw_name($org))?> for an updated quote.</p></div></section>
    <?php endif?>

    <article class="cq-card">
        <div class="cq-meta">
            <div><span>Quote</span><b><?=esc_html(bw_meta($q,'number'))?></b></div>
            <div><span>Prepared for</span><b><?=esc_html(bw_meta($q,'client'))?></b></div>
            <div><span>Job site</span><b><?=esc_html(bw_meta($q,'address')?:'To be confirmed')?></b></div>
            <div><span>Valid until</span><b><?=esc_html(bw_date_label(bw_meta($q,'valid_until'),'M j, Y'))?></b></div>
        </div>
        <h1 class="cq-job"><?=esc_html(bw_meta($q,'job'))?><?php if((float)bw_meta($q,'measure')):?> <span><?=esc_html(number_format((float)bw_meta($q,'measure')).' '.bw_meta($q,'unit'))?></span><?php endif?></h1>
        <table class="cq-lines">
            <thead><tr><th scope="col">Description</th><th scope="col">Qty</th><th scope="col">Rate</th><th scope="col">Amount</th></tr></thead>
            <tbody>
            <?php foreach((array)bw_meta($q,'lines') as $l):?>
                <tr><td><?=esc_html($l['label'])?></td><td><?=esc_html(rtrim(rtrim(number_format($l['qty'],2),'0'),'.').' '.$l['unit'])?></td><td><?=esc_html(bw_money($l['rate']))?></td><td><?=esc_html(bw_money(round($l['qty']*$l['rate'],2)))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>
        <dl class="cq-totals">
            <div><dt>Subtotal</dt><dd><?=esc_html(bw_money($t['subtotal']))?></dd></div>
            <?php if($t['discount']):?><div><dt>Discount</dt><dd>-<?=esc_html(bw_money($t['discount']))?></dd></div><?php endif?>
            <div><dt>Tax (<?=esc_html((float)bw_meta($q,'tax'))?>%)</dt><dd><?=esc_html(bw_money($t['tax']))?></dd></div>
            <div class="grand"><dt>Total</dt><dd><?=esc_html(bw_money($t['total']))?></dd></div>
            <?php if($t['deposit']):?><div class="dep"><dt>Deposit to book (<?=esc_html((float)bw_meta($q,'deposit'))?>%)</dt><dd><?=esc_html(bw_money($t['deposit']))?></dd></div><?php endif?>
        </dl>
        <?php if(bw_meta($q,'notes')):?><p class="cq-notes"><?=nl2br(esc_html(bw_meta($q,'notes')))?></p><?php endif?>
        <?php if(bw_meta($org,'terms')):?><details class="cq-terms"><summary>Terms</summary><p><?=nl2br(esc_html(bw_meta($org,'terms')))?></p></details><?php endif?>
    </article>

    <?php if($open && !$team):?>
    <section class="cq-card cq-respond">
        <form method="post" class="form accept" data-accept>
            <h2>Accept and sign</h2>
            <?php bwt_nonce('quote_accept'); bwt_error('quote_accept')?>
            <?php if($dates):?>
            <fieldset class="starts">
                <legend>Pick a start date</legend>
                <div class="start-grid">
                <?php foreach($dates as $i=>$d): $dd=bw_date($d);?>
                    <label class="day"><input type="radio" name="start_date" value="<?=esc_attr($d)?>" <?=checked(bw_old('start_date',$dates[0]),$d,false)?>><span><small><?=esc_html($dd->format('D'))?></small><b><?=esc_html($dd->format('j'))?></b><small><?=esc_html($dd->format('M'))?></small></span></label>
                <?php endforeach?>
                </div>
            </fieldset>
            <?php endif?>
            <label class="field"><span>Type your full name to sign</span><input name="signer" required autocomplete="name" class="sig-input" value="<?=esc_attr(bw_old('signer'))?>" data-sig></label>
            <p class="sig-preview" aria-hidden="true" data-sig-preview></p>
            <label class="check"><input type="checkbox" name="agree" value="1" required> I accept this quote of <?=esc_html(bw_money($t['total']))?> and its terms.</label>
            <button class="btn primary big wide brand" type="submit"><?=bwt_icon('pen-line',19)?>Accept and sign</button>
        </form>
        <div class="cq-other">
            <details <?=bw_error('quote_changes')?'open':''?>>
                <summary>Ask for changes</summary>
                <form method="post" class="form">
                    <?php bwt_nonce('quote_changes'); bwt_error('quote_changes')?>
                    <label class="field"><span>What should change?</span><textarea name="change_note" rows="3" required><?=esc_textarea(bw_old('change_note'))?></textarea></label>
                    <button class="btn ghost" type="submit">Send change request</button>
                </form>
            </details>
            <details>
                <summary>Decline this quote</summary>
                <form method="post" class="form">
                    <?php bwt_nonce('quote_decline'); bwt_error('quote_decline')?>
                    <label class="field"><span>Reason <em>Optional, helps the contractor</em></span><textarea name="reason" rows="2"></textarea></label>
                    <button class="btn ghost danger" type="submit">Decline quote</button>
                </form>
            </details>
        </div>
    </section>
    <?php endif?>
    <p class="cq-powered">Sent with <a href="<?=esc_url(home_url('/'))?>"><img src="<?=esc_url(bwt_asset('mark.svg'))?>" width="18" height="18" alt="">Bidwren</a></p>
<?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
