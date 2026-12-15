<?php
defined('ABSPATH') || exit;
$slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
$live=lvw_live();
$by_cat=[];$by_place=[];
foreach($live as $p){$by_cat[lvw_meta($p,'cat')][]=$p;$by_place[lvw_meta($p,'place')][]=$p;}
// Copy added in the WordPress editor appears under each guide.
$extra=function(){
    $content=is_page()?get_post_field('post_content',get_queried_object_id()):'';
    if(trim($content))echo '<div class="prose section-sm">'.apply_filters('the_content',$content).'</div>';
};
$pct=fn($items,$feature)=>$items?(int)round(count(array_filter($items,fn($p)=>in_array($feature,lvw_features($p),true)))/count($items)*100):0;

if($slug==='destinations'):?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">Destinations</p><h1>Accessible travel destinations in the UK</h1><p class="lede">Where you can book step-free stays, accessible transport and tours on Levelwend, with typical prices and how many services offer the features travellers ask for most.</p></header>
    <div class="dest-list">
    <?php foreach(LVW_PLACES as $k=>[$name,$region]):$items=$by_place[$k]??[];if(!$items)continue;
        $stays=array_filter($items,fn($p)=>lvw_meta($p,'cat')==='stays');$s=lvt_spread($stays);$cats=array_unique(array_map(fn($p)=>lvw_meta($p,'cat'),$items));?>
        <article class="dest-row" data-reveal>
            <img src="<?=esc_url(lvw_media($items[0]))?>" width="360" height="270" alt="" loading="lazy">
            <div>
                <h2><?=esc_html($name)?> <small><?=esc_html($region)?></small></h2>
                <ul class="cat-mini"><?php foreach($cats as $c):?><li><?=lvt_icon(LVW_CATS[$c][1],16)?><?=esc_html(LVW_CATS[$c][0])?></li><?php endforeach?></ul>
                <dl class="facts">
                    <div><dt>Services</dt><dd><?=count($items)?></dd></div>
                    <div><dt>Adapted stays</dt><dd><?=$s?'from '.esc_html(lvw_money($s['low'])).' a night':'None yet'?></dd></div>
                    <div><dt>Step-free</dt><dd><?=$pct($items,'step_free')?>%</dd></div>
                    <div><dt>Wheelchair accessible</dt><dd><?=$pct($items,'wheelchair')?>%</dd></div>
                </dl>
                <a class="btn line small" href="<?=esc_url(lvw_url('services',['where'=>$k]))?>">See <?=count($items)?> service<?=count($items)===1?'':'s'?> in <?=esc_html($name)?><?=lvt_icon('arrow-right',17)?></a>
            </div>
        </article>
    <?php endforeach?>
    </div>
    <?php $extra()?>
</section>

<?php elseif($slug==='providers'):
    $ids=array_unique(array_map(fn($p)=>(int)$p->post_author,$live));
    usort($ids,fn($a,$b)=>[lvw_verified($b),(float)lvw_provider_rating($b)[0]]<=>[lvw_verified($a),(float)lvw_provider_rating($a)[0]]);?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">Providers</p><h1>Accessible travel providers</h1><p class="lede"><?=count($ids)?> independent businesses, from adapted cottages to Deaf-led tours. Every one has declared public liability insurance, and moderators check credentials before the badge appears.</p></header>
    <div class="provider-grid"><?php foreach($ids as $id)lvt_provider_card($id)?></div>
    <?php $extra()?>
</section>

