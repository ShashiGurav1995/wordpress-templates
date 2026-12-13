<?php
if(!is_user_logged_in()):
    $join=is_page('join');
    $back=absint(rv_arg('back'));
    $dest=rb_url($join?'login':'join');
    $owner=rv_arg('role')==='owner';
    ?>
    <div class="auth panel stack">
    <img width="64" src="<?=rv_asset('bolt.svg')?>" alt="">
    <h1><?=$join?($owner?'List your gear':'Create an account'):'Welcome back'?></h1>
    <?php if($back && rb_live($back)):?><p>Continue with a renter account to request <?=esc_html(get_the_title($back))?>.</p><?php endif; ?>
    <?php rv_form($join?'join':'login');rv_hidden('back',$back);
    if($join): ?>
        <?php rv_select('role','I want to',['renter'=>'Rent sports equipment','owner'=>'List my equipment'],$owner?'owner':'renter'); ?>
        <label>Full name<input name="fullname" autocomplete="name" maxlength="75" required></label>
    <?php endif;?>
    <label>Email<input type="email" name="email" autocomplete="email" required></label>
    <label>Password <?=$join?'(at least 10 characters)':''?><input type="password" name="password" autocomplete="<?=$join?'new-password':'current-password'?>" <?=$join?'minlength="10"':''?> required></label>
    <button class="btn"><?=$join?'Sign up':'Log in'?> <?=rv_icon('arrow')?></button>
    </form>
    <?php if(!$join): ?><a class="under" href="<?=esc_url(wp_lostpassword_url(rb_url('login')))?>">Forgot password?</a><?php endif; ?>
    <p><?=$join?'Already a member?':'New here?'?> <a class="under" href="<?=esc_url($back?add_query_arg('back',$back,$dest):$dest)?>"><?=$join?'Log in':'Sign up'?></a></p>
    </div>
    <?php
    return;
endif;
$uid=get_current_user_id();
$owner=rb_owner();
?>
<div class="between account-heading"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a class="under" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<?php if(!$owner && !rb_renter()): ?>
<p class="notice">Use a renter or owner account to access the marketplace. <a class="under" href="<?=esc_url(admin_url())?>">WordPress dashboard</a></p>
<?php return; endif; ?>
<div class="workspace">
<aside class="panel stack" id="inventory">
<?php if($owner):
    $shop=rb_own()[0]??null;
    $status=['pending'=>'Pending review','draft'=>'Hidden','publish'=>'Published'];
