<?php
defined('ABSPATH') || exit;
$slug=is_page()?get_post_field('post_name',get_queried_object_id()):'';
$items=lwk_live_items();
$products=array_values(array_filter($items,fn($p)=>!lwk_is_tasting($p)));
$tastings=array_values(array_filter($items,'lwk_is_tasting'));
$member=is_user_logged_in();

if($slug==='makers'):
    $town=in_array(lwk_query('town'),LWK_TOWNS,true)?lwk_query('town'):'';
    $cat=array_key_exists(lwk_query('cat'),LWK_CATEGORIES)?lwk_query('cat'):'';
    $makers=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,array_filter($items,fn($p)=>(!$cat || lwk_meta($p,'cat')===$cat) && (!$town || lwk_meta($p,'town')===$town)))));
    $towns=array_values(array_unique(array_map(fn($p)=>lwk_meta($p,'town'),$items)));
    sort($towns);
?>
<div class="wrap section">
    <div class="head"><div><h1>Meet the makers</h1><p class="muted">Every maker sells from a licensed kitchen, dairy or inspected facility in the Hudson Valley. Most welcome you at their door on pickup days.</p></div></div>
    <ul class="chips" aria-label="Filter by town">
        <li><a href="<?=esc_url(lwk_url('makers',['cat'=>$cat]))?>" <?=$town?'':'aria-current="true"'?>>All towns</a></li>
        <?php foreach($towns as $t):?><li><a href="<?=esc_url(lwk_url('makers',['town'=>$t,'cat'=>$cat]))?>" <?=$t===$town?'aria-current="true"':''?>><?=esc_html($t)?></a></li><?php endforeach?>
    </ul>
    <?php if(!$makers):?><div class="panel empty"><h2>No makers match</h2><p>Try another town.</p></div><?php endif?>
    <div class="makers-grid"><?php foreach($makers as $m)lwt_maker_card($m)?></div>
</div>

<?php elseif($slug==='prices'):
    $notes=[
        'cheese'=>'Aging is the big cost. A year-old clothbound cheddar takes twelve months of cave space and turning by hand.',
        'cured'=>'Dry-cured meats lose up to a third of their weight as they cure, so they cost more per ounce than anything else here.',
        'preserves'=>'Fruit is most of the cost. Low-sugar jams use more fruit per jar, so they sit at the top of the range.',
        'heat'=>'Ferments take weeks of crock space, and the chilies are grown and picked in one short season.',
        'sweet'=>'Raw honey depends on the season’s yield. Late-season dark maple syrup takes more sap per gallon.',
        'bakery'=>'Long, slow ferments and organic flour, baked the day you pick it up.',
        'chocolate'=>'Bean-to-bar makers roast and grind small lots of single-origin cacao, which costs more than bulk chocolate.',
        'pantry'=>'Mostly fresh produce and time in brine. Large jars bring the price per ounce down.'
    ];
    $all=lwt_spread($products);
