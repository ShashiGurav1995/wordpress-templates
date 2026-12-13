<?php
defined('ABSPATH') || exit;
function kr_dates(){
    return ['from'=>kr_get('from'),'until'=>kr_get('until')];
}
function kr_date_fields($required=false){
    $dates=kr_dates();
    foreach(['from'=>'Pickup','until'=>'Return'] as $key=>$label): ?>
    <label><?=$label?><input type="date" name="<?=$key?>" value="<?=esc_attr($dates[$key])?>" min="<?=esc_attr(wp_date('Y-m-d'))?>" <?=$required?'required':''?>></label>
    <?php endforeach;
}
function kr_search_form(){ ?>
<form class="searchbar" action="<?=esc_url(kr_url('explore'))?>" method="get">
    <?php foreach(['gear_type','max_rate','sort'] as $filter) if(kr_get($filter)!==''): ?>
        <input type="hidden" name="<?=$filter?>" value="<?=esc_attr(kr_get($filter))?>">
    <?php endif; ?>
    <?php if(!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?=get_page_by_path('explore')->ID?>"><?php endif;?>
    <label class="search-cell"><?=kr_icon('search',22)?><span>Gear<input name="gear" value="<?=esc_attr(kr_get('gear'))?>" placeholder="What do you need?" autocomplete="off"></span></label>
    <label class="search-cell"><?=kr_icon('map-pin',22)?><span>Location<input name="city" value="<?=esc_attr(kr_get('city'))?>" placeholder="City or neighborhood" list="locations" autocomplete="off"></span></label>
    <datalist id="locations"><?php foreach(array_unique(array_map(fn($p)=>kr_meta($p->ID,'city'),kr_posts())) as $city): ?><option value="<?=esc_attr($city)?>"></option><?php endforeach;?></datalist>
    <details class="date-menu">
        <summary class="search-cell"><?=kr_icon('calendar-days',21)?><span>Dates<small data-dates>Add dates</small></span></summary>
        <div class="drop date-pop"><div class="pair"><?php kr_date_fields(); ?></div>
            <div class="row"><button class="bare" type="button" data-clear>Clear</button><button type="button" class="btn black" data-done>Done</button></div>
        </div>
    </details>
    <button class="btn yellow" type="submit"><?=kr_icon('search',21)?>Search</button>
</form>
<?php }
function kr_filters(){
    $out=[];
    foreach(['gear','city','gear_type','from','until','max_rate','sort'] as $key){
        if(kr_get($key)!=='') $out[$key]=kr_get($key);
    }
    return $out;
}
function kr_categories(){
    $params=kr_filters();
    $icons=['grid-2x2','camera','lens','drone','light','mic','gimbal','tripod','cable']; ?>
<div class="categories"><div class="wrap cat-inner">
    <nav aria-label="Gear categories">
    <?php foreach(array_merge(['All gear'],KR_TYPES) as $i=>$cat):
        $active=kr_get('gear_type')===($i?$cat:'');
        $link=kr_url('explore',array_filter(array_merge($params,['gear_type'=>$i?$cat:'']))); ?>
        <a <?=$active?'aria-current="page"':''?> href="<?=esc_url($link)?>"><?=kr_icon($icons[$i],27)?><?=$cat?></a>
    <?php endforeach;?>
    </nav>
    <button class="filter-btn" type="button" data-modal="filters"><?=kr_icon('sliders-horizontal',18)?>Filters<?=kr_get('max_rate')?' •':''?></button>
</div></div>
<dialog id="filters">
    <div class="row"><h2>Filters</h2><button type="button" class="bare" aria-label="Close" data-close><?=kr_icon('x')?></button></div>
    <form method="get" action="<?=esc_url(kr_url('explore'))?>" class="stack">
        <?php if(!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?=get_page_by_path('explore')->ID?>"><?php endif;?>
        <label>Gear or brand<input name="gear" placeholder="e.g. Sony" value="<?=esc_attr(kr_get('gear'))?>"></label>
        <label>City or neighborhood<input name="city" value="<?=esc_attr(kr_get('city'))?>" list="locations"></label>
        <div class="pair"><?php kr_date_fields();?></div>
        <div class="pair"><label>Category<select name="gear_type"><option value="">All gear</option><?php foreach(KR_TYPES as $cat): ?><option <?php selected(kr_get('gear_type'),$cat);?>><?=$cat?></option><?php endforeach;?></select></label>
        <label>Max price per day ($)<input type="number" min="1" name="max_rate" placeholder="Any price" value="<?=esc_attr(kr_get('max_rate'))?>"></label></div>
        <label>Sort by<select name="sort"><?php foreach(['popular'=>'Popular','price'=>'Lowest price','high'=>'Highest price','rating'=>'Top rated','new'=>'Newest first'] as $v=>$label):?><option value="<?=$v?>" <?php selected(kr_get('sort'),$v);?>><?=$label?></option><?php endforeach;?></select></label>
        <div class="row"><a href="<?=esc_url(kr_url('explore'))?>">Clear filters</a><button class="btn yellow">Show results</button></div>
    </form>
</dialog>
<?php }
function kr_catalog(){
    $dates=kr_dates();
    $useDates=$dates['from']||$dates['until'];
    if ($useDates && !kr_days(...array_values($dates))) return [];
    $items=array_filter(kr_posts(),function($p)use($dates,$useDates){
        $id=$p->ID;
        $haystack=strtolower($p->post_title.' '.kr_meta($id,'type').' '.$p->post_content);
        foreach(explode(' ',strtolower(kr_get('gear'))) as $word) if(!str_contains($haystack,$word))return false;
        return (!kr_get('gear_type')||kr_get('gear_type')===kr_meta($id,'type')) &&
            stripos(kr_meta($id,'city'),kr_get('city'))!==false &&
            (!kr_get('max_rate')||kr_meta($id,'price')<=(int)kr_get('max_rate')) &&
            (!$useDates||kr_available($id,$dates['from'],$dates['until']));
    });
    $sort=kr_get('sort');
    if(in_array($sort,['price','high','rating','new'],true)){
        $scores=[];
        foreach($items as $p)$scores[$p->ID]=match($sort){
            'rating'=>-kr_rating($p->ID)[0], 'new'=>-strtotime($p->post_date),
            'high'=>-kr_meta($p->ID,'price'), default=>(int)kr_meta($p->ID,'price')
        };
        usort($items,fn($a,$b)=>$scores[$a->ID]<=>$scores[$b->ID]);
    }
    return $items;
}
function kr_grid($items){
    if(!$items){ ?><div class="empty"><h3>No matching gear</h3><p>Try a different location, category or date range.</p><a class="btn black" href="<?=esc_url(kr_url('explore'))?>">Browse all gear</a></div><?php return; } ?>
    <div class="gear-grid">
    <?php foreach($items as $p): $id=$p->ID; ?>
        <article class="gear-card" data-gear="<?=$id?>">
            <a href="<?=esc_url(add_query_arg(array_filter(kr_dates()),get_permalink($id)))?>">
                <div class="shot <?=kr_meta($id,'sample')?'studio':''?>"><img loading="lazy" src="<?=esc_url(kr_image($id))?>" alt="<?=esc_attr($p->post_title)?>"></div>
                <div class="row"><h3><?=esc_html($p->post_title)?></h3><?=kr_rating_html($id)?></div>
                <div class="place"><?=kr_icon('map-pin',15)?><?=esc_html(kr_meta($id,'city'))?></div>
                <div class="daily"><strong>$<?=esc_html(kr_meta($id,'price'))?></strong> / day</div>
            </a>
            <?php kr_save_button($id);?>
        </article>
    <?php endforeach;?></div>
<?php }
function kr_save_button($id){ ?><button class="save" type="button" data-save="<?=(int)$id?>" aria-label="Save gear" aria-pressed="false"><?=kr_icon('heart',20)?></button><?php }
function kr_review_list($gear=0){
    $reviews=kr_reviews($gear);
    if(!$reviews) echo '<p>No published reviews yet.</p>';
    foreach($reviews as $r):
        $id=kr_meta($r->ID,'gear');
        if(get_post_status($id)!=='publish') continue; ?>
        <article class="review">
            <div class="row"><strong><?=esc_html(get_the_author_meta('display_name',$r->post_author))?></strong>
            <span class="rating"><?=kr_icon('star',17)?><?=(int)kr_meta($r->ID,'stars')?> / 5</span></div>
            <p><?=esc_html($r->post_content)?></p>
            <?php if(!$gear):?><a href="<?=esc_url(get_permalink($id))?>"><?=esc_html(get_the_title($id))?></a> · <?php endif;?>
            <small><?=esc_html(get_the_date('M Y',$r))?><?=kr_meta($r->ID,'sample')?' · Sample review':''?></small>
        </article>
    <?php endforeach;
}
function kr_person($uid){
    $name=get_the_author_meta('display_name',$uid); ?>
    <div class="person"><span class="initial"><?=esc_html(mb_substr($name,0,1))?></span>
    <div><a href="<?=esc_url(kr_url('owner',['person'=>$uid]))?>"><?=esc_html($name)?> <?=kr_icon('arrow-up-right',16)?></a>
    <small><?=esc_html(get_user_meta($uid,'kr_city',true))?></small></div></div>
    <p><?=esc_html(get_user_meta($uid,'kr_bio',true))?></p>
<?php }
