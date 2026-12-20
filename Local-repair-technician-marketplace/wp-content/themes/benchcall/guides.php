<?php
defined('ABSPATH') || exit;
$all=bcl_posts('service');
$prices_by=function($key,$value)use($all){
    return array_map(fn($p)=>(float)bcl_meta($p,'price'),array_filter($all,fn($p)=>is_array(bcl_meta($p,$key))?in_array($value,bcl_meta($p,$key),true):bcl_meta($p,$key)===$value));
};
$faq_list=function($rows){ ?>
<div class="faq">
<?php foreach($rows as [$q,$a]):?><details><summary><?=esc_html($q)?><?=bct_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?>
</div>
<?php };
?>
<div class="wrap section guide">
<?php if(is_page('pricing')):
    $cats=[];
    foreach(BCL_CATEGORIES as $c=>$icon){
        $rows=array_values(array_filter($all,fn($p)=>bcl_meta($p,'category')===$c));
        if(!$rows)continue;
        $v=array_map(fn($p)=>(float)bcl_meta($p,'price'),$rows);
        $cats[$c]=['icon'=>$icon,'n'=>count($rows),'lo'=>min($v),'md'=>bcl_median($v),'hi'=>max($v),
            'callout'=>bcl_median(array_map(fn($p)=>(float)bcl_meta($p,'callout'),$rows)),'warranty'=>bcl_median(array_map(fn($p)=>(int)bcl_meta($p,'warranty'),$rows))];
    }
    $top=$cats?max(array_column($cats,'hi')):1;
    $rows=$all;
    usort($rows,fn($a,$b)=>(float)bcl_meta($a,'price')<=>(float)bcl_meta($b,'price'));
    $headline=array_slice($cats,0,4,true);
?>
<p class="eyebrow"><?=bct_icon('receipt',16)?>Repair price index</p>
<h1>How much does a repair cost in Austin?</h1>
<p class="lede">Technicians on Benchcall set a price per device, plus a callout fee if they travel to you. These figures come from the <?=count($all)?> listings live right now, so they move as technicians join and change their prices.</p>
<?php if(!$cats):?>
<p class="panel" id="index">Prices will appear here when technicians publish their first listings. <a class="text-link" href="<?=esc_url(bcl_url('fix-with-us'))?>">List your repair services</a></p>
<?php else:?>
<div class="stats" data-reveal>
    <?php foreach($headline as $c=>$s):?><div><b data-count="<?=esc_attr(round($s['md']))?>" data-prefix="$"><?=esc_html(bcl_money(round($s['md'])))?></b><span>median <?=esc_html(strtolower($c))?> repair, per device</span></div><?php endforeach?>
</div>

<section class="estimator" id="estimator" aria-labelledby="est-title" data-reveal data-cats="<?=esc_attr(wp_json_encode(array_map(fn($s)=>[$s['lo'],$s['md'],$s['hi'],$s['callout']],$cats)))?>">
    <div class="est-head"><h2 id="est-title">What would your repair cost?</h2>
        <div class="est-controls">
            <label>Device<select id="est-cat"><?php foreach($cats as $c=>$s):?><option><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label class="range"><span>Devices <output id="est-n">1</output></span><input type="range" id="est-items" min="1" max="<?=BCL_MAX_ITEMS?>" value="1"></label>
            <label class="switch small"><input type="checkbox" id="est-visit" checked><span>At my place</span></label>
        </div></div>
    <ul class="bars">
        <li data-k="0"><span class="bar-label">Lowest listed</span><span class="meter"><i></i></span><b>$0</b></li>
        <li data-k="1"><span class="bar-label">Median</span><span class="meter"><i></i></span><b>$0</b></li>
        <li data-k="2"><span class="bar-label">Highest listed</span><span class="meter"><i></i></span><b>$0</b></li>
    </ul>
    <p class="fine">Price per device × devices, plus the median callout fee for that category when the technician comes to you. Multi-device prices on each listing can bring the total down.</p>
