<?php
$saved=is_page('saved');
$rooms=bf_listings();
$all_reviews=bf_reviews();
if(!$saved): ?>
<section class="hero">
<img class="skyline" src="<?=bk_asset('boston.webp')?>" alt="" fetchpriority="high" width="1922" height="818">
<div class="wrap pitch">
<h1>Find your room.<br>Meet your <span>people.<svg aria-hidden="true" viewBox="0 0 240 18" preserveAspectRatio="none"><path pathLength="1" d="M3 15Q95 -2 236 8Q156 6 118 14"/></svg></span></h1>
<p>Verified student housing and roommates near Boston campuses.</p>
<form class="search" action="<?=bk_link()?>#results" role="search">
<label><?=bk_icon('cap',24)?><span>Campus<select name="campus"><option value="">Any campus</option><?php foreach(BF_CAMPUSES as $c): ?><option><?=esc_html($c)?></option><?php endforeach; ?></select></span></label>
<label><?=bk_icon('calendar',21)?><span>Move-in date<span class="move-value">Any date</span><input type="date" name="movein" min="<?=esc_attr(wp_date('Y-m-d'))?>"></span></label>
<label><?=bk_icon('wallet',22)?><span>Monthly rent<select name="budget"><option value="">Any budget</option><?php foreach([900,1000,1200,1500,1800,2000] as $b): ?><option value="<?=$b?>">Up to <?=bk_money($b)?></option><?php endforeach; ?></select></span></label>
<button class="go"><?=bk_icon('search',20)?>Search</button>
</form>
<div class="assurances"><span><?=bk_icon('shield',19)?>Verified hosts</span><span><?=bk_icon('users',19)?>Roommate matching</span><span><?=bk_icon('wallet',18)?>No student fees</span></div>
</div>
</section>
<?php else: ?>
<section class="wrap page-head stack">
<p class="eyebrow">Your shortlist</p>
<h1>Saved rooms</h1>
<p class="muted">Rooms you save on this device. Line them up on the <a class="under" href="<?=bk_link('compare')?>">compare page</a>.</p>
</section>
<?php endif; ?>

<section class="directory wrap" data-saved="<?=$saved?1:0?>" id="results">
<div class="controls">
<div class="types" role="group" aria-label="Room type">
<?php foreach(['All rooms','Private room','Shared room','Studio sublet','Ensuite room'] as $i=>$label): ?>
<button type="button" data-type="<?=$i?esc_attr($label):''?>" aria-pressed="<?=$i?'false':'true'?>"><?=bk_type_icon($label)?><span><?=esc_html($label==="Studio sublet"?"Studios":($i?$label."s":$label))?></span></button>
<?php endforeach; ?>
</div>
<div class="control-side">
<label class="sort"><?=bk_icon("sort",17)?><span class="sr">Sort</span><select name="sort" form="filter-form"><option value="">Recommended</option><option value="match">Best vibe match</option><option value="low">Lowest rent</option><option value="high">Highest rent</option><option value="rating">Top rated</option><option value="soon">Earliest move-in</option><option value="near">Closest to campus</option></select></label>
<button type="button" class="pill filter-open"><?=bk_icon('filters')?>Filters<span class="badge-count" hidden></span></button>
</div>
</div>
<div class="between heading sr"><h2 aria-live="polite"><?=$saved?'Your saved rooms':'Rooms near campus'?></h2><span class="muted result-note"></span><button class="under clear-search" type="button">Clear filters</button></div>
<div class="cards">
<?php foreach($rooms as $i=>$room) bk_card($room,$i); ?>
</div>
<div class="empty" hidden><?=bk_type_icon('')?><h3><?=$saved?'Nothing saved yet':'No rooms match those filters'?></h3><p class="muted"><?=$saved?'Tap the heart on any room to save it here.':'Try a higher budget, another campus or a later move-in date.'?></p><button type="button" class="btn reset-all"><?=$saved?'Browse all rooms':'Clear filters'?></button></div>
<div class="center"><button type="button" class="pill more" hidden>Show more rooms <?=bk_icon('down',18)?></button></div>
</section>

