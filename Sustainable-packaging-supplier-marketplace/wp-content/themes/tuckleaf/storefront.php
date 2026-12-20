<?php
defined('ABSPATH') || exit;
$items=tkl_live_items();
$products=array_values(array_filter($items,fn($p)=>!tkl_is_service($p)));
$services=array_values(array_filter($items,'tkl_is_service'));
// The price board shows the listings with the deepest volume discount that are in stock.
$board=array_filter($products,fn($p)=>tkl_left($p)>=tkl_moq($p) && count(tkl_tiers($p))>=3);
usort($board,fn($a,$b)=>(tkl_best($a)/tkl_from($a))<=>(tkl_best($b)/tkl_from($b)));
$board=array_slice($board,0,4);
// Low minimums: the smallest first order in dollars.
$low=array_filter($products,fn($p)=>tkl_left($p)>=tkl_moq($p));
usort($low,fn($a,$b)=>tkl_moq($a)*tkl_from($a)<=>tkl_moq($b)*tkl_from($b));
$suppliers=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,$products)));
$cat_counts=array_count_values(array_map(fn($p)=>tkl_meta($p,'cat'),$products));
$checked=count(array_filter($suppliers,fn($u)=>tkl_certs($u) && tkl_verified($u)));
?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <p class="eyebrow"><?=tlt_icon('leaf',16)?>Sustainable packaging supplier marketplace</p>
        <h1>Packaging that ships well and <em>ends well.</em></h1>
        <p class="lede">Order compostable, recyclable and reusable packaging from independent US suppliers at volume prices you can see up front. Try a sample first, or book a packaging pro to plan the switch.</p>
        <form class="search" action="<?=esc_url(tkl_url('shop'))?>" role="search" data-search>
            <fieldset class="search-kind"><legend class="sr">Looking for</legend>
                <label><input type="radio" name="look" value="shop" checked data-action="<?=esc_url(tkl_url('shop'))?>" data-hint="Mailers, compostable pouch, amber jar"><span><?=tlt_icon('package',16)?>Packaging</span></label>
                <label><input type="radio" name="look" value="services" data-action="<?=esc_url(tkl_url('services'))?>" data-hint="Dieline, footprint audit, prototype"><span><?=tlt_icon('pen-tool',16)?>Book a pro</span></label>
            </fieldset>
            <div class="search-row">
                <label class="search-q"><span class="sr">What are you looking for?</span><?=tlt_icon('search',20)?><input name="q" type="search" placeholder="Mailers, compostable pouch, amber jar"></label>
                <label class="search-end" data-only="shop"><span class="sr">End of life</span><?=tlt_icon('recycle',18)?><select name="end"><option value="">Any end of life</option><?php foreach(TKL_END as $k=>[$label]):?><option value="<?=esc_attr($k)?>"><?=esc_html($label)?></option><?php endforeach?></select></label>
                <button class="btn signal">Search</button>
            </div>
        </form>
        <?php if($products):?>
        <ul class="proof">
            <li><b data-count="<?=count($products)?>"><?=count($products)?></b> packaging listings</li>
            <li><b data-count="<?=count($suppliers)?>"><?=count($suppliers)?></b> independent suppliers</li>
            <li><b data-count="<?=$checked?>"><?=$checked?></b> with certificates checked</li>
        </ul>
        <?php else:?>
        <p><a class="text-link" href="<?=esc_url(tkl_url('sell'))?>">List your packaging or services</a></p>
        <?php endif?>
    </div>
    <?php if($board):?>
    <figure class="board" aria-labelledby="board-cap">
        <div class="board-head"><span><?=tlt_icon('trending-down',16)?>Unit price board</span><span class="live"><i></i>Live stock</span></div>
        <ol class="board-rows">
        <?php foreach($board as $i=>$p):$tiers=tkl_tiers($p);$top=$tiers[0][1];$save=round((1-tkl_best($p)/$top)*100);?>
            <li style="--i:<?=$i?>">
                <a href="<?=esc_url(get_permalink($p))?>" aria-label="<?=esc_attr($p->post_title.': '.tlt_unit($top).' at '.tkl_num($tiers[0][0]).' falling to '.tlt_unit(tkl_best($p)).' at '.tkl_num(end($tiers)[0]))?>">
                    <img src="<?=esc_url(tkl_media($p))?>" width="56" height="56" alt="">
                    <span class="board-name"><b><?=esc_html($p->post_title)?></b><small><?=esc_html(tkl_company((int)$p->post_author))?> · <?=esc_html(tkl_num(tkl_left($p)))?> in stock</small></span>
                    <span class="board-steps" aria-hidden="true"><?php foreach($tiers as $n=>[$q,$pr]):?><i style="--h:<?=round($pr/$top*100)?>%;--n:<?=$n?>"></i><?php endforeach?></span>
                    <span class="board-price"><b data-money="<?=esc_attr(tkl_best($p))?>" data-from="<?=esc_attr($top)?>"><?=esc_html(tlt_unit(tkl_best($p)))?></b><small>at <?=esc_html(tkl_num(end($tiers)[0]))?>+</small></span>
                    <span class="drop">−<?=$save?>%</span>
                </a>
            </li>
        <?php endforeach?>
        </ol>
        <figcaption id="board-cap">Each step is a volume tier. Order more and the unit price drops: the figure on the right is the best tier.</figcaption>
        <span class="board-stamp" aria-hidden="true"><?=tlt_icon('badge-check',18)?>Claims<br>checked</span>
    </figure>
    <?php else:?>
    <img class="hero-photo" src="<?=esc_url(tlt_asset('flatlay.webp'))?>" alt="">
    <?php endif?>
