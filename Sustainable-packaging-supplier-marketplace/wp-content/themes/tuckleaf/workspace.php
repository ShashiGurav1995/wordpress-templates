<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(tkl_query('return_id'));
    $as=in_array(tkl_query('role'),['supplier','pro'],true)?tkl_query('role'):'buyer';
    $listing=$return && get_post_type($return)==='tkl_item'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <img class="auth-mark" src="<?=esc_url(tlt_asset('mark.svg'))?>" width="60" height="60" alt="">
    <h1><?=$join?'Join Tuckleaf':'Log in to Tuckleaf'?></h1>
    <?php if($listing):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($listing->post_title)?></b>.</p><?php endif?>
    <form method="post" class="stack" <?=$join?'data-join':''?>>
        <?php tlt_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented three">
            <label><input type="radio" name="role" value="buyer" <?php checked($as,'buyer')?>><span><?=tlt_icon('shopping-bag',17)?>Buy packaging</span></label>
            <label><input type="radio" name="role" value="supplier" <?php checked($as,'supplier')?>><span><?=tlt_icon('factory',17)?>Sell packaging</span></label>
            <label><input type="radio" name="role" value="pro" <?php checked($as,'pro')?>><span><?=tlt_icon('pen-tool',17)?>Offer services</span></label>
        </div></fieldset>
        <label>Your name<input name="your_name" autocomplete="name" required maxlength="45" placeholder="First name and last initial"></label>
        <label><span data-role-label="buyer">Brand or business (optional)</span><span data-role-label="supplier pro" hidden>Company or studio name</span><input name="business" maxlength="80" autocomplete="organization" placeholder="The brand you buy packaging for"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn signal wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Tuckleaf?'?> <a class="text-link" href="<?=esc_url(tkl_url($join?'login':'join',['return_id'=>$return?:'']))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Suppliers add their certificates before listing, and every listing is reviewed before it appears. Buying is free.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$me=wp_get_current_user();
