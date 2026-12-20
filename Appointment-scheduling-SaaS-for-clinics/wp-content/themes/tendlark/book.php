<?php
$ws=tt_booking_ws();
$notice=$GLOBALS['tl_notice']??'';
$base=tl_url('book/'.$ws->post_name);
$phone=tl_meta($ws,'phone');
$address=tl_meta($ws,'address');
$manage=tl_query('manage');
$appt=$manage?tl_appt_by_token($manage):null;
if($appt && (int)$appt->post_parent!==$ws->ID)$appt=null;
?>
<div class="book wrap">
    <header class="book-head reveal">
        <span class="book-logo" style="--c:<?=esc_attr(TL_COLORS[$ws->ID%count(TL_COLORS)])?>"><?=esc_html(tt_initials($ws->post_title))?></span>
        <div>
            <h1><?=esc_html($ws->post_title)?></h1>
            <p class="muted"><?=esc_html(TL_SPECIALTIES[tl_meta($ws,'specialty','other')]??'')?><?php if($address):?> · <?=tt_icon('map-pin',14)?><?=esc_html($address)?><?php endif?><?php if($phone):?> · <?=tt_icon('phone',14)?><a href="tel:<?=esc_attr(preg_replace('/[^\d+]/','',$phone))?>"><?=esc_html($phone)?></a><?php endif?></p>
        </div>
    </header>
    <?php if(tl_is_sample($ws)):?><p class="notice info"><?=tt_icon('info',18)?>This is a fictional sample clinic for the Tendlark demo. Bookings you make here go into the demo calendar.</p><?php endif?>

<?php if($manage):?>
    <?php if(!$appt):?>
    <div class="book-card"><h2>We couldn't find that appointment</h2><p>The link may be incomplete. Please check your confirmation email or call the clinic.</p><a class="btn btn-primary" href="<?=esc_url($base)?>"><span>Book an appointment</span></a></div>
    <?php else: $v=tl_appt_view($appt); $cut=(int)tl_meta($ws,'cutoff',24); $can=in_array($v['status'],['requested','confirmed'],true)&&$v['start']-$cut*HOUR_IN_SECONDS>time();?>
    <div class="book-card done-card<?=tl_query('new')?' fresh':''?>">
        <?php if($v['status']==='cancelled'):?>
        <span class="done-ic cancel"><?=tt_icon('calendar-x',30)?></span><h2>This appointment is cancelled</h2>
        <?php elseif($v['status']==='requested'):?>
        <span class="done-ic wait"><?=tt_icon('clock',30)?></span><h2>Request sent</h2><p>The clinic will confirm your appointment shortly. We've emailed you the details.</p>
        <?php else:?>
        <span class="done-ic"><svg viewBox="0 0 52 52" width="64" height="64" aria-hidden="true"><circle cx="26" cy="26" r="24" fill="none" stroke="currentColor" stroke-width="3"/><path d="M15 27l7 7 15-16" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        <h2><?=$v['status']==='confirmed'?'You\'re booked':esc_html(TL_STATUSES[$v['status']])?></h2><?php if($v['status']==='confirmed'):?><p>We've emailed your confirmation.</p><?php endif?>
        <?php endif?>
        <dl class="appt-dl">
            <div><dt>What</dt><dd><?=esc_html(get_the_title($v['service']))?> · <?=esc_html(tl_duration_label(($v['end']-$v['start'])/60))?></dd></div>
            <div><dt>When</dt><dd><?=esc_html(tl_fmt($v['start'],$ws,'l j F Y, g:i a'))?></dd></div>
            <div><dt>With</dt><dd><?=esc_html(get_the_author_meta('display_name',$v['staff']))?></dd></div>
            <?php if($v['price']>0):?><div><dt>Price</dt><dd><?=esc_html(tl_money($v['price']))?>, paid at the clinic</dd></div><?php endif?>
        </dl>
        <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><?=esc_html($notice)?></p><?php endif?>
        <?php if($can):?>
        <form method="post" data-confirm="Cancel this appointment? The time will be offered to other patients.">
            <?php tt_nonce('book_cancel')?><input type="hidden" name="manage" value="<?=esc_attr($manage)?>">
            <button class="btn btn-outline danger"><?=tt_icon('calendar-x',17)?><span>Cancel appointment</span></button>
        </form>
        <p class="muted small">You can cancel online up to <?=(int)$cut?> hours before.</p>
        <?php elseif(in_array($v['status'],['requested','confirmed'],true)):?>
        <p class="muted small">It's less than <?=(int)$cut?> hours to your appointment. To cancel, please call <?=esc_html($phone?:'the clinic')?>.</p>
        <?php endif?>
        <a class="text-link" href="<?=esc_url($base)?>"><?=tt_icon('calendar-plus',16)?>Book another appointment</a>
    </div>
    <?php endif?>

