<?php
defined('ABSPATH') || exit;
$home=is_front_page();
$saved=is_page('saved');
$area=slk_query('area');
if(!in_array($area,SLK_AREAS,true))$area='';
$date=slk_query('date');
$service=slk_query('service');
if(!isset(SLK_SERVICES[$service]))$service='';
$guests=max(0,min(SLK_MAX_GUESTS,absint(slk_query('guests'))));
$cuisine=slk_query('cuisine');
if(!in_array($cuisine,SLK_CUISINES,true))$cuisine='';
$format=slk_query('format');
if(!isset(SLK_FORMATS[$format]))$format='';
$diets=slk_query_list('diet',SLK_DIETS);
$includes=slk_query_list('include',array_keys(SLK_INCLUDES));
$instant=slk_query('instant')==='1';
$q=slk_query('q');
$budget=(float)slk_query('budget');
$rating=(float)slk_query('rating');
$sort=slk_query('sort','recommended');
$valid_date=(bool)slk_date($date);
$all=slk_posts('menu');
$list=[];
foreach($all as $p){
    if($area && !in_array($area,(array)slk_meta($p,'areas'),true))continue;
    if($cuisine && slk_meta($p,'cuisine')!==$cuisine)continue;
    if($format && slk_meta($p,'format')!==$format)continue;
    if($diets && array_diff($diets,(array)slk_meta($p,'diets')))continue;
    if($includes && array_diff($includes,(array)slk_meta($p,'includes')))continue;
    if($instant && !slk_meta($p,'instant'))continue;
    if($guests && $guests>(int)slk_meta($p,'max_guests'))continue;
    if($q && stripos($p->post_title.' '.$p->post_content.' '.slk_meta($p,'dishes').' '.slk_meta($p,'cuisine').' '.get_the_author_meta('display_name',$p->post_author),$q)===false)continue;
    $each=slk_quote($p,max(1,$guests))['each'];
    if($budget && $each>$budget)continue;
    if($valid_date && ($service?!slk_available($p,$date,$service):!slk_free_services($p,$date)))continue;
    [$score,$count]=slk_rating($p->ID);
    if($rating && (float)$score<$rating)continue;
    $list[]=['p'=>$p,'score'=>(float)$score,'count'=>$count,'each'=>$each];
}
usort($list,fn($a,$b)=>match($sort){
    'price'=>$a['each']<=>$b['each'],
    'rating'=>$b['score']<=>$a['score'],
    'new'=>$b['p']->ID<=>$a['p']->ID,
    default=>($b['score']*log(2+$b['count']))<=>($a['score']*log(2+$a['count']))
});
if($home)$list=array_slice($list,0,8);
$context=array_filter(['date'=>$valid_date?$date:'','service'=>$service,'guests'=>$guests?:'']);
$params=compact('area','date','service','cuisine','format','q','sort')+['guests'=>$guests?:'','diet'=>$diets,'include'=>$includes,'instant'=>$instant?'1':'',
    'budget'=>$budget?:'','rating'=>$rating?:''];
if($params['sort']==='recommended')$params['sort']='';
$filter_count=count(array_filter([$cuisine,$format,$diets,$includes,$instant,$q,$budget,$rating,$params['sort']]));

