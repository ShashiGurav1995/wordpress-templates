<?php defined('ABSPATH') || exit;
$key=swt_view()==='guide'?swt_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Standard operating procedure guides</h1>
        <p class="lead">Plain guides for owners, managers and shift leads who keep the team's procedures. Each one comes with a free tool you can use without signing up.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap guide-list">
        <?php $tabc=array_values(SW_TABS);$i=0;foreach(SW_GUIDES as $slug=>$g):?>
        <a class="guide-card" href="<?=esc_url(sw_url('guides/'.$slug))?>" style="--tab:<?=esc_attr($tabc[$i++])?>">
            <span class="g-ico"><?=swt_icon($g['icon'],24)?></span>
            <h2><?=esc_html($g['title'])?></h2>
            <p><?=esc_html($g['desc'])?></p>
            <span class="g-tool"><?=swt_icon('wrench',15)?><?=esc_html($g['tool'])?></span>
        </a>
        <?php endforeach?>
    </div>
</section>
<?php return; endif;
$g=SW_GUIDES[$key];
?>
<article class="guide">
    <header class="page-hero short">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(sw_url('guides'))?>">Guides</a><?=swt_icon('chevron-right',14)?><span><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page"><?=esc_html($g['title'])?></h1>
            <p class="lead"><?=esc_html($g['desc'])?></p>
        </div>
    </header>
    <div class="wrap narrow prose">
