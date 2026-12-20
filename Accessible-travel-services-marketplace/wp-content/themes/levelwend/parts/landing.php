<?php
defined('ABSPATH') || exit;
$live=lvw_live();
$top=array_slice(lvt_search(lvt_filters()),0,8);
$by_cat=[];$by_place=[];
foreach($live as $p){$by_cat[lvw_meta($p,'cat')][]=$p;$by_place[lvw_meta($p,'place')][]=$p;}
$key_needs=['step_free','wheelchair','roll_in_shower','hoist','toilet','bsl','audio','loop','quiet','dog'];
$fit_data=array_map(fn($p)=>['id'=>$p->ID,'f'=>lvw_features($p),'d'=>(int)lvw_meta($p,'door_cm'),'t'=>$p->post_title,'img'=>lvw_media($p)],$live);
$all_reviews=lvw_reviews();
$stars=0;$n=0;
foreach($live as $p){[$s,$c]=lvw_rating($p->ID);if($c){$stars+=(float)$s*$c;$n+=$c;}}
$acc_n=0;$acc_sum=0;
foreach($live as $p){[$pct,$c]=lvw_accuracy($p->ID);$acc_n+=$c;$acc_sum+=$pct*$c;}
?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <p class="eyebrow"><span class="pulse" aria-hidden="true"></span>The accessible travel marketplace for the UK</p>
        <h1 class="hero-title"><span class="ln"><span>Accessible travel,</span></span> <span class="ln"><span><em class="measured">measured<svg viewBox="0 0 200 18" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9h196M2 2v14M198 2v14"/></svg></em> before</span></span> <span class="ln"><span>you go.</span></span></h1>
        <p class="lede">Book adapted stays, accessible transfers, step-free tours and equipment hire from providers who publish door widths, step counts and an honest access statement.</p>
        <form class="search-card" action="<?=esc_url(lvw_url('services'))?>" role="search" aria-label="Find accessible travel services">
            <label class="field"><span><?=lvt_icon('map-pin',17)?>Where</span>
                <select name="where"><option value="">Anywhere</option><?php foreach(LVW_PLACES as $k=>[$name]):?><option value="<?=esc_attr($k)?>"><?=esc_html($name)?></option><?php endforeach?></select></label>
            <label class="field"><span><?=lvt_icon('compass',17)?>What</span>
                <select name="type"><option value="">Any service</option><?php foreach(LVW_CATS as $k=>[$label]):?><option value="<?=esc_attr($k)?>"><?=esc_html($label)?></option><?php endforeach?></select></label>
            <label class="field"><span><?=lvt_icon('calendar',17)?>When</span>
                <input type="date" name="date" min="<?=esc_attr(lvw_now()->modify('+1 day')->format('Y-m-d'))?>" max="<?=esc_attr(lvw_now()->modify('+'.LVW_BOOK_DAYS.' days')->format('Y-m-d'))?>"></label>
            <details class="field needs-pop" data-needs-pop>
                <summary><span><?=lvt_icon('accessibility',17)?>Access needs</span><b data-needs-label>Any</b></summary>
                <fieldset class="pop"><legend class="sr">Access needs</legend>
                    <?php foreach($key_needs as $k):?><label class="check"><input type="checkbox" name="needs[]" value="<?=esc_attr($k)?>"><span><?=lvt_icon(LVW_FEATURES[$k][1],17)?><?=esc_html(LVW_FEATURES[$k][0])?></span></label><?php endforeach?>
                </fieldset>
            </details>
            <button class="btn sun big"><?=lvt_icon('search',20)?>Search</button>
        </form>
        <ul class="trust">
            <li><?=lvt_icon('ruler',18)?>Measured doors, steps and beds</li>
            <li><?=lvt_icon('shield-check',18)?>Insurance and licences checked</li>
            <li><?=lvt_icon('star',18)?>Reviews rate access accuracy</li>
        </ul>
    </div>
    <div class="hero-art" aria-hidden="true">
        <svg viewBox="0 0 520 470" class="scene">
            <defs><clipPath id="plate"><rect x="10" y="10" width="500" height="450" rx="36"/></clipPath></defs>
            <g clip-path="url(#plate)">
                <rect x="10" y="10" width="500" height="450" fill="#DCEBFA"/>
                <circle class="sun" cx="410" cy="112" r="48" fill="#FFC93C"/>
                <g class="cloud" fill="#fff"><rect x="60" y="78" width="118" height="30" rx="15"/><rect x="88" y="60" width="60" height="34" rx="17"/></g>
                <g class="tree"><rect x="62" y="296" width="11" height="106" rx="4" fill="#5B4636"/><circle cx="67" cy="276" r="40" fill="#2E8B63"/><circle cx="44" cy="300" r="24" fill="#1F6B4F"/><circle cx="92" cy="298" r="26" fill="#1F6B4F"/></g>
                <rect x="244" y="138" width="250" height="16" fill="#D7C097"/>
                <rect x="252" y="152" width="234" height="250" fill="#EAD9BC"/>
                <g fill="#16213A" opacity=".88"><rect x="270" y="176" width="44" height="62" rx="3"/><rect x="345" y="176" width="44" height="62" rx="3"/><rect x="420" y="176" width="44" height="62" rx="3"/><rect x="270" y="276" width="44" height="70" rx="3"/><rect x="420" y="276" width="44" height="70" rx="3"/></g>
                <g stroke="#EAD9BC" stroke-width="3"><path d="M292 176v62M270 207h44M367 176v62M345 207h44M442 176v62M420 207h44M292 276v70M270 311h44M442 276v70M420 311h44"/></g>
                <rect x="324" y="222" width="82" height="180" fill="#F6EEDF"/>
                <path d="M331 262a34 34 0 0 1 68 0z" fill="#16213A"/>
                <g stroke="#F6EEDF" stroke-width="2.4"><path d="M365 262v-30M365 262l-22-22M365 262l22-22"/></g>
                <rect class="door" x="331" y="264" width="68" height="138" fill="#1F6B4F"/>
                <g fill="none" stroke="#185A42" stroke-width="3"><rect x="340" y="276" width="20" height="50" rx="2"/><rect x="370" y="276" width="20" height="50" rx="2"/><rect x="340" y="338" width="20" height="52" rx="2"/><rect x="370" y="338" width="20" height="52" rx="2"/></g>
                <circle cx="388" cy="336" r="4" fill="#FFC93C"/>
                <g class="planter"><rect x="448" y="372" width="28" height="30" rx="4" fill="#B4410F"/><circle cx="455" cy="364" r="9" fill="#2E8B63"/><circle cx="469" cy="360" r="11" fill="#1F6B4F"/></g>
                <rect x="10" y="402" width="500" height="60" fill="#F3EBDD"/>
                <path d="M10 402h500" stroke="#16213A" stroke-width="3"/>
                <g class="dim" stroke="#16213A" stroke-width="2" fill="none"><path class="ext" d="M331 406v26M399 406v26"/><path class="dimline" d="M335 420h60"/><path class="arrows" d="M341 415l-6 5 6 5M389 415l6 5-6 5"/></g>
                <g class="dim-label"><rect x="331" y="430" width="68" height="26" rx="7" fill="#16213A"/><text x="365" y="448.5" text-anchor="middle" fill="#FFC93C"><tspan data-count-to="92">92</tspan> cm</text></g>
                <g class="trail" stroke="#16213A" stroke-width="3" stroke-linecap="round" opacity=".25"><path d="M62 392h34M40 382h28M74 372h22"/></g>
                <g class="rider">
                    <rect x="176" y="314" width="62" height="18" rx="9" fill="#16213A"/>
                    <rect x="226" y="320" width="17" height="48" rx="8" fill="#16213A" transform="rotate(-8 234 344)"/>
                    <rect x="234" y="360" width="26" height="10" rx="5" fill="#23262F"/>
                    <rect x="164" y="258" width="32" height="70" rx="14" fill="#C2410C"/>
                    <circle cx="186" cy="240" r="16" fill="#A0674B"/>
                    <path d="M170 240a16 16 0 0 1 31-6c-7-5-15-4-20 0-4 3-7 4-11 6z" fill="#23262F"/>
                    <path d="M182 272l15 34" stroke="#C2410C" stroke-width="13" stroke-linecap="round"/>
                    <path d="M197 306l8 36" stroke="#A0674B" stroke-width="10" stroke-linecap="round"/>
                    <g stroke="#16213A" stroke-linecap="round" fill="none"><path d="M162 330h72" stroke-width="6"/><path d="M164 330l-8-62h-12" stroke-width="5"/><path d="M232 330l14 36h16" stroke-width="5"/><path d="M243 358l4 30" stroke-width="4"/></g>
                    <g class="wheel"><circle cx="185" cy="366" r="33" fill="none" stroke="#16213A" stroke-width="6"/><circle cx="185" cy="366" r="27" fill="none" stroke="#55607A" stroke-width="2"/><path d="M185 333v66M152 366h66M162 343l46 46M208 343l-46 46" stroke="#55607A" stroke-width="1.6"/><circle cx="185" cy="366" r="5" fill="#16213A"/></g>
                    <g class="caster"><circle cx="248" cy="391" r="10" fill="#FBF8F2" stroke="#16213A" stroke-width="4"/><path d="M248 384v14" stroke="#16213A" stroke-width="2"/></g>
                    <circle cx="205" cy="343" r="6" fill="#A0674B"/>
                </g>
            </g>
        </svg>
        <span class="chip c1"><?=lvt_icon('badge-check',17)?>Access checked</span>
        <span class="chip c2"><?=lvt_icon('footprints',17)?>0 steps to the door</span>
        <span class="chip c3"><?=lvt_icon('shower-head',17)?>Roll-in shower</span>
        <span class="chip c4"><?=lvt_icon('move-vertical',17)?>Bed 52 cm</span>
    </div>
