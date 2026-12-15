<?php defined('ABSPATH') || exit;
$trades=array_unique(array_column(BWT_REVIEWS,2));
?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-page">Reviews from the trades</h1>
        <p class="lead">Painters, roofers, deck builders, concrete crews and electricians on what changed when quotes started writing themselves.</p>
    </div>
</section>
<section class="wrap reviews-page" data-filter-scope>
    <div class="chips" role="group" aria-label="Filter by trade">
        <button type="button" aria-pressed="true" data-filter="">All trades</button>
        <?php foreach($trades as $t):?><button type="button" aria-pressed="false" data-filter="<?=esc_attr($t)?>"><?=bwt_icon(BW_TRADES[$t][1],16)?><?=esc_html(BW_TRADES[$t][0])?></button><?php endforeach?>
    </div>
    <div class="review-grid all">
        <?php foreach(BWT_REVIEWS as $i=>[$name,$biz,$trade,$city,$text,$headline]):?>
        <figure class="review" data-trade="<?=esc_attr($trade)?>">
            <p class="review-head"><?=esc_html($headline)?></p>
            <div class="stars" role="img" aria-label="5 out of 5 stars"><?=str_repeat(bwt_icon('star',15),5)?></div>
            <blockquote><?=esc_html($text)?></blockquote>
            <figcaption><?=bwt_avatar($name,$i,40)?><span><b><?=esc_html($name)?></b><?=esc_html($biz.', '.$city)?></span></figcaption>
        </figure>
        <?php endforeach?>
    </div>
    <p class="note">These are sample reviews written for this template. The people and companies are fictional. Replace them with reviews from your own customers.</p>
</section>
<section class="end-cta">
    <div class="wrap end-grid">
        <h2 class="h-sec">See it with one of your own jobs</h2>
        <p class="actions"><a class="btn yellow big" href="<?=esc_url(bw_url('signup'))?>">Start free</a><a class="btn line big" href="<?=esc_url(bw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
