<?php
defined('ABSPATH') || exit;
if(!is_page('account')):
    $join=is_page('join');
    $return=absint(gsw_query('return_id'));
    $as=gsw_query('role')==='artist'?'artist':'client';
    $listing=$return && get_post_type($return)==='gsw_offer'?get_post($return):null;
?>
<section class="section wrap auth-wrap"><div class="auth">
    <img class="auth-mark" src="<?=esc_url(gst_asset('mark.svg'))?>" width="56" height="56" alt="">
    <h1><?=$join?'Join Gessowren':'Log in to Gessowren'?></h1>
    <?php if($listing):?><p class="muted">Then you’ll go straight back to <b><?=esc_html($listing->post_title)?></b>.</p><?php endif?>
    <form method="post" class="stack" data-join>
        <?php gst_nonce($join?'join':'login')?>
        <input type="hidden" name="return_id" value="<?=(int)$return?>">
        <?php if($join):?>
        <fieldset><legend>I want to</legend><div class="segmented">
            <label><input type="radio" name="role" value="client" <?php checked($as,'client')?>><span><?=gst_icon('image',17)?>Commission art</span></label>
            <label><input type="radio" name="role" value="artist" <?php checked($as,'artist')?>><span><?=gst_icon('palette',17)?>Take commissions</span></label>
        </div></fieldset>
        <label>Your name<input name="your_name" autocomplete="name" required maxlength="45" placeholder="First name and last initial"></label>
        <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <input type="hidden" name="loaded" value="<?=time()?>">
        <?php endif?>
        <label>Email address<input name="email" type="email" autocomplete="email" required></label>
        <label>Password<input type="password" name="password" autocomplete="<?=$join?'new':'current'?>-password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?> required></label>
        <button class="btn blue wide"><?=$join?'Create account':'Log in'?></button>
    </form>
    <?php if(!$join):?><a class="text-link" href="<?=esc_url(wp_lostpassword_url())?>">Forgot your password?</a><?php endif?>
    <p><?=$join?'Already have an account?':'New to Gessowren?'?> <a class="text-link" href="<?=esc_url(gsw_url($join?'login':'join',['return_id'=>$return?:'']))?>"><?=$join?'Log in':'Create an account'?></a></p>
    <?php if($join):?><p class="fine">Artists add a portfolio link before listing, and a moderator reviews every listing before it appears.</p><?php endif?>
</div></section>
<?php return;endif;

$uid=get_current_user_id();
$me=wp_get_current_user();
$is_artist=gsw_is_artist();
$tab=gsw_query('tab');
$current=absint(gsw_query('thread'));
$tabs=[''=>'Commissions & messages']+($is_artist?['listings'=>'My listings','profile'=>'Artist profile']:['sell'=>'Take commissions']);
if(!isset($tabs[$tab]))$tab='';
$saved=isset($_GET['saved']);
$steps=['Requested'=>'Requested','In progress'=>'Accepted','Sketch review'=>'Sketch','Delivered'=>'Delivered','Completed'=>'Completed'];
?>
<div class="wrap section account">
<div class="head"><h1>Hi, <?=esc_html($me->display_name)?></h1><a class="text-link" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=gst_icon('log-out',16)?>Log out</a></div>
<nav class="tabs" aria-label="Account">
<?php foreach($tabs as $key=>$label):?><a href="<?=esc_url(gsw_url('account',['tab'=>$key]))?>" <?=$tab===$key && !$current?'aria-current="page"':''?>><?=esc_html($label)?><?php if($key==='' && gsw_unread_total($uid)):?><span class="count"><?=gsw_unread_total($uid)?></span><?php endif?></a><?php endforeach?>
</nav>
<?php if(isset($_GET['welcome'])):?><p class="notice ok" role="status"><?=gst_icon('circle-check',18)?>Welcome. Fill in your artist profile, then add your first commission listing.</p><?php endif?>

