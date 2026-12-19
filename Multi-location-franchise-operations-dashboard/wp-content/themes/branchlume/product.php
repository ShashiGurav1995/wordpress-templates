<?php defined('ABSPATH') || exit; ?>
<?php if (is_page('demo')):?>
<div class="demo-page">
    <div class="center intro"><h1>Explore the dashboard</h1><p>Filter by location, open an issue or try checking off a store’s opening tasks. This demo resets when you reload.</p></div>
    <?php require __DIR__.'/preview.php'?>
</div>
<?php elseif(is_page('pricing')):?>
<section class="wrap section">
    <div class="center intro"><span class="kicker">Pricing</span><h1>One plan for all your locations.</h1><p>Choose a plan by team size. Every plan includes unlimited locations, checklists, issue tracking and reviews.</p></div>
    <div class="cards plans">
        <?php foreach(BL_PLANS as $key=>[$name,$price,$limit]):?>
            <article><h3><?=$name?></h3>
                <p class="price"><strong>$<?=$price?></strong> / month</p>
                <?php foreach(["Up to $limit users",'Unlimited locations','Reports and alerts','Role-based permissions'] as $feature):?>
                    <div class="row"><?php lume_icon('check',18)?><?=$feature?></div>
                <?php endforeach; lume_cta($price?'Choose '.$name:'Get started free',$key)?>
            </article>
        <?php endforeach?>
    </div>
    <p class="center">Prices in US dollars. Workspaces start on Starter. Owners can change plans in Billing.</p>
</section>
<?php elseif(is_page('checklists')):?>
<section class="wrap section">
    <div class="center intro"><span class="kicker">Checklist guide</span><h1>Open every store with the same checks.</h1><p>Use this franchise opening checklist as a starting point. Adapt the tasks to your stores and assign a due date.</p></div>
    <div class="cards">
        <?php foreach([['store','Before opening','Inspect the entrance and signs. Clear the aisles and confirm that the sales floor is ready.'],['clipboard-check','At the counter','Test the payment terminal, check stock levels and confirm that prices match the current promotion.'],['flag','Before sign-off','Flag any problems with a note. When all tasks are done, submit the checklist for a manager to review.']] as [$icon,$label,$text]):?>
            <article><span class="tile"><?php lume_icon($icon,26)?></span><h3><?=$label?></h3><p><?=$text?></p></article>
        <?php endforeach?>
    </div>
    <div class="center"><?php lume_cta('Create your checklist')?></div>
</section>
<?php else:?>
<section class="wrap section">
    <div class="center intro"><span class="kicker">Compare tools</span><h1>Franchise dashboard vs. spreadsheets</h1><p>Decide how your managers and location leads should share daily work, handle exceptions and report progress.</p></div>
    <div class="compare">
        <?php foreach([['Workflow','Typical shared spreadsheet','Branchlume'],['Access','Manage file sharing or keep separate copies per store.','Give a location lead access to one branch.'],['Daily tasks','Add rows, columns and formulas to match your process.','Assign a dated checklist with tasks for one location.'],['Issue tracking','Mark a cell and message a manager.','Flag a checklist with a note and trigger an in-app alert.'],['Approval','Record initials in a separate column.','Only managers and owners can approve submitted work.'],['Reporting','Maintain summary formulas and pivot tables.','View completion and approval totals by location.']] as $row):?>
            <div><?php foreach($row as $cell):?><span><?=$cell?></span><?php endforeach?></div>
        <?php endforeach?>
    </div>
    <div class="center"><a class="btn" href="<?=lume_link('demo')?>">Try the dashboard <?php lume_icon('arrow-right',19)?></a></div>
</section>
<?php endif?>
