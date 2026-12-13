<?php
get_header(); the_post();
$id=get_the_ID();
$seller=(int)get_post_field('post_author',$id);
$unit=(float)lf_meta($id,'price');
$units=(int)lf_meta($id,'units');
$category=lf_meta($id,'category');
$more=array_values(array_filter(lf_stock(),fn($p)=>$p->ID!==$id && lf_meta($p->ID,'category')===$category)); ?>
<div class="wrap content">
<div class="crumb"><a href="<?=lf_link('marketplace')?>">All lots</a> <?=lf_icon('chevron-right',15)?> <a href="<?=lf_link('marketplace',['sector'=>$category])?>"><?=esc_html($category)?></a></div>
<div class="detail">
<div>
<div class="photo"><img src="<?=esc_url(lf_image($id))?>" alt="<?=esc_attr(get_the_title())?>"><?php lf_heart($id); ?></div>
<div class="stack info"><h2>Lot details</h2><p><?=esc_html(get_post_field('post_content',$id))?></p>
<?php if(lf_meta($id,'brand')): ?><p>Brand · <?=esc_html(lf_meta($id,'brand'))?></p><?php endif; ?>
<a class="textlink" href="<?=lf_link('compare',['first'=>$id])?>"><?=lf_icon('scale')?> Compare with another lot</a>
<?php if(lf_meta($id,'sample')): ?><p class="note">Demo inventory. This seller is fictional and won’t reply to requests.</p><?php endif; ?>
</div></div>
<section class="stack">
<div class="place"><?=lf_icon('map-pin',17)?> <?=esc_html(lf_meta($id,'location'))?> · <?=esc_html(lf_meta($id,'grade'))?></div>
<h1><?=esc_html(get_the_title())?></h1>
<a href="<?=lf_link('sellers',['seller'=>$seller])?>" class="textlink"><?=lf_icon('store')?> <?=esc_html(lf_company($seller))?> <?=lf_icon('star',16)?> <?=esc_html(lf_rating($seller))?></a>
<div class="panel stack">
<div class="cost"><strong><?=lf_money($unit)?></strong> / unit
<?php if(lf_discount($id)>0): ?><s><?=lf_money(lf_meta($id,'retail'))?></s> <b class="tag"><?=lf_discount($id)?>% off retail</b><?php endif; ?>
</div>
<div class="row"><span><?=number_format($units)?> units · Full lot</span><strong><?=lf_money($units*$unit)?></strong></div>
<hr>
<div id="contact">
<?php if(!lf_available($id)): ?>
<h3>Lot unavailable</h3><p>This lot is already reserved or sold.</p>
<?php elseif(!is_user_logged_in()): ?>
<div class="stack">
<a class="btn" href="<?=lf_link('log-in',['lot'=>$id])?>">Log in to reserve or enquire <?=lf_icon('arrow-right',18)?></a>
<a class="textlink" href="<?=lf_link('sign-up',['lot'=>$id])?>">Create a buyer account</a>
</div>
<?php elseif(lf_seller() || get_current_user_id()===$seller): ?>
<p>Use a buyer account to contact this seller.</p>
<?php else: ?>
<?php lf_form('',0,$id); ?>
<label>Message to seller<textarea name="body" rows="3" maxlength="1600" placeholder="Ask about shipping, packaging or collection"></textarea></label>
<button class="btn" name="intent" value="reserve" data-reserve>Request reservation</button>
<button class="outline" name="intent" value="enquire" data-reserve><?=lf_icon('message-square',17)?> Send enquiry</button>
</form>
<?php endif; ?>
</div>
<p class="note">Reservations require seller confirmation. Arrange freight and payment directly with the seller. <a class="textlink" href="<?=lf_link('booking')?>">Booking guide</a></p>
</div>
</section>
</div></div>
<?php lf_shelf('Similar lots',$more);get_footer(); ?>