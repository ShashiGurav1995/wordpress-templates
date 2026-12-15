<?php
defined('ABSPATH') || exit;
$home=is_front_page();
$saved=is_page('saved');
$area=bcl_query('area');
if(!in_array($area,BCL_AREAS,true))$area='';
$date=bcl_query('date');
$window=bcl_query('window');
if(!isset(BCL_WINDOWS[$window]))$window='';
$items=max(0,min(BCL_MAX_ITEMS,absint(bcl_query('items'))));
$category=bcl_query('category');
if(!isset(BCL_CATEGORIES[$category]))$category='';
$mode=bcl_query('mode');
if(!isset(BCL_MODES[$mode]))$mode='';
$includes=bcl_query_list('include',array_keys(BCL_INCLUDES));
$instant=bcl_query('instant')==='1';
$q=bcl_query('q');
$budget=(float)bcl_query('budget');
$rating=(float)bcl_query('rating');
$warranty=absint(bcl_query('warranty'));
if(!in_array($warranty,BCL_WARRANTIES,true))$warranty=0;
$sort=bcl_query('sort','recommended');
$valid_date=(bool)bcl_date($date);
$all=bcl_posts('service');
$list=[];
foreach($all as $p){
    if($area && !in_array($area,(array)bcl_meta($p,'areas'),true))continue;
    if($category && bcl_meta($p,'category')!==$category)continue;
    if($mode && !in_array($mode,(array)bcl_meta($p,'modes'),true))continue;
    if($includes && array_diff($includes,(array)bcl_meta($p,'includes')))continue;
    if($instant && !bcl_meta($p,'instant'))continue;
    if($items && $items>(int)bcl_meta($p,'max_items'))continue;
    if($warranty && (int)bcl_meta($p,'warranty')<$warranty)continue;
    if($q && stripos($p->post_title.' '.$p->post_content.' '.bcl_meta($p,'fixes').' '.bcl_meta($p,'category').' '.get_the_author_meta('display_name',$p->post_author),$q)===false)continue;
    $each=bcl_quote($p,max(1,$items))['each'];
    if($budget && $each>$budget)continue;
    if(!$valid_date && $window && !in_array($window,(array)bcl_meta($p,'windows'),true))continue;
    if($valid_date && ($window?!bcl_available($p,$date,$window):!bcl_free_windows($p,$date)))continue;
    [$score,$count]=bcl_rating($p->ID);
    if($rating && (float)$score<$rating)continue;
    $list[]=['p'=>$p,'score'=>(float)$score,'count'=>$count,'each'=>$each];
}
usort($list,fn($a,$b)=>match($sort){
    'price'=>$a['each']<=>$b['each'],
    'rating'=>$b['score']<=>$a['score'],
    'warranty'=>(int)bcl_meta($b['p'],'warranty')<=>(int)bcl_meta($a['p'],'warranty'),
    'new'=>$b['p']->ID<=>$a['p']->ID,
    default=>($b['score']*log(2+$b['count']))<=>($a['score']*log(2+$a['count']))
});
if($home)$list=array_slice($list,0,8);
$context=array_filter(['date'=>$valid_date?$date:'','window'=>$window,'items'=>$items?:'','mode'=>$mode]);
$params=compact('area','date','window','category','mode','q','sort')+['items'=>$items?:'','include'=>$includes,'instant'=>$instant?'1':'',
    'budget'=>$budget?:'','rating'=>$rating?:'','warranty'=>$warranty?:''];
if($params['sort']==='recommended')$params['sort']='';
$filter_count=count(array_filter([$includes,$instant,$q,$budget,$rating,$warranty,$params['sort']]));

