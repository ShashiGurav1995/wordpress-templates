<?php
defined('ABSPATH') || exit;
$home=is_front_page();
$saved=is_page('saved');
$area=pkn_query('area');
if(!isset(PKN_AREAS[$area]))$area='';
$date=pkn_query('date');
$start=pkn_query('start');
$hours=max(1,min(PKN_MAX_HOURS,absint(pkn_query('hours','2'))));
$connector=pkn_query('connector');
if(!isset(PKN_CONNECTORS[$connector]))$connector='';
$level=pkn_query('level');
if(!in_array($level,PKN_LEVELS,true))$level='';
$access=pkn_query('access');
if(!in_array($access,PKN_ACCESS,true))$access='';
$amenities=pkn_query_list('amenity',array_keys(PKN_AMENITIES));
$instant=pkn_query('instant')==='1';
$q=pkn_query('q');
$budget=(float)pkn_query('budget');
$min_kw=(float)pkn_query('min_kw');
$rating=(float)pkn_query('rating');
$sort=pkn_query('sort','recommended');
$valid_date=(bool)pkn_date($date);
$has_time=$valid_date && $start!=='' && ctype_digit($start);
$list=[];
foreach(pkn_posts('charger') as $p){
    if($area && pkn_meta($p,'area')!==$area)continue;
    if($connector && !in_array($connector,(array)pkn_meta($p,'connectors'),true))continue;
    if($level && pkn_meta($p,'level')!==$level)continue;
    if($access && pkn_meta($p,'access')!==$access)continue;
    if($instant && !pkn_meta($p,'instant'))continue;
    if($amenities && array_diff($amenities,(array)pkn_meta($p,'amenities')))continue;
    if($q && stripos($p->post_title.' '.$p->post_content.' '.pkn_meta($p,'area'),$q)===false)continue;
    if($budget && (float)pkn_meta($p,'rate')>$budget)continue;
    if($min_kw && (float)pkn_meta($p,'kw')<$min_kw)continue;
    if($has_time && !pkn_available($p,$date,(int)$start,$hours))continue;
    if($valid_date && !$has_time && !pkn_open_hours($p,$date))continue;
    [$score,$count]=pkn_rating($p->ID);
    if($rating && (float)$score<$rating)continue;
    $list[]=['p'=>$p,'score'=>(float)$score,'count'=>$count];
}
usort($list,fn($a,$b)=>match($sort){
    'price'=>(float)pkn_meta($a['p'],'rate')<=>(float)pkn_meta($b['p'],'rate'),
    'power'=>(float)pkn_meta($b['p'],'kw')<=>(float)pkn_meta($a['p'],'kw'),
    'rating'=>$b['score']<=>$a['score'],
    'new'=>$b['p']->ID<=>$a['p']->ID,
    default=>($b['score']*log(2+$b['count']))<=>($a['score']*log(2+$a['count']))
});
if($home)$list=array_slice($list,0,8);
$context=array_filter(['connector'=>$connector,'date'=>$valid_date?$date:'','start'=>$has_time?$start:'','hours'=>$has_time?$hours:'']);
$params=compact('area','date','start','connector','level','access','q','sort')+['hours'=>$hours===2?'':$hours,'amenity'=>$amenities,'instant'=>$instant?'1':'',
    'budget'=>$budget?:'','min_kw'=>$min_kw?:'','rating'=>$rating?:''];
if($params['sort']==='recommended')$params['sort']='';
$filter_count=count(array_filter([$level,$access,$amenities,$instant,$q,$budget,$min_kw,$rating,$params['sort']]));
$today=wp_date('Y-m-d');
$points=array_map(fn($e)=>['id'=>$e['p']->ID,'lat'=>(float)pkn_meta($e['p'],'lat'),'lng'=>(float)pkn_meta($e['p'],'lng'),
    'price'=>pkn_money(pkn_meta($e['p'],'rate')),'title'=>$e['p']->post_title,'url'=>add_query_arg(urlencode_deep($context),get_permalink($e['p']))],$list);

