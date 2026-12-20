<?php get_header();?>
<main>
<section class="wrap hero">
<div class="intro">
<div class="eyebrow"><?=finch_icon('exchange')?>Returns &amp; exchange management</div>
<h1>Turn returns<br>into <span>revenue.<svg viewBox="0 0 360 25" preserveAspectRatio="none" aria-hidden="true"><path d="M4 20Q154 -4 354 12Q217 7 73 23" /></svg></span></h1>
<p>Manage returns, simplify exchanges, and keep more sales with one easy-to-use workspace for your team.</p>
<div class="buttons"><?=finch_cta()?><a class="btn outline" href="<?=finch_url('demo')?>"><?=finch_icon('play')?>View live demo</a></div>
<div class="assurance"><?=finch_icon('check')?>No credit card required<span></span><?=finch_icon('check')?>Free plan available</div>
</div>
<div class="art" aria-hidden="true">
<div class="parcel"><img src="<?=finch_asset('parcel.webp')?>" width="1254" height="1254" alt="" fetchpriority="high">
<img class="stamp" src="<?=finch_asset('finch.svg')?>" alt=""></div>
<svg class="doodle" viewBox="0 0 155 114"><path d="M4 83C37 85 89 56 73 30S26 56 65 84C91 103 128 76 144 40M118 52L146 36L148 68"/></svg>
<svg class="rays" viewBox="0 0 64 62"><path d="M8 30 19 4M24 39 52 16M35 55 60 50"/></svg>
<div class="bubble requested"><i><?=finch_icon('return')?></i>Return requested</div>
<div class="bubble approved"><i><?=finch_icon('check')?></i><div>Exchange approved<small>Order #1048</small></div></div>
</div>
</section>
<section class="channels">
<div class="wrap"><h2>Track returns across your sales channels</h2>
<div class="logos"><?php foreach(['shopify'=>'Shopify','amazon'=>'Amazon','woo'=>'WooCommerce','etsy'=>'Etsy','ebay'=>'eBay'] as $key=>$name):?><img class="<?=$key?>" src="<?=finch_asset($key.'.svg')?>" alt="<?=$name?>"><?php endforeach;?></div>
</div>
</section>
<section id="workspace" class="wrap section reveal">
<div class="center"><h2>One inbox for <em>every return.</em></h2>
<p>Try it with sample orders. Your changes reset when you reload.</p></div>
<div class="stage"><div id="app"></div></div>
</section>
<section class="wrap uses reveal">
<?php foreach([
['support','return','Customer support','Log a request','Capture the order number, customer details and reason for the return while the conversation is fresh.','requests','Open the inbox'],
['operations','exchange','Store operations','Find the right replacement','Record the new size or style, approve the exchange and mark the original item received.','exchanges','Track exchanges'],
['owners','clock','Business owners','Catch stalled returns','Set a time limit for each stage. See which orders need a follow-up before the customer has to ask.','alerts','Explore alerts']
] as [$id,$icon,$team,$heading,$body,$tab,$link]):?>
<article id="<?=$id?>"><?=finch_icon($icon)?><strong><?=$team?></strong><h3><?=$heading?></h3><p><?=$body?></p><a href="<?=finch_url('demo')?>#<?=$tab?>"><?=$link?> <?=finch_icon('arrow')?></a></article>
<?php endforeach;?>
</section>
<section id="faq" class="wrap section reveal">
<h2>Common questions</h2>
<?php foreach([
'How does Swapfinch handle exchanges?'=>'Choose Exchange when you create a request and enter the replacement item. Approve the request, mark the return received, then complete it after your team ships the replacement.',
'Does it connect to my store?'=>'You enter orders manually and select a sales channel such as Shopify, WooCommerce, Etsy, Amazon or eBay. This version does not sync with store accounts, issue refunds or create shipping labels.',
'How do alerts work?'=>'Open requests appear in Alerts when they stay in one stage longer than your workspace limit. Owners can adjust this in Settings.',
'Can I work with my team?'=>'Yes. Owners manage billing and invitations. Agents can create and update requests. Viewers can follow progress with read-only access.',
'Is there a free plan?'=>'Yes. Start with three seats and unlimited manual requests. Growth expands your workspace to 15 seats.'
] as $q=>$answer):?><details><summary><?=$q?></summary><p><?=$answer?></p></details><?php endforeach;?>
</section>
<section class="wrap endcap"><h2>Ready for your next return?</h2><?=finch_cta('black')?></section>
</main>
<?php get_footer();?>
