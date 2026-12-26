<?php defined('ABSPATH') || exit; ?>
<section class="wrap hero">
<div class="pitch">
<h1>Digital menus.<br><span>Smarter orders.<svg viewBox="0 0 264 22" fill="none" aria-hidden="true"><path d="M3 17Q104 -6 259 10Q268 12 257 15Q154 6 5 22Q-2 22 3 17" fill="currentColor"/></svg></span></h1>
<p>Create a beautiful QR menu, take orders in real time, and keep your kitchen in sync. All from one simple dashboard.</p>
<div class="cta"><a class="btn" href="<?=esc_url($start)?>"><?=$start_label?> <?php dl_icon('arrow'); ?></a>
<a class="btn outline" href="<?=esc_url(dl_url('demo'))?>"><?php dl_icon('play'); ?> Try live demo</a></div>
<div class="checks"><span><?php dl_icon('check'); ?> No credit card required</span><span><?php dl_icon('check'); ?> Set up in minutes</span></div>
</div>
<div class="hero-art">
<div class="plate"><img src="<?=esc_url(dl_asset('rigatoni.webp'))?>" width="1254" height="1254" fetchpriority="high" alt="Rigatoni in tomato sauce with fresh basil and parmesan"></div>
<svg class="rays" viewBox="0 0 99 91" fill="currentColor" aria-hidden="true"><path d="M59 45Q28 20 33 15Q40 7 64 40Q68 49 59 45M78 31Q68 -1 74 0Q82 -2 85 30Q83 39 78 31M44 64Q-2 60 0 53Q1 46 47 58Q56 64 44 64"/></svg>
<a class="scan" aria-label="Try the QR menu" href="<?=esc_url(dl_url('demo'))?>"><div id="demo-qr"></div><b>Scan to order</b></a>
<svg class="loop" viewBox="0 0 137 133" fill="none" aria-hidden="true"><path d="M8 124c46-11 87-64 52-63-41 1 9 90 55-50m-27 18 28-21 10 34" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
<div class="ticket">
<div class="ticket-top"><strong>Table 08</strong><span class="status"><i></i>New order</span></div>
<div class="lines"><div><span>2×</span> Rigatoni Rosa <b>$32.00</b></div><div><span>1×</span> Lemon Soda <b>$5.00</b></div></div>
<button id="accept">Accept order <?php dl_icon('check'); ?></button>
</div>
</div>
</section>
<section class="audience"><div class="wrap">
<h2>Built for every kind of kitchen</h2>
<div class="venues">
<?php
$venues = [
    'Restaurants'=>'M6 4v10q0 6 6 6t6-6V4M12 4v33M30 37V4Q22 9 23 22h7',
    'Cafés'=>'M4 12h25v9q0 11-12 11T4 21zM29 14h3a6 6 0 1 1-3 11M3 36h30M12 7V3m8 4V3',
    'Food trucks'=>'M7 32H2V9q0-3 3-3h20v24m-11 2h12m7 0h5V22l-5-9h-8m1 10h11M7 11h13v10H7zM4 22h18M14 32a4 4 0 1 1-8 0 4 4 0 1 1 8 0Zm20 0a4 4 0 1 1-8 0 4 4 0 1 1 8 0Z',
    'Bars & pubs'=>'M4 7h32L20 24ZM20 24v12m-8 0h16M10 13h20M23 16 34 3',
    'Bakeries'=>'M14 25Q9 18 11 9q8-5 18 0 2 9-3 16-6-3-12 0ZM10 12Q-1 14 4 28l9-4m17-12q11 2 6 16l-9-4M5 28q1 6 6 7l3-10m21 3q-1 6-6 7l-3-10',
];
foreach($venues as $name=>$path): ?>
<div><svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?=$path?>"/></svg><?=esc_html($name)?></div>
<?php endforeach; ?>
</div></div></section>
<section class="wrap section reveal" id="how">
<div class="eyebrow">How it works</div><h2>From first scan to last plate.</h2>
<div class="steps">
<?php foreach ([
    ['menus','qr','Build your menu','Add dishes, prices and photos. Share a QR code and mark dishes sold out as service unfolds.'],
    ['orders','ticket','Send orders to the kitchen','Guests scan, choose dishes and enter a table number. New tickets appear on your kitchen dashboard.'],
    ['team','people','Run the pass together','Give cooks access to tickets and managers control over the menu. Track every order until it’s served.']
] as $i=>[$anchor,$icon,$title,$copy]): ?>
<article id="<?=$anchor?>"><div class="step-icon"><?php dl_icon($icon); ?></div><h3><?=$title?></h3><p><?=$copy?></p></article>
<?php endforeach; ?></div>
<a class="link" href="<?=esc_url(dl_url('demo'))?>">Try a sample order <?php dl_icon('arrow'); ?></a></section>
<section class="wrap faq reveal" id="faq"><div><div class="eyebrow">FAQs</div><h2>Before you start</h2><a class="link" href="<?=esc_url(dl_url('pricing'))?>">Compare plans <?php dl_icon('arrow'); ?></a></div><div>
<?php foreach ([
    'Do guests need an app?'=>'No. Guests scan the QR code with a phone camera. The menu opens in a browser, where they can order without an account.',
    'Can I use the same QR code after a menu change?'=>'Yes. The code points to your workspace menu. New prices and availability appear the next time a guest opens or refreshes it.',
    'How will my kitchen know an order arrived?'=>'Keep the Orders screen open on a connected tablet or computer. It checks for new tickets every few seconds and shows an alert when one arrives.',
    'Where do guests pay?'=>'Guests pay your staff directly. Dishlark sends orders to the kitchen and totals the dishes so your team can collect payment at the table or counter.',
    'What’s included in the free plan?'=>'Starter includes one workspace, up to 20 dishes and three team members, including the owner. There is no order limit.'
] as $q=>$a): ?><details><summary><?=$q?></summary><p><?=$a?></p></details><?php endforeach; ?>
</div></section>
