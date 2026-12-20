<?php defined('ABSPATH') || exit;
$rows=[
    ['Teammates',['3','15','60']],
    ['Purchase orders',['20 a month','Unlimited','Unlimited']],
    ['Approval steps',['1','Unlimited','Unlimited']],
    ['Rules by amount and department',[true,true,true]],
    ['No self-approval',[true,true,true]],
    ['Vendor order links and acknowledgement',[true,true,true]],
    ['Receiving and invoice check',[true,true,true]],
    ['Quotes and invoices attached',[true,true,true]],
    ['Monthly department budgets',[false,true,true]],
    ['Reminders for late approvals',[false,true,true]],
    ['CSV export with every approval',[false,true,true]],
    ['Out-of-office delegation',[false,false,true]],
    ['Your PO number prefix, terms and color',[false,false,true]],
    ['Approval deadline you set',[false,'24 hours fixed',true]],
];
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Pricing for purchase order approvals</h1>
        <p class="lead">One flat price for the workspace, never per seat. Every plan starts with a 14-day trial of Team, no card needed.</p>
        <?php nqt_cycle_toggle()?>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <?php nqt_plan_cards()?>
    </div>
</section>
<section class="section ledger">
    <div class="wrap finder-grid">
        <div>
            <h2 class="h-sec">Which plan fits?</h2>
            <p class="lead">Move the sliders to match your team. The plan updates as you go.</p>
        </div>
        <div class="finder" data-finder>
            <label>People who raise or approve orders <output data-f-out="seats">4</output><input type="range" min="1" max="60" value="4" data-f="seats"></label>
            <label>Purchase orders a month <output data-f-out="pos">30</output><input type="range" min="1" max="300" value="30" data-f="pos"></label>
            <label class="check"><input type="checkbox" data-f="steps"> More than one approval step, such as a department head and then finance</label>
            <label class="check"><input type="checkbox" data-f="budgets"> Monthly budgets for each department</label>
            <label class="check"><input type="checkbox" data-f="delegate"> Approvers hand off approvals during time off</label>
            <div class="finder-out">
                <p><span>Your plan</span><b data-f-plan>Team</b></p>
                <p data-f-price>$39 a month for the workspace</p>
                <a class="btn primary" href="<?=esc_url(nq_url('signup'))?>" data-f-cta>Start with Team</a>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <h2 class="h-sec">Every feature, plan by plan</h2>
        <div class="table-scroll">
            <table class="ftable">
                <thead><tr><th scope="col">Feature</th><?php foreach(NQ_PLANS as $p):?><th scope="col"><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach($rows as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $v):?><td><?=is_string($v)?esc_html($v):nqt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section ledger">
    <div class="wrap narrow">
        <h2 class="h-sec">Billing questions</h2>
        <?php nqt_faq()?>
    </div>
</section>
<section class="cta">
    <div class="wrap cta-row">
        <h2 class="h-sec">Rather talk it through first?</h2>
        <p class="actions"><a class="btn canary big" href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a> <a class="btn ghost-light big" href="<?=esc_url(nq_url('signup'))?>">Start free</a></p>
    </div>
</section>
