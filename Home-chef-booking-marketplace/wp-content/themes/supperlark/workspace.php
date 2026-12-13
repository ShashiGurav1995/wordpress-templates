<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(slk_query('return_id'));
    $as_chef=slk_query('role')==='chef';
    $menu=$return && get_post_type($return)==='slk_menu'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <?php slt_brand('brand big')?>
    <h1><?=$join?'Create your Supperlark account':'Log in to Supperlark'?></h1>
    <?php if($menu):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($menu->post_title)?></b> to finish your booking.</p><?php endif?>
    <form method="post" class="stack">
        <?php slt_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php foreach(slk_context() as $k=>$v):?><input type="hidden" name="<?=esc_attr($k)?>" value="<?=esc_attr($v)?>"><?php endforeach?>
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented">
            <label><input type="radio" name="role" value="guest" <?php checked(!$as_chef)?>><span><?=slt_icon('utensils',17)?>Book a chef</span></label>
            <label><input type="radio" name="role" value="chef" <?php checked($as_chef)?>><span><?=slt_icon('chef-hat',17)?>Cook as a chef</span></label>
        </div></fieldset>
        <label>Your name<input name="name" autocomplete="name" required maxlength="60" placeholder="First name and last initial"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn go wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Supperlark?'?> <a class="text-link" href="<?=esc_url(slk_url($join?'login':'join',['return_id'=>$return?:'']+slk_context()))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Chefs can publish up to <?=SLK_MAX_MENUS?> menus. A moderator reviews every menu before it appears.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$is_chef=slk_is_chef();
$tab=slk_query('tab');
$current=absint(slk_query('thread'));
if(!$is_chef && in_array($tab,['menus','calendar','profile'],true))$tab='';
$tabs=['' => 'Bookings & messages']+($is_chef?['menus'=>'My menus','calendar'=>'Calendar','profile'=>'Chef profile']:[]);
$state_label=fn($s)=>['Enquiry'=>'Question','Offered'=>'Quote sent'][$s]??$s;
?>
<div class="wrap section account">
<div class="toolbar"><h1>Hi, <?=esc_html(wp_get_current_user()->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=slt_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(slk_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && slk_unread_total($uid)):?><span class="count"><?=slk_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['saved'])):?><p class="notice ok" role="status"><?=slt_icon('circle-check',18)?><?=$tab==='profile'?'Profile saved.':($tab==='menus' && slk_query('edit')==='new'?'Profile saved. Now add your first menu.':'Menu sent for review. It will appear once a moderator approves it.')?></p><?php endif?>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=slt_icon('chef-hat',18)?>Welcome to Supperlark. Start with your chef profile, then add your first menu.</p><?php endif?>

