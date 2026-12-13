<?php get_header(); ?>
<section class="hero">
<div class="wrap hero-in">
<div class="intro">
<h1>Surplus inventory.<br><em>Smarter sourcing.</em></h1>
<p>Buy and sell excess stock in bulk, directly from businesses.</p>
<?php lf_search(); ?>
<div class="popular"><b>Popular</b>
<?php foreach(['Headphones','T-shirts','Office chairs','Laptops'] as $word): ?><a href="<?=lf_link('marketplace',['q'=>$word])?>"><?=esc_html($word)?></a><?php endforeach; ?>
</div>
</div>
<img class="hero-art" fetchpriority="high" width="1536" height="1024" alt="Wholesale stock on a pallet with folded apparel, headphones, bottles and boxed goods" src="<?=esc_url(get_theme_file_uri('assets/hero.webp'))?>">
</div>
</section>
<?php lf_categories();
$lots=lf_stock();
if(!$lots)lf_empty('No inventory listed yet');
lf_shelf('Featured lots',array_slice($lots,0,8));
?>
<section class="wrap reasons reveal">
<div><?=lf_icon('boxes',29)?><div><h3>Buy in bulk</h3><p>See the unit price and lot total upfront.</p></div></div>
<div><?=lf_icon('message-square',29)?><div><h3>Talk directly to sellers</h3><p>Ask for details before you reserve.</p></div></div>
<div><?=lf_icon('shield-check',29)?><div><h3>Reviewed listings</h3><p>Every submission goes through moderation.</p></div></div>
</section>
<?php usort($lots,fn($a,$b)=>lf_discount($b->ID)<=>lf_discount($a->ID));
lf_shelf('Biggest discounts',array_slice(array_filter($lots,fn($p)=>lf_discount($p->ID)>0),0,8)); ?>
<section class="wrap banner reveal"><div><h2>Have extra stock?</h2><p>List your surplus and reach buyers looking for bulk inventory.</p></div><a href="<?=lf_link('sell')?>" class="btn">Sell inventory <?=lf_icon('arrow-up-right')?></a></section>
<?php get_footer(); ?>