function bct_finder($vals,$home){
    [$area,$date,$window,$items,$category]=$vals;
    ?>
<form class="finder <?=$home?'':'compact'?>" action="<?=esc_url(bcl_url('repairs'))?>" role="search" aria-label="Find a repair technician">
    <label class="f-cat"><span><?=bct_icon('wrench',16)?>What needs fixing?</span>
        <select name="category"><option value="">Any device</option><?php foreach(BCL_CATEGORIES as $c=>$i):?><option <?php selected($c,$category)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
    <label class="f-date"><span><?=bct_icon('calendar-days',16)?>Date</span><input type="date" name="date" min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(bcl_today()->modify('+'.BCL_HORIZON.' days')->format('Y-m-d'))?>" value="<?=esc_attr($date)?>"></label>
    <label class="f-window"><span><?=bct_icon('clock',16)?>Time</span>
        <select name="window"><option value="">Any time</option><?php foreach(BCL_WINDOWS as $w=>[$h,$label]):?><option value="<?=esc_attr($w)?>" <?php selected($w,$window)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
    <label class="f-items"><span><?=bct_icon('layers',16)?>Devices</span>
        <select name="items"><option value="">Any</option><?php for($n=1;$n<=BCL_MAX_ITEMS;$n++):?><option value="<?=$n?>" <?php selected($n,$items)?>><?=$n?> device<?=$n>1?'s':''?></option><?php endfor?></select></label>
    <label class="f-area"><span><?=bct_icon('map-pin',16)?>Neighborhood</span>
        <select name="area"><option value="">All of Austin</option><?php foreach(BCL_AREAS as $a):?><option <?php selected($a,$area)?>><?=esc_html($a)?></option><?php endforeach?></select></label>
    <button class="btn go"><?=bct_icon('search',19)?><span>Find techs</span></button>
</form>
<?php }

