<?php
defined('ABSPATH') || exit;
$all=pkn_posts('charger');
$median=function($values){
    if(!$values)return 0;
    sort($values);
    $n=count($values);
    return $n%2?$values[intdiv($n,2)]:($values[$n/2-1]+$values[$n/2])/2;
};
?>
<div class="wrap section guide">
<?php if(is_page('pricing')):
    $rows=$all;
    usort($rows,fn($a,$b)=>pkt_per_kwh($a)<=>pkt_per_kwh($b));
    $l2=array_filter($all,fn($p)=>pkn_meta($p,'level')==='Level 2');
    $dc=array_filter($all,fn($p)=>pkn_meta($p,'level')==='DC fast');
?>
<h1>EV charging prices in Portland</h1>
<p class="lede">Hosts set an hourly price. To compare fairly, the table also shows the price per kWh at the charger’s full output and the cost of adding 100 miles of range.</p>
<div class="stats" data-reveal>
    <div><b data-count="<?=esc_attr($median(array_map(fn($p)=>(float)pkn_meta($p,'rate'),$l2)))?>" data-prefix="$"><?=esc_html(pkn_money($median(array_map(fn($p)=>(float)pkn_meta($p,'rate'),$l2))))?></b><span>median Level 2 price per hour</span></div>
    <div><b data-count="<?=esc_attr($median(array_map(fn($p)=>(float)pkn_meta($p,'rate'),$dc)))?>" data-prefix="$"><?=esc_html(pkn_money($median(array_map(fn($p)=>(float)pkn_meta($p,'rate'),$dc))))?></b><span>median DC fast price per hour</span></div>
    <div><b data-count="<?=count($all)?>"><?=count($all)?></b><span>chargers in <?=count(array_unique(array_map(fn($p)=>pkn_meta($p,'area'),$all)))?> neighborhoods</span></div>
</div>
<div class="tablebox"><table>
<caption class="sr">Shared EV charger prices, sorted by price per kWh</caption>
<thead><tr><th scope="col">Charger</th><th scope="col">Type</th><th scope="col">Per hour</th><th scope="col">Per kWh</th><th scope="col">Per 100 miles</th><th scope="col">Rating</th></tr></thead>
<tbody>
<?php foreach($rows as $p):$kwh=pkt_per_kwh($p);?>
<tr><th scope="row"><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><small><?=esc_html(pkn_meta($p,'area'))?></small></th>
<td><?=esc_html(pkt_spec($p))?><small><?=esc_html(implode(', ',(array)pkn_meta($p,'connectors')))?></small></td>
<td><?=esc_html(pkn_money(pkn_meta($p,'rate')))?></td><td><?=esc_html(pkn_money(round($kwh,2)))?></td><td><?=esc_html(pkn_money(round($kwh*100/3.5,2)))?></td><td><?php pkt_stars($p->ID)?></td></tr>
<?php endforeach?>
</tbody></table></div>
<h2 class="spaced">How the comparison works</h2>
<p class="prose">Price per kWh is the hourly price divided by the charger’s rated output. If your car charges more slowly than the charger, you’ll pay more per kWh. Most Level 2 cars draw 7–11 kW. Cost per 100 miles assumes 3.5 miles per kWh, a typical figure for an electric crossover. Hosts set their own prices and you pay them directly, so the total you see when you book is the total you pay.</p>
<a class="btn" href="<?=esc_url(pkn_url('chargers',['sort'=>'price']))?>">See the lowest prices first</a>

<?php elseif(is_page('compare')):
    $count=fn($k,$v)=>count(array_filter($all,fn($p)=>is_array(pkn_meta($p,$k))?in_array($v,pkn_meta($p,$k),true):pkn_meta($p,$k)===$v));
?>
<h1>Level 2 vs DC fast, and which connector you need</h1>
<p class="lede">Most Wattperch chargers are Level 2 units at homes and businesses. A few small DC fast chargers handle quick top-ups. Here’s how they compare, and how to check that a charger fits your car.</p>
<div class="versus" data-reveal>
    <article><h2><?=pkt_icon('house',24)?>Level 2</h2>
        <dl><div><dt>Typical power</dt><dd>6–19 kW (most homes have 7.2–11.5 kW)</dd></div><div><dt>Range per hour</dt><dd>About 25–40 miles</dd></div><div><dt>Good for</dt><dd>Charging while you work, eat, shop or sleep</dd></div><div><dt>Connectors</dt><dd>J1772 or NACS</dd></div><div><dt>On Wattperch</dt><dd><?=$count('level','Level 2')?> chargers</dd></div></dl>
        <a class="text-link" href="<?=esc_url(pkn_url('chargers',['level'=>'Level 2']))?>">Find Level 2 chargers</a></article>
    <article><h2><?=pkt_icon('gauge',24)?>DC fast</h2>
        <dl><div><dt>Typical power</dt><dd>24–50 kW for small units, up to 350 kW on highways</dd></div><div><dt>Range per hour</dt><dd>About 80–175 miles from a 24–50 kW unit</dd></div><div><dt>Good for</dt><dd>A quick top-up when time is short</dd></div><div><dt>Connectors</dt><dd>CCS1, CHAdeMO or NACS</dd></div><div><dt>On Wattperch</dt><dd><?=$count('level','DC fast')?> chargers</dd></div></dl>
        <a class="text-link" href="<?=esc_url(pkn_url('chargers',['level'=>'DC fast']))?>">Find DC fast chargers</a></article>
