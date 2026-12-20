<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$context=bcl_context();
$tech=(int)$p->post_author;
$owner=$tech===get_current_user_id();
$member=is_user_logged_in();
$windows=array_values(array_intersect(array_keys(BCL_WINDOWS),(array)bcl_meta($p,'windows')));
$modes=array_values(array_intersect(array_keys(BCL_MODES),(array)bcl_meta($p,'modes')));
$open=bcl_open_map($p);
$date=isset($open[$context['date']??''])?$context['date']:'';
$window=in_array($context['window']??'',$windows,true)?$context['window']:($date?$open[$date][0]:($windows[0]??''));
$mode=in_array($context['mode']??'',$modes,true)?$context['mode']:($modes[0]??'');
$max=(int)bcl_meta($p,'max_items');
$items=max(1,min($max,(int)($context['items']??1)));
$price=(float)bcl_meta($p,'price');
$multi=(float)bcl_meta($p,'multi_price');
$callout=(float)bcl_meta($p,'callout');
$others=array_filter(bcl_tech_services($tech,'publish'),fn($s)=>$s->ID!==$p->ID);
$since=get_user_meta($tech,'bcl_since',true)?:wp_date('Y',strtotime(get_userdata($tech)->user_registered));
$response=get_user_meta($tech,'bcl_response',true);
$tech_name=get_the_author_meta('display_name',$tech);
$instant=(bool)bcl_meta($p,'instant');
$fixes=array_filter(array_map('trim',explode("\n",(string)bcl_meta($p,'fixes'))));
$cat=bcl_meta($p,'category');
$check=bct_price_check($p);
$includes=(array)bcl_meta($p,'includes');
?>
<div class="wrap section listing">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(bcl_url('repairs',$context))?>"><?=bct_icon('arrow-left',16)?>Find a tech</a><span aria-hidden="true">/</span><a href="<?=esc_url(bcl_url('repairs',['category'=>$cat]))?>"><?=esc_html($cat)?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=bct_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<div class="listing-head">
    <h1><?=esc_html($p->post_title)?></h1>
    <div class="listing-meta"><?php bct_stars($p->ID)?><span><?=bct_icon('wrench',16)?>by <a class="text-link" href="<?=esc_url(get_author_posts_url($tech))?>"><?=esc_html($tech_name)?></a></span><?=bct_badges($tech,15)?><span><?=bct_icon(BCL_CATEGORIES[$cat]??'wrench',16)?><?=esc_html($cat)?></span><?php if($instant):?><span class="tag inline"><?=bct_icon('zap',14)?>Instant book</span><?php endif?><?php bct_save_button($p)?></div>
</div>
<div class="gallery">
    <div class="photo-frame big"><img class="hero-photo" src="<?=esc_url(bcl_media($p))?>" width="960" height="640" alt="<?=esc_attr($p->post_title.' by '.$tech_name)?>" fetchpriority="high"></div>
    <aside class="work-order" aria-label="Repairs covered">
        <p class="wo-kicker"><span>WORK ORDER</span><span>#<?=str_pad((string)$p->ID,5,'0',STR_PAD_LEFT)?></span></p>
        <h2>What’s covered</h2>
        <ol data-reveal><?php foreach($fixes as $f):?><li><?=esc_html($f)?></li><?php endforeach?></ol>
        <p class="wo-foot"><?=bct_icon('shield-check',16)?><?=(int)bcl_meta($p,'warranty')?>-day repair warranty from the day you confirm the fix</p>
    </aside>
