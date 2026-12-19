<?php defined('ABSPATH') || exit;
$counts=array_count_values(array_column(CWT_REVIEWS,2));
?>
<section class="wrap page-pad">
    <header class="sec-head center page-head">
        <p class="eyebrow" data-reveal>Reviews</p>
        <h1 class="h-page"><?=cwt_words('What small teams say about *listening* with Chimewell')?></h1>
        <p class="sample-note center" data-reveal><?=cwt_icon('info',15)?>These are sample reviews written for this template. The people and businesses are fictional.</p>
    </header>
    <div class="filters" role="group" aria-label="Filter reviews by industry" data-review-filter data-reveal>
        <button type="button" aria-pressed="true" data-f="all">All <em><?=count(CWT_REVIEWS)?></em></button>
        <?php foreach(CW_INDUSTRIES as $k=>[$label,$ico]): if(empty($counts[$k]))continue;?>
            <button type="button" aria-pressed="false" data-f="<?=esc_attr($k)?>"><?=cwt_icon($ico,15)?><?=esc_html($label)?> <em><?=(int)$counts[$k]?></em></button>
        <?php endforeach?>
    </div>
    <div class="quotes masonry" data-review-list>
        <?php foreach(CWT_REVIEWS as $i=>[$n,$biz,$ind,$city,$q,$t]):?>
        <figure class="quote" data-ind="<?=esc_attr($ind)?>" data-reveal style="--d:<?=($i%3)*80?>ms">
            <p class="stars" aria-label="5 out of 5"><?=str_repeat(cwt_icon('star',16),5)?></p>
            <h2><?=esc_html($t)?></h2>
            <blockquote>"<?=esc_html($q)?>"</blockquote>
            <figcaption><?=cwt_avatar($n,0,38)?><span><b><?=esc_html($n)?></b><?=esc_html($biz)?> · <?=esc_html($city)?></span></figcaption>
        </figure>
        <?php endforeach?>
    </div>
</section>
<section class="wrap cta-band" data-reveal>
    <div class="cta-mark" aria-hidden="true"><?=cwt_mark(88)?></div>
    <div><h2>Start hearing your own customers.</h2><p>Free for 150 responses a month, no card needed.</p></div>
    <p class="actions"><a class="btn citrus big" href="<?=esc_url(cw_url('signup'))?>">Start free</a></p>
</section>
