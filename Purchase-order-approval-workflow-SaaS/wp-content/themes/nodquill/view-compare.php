<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Compare purchase order approval tools</h1>
        <p class="lead">Small businesses usually approve purchases in one of three ways before they look for something like Nodquill. Here is how they compare. We describe categories, not named products, because every product in a category differs a little.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="table-scroll">
            <table class="ftable compare">
                <thead><tr><th scope="col">What you need</th><?php foreach(NQT_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===3?' class="us"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(NQT_COMPARE as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===3?' class="us"':''?>><?=nqt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section ledger">
    <div class="wrap cols3">
        <article>
            <h2 class="h-card"><?=nqt_icon('mail',20)?>Email and spreadsheets</h2>
            <p>Free and familiar. It works until two people approve the same order twice, or nobody approves it and it's bought anyway. There is no record of who agreed to what, and the PO spreadsheet is always a week behind.</p>
            <p><b>Good fit if</b> one person buys everything and nobody else needs to sign.</p>
        </article>
        <article>
            <h2 class="h-card"><?=nqt_icon('calculator',20)?>Accounting software purchase orders</h2>
            <p>Most small business accounting tools can create a purchase order and turn it into a bill. Approval is usually one person, or an add-on, and there's rarely a way for a requester to ask without a full accounting login.</p>
            <p><b>Good fit if</b> your bookkeeper raises every order and approval is informal.</p>
        </article>
        <article>
            <h2 class="h-card"><?=nqt_icon('building-2',20)?>Enterprise procurement suites</h2>
            <p>Catalogs, sourcing events, contract management and deep ERP links. They do everything Nodquill does and much more, with an implementation project and pricing to match.</p>
            <p><b>Good fit if</b> you have a procurement team and hundreds of approvers.</p>
        </article>
    </div>
</section>
<section class="section">
    <div class="wrap narrow">
        <h2 class="h-sec">Switching to Nodquill</h2>
        <ol class="steps-list">
            <li><b>Write down your limits.</b> Who approves what, from which amount. The <a href="<?=esc_url(nq_url('guides/purchase-approval-limits'))?>">approval matrix builder</a> helps.</li>
            <li><b>Create the workspace</b> and add those limits as steps. Add your departments and, on Team, their monthly budgets.</li>
            <li><b>Add your regular vendors</b> with their email and payment terms.</li>
            <li><b>Invite the team</b> with the right roles. Requesters only need an email address.</li>
            <li><b>Send the next order through Nodquill</b>, and keep the old spreadsheet read-only for history.</li>
        </ol>
        <p class="actions"><a class="btn primary" href="<?=esc_url(nq_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
