<?php
defined('ABSPATH') || exit;
$slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
$items=tkl_live_items();
$products=array_values(array_filter($items,fn($p)=>!tkl_is_service($p)));
$services=array_values(array_filter($items,'tkl_is_service'));
$member=is_user_logged_in();
$end_label=fn($p)=>TKL_END[tkl_meta($p,'end')][0]??'';

if($slug==='suppliers'):
    $type=in_array(tkl_query('type'),TKL_TYPES,true)?tkl_query('type'):'';
    $region=in_array(tkl_query('region'),TKL_REGIONS,true)?tkl_query('region'):'';
    $all=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,$items)));
    $list=array_values(array_filter($all,fn($u)=>(!$type || tkl_umeta($u,'type')===$type) && (!$region || tkl_region($u)===$region)));
    $types=array_values(array_intersect(TKL_TYPES,array_map(fn($u)=>tkl_umeta($u,'type'),$all)));
?>
<div class="wrap section">
    <div class="head"><div><h1>Sustainable packaging suppliers</h1><p class="muted">Independent manufacturers, converters, distributors and packaging pros across the US. Certificates are checked by a moderator before a supplier shows “Claims checked”.</p></div></div>
    <ul class="chips" aria-label="Filter by type">
        <li><a href="<?=esc_url(tkl_url('suppliers',['region'=>$region]))?>" <?=$type?'':'aria-current="true"'?>>All types</a></li>
        <?php foreach($types as $t):?><li><a href="<?=esc_url(tkl_url('suppliers',['type'=>$t,'region'=>$region]))?>" <?=$t===$type?'aria-current="true"':''?>><?=esc_html($t)?></a></li><?php endforeach?>
        <?php foreach(TKL_REGIONS as $r):?><li><a href="<?=esc_url(tkl_url('suppliers',['type'=>$type,'region'=>$r===$region?'':$r]))?>" <?=$r===$region?'aria-current="true"':''?>><?=tlt_icon('map-pin',13)?><?=esc_html($r)?></a></li><?php endforeach?>
    </ul>
    <?php if(!$list):?><div class="panel empty"><h2>No suppliers match</h2><p>Try another type or region.</p></div><?php endif?>
    <div class="suppliers-grid"><?php foreach($list as $u)tlt_supplier_card($u)?></div>
</div>

<?php elseif($slug==='prices'):
    $notes=[
        'mailers'=>'Paper mailers cost more than poly at small runs, but the gap closes fast with volume. A second adhesive strip for returns adds a few cents.',
        'boxes'=>'Board grade and print drive the price. A box cut to fit your product saves on void fill and shipping, which often matters more than the box price.',
        'fill'=>'Sold by the roll or the bundle. Paper fill replaces foam and air pillows, and buyers can recycle it at the curb.',
        'food'=>'Molded fiber and bagasse cost a little more than foam. Check that your local compost service accepts them before switching.',
        'inserts'=>'Molded pulp trays are cheap per unit once the mold exists. Custom cell sizes need a new tool.',
        'jars'=>'Glass and aluminium are heavy or bulky to ship, so pallet freight brings the landed price down.',
        'pouches'=>'Compostable films cost two to three times conventional laminates, and the minimums are higher because of print plates.',
        'reuse'=>'Reusable containers cost more up front and pay back over many trips. The return rate is the number that matters.'
    ];
    $all=tlt_spread($products);
    $discounts=array_map(fn($p)=>1-tkl_best($p)/max(.01,tkl_from($p)),$products);
    $avg_disc=$discounts?round(array_sum($discounts)/count($discounts)*100):0;
