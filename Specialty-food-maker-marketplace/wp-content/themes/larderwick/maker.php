<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$uid=(int)$u->ID;
$items=lwk_maker_items($uid,'publish');
$food=array_values(array_filter($items,fn($p)=>!lwk_is_tasting($p)));
$tastings=array_values(array_filter($items,'lwk_is_tasting'));
$days=lwk_umeta($uid,'days');
?>
<div class="wrap section maker-page">
    <header class="maker-hero">
        <?=lwt_avatar($uid,96)?>
        <div>
            <h1><?=esc_html(lwk_kitchen($uid))?></h1>
            <p class="muted"><?=esc_html($u->display_name)?>, <?=esc_html(lwk_umeta($uid,'town'))?>, NY. Selling since <?=esc_html(lwk_umeta($uid,'since'))?></p>
            <p class="item-sub"><?php lwt_stars($uid,true)?><?php if(lwk_umeta($uid,'verified')):?><span class="checked"><?=lwt_icon('badge-check',15)?>Licence checked</span><?php endif?></p>
        </div>
    </header>
    <div class="maker-layout">
        <div class="prose"><?=wpautop(esc_html(lwk_umeta($uid,'story')))?></div>
        <ul class="maker-facts boxed">
            <li><?=lwt_icon('shield-check',17)?><span><b><?=esc_html(lwk_umeta($uid,'licence'))?></b><small><?=esc_html(LWK_LICENCES[lwk_umeta($uid,'licence')]??'')?></small></span></li>
            <li><?=lwt_icon('calendar',17)?><span><b>Pickup days</b><small><?=esc_html(implode(', ',is_array($days)&&$days?$days:LWK_DAYS))?></small></span></li>
            <li><?=lwt_icon('message-circle',17)?><span><b>Replies <?=esc_html(lwk_umeta($uid,'reply')?:'within a day')?></b><small>Ask a question from any listing</small></span></li>
        </ul>
    </div>
    <?php if($food):?>
    <section class="section-sm"><h2>Food from this kitchen</h2><div class="grid"><?php foreach($food as $i=>$p)lwt_card($p,$i)?></div></section>
    <?php endif?>
    <?php if($tastings):?>
    <section class="section-sm"><h2>Tastings and classes</h2><div class="grid"><?php foreach($tastings as $i=>$p)lwt_card($p,$i)?></div></section>
    <?php endif?>
    <section class="section-sm">
        <h2>Reviews</h2>
        <?php
        $rows=[];
        foreach($items as $p)$rows=array_merge($rows,lwk_reviews($p->ID));
        if(!$rows)echo '<p class="muted">No published reviews yet.</p>';
        else{
            echo '<div class="reviews">';
            foreach(array_slice($rows,0,6) as $r):?>
            <figure class="review">
                <div class="stars" role="img" aria-label="<?=(int)lwk_meta($r,'stars')?> out of 5 stars"><?=str_repeat(lwt_icon('star',14),(int)lwk_meta($r,'stars'))?></div>
                <blockquote><?=esc_html($r->post_content)?></blockquote>
                <figcaption><b><?=esc_html($r->post_title)?></b> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><span><?=lwk_sample($r)?'Sample review':'Verified order'?></span></figcaption>
            </figure>
            <?php endforeach;
            echo '</div>';
        }?>
    </section>
</div>
