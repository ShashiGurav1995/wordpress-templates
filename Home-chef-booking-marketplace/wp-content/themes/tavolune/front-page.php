<?php
get_header();
$chefs=array_map('tv_profile',tv_chefs());
$cities=array_unique(array_column($chefs,'city'));
$featured=null;
foreach($chefs as $person) if(($person['photo']??'')==='chef0') $featured=$person;
?>
<main>
<section class="hero">
    <div class="wrap intro">
        <h1>Private chefs,<br><em>right at home.</em></h1>
        <p>Book a local chef for a personalized dining experience.</p>
        <form id="search" class="search" autocomplete="off">
            <div class="segment location">
                <?=tv_icon('pin')?><label>Location<input id="city" placeholder="Enter city" aria-controls="places"></label>
                <div id="places" class="popup" hidden>
                    <b>Explore cities</b>
                    <?php foreach($cities as $city): ?><button type="button" data-place="<?=esc_attr($city)?>"><?=tv_icon('pin')?><?=esc_html($city)?></button><?php endforeach; ?>
                </div>
            </div>
            <div class="segment">
                <?=tv_icon('date')?><label>Date<input type="date" id="date" min="<?=current_time('Y-m-d')?>"><span id="dateText">Select date</span></label>
            </div>
            <div class="segment">
                <?=tv_icon('guests')?><button id="party" type="button" aria-expanded="false">Guests<span>Add guests</span></button>
                <div class="popup party" hidden><b>Guests</b><button type="button" data-step="-1" aria-label="Remove guest">−</button><output>2</output><button type="button" data-step="1" aria-label="Add guest">+</button></div>
            </div>
            <button class="btn search-button"><?=tv_icon('search')?> Search</button>
        </form>
        <?php if ($featured): ?>
        <a class="credit" href="<?=esc_url($featured['url'])?>"><img src="<?=esc_url($featured['img'])?>" alt="">Chef <?=esc_html($featured['name'])?> <?=tv_icon('arrow')?></a>
        <?php endif; ?>
    </div>
</section>
<section class="wrap browse" id="explore">
    <div class="tools">
        <div class="cuisines" aria-label="Filter by cuisine">
            <?php foreach(array_unique(array_merge(['All cuisines'],tv_cuisines(),array_column($chefs,'cuisine'))) as $i=>$cuisine): ?>
            <button class="chip" aria-pressed="<?=$i?'false':'true'?>" data-cuisine="<?=esc_attr($i?$cuisine:'')?>"><?=tv_icon($cuisine)?><?=esc_html($cuisine)?></button>
            <?php endforeach; ?>
        </div>
        <button class="chip filters" data-act="filters"><?=tv_icon('filter')?>Filters<span></span></button>
    </div>
    <div class="section-title">
        <h2 id="result-title" aria-live="polite">Featured chefs</h2>
        <label class="sort"><span>Sort by</span> <select id="sort" aria-label="Sort by">
            <option value="">Recommended</option><option value="rating">Top rated</option>
            <option value="low">Lowest price</option><option value="high">Highest price</option>
        </select><?=tv_icon('down')?></label>
    </div>
    <div id="summary" hidden><span></span><button data-act="clear">Clear all</button></div>
    <div class="grid"><?php foreach($chefs as $c) tv_card($c); ?></div>
    <div class="empty" hidden><h3>No matching chefs</h3><p></p><button class="btn" data-act="clear">Explore all chefs</button></div>
    <div class="more"><a class="chip" href="<?=esc_url(tv_compare_link())?>">Compare prices &amp; reviews <?=tv_icon('arrow')?></a></div>
</section>
</main>
<?php get_footer(); ?>