?>
<div class="wrap section prices">
    <div class="head"><div><h1>Sustainable packaging price guide</h1><p class="muted">What eco-friendly packaging costs from independent US suppliers right now, worked out from every live listing on Tuckleaf. We compare the unit price at 1,000 units (or the minimum order, if that’s higher) so different listings line up fairly.</p></div></div>
    <?php if($all):?>
    <div class="market">
        <div><span>Lowest</span><b data-money="<?=esc_attr($all['low'])?>"><?=esc_html(tlt_unit($all['low']))?></b><small>a unit at 1,000</small></div>
        <div><span>Typical</span><b data-money="<?=esc_attr($all['mid'])?>"><?=esc_html(tlt_unit($all['mid']))?></b><small>the median at 1,000</small></div>
        <div><span>Volume discount</span><b data-count="<?=$avg_disc?>" data-suffix="%"><?=$avg_disc?>%</b><small>average, minimum to top tier</small></div>
        <div><span>Listings</span><b data-count="<?=$all['n']?>"><?=$all['n']?></b><small>with price tiers</small></div>
    </div>
    <?php endif?>
    <nav class="jump" aria-label="Categories"><?php foreach(TKL_CATEGORIES as $key=>[$label]):if(!array_filter($products,fn($p)=>tkl_meta($p,'cat')===$key))continue;?><a href="#<?=esc_attr($key)?>"><?=esc_html($label)?></a><?php endforeach?><?php if($services):?><a href="#services">Services</a><?php endif?></nav>
    <?php
    foreach(TKL_CATEGORIES as $key=>[$label,$icon]):
        $rows=array_values(array_filter($products,fn($p)=>tkl_meta($p,'cat')===$key));
        if(!$rows)continue;
        usort($rows,fn($a,$b)=>tkl_at_1k($a)<=>tkl_at_1k($b));
        $s=tlt_spread($rows);
        $max=max(array_map('tkl_from',$rows))*1.08;?>
    <section class="price-block" id="<?=esc_attr($key)?>">
        <div class="price-copy">
            <h2><?=tlt_icon($icon,22)?><?=esc_html($label)?> prices</h2>
            <p><?=esc_html($notes[$key])?></p>
            <p class="price-sum">At 1,000 units: <?=esc_html(round($s['low'],2)==round($s['high'],2)?tlt_unit($s['low']):tlt_unit($s['low']).' to '.tlt_unit($s['high']))?> each. Typical: <b><?=esc_html(tlt_unit($s['mid']))?></b></p>
        </div>
        <div class="dots" data-reveal aria-hidden="true">
            <span class="dots-track"></span>
            <?php foreach($rows as $i=>$p):?><a tabindex="-1" class="dot" href="<?=esc_url(get_permalink($p))?>" style="--x:<?=min(100,tkl_at_1k($p)/$max*100)?>%;--n:<?=$i?>" title="<?=esc_attr($p->post_title.', '.tlt_unit(tkl_at_1k($p)).' at 1,000')?>"></a><?php endforeach?>
            <span class="dots-scale"><span>$0</span><span><?=esc_html(tlt_unit($max))?> a unit</span></span>
        </div>
        <div class="table-wrap"><table class="table">
            <caption class="sr"><?=esc_html($label)?> listings by unit price at 1,000</caption>
            <thead><tr><th scope="col">Packaging</th><th scope="col">Supplier</th><th scope="col" class="num">Minimum</th><th scope="col" class="num">At minimum</th><th scope="col" class="num">At 1,000</th><th scope="col" class="num">Best tier</th></tr></thead>
            <tbody><?php foreach($rows as $p):$t=tkl_tiers($p);?><tr><td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(tkl_company((int)$p->post_author))?>, <?=esc_html(tkl_umeta((int)$p->post_author,'state'))?></td><td class="num"><?=esc_html(tkl_num(tkl_moq($p)))?></td><td class="num"><?=esc_html(tlt_unit(tkl_from($p)))?></td><td class="num"><b><?=esc_html(tlt_unit(tkl_at_1k($p)))?></b></td><td class="num"><?=esc_html(tlt_unit(tkl_best($p)))?> at <?=esc_html(tkl_num(end($t)[0]))?>+</td></tr><?php endforeach?></tbody>
        </table></div>
    </section>
    <?php endforeach;
    if($services):
        $rates=array_map(fn($p)=>(float)tkl_meta($p,'rate'),$services);sort($rates);?>
    <section class="price-block" id="services">
        <div class="price-copy"><h2><?=tlt_icon('pen-tool',22)?>Packaging service rates</h2><p>Hourly rates for design, prototyping, audits and switch-over planning. Sessions are booked by the hour, and the pro invoices you after.</p>
        <p class="price-sum"><?=esc_html(tkl_money($rates[0]).' to '.tkl_money(end($rates)))?> an hour</p></div>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Service</th><th scope="col">Pro</th><th scope="col">Session</th><th scope="col" class="num">Hourly</th><th scope="col" class="num">Session total</th></tr></thead>
        <tbody><?php foreach($services as $p):?><tr><td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(tkl_company((int)$p->post_author))?></td><td><?=(int)tkl_meta($p,'length')?> h, <?=esc_html(strtolower(implode(' or ',array_map(fn($m)=>TKL_MODES[$m]??'',(array)tkl_meta($p,'mode')))))?></td><td class="num"><?=esc_html(tkl_money(tkl_meta($p,'rate')))?></td><td class="num"><?=esc_html(tkl_money((float)tkl_meta($p,'rate')*(int)tkl_meta($p,'length')))?></td></tr><?php endforeach?></tbody></table></div>
    </section>
    <?php endif?>
