<?php
defined('ABSPATH') || exit;
$p=get_queried_object();
$service=tkl_is_service($p);
$supplier=(int)$p->post_author;
$uid=get_current_user_id();
$mine=$uid===$supplier;
$left=tkl_left($p);
$moq=tkl_moq($p);
$case=tkl_case($p);
$base=$service?'services':'shop';
$sample=tkl_meta($p,'sample_price');
$has_sample=!$service && $sample!=='' && (float)$sample>=0;
$unit=tkl_meta($p,'unit');
?>
<div class="wrap section item">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(home_url('/'))?>">Tuckleaf</a><span aria-hidden="true">/</span><a href="<?=esc_url(tkl_url($base))?>"><?=$service?'Services':'Packaging'?></a><span aria-hidden="true">/</span><a href="<?=esc_url(tkl_url($base,['category'=>tkl_meta($p,'cat')]))?>"><?=esc_html(tlt_cat($p))?></a></nav>
<?php if(isset($_GET['reported'])):?><p class="notice ok" role="status"><?=tlt_icon('circle-check',18)?>Thanks. A moderator will look at your report.</p><?php endif?>
<div class="item-grid">
<div class="item-main">
    <figure class="item-photo">
        <img src="<?=esc_url(tkl_media($p))?>" width="1200" height="900" alt="<?=esc_attr($p->post_title.' from '.tkl_company($supplier))?>">
        <div class="card-tools"><?php tlt_save_button($p); tlt_compare_button($p)?></div>
    </figure>
    <div class="item-title">
        <p class="card-supplier"><a href="<?=esc_url(get_author_posts_url($supplier))?>"><?=esc_html(tkl_company($supplier))?></a> · <?=esc_html(tkl_place($supplier))?></p>
        <h1><?=esc_html($p->post_title)?></h1>
        <p class="item-sub"><?php tlt_stars($p->ID)?><span class="pill"><?=tlt_icon(tlt_cat_icon($p),14)?><?=esc_html(tlt_cat($p))?></span><?php if(tkl_favorite($p->ID)):?><span class="pill fav"><?=tlt_icon('award',14)?>Buyer favorite</span><?php endif?></p>
    </div>
    <?php if(!$service):?>
    <section class="ladder-box" aria-labelledby="ladder-h">
        <div class="head-sm"><h2 id="ladder-h">Price ladder</h2><span class="muted small">Unit price drops as you order more. Quantities in cases of <?=esc_html(tkl_num($case))?>.</span></div>
        <?php tlt_ladder($p)?>
    </section>
    <?php tlt_claims($p,true); endif?>
    <div class="prose"><?=wpautop(esc_html($p->post_content))?></div>

    <?php if($service):?>
    <dl class="facts">
        <div><dt><?=tlt_icon('clock',17)?>Session</dt><dd><?=(int)tkl_meta($p,'length')?> hour<?=(int)tkl_meta($p,'length')>1?'s':''?> at <?=esc_html(tkl_money(tkl_meta($p,'rate')))?> an hour</dd></div>
        <div><dt><?=tlt_icon('calendar',17)?>Available</dt><dd><?=esc_html(implode(', ',(array)tkl_meta($p,'days')))?>, starting <?=esc_html(implode(', ',array_map('tkl_hour_label',(array)tkl_meta($p,'starts'))))?> (Eastern)</dd></div>
        <div><dt><?=tlt_icon('video',17)?>How you meet</dt><dd><?=esc_html(implode(' or ',array_map(fn($m)=>TKL_MODES[$m]??'',(array)tkl_meta($p,'mode'))))?>. The link or address appears in your messages once the pro confirms.</dd></div>
        <div><dt><?=tlt_icon('clipboard-check',17)?>You get</dt><dd><?=esc_html(tkl_meta($p,'includes'))?></dd></div>
    </dl>
    <?php else:?>
    <dl class="facts">
        <div><dt><?=tlt_icon('layers',17)?>Material</dt><dd><?=esc_html(tkl_meta($p,'material'))?><?=(int)tkl_meta($p,'recycled')?', '.(int)tkl_meta($p,'recycled').'% recycled content':''?></dd></div>
        <div><dt><?=tlt_icon(TKL_END[tkl_meta($p,'end')][1]??'recycle',17)?>After use</dt><dd><?=esc_html(TKL_END[tkl_meta($p,'end')][0]??'')?></dd></div>
        <div><dt><?=tlt_icon('ruler',17)?>Size</dt><dd><?=esc_html(tkl_meta($p,'size'))?>, sold per <?=esc_html($unit)?></dd></div>
        <div><dt><?=tlt_icon('boxes',17)?>Case pack</dt><dd><?=esc_html(tkl_num($case))?> per case. Minimum order <?=esc_html(tkl_num($moq))?></dd></div>
        <div><dt><?=tlt_icon('timer',17)?>Lead time</dt><dd><?=(int)tkl_meta($p,'lead')?> working days. Order today and it ships by <?=esc_html(tkl_date_label(tkl_ship_by($p)))?></dd></div>
        <div><dt><?=tlt_icon('truck',17)?>Delivery</dt><dd><?=esc_html(implode(', ',array_map(fn($k)=>TKL_FULFIL[$k][0].($k==='parcel'?' ('.tkl_money(tkl_ship_fee($p,'parcel'),true).' an order)':''),(array)tkl_meta($p,'fulfil'))))?></dd></div>
        <?php if(tkl_meta($p,'print')):?><div><dt><?=tlt_icon('printer',17)?>Custom print</dt><dd>Available, <?=esc_html(tkl_money(tkl_meta($p,'print_fee'),true))?> setup an order</dd></div><?php endif?>
        <?php if((int)tkl_meta($p,'co2')):?><div><dt><?=tlt_icon('wind',17)?>Footprint</dt><dd>About <?=(int)tkl_meta($p,'co2')?> g CO₂e per <?=esc_html($unit)?>, the supplier’s own estimate</dd></div><?php endif?>
    </dl>
    <?php if($specs=trim(tkl_meta($p,'specs'))):?>
    <ul class="specs"><?php foreach(preg_split('/\R/',$specs) as $line)if(trim($line))echo '<li>'.tlt_icon('check',15).esc_html(trim($line)).'</li>';?></ul>
    <?php endif?>
    <?php endif?>

    <section class="supplier-box">
        <a class="supplier-head" href="<?=esc_url(get_author_posts_url($supplier))?>"><?=tlt_avatar($supplier,64)?><span><b><?=esc_html(tkl_company($supplier))?></b><small><?=esc_html(tkl_umeta($supplier,'type'))?> in <?=esc_html(tkl_place($supplier))?>. Selling since <?=esc_html(tkl_umeta($supplier,'since'))?></small></span></a>
        <p><?=esc_html(tkl_umeta($supplier,'story'))?></p>
        <ul class="supplier-facts">
            <li><?=tlt_icon('message-circle',16)?>Usually replies <?=esc_html(tkl_umeta($supplier,'reply')?:'within a day')?></li>
            <li><?=tlt_icon('handshake',16)?><?=esc_html(tkl_num(tkl_jobs($supplier)))?> orders and jobs completed</li>
            <?php if(tkl_certs($supplier)):?><li><?=tlt_icon(tkl_verified($supplier)?'shield-check':'hourglass',16)?><?=esc_html(implode(', ',tkl_certs($supplier)))?><?=tkl_verified($supplier)?', checked by Tuckleaf':', check pending'?></li><?php endif?>
        </ul>
    </section>

    <section class="item-reviews">
        <h2>Reviews</h2>
        <?php tlt_reviews_list($p->ID)?>
    </section>

    <?php if($uid && !$mine):?>
    <details class="report">
        <summary><?=tlt_icon('flag',15)?>Report this listing</summary>
        <form method="post" class="stack"><?php tlt_nonce('report')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <label>Reason<select name="reason"><?php foreach(tkl_report_reasons() as $r):?><option><?=esc_html($r)?></option><?php endforeach?></select></label>
            <label>What happened? (optional)<textarea name="details" rows="3" maxlength="1000"></textarea></label>
            <button class="btn line">Send report</button>
        </form>
    </details>
    <?php endif?>
