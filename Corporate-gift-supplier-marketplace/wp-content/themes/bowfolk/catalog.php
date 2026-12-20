<?php
defined('ABSPATH') || exit;
function bow_search($home){
    $cap=(int)bf_read('budget');
    $qty=(int)bf_read('qty'); ?>
    <form class="search" method="get" action="<?=bow_link('gifts')?>" role="search">
    <?php if(!$home && isset(BF_CATS[bf_read('kind')])): ?><input type="hidden" name="kind" value="<?=esc_attr(bf_read('kind'))?>"><?php endif; ?>
    <label class="query"><?=bow_icon('search',21)?><input name="q" type="search" value="<?=esc_attr(bf_read('q'))?>" placeholder="Search gifts or suppliers" aria-label="Search gifts or suppliers"></label>
    <?php foreach(['budget'=>['Budget',$cap,[15,25,50,75,100]],'qty'=>['Quantity',$qty,[10,25,50,100,250,500,1000]]] as $key=>[$label,$value,$list]):
        if($value && !in_array($value,$list)) $list[]=$value; sort($list); ?>
        <label class="choice"><select name="<?=$key?>" aria-label="<?=$label?>">
            <option value=""><?=$label?></option>
            <?php foreach($list as $n): ?><option value="<?=$n?>" <?php selected($value,$n); ?>><?=$key==='budget'?'Up to $'.$n:$n.' gifts'?></option><?php endforeach; ?>
        </select><?=bow_icon('down',16)?></label>
    <?php endforeach; ?>
    <button class="btn" aria-label="Search"><?=bow_icon('search',20)?><span>Search</span></button></form>
<?php }
function bow_card($p){
    $id=$p->ID;
    $shop=(int)bf_meta($id,'shop');
    $badge=bf_meta($id,'badge'); ?>
    <article class="card" data-gift="<?=$id?>">
    <div class="photo">
        <a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(bf_photo($id))?>" alt="<?=esc_attr($p->post_title)?>" width="380" height="337" loading="lazy"></a>
        <?php if($badge): ?><span class="badge"><?=bow_icon($badge==='Bestseller'?'fire':'star',14)?><?=esc_html($badge)?></span><?php endif; ?>
        <button class="save" data-save="<?=$id?>" aria-pressed="false" aria-label="Save <?=esc_attr($p->post_title)?>"><?=bow_icon('heart',19)?></button>
    </div>
    <div class="row cardtitle"><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><?=bow_rating($shop)?></div>
    <a class="maker" href="<?=esc_url(get_permalink($shop))?>"><?=esc_html(get_the_title($shop))?></a>
    <div class="cost">From <strong><?=bf_price(bf_meta($id,'price'))?></strong> / gift <span>·</span> Min. <?=(int)bf_meta($id,'minimum')?></div>
    </article>
<?php }
function bow_grid($gifts,$class=''){
    echo '<div class="grid '.esc_attr($class).'">';
    foreach($gifts as $p) bow_card($p);
    echo '</div>';
}
function bow_matches($gifts){
    $query=bf_read('q');
    $category=bf_read('kind');
    $matches=array_filter($gifts,function($p)use($query,$category){
        $id=$p->ID;
        $key=bf_meta($id,'category');
        if(isset(BF_CATS[$category]) && $category!==$key) return false;
        $shop=(int)bf_meta($id,'shop');
        $terms=implode(' ',[$p->post_title,$p->post_content,BF_CATS[$key]??'',bf_meta($id,'branding'),get_the_title($shop),bf_meta($shop,'location')]);
        foreach(preg_split('/\s+/',trim($query),-1,PREG_SPLIT_NO_EMPTY) as $word) if(stripos($terms,$word)===false) return false;
        foreach(['budget'=>'price','qty'=>'minimum','lead'=>'days'] as $param=>$meta){
            $max=(float)bf_read($param);
            if($max>0 && (float)bf_meta($id,$meta)>$max) return false;
        }
        return (float)bf_rating($shop)>=(float)bf_read('rating');
    });
    $sort=bf_read('sort');
    if(in_array($sort,['low','high','fast'],true)){
        $field=$sort==='fast'?'days':'price';
        usort($matches,fn($a,$b)=>($sort==='high'?-1:1)*((float)bf_meta($a->ID,$field)<=>(float)bf_meta($b->ID,$field)));
    }
    return $matches;
}
function bow_catalog($home){
    $kind=bf_read('kind');
    $filters=[];
    foreach(['q','budget','qty','lead','rating','sort'] as $key) if(bf_read($key)!=='') $filters[$key]=bf_read($key);
    if($home): ?>
    <section class="hero">
        <div class="scene"></div>
        <div class="pitch"><h1>Corporate gifting,<br><em>made personal.</em><svg class="rays" width="48" height="48" viewBox="0 0 50 50" aria-hidden="true"><path d="M6 20 Q9 11 10 4M16 27 34 12M21 38l20-3" stroke="currentColor" stroke-width="4.3" stroke-linecap="round" fill="none"/></svg></h1>
        <p>Discover unique gifts from independent suppliers.</p>
        <?php bow_search(true); ?></div>
    </section>
    <?php else: ?>
    <div class="catalogtop"><h1>Explore gifts</h1><?php bow_search(false); ?></div>
    <?php endif; ?>
    <section id="catalog">
    <div class="categories">
    <div class="cats">
    <?php foreach([''=>'All gifts']+BF_CATS as $key=>$label): ?>
    <a data-category href="<?=bow_link('gifts',$key?['kind'=>$key]+$filters:$filters)?>#catalog" <?=$kind===$key?'aria-current="true"':''?>>
        <?=bow_icon($key?:'all',28)?><span><?=esc_html($label)?></span></a>
    <?php endforeach; ?>
    </div>
    <button class="outline filters" data-open="filter"><?=bow_icon('filter',19)?> Filters<?=count($filters)>0?' ('.count($filters).')':''?></button></div>
    <?php $gifts=$home?bf_gifts():bow_matches(bf_gifts()); ?>
    <div class="row sectiontitle">
    <h2><?=$home?'Popular gifts':esc_html(BF_CATS[$kind]??'All gifts')?></h2>
    <?php if($home): ?><a class="view" href="<?=bow_link('gifts')?>">View all <?=bow_icon('arrow',18)?></a>
    <?php else: ?><div class="row"><span><?=count($gifts)?> results</span><?php if($filters || $kind): ?><a class="under" href="<?=bow_link('gifts')?>">Reset</a><?php endif; ?></div><?php endif; ?></div>
    <?php if(!$gifts): ?><div class="empty"><h3>No gifts found</h3>Try increasing your budget or removing a filter.</div><?php endif;
    bow_grid($home?array_slice($gifts,0,8):$gifts);
    if($home && count($gifts)>8): ?><div class="center"><a class="outline" href="<?=bow_link('gifts')?>">Explore all gifts <?=bow_icon('arrow',18)?></a></div><?php endif;?>
    <dialog id="filter"><div class="row"><h2>Filters</h2><button data-close aria-label="Close"><?=bow_icon('close')?></button></div>
    <form class="stack" method="get" action="<?=bow_link('gifts')?>">
        <input type="hidden" name="q" value="<?=esc_attr(bf_read('q'))?>">
        <label>Category<select name="kind"><option value="">All gifts</option><?php foreach(BF_CATS as $k=>$label): ?><option value="<?=$k?>" <?php selected($k,$kind); ?>><?=esc_html($label)?></option><?php endforeach; ?></select></label>
        <div class="pair"><label>Max price per gift ($)<input type="number" min="1" name="budget" value="<?=esc_attr(bf_read('budget'))?>" placeholder="Any price"></label>
        <label>Quantity<input type="number" min="1" name="qty" value="<?=esc_attr(bf_read('qty'))?>" placeholder="Any quantity"></label></div>
        <label>Maximum lead time (days)<input type="number" min="1" name="lead" value="<?=esc_attr(bf_read('lead'))?>" placeholder="Any lead time"></label>
        <?php foreach(['rating'=>['Supplier rating',[''=>'Any rating','4'=>'4 stars & up','4.5'=>'4.5 stars & up','5'=>'5 stars']],'sort'=>['Sort by',[''=>'Featured','low'=>'Price, low to high','high'=>'Price, high to low','fast'=>'Fastest production']]] as $key=>[$title,$options]): ?>
        <label><?=$title?><select name="<?=$key?>"><?php foreach($options as $k=>$label): ?><option value="<?=$k?>" <?php selected(bf_read($key),$k); ?>><?=esc_html($label)?></option><?php endforeach; ?></select></label>
        <?php endforeach; ?>
        <div class="row"><a class="under" href="<?=bow_link('gifts')?>">Clear all</a><button class="btn">Show gifts</button></div>
    </form></dialog>
    </section>
    <?php if($home): ?><section class="band row"><div><h2>Meet the suppliers</h2><p>Get to know the people behind the gifts.</p></div><a class="btn" href="<?=bow_link('suppliers')?>">Browse suppliers <?=bow_icon('arrow',18)?></a></section><?php endif;
}
