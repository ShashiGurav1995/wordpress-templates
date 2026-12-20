<?php defined('ABSPATH') || exit;
$notes=[
    ['Spreadsheet and manual invoices','Free and flexible, and fine for your first ten customers. It breaks when renewals land on different days, a card fails while you\'re on holiday, or two people edit the MRR tab at once.'],
    ['Your payment processor\'s billing add-on','Close to the money and good at charging cards. Reporting is often thin, team roles are coarse, and many add-ons charge a percentage of billed revenue on top of processing fees.'],
    ['Enterprise revenue platform','Powerful revenue recognition, quoting and approvals for companies with a finance department. Expect an implementation project, annual contracts and a price that assumes you\'re already large.'],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Compare subscription billing tools for startups</h1>
        <p class="lead">Most startups move through the same three options before billing settles down. Here is how they differ from Recurveil, by kind of tool rather than by brand.</p>
    </div>
</section>
<section class="sec tight">
    <div class="wrap">
        <div class="table-scroll">
        <table class="compare-table wide">
            <thead><tr><th scope="col"><span class="sr">Capability</span></th><?php foreach(TLT_COMPARE_COLS as $i=>$c):?><th scope="col" class="<?=$i===3?'us':''?>"><?=esc_html($c)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(TLT_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td class="<?=$i===3?'us':''?>"><?=tlt_check($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <p class="fine">"Partly" means the category usually covers it with limits or extra setup. Individual products vary, so check the ones you're considering.</p>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <h2 class="h-sec">When each option makes sense</h2>
        <div class="cards-3">
            <?php foreach($notes as [$h,$p]):?><article class="note-card"><h3><?=esc_html($h)?></h3><p><?=esc_html($p)?></p></article><?php endforeach?>
        </div>
        <article class="note-card us-card">
            <h3>Where Recurveil fits</h3>
            <p>You have paying customers on several plans, more than one person touches billing, and you want MRR, churn and failed payments handled without hiring for it. Recurveil sits on top of the payment provider you already use, at a flat price.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(tl_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(tl_url('pricing'))?>">See pricing</a></p>
        </article>
    </div>
</section>
