<?php defined('ABSPATH') || exit;
$rows=[
    ['Teammates',fn($p)=>(string)$p['seats']],
    ['WhatsApp numbers',fn($p)=>(string)$p['numbers']],
    ['Inboxes',fn($p)=>$p['inboxes']?(string)$p['inboxes']:'Unlimited'],
    ['Quick replies',fn($p)=>$p['replies']?(string)$p['replies']:'Unlimited'],
    ['Message templates',fn($p)=>$p['templates']?(string)$p['templates']:'Unlimited'],
    ['Assignment, notes and @mentions',fn($p)=>true],
    ['24-hour window guard',fn($p)=>true],
    ['Contacts, opt-outs and blocking',fn($p)=>true],
    ['Four roles, including read-only viewers',fn($p)=>true],
    ['First-response targets and alerts',fn($p)=>$p['sla']],
    ['Business hours and away replies',fn($p)=>$p['hours']],
    ['Ratings after each conversation',fn($p)=>$p['csat']],
    ['Reports',fn($p)=>$p['reports']],
    ['CSV export',fn($p)=>$p['csv']],
    ['Automatic assignment by workload',fn($p)=>$p['auto']],
    ['Webhook for your WhatsApp provider',fn($p)=>$p['hook']],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Pricing</h1>
        <p class="lead">A flat price for the workspace, not per person. Start free, or try Growth for 14 days with no card.</p>
        <?php rft_cycle_toggle()?>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php rft_plan_cards()?>
        <p class="small-print center">Prices in US dollars, before tax. Charges for WhatsApp messages themselves come from Meta or your WhatsApp provider and aren't included.</p>
    </div>
</section>
<section class="section finder-sec">
    <div class="wrap">
        <div class="finder" data-finder>
            <div class="finder-in">
                <h2 class="h-card">Which plan fits?</h2>
                <label><span>People answering messages: <b data-f-out="seats">3</b></span><input type="range" min="1" max="40" value="3" data-f="seats"></label>
                <label><span>WhatsApp numbers: <b data-f-out="numbers">1</b></span><input type="range" min="1" max="6" value="1" data-f="numbers"></label>
                <label class="check"><input type="checkbox" data-f="reports"><span>We want response targets, ratings and reports</span></label>
                <label class="check"><input type="checkbox" data-f="auto"><span>New chats should be shared out automatically</span></label>
                <label class="check"><input type="checkbox" data-f="hook"><span>We have a WhatsApp provider to connect by webhook</span></label>
            </div>
            <div class="finder-out" aria-live="polite">
                <p>We'd suggest</p>
                <p class="finder-plan" data-f-plan>Starter</p>
                <p data-f-price>Free for up to 3 teammates</p>
                <a class="btn primary" href="<?=esc_url(rf_url('signup'))?>" data-f-cta>Start free</a>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <h2 class="h-sec">Every feature</h2>
        <div class="table-scroll">
            <table class="compare-t">
                <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(RF_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($rows as [$label,$fn]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(RF_PLANS as $p):$v=$fn($p);?><td><?=is_string($v)?esc_html($v):rft_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section faq-sec">
    <div class="wrap narrow">
        <h2 class="h-sec">Billing questions</h2>
        <?php rft_faq()?>
        <p class="center"><a class="btn ghost" href="<?=esc_url(rf_url('book-a-demo'))?>">Talk it through on a demo</a></p>
    </div>
</section>
