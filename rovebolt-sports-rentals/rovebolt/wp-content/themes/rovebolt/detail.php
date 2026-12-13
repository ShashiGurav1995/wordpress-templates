<?php $id=get_queried_object_id(); ?>
<a class="line back" href="<?=rv_link()?>#gear"><?=rv_icon('prev',16)?>Browse gear</a>
<?php if(is_singular('rb_shop')):
    $items=rb_listings($id);?>
<section class="profile line">
<img width="105" height="105" src="<?=rv_img($id)?>" alt="">
<div class="stack"><h1><?=esc_html(get_the_title($id))?></h1><p><?=nl2br(esc_html(get_post_field('post_content',$id)))?></p></div>
</section>
<h2 class="heading">Equipment for rent</h2>
<div class="cards"><?php get_template_part('cards',null,['items'=>$items]);?></div>
<?php if(!$items) echo '<p>No gear listed yet.</p>';return;endif;
$shop=(int)rb_meta($id,'shop');
$rate=(int)rb_meta($id,'price');
$busy=rb_busy($id);?>
<div class="split">
<div class="stack">
<div class="detail-photo"><img src="<?=rv_img($id)?>" alt="<?=esc_attr(get_the_title($id))?>"><?php rv_save($id);?></div>
<h1><?=esc_html(get_the_title($id))?></h1>
<div class="tags"><?php rv_stars($id);?><span class="location"><?=rv_icon('pin',17)?><?=esc_html(rb_meta($id,'area'))?>, CO</span><span><?=esc_html(rb_meta($id,'sport'))?></span><span><?=esc_html(rb_meta($id,'condition'))?> condition</span></div>
<p><?=nl2br(esc_html(get_post_field('post_content',$id)))?></p>
<a class="line owner" href="<?=esc_url(get_permalink($shop))?>"><img width="54" height="54" src="<?=rv_img($shop)?>" alt=""><span>Listed by <?=esc_html(get_the_title($shop))?><small>View owner profile and listings</small></span><?=rv_icon('arrow')?></a>
</div>
<aside class="stack booking panel" data-rate="<?=$rate?>" data-busy="<?=esc_attr(wp_json_encode($busy))?>">
<h2>$<?=$rate?> <small>per day</small></h2>
<p>Local pickup in <?=esc_html(rb_meta($id,'area'))?>. Pay the owner directly at pickup. Both pickup and return days are billed.</p>
<?php if(rb_meta($id,'sample')):?><small class="notice">Demo listing. You can try a request with sample details. This owner won’t reply.</small><?php endif;?>
<?php if($busy):?><details><summary>Unavailable dates</summary><p><?=esc_html(implode(', ',$busy))?></p></details><?php endif;?>
<?php if(!is_user_logged_in() || rb_renter()):?>
<?php rv_form('book','stack request');rv_hidden('gear',$id);rv_dates();?>
<output aria-live="polite">Choose both dates for your total.</output>
<?php rv_message('Message to owner (optional)',false);?>
<button class="btn"><?=is_user_logged_in()?'Request booking':'Log in to request booking'?> <?=rv_icon('arrow')?></button></form>
<details><summary><?=rv_icon('chat')?> Ask the owner a question</summary>
<?php rv_form('enquire');rv_hidden('gear',$id);rv_message('Your question');?>
<button class="outline"><?=is_user_logged_in()?'Send enquiry':'Log in to send'?></button></form></details>
<?php if(!is_user_logged_in()):?><small>New here? <a class="under" href="<?=esc_url(add_query_arg('back',$id,rb_url('join')))?>">Create a renter account</a></small><?php endif;?>
<?php else:?><p class="notice">A renter account is needed to request gear or contact another owner.</p><?php endif;?></aside>
</div>
<h2 class="heading">Renter reviews</h2>
<div class="reviews">
<?php foreach(rb_reviews($id) as $r) rv_review($r);if(!rb_reviews($id)) echo '<p>No reviews yet.</p>';?>
</div>
