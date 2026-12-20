<?php defined('ABSPATH') || exit;
$key=nqt_view()==='guide'?nqt_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Purchase order guides</h1>
        <p class="lead">Plain guides for owners and office managers who approve purchases. Each one comes with a free tool you can use without signing up.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap guide-list">
        <?php foreach(NQ_GUIDES as $slug=>$g):?>
        <a class="guide-card" href="<?=esc_url(nq_url('guides/'.$slug))?>">
            <span class="g-ico"><?=nqt_icon($g['icon'],24)?></span>
            <h2><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="g-tool"><?=nqt_icon('wrench',15)?><?=esc_html($g['tool'])?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=NQ_GUIDES[$key];
?>
<article class="guide">
    <header class="page-hero short">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(nq_url('guides'))?>">Guides</a><?=nqt_icon('chevron-right',14)?><span><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page"><?=esc_html($g['title'])?></h1>
            <p class="lead"><?=esc_html($g['desc'])?></p>
        </div>
    </header>
    <div class="wrap narrow prose">
<?php if($key==='purchase-approval-limits'):?>
        <p>An approval limit says how much someone may commit the business to without asking anyone else. Above it, the purchase needs a second signature. A small business usually needs two or three levels, not ten.</p>
        <h2>Start from who already decides</h2>
        <p>Write down who actually says yes today. In most businesses it looks like this:</p>
        <ul>
            <li><b>Small, routine purchases</b> such as supplies or a part for a repair: the person buying, with no approval.</li>
            <li><b>Department purchases</b>: the manager of that department, because they know whether it's needed.</li>
            <li><b>Larger purchases</b>: someone who knows the cash position, usually finance or a bookkeeper.</li>
            <li><b>Big commitments</b> such as equipment or a long contract: an owner.</li>
        </ul>
        <h2>Pick thresholds from your own orders</h2>
        <p>Look at last quarter's purchases and sort them by amount. Set the first threshold so that most routine orders fall under it and go straight through. If 70% of your orders are under $500, a $500 department-head threshold keeps approvers focused on the 30% that matter. Set the owner threshold at the level where a mistake would hurt the month's cash.</p>
        <p>Thresholds should apply to the order total, including tax and shipping, so splitting a delivery charge off doesn't move an order under a limit.</p>
        <h2>Separate the person who buys from the person who approves</h2>
        <p>The single most useful control is that nobody approves their own purchase. If the department head raises an order for their own department, the step should go to someone else. Nodquill does this automatically.</p>
        <h2>Watch for split orders</h2>
        <p>Two $450 orders to the same vendor on the same day may be one $900 purchase split to avoid an approval. Review orders just under each threshold once a month.</p>
        <section class="tool" data-matrix>
            <h2><?=nqt_icon('git-branch',22)?>Approval matrix builder</h2>
            <p>Add a row for each level. Then type an amount to see who would sign. Download the result as CSV to share it.</p>
            <div class="mx-rows" data-mx-rows></div>
            <button class="btn ghost small" type="button" data-mx-add><?=nqt_icon('plus',16)?>Add a level</button>
            <div class="mx-test">
                <label>Test an order total<span class="money-in"><span>$</span><input type="number" min="0" value="3200" data-mx-amount></span></label>
                <ol class="tryer-route" data-mx-route aria-live="polite"></ol>
            </div>
            <p class="actions"><button class="btn primary small" type="button" data-mx-csv><?=nqt_icon('download',16)?>Download as CSV</button></p>
        </section>
<?php elseif($key==='three-way-match'):?>
        <p>Three-way matching compares three documents before a bill is paid: the <b>purchase order</b> (what you agreed to buy, at what price), the <b>receipt</b> (what actually arrived) and the <b>vendor's invoice</b> (what you are being asked to pay). When all three agree, pay. When they don't, hold the bill and ask.</p>
        <h2>What it catches</h2>
        <ul>
            <li>Billing for items that were back-ordered or never arrived.</li>
            <li>A unit price higher than the one on the PO.</li>
            <li>The same invoice sent twice, or a second invoice for a delivery already paid.</li>
            <li>Extra charges nobody agreed to, such as a surprise freight line.</li>
        </ul>
        <h2>Set a tolerance</h2>
        <p>Small differences happen: rounding, a slightly different freight charge, a case swapped for a near equivalent. A tolerance lets them through without anyone stopping. Many small businesses use a percentage such as 2% or a fixed amount such as $25, whichever is smaller. Anything bigger is held for a person to look at.</p>
        <h2>Two-way and three-way</h2>
        <p>For services there is often no delivery to count. A two-way match compares only the PO and the invoice. For goods, always count what arrived: it's the step that finds most overbilling.</p>
        <section class="tool" data-match>
            <h2><?=nqt_icon('scale',22)?>Three-way match checker</h2>
            <p>Enter each line as it appears on the PO, the packing slip and the invoice. The checker flags any line outside your tolerance.</p>
            <label class="tol">Tolerance<span class="money-in"><input type="number" min="0" max="20" step="0.5" value="2" data-m-tol><span>%</span></span></label>
            <div class="table-scroll">
                <table class="m-table">
                    <thead><tr><th>Item</th><th>PO qty</th><th>PO price</th><th>Received qty</th><th>Invoiced qty</th><th>Invoiced price</th><th>Result</th><th><span class="sr">Remove</span></th></tr></thead>
                    <tbody data-m-rows></tbody>
                </table>
            </div>
            <button class="btn ghost small" type="button" data-m-add><?=nqt_icon('plus',16)?>Add a line</button>
            <p class="m-sum" data-m-sum aria-live="polite"></p>
        </section>