</section>

<h2 class="spaced" id="index">Price index by category</h2>
<div class="tablebox"><table class="index-table">
<caption class="sr">Lowest, median and highest price per device by repair category</caption>
<thead><tr><th scope="col">Category</th><th scope="col">Listings</th><th scope="col">Lowest</th><th scope="col">Median</th><th scope="col">Highest</th><th scope="col" class="range-col">Range</th><th scope="col">Median warranty</th></tr></thead>
<tbody>
<?php foreach($cats as $c=>$s):?>
<tr><th scope="row"><a class="text-link" href="<?=esc_url(bcl_url('repairs',['category'=>$c]))?>"><?=bct_icon($s['icon'],17)?><?=esc_html($c)?></a></th><td><?=$s['n']?></td><td><?=esc_html(bcl_money($s['lo']))?></td><td><b><?=esc_html(bcl_money(round($s['md'])))?></b></td><td><?=esc_html(bcl_money($s['hi']))?></td>
<td class="range-col"><span class="r-track" aria-hidden="true"><i style="--a:<?=round($s['lo']/$top*100,1)?>%;--b:<?=round(max($s['hi']-$s['lo'],$top*.012)/$top*100,1)?>%"></i><em style="--m:<?=round($s['md']/$top*100,1)?>%"></em></span></td><td><?=(int)$s['warranty']?> days</td></tr>
<?php endforeach?>
</tbody></table></div>

<h2 class="spaced">Every listing, cheapest first</h2>
<div class="tablebox"><table>
<caption class="sr">All listings with price per device, callout fee, warranty and a total for two devices at home</caption>
<thead><tr><th scope="col">Listing</th><th scope="col">Per device</th><th scope="col">Multi-device</th><th scope="col">Callout</th><th scope="col">Warranty</th><th scope="col">2 devices, at your place</th></tr></thead>
<tbody>
<?php foreach($rows as $p):$visit=in_array('At your place',(array)bcl_meta($p,'modes'),true);$two=bcl_quote($p,2,$visit?'At your place':'');?>
<tr><th scope="row"><a class="text-link" href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><small><?=esc_html(get_the_author_meta('display_name',$p->post_author).', '.bcl_meta($p,'category'))?></small></th>
<td><?=esc_html(bcl_money(bcl_meta($p,'price')))?></td><td><?=(float)bcl_meta($p,'multi_price')?esc_html(bcl_money(bcl_meta($p,'multi_price'))).' from '.BCL_MULTI_FROM:'–'?></td><td><?=(float)bcl_meta($p,'callout')?esc_html(bcl_money(bcl_meta($p,'callout'))):'None'?></td><td><?=(int)bcl_meta($p,'warranty')?> days</td>
<td><?=!$visit?'Bench or pickup only':((int)bcl_meta($p,'max_items')<2?'1 device per job':esc_html(bcl_money($two['total'])))?></td></tr>
<?php endforeach?>
</tbody></table></div>
<?php endif?>
<h2 class="spaced">Price questions</h2>
<?php $faq_list(bct_price_faq())?>

<?php elseif(is_page('compare')):
    $median=round(bcl_median(array_map(fn($p)=>(float)bcl_meta($p,'price'),$all)));
    $same_day=count(array_filter($all,fn($p)=>in_array('Same-day fix',(array)bcl_meta($p,'includes'),true)));
