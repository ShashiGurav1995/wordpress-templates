<?php
defined('ABSPATH') || exit;
const LF_ICONS=['laptop','shirt','sofa','drill','briefcase-business','spray-can','package','footprints'];
function lf_link($slug='',$args=[]){return esc_url(lf_url($slug,$args));}
function lf_icon($name,$size=20){
    return '<svg class="ico" width="'.$size.'" height="'.$size.'" aria-hidden="true"><use href="'.esc_url(get_theme_file_uri('assets/icons.svg')).'#'.esc_attr($name).'"/></svg>';
}
function lf_logo(){ ?>
<a class="logo" href="<?=lf_link()?>"><img src="<?=esc_url(get_theme_file_uri('assets/mark.svg'))?>" width="37" height="39" alt="">Lotfold</a>
<?php }
function lf_search(){ ?>
<form class="search" method="get" action="<?=lf_link('marketplace')?>">
<?php if(!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?=get_page_by_path('marketplace')->ID?>"><?php endif ?>
<?=lf_icon('search',23)?>
<input name="q" type="search" aria-label="Search inventory" placeholder="Search products, brands, or sellers" value="<?=esc_attr(lf_get('q'))?>">
<button class="btn">Search</button>
</form>
<?php }
function lf_categories(){ ?>
<div class="categories"><div class="wrap cats">
<div class="scroll">
<?php foreach(array_merge(['All lots'],LF_CATEGORIES) as $i=>$cat):
$selected=lf_get('sector')===($i?$cat:''); ?>
<a <?=$selected?'aria-current="true"':''?> href="<?=lf_link('marketplace',$i?['sector'=>$cat]:[])?>">
<?=lf_icon($i?LF_ICONS[$i-1]:'layout-grid',27)?><?=esc_html($cat)?></a>
<?php endforeach; ?>
</div>
<button class="outline" data-open="filters"><?=lf_icon('sliders-horizontal',18)?> Filters</button>
</div></div>
<?php lf_filters(); }
function lf_select($key,$name,$options,$label=''){ ?>
<label><?=esc_html($name)?><select name="<?=esc_attr($key)?>">
<?php if($label): ?><option value=""><?=esc_html($label)?></option><?php endif; ?>
<?php foreach($options as $v): ?><option <?=selected(lf_get($key),$v,false)?>><?=esc_html($v)?></option><?php endforeach; ?>
</select></label>
<?php }
function lf_filters(){ ?>
<dialog id="filters">
<div class="row"><h2>Filters</h2><button class="icon" data-close aria-label="Close filters"><?=lf_icon('x')?></button></div>
<form action="<?=lf_link('marketplace')?>" class="stack" method="get">
<?php if(!get_option('permalink_structure')): ?><input type="hidden" name="page_id" value="<?=get_page_by_path('marketplace')->ID?>"><?php endif; ?>
<label>Search<input name="q" value="<?=esc_attr(lf_get('q'))?>" placeholder="Product, brand, or seller"></label>
<?php lf_select('sector','Category',LF_CATEGORIES,'All categories');
lf_select('condition','Condition',LF_GRADES,'Any condition');
$places=array_unique(array_map(fn($p)=>lf_meta($p->ID,'location'),lf_lots()));
sort($places);
lf_select('place','Location',$places,'Any location'); ?>
<div class="pair">
<label>Max. unit price ($)<input name="maxprice" value="<?=esc_attr(lf_get('maxprice'))?>" type="number" min="0.01" step="0.01"></label>
<label>Min. lot size<input name="minqty" value="<?=esc_attr(lf_get('minqty'))?>" type="number" min="1"></label>
</div>
<?php lf_select('order_by','Sort by',['Newest','Price low to high','Price high to low','Largest discount']); ?>
<div class="row"><a class="textlink" href="<?=lf_link('marketplace')?>">Reset all</a><button class="btn">Show results</button></div>
</form></dialog>
<?php }
function lf_image($id){
    $img=get_the_post_thumbnail_url($id,'large');
    if($img) return $img;
    $num=lf_meta($id,'photo');
    return get_theme_file_uri('assets/'.($num===''?'hero':absint($num)).'.webp');
}
function lf_money($n){return '$'.number_format((float)$n,2);}
function lf_discount($id){
    $retail=(float)lf_meta($id,'retail');
    return $retail?round(100-100*(float)lf_meta($id,'price')/$retail):0;
}
function lf_heart($id){ ?>
<button class="heart" data-save="<?=$id?>" aria-pressed="false" aria-label="Save <?=esc_attr(get_the_title($id))?>"><?=lf_icon('heart',19)?></button>
<?php }
function lf_card($p){
    $id=$p->ID; $unit=lf_meta($id,'price'); $qty=lf_meta($id,'units'); ?>
<article class="card" data-lot="<?=$id?>">
<a href="<?=esc_url(get_permalink($id))?>">
<div class="photo">
<img src="<?=esc_url(lf_image($id))?>" width="504" height="374" loading="lazy" alt="<?=esc_attr($p->post_title)?>">
<?php if(lf_discount($id)>0): ?><span class="badge"><?=lf_discount($id)?>% off</span><?php endif; ?>
</div>
<div class="place"><?=lf_icon('map-pin',15)?> <?=esc_html(lf_meta($id,'location'))?> <span>·</span> <?=esc_html(lf_meta($id,'grade'))?></div>
<h3><?=esc_html($p->post_title)?></h3>
<div class="cost"><strong><?=lf_money($unit)?></strong> / unit <span><?=number_format((float)$qty)?> units</span></div>
</a>
<?php lf_heart($id); ?>
</article>
<?php }
function lf_grid($lots,$empty='No matching lots'){
    if(!$lots){lf_empty($empty);return;}
    echo '<div class="grid">';
    foreach($lots as $p)lf_card($p);
    echo '</div>';
}
function lf_empty($title){ ?>
<div class="empty"><?=lf_icon('package-open',44)?><h2><?=esc_html($title)?></h2><a class="btn" href="<?=lf_link('marketplace')?>">Browse all lots <?=lf_icon('arrow-right')?></a></div>
<?php }
function lf_stock(){return array_values(array_filter(lf_lots(),fn($p)=>lf_available($p->ID)));}
function lf_shelf($title,$lots){if(!$lots)return; ?>
<section class="wrap shelf">
<div class="row">
<h2><?=esc_html($title)?></h2>
<div class="controls"><a href="<?=lf_link('marketplace')?>">View all <?=lf_icon('arrow-right',17)?></a>
<button class="circle prev" aria-label="Previous lots"><?=lf_icon('chevron-left')?></button><button class="circle next" aria-label="Next lots"><?=lf_icon('chevron-right')?></button></div>
</div>
<div class="track"><?php foreach($lots as $item)lf_card($item); ?></div>
</section>
<?php }
function lf_shop_results(){
    $query=lf_get('q');
    $lots=array_filter(lf_stock(),function($p)use($query){
        $id=$p->ID;
        $haystack=implode(' ',[$p->post_title,$p->post_content,lf_company($p->post_author),lf_meta($id,'brand'),lf_meta($id,'category'),lf_meta($id,'location')]);
        foreach(explode(' ',$query) as $word)if(stripos($haystack,$word)===false)return false;
        foreach(['sector'=>'category','condition'=>'grade','place'=>'location'] as $param=>$key)
            if(lf_get($param) && lf_get($param)!==lf_meta($id,$key))return false;
        return (!lf_get('maxprice') || lf_meta($id,'price')<=(float)lf_get('maxprice')) && lf_meta($id,'units')>=(int)lf_get('minqty');
    });
    $order=lf_get('order_by');
    if($order==='Largest discount') usort($lots,fn($a,$b)=>lf_discount($b->ID)<=>lf_discount($a->ID));
    elseif(in_array($order,['Price low to high','Price high to low'],true))
        usort($lots,fn($a,$b)=>($order==='Price low to high'?1:-1)*(lf_meta($a->ID,'price')<=>lf_meta($b->ID,'price')));
    return $lots;
}

function lf_form($intent,$thread=0,$lot=0){ ?>
<form class="stack" method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" <?=$intent==='submit'?'enctype="multipart/form-data"':''?>>
<?php wp_nonce_field('lf_trade'); ?>
<input type="hidden" name="action" value="lf_trade">
<?php if($intent): ?><input type="hidden" name="intent" value="<?=esc_attr($intent)?>"><?php endif; ?>
<input type="hidden" name="thread" value="<?=absint($thread)?>">
<input type="hidden" name="lot" value="<?=absint($lot)?>">
<?php }