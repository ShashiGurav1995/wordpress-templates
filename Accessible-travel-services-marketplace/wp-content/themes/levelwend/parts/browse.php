<?php
defined('ABSPATH') || exit;
if(is_page('saved')):
    $live=lvw_live();?>
<section class="wrap section saved-page">
    <div class="head"><div><h1>Saved services</h1><p class="muted">Saved in this browser. Tap the heart on any service to add it here.</p></div></div>
    <div class="grid cards saved-list">
        <?php foreach($live as $i=>$p)lvt_card($p,$i)?>
        <div class="panel empty" hidden><h2>Nothing saved yet</h2><p>Tap the heart on a service to keep it here while you compare.</p><a class="btn" href="<?=esc_url(lvw_url('services'))?>">Find services</a></div>
    </div>
</section>
<?php return;endif;

$f=lvt_filters();
$results=lvt_search($f);
$params=array_filter(['q'=>$f['q'],'type'=>$f['type'],'where'=>$f['where'],'needs'=>implode(',',$f['needs']),'width'=>$f['width']?:'','date'=>$f['date'],'max'=>$f['max']?:'','rating'=>$f['rating'],'checked'=>$f['checked']?1:'','led'=>$f['led']?1:'','sort'=>$f['sort']]);
$without=function($key,$value=null) use ($params){
    $p=$params;
    if($key==='needs' && $value!==null)$p['needs']=implode(',',array_diff(explode(',',$p['needs']),[$value]));
    else unset($p[$key]);
    return lvw_url('services',$p);
};
$place=$f['where']?LVW_PLACES[$f['where']][0]:'';
$title=($f['type']?LVW_CATS[$f['type']][0]:'Accessible travel services').($place?' in '.$place:'');
$chips=[];
if($f['q'])$chips[]=['“'.$f['q'].'”',$without('q')];
if($f['where'])$chips[]=[$place,$without('where')];
if($f['date'])$chips[]=['Open '.lvw_date_label($f['date']),$without('date')];
foreach($f['needs'] as $n)$chips[]=[LVW_FEATURES[$n][0],$without('needs',$n)];
if($f['width'])$chips[]=['Doors at least '.$f['width'].' cm',$without('width')];
if($f['max'])$chips[]=['Up to £'.$f['max'],$without('max')];
if($f['rating'])$chips[]=[$f['rating'].'+ stars',$without('rating')];
if($f['checked'])$chips[]=['Access checked',$without('checked')];
if($f['led'])$chips[]=['Disabled-led',$without('led')];
?>
<section class="wrap section browse">
<form id="filter-form" method="get" action="<?=esc_url(lvw_url('services'))?>">
    <div class="browse-head">
        <div>
            <h1><?=esc_html($title)?></h1>
            <p class="muted" aria-live="polite"><?=count($results)?> service<?=count($results)===1?'':'s'?><?=$f['needs']||$f['width']?' that fit the access needs you chose':''?>. Prices in pounds, paid to the provider.</p>
        </div>
        <div class="browse-search">
            <label class="sr" for="b-q">Search services, providers or places</label>
            <?=lvt_icon('search',19)?><input id="b-q" name="q" type="search" value="<?=esc_attr($f['q'])?>" placeholder="Try “hoist”, “BSL” or “Heathrow”">
            <button class="btn small">Search</button>
        </div>
    </div>
    <nav class="cat-tabs" aria-label="Service type">
        <a href="<?=esc_url($without('type'))?>" <?=$f['type']?'':'aria-current="page"'?>><?=lvt_icon('compass',18)?>All</a>
        <?php foreach(LVW_CATS as $k=>[$label,$icon]):?><a href="<?=esc_url(lvw_url('services',['type'=>$k]+$params))?>" <?=$f['type']===$k?'aria-current="page"':''?>><?=lvt_icon($icon,18)?><?=esc_html($label)?></a><?php endforeach?>
    </nav>
    <?php if($f['type']):?><input type="hidden" name="type" value="<?=esc_attr($f['type'])?>"><?php endif?>
    <div class="browse-grid">
        <aside class="filters" id="filters" aria-label="Filters">
            <div class="sheet-head"><h2>Filters</h2><button type="button" class="icon-link" data-close><?=lvt_icon('x',22)?><span class="sr">Close filters</span></button></div>
            <div class="filter-body">
                <label>Destination<select name="where"><option value="">Anywhere</option><?php foreach(LVW_PLACES as $k=>[$name]):?><option value="<?=esc_attr($k)?>" <?php selected($f['where'],$k)?>><?=esc_html($name)?></option><?php endforeach?></select></label>
                <label>Available on<input type="date" name="date" value="<?=esc_attr($f['date'])?>" min="<?=esc_attr(lvw_now()->modify('+1 day')->format('Y-m-d'))?>"></label>
                <fieldset><legend>Access needs</legend>
                    <p class="fine">Show only services with every feature you tick.</p>
                    <div class="checks col">
                    <?php foreach(LVW_FEATURES as $k=>[$label,$icon]):?><label class="check"><input type="checkbox" name="needs[]" value="<?=esc_attr($k)?>" <?php checked(in_array($k,$f['needs'],true))?>><span><?=lvt_icon($icon,17)?><?=esc_html($label)?></span></label><?php endforeach?>
                    </div>
                </fieldset>
                <label>Your wheelchair width (cm)<input type="number" name="width" min="40" max="120" inputmode="numeric" value="<?=esc_attr($f['width']?:'')?>" placeholder="For example, 66"><span class="fine">Hides services with a narrower door or entry.</span></label>
                <label>Highest price<select name="max"><option value="">Any price</option><?php foreach([25,50,100,150] as $m):?><option value="<?=$m?>" <?php selected($f['max'],$m)?>>Up to £<?=$m?> per unit</option><?php endforeach?></select></label>
                <fieldset><legend>Rating</legend><div class="segmented">
                    <?php foreach([''=>'Any','4'=>'4+','4.5'=>'4.5+'] as $v=>$l):?><label><input type="radio" name="rating" value="<?=esc_attr($v)?>" <?php checked($f['rating'],$v)?>><span><?=esc_html($l)?></span></label><?php endforeach?>
                </div></fieldset>
                <label class="check switch"><input type="checkbox" name="checked" value="1" <?php checked($f['checked'])?>><span><?=lvt_icon('badge-check',17)?>Access checked by a moderator</span></label>
                <label class="check switch"><input type="checkbox" name="led" value="1" <?php checked($f['led'])?>><span><?=lvt_icon('heart-handshake',17)?>Disabled-led providers</span></label>
            </div>
            <div class="sheet-foot"><button class="btn wide">Show results</button><a class="text-link" href="<?=esc_url(lvw_url('services'))?>">Clear all</a></div>
        </aside>
        <div class="results">
            <div class="toolbar">
                <button type="button" class="btn line only-mobile" id="open-filters" aria-controls="filters" aria-expanded="false"><?=lvt_icon('sliders-horizontal',18)?>Filters<?php if($chips):?> <span class="count"><?=count($chips)?></span><?php endif?></button>
                <button type="button" class="btn line small profile-apply" data-apply-profile hidden><?=lvt_icon('accessibility',18)?>Use my access profile</button>
                <label class="sort">Sort by<select name="sort" data-autosubmit>
                    <?php foreach([''=>'Recommended','price'=>'Price, low to high','price-desc'=>'Price, high to low','rating'=>'Rating','accuracy'=>'Access accuracy','newest'=>'Newest'] as $v=>$l):?><option value="<?=esc_attr($v)?>" <?php selected($f['sort'],$v)?>><?=esc_html($l)?></option><?php endforeach?>
                </select></label>
            </div>
            <?php if($chips):?><ul class="chips" aria-label="Active filters"><?php foreach($chips as [$label,$url]):?><li><a href="<?=esc_url($url)?>"><?=esc_html($label)?><?=lvt_icon('x',15)?><span class="sr">Remove filter</span></a></li><?php endforeach?><li><a class="clear" href="<?=esc_url(lvw_url('services'))?>">Clear all</a></li></ul><?php endif?>
            <?php if(!$results):?>
            <div class="panel empty"><?=lvt_icon('search',32)?><h2>No services match all of that</h2><p>Try removing a filter. If you need something specific, a <a href="<?=esc_url(lvw_url('services',['type'=>'planning']))?>">trip planner</a> can find it for you.</p><a class="btn" href="<?=esc_url(lvw_url('services'))?>">Clear filters</a></div>
            <?php else:?>
            <div class="grid cards"><?php foreach($results as $i=>$p)lvt_card($p,$i)?></div>
            <?php endif?>
        </div>
    </div>
</form>
</section>
