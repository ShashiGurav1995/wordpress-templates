<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$context=slk_context();
$chef=(int)$p->post_author;
$owner=$chef===get_current_user_id();
$member=is_user_logged_in();
$services=array_values(array_intersect(array_keys(SLK_SERVICES),(array)slk_meta($p,'services')));
$open=slk_open_map($p);
$date=isset($open[$context['date']??''])?$context['date']:'';
$service=in_array($context['service']??'',$services,true)?$context['service']:($date?$open[$date][0]:$services[0]);
$min=(int)slk_meta($p,'min_guests');$max=(int)slk_meta($p,'max_guests');
$guests=max(1,min($max,(int)($context['guests']??max(2,$min))));
$price=(float)slk_meta($p,'price');
$group=(float)slk_meta($p,'group_price');
$others=array_filter(slk_chef_menus($chef,'publish'),fn($m)=>$m->ID!==$p->ID);
$since=get_user_meta($chef,'slk_since',true)?:wp_date('Y',strtotime(get_userdata($chef)->user_registered));
$response=get_user_meta($chef,'slk_response',true);
$chef_name=get_the_author_meta('display_name',$chef);
$instant=(bool)slk_meta($p,'instant');
$dishes=array_filter(array_map('trim',explode("\n",(string)slk_meta($p,'dishes'))));
?>
<div class="wrap section listing">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(slk_url('chefs',$context))?>"><?=slt_icon('arrow-left',16)?>Find a chef</a><span aria-hidden="true">/</span><a href="<?=esc_url(slk_url('chefs',['cuisine'=>slk_meta($p,'cuisine')]))?>"><?=esc_html(slk_meta($p,'cuisine'))?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=slt_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<div class="listing-head">
    <h1><?=esc_html($p->post_title)?></h1>
    <div class="listing-meta"><?php slt_stars($p->ID)?><span><?=slt_icon('chef-hat',16)?>by <a class="text-link" href="<?=esc_url(get_author_posts_url($chef))?>"><?=esc_html($chef_name)?></a></span><span><?=slt_icon(SLK_FORMATS[slk_meta($p,'format')]??'utensils',16)?><?=esc_html(slk_meta($p,'format'))?></span><?php if($instant):?><span class="tag inline"><?=slt_icon('zap',14)?>Instant book</span><?php endif?><?php slt_save_button($p)?></div>
</div>
<div class="gallery">
    <div class="photo-frame big"><img class="hero-photo" src="<?=esc_url(slk_media($p))?>" width="960" height="640" alt="<?=esc_attr($p->post_title.' by '.$chef_name)?>" fetchpriority="high"></div>
    <aside class="menu-card" aria-label="The menu">
        <p class="menu-kicker"><?=esc_html(slk_meta($p,'cuisine'))?> · <?=(int)slk_meta($p,'courses')?> courses</p>
        <h2>The menu</h2>
        <ol data-reveal><?php foreach($dishes as $d):?><li><?=esc_html($d)?></li><?php endforeach?></ol>
        <p class="menu-foot">Cooked by <?=esc_html($chef_name)?> in your kitchen</p>
    </aside>