</div>

<?php elseif($slug==='compare'):
    $ids=array_slice(array_unique(array_filter(array_map('absint',explode(',',tkl_query('ids'))))),0,3);
    $picked=array_values(array_filter(array_map('get_post',$ids),fn($p)=>$p && $p->post_type==='tkl_item' && $p->post_status==='publish' && !tkl_is_service($p)));
?>
<div class="wrap section compare">
<?php if($picked):?>
    <div class="head"><div><h1>Compare <?=count($picked)?> packaging listings</h1><p class="muted">Side by side, with the unit price at 1,000 so different minimums line up.</p></div><a class="text-link" href="<?=esc_url(tkl_url('compare'))?>">Compare by category</a></div>
    <div class="table-wrap">
    <table class="table side">
        <thead><tr><td></td><?php foreach($picked as $p):?><th scope="col"><a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(tkl_media($p))?>" width="240" height="180" alt=""><?=esc_html($p->post_title)?></a></th><?php endforeach?></tr></thead>
        <tbody>
        <?php
        $best=min(array_map(fn($p)=>tkl_at_1k($p)?:INF,$picked));
        $fast=min(array_map(fn($p)=>(int)tkl_meta($p,'lead'),$picked));
        $win=fn($ok)=>$ok && count($picked)>1?' <span class="pill win">Best</span>':'';
        $rows=[
            'At 1,000 units'=>fn($p)=>'<b>'.esc_html(tlt_unit(tkl_at_1k($p))).'</b>'.$win(tkl_at_1k($p)==$best),
            'Price ladder'=>fn($p)=>esc_html(implode(' · ',array_map(fn($t)=>tkl_num($t[0]).'+ '.tlt_unit($t[1]),tkl_tiers($p)))),
            'Minimum order'=>fn($p)=>esc_html(tkl_num(tkl_moq($p)).' ('.tkl_money(tkl_moq($p)*tkl_from($p)).')'),
            'Case pack'=>fn($p)=>esc_html(tkl_num(tkl_case($p))),
            'Lead time'=>fn($p)=>esc_html((int)tkl_meta($p,'lead').' working days').$win((int)tkl_meta($p,'lead')===$fast),
            'Material'=>fn($p)=>esc_html(tkl_meta($p,'material').((int)tkl_meta($p,'recycled')?', '.(int)tkl_meta($p,'recycled').'% recycled':'')),
            'After use'=>fn($p)=>esc_html($end_label($p)),
            'Claims'=>function($p){$c=tkl_claims($p);if(!$c)return 'None';return implode('<br>',array_map(fn($x)=>esc_html($x['label']).($x['cert']?($x['checked']?' <span class="pill ok">checked</span>':' <span class="pill warn">unchecked</span>'):''),$c));},
            'Footprint'=>fn($p)=>(int)tkl_meta($p,'co2')?esc_html((int)tkl_meta($p,'co2').' g CO₂e each (supplier estimate)'):'Not given',
            'Samples'=>fn($p)=>tkl_meta($p,'sample_price')===''||(float)tkl_meta($p,'sample_price')<0?'Not offered':((float)tkl_meta($p,'sample_price')?esc_html(tkl_money(tkl_meta($p,'sample_price'),true)):'Free'),
            'Custom print'=>fn($p)=>tkl_meta($p,'print')?esc_html(tkl_money(tkl_meta($p,'print_fee')).' setup'):'No',
            'Delivery'=>fn($p)=>esc_html(implode(', ',array_map(fn($k)=>['parcel'=>'Parcel','freight'=>'Freight','pickup'=>'Pickup'][$k]??$k,(array)tkl_meta($p,'fulfil')))),
            'In stock'=>fn($p)=>tkl_left($p)>=tkl_moq($p)?esc_html(tkl_num(tkl_left($p))):'Out of stock',
            'Rating'=>function($p){[$s,$n]=tkl_rating($p->ID);return $n?esc_html($s.' from '.$n.' reviews'):'No reviews yet';},
            'Supplier'=>fn($p)=>'<a href="'.esc_url(get_author_posts_url($p->post_author)).'">'.esc_html(tkl_company((int)$p->post_author)).'</a>, '.esc_html(tkl_place((int)$p->post_author)),
        ];
        foreach($rows as $label=>$cell):?>
            <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($picked as $p):?><td><?=$cell($p)?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
