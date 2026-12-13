<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$context=wgb_context();
$pets=wgb_meta($p,'pets');
$pet=in_array($context['pet_type']??'',$pets,true)?$context['pet_type']:$pets[0];
$rates=wgb_rates($p);
$care=isset($rates[$context['care']??''])?$context['care']:array_key_first(wgb_rates($p,$pet));
$first=$context['start_date']??'';
$last=$context['end_date']??'';
$owner=(int)$p->post_author===get_current_user_id();
?>
<div class="wrap section">
<a class="back" href="<?=esc_url(wgb_url('sitters',$context))?>"><?=wgb_icon('arrow-left',17)?> Find care</a>
<div class="split">
<section>
<div class="headline"><h1><?=esc_html($p->post_title)?></h1><?php wgb_stars($p->ID)?><?php wgb_save_button($p)?></div>
<div class="inline details"><?=wgb_icon('map-pin',18)?><?=esc_html(wgb_meta($p,'area'))?>, Austin · <?=(int)wgb_meta($p,'experience')?> years of experience</div>
<img class="portrait" src="<?=esc_url(wgb_media($p,'photo'))?>" alt="<?=esc_attr($p->post_title)?>">
<h2>About me</h2>
<p><?=nl2br(esc_html($p->post_content))?></p>
<div class="inline"><?php foreach($pets as $type):?><span class="pill"><?=wgb_icon(strtolower($type),18)?><?=$type?>s</span><?php endforeach?></div>
<h2 class="spaced">Services & rates</h2>
<?php foreach($rates as $label=>$amount):?>
<div class="row service-row"><div><b><?=esc_html($label)?></b><br><small><?=esc_html(WGB_DESCRIPTIONS[$label])?></small></div>
<b>$<?=(int)$amount?> / <?=WGB_SERVICES[$label]?></b></div>
<?php endforeach?>
</section>
<aside class="panel" id="contact">
<h2><?=$owner?'Your listing':'Plan pet care'?></h2>
<p>Usual start days · <?=esc_html(implode(', ',wgb_meta($p,'days')))?></p>
<?php if(wgb_meta($p,'sample')):?><p class="hint">Demo sitter · Try the booking flow here. This inbox is unmonitored.</p><?php endif?>
<?php if($owner):?><a class="btn" href="<?=esc_url(wgb_url('account',['tab'=>'profile']))?>">Edit profile</a>
<?php else:?>
<form id="booking" method="<?=is_user_logged_in()?'post':'get'?>" action="<?=esc_url(is_user_logged_in()?get_permalink($p):wgb_url('join'))?>">
<?php if(is_user_logged_in()):wgb_nonce();?><input type="hidden" name="sitter_id" value="<?=$p->ID?>"><?php else:?><input type="hidden" name="return_id" value="<?=$p->ID?>"><?php endif?>
<div class="pair">
<label>Care for<select name="pet_type"><?php foreach($pets as $type):?><option <?php selected($type,$pet)?>><?=$type?></option><?php endforeach?></select></label>
<label>Service<select name="care"><?php foreach($rates as $name=>$price):?><option data-price="<?=(int)$price?>" data-unit="<?=WGB_SERVICES[$name]?>" <?php selected($name,$care)?>><?=esc_html($name)?></option><?php endforeach?></select></label>
</div>
<div class="choices">
<label><input type="radio" name="intent" value="book" <?=($context['intent']??'')!=='enquire'?'checked':''?>> Booking</label>
<label><input type="radio" name="intent" value="enquire" <?php checked($context['intent']??'','enquire')?>> Enquiry</label>
</div>
<div id="when">
<label>First service date<input name="start_date" type="date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($first)?>" <?=is_user_logged_in()?'required':''?>></label>
<label>Last service date (optional)<input name="end_date" type="date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($last)?>"></label>
<small>One service on each selected date, up to 31 days. For overnights, enter the last night, excluding checkout.</small>
<div class="row quote"><b>Estimated total</b><output id="quote"></output></div>
</div>
<?php if(is_user_logged_in()):?>
<label>Message<textarea name="message" rows="3" placeholder="Your pet’s name, preferred times and routine" required></textarea></label>
<button class="btn" name="wgb_action" id="submit-contact" value="book">Request booking</button>
<?php else:?><button class="btn" id="submit-contact">Request booking</button>
<button class="btn line" formaction="<?=esc_url(wgb_url('login'))?>">Log in to continue</button>
<?php endif?>
<p class="fine">The sitter confirms your request. Agree on timing and payment directly in messages.</p>
</form>
<?php endif?>
</aside></div>
<h2 class="spaced">Pet owner reviews</h2>
<?php wgb_reviews_list($p->ID)?>
</div>