<?php if($tab==='menus'):
    $edit=slk_query('edit');
    if($edit!==''):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='slk_menu'))$p=null;
        $v=fn($k,$d='')=>$p?slk_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?slk_meta($p,$k):$d),true);
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(slk_url('account',['tab'=>'menus']))?>"><?=slt_icon('arrow-left',16)?>My menus</a>
    <h2><?=$p?'Edit menu':'Add a menu'?></h2>
    <p class="muted">Saving sends the menu to a moderator, and it stays hidden until approved. Guests share their address only after you accept a booking.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php slt_nonce('menu')?><input type="hidden" name="menu" value="<?=(int)($p->ID??0)?>">
        <label>Menu title<input name="title" required maxlength="70" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Handmade pasta supper for six"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="1500" placeholder="What guests can expect, what you bring and what you need from their kitchen"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <label>Courses, one per line<textarea name="dishes" rows="5" required maxlength="1500" placeholder="Burrata with peaches&#10;Tagliatelle with brown butter and sage"><?=esc_textarea($v('dishes'))?></textarea></label>
        <div class="pair">
            <label>Cuisine<select name="cuisine"><?php foreach(SLK_CUISINES as $c):?><option <?php selected($c,$v('cuisine'))?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label>Format<select name="format"><?php foreach(array_keys(SLK_FORMATS) as $f):?><option <?php selected($f,$v('format'))?>><?=esc_html($f)?></option><?php endforeach?></select></label>
            <label>Price per guest (USD)<input type="number" name="price" min="15" max="500" step="1" required value="<?=esc_attr($v('price'))?>" placeholder="75"></label>
            <label>Group price from <?=SLK_GROUP_FROM?> guests (optional)<input type="number" name="group_price" min="10" max="500" step="1" value="<?=esc_attr((float)$v('group_price')?:'')?>" placeholder="Leave empty for none"></label>
            <label>Minimum guests billed<input type="number" name="min_guests" min="1" max="<?=SLK_MAX_GUESTS?>" required value="<?=esc_attr($v('min_guests',2))?>"></label>
            <label>Maximum guests<input type="number" name="max_guests" min="1" max="<?=SLK_MAX_GUESTS?>" required value="<?=esc_attr($v('max_guests',10))?>"></label>
            <label>Number of courses<input type="number" name="courses" min="1" max="12" required value="<?=esc_attr($v('courses',4))?>"></label>
            <label>Hours in the guest’s home<input type="number" name="hours" min="1" max="8" step="0.5" required value="<?=esc_attr($v('hours',3))?>"></label>
            <label>Days’ notice you need<input type="number" name="lead" min="1" max="30" required value="<?=esc_attr($v('lead',3))?>"></label>
            <label>Cancellation<select name="policy"><?php foreach(SLK_POLICIES as $k=>$d):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('policy'))?>><?=esc_html($k.': '.lcfirst($d))?></option><?php endforeach?></select></label>
        </div>
        <fieldset><legend>Meals</legend><div class="checks"><?php foreach(SLK_SERVICES as $k=>$label):?><label class="check"><input type="checkbox" name="services[]" value="<?=esc_attr($k)?>" <?php checked($in('services',$k,['Dinner']))?>><span><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Days you cook</legend><div class="checks days"><?php foreach(SLK_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d,['Thu','Fri','Sat']))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Neighborhoods you travel to</legend><div class="checks"><?php foreach(SLK_AREAS as $a):?><label class="check"><input type="checkbox" name="areas[]" value="<?=esc_attr($a)?>" <?php checked($in('areas',$a))?>><span><?=esc_html($a)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Diets you can cook this menu for</legend><div class="checks"><?php foreach(SLK_DIETS as $d):?><label class="check"><input type="checkbox" name="diets[]" value="<?=esc_attr($d)?>" <?php checked($in('diets',$d))?>><span><?=esc_html($d)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Included in the price</legend><div class="checks"><?php foreach(SLK_INCLUDES as $a=>$icon):?><label class="check"><input type="checkbox" name="includes[]" value="<?=esc_attr($a)?>" <?php checked($in('includes',$a,['Groceries included','Kitchen cleanup']))?>><span><?=slt_icon($icon,16)?><?=esc_html($a)?></span></label><?php endforeach?></div></fieldset>
        <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked((bool)$v('instant'))?>><span>Allow instant book</span><small>Open dates are confirmed straight away, without waiting for you to accept.</small></label>
        <label>Photo of a dish from this menu (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <button class="btn go">Send for review</button>
    </form>
</section>
<?php else:
    $mine=slk_chef_menus($uid);?>
<div class="toolbar"><h2>My menus</h2><?php if(count($mine)<SLK_MAX_MENUS):?><a class="btn" href="<?=esc_url(slk_url('account',['tab'=>'menus','edit'=>'new']))?>"><?=slt_icon('plus',18)?>Add a menu</a><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><?=slt_icon('cooking-pot',40)?><h2>Add your first menu</h2><p>Add your courses, a photo, your price per guest and the dates you cook. A moderator reviews new menus, usually within a day.</p><a class="btn go" href="<?=esc_url(slk_url('account',['tab'=>'menus','edit'=>'new']))?>">Add a menu</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=slk_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(slk_media($p))?>" width="120" height="80" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3><p class="muted"><?=esc_html(slk_meta($p,'format').', '.slk_money(slk_meta($p,'price')).' per guest')?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=slk_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(slk_url('account',['tab'=>'menus','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)slk_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this menu? This can’t be undone."':''?>><?php slt_nonce('menu_state')?><input type="hidden" name="menu" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;

elseif($tab==='calendar'):
    $taken=slk_taken($uid);
    $rows=[];
    foreach(array_keys($taken) as $key){
        if(!preg_match('/_(\d{4}-\d{2}-\d{2})_(lunch|dinner)$/',$key,$m) || $m[1]<wp_date('Y-m-d'))continue;
        $rows[$m[1].$m[2]]=[$m[1],ucfirst($m[2]),get_option($key)];
    }
    ksort($rows);
?>
<section class="panel">
    <h2>Calendar</h2>
    <p class="muted">Block meals you can’t cook. Guests can’t request blocked or booked meals, and you can still send custom quotes for other dates.</p>
    <form method="post" class="inline-form">
        <?php slt_nonce('blocks')?>
        <label>Date<input type="date" name="date" required min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.SLK_HORIZON.' days')))?>"></label>
        <fieldset><legend>Meals</legend><div class="checks"><?php foreach(array_keys(SLK_SERVICES) as $s):?><label class="check"><input type="checkbox" name="services[]" value="<?=$s?>" checked><span><?=$s?></span></label><?php endforeach?></div></fieldset>
        <button class="btn" name="op" value="block"><?=slt_icon('lock',16)?>Block</button>
        <button class="btn line" name="op" value="unblock">Unblock</button>
    </form>
    <h3 class="spaced">Coming up</h3>
    <?php if(!$rows):?><p class="muted">No booked or blocked meals yet.</p><?php else:?>
    <ul class="cal-list">
    <?php foreach($rows as [$d,$s,$val]):$t=$val==='blocked'?null:get_post((int)$val);?>
        <li class="<?=$t?'booked':'blocked'?>"><b><?=esc_html(wp_date('D, M j',strtotime($d)))?></b><span><?=esc_html($s)?></span>
        <?php if($t):?><a class="text-link" href="<?=esc_url(slk_url('account',['thread'=>$t->ID]))?>">Booked: <?=esc_html(get_the_title($t->post_parent))?>, <?=(int)slk_meta($t,'guests')?> guests</a><?php else:?><span class="muted">Blocked</span><?php endif?></li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>

