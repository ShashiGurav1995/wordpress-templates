<?php defined('ABSPATH') || exit; ?>
<section class="hero" aria-label="Market highlights" aria-roledescription="carousel">
<?php foreach([
    ['figs','Small batch.','Big flavor.','Discover exceptional specialty foods, crafted by independent makers across the country.','Explore the market','shop/'],
    ['products8','Golden layers.','Slow mornings.','Find hand-shaped loaves and buttery pastries from independent bakeries.','Shop the bakery','shop/?kind=0'],
    ['products2','Orchard fruit.','By the jar.','Bright berry preserves and citrus marmalades, made a few jars at a time.','Shop preserves','shop/?kind=1'],
] as $i=>[$photo,$first,$second,$copy,$button,$path]): ?>
<div class="slide <?=$i===0?'active':''?>" aria-hidden="<?=$i?'true':'false'?>">
    <img src="<?=bf_asset($photo.'.webp')?>" alt="" <?=$i?'loading="lazy"':'fetchpriority="high"'?>>
    <div class="wrap hero-copy">
        <<?=$i?'h2':'h1'?>><?=$first?><br><em><?=$second?></em></<?=$i?'h2':'h1'?>>
        <p><?=$copy?></p><a class="btn" href="<?=bf_url($path)?>"><?=$button?> <?=bf_icon('arrow')?></a>
    </div>
</div>
<?php endforeach; ?>
<div class="wrap controls"><div class="dots"><?php for($i=0;$i<3;$i++): ?><button aria-label="Show slide <?=$i+1?>" aria-pressed="<?=$i?'false':'true'?>"></button><?php endfor; ?></div>
<div class="arrows"><button aria-label="Previous slide"><?=bf_icon('arrow')?></button><button aria-label="Next slide"><?=bf_icon('arrow')?></button></div></div>
</section>
<div class="wrap">
<section class="categories">
<div class="row heading"><h2>Shop by category</h2><?php bf_link('shop/','Shop all'); ?></div>
<div class="cats"><?php foreach(bf_categories() as $i=>$cat): ?>
<a href="<?=bf_url('shop/?kind='.$i)?>"><span><img src="<?=bf_asset('cats'.$i.'.webp')?>" alt=""></span><?=esc_html($cat)?></a>
<?php endforeach; ?></div>
</section>
<section class="picks"><div class="row heading"><h2>Market favorites</h2><?php bf_link('compare/','Compare prices'); ?></div>
<?php bf_grid(array_slice(bf_posts(),0,8)); ?></section>
<section class="callout"><h2>Make something delicious?</h2><a class="btn" href="<?=bf_url('account/?mode=sell')?>">Sell on Batchfolk <?=bf_icon('arrow')?></a></section>
</div>
