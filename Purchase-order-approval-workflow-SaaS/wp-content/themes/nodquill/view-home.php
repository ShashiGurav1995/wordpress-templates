<?php defined('ABSPATH') || exit;
$lines=[['Stainless half-barrel keg, Sankey D',24,128],['Keg caps, pack of 100',1,38],['Freight to Portland',1,180]];
$total=array_sum(array_map(fn($l)=>$l[1]*$l[2],$lines));
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="h-hero">Purchase orders, signed off by the right people.</h1>
            <p class="lead">Nodquill sends every purchase request through your approval rules by amount and department, checks it against the budget, then sends the order to the vendor and matches their invoice to what arrived.</p>
            <p class="actions">
                <a class="btn primary big" href="<?=esc_url(nq_url('signup'))?>">Start free</a>
                <a class="btn ghost big" href="<?=esc_url(nq_url('book-a-demo'))?>"><?=nqt_icon('calendar-check',18)?>Book a 25-minute demo</a>
            </p>
            <p class="small-print">Free for 3 teammates and 20 orders a month. No card needed.</p>
        </div>
        <div class="pad" data-hero>
            <span class="copy copy-pink" aria-hidden="true"></span><span class="copy copy-yellow" aria-hidden="true"></span>
            <article class="sheet" aria-label="Example purchase order moving through approval">
                <header class="sheet-head">
                    <div><small>Purchase order</small><b>PO-1042</b></div>
                    <span class="chip st-draft" data-chip>Draft</span>
                </header>
                <dl class="sheet-meta">
                    <div><dt>Vendor</dt><dd>Northwest Keg &amp; Cask</dd></div>
                    <div><dt>Department</dt><dd>Brewing</dd></div>
                    <div><dt>Requested by</dt><dd>Priya Natarajan</dd></div>
                </dl>
                <table class="sheet-lines">
                    <thead><tr><th>Item</th><th>Qty</th><th>Amount</th></tr></thead>
                    <tbody>
                    <?php foreach($lines as $i=>[$d,$q,$p]):?>
                        <tr class="ln" style="--i:<?=$i?>"><td><?=esc_html($d)?></td><td><?=$q?></td><td><?=esc_html(nq_money($q*$p))?></td></tr>
                    <?php endforeach?>
                    </tbody>
                    <tfoot><tr><th colspan="2">Total</th><td data-total="<?=$total?>"><?=esc_html(nq_money($total))?></td></tr></tfoot>
                </table>
                <div class="stamp" aria-hidden="true"><b>Approved</b><span><?=esc_html(nq_now()->format('M j, Y'))?></span></div>
                <p class="sheet-sent" aria-hidden="true"><?=nqt_icon('send',16)?>Sent to Northwest Keg &amp; Cask</p>
            </article>
            <aside class="slip" aria-label="Approval route">
                <h2>Routing</h2>
                <ol>
                    <li class="r1"><span class="r-dot"></span><div><b>Department head</b><small>From $500</small><span class="sig">Rosa Delgado</span></div></li>
                    <li class="r2"><span class="r-dot"></span><div><b>Finance review</b><small>From $2,500</small><span class="sig">Marcus Bell</span></div></li>
                    <li class="r3"><span class="r-dot"></span><div><b>Owner sign-off</b><small>From $10,000</small><em>Not needed under $10,000</em></div></li>
                </ol>
            </aside>
            <button class="replay" type="button" data-replay><?=nqt_icon('rotate-ccw',15)?>Play again</button>
        </div>
    </div>
</section>

<section class="band">
    <div class="wrap band-row">
        <p>Replaces</p>
        <ul>
            <li><?=nqt_icon('mail',18)?>“Can you OK this?” email threads</li>
            <li><?=nqt_icon('table',18)?>The PO spreadsheet nobody updates</li>
            <li><?=nqt_icon('notebook-pen',18)?>Carbon-copy PO pads in a drawer</li>
        </ul>
    </div>
</section>