?>
<div class="wrap section prices">
    <div class="head"><div><h1>Specialty food price guide</h1><p class="muted">What small-batch food costs from Hudson Valley makers right now, worked out from every live listing on Larderwick. We compare price per ounce so a 5 oz bottle and a 32 oz jar line up fairly.</p></div></div>
    <?php if($all):?>
    <div class="market">
        <div><span>Lowest</span><b data-count="<?=round($all['low'],2)?>" data-prefix="$">$<?=number_format($all['low'],2)?></b><small>per oz</small></div>
        <div><span>Typical</span><b data-count="<?=round($all['mid'],2)?>" data-prefix="$">$<?=number_format($all['mid'],2)?></b><small>per oz, the median</small></div>
        <div><span>Highest</span><b data-count="<?=round($all['high'],2)?>" data-prefix="$">$<?=number_format($all['high'],2)?></b><small>per oz</small></div>
        <div><span>Listings</span><b data-count="<?=$all['n']?>"><?=$all['n']?></b><small>with a pack weight</small></div>
    </div>
    <?php endif?>
    <nav class="jump" aria-label="Categories"><?php foreach(LWK_CATEGORIES as $key=>[$label]):if(!array_filter($products,fn($p)=>lwk_meta($p,'cat')===$key))continue;?><a href="#<?=esc_attr($key)?>"><?=esc_html($label)?></a><?php endforeach?><?php if($tastings):?><a href="#tastings">Tastings</a><?php endif?></nav>
    <?php
    $max=$all?$all['high']*1.06:1;
    foreach(LWK_CATEGORIES as $key=>[$label]):
        $rows=array_values(array_filter($products,fn($p)=>lwk_meta($p,'cat')===$key));
        if(!$rows)continue;
        usort($rows,fn($a,$b)=>lwk_per_oz($a)<=>lwk_per_oz($b));
        $s=lwt_spread($rows);?>
    <section class="price-block" id="<?=esc_attr($key)?>">
        <div class="price-copy">
            <h2><?=esc_html($label)?> prices</h2>
            <p><?=esc_html($notes[$key])?></p>
            <p class="price-sum"><?=lwt_range($s['low'],$s['high'])?> per oz. Typical: <b>$<?=number_format($s['mid'],2)?></b></p>
        </div>
        <div class="dots" data-reveal style="--tone:<?=esc_attr(lwt_tone($key))?>" aria-hidden="true">
            <span class="dots-track"></span>
            <?php foreach($rows as $i=>$p):?><a tabindex="-1" class="dot" href="<?=esc_url(get_permalink($p))?>" style="--x:<?=min(100,lwk_per_oz($p)/$max*100)?>%;--n:<?=$i?>" title="<?=esc_attr($p->post_title.', '.lwt_per_oz($p))?>"></a><?php endforeach?>
            <span class="dots-scale"><span>$0</span><span>$<?=number_format($max,2)?> per oz</span></span>
        </div>
        <table class="table">
            <caption class="sr"><?=esc_html($label)?> listings by price per ounce</caption>
            <thead><tr><th scope="col">Food</th><th scope="col">Maker</th><th scope="col">Pack</th><th scope="col" class="num">Price</th><th scope="col" class="num">Per oz</th></tr></thead>
            <tbody><?php foreach($rows as $p):?><tr><td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(lwk_kitchen((int)$p->post_author))?>, <?=esc_html(lwk_meta($p,'town'))?></td><td><?=esc_html(lwk_meta($p,'unit'))?></td><td class="num"><?=esc_html(lwk_money(lwk_meta($p,'price')))?></td><td class="num">$<?=number_format(lwk_per_oz($p),2)?></td></tr><?php endforeach?></tbody>
        </table>
    </section>
    <?php endforeach;
    if($tastings):
        $seat=array_map(fn($p)=>(float)lwk_meta($p,'price'),$tastings);sort($seat);?>
    <section class="price-block" id="tastings">
        <div class="price-copy"><h2>Tasting and class prices</h2><p>Priced per seat. Longer, hands-on classes where you take food home cost more than a guided tasting.</p>
        <p class="price-sum"><?=esc_html(lwt_range($seat[0],end($seat),'lwk_money'))?> a seat</p></div>
        <table class="table"><thead><tr><th scope="col">Session</th><th scope="col">Maker</th><th scope="col">Length</th><th scope="col" class="num">A seat</th></tr></thead>
        <tbody><?php foreach($tastings as $p):?><tr><td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(lwk_kitchen((int)$p->post_author))?></td><td><?=(int)lwk_meta($p,'duration')?> min</td><td class="num"><?=esc_html(lwk_money(lwk_meta($p,'price')))?></td></tr><?php endforeach?></tbody></table>
    </section>
    <?php endif?>
</div>

<?php elseif($slug==='compare'):
    $ids=array_slice(array_unique(array_filter(array_map('absint',explode(',',lwk_query('ids'))))),0,3);
    $picked=array_values(array_filter(array_map('get_post',$ids),fn($p)=>$p && $p->post_type==='lwk_item' && $p->post_status==='publish' && !lwk_is_tasting($p)));
