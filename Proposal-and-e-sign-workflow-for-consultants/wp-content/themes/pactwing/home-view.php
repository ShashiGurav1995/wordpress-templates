<?php defined('ABSPATH') || exit; ?>
<section class="sky">
<div class="flight left" aria-hidden="true">
<svg viewBox="0 0 300 225"><path d="M-10 210C99 197 158 88 100 87C40 86 89 199 232 50"/></svg><img src="<?=wing_asset('plane.svg')?>" alt=""></div>
<div class="flight right" aria-hidden="true">
<svg viewBox="0 0 300 225"><path d="M-24 219C101 235 191 124 132 119C67 114 118 228 244 54"/></svg><img src="<?=wing_asset('plane.svg')?>" alt=""></div>
<div class="hero">
<span class="badge"><?=wing_icon('pen-tool')?>Built for consultants</span>
<h1>From proposal to <em>signed.<svg viewBox="0 0 220 21" aria-hidden="true"><path d="M3 17Q94 -5 216 10Q212 13 192 13Q104 7 3 20Z"/></svg></em></h1>
<p>Create professional proposals, collect e-signatures, and track<br class="wide"> every deal in one simple workspace.</p>
<div class="actions"><?=wing_cta()?><button class="btn second" data-demo="0"><?=wing_icon('circle-play')?>Watch demo</button></div>
</div>
<div id="preview" class="preview" aria-label="Interactive sample dashboard">
<div class="mock">
<aside><?=wing_brand()?>
<div class="mocknav">
<?php foreach([['layout-dashboard','Dashboard',-1],['file-text','Proposals',5],['users','Team',4],['bell','Alerts',6],['credit-card','Billing',7]] as [$icon,$title,$step]): ?>
<button <?=$step<0?'class="active" aria-current="page" disabled':'data-demo="'.$step.'"'?>><?=wing_icon($icon).$title?><?=$step===6?'<b>3</b>':''?></button>
<?php endforeach; ?></div>
<div class="person"><img alt="" src="<?=wing_asset('ava.jpg')?>">Olivia Reed</div>
</aside>
<div class="mockbody">
<div class="mocktop"><strong>Dashboard</strong><button class="range" aria-label="Change preview period"><?=wing_icon('calendar-days')?><span>Last 30 days</span><?=wing_icon('chevron-down')?></button>
<button class="btn" data-demo="0"><?=wing_icon('plus')?>New proposal</button></div>
<div class="stats">
<?php
$cards=[
['file-text','Proposals sent','48','16','12.5','M0 32Q8 29 14 21T29 19T46 14T64 11T78 12T96 4'],
['clock-3','Pending','12','4','8.2','M0 30Q9 26 16 16T31 18T49 21T65 12T80 13T96 6'],
['circle-check','Signed','32','11','18.4','M0 33Q6 32 17 22T31 21T49 16T66 10T81 13T96 3'],
['circle-dollar-sign','Total value','$84,500','$26,000','24.6','M0 32Q8 30 17 21T35 20T53 13T69 9T84 11T96 3']];
foreach($cards as $i=>[$icon,$label,$value,$week,$pct,$d]): ?>
<div class="metric c<?=$i?>"><div><i><?=wing_icon($icon)?></i><?=$label?></div><strong data-week="<?=$week?>"><?=$value?></strong><small><?=wing_icon('trending-up')?><?=$pct?>%</small>
<svg class="chart" viewBox="0 0 96 44"><defs><linearGradient id="g<?=$i?>" x2="0" y2="1"><stop stop-color="currentColor" stop-opacity=".24"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs><path d="<?=$d?>V44H0Z" fill="url(#g<?=$i?>)"/><path class="line" d="<?=$d?>" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" fill="none" pathLength="1"/></svg>
</div><?php endforeach; ?>
</div>
<div class="recent"><div>Recent proposals<button data-demo="5">View all <?=wing_icon('arrow-right')?></button></div>
<table><thead><tr><th>Proposal name</th><th>Client</th><th>Value</th><th>Status</th></tr></thead><tbody>
<?php foreach([['Brand Strategy','Layers','$8,500','Signed','layers'],['Growth Consulting','Orbit Labs','$6,000','Viewed','eye'],['Operations Audit','Vertex','$4,800','Sent','send'],['Market Research','Summit','$9,250','Signed','layers']] as [$name,$client,$price,$status,$icon]): ?>
<tr><td><button data-demo="2" data-project="<?=$name?>" data-client="<?=$client?>" data-fee="<?=$price?>"><?=wing_icon('file-text').$name?></button></td><td><?=wing_icon($icon).$client?></td><td><?=$price?></td><td><span class="status <?=$status?>"><?=$status?></span></td></tr>
<?php endforeach; ?></tbody></table>
</div></div></div>
<button class="signed-card" data-demo="3"><span><?=wing_icon('circle-check')?>Proposal signed</span><b>Alex Morgan</b><small>Alex Morgan · Layers</small></button>
</div>
</section>
<section id="workflow" class="section reveal">
<div class="center"><div class="eyebrow">How it works</div><h2>One link from draft to signature</h2></div>
<div class="grid">
<?php foreach([['file-signature','Write the proposal','Set the scope, name your fee and add a client. Duplicate a past proposal for a head start.'],['send','Share a private link','Send the link through your usual email. See when it opens and follow up from your dashboard.'],['signature','Collect a signature','Your client reviews the terms and signs in their browser. Both sides can print a dated copy.']] as $i=>[$icon,$title,$desc]): ?>
<article><i><?=wing_icon($icon)?></i><h3><?=$title?></h3><p><?=$desc?></p><button class="text-link" data-demo="<?=$i?>">Try this step <?=wing_icon('arrow-right')?></button></article>
<?php endforeach; ?></div>
</section>
<section id="teams" class="section team-band reveal">
<div><div class="eyebrow">Team workspaces</div><h2>Keep everyone in the loop</h2><p>Bring your team into one workspace. Choose who can edit proposals and who can follow progress.</p><a class="text-link" href="<?=wing_href('pricing')?>">Explore plans <?=wing_icon('arrow-right')?></a></div>
<div class="roles"><?php foreach(['Owner'=>'Manage the team and plan','Editor'=>'Prepare and share proposals','Viewer'=>'Review progress and alerts'] as $role=>$desc): ?><div><?=wing_icon('user-round')?><strong><?=$role?></strong><?=$desc?></div><?php endforeach;?></div>
</section>
<section class="section faq reveal" id="faq"><h2>Common questions</h2>
<?php foreach(['Can clients sign without an account?'=>'Yes. Clients open their private link, enter the recipient email, type their full name and confirm their consent.','Can I edit a proposal after sharing it?'=>'Withdraw an unsigned proposal to disable its link. Duplicate it, make changes and create a new link. Signed proposals stay locked.','What does the free plan include?'=>'Starter includes three team seats and five new signing links per calendar month. Drafts are unlimited.','Can I keep a PDF copy?'=>'Yes. Choose Print or save PDF on a proposal, then select Save as PDF in your browser.'] as $q=>$a): ?><details><summary><?=$q?><?=wing_icon('plus')?></summary><p><?=$a?></p></details><?php endforeach; ?>
</section>
<section class="end"><h2>Ready for your first proposal?</h2><?=wing_cta()?></section>
<dialog id="tour" aria-label="Interactive proposal demo"><button aria-label="Close demo" class="close"><?=wing_icon('x')?></button>
<div class="eyebrow">Interactive demo</div>
<form id="sample">
<section><h2>Draft a proposal</h2><label>Project title<input name="title" required maxlength="60" value="Brand Strategy"></label><label>Project fee (USD)<input type="number" required min="1" max="999999999" name="fee" value="8500"></label><p class="sample-scope">One positioning workshop and a brand messaging guide, delivered within four weeks.</p></section>
<section hidden><h2>Share with your client</h2><div class="sample-summary"></div><p>Alex Morgan at <span class="sample-client">Layers</span> will receive a private link. In this demo, you’ll open it as Alex.</p></section>
<section hidden><h2>Review and sign</h2><div class="sample-summary"></div><p class="sample-scope">One positioning workshop and a brand messaging guide, delivered within four weeks.</p><label>Type a sample signature<input name="signature" required value="Alex Morgan" maxlength="60"></label><b class="script"></b></section>
<section hidden><h2>Proposal signed</h2><div class="sample-summary"></div><b class="script"></b><p>Signed by <span id="signed-by"></span>. In your workspace, a signed proposal triggers an alert and locks the terms.</p></section>
<section hidden><h2>Team access</h2><p>Olivia Reed owns this sample workspace. As an owner, you can invite editors to prepare proposals and viewers to follow progress.</p></section>
<section hidden><h2>Sample proposals</h2><p>Choose a proposal to try the client signing experience.</p><div id="sample-rows"></div></section>
<section hidden><h2>Recent alerts</h2><p>Alex Morgan signed Brand Strategy.</p><p>Growth Consulting was opened.</p><p>A signing link was created for Operations Audit.</p></section>
<section hidden><h2>Workspace billing</h2><p>This example uses the Studio plan. Your own workspace starts on Starter with five signing links each month and three seats.</p><a class="text-link" href="<?=wing_href('pricing')?>">Compare plans <?=wing_icon('arrow-right')?></a></section>
<div class="actions"><button type="button" class="back">Back</button><button class="btn next">Next</button><?=wing_cta()?></div><small>Sample only. Nothing is sent or saved.</small></form></dialog>