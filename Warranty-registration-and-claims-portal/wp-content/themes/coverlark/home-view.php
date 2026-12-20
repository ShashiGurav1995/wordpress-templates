<?php defined('ABSPATH') || exit; ?>
<section class="hero"><div class="wrap">
<div class="intro">
<div class="eyebrow"><?=cl_icon('shield-check',19)?> Warranty management software</div>
<h1>Warranties &amp;<br>claims, <em>sorted.<svg viewBox="0 0 240 19" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M1 14Q87 -8 231 6Q244 8 237 12Q123 5 13 18Q-2 20 1 14Z"/></svg></em></h1>
<p>Register products, track coverage, and resolve warranty claims in one simple portal for your team and customers.</p>
<div class="actions"><?php cl_start()?><button class="btn secondary" data-tour><?=cl_icon('circle-play',22)?> See how it works</button></div>
<div class="perks"><?=cl_icon('check',17)?>No credit card required <?=cl_icon('check',17)?>Free plan available</div>
</div>
<div class="art" aria-label="Example warranty and claim">
<svg class="doodles" aria-hidden="true" viewBox="0 0 600 520" fill="none" stroke="#171715" stroke-linecap="round" stroke-linejoin="round">
<path fill="#ffdf75" stroke="none" d="M124 136C192 48 340 37 453 102S570 295 484 395 291 492 177 434 42 238 124 136"/>
<path stroke-width="2.2" stroke-dasharray="7 8" d="M30 336C-14 278 49 195 87 214 126 233 56 281 57 220 57 160 135 147 169 167M412 411C541 434 660 229 529 224 490 222 512 289 566 237 591 214 576 162 546 145"/>
<g stroke-width="3.2"><path d="m545 162-3-21 21 5M42 321l-10 20-20-9"/>
<path fill="#fffdf6" d="M513 48q1 30 26 32-23 2-26 32-2-30-25-32 23-2 25-32Z"/>
<path fill="#171715" d="M550 43q1 14 13 16-12 1-13 17-2-15-13-16ZM95 360q1 27 22 29-21 3-22 27-2-24-22-27 20-2 22-29Z"/>
<path d="m138 448-12 21m31-15-2 16m-36-39-18 12M278 41l-9-21m28 16 3-20m-40 37-15-11"/>
</g></svg>
<img class="phones" fetchpriority="high" alt="Illustrated cobalt blue wireless headphones" src="<?=cl_asset('headphones.png')?>">
<div class="sticker registered"><span><?=cl_icon('shield-check',30)?></span><div><strong>Warranty active</strong><small>2 years of coverage</small></div></div>
<div class="sticker approved"><div class="spread"><strong>Claim #1042</strong><span>Approved</span></div><div class="track"><i></i><i></i><i></i></div><div class="spread"><small>Submitted</small><small>In review</small><small>Approved</small></div></div>
</div>
</div></section>
<section class="industries"><div class="wrap">
<h2>Built for businesses across industries</h2>
<div><?php foreach(['headphones'=>'Electronics','washing-machine'=>'Appliances','armchair'=>'Furniture','drill'=>'Power tools','bike'=>'Sporting goods'] as $ico=>$name):?><span><?=cl_icon($ico,34)?><?=$name?></span><?php endforeach;?></div>
</div></section>
<section class="wrap section workflow">
<div class="eyebrow">How it works</div>
<h2>From registration to resolution.</h2>
<div class="cards">
<?php foreach([
['registration','brands','package-check','Register each product','Give customers a registration link or log a purchase yourself. Save the serial number, purchase date and coverage term together.'],
['claims','support','clipboard-list','Review a claim','Open a claim with the product details already attached. Check the issue and coverage dates before recording a decision.'],
['access','customers','users','Keep everyone updated','Customers can see decisions and notes in their portal. Your team gets a shared activity log with access based on each person’s role.']
] as [$id,$anchor,$ico,$title,$desc]):?>
<article id="<?=$id?>" class="feature reveal"><span id="<?=$anchor?>"><?=cl_icon($ico,38)?></span><h3><?=$title?></h3><p><?=$desc?></p></article>
<?php endforeach;?>
</div>
<button data-tour class="textlink"><?=cl_icon('circle-play')?> Try the interactive demo</button>
</section>
<section class="faq section" id="faq"><div class="wrap"><h2>Common questions</h2><div>
<?php foreach([
'How do customers register a warranty?'=>'Share your customer link from the Team page. Customers create a private login and enter the product and purchase details. Your staff checks the coverage before activating the warranty.',
'Who can approve claims?'=>'Owners and agents can approve or decline claims and leave a note for the customer. Viewers can read records without changing them.',
'Will customers see other claims?'=>'Customers only see their own registrations and related claims. They can sign in to check status changes at any time.',
'Can we start for free?'=>'Yes. The Starter plan includes two staff seats, customer access and the full registration and claims workflow. You can switch plans when you need more staff seats.'
] as $q=>$a):?><details><summary><?=$q?><?=cl_icon('plus')?></summary><p><?=$a?></p></details><?php endforeach;?>
</div></div></section>
<section class="wrap outro"><h2>Ready to simplify warranties?</h2><?php cl_start()?></section>