?>
<div class="wrap section compare">
<?php if($picked):?>
    <div class="head"><div><h1>Compare <?=count($picked)?> foods</h1><p class="muted">Side by side, with price per ounce so different pack sizes line up.</p></div><a class="text-link" href="<?=esc_url(lwk_url('compare'))?>">Compare by category</a></div>
    <div class="table-wrap">
    <table class="table side">
        <thead><tr><td></td><?php foreach($picked as $p):?><th scope="col"><a href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(lwk_media($p))?>" width="240" height="180" alt=""><?=esc_html($p->post_title)?></a></th><?php endforeach?></tr></thead>
        <tbody>
        <?php
        $best=min(array_map(fn($p)=>lwk_per_oz($p)?:INF,$picked));
        $rows=[
            'Price'=>fn($p)=>esc_html(lwk_money(lwk_meta($p,'price')).' for '.lwk_meta($p,'unit')),
            'Per ounce'=>fn($p)=>'$'.number_format(lwk_per_oz($p),2).(lwk_per_oz($p)==$best && count($picked)>1?' <span class="pill">Lowest</span>':''),
            'Maker'=>fn($p)=>'<a href="'.esc_url(get_author_posts_url($p->post_author)).'">'.esc_html(lwk_kitchen((int)$p->post_author)).'</a>, '.esc_html(lwk_meta($p,'town')),
            'Licence'=>fn($p)=>esc_html(lwk_umeta((int)$p->post_author,'licence')).(lwk_umeta((int)$p->post_author,'verified')?', checked':''),
            'Rating'=>function($p){[$s,$n]=lwk_rating($p->ID);return $n?esc_html($s.' from '.$n.' reviews'):'No reviews yet';},
            'Left in batch'=>fn($p)=>lwk_left($p)?lwk_left($p).' of '.(int)lwk_meta($p,'batch_size'):'Sold out',
            'Made'=>fn($p)=>esc_html(lwk_date_label(lwk_meta($p,'made'))),
            'Keeps'=>fn($p)=>esc_html(lwk_meta($p,'keeps')),
            'Getting it'=>fn($p)=>esc_html(implode(', ',array_map(fn($k)=>LWK_FULFIL[$k][0],(array)lwk_meta($p,'fulfil')))),
            'Diet'=>fn($p)=>esc_html(implode(', ',array_filter((array)lwk_meta($p,'dietary')))?:'None listed'),
            'Ingredients'=>fn($p)=>esc_html(lwk_meta($p,'ingredients')),
            'Allergens'=>fn($p)=>esc_html(lwk_meta($p,'allergens')?:'None declared'),
            'Wholesale'=>fn($p)=>(float)lwk_meta($p,'wholesale')?'Cases of '.(int)lwk_meta($p,'case_qty'):'Not offered',
        ];
        foreach($rows as $label=>$cell):?>
            <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($picked as $p):?><td><?=$cell($p)?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
<?php else:?>
    <div class="head"><div><h1>Compare makers and prices</h1><p class="muted">Every food listed in each category, side by side. To compare up to three specific foods, tap Compare on their cards.</p></div></div>
    <nav class="jump" aria-label="Categories"><?php foreach(LWK_CATEGORIES as $key=>[$label]):if(count(array_filter($products,fn($p)=>lwk_meta($p,'cat')===$key))<1)continue;?><a href="#<?=esc_attr($key)?>"><?=esc_html($label)?></a><?php endforeach?></nav>
    <?php foreach(LWK_CATEGORIES as $key=>[$label]):
        $rows=array_values(array_filter($products,fn($p)=>lwk_meta($p,'cat')===$key));
        if(!$rows)continue;?>
    <section class="section-sm" id="<?=esc_attr($key)?>">
        <div class="head"><h2>Compare <?=esc_html(strtolower($label))?> makers</h2><?php if(count($rows)>1):?><a class="text-link" href="<?=esc_url(lwk_url('compare',['ids'=>implode(',',array_slice(wp_list_pluck($rows,'ID'),0,3))]))?>">Side by side</a><?php endif?></div>
        <div class="table-wrap"><table class="table">
            <thead><tr><th scope="col">Food</th><th scope="col">Maker</th><th scope="col">Pack</th><th scope="col" class="num">Price</th><th scope="col" class="num">Per oz</th><th scope="col">Rating</th><th scope="col">Getting it</th><th scope="col" class="num">Left</th></tr></thead>
            <tbody><?php foreach($rows as $p):[$s,$n]=lwk_rating($p->ID);?><tr>
                <td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td>
                <td><?=esc_html(lwk_kitchen((int)$p->post_author))?>, <?=esc_html(lwk_meta($p,'town'))?></td>
                <td><?=esc_html(lwk_meta($p,'unit'))?></td>
                <td class="num"><?=esc_html(lwk_money(lwk_meta($p,'price')))?></td>
                <td class="num">$<?=number_format(lwk_per_oz($p),2)?></td>
                <td><?=$n?esc_html($s).' ('.(int)$n.')':'New'?></td>
                <td><?=esc_html(implode(', ',array_map(fn($k)=>['pickup'=>'Pickup','delivery'=>'Delivery','ship'=>'Ships'][$k],(array)lwk_meta($p,'fulfil'))))?></td>
                <td class="num"><?=lwk_left($p)?:'Sold out'?></td>
            </tr><?php endforeach?></tbody>
        </table></div>
    </section>
    <?php endforeach?>
<?php endif?>
</div>

<?php elseif($slug==='reviews'):
    $all=lwk_reviews(0);
    $dist=array_fill(1,5,0);
    foreach($all as $r)$dist[(int)lwk_meta($r,'stars')]++;
    $n=count($all);
    $avg=$n?array_sum(array_map(fn($k,$v)=>$k*$v,array_keys($dist),$dist))/$n:0;
