<?php
defined('ABSPATH') || exit;
$saved=is_page('saved');
$base=is_page('services')?'services':($saved?'saved':'shop');
$service=$base==='services';
$cats=$service?TKL_SERVICES:TKL_CATEGORIES;
$f=[
    'q'=>mb_substr(tkl_query('q'),0,80),
    'category'=>array_key_exists(tkl_query('category'),$cats)?tkl_query('category'):'',
    'material'=>tkl_query_list('material',TKL_MATERIALS),
    'end'=>tkl_query_list('end',array_keys(TKL_END)),
    'region'=>in_array(tkl_query('region'),TKL_REGIONS,true)?tkl_query('region'):'',
    'moq'=>in_array(tkl_query('moq'),['50','100','250','500'],true)?tkl_query('moq'):'',
    'max'=>in_array(tkl_query('max'),['0.25','0.5','1','2','5'],true)?tkl_query('max'):'',
    'rate'=>in_array(tkl_query('rate'),['80','100','150'],true)?tkl_query('rate'):'',
    'mode'=>array_key_exists(tkl_query('mode'),TKL_MODES)?tkl_query('mode'):'',
    'date'=>tkl_date(tkl_query('date'))?tkl_query('date'):'',
    'rating'=>in_array(tkl_query('rating'),['4','4.5'],true)?tkl_query('rating'):'',
    'stock'=>tkl_query('stock')==='1'?'1':'',
    'samples'=>tkl_query('samples')==='1'?'1':'',
    'print'=>tkl_query('print')==='1'?'1':'',
    'checked'=>tkl_query('checked')==='1'?'1':'',
];
$sorts=$service
    ? [''=>'Recommended','soon'=>'Soonest open time','rate'=>'Hourly rate: low to high','rating'=>'Highest rated','jobs'=>'Most jobs done']
    : [''=>'Recommended','price'=>'Price at 1,000: low to high','moq'=>'Lowest minimum order','lead'=>'Fastest to ship','rating'=>'Highest rated','saving'=>'Biggest volume discount'];
$sort=array_key_exists(tkl_query('sort'),$sorts)?tkl_query('sort'):'';