</div>
</section>

<section class="wrap cat-rail" aria-labelledby="cat-h">
    <h2 id="cat-h" class="sr">Browse by service</h2>
    <ul>
    <?php $i=0; foreach(LVW_CATS as $k=>[$label,$icon,$unit]):$items=$by_cat[$k]??[];$spread=lvt_spread($items);?>
        <li style="--i:<?=$i++?>" data-reveal><a href="<?=esc_url(lvw_url('services',['type'=>$k]))?>"><span class="cat-icon"><?=lvt_icon($icon,26)?></span><b><?=esc_html($label)?></b><small><?=count($items)?> service<?=count($items)===1?'':'s'?><?=$spread?', from '.esc_html(lvw_money($spread['low'])):''?></small></a></li>
    <?php endforeach?>
    </ul>
</section>

<section class="section fit" id="fit" aria-labelledby="fit-h">
<div class="wrap fit-grid">
    <div class="fit-copy" data-reveal>
        <p class="eyebrow">Your access profile</p>
        <h2 id="fit-h">Tell us what you need. We’ll show what fits.</h2>
        <p class="muted">Choose the features you can’t travel without and the width of your wheelchair or scooter. Every service is matched against its measured details. Your choices stay in this browser, and on your account once you sign in.</p>
        <div class="need-chips" role="group" aria-label="Access needs">
        <?php foreach($key_needs as $k):?><button type="button" class="need" data-need="<?=esc_attr($k)?>" aria-pressed="false"><?=lvt_icon(LVW_FEATURES[$k][1],18)?><?=esc_html(LVW_FEATURES[$k][0])?></button><?php endforeach?>
        </div>
        <div class="width-field">
            <label for="fit-width">Wheelchair or scooter width</label>
            <output for="fit-width" id="fit-width-out">No wheelchair</output>
            <input type="range" id="fit-width" min="0" max="100" step="1" value="0" aria-describedby="fit-width-help">
            <p id="fit-width-help" class="fine">Measure the widest point, usually the push rims. Slide to 0 if you don’t use one.</p>
        </div>
    </div>
    <div class="fit-result" data-reveal>
        <div class="ring-wrap">
            <svg viewBox="0 0 120 120" class="ring" aria-hidden="true"><circle cx="60" cy="60" r="52"/><circle class="ring-fill" cx="60" cy="60" r="52" pathLength="100"/></svg>
            <p class="ring-text" aria-live="polite"><b id="fit-count"><?=count($live)?></b><span>of <?=count($live)?> services fit</span></p>
        </div>
        <ul class="fit-thumbs" id="fit-thumbs">
        <?php foreach($live as $p):?><li data-id="<?=(int)$p->ID?>"><a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(lvw_media($p))?>" width="96" height="72" alt="" loading="lazy"><span><?=esc_html($p->post_title)?></span></a></li><?php endforeach?>
        </ul>
        <a class="btn sun" id="fit-link" href="<?=esc_url(lvw_url('services'))?>" data-base="<?=esc_url(lvw_url('services'))?>">Show services that fit<?=lvt_icon('arrow-right',18)?></a>
    </div>
