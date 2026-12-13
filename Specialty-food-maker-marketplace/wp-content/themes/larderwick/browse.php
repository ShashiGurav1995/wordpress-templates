<?php
defined('ABSPATH') || exit;
$saved=is_page('saved');
$base=is_page('tastings')?'tastings':($saved?'saved':'shop');
$kind=$base==='tastings' || lwk_query('kind')==='tasting'?'tasting':'product';
$f=[
    'q'=>mb_substr(lwk_query('q'),0,80),
    'cat'=>array_key_exists(lwk_query('cat'),LWK_CATEGORIES)?lwk_query('cat'):'',
    'town'=>in_array(lwk_query('town'),LWK_TOWNS,true)?lwk_query('town'):'',
    'fulfil'=>lwk_query_list('fulfil',array_keys(LWK_FULFIL)),
    'diet'=>lwk_query_list('diet',LWK_DIETARY),
    'max'=>max(0,(int)lwk_query('max')),
    'rating'=>in_array(lwk_query('rating'),['4','4.5'],true)?lwk_query('rating'):'',
    'stock'=>lwk_query('stock')==='1'?'1':'',
    'cases'=>lwk_query('cases')==='1'?'1':'',
    'date'=>lwk_date(lwk_query('date'))?lwk_query('date'):'',
];
$sorts=$kind==='tasting'
    ? [''=>'Recommended','soon'=>'Soonest date','price'=>'Price: low to high','rating'=>'Highest rated']
    : [''=>'Recommended','low'=>'Running low','price'=>'Price: low to high','price-desc'=>'Price: high to low','oz'=>'Price per ounce','rating'=>'Highest rated','new'=>'Newest batch'];
$sort=array_key_exists(lwk_query('sort'),$sorts)?lwk_query('sort'):'';

$items=lwk_live_items();
if(!$saved){
    $needle=mb_strtolower($f['q']);
    $items=array_filter($items,function($p) use ($f,$kind,$needle){
        if(lwk_is_tasting($p)!==($kind==='tasting'))return false;
        if($f['cat'] && lwk_meta($p,'cat')!==$f['cat'])return false;
        if($f['town'] && lwk_meta($p,'town')!==$f['town'])return false;
        if($f['max'] && (float)lwk_meta($p,'price')>$f['max'])return false;
        if($f['diet'] && array_diff($f['diet'],(array)lwk_meta($p,'dietary')))return false;
        if($f['rating']){[$score,$n]=lwk_rating($p->ID); if(!$n || (float)$score<(float)$f['rating'])return false;}
        if($kind==='product'){
            if($f['fulfil'] && !array_intersect($f['fulfil'],(array)lwk_meta($p,'fulfil')))return false;
            if($f['stock'] && !lwk_left($p))return false;
            if($f['cases'] && !(float)lwk_meta($p,'wholesale'))return false;
        }elseif($f['date']){
            if(!lwk_session_ok($p,$f['date']) || lwk_seats_taken($p->ID,$f['date'])>=(int)lwk_meta($p,'seats'))return false;
        }
        if($needle!==''){
            $hay=mb_strtolower(implode(' ',[$p->post_title,$p->post_content,lwk_kitchen((int)$p->post_author),lwk_meta($p,'town'),lwt_cat($p),lwk_meta($p,'ingredients')]));
            foreach(preg_split('/\s+/',$needle) as $word)if($word!=='' && !str_contains($hay,$word))return false;
        }
        return true;
    });
    $score=function($p){[$s,$n]=lwk_rating($p->ID); return ($n?(float)$s:4)*log(2+$n);};
    $first=fn($p)=>array_key_first(array_filter(lwk_sessions($p,6)))?:'9999';
    $by=match($sort){
        'price'=>fn($a,$b)=>(float)lwk_meta($a,'price')<=>(float)lwk_meta($b,'price'),
        'price-desc'=>fn($a,$b)=>(float)lwk_meta($b,'price')<=>(float)lwk_meta($a,'price'),
        'oz'=>fn($a,$b)=>lwk_per_oz($a)<=>lwk_per_oz($b),
        'rating'=>fn($a,$b)=>(float)lwk_rating($b->ID)[0]<=>(float)lwk_rating($a->ID)[0],
        'new'=>fn($a,$b)=>strcmp(lwk_meta($b,'made'),lwk_meta($a,'made')),
        'low'=>fn($a,$b)=>[!lwk_left($a),lwk_left($a)/max(1,(int)lwk_meta($a,'batch_size'))]<=>[!lwk_left($b),lwk_left($b)/max(1,(int)lwk_meta($b,'batch_size'))],
        'soon'=>fn($a,$b)=>strcmp($first($a),$first($b)),
        default=>fn($a,$b)=>[!lwk_is_tasting($a) && !lwk_left($a),-$score($a)]<=>[!lwk_is_tasting($b) && !lwk_left($b),-$score($b)]
    };
    usort($items,$by);
}
$items=array_values($items);
$per=18;
$total=count($items);
$pages=max(1,(int)ceil($total/$per));
$page=min($pages,max(1,(int)lwk_query('pg','1')));
$shown=$saved?$items:array_slice($items,($page-1)*$per,$per);

