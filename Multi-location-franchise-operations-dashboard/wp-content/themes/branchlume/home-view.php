<?php defined('ABSPATH') || exit; ?>
<section class="splash">
    <div class="landscape" aria-hidden="true">
        <img src="<?=lume_asset('village.webp')?>" fetchpriority="high" alt="">
        <?php foreach(['west','east'] as $pin):?>
        <svg class="pin <?=$pin?>" viewBox="0 0 48 57"><path d="M24 55C21 53 3 36 3 23a21 21 0 0 1 42 0c0 13-18 30-21 32Z" fill="currentColor" stroke="#fff" stroke-width="3"/><circle cx="24" cy="23" r="8" fill="white"/></svg>
        <?php endforeach?>
    </div>
    <div class="headline">
        <h1>Every location.<br><em>One clear view.</em></h1>
        <p>Manage daily checklists, track performance, and resolve issues across every franchise location from one dashboard.</p>
        <div class="row actions"><?php lume_cta()?><a class="btn ghost" href="<?=lume_link('demo')?>"><svg width="16" height="18" viewBox="0 0 16 18" aria-hidden="true"><path d="M2 3Q2 1 4 2L14 8Q16 9 14 10L4 16Q2 17 2 15Z" fill="currentColor"/></svg>View live demo</a></div>
    </div>
</section>
<div class="showcase"><?php require __DIR__.'/preview.php'?></div>
<section class="wrap section" id="workflow">
    <div class="center"><span class="kicker">Daily operations</span><h2>One opening routine for every store.</h2></div>
    <div class="cards">
    <?php foreach([['owners','building-2','Franchise owners','Set the standard','Add your locations, give each lead access to their own store, and see which branches need help.'],['managers','clipboard-check','Operations managers','Assign the checklist','Choose a location and due date. Review completed tasks, resolve reported issues and sign off on the work.'],['leads','store','Location leads','Report from the floor','Check off each task on a phone. If equipment needs attention, flag the issue with a note for your manager.']] as [$id,$icon,$role,$title,$copy]):?>
        <article id="<?=$id?>"><span class="tile"><?php lume_icon($icon,26)?></span><small><?=$role?></small><h3><?=$title?></h3><p><?=$copy?></p></article>
    <?php endforeach?>
    </div>
    <div class="center"><a class="more" href="<?=lume_link('checklists')?>">See a sample checklist <?php lume_icon('arrow-right',18)?></a></div>
</section>
<section class="faq wrap section" id="faq">
    <h2>Frequently asked questions</h2>
    <?php foreach(['Can I start with just a few locations?'=>'Yes. Add your first location during signup and more from Locations. Starter includes three team members and all checklist features.',
    'Can a store see another store’s checklists?'=>'Location leads see only the store assigned to them. Managers and the owner can work across the network. Only owners manage roles and billing.',
    'What happens when a team flags an issue?'=>'The checklist appears in Issues with a note and the team gets an in-app alert. Once the tasks are complete, the lead can submit them for review. A manager or owner can approve or reopen the checklist.',
    'Can I try it before creating an account?'=>'Open the live demo to explore a sample network. Changes in the demo stay in your browser until you leave or reload the page.'] as $q=>$answer):?>
    <details><summary><?=$q?><?php lume_icon('chevron-down')?></summary><p><?=$answer?></p></details>
    <?php endforeach?>
</section>
<section class="end center"><h2>Start with your first location.</h2><?php lume_cta()?></section>