?>
<p class="eyebrow"><?=bct_icon('scale',16)?>Comparison</p>
<h1>Local repair technician vs brand service vs mail-in vs DIY</h1>
<p class="lede">Four ways to get a broken device working again. Here’s how they compare on cost, how long you’re without the device, warranty and who handles your data. Benchcall figures are live medians from this site.</p>
<div class="compare-cards" data-reveal>
    <article class="pick"><span class="badge"><?=bct_icon('wrench',16)?>Local technician</span><h2>Fixed nearby, often the same day</h2><p>An independent tech fixes it at your place, at their bench or by pickup. You meet the person doing the work.</p><b><?=$all?esc_html(bcl_money($median)):'Pending listings'?></b><small>median price per device on Benchcall, <?=$same_day?> listing<?=$same_day===1?'':'s'?> with same-day fixes</small></article>
    <article><span class="badge muted-badge"><?=bct_icon('store',16)?>Brand service center</span><h2>Official parts, longer queues</h2><p>The manufacturer’s own service or an authorized shop. Usually genuine parts, but appointments and shipping can take days.</p><b>Varies</b><small>often higher for out-of-warranty repairs</small></article>
    <article><span class="badge muted-badge"><?=bct_icon('package',16)?>Mail-in repair</span><h2>Ship it, wait, ship it back</h2><p>Convenient if nobody fixes your device locally, but you’re without it for a week or more and it travels twice.</p><b>Varies</b><small>plus shipping and insurance</small></article>
    <article><span class="badge muted-badge"><?=bct_icon('hammer',16)?>Do it yourself</span><h2>Cheapest, if it goes well</h2><p>Parts and a guide cost little. Tools, glue, tiny cables and the risk of a second fault are on you.</p><b>Parts only</b><small>no warranty on your own labor</small></article>
</div>
<div class="tablebox spaced"><table class="compare">
<caption class="sr">Local technician, brand service, mail-in and DIY compared</caption>
<thead><tr><th scope="col"></th><th scope="col">Local technician</th><th scope="col">Brand service</th><th scope="col">Mail-in</th><th scope="col">DIY</th></tr></thead>
<tbody>
<tr><th scope="row">Time without your device</th><td>Hours, often same day</td><td>Days</td><td>A week or more</td><td>As long as it takes</td></tr>
<tr><th scope="row">Where it’s fixed</th><td>Your place, their bench, or pickup</td><td>Store or depot</td><td>A remote workshop</td><td>Your table</td></tr>
<tr><th scope="row">Your data</th><td>Can stay in sight while it’s fixed</td><td>Often reset or backed up first</td><td>Leaves your hands</td><td>Yours to protect</td></tr>
<tr><th scope="row">Warranty</th><td>30–365 days, stated per listing</td><td>Usually 90 days or more</td><td>Varies by company</td><td>Parts only, if any</td></tr>
<tr><th scope="row">Older or unusual devices</th><td>Often, ask with a quote</td><td>Often refused once out of support</td><td>Sometimes</td><td>If parts exist</td></tr>
<tr><th scope="row">Price on Benchcall</th><td><?=$all?esc_html(bcl_money($median)):'Pending listings'?> median per device</td><td>–</td><td>–</td><td>–</td></tr>
</tbody></table></div>

<h2 class="spaced">Which way to get it fixed?</h2>
<div class="tablebox"><table>
<caption class="sr">The four repair options on Benchcall compared</caption>
<thead><tr><th scope="col">Option</th><th scope="col">Best for</th><th scope="col">Median per device</th><th scope="col">Listings</th></tr></thead>
<tbody>
<?php $best=['At your place'=>'Appliances, bikes and anything heavy','Pickup & return'=>'Bench repairs when you can’t get across town','Drop-off at the bench'=>'Phones, watches and quick fixes while you wait','Video diagnosis'=>'Not sure what’s wrong, or whether it’s worth fixing'];
foreach(BCL_MODES as $m=>$icon):$v=$prices_by('modes',$m);?>
<tr><th scope="row"><?=bct_icon($icon,17)?> <?=esc_html($m)?></th><td><?=esc_html($best[$m])?></td><td><?=$v?esc_html(bcl_money(round(bcl_median($v)))):'–'?></td><td><a class="text-link" href="<?=esc_url(bcl_url('repairs',['mode'=>$m]))?>"><?=count($v)?> listing<?=count($v)===1?'':'s'?></a></td></tr>
<?php endforeach?>
</tbody></table></div>
<div class="cta-band"><h2>Compare real technicians near you</h2><a class="btn go" href="<?=esc_url(bcl_url('repairs'))?>">Find a repair technician</a></div>

