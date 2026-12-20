<?php
defined('ABSPATH') || exit;
$uid=(int)get_queried_object_id();
$offers=gsw_artist_offers($uid,'publish');
$reviews=array_merge(...array_map(fn($p)=>gsw_reviews($p->ID),$offers));
usort($reviews,fn($a,$b)=>$b->ID<=>$a->ID);
[$score,$count]=gsw_artist_rating($uid);
$prices=array_map('gsw_from',$offers);
?>
<div class="wrap section artist-page">
<header class="artist-head">
    <?=gst_avatar($uid,96)?>
    <div>
        <h1><?=esc_html(gsw_studio($uid))?></h1>
        <p class="muted"><?=esc_html(get_the_author_meta('display_name',$uid))?> in <?=esc_html(gsw_umeta($uid,'city').', '.gsw_umeta($uid,'country'))?>. Taking commissions since <?=esc_html(gsw_umeta($uid,'since'))?>.</p>
        <p class="offer-by"><?php gst_stars($uid,true)?><?php if(gsw_umeta($uid,'verified')):?><span class="checked"><?=gst_icon('badge-check',15)?>Portfolio checked</span><?php endif?><span class="checked quiet"><?=gst_icon('hand-heart',15)?>Hand-made, no generative AI</span></p>
    </div>
    <dl class="facts compact">
        <div><dt>Prices from</dt><dd><?=esc_html(gsw_money($prices?min($prices):0))?></dd></div>
        <div><dt>Replies</dt><dd><?=esc_html(gsw_umeta($uid,'reply')?:'within a day')?></dd></div>
        <div><dt>Takes</dt><dd><?=gsw_slots_total($uid)?esc_html(gsw_slots_total($uid).' commissions a month'):'Commissions closed'?></dd></div>
    </dl>
</header>
<div class="artist-body">
    <section>
        <p class="bio"><?=nl2br(esc_html(gsw_umeta($uid,'bio')))?></p>
        <p class="muted">Works in <?=esc_html(mb_strtolower(implode(', ',(array)gsw_umeta($uid,'media'))))?>.</p>
        <?php if(gsw_umeta($uid,'will') || gsw_umeta($uid,'wont')):?>
        <div class="will">
            <div><h3><?=gst_icon('check',18)?>Will draw</h3><p><?=esc_html(gsw_umeta($uid,'will'))?></p></div>
            <div><h3><?=gst_icon('ban',18)?>Won’t draw</h3><p><?=esc_html(gsw_umeta($uid,'wont'))?></p></div>
        </div>
        <?php endif?>
    </section>
    <aside class="panel slots-panel">
        <h2>Open slots</h2>
        <?php foreach(gsw_months() as $ym)gst_wells($uid,$ym,true)?>
        <p class="fine">A request holds a slot in the month you pick. Slots reopen if a request is declined or withdrawn.</p>
    </aside>
</div>
<section class="section"><div class="head"><h2>Commissions</h2></div><div class="grid"><?php foreach($offers as $i=>$p)gst_card($p,$i)?></div></section>
<section class="section"><div class="head"><h2>Reviews <?php if($count):?><span class="muted"><?=esc_html($score)?> out of 5 from <?=(int)$count?></span><?php endif?></h2></div>
<?php if($reviews):?><div class="reviews"><?php foreach(array_slice($reviews,0,9) as $r):?>
    <figure class="review"><div class="stars" role="img" aria-label="<?=(int)gsw_meta($r,'stars')?> out of 5 stars"><?=str_repeat(gst_icon('star',14),(int)gsw_meta($r,'stars'))?></div>
    <blockquote><?=esc_html($r->post_content)?></blockquote><figcaption><b><?=esc_html($r->post_title)?></b> on <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a><span><?=gsw_sample($r)?'Sample review':'Completed commission'?></span></figcaption></figure>
<?php endforeach?></div><?php else:?><p class="muted">No published reviews yet.</p><?php endif?>
</section>
</div>