$items=tkl_live_items();
if($saved){
    $items=array_filter($items,fn($p)=>true);
}else{
    $needle=mb_strtolower($f['q']);
    $items=array_filter($items,function($p) use ($f,$service,$needle){
        if(tkl_is_service($p)!==$service)return false;
        $uid=(int)$p->post_author;
        if($f['category'] && tkl_meta($p,'cat')!==$f['category'])return false;
        if($f['region'] && tkl_region($uid)!==$f['region'])return false;
        if($f['rating']){[$score,$n]=tkl_rating($p->ID); if(!$n || (float)$score<(float)$f['rating'])return false;}
        if($service){
            if($f['rate'] && (float)tkl_meta($p,'rate')>(float)$f['rate'])return false;
            if($f['mode'] && !in_array($f['mode'],(array)tkl_meta($p,'mode'),true))return false;
            if($f['date'] && !array_filter(array_map('intval',(array)tkl_meta($p,'starts')),fn($h)=>tkl_slot_open($p,$f['date'],$h)))return false;
        }else{
            if($f['material'] && !in_array(tkl_meta($p,'material'),$f['material'],true))return false;
            if($f['end'] && !in_array(tkl_meta($p,'end'),$f['end'],true))return false;
            if($f['moq'] && tkl_moq($p)>(int)$f['moq'])return false;
            if($f['max'] && tkl_at_1k($p)>(float)$f['max'])return false;
            if($f['stock'] && tkl_left($p)<tkl_moq($p))return false;
            if($f['samples'] && (tkl_meta($p,'sample_price')==='' || (float)tkl_meta($p,'sample_price')!==0.0))return false;
            if($f['print'] && !tkl_meta($p,'print'))return false;
            if($f['checked'] && (!tkl_claims($p) || array_filter(tkl_claims($p),fn($c)=>!$c['checked'])))return false;
        }
        if($needle!==''){
            $hay=mb_strtolower(implode(' ',[$p->post_title,$p->post_content,tkl_company($uid),tkl_place($uid),tlt_cat($p),tkl_meta($p,'material'),TKL_END[tkl_meta($p,'end')][0]??'',tkl_meta($p,'specs')]));
            foreach(preg_split('/\s+/',$needle) as $word)if($word!=='' && !str_contains($hay,$word))return false;
        }
        return true;
    });
    $score=function($p){[$s,$n]=tkl_rating($p->ID); return ($n?(float)$s:4)*log(2+$n);};
    $first=function($p){$n=tkl_next_slot($p); return $n?$n[0].sprintf('%02d',$n[1]):'9999';};
    $by=match($sort){
        'price'=>fn($a,$b)=>tkl_at_1k($a)<=>tkl_at_1k($b),
        'moq'=>fn($a,$b)=>tkl_moq($a)*tkl_from($a)<=>tkl_moq($b)*tkl_from($b),
        'lead'=>fn($a,$b)=>(int)tkl_meta($a,'lead')<=>(int)tkl_meta($b,'lead'),
        'saving'=>fn($a,$b)=>tkl_best($a)/max(.01,tkl_from($a))<=>tkl_best($b)/max(.01,tkl_from($b)),
        'rate'=>fn($a,$b)=>(float)tkl_meta($a,'rate')<=>(float)tkl_meta($b,'rate'),
        'rating'=>fn($a,$b)=>(float)tkl_rating($b->ID)[0]<=>(float)tkl_rating($a->ID)[0],
        'jobs'=>fn($a,$b)=>tkl_jobs((int)$b->post_author)<=>tkl_jobs((int)$a->post_author),
        'soon'=>fn($a,$b)=>strcmp($first($a),$first($b)),
        default=>fn($a,$b)=>[!tkl_is_service($a) && tkl_left($a)<tkl_moq($a),-$score($a)]<=>[!tkl_is_service($b) && tkl_left($b)<tkl_moq($b),-$score($b)]
    };
    usort($items,$by);
}
$items=array_values($items);
$per=18;
$total=count($items);
$pages=max(1,(int)ceil($total/$per));
$page=min($pages,max(1,(int)tkl_query('pg','1')));
$shown=$saved?$items:array_slice($items,($page-1)*$per,$per);

// Active filters become removable chips.
$chips=[];
$args=array_filter($f+['sort'=>$sort]);
foreach($f as $k=>$v){
    if(!$v)continue;
    foreach((array)$v as $one){
        $rest=$args;
        if(is_array($v))$rest[$k]=array_values(array_diff($v,[$one]));else unset($rest[$k]);
        $label=match($k){
            'category'=>$cats[$one][0],'end'=>TKL_END[$one][0],'mode'=>TKL_MODES[$one],'region'=>'Ships from the '.$one,
            'moq'=>'Minimum up to '.tkl_num($one),'max'=>'Up to '.tlt_unit($one).' at 1,000','rate'=>'Up to $'.$one.' an hour',
            'rating'=>$one.' stars and up','stock'=>'In stock','samples'=>'Free samples','print'=>'Custom print','checked'=>'Claims checked',
            'date'=>'Open on '.tkl_date_label($one),'q'=>'“'.$one.'”',default=>$one};
        $chips[]=[$label,tkl_url($base,$rest)];
    }
}
$title=$saved?'Saved':($service?($f['category']?$cats[$f['category']][0]:'Book a packaging pro'):($f['category']?$cats[$f['category']][0]:'Sustainable packaging'));
$today=tkl_now();
?>
<div class="wrap section browse<?=$saved?' saved-page':''?>">
<?php if($saved):?>
    <div class="head"><div><h1>Saved</h1><p class="muted">Saved on this device. Tap the heart on any listing to keep it here.</p></div></div>
    <div class="grid saved-list">
        <?php foreach($shown as $i=>$p)tlt_card($p,$i)?>
        <div class="panel empty" hidden><h2>Nothing saved yet</h2><p>Tap the heart on any packaging or service to keep it here while you compare.</p><a class="btn signal" href="<?=esc_url(tkl_url('shop'))?>">Shop packaging</a></div>
    </div>
