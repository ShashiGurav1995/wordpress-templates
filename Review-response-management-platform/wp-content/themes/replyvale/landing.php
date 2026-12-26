<?php defined('ABSPATH') || exit; ?>
<section class="hero">
<div class="landscape"></div>
<div class="sky">
<?php foreach(['google','facebook','yelp','trustpilot'] as $source): ?>
<div class="float <?=$source?>" aria-hidden="true"><img alt="" src="<?=rv_asset($source.'.svg')?>"></div>
<?php endforeach; ?>
<div class="pitch">
<h1>Every review deserves<br>a <em>great reply.</em></h1>
<p>Manage reviews from every platform, craft personal replies, and keep your team in sync. All in one inbox.</p>
<div class="buttons"><?=rv_cta()?><button class="btn light" data-tour><?=rv_icon('play',17)?>See how it works</button></div>
</div>
</div>
<?php require __DIR__.'/sample.php'; ?>
</section>
<section class="section wrap center" id="workflow">
<span class="eyebrow">How it works</span><h2>From first read to <em>final reply.</em></h2>
<div class="grid steps">
<?php foreach([
['inbox','Collect the details','Paste a review, add its star rating and source link, then give a teammate responsibility for the reply.'],
['messages-square','Write it together','Draft a personal response. Send it for approval so a manager can check the details and tone.'],
['circle-check-big','Close the loop','Copy the approved reply, post it on the original site and mark it as replied. Track progress from your dashboard.']
] as [$icon,$title,$text]):?>
<article><span class="square"><?=rv_icon($icon,27)?></span><h3><?=$title?></h3><p><?=$text?></p></article>
<?php endforeach; ?>
</div>
<a class="text-link" href="<?=rv_url('compare')?>">Compare with spreadsheets <?=rv_icon('arrow-right')?></a>
</section>
<section id="faq" class="section faq"><div class="wrap split"><div>
<span class="eyebrow">FAQs</span><h2>Good to know.</h2><a class="text-link" href="<?=rv_url('book-a-demo')?>">Book a demo <?=rv_icon('arrow-right')?></a></div>
<div><?php foreach([
'Which review sites can I use?'=>'You can add reviews from Google, Yelp, Facebook, Trustpilot, Tripadvisor or another site. Paste in the review and its link. Replyvale keeps the work in one inbox while you post the final response on the original site.',
'Can I give my team different permissions?'=>'Yes. Contributors can log reviews and draft responses. Managers can approve and track replies. Owners also manage teammates and billing.',
'How will I know when a reply needs attention?'=>'Your workspace alerts show new reviews, assignments and changes to drafts. The dashboard also highlights unanswered low ratings.',
'Can I start for free?'=>'Yes. Start with up to three people in one workspace. No payment details are required.'
] as $q=>$answer): ?><details><summary><?=$q?><?=rv_icon('plus',21)?></summary><p><?=$answer?></p></details><?php endforeach;?></div></div></section>
<section class="closing center"><h2>Ready for your next review?</h2><?=rv_cta()?></section>
<dialog id="tour" aria-label="Replyvale product tour"><button aria-label="Close tour" class="close"><?=rv_icon('x')?></button><div class="tour-content"></div>
<div class="bar"><button class="back"><?=rv_icon('arrow-left')?> Back</button><div class="progress"></div><button class="btn next">Next <?=rv_icon('arrow-right')?></button></div></dialog>
