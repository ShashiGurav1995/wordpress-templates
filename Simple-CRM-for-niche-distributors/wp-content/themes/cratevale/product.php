<?php defined('ABSPATH') || exit;
if (is_page('pricing')): ?>
<section class="wrap section center intro"><span class="eyebrow">Distributor CRM pricing</span>
<h1>Room for your whole team.</h1><p>One monthly price per workspace in USD. Start free, then choose a plan when you need more seats.</p>
</section>
<div class="wrap plans">
<?php foreach (CV_PLANS as $key=>[$name,$price,$seats]): ?>
<section class="card plan <?= $key==='team'?'feature':'' ?>">
<h3><?= $name ?></h3><p>Up to <?= $seats ?> users</p>
<div class="price">$<?= $price ?><small> / month</small></div>
<?= cv_start($price?'Choose '.$name:'Start for free',$key) ?>
<?php foreach (['Customer and order history','Quote and order tracking','Follow-up and reorder alerts','Owner, sales rep, and viewer roles'] as $item): ?>
<div class="benefit"><?= cv_icon('check',18) ?><?= $item ?></div>
<?php endforeach; ?></section>
<?php endforeach; ?></div>
<div class="section center wrap"><p>Every plan includes the same sales tools. Your workspace starts on Starter until you confirm an upgrade.</p></div>
<?php elseif (is_page('compare')): ?>
<section class="wrap section center intro"><span class="eyebrow">CRM vs spreadsheets</span>
<h1>When does a CRM make sense?</h1>
<p>A spreadsheet works well for a short list of buyers. When multiple people handle quotes and reorders, a shared sales history helps everyone see the next step.</p></section>
<section class="wrap compare">
<?php foreach ([
['Workflow','Spreadsheet','Cratevale'],
['Quote tracking','Maintain your own columns, filters, and formulas.','Choose a stage and see the value of open quotes on your dashboard.'],
['Repeat orders','Find and copy a row, then check which fields to reset.','Start a new order from the last sale with a fresh follow-up date.'],
['Reminders','Sort dates or set up calendar alerts.','See overdue and upcoming follow-ups in a shared list.'],
['Team access','Manage file permissions and protected ranges.','Assign an owner, sales reps, and read-only viewers.'],
['Flexibility','Design custom calculations and layouts.','Use a consistent set of fields across one sales process.']
] as [$label,$sheet,$crm]): ?>
<div><strong><?= $label ?></strong><span><?= $sheet ?></span><span><?= $crm ?></span></div>
<?php endforeach; ?></section>
<div class="wrap section center"><?= cv_start() ?></div>
<?php else: ?>
<div class="wrap section center intro"><span class="eyebrow">Industries</span>
<h1>One sales process, different goods.</h1>
<p>See how distributors use customer history and reorder dates in their day-to-day work.</p></div>
<div class="wrap">
<?php foreach (CV_INDUSTRIES as $id=>[$icon,$name,$title,$copy,$product,$next]): ?>
<section class="example" id="<?= $id ?>"><div><span class="eyebrow"><?= cv_icon($icon,26) ?> <?= $name ?></span><h2><?= $title ?></h2><p><?= $copy ?></p><?= cv_start() ?></div>
<div class="card sample"><small>Sample sale</small><h3><?= $product ?></h3><span><?= cv_icon('calendar-clock') ?> <?= $next ?></span></div></section>
<?php endforeach; ?></div>
<?php endif; ?>