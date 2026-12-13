<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(bcl_query('return_id'));
    $as_tech=bcl_query('role')==='tech';
    $svc=$return && get_post_type($return)==='bcl_service'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <?php bct_brand('brand big')?>
    <h1><?=$join?'Create your Benchcall account':'Log in to Benchcall'?></h1>
    <?php if($svc):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($svc->post_title)?></b> to finish your booking.</p><?php endif?>
    <form method="post" class="stack">
        <?php bct_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php foreach(bcl_context() as $k=>$v):?><input type="hidden" name="<?=esc_attr($k)?>" value="<?=esc_attr($v)?>"><?php endforeach?>
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented">
            <label><input type="radio" name="role" value="customer" <?php checked(!$as_tech)?>><span><?=bct_icon('house',17)?>Get something fixed</span></label>
            <label><input type="radio" name="role" value="tech" <?php checked($as_tech)?>><span><?=bct_icon('wrench',17)?>Fix as a technician</span></label>
        </div></fieldset>
        <label>Your name<input name="your_name" autocomplete="name" required maxlength="60" placeholder="First name and last initial"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <?php $t=time();?><input type="hidden" name="loaded" value="<?=$t.'-'.substr(wp_hash('bcl_join'.$t),0,12)?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn go wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Benchcall?'?> <a class="text-link" href="<?=esc_url(bcl_url($join?'login':'join',['return_id'=>$return?:'']+bcl_context()))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Technicians can publish up to <?=BCL_MAX_SERVICES?> repair listings. A moderator reviews every listing before it appears.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$is_tech=bcl_is_tech();
$tab=bcl_query('tab');
$current=absint(bcl_query('job'));
if(!$is_tech && in_array($tab,['listings','calendar','profile'],true))$tab='';
$tabs=['' => 'Jobs & messages']+($is_tech?['listings'=>'My listings','calendar'=>'Calendar','profile'=>'Technician profile']:[]);
$state_label=fn($s)=>['Enquiry'=>'Question','Offered'=>'Quote sent','Repaired'=>'Check the fix'][$s]??$s;
?>
<div class="wrap section account">
<div class="toolbar"><h1>Hi, <?=esc_html(wp_get_current_user()->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=bct_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(bcl_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && bcl_unread_total($uid)):?><span class="count"><?=bcl_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['saved'])):?><p class="notice ok" role="status"><?=bct_icon('circle-check',18)?><?=$tab==='profile'?'Profile saved.':($tab==='listings' && bcl_query('edit')==='new'?'Profile saved. Now add your first repair listing.':'Listing sent for review. It will appear once a moderator approves it.')?></p><?php endif?>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=bct_icon('wrench',18)?>Welcome to Benchcall. Start with your technician profile, then add your first listing.</p><?php endif?>