function slt_finder($vals,$home){
    [$area,$date,$service,$guests]=$vals;
    ?>
<form class="finder <?=$home?'':'compact'?>" action="<?=esc_url(slk_url('chefs'))?>" role="search" aria-label="Find a home chef">
    <label class="f-date"><span><?=slt_icon('calendar-days',16)?>Date</span><input type="date" name="date" min="<?=esc_attr(wp_date('Y-m-d',strtotime('+1 day')))?>" max="<?=esc_attr(wp_date('Y-m-d',strtotime('+'.SLK_HORIZON.' days')))?>" value="<?=esc_attr($date)?>"></label>
    <label class="f-meal"><span><?=slt_icon('clock',16)?>Meal</span>
        <select name="service"><option value="">Lunch or dinner</option><?php foreach(array_keys(SLK_SERVICES) as $s):?><option <?php selected($s,$service)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
    <label class="f-guests"><span><?=slt_icon('users',16)?>Guests</span>
        <select name="guests"><option value="">Any size</option><?php for($g=1;$g<=SLK_MAX_GUESTS;$g++):?><option value="<?=$g?>" <?php selected($g,$guests)?>><?=$g?> guest<?=$g>1?'s':''?></option><?php endfor?></select></label>
    <label class="f-area"><span><?=slt_icon('map-pin',16)?>Your neighborhood</span>
        <select name="area"><option value="">All of Chicago</option><?php foreach(SLK_AREAS as $a):?><option <?php selected($a,$area)?>><?=esc_html($a)?></option><?php endforeach?></select></label>
    <button class="btn go"><?=slt_icon('search',19)?><span>Find chefs</span></button>
</form>
<?php }