// Active filters become removable chips.
$chips=[];
$args=array_filter($f+['sort'=>$sort,'kind'=>$base==='shop' && $kind==='tasting'?'tasting':'']);
foreach($f as $k=>$v){
    if(!$v)continue;
    foreach((array)$v as $one){
        $rest=$args;
        if(is_array($v))$rest[$k]=array_values(array_diff($v,[$one]));else unset($rest[$k]);
        $label=match($k){'cat'=>LWK_CATEGORIES[$one][0],'fulfil'=>LWK_FULFIL[$one][0],'max'=>'Up to $'.$one,'rating'=>$one.' stars and up','stock'=>'In stock','cases'=>'Sold by the case','date'=>'On '.lwk_date_label($one),'q'=>'“'.$one.'”',default=>$one};
        $chips[]=[$label,lwk_url($base,$rest)];
    }
}
$title=$saved?'Saved food':($kind==='tasting'?'Tastings and classes':($f['cat']?LWK_CATEGORIES[$f['cat']][0]:'Shop small-batch food'));
?>
<div class="wrap section browse<?=$saved?' saved-page':''?>">
<?php if($saved):?>
    <div class="head"><div><h1>Saved food</h1><p class="muted">Saved on this device. Tap the heart on any listing to keep it here.</p></div></div>
    <div class="grid saved-list">
        <?php foreach($shown as $i=>$p)lwt_card($p,$i)?>
        <div class="panel empty" hidden><h2>Nothing saved yet</h2><p>Tap the heart on any food or tasting to keep it here for later.</p><a class="btn beet" href="<?=esc_url(lwk_url('shop'))?>">Shop small-batch food</a></div>
    </div>
<?php else:?>
<div class="browse-head">
    <div>
        <h1><?=esc_html($title)?></h1>
        <p class="muted" aria-live="polite"><?=$total?> <?=$kind==='tasting'?'session'.($total===1?'':'s').' from local makers':'listing'.($total===1?'':'s')?><?=$f['town']?' in '.esc_html($f['town']):' across the Hudson Valley'?></p>
    </div>
    <div class="browse-tools">
        <label class="sort"><span>Sort</span><select name="sort" form="filters" data-autosubmit><?php foreach($sorts as $k=>$label):?><option value="<?=esc_attr($k)?>" <?php selected($k,$sort)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
        <button type="button" class="btn line only-mobile" id="open-filters" aria-expanded="false" aria-controls="filters"><?=lwt_icon('sliders-horizontal',17)?>Filters<?=$chips?' ('.count($chips).')':''?></button>
    </div>
</div>
<?php if($chips):?>
<ul class="chips" aria-label="Active filters">
    <?php foreach($chips as [$label,$url]):?><li><a href="<?=esc_url($url)?>" aria-label="Remove filter <?=esc_attr($label)?>"><?=esc_html($label)?><?=lwt_icon('x',14)?></a></li><?php endforeach?>
    <li><a class="clear" href="<?=esc_url(lwk_url($base))?>">Clear all</a></li>