function pkt_finder($vals,$home){
    [$area,$date,$start,$hours,$connector]=$vals;
    ?>
<form class="finder <?=$home?'':'compact'?>" action="<?=esc_url(pkn_url('chargers'))?>" role="search" aria-label="Find a charger">
    <label class="f-area"><span><?=pkt_icon('map-pin',16)?>Neighborhood</span>
        <select name="area"><option value="">All of Portland</option><?php foreach(array_keys(PKN_AREAS) as $a):?><option <?php selected($a,$area)?>><?=esc_html($a)?></option><?php endforeach?></select></label>
    <label class="f-date"><span><?=pkt_icon('calendar-days',16)?>Date</span><input type="date" name="date" min="<?=esc_attr(wp_date('Y-m-d'))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.PKN_HORIZON.' days')))?>" value="<?=esc_attr($date)?>"></label>
    <label class="f-start"><span><?=pkt_icon('clock',16)?>From</span>
        <select name="start"><option value="">Any time</option><?php for($h=6;$h<24;$h++):?><option value="<?=$h?>" <?php selected((string)$h,$start)?>><?=esc_html(pkn_hour_label($h))?></option><?php endfor?></select></label>
    <label class="f-hours"><span><?=pkt_icon('timer',16)?>For</span>
        <select name="hours"><?php for($h=1;$h<=PKN_MAX_HOURS;$h++):?><option value="<?=$h?>" <?php selected($h,$hours)?>><?=$h?> hour<?=$h>1?'s':''?></option><?php endfor?></select></label>
    <label class="f-plug"><span><?=pkt_icon('plug-zap',16)?>Connector</span>
        <select name="connector"><option value="">Any connector</option><?php foreach(PKN_CONNECTORS as $k=>$label):?><option value="<?=esc_attr($k)?>" <?php selected($k,$connector)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
    <button class="btn charge"><?=pkt_icon('search',19)?>Search</button>
</form>
<?php }

if($home):?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <h1>Plug in at a neighbor’s.</h1>
        <p class="lede">Book driveway, garage and small-business EV chargers across Portland by the hour. Hosts set the price. You see the total before you ask.</p>
    </div>
    <div class="scene" aria-hidden="true">
    <svg viewBox="0 0 560 400" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <g class="rain" stroke="#8FA8B2" stroke-width="2">
            <?php foreach([[40,10],[120,40],[260,0],[330,30],[420,10],[500,45],[200,60],[460,90],[80,100]] as $n=>[$x,$y]):?><path style="--d:<?=$n*0.37?>s" d="M<?=$x?> <?=$y?>l-8 22"/><?php endforeach?>
        </g>
        <path d="M20 352h520" stroke="#15232B" stroke-width="3"/>
        <rect x="24" y="70" width="200" height="282" fill="#24513F"/>
        <path d="M24 70l100-48 100 48" fill="#1A3D30"/>
        <g stroke="#2F6650" stroke-width="2"><?php for($y=96;$y<350;$y+=24):?><path d="M24 <?=$y?>h200"/><?php endfor?></g>
        <rect x="46" y="112" width="58" height="74" rx="4" fill="#F4C042" opacity=".9"/><path d="M75 112v74M46 149h58" stroke="#24513F" stroke-width="4"/>
        <rect class="box" x="140" y="168" width="58" height="88" rx="12" fill="#F2F5F1" stroke="#15232B" stroke-width="3"/>
        <rect x="153" y="184" width="32" height="16" rx="4" fill="#15232B"/>
        <circle class="led" cx="169" cy="222" r="7"/>
        <path class="cable" pathLength="1" d="M169 256c0 60 14 92 70 92 68 0 76-36 92-82" stroke="#15232B" stroke-width="7"/>
        <path class="flow" pathLength="1" d="M169 256c0 60 14 92 70 92 68 0 76-36 92-82" stroke="#F4C042" stroke-width="3"/>
        <g class="plug"><rect x="318" y="240" width="22" height="30" rx="7" fill="#15232B" transform="rotate(20 329 255)"/></g>
        <circle class="spark" cx="334" cy="256" r="16" stroke="#F4C042" stroke-width="3"/>
        <path class="car" d="M300 314v-38c0-12 6-22 18-26l40-12 30-34c8-8 18-12 30-12h62c14 0 26 8 32 20l18 40c8 4 12 12 12 22v40c0 8-6 12-12 12H312c-8 0-12-4-12-12Z" fill="#DDE7E1" stroke="#15232B" stroke-width="3.5"/>
        <path d="M398 238l24-28c4-4 8-6 14-6h26v34Zm76 0v-34h18c8 0 14 4 18 12l10 22Z" fill="#15232B" opacity=".85"/>
        <circle cx="352" cy="330" r="28" fill="#15232B"/><circle cx="352" cy="330" r="11" fill="#DDE7E1"/>
        <circle cx="494" cy="330" r="28" fill="#15232B"/><circle cx="494" cy="330" r="11" fill="#DDE7E1"/>
        <g class="battery">
            <rect x="380" y="34" width="136" height="54" rx="10" fill="#F2F5F1" stroke="#15232B" stroke-width="3.5"/>
            <rect x="516" y="50" width="9" height="22" rx="3" fill="#15232B"/>
            <?php for($c=0;$c<5;$c++):?><rect class="cell" style="--c:<?=$c?>" x="<?=390+$c*25?>" y="44" width="19" height="34" rx="4"/><?php endfor?>
        </g>
        <text class="kwh" x="448" y="122" text-anchor="middle">+<tspan id="kwh">0.0</tspan> kWh</text>
        <text class="kwh-note" x="448" y="144" text-anchor="middle">one hour at 7.2 kW</text>
    </svg>
    </div>
    <?php pkt_finder([$area,$date,$start,$hours,$connector],true)?>
