<?php defined('ABSPATH') || exit;
$next=sw_now()->modify('+90 days');
$readers=['Aisha Karim','Tom Nguyen','Grace Liu','Ben Ortega','Sam Patel','Keisha Brown'];
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="h-hero">The procedures your team runs on, current and signed for.</h1>
            <p class="lead">Sopwren is a knowledge base for operations teams. Write procedures and checklists as clear steps, review every change before it goes live, make people sign what they must read, and get reminded before anything goes stale.</p>
            <p class="actions">
                <a class="btn primary big" href="<?=esc_url(sw_url('signup'))?>">Start free</a>
                <a class="btn ghost big" href="<?=esc_url(sw_url('book-a-demo'))?>"><?=swt_icon('calendar',18)?>Book a 25-minute demo</a>
            </p>
            <p class="small-print">Free for 5 teammates and 50 documents. No card needed.</p>
        </div>
        <div class="binder" data-hero data-stage="0">
            <ul class="binder-tabs" aria-hidden="true">
                <li style="--tab:#E06A0B" class="on">Plant floor</li>
                <li style="--tab:#3A74C9">Routes</li>
                <li style="--tab:#CC4865">Safety</li>
                <li style="--tab:#12857A">HR</li>
            </ul>
            <article class="sop" aria-label="Example: a procedure is changed, reviewed, published and signed by the team">
                <header class="sop-head">
                    <span class="sop-space"><?=swt_icon('list-checks',15)?>Plant floor, checklist</span>
                    <span class="sop-ver" aria-hidden="true"><b class="v-old">v3</b><b class="v-new">v4</b></span>
                </header>
                <h2 class="sop-title">Tunnel washer start-up</h2>
                <p class="sop-state">
                    <span class="chip st-published s-cur">Current</span>
                    <span class="chip st-draft s-draft">Draft v4</span>
                    <span class="chip st-review s-rev">In review</span>
                    <span class="chip st-published s-pub">Current</span>
                </p>
                <ol class="sop-steps">
                    <li>Check the floor around the load conveyor is dry and clear.</li>
                    <li>Open water first, then steam, in the order on the yellow tag.</li>
                    <li class="edit">
                        <span class="old">Top up the chemical drums if they look low.</span>
                        <span class="new warn"><span class="warn-tag"><?=swt_icon('triangle-alert',14)?>Warning</span><span class="typed" data-typed="Never top up a drum while the pump is running.">Never top up a drum while the pump is running.</span></span>
                    </li>
                    <li>Run one empty cycle and log the temperature.</li>
                </ol>
                <div class="sop-review" aria-hidden="true">
                    <span class="rv-send"><?=swt_icon('send-horizontal',15)?>Sent for review to Dana Whitfield</span>
                    <span class="rv-ok"><?=swt_icon('badge-check',16)?>Approved by Dana. Published version 4</span>
                </div>
                <footer class="sop-reads" aria-hidden="true">
                    <div class="reads-top"><span>Read and signed</span><b><span data-reads>0</span> of <?=count($readers)?></b></div>
                    <div class="meter"><i></i></div>
                    <ul class="reads-av"><?php foreach($readers as $i=>$n):?><li style="--i:<?=$i?>"><?=swt_avatar($n,28)?><span class="tickmark"><?=swt_icon('check',11)?></span></li><?php endforeach?></ul>
                </footer>
                <p class="sop-next" aria-hidden="true"><?=swt_icon('calendar-clock',16)?>Next review <?=esc_html($next->format('M j, Y'))?></p>
            </article>
            <button class="replay" type="button" data-replay><?=swt_icon('refresh-cw',15)?>Play again</button>
        </div>
    </div>
</section>

<section class="band">
    <div class="wrap band-row">
        <p>Replaces</p>
        <ul>
            <li><?=swt_icon('sticky-note',18)?>Laminated cards three versions out of date</li>
            <li><?=swt_icon('folder-tree',18)?>The shared drive folder called FINAL_v7</li>
            <li><?=swt_icon('message-square-text',18)?>“Ask Maria, she knows how we do it”</li>
        </ul>
    </div>
</section>

