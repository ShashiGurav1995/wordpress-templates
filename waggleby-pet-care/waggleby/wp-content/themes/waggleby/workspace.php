<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(wgb_query('return_id'));
    $seller=wgb_query('role')==='seller';
?>
<section class="section wrap"><div class="panel auth">
<h1><?=$join?'Join Waggleby':'Welcome back'?></h1>
<?php if($return):?><p>Sign in or create an account to contact your sitter.</p><?php endif?>
<form method="post">
<?php wgb_nonce($join?'join':'login')?>
<input type="hidden" name="return_id" value="<?=$return?>">
<?php if($join):?>
<div class="choices">
<label><input type="radio" name="role" value="buyer" <?php checked(!$seller)?>> Find a sitter</label>
<label><input type="radio" name="role" value="seller" <?php checked($seller)?>> Offer pet care</label>
</div>
<label>Display name<input name="name" autocomplete="name" required maxlength="60"></label>
<?php endif?>
<label>Email<input name="email" type="email" autocomplete="email" required></label>
<label>Password<input type="password" autocomplete="<?=$join?'new':'current'?>-password" name="password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
<button class="btn orange"><?=$join?'Create account':'Log in'?></button>
</form>
<?php if(!$join):?><a class="link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
<p><?=$join?'Already a member?':'New to Waggleby?'?> <a class="link" href="<?=esc_url(wgb_url($join?'login':'join',['return_id'=>$return]+wgb_context()))?>"><?=$join?'Log in':'Sign up'?></a></p>
</div></section>
<?php return;endif;
$uid=get_current_user_id();
$profile=wgb_seller() && wgb_query('tab')==='profile';
$current=absint(wgb_query('thread'));
?>
<div class="wrap section">
<div class="row"><h1>My account</h1><a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<div class="inline spaced tabs">
<a class="btn <?=$profile?'line':''?>" href="<?=esc_url(wgb_url('account'))?>">Bookings & messages</a>
<?php if(wgb_seller()):?><a class="btn <?=$profile?'':'line'?>" href="<?=esc_url(wgb_url('account',['tab'=>'profile']))?>">Sitter profile</a><?php endif?>
</div>
<?php if($profile):
    $p=wgb_profile($uid);
    $val=fn($key)=>$p?esc_attr(wgb_meta($p,$key)):'';
