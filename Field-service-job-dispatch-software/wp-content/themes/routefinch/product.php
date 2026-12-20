<?php defined('ABSPATH') || exit;
if(is_page('pricing')): ?>
<section class="wrap section">
    <div class="center intro"><span class="eyebrow">Pricing</span><h1>Room for your whole crew.</h1><p>Every plan includes unlimited jobs, online booking and dispatch alerts. Pay by team size in US dollars.</p></div>
    <div class="plans">
        <?php foreach(RF_PLANS as $key=>[$name,$price,$limit]):?>
            <article class="panel <?=$key==='team'?'featured':''?>">
                <h3><?=$name?></h3>
                <p class="price"><strong>$<?=$price?></strong> / month</p>
                <?php foreach(["Up to $limit users",'Booking link and dashboard','Job history and alerts','Role-based access'] as $feature):?>
                    <div class="row"><?php fin_icon('check',18)?><?=$feature?></div>
                <?php endforeach; fin_cta($price?'Choose '.$name:'Get started free',$key)?>
            </article>
        <?php endforeach?>
    </div>
    <p class="center hint">New workspaces start on Starter. Owners can change plans in Billing.</p>
</section>
<?php elseif(is_page('booking')):?>
<section class="section wrap">
    <div class="center intro"><span class="eyebrow">Online booking</span><h1>Put service requests on the board.</h1><p>Give customers one link to request a visit. Your dispatcher gets the details in a new job, ready to review.</p></div>
    <div class="split booking">
        <div><h2>Book field service visits in three steps.</h2>
            <ol><li>Share the booking link from your dashboard.</li><li>Customers enter their address, contact details, service and preferred time.</li><li>Review the request, confirm the time with the customer and assign a technician.</li></ol>
            <?php fin_cta('Create a booking link')?>
        </div>
        <div class="example"><div class="board"><div class="bar"><h3>Water heater repair</h3><span class="status booked">Booked</span></div><p>Sample request from Kim Lee</p>
        <div class="meta"><?php fin_icon('calendar-days',18)?>Tuesday, 9:30 AM</div>
        <div class="meta"><?php fin_icon('map-pin',18)?>21 Willow Lane</div>
        <div class="meta"><?php fin_icon('clipboard-list',18)?>No hot water since last night.</div>
        </div></div>
    </div>
</section>
<?php else:?>
<section class="section wrap">
    <div class="center intro"><span class="eyebrow">Compare tools</span><h1>Dispatch software vs. spreadsheets</h1><p>A shared sheet can be enough for a solo operator. Here’s what changes when your office and crew need to coordinate visits.</p></div>
    <div class="compare">
        <?php foreach([['Task','Typical spreadsheet','Routefinch'],['Booking','Type requests into rows or connect a form.','A customer submission creates a job.'],['Assignment','Add a name and notify the technician separately.','Assign a team member and send an in-app alert in one step.'],['Access','Manage file sharing or keep separate sheets.','Technicians see only their own visits.'],['Job progress','Agree on labels and update cells.','Advance from assigned to en route, on site and completed.'],['Customization','Build your own columns and formulas.','Use a standard job record, with notes for the details.']] as $row):?>
            <div><?php foreach($row as $cell):?><span><?=$cell?></span><?php endforeach?></div>
        <?php endforeach?>
    </div>
    <div class="row actions"><a class="btn" href="<?=fin_link('pricing')?>">Compare plans <?php fin_icon('arrow-right',18)?></a><?php fin_demo()?></div>
</section>
<?php endif;?>
