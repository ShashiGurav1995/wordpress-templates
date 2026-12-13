<?php
defined('ABSPATH') || exit;
$items=lwk_live_items();
$products=array_values(array_filter($items,fn($p)=>!lwk_is_tasting($p)));
$tastings=array_values(array_filter($items,'lwk_is_tasting'));
// The shelf shows the freshest batches that are still in stock.
$fresh=array_filter($products,fn($p)=>lwk_left($p)>0);
usort($fresh,fn($a,$b)=>strcmp(lwk_meta($b,'made'),lwk_meta($a,'made')));
$shelf=array_slice($fresh,0,5);
// Running low: the smallest share of the batch left.
$low=array_filter($products,fn($p)=>lwk_left($p)>0);
usort($low,fn($a,$b)=>lwk_left($a)/max(1,(int)lwk_meta($a,'batch_size'))<=>lwk_left($b)/max(1,(int)lwk_meta($b,'batch_size')));
$makers=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,$items)));
$cat_counts=array_count_values(array_map(fn($p)=>lwk_meta($p,'cat'),$products));
?>
<section class="hero">
<div class="wrap hero-grid">
    <div class="hero-copy">
        <h1>Small-batch food, straight from Hudson Valley kitchens.</h1>
        <p class="lede">Order cheese, jam, ferments, honey and bread from licensed local makers and pick it up at their door. Or book a seat at their table for a tasting or class.</p>
        <form class="search" action="<?=esc_url(lwk_url('shop'))?>" role="search" data-search>
            <fieldset class="search-kind"><legend class="sr">Looking for</legend>
                <label><input type="radio" name="kind" value="" checked data-action="<?=esc_url(lwk_url('shop'))?>"><span>Food</span></label>
                <label><input type="radio" name="kind" value="tasting" data-action="<?=esc_url(lwk_url('tastings'))?>"><span>Tastings and classes</span></label>
            </fieldset>
            <div class="search-row">
                <label class="search-q"><span class="sr">What are you looking for?</span><?=lwt_icon('search',20)?><input name="q" type="search" placeholder="Raspberry jam, kimchi, a maker"></label>
                <label class="search-town"><span class="sr">Town</span><?=lwt_icon('map-pin',18)?><select name="town"><option value="">Any town</option><?php foreach(LWK_TOWNS as $t):?><option><?=esc_html($t)?></option><?php endforeach?></select></label>
                <button class="btn beet">Search</button>
            </div>
        </form>
        <p class="hot"><span>Popular:</span>
            <?php foreach(['sweet','cheese','heat','bakery'] as $c):?><a href="<?=esc_url(lwk_url('shop',['cat'=>$c]))?>"><?=esc_html(LWK_CATEGORIES[$c][0])?></a><?php endforeach?>
        </p>
    </div>
    <?php if($shelf):?>
    <figure class="board" aria-labelledby="board-cap">
        <ol class="shelf">
        <?php foreach($shelf as $i=>$p):
            $size=max(1,(int)lwk_meta($p,'batch_size'));$left=lwk_left($p);?>
            <li class="slot" style="--i:<?=$i?>">
                <a href="<?=esc_url(get_permalink($p))?>" aria-label="<?=esc_attr($p->post_title.', '.$left.' of '.$size.' left, '.lwk_money(lwk_meta($p,'price')))?>">
                    <span class="jar" style="--level:<?=round($left/$size*100)?>%;--tone:<?=esc_attr(lwt_tone(lwk_meta($p,'cat')))?>" aria-hidden="true">
                        <span class="lid"></span><span class="fill"></span><span class="glass"></span>
                        <span class="jar-label"><?=esc_html(lwk_meta($p,'batch'))?></span>
                    </span>
                    <span class="slot-name"><?=esc_html($p->post_title)?></span>
                    <span class="slot-left"><b data-count="<?=$left?>"><?=$left?></b> left, <?=esc_html(lwk_money(lwk_meta($p,'price')))?></span>
                </a>
            </li>
        <?php endforeach?>
        </ol>
        <figcaption id="board-cap">This week’s batches. Each jar shows how much is left, and it drops as people order.</figcaption>
    </figure>
    <?php endif?>
</div>
</section>

<?php if($low):?>
<section class="section wrap">
    <div class="head"><div><h2>Almost gone from this batch</h2><p class="muted">Small batches sell out. When they’re gone, the maker starts the next one.</p></div><a class="text-link" href="<?=esc_url(lwk_url('shop',['sort'=>'low']))?>">See all running low</a></div>
    <div class="grid rail"><?php foreach(array_slice($low,0,4) as $i=>$p)lwt_card($p,$i)?></div>
</section>
<?php endif?>