if($home):
$prices=array_map(fn($p)=>(float)bcl_meta($p,'price'),$all);
$from=$prices?min($prices):0;
?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <p class="eyebrow"><span class="live" aria-hidden="true"></span>Local repair technicians across Austin</p>
        <h1>Get your <span class="swap" aria-live="off"><span data-words='["cracked phone","slow laptop","leaky washer","drifting controller","e-bike","espresso machine"]'>cracked phone</span></span> fixed by a local tech</h1>
        <p class="lede">Book independent repair technicians who come to you, pick up and return, or fix it at their bench while you wait. See the price per device and the warranty before you book.</p>
        <ul class="hero-proof" aria-label="Why Benchcall">
            <li><?=bct_icon('shield-check',17)?>Repair warranty on every listing</li>
            <li><?=bct_icon('circle-check',17)?>You confirm the fix before the job closes</li>
            <li><?=bct_icon('lock',17)?>Your address stays private until you book</li>
        </ul>
    </div>
    <div class="scene" aria-hidden="true">
    <svg viewBox="0 0 560 470" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <g class="map">
            <rect x="18" y="26" width="404" height="318" rx="24" fill="#fff" stroke="#13233F" stroke-width="3"/>
            <path class="park" d="M44 64h94c18 0 26 12 26 28v34c0 14-10 22-24 22H70c-14 0-26-10-26-24Z" fill="#D6EBDD"/>
            <path class="river" d="M226 30c-10 44 40 70 30 112s-56 58-40 104 60 44 66 98" stroke="#BFD9F2" stroke-width="16"/>
            <g stroke="#E6DFD1" stroke-width="7">
                <path d="M20 200h400M20 262h400M90 30v312M330 30v312M180 30v312M390 150h30M20 128h150"/>
            </g>
            <path id="hero-route" class="route" d="M72 296C140 296 132 214 206 210S300 132 372 96" stroke="#FF6B2C" stroke-width="5" stroke-dasharray="1 13"/>
            <g class="pin-bench"><circle cx="72" cy="296" r="15" fill="#13233F"/><path d="m72 287 6.5 3.7v7.6L72 302l-6.5-3.7v-7.6Z" fill="#FFD23F"/></g>
            <g class="pin-home"><g transform="translate(372 96)"><g class="drop">
                <path d="M0 0S-20-19-20-34a20 20 0 0 1 40 0C20-19 0 0 0 0Z" fill="#FF6B2C" stroke="#13233F" stroke-width="3"/>
                <path d="M-8-31l8-7 8 7v9H-8Z" fill="#fff" stroke="#13233F" stroke-width="2.5"/>
            </g></g></g>
            <g class="van">
                <g transform="translate(-20 -15)">
                    <rect x="0" y="4" width="40" height="20" rx="5" fill="#FFD23F" stroke="#13233F" stroke-width="3"/>
                    <path d="M26 4h6l8 9v6" fill="#BFD9F2" stroke="#13233F" stroke-width="3"/>
                    <circle cx="10" cy="25" r="5" fill="#13233F"/><circle cx="31" cy="25" r="5" fill="#13233F"/>
                    <path d="M8 14h12" stroke="#13233F" stroke-width="3"/>
                </g>
                <animateMotion dur="7s" repeatCount="indefinite" keyPoints="0;1;1" keyTimes="0;.62;1" calcMode="linear"><mpath href="#hero-route"/></animateMotion>
            </g>
            <g class="eta"><rect x="232" y="34" width="124" height="34" rx="17" fill="#13233F"/><circle cx="252" cy="51" r="5" fill="#3DDC97" class="eta-dot"/><text x="264" y="56" class="t-mono">ON THE WAY</text></g>
        </g>
        <g class="gear"><g transform="translate(486 58)"><g class="spin">
            <circle r="24" stroke="#13233F" stroke-width="11" stroke-dasharray="7.5 5.07"/>
            <circle r="18" fill="#FFD23F" stroke="#13233F" stroke-width="3"/><circle r="6" fill="#F6F2EA" stroke="#13233F" stroke-width="3"/>
        </g></g></g>
        <g class="phone"><g transform="translate(404 150) rotate(6)">
            <rect width="132" height="256" rx="24" fill="#13233F"/>
            <rect x="9" y="12" width="114" height="232" rx="16" fill="#22385E"/>
            <rect x="50" y="20" width="32" height="7" rx="3.5" fill="#13233F"/>
            <g class="cracks" stroke="#F6F2EA" stroke-width="2.4">
                <path pathLength="1" d="M30 70l22 26 -8 20 26 22 -4 30 20 18"/>
                <path pathLength="1" d="M52 96l30-10 18-24"/>
                <path pathLength="1" d="M70 138l-34 12-8 26"/>
                <path pathLength="1" d="M66 168l26 6 14 30"/>
            </g>
            <g class="fixed"><circle cx="66" cy="128" r="30" fill="#3DDC97"/><path d="m52 128 10 10 18-20" stroke="#13233F" stroke-width="6"/></g>
            <rect class="scan" x="9" y="12" width="114" height="22" fill="#FFD23F" opacity=".35"/>
        </g></g>
        <g class="driver"><g transform="translate(372 420) rotate(-38)"><g class="twist">
            <rect x="-9" y="-58" width="18" height="44" rx="8" fill="#FF6B2C" stroke="#13233F" stroke-width="3"/>
            <path d="M-4-48v24M4-48v24" stroke="#13233F" stroke-width="2"/>
            <path d="M0-14v40" stroke="#13233F" stroke-width="5"/><path d="M-4 26h8l-4 9Z" fill="#13233F"/>
        </g></g></g>
        <g class="ticket"><g transform="translate(36 312) rotate(-5)">
            <path d="M0 0h168v28a10 10 0 0 0 0 20v28H0V48a10 10 0 0 0 0-20Z" fill="#FFD23F" stroke="#13233F" stroke-width="3"/>
            <path d="M118 6v64" stroke="#13233F" stroke-width="2" stroke-dasharray="4 5"/>
            <?php if($prices):?>
            <text class="t-small" x="14" y="28">REPAIRS FROM</text>
            <text class="t-big" x="14" y="60" id="hero-price"><?=esc_html(bcl_money($from))?></text>
            <text class="t-small" x="128" y="44">/DEV</text>
            <?php else:?>
            <text class="t-small" x="14" y="28">LOCAL REPAIR</text>
            <text class="t-big" x="14" y="60">Austin</text>
            <text class="t-small" x="132" y="44">TX</text>
            <?php endif?>
        </g></g>
        <g class="sparks" fill="#FFD23F" stroke="#13233F" stroke-width="2">
            <path d="M392 130l3 8 8 3-8 3-3 8-3-8-8-3 8-3Z"/><path d="M540 186l2 6 6 2-6 2-2 6-2-6-6-2 6-2Z"/><path d="M352 404l2 6 6 2-6 2-2 6-2-6-6-2 6-2Z"/>
        </g>
    </svg>
    </div>
    <?php bct_finder([$area,$date,$window,$items,$category],true)?>
