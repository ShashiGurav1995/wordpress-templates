<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(pkn_query('return_id'));
    $as_host=pkn_query('role')==='host';
    $listing=$return && get_post_type($return)==='pkn_charger'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <?php pkt_brand('brand big')?>
    <h1><?=$join?'Create your Wattperch account':'Log in to Wattperch'?></h1>
    <?php if($listing):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($listing->post_title)?></b> to finish your booking.</p><?php endif?>
    <form method="post" class="stack">
        <?php pkt_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented">
            <label><input type="radio" name="role" value="driver" <?php checked(!$as_host)?>><span><?=pkt_icon('car',17)?>Charge my car</span></label>
            <label><input type="radio" name="role" value="host" <?php checked($as_host)?>><span><?=pkt_icon('plug-zap',17)?>Share my charger</span></label>
        </div></fieldset>
        <label>Your name<input name="name" autocomplete="name" required maxlength="60" placeholder="First name and last initial"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn charge wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Wattperch?'?> <a class="text-link" href="<?=esc_url(pkn_url($join?'login':'join',['return_id'=>$return?:'']+pkn_context()))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Hosts can list up to 5 chargers. Every listing is reviewed before it appears.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$is_host=pkn_is_host();
$tab=pkn_query('tab');
$current=absint(pkn_query('thread'));
if(!$is_host && in_array($tab,['chargers','profile'],true))$tab='';
$tabs=['' => 'Bookings & messages']+($is_host?['chargers'=>'My chargers','profile'=>'Host profile']:[]);
?>
<div class="wrap section account">
<div class="toolbar"><h1>Hi, <?=esc_html(wp_get_current_user()->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=pkt_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(pkn_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && pkn_unread_total($uid)):?><span class="count"><?=pkn_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['saved'])):?><p class="notice ok" role="status"><?=pkt_icon('circle-check',18)?><?=$tab==='profile'?'Profile saved.':'Listing sent for review. It will appear once a moderator approves it.'?></p><?php endif?>