<?php elseif($slug==='prices'):?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">Price guide</p><h1>How much does accessible travel cost?</h1><p class="lede">Live prices from services on Levelwend, in pounds sterling. Each bar runs from the lowest to the highest price, and the marker shows the typical (median) price.</p></header>
    <div class="price-guide">
    <?php foreach(LVW_CATS as $k=>[$label,$icon,$unit]):$items=$by_cat[$k]??[];$s=lvt_spread($items);if(!$s)continue;$top=max(1,$s['high']*1.15);?>
        <article class="price-row" data-reveal>
            <h2><?=lvt_icon($icon,22)?><?=esc_html($label)?></h2>
            <p class="muted">Per <?=esc_html(lvw_unit_word($unit))?> · <?=$s['n']?> service<?=$s['n']===1?'':'s'?></p>
            <div class="range" role="img" aria-label="<?=esc_attr('From '.lvw_money($s['low']).' to '.lvw_money($s['high']).', typically '.lvw_money($s['mid']))?>">
                <span class="band" style="--l:<?=round($s['low']/$top*100,1)?>%;--r:<?=round($s['high']/$top*100,1)?>%"></span>
                <span class="mid" style="--m:<?=round($s['mid']/$top*100,1)?>%"><b><?=esc_html(lvw_money(round($s['mid'])))?></b></span>
            </div>
            <p class="range-ends"><span><?=esc_html(lvw_money($s['low']))?></span><span><?=esc_html(lvw_money($s['high']))?></span></p>
            <a class="text-link" href="<?=esc_url(lvw_url('services',['type'=>$k,'sort'=>'price']))?>">Cheapest first<?=lvt_icon('arrow-right',16)?></a>
        </article>
    <?php endforeach?>
    </div>
    <div class="two-col section-sm">
        <div class="prose">
            <h2>What affects the price</h2>
            <ul>
                <li><b>Equipment that’s fitted, not borrowed.</b> Ceiling hoists, profiling beds and roll-in showers cost more to install and maintain, so adapted stays usually cost more than standard rooms nearby.</li>
                <li><b>Purpose-built vehicles.</b> Accessible taxis and rear-ramp cars are priced per trip, with luggage and securing included.</li>
                <li><b>Group size.</b> Tours and activities are priced per person and keep groups small, so there’s room to move and time to describe.</li>
                <li><b>Trained people.</b> Personal assistants, sighted guides and BSL guides are priced by the hour or per person, and their training and DBS checks are part of the cost.</li>
                <li><b>Season.</b> Coastal stays and beach equipment book up first in summer. Request early, or ask for a custom offer for a longer stay.</li>
            </ul>
        </div>
        <aside class="side-panel"><h2>No surprises</h2><p>Levelwend shows the full total before you send a request, and doesn’t charge travellers a fee. You pay the provider directly once they confirm.</p><a class="btn sun" href="<?=esc_url(lvw_url('services'))?>">Find services</a></aside>
    </div>
    <?php $extra()?>
</section>

