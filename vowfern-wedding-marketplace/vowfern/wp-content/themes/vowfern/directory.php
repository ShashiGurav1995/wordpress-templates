<?php
$screen=vf_screen();
$home=$screen==='home';$saved=$screen==='saved';
$filters=vf_filters();
$vendors=vf_vendors($filters);
$all=vf_vendors();
$locations=array_unique(array_map(fn($p)=>vf_meta($p->ID,'city'),$all));sort($locations);
$categories=vf_categories();
function vf_filter_fields($except){
    if(!get_option('permalink_structure'))echo '<input type="hidden" name="page_id" value="'.absint(get_option('vf_vendors_page')).'">';
    foreach(vf_filters() as $key=>$value)if(!in_array($key,$except))echo '<input type="hidden" name="'.$key.'" value="'.esc_attr($value).'">';
}
?>
<main>
<?php if(!$saved){
if($home){ ?>
<section class="hero" aria-label="Find wedding vendors">
<div class="scenery">
<img class="current" fetchpriority="high" src="<?=esc_url(vf_asset('vineyard.webp'))?>" alt="Sunset wedding dinner overlooking vineyards" data-location="Napa Valley, CA">
<img loading="lazy" src="<?=esc_url(VF_MARKET.'photos/129.jpg')?>" alt="Newlyweds on a mountain lake" data-location="Lago di Braies, Italy">
<img loading="lazy" src="<?=esc_url(VF_MARKET.'photos/10.jpg')?>" alt="An intimate garden wedding reception" data-location="Sonoma, CA">
</div>
<div class="hero-center">
<h1>Find your wedding <em>dream team</em></h1>
<p>Discover, compare, and book exceptional wedding vendors.</p>
<?php }else{ ?>
<section class="search-section"><div class="wrap"><h1>Wedding vendors</h1>
<?php } ?>
<form class="finder" action="<?=esc_url(vf_url())?>" method="get">
<?php vf_filter_fields(['category','city','wedding_date']); ?>
<?php foreach(['category'=>['store','Vendor type','What do you need?',array_keys($categories)],'city'=>['map-pin','Location','City or region',$locations]] as $key=>[$icon,$label,$hint,$values]){ ?>
<div class="field">
<button type="button" class="pick" data-pick="<?=$key?>" aria-expanded="false"><?=vf_icon($icon)?><span><?=$label?><small><?=esc_html(vf_get($key)?:$hint)?></small></span></button>
<input type="hidden" name="<?=$key?>" value="<?=esc_attr(vf_get($key))?>">
<div class="choices menu" hidden>
<button type="button" data-value="" data-caption="<?=$hint?>"><?=$key==='category'?'All vendors':'All locations'?></button>
<?php foreach($values as $v){ ?><button type="button" data-value="<?=esc_attr($v)?>"><?=vf_icon($categories[$v]??'map-pin')?><?=esc_html($v)?></button><?php } ?>
</div>
</div>
<?php } ?>
<label class="field date"><?=vf_icon('calendar-days')?><span>Wedding date<small><?=esc_html(vf_get('wedding_date')?:'Add date')?></small></span><input type="date" aria-label="Wedding date" name="wedding_date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr(vf_get('wedding_date'))?>"></label>
<button class="btn search"><?=vf_icon('search')?>Search</button>
</form>
</div>
<?php if($home){ ?>
<div class="wrap hero-bottom"><span><?=vf_icon('map-pin')?><span id="place" aria-live="polite">Napa Valley, CA</span></span>
<div class="slides"><button aria-label="Previous scene" class="circle" data-slide="-1"><?=vf_icon('chevron-left')?></button><span class="dots"><i class="on"></i><i></i><i></i></span><button aria-label="Next scene" class="circle" data-slide="1"><?=vf_icon('chevron-right')?></button></div></div>
<?php } ?>
</section>
<div class="strip">
<div class="wrap rail">
<div class="categories">
<?php foreach(['All vendors'=>'layout-grid']+$categories as $name=>$icon){
    $key=$name==='All vendors'?'':$name;
    $args=array_merge($filters,['category'=>$key]);
    $active=vf_get('category')===$key;
    ?>
<a <?=$active?'class="active" aria-current="page"':''?> href="<?=esc_url(vf_url('vendors',array_filter($args)))?>"><?=vf_icon($icon)?><span><?=esc_html($name)?></span></a>
<?php } ?>
</div>
<button class="filter-button" data-dialog="filters"><?=vf_icon('sliders-horizontal')?>Filters</button>
</div>
</div>
<dialog id="filters"><?php vf_close(); ?><h2>Filters</h2>
<form class="stack" action="<?=esc_url(vf_url())?>">
<?php vf_filter_fields(['keywords','budget','rating','sort']); ?>
<label>Vendor name or style<input name="keywords" placeholder="e.g. candid" value="<?=esc_attr(vf_get('keywords'))?>"></label>
<label>Maximum starting price ($)<input type="number" name="budget" min="1" value="<?=esc_attr(vf_get('budget'))?>" placeholder="Any price"></label>
<label>Minimum rating<select name="rating"><?php foreach([''=>'Any rating','4'=>'4 stars & up','4.5'=>'4.5 stars & up','5'=>'5 stars'] as $v=>$t){ ?><option value="<?=$v?>" <?php selected(vf_get('rating'),$v); ?>><?=$t?></option><?php } ?></select></label>
<label>Sort by<select name="sort"><?php foreach([''=>'Recommended','price'=>'Lowest price','rating'=>'Highest rating'] as $v=>$t){ ?><option value="<?=$v?>" <?php selected(vf_get('sort'),$v); ?>><?=$t?></option><?php } ?></select></label>
<div class="between"><a class="link" href="<?=esc_url(vf_url())?>">Clear all</a><button class="btn">Show vendors</button></div>
</form></dialog>
<?php } ?>
<section class="wrap results" <?=$saved?'data-saved':''?>>
<div class="between heading">
<?php if($saved){ ?><h1>Saved vendors</h1><?php }else{ ?>
<h2><?=$home?'Featured vendors':esc_html(vf_get('category')?:'All vendors')?><?php if(!$home)echo ' <small>('.count($vendors).')</small>'; ?></h2>
<?php } ?>
<?php if($home || $saved){ ?><a class="all-link" href="<?=esc_url(vf_url())?>">View all vendors <?=vf_icon('arrow-right')?></a><?php }elseif($filters){ ?><a class="link" href="<?=esc_url(vf_url())?>">Clear all</a><?php } ?>
</div>
<?php if($filters){ ?><div class="chips"><?php foreach($filters as $key=>$val){$args=$filters;unset($args[$key]); ?><a href="<?=esc_url(vf_url('vendors',$args))?>"><?=esc_html((['budget'=>'Up to $','rating'=>'Rating ≥ ','sort'=>'Sort by '] [$key]??'').$val)?><?=vf_icon('x')?></a><?php } ?></div><?php } ?>
<div class="grid">
<?php foreach(($home?array_slice($vendors,0,8):$vendors) as $p){
    $id=$p->ID;[$score,$count]=vf_score($id);$category=vf_meta($id,'category');
    $link=get_permalink($id);if(vf_get('wedding_date'))$link=add_query_arg('wedding_date',rawurlencode(vf_get('wedding_date')),$link);
    ?>
<article class="card" data-item="<?=$id?>">
<a href="<?=esc_url($link)?>">
<div class="cover"><img src="<?=esc_url(vf_photo($id))?>" loading="lazy" alt="<?=esc_attr($p->post_title.' — '.$category)?>">
<?php if($count>=2 && $score==5 && vf_meta($id,'pick')){ ?><span class="badge"><?=vf_icon('sparkles')?>Couples’ pick</span><?php } ?>
</div>
<div class="between cardtitle"><h3><?=esc_html($p->post_title)?></h3><span class="rating"><?=vf_icon('star')?><?=$count?number_format($score,1).' <small>('.$count.')</small>':'New'?></span></div>
<p><?=esc_html($category)?> <span>·</span> <?=esc_html(vf_meta($id,'city'))?></p>
<p>From <strong><?=esc_html(vf_price($id))?></strong></p>
</a>
<button class="save circle" data-save="<?=$id?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=vf_icon('heart')?></button>
</article>
<?php } ?>
</div>
<?php if(!$vendors || $saved){ ?><div class="empty" <?=$saved?'hidden':''?>><h3><?=$saved?'Your shortlist is empty':'No matching vendors'?></h3><p><?=$saved?'Tap the heart on a vendor to save them on this device.':'Try another location, date or price range.'?></p><a class="btn" href="<?=esc_url(vf_url())?>">Browse all vendors</a></div><?php } ?>
<?php if($vendors && vf_meta(reset($vendors)->ID,'demo')){ ?><p class="fine">Sample marketplace · Example listings and reviews are for demonstration.</p><?php } ?>
</section>
<?php if($home){ ?><section class="wrap promo"><div><h2>From shortlist to “I do”</h2><p>Compare starting prices and see what each vendor includes.</p><a class="btn" href="<?=esc_url(vf_url('pricing'))?>">Compare pricing <?=vf_icon('arrow-right')?></a></div><img src="<?=esc_url(VF_MARKET.'photos/29.jpg')?>" loading="lazy" alt="Couple walking through a vineyard"></section><?php } ?>
</main>
