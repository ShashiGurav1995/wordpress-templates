<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(lwk_query('return_id'));
    $as=in_array(lwk_query('role'),['maker','shop'],true)?lwk_query('role'):'buyer';
    $listing=$return && get_post_type($return)==='lwk_item'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <img class="auth-mark" src="<?=esc_url(lwt_asset('mark.svg'))?>" width="54" height="60" alt="">
    <h1><?=$join?'Join Larderwick':'Log in to Larderwick'?></h1>
    <?php if($listing):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($listing->post_title)?></b>.</p><?php endif?>
    <form method="post" class="stack" data-join>
        <?php lwt_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented three">
            <label><input type="radio" name="role" value="buyer" <?php checked($as,'buyer')?>><span><?=lwt_icon('shopping-bag',17)?>Buy food</span></label>
            <label><input type="radio" name="role" value="shop" <?php checked($as,'shop')?>><span><?=lwt_icon('store',17)?>Buy for a business</span></label>
            <label><input type="radio" name="role" value="maker" <?php checked($as,'maker')?>><span><?=lwt_icon('chef-hat',17)?>Sell what I make</span></label>
        </div></fieldset>
        <label>Your name<input name="your_name" autocomplete="name" required maxlength="45" placeholder="First name and last initial"></label>
        <label data-role-only="shop" <?=$as==='shop'?'':'hidden'?>>Business name<input name="shop" maxlength="80" autocomplete="organization" placeholder="Shop, café or restaurant"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn beet wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Larderwick?'?> <a class="text-link" href="<?=esc_url(lwk_url($join?'login':'join',['return_id'=>$return?:'']))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Makers add their licence before listing, and every listing is reviewed before it appears. Business accounts see wholesale prices once verified.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$me=wp_get_current_user();