<section class="section wrap">
    <h2 class="sr">Shop by category</h2>
    <ul class="cats">
    <?php foreach(LWK_CATEGORIES as $key=>[$label,$icon]):?>
        <li><a href="<?=esc_url(lwk_url('shop',['cat'=>$key]))?>" style="--tone:<?=esc_attr(lwt_tone($key))?>"><span class="cat-dot"><?=lwt_icon($icon,20)?></span><b><?=esc_html($label)?></b><small><?=(int)($cat_counts[$key]??0)?> listed</small></a></li>
    <?php endforeach?>
    </ul>
</section>

<?php if($tastings):?>
<section class="section band-dill">
<div class="wrap">
    <div class="head"><div><h2>Book a seat at the maker’s table</h2><p>Cheese caves, sourdough classes and fermentation workshops, held in the kitchens where the food is made.</p></div><a class="text-link light" href="<?=esc_url(lwk_url('tastings'))?>">All tastings and classes</a></div>
    <div class="grid rail"><?php foreach(array_slice($tastings,0,4) as $i=>$p)lwt_card($p,$i)?></div>
</div>
</section>
<?php endif?>

<section class="section wrap split">
    <div>
        <h2>What small-batch food costs here</h2>
        <p class="muted">Price per ounce across every listing, from the lowest to the highest. The dot marks the typical price.</p>
        <div class="spreads" data-reveal>
        <?php
        $spreads=array_filter(array_map(fn($key)=>lwt_spread(array_filter($products,fn($p)=>lwk_meta($p,'cat')===$key)),array_combine(array_keys(LWK_CATEGORIES),array_keys(LWK_CATEGORIES))));
        uasort($spreads,fn($a,$b)=>$b['n']<=>$a['n']);
        $spreads=array_slice($spreads,0,5,true);
        $max=max(1,...array_values(array_map(fn($s)=>$s['high'],$spreads)))*1.08;
        foreach($spreads as $key=>$s):$label=LWK_CATEGORIES[$key][0];?>
            <div class="spread" style="--a:<?=min(100,$s['low']/$max*100)?>%;--b:<?=min(100,$s['high']/$max*100)?>%;--m:<?=min(100,$s['mid']/$max*100)?>%;--tone:<?=esc_attr(lwt_tone($key))?>">
                <span class="spread-name"><?=esc_html($label)?></span>
                <span class="spread-track" aria-hidden="true"><i></i><em></em></span>
                <span class="spread-vals"><?=lwt_range($s['low'],$s['high'])?> per oz</span>
            </div>
        <?php endforeach?>
        </div>
        <p><a class="btn line" href="<?=esc_url(lwk_url('prices'))?>">Open the price guide</a> <a class="text-link" href="<?=esc_url(lwk_url('compare'))?>">Compare makers side by side</a></p>
    </div>
    <div>
        <h2>Makers you can visit</h2>
        <div class="makers-list">
        <?php foreach(array_slice($makers,0,4) as $m)lwt_maker_card($m)?>
        </div>
        <p><a class="text-link" href="<?=esc_url(lwk_url('makers'))?>">Meet all <?=count($makers)?> makers</a></p>
    </div>
</section>

<section class="section wrap trade">
    <img src="<?=esc_url(lwt_asset('shelf.webp'))?>" width="910" height="683" alt="Rows of glass jars on shop shelves" loading="lazy">
    <div class="trade-copy">
        <h2>Stock local food in your shop</h2>
        <p>Shops, cafés and restaurants can order by the case at wholesale prices. Apply once with your business details. A moderator verifies you, usually within a day, and case prices appear on every listing that offers them.</p>
        <ul class="ticks">
            <li><?=lwt_icon('check',18)?>Order from several makers in one place</li>
            <li><?=lwt_icon('check',18)?>Batch numbers and made dates on every listing</li>
            <li><?=lwt_icon('check',18)?>Message makers about standing orders</li>
        </ul>
        <a class="btn beet" href="<?=esc_url(lwk_url('wholesale'))?>">Wholesale for shops</a>
    </div>
</section>

<section class="section wrap">
    <div class="head"><div><h2>From buyers who picked up their order</h2></div><a class="text-link" href="<?=esc_url(lwk_url('reviews'))?>">Read all reviews</a></div>
    <?php lwt_reviews_list(0,3)?>
</section>

<section class="section wrap sell-band">
    <div>
        <h2>Make something good? Sell it here.</h2>
        <p>List each batch with its size and made date, set your pickup days, and take orders and tasting bookings in one inbox. No listing fees in this first version.</p>
    </div>
    <a class="btn" href="<?=esc_url(lwk_url('sell'))?>">Sell on Larderwick</a>
</section>