<?php elseif(!tl_booking_open($ws)):?>
    <div class="book-card"><span class="done-ic wait"><?=tt_icon('phone',28)?></span><h2>Online booking is paused</h2><p><?=esc_html($ws->post_title)?> isn't taking online bookings right now.<?php if($phone):?> Please call <a href="tel:<?=esc_attr(preg_replace('/[^\d+]/','',$phone))?>"><?=esc_html($phone)?></a>.<?php endif?></p></div>

<?php else:
    $services=tl_services($ws,true);
    $svc=null;
    foreach($services as $s)if($s->ID===(int)tl_query('svc',tl_post('svc')))$svc=$s;
    if(!$svc&&count($services)===1)$svc=$services[0];
    $who=tl_query('who',tl_post('who','any'));
    $staff=$svc?tl_service_staff($svc,$ws):[];
    if($who!=='any'&&!in_array((int)$who,array_map(fn($u)=>$u->ID,$staff),true))$who='any';
    $dates=tl_horizon_dates($ws);
    $from=max(0,min(count($dates)-1,(int)tl_query('from',0)));
    $window=array_slice($dates,$from,7);
    $avail=[];
    if($svc)foreach($window as $d)$avail[$d]=$who==='any'?array_keys(tl_any_slots($ws,$svc,$d)):tl_free_slots($ws,$svc,(int)$who,$d);
    $day=tl_query('d');
    if(!isset($avail[$day])){$day='';foreach($avail as $d=>$s)if($s){$day=$d;break;}}
    $link=fn($extra)=>add_query_arg(array_filter(array_merge(['svc'=>$svc?->ID,'who'=>$who!=='any'?$who:null,'from'=>$from?:null,'d'=>$day?:null],$extra),fn($v)=>$v!==null&&$v!==''),$base).'#times';
    $picked=(int)tl_post('slot');