<?php elseif($tab==='profile'):
    $u=wp_get_current_user();?>
<section class="panel">
    <h2>Chef profile</h2>
    <p class="muted">Guests see this on your menus and on your <?php if(slk_chef_menus($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">public chef page</a><?php else:?>public chef page, once a menu is live<?php endif?>.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php slt_nonce('profile')?>
        <div class="pair">
            <label>Public name<input name="name" required maxlength="45" value="<?=esc_attr($u->display_name)?>"></label>
            <label>Usual reply time<select name="response"><?php foreach(['within an hour','within a few hours','within a day'] as $r):?><option <?php selected($r,get_user_meta($uid,'slk_response',true))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
            <label>Your specialty<input name="specialty" maxlength="80" value="<?=esc_attr(get_user_meta($uid,'slk_specialty',true))?>" placeholder="For example, Sichuan home cooking"></label>
            <label>Food handler or manager certificate<input name="cert" maxlength="80" value="<?=esc_attr(get_user_meta($uid,'slk_cert',true))?>" placeholder="For example, ServSafe Food Manager"></label>
        </div>
        <p class="fine"><?=slt_icon('badge-check',14)?><?=get_user_meta($uid,'slk_verified',true)?'A moderator checked your certificate. Changing it removes the check.':'A moderator can check your certificate when reviewing your menu. Keep a copy ready.'?></p>
        <label>About you<textarea name="bio" rows="4" maxlength="900" placeholder="Where you trained, what you love to cook, what guests can expect"><?=esc_textarea(get_user_meta($uid,'slk_bio',true))?></textarea></label>
        <label>Profile photo (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn go">Save profile</button>
    </form>
</section>

<?php elseif($current && slk_access($thread=get_post($current),$uid)):
    $cooking=(int)slk_meta($thread,'chef')===$uid;
    $state=slk_meta($thread,'state');
    $menu=get_post($thread->post_parent);
    $transitions=slk_transitions($state,$cooking,$thread);
    update_post_meta($current,'_slk_seen_'.$uid,count(get_post_meta($current,'_slk_message')));
    $other=$cooking?(int)$thread->post_author:(int)slk_meta($thread,'chef');
    $booked=in_array($state,['Confirmed','Completed'],true);
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(slk_url('account'))?>"><?=slt_icon('arrow-left',16)?>All conversations</a>
    <div class="thread-head">
        <?php if($menu):?><img src="<?=esc_url(slk_media($menu))?>" width="96" height="64" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$cooking?'Guest':'Chef'?>: <?=esc_html(get_the_author_meta('display_name',$other))?></p></div>
        <span class="status s-<?=esc_attr(strtolower($state))?>" data-status><?=esc_html($state_label($state))?></span>
    </div>
    <dl class="facts">
        <?php if(slk_meta($thread,'date') && slk_meta($thread,'service')):?><div><dt><?=$state==='Offered'?'Quoted meal':'Meal'?></dt><dd><?=esc_html(slk_meal_label($thread))?></dd></div>
        <?php if((float)slk_meta($thread,'total')):?><div><dt><?=$state==='Offered'?'Quote':'Estimated total'?></dt><dd><?=esc_html(slk_money(slk_meta($thread,'total')))?></dd></div><?php endif?>
        <?php else:?><div><dt>Guests</dt><dd><?=(int)slk_meta($thread,'guests')?></dd></div><?php endif?>
        <?php if(slk_meta($thread,'occasion')):?><div><dt>Occasion</dt><dd><?=esc_html(slk_meta($thread,'occasion'))?></dd></div><?php endif?>
        <?php if(slk_meta($thread,'dietary')):?><div><dt>Allergies and diets</dt><dd><?=esc_html(slk_meta($thread,'dietary'))?></dd></div><?php endif?>
    </dl>
    <?php if($cooking && $booked && slk_meta($thread,'address')):?>
    <div class="private unlock"><h3><?=slt_icon('key-round',18)?>Where you’re cooking</h3><p><?=nl2br(esc_html(slk_meta($thread,'address')))?></p></div>
    <?php elseif($cooking && !$booked && in_array($state,['Requested','Offered'],true)):?>
    <p class="hint"><?=slt_icon('lock',16)?>The guest’s address appears here once the booking is confirmed.</p>
    <?php endif?>

    <?php if(!$cooking && $state==='Offered'):?>
    <form class="quote-accept" method="post"><?php slt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <h3><?=slt_icon('receipt',18)?>You have a custom quote</h3>
        <p><?=esc_html(slk_meal_label($thread))?>, <b><?=esc_html(slk_money(slk_meta($thread,'total')))?></b> in total.</p>
        <?php if(!slk_meta($thread,'address')):?><label>Address where the chef will cook<textarea name="address" rows="2" maxlength="300" required></textarea><small class="muted"><?=slt_icon('lock',13)?>Shared with the chef when you accept.</small></label><?php endif?>
        <div class="actions"><button class="btn go" name="state" value="Confirmed">Accept quote and book</button><button class="btn line" name="state" value="Enquiry" formnovalidate data-confirm="Decline this quote?">Decline quote</button></div>
    </form>
    <?php elseif($transitions):?>
    <form class="actions" method="post"><?php slt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <?php foreach($transitions as $value=>$label):?><button class="btn <?=in_array($value,['Confirmed','Completed'],true)?'go':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined','Enquiry'],true)?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
    </form>
    <?php if($state==='Confirmed' && !$cooking && slk_late_cancel($thread)):?><p class="fine warn">This meal is inside the menu’s <?=esc_html(strtolower(slk_meta($menu,'policy')))?> cancellation window. Talk to the chef before cancelling.</p><?php endif?>
    <?php endif?>

    <?php if($cooking && in_array($state,['Enquiry','Declined'],true) && $menu):?>
    <details class="offer" <?=isset($_GET['quote'])?'open':''?>><summary><?=slt_icon('receipt',17)?>Send a custom quote</summary>
        <form method="post" class="stack"><?php slt_nonce('offer')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <div class="pair">
                <label>Date<input type="date" name="date" required min="<?=esc_attr(wp_date('Y-m-d',strtotime('+1 day')))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.SLK_HORIZON.' days')))?>" value="<?=esc_attr(slk_meta($thread,'date'))?>"></label>
                <label>Meal<?php slt_service_select('service',slk_meta($thread,'service')?:'Dinner')?></label>
                <label>Guests<input type="number" name="guests" min="1" max="<?=SLK_MAX_GUESTS?>" required value="<?=(int)slk_meta($thread,'guests')?:2?>"></label>
                <label>Total price (USD)<input type="number" name="total" min="15" step="1" required value="<?=esc_attr(slk_quote($menu,(int)slk_meta($thread,'guests')?:2)['total'])?>"></label>
            </div>
            <label>Note (optional)<textarea name="message" rows="2" maxlength="600" placeholder="What the quote covers, menu changes"></textarea></label>
            <button class="btn go">Send quote</button>
        </form>
    </details>
    <?php endif?>

    <div class="messages">
    <?php foreach(get_post_meta($current,'_slk_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php slt_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=slt_icon('send',17)?>Send</button></form>
    <?php if(!$cooking && $state==='Completed'):?>
        <?php if(slk_meta($thread,'review')):?><p class="muted">Thanks for your review. It appears on the menu once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php slt_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3>How was your meal?</h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=slt_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="How was the food, the timing and the cleanup?"></textarea></label>
            <button class="btn go">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=slk_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><?=slt_icon('message-circle',40)?><h2>No bookings yet</h2><p><?=$is_chef?'Requests and questions from guests appear here once a menu is live.':'Find a menu and send a request or a question. Your conversation with the chef appears here.'?></p>
<a class="btn go" href="<?=esc_url($is_chef?slk_url('account',['tab'=>'menus']):slk_url('chefs'))?>"><?=$is_chef?'Manage my menus':'Find a chef'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $i=>$id):
    $state=slk_meta($id,'state');$n=slk_unread($id,$uid);$t=get_post($id);$as_chef=(int)slk_meta($id,'chef')===$uid;?>
    <a class="thread-row <?=$n?'unread':''?>" style="--i:<?=(int)$i?>" href="<?=esc_url(slk_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=$as_chef?'Guest: '.esc_html(get_the_author_meta('display_name',$t->post_author)):'Chef: '.esc_html(get_the_author_meta('display_name',(int)slk_meta($id,'chef')))?><?=slk_meta($id,'service')?', '.esc_html(slk_meal_label($t)):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state_label($state))?></span><?=slt_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
