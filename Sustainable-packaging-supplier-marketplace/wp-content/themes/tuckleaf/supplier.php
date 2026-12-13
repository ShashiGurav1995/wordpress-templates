<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$uid=(int)$u->ID;
$items=tkl_supplier_items($uid,'publish');
$products=array_values(array_filter($items,fn($p)=>!tkl_is_service($p)));
$services=array_values(array_filter($items,'tkl_is_service'));
$certs=tkl_certs($uid);
?>
<div class="wrap section supplier-page">
    <header class="supplier-hero">
        <?=tlt_avatar($uid,96)?>
        <div>
            <p class="eyebrow"><?=esc_html(tkl_umeta($uid,'type'))?></p>
            <h1><?=esc_html(tkl_company($uid))?></h1>
            <p class="muted"><?=esc_html($u->display_name)?> · <?=esc_html(tkl_place($uid))?> · selling since <?=esc_html(tkl_umeta($uid,'since'))?></p>
            <p class="item-sub"><?php tlt_stars($uid,true)?><span class="pill"><?=tlt_icon('handshake',14)?><?=esc_html(tkl_num(tkl_jobs($uid)))?> jobs done</span><?php if($certs && tkl_verified($uid)):?><span class="checked"><?=tlt_icon('badge-check',15)?>Claims checked</span><?php endif?></p>
        </div>
    </header>
    <div class="supplier-layout">
        <div class="prose"><?=wpautop(esc_html(tkl_umeta($uid,'story')))?></div>
        <ul class="supplier-facts boxed">
            <?php foreach($certs as $c):?>
            <li><?=tlt_icon(tkl_verified($uid)?'shield-check':'hourglass',17)?><span><b><?=esc_html($c)?></b><small><?=tkl_verified($uid)?'Certificate checked by Tuckleaf':'Certificate check pending'?></small></span></li>
            <?php endforeach?>
            <li><?=tlt_icon('map-pin',17)?><span><b>Ships from <?=esc_html(tkl_place($uid))?></b><small><?=esc_html(tkl_region($uid))?> region</small></span></li>
            <li><?=tlt_icon('message-circle',17)?><span><b>Replies <?=esc_html(tkl_umeta($uid,'reply')?:'within a day')?></b><small>Ask a question from any listing</small></span></li>
        </ul>
    </div>
    <?php if($products):?>
    <section class="section-sm"><h2>Packaging</h2><div class="grid"><?php foreach($products as $i=>$p)tlt_card($p,$i)?></div></section>
    <?php endif?>
    <?php if($services):?>
    <section class="section-sm"><h2>Book a session</h2><div class="grid"><?php foreach($services as $i=>$p)tlt_card($p,$i)?></div></section>
    <?php endif?>
    <section class="section-sm">
        <h2>Reviews</h2>
        <?php
        $rows=[];
        foreach($items as $p)$rows=array_merge($rows,tkl_reviews($p->ID));
        usort($rows,fn($a,$b)=>strcmp($b->post_date,$a->post_date));
        if(!$rows)echo '<p class="muted">No published reviews yet.</p>';
        else{
            echo '<div class="reviews">';
            foreach(array_slice($rows,0,6) as $i=>$r):?>
            <figure class="review" style="--i:<?=$i?>">
                <div class="stars" role="img" aria-label="<?=(int)tkl_meta($r,'stars')?> out of 5 stars"><?=str_repeat(tlt_icon('star',14),(int)tkl_meta($r,'stars'))?></div>
                <blockquote><?=esc_html($r->post_content)?></blockquote>
                <figcaption><b><?=esc_html($r->post_title)?></b> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><span><?=tkl_sample($r)?'Sample review':'Completed order'?></span></figcaption>
            </figure>
            <?php endforeach;
            echo '</div>';
        }?>
    </section>
</div>
