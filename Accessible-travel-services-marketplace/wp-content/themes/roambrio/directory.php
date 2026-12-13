<?php
defined('ABSPATH') || exit;
$home=rb_screen()==='home';
$saved=rb_screen()==='saved';
$filters=$home||$saved?[]:rb_filters();
$results=rb_activities($filters);
$extra=array_intersect_key($filters,array_flip(['guests','keywords','rating','sort','budget']));
function rb_options($field,$choices){
    foreach($choices as $value)printf('<option value="%s" %s>%s</option>',esc_attr($value),selected(rb_get($field),$value,false),esc_html($value));
}
?>
<main>
<?php if($home){ ?>
<section class="hero">
<img class="scene" src="<?=esc_url(rb_asset('alpine.webp'))?>" alt="Two travelers, one using a wheelchair, looking over an alpine lake from a boardwalk" fetchpriority="high">
<div class="wrap intro">
<h1>Travel without<br><span>barriers.<svg viewBox="0 0 277 17" aria-hidden="true"><path d="M4 14Q114 -4 271 10" fill="none" stroke="#ffbc43" stroke-width="7" stroke-linecap="round"/></svg></span></h1>
<p>Discover and book accessible travel services<br class="wide"> from trusted local providers.</p>
</div>
</section>
<?php } ?>
<div class="wrap market <?=$home?'start':'section'?>">
<?php if($saved){ ?><h1>Saved services</h1><p>Favorites are saved on this browser.</p>
<?php }else{ if(!$home){ ?><h1>Explore accessible travel services</h1><?php } ?>
<form class="finder" id="finder" role="search" method="get" action="<?=esc_url(rb_url())?>">
<?php if(!get_option('permalink_structure')){ ?><input type="hidden" name="page_id" value="<?=absint(get_option('rb_activities_page'))?>"><?php } ?>
<label class="field destination"><?=rb_icon('map-pin')?><span>Destination</span>
<input type="search" autocomplete="off" list="towns" name="city" value="<?=esc_attr(rb_get('city'))?>" placeholder="Where to?"></label>
<datalist id="towns"><?php foreach(rb_locations() as $city){ ?><option value="<?=esc_attr($city)?>"></option><?php } ?></datalist>
<label class="field"><?=rb_icon('compass')?><span>Service type</span>
<select name="category"><option value="">All services</option><?php rb_options('category',array_keys(rb_categories())); ?></select><?=rb_icon('chevron-down')?></label>
<label class="field date"><?=rb_icon('calendar-days')?><span>Date</span><small aria-hidden="true">Select date</small>
<input type="date" name="trip_date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr(rb_get('trip_date'))?>"></label>
<label class="field"><?=rb_icon('accessibility')?><span>Access needs</span>
<select name="feature"><option value="">Any needs</option><?php rb_options('feature',rb_features()); ?></select><?=rb_icon('chevron-down')?></label>
<button class="btn search"><?=rb_icon('search')?>Search</button>
<dialog id="filters" aria-labelledby="filter-heading"><?php rb_close(); ?>
<h2 id="filter-heading">Filters</h2>
<div class="stack">
<label>Service or provider<input name="keywords" placeholder="Search by keyword" value="<?=esc_attr(rb_get('keywords'))?>"></label>
<div class="pair"><label>Guests<input type="number" min="1" max="30" name="guests" placeholder="1" value="<?=esc_attr(rb_get('guests'))?>"></label>
<label>Max price (€)<input name="budget" type="number" min="1" placeholder="Per person" value="<?=esc_attr(rb_get('budget'))?>"></label></div>
<label>Minimum rating<select name="rating"><option value="">Any rating</option><?php rb_options('rating',['4','4.5','5']); ?></select></label>
<label>Sort by<select name="sort"><option value="">Recommended</option><option value="price" <?php selected(rb_get('sort'),'price'); ?>>Lowest price</option><option value="rating" <?php selected(rb_get('sort'),'rating'); ?>>Highest rating</option></select></label>
<div class="between"><a class="link" href="<?=esc_url(rb_url())?>">Clear all</a><button class="btn">Apply filters</button></div>
</div></dialog>
</form>
<div class="category-bar">
<nav class="categories" aria-label="Browse services">
<?php foreach(['All services'=>'grid']+rb_categories() as $label=>$icon){
    $type=$icon==='grid'?'':$label;
    $args=array_filter(array_merge($filters,['category'=>$type]));
    $active=($filters['category']??'')===$type; ?>
<a <?=$active?'aria-current="true" class="active"':''?> href="<?=esc_url(rb_url('activities',$args))?>">
<svg aria-hidden="true" viewBox="0 0 56 44"><use href="<?=esc_url(rb_asset('categories.svg'))?>#<?=$icon?>"></use></svg>
<?=esc_html($label)?></a>
<?php } ?>
</nav>
<button type="button" class="filter" data-dialog="filters"><?=rb_icon('sliders-horizontal')?>Filters<?=$extra?' ('.count($extra).')':''?></button>
</div>
<?php if($filters){ ?><div class="chips"><?php foreach($filters as $k=>$v){ $args=$filters;unset($args[$k]); ?>
<a href="<?=esc_url(rb_url('activities',$args))?>"><?=esc_html((['budget'=>'Max €','guests'=>'Guests · ','rating'=>'Rating ≥ ','sort'=>'Sort by '] [$k]??'').$v)?><?=rb_icon('x')?></a>
<?php } ?><a href="<?=esc_url(rb_url())?>">Clear all</a></div><?php } ?>
<div class="between section-title"><h2><?=$home?'Popular services':count($results).' '.(count($results)===1?'service':'services').' found'?></h2>
<?php if($home){ ?><a class="see" href="<?=esc_url(rb_url())?>">View all <?=rb_icon('arrow-right')?></a>
<?php }else{ ?><a class="see" href="<?=esc_url(rb_url('pricing'))?>">Compare prices <?=rb_icon('arrow-right')?></a><?php } ?></div>
<?php } ?>
<div class="cards" <?=$saved?'data-saved':''?>>
<?php foreach(($home?array_slice($results,0,8):$results) as $post_item){
    $id=$post_item->ID;
    $url=add_query_arg(array_intersect_key($filters,array_flip(['guests','trip_date'])),get_permalink($id)); ?>
<article class="card" data-item="<?=$id?>" <?=$saved?'hidden':''?>>
<a href="<?=esc_url($url)?>">
<div class="cover"><img loading="lazy" src="<?=esc_url(rb_photo($id))?>" alt=""></div>
<div class="between loc"><span><?=rb_icon('map-pin')?><?=esc_html(rb_meta($id,'city'))?></span><?php rb_card_score($id); ?></div>
<h3><?=esc_html($post_item->post_title)?></h3>
<div class="meta"><?=esc_html(rb_meta($id,'host'))?> · <?=esc_html(rb_duration(rb_meta($id,'duration')))?></div>
<div class="between"><span><b><?=rb_price($id)?></b> / person</span><?php if(rb_meta($id,'demo')){ ?><small>Demo</small><?php } ?></div>
</a>
<button class="save circle" data-save="<?=$id?>" aria-label="Save <?=esc_attr($post_item->post_title)?>" aria-pressed="false"><?=rb_icon('heart')?></button>
</article>
<?php } if(!$results||$saved){ ?><div class="empty"><h2><?=$saved?'No saved services yet':'No matching services'?></h2><p><?=$saved?'Use the heart on any service to save it here.':'Try another date, destination or access feature.'?></p><a class="btn" href="<?=esc_url(rb_url())?>">Explore all services</a></div><?php } ?>
</div>
<?php if($home){ ?><section class="host-cta between"><div><h2>Plan around your access needs</h2><p>Check the details, ask a provider and request a booking.</p></div><a class="btn" href="<?=esc_url(rb_url('booking'))?>">How it works <?=rb_icon('arrow-right')?></a></section><?php } ?>
</div></main>
