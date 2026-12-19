<?php defined('ABSPATH') || exit;
$used=array_unique(array_column(VFT_REVIEWS,2));
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Reviews</p>
        <h1 class="h-page" data-words><?=vft_words('What people who *chase paperwork* say')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Restaurants, builders, clinics, manufacturers, studios, carriers, shops and nonprofits on how they set up vendors now. Filter by the kind of business most like yours.</p>
        <p class="sample-flag" data-reveal style="--d:.4s"><?=vft_icon('info',16)?>Sample reviews written for this template. The people and businesses are fictional.</p>
    </div>
</section>
<section class="wrap reviews-sec" data-filter-scope>
    <div class="filters" role="group" aria-label="Filter reviews by industry" data-reveal>
        <button type="button" aria-pressed="true" data-filter="">All</button>
        <?php foreach(VF_INDUSTRIES as $k=>[$label,$icon]): if(!in_array($k,$used,true))continue;?>
            <button type="button" aria-pressed="false" data-filter="<?=esc_attr($k)?>"><?=vft_icon($icon,16)?><?=esc_html($label)?></button>
        <?php endforeach?>
    </div>
    <div class="review-grid" data-flip>
        <?php foreach(VFT_REVIEWS as $i=>[$n,$biz,$k,$city,$text,$head]):?>
        <article class="r-card fold" data-ind="<?=esc_attr($k)?>" data-reveal style="--d:<?=($i%3)*0.07?>s">
            <p class="q-stars" aria-label="5 out of 5"><?=str_repeat(vft_icon('star',15),5)?></p>
            <h2><?=esc_html($head)?></h2>
            <blockquote><p><?=esc_html($text)?></p></blockquote>
            <footer><?=vft_avatar($n,3,40)?><span><b><?=esc_html($n)?></b><?=esc_html($biz)?> · <?=esc_html($city)?><em><?=vft_icon(VF_INDUSTRIES[$k][1],14)?><?=esc_html(VF_INDUSTRIES[$k][0])?></em></span></footer>
        </article>
        <?php endforeach?>
    </div>
</section>
<section class="cta-band slim">
    <div class="wrap cta-inner" data-reveal>
        <h2 class="h-sec">Try it with your own vendors</h2>
        <p>Free for up to 15 vendors, and every workspace starts with a 14-day Growth trial.</p>
        <p class="actions"><a class="btn wax lg" href="<?=esc_url(vf_url('signup'))?>">Start free</a> <a class="btn on-dark lg" href="<?=esc_url(vf_url('compare'))?>">Compare tools</a></p>
    </div>
</section>
