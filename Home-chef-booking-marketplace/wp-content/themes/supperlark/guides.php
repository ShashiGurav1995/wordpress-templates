<?php
defined('ABSPATH') || exit;
$all=slk_posts('menu');
$prices_by=function($key,$value)use($all){
    return array_map(fn($p)=>(float)slk_meta($p,'price'),array_filter($all,fn($p)=>slk_meta($p,$key)===$value));
};
$faq_list=function($rows){ ?>
<div class="faq">
<?php foreach($rows as [$q,$a]):?><details><summary><?=esc_html($q)?><?=slt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach?>
</div>
<?php };
?>
<div class="wrap section guide">
<?php if(is_page('pricing')):
    $formats=[];
    foreach(array_keys(SLK_FORMATS) as $f)if($v=$prices_by('format',$f))$formats[$f]=slk_median($v);
    $rows=$all;
    usort($rows,fn($a,$b)=>(float)slk_meta($a,'price')<=>(float)slk_meta($b,'price'));
?>
<p class="eyebrow"><?=slt_icon('receipt',16)?>Price guide</p>
<h1>How much does a private chef cost in Chicago?</h1>
<p class="lede">Chefs on Supperlark set a price per guest, usually with groceries included. These figures come from the <?=count($all)?> menus listed right now, so they change as chefs join.</p>
<div class="stats" data-reveal>
    <?php foreach($formats as $f=>$m):?><div><b data-count="<?=esc_attr(round($m))?>" data-prefix="$"><?=esc_html(slk_money(round($m)))?></b><span>median <?=esc_html(strtolower($f))?>, per guest</span></div><?php endforeach?>
</div>

<section class="estimator" id="estimator" aria-labelledby="est-title" data-reveal>
    <div class="est-head"><h2 id="est-title">What would your group pay?</h2>
    <label class="range"><span>Guests <output id="est-n">6</output></span><input type="range" id="est-guests" min="2" max="<?=SLK_MAX_GUESTS?>" value="6"></label></div>
    <ul class="bars">
    <?php foreach($formats as $f=>$m):?>
        <li data-each="<?=esc_attr($m)?>"><span class="bar-label"><?=slt_icon(SLK_FORMATS[$f],17)?><?=esc_html($f)?></span><span class="meter"><i></i></span><b>$0</b></li>
    <?php endforeach?>
    </ul>
    <p class="fine">Median price per guest × guests. Real totals depend on each menu’s minimum and group price.</p>
</section>

<h2 class="spaced" id="cuisines">Prices by cuisine</h2>
<div class="tablebox"><table>
<caption class="sr">Price per guest by cuisine</caption>
<thead><tr><th scope="col">Cuisine</th><th scope="col">Menus</th><th scope="col">From</th><th scope="col">Median per guest</th></tr></thead>
<tbody>
<?php foreach(SLK_CUISINES as $c):$v=$prices_by('cuisine',$c);if(!$v)continue;?>
<tr><th scope="row"><a class="text-link" href="<?=esc_url(slk_url('chefs',['cuisine'=>$c]))?>"><?=esc_html($c)?></a></th><td><?=count($v)?></td><td><?=esc_html(slk_money(min($v)))?></td><td><?=esc_html(slk_money(round(slk_median($v))))?></td></tr>
<?php endforeach?>
</tbody></table></div>

