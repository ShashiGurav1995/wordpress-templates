<?php defined('ABSPATH') || exit;
$used=array_unique(array_column(DST_REVIEWS,2));
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Reviews</p>
        <h1 class="h-page" data-words><?=dst_words('What small teams say about Daysprig')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Cafés, clinics, salons, workshops, shops and nonprofits on how they track time off and attendance now. Filter by the kind of business that looks most like yours.</p>
        <p class="sample-flag" data-reveal style="--d:.4s"><?=dst_icon('info',16)?>Sample reviews written for this template. The people and businesses are fictional.</p>
    </div>
</section>
<section class="wrap reviews-sec" data-filter-scope>
    <div class="filters" role="group" aria-label="Filter reviews by business type" data-reveal>
        <button type="button" aria-pressed="true" data-filter="">All</button>
        <?php foreach(DS_INDUSTRIES as $k=>[$label,$icon]): if(!in_array($k,$used,true))continue;?>
            <button type="button" aria-pressed="false" data-filter="<?=esc_attr($k)?>"><?=dst_icon($icon,16)?><?=esc_html($label)?></button>
        <?php endforeach?>
    </div>
    <div class="review-grid" data-flip>
        <?php foreach(DST_REVIEWS as $i=>[$n,$biz,$k,$city,$text,$head]):?>
        <blockquote class="q-card" data-ind="<?=esc_attr($k)?>" data-reveal style="--d:<?=($i%3)*0.07?>s">
            <p class="stars" aria-label="5 out of 5"><?=str_repeat(dst_icon('star',15),5)?></p>
            <h2><?=esc_html($head)?></h2>
            <p><?=esc_html($text)?></p>
            <footer><?=dst_avatar($n,3,40)?><span><b><?=esc_html($n)?></b><?=esc_html($biz)?> · <?=esc_html($city)?><em><?=dst_icon(DS_INDUSTRIES[$k][1],14)?><?=esc_html(DS_INDUSTRIES[$k][0])?></em></span></footer>
        </blockquote>
        <?php endforeach?>
    </div>
</section>
<section class="cta-band slim">
    <div class="wrap cta-inner" data-reveal>
        <h2 class="h-sec">Try it with your own team</h2>
        <p>Free for up to five people, and every paid plan starts with a 14-day trial.</p>
        <div class="hero-cta center"><a class="btn sun lg" href="<?=esc_url(ds_url('signup'))?>">Start free</a><a class="btn on-dark lg" href="<?=esc_url(ds_url('compare'))?>">Compare tools</a></div>
    </div>
</section>