<?php elseif(is_page('reviews')):
    $reviews=bcl_reviews();
    $stars=array_map(fn($r)=>(int)bcl_meta($r,'stars'),$reviews);
?>
<p class="eyebrow"><?=bct_icon('star',16)?>Customer reviews</p>
<h1>Repair technician reviews from Austin customers</h1>
<p class="lede">Only customers who confirmed their repair works can leave a review, and a moderator reads every one before it’s published.</p>
<?php if($reviews):?>
<div class="stats" data-reveal>
    <div><b data-count="<?=count($reviews)?>"><?=count($reviews)?></b><span>published reviews</span></div>
    <div><b><?=esc_html(number_format(array_sum($stars)/count($stars),2))?></b><span>average stars</span></div>
    <div><b data-count="<?=round(count(array_filter($stars,fn($s)=>$s===5))/count($stars)*100)?>"><?=round(count(array_filter($stars,fn($s)=>$s===5))/count($stars)*100)?></b><span>percent five-star</span></div>
</div>
<?php endif?>
<?php bct_reviews_list()?>

<?php elseif(is_page('how-it-works')):?>
<p class="eyebrow"><?=bct_icon('shield-check',16)?>Booking guide</p>
<h1>How booking a repair technician works</h1>
<p class="lede">Benchcall connects you with independent technicians who fix devices at your place, at their bench or by pickup. Here’s what happens from your first search to a working device.</p>
<ol class="timeline" data-reveal>
    <li><h2>Find a technician who’s free</h2><p>Search by device, date, time window and neighborhood. Results only show listings open at that time, from technicians who cover your area. Filter by warranty, price per device or what’s included.</p></li>
    <li><h2>Request a time, or ask for a quote</h2><p>Choose how it should be fixed and describe the fault. A request reserves nothing until the technician accepts, unless the listing has Instant book. Not sure what’s wrong? Ask a question, and the technician can reply with a custom quote.</p></li>
    <li><h2>The technician accepts</h2><p>For visits and pickups, your address is shared only now. For drop-offs, you get the bench address. Agree the details and payment method in the job’s messages.</p></li>
    <li><h2>It gets fixed, and you check it</h2><p>The technician marks the job repaired. You test the device, then confirm it works, or say it’s still faulty and the job stays open.</p></li>
    <li><h2>Warranty and review</h2><p>Your repair warranty starts the day you confirm, and the end date is saved in the job. Then you can leave a review, which a moderator checks before it’s published.</p></li>
</ol>
<h2 class="spaced">What each status means</h2>
<dl class="status-key" data-reveal>
    <div><dt><span class="status s-enquiry">Question</span></dt><dd>You asked the technician something. Nothing is booked.</dd></div>
    <div><dt><span class="status s-offered">Quote sent</span></dt><dd>The technician proposed a time, devices and a total. Accept it to book.</dd></div>
    <div><dt><span class="status s-requested">Requested</span></dt><dd>Waiting for the technician to accept your request.</dd></div>
    <div><dt><span class="status s-confirmed">Confirmed</span></dt><dd>The time is booked and nobody else can take it.</dd></div>
    <div><dt><span class="status s-repaired">Check the fix</span></dt><dd>The technician says it’s repaired. Test it and confirm.</dd></div>
    <div><dt><span class="status s-completed">Completed</span></dt><dd>You confirmed it works. The warranty is running and you can review.</dd></div>
</dl>
<h2 class="spaced">Questions</h2>
<?php $faq_list(bct_faq())?>

<?php elseif(is_page('fix-with-us')):
    $median=round(bcl_median(array_map(fn($p)=>(float)bcl_meta($p,'price'),$all))?:95);