<?php elseif($slug==='compare'):
    $ids=array_slice(array_filter(array_map('intval',explode(',',lvw_query('ids')))),0,3);
    $picked=array_values(array_filter(array_map('get_post',$ids),fn($p)=>$p && $p->post_type==='lvw_service' && $p->post_status==='publish'));?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">Compare</p><h1>Compare accessible travel services</h1><p class="lede">Put up to three services side by side: price, measured access, features, ratings and how accurate travellers found the details. Choose <b>Compare</b> on any service card to add it.</p></header>
    <?php if(count($picked)>=2):
        $rows=['Price'=>fn($p)=>lvw_money(lvw_meta($p,'price')).' per '.lvt_unit($p),'Destination'=>fn($p)=>lvw_place($p),'Provider'=>fn($p)=>lvw_business((int)$p->post_author),
            'Rating'=>fn($p)=>($r=lvw_rating($p->ID))[1]?$r[0].' from '.$r[1]:'New','Access accurate'=>fn($p)=>($a=lvw_accuracy($p->ID))[1]?$a[0].'%':'No reviews yet',
            'Narrowest door'=>fn($p)=>(int)lvw_meta($p,'door_cm')?lvw_meta($p,'door_cm').' cm':'–','Steps'=>fn($p)=>lvw_meta($p,'steps')!==''?(string)(int)lvw_meta($p,'steps'):'–',
            'Bed height'=>fn($p)=>(int)lvw_meta($p,'bed_cm')?lvw_meta($p,'bed_cm').' cm':'–','Weight limit'=>fn($p)=>(int)lvw_meta($p,'chair_kg')?lvw_meta($p,'chair_kg').' kg':'–',
            'Access checked'=>fn($p)=>lvw_meta($p,'access_checked')?'Yes':'Not yet','Credentials checked'=>fn($p)=>lvw_verified((int)$p->post_author)?'Yes':'Not yet'];?>
    <div class="table-wrap" data-reveal><table class="compare-table">
        <caption class="sr">Side-by-side comparison</caption>
        <thead><tr><th scope="col"><span class="sr">Detail</span></th><?php foreach($picked as $p):?><th scope="col"><a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(lvw_media($p))?>" width="200" height="150" alt=""><?=esc_html($p->post_title)?></a></th><?php endforeach?></tr></thead>
        <tbody>
        <?php foreach($rows as $label=>$fn):?><tr><th scope="row"><?=esc_html($label)?></th><?php foreach($picked as $p):?><td><?=esc_html($fn($p))?></td><?php endforeach?></tr><?php endforeach?>
        <?php foreach(LVW_FEATURES as $k=>[$label,$icon]):if(!array_filter($picked,fn($p)=>in_array($k,lvw_features($p),true)))continue;?>
            <tr><th scope="row"><?=lvt_icon($icon,16)?><?=esc_html($label)?></th><?php foreach($picked as $p):$has=in_array($k,lvw_features($p),true);?><td class="<?=$has?'yes':'no'?>"><?=$has?lvt_icon('check',18).'<span class="sr">Yes</span>':'<span aria-hidden="true">–</span><span class="sr">No</span>'?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table></div>
    <p><a class="text-link" href="<?=esc_url(lvw_url('compare'))?>">Compare by category instead</a></p>
    <?php else:?>
    <?php if($ids):?><p class="notice"><?=lvt_icon('info',20)?>Pick at least two live services to compare them side by side.</p><?php endif?>
    <?php foreach(LVW_CATS as $k=>[$label,$icon,$unit]):$items=$by_cat[$k]??[];if(!$items)continue;usort($items,fn($a,$b)=>(float)lvw_meta($a,'price')<=>(float)lvw_meta($b,'price'));?>
    <h2 class="table-h"><?=lvt_icon($icon,22)?><?=esc_html($label)?></h2>
    <div class="table-wrap" data-reveal><table class="cat-table">
        <thead><tr><th scope="col">Service</th><th scope="col">Price per <?=esc_html(lvw_unit_word($unit))?></th><th scope="col">Door</th><th scope="col">Steps</th><th scope="col">Features</th><th scope="col">Rating</th><th scope="col">Access accurate</th></tr></thead>
        <tbody><?php foreach($items as $p):[$r,$n]=lvw_rating($p->ID);[$a,$an]=lvw_accuracy($p->ID);?>
            <tr><th scope="row"><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><small><?=esc_html(lvw_place($p))?></small></th><td><?=esc_html(lvw_money(lvw_meta($p,'price')))?></td><td><?=(int)lvw_meta($p,'door_cm')?esc_html(lvw_meta($p,'door_cm')).' cm':'–'?></td><td><?=lvw_meta($p,'steps')!==''?(int)lvw_meta($p,'steps'):'–'?></td><td><?=count(lvw_features($p))?></td><td><?=$n?esc_html($r):'New'?></td><td><?=$an?(int)$a.'%':'–'?></td></tr>
        <?php endforeach?></tbody>
    </table></div>
    <?php endforeach?>
    <?php endif?>
    <?php $extra()?>
</section>