$is_maker=lwk_is_maker();
$tab=lwk_query('tab');
$current=absint(lwk_query('thread'));
$tabs=[''=>'Orders & messages']+($is_maker?['listings'=>'My listings','profile'=>'Maker profile']:[])+['shop'=>'Wholesale'];
if(!isset($tabs[$tab]))$tab='';
$saved=isset($_GET['saved']);
?>
<div class="wrap section account">
<div class="head"><h1>Hi, <?=esc_html($me->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=lwt_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(lwk_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && lwk_unread_total($uid)):?><span class="count"><?=lwk_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=lwt_icon('circle-check',18)?><?=$tab==='shop'?'Welcome. Your wholesale application is waiting for a moderator. You can order at retail prices meanwhile.':'Welcome. Fill in your maker profile, then add your first listing.'?></p><?php endif?>

<?php if($tab==='listings'):
    $edit=lwk_query('edit');
    $ready=lwk_umeta($uid,'kitchen') && lwk_umeta($uid,'licence');
    if($edit!=='' && $ready):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='lwk_item'))$p=null;
        $v=fn($k,$d='')=>$p?lwk_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?lwk_meta($p,$k):$d),true);
        $kind=$p?lwk_meta($p,'kind'):(lwk_query('kind')==='tasting'?'tasting':'product');
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(lwk_url('account',['tab'=>'listings']))?>"><?=lwt_icon('arrow-left',16)?>My listings</a>
    <h2><?=$p?'Edit listing':'Add a listing'?></h2>
    <p class="muted">Saving sends the listing to a moderator, and it stays hidden until it’s approved. Your licence is <b><?=esc_html(lwk_umeta($uid,'licence'))?></b>, so some categories may not be open to you.</p>
    <form method="post" enctype="multipart/form-data" class="stack" data-listing>
        <?php lwt_nonce('item')?><input type="hidden" name="item" value="<?=(int)($p->ID??0)?>">
        <fieldset><legend>What are you listing?</legend><div class="segmented">
            <label><input type="radio" name="kind" value="product" <?php checked($kind,'product')?> <?=$p?'disabled':''?>><span><?=lwt_icon('package',17)?>Food</span></label>
            <label><input type="radio" name="kind" value="tasting" <?php checked($kind,'tasting')?> <?=$p?'disabled':''?>><span><?=lwt_icon('users',17)?>Tasting or class</span></label>
        </div><?php if($p):?><input type="hidden" name="kind" value="<?=esc_attr($kind)?>"><?php endif?></fieldset>
        <label>Title<input name="item_title" required maxlength="70" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Low-sugar raspberry jam"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="1500" placeholder="How it’s made, what it tastes like, how to use it"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <div class="pair">
            <label>Category<select name="category"><?php $mine_licence=lwk_umeta($uid,'licence'); $first=$v('cat',array_key_first(array_filter(LWK_CATEGORIES,fn($c)=>!$c[2]||$c[2]===$mine_licence)));
                foreach(LWK_CATEGORIES as $k=>[$label,$icon,$need]): $closed=$need && $need!==$mine_licence;?><option value="<?=esc_attr($k)?>" <?php selected($k,$first)?> <?=$closed?'disabled':''?>><?=esc_html($label.($closed?' (needs '.$need.')':''))?></option><?php endforeach?></select></label>
            <label><span data-kind-label="product">Price per unit (USD)</span><span data-kind-label="tasting">Price per seat (USD)</span><input type="number" name="price" min="1" max="500" step="0.25" required value="<?=esc_attr($v('price'))?>"></label>
        </div>
        <div class="stack" data-kind="product">
            <div class="pair">
                <label>Pack<input name="unit" maxlength="40" value="<?=esc_attr($v('unit'))?>" placeholder="8 oz jar"></label>
                <label>Weight in ounces<input type="number" name="oz" min="0.5" max="400" step="0.5" value="<?=esc_attr($v('oz'))?>" placeholder="8"></label>
                <label>Batch number<input name="batch" maxlength="20" value="<?=esc_attr($v('batch'))?>" placeholder="R-32"></label>
                <label>Made on<input type="date" name="made" value="<?=esc_attr($v('made'))?>" max="<?=esc_attr(lwk_now()->format('Y-m-d'))?>"></label>
                <label>Units in this batch<input type="number" name="batch_size" min="1" max="2000" value="<?=esc_attr($v('batch_size'))?>"></label>
                <label>Keeps<input name="keeps" maxlength="80" value="<?=esc_attr($v('keeps'))?>" placeholder="12 months sealed"></label>
            </div>
            <p class="fine">A new batch number resets the units left to the batch size. Editing the same batch keeps what has already sold.</p>
            <label>Ingredients<textarea name="ingredients" rows="2" maxlength="600"><?=esc_textarea($v('ingredients'))?></textarea></label>
            <label>Allergens (leave blank if none)<input name="allergens" maxlength="160" value="<?=esc_attr($v('allergens'))?>" placeholder="Milk, wheat, tree nuts"></label>
            <fieldset><legend>How buyers can get it</legend><div class="checks"><?php foreach(LWK_FULFIL as $k=>[$label,$fee]):?><label class="check"><input type="checkbox" name="fulfil[]" value="<?=esc_attr($k)?>" <?php checked($in('fulfil',$k,['pickup']))?>><span><?=esc_html($label)?><?=$fee?' ('.lwk_money($fee).' to the buyer)':''?></span></label><?php endforeach?></div></fieldset>
            <div class="pair">
                <label>Wholesale price per unit (optional)<input type="number" name="wholesale" min="0" max="500" step="0.25" value="<?=esc_attr($v('wholesale')?:'')?>"></label>
                <label>Units per case<input type="number" name="case_qty" min="2" max="96" value="<?=esc_attr($v('case_qty')?:'')?>" placeholder="12"></label>
            </div>
        </div>
        <div class="stack" data-kind="tasting">
            <div class="pair">
                <label>Seats per session<input type="number" name="seats" min="1" max="30" value="<?=esc_attr($v('seats'))?>"></label>
                <label>Starts at<select name="start"><?php for($h=7;$h<=21;$h++):?><option value="<?=$h?>" <?php selected($h,(int)$v('start',11))?>><?=esc_html(lwk_hour_label($h))?></option><?php endfor?></select></label>
                <label>Length in minutes<input type="number" name="duration" min="30" max="300" step="15" value="<?=esc_attr($v('duration'))?>" placeholder="90"></label>
            </div>
            <fieldset><legend>Runs on</legend><div class="checks days"><?php foreach(LWK_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
            <label>What’s included<input name="includes" maxlength="200" value="<?=esc_attr($v('includes'))?>" placeholder="Five cheeses and a cider pairing"></label>
            <div class="private"><h3><?=lwt_icon('lock',18)?>Shared only after you confirm a booking</h3>
                <label>Address and arrival notes<textarea name="address" rows="2" maxlength="300"><?=esc_textarea($v('address'))?></textarea></label></div>
        </div>
        <fieldset><legend>Diet</legend><div class="checks"><?php foreach(LWK_DIETARY as $d):?><label class="check"><input type="checkbox" name="dietary[]" value="<?=esc_attr($d)?>" <?php checked($in('dietary',$d))?>><span><?=esc_html($d)?></span></label><?php endforeach?></div></fieldset>
        <label>Photo (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <button class="btn beet">Send for review</button>
    </form>
</section>
<?php else:
    $mine=lwk_maker_items($uid);?>
<?php if($saved):?><p class="notice ok" role="status"><?=lwt_icon('circle-check',18)?>Listing sent for review. It appears once a moderator approves it.</p><?php endif?>
<?php if(!$ready):?><section class="panel empty"><h2>Add your maker profile first</h2><p>Buyers and moderators need your kitchen name, town and licence before your first listing.</p><a class="btn beet" href="<?=esc_url(lwk_url('account',['tab'=>'profile']))?>">Fill in maker profile</a></section>
<?php else:?>
<div class="head"><h2>My listings</h2><?php if(count($mine)<LWK_MAX_LISTINGS):?><span class="row-actions"><a class="btn" href="<?=esc_url(lwk_url('account',['tab'=>'listings','edit'=>'new']))?>"><?=lwt_icon('plus',18)?>Add food</a><a class="btn line" href="<?=esc_url(lwk_url('account',['tab'=>'listings','edit'=>'new','kind'=>'tasting']))?>">Add a tasting</a></span><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><h2>List your first batch</h2><p>Add a photo, the ingredients, the batch size and a price. A moderator reviews new listings, usually within a day.</p><a class="btn beet" href="<?=esc_url(lwk_url('account',['tab'=>'listings','edit'=>'new']))?>">Add food</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=lwk_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(lwk_media($p))?>" width="120" height="90" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3>
            <p class="muted"><?=esc_html(lwk_is_tasting($p)?lwk_money(lwk_meta($p,'price')).' a seat, '.lwk_meta($p,'seats').' seats':lwk_money(lwk_meta($p,'price')).', '.lwk_left($p).' of '.lwk_meta($p,'batch_size').' left in batch '.lwk_meta($p,'batch'))?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=lwk_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(lwk_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)lwk_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this listing? This can’t be undone."':''?>><?php lwt_nonce('item_state')?><input type="hidden" name="item" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;endif;

elseif($tab==='profile'):
    $days=lwk_umeta($uid,'days');$days=is_array($days)?$days:[];?>
<?php if($saved):?><p class="notice ok" role="status"><?=lwt_icon('circle-check',18)?>Profile saved.</p><?php endif?>
<?php if($note=lwk_umeta($uid,'licence_note')):?><p class="notice" role="status"><?=lwt_icon('info',18)?>Moderator note about your licence: <?=esc_html($note)?></p><?php endif?>
<section class="panel">
    <h2>Maker profile</h2>
    <p class="muted">Buyers see this on your listings and your <?php if(lwk_maker_items($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">maker page</a><?php else:?>maker page, once a listing is live<?php endif?>. Your licence number is only shown to moderators.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php lwt_nonce('profile')?>
        <div class="pair">
            <label>Kitchen or business name<input name="kitchen" required maxlength="60" value="<?=esc_attr(lwk_umeta($uid,'kitchen'))?>" placeholder="Kettlewren Preserves"></label>
            <label>Your name<input name="your_name" required maxlength="45" value="<?=esc_attr($me->display_name)?>"></label>
            <label>Town<select name="town"><?php foreach(LWK_TOWNS as $t):?><option <?php selected($t,lwk_umeta($uid,'town'))?>><?=esc_html($t)?></option><?php endforeach?></select></label>
            <label>Usual reply time<select name="reply"><?php foreach(LWK_REPLY as $r):?><option <?php selected($r,lwk_umeta($uid,'reply'))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
            <label>Licence<select name="licence"><?php foreach(LWK_LICENCES as $l=>$d):?><option <?php selected($l,lwk_umeta($uid,'licence'))?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <label>Licence or registration number<input name="licence_no" required maxlength="40" value="<?=esc_attr(lwk_umeta($uid,'licence_no'))?>"></label>
        </div>
        <p class="fine"><?=lwk_umeta($uid,'verified')?lwt_icon('badge-check',15).'Licence checked. Changing the licence or number sends it back for checking.':'A moderator checks your licence before your listings show “Licence checked”.'?></p>
        <fieldset><legend>Pickup and delivery days</legend><div class="checks days"><?php foreach(LWK_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked(in_array($d,$days,true))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
        <label>Your story<textarea name="story" rows="4" maxlength="900" placeholder="Who you are, what you make and how"><?=esc_textarea(lwk_umeta($uid,'story'))?></textarea></label>
        <label>Photo of you or your kitchen (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn beet">Save profile</button>
    </form>
</section>

<?php elseif($tab==='shop'):
    $status=lwk_umeta($uid,'shop_status');?>
<?php if($saved):?><p class="notice ok" role="status"><?=lwt_icon('circle-check',18)?>Application sent. A moderator will verify your business, usually within a day.</p><?php endif?>
<section class="panel">
    <h2>Wholesale for your business</h2>
    <?php if($status==='verified'):?><p class="notice ok"><?=lwt_icon('badge-check',18)?><?=esc_html(lwk_umeta($uid,'shop'))?> is verified. Listings that offer cases show wholesale prices.</p>
    <?php elseif($status==='pending'):?><p class="muted">Your application for <b><?=esc_html(lwk_umeta($uid,'shop'))?></b> is waiting for a moderator. You can update it below.</p>
    <?php elseif($status==='declined'):?><p class="warn">Your application wasn’t approved: <?=esc_html(lwk_umeta($uid,'shop_note'))?>. Update your details and send it again.</p>
    <?php else:?><p class="muted">Shops, cafés, restaurants and caterers can order by the case at wholesale prices. Tell us about your business.</p><?php endif?>
    <?php if($status!=='verified'):?>
    <form method="post" class="stack">
        <?php lwt_nonce('shop')?>
        <div class="pair">
            <label>Business name<input name="shop" required maxlength="80" value="<?=esc_attr(lwk_umeta($uid,'shop'))?>"></label>
            <label>Type<select name="shop_type"><?php foreach(['Shop or grocer','Café or bakery','Restaurant','Caterer or events'] as $t):?><option <?php selected($t,lwk_umeta($uid,'shop_type'))?>><?=esc_html($t)?></option><?php endforeach?></select></label>
            <label>Town<input name="shop_town" required maxlength="60" value="<?=esc_attr(lwk_umeta($uid,'shop_town'))?>"></label>
            <label>Website or listing (optional)<input name="shop_site" type="url" maxlength="200" value="<?=esc_attr(lwk_umeta($uid,'shop_site'))?>" placeholder="https://"></label>
        </div>
        <button class="btn beet"><?=$status?'Update application':'Apply for wholesale'?></button>
    </form>
    <?php endif?>
</section>
<?php if(!$is_maker):?>
<section class="panel">
    <h2>Sell what you make</h2><p class="muted">Turn this account into a maker account to list your own food and tastings. You can still order from other makers.</p>
    <form method="post"><?php lwt_nonce('become_maker')?><button class="btn line">Start selling</button></form>
</section>
<?php endif?>

<?php elseif($current && lwk_access($thread=get_post($current),$uid)):
    $making=(int)lwk_meta($thread,'maker')===$uid;
    $state=lwk_meta($thread,'state');
    $kind=lwk_meta($thread,'kind');
    $item=get_post($thread->post_parent);
    $transitions=lwk_transitions($state,$making,$kind);
    update_post_meta($current,'_lwk_seen_'.$uid,count(get_post_meta($current,'_lwk_message')));
    $other=$making?(int)$thread->post_author:(int)lwk_meta($thread,'maker');
    $qty=(int)lwk_meta($thread,'qty');
    $case=(int)lwk_meta($thread,'case_qty');
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(lwk_url('account'))?>"><?=lwt_icon('arrow-left',16)?>All conversations</a>
    <div class="thread-head">
        <?php if($item):?><img src="<?=esc_url(lwk_media($item))?>" width="96" height="72" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$making?'Buyer: '.esc_html(get_the_author_meta('display_name',$other)).(lwk_umeta($other,'shop_status')==='verified'?', '.esc_html(lwk_umeta($other,'shop')):''):'Maker: '.esc_html(lwk_kitchen($other))?></p></div>
        <span class="status stamp s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span>
    </div>
    <?php if($kind!=='enquiry'):?>
    <dl class="facts compact">
        <div><dt><?=$kind==='booking'?'Seats':'Quantity'?></dt><dd><?=$qty?><?=$case?' case'.($qty>1?'s':'').' of '.$case:($kind==='booking'?'':' × '.esc_html($item?lwk_meta($item,'unit'):''))?></dd></div>
        <?php if(lwk_meta($thread,'date')):?><div><dt><?=$kind==='booking'?'Date':(lwk_meta($thread,'fulfil')==='pickup'?'Pickup day':'Delivery day')?></dt><dd><?=esc_html(lwk_date_label(lwk_meta($thread,'date')))?><?=$kind==='booking' && $item?', '.esc_html(lwk_hour_label(lwk_meta($item,'start'))):''?></dd></div><?php endif?>
        <?php if($kind==='order'):?><div><dt>Getting it</dt><dd><?=esc_html(LWK_FULFIL[lwk_meta($thread,'fulfil')][0]??'')?></dd></div><?php endif?>
        <div><dt>Total</dt><dd><?=esc_html(lwk_money(lwk_meta($thread,'total')))?><?=(float)lwk_meta($thread,'fee')?', including '.esc_html(lwk_money(lwk_meta($thread,'fee'))).' fee':''?>. Paid to the maker in person.</dd></div>
    </dl>
    <?php endif?>
    <?php if(!$making && $kind==='booking' && in_array($state,['Confirmed','Completed'],true) && $item):?>
    <div class="private reveal"><h3><?=lwt_icon('key-round',18)?>Address and arrival</h3><p><?=nl2br(esc_html(lwk_meta($item,'address')))?></p></div>
    <?php endif?>
    <?php if(!$making && $kind==='enquiry' && $item && $item->post_status==='publish'):?>
    <p><a class="btn line" href="<?=esc_url(get_permalink($item).'#order')?>"><?=lwk_is_tasting($item)?'Book this tasting':'Order this food'?></a></p>
    <?php endif?>
    <?php if($transitions):?>
    <form class="actions" method="post"><?php lwt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <?php foreach($transitions as $value=>$label):?><button class="btn <?=in_array($value,['Confirmed','Completed'],true)?'beet':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined'],true)?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
    </form>
    <?php endif?>
    <div class="messages">
    <?php foreach(get_post_meta($current,'_lwk_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php lwt_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=lwt_icon('send',17)?>Send</button></form>
    <?php if(!$making && $state==='Completed'):?>
        <?php if(lwk_meta($thread,'review')):?><p class="muted">Thanks for your review. It appears on the listing once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php lwt_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3><?=$kind==='booking'?'How was the session?':'How was the food?'?></h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=lwt_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="Taste, freshness, how pickup went"></textarea></label>
            <button class="btn beet">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=lwk_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><h2>No orders yet</h2><p><?=$is_maker?'Orders, bookings and questions from buyers appear here once a listing is live.':'Find something you like and send a request. Your conversation with the maker appears here.'?></p>
<a class="btn beet" href="<?=esc_url($is_maker?lwk_url('account',['tab'=>'listings']):lwk_url('shop'))?>"><?=$is_maker?'Manage my listings':'Shop small-batch food'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $id):
    $state=lwk_meta($id,'state');$n=lwk_unread($id,$uid);$t=get_post($id);$making=(int)lwk_meta($id,'maker')===$uid;?>
    <a class="thread-row <?=$n?'unread':''?>" href="<?=esc_url(lwk_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=$making?'Buyer: '.esc_html(get_the_author_meta('display_name',$t->post_author)):'Maker: '.esc_html(lwk_kitchen((int)lwk_meta($id,'maker')))?><?=lwk_meta($id,'date')?', '.esc_html(lwk_date_label(lwk_meta($id,'date'))):''?><?=lwk_meta($id,'total')!==''?', '.esc_html(lwk_money(lwk_meta($id,'total'))):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span><?=lwt_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
