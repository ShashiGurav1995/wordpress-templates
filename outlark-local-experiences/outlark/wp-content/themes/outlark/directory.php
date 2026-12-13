<?php
$screen=ol_screen();$home=$screen==='home';$saved=$screen==='saved';
$filters=ol_filters();$list=ol_activities($filters);$cat=ol_get('category');
function ol_hidden($skip){
    if(!get_option('permalink_structure'))echo '<input type="hidden" name="page_id" value="'.absint(get_option('ol_activities_page')).'">';
    foreach(ol_filters() as $key=>$value)if(!in_array($key,$skip))echo '<input type="hidden" name="'.$key.'" value="'.esc_attr($value).'">';
}
?>
<main class="wrap">
<?php if(!$saved){ ?>
<?php if($home){ ?>
<section class="hero" aria-label="Find experiences">
<div class="scene">
<img class="current" src="<?=esc_url(ol_asset('lisbon.webp'))?>" fetchpriority="high" alt="Yellow tram on a Lisbon street overlooking the river" data-city="Lisbon">
<img src="<?=esc_url(OL_MARKET.'photos/140.jpg')?>" loading="lazy" alt="Lighthouse on the Cascais coast" data-city="Cascais" aria-hidden="true">
<img src="<?=esc_url(OL_MARKET.'photos/135.jpg')?>" loading="lazy" alt="Pena Palace in Sintra" data-city="Sintra" aria-hidden="true">
</div>
<div class="intro">
<h1>Explore <span id="city-title" aria-live="polite">Lisbon</span><br>like a <span class="mark">local.<svg viewBox="0 0 215 22" aria-hidden="true"><path d="M4 18 Q100 -2 210 12 M38 19 Q110 6 187 13"/></svg></span></h1>
<p>Unique experiences hosted by people who live here.</p>
<?php }else{ ?><section class="bar"><h1>Explore experiences</h1><?php } ?>
<form class="finder" method="get" action="<?=esc_url(ol_url())?>">
<?php ol_hidden(['city','trip_date','guests']); ?>
<div class="field where">
<button class="pick" data-pick="city" type="button" aria-expanded="false"><?=ol_icon('map-pin')?><span>Where<small><?=esc_html(ol_get('city')?:($home?'Lisbon, Portugal':'All destinations'))?></small></span></button>
<input type="hidden" name="city" value="<?=esc_attr(ol_get('city')?:($home?'Lisbon':''))?>">
<div class="menu choices" hidden>
<button data-value="" type="button"><?=ol_icon('earth')?>All destinations</button>
<?php foreach(ol_locations() as $town){ ?><button data-value="<?=esc_attr($town)?>" type="button"><?=ol_icon('map-pin')?><?=esc_html($town)?></button><?php } ?>
</div></div>
<label class="field date"><?=ol_icon('calendar-days')?><span>When<small>Add date</small></span><input type="date" name="trip_date" aria-label="Experience date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr(ol_get('trip_date'))?>"></label>
<div class="field who">
<button class="pick" data-pick="guests" type="button" aria-expanded="false"><?=ol_icon('users')?><span>Who<small>Add guests</small></span></button>
<input type="hidden" name="guests" value="<?=esc_attr(ol_get('guests'))?>">
<div class="menu choices counter" hidden><b>Guests</b><div><button type="button" aria-label="Remove guest" data-count="-1"><?=ol_icon('minus')?></button><output>0</output><button type="button" aria-label="Add guest" data-count="1"><?=ol_icon('plus')?></button></div></div>
</div>
<button class="search btn" aria-label="Search experiences"><?=ol_icon('search')?><span>Search</span></button>
</form>
<?php if($home){ ?>
</div>
<div class="slides">
<span class="numbers"><strong>01</strong><i></i>03</span>
<button class="circle" aria-label="Previous destination" data-slide="-1"><?=ol_icon('arrow-left')?></button>
<button class="circle" aria-label="Next destination" data-slide="1"><?=ol_icon('arrow-right')?></button>
</div>
<?php } ?>
</section>
<nav class="rail" aria-label="Activity types">
<div class="categories">
<?php foreach(['All'=>'layout-grid']+ol_categories() as $name=>$icon){
    $key=$name==='All'?'':$name;$args=array_filter(array_merge($filters,['category'=>$key]));
    ?>
<a <?=$key===$cat?'class="active" aria-current="page"':''?> href="<?=esc_url(ol_url('activities',$args))?>"><?=ol_icon($icon)?><?=esc_html($name)?></a>
<?php } ?>
</div>
<button class="filter-button" aria-label="Filters" data-dialog="filters"><?=ol_icon('sliders-horizontal')?>Filters</button>
</nav>
<dialog id="filters"><?php ol_close(); ?><h2>Filters</h2>
<form class="stack" action="<?=esc_url(ol_url())?>">
<?php ol_hidden(['keywords','budget','rating','sort']); ?>
<label>Search by experience or host<input name="keywords" placeholder="Try sailing, tiles or a host’s name" value="<?=esc_attr(ol_get('keywords'))?>"></label>
<label>Maximum price per guest (€)<input name="budget" type="number" min="1" value="<?=esc_attr(ol_get('budget'))?>" placeholder="Any price"></label>
<label>Minimum rating<select name="rating"><?php foreach([''=>'Any rating','4'=>'4 stars & up','4.5'=>'4.5 stars & up','5'=>'5 stars'] as $v=>$t){ ?><option value="<?=$v?>" <?php selected(ol_get('rating'),$v); ?>><?=$t?></option><?php } ?></select></label>
<label>Sort by<select name="sort"><?php foreach([''=>'Recommended','price'=>'Lowest price','rating'=>'Highest rating'] as $v=>$t){ ?><option value="<?=$v?>" <?php selected(ol_get('sort'),$v); ?>><?=$t?></option><?php } ?></select></label>
<div class="between"><a href="<?=esc_url(ol_url())?>" class="link">Reset</a><button class="btn">Show experiences</button></div>
</form></dialog>
<?php } ?>
<section class="results" <?=$saved?'data-saved':''?>>
<div class="heading between">
<?php if($home){ ?>
<h2>Popular experiences</h2><a class="all-link" href="<?=esc_url(ol_url())?>">View all <?=ol_icon('arrow-right')?></a>
<?php }elseif($saved){ ?><h1>Saved experiences</h1><a class="all-link" href="<?=esc_url(ol_url())?>">Explore <?=ol_icon('arrow-right')?></a>
<?php }else{ ?><h2><?=esc_html($cat?:'All experiences')?> <small>(<?=count($list)?>)</small></h2><?php if($filters){ ?><a class="link" href="<?=esc_url(ol_url())?>">Reset all</a><?php } } ?>
</div>
<?php if($filters){ ?><div class="chips"><?php foreach($filters as $key=>$value){$args=$filters;unset($args[$key]); ?><a href="<?=esc_url(ol_url('activities',$args))?>"><?=esc_html((['budget'=>'Up to €','rating'=>'Rating ≥ ','sort'=>'Sort by ','guests'=>'Guests: '][$key]??'').$value)?><?=ol_icon('x')?></a><?php } ?></div><?php } ?>
<div class="grid">
<?php foreach(($home?array_slice($list,0,8):$list) as $p){
    $id=$p->ID;$category=ol_meta($id,'category');$link=get_permalink($id);
    foreach(['trip_date','guests'] as $key)if(ol_get($key))$link=add_query_arg($key,rawurlencode(ol_get($key)),$link);
    [$score,$count]=ol_score($id);
    ?>
<article class="card" data-item="<?=$id?>">
<a href="<?=esc_url($link)?>">
<div class="cover"><img loading="lazy" src="<?=esc_url(ol_photo($id))?>" alt="<?=esc_attr($p->post_title)?>">
<?php if($count>=2 && $score==5 && ol_meta($id,'pick')){ ?><span class="badge"><?=ol_icon('flame')?>Top pick</span><?php } ?>
</div>
<div class="between card-meta"><span><?=esc_html(ol_meta($id,'city').' · '.ol_duration(ol_meta($id,'duration')))?></span><?php ol_card_score($id); ?></div>
<h3><?=esc_html($p->post_title)?></h3>
<p><strong><?=ol_price($id)?></strong> / person</p>
</a>
<button class="circle save" data-save="<?=$id?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=ol_icon('heart')?></button>
</article>
<?php } ?>
</div>
<?php if(!$list || $saved){ ?><div class="empty" <?=$saved?'hidden':''?>><h3><?=$saved?'No saved experiences yet':'No matching experiences'?></h3><p><?=$saved?'Tap a heart to save an experience on this device.':'Try a different date, price or destination.'?></p><a class="btn" href="<?=esc_url(ol_url())?>">Explore all</a></div><?php } ?>
<?php if(array_filter($list,fn($p)=>ol_meta($p->ID,'demo'))){ ?><p class="fine">This preview includes fictional hosts, activities and reviews.</p><?php } ?>
</section>
<?php if($home){ ?>
<section class="destinations"><h2>Explore by destination</h2>
<div class="towns"><?php foreach(['Lisbon'=>215,'Sintra'=>128,'Cascais'=>147] as $location=>$photo){ ?><a href="<?=esc_url(ol_url('activities',['city'=>$location]))?>"><img loading="lazy" alt="" src="<?=esc_url(OL_MARKET.'photos/'.$photo.'.jpg')?>"><strong><?=$location?> <?=ol_icon('arrow-up-right')?></strong></a><?php } ?></div></section>
<?php if(!is_user_logged_in()){ ?><section class="host-cta"><div><h2>Know a side of the city we don’t?</h2><p>Share your favorite places, skills and stories with a small group.</p></div><button class="btn" data-auth="host">Become a host <?=ol_icon('arrow-right')?></button></section><?php } ?>
<?php } ?>
</main>
