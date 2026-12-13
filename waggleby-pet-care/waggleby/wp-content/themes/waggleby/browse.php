<?php
defined('ABSPATH') || exit;
$home=is_front_page();
$saved=is_page('saved');
$area=wgb_query('area','Austin, TX');
$care=wgb_query('care');
if(!isset(WGB_SERVICES[$care]))$care='';
$pet=wgb_query('pet_type');
$q=wgb_query('q');
$sort=wgb_query('sort','top');
$budget=absint(wgb_query('budget'));
$rating=(float)wgb_query('rating');
$first=wgb_query('start_date');
$last=wgb_query('end_date');
$dates=wgb_dates($first,$last);
$filter_count=count(array_filter([$q,$budget,$rating,$pet,$sort!=='top']));
$params=compact('area','care','q','sort','budget','rating')+['pet_type'=>$pet,'start_date'=>$first,'end_date'=>$last];
$location=trim(str_ireplace(['Austin, TX','Austin, Texas','Austin TX'],'',$area),' ,');
if(strcasecmp($location,'Austin')===0)$location='';
$list=[];
foreach(wgb_posts('sitter') as $p){
    $id=$p->ID;
    $district=wgb_meta($p,'area');
    if($location && stripos($district,$location)===false)continue;
    if($pet && !in_array($pet,(array)wgb_meta($p,'pets'),true))continue;
    if($q && stripos($p->post_title.' '.$p->post_content,$q)===false)continue;
    if(($first || $last) && !wgb_available($p,$dates))continue;
    $rates=wgb_rates($p,$pet);
    $service=$care?:array_key_first($rates);
    if(!isset($rates[$service]) || ($budget && $rates[$service]>$budget))continue;
    [$score,$count]=wgb_rating($id);
    if($rating && (float)$score<$rating)continue;
    $list[]=['person'=>$p,'price'=>$rates[$service],'service'=>$service,'score'=>(float)$score,'count'=>$count];
}
usort($list,fn($a,$b)=>match($sort){
    'price'=>$a['price']<=>$b['price'],
    'reviews'=>$b['count']<=>$a['count'],
    'new'=>$b['person']->ID<=>$a['person']->ID,
    default=>$b['score']<=>$a['score']
});
$invalid=($first || $last) && (!$dates || $first<current_time('Y-m-d'));
if(!$saved):?>
<section class="<?=$home?'hero':'lookup'?>">
<div class="wrap">
<?php if($home):?>
<div class="art" aria-hidden="true">
<svg class="splash" preserveAspectRatio="none" viewBox="0 0 650 480" fill="none">
<path d="M42 480C17 404 74 362 73 310 68 221 98 149 184 134 263 121 287 39 390 45 526 53 496 178 578 213 663 248 662 382 607 480Z" fill="#ffdc92"/>
</svg>
<img src="<?=esc_url(wgb_asset('goldie.webp'))?>" width="1100" height="1078" alt="" fetchpriority="high">
<svg class="doodles" viewBox="0 0 650 480" fill="none" stroke-linecap="round" stroke-linejoin="round">
<path transform="translate(-22 0)" d="M119 140C90 136 50 126 44 102 36 72 72 75 83 100 85 62 121 56 124 83 126 105 114 128 119 140Z" stroke="#ff6654" stroke-width="7"/>
<path d="M553 106l24-36m-4 56 46-15m-42 42 32 10" stroke="#403047" stroke-width="7"/>
<path transform="translate(0 -58)" d="M60 330C13 306-10 337 12 355 36 378 91 313 81 309 67 295 49 392 118 397" stroke="white" stroke-width="6"/>
<path d="M544 322q13 12 31 7-14 11-12 30-8-15-27-8 16-13 8-29Z" fill="white" stroke="white" stroke-width="3"/>
</svg>
</div>
<h1>Pet care<br class="tiny"> that feels<br>like <span>home.<svg viewBox="0 0 243 22" preserveAspectRatio="none" aria-hidden="true"><path d="M5 18Q108 -5 237 12" stroke="currentColor" fill="none" stroke-width="8" stroke-linecap="round"/></svg></span></h1>
<p>Find loving pet sitters and dog walkers in your neighborhood.</p>
<?php else:?><h1>Find a sitter in Austin</h1><?php endif?>
<form class="finder" action="<?=esc_url(wgb_url('sitters'))?>">
<label class="field"><?=wgb_icon('map-pin',24)?><span>Location<input name="area" value="<?=esc_attr($area)?>" list="hoods" autocomplete="off" placeholder="Austin, TX"></span></label>
<datalist id="hoods"><option>Austin, TX</option><?php foreach(WGB_AREAS as $a):?><option><?=esc_html($a)?></option><?php endforeach?></datalist>
<label class="field"><?=wgb_icon('paw-print',24)?><span>Service<select name="care"><option value="">All services</option><?php foreach(WGB_SERVICES as $label=>$unit):?><option <?php selected($label,$care)?>><?=esc_html($label)?></option><?php endforeach?></select></span><?=wgb_icon('chevron-down',16)?></label>
<details class="datebox">
<summary class="field"><?=wgb_icon('calendar-days',23)?><span>Dates<em>Add dates</em></span><?=wgb_icon('chevron-down',16)?></summary>
<div class="dates-popup">
<label>First service date<input name="start_date" type="date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($first)?>"></label>
<label>Last service date (optional)<input name="end_date" type="date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($last)?>"></label>
<p>One service per day for up to 31 days. For overnight stays, select each night’s start date.</p>
<div class="row"><button class="link" type="button" id="clear-dates">Clear</button><button type="button" class="btn" id="apply-dates">Done</button></div>
</div>
</details>
<button class="btn search-btn"><?=wgb_icon('search',22)?>Search</button>
</form></div></section>
<div class="service-bar"><div class="wrap categories">
<?php foreach(WGB_TABS as $label=>$icon):
$selected=$label===($care?:'All services');
$args=array_filter(array_merge($params,['care'=>$label==='All services'?'':$label]));
?>
<a <?=$selected?'aria-current="true"':''?> href="<?=esc_url(wgb_url('sitters',$args))?>"><?=wgb_illustration($icon)?><?=esc_html($label)?></a>
<?php endforeach?>
</div></div>
<?php endif?>
<section class="directory wrap <?=$saved?'saved-list':''?>">
<div class="row toolbar">
<<?=$saved?'h1':'h2'?>><?=esc_html($saved?'Saved sitters':($home?'Top-rated sitters':($care?:'Pet sitters').' in '.($location?:'Austin')))?><?php if($home):?><span class="city-suffix"> in Austin</span><?php elseif(!$saved):?> <small>(<?=count($list)?>)</small><?php endif?></<?=$saved?'h1':'h2'?>>
<?php if(!$saved):?>
<div class="options">
<button class="pill" id="filters" type="button"><?=wgb_icon('sliders-horizontal',17)?>Filters<?=$filter_count?' ('.$filter_count.')':''?></button>
<?php if($home && count($list)>4):?>
<button class="circle" id="prev" aria-label="Previous sitters" disabled><?=wgb_icon('arrow-left')?></button><button class="circle" id="next" aria-label="Next sitters"><?=wgb_icon('arrow-right')?></button>
<?php endif?>
</div>
<dialog id="filter-dialog">
<form action="<?=esc_url(wgb_url('sitters'))?>">
<?php foreach(['care','area','start_date','end_date'] as $key):?><input type="hidden" name="<?=$key?>" value="<?=esc_attr($params[$key])?>"><?php endforeach?>
<div class="row"><h2>Filters</h2><button type="button" data-close aria-label="Close"><?=wgb_icon('x')?></button></div>
<label>Sitter name or keyword<input type="search" name="q" placeholder="Name, skill or routine" value="<?=esc_attr($q)?>"></label>
<label>Pet type<select name="pet_type"><option value="">Dogs or cats</option>
<?php foreach(['Dog','Cat'] as $type):?><option <?php selected($pet,$type)?>><?=$type?></option><?php endforeach?></select></label>
<label>Maximum rate per service in USD<input type="number" name="budget" min="1" placeholder="Any price" value="<?=$budget?:''?>"></label>
<label>Minimum rating<select name="rating"><option value="">Any rating</option>
<?php foreach([4,4.5,4.8,4.9,5] as $n):?><option value="<?=$n?>" <?php selected($rating,$n)?>><?=$n?> stars</option><?php endforeach?></select></label>
<label>Sort by<select name="sort"><?php foreach(['top'=>'Highest rated','price'=>'Lowest price','reviews'=>'Most reviews','new'=>'Newest'] as $v=>$title):?><option value="<?=$v?>" <?php selected($sort,$v)?>><?=$title?></option><?php endforeach?></select></label>
<div class="row"><a class="link" href="<?=esc_url(wgb_url('sitters'))?>">Reset all</a><button class="btn">Show results</button></div>
</form></dialog>
<?php else:?><small>Saved in this browser</small><?php endif?>
</div>
<div class="cards <?=$home && count($list)>4?'rail':''?>">
<?php foreach($list as $i=>$entry):
$p=$entry['person'];
$service=$entry['service'];
$url=esc_url(add_query_arg(urlencode_deep(wgb_context()),get_permalink($p)));?>
<article class="card" data-id="<?=$p->ID?>" <?=$saved?'hidden':''?>>
<a href="<?=$url?>" class="info">
<div class="cover"><img src="<?=esc_url(wgb_media($p,'photo'))?>" alt="<?=esc_attr($p->post_title.' with a pet')?>" <?=$i>3?'loading="lazy"':''?>></div>
<div class="row"><h3><?=esc_html($p->post_title)?></h3><?php wgb_stars($p->ID)?></div>
<small><?=wgb_icon('map-pin',16)?><?=esc_html(wgb_meta($p,'area'))?> · <?=(int)wgb_meta($p,'experience')?> yr<?=(int)wgb_meta($p,'experience')===1?'':'s'?> of care</small>
<div class="row rate"><span><?=esc_html($service)?></span><span><b>$<?=(int)$entry['price']?></b> / <?=WGB_SERVICES[$service]?></span></div>
</a>
<?php wgb_save_button($p)?></article>
<?php endforeach?>
</div>
<?php if(!$list || $saved):?><div class="empty" <?=$saved?'hidden':''?>><h2><?=$saved?'Your saved list is empty':($invalid?'Check your dates':'No matching sitters')?></h2>
<p><?=$saved?'Select the heart on a sitter’s photo to save them here.':($invalid?'Select up to 31 consecutive dates starting today or later.':'Try another Austin neighborhood, service or date range.')?></p><a class="btn" href="<?=esc_url(wgb_url('sitters'))?>">Browse all sitters</a></div><?php endif?>
<?php if($home && $list):?><a class="btn line more" href="<?=esc_url(wgb_url('sitters'))?>">See all sitters <?=wgb_icon('arrow-right',17)?></a><?php endif?>
</section>