</div>
</section>
<?php
$counts=array_count_values(array_map(fn($p)=>bcl_meta($p,'category'),$all));
$chips=array_filter(BCL_CATEGORIES,fn($c)=>!empty($counts[$c]),ARRAY_FILTER_USE_KEY);
if($chips):?>
<nav class="marquee" aria-label="Browse by device"><div class="marquee-track">
    <?php for($loop=0;$loop<2;$loop++):?><ul <?=$loop?'aria-hidden="true" class="dupe"':''?>><?php foreach($chips as $c=>$icon):?><li><a class="chip" href="<?=esc_url(bcl_url('repairs',['category'=>$c]))?>" <?=$loop?'tabindex="-1"':''?>><?=bct_icon($icon,17)?><?=esc_html($c)?><span><?=(int)$counts[$c]?></span></a></li><?php endforeach?></ul><?php endfor?>
</div></nav>
<?php endif?>
<?php elseif(!$saved):?>
<section class="lookup"><div class="wrap">
    <p class="eyebrow"><?=bct_icon('map-pin',15)?><?=esc_html($area?:'Austin, TX')?></p>
    <h1><?=esc_html(($category?$category.' repair':'Repair technicians').($area?' in '.$area:' in Austin'))?></h1>
    <?php bct_finder([$area,$date,$window,$items,$category],false)?>
</div></section>
<?php endif?>

<section class="wrap directory <?=$saved?'saved-list':''?>">
<div class="toolbar">
    <<?=$saved?'h1':'h2'?> class="results-title"><?php
        if($saved)echo 'Saved repairs';
        elseif($home)echo 'Featured repairs in Austin';
        else echo count($list).' listing'.(count($list)===1?'':'s').($valid_date?' open '.esc_html(bct_day($date,'D, M j')).($window?' in the '.esc_html(strtolower($window)):''):'').($items?', '.$items.' device'.($items>1?'s':''):'');
    ?></<?=$saved?'h1':'h2'?>>
    <?php if($saved):?><small class="muted">Saved on this device</small>
    <?php elseif(!$home):?>
    <button class="pill" id="open-filters" type="button" aria-haspopup="dialog"><?=bct_icon('sliders-horizontal',17)?>Filters<?php if($filter_count):?><span class="count"><?=$filter_count?></span><?php endif?></button>
    <?php else:?><a class="text-link" href="<?=esc_url(bcl_url('repairs'))?>">See all repairs<?=bct_icon('arrow-right',16)?></a><?php endif?>
</div>
<?php if(!$home && !$saved):?>
<div class="mode-tabs" role="list">
    <a role="listitem" class="chip <?=$mode===''?'on':''?>" href="<?=esc_url(bcl_url('repairs',array_merge($params,['mode'=>''])))?>">Any way</a>
    <?php foreach(BCL_MODES as $m=>$icon):?><a role="listitem" class="chip <?=$mode===$m?'on':''?>" href="<?=esc_url(bcl_url('repairs',array_merge($params,['mode'=>$m])))?>" <?=$mode===$m?'aria-current="true"':''?>><?=bct_icon($icon,16)?><?=esc_html($m)?></a><?php endforeach?>
