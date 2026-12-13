<?php
defined('ABSPATH') || exit;
$saved=is_page('saved');
$base=$saved?'saved':'commissions';
$month=gsw_months()[0];
$f=[
    'q'=>mb_substr(gsw_query('q'),0,80),
    'style'=>array_key_exists(gsw_query('style'),GSW_STYLES)?gsw_query('style'):'',
    'medium'=>gsw_query_list('medium',GSW_MEDIA),
    'format'=>gsw_query_list('format',array_keys(GSW_FORMATS)),
    'country'=>in_array(gsw_query('country'),GSW_COUNTRIES,true)?gsw_query('country'):'',
    'max'=>in_array((int)gsw_query('max'),[100,200,350,500],true)?(int)gsw_query('max'):0,
    'days'=>in_array((int)gsw_query('days'),[7,14,30],true)?(int)gsw_query('days'):0,
    'rating'=>in_array(gsw_query('rating'),['4','4.5'],true)?gsw_query('rating'):'',
    'open'=>gsw_query('open')==='1'?'1':'',
    'commercial'=>gsw_query('commercial')==='1'?'1':'',
    'rush'=>gsw_query('rush')==='1'?'1':'',
];
$sorts=[''=>'Recommended','price'=>'Starting price: low to high','price-desc'=>'Starting price: high to low','fast'=>'Fastest turnaround','rating'=>'Highest rated','slots'=>'Most slots open','new'=>'Newest'];
$sort=array_key_exists(gsw_query('sort'),$sorts)?gsw_query('sort'):'';

$items=gsw_live_offers();
if(!$saved){
    $needle=mb_strtolower($f['q']);
    $items=array_filter($items,function($p) use ($f,$needle,$month){
        $artist=(int)$p->post_author;
        if($f['style'] && gsw_meta($p,'style')!==$f['style'])return false;
        if($f['medium'] && !in_array(gsw_meta($p,'medium'),$f['medium'],true))return false;
        if($f['format'] && !array_intersect($f['format'],(array)gsw_meta($p,'formats')))return false;
        if($f['country'] && gsw_umeta($artist,'country')!==$f['country'])return false;
        if($f['max'] && gsw_from($p)>$f['max'])return false;
        if($f['days'] && gsw_fastest($p)>$f['days'])return false;
        if($f['rating']){[$score,$n]=gsw_rating($p->ID); if(!$n || (float)$score<(float)$f['rating'])return false;}
        if($f['open'] && !gsw_slots_left($artist,$month))return false;
        if($f['commercial'] && !(float)gsw_meta($p,'commercial'))return false;
        if($f['rush'] && !gsw_meta($p,'rush'))return false;
        if($needle!==''){
            $hay=mb_strtolower(implode(' ',[$p->post_title,$p->post_content,gsw_studio($artist),gsw_umeta($artist,'city'),gsw_umeta($artist,'country'),gsw_style($p),gsw_meta($p,'medium'),gsw_umeta($artist,'will')]));
            // Every word must match, but a plural like "dogs" also finds "dog".
            foreach(preg_split('/\s+/',$needle) as $word){
                if($word==='')continue;
                if(!str_contains($hay,$word) && !str_contains($hay,rtrim($word,'s')))return false;
            }
        }
        return true;
    });
    $score=function($p){[$s,$n]=gsw_rating($p->ID); return ($n?(float)$s:4)*log(2+$n);};
    $by=match($sort){
        'price'=>fn($a,$b)=>gsw_from($a)<=>gsw_from($b),
        'price-desc'=>fn($a,$b)=>gsw_from($b)<=>gsw_from($a),
        'fast'=>fn($a,$b)=>gsw_fastest($a)<=>gsw_fastest($b),
        'rating'=>fn($a,$b)=>(float)gsw_rating($b->ID)[0]<=>(float)gsw_rating($a->ID)[0],
        'slots'=>fn($a,$b)=>gsw_slots_left((int)$b->post_author,$month)<=>gsw_slots_left((int)$a->post_author,$month),
        'new'=>fn($a,$b)=>$b->ID<=>$a->ID,
        // Recommended: artists who can start this month first, then by rating weighted by review count.
        default=>fn($a,$b)=>[!gsw_slots_left((int)$a->post_author,$month),-$score($a)]<=>[!gsw_slots_left((int)$b->post_author,$month),-$score($b)]
    };
    usort($items,$by);
}
$items=array_values($items);
$per=18;
$total=count($items);
$pages=max(1,(int)ceil($total/$per));
$page=min($pages,max(1,(int)gsw_query('pg','1')));
$shown=$saved?$items:array_slice($items,($page-1)*$per,$per);

// Active filters become removable chips.
$chips=[];
$args=array_filter($f+['sort'=>$sort]);
foreach($f as $k=>$v){
    if(!$v)continue;
    foreach((array)$v as $one){
        $rest=$args;
        if(is_array($v))$rest[$k]=array_values(array_diff($v,[$one]));else unset($rest[$k]);
        $label=match($k){'style'=>GSW_STYLES[$one][0],'format'=>GSW_FORMATS[$one][0],'max'=>'From $'.$one.' or less','days'=>'Ready in '.$one.' days or less','rating'=>$one.' stars and up',
            'open'=>'Slots open in '.gsw_month_label($month,true),'commercial'=>'Commercial licence','rush'=>'Rush available','q'=>'“'.$one.'”',default=>$one};
        $chips[]=[$label,gsw_url($base,$rest)];
    }
}
$title=$saved?'Saved':($f['style']?GSW_STYLES[$f['style']][0]:'Art commissions');
?>
<div class="wrap section browse<?=$saved?' saved-page':''?>">
<?php if($saved):?>
    <div class="head"><div><h1>Saved</h1><p class="muted">Saved on this device. Tap the heart on any listing to keep it here.</p></div></div>
    <div class="grid saved-list">
        <?php foreach($shown as $i=>$p)gst_card($p,$i)?>
        <div class="panel empty" hidden><h2>Nothing saved yet</h2><p>Tap the heart on any commission to keep it here while you decide.</p><a class="btn blue" href="<?=esc_url(gsw_url('commissions'))?>">Browse commissions</a></div>
    </div>