</div>
<script type="application/json" id="fit-data"><?=wp_json_encode($fit_data,JSON_HEX_TAG|JSON_UNESCAPED_SLASHES)?></script>
</section>

<section class="section wrap" aria-labelledby="top-h">
    <div class="head"><h2 id="top-h">Popular with travellers</h2><a class="text-link" href="<?=esc_url(lvw_url('services'))?>">All <?=count($live)?> services<?=lvt_icon('arrow-right',18)?></a></div>
    <div class="grid cards"><?php foreach($top as $i=>$p)lvt_card($p,$i)?></div>
</section>

<section class="section dest-band" aria-labelledby="dest-h">
<div class="wrap">
    <div class="head"><h2 id="dest-h">Where to go</h2><a class="text-link" href="<?=esc_url(lvw_url('destinations'))?>">Compare destinations<?=lvt_icon('arrow-right',18)?></a></div>
    <ul class="dest-grid">
    <?php $i=0; foreach(LVW_PLACES as $k=>[$name,$region]):$items=$by_place[$k]??[];if(!$items)continue;$spread=lvt_spread($items);?>
        <li data-reveal style="--i:<?=$i++?>"><a href="<?=esc_url(lvw_url('services',['where'=>$k]))?>">
            <img src="<?=esc_url(lvw_media($items[0]))?>" width="320" height="240" alt="" loading="lazy">
            <span class="dest-text"><b><?=esc_html($name)?></b><small><?=esc_html($region)?> · <?=count($items)?> service<?=count($items)===1?'':'s'?></small></span>
        </a></li>
    <?php endforeach?>
    </ul>
