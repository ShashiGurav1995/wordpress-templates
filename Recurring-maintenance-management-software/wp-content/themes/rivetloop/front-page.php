<?php get_header(); ?>
<section class="hero">
<div class="wrap split">
<div class="intro">
<div class="eyebrow"><?=rv_icon('repeat-2',20)?> Recurring maintenance software</div>
<h1>Put maintenance<br><span>on repeat.<svg aria-hidden="true" viewBox="0 0 365 25" preserveAspectRatio="none"><path fill="#ffba13" d="M2 20C56 4 222-6 333 6Q357 9 362 15C244 6 100 17 12 24Q0 26 2 20Z"/><path fill="#ffba13" d="M106 22Q215 5 322 17Q237 14 106 22Z"/></svg></span></h1>
<p>Schedule recurring jobs, assign your team, and track every task in one place. No spreadsheets, no missed maintenance.</p>
<div class="ctas"><?php rv_cta(); ?><a class="btn outline" href="<?=esc_url(rl_url('product-tour'))?>"><svg width="21" height="21" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 7.5 17 12l-7 4.5Z" fill="currentColor"/></svg>See how it works</a></div>
<div class="smallprint"><?=rv_icon('check',17)?> Free forever plan <i></i> <?=rv_icon('check',17)?> No credit card required</div>
</div>
<div class="art">
<svg class="sketch" aria-hidden="true" viewBox="0 0 600 480" fill="none" stroke="#192440" stroke-width="2" stroke-linecap="round">
<path stroke-dasharray="5 7" d="M160 82C38 73 9 149 50 180S99 138 48 167Q12 190 58 272M479 94C601 104 596 203 551 190S592 131 578 254"/>
<path d="M44 267l15 9 2-17M567 246l10 14 12-11"/>
<path stroke-width="4" d="M427 47l11-24m-1 40 30-15m-27 32 15 2M99 231l-15-11m19-2-3-14"/>
<path fill="#ffbc20" d="M207 11q1 16 14 18-12 2-14 18-2-15-14-18 12-2 14-18ZM531 49q1 10 10 12-9 2-10 13-2-11-10-13 8-2 10-12Z"/>
</svg>
<img class="technician" src="<?=esc_url(get_theme_file_uri('assets/tech.webp'))?>" width="1402" height="1122" fetchpriority="high" alt="Maintenance technician checking a tablet beside a rooftop HVAC unit">
<div class="float schedule"><div><?=rv_icon('calendar-days',26)?></div><span>HVAC inspection<small><?=rv_icon('repeat-2',14)?> Every month</small></span></div>
<div class="float completed"><div><?=rv_icon('check',24)?></div><span>Task completed<small>Next visit scheduled</small></span></div>
</div>
</div>
</section>
<section class="sectors"><div class="wrap">
<h2>Built for the teams that keep things running</h2>
<div><?php foreach(rv_industries() as $key=>$row): ?><a href="<?=esc_url(rl_url('industries').'#'.$key)?>"><?php require __DIR__.'/industry-icon.php'; ?><?=esc_html($row[0])?></a><?php endforeach; ?></div>
</div></section>
<section class="wrap section reveal" id="features">
<div class="center"><div class="eyebrow">How it works</div><h2>One schedule. Every service visit.</h2></div>
<div class="feature-grid">
<?php foreach([
['calendar-clock','Set the schedule','Choose a first due date and a repeat interval. Add the location and any instructions your technician will need.'],
['users','Assign the work','Give each job an owner. Technicians see their assignments, while managers can plan across the whole team.'],
['circle-check','Close the loop','Mark the visit complete to log the work and move the due date forward. See overdue jobs and upcoming visits in Alerts.']
] as $i=>$item): ?>
<article><div class="tile"><?=rv_icon($item[0],32)?></div><h3><?=esc_html($item[1])?></h3><p><?=esc_html($item[2])?></p></article>
<?php endforeach; ?></div><div class="center"><?php rv_link('product-tour','Try the interactive demo','textlink','arrow-right'); ?></div>
</section>
<section id="faq" class="reveal"><div class="wrap section"><h2>Common questions</h2>
<div><?php foreach([
'How does recurring maintenance management software work?'=>'Each schedule keeps a job, location, technician and repeat interval together. When a technician completes a visit, Rivetloop logs it and calculates the next due date.',
'What happens if a job is overdue?'=>'It stays visible in Alerts until you complete or reschedule it. Completing a late job advances it by one interval from its scheduled date, so no missed visit is silently skipped.',
'Can my technicians use Rivetloop on a phone?'=>'Yes. They can open the workspace in a mobile browser, read instructions and mark assigned visits complete.',
'Can I start for free?'=>'Yes. Starter includes three team members and ten recurring jobs. No payment details are needed.'
] as $q=>$a): ?><details><summary><?=esc_html($q)?><?=rv_icon('plus')?></summary><p><?=esc_html($a)?></p></details><?php endforeach; ?></div>
</div></section>
<section class="banner"><h2>Ready for your first schedule?</h2><?php rv_cta(); ?></section>
<?php get_footer(); ?>
