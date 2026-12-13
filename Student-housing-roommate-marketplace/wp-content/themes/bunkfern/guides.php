<?php
$rooms=bf_listings();
$by=[];
foreach($rooms as $r) $by[bf_meta($r->ID,'area')][]=$r;
$avg=fn($list,$k)=>$list?round(array_sum(array_map(fn($r)=>(int)bf_meta($r->ID,$k),$list))/count($list)):0;
$slug=get_post_field('post_name',get_queried_object_id());
$head=match($slug){
    'how-it-works'=>['Booking guide','How booking a student room works','From your first search to move-in day. Here’s how viewings, reservations, payments and reviews work on Roomivy.'],
    'room-prices'=>['Price guide','Student room prices in Boston','Compare monthly rent and deposits by neighborhood. Figures come from verified Roomivy listings and update automatically.'],
    'room-reviews'=>['Reviews','Student room & host reviews','Every review comes from a student with a completed viewing or stay, and a moderator checks each one before it is published.'],
    default=>['Compare','Compare neighborhoods & rooms','See rent, commute times and household vibe across Boston neighborhoods, then line up your saved rooms side by side.'],
};
?>
<section class="wrap page-head stack">
<p class="eyebrow"><?=esc_html($head[0])?></p>
<h1><?=esc_html($head[1])?></h1>
<p class="lede"><?=esc_html($head[2])?></p>
</section>
<div class="wrap guide-page">
<?php if($slug==='how-it-works'): ?>
<section class="flow panel" aria-label="Request status">
<?php foreach([['search','Request','Choose a viewing time or send a reservation request.'],['check','Accepted','Your host accepts, then shares the address and next steps.'],['key','Viewing or move-in','Meet in person or by video, sign an agreement, then move in.'],['star','Review','Rate the listing’s accuracy and your host’s communication.']] as $n=>[$i,$t,$p]): ?>
<div class="flow-step"><span class="flow-ico"><?=bk_icon($i,24)?></span><b><?=esc_html($t)?></b><small class="muted"><?=esc_html($p)?></small></div>
<?php endforeach; ?>
</section>
<div class="two-col">
<section class="stack timeline" id="students"><h2><?=bk_icon('cap',24)?> For students</h2>
<?php foreach([
['Search with filters that matter','Filter by campus, move-in date, budget, lease term and perks like utilities included or in-unit laundry.'],
['Find compatible roommates','Choose your habits in Find roommates to rank shared homes and student introductions. Send a private message or post an introduction for review from your account.'],
['Book a viewing','Pick a time from the host’s calendar, in person or by video call. Times that are already booked are hidden.'],
['Request to reserve','Choose a move-in date and stay length. You’ll see the full rent, deposit and amount due at move-in before you send.'],
['Sign and pay your host','Agree the lease or sublet terms in writing, then pay rent directly to your host. Roomivy never takes money from students.'],
] as $n=>[$t,$p]): ?><article><span class="num"><?=$n+1?></span><div><h3><?=esc_html($t)?></h3><p class="muted"><?=esc_html($p)?></p></div></article><?php endforeach; ?>
</section>
<section class="stack timeline" id="hosts"><h2><?=bk_icon('home',24)?> For hosts</h2>
<?php foreach([
['Create a host account','Add a short profile, your household habits and how quickly you usually reply.'],
['List up to five rooms','Add photos, rent, deposit, availability, viewing days and what’s included.'],
['Pass manual verification','A moderator confirms your identity, your right to rent or sublet and that the photos match the room.'],
['Manage requests','Accept or decline viewings and reservations from your inbox. Each time slot and room can only be accepted once.'],
['Relist when you’re ready','After move-in, mark the reservation complete. Relist the room when it becomes free again.'],
] as $n=>[$t,$p]): ?><article><span class="num"><?=$n+1?></span><div><h3><?=esc_html($t)?></h3><p class="muted"><?=esc_html($p)?></p></div></article><?php endforeach; ?>
</section>
</div>
<section class="safety panel">
<h2><?=bk_icon('shield',24)?> Stay safe</h2>
<ul class="check-list"><?php foreach(['Never pay a deposit or rent before you have viewed the room, either in person or by live video.','Keep conversations in your Roomivy inbox until you have signed an agreement.','Ask for a written lease or sublet agreement, and check that subletting is allowed.','Report listings that ask for payment up front, look inaccurate or discriminate.'] as $t): ?><li><?=bk_icon('check',18)?><?=esc_html($t)?></li><?php endforeach; ?></ul>
</section>
<section class="faq stack"><h2>Frequently asked questions</h2><div class="faq-list"><?php foreach(bk_faq() as [$q,$a]): ?><details><summary><?=esc_html($q)?><?=bk_icon('down',18)?></summary><p><?=esc_html($a)?></p></details><?php endforeach; ?></div></section>
<div class="center"><a class="btn" href="<?=bk_link()?>#results">Find a room <?=bk_icon('arrow')?></a></div>