</div>
<h2 id="connectors" class="spaced">Connector guide</h2>
<div class="connector-grid">
<?php foreach([
    'J1772'=>'The standard Level 2 plug for most non-Tesla cars sold in North America. Tesla and other NACS cars can use it with the adapter that came with the car.',
    'NACS'=>'Tesla’s connector, now adopted by most automakers for new models. It carries both Level 2 and DC fast charging.',
    'CCS1'=>'The DC fast version of J1772, used by most non-Tesla EVs from Ford, GM, Hyundai, Kia, VW and others.',
    'CHAdeMO'=>'An older DC fast standard, mainly used by the Nissan Leaf and some earlier Mitsubishi models.'
] as $k=>$text):?>
    <article><h3><?=esc_html(PKN_CONNECTORS[$k])?></h3><p><?=esc_html($text)?></p><a class="text-link" href="<?=esc_url(pkn_url('chargers',['connector'=>$k]))?>"><?=$count('connectors',$k)?> charger<?=$count('connectors',$k)===1?'':'s'?> with <?=esc_html($k)?></a></article>
<?php endforeach?>
</div>
<figure class="figure"><img src="<?=esc_url(pkt_asset('connectors.webp'))?>" width="960" height="640" alt="A DC fast charger with three connector cables" loading="lazy"><figcaption>Some DC fast units carry several cables. Check the listing before you book.</figcaption></figure>

<?php elseif(is_page('reviews')):?>
<h1>EV charger reviews from Portland drivers</h1>
<p class="lede">Only drivers with a completed session can leave a review, and a moderator approves each one before it’s published.</p>
<?php pkt_reviews_list()?>

<?php elseif(is_page('how-it-works')):?>
<h1>How EV charger sharing works</h1>
<p class="lede">Wattperch connects drivers with neighbors and small businesses that have a charger to spare. Here’s what happens, from search to review.</p>
<ol class="timeline" data-reveal>
    <li><h2>Search by when and what you need</h2><p>Choose a neighborhood, a date, a start time and how many hours you need. Filter by connector, speed, price, rating and amenities. Results only include chargers that are free for your whole session.</p></li>
    <li><h2>Request, or book instantly</h2><p>Send the host your car and arrival time. Chargers marked Instant booking confirm the hours straight away. For the others, the host confirms or declines the request.</p></li>
    <li><h2>Get the address and plug in</h2><p>Once a booking is confirmed, the street address and arrival notes appear in your conversation. Pay the host directly, using the method you agreed in messages.</p></li>
    <li><h2>Leave a review</h2><p>After the session, the host marks it complete and you can rate the charger. A moderator checks each review before it appears.</p></li>
</ol>
<h2 class="spaced">Questions drivers ask</h2>
<div class="faq">
<?php foreach(pkt_faq() as [$q,$a]):?><details><summary><?=esc_html($q)?><?=pkt_icon('chevron-down',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?>
</div>
<div class="cta-row"><a class="btn charge" href="<?=esc_url(pkn_url('chargers'))?>">Find a charger</a><a class="btn line" href="<?=esc_url(pkn_url('host'))?>">Share your charger</a></div>

<?php elseif(is_page('host')):
    $member=is_user_logged_in();?>
<div class="host-intro">
<div>
<h1>Share your EV charger with neighbors</h1>
<p class="lede">You choose the hours, the hourly price and who gets to book. Drivers see the street address only after you confirm, and every listing is reviewed before it goes live.</p>
<a class="btn charge" href="<?=esc_url($member?pkn_url('account',['tab'=>'chargers','edit'=>'new']):pkn_url('join',['role'=>'host']))?>"><?=$member?'List a charger':'Create a host account'?></a>
</div>
<form class="calc" id="calc" aria-labelledby="calc-title" data-reveal>
    <h2 id="calc-title"><?=pkt_icon('calculator',22)?>Estimate your earnings</h2>
    <label>Hourly price <output for="c-rate" id="o-rate">$3.25</output><input type="range" id="c-rate" min="1" max="10" step="0.25" value="3.25"></label>
    <label>Hours booked per week <output for="c-hours" id="o-hours">12</output><input type="range" id="c-hours" min="1" max="60" step="1" value="12"></label>
    <label>Charger output <output for="c-kw" id="o-kw">7.2 kW</output><input type="range" id="c-kw" min="3" max="19.2" step="0.1" value="7.2"></label>
    <label>Your electricity price per kWh<input type="number" id="c-power" min="0" max="1" step="0.01" value="0.17"></label>
    <div class="calc-result"><span>Estimated monthly earnings after electricity</span><b id="c-net">$0</b><small id="c-detail"></small></div>
    <p class="fine">An estimate only, based on 4.33 weeks a month and full output for every booked hour. Check your utility’s time-of-use rates and any tax on your income.</p>
</form>
</div>
<h2 class="spaced">What hosts need</h2>
<ul class="features big">
    <li><?=pkt_icon('shield-check',22)?>A permanently installed charger on a dedicated circuit, fitted by a licensed electrician</li>
    <li><?=pkt_icon('square-parking',22)?>A parking spot you’re allowed to share, with room for drivers to plug in</li>
    <li><?=pkt_icon('camera',22)?>A clear photo of the charger and the parking spot</li>
    <li><?=pkt_icon('message-circle',22)?>Time to answer requests, usually within a few hours</li>
</ul>
<p class="prose">Wattperch’s moderators check each listing’s description and photos. That isn’t an electrical inspection. Hosts remain responsible for safe, permitted equipment, for their insurance and for any rules from their landlord or HOA.</p>

<?php elseif(is_404()):?>
<h1>That page isn’t here</h1><p>The listing may have been paused or removed.</p><a class="btn" href="<?=esc_url(pkn_url('chargers'))?>">Find a charger</a>
<?php else:while(have_posts()):the_post();?><h1><?php the_title()?></h1><div class="prose"><?php the_content()?></div><?php endwhile;endif?>
</div>
