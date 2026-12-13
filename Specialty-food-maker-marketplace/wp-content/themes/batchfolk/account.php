<?php
defined('ABSPATH') || exit;
$mode=bf_query('mode');
$uid=get_current_user_id();
$sell=$mode==='sell';
$register=$sell || $mode==='join';
if(!$uid){
    $next=bf_query('next')==='bag'?'bag':'';
    $item=(int)bf_query('item');
    $suffix='&next='.$next.'&item='.$item; ?>
    <section class="auth">
    <h1><?=$register?($sell?'Sell on Batchfolk':'Create an account'):'Sign in'?></h1>
    <?php if($register): ?>
    <div class="switch"><a class="<?=!$sell?'active':''?>" href="<?=bf_url('account/?mode=join'.$suffix)?>">Buyer</a><a class="<?=$sell?'active':''?>" href="<?=bf_url('account/?mode=sell'.$suffix)?>">Maker</a></div>
    <?php endif; bf_begin($register?'register':'login',$item); ?>
    <input type="hidden" name="next" value="<?=$next?>">
    <?php if($register): ?><input type="hidden" name="role" value="<?=$sell?'seller':'buyer'?>">
    <label><?=$sell?'Business name':'Your name'?><input name="full_name" required maxlength="100"></label>
    <?php if($sell): ?><label>Pickup city and state<input name="city" required placeholder="Portland, OR"></label><label>About your business<textarea name="body" required></textarea></label><?php endif; endif; ?>
    <label>Email<input type="email" name="email" required autocomplete="email"></label>
    <label>Password<input type="password" name="password" required <?=$register?'minlength="10" placeholder="At least 10 characters" autocomplete="new-password"':'autocomplete="current-password"'?>></label>
    <?php bf_end($register?($sell?'Submit maker profile':'Create buyer account'):'Sign in'); ?>
    <?php if($register): ?><p>Already a member? <a href="<?=bf_url('account/?mode=login'.$suffix)?>">Sign in</a></p>
    <?php else: ?><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><p>New to Batchfolk? <a href="<?=bf_url('account/?mode=join'.$suffix)?>">Create an account</a></p><?php endif; ?>
    </section>
<?php return; }
$profile=bf_my_maker($uid);
$orders=bf_posts('bf_order',['post_status'=>'private','meta_query'=>['relation'=>'OR',['key'=>'_bf_seller','value'=>$uid],['key'=>'_bf_buyer','value'=>$uid]]]); ?>
<div class="row"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a href="<?=esc_url(wp_logout_url(home_url()))?>">Sign out</a></div>
<div class="split account">
<section><h2>Inbox & pickups</h2>
<?php if(!$orders): ?><p>No messages yet. Ask a maker about a listing or request a pickup from your bag.</p><?php bf_link('shop/','Explore the market'); endif;
foreach($orders as $index=>$order):
    $oid=$order->ID; $state=bf_meta($oid,'state'); $date=bf_meta($oid,'date');
    $seller=bf_meta($oid,'seller')==$uid;
    $other=$seller?get_the_author_meta('display_name',(int)bf_meta($oid,'buyer')):get_the_title(bf_meta($oid,'maker')); ?>
    <details class="fold" <?=$index===0?'open':''?>><summary><?=esc_html($other.' · '.$state.($date?' · '.$date:''))?> <?=bf_icon('down')?></summary>
    <strong><?=esc_html(bf_meta($oid,'summary'))?></strong>
    <?php foreach(get_post_meta($oid,'_bf_message') as $message): ?>
        <p class="bubble"><small><?=esc_html($message['name'].' · '.$message['time'])?></small><br><?=nl2br(esc_html($message['body']))?></p>
    <?php endforeach;
    if($state==='Requested'): ?><div class="actions"><?php
        if ($seller) {bf_begin('confirm',$oid);bf_end('Confirm');bf_begin('decline',$oid);bf_end('Decline');}
        else {bf_begin('cancel',$oid);bf_end('Cancel request');} ?></div><?php endif;
    bf_begin('reply',$oid); ?><label>Reply<textarea name="body" required></textarea></label><?php bf_end('Send reply'); ?>
    </details>
<?php endforeach; ?></section>
<section>
<?php if($profile): ?><h2>Maker dashboard</h2><p><?=esc_html($profile->post_title.' · '.get_post_status_object($profile->post_status)->label)?></p>
<?php foreach(bf_posts('bf_food',['meta_key'=>'_bf_maker','meta_value'=>$profile->ID,'post_status'=>['publish','pending','draft']]) as $food): ?>
    <p class="row"><?=esc_html($food->post_title)?><small><?=esc_html(get_post_status_object($food->post_status)->label)?></small></p>
<?php endforeach; ?>
<details class="fold" <?=$sell?'open':''?>><summary>New listing <?=bf_icon('plus')?></summary>
<?php bf_begin('listing'); ?>
<label>Food name<input required name="full_name"></label>
<label>Category<select name="kind"><?php bf_categories_options(); ?></select></label>
<label>Price ($)<input required type="number" name="price" step="0.01" min="0.01" max="99999"></label>
<label>Pack size<input name="pack" required placeholder="12 oz"></label>
<label>Description and allergens<textarea name="body" required></textarea></label>
<label>Food photo (JPG, PNG or WebP up to 5 MB)<input required name="photo" type="file" accept="image/jpeg,image/png,image/webp"></label>
<?php bf_end('Submit listing for review'); ?></details>
<?php else: ?><h2>Sell on Batchfolk</h2><details class="fold" <?=$sell?'open':''?>><summary>Create a maker profile <?=bf_icon('plus')?></summary>
<?php bf_begin('profile'); ?><label>Business name<input name="full_name" required></label><label>Pickup city and state<input name="city" required></label><label>About your business<textarea required name="body"></textarea></label>
<?php bf_end('Submit for review'); ?></details><?php endif; ?>
</section></div>
