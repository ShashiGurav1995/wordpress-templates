<?php
defined('ABSPATH') || exit;
$home=is_front_page();
$saved=is_page('saved');
$style=cv_query('style','All editors');
if(!isset(CV_CATEGORIES[$style]))$style='All editors';
$q=cv_query('q');
$sort=cv_query('sort');
$budget=absint(cv_query('budget'));
$delivery=absint(cv_query('delivery'));
$rating=(float)cv_query('rating');
$filters=count(array_filter([$budget,$delivery,$rating]));
$list=array_filter(cv_posts('editor'),function($p)use($q,$style,$budget,$delivery,$rating){
    if($style!=='All editors' && $style!==cv_meta($p,'category'))return false;
    if($budget && cv_meta($p,'price')>$budget)return false;
    if($delivery && cv_meta($p,'days')>$delivery)return false;
    if($rating && (float)cv_rating($p->ID)[0]<$rating)return false;
    $haystack=$p->post_title.' '.$p->post_content;
    foreach(['service','category','city','software'] as $key)$haystack.=' '.cv_meta($p,$key);
    foreach(preg_split('/[\s-]+/',$q,-1,PREG_SPLIT_NO_EMPTY) as $term){
        if(stripos($haystack,$term)===false)return false;
    }
    return true;
});
if($sort)usort($list,fn($a,$b)=>match($sort){
    'low'=>cv_meta($a,'price')<=>cv_meta($b,'price'),
    'high'=>cv_meta($b,'price')<=>cv_meta($a,'price'),
    'fast'=>cv_meta($a,'days')<=>cv_meta($b,'days'),
    'best'=>(float)cv_rating($b->ID)[0]<=>(float)cv_rating($a->ID)[0],
    default=>0
});
if(!$saved): ?>
<section class="<?=$home?'hero':'lookup'?>">
<div class="wrap">
<h1><?=$home?'Find your perfect<br>video editor<span>.</span>':'Browse video editors'?></h1>
<form class="search" action="<?=esc_url(cv_url('editors'))?>">
<?=cv_icon('search',23)?><input type="search" name="q" aria-label="Search editors" value="<?=esc_attr($q)?>" placeholder="Search by style, skill, or editor">
<button class="btn orange">Search</button>
</form>
<?php if($home):?>
<div class="popular">Popular<?php foreach(['YouTube','Short-form','Music videos','Weddings'] as $example):?><a href="<?=esc_url(cv_url('editors',['style'=>$example]))?>"><?=$example?></a><?php endforeach?></div>
<button class="showreel" data-play="<?=esc_url(cv_asset('reel12.mp4'))?>" data-title="Cutrove showreel"><span><?=cv_icon('play',17)?></span> Watch showreel</button>
<?php endif?>
</div></section>
<div class="category-bar"><div class="wrap categories">
<?php foreach(CV_CATEGORIES as $label=>$icon):
$args=array_filter(['style'=>$label==='All editors'?'':$label,'sort'=>$sort,'q'=>$q,'delivery'=>$delivery,'budget'=>$budget,'rating'=>$rating]);?>
<a <?=$style===$label?'aria-current="true"':''?> href="<?=esc_url(cv_url('editors',$args))?>"><?=cv_icon($icon,25)?><?=esc_html($label)?></a>
<?php endforeach?>
</div></div>
<?php endif?>
<section class="directory wrap <?=$saved?'saved-list':''?>">
<div class="row toolbar">
<<?=$saved?'h1':'h2'?>><?=esc_html($saved?'Saved editors':($home?'Featured editors':($q?'Results for “'.$q.'”':($style==='All editors'?'All editors':$style.' editors'))))?><?php if(!$home && !$saved):?> <small>(<?=count($list)?>)</small><?php endif?></<?=$saved?'h1':'h2'?>>
<?php if(!$saved):?>
<form action="<?=esc_url(cv_url('editors'))?>" class="options">
<input type="hidden" name="q" value="<?=esc_attr($q)?>"><input type="hidden" name="style" value="<?=esc_attr($style)?>">
<button class="pill" id="filters" type="button"><?=cv_icon('sliders-horizontal',17)?>Filters<?=$filters?' ('.$filters.')':''?></button>
<label class="pill sort"><span>Sort by</span> <strong></strong><?=cv_icon('chevron-down',16)?>
<select name="sort" aria-label="Sort by"><?php foreach([''=>'Recommended','low'=>'Lowest price','high'=>'Highest price','best'=>'Top rated','fast'=>'Fastest delivery'] as $v=>$s):?>
<option value="<?=$v?>" <?php selected($sort,$v)?>><?=$s?></option>
<?php endforeach?></select></label>
<dialog id="filter-dialog"><div class="row"><h2>Filters</h2><button type="button" data-close aria-label="Close"><?=cv_icon('x')?></button></div>
<label>Maximum price in USD<input type="number" name="budget" min="1" placeholder="Any budget" value="<?=$budget?:''?>"></label>
<label>Delivery within<select name="delivery"><option value="">Any time</option>
<?php foreach([1,2,3,5,7,14,30] as $d):?><option value="<?=$d?>" <?php selected($delivery,$d)?>><?=$d?> day<?=$d>1?'s':''?></option><?php endforeach?></select></label>
<label>Minimum rating<select name="rating"><option value="">Any rating</option>
<?php foreach([4,4.5,4.8,4.9,5] as $n):?><option value="<?=$n?>" <?php selected($rating,$n)?>><?=$n?> stars</option><?php endforeach?></select></label>
<div class="row"><a class="link" href="<?=esc_url(cv_url('editors',['q'=>$q,'style'=>$style]))?>">Reset filters</a><button class="btn">Show results</button></div></dialog>
</form>
<?php else:?><small>Saved in this browser</small><?php endif?>
</div>
<div class="cards">
<?php foreach($list as $i=>$p): $url=esc_url(get_permalink($p));?>
<article class="card" data-id="<?=$p->ID?>" <?=$saved?'hidden':''?>>
<div class="cover">
<button type="button" data-play="<?=esc_url(cv_media($p,'video'))?>" data-title="<?=esc_attr($p->post_title.' · '.cv_meta($p,'service'))?>" aria-label="Watch <?=esc_attr($p->post_title)?>’s reel">
<img src="<?=esc_url(cv_media($p,'cover'))?>" alt="<?=esc_attr(cv_meta($p,'service'))?>" <?=$i>3?'loading="lazy"':''?>>
<span class="duration"><?=cv_icon('play',13)?><?=cv_meta($p,'duration')?'0:'.zeroise((int)cv_meta($p,'duration'),2):'Reel'?></span>
</button>
<?php cv_save_button($p)?>
</div>
<a href="<?=$url?>" class="info">
<div class="row"><div class="person"><?php cv_avatar($p,34)?><b><?=esc_html($p->post_title)?></b><?=cv_icon('badge-check',17)?></div><?php cv_stars($p->ID)?></div>
<p><?=esc_html(cv_meta($p,'service'))?></p>
<div class="row"><span>From <b>$<?=(int)cv_meta($p,'price')?></b></span><small><?=cv_icon('clock',15)?><?=(int)cv_meta($p,'days')?>-day delivery</small></div>
</a></article>
<?php endforeach?>
</div>
<?php if(!$list || $saved):?><div class="empty" <?=$saved?'hidden':''?>><h2><?=$saved?'Your saved list is empty':'No editors match your search'?></h2>
<p><?=$saved?'Use the heart on a reel to save an editor here.':'Try another category or clear the filters.'?></p><a class="btn" href="<?=esc_url(cv_url('editors'))?>">Browse all editors</a></div><?php endif?>
</section>
