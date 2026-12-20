<?php get_header(); ?>
<main>
<div class="scenery" aria-hidden="true"></div>
<section class="hero">
<h1>Cash flow, <em>crystal clear.</em></h1>
<p>Track money in and out, forecast your balance, and spot shortfalls<br class="wide"> early with a cash flow dashboard built for small businesses.</p>
<div class="cta">
<a class="button" href="<?=grove_link(is_user_logged_in()?'dashboard':'signup')?>"><?=is_user_logged_in()?'Open dashboard':'Get started free'?> <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
<a class="button light" href="<?=grove_link('demo')?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m10 8 6 4-6 4z" fill="currentColor" stroke-width="1"/></svg>View live demo</a>
</div>
</section>
<div class="frame"><div id="ledger" aria-label="Interactive sample dashboard"></div></div>
<section class="below wrap">
<h2>One ledger, <em>three perspectives.</em></h2>
<div class="uses">
<?php foreach ([
['owners','Business owners','Plan the next 30 days','See how upcoming bills and expected payments affect your available cash before making a purchase.','forecast','See a forecast'],
['bookkeepers','Bookkeepers','Keep payments current','Record expenses and invoices as they come in. Mark them paid when the money changes hands.','transactions','Try the ledger'],
['teams','Finance teams','Share the right access','Let your bookkeeper update transactions while partners follow the numbers with read-only access.','team','Explore team roles']
] as [$id,$for,$title,$body,$tab,$link]): ?>
<article id="<?=$id?>"><strong><?=$for?></strong><h3><?=$title?></h3><p><?=$body?></p><a href="<?=grove_link('demo')?>#<?=$tab?>"><?=$link?> →</a></article>
<?php endforeach; ?>
</div>
</section>
<section id="questions" class="below wrap">
<h2>Common <em>questions</em></h2>
<?php foreach ([
'How do I start tracking cash flow?'=>'Create a workspace and set your opening balance in Settings. Add income and expenses, including the dates you expect pending payments to clear.',
'Do I need to connect my bank?'=>'No. Floatgrove uses the transactions you enter manually. It doesn’t connect to a bank or move money.',
'How does the forecast work?'=>'The forecast starts with your opening balance and paid transactions. It adds expected income and subtracts pending expenses on their due dates, including overdue items at the start of the forecast.',
'Where will I see alerts?'=>'Open Alerts in your dashboard to see overdue payments and balances below the minimum you set. Alerts appear inside your workspace.',
'Can I try it for free?'=>'Yes. The free plan includes three seats and the full transaction workflow. The live demo uses sample data and resets when you reload.'
] as $q=>$a): ?><details><summary><?=$q?></summary><p><?=$a?></p></details><?php endforeach; ?>
</section>
</main>
<?php get_footer(); ?>
