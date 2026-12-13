<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$context=pkn_context();
$connectors=(array)pkn_meta($p,'connectors');
$connector=in_array($context['connector']??'',$connectors,true)?$context['connector']:$connectors[0];
$date=pkn_date($context['date']??'')?$context['date']:'';
$open=(int)pkn_meta($p,'open');
$close=(int)pkn_meta($p,'close');
$start=isset($context['start']) && ctype_digit((string)$context['start'])?(int)$context['start']:$open;
$hours=max(1,min(PKN_MAX_HOURS,(int)($context['hours']??2)));
if($date && !isset($context['start']))$start=pkn_open_hours($p,$date,$hours)[0]??$open;
$owner=(int)$p->post_author===get_current_user_id();
$member=is_user_logged_in();
$host=(int)$p->post_author;
$kw=(float)pkn_meta($p,'kw');
$rate=(float)pkn_meta($p,'rate');
$amenities=(array)pkn_meta($p,'amenities');
$others=array_filter(pkn_host_chargers($host,'publish'),fn($c)=>$c->ID!==$p->ID);
$since=get_user_meta($host,'pkn_since',true)?:wp_date('Y',strtotime(get_userdata($host)->user_registered));
$response=get_user_meta($host,'pkn_response',true);
?>
<div class="wrap section listing">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(pkn_url('chargers',$context))?>"><?=pkt_icon('arrow-left',16)?>Find a charger</a><span>/</span><a href="<?=esc_url(pkn_url('chargers',['area'=>pkn_meta($p,'area')]))?>"><?=esc_html(pkn_meta($p,'area'))?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=pkt_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<div class="listing-head">
    <h1><?=esc_html($p->post_title)?></h1>
    <div class="listing-meta"><?php pkt_stars($p->ID)?><span><?=pkt_icon('map-pin',16)?><?=esc_html(pkn_meta($p,'area'))?>, Portland</span><?php if(pkn_meta($p,'instant')):?><span class="tag inline"><?=pkt_icon('zap',14)?>Instant booking</span><?php endif?><?php pkt_save_button($p)?></div>
</div>
<div class="gallery">
    <img class="hero-photo" src="<?=esc_url(pkn_media($p))?>" width="960" height="640" alt="<?=esc_attr(pkn_meta($p,'access').' EV charger in '.pkn_meta($p,'area'))?>" fetchpriority="high">
    <div id="map" class="map small" data-points="<?=esc_attr(wp_json_encode([['id'=>$p->ID,'lat'=>(float)pkn_meta($p,'lat'),'lng'=>(float)pkn_meta($p,'lng'),'area'=>true]]))?>" role="region" aria-label="Approximate area of this charger"></div>