<section class="section" id="how">
    <div class="wrap">
        <header class="sec-head">
            <h2 class="h-sec">From request to paid invoice in five steps</h2>
            <p class="lead">One purchase order, start to finish. Everyone sees where it is, and nobody approves their own.</p>
        </header>
        <div class="how" data-how>
            <ol class="how-steps">
                <li data-step="0"><span class="how-n">1</span><h3>Request</h3><p>Anyone on the team raises a request: the vendor, the department, line items with quantities and prices, and the quote attached. The form shows who will need to approve it before it's sent.</p></li>
                <li data-step="1"><span class="how-n">2</span><h3>Route</h3><p>Your rules decide the route. The department head from $500, finance from $2,500, an owner from $10,000, or whatever fits your business. Orders under every threshold go straight through.</p></li>
                <li data-step="2"><span class="how-n">3</span><h3>Approve</h3><p>Each approver gets an alert and an email, sees the budget left for the month, and signs with their name, sends it back with a note, or rejects it. Late approvals get a reminder.</p></li>
                <li data-step="3"><span class="how-n">4</span><h3>Send</h3><p>The approved order goes to the vendor as a private link. They open it, print it and acknowledge it with a ship date, without an account.</p></li>
                <li data-step="4"><span class="how-n">5</span><h3>Receive and match</h3><p>Whoever takes the delivery records what arrived. Finance enters the vendor's invoice, and Nodquill holds it if the bill doesn't match what was received.</p></li>
            </ol>
            <div class="how-stage" aria-hidden="true">
                <div class="screen on">
                    <p class="scr-title">New purchase order</p>
                    <div class="mini-field"><span>Vendor</span><b>Bridgetown Glassware</b></div>
                    <div class="mini-field"><span>Department</span><b>Taproom</b></div>
                    <div class="mini-lines"><p><span>Nonic pint glass, case of 24</span><b>8 × $74</b></p><p><span>Taster glass, case of 36</span><b>4 × $62</b></p><p><span>Etching, per glass</span><b>192 × $1.25</b></p></div>
                    <div class="mini-route"><small>This order will need</small><span class="tag"><?=nqt_icon('user-round-check',14)?>Rosa Delgado, Taproom head</span></div>
                </div>
                <div class="screen">
                    <p class="scr-title">Approval rules</p>
                    <ol class="mini-rules"><li><b>Department head</b><span>from $500</span></li><li><b>Finance review</b><span>from $2,500</span></li><li><b>Owner sign-off</b><span>from $10,000</span></li></ol>
                    <div class="mini-try"><span>$3,290 in Brewing</span><?=nqt_icon('arrow-right',16)?><b>Department head, then finance review</b></div>
                </div>
                <div class="screen">
                    <p class="scr-title">Waiting for you</p>
                    <div class="mini-approve">
                        <p><b>PO-1007</b> Pint glasses and tasters <span>$1,216</span></p>
                        <div class="meter"><i style="width:64%"></i></div><small>Taproom has used 64% of its $6,000 budget this month</small>
                        <p class="mini-sig">Rosa Delgado</p>
                        <div class="mini-btns"><span class="b-ok">Approve and sign</span><span>Send back</span></div>
                    </div>
                </div>
                <div class="screen">
                    <p class="scr-title">Vendor's view, no login</p>
                    <div class="mini-vendor"><b>Purchase order PO-1004</b><small>From Copperline Brewing Co.</small><p>Glycol chiller service visit, $1,995</p><span class="tag ok"><?=nqt_icon('handshake',14)?>Acknowledged, ships Thursday</span></div>
                </div>
                <div class="screen">
                    <p class="scr-title">Invoice check</p>
                    <table class="mini-match"><tr><th></th><th>Amount</th></tr><tr><td>Ordered</td><td>$2,232</td></tr><tr><td>Received</td><td>$2,232</td></tr><tr><td>Billed, INV-4423</td><td>$2,412.50</td></tr></table>
                    <span class="tag warn"><?=nqt_icon('scale',14)?>Held: $180.50 more than received</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section ledger" id="rules">
    <div class="wrap rules-grid">
        <div>
            <h2 class="h-sec">Your approval limits, written down once</h2>
            <p class="lead">Most small businesses already have rules. They just live in the owner's head. Type an amount and pick a department to see who signs with a typical set of steps.</p>
            <ul class="ticks">
                <li><?=nqt_icon('check',18)?>Steps by amount, for every department or just one</li>
                <li><?=nqt_icon('check',18)?>Approvers by name, by role, or the department's head</li>
                <li><?=nqt_icon('check',18)?>The requester never signs their own order</li>
            </ul>
            <a class="text-link" href="<?=esc_url(nq_url('guides/purchase-approval-limits'))?>">How to choose your limits<?=nqt_icon('arrow-right',16)?></a>
        </div>
        <div class="tryer" data-tryer>
            <div class="tryer-in">
                <label>Order total<span class="money-in"><span>$</span><input type="number" min="0" step="50" value="3290" data-t-amount inputmode="decimal"></span></label>
                <label>Department<select data-t-dept><option>Brewing</option><option>Taproom</option><option>Marketing</option><option>Facilities</option></select></label>
            </div>
            <input type="range" min="0" max="15000" step="50" value="3290" data-t-range aria-label="Order total">
            <ol class="tryer-route" data-t-route aria-live="polite"></ol>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap budget-grid">
        <div class="budget-board" aria-label="Example department budgets">
            <?php foreach([['Brewing',18000,12400,3290],['Taproom',6000,3850,1216],['Facilities',4000,1995,0],['Marketing',3000,2605,860]] as [$d,$b,$c,$p]):?>
            <div class="bud">
                <p><b><?=esc_html($d)?></b><span><?=esc_html(nq_money($c))?> of <?=esc_html(nq_money($b))?></span></p>
                <div class="bud-bar" style="--c:<?=round($c/$b*100)?>%;--p:<?=round($p/$b*100)?>%"><i class="c"></i><i class="p"></i></div>
            </div>
            <?php endforeach?>
            <p class="bud-key"><span class="k-c"></span>Approved <span class="k-p"></span>Waiting for approval</p>
        </div>
        <div>
            <h2 class="h-sec">Budgets checked before the signature, not after</h2>
            <p class="lead">Give each department a monthly budget. Approvers see what's left before they sign, and finance hears when an order would take a department over.</p>
        </div>
    </div>
