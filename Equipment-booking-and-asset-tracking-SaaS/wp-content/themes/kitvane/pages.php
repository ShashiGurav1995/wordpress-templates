<?php defined('ABSPATH')||exit;
if($page==='pricing'):?>
<section class="wrap public section center"><span class="eyebrow">Kitvane pricing</span><h1>Choose a plan for your team.</h1>
<p class="lead">Every plan includes the equipment register, reservations, checkout tracking and overdue alerts. Pay for the team size you need.</p>
<?php require __DIR__.'/plans.php';?><a class="text-link" href="<?=rv_url('book-a-demo')?>">Book a demo <?=rv_icon('arrow-right')?></a></section>
<?php elseif($page==='compare'):?>
<section class="wrap public section center"><span class="eyebrow">Equipment booking software comparison</span>
<h1>Kitvane vs spreadsheets</h1><p class="lead">A spreadsheet can list your gear. When several people share equipment, a booking system can also check availability and track handovers.</p>
<div class="comparison card"><table><thead><tr><th>Task</th><th>Spreadsheet</th><th>Kitvane</th></tr></thead><tbody>
<?php foreach([['Reserve gear','Check rows and dates by hand.','Overlapping bookings are blocked when you save.'],['Find a borrower','Look up the most recent update.','See the current borrower and due time beside the asset.'],['Control access','Manage who can edit each sheet.','Owners and managers handle checkout and return. Contributors book for themselves.'],['Follow up','Create formulas to flag overdue rows.','Open the overdue list from your dashboard or alerts.']] as [$label,$a,$b]):?><tr><th><?=$label?></th><td><?=$a?></td><td><?=$b?></td></tr><?php endforeach;?></tbody></table></div><?=rv_cta()?></section>
<?php elseif($page==='booking'):?>
<section class="wrap public section center"><span class="eyebrow">Equipment booking and asset tracking software</span><h1>Know who has what.</h1>
<p class="lead">Give every shared item a name, a home location and a unique asset tag. Reserve it for a specific time and keep a record of each handover.</p>
<div class="grid">
<?php foreach([['studio','Production teams','Book cameras, tripods and lenses for each shoot. Add the project name so the next shift knows where the gear is going.'],['field','Field services','Assign a meter or tool kit to a technician. Confirm pickup at the depot, then record its return at the end of the job.'],['office','Office equipment','Reserve laptops and projectors for meetings. Check who has the equipment before walking to the supply cupboard.']] as [$id,$name,$copy]):?><article id="<?=$id?>"><h3><?=$name?></h3><p><?=$copy?></p></article><?php endforeach;?></div>
<div class="examples"><article class="card"><div id="tracking"><h3>Track the handoff</h3><p>Managers check equipment out during the booking window. If it hasn’t come back on time, it appears in alerts and stays checked out until someone records the return.</p></div><div id="team"><h3>Set team permissions</h3><p>Owners invite teammates and manage billing. Managers handle assets and bookings. Contributors can create, edit and cancel their own reservations.</p></div></article></div><?=rv_cta()?></section>
<?php else:?>
<section class="section wrap split public booking"><div><span class="eyebrow">Book a demo</span><h1>Walk through a booking.</h1><p>Request a 20-minute walkthrough. We’ll show you how to register equipment, prevent double bookings and keep track of returns.</p></div>
<?php if(vale_get('requested')):?><div class="card"><h3>Request received</h3><p>Your preferred date is pending confirmation by email.</p><a href="<?=rv_url()?>">Return home</a></div>
<?php else:?><form method="post" class="stack card"><?php vale_form('book');rv_error();?>
<label>Full name<input required name="fullname" autocomplete="name"></label>
<label>Email<input required type="email" name="email" autocomplete="email"></label>
<label>Business name<input required name="org"></label>
<label>Preferred date<input type="date" name="date" required min="<?=wp_date('Y-m-d')?>"></label>
<label>What equipment do you manage? (optional)<textarea name="message"></textarea></label>
<button class="btn">Request a demo <?=rv_icon('arrow-right')?></button></form><?php endif;?></section>
<?php endif;?>