?>
<section class="panel edit">
<div class="row"><h2>Your listing</h2><?php if($p && $p->post_status==='publish'):?><a class="link" href="<?=esc_url(get_permalink($p))?>">View profile</a><?php endif?></div>
<?php if($p):?><p class="hint">Status · <?=esc_html($p->post_status==='publish'?'Published':($p->post_status==='pending'?'Awaiting admin approval':'Draft'))?></p><?php endif?>
<p>Your profile and services appear together. New submissions and changes go offline until approved.</p>
<form method="post" enctype="multipart/form-data">
<?php wgb_nonce('profile')?>
<div class="pair">
<label>Public name<input name="name" maxlength="45" required value="<?=esc_attr($p->post_title??wp_get_current_user()->display_name)?>"></label>
<label>Austin neighborhood<select name="area"><?php foreach(WGB_AREAS as $area):?><option <?php selected($area,$val('area'))?>><?=$area?></option><?php endforeach?></select></label>
<label>Years of pet care experience<input required type="number" min="0" max="80" name="experience" value="<?=$val('experience')?>"></label>
<label>Profile photo (JPG, PNG or WebP, 2 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
</div>
<label>About your care<textarea name="about" rows="5" required maxlength="1500" placeholder="Share your experience, routine and what pets can expect."><?=esc_textarea($p->post_content??'')?></textarea></label>
<?php foreach(['pets'=>['Dog','Cat'],'days'=>WGB_DAYS] as $key=>$options):?>
<fieldset><legend><?=$key==='pets'?'Pets you care for':'Available start days'?></legend>
<div class="inline"><?php foreach($options as $option):?>
<label><input type="checkbox" name="<?=$key?>[]" value="<?=$option?>" <?php checked($p?in_array($option,(array)wgb_meta($p,$key),true):$key==='days')?>> <?=$option?></label>
<?php endforeach?></div></fieldset>
<?php endforeach?>
<h3>Service rates</h3><p>Enter your rate in whole US dollars. Leave services you don’t offer blank.</p>
<div class="pair">
<?php foreach(array_keys(WGB_SERVICES) as $i=>$service):?>
<label><?=$service?> · $ per <?=WGB_SERVICES[$service]?><input type="number" min="1" max="999" name="rate<?=$i?>" value="<?=$p?esc_attr(wgb_rates($p)[$service]??''):''?>"></label>
<?php endforeach?>
</div>
<button class="btn orange">Submit for review</button>
</form></section>
<?php elseif($current && wgb_access($thread=get_post($current),$uid)):
    $provider=(int)wgb_meta($thread,'seller')===$uid;
    $state=wgb_meta($thread,'state');
    $period=wgb_period($thread);
    $transitions=wgb_transitions($state,$provider,$thread);
?>
<section class="panel edit">
<h2><?=esc_html(wgb_meta($thread,'service'))?></h2>
<p><?=esc_html($thread->post_title)?></p>
<p class="hint"><?=esc_html($state)?> · <?=esc_html(wgb_meta($thread,'pet'))?><?=$period?' · '.esc_html($period).' · $'.(int)wgb_meta($thread,'total').' total':''?></p>
<?php if(!$provider && get_post_status($thread->post_parent)==='publish'):?>
<p><a class="link" href="<?=esc_url(add_query_arg(urlencode_deep(['care'=>wgb_meta($thread,'service'),'pet_type'=>wgb_meta($thread,'pet')]),get_permalink($thread->post_parent)).'#contact')?>"><?=$state==='Enquiry'?'Request a booking with this sitter':'View sitter and rates'?></a></p>
<?php endif?>
<?php if($transitions):?>
<form class="inline" method="post"><?php wgb_nonce('change')?><input type="hidden" name="thread" value="<?=$current?>">
<?php foreach($transitions as $value=>$label):?><button class="btn line" name="state" value="<?=$value?>"><?=$label?></button><?php endforeach?>
</form>
<?php endif?>
<?php foreach(get_post_meta($current,'_wgb_message') as $msg):?>
<div class="bubble <?=$msg['uid']===$uid?'mine':''?>"><small><?=esc_html($msg['name'].' · '.$msg['date'])?></small><?=nl2br(esc_html($msg['text']))?></div>
<?php endforeach?>
<form method="post"><?php wgb_nonce('reply')?><input type="hidden" name="thread" value="<?=$current?>"><label>Reply<textarea rows="3" name="message" required></textarea></label><button class="btn">Send reply <?=wgb_icon('send',16)?></button></form>
<?php if(!$provider && $state==='Completed'):?>
<?php if(wgb_meta($thread,'review')):?><p>Review submitted. Only approved reviews appear on the profile.</p>
<?php else:?>
<form method="post"><?php wgb_nonce('review')?><input type="hidden" name="thread" value="<?=$current?>">
<h3 class="spaced">Review your sitter</h3>
<label>Rating<select name="stars"><?php foreach(range(5,1) as $n):?><option value="<?=$n?>"><?=$n?> / 5</option><?php endforeach?></select></label>
<label>Public review<textarea name="message" required></textarea></label>
<button class="btn orange">Submit review</button>
</form>
<?php endif;endif?>
</section>
<?php else:
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(wgb_posts('thread',$common+['author'=>$uid]),wgb_posts('thread',$common+['meta_key'=>'_wgb_seller','meta_value'=>$uid])));
    rsort($ids);
    if(!$ids):?>
<section class="panel empty"><h2>No messages yet</h2><p><?=wgb_seller()?'Submit your profile for approval to start receiving bookings.':'Message a sitter to discuss your pet’s needs.'?></p>
<a class="btn orange" href="<?=esc_url(wgb_seller()?wgb_url('account',['tab'=>'profile']):wgb_url('sitters'))?>"><?=wgb_seller()?'Manage profile':'Find a sitter'?></a></section>
<?php endif;foreach($ids as $id):?>
<a class="row panel thread" href="<?=esc_url(wgb_url('account',['thread'=>$id]))?>"><span><b><?=esc_html(wgb_meta($id,'service'))?></b><br><?=esc_html(get_post_field('post_title',$id))?></span><span class="inline"><?=esc_html(wgb_meta($id,'state'))?><?=wgb_icon('chevron-right')?></span></a>
<?php endforeach;endif?>
</div>
