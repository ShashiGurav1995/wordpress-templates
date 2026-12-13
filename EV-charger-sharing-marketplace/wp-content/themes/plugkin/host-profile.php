<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$chargers=pkn_host_chargers($u->ID,'publish');
$since=get_user_meta($u->ID,'pkn_since',true)?:wp_date('Y',strtotime($u->user_registered));
$response=get_user_meta($u->ID,'pkn_response',true);
$reviews=array_merge(...array_map(fn($c)=>pkn_reviews($c->ID),$chargers));
?>
<div class="wrap section host-page">
    <section class="host-hero">
        <?=pkt_avatar($u->ID,96)?>
        <div>
            <h1><?=esc_html($u->display_name)?></h1>
            <p class="listing-meta"><?php pkt_stars($u->ID,true)?><span><?=pkt_icon('badge-check',16)?>Listings reviewed by Wattperch</span><span>Hosting since <?=esc_html($since)?></span></p>
            <?php if($response):?><p class="muted">Usually replies <?=esc_html($response)?>.</p><?php endif?>
            <?php if($bio=get_user_meta($u->ID,'pkn_bio',true)):?><p class="prose"><?=esc_html($bio)?></p><?php endif?>
        </div>
    </section>
    <h2><?=count($chargers)===1?'Charger':'Chargers'?> shared by <?=esc_html($u->display_name)?></h2>
    <div class="cards"><?php foreach($chargers as $i=>$c)pkt_card($c,$i); ?></div>
    <h2 class="spaced">Reviews from drivers</h2>
    <?php if(!$reviews):?><p class="muted">No published reviews yet.</p><?php else:?>
    <div class="reviews"><?php foreach(array_slice($reviews,0,9) as $r):?>
        <figure class="review">
            <div class="stars" aria-label="<?=(int)pkn_meta($r,'stars')?> out of 5 stars"><?=str_repeat(pkt_icon('star',15),(int)pkn_meta($r,'stars'))?></div>
            <blockquote><?=esc_html($r->post_content)?></blockquote>
            <figcaption><b><?=esc_html($r->post_title)?></b> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><span><?=pkn_sample($r)?'Sample review':'Completed session'?></span></figcaption>
        </figure>
    <?php endforeach?></div>
    <?php endif?>
</div>
