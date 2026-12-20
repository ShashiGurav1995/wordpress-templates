<section class="section wrap public">
<?php if (is_page('pricing')): ?>
<div class="center"><div class="eyebrow">Pricing</div><h1>Start small. Grow your crew.</h1><p>One monthly price per workspace. Every plan includes scheduling, team roles, completion history and in-app alerts.</p></div>
<?php $billing=false; require __DIR__.'/plans.php'; ?>
<p class="center">All prices in USD. A recurring job counts as one schedule, no matter how many visits it generates.</p>
<?php elseif (is_page('product-tour')): ?>
<div class="center"><div class="eyebrow">Interactive demo</div><h1>See a recurring job in action.</h1><p>Try completing this sample inspection. Watch how the schedule updates for the next visit.</p></div>
<div class="demo panel stack">
<div class="row"><strong class="eyebrow" id="tour-title">Today’s job</strong><span class="pill"><?=rv_icon('repeat-2',16)?> Monthly</span></div>
<div class="row"><div><h2>HVAC inspection</h2><p>Riverside Office · Roof unit 02</p></div><?php $key='hvac'; require __DIR__.'/industry-icon.php'; ?></div>
<div class="row tour-row"><div><?=rv_icon('user-round')?> Alex Rivera</div><strong><?=rv_icon('calendar-days')?> Due <span id="next-date">June 15</span></strong></div>
<p id="tour-status" aria-live="polite">Due today · June 15</p>
<button class="btn" id="tour-action">Mark complete</button>
</div>
<div class="center"><?php rv_cta(); ?></div>
<?php elseif (is_page('industries')): ?>
<div class="center"><div class="eyebrow">Industries</div><h1>Maintenance for your team.</h1><p>Explore example schedules across five industries.</p></div>
<?php foreach(rv_industries() as $key=>$data): ?>
<article id="<?=esc_attr($key)?>" class="sector-detail">
<div><?php require __DIR__.'/industry-icon.php'; ?><strong><?=esc_html($data[0])?></strong></div>
<div><h2><?=esc_html($data[2])?></h2><p><?=esc_html($data[3])?></p><?php rv_link('product-tour','See how it works','textlink','arrow-right'); ?></div>
<div class="panel stack"><div class="eyebrow"><?=rv_icon('wrench')?> Sample job</div><h3><?=esc_html($data[4])?></h3><span><?=rv_icon('map-pin')?> <?=esc_html($data[5])?></span><span><?=rv_icon('repeat-2')?> <?=esc_html($data[6])?></span></div>
</article>
<?php endforeach; ?>
<?php else: ?>
<div class="center"><div class="eyebrow">Compare</div><h1>Rivetloop vs spreadsheets</h1><p>A spreadsheet works well for a short equipment list. Here’s what changes when visits repeat and several people share the work.</p></div>
<div class="comparison">
<?php foreach([
['Workflow','Basic spreadsheet','Rivetloop'],
['Recurring visits','Copy rows or set up formulas.','The next due date updates when you complete the job.'],
['Assignments','Filter the sheet by name.','Each technician sees only assigned work.'],
['Alerts','Check dates or configure reminders.','Open Alerts to see overdue jobs and work due in the next seven days.'],
['Service history','Maintain a separate log or review cell changes.','See the completion date, technician and original due date together.'],
['Customization','Add any columns and build your own reports.','Start with fixed fields for dates, location, notes and responsibility.']
] as $row): ?>
<div><?php foreach($row as $cell): ?><div><?=esc_html($cell)?></div><?php endforeach; ?></div>
<?php endforeach; ?></div>
<div class="center"><?php rv_link('pricing','See plans and pricing','btn','arrow-right'); ?></div>
<?php endif; ?></section>