?>
    <ol class="book-steps" aria-label="Booking steps"><li class="<?=$svc?'done':'on'?>">Service</li><li class="<?=$svc?'on':''?>">Time</li><li>Your details</li></ol>

    <section class="book-sec" aria-labelledby="svc-h">
        <h2 id="svc-h"><span class="sn">1</span>Choose a service</h2>
        <div class="svc-list">
        <?php foreach($services as $s): $on=$svc&&$svc->ID===$s->ID;?>
            <a class="svc-opt<?=$on?' on':''?>" href="<?=esc_url(add_query_arg('svc',$s->ID,$base).'#times')?>" style="--c:<?=esc_attr(tl_meta($s,'color','#13A08A'))?>" <?=$on?'aria-current="true"':''?>>
                <i></i><span><b><?=esc_html($s->post_title)?></b><?php if($s->post_content):?><small><?=esc_html($s->post_content)?></small><?php endif?></span>
                <em><?=esc_html(tl_duration_label((int)tl_meta($s,'duration')))?><b><?=esc_html(tl_money(tl_meta($s,'price')))?></b></em>
            </a>
        <?php endforeach?>
        <?php if(!$services):?><p class="muted">No services are open for online booking yet.<?php if($phone):?> Please call <?=esc_html($phone)?>.<?php endif?></p><?php endif?>
        </div>
    </section>

    <?php if($svc):?>
    <section class="book-sec" id="times" aria-labelledby="time-h">
        <h2 id="time-h"><span class="sn">2</span>Pick a time</h2>
        <?php if(count($staff)>1):?>
        <div class="people" role="group" aria-label="Practitioner">
            <a class="chip<?=$who==='any'?' on':''?>" href="<?=esc_url($link(['who'=>null,'d'=>null]))?>"><?=tt_icon('users',15)?>Anyone available</a>
            <?php foreach($staff as $u):?><a class="chip<?=(int)$who===$u->ID?' on':''?>" href="<?=esc_url($link(['who'=>$u->ID,'d'=>null]))?>"><?=tt_avatar($u->ID,22)?><?=esc_html($u->display_name)?></a><?php endforeach?>
        </div>
        <?php endif?>
        <div class="days" role="group" aria-label="Day">
            <?php if($from>0):?><a class="day-nav" href="<?=esc_url($link(['from'=>max(0,$from-7)?:null,'d'=>null]))?>" aria-label="Earlier dates"><?=tt_icon('chevron-left',18)?></a><?php endif?>
            <?php foreach($avail as $d=>$slots): $ts=tl_day_start($d,$ws)+43200;?>
            <?php if($slots):?><a class="day<?=$d===$day?' on':''?>" href="<?=esc_url($link(['d'=>$d]))?>" <?=$d===$day?'aria-current="date"':''?>><small><?=esc_html(wp_date('D',$ts,tl_tz($ws)))?></small><b><?=esc_html(wp_date('j',$ts,tl_tz($ws)))?></b><small><?=esc_html(wp_date('M',$ts,tl_tz($ws)))?></small><i><?=count($slots)?></i></a>
            <?php else:?><span class="day off" aria-disabled="true"><small><?=esc_html(wp_date('D',$ts,tl_tz($ws)))?></small><b><?=esc_html(wp_date('j',$ts,tl_tz($ws)))?></b><small>Full</small></span><?php endif?>
            <?php endforeach?>
            <?php if($from+7<count($dates)):?><a class="day-nav" href="<?=esc_url($link(['from'=>$from+7,'d'=>null]))?>" aria-label="Later dates"><?=tt_icon('chevron-right',18)?></a><?php endif?>
        </div>
        <?php if(!$day):?>
            <p class="notice info"><?=tt_icon('info',18)?>No free times this week<?=$who!=='any'?' with this practitioner':''?>. Try later dates<?=$who!=='any'?' or "Anyone available"':''?>.</p>
        <?php else:?>
        <form method="post" class="book-form" action="<?=esc_url($link([]))?>">
            <?php tt_nonce('book')?>
            <input type="hidden" name="clinic" value="<?=esc_attr($ws->post_name)?>"><input type="hidden" name="svc" value="<?=(int)$svc->ID?>"><input type="hidden" name="who" value="<?=esc_attr($who)?>">
            <input type="hidden" name="tl_t" value="<?=esc_attr(tl_form_time())?>">
            <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <fieldset class="times">
                <legend class="sr">Times on <?=esc_html(tl_fmt(tl_day_start($day,$ws)+43200,$ws,'l j F'))?></legend>
                <?php $groups=[];foreach($avail[$day] as $t){$h=(int)tl_fmt($t,$ws,'G');$groups[$h<12?'Morning':($h<17?'Afternoon':'Evening')][]=$t;}
                foreach($groups as $g=>$list):?>
                <div class="time-group"><p><?=esc_html($g)?></p><div class="time-grid">
                <?php foreach($list as $i=>$t):?><label class="time" style="--i:<?=$i?>"><input type="radio" name="slot" value="<?=(int)$t?>" required <?php checked($picked,$t)?> data-label="<?=esc_attr(tl_fmt($t,$ws,'D j M, g:i a'))?>"><span><?=esc_html(tl_fmt($t,$ws,'g:i a'))?></span></label><?php endforeach?>
                </div></div>
                <?php endforeach?>
            </fieldset>
            <div class="details" id="details" <?=$picked||$notice?'':'data-hidden'?>>
                <h2><span class="sn">3</span>Your details</h2>
                <?php if($notice):?><p class="notice err" role="alert"><?=tt_icon('triangle-alert',18)?><?=esc_html($notice)?></p><?php endif?>
                <div class="grid2">
                    <label class="field"><span>Full name</span><input name="your_name" required autocomplete="name" value="<?=tt_old('your_name')?>"></label>
                    <label class="field"><span>Phone</span><input name="your_phone" type="tel" required autocomplete="tel" value="<?=tt_old('your_phone')?>"></label>
                </div>
                <label class="field"><span>Email <small>for your confirmation</small></span><input name="your_email" type="email" required autocomplete="email" value="<?=tt_old('your_email')?>"></label>
                <label class="field"><span>Anything the clinic should know? <small>optional, please don't include health details</small></span><textarea name="note" rows="2" maxlength="500"><?=esc_textarea(wp_unslash($_POST['note']??''))?></textarea></label>
                <label class="check"><input type="checkbox" name="consent" value="1" required><span>I agree to <?=esc_html($ws->post_title)?> using these details to manage my appointment<?=tl_meta($ws,'cutoff',24)?', and to cancel at least '.(int)tl_meta($ws,'cutoff',24).' hours ahead':''?>.</span></label>
                <button class="btn btn-primary btn-block book-go"><span>Book <b data-picked><?=$picked?esc_html(tl_fmt($picked,$ws,'D j M, g:i a')):'this time'?></b></span><?=tt_icon('arrow-right',18)?></button>
                <p class="muted small center"><?=tl_meta($ws,'approval')==='1'?'The clinic confirms each request before it\'s final.':'Your time is held as soon as you book.'?> Pay at the clinic.</p>
            </div>
        </form>
        <?php endif?>
    </section>
    <?php endif?>
<?php endif?>
    <p class="book-foot"><?=tt_mark(18)?>Scheduling by <a href="<?=esc_url(home_url('/'))?>">Tendlark</a></p>
</div>