<?php if($tab==='listings'):
    $edit=gsw_query('edit');
    $ready=gsw_umeta($uid,'studio') && gsw_umeta($uid,'portfolio');
    if($edit!=='' && $ready):
        $p=$edit==='new'?null:get_post((int)$edit);
        if($p && ((int)$p->post_author!==$uid || $p->post_type!=='gsw_offer'))$p=null;
        $v=fn($k,$d='')=>$p?gsw_meta($p,$k):$d;
        $tiers=$p?gsw_tiers($p):[];
        $formats=(array)$v('formats',['file']);
?>
<section class="panel">
    <a class="text-link" href="<?=esc_url(gsw_url('account',['tab'=>'listings']))?>"><?=gst_icon('arrow-left',16)?>My listings</a>
    <h2><?=$p?'Edit listing':'Add a commission listing'?></h2>
    <p class="muted">Saving sends the listing to a moderator, and it stays hidden until it’s approved. Clients choose one of your tiers, so describe exactly what each includes.</p>
    <form method="post" enctype="multipart/form-data" class="stack" data-listing>
        <?php gst_nonce('offer')?><input type="hidden" name="offer" value="<?=(int)($p->ID??0)?>">
        <label>Title<input name="offer_title" required maxlength="80" value="<?=esc_attr($p->post_title??'')?>" placeholder="For example, Watercolour house portrait"></label>
        <label>Description<textarea name="about" rows="4" required maxlength="2000" placeholder="What you make, how you work from references, and what clients should send"><?=esc_textarea($p->post_content??'')?></textarea></label>
        <div class="pair">
            <label>Style<select name="style"><?php foreach(GSW_STYLES as $k=>[$label]):?><option value="<?=esc_attr($k)?>" <?php selected($k,$v('style'))?>><?=esc_html($label)?></option><?php endforeach?></select></label>
            <label>Medium<select name="medium" data-medium><?php foreach(GSW_MEDIA as $m):?><option <?php selected($m,$v('medium',((array)gsw_umeta($uid,'media'))[0]??''))?>><?=esc_html($m)?></option><?php endforeach?></select></label>
            <label>Size<input name="size" required maxlength="60" value="<?=esc_attr($v('size'))?>" placeholder="9 × 12 in, or 3000 × 4000 px"></label>
        </div>
        <fieldset class="tiers-edit"><legend>Tiers</legend>
            <p class="fine">Offer one, two or all three. Leave a price blank to skip that tier. Each tier must cost at least as much as the one before.</p>
            <?php foreach(GSW_TIERS as $k=>[$label,$hint]):$t=$tiers[$k]??null;?>
            <div class="tier-row">
                <h3><?=esc_html($label)?><small><?=esc_html($hint)?></small></h3>
                <label>Price (USD)<input type="number" name="price_<?=$k?>" min="10" max="5000" step="1" value="<?=esc_attr($t[0]??'')?>"></label>
                <label>Days<input type="number" name="days_<?=$k?>" min="1" max="90" value="<?=esc_attr($t[1]??'')?>"></label>
                <label>Revisions<input type="number" name="rev_<?=$k?>" min="0" max="5" value="<?=esc_attr($t[2]??1)?>"></label>
                <label class="wide">Includes<input name="desc_<?=$k?>" maxlength="140" value="<?=esc_attr($t[3]??'')?>" placeholder="<?=esc_attr($hint)?>"></label>
            </div>
            <?php endforeach?>
        </fieldset>
        <div class="pair">
            <label>Each extra subject (USD, blank for one subject only)<input type="number" name="extra" min="0" max="2000" value="<?=esc_attr((float)$v('extra')?:'')?>"></label>
            <label>Commercial licence (USD, blank if not offered)<input type="number" name="commercial" min="0" max="5000" value="<?=esc_attr((float)$v('commercial')?:'')?>"></label>
        </div>
        <label class="switch"><input type="checkbox" name="rush" value="1" <?php checked((bool)$v('rush'))?>><span>Take rush commissions for <?=(int)(GSW_RUSH*100)?>% more</span></label>
        <fieldset><legend>Clients can receive</legend><div class="checks"><?php foreach(GSW_FORMATS as $k=>[$label,$fee]):?><label class="check" <?=$k==='original'?'data-original':''?>><input type="checkbox" name="formats[]" value="<?=esc_attr($k)?>" <?php checked(in_array($k,$formats,true))?>><span><?=esc_html($label)?><?=$fee?' ('.gsw_money($fee).' shipping to the client)':''?></span></label><?php endforeach?></div></fieldset>
        <label>Example image (JPG, PNG or WebP, up to 5 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$p?'':'required'?>></label>
        <label class="check attest"><input type="checkbox" name="human" value="1" required <?php checked((bool)$v('human'))?>><span>I make this artwork myself, without generative AI, and the example is my own work.</span></label>
        <button class="btn blue">Send for review</button>
    </form>
</section>
<?php else:
    $mine=gsw_artist_offers($uid);?>
<?php if($saved):?><p class="notice ok" role="status"><?=gst_icon('circle-check',18)?>Listing sent for review. It appears once a moderator approves it.</p><?php endif?>
<?php if(!$ready):?><section class="panel empty"><h2>Add your artist profile first</h2><p>Clients and moderators need your studio name, where you’re based and a portfolio link before your first listing.</p><a class="btn blue" href="<?=esc_url(gsw_url('account',['tab'=>'profile']))?>">Fill in artist profile</a></section>
<?php else:?>
<div class="head"><h2>My listings</h2><?php if(count($mine)<GSW_MAX_LISTINGS):?><a class="btn" href="<?=esc_url(gsw_url('account',['tab'=>'listings','edit'=>'new']))?>"><?=gst_icon('plus',18)?>Add a listing</a><?php endif?></div>
<?php gst_wells($uid,'',true)?>
<?php if(!$mine):?><section class="panel empty"><h2>Open your first commission</h2><p>Add an example of your work, your tiers and what each includes. A moderator reviews new listings, usually within a day.</p><a class="btn blue" href="<?=esc_url(gsw_url('account',['tab'=>'listings','edit'=>'new']))?>">Add a listing</a></section><?php endif?>
<div class="manage">
<?php foreach($mine as $p):
    $status=gsw_meta($p,'paused')?'Paused':($p->post_status==='publish'?'Live':($p->post_status==='pending'?'Waiting for review':'Needs changes'));?>
    <article class="manage-row">
        <img src="<?=esc_url(gsw_media($p))?>" width="120" height="90" alt="">
        <div><h3><?=esc_html($p->post_title)?></h3>
            <p class="muted"><?=esc_html(implode(', ',array_map(fn($k,$t)=>GSW_TIERS[$k][0].' '.gsw_money($t[0]),array_keys(gsw_tiers($p)),gsw_tiers($p))))?></p>
            <span class="status s-<?=esc_attr(sanitize_title($status))?>"><?=esc_html($status)?></span>
            <?php if($reason=gsw_meta($p,'reject_reason')):?><p class="warn">Moderator note: <?=esc_html($reason)?></p><?php endif?>
        </div>
        <div class="row-actions">
            <?php if($p->post_status==='publish'):?><a class="text-link" href="<?=esc_url(get_permalink($p))?>">View</a><?php endif?>
            <a class="text-link" href="<?=esc_url(gsw_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit</a>
            <?php foreach(['pause'=>$p->post_status==='publish','resume'=>(bool)gsw_meta($p,'paused'),'delete'=>true] as $op=>$show):if(!$show)continue;?>
            <form method="post" <?=$op==='delete'?'data-confirm="Delete this listing? This can’t be undone."':''?>><?php gst_nonce('offer_state')?><input type="hidden" name="offer" value="<?=(int)$p->ID?>"><button class="text-link <?=$op==='delete'?'danger':''?>" name="op" value="<?=$op?>"><?=ucfirst($op)?></button></form>
            <?php endforeach?>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif;endif;

elseif($tab==='profile'):
    $media=(array)gsw_umeta($uid,'media');?>
<?php if($saved):?><p class="notice ok" role="status"><?=gst_icon('circle-check',18)?>Profile saved.</p><?php endif?>
<?php if($note=gsw_umeta($uid,'check_note')):?><p class="notice" role="status"><?=gst_icon('info',18)?>Moderator note about your portfolio: <?=esc_html($note)?></p><?php endif?>
<section class="panel">
    <h2>Artist profile</h2>
    <p class="muted">Clients see this on your listings and your <?php if(gsw_artist_offers($uid,'publish')):?><a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>">artist page</a><?php else:?>artist page, once a listing is live<?php endif?>.</p>
    <form method="post" enctype="multipart/form-data" class="stack">
        <?php gst_nonce('profile')?>
        <div class="pair">
            <label>Studio or artist name<input name="studio" required maxlength="60" value="<?=esc_attr(gsw_umeta($uid,'studio'))?>" placeholder="Fieldhare Watercolours"></label>
            <label>Your name<input name="your_name" required maxlength="45" value="<?=esc_attr($me->display_name)?>"></label>
            <label>Country<select name="country"><?php foreach(GSW_COUNTRIES as $c):?><option <?php selected($c,gsw_umeta($uid,'country'))?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label>City<input name="city" required maxlength="50" value="<?=esc_attr(gsw_umeta($uid,'city'))?>"></label>
            <label>Commissions a month<input type="number" name="slots" min="0" max="30" required value="<?=esc_attr(gsw_umeta($uid,'slots')!==''?gsw_umeta($uid,'slots'):4)?>"></label>
            <label>Usual reply time<select name="reply"><?php foreach(GSW_REPLY as $r):?><option <?php selected($r,gsw_umeta($uid,'reply'))?>><?=esc_html(ucfirst($r))?></option><?php endforeach?></select></label>
        </div>
        <p class="fine">Set commissions a month to 0 to close commissions. Requests already sent stay open.</p>
        <label>Portfolio or social profile link<input name="portfolio" type="url" required maxlength="200" value="<?=esc_attr(gsw_umeta($uid,'portfolio'))?>" placeholder="https://"></label>
        <p class="fine"><?=gsw_umeta($uid,'verified')?gst_icon('badge-check',15).'Portfolio checked. Changing the link sends it back for checking.':'A moderator checks your portfolio before your listings show “Portfolio checked”.'?></p>
        <fieldset><legend>Media you work in</legend><div class="checks"><?php foreach(GSW_MEDIA as $m):?><label class="check"><input type="checkbox" name="media[]" value="<?=esc_attr($m)?>" <?php checked(in_array($m,$media,true))?>><span><?=esc_html($m)?></span></label><?php endforeach?></div></fieldset>
        <label>About you<textarea name="bio" rows="4" maxlength="900" placeholder="How you work, what you love painting, what clients should send"><?=esc_textarea(gsw_umeta($uid,'bio'))?></textarea></label>
        <div class="pair">
            <label>Will draw<input name="will" maxlength="240" value="<?=esc_attr(gsw_umeta($uid,'will'))?>" placeholder="Pets, couples, homes"></label>
            <label>Won’t draw<input name="wont" maxlength="240" value="<?=esc_attr(gsw_umeta($uid,'wont'))?>" placeholder="Celebrities, logos"></label>
        </div>
        <label>Photo of you or your studio (optional)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn blue">Save profile</button>
    </form>
</section>

<?php elseif($tab==='sell'):?>
<section class="panel">
    <h2>Take commissions</h2><p class="muted">Turn this account into an artist account to list your own commissions. You can still commission other artists.</p>
    <form method="post"><?php gst_nonce('become_artist')?><button class="btn blue">Become an artist</button></form>
</section>

<?php elseif($current && gsw_access($thread=get_post($current),$uid)):
    $making=(int)gsw_meta($thread,'artist')===$uid;
    $state=gsw_meta($thread,'state');
    $item=get_post($thread->post_parent);
    $options=gsw_transitions($thread,$making);
    update_post_meta($current,'_gsw_seen_'.$uid,count(get_post_meta($current,'_gsw_message')));
    $other=$making?(int)$thread->post_author:(int)gsw_meta($thread,'artist');
    $request=gsw_meta($thread,'kind')==='request';
    $keys=array_keys($steps);
    $at=array_search($state,$keys,true);
    // After the sketch is approved the work is "In progress" again, between sketch and delivery.
    if($state==='In progress' && gsw_meta($thread,'sketch_ok'))$at=2.5;
?>
<section class="panel thread-view">
    <a class="text-link" href="<?=esc_url(gsw_url('account'))?>"><?=gst_icon('arrow-left',16)?>All conversations</a>
    <div class="thread-head">
        <?php if($item):?><img src="<?=esc_url(gsw_media($item))?>" width="96" height="72" alt=""><?php endif?>
        <div><h2><?=esc_html(get_the_title($thread->post_parent))?></h2>
        <p class="muted"><?=$making?'Client: '.esc_html(get_the_author_meta('display_name',$other)):'Artist: '.esc_html(gsw_studio($other))?></p></div>
        <span class="status stamp s-<?=esc_attr(sanitize_title($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span>
    </div>
    <?php if($request && $at!==false):?>
    <ol class="progress" style="--at:<?=esc_attr($at)?>;--of:<?=count($steps)-1?>" aria-label="Commission progress">
        <?php foreach($steps as $k=>$label):$i=array_search($k,$keys,true);
            $done=$i<$at || $state==='Completed';?>
        <li class="<?=$done?'done':''?> <?=$i===$at?'now':''?>" <?=$i===$at?'aria-current="step"':''?>><span><?=esc_html($label)?></span></li>
        <?php endforeach?>
    </ol>
    <?php endif?>
    <?php if($request):?>
    <dl class="facts compact">
        <div><dt>Tier</dt><dd><?=esc_html(GSW_TIERS[gsw_meta($thread,'tier')][0]??'')?>, <?=(int)gsw_meta($thread,'subjects')?> subject<?=(int)gsw_meta($thread,'subjects')>1?'s':''?></dd></div>
        <div><dt>Slot</dt><dd><?=esc_html(gsw_month_label(gsw_meta($thread,'month')))?></dd></div>
        <div><dt>Delivery</dt><dd><?=esc_html(GSW_FORMATS[gsw_meta($thread,'format')][0]??'')?><?=gsw_meta($thread,'commercial')?', commercial licence':''?><?=gsw_meta($thread,'rush')?', rush':''?></dd></div>
        <div><dt>Revisions</dt><dd><?=(int)gsw_meta($thread,'rev_used')?> of <?=(int)gsw_meta($thread,'revisions')?> used</dd></div>
        <div><dt>Total</dt><dd><?=esc_html(gsw_money(gsw_meta($thread,'total')))?>: <?=esc_html(gsw_money(gsw_meta($thread,'deposit')))?> deposit, the rest on delivery</dd></div>
    </dl>
    <?php endif?>
    <?php if(!$making && !$request && $item && $item->post_status==='publish'):?>
    <p><a class="btn line" href="<?=esc_url(get_permalink($item).'#request')?>">Request this commission</a></p>
    <?php endif?>
    <?php if($options):
        $plain=array_filter($options,fn($k)=>!gsw_needs_image($k),ARRAY_FILTER_USE_KEY);
        $upload=array_diff_key($options,$plain);?>
    <div class="actions">
        <?php foreach($upload as $value=>$label):?>
        <details class="deliver"><summary class="btn blue"><?=gst_icon($value==='Delivered'?'image':'pencil',17)?><?=esc_html($label)?></summary>
            <form method="post" enctype="multipart/form-data" class="stack"><?php gst_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>"><input type="hidden" name="state" value="<?=esc_attr($value)?>">
                <label><?=$value==='Delivered'?'Preview of the finished artwork':'Your sketch'?><input type="file" name="attach" required accept="image/jpeg,image/png,image/webp"></label>
                <label>Note for the client (optional)<textarea name="message" rows="2" maxlength="2000"></textarea></label>
                <button class="btn blue"><?=esc_html($label)?></button>
            </form></details>
        <?php endforeach?>
        <?php if($plain):?>
        <form method="post" class="inline-actions"><?php gst_nonce('change')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <?php foreach($plain as $value=>$label):$quiet=in_array($value,['Cancelled','Declined','Revision'],true);?><button class="btn <?=$quiet?'line':'blue'?>" name="state" value="<?=esc_attr($value)?>" <?=in_array($value,['Cancelled','Declined'],true)?'data-confirm="'.esc_attr($label).'?"':''?>><?=esc_html($label)?></button><?php endforeach?>
        </form>
        <?php endif?>
    </div>
    <?php endif?>
    <div class="messages">
    <?php foreach(get_post_meta($current,'_gsw_message') as $m):?>
        <div class="bubble <?=(int)$m['uid']===$uid?'mine':''?> <?=!(int)$m['uid']?'system':''?>"><small><?=esc_html($m['name'].', '.$m['date'])?></small><?php if($m['text']!==''):?><p><?=nl2br(esc_html($m['text']))?></p><?php endif?>
        <?php if(!empty($m['img'])):?><a class="attachment" href="<?=esc_url($m['img'])?>" target="_blank" rel="noopener"><img src="<?=esc_url($m['img'])?>" alt="Attached image" loading="lazy"></a><?php endif?></div>
    <?php endforeach?>
    </div>
    <?php if(!in_array($state,['Declined','Cancelled'],true)):?>
    <form method="post" enctype="multipart/form-data" class="reply"><?php gst_nonce('reply')?><input type="hidden" name="thread" value="<?=(int)$current?>">
        <label class="sr" for="reply">Reply</label><textarea id="reply" rows="2" name="message" maxlength="2000" placeholder="Write a reply"></textarea>
        <label class="attach" title="Attach an image"><?=gst_icon('image',19)?><span class="sr">Attach an image</span><input type="file" name="attach" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn"><?=gst_icon('send',17)?>Send</button></form>
    <?php endif?>
    <?php if(!$making && $state==='Completed'):?>
        <?php if(gsw_meta($thread,'review')):?><p class="muted review-done">Thanks for your review. It appears on the listing once a moderator approves it.</p>
        <?php else:?>
        <form method="post" class="stack review-form"><?php gst_nonce('review')?><input type="hidden" name="thread" value="<?=(int)$current?>">
            <h3>How was your commission?</h3>
            <fieldset class="star-pick"><legend class="sr">Rating</legend><?php foreach(range(5,1) as $n):?><input type="radio" id="s<?=$n?>" name="stars" value="<?=$n?>" <?php checked($n,5)?>><label for="s<?=$n?>" aria-label="<?=$n?> stars"><?=gst_icon('star',26)?></label><?php endforeach?></fieldset>
            <label>Your review<textarea name="message" rows="3" required maxlength="2000" placeholder="The likeness, communication, how the sketch stage went"></textarea></label>
            <button class="btn blue">Post review</button>
        </form>
        <?php endif?>
    <?php endif?>
</section>

<?php else:
    $ids=gsw_thread_ids($uid);
    if(!$ids):?>
<section class="panel empty"><h2>No commissions yet</h2><p><?=$is_artist?'Requests and questions from clients appear here once a listing is live.':'Find an artist you like and send a request. Your conversation with them appears here.'?></p>
<a class="btn blue" href="<?=esc_url($is_artist?gsw_url('account',['tab'=>'listings']):gsw_url('commissions'))?>"><?=$is_artist?'Manage my listings':'Browse commissions'?></a></section>
<?php endif?>
<div class="threads">
<?php foreach($ids as $id):
    $state=gsw_meta($id,'state');$n=gsw_unread($id,$uid);$t=get_post($id);$making=(int)gsw_meta($id,'artist')===$uid;?>
    <a class="thread-row <?=$n?'unread':''?>" href="<?=esc_url(gsw_url('account',['thread'=>$id]))?>">
        <span><b><?=esc_html(get_the_title($t->post_parent))?></b><small><?=$making?'Client: '.esc_html(get_the_author_meta('display_name',$t->post_author)):'Artist: '.esc_html(gsw_studio((int)gsw_meta($id,'artist')))?><?=gsw_meta($id,'month')?', '.esc_html(gsw_month_label(gsw_meta($id,'month'))):''?><?=gsw_meta($id,'total')!==''?', '.esc_html(gsw_money(gsw_meta($id,'total'))):''?></small></span>
        <span class="thread-side"><?php if($n):?><span class="count"><?=$n?></span><?php endif?><span class="status s-<?=esc_attr(sanitize_title($state))?>"><?=esc_html($state==='Enquiry'?'Question':$state)?></span><?=gst_icon('chevron-right',18)?></span>
    </a>
<?php endforeach?>
</div>
<?php endif?>
</div>
