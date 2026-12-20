<?php defined('ABSPATH') || exit;
$rows=[
    'Documents'=>[
        ['Active documents','25','500','Unlimited'],
        ['Teammates','2','10','50'],
        ['File attachments and version history',true,true,true],
        ['Board, timeline and search',true,true,true],
    ],
    'Reminders'=>[
        ['Reminder rules','2','Unlimited','Unlimited'],
        ['Email and in-app reminders',true,true,true],
        ['Reminders to the holder',false,true,true],
        ['Extra emails, such as your broker',false,true,true],
        ['Monday digest email for each teammate',false,false,true],
    ],
    'Renewals'=>[
        ['Assign a renewal with a due date',true,true,true],
        ['Holder upload links, no account needed',false,true,true],
        ['Your color and note on the holder page',false,false,true],
    ],
    'Team and data'=>[
        ['Owner, admin, manager and member roles',true,true,true],
        ['CSV import from your spreadsheet',false,true,true],
        ['CSV export for auditors and insurers',false,true,true],
        ['Support','Email','Email','Priority'],
    ],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow" data-reveal>Pricing</p>
        <h1 class="h-page"><?=lwt_words('Plans that grow with *what you track*')?></h1>
        <p class="lead" data-reveal>One flat price for the whole workspace, never per person. Every new workspace gets 14 days of Team, with no card needed.</p>
        <?php lwt_cycle_toggle()?>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php lwt_plan_cards()?>
        <p class="center small-print">Prices in US dollars, before any sales tax. Yearly plans are billed once for twelve months.</p>
    </div>
</section>

<section class="section finder-sec">
    <div class="wrap">
        <div class="finder" data-finder data-reveal>
            <div>
                <p class="eyebrow">Plan finder</p>
                <h2 class="h-sec small">Which plan fits?</h2>
                <p>Move the sliders. The plan that fits lights up above and here.</p>
            </div>
            <div class="finder-form">
                <label>Documents you track <output data-f-out="docs">40</output><input type="range" min="5" max="800" step="5" value="40" data-f="docs"></label>
                <label>People who need access <output data-f-out="seats">3</output><input type="range" min="1" max="60" value="3" data-f="seats"></label>
                <label class="tog"><input type="checkbox" data-f="holder" checked><span></span>Employees or subcontractors upload their own renewals</label>
                <label class="tog"><input type="checkbox" data-f="digest"><span></span>Everyone gets a Monday summary email</label>
            </div>
            <div class="finder-out" aria-live="polite">
                <span class="fo-label">We'd pick</span>
                <b data-f-plan>Team</b>
                <span data-f-price>$29 a month</span>
                <a class="btn primary" href="<?=esc_url(lw_url('signup',['plan'=>'team']))?>" data-f-cta>Start with Team</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <header class="sec-head" data-reveal><h2 class="h-sec">Compare every feature</h2></header>
        <div class="table-wrap" data-reveal>
            <table class="feat-table">
                <thead><tr><th scope="col"><span class="sr">Feature</span></th><?php foreach(LW_PLANS as $k=>$p):?><th scope="col" class="<?=$k==='team'?'hl':''?>"><?=esc_html($p['name'])?><small><?=$p['price']?'$'.esc_html(lwt_price($p['price'])).' a month':'Free'?></small></th><?php endforeach?></tr></thead>
                <?php foreach($rows as $group=>$items):?>
                <tbody>
                    <tr class="grp"><th scope="rowgroup" colspan="4"><?=esc_html($group)?></th></tr>
                    <?php foreach($items as $r):?>
                    <tr><th scope="row"><?=esc_html($r[0])?></th><?php for($c=1;$c<=3;$c++):?><td class="<?=$c===2?'hl':''?>"><?=is_bool($r[$c])?lwt_check($r[$c]):esc_html($r[$c])?></td><?php endfor?></tr>
                    <?php endforeach?>
                </tbody>
                <?php endforeach?>
            </table>
        </div>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <header class="sec-head" data-reveal><p class="eyebrow">Billing questions</p><h2 class="h-sec">Pricing FAQ</h2></header>
        <?php lwt_faq()?>
    </div>
</section>

<section class="cta-band">
    <div class="wrap cta-inner" data-reveal>
        <div class="cta-wren" aria-hidden="true"><?=lwt_mark(110,'hop')?></div>
        <div><h2 class="h-sec">More than 500 documents, or several sites?</h2><p>Book a call and we'll import your list with you and set up a rule for each location.</p></div>
        <p class="actions"><a class="btn coral big" href="<?=esc_url(lw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