<?php if($key==='how-to-write-an-sop'):?>
        <p>A standard operating procedure, or SOP, is the agreed way to do one task. A good one is short enough to read at the start of a shift, specific enough that two people following it get the same result, and current. Most SOPs fail on the last point, not the first two.</p>
        <h2>One task per document</h2>
        <p>"Kitchen procedures" is a binder, not an SOP. "Closing the kitchen" is an SOP. If a document needs headings to stay readable, it is probably two documents. Short documents are easier to review, and when one changes, fewer people need to re-read it.</p>
        <h2>The five parts that matter</h2>
        <ul>
            <li><b>A title people will search for.</b> Use the words the team uses, not the official name.</li>
            <li><b>When it applies.</b> The trigger: a time, an event or a role. "Every morning at 5:30, by the first operator."</li>
            <li><b>A one-line summary</b> of what good looks like when it's done.</li>
            <li><b>Numbered steps</b>, one action each, in the order they happen.</li>
            <li><b>An owner and a review date</b>, so someone is responsible for keeping it right.</li>
        </ul>
        <h2>Write steps like instructions, not descriptions</h2>
        <p>Start each step with a verb. "Check the gauge is in the green" beats "The gauge should be checked". Put numbers in: temperatures, times, amounts. If a step depends on a judgement, say what to do when the answer is no.</p>
        <h2>Mark the steps that can hurt someone</h2>
        <p>Warnings buried in a paragraph get missed. Mark them as warnings so they stand out, and put them before the step they protect, not after. Keep them few: if every step is a warning, none of them is.</p>
        <h2>Test it on someone new</h2>
        <p>Hand the draft to the newest person on the team and watch them follow it without help. Every question they ask is a missing step. Then send it for review, publish it, and make the people who do the task sign that they've read it.</p>
        <section class="tool" data-sopb>
            <h2><?=swt_icon('list-ordered',22)?>SOP builder</h2>
            <p>Write the procedure, mark the warnings, then print it or save it as PDF. Nothing is sent anywhere.</p>
            <div class="sb-form">
                <label>Title<input data-sb="title" value="Closing the kitchen" maxlength="100"></label>
                <label>When it applies<input data-sb="when" value="Every night after the last order, by the closing cook." maxlength="160"></label>
                <label>Owner<input data-sb="owner" value="Head chef" maxlength="60"></label>
                <label>Review<select data-sb="review"><?php foreach(SW_INTERVALS as $d=>$l):?><option value="<?=$d?>" <?=selected($d,180,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            </div>
            <ol class="sb-steps" data-sb-steps></ol>
            <button class="btn ghost small" type="button" data-sb-add><?=swt_icon('plus',16)?>Add a step</button>
            <div class="sb-preview" data-sb-preview></div>
            <p class="actions"><button class="btn primary small" type="button" data-sb-print><?=swt_icon('printer',16)?>Print or save as PDF</button></p>
        </section>
<?php elseif($key==='sop-review-schedule'):?>
        <p>An SOP is only as good as its last review. Equipment changes, suppliers change, the team finds a faster way, and the document quietly stops matching the work. A review schedule makes someone look at each document before that happens.</p>
        <h2>Set the interval by risk</h2>
        <ul>
            <li><b>Monthly</b>: safety checks that are themselves monthly, such as extinguishers or eyewash stations, and anything a regulator inspects often.</li>
            <li><b>Every 3 months</b>: procedures that can hurt someone or damage equipment, such as lockout, chemical handling, forklifts and food safety.</li>
            <li><b>Every 6 months</b>: everyday operating procedures and checklists.</li>
            <li><b>Every year</b>: policies, reference pages and anything that rarely changes.</li>
        </ul>
        <p>Review sooner when something changes: new equipment, a new supplier, an incident or near miss, or a flag from someone who does the work.</p>
        <h2>What a review checks</h2>
        <p>Read it beside the person who does the task. Does each step still match what they do? Are names, numbers and suppliers current? Is anything missing that new people keep asking about? If it's all still right, confirm it and move the date on. If not, publish a new version, and decide whether people need to sign it again.</p>
        <h2>Spread the reviews out</h2>
        <p>If every document was written in the same month, they all come due in the same month, and the reviews get rushed. Stagger the first review dates so each month carries a similar load. The planner below shows where they bunch up.</p>
        <section class="tool" data-planner>
            <h2><?=swt_icon('calendar-clock',22)?>Review schedule planner</h2>
            <p>List your documents with their risk and when they were last reviewed. The planner shows the next twelve months and where reviews pile up. Download it as CSV for your calendar.</p>
            <div class="table-scroll">
                <table class="m-table pl-table">
                    <thead><tr><th>Document</th><th>Review</th><th>Last reviewed</th><th>Next review</th><th><span class="sr">Remove</span></th></tr></thead>
                    <tbody data-pl-rows></tbody>
                </table>
            </div>
            <button class="btn ghost small" type="button" data-pl-add><?=swt_icon('plus',16)?>Add a document</button>
            <div class="pl-chart" data-pl-chart aria-live="polite"></div>
            <p class="actions"><button class="btn primary small" type="button" data-pl-csv><?=swt_icon('download',16)?>Download as CSV</button></p>
        </section>
<?php else:?>
        <p>New starters on an operations team learn most of the job from the person next to them. That works when the person next to them does it right. An onboarding checklist makes sure every new hire sees the same procedures, signs the ones that keep them safe, and has someone checking in on them.</p>
        <h2>Day one: safe, set up and introduced</h2>
        <p>The first day is not for learning the whole job. It's for knowing where the exits, first aid and protective equipment are, meeting a buddy, and reading and signing the safety procedures they will need that week.</p>
        <h2>Week one: shadow, then do with help</h2>
        <p>Each day, the new person watches a task, then does it with their buddy watching. Link each task to its procedure so they learn the written way, not just one person's habit. End the week with a short check-in.</p>
        <h2>Day thirty: working alone, signed off</h2>
        <p>By the end of the first month they should run their core tasks alone. Their lead signs that off, and the new starter flags anything in the procedures that didn't match what they were taught. New eyes find more outdated steps than anyone else.</p>
        <h2>Make reading part of the checklist</h2>
        <p>Read-and-sign is what turns a reading list into a record. In Sopwren, add new starters to the required reading for their role, and the read report shows what they've signed and what they haven't.</p>
        <section class="tool" data-onb>
            <h2><?=swt_icon('clipboard-check',22)?>Onboarding checklist builder</h2>
            <p>Pick a role for a starting list, tick, edit and add items, then print it or download it as CSV.</p>
            <div class="ob-top">
                <label>Role<select data-ob-role>
                    <option value="floor">Production or floor staff</option>
                    <option value="driver">Driver or delivery</option>
                    <option value="front">Front desk or customer service</option>
                    <option value="lead">Shift lead or supervisor</option>
                </select></label>
                <label>New starter<input data-ob-name value="New starter" maxlength="60"></label>
            </div>
            <div class="ob-groups" data-ob-groups></div>
            <p class="actions"><button class="btn primary small" type="button" data-ob-print><?=swt_icon('printer',16)?>Print</button> <button class="btn ghost small" type="button" data-ob-csv><?=swt_icon('download',16)?>Download as CSV</button></p>
        </section>
<?php endif?>
        <aside class="guide-cta">
            <h2>Keep it current without the binder</h2>
            <p>Sopwren reviews every change before it goes live, tracks who signed each version and reminds owners before a review date. Free for small teams.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(sw_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(sw_url('book-a-demo'))?>">Book a demo</a></p>
        </aside>
        <nav class="more-guides" aria-label="More guides">
            <h2>More guides</h2>
            <?php foreach(SW_GUIDES as $slug=>$o): if($slug===$key)continue;?><a href="<?=esc_url(sw_url('guides/'.$slug))?>"><?=swt_icon($o['icon'],18)?><?=esc_html($o['title'])?></a><?php endforeach?>
        </nav>
    </div>
</article>