<?php else:?>
<div class="browse-head">
    <div>
        <h1><?=esc_html($title)?></h1>
        <p class="muted" aria-live="polite"><?=$total?> <?=$service?'service'.($total===1?'':'s').' from independent pros':'listing'.($total===1?'':'s').' from independent suppliers'?><?=$f['region']?', shipping from the '.esc_html($f['region']):''?></p>
    </div>
    <div class="browse-tools">
        <label class="sort"><span>Sort</span><select name="sort" form="filters" data-autosubmit><?php foreach($sorts as $k=>$label):?><option value="<?=esc_attr($k)?>" <?php selected($k,$sort)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
        <button type="button" class="btn line only-mobile" id="open-filters" aria-expanded="false" aria-controls="filters"><?=tlt_icon('sliders-horizontal',17)?>Filters<?=$chips?' ('.count($chips).')':''?></button>
    </div>
</div>
<?php if(!$service):?>
<nav class="cat-strip" aria-label="Categories">
    <a href="<?=esc_url(tkl_url('shop',array_diff_key($args,['category'=>1,'pg'=>1])))?>" <?=$f['category']?'':'aria-current="page"'?>><?=tlt_icon('boxes',20)?><span>All</span></a>
    <?php foreach(TKL_CATEGORIES as $key=>[$label,$icon]):?><a href="<?=esc_url(tkl_url('shop',['category'=>$key]+array_diff_key($args,['pg'=>1])))?>" <?=$f['category']===$key?'aria-current="page"':''?>><?=tlt_icon($icon,20)?><span><?=esc_html($label)?></span></a><?php endforeach?>
</nav>
<?php endif?>
<?php if($chips):?>
<ul class="chips" aria-label="Active filters">
    <?php foreach($chips as [$label,$url]):?><li><a href="<?=esc_url($url)?>" aria-label="Remove filter <?=esc_attr($label)?>"><?=esc_html($label)?><?=tlt_icon('x',14)?></a></li><?php endforeach?>
    <li><a class="clear" href="<?=esc_url(tkl_url($base))?>">Clear all</a></li>