<section class="section" id="how">
    <div class="wrap">
        <header class="sec-head">
            <h2 class="h-sec">One procedure, from a draft to a signed-for standard</h2>
            <p class="lead">Everyone reads the current version. Changes wait for a reviewer. Nothing quietly goes out of date.</p>
        </header>
        <div class="how" data-how>
            <ol class="how-steps">
                <li data-step="0"><span class="how-n">1</span><h3>Write it as steps</h3><p>One action per step, in plain words, with the dangerous ones marked as warnings. Start from a template for opening checklists, incidents, first days or cleaning.</p></li>
                <li data-step="1"><span class="how-n">2</span><h3>Review before it goes live</h3><p>A change goes to the lead of that space. They see exactly which steps were added or removed, then publish it or ask for changes. Nobody reviews their own work.</p></li>
                <li data-step="2"><span class="how-n">3</span><h3>Publish one current version</h3><p>The new version replaces the old one for everyone, the history keeps every earlier version, and the note says what changed.</p></li>
                <li data-step="3"><span class="how-n">4</span><h3>Read and sign</h3><p>Make it required reading for everyone or for chosen people. They sign that they understood it, get reminded if they haven't, and sign again when it changes.</p></li>
                <li data-step="4"><span class="how-n">5</span><h3>Keep it current</h3><p>Each document has a review date. Its owner is reminded two weeks ahead, and anyone on the floor can flag a step that no longer matches how the work is done.</p></li>
            </ol>
            <div class="how-stage" aria-hidden="true">
                <div class="screen on">
                    <p class="scr-title">New document</p>
                    <div class="mini-field"><span>Title</span><b>Closing the kitchen</b></div>
                    <ol class="mini-steps"><li>Turn off the fryers and let the oil cool.</li><li class="w"><?=swt_icon('triangle-alert',13)?>Never move hot oil. Wait at least 2 hours.</li><li>Wipe and sanitize every prep surface.</li><li>Log fridge temperatures on the sheet.</li></ol>
                    <span class="tag"><?=swt_icon('plus',13)?>Add a step</span>
                </div>
                <div class="screen">
                    <p class="scr-title">Review: changes for version 4</p>
                    <ol class="mini-steps diff"><li>Pull the route sheet from dispatch.</li><li>Strap every cart row with two straps.</li><li class="add">Push each row by hand. If a cart rocks, re-strap it.</li><li class="del">Close the door.</li></ol>
                    <div class="mini-btns"><span class="b-ok">Approve and publish</span><span>Ask for changes</span></div>
                </div>
                <div class="screen">
                    <p class="scr-title">Route-day truck loading</p>
                    <p class="mini-meta"><span class="chip st-published">Current</span> Version 4, published today</p>
                    <ol class="mini-ver"><li class="on"><b>v4</b>Push test after two carts tipped</li><li><b>v3</b>Two straps per row</li><li><b>v2</b>Soiled bags on the right only</li><li><b>v1</b>First version</li></ol>
                </div>
                <div class="screen">
                    <p class="scr-title">Read report</p>
                    <div class="meter big"><i style="width:75%"></i></div><small class="mini-small">6 of 8 signed version 2</small>
                    <ul class="mini-reads"><li class="ok"><?=swt_avatar('Aisha Karim',24)?>Aisha Karim<span>Signed</span></li><li class="ok"><?=swt_avatar('Ben Ortega',24)?>Ben Ortega<span>Signed</span></li><li><?=swt_avatar('Tom Nguyen',24)?>Tom Nguyen<span>Reminded</span></li></ul>
                </div>
                <div class="screen">
                    <p class="scr-title">Your documents that need attention</p>
                    <ul class="mini-due"><li><span class="tab" style="--tab:#CC4865"></span>Lockout for ironers<span class="late">20 days overdue</span></li><li><span class="tab" style="--tab:#8656BE"></span>Damaged-goods claim<span>Due in 9 days</span></li><li><span class="tab" style="--tab:#E06A0B"></span>Forklift pre-shift check<span class="flag"><?=swt_icon('flag',12)?>Flagged</span></li></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section tinted" id="steps">
    <div class="wrap steps-grid">
        <div>
            <h2 class="h-sec">Procedures people can follow with gloves on</h2>
            <p class="lead">Long pages of prose get skimmed. Sopwren documents are a trigger, a short summary and numbered steps, with warnings that stand out on a phone in a noisy room.</p>
            <ul class="ticks">
                <li><?=swt_icon('check',18)?>Procedures, checklists, policies and reference pages</li>
                <li><?=swt_icon('check',18)?>Checklists people can tick through on the job</li>
                <li><?=swt_icon('check',18)?>Print a clean copy for the wall when you need one</li>
            </ul>
            <a class="text-link" href="<?=esc_url(sw_url('guides/how-to-write-an-sop'))?>">How to write an SOP people follow</a>
        </div>
        <div class="try-steps" data-trysteps>
            <p class="ts-title">Try it: write a step, mark a warning</p>
            <ol class="ts-list" data-ts-list>
                <li><span>Lock the ironer out before clearing a jam.</span><button type="button" class="ts-warn on" aria-pressed="true"><?=swt_icon('triangle-alert',15)?><span class="sr">Warning</span></button></li>
                <li><span>Let the rolls cool for 15 minutes.</span><button type="button" class="ts-warn" aria-pressed="false"><?=swt_icon('triangle-alert',15)?><span class="sr">Warning</span></button></li>
            </ol>
            <form class="ts-add" data-ts-add>
                <label class="sr" for="ts-in">New step</label>
                <input id="ts-in" maxlength="120" placeholder="Cut wrapped linen with the hook knife">
                <button class="btn primary small" type="submit"><?=swt_icon('plus',16)?>Add</button>
            </form>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">What a binder and a shared drive can't do</h2></header>
        <ul class="features">
            <li><?=swt_icon('square-pen',22)?><div><h3>Review before publishing</h3><p>Every change waits for a reviewer. The old version stays live until the new one is approved.</p></div></li>
            <li><?=swt_icon('book-check',22)?><div><h3>Read and sign</h3><p>Know who read the current version, remind who didn't, and export the read report for an inspector.</p></div></li>
            <li><?=swt_icon('calendar-clock',22)?><div><h3>Review dates</h3><p>Monthly, quarterly, twice a year or yearly. Owners are reminded before the date and when it passes.</p></div></li>
            <li><?=swt_icon('flag',22)?><div><h3>Flag what's out of date</h3><p>The people doing the work see what's wrong first. One flag reaches the owner with a note.</p></div></li>
            <li><?=swt_icon('history',22)?><div><h3>Every version kept</h3><p>Read any earlier version, see who wrote and reviewed it, and what changed each time.</p></div></li>
            <li><?=swt_icon('share-2',22)?><div><h3>Share links for temps</h3><p>Send one procedure to a contractor or agency worker without giving them an account.</p></div></li>
        </ul>
    </div>