<h2 class="spaced">Every menu, cheapest first</h2>
<div class="tablebox"><table>
<caption class="sr">All menus with price per guest and a total for six guests</caption>
<thead><tr><th scope="col">Menu</th><th scope="col">Format</th><th scope="col">Per guest</th><th scope="col">Group price</th><th scope="col">Minimum</th><th scope="col">Total for 6</th></tr></thead>
<tbody>
<?php foreach($rows as $p):$six=slk_quote($p,6);?>
<tr><th scope="row"><a class="text-link" href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a><small><?=esc_html(get_the_author_meta('display_name',$p->post_author).', '.slk_meta($p,'cuisine'))?></small></th>
<td><?=esc_html(slk_meta($p,'format'))?></td><td><?=esc_html(slk_money(slk_meta($p,'price')))?></td><td><?=(float)slk_meta($p,'group_price')?esc_html(slk_money(slk_meta($p,'group_price'))).' from '.SLK_GROUP_FROM:'–'?></td><td><?=(int)slk_meta($p,'min_guests')?> guests</td><td><?=6>(int)slk_meta($p,'max_guests')?'Up to '.(int)slk_meta($p,'max_guests').' guests':esc_html(slk_money($six['total']))?></td></tr>
<?php endforeach?>
</tbody></table></div>
<h2 class="spaced">Price questions</h2>
<?php $faq_list(slt_price_faq())?>

<?php elseif(is_page('compare')):
    $dinner=slk_median($prices_by('format','Private dinner'));
    $feast=slk_median($prices_by('format','Family-style feast'));
?>
<p class="eyebrow"><?=slt_icon('scale',16)?>Comparison</p>
<h1>Private chef vs catering vs a restaurant</h1>
<p class="lede">Three ways to feed a group well. Here’s how booking a home chef compares on who cooks, where you eat, cleanup and cost. Supperlark prices are the current medians on this site.</p>
<div class="compare-cards" data-reveal>
    <article class="pick"><span class="badge"><?=slt_icon('chef-hat',16)?>Home chef</span><h2>Cooked and served at home</h2><p>A chef shops, cooks in your kitchen and usually cleans up. You host without leaving the table.</p><b><?=esc_html(slk_money(round($dinner)))?></b><small>median private dinner per guest on Supperlark, groceries included</small></article>
    <article><span class="badge muted-badge"><?=slt_icon('hand-platter',16)?>Catering</span><h2>Delivered, often reheated</h2><p>Food is cooked elsewhere and dropped off or set up as a buffet. Good for large events and offices.</p><b>Varies</b><small>usually priced per head plus delivery, staff and rentals</small></article>
    <article><span class="badge muted-badge"><?=slt_icon('store',16)?>Restaurant</span><h2>Their room, their menu</h2><p>No cooking or cleanup, but large groups often need a private room, a set menu and a deposit.</p><b>Varies</b><small>check the restaurant’s group minimums and service charge</small></article>
</div>
<div class="tablebox spaced"><table class="compare">
<caption class="sr">Home chef, catering and restaurant compared</caption>
<thead><tr><th scope="col"></th><th scope="col">Home chef</th><th scope="col">Catering</th><th scope="col">Restaurant</th></tr></thead>
<tbody>
<tr><th scope="row">Where you eat</th><td>Your home</td><td>Your home or venue</td><td>The restaurant</td></tr>
<tr><th scope="row">Food cooked</th><td>Fresh, in your kitchen</td><td>Off-site, then transported</td><td>In the restaurant kitchen</td></tr>
<tr><th scope="row">Menu</th><td>Chosen with the chef, diets built in</td><td>Set packages</td><td>Set group menu</td></tr>
<tr><th scope="row">Group size</th><td>1 to <?=SLK_MAX_GUESTS?> guests</td><td>Usually 15 or more</td><td>Limited by the room</td></tr>
<tr><th scope="row">Cleanup</th><td>Often included</td><td>Usually extra</td><td>None for you</td></tr>
<tr><th scope="row">Cost on Supperlark</th><td><?=esc_html(slk_money(round($dinner)))?> per guest (dinner), <?=esc_html(slk_money(round($feast)))?> (family-style)</td><td>–</td><td>–</td></tr>
</tbody></table></div>