<dialog id="filters" aria-labelledby="filters-title">
<form id="filter-form" class="stack" method="dialog">
<div class="between"><h2 id="filters-title">Filters</h2><button type="button" class="icon-btn close" aria-label="Close filters"><?=bk_icon('close')?></button></div>
<div class="grid2">
<?php bk_select('area','Neighborhood',bk_options(BF_AREAS),'','Any neighborhood');
bk_select('campus','Near campus',bk_options(BF_CAMPUSES),'','Any campus');
bk_select('term','Lease term',bk_options(BF_TERMS),'','Any term');
bk_select('housemates','Housemates',['0'=>'Live alone','2'=>'Up to 2','4'=>'Up to 4'],'','Any number'); ?>
</div>
<label class="field range"><span>Max monthly rent <output>Any</output></span><input type="range" name="budget" min="200" max="6050" step="50" value="6050"></label>
<?php bk_input('movein','Move in by','','date','min="'.esc_attr(wp_date('Y-m-d')).'"'); ?>
<fieldset class="checks"><legend>Must include</legend><div>
<?php foreach(BF_PERKS as $k=>$label): ?><label class="tick"><input type="checkbox" name="perk" value="<?=esc_attr($k)?>"><span><?=bk_icon($k,17)?><?=esc_html($label)?></span></label><?php endforeach; ?>
</div></fieldset>
<div class="vibe" role="group" aria-labelledby="vibe-title">
<p id="vibe-title"><?=bk_icon('sparkle',18)?><b>Your vibe</b><span class="muted">Pick what matters at home and we’ll score each room.</span></p>
<div class="vibe-chips"><?php foreach(BF_HABITS as $k=>$label): ?><button type="button" data-vibe="<?=esc_attr($k)?>" aria-pressed="false"><?=esc_html($label)?></button><?php endforeach; ?></div>
</div>
<label class="tick solo"><input type="checkbox" name="open" value="1"><span>Hide reserved rooms</span></label>
<div class="between"><button type="reset" class="under">Clear all</button><button class="btn" value="apply">Show rooms</button></div>
</form>
</dialog>

<?php if($saved){ return; } ?>
<section class="how wrap" id="how">
<div class="section-head"><p class="eyebrow">How Roomivy works</p><h2>From first scroll to move-in day</h2>
<div class="toggle" role="tablist" aria-label="Choose a guide"><button role="tab" aria-selected="true" aria-controls="how-students" id="tab-students">For students</button><button role="tab" aria-selected="false" aria-controls="how-hosts" id="tab-hosts">For hosts</button><i aria-hidden="true"></i></div></div>
<div class="steps" id="how-students" role="tabpanel" aria-labelledby="tab-students">
<?php foreach([['search','Search & vibe-check','Filter by campus, budget and move-in date, then score households on the habits you care about.'],['video','Book a viewing','Pick a time in person or by video. The host shares the exact address once they accept.'],['key','Reserve & move in','Send a reservation request with your dates. Sign your agreement and pay rent directly to the host.']] as $n=>[$icon,$t,$p]): ?>
<article class="step"><span class="num"><?=$n+1?></span><span class="step-ico"><?=bk_icon($icon,28)?></span><h3><?=esc_html($t)?></h3><p class="muted"><?=esc_html($p)?></p></article>
<?php endforeach; ?>
</div>
<div class="steps" id="how-hosts" role="tabpanel" aria-labelledby="tab-hosts" hidden>
<?php foreach([['home','List your room','Add up to four photos, your rent and viewing hours. It takes about five minutes.'],['shield','Get verified','A moderator confirms your identity and your right to let the room before it goes live.'],['chat','Choose your roommate','Accept viewings and reservation requests from students whose vibe fits your home.']] as $n=>[$icon,$t,$p]): ?>
<article class="step"><span class="num"><?=$n+1?></span><span class="step-ico"><?=bk_icon($icon,28)?></span><h3><?=esc_html($t)?></h3><p class="muted"><?=esc_html($p)?></p></article>
<?php endforeach; ?>
</div>
</section>