</div>
</section>
<nav class="wrap quick" aria-label="Popular searches">
    <?php foreach(PKN_CONNECTORS as $k=>$label):?><a class="chip" href="<?=esc_url(pkn_url('chargers',['connector'=>$k]))?>"><?=pkt_icon('plug-zap',16)?><?=esc_html($label)?></a><?php endforeach?>
    <a class="chip" href="<?=esc_url(pkn_url('chargers',['level'=>'DC fast']))?>"><?=pkt_icon('gauge',16)?>DC fast</a>
    <a class="chip" href="<?=esc_url(pkn_url('chargers',['instant'=>'1']))?>"><?=pkt_icon('zap',16)?>Instant booking</a>
    <a class="chip" href="<?=esc_url(pkn_url('chargers',['amenity'=>['Covered']]))?>"><?=pkt_icon('umbrella',16)?>Covered</a>
    <a class="chip" href="<?=esc_url(pkn_url('chargers',['amenity'=>['Solar powered']]))?>"><?=pkt_icon('sun',16)?>Solar powered</a>
</nav>
<?php elseif(!$saved):?>
<section class="lookup"><div class="wrap">
    <h1><?=esc_html(($level?:'EV').' chargers '.($area?'in '.$area:'in Portland'))?></h1>
    <?php pkt_finder([$area,$date,$start,$hours,$connector],false)?>
</div></section>
<?php endif?>

<section class="wrap directory <?=$saved?'saved-list':''?> <?=!$home && !$saved?'with-map':''?>">
<div class="results">
<div class="toolbar">
    <<?=$saved?'h1':'h2'?> class="results-title"><?php
        if($saved)echo 'Saved chargers';
        elseif($home)echo 'Top-rated chargers to book';
        else echo count($list).' charger'.(count($list)===1?'':'s').($has_time?' free '.esc_html(wp_date('M j',strtotime($date))).', '.esc_html(pkn_hour_label((int)$start)).' to '.esc_html(pkn_hour_label((int)$start+$hours)):($valid_date?' with free hours on '.esc_html(wp_date('M j',strtotime($date))):''));
    ?></<?=$saved?'h1':'h2'?>>
    <?php if($saved):?><small>Saved on this device</small>
    <?php elseif(!$home):?>
    <div class="toolbar-actions">
        <button class="pill" id="open-filters" type="button" aria-haspopup="dialog"><?=pkt_icon('sliders-horizontal',17)?>Filters<?php if($filter_count):?><span class="count"><?=$filter_count?></span><?php endif?></button>
        <button class="pill only-mobile" id="toggle-map" type="button" aria-pressed="false"><?=pkt_icon('map',17)?>Map</button>
    </div>
    <?php else:?><a class="text-link" href="<?=esc_url(pkn_url('chargers'))?>">See all chargers</a><?php endif?>
