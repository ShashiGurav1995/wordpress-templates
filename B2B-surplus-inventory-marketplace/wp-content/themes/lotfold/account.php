<?php
defined('ABSPATH') || exit;
$me=get_current_user_id();
$selling=lf_seller();
if(!$me){
    $signup=!is_page('log-in');
    $role=is_page('sell') || lf_get('role')==='seller'?'lf_seller':'lf_buyer';
    $lot=absint(lf_get('lot'));
    $args=$lot?['lot'=>$lot]:[]; ?>
<div class="wrap auth">
<div class="panel stack">
<h1><?=$signup?'Create an account':'Welcome back'?></h1>
<?php if($lot && lf_available($lot)): ?><p>Continue to <?=esc_html(get_the_title($lot))?></p><?php endif;
lf_form($signup?'signup':'login',0,$lot);
if($signup): ?>
<div class="pair options">
<?php foreach(['lf_buyer'=>'I’m buying','lf_seller'=>'I’m selling'] as $r=>$label): ?>
<label><input type="radio" name="role" value="<?=$r?>" <?=checked($role,$r,false)?>> <?=$label?></label>
<?php endforeach; ?>
</div>
<label>Business name<input required autocomplete="organization" name="company" maxlength="90"></label>
<?php endif; ?>
<label><?=$signup?'Work email':'Email or username'?><input type="<?=$signup?'email':'text'?>" required autocomplete="username" name="email"></label>
<label>Password<input type="password" required <?=$signup?'minlength="10" placeholder="At least 10 characters"':''?> autocomplete="<?=$signup?'new':'current'?>-password" name="password"></label>
<?php if(!$signup): ?><a class="textlink" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif; ?>
<button class="btn"><?=$signup?'Sign up':'Log in'?> <?=lf_icon('arrow-right',18)?></button>
</form>
<p><?=$signup?'Already registered?':'New to Lotfold?'?> <a class="textlink" href="<?=lf_link($signup?'log-in':'sign-up',$args)?>"><?=$signup?'Log in':'Create account'?></a></p>
</div></div>
<?php return; }
if(is_page('sell')){
    if(!$selling){ ?>
    <div class="wrap empty"><h1>Sell on Lotfold</h1><p>Listings require a seller account. Sign out to register a separate seller account.</p><a href="<?=esc_url(wp_logout_url(lf_url('sell')))?>" class="btn">Sign out</a></div>
    <?php return; } ?>
<div class="wrap narrow content">
<h1>List surplus inventory</h1><p>Submit one complete lot at a time. Our team reviews each listing before publication.</p>
<?php lf_form('submit'); ?>
<label>Listing title<input name="title" maxlength="100" required placeholder="e.g. Cotton crewneck T-shirts"></label>
<div class="pair">
<?php lf_select('category','Category',LF_CATEGORIES);lf_select('grade','Condition',LF_GRADES); ?>
<label>Brand (optional)<input name="brand" maxlength="80"></label>
<label>Stock location<input name="location" required placeholder="City, state" maxlength="80"></label>
<label>Units in lot<input name="units" type="number" min="1" max="10000000" required></label>
<label>Price per unit ($)<input name="price" type="number" step=".01" min=".01" max="10000000" required></label>
</div>
<label>Retail price per unit ($, optional)<input name="retail" type="number" step=".01" min=".01" max="10000000"></label>
<label>Lot description<textarea name="body" rows="5" maxlength="2500" required placeholder="Sizes, packaging, defects and collection details"></textarea></label>
<label>Lot photo (JPG, PNG or WebP, up to 5 MB)<input type="file" accept="image/png,image/jpeg,image/webp" name="photo" required></label>
<button class="btn">Submit for review</button>
</form></div>
<?php return; }
$thread=absint(lf_get('thread'));
if($thread){
    $request=get_post($thread);
    $seller=(int)lf_meta($thread,'seller');
    if(!$request || $request->post_type!=='lf_request' || $request->post_status!=='private' || !in_array($me,[$seller,(int)$request->post_author],true)){
        lf_empty('Conversation unavailable');return;
    }
    $owner=$seller===$me;
    $lot=absint(lf_meta($thread,'lot'));
    $state=lf_meta($thread,'state'); ?>
<div class="wrap narrow content stack">
<a class="textlink" href="<?=lf_link('account')?>"><?=lf_icon('arrow-left',17)?> Back to account</a>
<h1><?=esc_html($request->post_title)?></h1>
<div class="row"><b><?=esc_html(lf_company($owner?$request->post_author:$seller))?></b><span class="tag"><?=esc_html($state)?></span></div>
<?php if(get_post_status($lot)==='publish'): ?><a class="textlink" href="<?=esc_url(get_permalink($lot))?>">View lot <?=lf_icon('arrow-up-right',17)?></a><?php endif; ?>
<div class="messages">
<?php foreach(array_merge([$request],lf_messages($thread)) as $message): ?>
<div class="bubble <?=(int)$message->post_author===$me?'mine':''?>">
<small><?=esc_html(lf_company($message->post_author).' · '.get_the_date('M j, H:i',$message))?></small>
<div><?=esc_html($message->post_content)?></div></div>
<?php endforeach; ?>
</div>
<?php lf_form('reply',$thread); ?>
<label>Reply<textarea name="body" rows="2" required maxlength="1600"></textarea></label>
<button class="btn">Send message</button></form>
<?php if(in_array($state,['Requested','Confirmed'],true)):
lf_form('',$thread); ?>
<div class="pair">
<?php if($owner): ?><button class="btn" name="intent" value="<?=$state==='Requested'?'accept':'complete'?>"><?=$state==='Requested'?'Confirm reservation':'Mark completed'?></button><?php endif; ?>
<button class="outline" name="intent" value="cancel"><?=$owner?'Decline':'Cancel'?> reservation</button>
</div></form>
<?php elseif($state==='Completed' && !$owner):
if(lf_meta($thread,'reviewed')): ?><p>Review submitted for moderation.</p>
<?php else: lf_form('review',$thread); ?>
<h2>Rate the seller</h2>
<?php lf_select('stars','Stars',[5,4,3,2,1]); ?>
<label>Review<textarea required name="body" rows="3" maxlength="900"></textarea></label>
<button class="btn">Submit review</button></form>
<?php endif; endif; ?>
</div>
<?php return; } ?>
<section class="wrap content stack">
<div class="row"><h1><?=esc_html(lf_company($me))?></h1><a class="textlink" href="<?=esc_url(wp_logout_url(lf_url()))?>">Log out <?=lf_icon('log-out',17)?></a></div>
<?php $notice=['profile'=>'Profile updated.','submitted'=>'Your lot is awaiting admin review.'][lf_get('notice')]??'';
if($notice): ?><p role="status" class="tag"><?=$notice?></p><?php endif; ?>
<div class="row">
<p><?=$selling?'Seller':'Buyer'?> account</p>
<a class="btn" href="<?=lf_link($selling?'sell':'marketplace')?>"><?=$selling?'List inventory':'Browse lots'?> <?=lf_icon('arrow-right',17)?></a></div>
<div class="panel stack">
<h2>Messages & reservations</h2>
<?php
$threads=get_posts(['post_type'=>'lf_request','post_status'=>'private','posts_per_page'=>-1]+($selling?['meta_key'=>'_lf_seller','meta_value'=>$me]:['author'=>$me]));
if(!$threads)echo '<p>New enquiries and reservation requests will appear here.</p>';
foreach($threads as $r): ?>
<a class="row line" href="<?=lf_link('account',['thread'=>$r->ID])?>"><div><b><?=esc_html($r->post_title)?></b><p><?=esc_html(lf_company($selling?$r->post_author:lf_meta($r->ID,'seller')))?></p></div><span class="tag"><?=esc_html(lf_meta($r->ID,'state'))?> <?=lf_icon('chevron-right',15)?></span></a>
<?php endforeach; ?>
</div>
<?php if($selling): ?>
<div class="panel stack"><h2>My listings</h2>
<?php foreach(lf_lots(['author'=>$me,'post_status'=>['publish','pending','draft']]) as $item):
$held=get_option("lf_hold_$item->ID"); ?>
<div class="row line"><div>
<?php if($item->post_status==='publish'): ?><a class="textlink" href="<?=esc_url(get_permalink($item))?>"><?=esc_html($item->post_title)?></a>
<?php else: ?><b><?=esc_html($item->post_title)?></b><?php endif; ?>
<p><?=esc_html($held?lf_meta($held,'state'):get_post_status_object($item->post_status)->label)?></p></div>
<?php if(!$held && $item->post_status!=='draft'): lf_form('withdraw',0,$item->ID); ?><button class="outline">Withdraw</button></form><?php endif; ?></div>
<?php endforeach; ?>
</div>
<details class="panel"><summary>Edit seller profile <?=lf_icon('chevron-down',18)?></summary>
<?php lf_form('profile'); ?>
<label>Business location<input name="location" required maxlength="90" value="<?=esc_attr(get_user_meta($me,'lf_city',true))?>"></label>
<label>About the business<textarea name="body" rows="3" required maxlength="450"><?=esc_textarea(get_user_meta($me,'lf_bio',true))?></textarea></label>
<button class="btn">Save profile</button></form></details>
<?php endif; ?>
</section>