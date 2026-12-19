<?php
defined('ABSPATH') || exit;
$menu=['Overview'=>'layout-dashboard','Subscriptions'=>'repeat','Customers'=>'users','Invoices'=>'receipt-text','Plans'=>'layers','Automations'=>'zap','Alerts'=>'bell'];
$stats=[
    ['Monthly recurring revenue','$48,210','12.8','#a182ff'],
    ['Active subscriptions','1,284','8.2','#44dfc3'],
    ['Total customers','1,056','5.6','#68afff'],
    ['Churn rate','2.1%','0.4','#ff927a'],
];
$cta=is_user_logged_in()?tl_app_url():tl_url('signup');
?>
<section class="summit" aria-labelledby="main-title">
    <div class="sky" aria-hidden="true">
        <img src="<?=esc_url(tlt_asset('photos/summit.webp'))?>" width="1774" height="887" alt="" fetchpriority="high">
        <div class="stars"></div>
    </div>
    <div class="intro">
        <a class="announcement" href="#automations"><?=tlt_icon('sparkles',15)?>Introducing automated payment retries<?=tlt_icon('chevron-right',14)?></a>
        <h1 id="main-title"><span>Subscription billing</span> <span>built for startups.</span></h1>
        <p>Manage subscriptions, automate invoices, and track recurring revenue in one simple dashboard.</p>
        <div class="actions">
            <a class="btn primary big magnet" href="<?=esc_url($cta)?>"><?=is_user_logged_in()?'Open dashboard':'Start for free'?> <?=tlt_icon('arrow-right',19)?></a>
            <a class="btn ghost big" href="#preview" data-tour><?=tlt_icon('play',16)?>View demo</a>
        </div>
    </div>
    <div class="frame" id="preview" tabindex="-1" role="region" aria-label="Interactive dashboard with sample data">
        <div class="preview">
            <aside>
                <div class="demo-brand"><img src="<?=esc_url(tlt_asset('mark.svg'))?>" width="28" height="28" alt="">Recurveil</div>
                <nav aria-label="Demo dashboard">
                    <?php foreach($menu as $page=>$icon):?>
                    <button type="button" data-panel="<?=esc_attr($page)?>" aria-pressed="<?=$page==='Overview'?'true':'false'?>"><?=tlt_icon($icon,17)?><?=esc_html($page)?></button>
                    <?php endforeach?>
                </nav>
                <span class="sample">Sample workspace</span>
            </aside>
            <div class="preview-body">
                <header>
                    <h2 aria-live="polite">Overview</h2>
                    <label class="period"><?=tlt_icon('calendar',15)?>
                        <select aria-label="Dashboard period">
                            <?php foreach([7,30,90] as $days):?><option value="<?=$days?>" <?=$days===30?'selected':''?>>Last <?=$days?> days</option><?php endforeach?>
                        </select><?=tlt_icon('chevron-down',13)?>
                    </label>
                    <button class="demo-bell" type="button" aria-label="Show demo alerts" data-panel="Alerts"><?=tlt_icon('bell',19)?></button>
                    <img src="<?=esc_url(tlt_asset('photos/demo-avatar.webp'))?>" width="33" height="33" alt="Demo user">
                </header>
                <div class="overview">
                    <div class="stats">
                    <?php foreach($stats as $i=>[$label,$value,$change,$color]):?>
                        <div class="stat" style="--accent:<?=$color?>;--i:<?=$i?>">
                            <span><?=esc_html($label)?></span>
                            <div><strong><?=$value?></strong><small><?=tlt_icon('arrow-up-right',13)?><span><?=$change?>%</span></small></div>
                            <svg viewBox="0 0 180 42" preserveAspectRatio="none" aria-hidden="true">
                                <defs><linearGradient id="shade<?=$i?>" x2="0" y2="1"><stop stop-color="<?=$color?>" stop-opacity=".3"/><stop offset="1" stop-color="<?=$color?>" stop-opacity="0"/></linearGradient></defs>
                                <path class="shade" fill="url(#shade<?=$i?>)"/><path class="trend" pathLength="1"/>
                            </svg>
                        </div>
                    <?php endforeach?>
                    </div>
                    <div class="demo-charts">
                        <div class="revenue">
                            <h3>Recurring revenue</h3>
                            <div class="plot">
                                <div class="axis"><span>$50k</span><span>$40k</span><span>$30k</span><span>$20k</span></div>
                                <svg viewBox="0 0 600 180" preserveAspectRatio="none" role="img" aria-label="Monthly recurring revenue trend">
                                    <defs><linearGradient id="revenue-shade" x2="0" y2="1"><stop stop-color="#9972ff" stop-opacity=".42"/><stop offset="1" stop-color="#8456ff" stop-opacity=".01"/></linearGradient></defs>
                                    <path class="shade" fill="url(#revenue-shade)"/><path class="trend" pathLength="1"/>
                                </svg>
                                <output hidden></output>
                                <div class="dates"></div>
                            </div>
                        </div>
                        <div class="distribution">
                            <h3>Subscriptions by plan</h3>
                            <div class="donut"><b>1,284</b><span>Active</span></div>
                            <div class="legend"><span>Starter</span><span>Pro</span><span>Team</span></div>
                        </div>
                    </div>
                </div>
                <div class="demo-list" hidden></div>
            </div>
        </div>
    </div>
    <div class="demo-caption">Explore the dashboard with sample data <a href="<?=esc_url(tl_url('book-a-demo'))?>">Book a walkthrough <?=tlt_icon('arrow-right',15)?></a></div>
</section>