<?php else:?>
        <p>A purchase order is your written offer to buy: what, how many, at what price and on what terms. Once the vendor accepts it, it is the reference for the delivery and the invoice. It doesn't need to be complicated, but it does need to be complete.</p>
        <h2>The fields every purchase order needs</h2>
        <ul>
            <li><b>A unique PO number</b>, so the vendor can quote it on the invoice and packing slip.</li>
            <li><b>Date</b>, and the date you need the goods or service by.</li>
            <li><b>Your business name and billing address</b>, and the ship-to address if different.</li>
            <li><b>The vendor's name and address.</b></li>
            <li><b>Line items</b>: a description, SKU or part number if they have one, quantity, unit price and line total.</li>
            <li><b>Subtotal, sales tax, shipping and total.</b></li>
            <li><b>Payment terms</b>, such as Net 30.</li>
            <li><b>Who approved it.</b> Vendors may not care, but your auditor will.</li>
        </ul>
        <h2>Numbering</h2>
        <p>Use a simple running sequence with a short prefix, such as PO-1001, PO-1002. Never reuse a number, even for a cancelled order. If you have several locations, a prefix per location (PDX-1001) keeps them apart.</p>
        <h2>Send it before the work starts</h2>
        <p>A purchase order written after the invoice arrives is paperwork, not a control. Approve and send it first, then compare the delivery and the bill to it.</p>
        <section class="tool" data-pogen>
            <h2><?=nqt_icon('file-pen-line',22)?>Purchase order generator</h2>
            <p>Fill it in and print it or save it as PDF from your browser. Nothing is sent anywhere.</p>
            <div class="pg-form">
                <label>Your business<input data-pg="from" value="Your Business LLC"></label>
                <label>Vendor<input data-pg="to" value="Vendor name"></label>
                <label>PO number<input data-pg="no" value="PO-1001"></label>
                <label>Needed by<input type="date" data-pg="need"></label>
                <label>Payment terms<select data-pg="terms"><?php foreach(NQ_TERMS as $t):?><option<?=$t==='Net 30'?' selected':''?>><?=esc_html($t)?></option><?php endforeach?></select></label>
                <label>Sales tax %<input type="number" min="0" step="0.1" value="0" data-pg="tax"></label>
                <label>Shipping $<input type="number" min="0" step="1" value="0" data-pg="ship"></label>
            </div>
            <div class="table-scroll"><table class="m-table pg-lines"><thead><tr><th>Description</th><th>Qty</th><th>Unit price</th><th>Amount</th><th><span class="sr">Remove</span></th></tr></thead><tbody data-pg-rows></tbody></table></div>
            <button class="btn ghost small" type="button" data-pg-add><?=nqt_icon('plus',16)?>Add a line</button>
            <div class="pg-preview" data-pg-preview></div>
            <p class="actions"><button class="btn primary small" type="button" data-pg-print><?=nqt_icon('printer',16)?>Print or save as PDF</button></p>
        </section>
<?php endif?>
        <aside class="guide-cta">
            <h2>Do this without the spreadsheet</h2>
            <p>Nodquill routes each order to the right approvers, sends it to the vendor and checks the invoice against what arrived. Free for small teams.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(nq_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a></p>
        </aside>
        <nav class="more-guides" aria-label="More guides">
            <h2>More guides</h2>
            <?php foreach(NQ_GUIDES as $slug=>$o): if($slug===$key)continue;?><a href="<?=esc_url(nq_url('guides/'.$slug))?>"><?=nqt_icon($o['icon'],18)?><?=esc_html($o['title'])?></a><?php endforeach?>
        </nav>
    </div>
</article>