<?php else:?>
    <div class="head"><div><h1>Compare packaging suppliers</h1><p class="muted">Every listing in each category, side by side. To compare up to three specific listings, tap Compare on their cards.</p></div></div>
    <nav class="jump" aria-label="Categories"><?php foreach(TKL_CATEGORIES as $key=>[$label]):if(!array_filter($products,fn($p)=>tkl_meta($p,'cat')===$key))continue;?><a href="#<?=esc_attr($key)?>"><?=esc_html($label)?></a><?php endforeach?></nav>
    <?php foreach(TKL_CATEGORIES as $key=>[$label]):
        $rows=array_values(array_filter($products,fn($p)=>tkl_meta($p,'cat')===$key));
        if(!$rows)continue;
        usort($rows,fn($a,$b)=>tkl_at_1k($a)<=>tkl_at_1k($b));?>
    <section class="section-sm" id="<?=esc_attr($key)?>">
        <div class="head"><h2>Compare <?=esc_html(strtolower($label))?></h2><?php if(count($rows)>1):?><a class="text-link" href="<?=esc_url(tkl_url('compare',['ids'=>implode(',',array_slice(wp_list_pluck($rows,'ID'),0,3))]))?>">Side by side</a><?php endif?></div>
        <div class="table-wrap"><table class="table">
            <thead><tr><th scope="col">Packaging</th><th scope="col">Supplier</th><th scope="col">After use</th><th scope="col" class="num">Minimum</th><th scope="col" class="num">At 1,000</th><th scope="col" class="num">Lead</th><th scope="col">Rating</th></tr></thead>
            <tbody><?php foreach($rows as $p):[$s,$n]=tkl_rating($p->ID);?><tr>
                <td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td>
                <td><?=esc_html(tkl_company((int)$p->post_author))?>, <?=esc_html(tkl_umeta((int)$p->post_author,'state'))?></td>
                <td><?=esc_html($end_label($p))?></td>
                <td class="num"><?=esc_html(tkl_num(tkl_moq($p)))?></td>
                <td class="num"><?=esc_html(tlt_unit(tkl_at_1k($p)))?></td>
                <td class="num"><?=(int)tkl_meta($p,'lead')?> days</td>
                <td><?=$n?esc_html($s).' ('.(int)$n.')':'New'?></td>
            </tr><?php endforeach?></tbody>
        </table></div>
    </section>
    <?php endforeach?>
<?php endif?>
</div>

<?php elseif($slug==='reviews'):
    $all=tkl_reviews(0);
    $dist=array_fill(1,5,0);
    foreach($all as $r)$dist[(int)tkl_meta($r,'stars')]++;
    $n=count($all);
    $avg=$n?array_sum(array_map(fn($k,$v)=>$k*$v,array_keys($dist),$dist))/$n:0;
?>
<div class="wrap section">
    <div class="head"><div><h1>Sustainable packaging supplier reviews</h1><p class="muted">Only buyers with a completed order or session can review, once per order. A moderator reads every review before it’s published.</p></div></div>
    <?php if($n):?>
    <div class="review-summary">
        <div class="big-score"><b data-count="<?=number_format($avg,1)?>" data-decimals="1"><?=number_format($avg,1)?></b><span>out of 5 from <?=$n?> published review<?=$n===1?'':'s'?></span></div>
        <div class="bars" data-reveal>
        <?php foreach(range(5,1) as $s):?><div class="bar-row"><span><?=$s?> star<?=$s>1?'s':''?></span><span class="dist-bar" aria-hidden="true"><i style="--w:<?=$n?round($dist[$s]/$n*100):0?>%"></i></span><span><?=$dist[$s]?></span></div><?php endforeach?>
        </div>
    </div>
    <?php endif?>
    <?php tlt_reviews_list()?>