$is_supplier=tkl_is_supplier();
$tab=tkl_query('tab');
$current=absint(tkl_query('thread'));
$tabs=[''=>'Orders & messages']+($is_supplier?['listings'=>'My listings','profile'=>'Supplier profile']:[])+['settings'=>'Settings'];
if(!isset($tabs[$tab]))$tab='';
$saved=isset($_GET['saved']);
$certs=tkl_certs($uid);
?>
<div class="wrap section account">
<div class="head"><h1>Hi, <?=esc_html($me->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=tlt_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(tkl_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && tkl_unread_total($uid)):?><span class="count"><?=tkl_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=tlt_icon('circle-check',18)?>Welcome. Fill in your supplier profile and certificates, then add your first listing.</p><?php endif?>

<?php if($tab==='listings'):
    $edit=tkl_query('edit');
    $ready=tkl_umeta($uid,'company') && tkl_umeta($uid,'state');
    if($edit!=='' && $ready):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='tkl_item'))$p=null;
        $v=fn($k,$d='')=>$p?tkl_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?tkl_meta($p,$k):$d),true);
        $kind=$p?tkl_meta($p,'kind'):(tkl_query('kind')==='service'?'service':'product');
        $tiers=$p?tkl_tiers($p):[];
        $sp=$v('sample_price','-1');
        $samples=(float)$sp<0?'none':((float)$sp?'paid':'free');
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(tkl_url('account',['tab'=>'listings']))?>"><?=tlt_icon('arrow-left',16)?>My listings</a>
    <h2><?=$p?'Edit listing':'Add a listing'?></h2>
    <p class="muted">Saving sends the listing to a moderator, and it stays hidden until it’s approved. Environmental claims unlock with the certificates on your profile: <b><?=esc_html($certs?implode(', ',$certs):'none yet')?></b>.</p>
    <form method="post" enctype="multipart/form-data" class="stack" data-listing>
        <?php tlt_nonce('item')?><input type="hidden" name="item" value="<?=(int)($p->ID??0)?>">
        <fieldset><legend>What are you listing?</legend><div class="segmented">
            <label><input type="radio" name="kind" value="product" <?php checked($kind,'product')?> <?=$p?'disabled':''?>><span><?=tlt_icon('package',17)?>Packaging</span></label>
            <label><input type="radio" name="kind" value="service" <?php checked($kind,'service')?> <?=$p?'disabled':''?>><span><?=tlt_icon('calendar',17)?>Bookable service</span></label>
        </div><?php if($p):?><input type="hidden" name="kind" value="<?=esc_attr($kind)?>"><?php endif?></fieldset>
        <label>Title<input name="item_title" required maxlength="80" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Recycled kraft mailer, 10 × 13 in"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="1500" placeholder="What it is, what it’s for, what makes it better"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <div class="stack" data-kind="product">
            <div class="pair">
                <label>Category<select name="category"><?php foreach(TKL_CATEGORIES as $k=>[$label]):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('cat'))?>><?=esc_html($label)?></option><?php endforeach?></select></label>
                <label>Main material<select name="material"><?php foreach(TKL_MATERIALS as $m):?><option <?php selected($m,$v('material'))?>><?=esc_html($m)?></option><?php endforeach?></select></label>
                <label>After use<select name="end"><?php foreach(TKL_END as $k=>[$label,$icon,$need]):$closed=$need && !in_array($need,$certs,true);?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('end','recyclable'))?> <?=$closed?'disabled':''?>><?=esc_html($label.($closed?' (needs '.$need.')':''))?></option><?php endforeach?></select></label>
                <label>Recycled content %<input type="number" name="recycled" min="0" max="100" value="<?=esc_attr($v('recycled','0'))?>"></label>
                <label>Size<input name="size" maxlength="60" value="<?=esc_attr($v('size'))?>" placeholder="10 × 13 in"></label>
                <label>One unit is a<input name="unit" maxlength="30" value="<?=esc_attr($v('unit'))?>" placeholder="mailer"></label>
            </div>
            <label class="check"><input type="checkbox" name="fsc" value="1" <?php checked((bool)$v('fsc'))?> <?=in_array(TKL_FSC,$certs,true)?'':'disabled'?>><span>FSC certified paper or board<?=in_array(TKL_FSC,$certs,true)?'':' (add your FSC Chain of Custody certificate to unlock)'?></span></label>
            <fieldset class="tiers"><legend>Price tiers</legend>
                <p class="fine">The first tier’s quantity is your minimum order. Each bigger tier needs a lower unit price, and every quantity must be whole cases.</p>
                <?php for($i=0;$i<4;$i++):?>
                <div class="tier-row"><label>From<input type="number" name="tier_qty[]" min="1" max="<?=TKL_MAX_UNITS?>" value="<?=esc_attr($tiers[$i][0]??'')?>" <?=$i?'':'required'?> inputmode="numeric" placeholder="<?=[100,500,1000,5000][$i]?>"></label><label>Unit price (USD)<input type="number" name="tier_price[]" min="0.01" max="500" step="0.001" value="<?=esc_attr($tiers[$i][1]??'')?>" <?=$i?'':'required'?> inputmode="decimal" placeholder="<?=['0.89','0.68','0.52','0.41'][$i]?>"></label></div>
                <?php endfor?>
            </fieldset>
            <div class="pair">
                <label>Units per case<input type="number" name="case_pack" min="1" max="5000" value="<?=esc_attr($v('case_pack','50'))?>"></label>
                <label>Units in stock<input type="number" name="stock" min="0" max="<?=TKL_MAX_UNITS?>" value="<?=esc_attr($p?tkl_left($p):'')?>"></label>
                <label>Lead time in working days<input type="number" name="lead" min="1" max="60" value="<?=esc_attr($v('lead','3'))?>"></label>
                <label>Parcel shipping fee an order (USD)<input type="number" name="ship_fee" min="0" max="500" step="0.01" value="<?=esc_attr($v('ship_fee','15'))?>"></label>
            </div>
            <input type="hidden" name="stock_was" value="<?=esc_attr($p?tkl_left($p):'')?>">
            <p class="fine">Units held by open orders are already taken out of stock. Change the number only when your real stock changes.</p>
            <fieldset><legend>Delivery</legend><div class="checks"><?php foreach(TKL_FULFIL as $k=>[$label]):?><label class="check"><input type="checkbox" name="fulfil[]" value="<?=esc_attr($k)?>" <?php checked($in('fulfil',$k,['parcel']))?>><span><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
            <div class="pair">
                <label class="check"><input type="checkbox" name="print" value="1" <?php checked((bool)$v('print'))?>><span>Offer custom print</span></label>
                <label>Print setup fee (USD)<input type="number" name="print_fee" min="0" max="2000" step="1" value="<?=esc_attr($v('print_fee')?:'')?>" placeholder="150"></label>
            </div>
            <fieldset><legend>Samples</legend><div class="segmented three">
                <label><input type="radio" name="samples" value="free" <?php checked($samples,'free')?>><span>Free</span></label>
                <label><input type="radio" name="samples" value="paid" <?php checked($samples,'paid')?>><span>Paid</span></label>
                <label><input type="radio" name="samples" value="none" <?php checked($samples,'none')?>><span>No samples</span></label>
            </div><label>Sample price including shipping (USD)<input type="number" name="sample_fee" min="1" max="100" step="0.5" value="<?=esc_attr($samples==='paid'?$sp:'')?>"></label></fieldset>
            <label>Footprint estimate, g CO₂e per unit (optional)<input type="number" name="co2" min="0" max="5000" value="<?=esc_attr($v('co2')?:'')?>"></label>
            <label>Specs, one per line (optional)<textarea name="specs" rows="3" maxlength="600" placeholder="32 ECT single-wall&#10;Water-based inks"><?=esc_textarea($v('specs'))?></textarea></label>
        </div>
        <div class="stack" data-kind="service">
            <div class="pair">
                <label>Service<select name="service_category"><?php foreach(TKL_SERVICES as $k=>[$label]):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('cat'))?>><?=esc_html($label)?></option><?php endforeach?></select></label>
                <label>Hourly rate (USD)<input type="number" name="rate" min="20" max="1000" step="5" value="<?=esc_attr($v('rate'))?>"></label>
                <label>Session length<select name="length"><?php for($h=1;$h<=4;$h++):?><option value="<?=$h?>" <?php selected($h,(int)$v('length',1))?>><?=$h?> hour<?=$h>1?'s':''?></option><?php endfor?></select></label>
            </div>
            <fieldset><legend>How you meet</legend><div class="checks"><?php foreach(TKL_MODES as $k=>$label):?><label class="check"><input type="checkbox" name="mode[]" value="<?=esc_attr($k)?>" <?php checked($in('mode',$k,['video']))?>><span><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
            <fieldset><legend>Days</legend><div class="checks days"><?php foreach(TKL_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
            <fieldset><legend>Start times (Eastern)</legend><div class="checks days"><?php for($h=7;$h<=19;$h++):?><label class="check"><input type="checkbox" name="starts[]" value="<?=$h?>" <?php checked(in_array($h,array_map('intval',(array)$v('starts',[])),true))?>><span><?=esc_html(tkl_hour_label($h))?></span></label><?php endfor?></div></fieldset>
            <label>What the buyer gets<input name="includes" maxlength="200" value="<?=esc_attr($v('includes'))?>" placeholder="A written plan with costs"></label>
            <div class="private"><h3><?=tlt_icon('lock',18)?>Shared only after you confirm a booking</h3>
                <label>Video link or address<textarea name="meet" rows="2" maxlength="300"><?=esc_textarea($v('meet'))?></textarea></label></div>
        </div>
        <label>Photo (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <button class="btn signal">Send for review</button>
    </form>
</section>
<?php else:
    $mine=tkl_supplier_items($uid);?>
<?php if($saved):?><p class="notice ok" role="status"><?=tlt_icon('circle-check',18)?>Listing sent for review. It appears once a moderator approves it.</p><?php endif?>
<?php if(!$ready):?><section class="panel empty"><h2>Add your supplier profile first</h2><p>Buyers and moderators need your company name, location and certificates before your first listing.</p><a class="btn signal" href="<?=esc_url(tkl_url('account',['tab'=>'profile']))?>">Fill in supplier profile</a></section>
<?php else:?>
<div class="head"><h2>My listings</h2><?php if(count($mine)<TKL_MAX_LISTINGS):?><span class="row-actions"><a class="btn" href="<?=esc_url(tkl_url('account',['tab'=>'listings','edit'=>'new']))?>"><?=tlt_icon('plus',18)?>Add packaging</a><a class="btn line" href="<?=esc_url(tkl_url('account',['tab'=>'listings','edit'=>'new','kind'=>'service']))?>">Add a service</a></span><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><h2>List your first product</h2><p>Add a photo, your price tiers, the case pack and lead time. A moderator reviews new listings, usually within a day.</p><a class="btn signal" href="<?=esc_url(tkl_url('account',['tab'=>'listings','edit'=>'new']))?>">Add packaging</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=tkl_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(tkl_media($p))?>" width="120" height="90" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3>
            <p class="muted"><?=esc_html(tkl_is_service($p)?tkl_money(tkl_meta($p,'rate')).' an hour, '.tkl_meta($p,'length').' h sessions':'From '.tlt_unit(tkl_best($p)).', minimum '.tkl_num(tkl_moq($p)).', '.tkl_num(tkl_left($p)).' in stock')?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=tkl_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(tkl_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)tkl_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this listing? This can’t be undone."':''?>><?php tlt_nonce('item_state')?><input type="hidden" name="item" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;endif;

elseif($tab==='profile'):
    $nos=tkl_umeta($uid,'cert_no');$nos=is_array($nos)?$nos:[];?>
<?php if($saved):?><p class="notice ok" role="status"><?=tlt_icon('circle-check',18)?>Profile saved.</p><?php endif?>
<?php if($note=tkl_umeta($uid,'cert_note')):?><p class="notice" role="status"><?=tlt_icon('info',18)?>Moderator note about your certificates: <?=esc_html($note)?></p><?php endif?>
<section class="panel">
    <h2>Supplier profile</h2>
    <p class="muted">Buyers see this on your listings and your <?php if(tkl_supplier_items($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">supplier page</a><?php else:?>supplier page, once a listing is live<?php endif?>. Certificate numbers are only shown to moderators.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php tlt_nonce('profile')?>
        <div class="pair">
            <label>Company or studio name<input name="company" required maxlength="60" value="<?=esc_attr(tkl_umeta($uid,'company'))?>"></label>
            <label>Your name<input name="your_name" required maxlength="45" value="<?=esc_attr($me->display_name)?>"></label>
            <label>City<input name="city" required maxlength="40" value="<?=esc_attr(tkl_umeta($uid,'city'))?>"></label>
            <label>State<select name="state"><?php foreach(array_keys(TKL_STATES) as $s):?><option <?php selected($s,tkl_umeta($uid,'state'))?>><?=esc_html($s)?></option><?php endforeach?></select></label>
            <label>Business type<select name="type"><?php foreach(TKL_TYPES as $t):?><option <?php selected($t,tkl_umeta($uid,'type'))?>><?=esc_html($t)?></option><?php endforeach?></select></label>
            <label>In business since<input type="number" name="since" min="1900" max="<?=esc_attr(wp_date('Y'))?>" required value="<?=esc_attr(tkl_umeta($uid,'since'))?>"></label>
            <label>Usual reply time<select name="reply"><?php foreach(TKL_REPLY as $r):?><option <?php selected($r,tkl_umeta($uid,'reply'))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
        </div>
        <fieldset class="certs"><legend>Certificates</legend>
            <p class="fine"><?=tkl_verified($uid)?tlt_icon('badge-check',15).'Certificates checked. Changing a certificate or number sends them back for checking.':'A moderator looks up each number in the certifier’s register before your listings show “Claims checked”.'?></p>
            <?php $i=0;foreach(TKL_CERTS as $c=>$desc):?>
            <div class="cert-row"><label class="check"><input type="checkbox" name="certs[]" value="<?=esc_attr($c)?>" <?php checked(in_array($c,$certs,true))?>><span><b><?=esc_html($c)?></b><small><?=esc_html($desc)?></small></span></label>
                <label class="sr" for="cn<?=$i?>">Number for <?=esc_html($c)?></label><input id="cn<?=$i?>" name="cert_no[]" maxlength="40" value="<?=esc_attr($nos[$c]??'')?>" placeholder="Certificate or licence number"></div>
            <?php $i++;endforeach?>
        </fieldset>
        <label>Your story<textarea name="story" rows="4" maxlength="900" placeholder="What you make, how, and for whom"><?=esc_textarea(tkl_umeta($uid,'story'))?></textarea></label>
        <label>Logo or photo (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn signal">Save profile</button>
    </form>
</section>

<?php elseif($tab==='settings'):?>
<?php if($saved):?><p class="notice ok" role="status"><?=tlt_icon('circle-check',18)?>Saved.</p><?php endif?>
<section class="panel">
    <h2>Your brand</h2>
    <p class="muted">Suppliers see this name on your requests, so they know which brand the packaging is for.</p>
    <form method="post" class="stack"><?php tlt_nonce('brand')?>
        <label>Brand or business name<input name="brand" maxlength="80" value="<?=esc_attr(tkl_umeta($uid,'brand'))?>"></label>
        <button class="btn line">Save</button>
    </form>
</section>
<?php if(!$is_supplier && tkl_role('buyer')):?>
<section class="panel">
    <h2>Sell on Tuckleaf</h2><p class="muted">Turn this account into a supplier account to list packaging or bookable services. You can still buy from other suppliers.</p>
    <form method="post"><?php tlt_nonce('become_supplier')?><button class="btn line">Start selling</button></form>
</section>
<?php endif?>

<?php elseif($current && tkl_access($thread=get_post($current),$uid)):
    $selling=(int)tkl_meta($thread,'supplier')===$uid;
    $state=tkl_meta($thread,'state');
    $kind=tkl_meta($thread,'kind');
    $item=get_post($thread->post_parent);
    $transitions=tkl_transitions($state,$selling,$kind);
    update_post_meta($current,'_tkl_seen_'.$uid,count(get_post_meta($current,'_tkl_message')));
    $other=$selling?(int)$thread->post_author:(int)tkl_meta($thread,'supplier');
    $qty=(int)tkl_meta($thread,'qty');
    $who=$selling?(tkl_umeta($other,'brand')?:get_the_author_meta('display_name',$other)):tkl_company($other);
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(tkl_url('account'))?>"><?=tlt_icon('arrow-left',16)?>All conversations</a>
    <div class="thread-head">
        <?php if($item):?><img src="<?=esc_url(tkl_media($item))?>" width="96" height="72" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$selling?'Buyer: ':'Supplier: '?><?=esc_html($who)?> · <?=esc_html(['order'=>'Order','sample'=>'Sample request','booking'=>'Booking','enquiry'=>'Question'][$kind]??'')?></p></div>
        <span class="status stamp s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span>
    </div>
    <?php if($kind==='order'):?>
    <dl class="facts compact">
        <div><dt>Quantity</dt><dd><?=esc_html(tkl_num($qty))?> × <?=esc_html(tlt_unit(tkl_meta($thread,'unit_price')))?></dd></div>
        <?php if((float)tkl_meta($thread,'print_fee')):?><div><dt>Custom print</dt><dd><?=esc_html(tkl_money(tkl_meta($thread,'print_fee'),true))?> setup</dd></div><?php endif?>
        <div><dt>Delivery</dt><dd><?=esc_html(TKL_FULFIL[tkl_meta($thread,'fulfil')][0]??'')?><?=(float)tkl_meta($thread,'fee')?', '.esc_html(tkl_money(tkl_meta($thread,'fee'),true)):''?></dd></div>
        <div><dt>Ships by</dt><dd><?=esc_html(tkl_date_label(tkl_meta($thread,'ship_by')))?></dd></div>
        <?php if(tkl_meta($thread,'tracking')):?><div><dt>Tracking</dt><dd><?=esc_html(tkl_meta($thread,'tracking'))?></dd></div><?php endif?>
        <div><dt>Total</dt><dd><b><?=esc_html(tkl_money(tkl_meta($thread,'total'),true))?></b>. The supplier invoices you directly.</dd></div>
    </dl>
    <?php elseif($kind==='booking'):?>
    <dl class="facts compact">
        <div><dt>When</dt><dd><?=esc_html(tkl_date_label(tkl_meta($thread,'date')).', '.tkl_hour_label(tkl_meta($thread,'hour')).' to '.tkl_hour_label((int)tkl_meta($thread,'hour')+(int)tkl_meta($thread,'hours')))?> Eastern</dd></div>
        <div><dt>How</dt><dd><?=esc_html(TKL_MODES[tkl_meta($thread,'meet_mode')]??'')?></dd></div>
        <div><dt>Total</dt><dd><b><?=esc_html(tkl_money(tkl_meta($thread,'total')))?></b> for <?=(int)tkl_meta($thread,'hours')?> h. The pro invoices you.</dd></div>
    </dl>
    <?php if(!$selling && in_array($state,['Confirmed','Completed'],true) && $item):?>
    <div class="private reveal"><h3><?=tlt_icon('key-round',18)?>Meeting details</h3><p><?=nl2br(esc_html(tkl_meta($item,'meet')))?></p></div>
    <?php endif?>
    <?php elseif($kind==='sample'):?>
    <dl class="facts compact"><div><dt>Sample</dt><dd>One <?=esc_html($item?tkl_meta($item,'unit'):'unit')?>, <?=(float)tkl_meta($thread,'total')?esc_html(tkl_money(tkl_meta($thread,'total'),true)).' including shipping':'free'?></dd></div>
    <?php if(tkl_meta($thread,'tracking')):?><div><dt>Tracking</dt><dd><?=esc_html(tkl_meta($thread,'tracking'))?></dd></div><?php endif?></dl>
    <?php endif?>
    <?php if(!$selling && in_array($kind,['enquiry','sample'],true) && $item && $item->post_status==='publish'):?>
    <p><a class="btn line" href="<?=esc_url(get_permalink($item).'#order')?>"><?=tkl_is_service($item)?'Book this service':'Order this item'?></a></p>
    <?php endif?>
    <?php if($transitions):?>
    <form class="actions" method="post"><?php tlt_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <?php if(isset($transitions['Shipped'])):?><label class="tracking">Tracking number (optional)<input name="tracking" maxlength="80" placeholder="Carrier and number"></label><?php endif?>
        <?php foreach($transitions as $value=>$label):?><button class="btn <?=in_array($value,['Confirmed','Completed','Shipped'],true)?'signal':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined'],true)?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
    </form>
    <?php endif?>
    <div class="messages">
    <?php foreach(get_post_meta($current,'_tkl_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php tlt_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=tlt_icon('send',17)?>Send</button></form>
    <?php if(!$selling && $state==='Completed'):?>
        <?php if(tkl_meta($thread,'review')):?><p class="muted">Thanks for your review. It appears on the listing once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php tlt_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3><?=$kind==='booking'?'How was the session?':'How was the packaging?'?></h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=tlt_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="<?=$kind==='booking'?'What you got out of it, would you book again':'Quality, fit, how it shipped'?>"></textarea></label>
            <button class="btn signal">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=tkl_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><h2>No orders yet</h2><p><?=$is_supplier?'Orders, samples, bookings and questions from buyers appear here once a listing is live.':'Find packaging you like and request a sample or an order. Your conversation with the supplier appears here.'?></p>
<a class="btn signal" href="<?=esc_url($is_supplier?tkl_url('account',['tab'=>'listings']):tkl_url('shop'))?>"><?=$is_supplier?'Manage my listings':'Shop packaging'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $id):
    $state=tkl_meta($id,'state');$n=tkl_unread($id,$uid);$t=get_post($id);$selling=(int)tkl_meta($id,'supplier')===$uid;$k=tkl_meta($id,'kind');?>
    <a class="thread-row <?=$n?'unread':''?>" href="<?=esc_url(tkl_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=esc_html(['order'=>'Order','sample'=>'Sample','booking'=>'Booking','enquiry'=>'Question'][$k]??'')?> · <?=$selling?'Buyer: '.esc_html(tkl_umeta((int)$t->post_author,'brand')?:get_the_author_meta('display_name',$t->post_author)):'Supplier: '.esc_html(tkl_company((int)tkl_meta($id,'supplier')))?><?=$k==='order'?' · '.esc_html(tkl_num(tkl_meta($id,'qty'))).' units':''?><?=tkl_meta($id,'date')?' · '.esc_html(tkl_date_label(tkl_meta($id,'date'))):''?><?=tkl_meta($id,'total')!==''&&(float)tkl_meta($id,'total')?' · '.esc_html(tkl_money(tkl_meta($id,'total'))):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span><?=tlt_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
