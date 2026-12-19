<?php defined('ABSPATH') || exit; ?>
<section class="hero">
<div class="scenery" aria-hidden="true">
<img class="valley" src="<?= cv_asset('valley.webp') ?>" width="1920" height="819" alt="" fetchpriority="high">
<div class="truck-logo"><?= cv_logo() ?></div>
</div>
<div class="wrap hero-inner">
<h1>Simple CRM for<br>niche <span>distributors.<svg aria-hidden="true" viewBox="0 0 384 20" preserveAspectRatio="none"><path d="M3 16Q139 -9 379 12Q387 14 376 16Q169 5 7 20Q-3 20 3 16" fill="#ff762e"/></svg></span></h1>
<p>Manage customers, track orders, and never miss a reorder. One simple workspace for your distribution team.</p>
<div class="hero-links"><?= cv_start('Start for free') ?><a class="button outline" href="#tour" data-tour="pipeline"><?= cv_icon('circle-play',21) ?>See how it works</a></div>
<div class="micro"><?= cv_icon('check',17) ?>Free for 2 users <?= cv_icon('check',17) ?>No credit card required</div>
</div>
</section>
<section class="industry-strip wrap">
<h2>Built for distributors across industries</h2>
<div><?php foreach (CV_INDUSTRIES as $id=>[$icon,$name]): ?><a href="<?= cv_link('industries') ?>#<?= $id ?>"><?= cv_icon($icon,32) ?><?= $name ?></a><?php endforeach; ?></div>
</section>
<section class="tour section" id="tour"><div class="wrap">
<div class="center"><span class="eyebrow">Product tour</span><h2>From first quote to repeat order.</h2></div>
<div class="tabs" aria-label="Product features">
<?php foreach (['pipeline'=>['columns-3','Sales pipeline'],'customers'=>['users-round','Customer history'],'reminders'=>['bell','Reorder alerts']] as $id=>[$icon,$name]): ?>
<a href="#<?= $id ?>" data-tour="<?= $id ?>" aria-pressed="<?= $id==='pipeline'?'true':'false' ?>" role="button"><?= cv_icon($icon) ?><?= $name ?></a>
<?php endforeach; ?></div>
<?php $panels=[
'pipeline'=>['See every open sale.','Move an inquiry through quote, order, and delivery. Keep the customer, products, amount, and next call together.','Recent sales',['Westline Supply','Harbor Hardware','Linden Co-op'],['40 brass fittings','120 utility blades','18 work lights'],['Quoted','Ordered','Delivered']],
'customers'=>['Remember what they buy.','Look up a buyer’s past orders, contact details, and notes. Start a repeat sale with the same products in a few clicks.','Westline Supply',['Oct 18','Sep 23','Aug 05'],['40 brass fittings','12 hoses','30 brass fittings'],['$480',' $360','$330']],
'reminders'=>['Know who to call next.','Set a follow-up date on a quote or a delivered order. See due and overdue calls together on the dashboard.','Follow-up alerts',['Porter Supply','Westline Supply','Linden Co-op'],['Reorder','Quote follow-up','Reorder'],['Overdue','Today','Tomorrow']]
]; foreach ($panels as $id=>[$heading,$copy,$title,$buyers,$items,$states]): ?>
<div class="panel" id="<?= $id ?>"><div><h3><?= $heading ?></h3><p><?= $copy ?></p><?= cv_start() ?></div>
<div class="demo"><strong><?= cv_icon('layout-dashboard') ?><?= $title ?><small>Sample data</small></strong>
<?php foreach ($buyers as $i=>$buyer): ?><div><b><?= $buyer ?></b><span><?= $items[$i] ?></span><small class="tag t<?= $i ?>"><?= $states[$i] ?></small></div><?php endforeach; ?>
</div></div>
<?php endforeach; ?>
</div></section>
<section class="wrap section faq">
<div><span class="eyebrow">Common questions</span><h2>Before you start</h2><a class="text-link" href="<?= cv_link('pricing') ?>">Compare plans <?= cv_icon('arrow-right') ?></a></div>
<div><?php foreach ([
'Can I start with one customer?'=>'Yes. Create a free workspace, add one sale and set a follow-up date. You can build your customer list as you go.',
'How do repeat orders work?'=>'Open a previous sale and choose Repeat order. Check the products and price, then save it as a separate sale. The original stays in your history.',
'Who can edit my sales?'=>'Owners and sales reps can add, update, and remove sales. A viewer can read the dashboard and order history. Only the owner manages access and billing.',
'Is Cratevale a fit for my industry?'=>'Cratevale is designed for small and mid-sized distributors that manage wholesale quotes, recurring orders, and buyer follow-ups. It does not track warehouse stock or routes.'
] as $q=>$a): ?><details><summary><?= $q ?><?= cv_icon('plus') ?></summary><p><?= $a ?></p></details><?php endforeach; ?></div>
</section>