</div>

<?php elseif($slug==='certifications'):
    $suppliers=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,$items)));
    $holding=fn($c)=>count(array_filter($suppliers,fn($u)=>in_array($c,tkl_certs($u),true)));
    $unlocks=['FSC Chain of Custody'=>'“FSC certified” on paper and board listings','BPI Certified Compostable'=>'“Industrial compostable”','TÜV OK compost HOME'=>'“Home compostable”'];
?>
<div class="wrap section guide">
    <div class="head"><div><h1>Packaging certifications we check</h1><p class="muted">Green claims are easy to make and hard to verify. On Tuckleaf, the strongest claims are locked behind the certificate that proves them, and a moderator checks every certificate number before a supplier shows “Claims checked”.</p></div></div>
    <div class="cert-grid">
    <?php $i=0;foreach(TKL_CERTS as $c=>$desc):?>
        <article class="cert-card" style="--i:<?=$i++?>">
            <span class="cert-seal" aria-hidden="true"><?=tlt_icon('stamp',26)?></span>
            <h2><?=esc_html($c)?></h2>
            <p><?=esc_html($desc)?></p>
            <p class="small"><?php if(isset($unlocks[$c])):?><b>Unlocks:</b> <?=esc_html($unlocks[$c])?>. <?php endif?><?=$holding($c)?esc_html($holding($c).' supplier'.($holding($c)>1?'s':'').' on Tuckleaf hold it.'):'No suppliers hold it yet.'?></p>
        </article>
    <?php endforeach?>
    </div>
    <section class="section-sm"><h2>Which claim needs which certificate</h2>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Claim on a listing</th><th scope="col">What it means</th><th scope="col">Certificate required</th></tr></thead><tbody>
            <?php foreach(TKL_END as [$label,$icon,$need]):?><tr><td><?=tlt_icon($icon,16)?> <?=esc_html($label)?></td><td><?=esc_html(['Curbside recyclable'=>'Accepted by most US curbside programs. Check your local rules.','Industrial compostable'=>'Breaks down in a commercial compost facility, not a backyard heap.','Home compostable'=>'Breaks down in a backyard compost heap at lower temperatures.','Reusable or returnable'=>'Built to be washed and used again many times.'][$label]??'')?></td><td><?=esc_html($need?:'None, but a moderator reviews the listing')?></td></tr><?php endforeach?>
            <tr><td><?=tlt_icon('leaf',16)?> FSC certified</td><td>Paper or board from responsibly managed forests, traced through the supply chain.</td><td><?=esc_html(TKL_FSC)?></td></tr>
            <tr><td><?=tlt_icon('recycle',16)?> % recycled content</td><td>The share of the material that came from recycled stock.</td><td>None, the supplier’s own figure</td></tr>
        </tbody></table></div>
    </section>
    <section class="section-sm"><h2>How the check works</h2><ol class="steps row">
        <li><b>Supplier adds certificates</b><span>Each with its number. Only moderators see the numbers.</span></li>
        <li><b>Claims unlock</b><span>The listing form only offers the claims those certificates support.</span></li>
        <li><b>A moderator looks it up</b><span>In the certifier’s public database: FSC, BPI and TÜV Austria all publish one.</span></li>
        <li><b>Supplier is stamped</b><span>Their listings show “Claims checked”. Changing a certificate sends it back for checking.</span></li>
    </ol>
    <p class="fine">This is a paperwork check, not a lab test of the packaging. If a listing’s claim looks wrong, report it from the listing page and a moderator will look again.</p></section>
</div>