</div>
</section>

<section class="section wrap how" aria-labelledby="how-h">
    <h2 id="how-h">How Levelwend works</h2>
    <ol class="steps" data-reveal>
        <li><span class="step-n">1</span><?=lvt_icon('ruler',28)?><h3>Check the measurements</h3><p>Every service lists its narrowest door, steps, bed height or ramp limit, and an access statement written by the provider.</p></li>
        <li><span class="step-n">2</span><?=lvt_icon('message-circle',28)?><h3>Ask, or request to book</h3><p>Ask anything in private messages and get a custom offer, or request your dates and see the total straight away. Your places are held while the provider confirms.</p></li>
        <li><span class="step-n">3</span><?=lvt_icon('circle-check',28)?><h3>Confirm and travel</h3><p>Pay the provider directly once they confirm. Afterwards, tell other travellers whether the access details were accurate.</p></li>
    </ol>
    <svg class="route" viewBox="0 0 1000 40" preserveAspectRatio="none" aria-hidden="true"><path d="M60 20 C 250 -6, 330 46, 500 20 S 760 -6, 940 20"/></svg>
</section>

<section class="section price-band" aria-labelledby="price-h">
<div class="wrap">
    <div class="head"><h2 id="price-h">What accessible travel costs</h2><a class="text-link light" href="<?=esc_url(lvw_url('prices'))?>">Full price guide<?=lvt_icon('arrow-right',18)?></a></div>
    <ul class="price-tiles">
    <?php $i=0; foreach(LVW_CATS as $k=>[$label,$icon,$unit]):$s=lvt_spread($by_cat[$k]??[]);if(!$s)continue;?>
        <li data-reveal style="--i:<?=$i++?>"><?=lvt_icon($icon,22)?><span><?=esc_html($label)?></span><b>£<span data-count="<?=esc_attr(round($s['mid']))?>"><?=esc_html(round($s['mid']))?></span></b><small>typical per <?=esc_html(lvw_unit_word($unit))?><?=$s['n']>1?', '.esc_html(lvw_money($s['low']).' to '.lvw_money($s['high'])):''?></small></li>
    <?php endforeach?>
    </ul>
</div>
</section>

<section class="section wrap" aria-labelledby="rev-h">
    <div class="head"><h2 id="rev-h">Travellers rate the access, not just the trip</h2><a class="text-link" href="<?=esc_url(lvw_url('reviews'))?>">All reviews<?=lvt_icon('arrow-right',18)?></a></div>
    <div class="rev-stats" data-reveal>
        <p><b data-count="<?=$n?esc_attr(number_format($stars/$n,1)):0?>" data-decimals="1"><?=$n?esc_html(number_format($stars/$n,1)):'–'?></b><span>average rating from <?=(int)$n?> reviews</span></p>
        <p><b><span data-count="<?=$acc_n?(int)round($acc_sum/$acc_n):0?>"><?=$acc_n?(int)round($acc_sum/$acc_n):0?></span>%</b><span>said the access details were accurate</span></p>
        <p><b data-count="<?=count(array_filter($live,fn($p)=>lvw_meta($p,'access_checked')))?>"><?=count(array_filter($live,fn($p)=>lvw_meta($p,'access_checked')))?></b><span>services with moderator-checked access</span></p>
    </div>
    <?php lvt_reviews_list(0,3)?>
</section>

<section class="section wrap">
<div class="cta-band" data-reveal>
    <div>
        <p class="eyebrow">For providers</p>
        <h2>Run an accessible stay, tour or transfer?</h2>
        <p>List it where disabled travellers look for measurements first. Set your own prices and dates, answer questions, send custom offers and get paid directly. Listing is free in this first version.</p>
        <p class="row-actions"><a class="btn sun" href="<?=esc_url(lvw_url('join',['role'=>'provider']))?>">Create a provider account</a><a class="text-link light" href="<?=esc_url(lvw_url('list-your-service'))?>">How listing works<?=lvt_icon('arrow-right',18)?></a></p>
    </div>
    <ul class="cta-list">
        <li><?=lvt_icon('ruler',20)?>Publish measured access details travellers can filter on</li>
        <li><?=lvt_icon('calendar-days',20)?>Daily capacity, so you’re never double-booked</li>
        <li><?=lvt_icon('message-circle',20)?>Private messages and custom offers</li>
        <li><?=lvt_icon('shield-check',20)?>A “Credentials checked” badge once we’ve seen your insurance</li>
    </ul>
</div>
</section>
