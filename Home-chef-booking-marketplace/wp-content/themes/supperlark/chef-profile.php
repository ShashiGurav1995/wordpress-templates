<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$menus=slk_chef_menus($u->ID,'publish');
$since=get_user_meta($u->ID,'slk_since',true)?:wp_date('Y',strtotime($u->user_registered));
$response=get_user_meta($u->ID,'slk_response',true);
$reviews=array_merge(...array_map(fn($m)=>slk_reviews($m->ID),$menus));
$areas=array_values(array_unique(array_merge(...array_map(fn($m)=>(array)slk_meta($m,'areas'),$menus))));
$cuisines=array_values(array_unique(array_map(fn($m)=>slk_meta($m,'cuisine'),$menus)));
$from=min(array_map(fn($m)=>(float)slk_meta($m,'price'),$menus));
?>
<div class="wrap section chef-page">
    <section class="chef-hero">
        <?=slt_avatar($u->ID,112)?>
        <div>
            <p class="eyebrow"><?=esc_html(implode(' · ',$cuisines))?></p>
            <h1><?=esc_html($u->display_name)?></h1>
            <p class="lede"><?=esc_html(get_user_meta($u->ID,'slk_specialty',true))?></p>
            <div class="listing-meta"><?php slt_stars($u->ID,true)?><span><?=slt_icon('calendar-days',16)?>Cooking since <?=esc_html($since)?></span><?php if($response):?><span><?=slt_icon('message-circle',16)?>Replies <?=esc_html($response)?></span><?php endif?><?php if(slt_verified($u->ID)):?><span class="ok"><?=slt_icon('badge-check',16)?>Certificate checked</span><?php endif?></div>
        </div>
        <dl class="chef-stats" data-reveal>
            <div><dt>Menus</dt><dd data-count="<?=count($menus)?>"><?=count($menus)?></dd></div>
            <div><dt>From, per guest</dt><dd data-count="<?=esc_attr((int)$from)?>" data-prefix="$"><?=esc_html(slk_money($from))?></dd></div>
            <div><dt>Neighborhoods</dt><dd data-count="<?=count($areas)?>"><?=count($areas)?></dd></div>
        </dl>
    </section>
    <?php if($bio=get_user_meta($u->ID,'slk_bio',true)):?><p class="prose big-quote"><?=esc_html($bio)?></p><?php endif?>
    <h2><?=count($menus)===1?'Menu':'Menus'?> by <?=esc_html($u->display_name)?></h2>
    <div class="cards"><?php foreach($menus as $i=>$m)slt_card($m,$i); ?></div>
    <h2 class="spaced">Cooks in</h2>
    <ul class="area-chips"><?php foreach($areas as $a):?><li><?=slt_icon('map-pin',15)?><?=esc_html($a)?></li><?php endforeach?></ul>
    <h2 class="spaced">Reviews from guests</h2>
    <?php if(!$reviews):?><p class="muted">No published reviews yet.</p><?php else:?>
    <div class="reviews" data-reveal><?php foreach(array_slice($reviews,0,9) as $r)slt_review($r,true);?></div>
    <?php endif?>
</div>