</div>
<?php if(!$home && !$saved && $filter_count):?>
<div class="active-filters">
    <?php
    $chips=[];
    if($level)$chips['level']=$level;
    if($access)$chips['access']=$access;
    if($instant)$chips['instant']='Instant booking';
    foreach($amenities as $a)$chips['amenity:'.$a]=$a;
    if($q)$chips['q']='“'.$q.'”';
    if($budget)$chips['budget']='Up to '.pkn_money($budget).' an hour';
    if($min_kw)$chips['min_kw']=$min_kw.' kW or more';
    if($rating)$chips['rating']=$rating.'+ stars';
    if($params['sort'])$chips['sort']=['price'=>'Lowest price','power'=>'Most powerful','rating'=>'Highest rated','new'=>'Newest'][$sort]??'';
    foreach($chips as $key=>$label){
        $next=$params;
        if(str_starts_with($key,'amenity:'))$next['amenity']=array_values(array_diff($amenities,[substr($key,8)]));
        else $next[$key]='';
        echo '<a class="chip removable" href="'.esc_url(pkn_url('chargers',$next)).'" aria-label="Remove filter: '.esc_attr($label).'">'.esc_html($label).pkt_icon('x',14).'</a>';
    }
    ?>
    <a class="text-link" href="<?=esc_url(pkn_url('chargers',['area'=>$area,'date'=>$date,'start'=>$start,'hours'=>$params['hours'],'connector'=>$connector]))?>">Clear filters</a>
</div>
<?php endif?>
<div class="cards <?=$home?'rail':''?>" data-stagger>
<?php foreach($list as $i=>$e)pkt_card($e['p'],$i,$context); ?>
</div>
<?php if(!$list || $saved):?>
<div class="empty" <?=$saved?'hidden':''?>>
    <h2><?=$saved?'Nothing saved yet':'No chargers match that search'?></h2>
    <p><?=$saved?'Tap the heart on a charger to keep it here for next time.':($has_time?'Try another start time, fewer hours or a nearby neighborhood.':'Try a different connector or neighborhood, or clear the filters.')?></p>
    <a class="btn" href="<?=esc_url(pkn_url('chargers'))?>">Browse all chargers</a>
</div>
<?php endif?>
</div>
<?php if(!$home && !$saved):?>
<div class="map-panel" id="map-panel">
    <div id="map" class="map" data-points="<?=esc_attr(wp_json_encode($points))?>" role="region" aria-label="Map of chargers. Pins show approximate locations."></div>
    <p class="map-note"><?=pkt_icon('lock',14)?>Pins are approximate. Hosts share the exact address after they confirm.</p>
</div>
<dialog id="filters" class="sheet" aria-labelledby="filters-title">
<form action="<?=esc_url(pkn_url('chargers'))?>">
    <?php foreach(['area','date','start','connector'] as $key):?><input type="hidden" name="<?=$key?>" value="<?=esc_attr($params[$key])?>"><?php endforeach?>
    <input type="hidden" name="hours" value="<?=(int)$hours?>">
    <div class="sheet-head"><h2 id="filters-title">Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=pkt_icon('x',22)?></button></div>
    <div class="sheet-body">
    <fieldset><legend>Charging speed</legend><div class="segmented">
        <label><input type="radio" name="level" value="" <?php checked($level,'')?>><span>Any</span></label>
        <?php foreach(PKN_LEVELS as $l):?><label><input type="radio" name="level" value="<?=esc_attr($l)?>" <?php checked($level,$l)?>><span><?=esc_html($l)?></span></label><?php endforeach?>
    </div></fieldset>
    <fieldset><legend>Where you park</legend><div class="segmented wrap-ok">
        <label><input type="radio" name="access" value="" <?php checked($access,'')?>><span>Anywhere</span></label>
        <?php foreach(PKN_ACCESS as $a):?><label><input type="radio" name="access" value="<?=esc_attr($a)?>" <?php checked($access,$a)?>><span><?=esc_html($a)?></span></label><?php endforeach?>
    </div></fieldset>
    <div class="pair">
        <label>Highest price per hour<input type="number" name="budget" min="1" step="0.5" placeholder="Any price" value="<?=$budget?esc_attr($budget):''?>"></label>
        <label>Minimum power (kW)<input type="number" name="min_kw" min="1" step="0.1" placeholder="Any power" value="<?=$min_kw?esc_attr($min_kw):''?>"></label>
        <label>Minimum rating<select name="rating"><option value="">Any rating</option><?php foreach([4.5,4.8,4.9] as $n):?><option value="<?=$n?>" <?php selected($rating,$n)?>><?=$n?> stars or more</option><?php endforeach?></select></label>
        <label>Sort by<select name="sort"><?php foreach(['recommended'=>'Recommended','price'=>'Lowest price','power'=>'Most powerful','rating'=>'Highest rated','new'=>'Newest'] as $v=>$t):?><option value="<?=$v?>" <?php selected($sort,$v)?>><?=$t?></option><?php endforeach?></select></label>
    </div>
    <fieldset><legend>Amenities</legend><div class="checks">
        <?php foreach(PKN_AMENITIES as $a=>$icon):?><label class="check"><input type="checkbox" name="amenity[]" value="<?=esc_attr($a)?>" <?php checked(in_array($a,$amenities,true))?>><span><?=pkt_icon($icon,17)?><?=esc_html($a)?></span></label><?php endforeach?>
    </div></fieldset>
    <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked($instant)?>><span>Instant booking only</span><small>Book without waiting for the host to confirm.</small></label>
    <label>Keyword<input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="For example, park, garage, café"></label>
    </div>
    <div class="sheet-foot"><a class="text-link" href="<?=esc_url(pkn_url('chargers'))?>">Reset all</a><button class="btn">Show chargers</button></div>