</div>
<div class="split">
<div class="listing-body">
    <section class="plate" aria-label="Menu details" data-reveal>
        <div><small>Price</small><b><?=esc_html(slk_money($price))?></b><span>per guest<?=$group?', '.esc_html(slk_money($group)).' from '.SLK_GROUP_FROM:''?></span></div>
        <div><small>Group size</small><b><?=esc_html($min===$max?$max:$min.'–'.$max)?></b><span>guests<?=$min>1?', billed for at least '.$min:''?></span></div>
        <div><small>Chef’s time</small><b><?=esc_html(rtrim(rtrim(number_format((float)slk_meta($p,'hours'),1),'0'),'.'))?> h</b><span>in your home, cleanup <?=in_array('Kitchen cleanup',(array)slk_meta($p,'includes'),true)?'included':'not included'?></span></div>
        <div><small>Notice</small><b><?=(int)slk_meta($p,'lead')?> days</b><span>before the meal</span></div>
    </section>

    <h2>About this menu</h2>
    <p class="prose"><?=nl2br(esc_html($p->post_content))?></p>
    <div class="two-col">
        <div><h3>Can be cooked</h3><ul class="features"><?php foreach((array)slk_meta($p,'diets') as $d):?><li><?=slt_icon('leaf',19)?><?=esc_html($d)?></li><?php endforeach?><?php if(!slk_meta($p,'diets')):?><li class="muted">Ask the chef about diets</li><?php endif?></ul></div>
        <div><h3>Included</h3><ul class="features"><?php foreach((array)slk_meta($p,'includes') as $a):?><li><?=slt_icon(SLK_INCLUDES[$a]??'circle-check',19)?><?=esc_html($a)?></li><?php endforeach?></ul></div>
    </div>
    <h2>Where the chef cooks</h2>
    <p><?=esc_html($chef_name)?> travels to these neighborhoods. Ask about others.</p>
    <ul class="area-chips"><?php foreach((array)slk_meta($p,'areas') as $a):?><li><?=slt_icon('map-pin',15)?><?=esc_html($a)?></li><?php endforeach?></ul>

    <h2>Open dates</h2>
    <p><?=esc_html(implode(', ',(array)slk_meta($p,'days')))?>, <?=esc_html(strtolower(implode(' and ',$services)))?>. Book <?=(int)slk_meta($p,'lead')?> to <?=SLK_HORIZON?> days ahead.</p>
    <div class="week" aria-label="Open meals over the next two weeks">
    <?php for($d=1;$d<=14;$d++):
        $day=wp_date('Y-m-d',strtotime("+$d days"));
        $free=$open[$day]??[];?>
        <a class="day <?=$free?'':'closed'?>" style="--d:<?=$d?>" href="<?=esc_url(add_query_arg(urlencode_deep(['date'=>$day,'service'=>$free[0]??'','guests'=>$guests]),get_permalink($p)).'#book')?>" <?=$free?'':'aria-disabled="true" tabindex="-1"'?>>
            <b><?=esc_html(wp_date('D',strtotime($day)))?></b><small><?=esc_html(wp_date('M j',strtotime($day)))?></small>
            <span class="meals" aria-hidden="true"><?php foreach(array_keys(SLK_SERVICES) as $s):?><i class="<?=in_array($s,$services,true)?(in_array($s,$free,true)?'free':'taken'):'none'?>" title="<?=esc_attr($s)?>"><?=esc_html($s[0])?></i><?php endforeach?></span>
            <span class="sr"><?=$free?'Open for '.esc_html(strtolower(implode(' and ',$free))):'Not available'?></span>
        </a>
    <?php endfor?>
    </div>

    <h2>Cancellation</h2>
    <p><b><?=esc_html(slk_meta($p,'policy'))?>.</b> <?=esc_html(SLK_POLICIES[slk_meta($p,'policy')]??'')?> Cancelling frees the date for other guests.</p>

    <section class="chef-card" aria-label="Your chef">
        <?=slt_avatar($chef,72)?>
        <div>
            <h2>Meet <?=esc_html($chef_name)?></h2>
            <p class="muted"><?=esc_html(get_user_meta($chef,'slk_specialty',true))?></p>
            <ul class="chef-facts">
                <li><?=slt_icon('calendar-days',16)?>Cooking on Supperlark since <?=esc_html($since)?></li>
                <?php if($response):?><li><?=slt_icon('message-circle',16)?>Usually replies <?=esc_html($response)?></li><?php endif?>
                <?php if(slt_verified($chef)):?><li class="ok"><?=slt_icon('badge-check',16)?><?=esc_html(get_user_meta($chef,'slk_cert',true))?>, checked by Supperlark</li><?php endif?>
            </ul>
            <?php if($bio=get_user_meta($chef,'slk_bio',true)):?><p><?=esc_html($bio)?></p><?php endif?>
            <a class="text-link" href="<?=esc_url(get_author_posts_url($chef))?>">View chef profile<?=$others?' and '.count($others).' more menu'.(count($others)>1?'s':''):''?><?=slt_icon('arrow-right',16)?></a>
        </div>
    </section>

    <h2 class="spaced">Guest reviews</h2>
    <?php slt_reviews_list($p->ID)?>

    <?php if($member && !$owner):?>
    <details class="report"><summary><?=slt_icon('flag',16)?>Report this menu</summary>
        <form method="post"><?php slt_nonce('report')?><input type="hidden" name="menu" value="<?=(int)$p->ID?>">
            <label>What’s wrong?<select name="reason"><?php foreach(SLK_REPORT_REASONS as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>Details (optional)<textarea name="details" rows="3" maxlength="1000"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<aside class="book-card" id="book">
    <p class="book-price"><b><?=esc_html(slk_money($price))?></b> per guest<?php if($group):?><span class="group-note"><?=esc_html(slk_money($group))?> from <?=SLK_GROUP_FROM?> guests</span><?php endif?></p>
    <?php if(slk_sample($p)):?><p class="hint"><?=slt_icon('info',16)?>Sample menu. Try the booking flow. Nobody reads this inbox.</p><?php endif?>
    <?php if($owner):?>
    <p>This is your menu.</p><a class="btn" href="<?=esc_url(slk_url('account',['tab'=>'menus','edit'=>$p->ID]))?>">Edit menu</a>
    <?php else:?>
    <form id="booking" method="<?=$member?'post':'get'?>" action="<?=esc_url($member?get_permalink($p):slk_url('join'))?>"
        data-price="<?=esc_attr($price)?>" data-group="<?=esc_attr($group)?>" data-min="<?=$min?>" data-from="<?=SLK_GROUP_FROM?>" data-open="<?=esc_attr(wp_json_encode($open))?>">
        <?php if($member):slt_nonce();?><input type="hidden" name="menu" value="<?=(int)$p->ID?>"><?php else:?><input type="hidden" name="return_id" value="<?=(int)$p->ID?>"><?php endif?>
        <div class="segmented intent" role="radiogroup" aria-label="Book or ask">
            <label><input type="radio" name="intent" value="book" <?=($context['intent']??'')!=='enquire'?'checked':''?>><span><?=$instant?'Book now':'Request booking'?></span></label>
            <label><input type="radio" name="intent" value="enquire" <?php checked($context['intent']??'','enquire')?>><span>Ask for a quote</span></label>
        </div>
        <div class="pair tight">
            <label>Date<input type="date" name="date" min="<?=esc_attr(array_key_first($open)??wp_date('Y-m-d'))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.SLK_HORIZON.' days')))?>" value="<?=esc_attr($date)?>" <?=$member?'required':''?>></label>
            <label>Meal<?php slt_service_select('service',$service,$services)?></label>
        </div>
        <small id="date-warn" class="warn" hidden><?=slt_icon('info',14)?><span></span></small>
        <label>Guests<select name="guests"><?php for($g=1;$g<=$max;$g++):?><option value="<?=$g?>" <?php selected($g,$guests)?>><?=$g?> guest<?=$g>1?'s':''?></option><?php endfor?></select></label>
        <div class="table-viz" aria-hidden="true"><svg viewBox="0 0 220 150"><ellipse class="tabletop" cx="110" cy="75" rx="62" ry="38"/><g id="seats"></g></svg></div>
        <div class="quote" aria-live="polite">
            <div class="quote-row"><span id="q-line"><?=esc_html(slk_money($price))?> × <?=$guests?> guests</span><b id="q-sub"></b></div>
            <div class="quote-row saving" id="q-group" hidden><span>Group price applied</span><b>from <?=SLK_GROUP_FROM?> guests</b></div>
            <div class="quote-row note" id="q-min" hidden><span>This menu is billed for at least <?=$min?> guests</span></div>
            <div class="quote-row total"><span>Estimated total</span><b id="q-total">$0</b></div>
        </div>
        <?php if($member):?>
        <div id="booking-only">
            <label>Occasion (optional)<input name="occasion" maxlength="60" placeholder="Birthday, anniversary, team dinner"></label>
            <label>Allergies and diets<textarea name="dietary" rows="2" maxlength="400" placeholder="For example, one guest is vegetarian, no tree nuts"></textarea></label>
            <label>Address where the chef will cook<textarea name="address" rows="2" maxlength="300" required placeholder="Street, apartment, buzzer"></textarea><small class="muted"><?=slt_icon('lock',13)?>Only the chef sees this, after accepting.</small></label>
        </div>
        <label>Message to the chef<textarea name="message" rows="3" required maxlength="2000" placeholder="Tell the chef about your kitchen, timing and guests"></textarea></label>
        <button class="btn go wide" name="slk_action" id="submit-booking" value="book" data-book="<?=$instant?'Book now':'Request booking'?>"><?=$instant?'Book now':'Request booking'?></button>
        <?php else:?>
        <button class="btn go wide" id="submit-booking">Continue</button>
        <button class="btn line wide" formaction="<?=esc_url(slk_url('login'))?>">I have an account</button>
        <?php endif?>
        <p class="fine" id="fine-book"><?=$instant?'Instant book confirms this date straight away.':'Nothing is booked until the chef accepts.'?> You pay the chef directly, using the method you agree in messages.</p>
        <p class="fine" id="fine-ask" hidden>Ask about other dates, a bigger group or a changed menu. The chef can reply with a custom quote you accept in one click.</p>
    </form>
    <?php endif?>
</aside>
</div>
<?php if(!$owner):?><div class="mobile-book only-mobile"><span><b><?=esc_html(slk_money($price))?></b> per guest</span><a class="btn go" href="#book">Check dates</a></div><?php endif?>
<?php if($others):?>
<section class="section"><h2>More from <?=esc_html($chef_name)?></h2>
<div class="cards"><?php foreach(array_values($others) as $i=>$m)slt_card($m,$i); ?></div></section>
<?php endif?>
</div>
