<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$days=(int)cv_meta($p,'days');
?>
<div class="wrap section">
<a class="back" href="<?=esc_url(cv_url('editors'))?>"><?=cv_icon('arrow-left',17)?> All editors</a>
<div class="split">
<section>
<div class="person headline"><?php cv_avatar($p,76)?><div><h1><?=esc_html($p->post_title)?> <?=cv_icon('badge-check',24)?></h1>
<div class="inline"><?php cv_stars($p->ID)?><?=cv_icon('map-pin',17)?> <?=esc_html(cv_meta($p,'city'))?></div></div><?php cv_save_button($p)?></div>
<video controls playsinline preload="none" poster="<?=esc_url(cv_media($p,'cover'))?>" src="<?=esc_url(cv_media($p,'video'))?>"></video>
<h2><?=esc_html(cv_meta($p,'service'))?></h2>
<p><?=nl2br(esc_html($p->post_content))?></p>
<div class="inline"><span class="pill"><?=esc_html(cv_meta($p,'category'))?></span><span class="pill"><?=esc_html(cv_meta($p,'software'))?></span></div>
</section>
<aside class="panel" id="contact">
<div class="row"><h3>From $<?=(int)cv_meta($p,'price')?></h3><small><?=cv_icon('clock',16)?> <?=$days?>-day delivery</small></div>
<p>Share your brief and agree on a final price, delivery date and payment directly with the editor.</p>
<?php if(cv_meta($p,'sample')):?><p class="hint">Sample profile · Try the booking flow here. This inbox is unmonitored.</p><?php endif?>
<?php if(!is_user_logged_in()):?>
<a class="btn orange" href="<?=esc_url(cv_url('join',['return_id'=>$p->ID]))?>">Request booking</a>
<a class="btn line" href="<?=esc_url(cv_url('login',['return_id'=>$p->ID]))?>"><?=cv_icon('message-circle',18)?> Log in to message</a>
<?php elseif((int)$p->post_author===get_current_user_id()):?>
<a class="btn" href="<?=esc_url(cv_url('account',['tab'=>'profile']))?>">Edit profile</a>
<?php else:?>
<form method="post">
<?php cv_nonce()?><input type="hidden" name="editor" value="<?=$p->ID?>">
<div class="choices"><label><input type="radio" name="contact" value="book" checked> Booking</label><label><input type="radio" name="contact" value="enquire"> Enquiry</label></div>
<label id="deadline">Requested deadline<input type="date" name="deadline" min="<?=current_datetime()->modify("+$days days")->format('Y-m-d')?>" required></label>
<label>Project brief<textarea name="message" rows="4" placeholder="What would you like edited?" required></textarea></label>
<button class="btn orange" id="submit-contact" name="cv_action" value="book">Request booking</button>
</form>
<?php endif?>
</aside></div>
<h2 class="spaced">Client reviews</h2>
<?php cv_reviews_list($p->ID)?>
</div>