</form>
</dialog>
<?php endif?>
</section>

<?php if($home):
$all=pkn_posts('charger');
$rates=array_map(fn($p)=>(float)pkn_meta($p,'rate'),array_filter($all,fn($p)=>pkn_meta($p,'level')==='Level 2'));
sort($rates);
$median=$rates?$rates[intdiv(count($rates),2)]:0;
?>
<section class="wrap steps-band" aria-labelledby="steps-title">
    <h2 id="steps-title">From search to charging in three steps</h2>
    <ol class="steps" data-reveal>
        <li><?=pkt_icon('search',26)?><h3>Find a free slot</h3><p>Filter by neighborhood, connector and the hours you need. Every result is free for the whole session.</p></li>
        <li><?=pkt_icon('message-circle',26)?><h3>Request or book instantly</h3><p>Send a request with your car and arrival time. Chargers marked Instant booking confirm straight away.</p></li>
        <li><?=pkt_icon('battery-charging',26)?><h3>Plug in and review</h3><p>The address appears once the host confirms. After your session, leave a review to help the next driver.</p></li>
    </ol>
    <a class="text-link" href="<?=esc_url(pkn_url('how-it-works'))?>">Read the booking guide</a>
</section>
<section class="host-band" aria-labelledby="host-title"><div class="wrap host-grid">
    <div>
        <h2 id="host-title">Your charger sits idle most of the day. Share it.</h2>
        <p>List a home or business charger, choose your hours and price, and approve every driver. The median Level 2 price on Plugkin is <?=esc_html(pkn_money($median))?> an hour.</p>
        <a class="btn amber" href="<?=esc_url(pkn_url('host'))?>">Estimate your earnings</a>
    </div>
    <img src="<?=esc_url(pkt_asset('plug.webp'))?>" width="960" height="640" alt="A J1772 charging plug connected to a car" loading="lazy">
</div></section>
<section class="wrap section" aria-labelledby="reviews-title">
    <div class="toolbar"><h2 id="reviews-title">What drivers say</h2><a class="text-link" href="<?=esc_url(pkn_url('reviews'))?>">All reviews</a></div>
    <?php pkt_reviews_list(0,3)?>
</section>
<section class="wrap section guides" aria-labelledby="guides-title">
    <h2 id="guides-title">Before you book</h2>
    <div class="guide-links">
        <a href="<?=esc_url(pkn_url('pricing'))?>"><?=pkt_icon('calculator',24)?><b>EV charging prices in Portland</b><span>Price per hour, per kWh and per 100 miles, side by side.</span></a>
        <a href="<?=esc_url(pkn_url('compare'))?>"><?=pkt_icon('gauge',24)?><b>Level 2 or DC fast?</b><span>How long each takes and which connector your car needs.</span></a>
        <a href="<?=esc_url(pkn_url('how-it-works'))?>"><?=pkt_icon('shield-check',24)?><b>How booking works</b><span>Payment, cancellations, addresses and moderation.</span></a>
    </div>
</section>
<?php endif?>