</div>
<?php
$chips=[];
foreach($includes as $d)$chips['include:'.$d]=$d;
if($instant)$chips['instant']='Instant book';
if($q)$chips['q']='“'.$q.'”';
if($budget)$chips['budget']='Up to '.bcl_money($budget).' per device';
if($rating)$chips['rating']=$rating.'+ stars';
if($warranty)$chips['warranty']=$warranty.'+ day warranty';
if($params['sort'])$chips['sort']=['price'=>'Lowest price','rating'=>'Highest rated','warranty'=>'Longest warranty','new'=>'Newest'][$sort]??'';
if($chips):?>
<div class="active-filters">
    <?php foreach($chips as $key=>$label){
        $next=$params;
        if(str_starts_with($key,'include:'))$next['include']=array_values(array_diff($includes,[substr($key,8)]));
        else $next[$key]='';
        echo '<a class="chip removable" href="'.esc_url(bcl_url('repairs',$next)).'" aria-label="Remove filter: '.esc_attr($label).'">'.esc_html($label).bct_icon('x',14).'</a>';
    }?>
    <a class="text-link" href="<?=esc_url(bcl_url('repairs',['area'=>$area,'date'=>$date,'window'=>$window,'items'=>$items?:'','category'=>$category,'mode'=>$mode]))?>">Clear filters</a>
</div>
<?php endif; endif?>
<div class="cards <?=$home?'rail':''?>">
<?php foreach($list as $i=>$e)bct_card($e['p'],$i,$context); ?>
</div>
<?php if(!$list || $saved):?>
<div class="empty" <?=$saved?'hidden':''?>>
    <?=bct_icon('tool-case',40)?>
    <h2><?=$saved?'Nothing saved yet':($all?'No technicians match that search':'No repairs listed yet')?></h2>
    <p><?=$saved?'Tap the heart on a listing to keep it here while you compare.':(!$all?'Technicians can publish their services after a moderator reviews them.':($valid_date?'Try another day or time window. Evenings and Saturdays fill first.':'Try another device or neighborhood, or clear the filters.'))?></p>
    <?php if(!$all && !$saved):?><a class="btn" href="<?=esc_url(bcl_url('fix-with-us'))?>">List your repair services</a>
    <?php else:?><a class="btn" href="<?=esc_url(bcl_url('repairs'))?>">Browse all repairs</a><?php endif?>
</div>
<?php endif?>
<?php if(!$home && !$saved):?>
<p class="muted fine-print"><?=bct_icon('info',15)?>Prices are per device. A callout fee is added once per job for at-home visits and pickups. Each listing says whether parts are included.</p>
<dialog id="filters" class="sheet" aria-labelledby="filters-title">
<form action="<?=esc_url(bcl_url('repairs'))?>">
    <?php foreach(['area','date','window','mode','category'] as $key):?><input type="hidden" name="<?=$key?>" value="<?=esc_attr($params[$key])?>"><?php endforeach?>
    <input type="hidden" name="items" value="<?=esc_attr($params['items'])?>">
    <div class="sheet-head"><h2 id="filters-title">Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=bct_icon('x',22)?></button></div>
    <div class="sheet-body">
    <div class="pair">
        <label>Highest price per device<input type="number" name="budget" min="10" step="5" placeholder="Any price" value="<?=$budget?esc_attr($budget):''?>"></label>
        <label>Minimum rating<select name="rating"><option value="">Any rating</option><?php foreach([4.5,4.8,4.9] as $n):?><option value="<?=$n?>" <?php selected($rating,$n)?>><?=$n?> stars or more</option><?php endforeach?></select></label>
        <label>Repair warranty<select name="warranty"><option value="">Any warranty</option><?php foreach(BCL_WARRANTIES as $n):?><option value="<?=$n?>" <?php selected($warranty,$n)?>><?=$n?> days or more</option><?php endforeach?></select></label>
        <label>Sort by<select name="sort"><?php foreach(['recommended'=>'Recommended','price'=>'Lowest price per device','rating'=>'Highest rated','warranty'=>'Longest warranty','new'=>'Newest'] as $v=>$t):?><option value="<?=$v?>" <?php selected($sort,$v)?>><?=$t?></option><?php endforeach?></select></label>
    </div>
    <fieldset><legend>Included</legend><div class="checks">
        <?php foreach(BCL_INCLUDES as $d=>$icon):?><label class="check"><input type="checkbox" name="include[]" value="<?=esc_attr($d)?>" <?php checked(in_array($d,$includes,true))?>><span><?=bct_icon($icon,16)?><?=esc_html($d)?></span></label><?php endforeach?>
    </div></fieldset>
    <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked($instant)?>><span>Instant book only</span><small>Book open time windows without waiting for the technician to accept.</small></label>
    <label>Keyword<input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="For example, battery, HDMI, Pixel, dryer"></label>
    </div>
    <div class="sheet-foot"><a class="text-link" href="<?=esc_url(bcl_url('repairs'))?>">Reset all</a><button class="btn go">Show listings</button></div>