</div>
</section>

<?php if($cat_counts):?>
<section class="section wrap cats-band">
    <h2 class="sr">Shop by category</h2>
    <ul class="cats">
    <?php foreach(TKL_CATEGORIES as $key=>[$label,$icon]):if(empty($cat_counts[$key]))continue;?>
        <li><a href="<?=esc_url(tkl_url('shop',['category'=>$key]))?>"><span class="cat-icon"><?=tlt_icon($icon,24)?></span><b><?=esc_html($label)?></b><small><?=(int)$cat_counts[$key]?> listed</small></a></li>
    <?php endforeach?>
    </ul>
</section>

<?php endif?>
<?php if($low):?>
<section class="section wrap">
    <div class="head"><div><h2>Low minimums, real volume prices</h2><p class="muted">Start small to test a size or a supplier. Every listing shows its full price ladder, so you know what the next tier costs.</p></div><a class="text-link" href="<?=esc_url(tkl_url('shop',['sort'=>'moq']))?>">See lowest minimums</a></div>
    <div class="grid rail"><?php foreach(array_slice($low,0,4) as $i=>$p)tlt_card($p,$i)?></div>
</section>
<?php endif?>

<?php if($services):?>
<section class="section band-ink">
<div class="wrap">
    <div class="head"><div><h2>Book a packaging pro</h2><p>Designers, prototypers and footprint auditors who know these suppliers. Pick an open time, and the pro confirms within a day.</p></div><a class="text-link light" href="<?=esc_url(tkl_url('services'))?>">All services</a></div>
    <div class="grid rail"><?php foreach(array_slice($services,0,4) as $i=>$p)tlt_card($p,$i)?></div>
</div>
</section>
<?php endif?>

