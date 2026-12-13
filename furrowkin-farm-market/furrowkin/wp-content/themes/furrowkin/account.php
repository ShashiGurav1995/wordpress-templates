<?php defined('ABSPATH') || exit;
$uid=get_current_user_id();
$join=is_page('join');
$as=fk_value('as')==='seller' || fk_input('role')==='seller';
$return=absint(fk_value('return'));
?>
<div class="wrap section">
<?php if(!$member): ?>
<div class="auth panel stack">
    <h1><?=$join?'Join Furrowkin':'Log in'?></h1>
    <form class="stack" method="post">
        <?php fk_form($join?'join':'login',['return'=>$return]); ?>
        <?php if($join): ?>
        <div class="choices">
            <label class="check"><input type="radio" name="role" value="buyer" <?php checked(!$as); ?>> Buyer</label>
            <label class="check"><input type="radio" name="role" value="seller" <?php checked($as); ?>> Seller</label>
        </div>
        <label>Your name<input name="name" autocomplete="name" value="<?=esc_attr(fk_input('name'))?>" required></label>
        <label id="farm-name" <?=$as?'':'hidden'?>>Farm name<input name="farm" autocomplete="organization" value="<?=esc_attr(fk_input('farm'))?>" <?=$as?'required':''?>></label>
        <input type="hidden" name="website">
        <?php endif; ?>
        <label>Email<input name="email" type="email" autocomplete="email" value="<?=esc_attr(fk_input('email'))?>" required></label>
        <label>Password<input name="password" type="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join): ?><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif; ?>
    <?php fk_link($join?'login':'join',$join?'Already a member? Log in':'New to Furrowkin? Sign up','textlink',['return'=>$return,'as'=>$as?'seller':'buyer']); ?>
</div>
<?php elseif($tid=absint(fk_value('thread'))):
    $thread=get_post($tid);
    fk_link('account','← All conversations','back');
    if(fk_thread_access($thread,$uid)):
    $provider=(int)fk_meta($tid,'seller')===$uid;
    $state=fk_meta($tid,'state');
    $other=$provider?get_the_author_meta('display_name',$thread->post_author):get_the_title(fk_meta($tid,'farm'));
    ?>
    <div class="narrow panel stack">
        <div class="row"><h2><?=esc_html($thread->post_title)?></h2><b><?=esc_html($state)?></b></div>
        <span>With <?=esc_html($other)?></span>
        <?php if(fk_meta($tid,'date')): ?>
        <p><?=esc_html(fk_meta($tid,'date').' · '.fk_meta($tid,'pickup'))?><br>
        <?=esc_html(fk_meta($tid,'quantity').' × '.fk_meta($tid,'unit').' · '.fk_meta($tid,'total'))?> payable at pickup</p>
        <?php if($state==='Requested') echo '<small>Waiting for farm confirmation</small>'; ?>
        <?php if(in_array($state,['Requested','Confirmed'],true)): ?>
        <form class="choices" method="post">
            <?php fk_form('status',['id'=>$tid]);
            if($provider): ?>
            <button class="btn" name="state" value="<?=$state==='Requested'?'Confirmed':'Collected'?>"><?=$state==='Requested'?'Confirm pickup':'Mark collected'?></button>
            <?php endif; $decline=$provider && $state==='Requested'; ?>
            <button class="outline" name="state" value="<?=$decline?'Declined':'Cancelled'?>"><?=$decline?'Decline':'Cancel pickup'?></button>
        </form>
        <?php endif; endif; ?>
        <h3>Messages</h3>
        <?php foreach(get_post_meta($tid,'_fk_message') as [$name,$time,$body]): ?>
            <div class="message"><small><?=esc_html($name.' · '.$time)?></small><p><?=nl2br(esc_html($body))?></p></div>
        <?php endforeach; ?>
        <form class="stack" method="post">
            <?php fk_form('reply',['id'=>$tid]); ?>
            <label>Message<textarea name="message" required></textarea></label>
            <button class="btn">Send message</button>
        </form>
        <?php if(!$provider && $state==='Collected'):
            if($review=fk_meta($tid,'review')): ?>
            <strong><?=get_post_status($review)==='publish'?'Review published':'Review submitted for moderation'?></strong>
            <?php else: ?>
            <form class="stack" method="post">
                <?php fk_form('review',['id'=>$tid]); ?>
                <label>Rate your pickup<select name="stars"><?php fk_options([5,4,3,2,1]); ?></select></label>
                <label>Public review<textarea name="message" required></textarea></label>
                <button class="outline">Submit review</button>
            </form>
        <?php endif; endif; ?>
    </div>
    <?php else: ?><p>Conversation unavailable.</p><?php endif; ?>
<?php else: ?>
<div class="narrow">
    <div class="row"><h1>My account</h1><a class="textlink" href="<?=esc_url(wp_logout_url(fk_url()))?>">Log out</a></div>
    <p><?=esc_html(wp_get_current_user()->display_name)?> · <?=$seller?'Farm seller':(current_user_can('manage_options')?'Administrator':'Buyer')?></p>
    <?php if(current_user_can('manage_options')): ?><a class="btn" href="<?=esc_url(admin_url('edit.php?post_type=fk_farm'))?>">Review farms in WordPress</a><?php endif; ?>
    <?php if(fk_value('updated')): ?><p class="notice"><?=fk_value('updated')==='hide'?'Listing hidden.':'Submitted for administrator review.'?></p><?php endif; ?>
    <h2>Bookings & messages</h2>
    <?php
    $threads=fk_posts('thread',['post_status'=>'private','order'=>'DESC','author'=>$uid]);
    if($seller) $threads=array_merge($threads,fk_posts('thread',['post_status'=>'private','order'=>'DESC','meta_key'=>'_fk_seller','meta_value'=>$uid]));
    if(!$threads) echo '<p>No conversations yet.</p>';
    foreach($threads as $conversation):
        $tid=$conversation->ID;
        $messages=get_post_meta($tid,'_fk_message');
        $last=end($messages);
        ?>
        <a class="row review" href="<?=esc_url(fk_url('account',['thread'=>$tid]))?>">
            <span><b><?=esc_html($conversation->post_title)?></b> · <?=esc_html(fk_meta($tid,'date'))?><br>
            <small><?=esc_html($last?wp_trim_words($last[0].' · '.$last[2],12):get_the_title(fk_meta($tid,'farm')))?></small></span>
            <b><?=esc_html(fk_meta($tid,'state'))?> <?=fk_icon('right',15)?></b>
        </a>
    <?php endforeach;
    if($seller && $farm=fk_farm($uid)): require __DIR__.'/seller.php';
    elseif(!$seller && !current_user_can('manage_options')): ?>
        <details <?=$as?'open':''?>><summary>Sell on Furrowkin</summary>
            <form class="stack" method="post"><?php fk_form('sell'); ?><label>Farm name<input name="farm" required></label><button class="btn">Create seller profile</button></form>
        </details>
    <?php endif; ?>
</div>
<?php endif; ?>
</div>