<?php if($tab==='chargers'):
    $edit=pkn_query('edit');
    if($edit!==''):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='pkn_charger'))$p=null;
        $v=fn($k,$d='')=>$p?pkn_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?pkn_meta($p,$k):$d),true);
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(pkn_url('account',['tab'=>'chargers']))?>"><?=pkt_icon('arrow-left',16)?>My chargers</a>
    <h2><?=$p?'Edit listing':'List a charger'?></h2>
    <p class="muted">Saving sends the listing to a moderator, and it stays hidden until approved. Drivers only see the street address after you confirm their booking.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php pkt_nonce('charger')?><input type="hidden" name="charger" value="<?=(int)($p->ID??0)?>">
        <label>Listing title<input name="title" required maxlength="70" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Covered driveway charger near Laurelhurst Park"></label>
        <label>Description<textarea name="about" rows="5" required maxlength="1500" placeholder="Where to park, how the cable reaches, what’s nearby"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <div class="pair">
            <label>Neighborhood<select name="area"><?php foreach(array_keys(PKN_AREAS) as $a):?><option <?php selected($a,$v('area'))?>><?=esc_html($a)?></option><?php endforeach?></select></label>
            <label>Parking<select name="access"><?php foreach(PKN_ACCESS as $a):?><option <?php selected($a,$v('access'))?>><?=esc_html($a)?></option><?php endforeach?></select></label>
            <label>Charger type<select name="level"><?php foreach(PKN_LEVELS as $l):?><option <?php selected($l,$v('level'))?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <label>Output in kW<input type="number" name="kw" min="1" max="350" step="0.1" required value="<?=esc_attr($v('kw'))?>" placeholder="7.2"></label>
            <label>Price per hour (USD)<input type="number" name="rate" min="0.5" max="99" step="0.25" required value="<?=esc_attr($v('rate'))?>" placeholder="3.50"></label>
            <label>Cancellation<select name="policy"><?php foreach(PKN_POLICIES as $k=>$d):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('policy'))?>><?=esc_html($k.': '.strtolower($d))?></option><?php endforeach?></select></label>
            <label>Opens at<select name="open"><?php for($h=0;$h<24;$h++):?><option value="<?=$h?>" <?php selected($h,(int)$v('open',7))?>><?=esc_html(pkn_hour_label($h))?></option><?php endfor?></select></label>
            <label>Closes at<select name="close"><?php for($h=1;$h<=24;$h++):?><option value="<?=$h?>" <?php selected($h,(int)$v('close',22))?>><?=esc_html(pkn_hour_label($h))?></option><?php endfor?></select></label>
        </div>
        <fieldset><legend>Connectors</legend><div class="checks"><?php foreach(PKN_CONNECTORS as $k=>$label):?><label class="check"><input type="checkbox" name="connectors[]" value="<?=esc_attr($k)?>" <?php checked($in('connectors',$k,['J1772']))?>><span><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Open days</legend><div class="checks days"><?php foreach(PKN_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d,PKN_DAYS))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Amenities</legend><div class="checks"><?php foreach(PKN_AMENITIES as $a=>$icon):?><label class="check"><input type="checkbox" name="amenities[]" value="<?=esc_attr($a)?>" <?php checked($in('amenities',$a))?>><span><?=pkt_icon($icon,17)?><?=esc_html($a)?></span></label><?php endforeach?></div></fieldset>
        <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked((bool)$v('instant'))?>><span>Allow instant booking</span><small>Free hours are confirmed straight away, without waiting for you to approve.</small></label>
        <label>Photo of the charger and parking spot (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <div class="private"><h3><?=pkt_icon('lock',18)?>Shared only after you confirm</h3>
            <label>Street address<textarea name="address" rows="2" required maxlength="300"><?=esc_textarea($v('address'))?></textarea></label>
            <label>Arrival notes<textarea name="arrival" rows="2" maxlength="600" placeholder="Gate code, where the cable hangs, which side to park"><?=esc_textarea($v('arrival'))?></textarea></label>
        </div>
        <button class="btn charge">Send for review</button>
    </form>
</section>
<?php else:
    $mine=pkn_host_chargers($uid);?>
<div class="toolbar"><h2>My chargers</h2><?php if(count($mine)<5):?><a class="btn" href="<?=esc_url(pkn_url('account',['tab'=>'chargers','edit'=>'new']))?>"><?=pkt_icon('plus',18)?>List a charger</a><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><h2>List your first charger</h2><p>Add a photo, your hours and an hourly price. A moderator reviews new listings, usually within a day.</p><a class="btn charge" href="<?=esc_url(pkn_url('account',['tab'=>'chargers','edit'=>'new']))?>">List a charger</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=pkn_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(pkn_media($p))?>" width="120" height="80" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3><p class="muted"><?=esc_html(pkt_spec($p).', '.pkn_money(pkn_meta($p,'rate')).' per hour')?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=pkn_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(pkn_url('account',['tab'=>'chargers','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)pkn_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this listing? This can’t be undone."':''?>><?php pkt_nonce('charger_state')?><input type="hidden" name="charger" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;

elseif($tab==='profile'):
    $u=wp_get_current_user();?>
<section class="panel">
    <h2>Host profile</h2>
    <p class="muted">Drivers see this on your listings and your <?php if(pkn_host_chargers($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">public host page</a><?php else:?>public host page, once a listing is live<?php endif?>.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php pkt_nonce('profile')?>
        <div class="pair">
            <label>Public name<input name="name" required maxlength="45" value="<?=esc_attr($u->display_name)?>"></label>
            <label>Usual reply time<select name="response"><?php foreach(['within an hour','within a few hours','within a day'] as $r):?><option <?php selected($r,get_user_meta($uid,'pkn_response',true))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
        </div>
        <label>About you<textarea name="bio" rows="4" maxlength="800" placeholder="Who you are and why you share your charger"><?=esc_textarea(get_user_meta($uid,'pkn_bio',true))?></textarea></label>
        <label>Profile photo (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn charge">Save profile</button>
    </form>
</section>

<?php elseif($current && pkn_access($thread=get_post($current),$uid)):
    $hosting=(int)pkn_meta($thread,'host')===$uid;
    $state=pkn_meta($thread,'state');
    $charger=get_post($thread->post_parent);
    $transitions=pkn_transitions($state,$hosting,$thread);
    update_post_meta($current,'_pkn_seen_'.$uid,count(get_post_meta($current,'_pkn_message')));
    $other=$hosting?(int)$thread->post_author:(int)pkn_meta($thread,'host');
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(pkn_url('account'))?>"><?=pkt_icon('arrow-left',16)?>All conversations</a>
    <div class="thread-head">
        <?php if($charger):?><img src="<?=esc_url(pkn_media($charger))?>" width="96" height="64" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$hosting?'Driver':'Host'?>: <?=esc_html(get_the_author_meta('display_name',$other))?></p></div>
        <span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span>
    </div>
    <dl class="facts">
        <?php if(pkn_meta($thread,'date')):?><div><dt>Session</dt><dd><?=esc_html(pkn_session_label($thread))?></dd></div>
        <div><dt>Total</dt><dd><?=esc_html(pkn_money(pkn_meta($thread,'total')))?> for <?=(int)pkn_meta($thread,'hours')?> hour<?=(int)pkn_meta($thread,'hours')>1?'s':''?></dd></div><?php endif?>
        <div><dt>Connector</dt><dd><?=esc_html(PKN_CONNECTORS[pkn_meta($thread,'connector')]??'')?></dd></div>
        <?php if(pkn_meta($thread,'vehicle')):?><div><dt>Car</dt><dd><?=esc_html(pkn_meta($thread,'vehicle'))?></dd></div><?php endif?>
    </dl>
    <?php if(!$hosting && in_array($state,['Confirmed','Completed'],true) && $charger):?>
    <div class="private reveal"><h3><?=pkt_icon('key-round',18)?>Address and arrival</h3><p><?=nl2br(esc_html(pkn_meta($charger,'address')))?></p><?php if(pkn_meta($charger,'arrival')):?><p><?=nl2br(esc_html(pkn_meta($charger,'arrival')))?></p><?php endif?></div>
    <?php endif?>
    <?php if(!$hosting && $state==='Enquiry' && $charger && $charger->post_status==='publish'):?>
    <p><a class="btn line" href="<?=esc_url(add_query_arg(urlencode_deep(['connector'=>pkn_meta($thread,'connector')]),get_permalink($charger)).'#book')?>">Book this charger</a></p>
    <?php endif?>
    <?php if($transitions):?>
    <form class="actions" method="post"><?php pkt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <?php foreach($transitions as $value=>$label):?><button class="btn <?=in_array($value,['Confirmed','Completed'],true)?'charge':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined'],true)?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
    </form>
    <?php endif?>
    <div class="messages">
    <?php foreach(get_post_meta($current,'_pkn_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php pkt_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=pkt_icon('send',17)?>Send</button></form>
    <?php if(!$hosting && $state==='Completed'):?>
        <?php if(pkn_meta($thread,'review')):?><p class="muted">Thanks for your review. It appears on the listing once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php pkt_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3>How was your session?</h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=pkt_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="Was the charger easy to find and use?"></textarea></label>
            <button class="btn charge">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=pkn_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><h2>No bookings yet</h2><p><?=$is_host?'Requests from drivers will appear here once a listing is live.':'Find a charger and send a request. Your conversation with the host will appear here.'?></p>
<a class="btn charge" href="<?=esc_url($is_host?pkn_url('account',['tab'=>'chargers']):pkn_url('chargers'))?>"><?=$is_host?'Manage my chargers':'Find a charger'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $id):
    $state=pkn_meta($id,'state');$n=pkn_unread($id,$uid);$t=get_post($id);?>
    <a class="thread-row <?=$n?'unread':''?>" href="<?=esc_url(pkn_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=(int)pkn_meta($id,'host')===$uid?'Driver: '.esc_html(get_the_author_meta('display_name',$t->post_author)):'Host: '.esc_html(get_the_author_meta('display_name',(int)pkn_meta($id,'host')))?><?=pkn_meta($id,'date')?', '.esc_html(pkn_session_label($t)):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span><?=pkt_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