<?php elseif($slug==='how-it-works'):?>
<div class="wrap section guide">
    <div class="head"><div><h1>How buying sustainable packaging works</h1><p class="muted">Tuckleaf connects small brands with independent packaging suppliers and packaging pros. You request here, the supplier confirms and invoices you directly.</p></div></div>
    <div class="steps-cols">
        <section><h2>Ordering packaging</h2><ol class="steps">
            <li><b>Compare listings</b><span>Each one shows its price ladder, minimum order, lead time and the certificates behind its claims.</span></li>
            <li><b>Try a sample</b><span>Most listings send one sample per buyer, free or for a small shipping fee.</span></li>
            <li><b>Send an order request</b><span>Choose a quantity in whole cases and a delivery option. The units are held for you straight away.</span></li>
            <li><b>The supplier confirms and invoices</b><span>You agree payment terms in messages. They mark it shipped with a tracking number.</span></li>
            <li><b>Mark it received and review</b><span>Once it arrives, mark it received and rate the packaging.</span></li>
        </ol></section>
        <section><h2>Booking a packaging pro</h2><ol class="steps">
            <li><b>Pick a time</b><span>Each service shows open start times for the next few weeks.</span></li>
            <li><b>Request the booking</b><span>The time is held while the pro confirms.</span></li>
            <li><b>Get the link or address</b><span>It appears in your messages once the pro confirms.</span></li>
            <li><b>Meet, then review</b><span>The pro invoices you for the hours and marks the session done. Then you can review it.</span></li>
        </ol></section>
    </div>
    <section class="section-sm"><h2>Questions</h2>
        <div class="faq"><?php foreach(tlt_faq() as [$q,$a]):?><details><summary><?=esc_html($q)?><?=tlt_icon('chevron-down',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?></div>
    </section>
</div>

<?php elseif($slug==='sell'):?>
<div class="wrap section sell">
    <div class="sell-hero">
        <div>
            <h1>Sell sustainable packaging to brands that want it</h1>
            <p class="lede">List your products with volume tiers, minimums and sample terms, or your design and consulting hours. Buyers send requests, the units or hours are held for them, and you confirm and invoice on your own terms.</p>
            <div class="row-actions">
                <a class="btn signal" href="<?=esc_url($member?tkl_url('account',['tab'=>tkl_is_supplier()?'profile':'settings']):tkl_url('join',['role'=>'supplier']))?>"><?=$member?'Set up your supplier profile':'Sell packaging'?></a>
                <?php if(!$member):?><a class="btn line" href="<?=esc_url(tkl_url('join',['role'=>'pro']))?>">Offer services</a><?php endif?>
            </div>
            <p class="fine">No listing fees or commission in this first version.</p>
        </div>
        <img src="<?=esc_url(tlt_asset('flatlay.webp'))?>" width="977" height="733" alt="Gifts wrapped in plain kraft paper" loading="lazy">
    </div>
    <section class="calc-wrap" id="calc">
        <div><h2>What a month of orders could bring in</h2><p class="muted">Before Tuckleaf fees, which are zero for now. Change the numbers to match your line.</p></div>
        <form class="calc" onsubmit="return false">
            <label>Orders a month <output id="o-orders">12</output><input type="range" id="c-orders" min="1" max="80" value="12"></label>
            <label>Units per order <output id="o-units">1,000</output><input type="range" id="c-units" min="100" max="20000" step="100" value="1000"></label>
            <label>Your price per unit <output id="o-price">$0.60</output><input type="range" id="c-price" min="0.05" max="10" step="0.01" value="0.6"></label>
            <label>Your cost per unit <output id="o-cost">$0.38</output><input type="range" id="c-cost" min="0.01" max="8" step="0.01" value="0.38"></label>
            <div class="calc-out" aria-live="polite"><span>Gross margin each month</span><b id="c-net">$0</b><small id="c-detail"></small></div>
        </form>
    </section>
    <section class="section-sm"><h2>Getting started</h2><ol class="steps row">
        <li><b>Create a supplier account</b><span>Add your company, location, and the certificates you hold with their numbers.</span></li>
        <li><b>List a product or service</b><span>Photo, specs, price tiers, case pack, stock and lead time. Or an hourly rate and open times.</span></li>
        <li><b>Get approved</b><span>A moderator reviews each listing and checks your certificates, usually within a day.</span></li>
        <li><b>Confirm and invoice</b><span>Confirm or decline requests in your inbox, mark orders shipped, and invoice buyers directly.</span></li>
    </ol></section>
</div>

<?php else:?>
<div class="wrap section prose-page">
    <?php if(is_404()):?>
    <h1>We couldn’t find that page</h1><p>It may have moved, or the listing may have been paused by its supplier.</p><p><a class="btn signal" href="<?=esc_url(tkl_url('shop'))?>">Shop sustainable packaging</a></p>
    <?php else: while(have_posts()):the_post();?>
    <h1><?php the_title()?></h1><div class="prose"><?php the_content()?></div>
    <?php endwhile; endif?>
</div>
<?php endif;
