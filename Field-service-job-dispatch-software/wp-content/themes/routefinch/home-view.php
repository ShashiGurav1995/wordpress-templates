<?php defined('ABSPATH') || exit; ?>
<section class="hero wrap">
    <div class="pitch">
        <div class="eyebrow">Field service dispatch software</div>
        <h1>Dispatch faster.<br><em>Work smarter.</em></h1>
        <p>Book jobs, assign technicians, and track every visit in one place. Simple field service software built for small and growing teams.</p>
        <div class="row actions"><?php fin_cta(); fin_demo()?></div>
        <div class="row benefits"><span><?php fin_icon('check',17)?>No credit card required</span><span><?php fin_icon('check',17)?>Free for 2 users</span></div>
    </div>
    <div class="hero-media">
        <img class="photo" src="<?=fin_asset('crew.webp')?>" fetchpriority="high" alt="Service technician checking his next job beside a work van" width="1402" height="1122">
        <div class="dispatch-card">
            <div class="bar"><strong>AC repair</strong><span class="status"><i></i>En route</span></div>
            <div class="meta"><?php fin_icon('clock',16)?>10:00 AM – 11:30 AM</div>
            <div class="meta"><?php fin_icon('map-pin',16)?>284 Oak Street, Austin</div>
            <div class="map"><img src="<?=fin_asset('route.svg')?>" alt="Example route to the service address"><span></span></div>
        </div>
    </div>
</section>
<section class="industries"><div class="wrap">
    <h2>Built for the trades</h2>
    <div class="trade-list"><?php foreach ($trades as $trade=>$icon):?><a href="#<?=strtolower($trade)?>" data-trade="<?=$trade?>"><?php fin_icon($icon,31)?><?=$trade?></a><?php endforeach?></div>
</div></section>
<section class="wrap section workflow" id="workflow">
    <div class="center"><div class="eyebrow">How it works</div><h2>From first call to finished job.</h2></div>
    <div class="split">
        <div class="steps">
            <?php foreach([['Book a job','Capture a call or share your booking link. Every request includes the customer, address and preferred time.'],['Dispatch your crew','Choose a technician and confirm the time. The job appears on their schedule with an assignment alert.'],['Follow the visit','Technicians mark each stop en route, on site and completed. Your office can check progress without calling.']] as $n=>$s):?>
            <button data-step="<?=$n?>" aria-pressed="<?=$n===0?'true':'false'?>"><b>0<?=$n+1?></b><span><strong><?=$s[0]?></strong><?=$s[1]?></span></button>
            <?php endforeach?>
        </div>
        <div class="example"><div class="board"><div class="bar"><h3>Dispatch board</h3><?php fin_icon('calendar-days')?></div><p id="trade-copy">Today’s schedule</p>
        <?php foreach(['AC repair','Filter replacement','Furnace inspection'] as $n=>$job):?>
        <div class="example-job"><small><?= ['10:00 AM','12:30 PM','03:00 PM'][$n]?></small><strong><?=$job?></strong><span class="status"><?= ['Booked','En route','Completed'][$n]?></span></div>
        <?php endforeach?></div></div>
    </div>
</section>
<section id="faq" class="section wrap faq">
<h2>Common questions</h2>
<?php foreach(['How do customers book a visit?'=>'Copy your booking link from the dashboard and share it with customers. A new request appears as a booked job, ready for your office to confirm and assign.',
'What can technicians see?'=>'Technicians can see their assigned jobs, customer contact details and alerts. Dispatchers manage the schedule across the team. Owners also manage membership and billing.',
'Can we start for free?'=>'Yes. The Starter plan includes two people, online booking, dispatch and job alerts. You can upgrade when you add crew members.',
'Does the crew need to download an app?'=>'No. Open the workspace in a phone browser to see assigned visits and update their status.'] as $q=>$a):?>
<details><summary><?=$q?><?php fin_icon('chevron-down')?></summary><p><?=$a?></p></details>
<?php endforeach?>
</section>
<section class="end center"><h2>Ready to schedule your first job?</h2><?php fin_cta()?></section>
