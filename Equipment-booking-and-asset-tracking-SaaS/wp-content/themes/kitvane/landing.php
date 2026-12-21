<?php defined('ABSPATH')||exit;?>
<section class="hero wrap">
<div class="copy"><div class="label"><?=rv_icon('calendar-check',17)?>Equipment booking & asset tracking</div>
<h1>Book equipment.<br>Track every asset<span>.</span></h1>
<p>See what’s available, who has it, and when it’s due back. Manage all your team’s equipment in one place.</p>
<div class="buttons"><?=rv_cta()?><a class="btn light" href="<?=rv_url('book-a-demo')?>"><?=rv_icon('calendar-days')?>Book a demo</a></div>
<div class="micro"><?=rv_icon('check',15)?>No credit card required</div></div>
<div class="gear"><img fetchpriority="high" src="<?=rv_asset('gear.webp')?>" alt="Camera, lens and tripod with orange equipment case">
<div class="pin"></div><div class="asset-tag"><span class="scan"><?=rv_icon('check',18)?></span><div><b>Camera kit</b><small>Available</small></div></div>
<div class="loan"><img alt="" src="<?=rv_asset('47.jpg')?>"><div><b>Reserved by Maya</b><small>Tomorrow · 9:00 AM</small></div><?=rv_icon('calendar-check',19)?></div>
</div></section>
<section id="calendar" class="wrap calendar" data-images="<?=rv_asset('')?>">
<div class="calbar"><h2><?=rv_icon('calendar-days',23)?>Booking calendar</h2><div><button class="today">Today</button><button class="prev" aria-label="Previous week"><?=rv_icon('chevron-right')?></button><button class="next" aria-label="Next week"><?=rv_icon('chevron-right')?></button><strong id="month"></strong></div><button class="btn new"><?=rv_icon('plus',17)?>New booking</button></div>
<div class="scroll"><div id="week"></div></div>
<small>Interactive preview · Select a booking for details or add your own sample reservation.</small>
</section>
<dialog id="demo"><button aria-label="Close" class="close"><?=rv_icon('x')?></button><div></div></dialog>
<section class="section wrap center"><span class="eyebrow">How it works</span><h2>One schedule for your whole team.</h2>
<div class="grid steps"><?php foreach([['plus','Register equipment','Give each asset a unique tag, a name and a home location.'],['calendar-check','Reserve a time','Choose the equipment and dates. Kitvane checks for overlapping bookings before saving.'],['check-check','Track the handoff','Record checkout and return, see who has each item and follow up on overdue gear.']] as [$ic,$title,$body]):?><article><span class="square"><?=rv_icon($ic,26)?></span><h3><?=$title?></h3><p><?=$body?></p></article><?php endforeach;?></div>
<a class="text-link" href="<?=rv_url('compare')?>">Compare with spreadsheets <?=rv_icon('arrow-right')?></a></section>
<section class="section faq" id="faq"><div class="wrap split"><div><h2>Common questions</h2><a class="text-link" href="<?=rv_url('pricing')?>">See pricing <?=rv_icon('arrow-right')?></a></div><div>
<?php foreach(['Can I reserve equipment for a few hours?'=>'Yes. Pick a start and end time. Two bookings can meet at the same time, but they cannot overlap.','How do I know when equipment is late?'=>'The dashboard and alerts show outstanding checkouts past their due time. Tracking is based on handover records, without GPS hardware.','Who can manage equipment?'=>'Owners and managers maintain the inventory and handle checkouts. Contributors can reserve equipment and change their own upcoming bookings.','Is there a free plan?'=>'Yes. Invite up to two teammates on the free plan. No card is required.'] as $q=>$a):?><details><summary><?=$q?><?=rv_icon('plus')?></summary><p><?=$a?></p></details><?php endforeach;?></div></div></section>