<?php elseif($slug==='reviews'):
    $type=isset(LVW_CATS[lvw_query('type')])?lvw_query('type'):'';
    $rows=array_values(array_filter(lvw_reviews(),fn($r)=>!$type || lvw_meta($r->post_parent,'cat')===$type));
    $dist=array_fill(1,5,0);foreach($rows as $r)$dist[(int)lvw_meta($r,'stars')]++;
    $acc=['yes'=>0,'mostly'=>0,'no'=>0];foreach($rows as $r){$a=lvw_meta($r,'accuracy');if(isset($acc[$a]))$acc[$a]++;}
    $total=max(1,count($rows));?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">Reviews</p><h1>Accessible travel reviews from travellers</h1><p class="lede">Every review comes from a completed booking. Travellers rate the service and say whether the access details matched what they found, and a moderator approves each one.</p></header>
    <nav class="cat-tabs" aria-label="Filter reviews"><a href="<?=esc_url(lvw_url('reviews'))?>" <?=$type?'':'aria-current="page"'?>>All</a><?php foreach(LVW_CATS as $k=>[$label,$icon]):if(empty($by_cat[$k]))continue;?><a href="<?=esc_url(lvw_url('reviews',['type'=>$k]))?>" <?=$type===$k?'aria-current="page"':''?>><?=lvt_icon($icon,17)?><?=esc_html($label)?></a><?php endforeach?></nav>
    <div class="review-stats" data-reveal>
        <div><h2>Star ratings</h2><?php foreach(range(5,1) as $s):?><p class="bar-row"><span><?=$s?> star<?=$s>1?'s':''?></span><span class="meter-bar"><i style="--w:<?=round($dist[$s]/$total*100)?>%"></i></span><b><?=$dist[$s]?></b></p><?php endforeach?></div>
        <div><h2>Were the access details accurate?</h2><?php foreach(LVW_ACCURACY as $k=>$l):?><p class="bar-row"><span><?=esc_html($l)?></span><span class="meter-bar acc-<?=esc_attr($k)?>"><i style="--w:<?=round($acc[$k]/$total*100)?>%"></i></span><b><?=$acc[$k]?></b></p><?php endforeach?></div>
    </div>
    <?php lvt_reviews_list(0,0,$rows)?>
    <?php $extra()?>
</section>

<?php elseif($slug==='how-booking-works'):?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">How booking works</p><h1>How to book accessible travel on Levelwend</h1><p class="lede">Check the measurements, ask anything, and request your dates. Nothing is charged through Levelwend: you pay the provider once they confirm.</p></header>
    <ol class="timeline" data-reveal>
        <li><span><?=lvt_icon('search',22)?></span><h2>Find what fits</h2><p>Filter by your access needs and your wheelchair width. Each service lists its narrowest door, steps, bed height or weight limit, and an access statement written by the provider.</p></li>
        <li><span><?=lvt_icon('message-circle',22)?></span><h2>Ask a question or request to book</h2><p>Questions open a private conversation, and the provider can reply with a custom offer for your dates. A booking request shows the total first and holds your places straight away. Your saved access profile goes with it.</p></li>
        <li><span><?=lvt_icon('circle-check',22)?></span><h2>The provider confirms</h2><p>Once they confirm, you see the address or meeting point and agree how to pay them. If they decline, your places are released.</p></li>
        <li><span><?=lvt_icon('star',22)?></span><h2>Review the access</h2><p>After your trip, the provider marks the booking as completed and you can rate it and say whether the access details were accurate.</p></li>
    </ol>
    <div class="status-map" data-reveal aria-label="Booking statuses">
        <span class="status s-requested">Requested</span><?=lvt_icon('arrow-right',18)?><span class="status s-confirmed">Confirmed</span><?=lvt_icon('arrow-right',18)?><span class="status s-completed">Completed</span>
        <p class="fine">A request can also be <b>declined</b> by the provider or <b>cancelled</b> by either of you before the day it starts. Both release the places.</p>
    </div>
    <h2 class="section-sm">Questions travellers ask</h2>
    <div class="faq"><?php foreach(lvt_faq() as $i=>[$q,$a]):?><details <?=$i===0?'open':''?>><summary><?=esc_html($q)?><?=lvt_icon('chevron-down',20)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?></div>
    <?php $extra()?>