<?php else:?>
<div class="browse-head">
    <div>
        <h1><?=esc_html($title)?></h1>
        <p class="muted" aria-live="polite"><?=$total?> listing<?=$total===1?'':'s'?> from independent artists<?=$f['country']?' in '.esc_html($f['country']):''?></p>
    </div>
    <div class="browse-tools">
        <label class="sort"><span>Sort</span><select name="sort" form="filters" data-autosubmit><?php foreach($sorts as $k=>$label):?><option value="<?=esc_attr($k)?>" <?php selected($k,$sort)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
        <button type="button" class="btn line only-mobile" id="open-filters" aria-expanded="false" aria-controls="filters"><?=gst_icon('sliders-horizontal',17)?>Filters<?=$chips?' ('.count($chips).')':''?></button>
    </div>
</div>
<?php if($chips):?>
<ul class="chips" aria-label="Active filters">
    <?php foreach($chips as [$label,$url]):?><li><a href="<?=esc_url($url)?>" aria-label="Remove filter <?=esc_attr($label)?>"><?=esc_html($label)?><?=gst_icon('x',14)?></a></li><?php endforeach?>
    <li><a class="clear" href="<?=esc_url(gsw_url($base))?>">Clear all</a></li>
</ul>
<?php endif?>
<div class="browse-body">
<form class="filters" id="filters" action="<?=esc_url(gsw_url($base))?>">
    <div class="sheet-head only-mobile"><h2>Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=gst_icon('x',22)?></button></div>
    <label class="field">Search<input type="search" name="q" value="<?=esc_attr($f['q'])?>" placeholder="Subject, style or artist"></label>
    <fieldset><legend>Style</legend>
        <label class="radio"><input type="radio" name="style" value="" <?php checked($f['style'],'')?>><span>All styles</span></label>
        <?php foreach(GSW_STYLES as $key=>[$label]):?><label class="radio"><input type="radio" name="style" value="<?=esc_attr($key)?>" <?php checked($f['style'],$key)?>><span><i class="dot" style="--pig:<?=esc_attr(gst_pigment($key))?>"></i><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <fieldset><legend>Medium</legend>
        <?php foreach(GSW_MEDIA as $m):?><label class="check"><input type="checkbox" name="medium[]" value="<?=esc_attr($m)?>" <?php checked(in_array($m,$f['medium'],true))?>><span><?=esc_html($m)?></span></label><?php endforeach?>
    </fieldset>
    <fieldset><legend>You’ll receive</legend>
        <?php foreach(GSW_FORMATS as $key=>[$label]):?><label class="check"><input type="checkbox" name="format[]" value="<?=esc_attr($key)?>" <?php checked(in_array($key,$f['format'],true))?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <label class="field">Starting price<select name="max"><option value="">Any price</option><?php foreach([100,200,350,500] as $m):?><option value="<?=$m?>" <?php selected($m,$f['max'])?>>$<?=$m?> or less</option><?php endforeach?></select></label>
    <label class="field">Turnaround<select name="days"><option value="">Any</option><?php foreach([7,14,30] as $d):?><option value="<?=$d?>" <?php selected($d,$f['days'])?>><?=$d?> days or less</option><?php endforeach?></select></label>
    <label class="field">Artist based in<select name="country"><option value="">Anywhere</option><?php foreach(GSW_COUNTRIES as $c):?><option <?php selected($c,$f['country'])?>><?=esc_html($c)?></option><?php endforeach?></select></label>
    <label class="field">Rating<select name="rating"><option value="">Any rating</option><option value="4.5" <?php selected('4.5',$f['rating'])?>>4.5 stars and up</option><option value="4" <?php selected('4',$f['rating'])?>>4 stars and up</option></select></label>
    <label class="switch"><input type="checkbox" name="open" value="1" <?php checked($f['open'],'1')?>><span>Slots open in <?=esc_html(gsw_month_label($month,true))?></span></label>
    <label class="switch"><input type="checkbox" name="commercial" value="1" <?php checked($f['commercial'],'1')?>><span>Commercial licence</span></label>
    <label class="switch"><input type="checkbox" name="rush" value="1" <?php checked($f['rush'],'1')?>><span>Rush available</span></label>
    <div class="filter-actions"><button class="btn blue wide">Show results</button><a class="text-link" href="<?=esc_url(gsw_url($base))?>">Clear all</a></div>
</form>
<div class="results">
    <?php if(!$shown):?>
    <div class="panel empty"><h2>Nothing matches those filters</h2><p>Remove a filter, or search for something broader, like “dog” or “watercolour”.</p><a class="btn line" href="<?=esc_url(gsw_url($base))?>">Clear all filters</a></div>
    <?php else:?>
    <div class="grid"><?php foreach($shown as $i=>$p)gst_card($p,$i)?></div>
    <?php if($pages>1):?>
    <nav class="pager" aria-label="Pages">
        <?php for($n=1;$n<=$pages;$n++):?><a href="<?=esc_url(gsw_url($base,$args+['pg'=>$n>1?$n:'']))?>" <?=$n===$page?'aria-current="page"':''?>><?=$n?></a><?php endfor?>
    </nav>
    <?php endif?>
    <?php endif?>
</div>
</div>
<?php endif?>
</div>
