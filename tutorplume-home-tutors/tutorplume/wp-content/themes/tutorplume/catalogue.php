<?php $saved=is_page('saved'); if(!$saved): ?>
<section class="hero">
<div class="pitch">
<h1>Find the right tutor,<br>right <span>at home.<svg viewBox="0 0 280 20" preserveAspectRatio="none" aria-hidden="true"><path d="M4 16Q110 -3 273 9" stroke="#ffbf13" stroke-width="8" fill="none" stroke-linecap="round"/></svg></span></h1>
<p>Book one-to-one lessons with verified tutors near you.</p>
<form class="search" action="<?=pl_link()?>#results" role="search">
<label><?=pl_icon('book',23)?><input type="search" name="q" placeholder="Subject or tutor" aria-label="Subject or tutor" autocomplete="off"></label>
<label><?=pl_icon('pin',23)?><select name="area" aria-label="Location"><option value="">Location</option><?php foreach(TP_AREAS as $area): ?><option><?=esc_html($area)?></option><?php endforeach; ?></select><?=pl_icon('down',16)?></label>
<button aria-label="Search tutors"><?=pl_icon('search',25)?></button>
</form>
</div>
<div class="art" aria-hidden="true">
<img src="<?=pl_asset('lesson.webp')?>" fetchpriority="high" alt="">
<svg class="flight" viewBox="0 0 200 116"><path class="trail" d="M5 102C94 109 84 46 56 64 23 86 89 121 145 38" fill="none" stroke="currentColor" stroke-width="2.5" stroke-dasharray="6 7" stroke-linecap="round"/><g class="plane" stroke="#191915" stroke-width="3" stroke-linejoin="round"><path fill="#fff" d="M116 21 190 5 161 61 147 36Z"/><path fill="#ffcd35" d="m147 36 43-31-53 26 2 21Z"/><path d="m139 52 8-16 5 7Z"/></g></svg>
<svg class="glint" viewBox="0 0 75 80" fill="#ffcb20" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"><path d="M28 9Q31 35 53 37 32 40 28 66 25 41 4 37 24 34 28 9Z"/><path d="M60 51Q61 62 71 63 61 65 60 77 57 64 49 63 58 61 60 51Z"/></svg>
<svg class="rays" viewBox="0 0 60 60" stroke="currentColor" stroke-linecap="round" stroke-width="4"><path d="m6 33 11-24m5 34 22-21m-14 31 23-6"/></svg>
</div>
</section>
<?php else: ?>
<h1>Saved tutors</h1><p class="muted">Your shortlist on this device.</p>
<?php endif;?>
<section class="directory" data-saved="<?=$saved?1:0?>" id="results">
<div class="controls">
<div class="subjects" aria-label="Filter by subject">
<?php foreach(array_merge(['All subjects'],TP_SUBJECTS) as $i=>$label): ?>
<button type="button" data-subject="<?=$i?esc_attr($label):''?>" aria-pressed="<?=$i?'false':'true'?>"><?=pl_subject($label)?><span><?=esc_html($label)?></span></button>
<?php endforeach; ?>
</div>
<button class="filter pill"><?=pl_icon('filters')?>Filters<span></span></button>
</div>
<div class="between heading" aria-live="polite">
<h2><?=$saved?'Your shortlist':'Featured tutors'?></h2>
<div class="pager"><button aria-label="Previous tutors"><?=pl_icon('prev')?></button><button aria-label="Next tutors"><?=pl_icon('next')?></button></div>
</div>
<div class="cards">
<?php foreach(tp_listings() as $i=>$tutor):
$id=$tutor->ID;
$sub=tp_meta($id,'subject');
$area=tp_meta($id,'area');
$price=tp_meta($id,'price');
$level=tp_meta($id,'level');
$special=tp_meta($id,'speciality');
?>
<article class="card" data-sub="<?=esc_attr($sub)?>" data-area="<?=esc_attr($area)?>" data-level="<?=esc_attr($level)?>" data-price="<?=(int)$price?>" data-rating="<?=tp_score($id)[0]?>" data-days="<?=esc_attr(implode(',',(array)tp_meta($id,'days')))?>" data-key="<?=esc_attr($sub.' '.$special.' '.$tutor->post_title)?>">
<a href="<?=esc_url(get_permalink($id))?>">
<div class="photo"><img src="<?=pl_img($id)?>" alt="<?=esc_attr($tutor->post_title)?>" <?=$i>3?'loading="lazy"':''?>><?php pl_badge();?></div>
<div class="between"><h3><?=esc_html($tutor->post_title)?></h3><?php pl_stars($id);?></div>
<p><?=esc_html($sub.' · '.$special)?></p>
<p class="muted"><?=pl_icon('pin',16)?><?=esc_html($area)?>, London</p>
<div class="price"><strong>£<?=(int)$price?></strong> / hour</div>
</a>
<?php pl_save($id); ?>
</article>
<?php endforeach; ?>
</div>
<div class="empty" hidden><h3><?=$saved?'No saved tutors here':'No tutors found'?></h3><p><?=$saved?'Tap the heart on any tutor profile to save it.':'Try another subject, area or price range.'?></p><a class="btn" href="<?=pl_link()?>#results">Browse all tutors</a></div>
<div class="center"><button class="pill all">Show all tutors <?=pl_icon('down',18)?></button></div>
</section>
<dialog id="filters">
<form class="stack">
<div class="between"><h2>Filters</h2><button type="button" class="close" aria-label="Close filters"><?=pl_icon('close')?></button></div>
<?php pl_select('area','London area',pl_options(TP_AREAS),'','All areas');
pl_select('level','Learning level',pl_options(TP_LEVELS),'','All levels');
pl_select('days','Availability',TP_DAYS,'','Any day');
pl_select('rating','Rating',['4'=>'4 stars and above','4.5'=>'4.5 stars and above'],'','Any rating'); ?>
<label>Maximum hourly price (£)<input name="price" type="number" min="5" max="500" placeholder="Any price"></label>
<?php pl_select('sort','Sort by',['low'=>'Lowest price','high'=>'Highest rating'],'','Featured'); ?>
<div class="between"><button type="reset" class="under">Clear all</button><button class="btn">Show tutors</button></div>
</form>
</dialog>
<div class="guide-banner between"><h2>What does a home lesson cost?</h2><a class="btn" href="<?=pl_link('tutor-prices')?>">Compare tutor prices <?=pl_icon('arrow')?></a></div>