if($home):
$prices=array_map(fn($p)=>(float)slk_meta($p,'price'),$all);
$from=$prices?min($prices):0;
?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <p class="eyebrow"><?=slt_icon('sparkles',16)?>Home chefs across Chicago</p>
        <h1>A chef at your table for <span class="swap" aria-live="off"><span data-words='["date night","birthdays","Sunday supper","team dinners","the week ahead"]'>date night</span></span></h1>
        <p class="lede">Book independent home chefs for private dinners, family-style feasts, cooking classes and weekly meal prep. They shop, cook and serve in your kitchen. You see the total before you ask.</p>
    </div>
    <div class="scene" aria-hidden="true">
    <svg viewBox="0 0 560 440" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <circle class="sun" cx="300" cy="214" r="184" fill="#F1DDB8"/>
        <g class="lamp"><path d="M300 0v52" stroke="#241A15" stroke-width="3"/><path d="M266 82h68l-14-30h-40Z" fill="#B8452A" stroke="#241A15" stroke-width="3"/><circle class="bulb" cx="300" cy="88" r="7" fill="#FFF4D6" stroke="#241A15" stroke-width="2.5"/></g>
        <g class="candle"><circle class="glow" cx="104" cy="282" r="30" fill="#E9A83B"/><path class="flame" d="M104 296c-9-9-4-22 0-32 4 10 9 23 0 32Z" fill="#E9A83B" stroke="#241A15" stroke-width="2.5"/><rect x="92" y="296" width="24" height="44" rx="3" fill="#FBF7F0" stroke="#241A15" stroke-width="3"/></g>
        <g class="glass"><clipPath id="bowl"><path d="M452 252h40c0 28-8 42-20 42s-20-14-20-42Z"/></clipPath><rect class="wine" clip-path="url(#bowl)" x="450" y="252" width="44" height="44" fill="#7A2B3A"/><path d="M452 252h40c0 28-8 42-20 42s-20-14-20-42Zm20 42v38m-16 8h32" stroke="#241A15" stroke-width="3"/></g>
        <rect x="18" y="340" width="524" height="16" rx="4" fill="#FBF7F0" stroke="#241A15" stroke-width="3"/>
        <path d="M60 356h440" stroke="#B8452A" stroke-width="4" stroke-dasharray="2 10"/>
        <path d="M76 358v82M484 358v82" stroke="#241A15" stroke-width="12"/>
        <ellipse cx="290" cy="334" rx="124" ry="13" fill="#fff" stroke="#241A15" stroke-width="3"/>
        <g class="dish">
            <path d="M206 330c4-34 40-50 84-50s80 16 84 50Z" fill="#E9A83B" stroke="#241A15" stroke-width="3"/>
            <path d="M226 318c14-14 30-14 44-2s30 12 44 0 26-10 40 2M236 302c12-10 26-10 38 0s26 10 38 0 22-8 32 0" stroke="#B9791A" stroke-width="3"/>
            <circle cx="262" cy="296" r="7" fill="#B8452A"/><circle cx="318" cy="304" r="6" fill="#B8452A"/>
            <path d="M282 290l8-8 6 9M300 312l10-6 2 10M244 314l8-7 4 9" stroke="#3F5A3A" stroke-width="3"/>
        </g>
        <g class="steam" stroke="#8C7B6E" stroke-width="3">
            <path pathLength="1" d="M262 270c-10-12 8-22 0-36s8-24 0-38"/><path pathLength="1" d="M290 262c-10-12 8-22 0-36s8-24 0-38"/><path pathLength="1" d="M318 270c-10-12 8-22 0-36s8-24 0-38"/>
        </g>
        <g class="sparks" fill="#E9A83B" stroke="#241A15" stroke-width="2">
            <path d="M190 250l4 10 10 4-10 4-4 10-4-10-10-4 10-4Z"/><path d="M396 236l3 8 8 3-8 3-3 8-3-8-8-3 8-3Z"/><path d="M372 288l2 6 6 2-6 2-2 6-2-6-6-2 6-2Z"/>
        </g>
        <g class="lid">
            <path d="M178 330a112 112 0 0 1 224 0Z" fill="#E7E0D5" stroke="#241A15" stroke-width="3"/>
            <path d="M206 300a86 86 0 0 1 52-62" stroke="#fff" stroke-width="7" opacity=".9"/>
            <rect x="168" y="324" width="244" height="11" rx="5.5" fill="#CFC5B6" stroke="#241A15" stroke-width="3"/>
            <circle cx="290" cy="212" r="9" fill="#CFC5B6" stroke="#241A15" stroke-width="3"/>
            <g class="lark-land"><g transform="translate(290 204)"><g class="lark">
                <path d="M-17-12l-18-12 6 17Z" fill="#8F3219" stroke="#241A15" stroke-width="2.5"/>
                <ellipse cx="0" cy="-14" rx="21" ry="13" fill="#B8452A" stroke="#241A15" stroke-width="2.5"/>
                <circle cx="16" cy="-27" r="9.5" fill="#B8452A" stroke="#241A15" stroke-width="2.5"/>
                <path d="M10-35l-6-11 12 7Z" fill="#B8452A" stroke="#241A15" stroke-width="2.5"/>
                <path d="M25-30l10 3-10 4Z" fill="#E9A83B" stroke="#241A15" stroke-width="2"/>
                <circle cx="19" cy="-29" r="2.2" fill="#241A15"/>
                <path class="wing" d="M-12-17c8-12 20-12 26-4-8 7-17 8-26 4Z" fill="#8F3219" stroke="#241A15" stroke-width="2.5"/>
                <path d="M-4-2v4M5-2v4" stroke="#241A15" stroke-width="2.5"/>
            </g></g></g>
        </g>
        <g class="ticket">
            <path d="M440 0v96" stroke="#241A15" stroke-width="2"/>
            <g class="tag-swing"><path d="M392 96h96l10 14v56h-116v-56Z" fill="#FBF7F0" stroke="#241A15" stroke-width="3"/><circle cx="440" cy="106" r="4" fill="#241A15"/>
            <text class="t-small" x="440" y="132" text-anchor="middle">from</text>
            <text class="t-big" x="440" y="157" text-anchor="middle">$<tspan id="hero-price" data-to="<?=esc_attr((int)$from)?>"><?=(int)$from?></tspan>/guest</text></g>
        </g>
    </svg>
    </div>
    <?php slt_finder([$area,$date,$service,$guests],true)?>
</div>
</section>
<?php
$counts=array_count_values(array_map(fn($p)=>slk_meta($p,'cuisine'),$all));
$chips=array_values(array_filter(SLK_CUISINES,fn($c)=>!empty($counts[$c])));
if($chips):?>
<nav class="marquee" aria-label="Browse by cuisine"><div class="marquee-track">
    <?php for($loop=0;$loop<2;$loop++):?><ul <?=$loop?'aria-hidden="true" class="dupe"':''?>><?php foreach($chips as $c):?><li><a class="chip" href="<?=esc_url(slk_url('chefs',['cuisine'=>$c]))?>" <?=$loop?'tabindex="-1"':''?>><?=esc_html($c)?><span><?=(int)$counts[$c]?></span></a></li><?php endforeach?></ul><?php endfor?>