<h2 class="spaced">Which kind of chef booking?</h2>
<div class="tablebox"><table>
<caption class="sr">The four booking formats compared</caption>
<thead><tr><th scope="col">Format</th><th scope="col">Best for</th><th scope="col">Median per guest</th><th scope="col">Menus</th></tr></thead>
<tbody>
<?php $best=['Private dinner'=>'Anniversaries, date nights, small celebrations','Family-style feast'=>'Birthdays, reunions, game days','Cooking class'=>'Team events, parties, gifts','Weekly meal prep'=>'Busy households, new parents'];
foreach(SLK_FORMATS as $f=>$icon):$v=$prices_by('format',$f);?>
<tr><th scope="row"><?=slt_icon($icon,17)?> <?=esc_html($f)?></th><td><?=esc_html($best[$f])?></td><td><?=$v?esc_html(slk_money(round(slk_median($v)))):'–'?></td><td><a class="text-link" href="<?=esc_url(slk_url('chefs',['format'=>$f]))?>"><?=count($v)?> menu<?=count($v)===1?'':'s'?></a></td></tr>
<?php endforeach?>
</tbody></table></div>
<div class="cta-band"><h2>Ready to compare actual menus?</h2><a class="btn go" href="<?=esc_url(slk_url('chefs'))?>">Find a home chef</a></div>

<?php elseif(is_page('reviews')):
    $reviews=slk_reviews();
    $stars=array_map(fn($r)=>(int)slk_meta($r,'stars'),$reviews);
?>
<p class="eyebrow"><?=slt_icon('star',16)?>Guest reviews</p>
<h1>Home chef reviews from Chicago guests</h1>
<p class="lede">Only guests whose meal was marked as served can leave a review, and a moderator reads every one before it’s published.</p>
<?php if($reviews):?>
<div class="stats" data-reveal>
    <div><b data-count="<?=count($reviews)?>"><?=count($reviews)?></b><span>published reviews</span></div>
    <div><b><?=esc_html(number_format(array_sum($stars)/count($stars),2))?></b><span>average stars</span></div>
    <div><b data-count="<?=round(count(array_filter($stars,fn($s)=>$s===5))/count($stars)*100)?>"><?=round(count(array_filter($stars,fn($s)=>$s===5))/count($stars)*100)?></b><span>percent five-star</span></div>
</div>
<?php endif?>
<?php slt_reviews_list()?>

<?php elseif(is_page('how-it-works')):?>
<p class="eyebrow"><?=slt_icon('shield-check',16)?>Booking guide</p>
<h1>How booking a home chef works</h1>
<p class="lede">Supperlark connects you with independent chefs who cook in your kitchen. Here’s what happens from your first search to the last plate.</p>
<ol class="timeline" data-reveal>
    <li><h2>Find a menu with your date open</h2><p>Search by date, lunch or dinner, guests and neighborhood. Results only show menus with that meal open, from chefs who travel to you. Filter by diet, format or price per guest.</p></li>
    <li><h2>Request a booking, or ask for a quote</h2><p>A booking request reserves nothing until the chef accepts. Menus marked Instant book confirm straight away. Need a different date, menu or group size? Ask a question, and the chef can send a custom quote.</p></li>
    <li><h2>The chef accepts and sees your address</h2><p>Your address stays private until the booking is confirmed. Use the inbox to agree arrival time, kitchen equipment and how you’ll pay.</p></li>
    <li><h2>Dinner is served</h2><p>The chef shops, cooks and serves. Most menus include cleanup. Afterwards, the chef marks the meal as served.</p></li>
    <li><h2>Leave a review</h2><p>Only guests with a served meal can review. A moderator checks each review before it’s published.</p></li>
</ol>
<h2 class="spaced">What each status means</h2>
<dl class="status-key" data-reveal>
    <div><dt><span class="status s-enquiry">Question</span></dt><dd>You asked the chef something. Nothing is booked.</dd></div>
    <div><dt><span class="status s-offered">Quote sent</span></dt><dd>The chef proposed a date, guest count and total. Accept it to book.</dd></div>
    <div><dt><span class="status s-requested">Requested</span></dt><dd>Waiting for the chef to accept your booking request.</dd></div>
    <div><dt><span class="status s-confirmed">Confirmed</span></dt><dd>The meal is booked and nobody else can take that date.</dd></div>
    <div><dt><span class="status s-completed">Completed</span></dt><dd>The meal was served. You can now leave a review.</dd></div>
