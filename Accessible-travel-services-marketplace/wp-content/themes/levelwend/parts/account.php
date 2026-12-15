<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(lvw_query('return_id'));
    $as=lvw_query('role')==='provider'?'provider':'traveller';
    $listing=$return && get_post_type($return)==='lvw_service'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth" data-reveal>
    <img class="auth-mark" src="<?=esc_url(lvt_asset('mark.svg'))?>" width="56" height="56" alt="">
    <h1><?=$join?'Join Levelwend':'Log in to Levelwend'?></h1>
    <?php if($listing):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($listing->post_title)?></b>.</p><?php endif?>
    <form method="post" class="stack">
        <?php lvt_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented two">
            <label><input type="radio" name="role" value="traveller" <?php checked($as,'traveller')?>><span><?=lvt_icon('luggage',18)?>Book travel</span></label>
            <label><input type="radio" name="role" value="provider" <?php checked($as,'provider')?>><span><?=lvt_icon('hand-helping',18)?>Offer a service</span></label>
        </div></fieldset>
        <label>Your name<input name="your_name" autocomplete="name" required maxlength="45" placeholder="First name and last initial"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" aria-describedby="pw-help"':''?> required><?php if($join):?><span class="fine" id="pw-help">At least 10 characters.</span><?php endif?></label>
        <button class="btn sun wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgotten your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Levelwend?'?> <a class="text-link" href="<?=esc_url(lvw_url($join?'login':'join',['return_id'=>$return?:'']))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Providers add their insurance before listing, and every service is reviewed before it appears. Travellers can save an access profile that goes with every booking request.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$me=wp_get_current_user();