</ul>
<?php endif?>
<div class="browse-body">
<form class="filters" id="filters" action="<?=esc_url(tkl_url($base))?>">
    <div class="sheet-head only-mobile"><h2>Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=tlt_icon('x',22)?></button></div>
    <label class="field">Search<input type="search" name="q" value="<?=esc_attr($f['q'])?>" placeholder="<?=$service?'Dieline, audit, a studio':'Mailer, pouch, a supplier'?>"></label>
    <?php if($service):?>
    <fieldset><legend>Service</legend>
        <label class="radio"><input type="radio" name="category" value="" <?php checked($f['category'],'')?>><span>All services</span></label>
        <?php foreach(TKL_SERVICES as $key=>[$label]):?><label class="radio"><input type="radio" name="category" value="<?=esc_attr($key)?>" <?php checked($f['category'],$key)?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <fieldset><legend>How you meet</legend>
        <label class="radio"><input type="radio" name="mode" value="" <?php checked($f['mode'],'')?>><span>Any way</span></label>
        <?php foreach(TKL_MODES as $key=>$label):?><label class="radio"><input type="radio" name="mode" value="<?=esc_attr($key)?>" <?php checked($f['mode'],$key)?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <label class="field">Open on<input type="date" name="date" value="<?=esc_attr($f['date'])?>" min="<?=esc_attr($today->modify('+1 day')->format('Y-m-d'))?>" max="<?=esc_attr($today->modify('+'.TKL_BOOK_DAYS.' days')->format('Y-m-d'))?>"></label>
    <label class="field">Hourly rate<select name="rate"><option value="">Any rate</option><?php foreach(['80','100','150'] as $m):?><option value="<?=$m?>" <?php selected($m,$f['rate'])?>>Up to $<?=$m?></option><?php endforeach?></select></label>
    <?php else:?>
    <fieldset><legend>End of life</legend>
        <?php foreach(TKL_END as $key=>[$label,$icon]):?><label class="check"><input type="checkbox" name="end[]" value="<?=esc_attr($key)?>" <?php checked(in_array($key,$f['end'],true))?>><span><?=esc_html($label)?></span></label><?php endforeach?>
    </fieldset>
    <fieldset><legend>Material</legend>
        <?php foreach(TKL_MATERIALS as $m):?><label class="check"><input type="checkbox" name="material[]" value="<?=esc_attr($m)?>" <?php checked(in_array($m,$f['material'],true))?>><span><?=esc_html($m)?></span></label><?php endforeach?>
    </fieldset>
    <input type="hidden" name="category" value="<?=esc_attr($f['category'])?>">
    <label class="field">Minimum order<select name="moq"><option value="">Any minimum</option><?php foreach(['50','100','250','500'] as $m):?><option value="<?=$m?>" <?php selected($m,$f['moq'])?>>Up to <?=tkl_num($m)?> units</option><?php endforeach?></select></label>
    <label class="field">Unit price at 1,000<select name="max"><option value="">Any price</option><?php foreach(['0.25','0.5','1','2','5'] as $m):?><option value="<?=$m?>" <?php selected($m,$f['max'])?>>Up to <?=tlt_unit($m)?></option><?php endforeach?></select></label>
    <label class="field">Ships from<select name="region"><option value="">Anywhere in the US</option><?php foreach(TKL_REGIONS as $r):?><option <?php selected($r,$f['region'])?>><?=esc_html($r)?></option><?php endforeach?></select></label>
    <?php endif?>
    <label class="field">Rating<select name="rating"><option value="">Any rating</option><option value="4.5" <?php selected('4.5',$f['rating'])?>>4.5 stars and up</option><option value="4" <?php selected('4',$f['rating'])?>>4 stars and up</option></select></label>
    <?php if(!$service):?>
    <label class="switch"><input type="checkbox" name="stock" value="1" <?php checked($f['stock'],'1')?>><span>In stock only</span></label>
    <label class="switch"><input type="checkbox" name="samples" value="1" <?php checked($f['samples'],'1')?>><span>Free samples</span></label>
    <label class="switch"><input type="checkbox" name="print" value="1" <?php checked($f['print'],'1')?>><span>Custom print</span></label>
    <label class="switch"><input type="checkbox" name="checked" value="1" <?php checked($f['checked'],'1')?>><span>Claims checked</span></label>
    <?php endif?>
    <div class="filter-actions"><button class="btn signal wide">Show results</button><a class="text-link" href="<?=esc_url(tkl_url($base))?>">Clear all</a></div>
</form>
<div class="results">
    <?php if(!$shown):?>
    <div class="panel empty"><h2>Nothing matches those filters</h2><p>Remove a filter or search for something broader, like mailer or box.</p><a class="btn line" href="<?=esc_url(tkl_url($base))?>">Clear all filters</a></div>
    <?php else:?>
    <div class="grid"><?php foreach($shown as $i=>$p)tlt_card($p,$i)?></div>
    <?php if($pages>1):?>
    <nav class="pager" aria-label="Pages">
        <?php for($n=1;$n<=$pages;$n++):?><a href="<?=esc_url(tkl_url($base,$args+['pg'=>$n>1?$n:'']))?>" <?=$n===$page?'aria-current="page"':''?>><?=$n?></a><?php endfor?>
    </nav>
    <?php endif?>
    <?php endif?>
</div>
</div>
<?php endif?>
</div>
