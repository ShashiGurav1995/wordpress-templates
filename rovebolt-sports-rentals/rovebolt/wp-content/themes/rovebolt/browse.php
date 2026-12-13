<?php $saved=is_page('saved');if(!$saved):?>
<section class="hero">
<img class="scene" fetchpriority="high" src="<?=rv_asset('ridge.webp')?>" alt="">
<div class="wrap">
<h1>Rent gear.<br><span>Play more.</span></h1>
<p>Rent sports equipment from people near you.</p>
<form class="finder" action="<?=rv_link()?>#gear" role="search">
<label><?=rv_icon('search',22)?><span>Gear<input aria-label="Find gear" type="search" name="q" placeholder="What do you need?" autocomplete="off"></span></label>
<label><?=rv_icon('pin',23)?><span>Location<select name="area" aria-label="Pickup location"><option value="">Choose location</option><?php foreach(RB_AREAS as $area):?><option value="<?=esc_attr($area)?>"><?=esc_html($area)?>, CO</option><?php endforeach;?></select></span></label>
<button class="dates" type="button" aria-haspopup="dialog"><?=rv_icon('date',22)?><span>Dates<small>Add dates</small></span></button>
<button class="btn search" aria-label="Search rentals"><?=rv_icon('search',20)?>Search</button>
</form>
</div></section>
<dialog id="dates"><form class="stack">
<div class="between"><h2>Rental dates</h2><button class="close" type="button" aria-label="Close"><?=rv_icon('close')?></button></div>
<?php rv_dates();?>
<p>Pickup and return days both count toward the rental. Choose up to 30 days.</p>
<div class="between"><button type="reset" class="under">Clear dates</button><button class="btn">Apply dates</button></div>
</form></dialog>
<?php endif;?>
<section id="gear" data-shortlist="<?=(int)$saved?>" class="wrap directory">
<?php if($saved):?><h1>Saved gear</h1><p>Favorites saved on this browser.</p><?php endif;?>
<div class="controls">
<div class="sports"><?php foreach(array_merge(['All gear'],RB_SPORTS) as $i=>$label):?>
<button data-cat="<?=$i?esc_attr($label):''?>" aria-pressed="<?=$i?'false':'true'?>"><?=rv_icon($label,29)?><span><?=esc_html($label)?></span></button>
<?php endforeach;?></div>
<button class="filter outline"><?=rv_icon('filters',20)?>Filters<span></span></button>
</div>
<div class="heading between">
<h2 aria-live="polite"><?=$saved?'Your favorites':'Popular rentals'?></h2>
<button class="more">View all <?=rv_icon('arrow',18)?></button>
</div>
<div class="cards"><?php get_template_part('cards',null,['items'=>rb_listings()]);?></div>
<div class="empty" hidden><h3><?=$saved?'No saved gear here':'No matching gear'?></h3><p><?=$saved?'Select a heart to save an item.':'Try different dates or broaden your search.'?></p><a href="<?=rv_link()?>#gear" class="btn">Browse all gear</a></div>
<dialog id="filter"><form class="stack">
<div class="between"><h2>Filters</h2><button class="close" type="button" aria-label="Close"><?=rv_icon('close')?></button></div>
<?php rv_select('area','Location',rv_options(RB_AREAS),'','All cities');
rv_select('condition','Condition',rv_options(RB_CONDITIONS),'','Any condition');
rv_select('rating','Renter rating',['4'=>'4 stars and up','4.5'=>'4.5 stars and up','5'=>'5 stars'],'','Any rating');?>
<label>Maximum daily price ($)<input name="price" type="number" min="1" max="5000" placeholder="Any price"></label>
<?php rv_select('sort','Sort by',['low'=>'Lowest price','high'=>'Highest rating'],'','Popular');?>
<div class="between"><button type="reset" class="under">Reset filters</button><button class="btn">Show gear</button></div>
</form></dialog>
<?php if(!$saved):?>
<aside class="band between"><div><h2>Have gear to spare?</h2><p>List it for local pickup and set your daily rate.</p></div>
<a class="btn" href="<?=is_user_logged_in()?rv_link('account'):rv_link('join').'?role=owner'?>">List your gear <?=rv_icon('arrow',18)?></a></aside>
<?php endif;?></section>
