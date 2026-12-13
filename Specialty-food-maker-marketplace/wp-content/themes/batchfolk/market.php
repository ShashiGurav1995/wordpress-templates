<?php
defined('ABSPATH') || exit;
$foods=bf_posts();
$kind=bf_query('kind'); $query=bf_query('q');
$sort=bf_query('sort'); $price=(float)bf_query('max'); $stars=(float)bf_query('stars'); $place=bf_query('place');
if(is_page('makers')){ ?>
    <h1>Our makers</h1><p>Find a local kitchen and explore its latest batches.</p>
    <div class="grid makers">
    <?php foreach(bf_posts('bf_maker') as $maker):
        $items=array_values(array_filter($foods,fn($f)=>bf_meta($f->ID,'maker')==$maker->ID)); ?>
        <a href="<?=esc_url(get_permalink($maker))?>">
        <div class="photo"><img alt="" src="<?=has_post_thumbnail($maker)?bf_image($maker->ID):($items?bf_image($items[0]->ID):bf_asset('figs.webp'))?>"></div>
        <h3><?=esc_html($maker->post_title)?></h3><small><?=esc_html(bf_meta($maker->ID,'city'))?> · <?=count($items)?> listings</small></a>
    <?php endforeach; ?></div>
<?php return; }
if(is_page(['saved','bag'])){ ?>
    <h1><?=esc_html(get_the_title())?></h1>
    <div id="<?=is_page('bag')?'basket':'favorites'?>">
    <div class="empty" hidden><p><?=is_page('bag')?'Your bag is empty.':'Tap the heart on a food to save it here.'?></p><?php bf_link('shop/','Explore the market'); ?></div>
    <div class="storage" hidden><?php bf_grid($foods); ?></div>
    <?php if(is_page('bag')): ?>
    <div class="checkout" hidden><div><h2>Total <span id="sum"></span></h2><p>Each maker will confirm pickup details and payment separately. No payment is taken online.</p></div>
    <?php if(!is_user_logged_in()): ?><a class="btn" href="<?=bf_url('account/?next=bag')?>">Sign in to request pickup</a>
    <?php else: bf_begin('request'); ?>
    <input type="hidden" name="items">
    <label>Preferred pickup date<input name="pickup" type="date" min="<?=esc_attr(current_datetime()->modify('+1 day')->format('Y-m-d'))?>" required></label>
    <label>Message to makers (optional)<textarea name="body" placeholder="Suggest a pickup time or ask a question"></textarea></label>
    <?php bf_end('Request pickup'); endif; ?></div>
    <?php endif; ?></div>
<?php return; }
$cities=array_unique(array_map(fn($item)=>bf_meta(bf_meta($item->ID,'maker'),'city'),$foods));
$foods=array_filter($foods,function($food)use($query,$kind,$price,$place,$stars){
    $id=$food->ID; $cat=bf_meta($id,'kind'); $maker=bf_meta($id,'maker'); $city=bf_meta($maker,'city');
    return ($kind==='' || $cat===$kind) && (!$price || bf_meta($id,'price')<=$price) && (!$stars || bf_rating($id)>=$stars)
        && (!$place || $place===$city) && ($query==='' || stripos(implode(' ',[$food->post_title,$food->post_content,bf_categories()[$cat]??'',get_the_title($maker),$city]),$query)!==false);
});
if(in_array($sort,['low','high','rating'],true)) usort($foods,fn($a,$b)=>$sort==='rating'?bf_rating($b->ID)<=>bf_rating($a->ID):(($sort==='low'?1:-1)*(bf_meta($a->ID,'price')<=>bf_meta($b->ID,'price'))));
$compare=is_page('compare');
$params=array_filter(compact('kind','price','place','stars','sort'),fn($v)=>$v!=='' && $v!==0.0);
if($query!=='') $params['q']=$query;
if($price) $params['max']=$price;
unset($params['price']); ?>
<h1><?=esc_html($compare?'Compare prices & reviews':($query!==''?'Results for “'.$query.'”':(bf_categories()[$kind]??'Shop the market')))?></h1>
<form class="filters" action="<?=esc_url(get_permalink())?>">
    <input type="hidden" name="q" value="<?=esc_attr($query)?>">
    <select aria-label="Category" name="kind"><option value="">All categories</option><?php bf_categories_options($kind); ?></select>
    <select aria-label="Pickup city" name="place"><option value="">All locations</option><?php foreach($cities as $city): ?><option <?=selected($place,$city,false)?>><?=esc_html($city)?></option><?php endforeach; ?></select>
    <input aria-label="Maximum price" type="number" min="1" step="any" name="max" placeholder="Max price ($)" value="<?=$price?:''?>">
    <select name="stars" aria-label="Minimum rating"><option value="">Any rating</option><?php foreach([3,4,5] as $n): ?><option value="<?=$n?>" <?=selected($stars,$n,false)?>><?=$n?>+ stars</option><?php endforeach; ?></select>
    <select aria-label="Sort by" name="sort"><?php foreach([''=>'Newest','low'=>'Price low to high','high'=>'Price high to low','rating'=>'Top rated'] as $val=>$label): ?><option value="<?=$val?>" <?=selected($sort,$val,false)?>><?=$label?></option><?php endforeach; ?></select>
    <button class="btn">Apply filters</button><a href="<?=esc_url(get_permalink())?>">Reset</a>
</form>
<div class="row heading"><span><?=count($foods)?> <?=count($foods)===1?'food':'foods'?></span><a class="link" href="<?=esc_url(add_query_arg(urlencode_deep($params),home_url($compare?'/shop/':'/compare/')))?>"><?=$compare?'Grid view':'Compare prices'?> <?=bf_icon('arrow')?></a></div>
<?php if(!$foods){ ?><p>No foods match those filters. Try another search or reset the filters.</p>
<?php } elseif(!$compare) bf_grid($foods);
else { ?><div class="table"><table><thead><tr><th>Specialty food</th><th>Maker</th><th>Pack size</th><th>Price</th><th>Rating</th><th>Pickup</th></tr></thead><tbody>
<?php foreach($foods as $food): $id=$food->ID; $maker=bf_meta($id,'maker'); ?>
<tr><td><a href="<?=esc_url(get_permalink($id))?>"><?=esc_html($food->post_title)?></a></td><td><a href="<?=esc_url(get_permalink($maker))?>"><?=esc_html(get_the_title($maker))?></a></td><td><?=esc_html(bf_meta($id,'pack'))?></td><td><?=bf_money($id)?></td><td><?=bf_rating($id)?'★ '.bf_rating($id).' / 5':'New'?></td><td><?=esc_html(bf_meta($maker,'city'))?></td></tr>
<?php endforeach; ?></tbody></table></div><?php } ?>
