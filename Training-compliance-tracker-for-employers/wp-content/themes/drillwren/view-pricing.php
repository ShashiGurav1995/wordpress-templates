<?php defined('ABSPATH') || exit;
$rows=[
    ['People tracked',fn($p)=>$p['people']?number_format($p['people']):'Unlimited'],
    ['Staff logins (owners, admins, managers)',fn($p)=>$p['seats']?:'Unlimited'],
    ['Employee logins',fn($p)=>$p['self']?'Free, unlimited':false],
    ['Required courses',fn($p)=>$p['courses']?:'Unlimited'],
    ['Sites',fn($p)=>$p['sites']?:'Unlimited'],
    ['Certificate storage and checks',fn($p)=>true],
    ['Expiry alerts in the app',fn($p)=>true],
    ['Email reminders before expiry',fn($p)=>$p['remind']],
    ['Training sessions with seat booking',fn($p)=>$p['sessions']],
    ['Training passport links',fn($p)=>$p['passport']],
    ['Audit CSV export',fn($p)=>$p['csv']],
    ['Your own warning window',fn($p)=>$p['custom']?'7 to 120 days':'30 days'],
    ['Printable audit report in your color',fn($p)=>$p['custom']],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow"><?=dwt_icon('tag',16)?>Pricing</p>
        <h1 class="h-page">Training compliance pricing that doesn't grow with every new hire</h1>
        <p class="lead">One flat price for the workspace. Employee logins are free on every paid plan, so you can give the whole crew access without counting seats.</p>
        <?php dwt_cycle_toggle()?>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php dwt_plan_cards()?>
        <p class="center small-print">Prices in US dollars, before any sales tax. Yearly prices are billed as one payment.</p>
    </div>
</section>

<section class="section finder-sec">
    <div class="wrap">
        <div class="finder" data-finder>
            <div class="finder-q">
                <h2 class="h-sec">Which plan fits?</h2>
                <label>People you need to track: <b data-f-out="people">20</b><input type="range" min="1" max="400" value="20" data-f="people"></label>
                <label>Staff who manage training: <b data-f-out="seats">3</b><input type="range" min="1" max="50" value="3" data-f="seats"></label>
                <label>Sites or locations: <b data-f-out="sites">1</b><input type="range" min="1" max="12" value="1" data-f="sites"></label>
                <fieldset><legend>You also want</legend>
                    <label class="check"><input type="checkbox" data-f="sessions"> To schedule training sessions and book seats</label>
                    <label class="check"><input type="checkbox" data-f="self"> Employees to log in and upload their own certificates</label>
                    <label class="check"><input type="checkbox" data-f="passport"> Passport links for clients and inspectors</label>
                    <label class="check"><input type="checkbox" data-f="custom"> A warning window longer than 30 days</label>
                </fieldset>
            </div>
            <div class="finder-a">
                <p>You need</p>
                <p class="f-plan" data-f-plan>Team</p>
                <p data-f-price>$49 a month for the workspace</p>
                <a class="btn primary big" href="<?=esc_url(dw_url('signup'))?>" data-f-cta>Start with Team</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2 class="h-sec center">Compare the plans</h2>
        <div class="table-wrap">
            <table class="compare-table plans-table">
                <thead><tr><th scope="col">Feature</th><?php foreach(DW_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($rows as [$label,$fn]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(DW_PLANS as $p):$v=$fn($p);?><td><?=is_bool($v)?dwt_check($v):esc_html((string)$v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section faq-sec">
    <div class="wrap narrow">
        <h2 class="h-sec center">Billing questions</h2>
        <?php dwt_faq()?>
        <p class="center actions"><a class="btn ghost" href="<?=esc_url(dw_url('book-a-demo'))?>"><?=dwt_icon('calendar-days',18)?>Talk it through on a demo</a></p>
    </div>
</section>
