<?php defined('ABSPATH') || exit;
$pick=rf_query('industry');
if(!isset(RFT_INDUSTRIES[$pick]))$pick='';
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">Customer reviews</h1>
        <p class="lead">Salons, clinics, shops, restaurants, tour operators and trades on answering WhatsApp as a team.</p>
        <p class="small-print">These are sample reviews written for this template. Replace them with your own before launch.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="filter" data-filter role="group" aria-label="Filter by industry">
            <button type="button" data-f="" aria-pressed="<?=$pick?'false':'true'?>">All</button>
            <?php foreach(RFT_INDUSTRIES as $k=>[$label,$ic]):?><button type="button" data-f="<?=$k?>" aria-pressed="<?=$pick===$k?'true':'false'?>"><?=rft_icon($ic,16)?><?=esc_html($label)?></button><?php endforeach?>
        </div>
        <div class="review-grid" data-filter-items>
            <?php foreach(RFT_REVIEWS as [$n,$role,$ind,$place,$text,$head]):?>
            <figure class="review" data-ind="<?=esc_attr($ind)?>" <?=$pick && $pick!==$ind?'hidden':''?>>
                <p class="review-head"><?=esc_html($head)?></p>
                <blockquote><p><?=esc_html($text)?></p></blockquote>
                <figcaption><?=rft_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($place)?></small></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
