<?php defined('ABSPATH') || exit; ?>
<section id="preview" aria-label="Interactive franchise dashboard with example data">
    <div class="preview">
        <aside>
            <?php lume_logo()?>
            <nav aria-label="Sample dashboard">
            <?php foreach(['Overview'=>'layout-dashboard','Locations'=>'store','Checklists'=>'clipboard-check','Issues'=>'flag','Reports'=>'chart-no-axes-column','Team'=>'users'] as $title=>$icon):?>
            <button data-view="<?=$title?>" class="<?=$title==='Overview'?'chosen':''?>"><?php lume_icon($icon,18)?><?=$title?><?php if($title==='Issues'):?><b id="issue-total">12</b><?php endif?></button>
            <?php endforeach?>
            </nav>
            <small>Demo workspace</small>
        </aside>
        <div class="desk">
            <div class="desk-head bar">
                <h2 id="desk-title">Operations overview</h2>
                <div class="tools row">
                    <label><?php lume_icon('map-pin',16)?><select id="branch" aria-label="Filter demo locations"><option value="-1">All locations</option></select><?php lume_icon('chevron-down',14)?></label>
                    <label><?php lume_icon('calendar-days',16)?><select id="period" aria-label="Reporting period"><option value="7">Last 7 days</option><option value="30">Last 30 days</option><option value="90">Last 90 days</option></select><?php lume_icon('chevron-down',14)?></label>
                    <button class="notify" data-view="Alerts" aria-label="View demo alerts"><?php lume_icon('bell',20)?></button>
                    <button data-view="Team" aria-label="View demo team"><img class="avatar" width="33" height="33" src="<?=lume_asset('alex.jpg')?>" alt=""></button>
                </div>
            </div>
            <div class="stats" id="stats">
                <?php foreach([['store','Total locations','24','Locations'],['circle-check','Task completion','94%','Checklists'],['triangle-alert','Open issues','12','Issues'],['shield-check','Compliance','96%','Reports']] as $n=>[$icon,$name,$value,$view]):?>
                <button class="metric m<?=$n?>" data-view="<?=$view?>">
                    <span class="row"><i><?php lume_icon($icon,18)?></i><?=$name?></span>
                    <span class="bar"><strong><?=$value?></strong><span class="spark"></span></span>
                    <small></small>
                </button>
                <?php endforeach?>
            </div>
            <div class="demo-body" aria-live="polite"></div>
        </div>
    </div>
    <div class="demo-caption bar"><span>Interactive preview · Sample data</span><a href="<?=lume_link('signup')?>">Create your workspace <?php lume_icon('arrow-right',15)?></a></div>
</section>