<?php if($tab==='listings'):
    $edit=bcl_query('edit');
    if($edit!==''):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='bcl_service'))$p=null;
        $v=fn($k,$d='')=>$p?bcl_meta($p,$k):$d;
        $in=fn($k,$opt,$d=[])=>in_array($opt,(array)($p?bcl_meta($p,$k):$d),true);
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(bcl_url('account',['tab'=>'listings']))?>"><?=bct_icon('arrow-left',16)?>My listings</a>
    <h2><?=$p?'Edit listing':'Add a repair listing'?></h2>
    <p class="muted">Saving sends the listing to a moderator, and it stays hidden until approved. Customers share their address only after you accept a job.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php bct_nonce('listing')?><input type="hidden" name="service" value="<?=(int)($p->ID??0)?>">
        <label>Listing title<input name="item_title" required maxlength="80" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Same-day phone screen replacement"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="1500" placeholder="What you fix, how you work and what customers should have ready"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <label>Repairs covered, one per line<textarea name="fixes" rows="5" required maxlength="1500" placeholder="Screen replacement&#10;Battery replacement"><?=esc_textarea($v('fixes'))?></textarea></label>
        <div class="pair">
            <label>Category<select name="category"><?php foreach(array_keys(BCL_CATEGORIES) as $c):?><option <?php selected($c,$v('category'))?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label>Price per device (USD)<input type="number" name="price" min="10" max="2000" step="1" required value="<?=esc_attr($v('price'))?>" placeholder="99"></label>
            <label>Multi-device price from <?=BCL_MULTI_FROM?> devices (optional)<input type="number" name="multi_price" min="5" max="2000" step="1" value="<?=esc_attr((float)$v('multi_price')?:'')?>" placeholder="Leave empty for none"></label>
            <label>Callout fee for visits and pickups<input type="number" name="callout" min="0" max="150" step="1" required value="<?=esc_attr($v('callout',0))?>"></label>
            <label>Most devices per job<input type="number" name="max_items" min="1" max="<?=BCL_MAX_ITEMS?>" required value="<?=esc_attr($v('max_items',3))?>"></label>
            <label>Typical hours per device<input type="number" name="hours" min="0.5" max="8" step="0.5" required value="<?=esc_attr($v('hours',1))?>"></label>
            <label>Days’ notice you need (0 for same day)<input type="number" name="lead" min="0" max="14" required value="<?=esc_attr($v('lead',1))?>"></label>
            <label>Repair warranty<select name="warranty"><?php foreach(BCL_WARRANTIES as $w):?><option value="<?=$w?>" <?php selected($w,(int)$v('warranty',90))?>><?=$w?> days</option><?php endforeach?></select></label>
            <label>Cancellation<select name="policy"><?php foreach(BCL_POLICIES as $k=>$d):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('policy'))?>><?=esc_html($k.': '.lcfirst($d))?></option><?php endforeach?></select></label>
        </div>
        <fieldset><legend>How you repair</legend><div class="checks"><?php foreach(BCL_MODES as $k=>$icon):?><label class="check"><input type="checkbox" name="modes[]" value="<?=esc_attr($k)?>" <?php checked($in('modes',$k,['Drop-off at the bench']))?>><span><?=bct_icon($icon,16)?><?=esc_html($k)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Time windows</legend><div class="checks"><?php foreach(BCL_WINDOWS as $k=>[$h,$label]):?><label class="check"><input type="checkbox" name="windows[]" value="<?=esc_attr($k)?>" <?php checked($in('windows',$k,['Morning','Afternoon']))?>><span><?=esc_html($label)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Days you work</legend><div class="checks days"><?php foreach(BCL_DAYS as $d):?><label class="check"><input type="checkbox" name="days[]" value="<?=$d?>" <?php checked($in('days',$d,['Mon','Tue','Wed','Thu','Fri']))?>><span><?=$d?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Neighborhoods you cover</legend><div class="checks"><?php foreach(BCL_AREAS as $a):?><label class="check"><input type="checkbox" name="areas[]" value="<?=esc_attr($a)?>" <?php checked($in('areas',$a))?>><span><?=esc_html($a)?></span></label><?php endforeach?></div></fieldset>
        <fieldset><legend>Included in the price</legend><div class="checks"><?php foreach(BCL_INCLUDES as $a=>$icon):?><label class="check"><input type="checkbox" name="includes[]" value="<?=esc_attr($a)?>" <?php checked($in('includes',$a,['Free diagnosis']))?>><span><?=bct_icon($icon,16)?><?=esc_html($a)?></span></label><?php endforeach?></div></fieldset>
        <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked((bool)$v('instant'))?>><span>Allow instant book</span><small>Open time windows are confirmed straight away, without waiting for you to accept.</small></label>
        <label>Photo of your work or bench (JPG, PNG or WebP, up to 3 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <button class="btn go">Send for review</button>
    </form>
</section>
<?php else:
    $mine=bcl_tech_services($uid);?>
<div class="toolbar"><h2>My listings</h2><?php if(count($mine)<BCL_MAX_SERVICES):?><a class="btn" href="<?=esc_url(bcl_url('account',['tab'=>'listings','edit'=>'new']))?>"><?=bct_icon('plus',18)?>Add a listing</a><?php endif?></div>
<?php if(!$mine):?><section class="panel empty"><?=bct_icon('tool-case',40)?><h2>Add your first repair listing</h2><p>Add the repairs you cover, a photo, your price per device and the times you work. A moderator reviews new listings, usually within a day.</p><a class="btn go" href="<?=esc_url(bcl_url('account',['tab'=>'listings','edit'=>'new']))?>">Add a listing</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=bcl_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(bcl_media($p))?>" width="120" height="80" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3><p class="muted"><?=esc_html(bcl_meta($p,'category').', '.bcl_money(bcl_meta($p,'price')).' per device, '.(int)bcl_meta($p,'warranty').'-day warranty')?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=bcl_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(bcl_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)bcl_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this listing? This can’t be undone."':''?>><?php bct_nonce('listing_state')?><input type="hidden" name="service" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;

elseif($tab==='calendar'):
    $taken=bcl_taken($uid);
    $rows=[];
    foreach(array_keys($taken) as $key){
        if(!preg_match('/_(\d{4}-\d{2}-\d{2})_(morning|afternoon|evening)$/',$key,$m) || $m[1]<wp_date('Y-m-d'))continue;
        $rows[$m[1].array_search(ucfirst($m[2]),array_keys(BCL_WINDOWS))]=[$m[1],ucfirst($m[2]),get_option($key)];
    }
    ksort($rows);
?>
<section class="panel">
    <h2>Calendar</h2>
    <p class="muted">Block time windows you can’t work. Customers can’t request blocked or booked windows, and you can still send custom quotes for other times.</p>
    <form method="post" class="inline-form">
        <?php bct_nonce('blocks')?>
        <label>Date<input type="date" name="date" required min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.BCL_HORIZON.' days')))?>"></label>
        <fieldset><legend>Windows</legend><div class="checks"><?php foreach(array_keys(BCL_WINDOWS) as $w):?><label class="check"><input type="checkbox" name="windows[]" value="<?=$w?>" checked><span><?=$w?></span></label><?php endforeach?></div></fieldset>
        <button class="btn" name="op" value="block"><?=bct_icon('lock',16)?>Block</button>
        <button class="btn line" name="op" value="unblock">Unblock</button>
    </form>
    <h3 class="spaced">Coming up</h3>
    <?php if(!$rows):?><p class="muted">No booked or blocked time yet.</p><?php else:?>
    <ul class="cal-list">
    <?php foreach($rows as [$d,$w,$val]):$j=$val==='blocked'?null:get_post((int)$val);?>
        <li class="<?=$j?'booked':'blocked'?>"><b><?=esc_html(bct_day($d,'D, M j'))?></b><span><?=esc_html($w)?></span>
        <?php if($j):?><a class="text-link" href="<?=esc_url(bcl_url('account',['job'=>$j->ID]))?>">Booked: <?=esc_html(get_the_title($j->post_parent))?>, <?=(int)bcl_meta($j,'items')?> device<?=(int)bcl_meta($j,'items')>1?'s':''?>, <?=esc_html(strtolower(bcl_meta($j,'mode')))?></a><?php else:?><span class="muted">Blocked</span><?php endif?></li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>

