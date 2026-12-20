<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$services=bcl_tech_services($u->ID,'publish');
$since=get_user_meta($u->ID,'bcl_since',true)?:wp_date('Y',strtotime($u->user_registered));
$response=get_user_meta($u->ID,'bcl_response',true);
$reviews=array_merge(...array_map(fn($s)=>bcl_reviews($s->ID),$services));
$areas=array_values(array_unique(array_merge(...array_map(fn($s)=>(array)bcl_meta($s,'areas'),$services))));
$cats=array_values(array_unique(array_map(fn($s)=>bcl_meta($s,'category'),$services)));
$warranty=max(array_map(fn($s)=>(int)bcl_meta($s,'warranty'),$services));
$modes=array_values(array_unique(array_merge(...array_map(fn($s)=>(array)bcl_meta($s,'modes'),$services))));
$bench=get_user_meta($u->ID,'bcl_bench',true);
?>
<div class="wrap section tech-page">
    <section class="tech-hero">
        <?=bct_avatar($u->ID,112)?>
        <div>
            <p class="eyebrow"><?=esc_html(implode(' · ',$cats))?></p>
            <h1><?=esc_html($u->display_name)?></h1>
            <p class="lede"><?=esc_html(get_user_meta($u->ID,'bcl_specialty',true))?></p>
            <div class="listing-meta"><?php bct_stars($u->ID,true)?><?=bct_badges($u->ID,15)?><span><?=bct_icon('calendar-days',16)?>Fixing since <?=esc_html($since)?></span><?php if($bench):?><span><?=bct_icon('map-pin',16)?>Bench in <?=esc_html($bench)?></span><?php endif?><?php if($response):?><span><?=bct_icon('message-circle',16)?>Replies <?=esc_html($response)?></span><?php endif?></div>
            <?php if(bct_verified($u->ID)):?><p class="cert-line"><?=bct_icon('badge-check',17)?><?=esc_html(get_user_meta($u->ID,'bcl_cert',true))?>, checked by a Benchcall moderator</p><?php endif?>
        </div>
        <dl class="tech-stats" data-reveal>
            <div><dt>Repairs completed</dt><dd data-count="<?=bcl_tech_jobs($u->ID)?>"><?=bcl_tech_jobs($u->ID)?></dd></div>
            <div><dt>Warranty up to</dt><dd><span data-count="<?=$warranty?>"><?=$warranty?></span> d</dd></div>
            <div><dt>Neighborhoods</dt><dd data-count="<?=count($areas)?>"><?=count($areas)?></dd></div>
        </dl>
    </section>
    <?php if($bio=get_user_meta($u->ID,'bcl_bio',true)):?><p class="prose big-quote"><?=esc_html($bio)?></p><?php endif?>
    <ul class="mode-row" aria-label="Ways this technician works"><?php foreach($modes as $m):?><li><?=bct_icon(BCL_MODES[$m]??'wrench',18)?><?=esc_html($m)?></li><?php endforeach?></ul>
    <h2><?=count($services)===1?'Listing':'Listings'?> by <?=esc_html($u->display_name)?></h2>
    <div class="cards"><?php foreach($services as $i=>$s)bct_card($s,$i); ?></div>
    <h2 class="spaced">Covers</h2>
    <ul class="area-chips"><?php foreach($areas as $a):?><li><?=bct_icon('map-pin',15)?><?=esc_html($a)?></li><?php endforeach?></ul>
    <h2 class="spaced">Reviews from customers</h2>
    <?php if(!$reviews):?><p class="muted">No published reviews yet.</p><?php else:?>
    <div class="reviews" data-reveal><?php foreach(array_slice($reviews,0,9) as $r)bct_review($r,true);?></div>
    <?php endif?>
</div>
