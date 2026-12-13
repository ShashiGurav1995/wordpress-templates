<?php
$slides=[
    ['Independent fashion resale','Secondhand.','First choice','Discover unique pieces from independent sellers.','Shop new in','shop',[],'campaign.webp','Vintage leather','Outerwear'],
    ['The bag edit','Carry a','classic','From compact shoulder bags to roomy leather totes.','Shop bags','shop',['category'=>'Bags'],'8.webp','Bags','Bags'],
    ['The sports edit','A new','rotation','Discover pre-loved sneakers and everyday footwear.','Shop shoes','shop',['category'=>'Shoes'],'3.webp','Shoes','Shoes']
]; ?>
<section class="hero" aria-label="Featured collections" aria-roledescription="carousel">
<?php foreach($slides as $i=>[$tag,$line,$last,$copy,$cta,$page,$args,$file,$topic,$category]): $heading=$i?'h2':'h1'; ?>
<article class="slide s<?= $i ?>" <?= $i?'hidden':'' ?>>
<img class="campaign" src="<?= rv_asset($file) ?>" alt="" <?= !$i?'fetchpriority="high"':'loading="lazy"' ?>>
<div class="copy">
<div class="eyebrow"><?= rv_icon('spark',18) ?> <?= $tag ?></div>
<<?= $heading ?>><?= $line ?><br><?= $last ?><span class="red">.</span></<?= $heading ?>>
<p><?= $copy ?></p>
<a class="btn" href="<?= rv_link($page,$args) ?>"><?= $cta ?> <?= rv_icon('arrow',19) ?></a>
</div>
</article>
<?php endforeach; ?>
<div class="dots"><?php foreach($slides as $i=>$slide): ?><button aria-label="Show collection <?= $i+1 ?>" aria-pressed="<?= $i?'false':'true' ?>"></button><?php endforeach; ?></div>
<div class="arrows"><button aria-label="Previous collection"><?= rv_icon('back') ?></button><button aria-label="Next collection"><?= rv_icon('arrow') ?></button></div>
</section>
<section class="fresh">
<div class="row heading"><h2>Just in</h2><a class="more" href="<?= rv_link('shop') ?>">View all <?= rv_icon('arrow',18) ?></a></div>
<?php rv_grid(array_slice(rf_catalog(),0,5)); ?>
</section>
<section class="feature"><div class="row heading"><h2>Independent sellers</h2><a class="more" href="<?= rv_link('sellers') ?>">All sellers <?= rv_icon('arrow',18) ?></a></div>
<?php rv_sellers(rf_posts('closet',['numberposts'=>3,'order'=>'ASC'])); ?></section>
<div class="banner"><h2>Give your pieces a second life.</h2><a class="btn" href="<?= rv_link('sell') ?>">Start selling <?= rv_icon('arrow') ?></a></div>
