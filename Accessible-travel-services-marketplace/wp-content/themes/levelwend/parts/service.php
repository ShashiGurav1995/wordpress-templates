<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$uid=(int)$p->post_author;
$me=get_current_user_id();
$own=$me===$uid;
[$cat_label,$cat_icon,$unit]=lvw_cat($p);
[$min,$max]=lvw_qty_range($p);
$features=lvw_features($p);
$measures=lvt_measures($p);
$calendar=lvw_calendar($p,28);
$range=in_array($unit,LVW_RANGE_UNITS,true);
$timed=in_array($unit,['trip','hour','plan'],true);
$qty_label=LVW_UNITS[$unit][2];
[$score,$count]=lvw_rating($p->ID);
[$acc,$acc_n]=lvw_accuracy($p->ID);
$checked=lvw_meta($p,'access_checked');
$first=array_key_first(array_filter($calendar,fn($v)=>$v>0));
$similar=array_slice(array_values(array_filter(lvw_live(),fn($s)=>$s->ID!==$p->ID && (lvw_meta($s,'cat')===lvw_meta($p,'cat') || lvw_meta($s,'place')===lvw_meta($p,'place')))),0,4);
$login=lvw_url('login',['return_id'=>$p->ID]);
?>
<article class="wrap section service" data-service="<?=(int)$p->ID?>" <?=lvt_fit_attrs($p)?>>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(lvw_url('services'))?>">Services</a><?=lvt_icon('chevron-right',15)?><a href="<?=esc_url(lvw_url('services',['type'=>lvw_meta($p,'cat')]))?>"><?=esc_html($cat_label)?></a><?=lvt_icon('chevron-right',15)?><span aria-current="page"><?=esc_html($p->post_title)?></span></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=lvt_icon('circle-check',20)?>Thanks. A moderator will look at your report.</p><?php endif?>
<header class="svc-head">
    <p class="svc-kicker"><?=lvt_icon($cat_icon,18)?><?=esc_html($cat_label)?> in <?=esc_html(lvw_place($p))?>, <?=esc_html(LVW_PLACES[lvw_meta($p,'place')][1]??'')?></p>
    <h1><?=esc_html($p->post_title)?></h1>
    <div class="svc-meta">
        <?=lvt_stars($p->ID)?><?=lvt_accuracy($p->ID)?>
        <?php if($checked):?><span class="pill ok"><?=lvt_icon('badge-check',15)?>Access checked</span><?php endif?>
        <a class="text-link" href="<?=esc_url(get_author_posts_url($uid))?>"><?=esc_html(lvw_business($uid))?></a>
        <span class="svc-tools"><?php lvt_save_button($p); lvt_compare_button($p)?></span>
    </div>
</header>

<div class="svc-hero">
    <figure class="svc-photo"><img src="<?=esc_url(lvw_media($p))?>" width="960" height="720" alt="<?=esc_attr($p->post_title)?>, photo from the provider"></figure>
    <?php if($measures):?>
    <dl class="measure-board" aria-label="Measured access details">
        <?php foreach($measures as $i=>[$icon,$label,$value]):$num=(int)$value;$suffix=trim(str_replace((string)$num,'',$value));?>
        <div style="--i:<?=$i?>"><dt><?=lvt_icon($icon,20)?><?=esc_html($label)?></dt><dd><b data-count="<?=$num?>"><?=$num?></b><?=$suffix?' '.esc_html($suffix):''?></dd></div>
        <?php endforeach?>
        <p class="board-note"><?=$checked?lvt_icon('badge-check',16).'Checked with the provider by a moderator.':lvt_icon('info',16).'Measured by the provider. Not yet checked by a moderator.'?></p>
    </dl>
    <?php endif?>
</div>

