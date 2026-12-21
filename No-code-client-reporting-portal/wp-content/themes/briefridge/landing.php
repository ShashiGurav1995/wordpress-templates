<?php defined('ABSPATH') || exit; ?>
<section class="hero">
<h1>Client reporting,<br>minus the <em>busywork.</em></h1>
<p>Build beautiful dashboards and share live reports with your clients in one branded portal. No code required.</p>
<div class="hero-actions">
<a class="button" href="<?=esc_url($start)?>"><?=$action_label?> <?php ridge_icon('arrow-right');?></a>
<a class="button secondary" href="<?=esc_url(ridge_url('demo'))?>"><?php ridge_icon('circle-play');?> View live demo</a>
</div>
</section>
<section class="preview" aria-label="Interactive sample dashboard">
<div id="app" class="app"><p class="loading">Loading dashboard…</p></div>
</section>
<section class="wrap section reveal" id="features">
<span class="overline">How it works</span><h2>From numbers to a <em>client-ready report.</em></h2>
<div class="columns">
<?php foreach([
    ['builder','layout-template','Build without code','Pick a template or start with a blank report. Paste a series of values to turn it into a chart and add a plain-language summary.'],
    ['portal','share-2','Send one link','Publish a read-only report under your workspace name. Each saved update appears at the same address the next time your client opens it.'],
    ['permissions','users','Control access','Invite editors to prepare reports and viewers to see published work. Revoke a client link when a project wraps up.']
] as [$id,$icon,$title,$copy]): ?>
<article class="card" id="<?=$id?>"><div class="tile"><?php ridge_icon($icon);?></div><h3><?=$title?></h3><p><?=$copy?></p></article>
<?php endforeach;?></div>
<a class="text-link" href="<?=esc_url(ridge_url('compare'))?>">Compare with spreadsheets <?php ridge_icon('arrow-right');?></a>
</section>
<section class="wrap section faq reveal" id="faq">
<div><span class="overline">FAQs</span><h2>Before you start</h2><a class="text-link" href="<?=esc_url(ridge_url('pricing'))?>">Explore pricing <?php ridge_icon('arrow-right');?></a></div>
<div><?php foreach([
    'Do my clients need an account?'=>'No. Anyone with a published report link can read that report. Send the link only to the intended recipients. Revoking it immediately blocks future visits.',
    'Where do the numbers come from?'=>'Enter measurements yourself or paste a row or column from a spreadsheet. Briefridge draws the chart and calculates changes from those numbers. It does not pull data from external accounts.',
    'Can I update a report after sharing it?'=>'Yes. Edit the figures or summary and save. Your client will see the updated version on their next visit or refresh.',
    'Who can edit reports?'=>'Owners and editors can create, change and publish reports. Workspace viewers can read all published reports. For just one report, send a client link.',
    'What can I try for free?'=>'The free plan supports three reports and two team members. The interactive demo lets you try editing sample data before you create an account.'
] as $question=>$answer): ?><details><summary><?=$question?><?php ridge_icon('plus');?></summary><p><?=$answer?></p></details><?php endforeach;?></div>
</section>