</section>

<?php elseif($slug==='list-your-service'):?>
<section class="wrap section">
    <header class="page-head"><p class="eyebrow">For providers</p><h1>List your accessible travel service</h1><p class="lede">Disabled travellers search by measurements first. Levelwend gives them the numbers, and gives you booking requests, private messages and custom offers, with daily capacity so you’re never double-booked.</p>
        <p class="row-actions"><a class="btn sun" href="<?=esc_url(lvw_url('join',['role'=>'provider']))?>">Create a provider account</a><a class="btn line" href="<?=esc_url(lvw_url('login'))?>">Log in</a></p></header>
    <div class="two-col">
        <div>
            <h2>What you can list</h2>
            <div class="table-wrap"><table class="cat-table">
                <thead><tr><th scope="col">Service</th><th scope="col">Priced per</th><th scope="col">You’ll need</th></tr></thead>
                <tbody><?php foreach(LVW_CATS as $k=>[$label,$icon,$unit,$need]):?><tr><th scope="row"><?=lvt_icon($icon,17)?><?=esc_html($label)?></th><td><?=esc_html(lvw_unit_word($unit))?></td><td>Public liability insurance<?=$need?', '.esc_html(LVW_CREDS[$need][0]):''?></td></tr><?php endforeach?></tbody>
            </table></div>
            <h2>What to measure</h2>
            <ul class="measure-list">
                <li><?=lvt_icon('move-horizontal',22)?><b>Narrowest door or entry</b><span>The clear opening with the door open, in centimetres. For vehicles, the door or ramp width.</span></li>
                <li><?=lvt_icon('footprints',22)?><b>Steps</b><span>Every step between the drop-off point and the bed, seat or start of the route. Zero means step-free.</span></li>
                <li><?=lvt_icon('move-vertical',22)?><b>Bed height</b><span>From the floor to the top of the mattress, for stays.</span></li>
                <li><?=lvt_icon('scale',22)?><b>Weight limit</b><span>The ramp, lift or equipment limit, including the person and their chair.</span></li>
            </ul>
        </div>
        <aside class="side-panel calc" id="calc">
            <h2>Estimate your monthly bookings</h2>
            <label>Price per booking unit <output id="o-price">£120</output><input type="range" id="c-price" min="10" max="300" step="5" value="120"></label>
            <label>Units booked a month <output id="o-units">12</output><input type="range" id="c-units" min="1" max="60" value="12"></label>
            <p class="calc-total"><span>Takings a month</span><b id="c-total">£1,440</b></p>
            <p class="fine">Before your costs. Levelwend charges no commission in this first version; travellers pay you directly.</p>
        </aside>
    </div>
    <ol class="timeline compact section-sm" data-reveal>
        <li><span>1</span><h2>Create your provider profile</h2><p>Business name, base, languages and your insurance. Add a licence or DBS check if your service needs one.</p></li>
        <li><span>2</span><h2>Add a service</h2><p>Photo, price, capacity, the days you’re open, your measurements and an access statement.</p></li>
        <li><span>3</span><h2>We review it</h2><p>A moderator approves each new or edited service, usually within a day, and can mark the access details as checked after a quick call.</p></li>
        <li><span>4</span><h2>Take requests</h2><p>Confirm or decline requests, answer questions and send custom offers from your account.</p></li>
    </ol>
    <?php $extra()?>
</section>

<?php else:?>
<section class="wrap section prose">
<?php if(is_404()):?>
    <h1>We couldn’t find that page</h1><p>It may have moved, or the service may no longer be listed.</p><p><a class="btn sun" href="<?=esc_url(lvw_url('services'))?>">Find services</a></p>
<?php else: while(have_posts()):the_post();?>
    <h1><?php the_title()?></h1><?php the_content()?>
<?php endwhile;endif?>
</section>
<?php endif;
