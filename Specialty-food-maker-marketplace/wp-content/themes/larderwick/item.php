<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$tasting=lwk_is_tasting($p);
$maker=(int)$p->post_author;
$uid=get_current_user_id();
$mine=$uid===$maker;
$left=lwk_left($p);
$price=(float)lwk_meta($p,'price');
$shop=!$tasting && lwk_is_shop() && (float)lwk_meta($p,'wholesale');
$days=lwk_umeta($maker,'days');
$days=is_array($days) && $days?$days:LWK_DAYS;
$base=$tasting?'tastings':'shop';
?>
<div class="wrap section item">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(home_url('/'))?>">Larderwick</a><span aria-hidden="true">/</span><a href="<?=esc_url(lwk_url($base))?>"><?=$tasting?'Tastings':'Shop'?></a><span aria-hidden="true">/</span><a href="<?=esc_url(lwk_url($base,['cat'=>lwk_meta($p,'cat')]))?>"><?=esc_html(lwt_cat($p))?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=lwt_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<div class="item-grid">
<div class="item-main">
    <figure class="item-photo">
        <img src="<?=esc_url(lwk_media($p))?>" width="1200" height="900" alt="<?=esc_attr($p->post_title.' from '.lwk_kitchen($maker))?>">
        <div class="card-tools"><?php lwt_save_button($p); lwt_compare_button($p)?></div>
    </figure>
    <div class="item-title">
        <p class="card-maker"><a href="<?=esc_url(get_author_posts_url($maker))?>"><?=esc_html(lwk_kitchen($maker))?></a>, <?=esc_html(lwk_meta($p,'town'))?>, NY</p>
        <h1><?=esc_html($p->post_title)?></h1>
        <p class="item-sub"><?php lwt_stars($p->ID)?><span class="pill" style="--tone:<?=esc_attr(lwt_tone(lwk_meta($p,'cat')))?>"><?=esc_html(lwt_cat($p))?></span><?php if(lwk_umeta($maker,'verified')):?><span class="checked"><?=lwt_icon('badge-check',15)?>Licence checked</span><?php endif?></p>
    </div>
    <div class="prose"><?=wpautop(esc_html($p->post_content))?></div>

    <?php if($tasting):?>
    <dl class="facts">
        <div><dt><?=lwt_icon('clock',17)?>How long</dt><dd><?=(int)lwk_meta($p,'duration')?> minutes, starting at <?=esc_html(lwk_hour_label(lwk_meta($p,'start')))?></dd></div>
        <div><dt><?=lwt_icon('calendar',17)?>Runs on</dt><dd><?=esc_html(implode(', ',array_map(fn($d)=>$d.'s',(array)lwk_meta($p,'days'))))?></dd></div>
        <div><dt><?=lwt_icon('users',17)?>Group size</dt><dd>Up to <?=(int)lwk_meta($p,'seats')?> guests</dd></div>
        <div><dt><?=lwt_icon('chef-hat',17)?>Included</dt><dd><?=esc_html(lwk_meta($p,'includes'))?></dd></div>
        <div><dt><?=lwt_icon('map-pin',17)?>Where</dt><dd><?=esc_html(lwk_meta($p,'town'))?>, NY. The address appears in your messages once the maker confirms.</dd></div>
    </dl>
    <?php else:?>
    <dl class="facts">
        <div><dt><?=lwt_icon('package',17)?>Pack</dt><dd><?=esc_html(lwk_meta($p,'unit'))?>, <?=esc_html(lwt_per_oz($p))?></dd></div>
        <div><dt><?=lwt_icon('timer',17)?>Batch</dt><dd><?=esc_html(lwk_meta($p,'batch'))?>, made <?=esc_html(lwk_date_label(lwk_meta($p,'made')))?>. <?=esc_html(rtrim(lwk_meta($p,"keeps"),"."))?>.</dd></div>
        <div><dt><?=lwt_icon('leaf',17)?>Ingredients</dt><dd><?=esc_html(lwk_meta($p,'ingredients'))?></dd></div>
        <div><dt><?=lwt_icon('info',17)?>Allergens</dt><dd><?=esc_html(lwk_meta($p,'allergens')?:'None declared by the maker')?></dd></div>
        <div><dt><?=lwt_icon('truck',17)?>Getting it</dt><dd><?=esc_html(implode(', ',array_map(fn($k)=>LWK_FULFIL[$k][0].(LWK_FULFIL[$k][1]?' ('.lwk_money(LWK_FULFIL[$k][1]).')':' (free)'),(array)lwk_meta($p,'fulfil'))))?>. Pickup and delivery days: <?=esc_html(implode(', ',$days))?>.</dd></div>
    </dl>
    <?php endif?>
    <?php if($diet=(array)lwk_meta($p,'dietary')):?><ul class="tags"><?php foreach(array_filter($diet) as $d):?><li><?=esc_html($d)?></li><?php endforeach?></ul><?php endif?>

    <section class="maker-box">
        <a class="maker-head" href="<?=esc_url(get_author_posts_url($maker))?>"><?=lwt_avatar($maker,64)?><span><b><?=esc_html(lwk_kitchen($maker))?></b><small><?=esc_html(get_the_author_meta('display_name',$maker))?>, <?=esc_html(lwk_umeta($maker,'town'))?>. Selling since <?=esc_html(lwk_umeta($maker,'since'))?></small></span></a>
        <p><?=esc_html(lwk_umeta($maker,'story'))?></p>
        <ul class="maker-facts">
            <li><?=lwt_icon('message-circle',16)?>Usually replies <?=esc_html(lwk_umeta($maker,'reply')?:'within a day')?></li>
            <li><?=lwt_icon('shield-check',16)?><?=esc_html(lwk_umeta($maker,'licence'))?><?=lwk_umeta($maker,'verified')?', checked by Larderwick':', check pending'?></li>
        </ul>
    </section>

    <section class="item-reviews">
        <h2>Reviews</h2>
        <?php lwt_reviews_list($p->ID)?>
    </section>

    <?php if($uid && !$mine):?>
    <details class="report">
        <summary><?=lwt_icon('flag',15)?>Report this listing</summary>
        <form method="post" class="stack"><?php lwt_nonce('report')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <label>Reason<select name="reason"><?php foreach(lwk_report_reasons() as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>What happened? (optional)<textarea name="details" rows="3" maxlength="1000"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<?php if(!$mine):?><a class="order-jump" href="#order" data-jump><span><b><?=esc_html(lwk_money($price))?></b> <?=$tasting?'a seat':esc_html(lwk_meta($p,'unit'))?></span><span class="btn beet"><?=$tasting?'Book a seat':'Order'?></span></a><?php endif?>
<aside class="order" id="order" aria-label="<?=$tasting?'Book':'Order'?>">
<div class="order-card">
    <p class="order-price"><b><?=esc_html(lwk_money($price))?></b> <?=$tasting?'a seat':esc_html(lwk_meta($p,'unit'))?></p>
    <?php if(!$tasting):?><p class="muted small"><?=esc_html(lwt_per_oz($p))?><?php if((float)lwk_meta($p,'wholesale')):?>. Wholesale cases of <?=(int)lwk_meta($p,'case_qty')?> for verified shops<?php endif?></p><?php lwt_gauge($p,true);endif?>

    <?php if($mine):?>
        <p class="muted">This is your listing.</p><a class="btn line wide" href="<?=esc_url(lwk_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit listing</a>
    <?php elseif(!$uid):?>
        <p>Log in to <?=$tasting?'book a seat':'order'?> or ask <?=esc_html(lwk_kitchen($maker))?> a question.</p>
        <a class="btn beet wide" href="<?=esc_url(lwk_url('login',['return_id'=>$p->ID]))?>">Log in to <?=$tasting?'book':'order'?></a>
        <a class="btn line wide" href="<?=esc_url(lwk_url('join',['return_id'=>$p->ID]))?>">Create an account</a>
    <?php elseif($tasting):
        $sessions=lwk_sessions($p,8);?>
        <form method="post" class="stack" id="order-form" data-price="<?=esc_attr($price)?>" data-kind="booking">
            <?php lwt_nonce('order')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <fieldset><legend>Choose a date</legend>
                <?php if(!$sessions):?><p class="muted">No sessions in the next <?=LWK_BOOK_DAYS?> days. Ask the maker when the next one is.</p><?php endif?>
                <div class="dates">
                <?php $picked=false;foreach($sessions as $date=>$free):?>
                    <label class="date-chip<?=$free?'':' full'?>"><input type="radio" name="date" value="<?=esc_attr($date)?>" data-free="<?=$free?>" <?=$free?'':'disabled'?> <?php if($free && !$picked){echo 'checked';$picked=true;}?> required>
                        <span><b><?=esc_html(lwk_date($date)->format('D'))?></b><?=esc_html(lwk_date($date)->format('M j'))?><small><?=$free?$free.' left':'Full'?></small></span></label>
                <?php endforeach?>
                </div>
            </fieldset>
            <div class="qty-row"><span id="qty-label">Seats</span>
                <div class="stepper"><button type="button" data-step="-1" aria-label="One fewer seat"><?=lwt_icon('minus',16)?></button><input name="qty" type="number" value="1" min="1" max="<?=min(8,(int)lwk_meta($p,'seats'))?>" aria-labelledby="qty-label" inputmode="numeric"><button type="button" data-step="1" aria-label="One more seat"><?=lwt_icon('plus',16)?></button></div>
            </div>
            <label>Note for the maker (optional)<textarea name="message" rows="2" maxlength="2000" placeholder="Dietary needs, or a question about the session"></textarea></label>
            <div class="quote"><p><span id="q-line"></span><b id="q-total"></b></p></div>
            <button class="btn beet wide" <?=$sessions && $picked?'':'disabled'?>>Request booking</button>
            <p class="fine">Seats are held while the maker confirms. Nothing is charged now. You pay the maker at the session.</p>
        </form>
    <?php else:
        $dates=lwk_handover_dates($p);
        $fulfil=(array)lwk_meta($p,'fulfil');?>
        <?php if(!$left):?><p class="soldout">This batch has sold out. Ask the maker when the next one will be ready.</p>
        <?php else:?>
        <form method="post" class="stack" id="order-form" data-price="<?=esc_attr($price)?>" data-left="<?=$left?>" data-kind="order"
            data-ws="<?=esc_attr($shop?(float)lwk_meta($p,'wholesale'):0)?>" data-case="<?=(int)lwk_meta($p,'case_qty')?>" data-fees="<?=esc_attr(wp_json_encode(array_map(fn($f)=>$f[1],LWK_FULFIL)))?>">
            <?php lwt_nonce('order')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <?php if($shop):?>
            <fieldset class="segmented"><legend class="sr">Buying as</legend>
                <label><input type="radio" name="wholesale" value="0" checked><span>Single units</span></label>
                <label><input type="radio" name="wholesale" value="1"><span>Cases of <?=(int)lwk_meta($p,'case_qty')?> at <?=esc_html(lwk_money(lwk_meta($p,'wholesale')))?></span></label>
            </fieldset>
            <?php endif?>
            <div class="qty-row"><span id="qty-label">Quantity</span>
                <div class="stepper"><button type="button" data-step="-1" aria-label="One fewer"><?=lwt_icon('minus',16)?></button><input name="qty" type="number" value="1" min="1" max="<?=min(12,$left)?>" aria-labelledby="qty-label" inputmode="numeric"><button type="button" data-step="1" aria-label="One more"><?=lwt_icon('plus',16)?></button></div>
            </div>
            <fieldset><legend>Getting it</legend>
                <?php foreach($fulfil as $i=>$k):?><label class="radio"><input type="radio" name="fulfil" value="<?=esc_attr($k)?>" <?php checked($i,0)?>><span><?=esc_html(LWK_FULFIL[$k][0])?> <small><?=LWK_FULFIL[$k][1]?lwk_money(LWK_FULFIL[$k][1]):'Free'?></small></span></label><?php endforeach?>
            </fieldset>
            <label id="date-field">Day<select name="date"><?php foreach($dates as $d):?><option value="<?=esc_attr($d)?>"><?=esc_html(lwk_date_label($d))?></option><?php endforeach?></select></label>
            <p class="fine" id="ship-note" hidden>The maker ships within three working days of confirming.</p>
            <label>Note for the maker (optional)<textarea name="message" rows="2" maxlength="2000" placeholder="Pickup time, a gift note, or a question"></textarea></label>
            <div class="quote">
                <p><span id="q-line"></span><span id="q-sub"></span></p>
                <p id="q-fee-row"><span id="q-fee-label">Fee</span><span id="q-fee"></span></p>
                <p class="quote-total"><span>Total</span><b id="q-total"></b></p>
                <p class="fine" id="q-after"></p>
            </div>
            <button class="btn beet wide" id="submit-order">Request order</button>
            <p class="fine">Your order is held while the maker confirms. Nothing is charged now. You pay the maker at pickup or delivery.</p>
        </form>
        <?php endif?>
    <?php endif?>

    <?php if($uid && !$mine):?>
    <details class="ask" <?=!$tasting && !$left?'open':''?>>
        <summary><?=lwt_icon('message-circle',16)?>Ask <?=esc_html(lwk_kitchen($maker))?> a question</summary>
        <form method="post" class="stack"><?php lwt_nonce('enquire')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <label class="sr" for="ask">Your question</label><textarea id="ask" name="message" rows="3" required maxlength="2000" placeholder="Ask about ingredients, timing or a larger order"></textarea>
            <button class="btn line">Send question</button>
        </form>
    </details>
    <?php endif?>
</div>
</aside>
</div>

<?php
$more=array_filter(lwk_maker_items($maker,'publish'),fn($x)=>$x->ID!==$p->ID);
$similar=array_filter(lwk_live_items(),fn($x)=>$x->ID!==$p->ID && lwk_meta($x,'cat')===lwk_meta($p,'cat') && (int)$x->post_author!==$maker);
if($more):?>
<section class="section-sm">
    <div class="head"><h2>More from <?=esc_html(lwk_kitchen($maker))?></h2><a class="text-link" href="<?=esc_url(get_author_posts_url($maker))?>">Visit the maker</a></div>
    <div class="grid rail"><?php foreach(array_slice(array_values($more),0,4) as $i=>$x)lwt_card($x,$i+4)?></div>
</section>
<?php endif;
if($similar):?>
<section class="section-sm">
    <div class="head"><h2>Other <?=esc_html(strtolower(lwt_cat($p)))?> nearby</h2><?php if(!$tasting):?><a class="text-link" href="<?=esc_url(lwk_url('compare',['ids'=>implode(',',array_slice(array_merge([$p->ID],wp_list_pluck(array_values($similar),'ID')),0,3))]))?>">Compare side by side</a><?php endif?></div>
    <div class="grid rail"><?php foreach(array_slice(array_values($similar),0,4) as $i=>$x)lwt_card($x,$i+4)?></div>
</section>
<?php endif?>
</div>