?>
<div class="wrap section">
    <div class="head"><div><h1>Buyer reviews</h1><p class="muted">Only buyers with a completed order or an attended tasting can review, once per order. A moderator reads every review before it’s published.</p></div></div>
    <?php if($n):?>
    <div class="review-summary">
        <div class="big-score"><b><?=number_format($avg,1)?></b><span>out of 5 from <?=$n?> published review<?=$n===1?'':'s'?></span></div>
        <div class="bars" data-reveal>
        <?php foreach(range(5,1) as $s):?><div class="bar-row"><span><?=$s?> star<?=$s>1?'s':''?></span><span class="dist-bar" aria-hidden="true"><i style="--w:<?=$n?round($dist[$s]/$n*100):0?>%"></i></span><span><?=$dist[$s]?></span></div><?php endforeach?>
        </div>
    </div>
    <?php endif?>
    <?php lwt_reviews_list()?>
</div>

<?php elseif($slug==='how-it-works'):?>
<div class="wrap section guide">
    <div class="head"><div><h1>How ordering works</h1><p class="muted">Larderwick connects you with licensed food makers in the Hudson Valley. You order or book here, and you pay the maker in person.</p></div></div>
    <div class="steps-cols">
        <section><h2>Ordering food</h2><ol class="steps">
            <li><b>Find a batch</b><span>Search by food, maker or town. Each listing shows its batch number, made date and how much is left.</span></li>
            <li><b>Send a request</b><span>Choose a quantity, pickup, delivery or shipping, and a day. The food is held for you straight away.</span></li>
            <li><b>The maker confirms</b><span>Most reply within a few hours. You’ll see their message and the status in Orders.</span></li>
            <li><b>Pick up and pay</b><span>Pay the maker at pickup or delivery, using the method you agree in messages.</span></li>
            <li><b>Leave a review</b><span>Once the maker marks it handed over, you can rate the food.</span></li>
        </ol></section>
        <section><h2>Booking a tasting or class</h2><ol class="steps">
            <li><b>Pick a date</b><span>Each session shows its seats left. Choose how many seats you need.</span></li>
            <li><b>Request your seats</b><span>Seats are held while the maker confirms.</span></li>
            <li><b>Get the address</b><span>It appears in your messages once the maker confirms.</span></li>
            <li><b>Go, then review</b><span>Pay at the session. After it, the maker marks you attended and you can review it.</span></li>
        </ol></section>
    </div>
    <section class="section-sm"><h2>Questions</h2>
        <div class="faq"><?php foreach(lwt_faq() as [$q,$a]):?><details><summary><?=esc_html($q)?><?=lwt_icon('chevron-down',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?></div>
    </section>
</div>

<?php elseif($slug==='sell'):?>
<div class="wrap section sell">
    <div class="sell-hero">
        <div>
            <h1>Sell what you make to people nearby</h1>
            <p class="lede">List each batch with its size and made date. Buyers request an order, the jars are held for them, and you confirm when it suits you. They pay you at pickup.</p>
            <a class="btn beet" href="<?=esc_url($member?lwk_url('account',['tab'=>'profile']):lwk_url('join',['role'=>'maker']))?>"><?=$member?'Set up your maker profile':'Create a maker account'?></a>
            <p class="fine">No listing fees or commission in this first version.</p>
        </div>
        <img src="<?=esc_url(lwt_asset('sell.webp'))?>" width="910" height="683" alt="Raspberry jam cooking in a pan" loading="lazy">
    </div>
    <section class="calc-wrap" id="calc">
        <div><h2>What a month of batches could bring in</h2><p class="muted">Before Larderwick fees, which are zero for now. Change the numbers to match your kitchen.</p></div>
        <form class="calc" onsubmit="return false">
            <label>Units per batch <output id="o-units">40</output><input type="range" id="c-units" min="6" max="200" step="2" value="40"></label>
            <label>Price per unit <output id="o-price">$10</output><input type="range" id="c-price" min="3" max="40" step="0.5" value="10"></label>
            <label>Ingredients and packaging per unit <output id="o-cost">$3.50</output><input type="range" id="c-cost" min="0.5" max="20" step="0.25" value="3.5"></label>
            <label>Batches a month <output id="o-batches">4</output><input type="range" id="c-batches" min="1" max="16" value="4"></label>
            <div class="calc-out" aria-live="polite"><span>Left after ingredients and packaging, each month</span><b id="c-net">$0</b><small id="c-detail"></small></div>
        </form>
    </section>
    <section class="section-sm"><h2>Which licence each category needs</h2>
        <p class="muted">A moderator checks your licence number before your listings show “Licence checked”. Rules change, so confirm with NY Agriculture & Markets for your own products.</p>
        <div class="table-wrap"><table class="table"><thead><tr><th scope="col">Category</th><th scope="col">Licence needed on Larderwick</th></tr></thead><tbody>
            <?php foreach(LWK_CATEGORIES as [$label,$icon,$need]):?><tr><td><?=esc_html($label)?></td><td><?=esc_html($need?:'Any licence below, including a registered home processor')?></td></tr><?php endforeach?>
        </tbody></table></div>
        <ul class="licences"><?php foreach(LWK_LICENCES as $l=>$d):?><li><b><?=esc_html($l)?></b><span><?=esc_html($d)?></span></li><?php endforeach?></ul>
    </section>
    <section class="section-sm"><h2>Getting started</h2><ol class="steps row">
        <li><b>Create a maker account</b><span>Add your kitchen name, town, licence and pickup days.</span></li>
        <li><b>List a batch</b><span>Photo, ingredients, allergens, batch size and price. Add wholesale cases if you sell to shops.</span></li>
        <li><b>Get approved</b><span>A moderator reviews each listing, usually within a day.</span></li>
        <li><b>Take requests</b><span>Confirm or decline in your inbox. Mark each order handed over when it’s collected.</span></li>
    </ol></section>
</div>

<?php elseif($slug==='wholesale'):
    $cases=array_values(array_filter($products,fn($p)=>(float)lwk_meta($p,'wholesale')));
    $verified=lwk_is_shop();
?>
<div class="wrap section wholesale">
    <div class="sell-hero">
        <div>
            <h1>Wholesale local food for your shop</h1>
            <p class="lede">Shops, cafés, restaurants and caterers can order Hudson Valley food by the case, straight from the makers, at wholesale prices.</p>
            <?php if($verified):?><p class="notice ok"><?=lwt_icon('circle-check',18)?>Your shop is verified. Case prices show on each listing.</p>
            <?php else:?><a class="btn beet" href="<?=esc_url($member?lwk_url('account',['tab'=>'shop']):lwk_url('join',['role'=>'shop']))?>">Apply for wholesale prices</a><?php endif?>
        </div>
        <img src="<?=esc_url(lwt_asset('shelf.webp'))?>" width="910" height="683" alt="Rows of glass jars on shop shelves" loading="lazy">
    </div>
    <section class="section-sm"><h2>How it works</h2><ol class="steps row">
        <li><b>Apply once</b><span>Tell us your business name, type, town and website.</span></li>
        <li><b>Get verified</b><span>A moderator checks your business, usually within a day.</span></li>
        <li><b>Order by the case</b><span>Choose Cases on any listing that offers them. Units are held while the maker confirms.</span></li>
        <li><b>Pay on delivery</b><span>Agree invoices or payment terms with each maker in messages.</span></li>
    </ol></section>
    <?php if($cases):?>
    <section class="section-sm"><h2>Sold by the case right now</h2>
        <div class="table-wrap"><table class="table">
            <thead><tr><th scope="col">Food</th><th scope="col">Maker</th><th scope="col">Case</th><th scope="col" class="num">Retail</th><th scope="col" class="num">Wholesale a unit</th><th scope="col" class="num">Units left</th></tr></thead>
            <tbody><?php foreach($cases as $p):?><tr><td><a href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td><?=esc_html(lwk_kitchen((int)$p->post_author))?></td><td><?=(int)lwk_meta($p,'case_qty')?> × <?=esc_html(lwk_meta($p,'unit'))?></td><td class="num"><?=esc_html(lwk_money(lwk_meta($p,'price')))?></td><td class="num"><?=$verified?esc_html(lwk_money(lwk_meta($p,'wholesale'))):'<span class="muted">For verified shops</span>'?></td><td class="num"><?=lwk_left($p)?></td></tr><?php endforeach?></tbody>
        </table></div>
    </section>
    <?php endif?>
</div>

<?php else:?>
<div class="wrap section prose-page">
    <?php if(is_404()):?>
    <h1>We couldn’t find that page</h1><p>It may have moved, or the batch may have sold out and been removed.</p><p><a class="btn beet" href="<?=esc_url(lwk_url('shop'))?>">Shop small-batch food</a></p>
    <?php else: while(have_posts()):the_post();?>
    <h1><?php the_title()?></h1><div class="prose"><?php the_content()?></div>
    <?php endwhile; endif?>
</div>
<?php endif;
