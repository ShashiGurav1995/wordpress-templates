<?php the_post();$screen=vf_screen(); ?>
<main class="wrap section guide">
<h1><?php the_title(); ?></h1>
<?php the_content();
if($screen==='booking'){ ?>
<div class="split"><div>
<h2>Start with your date</h2><p>Choose a service and city, then add your wedding date. Search excludes dates already confirmed through Vowfern. Ask about other commitments before you make plans.</p>
<h2>Compare the details</h2><p>Save your favorites with the heart button. Check <a class="link" href="<?=esc_url(vf_url('pricing'))?>">starting prices</a> and <a class="link" href="<?=esc_url(vf_url('reviews'))?>">reviews</a>, then ask about guest limits, travel charges, overtime and what the package includes.</p>
<h2>Request your booking</h2><p>Create a couple account to send an enquiry or request your date. Open Messages & bookings for replies and confirmation. Agree the final price, contract, deposits and cancellation terms directly with the vendor. No payment is taken on Vowfern.</p>
<a class="btn" href="<?=esc_url(vf_url())?>">Find vendors <?=vf_icon('arrow-right')?></a>
</div><img class="portfolio" src="<?=esc_url(VF_MARKET.'photos/113.jpg')?>" alt="Wedding table setting"></div>
<?php }elseif($screen==='pricing'){ ?>
<p>Compare starting prices in US dollars. Open a profile to check package details and request a quote for your guest count.</p>
<?php foreach(vf_categories() as $cat=>$icon){$list=vf_vendors(['category'=>$cat,'sort'=>'price']);if(!$list)continue; ?>
<h2><?=esc_html($cat)?></h2>
<?php foreach($list as $p){ ?><a class="price-row" href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(vf_photo($p->ID))?>" alt="" loading="lazy"><span><?=esc_html($p->post_title)?><small><?=esc_html(vf_meta($p->ID,'city'))?></small></span><b>From <?=vf_price($p->ID)?></b><?=vf_icon('arrow-right')?></a><?php } } ?>
<?php }else{ ?>
<p>Couples can submit a review after a completed booking. An administrator reviews each submission before publication.</p>
<div class="reviews">
<?php foreach(vf_reviews() as $c){$id=$c->comment_post_ID; ?>
<blockquote class="panel"><a href="<?=esc_url(get_permalink($id))?>"><h3><?=esc_html(get_the_title($id))?> <?=vf_icon('arrow-up-right')?></h3></a>
<small><?=esc_html(vf_meta($id,'category'))?> <?=vf_meta($id,'demo')?'· Example':''?></small>
<p><?=esc_html($c->comment_content)?></p><strong><?=esc_html($c->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($c->comment_ID,'vf_stars',true))))?></span></blockquote>
<?php } ?>
</div>
<?php } ?>
</main>