</div></nav>
<?php endif?>
<?php elseif(!$saved):?>
<section class="lookup"><div class="wrap">
    <h1><?=esc_html(($cuisine?$cuisine.' ':'').($format?strtolower($format).'s':'home chefs').($area?' cooking in '.$area:' in Chicago'))?></h1>
    <?php slt_finder([$area,$date,$service,$guests],false)?>
</div></section>
<?php endif?>

<section class="wrap directory <?=$saved?'saved-list':''?>">
<div class="toolbar">
    <<?=$saved?'h1':'h2'?> class="results-title"><?php
        if($saved)echo 'Saved menus';
        elseif($home)echo 'Most-booked menus this month';
        else echo count($list).' menu'.(count($list)===1?'':'s').($valid_date?' open '.esc_html(wp_date('D, M j',strtotime($date))).($service?' for '.esc_html(strtolower($service)):''):'').($guests?', '.$guests.' guest'.($guests>1?'s':''):'');
    ?></<?=$saved?'h1':'h2'?>>
    <?php if($saved):?><small class="muted">Saved on this device</small>
    <?php elseif(!$home):?>
    <button class="pill" id="open-filters" type="button" aria-haspopup="dialog"><?=slt_icon('sliders-horizontal',17)?>Filters<?php if($filter_count):?><span class="count"><?=$filter_count?></span><?php endif?></button>
    <?php else:?><a class="text-link" href="<?=esc_url(slk_url('chefs'))?>">See all menus<?=slt_icon('arrow-right',16)?></a><?php endif?>
</div>
<?php if(!$home && !$saved):?>
<div class="format-tabs" role="list">
    <a role="listitem" class="chip <?=$format===''?'on':''?>" href="<?=esc_url(slk_url('chefs',array_merge($params,['format'=>''])))?>">All formats</a>
    <?php foreach(SLK_FORMATS as $f=>$icon):?><a role="listitem" class="chip <?=$format===$f?'on':''?>" href="<?=esc_url(slk_url('chefs',array_merge($params,['format'=>$f])))?>" <?=$format===$f?'aria-current="true"':''?>><?=slt_icon($icon,16)?><?=esc_html($f)?></a><?php endforeach?>
</div>
<?php
$chips=[];
if($cuisine)$chips['cuisine']=$cuisine;
foreach($diets as $d)$chips['diet:'.$d]=$d;
foreach($includes as $d)$chips['include:'.$d]=$d;
if($instant)$chips['instant']='Instant book';
if($q)$chips['q']='“'.$q.'”';
if($budget)$chips['budget']='Up to '.slk_money($budget).' per guest';
if($rating)$chips['rating']=$rating.'+ stars';
if($params['sort'])$chips['sort']=['price'=>'Lowest price','rating'=>'Highest rated','new'=>'Newest'][$sort]??'';
if($chips):?>
<div class="active-filters">
    <?php foreach($chips as $key=>$label){
        $next=$params;
        if(str_starts_with($key,'diet:'))$next['diet']=array_values(array_diff($diets,[substr($key,5)]));
        elseif(str_starts_with($key,'include:'))$next['include']=array_values(array_diff($includes,[substr($key,8)]));
        else $next[$key]='';
        echo '<a class="chip removable" href="'.esc_url(slk_url('chefs',$next)).'" aria-label="Remove filter: '.esc_attr($label).'">'.esc_html($label).slt_icon('x',14).'</a>';
    }?>
    <a class="text-link" href="<?=esc_url(slk_url('chefs',['area'=>$area,'date'=>$date,'service'=>$service,'guests'=>$guests?:'','format'=>$format]))?>">Clear filters</a>
