<?php
defined('ABSPATH') || exit;
$reviews=svp_reviews();
$real=array_filter($reviews,fn($r)=>!svp_meta($r,'sample'));
$avg=$reviews?round(array_sum(array_map(fn($r)=>(int)svp_meta($r,'rating'),$reviews))/count($reviews),1):0;
$dist=array_count_values(array_map(fn($r)=>(int)svp_meta($r,'rating'),$reviews));
$can=is_user_logged_in() && svp_user_ws();
$flash=svp_take_flash();
?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Reviews</p>
    <h1 class="split"><?=svt_split('What retailers say about Shelfvio')?></h1>
    <p class="lede reveal" style="--d:3">Reviews come from owners, managers and clerks with a Shelfvio workspace. We publish good and bad ones after checking they come from a real store.</p>
</div>
</section>
<section class="section pt0">
<div class="wrap reviews-layout">
<aside class="review-summary reveal">
    <?php if($reviews):?>
    <b class="big-num" data-count="<?=$avg*10?>" data-decimals="1"><?=$avg?></b>
    <?=svt_stars((int)round($avg))?>
    <p class="muted"><?=count($reviews)?> review<?=count($reviews)>1?'s':''?></p>
    <?php for($s=5;$s>=1;$s--):$n=$dist[$s]??0;?><div class="dist"><span><?=$s?></span><i style="--w:<?=$reviews?round($n/count($reviews)*100):0?>%"></i><small><?=$n?></small></div><?php endfor?>
    <?php if(count($real)<count($reviews)):?><p class="muted small">Includes illustrative reviews from the demo data, which are fictional.</p><?php endif?>
    <?php else:?><p class="muted">No reviews yet.</p><?php endif?>
    <a class="btn block ghost" href="#write"><?=svt_icon('star',16)?>Write a review</a>
</aside>
<div class="review-list">
<?php if($flash):?><p class="notice good" role="status"><?=svt_icon('check-circle',18)?><?=esc_html($flash)?></p><?php endif?>
<?php foreach($reviews as $i=>$r):?>
<article class="review wide reveal" style="--d:<?=min($i,4)?>">
    <div class="review-top"><?=svt_stars((int)svp_meta($r,'rating'))?><time datetime="<?=esc_attr(get_the_date('c',$r))?>"><?=esc_html(get_the_date('M j, Y',$r))?></time></div>
    <h2><?=esc_html($r->post_title)?></h2>
    <p><?=esc_html($r->post_content)?></p>
    <footer><?=svt_avatar(svp_meta($r,'store'))?><span><b><?=esc_html(svp_meta($r,'store'))?></b><small><?=esc_html(svp_meta($r,'role').' · '.svp_meta($r,'store_type'))?><?=svp_meta($r,'sample')?' · Illustrative':''?></small></span></footer>
</article>
<?php endforeach?>
<section class="panel write reveal" id="write">
    <h2>Review Shelfvio</h2>
    <?php if(!empty($GLOBALS['svp_notice'])):?><p class="notice error" role="alert"><?=esc_html($GLOBALS['svp_notice'][1])?></p><?php endif?>
    <?php if($can):?>
    <form method="post" class="stack"><?php svt_nonce('review')?>
        <fieldset class="star-input"><legend>Your rating</legend>
        <?php for($s=5;$s>=1;$s--):?><input type="radio" id="st<?=$s?>" name="rating" value="<?=$s?>"<?=checked(svt_val('rating'),(string)$s,false)?>><label for="st<?=$s?>" title="<?=$s?> stars"><?=svt_icon('star',26)?><span class="sr"><?=$s?> stars</span></label><?php endfor?>
        </fieldset>
        <label>Title<input name="item_title" required minlength="3" maxlength="90" value="<?=svt_val('item_title')?>"></label>
        <label>Your review<textarea name="review_text" rows="5" required minlength="40"><?=esc_textarea(wp_unslash($_POST['review_text']??''))?></textarea><small>What changed in how you order? What is missing?</small></label>
        <label>Type of shop<input name="store_type" placeholder="e.g. Gift shop" value="<?=svt_val('store_type')?>"></label>
        <button class="btn">Send review</button>
    </form>
    <?php else:?>
    <p>Only people with a Shelfvio workspace can leave a review, so every review comes from a real shop.</p>
    <div class="cta-row"><a class="btn" href="<?=esc_url(svp_url('login'))?>">Log in to review</a><a class="btn ghost" href="<?=esc_url(svp_url('signup'))?>">Start free</a></div>
    <?php endif?>
</section>
</div>
</div>
</section>