?>
<h2>Owner profile</h2>
<?php if($shop): ?><p><?=esc_html($shop->post_title.' · '.$status[$shop->post_status])?></p>
<?php if($shop->post_status==='publish'):?><a class="under" href="<?=esc_url(get_permalink($shop))?>">View public profile</a><?php endif;endif;?>
<details <?=$shop?'':'open'?>><summary><?=$shop?'Edit profile':'Set up your profile'?></summary>
<?php rv_form('profile');?>
<label>Public name<input name="title" maxlength="70" value="<?=esc_attr($shop->post_title??wp_get_current_user()->display_name)?>" required></label>
<label>About you and your gear<textarea name="description" rows="4" required maxlength="1600"><?=esc_textarea($shop->post_content??'')?></textarea></label>
<label>Public picture (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<p class="muted">Profile edits hide your gear until an administrator approves your changes.</p>
<button class="btn">Submit profile</button></form>
</details>
<?php if($shop): ?>
<h2>My listings</h2>
<p class="muted">List each item separately. Both your profile and the item must be approved to appear in search.</p>
<?php foreach(array_merge([null],rb_own('rb_gear')) as $p):
    $gid=$p->ID??0;?>
<details class="listing"><summary><?=$p?esc_html($p->post_title.' · '.$status[$p->post_status]):'+ List new gear'?></summary>
<?php rv_form('listing');rv_hidden('gear',$gid); ?>
<?php if($p && rb_live($gid)):?><a class="under" href="<?=esc_url(get_permalink($gid))?>">View listing</a><?php endif; ?>
<label>Item name<input name="title" required maxlength="90" value="<?=esc_attr($p->post_title??'')?>"></label>
<?php rv_select('sport','Sport',rv_options(RB_SPORTS),rb_meta($gid,'sport'));
rv_select('area','Pickup city',rv_options(RB_AREAS),rb_meta($gid,'area'));
rv_select('condition','Condition',rv_options(RB_CONDITIONS),rb_meta($gid,'condition'));?>
<label>Daily rate ($)<input type="number" name="price" required min="1" max="5000" value="<?=esc_attr(rb_meta($gid,'price'))?>"></label>
<label>Description and included items<textarea name="description" rows="4" maxlength="2000" required><?=esc_textarea($p->post_content??'')?></textarea></label>
<label>Equipment photo (up to 3 MB)<input type="file" name="photo" <?=$gid?'':'required'?> accept="image/jpeg,image/png,image/webp"></label>
<p class="muted">Changes go back for review before the item is visible.</p>
<button class="btn">Submit listing</button></form></details>
<?php endforeach;endif;else:?>
<h2>Renter account</h2>
<a class="line" href="<?=rv_link('saved')?>"><?=rv_icon('heart')?>Saved gear</a>
<a class="line" href="<?=rv_link('rental-prices')?>"><?=rv_icon('filters')?>Compare prices</a>
<a class="btn" href="<?=rv_link()?>#gear">Browse gear <?=rv_icon('arrow')?></a>
<?php endif;?></aside>
<section class="stack">
<h2>Bookings &amp; messages</h2>
<?php $threads=rb_threads();$open=absint(rv_arg('thread'));
if(!$threads): ?><p class="muted">Your rental requests and enquiries will appear here.</p><?php endif;
foreach($threads as $i=>$thread):
    $id=(int)$thread->id;
    $state=$thread->state;
    $other=get_userdata($owner?$thread->renter:$thread->owner);
    ?>
    <details class="thread" <?=($open?$open===$id:!$i)?'open':''?>>
    <summary><?=esc_html($other->display_name??'Former member')?> · <?=esc_html(ucfirst($state))?></summary>
    <div class="stack">
    <b><?=esc_html(get_the_title($thread->gear))?></b>
    <?php if($thread->pickup):?><strong><?=esc_html($thread->pickup.' to '.$thread->return_on)?> · $<?=(int)$thread->price?> total</strong><?php endif;?>
    <?php if(rb_meta($thread->gear,'sample')): ?><small>Sample gear · This inbox is unmonitored.</small><?php endif; ?>
    <?php foreach(rb_messages($id) as $msg):?>
    <div class="bubble <?=(int)$msg->sender===$uid?'mine':''?>"><small><?=(int)$msg->sender===$uid?'You':esc_html($other->display_name??'Former member')?> · <?=esc_html(substr($msg->sent,0,16))?></small><p><?=nl2br(esc_html($msg->body))?></p></div>
    <?php endforeach;
    rv_form('reply','stack',$id);rv_message('Reply'); ?>
    <button class="btn">Send reply</button></form>
    <?php
    $actions=match($state){
        'requested'=>$owner?['confirmed'=>'Confirm rental','declined'=>'Decline']:['cancelled'=>'Cancel request'],
        'confirmed'=>($owner?['completed'=>'Mark returned']:[])+['cancelled'=>'Cancel rental'],
        default=>[]
    };
    if($actions){
        rv_form('change','line',$id);
        foreach($actions as $val=>$action) echo '<button name="state" class="outline" value="'.esc_attr($val).'">'.esc_html($action).'</button>';
        echo '</form>';
    }
    if(!$owner && $state==='completed' && !$thread->reviewed):
        rv_form('review','stack',$id);
        rv_select('stars','Your rating',[5=>'5 stars',4=>'4 stars',3=>'3 stars',2=>'2 stars',1=>'1 star']);
        rv_message('Public review under your display name'); ?>
        <button class="outline">Submit review</button></form>
    <?php endif;?>
    </div>
    </details>
<?php endforeach;?>
</section>
</div>
