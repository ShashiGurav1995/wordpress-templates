<?php
defined('ABSPATH') || exit;
$q=fk_value('find');
$town=fk_value('town',FK_TOWNS[0]);
$category=fk_value('category',FK_CATEGORIES[0]);
$day=fk_value('day');
$max=(float)fk_value('max');
$sort=fk_value('sort','Recommended');
$rating=fk_value('rating');
$params=array_filter(compact('town','category','day','max','sort','rating')+['find'=>$q]);
$filters=(int)!!$day+(int)!!$max+(int)!!$rating;
$items=array_values(array_filter(fk_catalog(),function($p)use($q,$town,$category,$day,$max,$rating){
    $f=$p->post_parent;
    $search=implode(' ',[$p->post_title,get_the_title($f),fk_meta($f,'town'),fk_meta($p,'category')]);
    return ($q==='' || stripos($search,$q)!==false)
        && ($town===FK_TOWNS[0] || $town===fk_meta($f,'town'))
        && ($category===FK_CATEGORIES[0] || $category===fk_meta($p,'category'))
        && (!$day || in_array($day,(array)fk_meta($f,'days'),true))
        && (!$max || fk_meta($p,'cents')<=$max*100)
        && (!$rating || (float)fk_rating($f)>=4.5);
}));
if($sort==='Newest') $items=array_reverse($items);
if($sort==='Price: low to high' || $sort==='Price: high to low'){
    $direction=$sort==='Price: low to high'?1:-1;
    usort($items,fn($a,$b)=>$direction*(fk_meta($a,'cents')<=>fk_meta($b,'cents')));
}
if($sort==='Top rated') usort($items,fn($a,$b)=>(float)fk_rating($b->post_parent)<=>(float)fk_rating($a->post_parent));
?>
<section class="hero" aria-label="Market highlights">
    <img class="scene active" src="<?=esc_url(fk_asset('harvest0.webp'))?>" fetchpriority="high" alt="">
    <?php foreach([0,1] as $i){ ?><img class="scene" src="<?=esc_url(fk_asset("farm$i.webp"))?>" alt=""><?php } ?>
    <div class="wrap">
        <h1>Fresh from farms<br><span>near you.<svg viewBox="0 0 290 18" preserveAspectRatio="none" aria-hidden="true"><path fill="#ffbf44" d="M2 14Q106 -10 283 9Q292 12 284 13C174 5 84 9 4 18Q-2 17 2 14Z"/></svg></span></h1>
        <p>Shop seasonal produce directly from local growers.</p>
        <form class="find" role="search" action="<?=esc_url(fk_url())?>#market">
            <label><?=fk_icon('search',23)?><input aria-label="Search produce or farms" type="search" name="find" value="<?=esc_attr($q)?>" placeholder="Search produce or farms"></label>
            <label class="field"><?=fk_icon('pin',21)?><select name="town" aria-label="Pickup location"><?php fk_options(FK_TOWNS,$town); ?></select><?=fk_icon('down',16)?></label>
            <button class="btn">Search</button>
        </form>
        <div class="slide-controls">
            <button aria-label="Previous photo" data-step="-1"><?=fk_icon('left',18)?></button>
            <div aria-hidden="true"><i class="active"></i><i></i><i></i></div>
            <button aria-label="Next photo" data-step="1"><?=fk_icon('right',18)?></button>
        </div>
    </div>
</section>
<section id="market" class="wrap">
    <div class="rail">
        <nav class="categories" aria-label="Product categories">
        <?php foreach(FK_CATEGORIES as $n=>$name){ ?>
            <a <?=$category===$name?'aria-current="true"':''?> href="<?=esc_url(fk_url('',['category'=>$name]+$params))?>#market"><img src="<?=esc_url(fk_asset('category'.$n.'.webp'))?>" alt=""><?=esc_html($name)?></a>
        <?php } ?>
        </nav>
        <button class="outline" data-open="filters"><?=fk_icon('filter',19)?> Filters<?=$filters?' ('.$filters.')':''?></button>
    </div>
    <div class="results row">
        <h2><?=esc_html($q?'Results for “'.$q.'”':($category===FK_CATEGORIES[0]?'Fresh this week':$category))?></h2>
        <form class="sorting" action="<?=esc_url(fk_url())?>#market">
            <?php foreach($params as $k=>$v) if($k!=='sort') echo '<input type="hidden" name="'.$k.'" value="'.esc_attr($v).'">'; ?>
            <label class="field"><span>Sort by</span><select name="sort" aria-label="Sort by"><?php fk_options(['Recommended','Newest','Price: low to high','Price: high to low','Top rated'],$sort); ?></select><?=fk_icon('down',16)?></label>
        </form>
    </div>
    <?php if($filters || $q || $town!==FK_TOWNS[0]){ ?>
    <div class="summary"><?=count($items)?> <?=count($items)===1?'item':'items'?> · <?=esc_html(implode(' · ',array_filter([$town,$day,$max?'Up to $'.$max:'',$rating?'4.5+ stars':''])))?> &nbsp; <?php fk_link('','Clear all','textlink'); ?></div>
    <?php } fk_cards($items); ?>
</section>
<dialog id="filters">
    <form class="stack" action="<?=esc_url(fk_url())?>#market">
        <div class="row"><h2>Filters</h2><button type="button" aria-label="Close filters" data-close><?=fk_icon('close')?></button></div>
        <input type="hidden" name="find" value="<?=esc_attr($q)?>">
        <input type="hidden" name="sort" value="<?=esc_attr($sort)?>">
        <label>Category<select name="category"><?php fk_options(FK_CATEGORIES,$category); ?></select></label>
        <label>Pickup location<select name="town"><?php fk_options(FK_TOWNS,$town); ?></select></label>
        <label>Pickup day<select name="day"><option value="">Any day</option><?php fk_options(FK_DAYS,$day); ?></select></label>
        <label>Maximum price per unit ($)<input type="number" min=".01" step=".01" name="max" placeholder="No limit" value="<?=$max?:''?>"></label>
        <label class="check"><input type="checkbox" name="rating" value="1" <?php checked($rating,'1'); ?>> Farms rated 4.5 and up</label>
        <div class="row"><?php fk_link('','Clear all','textlink'); ?><button class="btn">Apply filters</button></div>
    </form>
</dialog>