?>
<div class="supply-hero">
    <div>
        <p class="eyebrow"><?=bct_icon('tool-case',16)?>For technicians</p>
        <h1>Fix for Austin, on your terms</h1>
        <p class="lede">Publish up to <?=BCL_MAX_SERVICES?> repair listings. Set your price per device, callout fee, warranty and working windows, and choose the neighborhoods you cover. Block the time you’re busy, accept the jobs you want and quote the rest.</p>
        <a class="btn go" href="<?=esc_url(is_user_logged_in()?bcl_url('account',['tab'=>'listings']):bcl_url('join',['role'=>'tech']))?>"><?=is_user_logged_in()?'Manage my listings':'Create a technician account'?></a>
    </div>
    <div class="photo-frame"><img src="<?=esc_url(bct_asset('tools.webp'))?>" width="1200" height="760" alt="Screwdrivers, spanners and small parts laid out on a workbench mat"></div>
</div>
<section class="estimator calc" id="calc" aria-labelledby="calc-title" data-reveal>
    <h2 id="calc-title">Estimate your monthly earnings</h2>
    <div class="calc-grid">
        <div class="calc-inputs">
            <label class="range"><span>Price per device <output id="o-price">$<?=$median?></output></span><input type="range" id="c-price" min="25" max="300" step="5" value="<?=$median?>"></label>
            <label class="range"><span>Jobs per week <output id="o-jobs">8</output></span><input type="range" id="c-jobs" min="1" max="30" value="8"></label>
            <label class="range"><span>Callout fee, half your jobs <output id="o-callout">$25</output></span><input type="range" id="c-callout" min="0" max="80" step="5" value="25"></label>
            <label class="range"><span>Parts, share of price <output id="o-parts">30%</output></span><input type="range" id="c-parts" min="0" max="60" step="5" value="30"></label>
        </div>
        <div class="calc-out" aria-live="polite"><small>You’d keep about</small><b id="c-net">$0</b><span id="c-detail"></span><small class="fine">Benchcall charges no commission in this version. Customers pay you directly. Before tax, fuel and tools. A month is 4.3 weeks.</small></div>
    </div>
</section>
<h2 class="spaced">How it works for technicians</h2>
<ol class="steps plain" data-reveal>
    <li><span class="num">1</span><?=bct_icon('id-card',26)?><h3>Create your profile</h3><p>Add your specialty, bench neighborhood and certification, such as CompTIA A+ or EPA 608.</p></li>
    <li><span class="num">2</span><?=bct_icon('list',26)?><h3>Publish listings</h3><p>Repairs covered, price per device, multi-device price, callout fee, warranty, windows and notice. A moderator reviews each listing.</p></li>
    <li><span class="num">3</span><?=bct_icon('calendar-days',26)?><h3>Take the jobs you want</h3><p>Accept or decline requests, send custom quotes and block time. Instant book and same-day jobs are optional.</p></li>
</ol>
<h2 class="spaced">Before you start</h2>
<ul class="features wide">
    <li><?=bct_icon('badge-check',19)?>Hold the licences and certifications your trade needs, such as EPA Section 608 for refrigerant work.</li>
    <li><?=bct_icon('shield-check',19)?>Carry liability insurance for work in customers’ homes, and honor the warranty you list.</li>
    <li><?=bct_icon('lock',19)?>Treat customer data with care: don’t open files, and tell customers before anything could wipe a device.</li>
</ul>

<?php else:?>
<?php if(is_404()):?>
<div class="not-found"><div class="nf-code" aria-hidden="true">4<span><?=bct_icon('cog',64)?></span>4</div><h1>This page needs a repair</h1><p class="lede">The page may have moved, or a listing may have been paused by its technician.</p><a class="btn go" href="<?=esc_url(bcl_url('repairs'))?>">Find a repair technician</a></div>
<?php else: while(have_posts()):the_post();?>
<h1><?php the_title()?></h1>
<div class="prose"><?php the_content()?></div>
<?php endwhile; endif?>
<?php endif?>
</div>
