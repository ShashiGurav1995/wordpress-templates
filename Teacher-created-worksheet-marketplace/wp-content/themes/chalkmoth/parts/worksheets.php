<?php defined('ABSPATH') || exit;
/* The catalogue. Subject and grade pages use it with their term preselected. Filters are plain GET fields, so they work without JavaScript. */
$term=is_tax()?get_queried_object():null;
$subject=$term&&$term->taxonomy==='cm_subject'?$term->slug:sanitize_title(cm_get('subject'));
$grade=$term&&$term->taxonomy==='cm_grade'?$term->slug:sanitize_title(cm_get('grade'));
$find=mb_substr(cm_get('find'),0,80);
$price=in_array(cm_get('price'),['free','paid'],true)?cm_get('price'):'';
$sort=in_array(cm_get('sort'),['rated','price','new'],true)?cm_get('sort'):'new';
$tax=[];
if($subject)$tax[]=['taxonomy'=>'cm_subject','field'=>'slug','terms'=>$subject];
if($grade)$tax[]=['taxonomy'=>'cm_grade','field'=>'slug','terms'=>$grade];
$args=['tax_query'=>$tax];
if($find)$args['s']=$find;
$units=cm_units($args);
if($find&&!$units)$units=array_filter(cm_units(['tax_query'=>$tax]),fn($u)=>stripos($u->post_title.' '.cm_meta($u->ID,'intro').' '.cm_name($u->post_author),$find)!==false);
if($price)$units=array_filter($units,fn($u)=>$price==='free'?!cm_price($u->ID):cm_price($u->ID)>0);
if($sort==='rated')usort($units,fn($a,$b)=>cm_rating($b->ID)<=>cm_rating($a->ID));
if($sort==='price')usort($units,fn($a,$b)=>cm_price($a->ID)<=>cm_price($b->ID));
$subjects=get_terms(['taxonomy'=>'cm_subject','hide_empty'=>false]);
$grades=get_terms(['taxonomy'=>'cm_grade','hide_empty'=>false]);
$action=$term?get_term_link($term):cm_url('worksheets');
$heading=$term?$term->name.' worksheets':'Teacher-made worksheets';
$intro=$term&&$term->description?$term->description:'Units of three or more worksheets, each written by a classroom teacher. Try any sample sheet for free.';
?>
<section class="page-head wrap">
    <?php if($term):?><nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(cm_url('worksheets'))?>">Worksheets</a><span aria-hidden="true">/</span><span aria-current="page"><?=esc_html($term->name)?></span></nav><?php endif;?>
    <h1><?=esc_html($heading)?></h1>
    <p class="lead"><?=esc_html($intro)?></p>
</section>
<div class="wrap catalog">
    <form class="filters" action="<?=esc_url($action)?>" data-autosubmit>
        <div class="filter-search"><label for="f-find">Search</label><span class="field-icon"><?=cmt_icon('search',18)?><input id="f-find" name="find" value="<?=esc_attr($find)?>" placeholder="Topic or teacher"></span></div>
        <?php if(!$term||$term->taxonomy!=='cm_subject'):?>
        <fieldset><legend>Subject</legend>
            <label class="pill"><input type="radio" name="subject" value="" <?php checked($subject,'')?>><span>All</span></label>
            <?php foreach($subjects as $t):?><label class="pill" style="--h:<?=CMT_HUES[$t->slug]??212?>"><input type="radio" name="subject" value="<?=esc_attr($t->slug)?>" <?php checked($subject,$t->slug)?>><span><?=esc_html($t->name)?></span></label><?php endforeach;?>
        </fieldset>
        <?php endif;?>
        <?php if(!$term||$term->taxonomy!=='cm_grade'):?>
        <fieldset><legend>Grade</legend>
            <label class="pill"><input type="radio" name="grade" value="" <?php checked($grade,'')?>><span>Any</span></label>
            <?php foreach($grades as $t):?><label class="pill"><input type="radio" name="grade" value="<?=esc_attr($t->slug)?>" <?php checked($grade,$t->slug)?>><span><?=esc_html($t->name)?></span></label><?php endforeach;?>
        </fieldset>
        <?php endif;?>
        <fieldset><legend>Price</legend>
            <?php foreach([''=>'Any price','free'=>'Free','paid'=>'Paid'] as $v=>$l):?><label class="pill"><input type="radio" name="price" value="<?=$v?>" <?php checked($price,$v)?>><span><?=$l?></span></label><?php endforeach;?>
        </fieldset>
        <div class="filter-sort"><label for="f-sort">Sort by</label><select id="f-sort" name="sort"><option value="new" <?php selected($sort,'new')?>>Newest</option><option value="rated" <?php selected($sort,'rated')?>>Highest rated</option><option value="price" <?php selected($sort,'price')?>>Lowest price</option></select></div>
        <button class="btn btn-ink js-hide">Show worksheets</button>
    </form>
    <section aria-live="polite" aria-labelledby="results-h">
        <h2 id="results-h" class="results-count"><?=count($units)?> <?=count($units)===1?'unit':'units'?><?=$find?' for “'.esc_html($find).'”':''?></h2>
        <?php if($units):?>
            <div class="unit-grid"><?php foreach($units as $u)cmt_card($u);?></div>
        <?php else:?>
            <div class="empty"><?=cmt_motif('reading')?><p>No units match these filters yet. Clear a filter, or ask a teacher to write one.</p><a class="btn btn-ink" href="<?=esc_url(cm_url('worksheets'))?>">Clear filters</a></div>
        <?php endif;?>
    </section>
</div>
