<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(cv_query('return_id'));
    $seller=cv_query('role')==='seller';
?>
<section class="section wrap"><div class="panel auth">
<h1><?=$join?'Join Cutrove':'Welcome back'?></h1>
<?php if($return):?><p>Sign in or create an account to contact your editor.</p><?php endif?>
<form method="post">
<?php cv_nonce($join?'join':'login')?>
<input type="hidden" name="return_id" value="<?=$return?>">
<?php if($join):?>
<div class="choices">
<label><input type="radio" name="role" value="buyer" <?php checked(!$seller)?>> Hire an editor</label>
<label><input type="radio" name="role" value="seller" <?php checked($seller)?>> Offer editing</label>
</div>
<label>Display name<input name="name" autocomplete="name" required maxlength="60"></label>
<?php endif?>
<label>Email<input name="email" type="email" autocomplete="email" required></label>
<label>Password<input type="password" autocomplete="<?=$join?'new':'current'?>-password" name="password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
<button class="btn orange"><?=$join?'Create account':'Log in'?></button>
</form>
<?php if(!$join):?><a class="link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
<p><?=$join?'Already a member?':'New to Cutrove?'?> <a class="link" href="<?=esc_url(cv_url($join?'login':'join',['return_id'=>$return]))?>"><?=$join?'Log in':'Sign up'?></a></p>
</div></section>
<?php return;endif;
$uid=get_current_user_id();
$profile=cv_seller() && cv_query('tab')==='profile';
$current=absint(cv_query('thread'));
?>
<div class="wrap section">
<div class="row"><h1>My workspace</h1><a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<div class="inline spaced tabs">
<a class="btn <?=$profile?'line':''?>" href="<?=esc_url(cv_url('account'))?>">Bookings & messages</a>
<?php if(cv_seller()):?><a class="btn <?=$profile?'':'line'?>" href="<?=esc_url(cv_url('account',['tab'=>'profile']))?>">Editor profile</a><?php endif?>
</div>
<?php if($profile):
    $p=cv_profile($uid);
    $val=fn($key)=>$p?esc_attr(cv_meta($p,$key)):'';
?>
<section class="panel edit">
<div class="row"><h2>Your listing</h2><?php if($p && $p->post_status==='publish'):?><a class="link" href="<?=esc_url(get_permalink($p))?>">View profile</a><?php endif?></div>
<?php if($p):?><p class="hint">Status · <?=esc_html($p->post_status==='publish'?'Published':($p->post_status==='pending'?'Awaiting admin approval':'Draft'))?></p><?php endif?>
<p>Your profile and service appear together. New submissions and changes go offline until approved.</p>
<form method="post" enctype="multipart/form-data">
<?php cv_nonce('profile')?>
<div class="pair">
<label>Public name<input required name="name" maxlength="55" value="<?=esc_attr($p->post_title??wp_get_current_user()->display_name)?>"></label>
<label>City and country<input required name="city" maxlength="60" value="<?=$val('city')?>"></label>
<label>Category<select name="category">
<?php foreach(array_slice(array_keys(CV_CATEGORIES),1) as $label):?><option <?php selected($p?cv_meta($p,'category'):'',$label)?>><?=esc_html($label)?></option><?php endforeach?>
</select></label>
<label>Editing software<input name="software" value="<?=$val('software')?>" required maxlength="60"></label>
</div>
<label>Service title<input name="service" value="<?=$val('service')?>" required maxlength="70"></label>
<label>About you and what’s included<textarea name="about" required rows="5" maxlength="1800"><?=esc_textarea($p->post_content??'')?></textarea></label>
<div class="pair">
<label>Starting price in USD<input type="number" name="price" min="1" max="99999" required value="<?=$val('price')?>"></label>
<label>Delivery time in days<input type="number" name="days" min="1" max="90" required value="<?=$val('days')?>"></label>
</div>
<label>Public MP4 reel link<input type="url" name="video" value="<?=$val('video')?>" placeholder="https://example.com/reel.mp4" required></label>
<p>Use media you have permission to publish. Images can be JPG, PNG or WebP up to 2 MB each. <?=$p?'Leave uploads blank to keep existing images.':''?></p>
<div class="pair">
<label>Profile photo<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
<label>Landscape reel cover<input type="file" name="cover" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
</div>
<button class="btn orange">Submit for review</button>
</form></section>
<?php elseif($current && cv_access($thread=get_post($current),$uid)):
    $provider=(int)cv_meta($thread,'seller')===$uid;
    $state=cv_meta($thread,'state');
    $deadline=cv_meta($thread,'deadline');
    $transitions=cv_transitions($state,$provider);
?>
<section class="panel edit">
<h2><?=esc_html(cv_meta($thread,'service'))?></h2>
<p><?=esc_html($thread->post_title)?></p>
<p class="hint"><?=esc_html($state)?><?=$deadline?' · Requested by '.esc_html($deadline).' · From $'.(int)cv_meta($thread,'price'):''?></p>
<?php if($transitions):?>
<form class="inline" method="post"><?php cv_nonce('change')?><input type="hidden" name="thread" value="<?=$current?>">
<?php foreach($transitions as $value=>$label):?><button class="btn line" name="state" value="<?=$value?>"><?=$label?></button><?php endforeach?>
</form>
<?php endif?>
<?php foreach(get_post_meta($current,'_cv_message') as $msg):?>
<div class="bubble <?=$msg['uid']===$uid?'mine':''?>"><small><?=esc_html($msg['name'].' · '.$msg['date'])?></small><?=nl2br(esc_html($msg['text']))?></div>
<?php endforeach?>
<form method="post"><?php cv_nonce('reply')?><input type="hidden" name="thread" value="<?=$current?>"><label>Reply<textarea rows="3" name="message" required></textarea></label><button class="btn">Send reply <?=cv_icon('send',16)?></button></form>
<?php if(!$provider && $state==='Completed'):?>
<?php if(cv_meta($thread,'review')):?><p>Review submitted. Only approved reviews appear on the profile.</p>
<?php else:?>
<form method="post"><?php cv_nonce('review')?><input type="hidden" name="thread" value="<?=$current?>">
<h3 class="spaced">Review your editor</h3>
<label>Rating<select name="stars"><?php foreach(range(5,1) as $n):?><option value="<?=$n?>"><?=$n?> / 5</option><?php endforeach?></select></label>
<label>Public review<textarea name="message" required></textarea></label>
<button class="btn orange">Submit review</button>
</form>
<?php endif;endif?>
</section>
<?php else:
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(cv_posts('thread',$common+['author'=>$uid]),cv_posts('thread',$common+['meta_key'=>'_cv_seller','meta_value'=>$uid])));
    rsort($ids);
    if(!$ids):?>
<section class="panel empty"><h2>No messages yet</h2><p><?=cv_seller()?'Publish your service to start receiving project briefs.':'Send a brief to an editor to start a conversation.'?></p>
<a class="btn orange" href="<?=esc_url(cv_seller()?cv_url('account',['tab'=>'profile']):cv_url('editors'))?>"><?=cv_seller()?'Manage profile':'Find an editor'?></a></section>
<?php endif;foreach($ids as $id):?>
<a class="row panel thread" href="<?=esc_url(cv_url('account',['thread'=>$id]))?>"><span><b><?=esc_html(cv_meta($id,'service'))?></b><br><?=esc_html(get_post_field('post_title',$id))?></span><span class="inline"><?=esc_html(cv_meta($id,'state'))?><?=cv_icon('chevron-right')?></span></a>
<?php endforeach;endif?>
</div>