<?php elseif($slug==='room-prices'):
$all=$avg($rooms,'rent');
$sorted=$by; uasort($sorted,fn($a,$b)=>$avg($a,'rent')<=>$avg($b,'rent'));
$max=max([1,...array_values(array_map(fn($l)=>$avg($l,'rent'),$by))]);
?>
<div class="kpis">
<div><b><?=bk_money($all)?></b><small>average monthly rent</small></div>
<div><b><?=$sorted?esc_html(array_key_first($sorted)):'–'?></b><small>most affordable area</small></div>
<div><b><?=$rooms?bk_money(min(array_map(fn($r)=>(int)bf_meta($r->ID,'rent'),$rooms))):'–'?></b><small>cheapest room</small></div>
<div><b><?=count($rooms)?></b><small>verified listings</small></div>
</div>
<section class="panel stack chart" aria-label="Average rent by neighborhood">
<h2>Average rent by neighborhood</h2>
<?php foreach($sorted as $area=>$list): $a=$avg($list,'rent'); ?>
<div class="bar-row big"><a href="<?=esc_url(add_query_arg('area',$area,bf_url()))?>#results"><?=esc_html($area)?></a><span class="bar"><i style="--w:<?=esc_attr(round($a/$max*100))?>%"></i></span><b><?=bk_money($a)?></b></div>
<?php endforeach; ?>
</section>
<div class="table-wrap"><table>
<caption class="sr">Student room prices by neighborhood</caption>
<thead><tr><th>Neighborhood</th><th>Rooms</th><th>Average rent</th><th>Lowest rent</th><th>Average deposit</th><th>Average commute</th></tr></thead><tbody>
<?php foreach(BF_AREAS as $area): $list=$by[$area]??[]; ?>
<tr><td><b><?=esc_html($area)?></b></td><td><?=count($list)?></td><?php if($list): ?><td><?=bk_money($avg($list,'rent'))?></td><td><?=bk_money(min(array_map(fn($r)=>(int)bf_meta($r->ID,'rent'),$list)))?></td><td><?=bk_money($avg($list,'deposit'))?></td><td><?=$avg($list,'minutes')?> min</td><?php else: ?><td colspan="4" class="muted">No live listings yet</td><?php endif; ?></tr>
<?php endforeach; ?>
</tbody></table></div>
<section class="stack"><h2>Every room by price</h2>
<div class="table-wrap"><table><thead><tr><th>Room</th><th>Type</th><th>Area</th><th>Term</th><th>Rating</th><th>Rent</th></tr></thead><tbody>
<?php $list=$rooms; usort($list,fn($a,$b)=>bf_meta($a->ID,'rent')<=>bf_meta($b->ID,'rent'));
foreach($list as $r): $id=$r->ID; ?>
<tr><td><a class="line" href="<?=esc_url(get_permalink($id))?>"><img src="<?=bk_img($id)?>" width="64" height="48" alt="" loading="lazy"><?=esc_html($r->post_title)?></a></td><td><?=esc_html(bf_meta($id,'type'))?></td><td><?=esc_html(bf_meta($id,'area'))?></td><td><?=esc_html(bf_meta($id,'term'))?></td><td><?php bk_stars(bf_score($id),true); ?></td><td><b><?=bk_money(bf_meta($id,'rent'))?></b></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
<p class="muted small">Rents are what hosts list on Roomivy. Confirm the final rent, utilities and deposit in your written agreement.</p>