</ul>
<?php endif?>
<div class="browse-body">
<form class="filters" id="filters" action="<?=esc_url(lwk_url($base))?>">
    <div class="sheet-head only-mobile"><h2>Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=lwt_icon('x',22)?></button></div>
    <?php if($base==='shop' && $kind==='tasting'):?><input type="hidden" name="kind" value="tasting"><?php endif?>
    <label class="field">Search<input type="search" name="q" value="<?=esc_attr($f['q'])?>" placeholder="Food, maker or ingredient"></label>
    <fieldset><legend>Category</legend>
        <label class="radio"><input type="radio" name="cat" value="" <?php checked($f['cat'],'')?>><span>All categories</span></label>
        <?php foreach(LWK_CATEGORIES as $key=>[$label,$icon]):?><label class="radio"><input type="radio" name="cat" value="<?=esc_attr($key)?>" <?php checked($f['cat'],$key)?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <label class="field">Town<select name="town"><option value="">Any town</option><?php foreach(LWK_TOWNS as $t):?><option <?php selected($t,$f['town'])?>><?=esc_html($t)?></option><?php endforeach?></select></label>
    <?php if($kind==='tasting'):?>
    <label class="field">Date<input type="date" name="date" value="<?=esc_attr($f['date'])?>" min="<?=esc_attr(lwk_now()->modify('+1 day')->format('Y-m-d'))?>" max="<?=esc_attr(lwk_now()->modify('+'.LWK_BOOK_DAYS.' days')->format('Y-m-d'))?>"></label>
    <?php else:?>
    <fieldset><legend>Getting it</legend>
        <?php foreach(LWK_FULFIL as $key=>[$label,$fee]):?><label class="check"><input type="checkbox" name="fulfil[]" value="<?=esc_attr($key)?>" <?php checked(in_array($key,$f['fulfil'],true))?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <?php endif?>
    <fieldset><legend>Diet</legend>
        <?php foreach(LWK_DIETARY as $d):?><label class="check"><input type="checkbox" name="diet[]" value="<?=esc_attr($d)?>" <?php checked(in_array($d,$f['diet'],true))?>><span><?=esc_html($d)?></span></label><?php endforeach?>
    </fieldset>
    <label class="field">Most you’ll pay<select name="max"><option value="">Any price</option><?php foreach([10,15,20,30,50] as $m):?><option value="<?=$m?>" <?php selected($m,$f['max'])?>>Up to $<?=$m?></option><?php endforeach?></select></label>
    <label class="field">Rating<select name="rating"><option value="">Any rating</option><option value="4.5" <?php selected('4.5',$f['rating'])?>>4.5 stars and up</option><option value="4" <?php selected('4',$f['rating'])?>>4 stars and up</option></select></label>
    <?php if($kind==='product'):?>
    <label class="switch"><input type="checkbox" name="stock" value="1" <?php checked($f['stock'],'1')?>><span>In stock only</span></label>
    <label class="switch"><input type="checkbox" name="cases" value="1" <?php checked($f['cases'],'1')?>><span>Sold by the case</span></label>
    <?php endif?>
    <div class="filter-actions"><button class="btn beet wide">Show results</button><a class="text-link" href="<?=esc_url(lwk_url($base))?>">Clear all</a></div>
</form>
<div class="results">
    <?php if(!$shown):?>
    <div class="panel empty"><h2>Nothing matches those filters</h2><p>Remove a filter or search for something broader, like jam or cheese.</p><a class="btn line" href="<?=esc_url(lwk_url($base))?>">Clear all filters</a></div>
    <?php else:?>
    <div class="grid"><?php foreach($shown as $i=>$p)lwt_card($p,$i)?></div>
    <?php if($pages>1):?>
    <nav class="pager" aria-label="Pages">
        <?php for($n=1;$n<=$pages;$n++):?><a href="<?=esc_url(lwk_url($base,$args+['pg'=>$n>1?$n:'']))?>" <?=$n===$page?'aria-current="page"':''?>><?=$n?></a><?php endfor?>
    </nav>
    <?php endif?>
    <?php endif?>
</div>
</div>
<?php endif?>
</div>