$is_provider=lvw_is_provider();
$tab=lvw_query('tab');
$current=absint(lvw_query('thread'));
$tabs=[''=>'Trips & messages','needs'=>'Access profile']+($is_provider?['services'=>'My services','profile'=>'Provider profile']:['provider'=>'Offer a service']);
if(!isset($tabs[$tab]))$tab='';
$saved=isset($_GET['saved']);
?>
<div class="wrap section account">
<div class="head"><h1>Hello, <?=esc_html($me->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=lvt_icon('log-out',17)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(lvw_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && lvw_unread_total($uid)):?><span class="count"><?=lvw_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=lvt_icon('circle-check',20)?><?=$tab==='profile'?'Welcome. Fill in your provider profile, then add your first service.':'Welcome. Save your access needs and they’ll go with every booking request you send.'?></p><?php endif?>

<?php if($tab==='services'):
    $edit=lvw_query('edit');
    $creds=(array)lvw_umeta($uid,'creds');
    $ready=lvw_umeta($uid,'business') && !empty($creds['insurance']);
    if($edit!=='' && $ready):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='lvw_service'))$p=null;
        $v=fn($k,$d='')=>$p?lvw_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?lvw_meta($p,$k):$d),true);
        $first=$v('cat',array_key_first(array_filter(LVW_CATS,fn($c,$k)=>lvw_can_list($uid,$k),ARRAY_FILTER_USE_BOTH)));
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(lvw_url('account',['tab'=>'services']))?>"><?=lvt_icon('arrow-left',17)?>My services</a>
    <h2><?=$p?'Edit service':'Add a service'?></h2>
    <p class="muted">Saving sends the service to a moderator, and it stays hidden until it’s approved. Changing any access detail removes the “Access checked” badge until a moderator checks it again.</p>
    <form method="post" enctype="multipart/form-data" class="stack" data-service-form>
        <?php lvt_nonce('service')?><input type="hidden" name="service" value="<?=(int)($p->ID??0)?>">
        <div class="pair">
            <label>Type of service<select name="category" data-unit-select>
            <?php foreach(LVW_CATS as $k=>[$label,$icon,$unit,$need]):$closed=!lvw_can_list($uid,$k);?><option value="<?=esc_attr($k)?>" data-unit="<?=esc_attr($unit)?>" <?php selected($k,$first)?> <?=$closed?'disabled':''?>><?=esc_html($label.' (per '.lvw_unit_word($unit).')'.($closed?', needs '.LVW_CREDS[$need][0]:''))?></option><?php endforeach?>
            </select></label>
            <label>Destination<select name="place"><?php foreach(LVW_PLACES as $k=>[$name]):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('place',lvw_umeta($uid,'base')))?>><?=esc_html($name)?></option><?php endforeach?></select></label>
        </div>
        <label>Title<input name="item_title" required maxlength="80" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Step-free garden flat with ceiling hoist"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="1500" placeholder="What travellers get, where, and who it suits"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <div class="pair">
            <label>Price in pounds, per <span data-unit-word>unit</span><input type="number" name="price" min="1" max="2000" step="0.5" required value="<?=esc_attr($v('price'))?>"></label>
            <label>How many <span data-cap-word>places</span><input type="number" name="cap" min="1" max="50" required value="<?=esc_attr($v('cap',1))?>"><span class="fine">Bookings can’t go above this on any day.</span></label>
        </div>
        <fieldset><legend>Days you’re available</legend><div class="checks days"><?php foreach(LVW_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d,LVW_DAYS))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
        <div class="pair" data-units="person">
            <label>Starts at<select name="start"><?php for($h=6;$h<=21;$h++):?><option value="<?=$h?>" <?php selected($h,(int)$v('start',10))?>><?=esc_html(lvw_hour_label($h))?></option><?php endfor?></select></label>
            <label>Length in minutes<input type="number" name="duration" min="30" max="600" step="15" value="<?=esc_attr($v('duration',120))?>"></label>
            <label>Largest group per booking<input type="number" name="max" min="1" max="12" value="<?=esc_attr($v('max',6))?>"></label>
        </div>
        <label data-units="night">Minimum stay in nights<input type="number" name="min_night" min="1" max="7" value="<?=esc_attr($v('min',1))?>"></label>
        <label data-units="hour">Minimum booking in hours<input type="number" name="min_hour" min="1" max="4" value="<?=esc_attr($v('min',2))?>"></label>

        <h3 class="form-h"><?=lvt_icon('ruler',20)?>Measured access details</h3>
        <p class="fine">Measure with a tape. Leave a box blank if it doesn’t apply. Travellers filter on these numbers.</p>
        <div class="pair">
            <label>Narrowest door or entry (cm)<input type="number" name="door_cm" min="50" max="250" value="<?=esc_attr($v('door_cm')?:'')?>" placeholder="92"></label>
            <label>Steps on the route<input type="number" name="steps" min="0" max="200" value="<?=esc_attr($v('steps',''))?>" placeholder="0 if step-free"></label>
            <label data-units="night">Bed height (cm)<input type="number" name="bed_cm" min="25" max="110" value="<?=esc_attr($v('bed_cm')?:'')?>" placeholder="52"></label>
            <label data-units="trip day person">Ramp, lift or user weight limit (kg)<input type="number" name="chair_kg" min="50" max="1000" value="<?=esc_attr($v('chair_kg')?:'')?>" placeholder="300"></label>
        </div>
        <label>Route and surface<input name="terrain" maxlength="160" value="<?=esc_attr($v('terrain'))?>" placeholder="Level paving from the drop-off bay, 25 m"></label>
        <fieldset><legend>Access features</legend><div class="checks"><?php foreach(LVW_FEATURES as $k=>[$label,$icon]):?><label class="check"><input type="checkbox" name="features[]" value="<?=esc_attr($k)?>" <?php checked($in('features',$k))?>><span><?=lvt_icon($icon,17)?><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
        <label>Access statement<textarea name="statement" rows="5" required minlength="40" maxlength="1500" placeholder="The route in, door widths, the bathroom, the bed, turning space, and anything else a traveller should know"><?=esc_textarea($v('statement'))?></textarea></label>
        <label>Might not suit everyone (optional)<textarea name="limits" rows="2" maxlength="600" placeholder="Be honest about slopes, cobbles, weight limits or what you can’t help with"><?=esc_textarea($v('limits'))?></textarea></label>
        <label>What’s included (optional)<input name="includes" maxlength="200" value="<?=esc_attr($v('includes'))?>" placeholder="Shower chair, bed rails, hoist slings on request"></label>
        <div class="private"><h3><?=lvt_icon('lock',19)?>Shared only after you confirm a booking</h3>
            <label>Address, meeting point or arrival notes<textarea name="meeting" rows="2" maxlength="300"><?=esc_textarea($v('meeting'))?></textarea></label></div>
        <label>Photo (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <button class="btn sun">Send for review</button>
    </form>
</section>
<?php else:
    $mine=lvw_provider_services($uid);?>
<?php if($saved):?><p class="notice ok" role="status"><?=lvt_icon('circle-check',20)?>Service sent for review. It appears once a moderator approves it.</p><?php endif?>
<?php if(!$ready):?><section class="panel empty"><h2>Add your provider profile first</h2><p>Travellers and moderators need your business name, base and insurance before your first service.</p><a class="btn sun" href="<?=esc_url(lvw_url('account',['tab'=>'profile']))?>">Fill in provider profile</a></section>
<?php else:?>
<div class="head"><h2>My services</h2><?php if(count($mine)<LVW_MAX_LISTINGS):?><a class="btn" href="<?=esc_url(lvw_url('account',['tab'=>'services','edit'=>'new']))?>"><?=lvt_icon('plus',19)?>Add a service</a><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><h2>List your first service</h2><p>Add a photo, your measurements, an access statement, your available days and a price. A moderator reviews new services, usually within a day.</p><a class="btn sun" href="<?=esc_url(lvw_url('account',['tab'=>'services','edit'=>'new']))?>">Add a service</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=lvw_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(lvw_media($p))?>" width="120" height="90" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3>
            <p class="muted"><?=esc_html(lvw_money(lvw_meta($p,'price')).' per '.lvt_unit($p).', '.lvw_meta($p,'cap').' '.LVW_UNITS[lvw_unit($p)][3].', '.lvw_place($p))?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if(lvw_meta($p,'access_checked')):?><span class="status s-live"><?=lvt_icon('badge-check',14)?>Access checked</span><?php endif?>
            <?php if($reason=lvw_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(lvw_url('account',['tab'=>'services','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)lvw_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this service? This can’t be undone."':''?>><?php lvt_nonce('service_state')?><input type="hidden" name="service" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;endif;

elseif($tab==='profile'):
    $creds=(array)lvw_umeta($uid,'creds');?>
<?php if($saved):?><p class="notice ok" role="status"><?=lvt_icon('circle-check',20)?>Profile saved.</p><?php endif?>
<?php if($note=lvw_umeta($uid,'creds_note')):?><p class="notice" role="status"><?=lvt_icon('info',20)?>Moderator note about your credentials: <?=esc_html($note)?></p><?php endif?>
<section class="panel">
    <h2>Provider profile</h2>
    <p class="muted">Travellers see this on your services and your <?php if(lvw_provider_services($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">provider page</a><?php else:?>provider page, once a service is live<?php endif?>. Only moderators see your credential numbers.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php lvt_nonce('profile')?>
        <div class="pair">
            <label>Business name<input name="business" required maxlength="60" value="<?=esc_attr(lvw_umeta($uid,'business'))?>" placeholder="Kennet Rise Stays"></label>
            <label>Your name<input name="your_name" required maxlength="45" value="<?=esc_attr($me->display_name)?>"></label>
            <label>Based in<select name="base"><?php foreach(LVW_PLACES as $k=>[$name]):?><option value="<?=esc_attr($k)?>" <?php selected($k,lvw_umeta($uid,'base'))?>><?=esc_html($name)?></option><?php endforeach?></select></label>
            <label>Usual reply time<select name="reply"><?php foreach(LVW_REPLY as $r):?><option value="<?=esc_attr($r)?>" <?php selected($r,lvw_umeta($uid,'reply'))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
            <label>Languages, including sign languages<input name="languages" maxlength="80" value="<?=esc_attr(lvw_umeta($uid,'languages'))?>" placeholder="English, British Sign Language"></label>
        </div>
        <label class="check switch"><input type="checkbox" name="led" value="1" <?php checked((bool)lvw_umeta($uid,'led'))?>><span><?=lvt_icon('heart-handshake',17)?>We’re a disabled-led business</span></label>
        <fieldset><legend>Credentials</legend>
            <p class="fine">Public liability insurance is required. Transfers also need a private hire operator licence, and travel assistants an enhanced DBS check. <?=lvw_verified($uid)?'Your credentials are checked. Changing them sends them back for checking.':'A moderator checks them before your services show “Credentials checked”.'?></p>
            <?php foreach(LVW_CREDS as $k=>[$label,$hint]):?><label><?=esc_html($label)?><?=$k==='insurance'?'':' (if you have one)'?><input name="cred_<?=esc_attr($k)?>" maxlength="80" value="<?=esc_attr($creds[$k]??'')?>" placeholder="<?=esc_attr($hint)?>" <?=$k==='insurance'?'required':''?>></label><?php endforeach?>
        </fieldset>
        <label>Your story<textarea name="story" rows="4" maxlength="900" placeholder="Who you are, what you offer and why"><?=esc_textarea(lvw_umeta($uid,'story'))?></textarea></label>
        <label>Photo of you, your team or your premises (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn sun">Save profile</button>
    </form>
</section>

<?php elseif($tab==='needs'):
    $needs=(array)lvw_umeta($uid,'needs');?>
<?php if($saved):?><p class="notice ok" role="status"><?=lvt_icon('circle-check',20)?>Access profile saved. It goes with every booking request you send.</p><?php endif?>
<section class="panel">
    <h2>Your access profile</h2>
    <p class="muted">Tick what you need. Services that don’t offer it are marked as you browse, and providers see your profile with each booking request, so you don’t have to explain it every time.</p>
    <form method="post" class="stack" data-needs-form>
        <?php lvt_nonce('needs')?>
        <fieldset><legend>I need</legend><div class="checks"><?php foreach(LVW_FEATURES as $k=>[$label,$icon]):?><label class="check"><input type="checkbox" name="needs[]" value="<?=esc_attr($k)?>" <?php checked(in_array($k,$needs,true))?>><span><?=lvt_icon($icon,17)?><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
        <label>Wheelchair or scooter width in cm (optional)<input type="number" name="width" min="40" max="120" value="<?=esc_attr(lvw_umeta($uid,'width')?:'')?>" placeholder="For example, 66"><span class="fine">Measure the widest point, usually the push rims.</span></label>
        <p class="row-actions"><button class="btn sun">Save profile</button><button class="btn line" name="apply" value="1">Save and show services that fit</button></p>
    </form>
</section>

<?php elseif($tab==='provider'):?>
<section class="panel">
    <h2>Offer a service on Levelwend</h2>
    <p class="muted">Turn this account into a provider account to list stays, transfers, tours, equipment, assistance or planning. You can still book other providers’ services.</p>
    <form method="post"><?php lvt_nonce('become_provider')?><button class="btn sun">Become a provider</button></form>
    <p><a class="text-link" href="<?=esc_url(lvw_url('list-your-service'))?>">How listing works<?=lvt_icon('arrow-right',17)?></a></p>
</section>

<?php elseif($current && lvw_access($thread=get_post($current),$uid)):
    $providing=(int)lvw_meta($thread,'provider')===$uid;
    $state=lvw_meta($thread,'state');
    $p=get_post($thread->post_parent);
    $transitions=lvw_transitions($thread,$providing);
    update_post_meta($current,'_lvw_seen_'.$uid,count(get_post_meta($current,'_lvw_message')));
    $other=$providing?(int)$thread->post_author:(int)lvw_meta($thread,'provider');
    $offer=lvw_meta($thread,'offer');
    $unit=$p?lvw_unit($p):'';
    $label=['Enquiry'=>is_array($offer)?'Offer sent':'Question'][$state]??$state;
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(lvw_url('account'))?>"><?=lvt_icon('arrow-left',17)?>All trips and messages</a>
    <div class="thread-head">
        <?php if($p):?><img src="<?=esc_url(lvw_media($p))?>" width="96" height="72" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$providing?'Traveller: '.esc_html(get_the_author_meta('display_name',$other)):'Provider: '.esc_html(lvw_business($other))?></p></div>
        <span class="status stamp s-<?=esc_attr(sanitize_title($label))?>"><?=esc_html($label)?></span>
    </div>
    <?php if(lvw_meta($thread,'kind')==='booking' && $p):?>
    <dl class="facts compact">
        <div><dt><?=in_array($unit,['night'],true)?'Check-in':'Date'?></dt><dd><?=esc_html(lvw_date_label(lvw_meta($thread,'date'),true))?><?=(int)lvw_meta($thread,'time')?', '.esc_html(lvw_hour_label(lvw_meta($thread,'time'))):''?></dd></div>
        <?php if(!in_array($unit,['trip','plan'],true)):?><div><dt><?=esc_html(LVW_UNITS[$unit][2])?></dt><dd><?=(int)lvw_meta($thread,'qty')?></dd></div><?php endif?>
        <div><dt>Total</dt><dd><?=esc_html(lvw_money(lvw_meta($thread,'total')))?>, paid to the provider directly</dd></div>
    </dl>
    <?php endif?>
    <?php if(!$providing && in_array($state,['Confirmed','Completed'],true) && $p && lvw_meta($p,'meeting')):?>
    <div class="private reveal"><h3><?=lvt_icon('key-round',19)?>Meeting point and arrival</h3><p><?=nl2br(esc_html(lvw_meta($p,'meeting')))?></p></div>
    <?php endif?>
    <?php if(!$providing && $state==='Enquiry' && is_array($offer) && $p):?>
    <div class="offer-card reveal">
        <h3><?=lvt_icon('receipt',20)?>Custom offer from <?=esc_html(lvw_business($other))?></h3>
        <p><?=esc_html(lvw_summary($p,$offer))?></p>
        <form method="post"><?php lvt_nonce('accept')?><input type="hidden" name="thread" value="<?=(int)$current?>"><button class="btn sun"><?=lvt_icon('circle-check',19)?>Accept and confirm</button></form>
    </div>
    <?php elseif(!$providing && $state==='Enquiry' && $p && $p->post_status==='publish'):?>
    <p><a class="btn line" href="<?=esc_url(get_permalink($p).'#book')?>">Request to book this service</a></p>
    <?php endif?>
    <?php if($providing && $state==='Enquiry' && $p):[$min,$max]=lvw_qty_range($p);?>
    <details class="offer-form" <?=is_array($offer)?'':'open'?>>
        <summary><?=lvt_icon('receipt',18)?><?=is_array($offer)?'Send a new offer':'Send a custom offer'?></summary>
        <form method="post" class="stack"><?php lvt_nonce('offer')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <div class="pair">
                <label>Date<input type="date" name="date" required min="<?=esc_attr(lvw_now()->modify('+1 day')->format('Y-m-d'))?>"></label>
                <?php if($min!==$max):?><label><?=esc_html(LVW_UNITS[$unit][2])?><input type="number" name="qty" min="<?=(int)$min?>" max="<?=(int)$max?>" value="<?=(int)$min?>"></label><?php endif?>
                <?php if(in_array($unit,['trip','hour','plan'],true)):?><label>Time<select name="time"><?php for($h=6;$h<=22;$h++):?><option value="<?=$h?>" <?php selected($h,10)?>><?=esc_html(lvw_hour_label($h))?></option><?php endfor?></select></label><?php endif?>
                <label>Total price (£)<input type="number" name="total" min="1" max="10000" step="0.5" required value="<?=esc_attr(lvw_total($p,$min))?>"></label>
            </div>
            <label>Note (optional)<input name="message" maxlength="300" placeholder="For example, 10% off for a week’s stay"></label>
            <button class="btn sun">Send offer</button>
            <p class="fine">The dates must be open and free. Places are held only when the traveller accepts.</p>
        </form>
    </details>
    <?php endif?>
    <?php if($transitions):?>
    <form class="actions" method="post"><?php lvt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <?php foreach($transitions as $value=>$text):?><button class="btn <?=in_array($value,['Confirmed','Completed'],true)?'sun':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined'],true)?'data-confirm="'.esc_attr($text).'?"':''?>><?=esc_html($text)?></button><?php endforeach?>
    </form>
    <?php endif?>
    <div class="messages">
    <?php foreach(get_post_meta($current,'_lvw_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php lvt_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=lvt_icon('send',18)?>Send</button></form>
    <?php if(!$providing && $state==='Completed'):?>
        <?php if(lvw_meta($thread,'review')):?><p class="muted">Thanks for your review. It appears on the service once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php lvt_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3>How was it?</h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>"><?=lvt_icon('star',28)?><span class="sr"><?=$n?> stars</span></label><?php endforeach?></fieldset>
            <fieldset><legend>Were the access details accurate?</legend><div class="segmented three">
                <?php foreach(LVW_ACCURACY as $k=>$l):?><label><input type="radio" name="accuracy" value="<?=esc_attr($k)?>" <?php checked($k,'yes')?>><span><?=esc_html($l)?></span></label><?php endforeach?>
            </div></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="What worked, and anything the access details missed"></textarea></label>
            <button class="btn sun">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=lvw_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><?=lvt_icon('luggage',34)?><h2>No trips or messages yet</h2><p><?=$is_provider?'Booking requests and questions from travellers appear here once a service is live.':'Find a service and request your dates, or ask the provider a question. Your conversation appears here.'?></p>
<a class="btn sun" href="<?=esc_url($is_provider?lvw_url('account',['tab'=>'services']):lvw_url('services'))?>"><?=$is_provider?'Manage my services':'Find services'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $id):
    $state=lvw_meta($id,'state');$n=lvw_unread($id,$uid);$t=get_post($id);$providing=(int)lvw_meta($id,'provider')===$uid;
    $label=$state==='Enquiry'?(is_array(lvw_meta($id,'offer'))?'Offer sent':'Question'):$state;?>
    <a class="thread-row <?=$n?'unread':''?>" href="<?=esc_url(lvw_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=$providing?'Traveller: '.esc_html(get_the_author_meta('display_name',$t->post_author)):'Provider: '.esc_html(lvw_business((int)lvw_meta($id,'provider')))?><?=lvw_meta($id,'date')?', '.esc_html(lvw_date_label(lvw_meta($id,'date'))):''?><?=lvw_meta($id,'total')!==''?', '.esc_html(lvw_money(lvw_meta($id,'total'))):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(sanitize_title($label))?>"><?=esc_html($label)?></span><?=lvt_icon('chevron-right',19)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