</div>
<?php endif; endif?>
<div class="cards <?=$home?'rail':''?>">
<?php foreach($list as $i=>$e)slt_card($e['p'],$i,$context); ?>
</div>
<?php if(!$list || $saved):?>
<div class="empty" <?=$saved?'hidden':''?>>
    <?=slt_icon('cooking-pot',40)?>
    <h2><?=$saved?'Nothing saved yet':'No menus match that search'?></h2>
    <p><?=$saved?'Tap the heart on a menu to keep it here while you decide.':($valid_date?'Try another date or meal. Chefs need a few days’ notice, and popular weekends fill first.':'Try another cuisine or neighborhood, or clear the filters.')?></p>
    <a class="btn" href="<?=esc_url(slk_url('chefs'))?>">Browse all menus</a>
</div>
<?php endif?>
<?php if(!$home && !$saved):?>
<p class="muted fine-print"><?=slt_icon('info',15)?>Prices are per guest and include groceries unless a menu says otherwise. Chefs travel to the neighborhoods they list.</p>
<dialog id="filters" class="sheet" aria-labelledby="filters-title">
<form action="<?=esc_url(slk_url('chefs'))?>">
    <?php foreach(['area','date','service','format'] as $key):?><input type="hidden" name="<?=$key?>" value="<?=esc_attr($params[$key])?>"><?php endforeach?>
    <input type="hidden" name="guests" value="<?=esc_attr($params['guests'])?>">
    <div class="sheet-head"><h2 id="filters-title">Filters</h2><button type="button" class="icon-link" data-close aria-label="Close filters"><?=slt_icon('x',22)?></button></div>
    <div class="sheet-body">
    <div class="pair">
        <label>Cuisine<select name="cuisine"><option value="">Any cuisine</option><?php foreach(SLK_CUISINES as $c):?><option <?php selected($c,$cuisine)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
        <label>Highest price per guest<input type="number" name="budget" min="15" step="5" placeholder="Any price" value="<?=$budget?esc_attr($budget):''?>"></label>
        <label>Minimum rating<select name="rating"><option value="">Any rating</option><?php foreach([4.5,4.8,4.9] as $n):?><option value="<?=$n?>" <?php selected($rating,$n)?>><?=$n?> stars or more</option><?php endforeach?></select></label>
        <label>Sort by<select name="sort"><?php foreach(['recommended'=>'Recommended','price'=>'Lowest price per guest','rating'=>'Highest rated','new'=>'Newest'] as $v=>$t):?><option value="<?=$v?>" <?php selected($sort,$v)?>><?=$t?></option><?php endforeach?></select></label>
    </div>
    <fieldset><legend>Diets the chef can cook for</legend><div class="checks">
        <?php foreach(SLK_DIETS as $d):?><label class="check"><input type="checkbox" name="diet[]" value="<?=esc_attr($d)?>" <?php checked(in_array($d,$diets,true))?>><span><?=slt_icon('leaf',16)?><?=esc_html($d)?></span></label><?php endforeach?>
    </div></fieldset>
    <fieldset><legend>Included</legend><div class="checks">
        <?php foreach(SLK_INCLUDES as $d=>$icon):?><label class="check"><input type="checkbox" name="include[]" value="<?=esc_attr($d)?>" <?php checked(in_array($d,$includes,true))?>><span><?=slt_icon($icon,16)?><?=esc_html($d)?></span></label><?php endforeach?>
    </div></fieldset>
    <label class="switch"><input type="checkbox" name="instant" value="1" <?php checked($instant)?>><span>Instant book only</span><small>Book open dates without waiting for the chef to accept.</small></label>
    <label>Keyword<input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="For example, ramen, paella, birthday"></label>
    </div>
    <div class="sheet-foot"><a class="text-link" href="<?=esc_url(slk_url('chefs'))?>">Reset all</a><button class="btn go">Show menus</button></div>
</form>
</dialog>
<?php endif?>
</section>

