<?php defined('ABSPATH') || exit;
if($page==='pricing'):?>
<section class="wrap section center public">
<span class="eyebrow">Replyvale pricing</span>
<h1>One inbox. <em>Room to grow.</em></h1>
<p class="lead">Every plan includes unlimited reviews, team approvals and alerts. Choose a plan based on how many people need access.</p>
<?php require __DIR__.'/plans.php';?>
<a class="text-link" href="<?=rv_url('book-a-demo')?>">Talk through your workflow <?=rv_icon('arrow-right')?></a>
</section>
<?php elseif($page==='reviews'):?>
<section class="section wrap center public">
<span class="eyebrow">Review response examples</span>
<h1>Make each reply <em>personal.</em></h1>
<p class="lead">See how a small business can acknowledge a compliment, follow up on a complaint or ask for more detail. These fictional reviews are here for practice.</p>
<div class="examples">
<?php foreach([
['cafe','Food & drink',5,'Google','The barista remembered my usual order on my second visit. The cardamom buns were still warm!','Thanks for coming back, Ana! We’ll pass your kind words on to the morning crew. We bake the buns in small batches, so we’re especially glad you caught one straight from the oven.'],
['store','Retail shops',2,'Yelp','I ordered a gift for pickup, but it wasn’t ready when I got there. I had to come back the next day.','I’m sorry you had to make a second trip, Alex. We’re checking how pickup notifications are sent. Could you email us your order number privately so we can follow up?'],
['services','Local services',3,'Trustpilot','My haircut was great, but the price at checkout was more than I expected.','Thank you for telling us, Mia. We’re glad you liked the cut and sorry the price came as a surprise. Please contact the front desk so we can review your receipt with you.']
] as [$id,$sector,$stars,$source,$review,$reply]): ?>
<article class="card" id="<?=$id?>"><div><span class="eyebrow"><img width="22" height="22" alt="" src="<?=rv_asset(strtolower($source).'.svg')?>"><?=$sector?></span><?=rv_stars($stars)?><p><?=$review?></p></div><div><b>Suggested response</b><p><?=$reply?></p></div></article>
<?php endforeach;?></div><?=rv_cta()?></section>
<?php elseif($page==='compare'):?>
<section class="section wrap center public"><span class="eyebrow">Review response management platform comparison</span>
<h1>Replyvale vs <em>spreadsheets.</em></h1>
<p class="lead">A spreadsheet can work well for a single reviewer. When several people handle replies, a shared inbox makes the next step easier to see.</p>
<div class="comparison card">
<table><thead><tr><th>Workflow</th><th>Spreadsheet</th><th>Replyvale</th></tr></thead><tbody>
<?php foreach([
['Collect reviews','Copy details into custom columns.','Add a rating, source link and review to a shared inbox.'],
['Assign work','Enter a name and notify a teammate separately.','Pick a teammate and create a workspace alert.'],
['Approve replies','Track sign-off in a column or separate email.','Managers review drafts and approve or return them.'],
['Publish','Paste the reply on the review site.','Copy the approved response, open the source and mark it replied.'],
['Track progress','Maintain status formulas and filters.','See open reviews, low ratings and reply rates on the dashboard.']
] as [$name,$a,$b]):?><tr><th><?=$name?></th><td><?=$a?></td><td><?=$b?></td></tr><?php endforeach;?>
</tbody></table></div><a class="btn" href="<?=rv_url('pricing')?>">Compare plans <?=rv_icon('arrow-right')?></a></section>
<?php else:?>
<section class="section wrap split public booking">
<div><span class="eyebrow">Book a demo</span><h1>Bring a review.<br><em>Try a reply.</em></h1><p>Request a 20-minute walkthrough of the inbox, team permissions and approvals. Pick a preferred date and our team will follow up to arrange a time.</p></div>
<?php if(vale_get('requested')):?><div class="card"><?=rv_icon('calendar-check',36)?><h3>Request received</h3><p>Your date is pending confirmation by email.</p><a class="text-link" href="<?=rv_url()?>">Return home <?=rv_icon('arrow-right')?></a></div>
<?php else:?><form class="card stack" method="post"><?php vale_form('book');rv_error();?>
<label>Your name<input name="fullname" required maxlength="80" autocomplete="name"></label>
<label>Work email<input name="email" type="email" required autocomplete="email"></label>
<label>Business name<input name="org" required autocomplete="organization"></label>
<label>Preferred date<input type="date" name="date" min="<?=wp_date('Y-m-d')?>" required></label>
<label>What would you like to explore? (optional)<textarea rows="3" name="message"></textarea></label>
<button class="btn">Request a demo <?=rv_icon('arrow-right')?></button></form><?php endif;?>
</section>
<?php endif; ?>