<section class="section wrap split">
    <div>
        <h2>What sustainable packaging costs per unit</h2>
        <p class="muted">The unit price at 1,000 units across every listing in a category, lowest to highest. The dot marks the typical price.</p>
        <div class="spreads" data-reveal>
        <?php
        $spreads=array_filter(array_map(fn($key)=>tlt_spread(array_filter($products,fn($p)=>tkl_meta($p,'cat')===$key)),array_combine(array_keys(TKL_CATEGORIES),array_keys(TKL_CATEGORIES))));
        uasort($spreads,fn($a,$b)=>$a['mid']<=>$b['mid']);
        $spreads=array_slice($spreads,0,6,true);
        $max=$spreads?max(array_map(fn($s)=>$s['high'],$spreads))*1.1:1;
        foreach($spreads as $key=>$s):?>
            <div class="spread" style="--a:<?=min(100,$s['low']/$max*100)?>%;--b:<?=min(100,$s['high']/$max*100)?>%;--m:<?=min(100,$s['mid']/$max*100)?>%">
                <span class="spread-name"><?=tlt_icon(TKL_CATEGORIES[$key][1],16)?><?=esc_html(TKL_CATEGORIES[$key][0])?></span>
                <span class="spread-track" aria-hidden="true"><i></i><em></em></span>
                <span class="spread-vals"><?=esc_html(round($s['low'],2)==round($s['high'],2)?tlt_unit($s['low']):tlt_unit($s['low']).'–'.tlt_unit($s['high']))?></span>
            </div>
        <?php endforeach?>
        </div>
        <p><a class="btn line" href="<?=esc_url(tkl_url('prices'))?>">Open the price guide</a> <a class="text-link" href="<?=esc_url(tkl_url('compare'))?>">Compare listings side by side</a></p>
    </div>
    <div>
        <h2>Independent suppliers</h2>
        <div class="supplier-list">
        <?php foreach(array_slice($suppliers,0,4) as $u)tlt_supplier_card($u)?>
        </div>
        <p><a class="text-link" href="<?=esc_url(tkl_url('suppliers'))?>">See all suppliers</a></p>
    </div>
</section>

<section class="section claims-band">
<div class="wrap claims-grid">
    <div>
        <h2>Every green claim, checked.</h2>
        <p>“Compostable” and “FSC” only appear on a listing when the supplier holds the certificate behind it. A moderator looks up each certificate number in the certifier’s public register before the listing shows <b>Claims checked</b>.</p>
        <ol class="steps-list" data-reveal>
            <li style="--i:0"><span>1</span><p><b>Supplier adds certificates</b> with their numbers. Only moderators see the numbers.</p></li>
            <li style="--i:1"><span>2</span><p><b>Claims unlock.</b> No BPI certificate, no “industrial compostable” option.</p></li>
            <li style="--i:2"><span>3</span><p><b>A moderator checks</b> each number against the register, then stamps the supplier.</p></li>
        </ol>
        <a class="btn signal" href="<?=esc_url(tkl_url('certifications'))?>">How we check claims</a>
    </div>
    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
        <?php for($r=0;$r<2;$r++)foreach(TKL_CERTS as $name=>$desc):?><span class="cert-chip"><?=tlt_icon('stamp',18)?><?=esc_html($name)?></span><?php endforeach?>
        </div>
        <div class="marquee-track reverse">
        <?php for($r=0;$r<2;$r++)foreach(TKL_END as [$label,$icon]):?><span class="cert-chip quiet"><?=tlt_icon($icon,18)?><?=esc_html($label)?></span><?php endforeach?>
        </div>
    </div>
</div>
</section>

<section class="section wrap">
    <div class="head"><div><h2>From brands that ordered here</h2></div><a class="text-link" href="<?=esc_url(tkl_url('reviews'))?>">Read all reviews</a></div>
    <?php tlt_reviews_list(0,3)?>
</section>

<section class="section wrap sell-band">
    <img src="<?=esc_url(tlt_asset('sell.webp'))?>" width="854" height="641" alt="Stacked cardboard boxes ready to ship" loading="lazy">
    <div>
        <h2>Make or sell better packaging?</h2>
        <p>List your products with volume tiers, minimums and sample terms, or offer design and consulting hours. Buyers send requests, you confirm and invoice. No listing fees in this first version.</p>
        <a class="btn" href="<?=esc_url(tkl_url('sell'))?>">Sell on Tuckleaf</a>
    </div>
</section>