</section>

<section class="section ledger">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">The controls an auditor asks about</h2></header>
        <ul class="features">
            <li><?=nqt_icon('user-round-check',22)?><div><h3>No self-approval</h3><p>The person who raised an order is never its approver. If they would be, owners and finance admins step in.</p></div></li>
            <li><?=nqt_icon('history',22)?><div><h3>Every decision on the record</h3><p>Who approved, when, with what note, and every edit, delivery and invoice. Export it all as CSV.</p></div></li>
            <li><?=nqt_icon('hourglass',22)?><div><h3>Reminders for late approvals</h3><p>An order that waits past the deadline nudges its approver, up to three times, a day apart.</p></div></li>
            <li><?=nqt_icon('palmtree',22)?><div><h3>Delegation for time off</h3><p>Approvers going on vacation hand their approvals to a teammate until the date they're back.</p></div></li>
            <li><?=nqt_icon('paperclip',22)?><div><h3>Quotes and invoices attached</h3><p>Files stay private to the workspace and open only for people who can see the order.</p></div></li>
            <li><?=nqt_icon('users',22)?><div><h3>Four roles</h3><p>Owner, finance admin, approver and requester, each with a fixed set of permissions checked on every action.</p></div></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">Made for businesses that buy every week</h2></header>
        <div class="tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Industries">
                <?php $i=0;foreach(NQT_INDUSTRIES as $k=>[$name,$ic]):?>
                <button type="button" role="tab" id="tab-<?=$k?>" aria-controls="panel-<?=$k?>" aria-selected="<?=$i?'false':'true'?>" tabindex="<?=$i?'-1':'0'?>"><?=nqt_icon($ic,18)?><?=esc_html($name)?></button>
                <?php $i++;endforeach?>
            </div>
            <?php $i=0;foreach(NQT_INDUSTRIES as $k=>[$name,$ic,$text,$items]):?>
            <div class="tab-panel<?=$i?'':' on'?>" role="tabpanel" id="panel-<?=$k?>" aria-labelledby="tab-<?=$k?>">
                <p><?=esc_html($text)?></p>
                <ul class="chips"><?php foreach($items as $it):?><li><?=esc_html($it)?></li><?php endforeach?></ul>
            </div>
            <?php $i++;endforeach?>
        </div>
    </div>
</section>

<section class="section ledger">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">What teams say</h2><p class="small-print">Sample reviews written for this template.</p></header>
        <div class="quotes">
            <?php foreach(array_slice(NQT_REVIEWS,0,3) as [$n,$role,$ind,$place,$q,$h]):?>
            <figure class="quote"><blockquote><p><?=esc_html($q)?></p></blockquote><figcaption><?=nqt_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($place)?></small></span></figcaption></figure>
            <?php endforeach?>
        </div>
        <p class="center"><a class="text-link" href="<?=esc_url(nq_url('reviews'))?>">Read all reviews<?=nqt_icon('arrow-right',16)?></a></p>
    </div>
</section>

<section class="section" id="pricing">
    <div class="wrap">
        <header class="sec-head center"><h2 class="h-sec">One price for the workspace</h2><p class="lead">Not per seat. Start free and move up when you add departments.</p><?php nqt_cycle_toggle()?></header>
        <?php nqt_plan_cards()?>
        <p class="center"><a class="text-link" href="<?=esc_url(nq_url('pricing'))?>">Compare plans in detail<?=nqt_icon('arrow-right',16)?></a></p>
    </div>
</section>

<section class="section ledger">
    <div class="wrap narrow">
        <header class="sec-head"><h2 class="h-sec">Questions</h2></header>
        <?php nqt_faq(array_slice(NQT_FAQ,1,4))?>
    </div>
</section>

<section class="cta">
    <div class="wrap cta-row">
        <h2 class="h-sec">Send your next purchase order through Nodquill.</h2>
        <p class="actions"><a class="btn canary big" href="<?=esc_url(nq_url('signup'))?>">Start free</a> <a class="btn ghost-light big" href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