</form>
</dialog>
<?php endif?>
</section>

<?php if($home):
$by_mode=[];
foreach($all as $p)foreach((array)bcl_meta($p,'modes') as $m)$by_mode[$m]=($by_mode[$m]??0)+1;
$blurbs=['At your place'=>'The technician fixes it at your home or office.','Pickup & return'=>'They collect it, fix it at the bench and bring it back.','Drop-off at the bench'=>'Bring it in. Many fixes are done while you wait.','Video diagnosis'=>'A quick video call to find the fault before anyone travels.'];
$cat_prices=bcl_category_prices();
$top=max(array_map(fn($v)=>max($v),$cat_prices?:[[1]]));
?>
<section class="wrap section modes" aria-labelledby="modes-title">
    <h2 id="modes-title">Four ways to get it fixed</h2>
    <div class="mode-grid" data-reveal>
    <?php foreach(BCL_MODES as $m=>$icon):?>
        <a href="<?=esc_url(bcl_url('repairs',['mode'=>$m]))?>"><span class="m-icon"><?=bct_icon($icon,28)?></span><b><?=esc_html($m)?></b><span><?=esc_html($blurbs[$m])?></span><small><?=(int)($by_mode[$m]??0)?> listing<?=($by_mode[$m]??0)===1?'':'s'?><?=bct_icon('arrow-right',15)?></small></a>
    <?php endforeach?>
    </div>
</section>
<?php if($cat_prices):?>
<section class="index-band" aria-labelledby="index-title"><div class="wrap index-grid">
    <div>
        <p class="eyebrow light"><?=bct_icon('activity',16)?>Repair price index</p>
        <h2 id="index-title">Know the going rate before you book</h2>
        <p>Every listing shows its price per device. Here’s where those prices sit today, from the cheapest to the priciest technician in each category, with the median marked.</p>
        <a class="btn volt" href="<?=esc_url(bcl_url('pricing'))?>">See the full price index</a>
    </div>
    <ul class="ranges" data-reveal>
    <?php foreach(BCL_CATEGORIES as $c=>$icon):$v=$cat_prices[$c]??[];if(!$v)continue;$lo=min($v);$hi=max($v);$md=bcl_median($v);?>
        <li><span class="r-name"><?=bct_icon($icon,17)?><?=esc_html($c)?></span>
            <span class="r-track"><i style="--a:<?=round($lo/$top*100,1)?>%;--b:<?=round(max($hi-$lo,$top*.012)/$top*100,1)?>%"></i><em style="--m:<?=round($md/$top*100,1)?>%" title="Median"></em></span>
            <b><?=esc_html(bcl_money(round($md)))?></b></li>
    <?php endforeach?>
    </ul>
