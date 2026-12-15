<?php
$rows=tl_reviews();
[$score,$count,$dist]=tl_review_summary();
$specs=tt_specialties();
?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b1"></i><i class="blob b2"></i></div>
    <div class="wrap narrow center">
        <p class="eyebrow reveal">Reviews</p>
        <h1 class="split">What clinics say <em>about Tendlark.</em></h1>
        <p class="lede reveal" style="--i:2">Reviews come from owners and admins inside their clinic's workspace. Our team checks each one before it appears, and we publish low ratings too.</p>
    </div>
</section>
<section class="section pt0">
    <div class="wrap reviews-grid">
        <aside class="rating-card reveal">
            <?php if($count):?>
            <p class="rating-big"><b data-count="<?=esc_attr($score)?>" data-decimals="1"><?=esc_html($score)?></b><span>out of 5</span></p>
            <?=tt_stars($score)?>
            <p class="muted"><?=(int)$count?> review<?=$count===1?'':'s'?></p>
            <div class="dist"><?php foreach($dist as $star=>$n):?><p><span><?=$star?> star</span><i style="--w:<?=$count?round($n/$count*100):0?>%"></i><small><?=(int)$n?></small></p><?php endforeach?></div>
            <?php else:?><p>No reviews yet.</p><?php endif?>
            <?php if(tl_has_samples()):?><p class="tag-note"><span class="tag">Sample</span> Reviews marked as samples are fictional and aren't counted in search results.</p><?php endif?>
        </aside>
        <div class="review-list">
            <?php foreach($rows as $i=>$r):?>
            <figure class="review spot reveal" style="--i:<?=$i%4?>">
                <?=tt_stars(tl_meta($r,'stars'))?>
                <blockquote><?=esc_html($r->post_content)?></blockquote>
                <figcaption><?=tt_face(tt_initials($r->post_title),TL_COLORS[$i%count(TL_COLORS)],38)?><span><b><?=esc_html($r->post_title)?></b><small><?=esc_html(tl_meta($r,'role'))?>, <?=esc_html(tl_meta($r,'clinic'))?></small></span>
                <?php if($sp=$specs[tl_meta($r,'specialty')]??null):?><a class="chip" href="<?=esc_url(tl_url('clinics/'.tl_meta($r,'specialty')))?>"><?=esc_html($sp['label'])?></a><?php endif?>
                <?php if(tl_is_sample($r)):?><span class="tag">Sample review</span><?php endif?></figcaption>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