<?php if($home):
$by_format=array_count_values(array_map(fn($p)=>slk_meta($p,'format'),$all));
$dinners=array_map(fn($p)=>(float)slk_meta($p,'price'),array_filter($all,fn($p)=>slk_meta($p,'format')==='Private dinner'));
$blurbs=['Private dinner'=>'Plated courses, served at your table.','Family-style feast'=>'Big platters for birthdays and gatherings.','Cooking class'=>'Cook alongside the chef, then eat.','Weekly meal prep'=>'A week of dinners, labeled in your fridge.'];
?>
<section class="wrap section formats" aria-labelledby="formats-title">
    <h2 id="formats-title">Four ways to book a chef</h2>
    <div class="format-grid" data-reveal>
    <?php foreach(SLK_FORMATS as $f=>$icon):?>
        <a href="<?=esc_url(slk_url('chefs',['format'=>$f]))?>"><span class="f-icon"><?=slt_icon($icon,28)?></span><b><?=esc_html($f)?></b><span><?=esc_html($blurbs[$f])?></span><small><?=(int)($by_format[$f]??0)?> menu<?=($by_format[$f]??0)===1?'':'s'?><?=slt_icon('arrow-right',15)?></small></a>
    <?php endforeach?>
    </div>
</section>
<section class="steps-band" aria-labelledby="steps-title"><div class="wrap">
    <h2 id="steps-title">From search to second helpings</h2>
    <ol class="steps" data-reveal>
        <li><span class="num">1</span><?=slt_icon('search',26)?><h3>Pick a menu and a date</h3><p>Filter by meal, guests, cuisine and diet. Every result has that date open, and the total is shown up front.</p></li>
        <li><span class="num">2</span><?=slt_icon('message-circle',26)?><h3>Request it, or ask for a quote</h3><p>Send a booking request, or ask a question and get a custom quote for a different menu or group size.</p></li>
        <li><span class="num">3</span><?=slt_icon('chef-hat',26)?><h3>The chef cooks, you host</h3><p>The chef shops, cooks and cleans up. Afterwards, leave a review to help the next guest.</p></li>
    </ol>
    <a class="text-link" href="<?=esc_url(slk_url('how-it-works'))?>">Read the booking guide<?=slt_icon('arrow-right',16)?></a>
</div></section>
<section class="chef-band" aria-labelledby="chef-title"><div class="wrap chef-grid">
    <div class="photo-frame"><img src="<?=esc_url(slt_asset('plating.webp'))?>" width="844" height="563" alt="A chef plating small courses in a home kitchen" loading="lazy"></div>
    <div>
        <h2 id="chef-title">You cook. You set the price. You choose the bookings.</h2>
        <p>List your menus, the neighborhoods you travel to and the dates you’re free. Accept the requests you want and send custom quotes for the rest. The median private dinner on Supperlark is <?=esc_html(slk_money(slk_median($dinners)))?> per guest.</p>
        <a class="btn saffron" href="<?=esc_url(slk_url('cook-with-us'))?>">Estimate your earnings</a>
    </div>
</div></section>
<section class="wrap section" aria-labelledby="reviews-title">
    <div class="toolbar"><h2 id="reviews-title">What guests say</h2><a class="text-link" href="<?=esc_url(slk_url('reviews'))?>">All reviews<?=slt_icon('arrow-right',16)?></a></div>
    <?php slt_reviews_list(0,3)?>
</section>
<section class="wrap section guides" aria-labelledby="guides-title">
    <h2 id="guides-title">Before you book</h2>
    <div class="guide-links" data-reveal>
        <a href="<?=esc_url(slk_url('pricing'))?>"><?=slt_icon('receipt',24)?><b>How much does a private chef cost?</b><span>Median prices per guest by cuisine and format, with group rates.</span></a>
        <a href="<?=esc_url(slk_url('compare'))?>"><?=slt_icon('scale',24)?><b>Private chef, catering or restaurant?</b><span>Cost per guest, effort and cleanup, side by side.</span></a>
        <a href="<?=esc_url(slk_url('how-it-works'))?>"><?=slt_icon('shield-check',24)?><b>How booking works</b><span>Requests, quotes, payment, cancellations and moderation.</span></a>
    </div>
</section>
<?php endif?>