</section>

<section class="section tinted">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">Made for teams that work in shifts</h2></header>
        <div class="tabs binder-panel" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Industries">
                <?php $i=0;$tabc=array_values(SW_TABS);foreach(SWT_INDUSTRIES as $k=>[$name,$ic]):?>
                <button type="button" role="tab" id="tab-<?=$k?>" aria-controls="panel-<?=$k?>" aria-selected="<?=$i?'false':'true'?>" tabindex="<?=$i?'-1':'0'?>" style="--tab:<?=esc_attr($tabc[$i%7])?>"><?=swt_icon($ic,17)?><?=esc_html($name)?></button>
                <?php $i++;endforeach?>
            </div>
            <?php $i=0;foreach(SWT_INDUSTRIES as $k=>[$name,$ic,$text,$items]):?>
            <div class="tab-panel<?=$i?'':' on'?>" role="tabpanel" id="panel-<?=$k?>" aria-labelledby="tab-<?=$k?>" style="--tab:<?=esc_attr($tabc[$i%7])?>">
                <p><?=esc_html($text)?></p>
                <ul class="chips"><?php foreach($items as $it):?><li><?=esc_html($it)?></li><?php endforeach?></ul>
            </div>
            <?php $i++;endforeach?>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <header class="sec-head"><h2 class="h-sec">What teams say</h2><p class="small-print">Sample reviews written for this template.</p></header>
        <div class="quotes">
            <?php foreach(array_slice(SWT_REVIEWS,0,3) as [$n,$role,$ind,$place,$q,$h]):?>
            <figure class="quote"><blockquote><p><?=esc_html($q)?></p></blockquote><figcaption><?=swt_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($place)?></small></span></figcaption></figure>
            <?php endforeach?>
        </div>
        <p class="center"><a class="text-link" href="<?=esc_url(sw_url('reviews'))?>">Read all reviews</a></p>
    </div>
</section>

<section class="section tinted" id="pricing">
    <div class="wrap">
        <header class="sec-head center"><h2 class="h-sec">One price for the workspace</h2><p class="lead">Not per seat, so every shift worker can read and sign. Start free and move up when you need read-and-sign.</p><?php swt_cycle_toggle()?></header>
        <?php swt_plan_cards()?>
        <p class="center"><a class="text-link" href="<?=esc_url(sw_url('pricing'))?>">Compare plans in detail</a></p>
    </div>
</section>

<section class="section">
    <div class="wrap narrow">
        <header class="sec-head"><h2 class="h-sec">Questions</h2></header>
        <?php swt_faq(array_slice(SWT_FAQ,1,4))?>
    </div>
</section>

<section class="cta">
    <div class="wrap cta-row">
        <h2 class="h-sec">Move your first procedure out of the binder today.</h2>
        <p class="actions"><a class="btn primary big" href="<?=esc_url(sw_url('signup'))?>">Start free</a> <a class="btn ghost-light big" href="<?=esc_url(sw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