</div>
<div class="split">
<div class="listing-body">
    <section class="plate" aria-label="Listing details" data-reveal>
        <div><small>Price</small><b><?=esc_html(bcl_money($price))?></b><span>per device<?=$multi?', '.esc_html(bcl_money($multi)).' from '.BCL_MULTI_FROM:''?></span></div>
        <div><small>Warranty</small><b><?=(int)bcl_meta($p,'warranty')?> days</b><span>on parts and labor</span></div>
        <div><small>Typical time</small><b><?=esc_html(bct_hours(bcl_meta($p,'hours')))?></b><span>per device, up to <?=$max?> per job</span></div>
        <div><small>Notice</small><b><?=(int)bcl_meta($p,'lead')?'' . (int)bcl_meta($p,'lead').' day'.((int)bcl_meta($p,'lead')>1?'s':''):'Same day'?></b><span><?=(int)bcl_meta($p,'lead')?'before the window':'from '.BCL_SAME_DAY_GAP.' hours ahead'?></span></div>
    </section>

    <?php if($check):[$lo,$md,$hi,$pos,$diff]=$check;?>
    <section class="price-check" aria-labelledby="pc-title" data-reveal>
        <div class="gauge" aria-hidden="true">
            <svg viewBox="0 0 200 116"><path class="g-track" d="M20 100a80 80 0 0 1 160 0"/><path class="g-fill" pathLength="1" d="M20 100a80 80 0 0 1 160 0" style="--p:<?=round($pos,3)?>"/>
            <g class="needle" style="--r:<?=round(-90+$pos*180,1)?>deg"><path d="M100 100L100 34" /><circle cx="100" cy="100" r="8"/></g></svg>
        </div>
        <div>
            <h2 id="pc-title">Price check</h2>
            <p class="pc-verdict"><b><?=$diff===0?'Right on':(abs($diff).'% '.($diff<0?'below':'above'))?></b> the Austin median for <?=esc_html(strtolower($cat))?> repairs on Benchcall.</p>
            <dl class="pc-scale"><div><dt>Lowest</dt><dd><?=esc_html(bcl_money($lo))?></dd></div><div><dt>Median</dt><dd><?=esc_html(bcl_money(round($md)))?></dd></div><div><dt>Highest</dt><dd><?=esc_html(bcl_money($hi))?></dd></div></dl>
            <a class="text-link" href="<?=esc_url(bcl_url('pricing').'#index')?>">How prices compare<?=bct_icon('arrow-right',15)?></a>
        </div>
    </section>
    <?php endif?>

    <h2>About this repair</h2>
    <p class="prose"><?=nl2br(esc_html($p->post_content))?></p>
    <div class="two-col">
        <div><h3>How it’s done</h3><ul class="features"><?php foreach($modes as $m):?><li><?=bct_icon(BCL_MODES[$m],19)?><span><?=esc_html($m)?><?php if(bcl_needs_address($m)):?><small><?=$callout?esc_html(bcl_money($callout)).' callout fee per job':'No callout fee'?></small><?php endif?></span></li><?php endforeach?></ul></div>
        <div><h3>Included</h3><ul class="features"><?php foreach($includes as $a):?><li><?=bct_icon(BCL_INCLUDES[$a]??'circle-check',19)?><?=esc_html($a)?></li><?php endforeach?><?php if(!in_array('Parts included',$includes,true)):?><li class="muted"><?=bct_icon('info',19)?>Parts quoted before fitting</li><?php endif?></ul></div>
    </div>
    <h2>Where <?=esc_html($tech_name)?> works</h2>
    <p>Covers these neighborhoods for visits and pickups<?php if($bench=get_user_meta($tech,'bcl_bench',true)):?>. The bench is in <?=esc_html($bench)?>, and the exact address is shared once you book<?php endif?>.</p>
    <ul class="area-chips"><?php foreach((array)bcl_meta($p,'areas') as $a):?><li><?=bct_icon('map-pin',15)?><?=esc_html($a)?></li><?php endforeach?></ul>

    <h2>Open times</h2>
    <p><?=esc_html(implode(', ',(array)bcl_meta($p,'days')))?>, <?=esc_html(strtolower(implode(', ',$windows)))?>. Book up to <?=BCL_HORIZON?> days ahead.</p>
    <div class="week" aria-label="Open time windows over the next two weeks">
    <?php for($d=0;$d<14;$d++):
        $day=bcl_today()->modify("+$d days")->format('Y-m-d');
        $free=$open[$day]??[];?>
        <a class="day <?=$free?'':'closed'?>" style="--d:<?=$d?>" href="<?=esc_url(add_query_arg(urlencode_deep(['date'=>$day,'window'=>$free[0]??'','items'=>$items,'mode'=>$mode]),get_permalink($p)).'#book')?>" <?=$free?'':'aria-disabled="true" tabindex="-1"'?>>
            <b><?=$d===0?'Today':esc_html(bct_day($day,'D'))?></b><small><?=esc_html(bct_day($day,'M j'))?></small>
            <span class="slots" aria-hidden="true"><?php foreach(array_keys(BCL_WINDOWS) as $w):?><i class="<?=!bcl_bookable($p,$day,$w)?'none':(in_array($w,$free,true)?'free':'taken')?>" title="<?=esc_attr($w)?>"></i><?php endforeach?></span>
            <span class="sr"><?=$free?'Open: '.esc_html(strtolower(implode(', ',$free))):'Not available'?></span>
        </a>
    <?php endfor?>
    </div>
    <p class="legend muted"><span><i class="free"></i>Open</span><span><i class="taken"></i>Booked</span><span><i class="none"></i>Not working</span> · Dots show morning, afternoon and evening.</p>

    <h2>Cancellation</h2>
    <p><b><?=esc_html(bcl_meta($p,'policy'))?>.</b> <?=esc_html(BCL_POLICIES[bcl_meta($p,'policy')]??'')?> Cancelling frees the time for other customers.</p>

    <section class="tech-card" aria-label="Your technician">
        <?=bct_avatar($tech,72)?>
        <div>
            <h2>Meet <?=esc_html($tech_name)?></h2>
            <p class="muted"><?=esc_html(get_user_meta($tech,'bcl_specialty',true))?></p>
            <ul class="tech-facts">
                <li><?=bct_icon('wrench',16)?><b data-count="<?=bcl_tech_jobs($tech)?>"><?=bcl_tech_jobs($tech)?></b>&nbsp;repairs completed</li>
                <li><?=bct_icon('calendar-days',16)?>Fixing since <?=esc_html($since)?></li>
                <?php if($response):?><li><?=bct_icon('message-circle',16)?>Usually replies <?=esc_html($response)?></li><?php endif?>
                <?php if(bct_verified($tech)):?><li class="ok"><?=bct_icon('badge-check',16)?><?=esc_html(get_user_meta($tech,'bcl_cert',true))?>, checked by Benchcall</li><?php endif?>
                <?php if(bcl_top_bench($tech)):?><li class="top"><?=bct_icon('thumbs-up',16)?>Top Bench technician</li><?php endif?>
            </ul>
            <?php if($bio=get_user_meta($tech,'bcl_bio',true)):?><p><?=esc_html($bio)?></p><?php endif?>
            <a class="text-link" href="<?=esc_url(get_author_posts_url($tech))?>">View profile<?=$others?' and '.count($others).' more listing'.(count($others)>1?'s':''):''?><?=bct_icon('arrow-right',16)?></a>
        </div>
    </section>

    <h2 class="spaced">Customer reviews</h2>
    <?php bct_reviews_list($p->ID)?>

    <?php if($member && !$owner):?>
    <details class="report"><summary><?=bct_icon('flag',16)?>Report this listing</summary>
        <form method="post"><?php bct_nonce('report')?><input type="hidden" name="service" value="<?=(int)$p->ID?>">
            <label>What’s wrong?<select name="reason"><?php foreach(BCL_REPORT_REASONS as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>Details (optional)<textarea name="details" rows="3" maxlength="1000"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<aside class="book-card" id="book">
    <p class="book-price"><b><?=esc_html(bcl_money($price))?></b> per device<?php if($multi):?><span class="multi-note"><?=esc_html(bcl_money($multi))?> each from <?=BCL_MULTI_FROM?> devices</span><?php endif?></p>
    <?php if(bcl_sample($p)):?><p class="hint"><?=bct_icon('info',16)?>Sample listing. Try the booking flow. Nobody reads this inbox.</p><?php endif?>
    <?php if($owner):?>
    <p>This is your listing.</p><a class="btn" href="<?=esc_url(bcl_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit listing</a>
    <?php else:?>
    <form id="booking" method="<?=$member?'post':'get'?>" action="<?=esc_url($member?get_permalink($p):bcl_url('join'))?>"
        data-price="<?=esc_attr($price)?>" data-multi="<?=esc_attr($multi)?>" data-from="<?=BCL_MULTI_FROM?>" data-callout="<?=esc_attr($callout)?>"
        data-address-modes="<?=esc_attr(wp_json_encode(BCL_ADDRESS_MODES))?>" data-open="<?=esc_attr(wp_json_encode($open))?>" data-icon="<?=esc_attr(BCL_CATEGORIES[$cat]??'wrench')?>">
        <?php if($member):bct_nonce();?><input type="hidden" name="service" value="<?=(int)$p->ID?>"><?php else:?><input type="hidden" name="return_id" value="<?=(int)$p->ID?>"><?php endif?>
        <div class="segmented intent" role="radiogroup" aria-label="Book or ask">
            <label><input type="radio" name="intent" value="book" <?=($context['intent']??'')!=='enquire'?'checked':''?>><span><?=$instant?'Book now':'Request a time'?></span></label>
            <label><input type="radio" name="intent" value="enquire" <?php checked($context['intent']??'','enquire')?>><span>Ask for a quote</span></label>
        </div>
        <fieldset class="mode-pick"><legend>How should it be fixed?</legend>
            <?php foreach($modes as $m):?><label><input type="radio" name="mode" value="<?=esc_attr($m)?>" <?php checked($m,$mode)?>><span><?=bct_icon(BCL_MODES[$m],18)?><?=esc_html($m)?></span></label><?php endforeach?>
        </fieldset>
        <div class="pair tight">
            <label>Date<input type="date" name="date" min="<?=esc_attr(array_key_first($open)??wp_date('Y-m-d'))?>" max="<?=esc_attr(bcl_today()->modify('+'.BCL_HORIZON.' days')->format('Y-m-d'))?>" value="<?=esc_attr($date)?>" <?=$member?'required':''?>></label>
            <label>Time<?php bct_window_select('window',$window,$windows)?></label>
        </div>
        <small id="date-warn" class="warn" hidden><?=bct_icon('info',14)?><span></span></small>
        <label>Devices<select name="items"><?php for($n=1;$n<=$max;$n++):?><option value="<?=$n?>" <?php selected($n,$items)?>><?=$n?> device<?=$n>1?'s':''?></option><?php endfor?></select></label>
        <div class="tray" id="tray" aria-hidden="true"></div><template id="tray-icon"><?=bct_icon(BCL_CATEGORIES[$cat]??'wrench',24)?></template>
        <div class="quote" aria-live="polite">
            <div class="quote-row"><span id="q-line"><?=esc_html(bcl_money($price))?> × <?=$items?> device</span><b id="q-sub"></b></div>
            <div class="quote-row saving" id="q-multi" hidden><span>Multi-device price applied</span><b>from <?=BCL_MULTI_FROM?> devices</b></div>
            <div class="quote-row" id="q-callout" hidden><span>Callout fee, once per job</span><b><?=esc_html(bcl_money($callout))?></b></div>
            <div class="quote-row total"><span>Estimated total</span><b id="q-total">$0</b></div>
        </div>
        <?php if($member):?>
        <div id="booking-only">
            <label>Device make and model<input name="device" maxlength="80" required placeholder="For example, Pixel 7, 2019 laptop, front-load washer"></label>
            <label>What’s wrong?<textarea name="issue" rows="2" maxlength="600" required placeholder="What happens, since when, anything you’ve tried"></textarea></label>
            <label id="address-field">Address for the visit or pickup<textarea name="address" rows="2" maxlength="300" required placeholder="Street, unit, gate code"></textarea><small class="muted"><?=bct_icon('lock',13)?>Only the technician sees this, after accepting.</small></label>
        </div>
        <label>Message to the technician<textarea name="message" rows="3" required maxlength="2000" placeholder="Anything that helps: parking, pets, best phone number"></textarea></label>
        <button class="btn go wide" name="bcl_action" id="submit-booking" value="book" data-book="<?=$instant?'Book now':'Request this time'?>"><?=$instant?'Book now':'Request this time'?></button>
        <?php else:?>
        <button class="btn go wide" id="submit-booking">Continue</button>
        <button class="btn line wide" formaction="<?=esc_url(bcl_url('login'))?>">I have an account</button>
        <?php endif?>
        <p class="fine" id="fine-book"><?=$instant?'Instant book confirms this time straight away.':'Nothing is booked until the technician accepts.'?> You pay the technician directly, after the repair.</p>
        <p class="fine" id="fine-ask" hidden>Describe the fault, another time or several devices. The technician can reply with a custom quote you accept in one click.</p>
    </form>
    <?php endif?>
</aside>
</div>
<?php if(!$owner):?><div class="mobile-book only-mobile"><span><b><?=esc_html(bcl_money($price))?></b> per device</span><a class="btn go" href="#book">Check times</a></div><?php endif?>
<?php if($others):?>
<section class="section"><h2>More from <?=esc_html($tech_name)?></h2>
<div class="cards"><?php foreach(array_values($others) as $i=>$s)bct_card($s,$i); ?></div></section>
<?php endif?>
</div>