</div>
<div class="split">
<div class="listing-body">
    <section class="plate" aria-label="Charger specifications">
        <div><small>Output</small><b><?=esc_html($kw)?> kW</b><span><?=esc_html(pkn_meta($p,'level'))?></span></div>
        <div><small>Connector</small><b><?=esc_html(implode(' + ',$connectors))?></b><span><?=count($connectors)>1?'Choose when you book':esc_html(['J1772'=>'Most EVs; Teslas need an adapter','NACS'=>'Tesla and newer EVs','CCS1'=>'Most non-Tesla EVs','CHAdeMO'=>'Nissan Leaf and older EVs'][$connectors[0]]??'')?></span></div>
        <div><small>Range added</small><b>~<?=pkt_miles($kw)?> mi</b><span>per hour of charging</span></div>
        <div><small>Energy price</small><b><?=esc_html(pkn_money(round($rate/$kw,2)))?></b><span>per kWh at full output</span></div>
    </section>
    <p class="muted plate-note">Range assumes 3.5 miles per kWh. Your car may draw less than the charger’s full output.</p>

    <h2>About this charger</h2>
    <p class="prose"><?=nl2br(esc_html($p->post_content))?></p>
    <ul class="features">
        <li><?=pkt_icon(['Garage'=>'warehouse','Driveway'=>'house','Curbside'=>'navigation','Private lot'=>'square-parking'][pkn_meta($p,'access')]??'square-parking',20)?><?=esc_html(pkn_meta($p,'access'))?> parking</li>
        <?php foreach($amenities as $a):?><li><?=pkt_icon(PKN_AMENITIES[$a]??'circle-check',20)?><?=esc_html($a)?></li><?php endforeach?>
    </ul>

    <h2>Open hours</h2>
    <p><?=esc_html(implode(', ',(array)pkn_meta($p,'days')))?>, <?=esc_html(pkn_hour_label($open))?> to <?=esc_html(pkn_hour_label($close))?>. Book up to <?=PKN_MAX_HOURS?> hours per session, up to <?=PKN_HORIZON?> days ahead.</p>
    <div class="week" aria-label="Free hours over the next 7 days">
    <?php for($d=0;$d<7;$d++):
        $local_day=pkn_now()->modify("+$d days");
        $day=$local_day->format('Y-m-d');
        $free=pkn_open_hours($p,$day);
        $slots=pkn_open_hours($p,$day,$hours);
        $openday=in_array($local_day->format('D'),(array)pkn_meta($p,'days'),true);?>
        <a class="day <?=$free?'':'closed'?>" href="<?=esc_url(add_query_arg(urlencode_deep(['date'=>$day,'start'=>$slots[0]??$free[0]??'','hours'=>$slots?$hours:1,'connector'=>$connector]),get_permalink($p)).'#book')?>" <?=$free?'':'aria-disabled="true" tabindex="-1"'?>>
            <b><?=esc_html($d===0?'Today':$local_day->format('D'))?></b><small><?=esc_html($local_day->format('M j'))?></small>
            <span class="hours-bar" aria-hidden="true"><?php for($h=$open;$h<$close;$h++):?><i class="<?=in_array($h,$free,true)?'free':''?>"></i><?php endfor?></span>
            <small><?=$free?count($free).' free hour'.(count($free)>1?'s':''):($openday?'Fully booked':'Closed')?></small>
        </a>
    <?php endfor?>
    </div>

    <h2>Cancellation</h2>
    <p><b><?=esc_html(pkn_meta($p,'policy'))?>.</b> <?=esc_html(PKN_POLICIES[pkn_meta($p,'policy')]??'')?> Cancelling releases the hours for other drivers.</p>

    <section class="host-card" aria-label="Your host">
        <?=pkt_avatar($host,64)?>
        <div>
            <h2>Hosted by <?=esc_html(get_the_author_meta('display_name',$host))?></h2>
            <p class="muted">Hosting since <?=esc_html($since)?><?=$response?', usually replies '.esc_html($response):''?>.</p>
            <?php if($bio=get_user_meta($host,'pkn_bio',true)):?><p><?=esc_html($bio)?></p><?php endif?>
            <a class="text-link" href="<?=esc_url(get_author_posts_url($host))?>">View host profile<?=$others?' and '.count($others).' more charger'.(count($others)>1?'s':''):''?></a>
        </div>
    </section>

    <h2 class="spaced">Driver reviews</h2>
    <?php pkt_reviews_list($p->ID)?>

    <?php if($member && !$owner):?>
    <details class="report"><summary><?=pkt_icon('flag',16)?>Report this listing</summary>
        <form method="post"><?php pkt_nonce('report')?><input type="hidden" name="charger" value="<?=(int)$p->ID?>">
            <label>What’s wrong?<select name="reason"><?php foreach(['Charger doesn’t match the listing','Unsafe equipment or parking','Pricing or payment problem','Spam or fake listing','Something else'] as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>Details (optional)<textarea name="details" rows="3" maxlength="1000"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<aside class="book-card" id="book">
    <p class="book-price"><b><?=esc_html(pkn_money($rate))?></b> per hour</p>
    <?php if(pkn_sample($p)):?><p class="hint"><?=pkt_icon('info',16)?>Sample listing. Try the booking flow. Nobody reads this inbox.</p><?php endif?>
    <?php if($owner):?>
    <p>This is your listing.</p><a class="btn" href="<?=esc_url(pkn_url('account',['tab'=>'chargers','edit'=>$p->ID]))?>">Edit listing</a>
    <?php else:?>
    <form id="booking" method="<?=$member?'post':'get'?>" action="<?=esc_url($member?get_permalink($p):pkn_url('join'))?>" data-availability="<?=esc_url(rest_url('wattperch/v1/chargers/'.$p->ID.'/starts'))?>" data-rate="<?=esc_attr($rate)?>" data-kw="<?=esc_attr($kw)?>" data-open="<?=$open?>" data-close="<?=$close?>">
        <?php if($member):pkt_nonce();?><input type="hidden" name="charger" value="<?=(int)$p->ID?>"><?php else:?><input type="hidden" name="return_id" value="<?=(int)$p->ID?>"><?php endif?>
        <div class="segmented intent" role="radiogroup" aria-label="Booking or question">
            <label><input type="radio" name="intent" value="book" <?=($context['intent']??'')!=='enquire'?'checked':''?>><span><?=pkn_meta($p,'instant')?'Book now':'Request booking'?></span></label>
            <label><input type="radio" name="intent" value="enquire" <?php checked($context['intent']??'','enquire')?>><span>Ask a question</span></label>
        </div>
        <label>Connector<select name="connector"><?php foreach($connectors as $c):?><option value="<?=esc_attr($c)?>" <?php selected($c,$connector)?>><?=esc_html(PKN_CONNECTORS[$c])?></option><?php endforeach?></select></label>
        <div id="when">
            <label>Date (Portland time)<input type="date" name="date" min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(pkn_now()->modify('+'.PKN_HORIZON.' days')->format('Y-m-d'))?>" value="<?=esc_attr($date)?>" required></label>
            <div class="pair tight">
                <label>Start<select name="start"><?php for($h=$open;$h<$close;$h++):?><option value="<?=$h?>" <?php selected($h,$start)?>><?=esc_html(pkn_hour_label($h))?></option><?php endfor?></select></label>
                <label>Hours<select name="hours"><?php for($h=1;$h<=PKN_MAX_HOURS;$h++):?><option value="<?=$h?>" <?php selected($h,$hours)?>><?=$h?></option><?php endfor?></select></label>
            </div>
            <small id="slot-note" role="status" hidden></small>
            <div class="quote" aria-live="polite">
                <div class="meter" aria-hidden="true"><span id="meter-fill"></span></div>
                <div class="quote-row"><span>Up to <b id="q-kwh"><?=esc_html(round($kw*$hours,1))?></b> kWh, about <b id="q-miles"><?=pkt_miles($kw,$hours)?></b> miles</span></div>
                <div class="quote-row total"><span id="q-line"><?=esc_html(pkn_money($rate))?> × <?=$hours?> hour<?=$hours===1?'':'s'?></span><b id="q-total"><?=esc_html(pkn_money($rate*$hours))?></b></div>
                <small id="q-warn" class="warn" hidden>That session runs past closing time. Pick an earlier start or fewer hours.</small>
            </div>
        </div>
        <?php if($member):?>
        <label>Your car (optional)<input name="vehicle" maxlength="60" placeholder="For example, 2022 Kia EV6"></label>
        <label>Message to the host<textarea name="message" rows="3" required maxlength="2000" placeholder="Arrival time, your car’s port side, anything the host should know"></textarea></label>
        <button class="btn charge wide" name="pkn_action" id="submit-booking" value="book"><?=pkn_meta($p,'instant')?'Book now':'Request booking'?></button>
        <?php else:?>
        <button class="btn charge wide" id="submit-booking">Continue</button>
        <button class="btn line wide" formaction="<?=esc_url(pkn_url('login'))?>">I have an account</button>
        <?php endif?>
        <p class="fine"><?=pkn_meta($p,'instant')?'Instant booking confirms these hours straight away.':'Nothing is booked until the host confirms.'?> You pay the host directly, using the method you agree in messages.</p>
    </form>
    <?php endif?>
</aside>
</div>
<?php if(!$owner):?><div class="mobile-book only-mobile"><span><b><?=esc_html(pkn_money($rate))?></b> per hour</span><a class="btn charge" href="#book">Check times</a></div><?php endif?>
<?php if($others):?>
<section class="section"><h2>More from <?=esc_html(get_the_author_meta('display_name',$host))?></h2>
<div class="cards"><?php foreach(array_values($others) as $i=>$c)pkt_card($c,$i); ?></div></section>
<?php endif?>
</div>