<?php elseif($slug==='room-reviews'):
$reviews=bf_reviews();
$s=bf_score_of($reviews);
?>
<?php if($reviews): ?>
<div class="score-board panel">
<div class="big-score"><b><?=number_format($s[0],1)?></b><span class="stars"><?=str_repeat(bk_icon('star',18),(int)round($s[0]))?></span><small class="muted"><?=(int)$s[1]?> moderated reviews</small></div>
<div class="bars"><?php foreach(['Overall'=>$s[0],'Listing accuracy'=>$s[2],'Host communication'=>$s[3]] as $l=>$v): ?><div class="bar-row"><span><?=esc_html($l)?></span><span class="bar"><i style="--w:<?=esc_attr($v/5*100)?>%"></i></span><b><?=number_format($v,1)?></b></div><?php endforeach; ?></div>
</div>
<div class="review-list two"><?php foreach($reviews as $r) bk_review($r,true); ?></div>
<?php else: ?><p class="muted">No reviews yet.</p><?php endif; ?>

<?php else: ?>
<section class="stack">
<h2>Neighborhoods at a glance</h2>
<div class="hood-grid">
<?php foreach(BF_AREAS as $area): $list=$by[$area]??[];
$habits=[];
foreach($list as $r) foreach((array)bf_meta($r->ID,'habits') as $h) $habits[$h]=($habits[$h]??0)+1;
arsort($habits);
$campuses=array_unique(array_map(fn($r)=>bf_meta($r->ID,'campus'),$list)); ?>
<article class="hood panel">
<div class="between"><h3><?=esc_html($area)?></h3><span class="pill-tag"><?=count($list)?> room<?=count($list)===1?'':'s'?></span></div>
<?php if($list): ?>
<dl><div><dt>Avg rent</dt><dd><?=bk_money($avg($list,'rent'))?></dd></div><div><dt>Avg commute</dt><dd><?=$avg($list,'minutes')?> min</dd></div><div><dt>Near</dt><dd><?=esc_html(implode(', ',$campuses))?></dd></div></dl>
<?php bk_habits(array_slice(array_keys($habits),0,3)); ?>
<a class="under small" href="<?=esc_url(add_query_arg('area',$area,bf_url()))?>#results">See rooms in <?=esc_html($area)?></a>
<?php else: ?><p class="muted small">No live listings yet.</p><?php endif; ?>
</article>
<?php endforeach; ?>
</div>
</section>
<section class="stack compare-saved">
<div class="between"><h2>Your saved rooms, side by side</h2><a class="under small" href="<?=bk_link('saved')?>">Manage saved rooms</a></div>
<p class="muted compare-empty">Save rooms with the heart button and they’ll line up here.</p>
<div class="table-wrap"><table class="compare-table" hidden><thead><tr><th>Room</th><th>Rent</th><th>Deposit</th><th>Move in</th><th>Term</th><th>Commute</th><th>Housemates</th><th>Included</th><th>Rating</th><th>Vibe match</th></tr></thead><tbody>
<?php foreach($rooms as $r): $id=$r->ID; ?>
<tr data-id="<?=(int)$id?>" data-habits="<?=esc_attr(implode(',',(array)bf_meta($id,'habits')))?>" hidden><td><a class="line" href="<?=esc_url(get_permalink($id))?>"><img src="<?=bk_img($id)?>" width="64" height="48" alt="" loading="lazy"><span><?=esc_html($r->post_title)?><small class="muted"><?=esc_html(bf_meta($id,'type').' · '.bf_meta($id,'area'))?></small></span></a></td>
<td><b><?=bk_money(bf_meta($id,'rent'))?></b></td><td><?=bk_money(bf_meta($id,'deposit'))?></td><td><?=esc_html(bk_movein(bf_meta($id,'available')))?></td><td><?=esc_html(bf_meta($id,'term'))?></td><td><?=(int)bf_meta($id,'minutes')?> min to <?=esc_html(bf_meta($id,'campus'))?></td><td><?=(int)bf_meta($id,'housemates')?></td><td><?=count((array)bf_meta($id,'perks'))?> perks</td><td><?php bk_stars(bf_score($id),true); ?></td><td class="vibe-cell">–</td></tr>
<?php endforeach; ?>
</tbody></table></div>
</section>
<?php endif; ?>
</div>