<section class="promise">
<div class="wrap">
<div class="section-head light"><p class="eyebrow">The Roomivy promise</p><h2>Safer from the first message</h2></div>
<div class="promise-grid">
<?php foreach([['verified','Hosts verified by a moderator','Each listing passes three manual checks: the host’s identity, their right to rent, and that the photos are real.'],['pin','Address stays private','Listings only show the neighborhood. You get the exact address after your request is accepted.'],['wallet','No student fees, ever','Pay rent to your host under your own agreement. Never pay before you have viewed the room.'],['flag','Report anything','Flag a listing in one tap. Moderators review reports and can hide a room immediately.']] as [$icon,$t,$p]): ?>
<article><span class="p-ico"><?=bk_icon($icon,26)?></span><h3><?=esc_html($t)?></h3><p><?=esc_html($p)?></p></article>
<?php endforeach; ?>
</div>
</div>
</section>

<section class="earn wrap">
<div class="earn-copy stack">
<p class="eyebrow">For hosts</p>
<h2>Got a spare room this semester?</h2>
<p class="muted">Sublet while you’re on co-op or rent your top floor to a grad student. You choose who moves in, and listing is free.</p>
<a class="btn" href="<?=esc_url(add_query_arg('role','host',bf_url('join')))?>">List your room <?=bk_icon('arrow')?></a>
</div>
<div class="estimator panel">
<label class="field range"><span>Monthly rent <output data-money>$1,200</output></span><input type="range" min="600" max="2200" step="50" value="1200" data-estimate="rent"></label>
<label class="field range"><span>Months <output>9</output></span><input type="range" min="1" max="12" value="9" data-estimate="months"></label>
<p class="estimate"><small>Estimated income</small><b data-estimate-out>$10,800</b><small class="muted">Before taxes and any utilities you cover.</small></p>
</div>
</section>

<?php if($all_reviews): ?>
<section class="wrap reviews-strip">
<div class="between section-head"><div><p class="eyebrow">Reviews</p><h2>Students who found their people</h2></div><a class="under" href="<?=bk_link('room-reviews')?>">All reviews <?=bk_icon('arrow',16)?></a></div>
<?php $picked=[]; foreach($all_reviews as $r){ $rm=(int)bf_meta($r->ID,'room'); if(!isset($picked[$rm]) && (int)bf_meta($r->ID,'stars')>=4) $picked[$rm]=$r; if(count($picked)===3) break; } ?>
<div class="review-list"><?php foreach($picked as $r) bk_review($r,true); ?></div>
</section>
<?php endif; ?>

<section class="wrap guides">
<div class="section-head"><p class="eyebrow">Plan your move</p><h2>Guides for Boston student housing</h2></div>
<div class="guide-grid">
<a class="guide-card" href="<?=bk_link('room-prices')?>"><?=bk_icon('wallet',26)?><h3>Room prices by neighborhood</h3><p class="muted">Average rent, deposits and the cheapest verified rooms.</p><span><?=bk_icon('arrow',18)?></span></a>
<a class="guide-card" href="<?=bk_link('compare')?>"><?=bk_icon('filters',26)?><h3>Compare neighborhoods</h3><p class="muted">Commute times, rent and household vibe side by side.</p><span><?=bk_icon('arrow',18)?></span></a>
<a class="guide-card" href="<?=bk_link('how-it-works')?>"><?=bk_icon('calendar',26)?><h3>How booking works</h3><p class="muted">Viewings, reservations, deposits and staying safe.</p><span><?=bk_icon('arrow',18)?></span></a>
<a class="guide-card" href="<?=bk_link('room-reviews')?>"><?=bk_icon('star',26)?><h3>Room & host reviews</h3><p class="muted">Moderated reviews from verified viewings and stays.</p><span><?=bk_icon('arrow',18)?></span></a>
</div>
<div class="area-links"><span class="muted">Rooms in</span><?php foreach(BF_AREAS as $a): ?><a href="<?=esc_url(add_query_arg('area',$a,bf_url()))?>#results"><?=esc_html($a)?></a><?php endforeach; ?></div>
</section>

<section class="wrap faq">
<div class="section-head"><p class="eyebrow">Questions</p><h2>Good to know</h2></div>
<div class="faq-list"><?php foreach(array_slice(bk_faq(),0,4) as [$q,$a]): ?><details><summary><?=esc_html($q)?><?=bk_icon('down',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach; ?></div>
</section>
