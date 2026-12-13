<?php
defined('ABSPATH') || exit;
function kr_auth($join){
    $next=['next'=>kr_return(),'role'=>kr_get('role')];
    $open=get_option('users_can_register'); ?>
    <div class="panel narrow">
        <h1><?=$join?'Join Kitroam':'Welcome back'?></h1>
        <?php if($join&&!$open):?><p>Registration is currently closed.</p><?php else: ?>
        <form method="post" class="stack">
            <?php kr_fields($join?'join':'login');
            if($join):?>
            <div class="pair roles">
                <label><input type="radio" name="role" value="renter" <?php checked(kr_get('role')!=='owner');?>>Rent gear</label>
                <label><input type="radio" name="role" value="owner" <?php checked(kr_get('role'),'owner');?>>List gear</label>
            </div>
            <label>Display name<input required name="display" maxlength="70" autocomplete="name"></label>
            <?php endif; ?>
            <label>Email<input type="email" name="email" required autocomplete="email"></label>
            <label>Password<input type="password" name="password" required <?=$join?'minlength="10" placeholder="At least 10 characters" autocomplete="new-password"':'autocomplete="current-password"'?>></label>
            <button class="btn yellow"><?=$join?'Create account':'Log in'?></button>
        </form>
        <?php endif;?>
        <p><?=$join?'Already a member?':'New to Kitroam?'?> <a class="under" href="<?=esc_url(kr_url($join?'login':'join',$next))?>"><?=$join?'Log in':'Sign up'?></a></p>
        <?php if(!$join):?><a href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif;?>
    </div>
<?php }
function kr_profile($promote=false){
    $u=wp_get_current_user(); ?>
    <form method="post" class="stack panel narrow">
        <?php kr_fields('profile'); ?>
        <h2><?=$promote?'Become a gear owner':'Public profile'?></h2>
        <label>Display name<input required name="display" value="<?=esc_attr($u->display_name)?>"></label>
        <label>Location<input name="city" value="<?=esc_attr($u->kr_city)?>"></label>
        <label>About you<textarea name="bio" rows="5" maxlength="500"><?=esc_textarea($u->kr_bio)?></textarea></label>
        <?php if($promote):?><input type="hidden" name="owner" value="1"><?php endif;?>
        <button class="btn yellow"><?=$promote?'Enable listings':'Save profile'?></button>
    </form>
<?php }
function kr_new_listing(){
    if(!kr_owner()){kr_profile(true);return;} ?>
    <form method="post" class="stack panel narrow" enctype="multipart/form-data">
        <?php kr_fields('listing'); ?>
        <h1>List your gear</h1>
        <label>Brand and model<input name="title" required placeholder="Sony Alpha a7 IV" maxlength="110"></label>
        <div class="pair"><label>Category<select name="category"><?php foreach(KR_TYPES as $cat):?><option><?=$cat?></option><?php endforeach;?></select></label>
        <label>Daily rate ($)<input type="number" min="1" max="99999" name="price" required></label></div>
        <label>Pickup location<input required name="city" placeholder="Neighborhood, City, State" value="<?=esc_attr(wp_get_current_user()->kr_city)?>"></label>
        <label>What's included?<textarea required rows="5" name="description" placeholder="Condition, accessories and pickup details" maxlength="3000"></textarea></label>
        <label>Gear photo (JPG, PNG or WebP up to 5 MB)<input required type="file" accept="image/jpeg,image/png,image/webp" name="photo"></label>
        <button class="btn yellow">Submit for review</button>
    </form>
<?php }
function kr_account(){
    $uid=get_current_user_id(); $tab=kr_get('tab','inbox'); $thread=absint(kr_get('thread')); ?>
    <div class="row"><h1>My account</h1><a href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
    <div class="tabs">
        <?php foreach(['inbox'=>'Messages & bookings','listings'=>'My listings','profile'=>'Profile'] as $key=>$label):?>
            <a class="<?=$tab===$key?'current':''?>" href="<?=esc_url(kr_url('account',['tab'=>$key]))?>"><?=$label?></a>
        <?php endforeach;?>
    </div>
    <?php if($tab==='profile'){kr_profile();return;}
    if($tab==='listings'){
        $items=kr_posts('kr_gear',['author'=>$uid,'post_status'=>['publish','pending','draft']]); ?>
        <a class="btn black" href="<?=esc_url(kr_url('list-gear'))?>">List your gear <?=kr_icon('plus',18)?></a>
        <?php foreach($items as $p):?>
            <div class="line row">
                <?php if($p->post_status==='publish'):?><a class="under" href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a>
                <?php else:?><?=esc_html($p->post_title)?><?php endif;?>
                <strong><?=esc_html(get_post_status_object($p->post_status)->label)?></strong>
            </div>
        <?php endforeach;return;
    }
    if($thread){
        if(kr_member($thread,$uid))kr_conversation($thread,$uid);
        else echo '<p>Conversation unavailable.</p>';
        return;
    }
    $count=0;
    foreach(kr_posts('kr_thread') as $p):
        if(!kr_member($p->ID,$uid))continue;
        $count++; ?>
        <a class="line row" href="<?=esc_url(kr_url('account',['thread'=>$p->ID]))?>">
            <strong><?=esc_html(get_the_title(kr_meta($p->ID,'gear')))?></strong>
            <span><?=((int)$p->post_author===$uid)?'Renting':'Hosting'?> · <?=esc_html(kr_meta($p->ID,'state'))?> <?=kr_icon('chevron-right',16)?></span>
        </a>
    <?php endforeach;
    if(!$count):?><div class="empty"><h2>No conversations yet</h2><p>Enquiries and booking requests will appear here.</p><a class="btn yellow" href="<?=esc_url(kr_url('explore'))?>">Find gear</a></div><?php endif;
}
function kr_conversation($id,$uid){
    $owner=(int)kr_meta($id,'owner');
    $other=$owner===$uid?(int)get_post_field('post_author',$id):$owner;
    $state=kr_meta($id,'state'); $gear=kr_meta($id,'gear');
    $options=[];
    if($state==='Requested')$options=$owner===$uid?['Accepted'=>'Accept','Declined'=>'Decline']:['Cancelled'=>'Cancel request'];
    if($state==='Accepted'){
        if($owner===$uid&&kr_meta($id,'until')<=wp_date('Y-m-d'))$options['Returned']='Mark returned';
        $options['Cancelled']='Cancel booking';
    } ?>
    <div class="panel conversation">
        <div class="row"><h2><?=esc_html(get_the_title($gear))?></h2><b><?=esc_html($state)?></b></div>
        <p>With <?=esc_html(get_the_author_meta('display_name',$other))?></p>
        <?php if($state!=='Enquiry'):?>
        <p><?=esc_html(kr_meta($id,'from').' to '.kr_meta($id,'until'))?> · <?=(int)kr_meta($id,'days')?> day(s) · <strong>$<?=(int)kr_meta($id,'price')*(int)kr_meta($id,'days')?> at pickup</strong></p>
        <?php endif;?>
        <?php if($options):?><form method="post" class="actions"><?php kr_fields('state',$id);
        foreach($options as $key=>$label):?><button class="btn outline" name="state" value="<?=$key?>"><?=$label?></button><?php endforeach;?></form><?php endif;?>
        <?php foreach(get_post_meta($id,'_kr_message') as $m):?>
            <div class="review"><strong><?=$m['by']===$uid?'You':esc_html(get_the_author_meta('display_name',$m['by']))?></strong> <small><?=esc_html($m['at'])?></small><p><?=nl2br(esc_html($m['body']))?></p></div>
        <?php endforeach;?>
        <form class="stack" method="post"><?php kr_fields('reply',$id);?>
            <label>Message<textarea name="message" required maxlength="1600"></textarea></label>
            <button class="btn black">Send message</button>
        </form>
        <?php if($state==='Returned'&&$uid!==$owner&&!kr_meta($id,'review')):?>
        <form class="stack review" method="post"><?php kr_fields('review',$id);?>
            <label>Rating<select name="stars"><?php foreach(range(5,1) as $n):?><option value="<?=$n?>"><?=$n?> / 5</option><?php endforeach;?></select></label>
            <label>Review<textarea required name="message" maxlength="1200"></textarea></label>
            <button class="btn yellow">Submit review</button>
        </form>
        <?php endif;?>
    </div>
<?php }