</div>

<?php if(!$mine):?><a class="order-jump" href="#order" data-jump><span><?php if($service):?><b><?=esc_html(tkl_money(tkl_meta($p,'rate')))?></b> an hour<?php else:?>From <b><?=esc_html(tlt_unit(tkl_best($p)))?></b> / <?=esc_html($unit)?><?php endif?></span><span class="btn signal"><?=$service?'Book':'Order'?></span></a><?php endif?>
<aside class="order" id="order" aria-label="<?=$service?'Book':'Order'?>">
<div class="order-card">
    <?php if($service):?>
    <p class="order-price"><b><?=esc_html(tkl_money(tkl_meta($p,'rate')))?></b> an hour</p>
    <p class="muted small"><?=(int)tkl_meta($p,'length')?> h session · <?=esc_html(tkl_money((float)tkl_meta($p,'rate')*(int)tkl_meta($p,'length')))?> total</p>
    <?php else:?>
    <p class="order-price">From <b><?=esc_html(tlt_unit(tkl_best($p)))?></b> / <?=esc_html($unit)?></p>
    <p class="muted small"><?=esc_html(tlt_unit(tkl_from($p)))?> at the <?=esc_html(tkl_num($moq))?> minimum</p>
    <?php tlt_stock($p,true); endif?>

    <?php if($mine):?>
        <p class="muted">This is your listing.</p><a class="btn line wide" href="<?=esc_url(tkl_url('account',['tab'=>'listings','edit'=>$p->ID]))?>">Edit listing</a>
    <?php elseif(!$uid):?>
        <p>Log in to <?=$service?'book a session':'order, request a sample'?> or ask <?=esc_html(tkl_company($supplier))?> a question.</p>
        <a class="btn signal wide" href="<?=esc_url(tkl_url('login',['return_id'=>$p->ID]))?>">Log in to <?=$service?'book':'order'?></a>
        <a class="btn line wide" href="<?=esc_url(tkl_url('join',['return_id'=>$p->ID]))?>">Create a free account</a>
    <?php elseif($service):
        $slots=tkl_slots($p,8);
        $rate=(float)tkl_meta($p,'rate');$length=(int)tkl_meta($p,'length');
        $modes=(array)tkl_meta($p,'mode');?>
        <form method="post" class="stack" id="order-form" data-kind="booking" data-rate="<?=esc_attr($rate)?>" data-length="<?=$length?>">
            <?php tlt_nonce('order')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <fieldset><legend>Pick a start time</legend>
                <?php if(!$slots):?><p class="muted">No open times in the next <?=TKL_BOOK_DAYS?> days. Ask the pro when they’re free.</p><?php endif?>
                <div class="slots">
                <?php $picked=false;foreach($slots as $date=>$row):$d=tkl_date($date);?>
                    <div class="slot-day"><span class="slot-date"><b><?=esc_html($d->format('D'))?></b><?=esc_html($d->format('M j'))?></span>
                    <span class="slot-hours">
                    <?php foreach($row as $h=>$open):?>
                        <label class="slot-chip<?=$open?'':' taken'?>"><input type="radio" name="slot" value="<?=esc_attr($date.'|'.$h)?>" <?=$open?'':'disabled'?> <?php if($open && !$picked){echo 'checked';$picked=true;}?> required data-label="<?=esc_attr(tkl_date_label($date).' at '.tkl_hour_label($h))?>"><span><?=esc_html(tkl_hour_label($h))?></span></label>
                    <?php endforeach?>
                    </span></div>
                <?php endforeach?>
                </div>
            </fieldset>
            <?php if(count($modes)>1):?>
            <fieldset class="segmented"><legend class="sr">How you meet</legend>
                <?php foreach($modes as $i=>$m):?><label><input type="radio" name="meet_mode" value="<?=esc_attr($m)?>" <?php checked($i,0)?>><span><?=tlt_icon($m==='video'?'video':'map-pin',15)?><?=esc_html(TKL_MODES[$m]??'')?></span></label><?php endforeach?>
            </fieldset>
            <?php else:?><input type="hidden" name="meet_mode" value="<?=esc_attr($modes[0]??'video')?>"><?php endif?>
            <label>What should the pro know? (optional)<textarea name="message" rows="2" maxlength="2000" placeholder="Your product, current packaging, what you’d like to change"></textarea></label>
            <div class="quote">
                <p><span id="q-line"><?=esc_html($length.' h × '.tkl_money($rate))?></span><b id="q-total"><?=esc_html(tkl_money($rate*$length))?></b></p>
                <p class="fine" id="q-after"></p>
            </div>
            <button class="btn signal wide" <?=$picked?'':'disabled'?>>Request booking</button>
            <p class="fine">The time is held while the pro confirms. Nothing is charged now. The pro invoices you for the hours booked.</p>
        </form>
    <?php else:
        $fulfil=(array)tkl_meta($p,'fulfil');
        $fees=[];foreach($fulfil as $k)$fees[$k]=tkl_ship_fee($p,$k);
        $max=min($left,TKL_MAX_UNITS);
        $max-=$max%$case;
        $start=min($max,max($moq,1000-(1000%$case)));
        if($start<$moq)$start=$moq;?>
        <?php if($left<$moq):?><p class="soldout">Out of stock right now. Ask the supplier when it’s back, or request a quote for a future run.</p>
        <?php else:?>
        <form method="post" class="stack" id="order-form" data-kind="order" data-tiers="<?=esc_attr(wp_json_encode(tkl_tiers($p)))?>" data-case="<?=$case?>" data-moq="<?=$moq?>" data-max="<?=$max?>"
            data-fees="<?=esc_attr(wp_json_encode($fees))?>" data-print="<?=esc_attr((float)tkl_meta($p,'print_fee'))?>" data-unit="<?=esc_attr($unit)?>">
            <?php tlt_nonce('order')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <div class="qty-row"><span id="qty-label">Quantity</span>
                <div class="stepper"><button type="button" data-step="-1" aria-label="One case fewer"><?=tlt_icon('minus',16)?></button><input name="qty" type="number" value="<?=$start?>" min="<?=$moq?>" max="<?=$max?>" step="<?=$case?>" aria-labelledby="qty-label" inputmode="numeric"><button type="button" data-step="1" aria-label="One case more"><?=tlt_icon('plus',16)?></button></div>
            </div>
            <p class="tier-note" id="tier-note" aria-live="polite"></p>
            <fieldset><legend>Delivery</legend>
                <?php foreach($fulfil as $i=>$k):?><label class="radio"><input type="radio" name="fulfil" value="<?=esc_attr($k)?>" <?php checked($i,0)?>><span><?=esc_html(TKL_FULFIL[$k][0])?> <small><?=$k==='parcel'?tkl_money($fees[$k],true):($k==='freight'?'Quoted':'Free')?></small></span></label><?php endforeach?>
            </fieldset>
            <?php if(tkl_meta($p,'print')):?><label class="check"><input type="checkbox" name="print" value="1"><span>Custom print <small><?=esc_html(tkl_money(tkl_meta($p,'print_fee'),true))?> setup</small></span></label><?php endif?>
            <label>Note for the supplier (optional)<textarea name="message" rows="2" maxlength="2000" placeholder="Artwork, delivery window, or a question"></textarea></label>
            <div class="quote">
                <p><span id="q-line"></span><span id="q-sub"></span></p>
                <p id="q-print-row" hidden><span>Print setup</span><span id="q-print"></span></p>
                <p><span id="q-fee-label">Shipping</span><span id="q-fee"></span></p>
                <p class="quote-total"><span>Total</span><b id="q-total"></b></p>
                <p class="fine">Ships by <?=esc_html(tkl_date_label(tkl_ship_by($p)))?> if confirmed today.</p>
            </div>
            <button class="btn signal wide">Request order</button>
            <p class="fine">The units are held while the supplier confirms. Nothing is charged now. The supplier invoices you on agreed terms.</p>
        </form>
        <?php endif?>
        <?php if($has_sample):?>
        <div class="sample-box">
            <?php if(tkl_sampled($p->ID,$uid)):?>
                <p><?=tlt_icon('circle-check',17)?>You’ve requested a sample of this item. Check your messages for updates.</p>
            <?php else:?>
            <form method="post"><?php tlt_nonce('sample')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
                <p><?=tlt_icon('package-open',18)?><span><b>Try one first.</b> One sample per buyer, <?=(float)$sample?esc_html(tkl_money($sample,true)).' including shipping':'free'?>.</span></p>
                <button class="btn line wide">Request a sample</button>
            </form>
            <?php endif?>
        </div>
        <?php endif?>
    <?php endif?>

    <?php if($uid && !$mine):?>
    <details class="ask" <?=!$service && $left<$moq?'open':''?>>
        <summary><?=tlt_icon('message-circle',16)?><?=$service?'Ask '.esc_html(tkl_company($supplier)).' a question':'Ask a question or request a quote'?></summary>
        <form method="post" class="stack"><?php tlt_nonce('enquire')?><input type="hidden" name="item" value="<?=(int)$p->ID?>">
            <?php if(!$service):?>
            <div class="two">
                <label>Quantity (optional)<input type="number" name="qty" min="1" max="<?=TKL_MAX_UNITS*5?>" inputmode="numeric" placeholder="<?=esc_attr(tkl_num(max(5000,$moq*10)))?>"></label>
                <label>Target price each (optional)<input type="number" name="target" min="0.01" max="499" step="0.01" inputmode="decimal" placeholder="<?=esc_attr(number_format(tkl_best($p)*.92,2))?>"></label>
            </div>
            <?php endif?>
            <label class="sr" for="ask">Your message</label><textarea id="ask" name="message" rows="3" required maxlength="2000" placeholder="<?=$service?'Ask about scope, timing or a larger project':'Ask about sizes, a custom run, or a price for a larger order'?>"></textarea>
            <button class="btn line"><?=$service?'Send question':'Send to supplier'?></button>
        </form>
    </details>
    <?php endif?>
