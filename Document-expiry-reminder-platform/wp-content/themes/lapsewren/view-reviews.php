<?php defined('ABSPATH') || exit;
$pick=lw_query('industry');
if(!isset(LWT_INDUSTRIES[$pick]))$pick='';
?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow" data-reveal>Reviews</p>
        <h1 class="h-page"><?=lwt_words('What teams say once *nothing lapses*')?></h1>
        <p class="lead" data-reveal>Home care agencies, contractors, fleets, restaurants, property managers and offices on tracking expiry dates with Lapsewren.</p>
        <p class="note-label" data-reveal><?=lwt_icon('info',15)?>These are sample reviews written for this template. Replace them with your customers' words before launch.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="filter-chips" role="group" aria-label="Filter by industry" data-filter>
            <button type="button" aria-pressed="<?=$pick===''?'true':'false'?>" data-f="">All</button>
            <?php foreach(LWT_INDUSTRIES as $k=>[$label,$ic]):?><button type="button" aria-pressed="<?=$pick===$k?'true':'false'?>" data-f="<?=$k?>"><?=lwt_icon($ic,16)?><?=esc_html($label)?></button><?php endforeach?>
        </div>
        <div class="rev-grid" data-filter-items>
            <?php foreach(LWT_REVIEWS as $i=>[$n,$role,$ind,$city,$q,$h]):?>
            <figure class="rev" data-ind="<?=$ind?>" <?=$pick && $pick!==$ind?'hidden':''?> data-reveal style="--i:<?=$i%3?>">
                <span class="stars" aria-label="5 out of 5"><?php for($s=0;$s<5;$s++)echo lwt_icon('star',15)?></span>
                <blockquote><b><?=esc_html($h)?></b> <?=esc_html($q)?></blockquote>
                <figcaption><?=lwt_avatar($n,36)?><span><b><?=esc_html($n)?></b><small><?=esc_html($role)?><br><?=esc_html($city)?></small></span><span class="tag"><?=esc_html(LWT_INDUSTRIES[$ind][0])?></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="wrap cta-inner" data-reveal>
        <div class="cta-wren" aria-hidden="true"><?=lwt_mark(110,'hop')?></div>
        <div><h2 class="h-sec">See it with your own documents</h2><p>We'll import your list and set up the first rules in a 25-minute call.</p></div>
        <p class="actions"><a class="btn coral big" href="<?=esc_url(lw_url('book-a-demo'))?>">Book a demo</a><a class="btn on-dark big" href="<?=esc_url(lw_url('signup'))?>">Start free</a></p>
    </div>
</section>