</dl>
<h2 class="spaced">Questions</h2>
<?php $faq_list(slt_faq())?>

<?php elseif(is_page('cook-with-us')):
    $median=round(slk_median(array_map(fn($p)=>(float)slk_meta($p,'price'),$all))?:70);
?>
<div class="supply-hero">
    <div>
        <p class="eyebrow"><?=slt_icon('chef-hat',16)?>For chefs</p>
        <h1>Cook for Chicago, on your terms</h1>
        <p class="lede">Publish up to <?=SLK_MAX_MENUS?> menus, set your price per guest, choose the neighborhoods you travel to and block the dates you’re busy. You accept every booking, and you can send custom quotes for anything off-menu.</p>
        <a class="btn go" href="<?=esc_url(is_user_logged_in()?slk_url('account',['tab'=>'menus']):slk_url('join',['role'=>'chef']))?>"><?=is_user_logged_in()?'Manage my menus':'Create a chef account'?></a>
    </div>
    <div class="photo-frame"><img src="<?=esc_url(slt_asset('spread.webp'))?>" width="1024" height="682" alt="A shared table of dishes seen from above"></div>
</div>
<section class="estimator calc" id="calc" aria-labelledby="calc-title" data-reveal>
    <h2 id="calc-title">Estimate your monthly earnings</h2>
    <div class="calc-grid">
        <div class="calc-inputs">
            <label class="range"><span>Price per guest <output id="o-price">$<?=$median?></output></span><input type="range" id="c-price" min="25" max="200" step="5" value="<?=$median?>"></label>
            <label class="range"><span>Guests per booking <output id="o-guests">6</output></span><input type="range" id="c-guests" min="2" max="<?=SLK_MAX_GUESTS?>" value="6"></label>
            <label class="range"><span>Bookings per month <output id="o-events">6</output></span><input type="range" id="c-events" min="1" max="20" value="6"></label>
            <label class="range"><span>Groceries, share of price <output id="o-food">30%</output></span><input type="range" id="c-food" min="15" max="50" step="5" value="30"></label>
        </div>
        <div class="calc-out" aria-live="polite"><small>You’d keep about</small><b id="c-net">$0</b><span id="c-detail"></span><small class="fine">Supperlark charges no commission in this version. Guests pay you directly. Before tax and travel.</small></div>
    </div>
</section>
<h2 class="spaced">How it works for chefs</h2>
<ol class="steps plain" data-reveal>
    <li><span class="num">1</span><?=slt_icon('id-card',26)?><h3>Create your profile</h3><p>Add your specialty, story and food handler or manager certificate.</p></li>
    <li><span class="num">2</span><?=slt_icon('list',26)?><h3>Publish menus</h3><p>Courses, price per guest, group price, guest range, meals, days and notice. A moderator reviews each menu.</p></li>
    <li><span class="num">3</span><?=slt_icon('calendar-days',26)?><h3>Accept bookings</h3><p>Accept or decline requests, send custom quotes and block dates. Instant book is optional.</p></li>
</ol>
<h2 class="spaced">Before you start</h2>
<ul class="features wide">
    <li><?=slt_icon('badge-check',19)?>Hold a current food handler or food manager certificate where your city requires one.</li>
    <li><?=slt_icon('shield-check',19)?>Check the rules for cooking in clients’ homes where you work, and consider liability insurance.</li>
    <li><?=slt_icon('leaf',19)?>Only list diets you can cook safely, and ask guests about allergies before every booking.</li>
</ul>

<?php else:?>
<?php if(is_404()):?>
<div class="not-found"><?=slt_icon('soup',48)?><h1>This page isn’t on the menu</h1><p class="lede">The page may have moved, or a menu may have been paused by its chef.</p><a class="btn go" href="<?=esc_url(slk_url('chefs'))?>">Find a home chef</a></div>
<?php else: while(have_posts()):the_post();?>
<h1><?php the_title()?></h1>
<div class="prose"><?php the_content()?></div>
<?php endwhile; endif?>
<?php endif?>
</div>