<div class="svc-grid">
<div class="svc-main">
    <section class="block">
        <h2>About this service</h2>
        <p class="about"><?=nl2br(esc_html($p->post_content))?></p>
        <?php if(lvw_meta($p,'includes')):?><p class="includes"><?=lvt_icon('circle-check',18)?><span><b>Included:</b> <?=esc_html(lvw_meta($p,'includes'))?></span></p><?php endif?>
        <?php if($unit==='person'):?><p class="includes"><?=lvt_icon('clock',18)?><span><b>Runs</b> <?=esc_html(implode(', ',(array)lvw_meta($p,'days')))?> at <?=esc_html(lvw_hour_label(lvw_meta($p,'start')))?>, for <?=esc_html(lvw_meta($p,'duration')>=60?rtrim(rtrim(number_format(lvw_meta($p,'duration')/60,1),'0'),'.').' hours':lvw_meta($p,'duration').' minutes')?>. Up to <?=(int)$max?> guests per booking.</span></p><?php endif?>
        <?php if($unit==='night' && $min>1):?><p class="includes"><?=lvt_icon('calendar',18)?><span><b>Minimum stay</b> <?=(int)$min?> nights.</span></p><?php endif?>
        <?php if($unit==='hour' && $min>1):?><p class="includes"><?=lvt_icon('timer',18)?><span><b>Minimum booking</b> <?=(int)$min?> hours.</span></p><?php endif?>
    </section>

    <section class="block access-panel" id="access" aria-labelledby="access-h">
        <h2 id="access-h">Access details</h2>
        <p class="fit-note" data-fit-note hidden></p>
        <ul class="feature-grid">
            <?php foreach($features as $i=>$k):?><li style="--i:<?=$i?>"><?=lvt_icon(LVW_FEATURES[$k][1],22)?><span><?=esc_html(LVW_FEATURES[$k][0])?></span></li><?php endforeach?>
        </ul>
        <?php $missing=array_diff(array_keys(LVW_FEATURES),$features); if($missing):?>
        <details class="not-offered"><summary>Not offered (<?=count($missing)?>)</summary><ul><?php foreach($missing as $k):?><li><?=esc_html(LVW_FEATURES[$k][0])?></li><?php endforeach?></ul></details>
        <?php endif?>
        <h3>Access statement</h3>
        <blockquote class="statement"><?=nl2br(esc_html(lvw_meta($p,'statement')))?><cite>Written by <?=esc_html(lvw_business($uid))?></cite></blockquote>
        <?php if(lvw_meta($p,'terrain')):?><p class="includes"><?=lvt_icon('route',18)?><span><b>Route and surface:</b> <?=esc_html(lvw_meta($p,'terrain'))?></span></p><?php endif?>
        <?php if(lvw_meta($p,'limits')):?><div class="limits"><h3><?=lvt_icon('info',19)?>Might not suit everyone</h3><p><?=nl2br(esc_html(lvw_meta($p,'limits')))?></p></div><?php endif?>
        <p class="fine">Something you need isn’t listed? <a href="#ask" data-open-ask>Ask the provider</a> before you book.</p>
    </section>

    <section class="block" aria-labelledby="cal-h">
        <h2 id="cal-h">Availability</h2>
        <p class="muted">The next four weeks. <?=$range?'Every '.($unit==='night'?'night of your stay':'day of your hire').' needs a free place.':($unit==='person'?'Places left per session.':'Bookings left per day.')?> Choose a day to start your request.</p>
        <div class="calendar" role="group" aria-label="Choose a start date">
        <?php foreach($calendar as $day=>$free):$d=lvw_date($day);?>
            <button type="button" class="day<?=$free<0?' closed':($free===0?' full':'')?>" data-day="<?=esc_attr($day)?>" <?=$free<1?'disabled':''?> aria-label="<?=esc_attr(lvw_date_label($day).': '.($free<0?'closed':($free===0?'fully booked':$free.' available')))?>">
                <small><?=esc_html($d->format('D'))?></small><b><?=esc_html($d->format('j'))?></b><span><?=$free<0?'–':($free===0?'Full':($unit==='person'?$free.' left':'Open'))?></span>
            </button>
        <?php endforeach?>
        </div>
        <p class="legend"><span class="dot open"></span>Open <span class="dot full"></span>Fully booked <span class="dot closed"></span>Closed</p>
    </section>

    <section class="block provider-block" aria-labelledby="prov-h">
        <h2 id="prov-h">Your provider</h2>
        <div class="provider-wide">
            <?=lvt_avatar($uid,72)?>
            <div>
                <h3><a href="<?=esc_url(get_author_posts_url($uid))?>"><?=esc_html(lvw_business($uid))?></a></h3>
                <p class="muted"><?=esc_html(get_the_author_meta('display_name',$uid))?> · based in <?=esc_html(LVW_PLACES[lvw_umeta($uid,'base')][0]??'')?> · on Levelwend since <?=esc_html(lvw_umeta($uid,'since'))?></p>
                <p class="provider-meta"><?=lvt_stars($uid,true)?>
                    <?php if(lvw_umeta($uid,'led')):?><span class="pill led"><?=lvt_icon('heart-handshake',14)?>Disabled-led</span><?php endif?>
                    <?php if(lvw_verified($uid)):?><span class="pill ok"><?=lvt_icon('shield-check',14)?>Credentials checked</span><?php else:?><span class="pill"><?=lvt_icon('clock',14)?>Credentials being checked</span><?php endif?></p>
            </div>
        </div>
        <?php if(lvw_umeta($uid,'story')):?><p><?=esc_html(lvw_umeta($uid,'story'))?></p><?php endif?>
        <dl class="facts">
            <div><dt>Replies</dt><dd><?=esc_html(ucfirst(lvw_umeta($uid,'reply')?:'within a day'))?></dd></div>
            <?php if(lvw_umeta($uid,'languages')):?><div><dt>Languages</dt><dd><?=esc_html(lvw_umeta($uid,'languages'))?></dd></div><?php endif?>
            <div><dt>Declared</dt><dd><?=esc_html(implode(', ',lvt_creds($uid))?:'Not yet')?></dd></div>
        </dl>
    </section>

    <section class="block" id="reviews" aria-labelledby="rev-h">
        <h2 id="rev-h">Reviews</h2>
        <?php if($count):?>
        <div class="rev-summary">
            <p><b><?=esc_html($score)?></b><span><?=lvt_icon('star',16)?><?=(int)$count?> review<?=$count===1?'':'s'?></span></p>
            <?php if($acc_n):?><div class="acc-meter" data-reveal><span>Access details accurate</span><span class="meter-bar"><i style="--w:<?=(int)$acc?>%"></i></span><b><?=(int)$acc?>%</b></div><?php endif?>
        </div>
        <?php endif?>
        <?php lvt_reviews_list($p->ID)?>
        <p class="fine">Only travellers with a completed booking can review, and a moderator approves every review.</p>
    </section>

    <?php if($me && !$own):?>
    <details class="report">
        <summary><?=lvt_icon('flag',16)?>Report this service</summary>
        <form method="post" class="stack"><?php lvt_nonce('report')?><input type="hidden" name="service" value="<?=(int)$p->ID?>">
            <label>Reason<select name="reason"><?php foreach(lvw_report_reasons() as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>What happened (optional)<textarea name="details" rows="3" maxlength="1500"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<aside class="svc-side">
<div class="book-card" id="book">
    <p class="book-price"><b><?=esc_html(lvw_money(lvw_meta($p,'price')))?></b> per <?=esc_html(lvt_unit($p))?></p>
    <p class="book-rating"><?=lvt_stars($p->ID)?></p>
    <?php if($own):?>
        <p class="notice">This is your service. <a href="<?=esc_url(lvw_url('account',['tab'=>'services','edit'=>$p->ID]))?>">Edit it</a> in your account.</p>
    <?php else:?>
    <form method="post" id="book-form" class="stack" data-price="<?=esc_attr(lvw_meta($p,'price'))?>" data-unit="<?=esc_attr($unit)?>" data-range="<?=$range?1:0?>" data-word="<?=esc_attr(lvw_unit_word($unit))?>" data-words="<?=esc_attr(lvw_unit_word($unit,2))?>" data-free="<?=esc_attr(wp_json_encode($calendar))?>">
        <?php lvt_nonce('book')?><input type="hidden" name="service" value="<?=(int)$p->ID?>">
        <label><?=$range?($unit==='night'?'Check-in':'First day'):'Date'?><input type="date" name="date" required value="<?=esc_attr($first??'')?>" min="<?=esc_attr(lvw_now()->modify('+1 day')->format('Y-m-d'))?>" max="<?=esc_attr(lvw_now()->modify('+'.LVW_BOOK_DAYS.' days')->format('Y-m-d'))?>"></label>
        <?php if($min!==$max):?>
        <div class="field-label" id="qty-l"><?=esc_html($qty_label)?></div>
        <div class="stepper" role="group" aria-labelledby="qty-l"><button type="button" data-step="-1"><?=lvt_icon('minus',18)?><span class="sr">Fewer</span></button><input name="qty" type="number" inputmode="numeric" min="<?=(int)$min?>" max="<?=(int)$max?>" value="<?=(int)$min?>" aria-labelledby="qty-l"><button type="button" data-step="1"><?=lvt_icon('plus',18)?><span class="sr">More</span></button></div>
        <?php else:?><input type="hidden" name="qty" value="<?=(int)$min?>"><?php endif?>
        <?php if($timed):?>
        <label><?=$unit==='trip'?'Pickup time':($unit==='plan'?'Call time':'Start time')?><select name="time"><?php for($h=6;$h<=22;$h++):?><option value="<?=$h?>" <?php selected($h,10)?>><?=esc_html(lvw_hour_label($h))?></option><?php endfor?></select></label>
        <?php endif?>
        <div class="quote" aria-live="polite">
            <p><span id="q-line"></span><span id="q-sub"></span></p>
            <p id="q-span" class="fine"></p>
            <p class="q-total"><span>Total</span><b id="q-total"><?=esc_html(lvw_money(lvw_total($p,$min)))?></b></p>
            <p id="q-warn" class="warn" hidden></p>
        </div>
        <?php if($me):?>
        <label>Message for the provider (optional)<textarea name="message" rows="2" maxlength="2000" placeholder="Who’s travelling and anything that would help"></textarea></label>
        <button class="btn sun wide" id="book-submit"><?=lvt_icon('calendar-days',19)?>Request to book</button>
        <?php else:?>
        <a class="btn sun wide" href="<?=esc_url($login)?>"><?=lvt_icon('calendar-days',19)?>Log in to request</a>
        <?php endif?>
        <p class="fine center">You won’t pay yet. Your places are held while <?=esc_html(lvw_business($uid))?> confirms, usually <?=esc_html(lvw_umeta($uid,'reply')?:'within a day')?>.</p>
    </form>
    <div class="ask" id="ask">
        <button type="button" class="btn line wide" data-toggle-ask aria-expanded="false" aria-controls="ask-form"><?=lvt_icon('message-circle',18)?>Ask a question</button>
        <?php if($me):?>
        <form method="post" class="stack" id="ask-form" hidden><?php lvt_nonce('enquire')?><input type="hidden" name="service" value="<?=(int)$p->ID?>">
            <label>Your question<textarea name="message" rows="3" required maxlength="2000" placeholder="For example, is the shower seat padded? Can you take a 72 cm powerchair?"></textarea></label>
            <button class="btn wide">Send question</button>
            <p class="fine">The provider can answer, or send you a custom offer for your dates.</p>
        </form>
        <?php else:?><p id="ask-form" hidden><a class="btn wide" href="<?=esc_url($login)?>">Log in to ask</a></p><?php endif?>
    </div>
    <?php endif?>
</div>
</aside>
</div>

<?php if($similar):?>
<section class="section similar" aria-labelledby="sim-h">
    <h2 id="sim-h">You might also like</h2>
    <div class="grid cards"><?php foreach($similar as $i=>$s)lvt_card($s,$i)?></div>
</section>
<?php endif?>
<?php if(!$own):?>
<div class="jump-bar only-mobile" data-jump><p><b><?=esc_html(lvw_money(lvw_meta($p,'price')))?></b> per <?=esc_html(lvt_unit($p))?></p><a class="btn sun" href="#book">Check dates</a></div>
<?php endif?>
</article>
