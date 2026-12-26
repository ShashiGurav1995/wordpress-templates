<?php defined('ABSPATH') || exit;
$pick=dw_query('industry');
if(!isset(DWT_INDUSTRIES[$pick]))$pick='';
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow"><?=dwt_icon('message-square-quote',16)?>Reviews</p>
        <h1 class="h-page">What employers say about tracking training with Drillwren</h1>
        <p class="lead">From warehouses, building crews, kitchens, clinics, plants and cleaning companies.</p>
        <p class="sample-note"><?=dwt_icon('info',16)?>These reviews are samples written for this template. Replace them with your customers' words before launch.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="filter" data-filter role="group" aria-label="Filter by industry">
            <button type="button" data-f="" aria-pressed="<?=$pick?'false':'true'?>">All</button>
            <?php foreach(DWT_INDUSTRIES as $k=>[$name,$icon]):?><button type="button" data-f="<?=esc_attr($k)?>" aria-pressed="<?=$pick===$k?'true':'false'?>"><?=dwt_icon($icon,16)?><?=esc_html($name)?></button><?php endforeach?>
        </div>
        <div class="review-grid" data-filter-items>
            <?php foreach(DWT_REVIEWS as [$n,$role,$ind,$city,$text,$head]):?>
            <figure class="quote" data-ind="<?=esc_attr($ind)?>" <?=$pick && $pick!==$ind?'hidden':''?>>
                <p class="q-ind"><?=dwt_icon(DWT_INDUSTRIES[$ind][1],15)?><?=esc_html(DWT_INDUSTRIES[$ind][0])?></p>
                <blockquote><p class="q-head"><?=esc_html($head)?></p><p><?=esc_html($text)?></p></blockquote>
                <figcaption><?=dwt_avatar($n,38)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($city)?></small></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
<section class="cta-band">
    <?php dwt_tape()?>
    <div class="wrap cta-row">
        <div><h2 class="h-sec">See your own matrix in ten minutes</h2><p>Add courses from the library, paste your roster and Drillwren shows what's due.</p></div>
        <p class="actions"><a class="btn signal big" href="<?=esc_url(dw_url('signup'))?>">Start free</a></p>
    </div>
</section>
