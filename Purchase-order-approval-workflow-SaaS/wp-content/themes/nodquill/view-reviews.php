<?php defined('ABSPATH') || exit;
$pick=nq_query('industry');
if(!isset(NQT_INDUSTRIES[$pick]))$pick='';
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">What teams say about approving purchases with Nodquill</h1>
        <p class="lead">From breweries and contractors to clinics and nonprofits. These are sample reviews written for this template, so replace them with your own customers' words before launch.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="filter" role="group" aria-label="Filter by industry" data-filter>
            <button type="button" data-f="" aria-pressed="<?=$pick?'false':'true'?>">All</button>
            <?php foreach(NQT_INDUSTRIES as $k=>[$name]):?><button type="button" data-f="<?=esc_attr($k)?>" aria-pressed="<?=$pick===$k?'true':'false'?>"><?=esc_html($name)?></button><?php endforeach?>
        </div>
        <div class="reviews" data-filter-items>
            <?php foreach(NQT_REVIEWS as [$n,$role,$ind,$place,$q,$h]):?>
            <figure class="review" data-ind="<?=esc_attr($ind)?>"<?=$pick && $pick!==$ind?' hidden':''?>>
                <h2><?=esc_html($h)?></h2>
                <blockquote><p><?=esc_html($q)?></p></blockquote>
                <figcaption><?=nqt_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?>, <?=esc_html($place)?></small></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
<section class="cta">
    <div class="wrap cta-row">
        <h2 class="h-sec">Try it with your next order.</h2>
        <p class="actions"><a class="btn canary big" href="<?=esc_url(nq_url('signup'))?>">Start free</a> <a class="btn ghost-light big" href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