</div>
</aside>
</div>

<?php
$more=array_filter(tkl_supplier_items($supplier,'publish'),fn($x)=>$x->ID!==$p->ID);
$similar=array_filter(tkl_live_items(),fn($x)=>$x->ID!==$p->ID && tkl_meta($x,'cat')===tkl_meta($p,'cat') && (int)$x->post_author!==$supplier);
if($more):?>
<section class="section-sm">
    <div class="head"><h2>More from <?=esc_html(tkl_company($supplier))?></h2><a class="text-link" href="<?=esc_url(get_author_posts_url($supplier))?>">See the supplier</a></div>
    <div class="grid rail"><?php foreach(array_slice(array_values($more),0,4) as $i=>$x)tlt_card($x,$i+4)?></div>
</section>
<?php endif;
if($similar):?>
<section class="section-sm">
    <div class="head"><h2>Other <?=esc_html(strtolower(tlt_cat($p)))?></h2><?php if(!$service):?><a class="text-link" href="<?=esc_url(tkl_url('compare',['ids'=>implode(',',array_slice(array_merge([$p->ID],wp_list_pluck(array_values($similar),'ID')),0,3))]))?>">Compare side by side</a><?php endif?></div>
    <div class="grid rail"><?php foreach(array_slice(array_values($similar),0,4) as $i=>$x)tlt_card($x,$i+4)?></div>
</section>
<?php endif?>
</div>
