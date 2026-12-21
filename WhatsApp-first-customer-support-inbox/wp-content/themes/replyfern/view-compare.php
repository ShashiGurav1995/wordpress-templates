<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Compare WhatsApp customer support tools</h1>
        <p class="lead">Most small businesses answer WhatsApp in one of three ways before they move to a shared inbox. Here's how they compare for a team, by category rather than by brand.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="table-scroll">
            <table class="compare-t wide">
                <thead><tr><th scope="col"><span class="sr">What you need</span></th><?php foreach(RFT_COMPARE_COLS as $i=>$c):?><th scope="col" class="<?=$i===3?'us':''?>"><?=esc_html($c)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(RFT_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td class="<?=$i===3?'us':''?>"><?=rft_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
        <p class="small-print">"Partly" means some tools in the category do it, or it needs add-ons or workarounds. Categories change; check any specific product yourself.</p>
    </div>
</section>
<section class="section">
    <div class="wrap compare-notes">
        <article>
            <h2 class="h-card"><?=rft_icon('smartphone',20)?>One shared phone with the WhatsApp Business app</h2>
            <p>Free and familiar, with labels, quick replies and a few linked devices. It works for one or two people. With more, nobody owns a chat, two people answer the same customer, and there are no templates once the 24-hour window closes.</p>
            <p><b>Move when</b> more than two people answer, or messages get missed on busy days.</p>
        </article>
        <article>
            <h2 class="h-card"><?=rft_icon('mail',20)?>Email-first helpdesks</h2>
            <p>Strong on assignment, targets and reports, with WhatsApp added as one more channel. The ticket model fits email better than chat: threads become tickets, the reply window is easy to miss, and the price is usually per agent.</p>
            <p><b>Fits when</b> most of your support is email and WhatsApp is a side channel.</p>
        </article>
        <article>
            <h2 class="h-card"><?=rft_icon('message-square',20)?>Website chat widget tools</h2>
            <p>Built for live chat on your site, often with bots and sales features. WhatsApp support varies a lot, and much of the price pays for features a salon or a plumber won't use.</p>
            <p><b>Fits when</b> most conversations start on your website.</p>
        </article>
        <article class="us">
            <h2 class="h-card"><?=rft_mark(24)?>Replyfern</h2>
            <p>A shared inbox built around how WhatsApp works: one thread per customer, the window on every chat, templates after it, opt-outs respected. Flat price per workspace, free for three people.</p>
            <p><b>Fits when</b> WhatsApp is where your customers talk to you.</p>
        </article>
    </div>
    <div class="wrap center"><p class="actions"><a class="btn primary big" href="<?=esc_url(rf_url('signup'))?>">Start free</a> <a class="btn ghost big" href="<?=esc_url(rf_url('pricing'))?>">See pricing</a></p></div>
</section>