</div></section>
<?php endif?>
<section class="wrap section" aria-labelledby="steps-title">
    <h2 id="steps-title">From broken to fixed in three steps</h2>
    <ol class="steps" data-reveal>
        <li><span class="num">1</span><?=bct_icon('search',26)?><h3>Pick a tech and a time</h3><p>Filter by device, time window, neighborhood and warranty. Every result is free at that time, and the total is shown up front.</p></li>
        <li><span class="num">2</span><?=bct_icon('wrench',26)?><h3>They fix it</h3><p>At your place, at their bench or by pickup. Not sure what’s wrong? Ask for a quote or a video diagnosis first.</p></li>
        <li><span class="num">3</span><?=bct_icon('circle-check',26)?><h3>Confirm it works</h3><p>Your warranty starts when you confirm the fix. Still faulty? Say so, and the job stays open.</p></li>
    </ol>
</section>
<section class="promise" aria-labelledby="promise-title"><div class="wrap">
    <h2 id="promise-title">Every Benchcall booking comes with</h2>
    <ul class="promise-grid" data-reveal>
        <li><?=bct_icon('shield-check',28)?><b>A written repair warranty</b><span>30 to 365 days, stated on the listing and saved in your job.</span></li>
        <li><?=bct_icon('circle-check',28)?><b>You sign off the fix</b><span>The job only closes when you confirm the device works.</span></li>
        <li><?=bct_icon('lock',28)?><b>A private address</b><span>Shared with the technician only after they accept.</span></li>
        <li><?=bct_icon('badge-check',28)?><b>Moderated listings</b><span>Every listing and review is checked before it goes live.</span></li>
    </ul>
</div></section>
<section class="tech-band" aria-labelledby="tech-title"><div class="wrap tech-grid">
    <div class="photo-frame"><img src="<?=esc_url(bct_asset('bench.webp'))?>" width="1200" height="800" alt="A technician soldering a circuit board under a magnifier" loading="lazy"><span class="frame-tag">Bench #<?=count($all)?:1?> · Austin</span></div>
    <div>
        <p class="eyebrow"><?=bct_icon('tool-case',16)?>For technicians</p>
        <h2 id="tech-title">Your skills. Your prices. Your hours.</h2>
        <p>List the repairs you’re good at, the neighborhoods you cover and the windows you’re free. Accept the jobs you want, send quotes for the rest, and get paid directly. No commission in this version.</p>
        <a class="btn go" href="<?=esc_url(bcl_url('fix-with-us'))?>">Estimate your earnings</a>
    </div>
</div></section>
<section class="wrap section" aria-labelledby="reviews-title">
    <div class="toolbar"><h2 id="reviews-title">What customers say</h2><a class="text-link" href="<?=esc_url(bcl_url('reviews'))?>">All reviews<?=bct_icon('arrow-right',16)?></a></div>
    <?php bct_reviews_list(0,3)?>
</section>
<section class="wrap section guides" aria-labelledby="guides-title">
    <h2 id="guides-title">Before you book</h2>
    <div class="guide-links" data-reveal>
        <a href="<?=esc_url(bcl_url('pricing'))?>"><?=bct_icon('receipt',24)?><b>How much does a repair cost in Austin?</b><span>Low, median and high prices per device, callout fees and warranties.</span></a>
        <a href="<?=esc_url(bcl_url('compare'))?>"><?=bct_icon('scale',24)?><b>Local tech, brand service, mail-in or DIY?</b><span>Cost, turnaround, warranty and data safety, side by side.</span></a>
        <a href="<?=esc_url(bcl_url('how-it-works'))?>"><?=bct_icon('shield-check',24)?><b>How Benchcall works</b><span>Requests, quotes, confirming the fix, warranty and payment.</span></a>
    </div>
</section>
<?php endif?>