<?php elseif($tab==='profile'):
    $u=wp_get_current_user();?>
<section class="panel">
    <h2>Technician profile</h2>
    <p class="muted">Customers see this on your listings and on your <?php if(bcl_tech_services($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">public profile</a><?php else:?>public profile, once a listing is live<?php endif?>.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php bct_nonce('profile')?>
        <div class="pair">
            <label>Public name<input name="your_name" required maxlength="45" value="<?=esc_attr($u->display_name)?>"></label>
            <label>Usual reply time<select name="response"><?php foreach(['within an hour','within a few hours','within a day'] as $r):?><option <?php selected($r,get_user_meta($uid,'bcl_response',true))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
            <label>Your specialty<input name="specialty" maxlength="80" value="<?=esc_attr(get_user_meta($uid,'bcl_specialty',true))?>" placeholder="For example, laptop logic boards and data recovery"></label>
            <label>Certification<input name="cert" maxlength="80" value="<?=esc_attr(get_user_meta($uid,'bcl_cert',true))?>" placeholder="For example, CompTIA A+ or EPA 608"></label>
            <label>Where your bench is<select name="bench"><option value="">No bench, visits only</option><?php foreach(BCL_AREAS as $a):?><option <?php selected($a,get_user_meta($uid,'bcl_bench',true))?>><?=esc_html($a)?></option><?php endforeach?></select></label>
            <label>Bench address for drop-offs<input name="bench_address" maxlength="200" value="<?=esc_attr(get_user_meta($uid,'bcl_bench_address',true))?>" placeholder="Shared only with booked customers"></label>
        </div>
        <p class="fine"><?=bct_icon('badge-check',14)?><?=get_user_meta($uid,'bcl_verified',true)?'A moderator checked your certification. Changing it removes the check.':'A moderator can check your certification when reviewing your listing. Keep a copy ready.'?></p>
        <label>About you<textarea name="bio" rows="4" maxlength="900" placeholder="Where you trained, what you love fixing, what customers can expect"><?=esc_textarea(get_user_meta($uid,'bcl_bio',true))?></textarea></label>
        <label>Profile photo (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn go">Save profile</button>
    </form>
</section>

<?php elseif($current && bcl_access($job=get_post($current),$uid)):
    $fixing=(int)bcl_meta($job,'tech')===$uid;
    $state=bcl_meta($job,'state');
    $svc=get_post($job->post_parent);
    $transitions=bcl_transitions($state,$fixing,$job);
    update_post_meta($current,'_bcl_seen_'.$uid,count(get_post_meta($current,'_bcl_message')));
    $other=$fixing?(int)$job->post_author:(int)bcl_meta($job,'tech');
    $booked=in_array($state,['Confirmed','Repaired','Completed'],true);
    $repair_mode=bcl_meta($job,'mode');
    $flow=['Requested'=>'Booked','Confirmed'=>'Accepted','Repaired'=>'Repaired','Completed'=>'Confirmed working'];
    $reached=match($state){'Requested'=>0,'Confirmed'=>1,'Repaired'=>2,'Completed'=>3,default=>-1};
    $until=bcl_warranty_until($job);
?>
<section class="panel job-view">
    <a class="text-link" href="<?=esc_url(bcl_url('account'))?>"><?=bct_icon('arrow-left',16)?>All jobs</a>
    <div class="job-head">
        <?php if($svc):?><img src="<?=esc_url(bcl_media($svc))?>" width="96" height="64" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($job->post_parent))?></h2>
        <p class="muted"><?=$fixing?'Customer':'Technician'?>: <?=esc_html(get_the_author_meta('display_name',$other))?></p></div>
        <span class="status s-<?=esc_attr(strtolower($state))?>" data-status><?=esc_html($state_label($state))?></span>
    </div>
    <?php if($reached>=0):?>
    <ol class="stepper" style="--done:<?=$reached?>" aria-label="Job progress">
        <?php $n=0;foreach($flow as $s=>$label):?><li class="<?=$n<=$reached?'done':''?> <?=$n===$reached?'now':''?>"><span><?=$n<$reached || $reached===3?bct_icon('circle-check',16):($n+1)?></span><?=esc_html($label)?></li><?php $n++;endforeach?>
    </ol>
    <?php endif?>
    <dl class="facts">
        <?php if(bcl_meta($job,'date') && bcl_meta($job,'window')):?><div><dt><?=$state==='Offered'?'Quoted time':'When'?></dt><dd><?=esc_html(bcl_job_label($job))?></dd></div>
        <?php if((float)bcl_meta($job,'total')):?><div><dt><?=$state==='Offered'?'Quote':'Estimated total'?></dt><dd><?=esc_html(bcl_money(bcl_meta($job,'total')))?></dd></div><?php endif?>
        <?php else:?><div><dt>Devices</dt><dd><?=(int)bcl_meta($job,'items')?></dd></div><?php endif?>
        <?php if($repair_mode):?><div><dt>How</dt><dd><?=esc_html($repair_mode)?></dd></div><?php endif?>
        <?php if(bcl_meta($job,'device')):?><div><dt>Device</dt><dd><?=esc_html(bcl_meta($job,'device'))?></dd></div><?php endif?>
        <?php if(bcl_meta($job,'issue')):?><div><dt>Fault</dt><dd><?=esc_html(bcl_meta($job,'issue'))?></dd></div><?php endif?>
        <?php if($until):?><div class="warranty-fact"><dt>Warranty</dt><dd><?=bct_icon('shield-check',16)?>Until <?=esc_html($until->format('M j, Y'))?></dd></div><?php endif?>
    </dl>
    <?php if($fixing && $booked && bcl_meta($job,'address')):?>
    <div class="private unlock"><h3><?=bct_icon('key-round',18)?><?=$repair_mode==='Pickup & return'?'Pickup and return address':'Where you’re working'?></h3><p><?=nl2br(esc_html(bcl_meta($job,'address')))?></p></div>
    <?php elseif($fixing && !$booked && bcl_needs_address($repair_mode) && in_array($state,['Requested','Offered'],true)):?>
    <p class="hint"><?=bct_icon('lock',16)?>The customer’s address appears here once the job is confirmed.</p>
    <?php elseif(!$fixing && $booked && $repair_mode==='Drop-off at the bench'):$bench=get_user_meta($other,'bcl_bench_address',true);?>
    <div class="private unlock"><h3><?=bct_icon('key-round',18)?>Where to drop off</h3><p><?=$bench?nl2br(esc_html($bench)):'Ask the technician for the bench address in the messages below.'?></p></div>
    <?php endif?>

    <?php if(!$fixing && $state==='Offered'):?>
    <form class="quote-accept" method="post"><?php bct_nonce('change')?><input type="hidden" name="job" value="<?=(int)$current?>">
        <h3><?=bct_icon('receipt',18)?>You have a custom quote</h3>
        <p><?=esc_html(bcl_job_label($job))?>, <?=esc_html(strtolower($repair_mode))?>, <b><?=esc_html(bcl_money(bcl_meta($job,'total')))?></b> in total.</p>
        <?php if(bcl_needs_address($repair_mode) && !bcl_meta($job,'address')):?><label>Address for the visit or pickup<textarea name="address" rows="2" maxlength="300" required></textarea><small class="muted"><?=bct_icon('lock',13)?>Shared with the technician when you accept.</small></label><?php endif?>
        <div class="actions"><button class="btn go" name="state" value="Confirmed">Accept quote and book</button><button class="btn line" name="state" value="Enquiry" formnovalidate data-confirm="Decline this quote?">Decline quote</button></div>
    </form>
    <?php elseif($transitions):?>
    <?php if(!$fixing && $state==='Repaired'):?><p class="hint check-fix"><?=bct_icon('circle-alert',16)?>The technician marked this job repaired. Check the device, then confirm it works to start your <?=(int)bcl_meta($job,'warranty')?>-day warranty.</p><?php endif?>
    <form class="actions" method="post"><?php bct_nonce('change')?><input type="hidden" name="job" value="<?=(int)$current?>">
        <?php foreach($transitions as $value=>$label):?><button class="btn <?=in_array($value,['Confirmed','Repaired','Completed'],true) && !($state==='Repaired' && $value==='Confirmed')?'go':'line'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined','Enquiry'],true) || ($state==='Repaired' && $value==='Confirmed')?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
    </form>
    <?php if($state==='Confirmed' && !$fixing && bcl_late_cancel($job)):?><p class="fine warn">This job is inside the listing’s <?=esc_html(strtolower(bcl_meta($svc,'policy')))?> cancellation window. Talk to the technician before cancelling.</p><?php endif?>
    <?php if($state==='Confirmed' && $fixing && !bcl_started($job)):?><p class="fine">You can mark the job repaired once the time window has started.</p><?php endif?>
    <?php endif?>

    <?php if($fixing && in_array($state,['Enquiry','Declined'],true) && $svc):?>
    <details class="offer" <?=isset($_GET['quote'])?'open':''?>><summary><?=bct_icon('receipt',17)?>Send a custom quote</summary>
        <form method="post" class="stack"><?php bct_nonce('offer')?><input type="hidden" name="job" value="<?=(int)$current?>">
            <div class="pair">
                <label>Date<input type="date" name="date" required min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.BCL_HORIZON.' days')))?>" value="<?=esc_attr(bcl_meta($job,'date'))?>"></label>
                <label>Time<?php bct_window_select('window',bcl_meta($job,'window')?:'Morning')?></label>
                <label>How<select name="mode"><?php foreach((array)bcl_meta($svc,'modes') as $m):?><option <?php selected($m,$repair_mode)?>><?=esc_html($m)?></option><?php endforeach?></select></label>
                <label>Devices<input type="number" name="items" min="1" max="<?=BCL_MAX_ITEMS?>" required value="<?=(int)bcl_meta($job,'items')?:1?>"></label>
                <label>Total price (USD)<input type="number" name="total" min="10" step="1" required value="<?=esc_attr(bcl_quote($svc,(int)bcl_meta($job,'items')?:1,$repair_mode)['total'])?>"></label>
            </div>
            <label>Note (optional)<textarea name="message" rows="2" maxlength="600" placeholder="What the quote covers, parts you’ll order"></textarea></label>
            <button class="btn go">Send quote</button>
        </form>
    </details>
    <?php endif?>

    <div class="messages">
    <?php foreach(get_post_meta($current,'_bcl_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><p><?=nl2br(esc_html($m['text']))?></p></div>
    <?php endforeach?>
    </div>
    <form method="post" class="reply"><?php bct_nonce('reply')?><input type="hidden" name="job" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" required maxlength="2000" placeholder="Write a reply"></textarea>
        <button class="btn"><?=bct_icon('send',17)?>Send</button></form>
    <?php if(!$fixing && $state==='Completed'):?>
        <?php if(bcl_meta($job,'review')):?><p class="muted">Thanks for your review. It appears on the listing once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php bct_nonce('review')?><input type="hidden" name="job" value="<?=(int)$current?>">
            <h3>How did the repair go?</h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=bct_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="Was it fixed on time, as quoted, and is it still working?"></textarea></label>
            <button class="btn go">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=bcl_job_ids($uid);
    if(!$ids):?>
<section class="panel empty"><?=bct_icon('message-circle',40)?><h2>No jobs yet</h2><p><?=$is_tech?'Requests and questions from customers appear here once a listing is live.':'Find a technician and send a request or a question. Your conversation appears here.'?></p>
<a class="btn go" href="<?=esc_url($is_tech?bcl_url('account',['tab'=>'listings']):bcl_url('repairs'))?>"><?=$is_tech?'Manage my listings':'Find a technician'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $i=>$id):
    $state=bcl_meta($id,'state');$n=bcl_unread($id,$uid);$j=get_post($id);$as_tech=(int)bcl_meta($id,'tech')===$uid;?>
    <a class="thread-row <?=$n?'unread':''?>" style="--i:<?=(int)$i?>" href="<?=esc_url(bcl_url('account',['job'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($j->post_parent))?></b><small><?=$as_tech?'Customer: '.esc_html(get_the_author_meta('display_name',$j->post_author)):'Technician: '.esc_html(get_the_author_meta('display_name',(int)bcl_meta($id,'tech')))?><?=bcl_meta($id,'window')?', '.esc_html(bcl_job_label($j)):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(strtolower($state))?>"><?=esc_html($state_label($state))?></span><?=bct_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
