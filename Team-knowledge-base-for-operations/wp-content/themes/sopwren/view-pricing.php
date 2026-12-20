<?php defined('ABSPATH') || exit;
$rows=[
    ['Teammates',['5','25','100']],
    ['Documents',['50','Unlimited','Unlimited']],
    ['Spaces',['3','Unlimited','Unlimited']],
    ['Procedures, checklists, policies and reference pages',[true,true,true]],
    ['Review before publishing',[true,true,true]],
    ['Outdated flags from anyone',[true,true,true]],
    ['Review dates on every document',[true,true,true]],
    ['Version history',['Last 3 versions','Every version','Every version']],
    ['Read-and-sign with read reports',[false,true,true]],
    ['Email reminders to sign and to review',[false,true,true]],
    ['CSV export of the register and read reports',[false,true,true]],
    ['Share links for temps and contractors',[false,false,true]],
    ['Your brand color on shared pages',[false,false,true]],
    ['Priority support',[false,false,true]],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Pricing for an operations knowledge base</h1>
        <p class="lead">One flat price for the workspace, never per seat, so every shift worker can read and sign. Every new workspace starts with a 14-day trial of Team, no card needed.</p>
        <?php swt_cycle_toggle()?>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php swt_plan_cards()?>
    </div>
</section>
<section class="section tinted">
    <div class="wrap finder-grid">
        <div>
            <h2 class="h-sec">Which plan fits?</h2>
            <p class="lead">Move the sliders to match your team. The plan updates as you go.</p>
        </div>
        <div class="finder" data-finder>
            <label>People who read or write procedures <output data-f-out="seats">12</output><input type="range" min="1" max="100" value="12" data-f="seats"></label>
            <label>Documents you'll keep <output data-f-out="docs">40</output><input type="range" min="1" max="400" value="40" data-f="docs"></label>
            <label class="check"><input type="checkbox" data-f="reads"><span>People must sign that they read certain documents</span></label>
            <label class="check"><input type="checkbox" data-f="share"><span>Temps or contractors read documents without an account</span></label>
            <div class="finder-out">
                <p><span>Your plan</span><b data-f-plan>Team</b></p>
                <p data-f-price>$49 a month for the workspace</p>
                <a class="btn primary" href="<?=esc_url(sw_url('signup'))?>" data-f-cta>Start with Team</a>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <h2 class="h-sec">Every feature, plan by plan</h2>
        <div class="table-scroll">
            <table class="ftable">
                <thead><tr><th scope="col">Feature</th><?php foreach(SW_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($rows as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $v):?><td><?=is_string($v)?esc_html($v):swt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section tinted">
    <div class="wrap narrow">
        <h2 class="h-sec">Questions</h2>
        <?php swt_faq()?>
    </div>
</section>
<section class="cta">
    <div class="wrap cta-row">
        <h2 class="h-sec">Rather talk it through first?</h2>
        <p class="actions"><a class="btn primary big" href="<?=esc_url(sw_url('book-a-demo'))?>">Book a demo</a> <a class="btn ghost-light big" href="<?=esc_url(sw_url('signup'))?>">Start free</a></p>
    </div>
</section>
