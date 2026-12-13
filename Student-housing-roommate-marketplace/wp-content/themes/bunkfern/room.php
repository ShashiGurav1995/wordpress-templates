<?php
$id=get_queried_object_id();
if(!bf_verified($id)){
    echo '<div class="wrap empty-page stack"><h1>This room is awaiting verification</h1><p class="muted">A moderator checks every listing before it goes live.</p><a class="btn" href="'.bk_link().'#results">Browse verified rooms</a></div>';
    return;
}
$m=fn($k)=>bf_meta($id,$k);
$host=(int)get_post_field('post_author',$id);
$rent=(int)$m('rent');
$deposit=(int)$m('deposit');
$taken=bf_taken($id);
$score=bf_score($id);
$reviews=bf_reviews($id);
$gallery=bk_gallery($id);
$hours=[];
for($h=(int)$m('start');$h<=(int)$m('end');$h++) $hours[$h]=gmdate('g:i a',gmmktime($h,0,0,1,1,2000));
$avail=DateTimeImmutable::createFromFormat('!Y-m-d',$m('available'),wp_timezone());
$earliest=max(current_datetime()->modify('+1 day'),$avail ?: current_datetime());
$months=match($m('term')){'Summer sublet'=>3,'Fall semester','Spring semester'=>4,'Academic year'=>9,default=>12};
$student=!is_user_logged_in() || bf_is('student');
$sample=$m('sample');
?>
<div class="wrap room-page">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=bk_link()?>#results">Rooms</a><?=bk_icon('next',14)?><a href="<?=esc_url(add_query_arg('area',$m('area'),bf_url()))?>#results"><?=esc_html($m('area'))?></a><?=bk_icon('next',14)?><span aria-current="page"><?=esc_html(get_the_title($id))?></span></nav>

<div class="gallery g<?=min(count($gallery),4)?>">
<?php foreach(array_slice($gallery,0,4) as $g=>$src): ?><figure><button type="button" aria-haspopup="dialog"><img src="<?=$src?>" alt="<?=esc_attr(get_the_title($id).' photo '.($g+1))?>" <?=$g?'loading="lazy"':'fetchpriority="high"'?>></button></figure><?php endforeach; ?>
<?php if($taken): ?><span class="tag dark big">Reserved</span><?php endif; ?>
<button class="pill expand-photos" type="button" aria-haspopup="dialog"><?=bk_icon('grid',16)?><?=count($gallery)?> photo<?=count($gallery)>1?'s':''?></button>
</div>
<dialog class="lightbox" aria-label="Room photos">
<div class="between">
<span class="photo-count" aria-live="polite"></span>
<button class="icon-btn close" aria-label="Close photos"><?=bk_icon('close')?></button>
</div>
<img alt="">
<?php if(count($gallery)>1): ?>
<div class="center">
<button class="icon-btn prev" aria-label="Previous photo"><?=bk_icon('prev')?></button>
<button class="icon-btn next" aria-label="Next photo"><?=bk_icon('next')?></button>
</div>
<?php endif; ?>
</dialog>

<div class="room-head">
<div class="stack tight">
<p class="eyebrow"><?=esc_html($m('type').' · '.$m('area').', Boston')?></p>
<h1><?=esc_html(get_the_title($id))?></h1>
<div class="line wrap-line"><?php bk_stars($score); bk_badge('Verified host'); ?><span class="muted line"><?=bk_icon('walk',17)?><?=(int)$m('minutes')?> min to <?=esc_html($m('campus'))?></span></div>
</div>
<div class="line"><button type="button" class="pill share" data-url="<?=esc_url(get_permalink($id))?>"><?=bk_icon('arrow',17)?>Share</button><?php bk_save($id); ?></div>
</div>

<div class="split">
<div class="stack room-main">
<?php if($sample): ?><p class="notice soft"><?=bk_icon('sparkle',18)?>This is a fictional demo room. You can try every flow, but no one will reply. Use sample details only.</p><?php endif; ?>
<div class="facts">
<div><?=bk_icon('wallet',22)?><small>Rent</small><b><?=bk_money($rent)?>/mo</b></div>
<div><?=bk_icon('shield',22)?><small>Deposit</small><b><?=$deposit?bk_money($deposit):'None'?></b></div>
<div><?=bk_icon('calendar',22)?><small>Move in</small><b><?=esc_html($avail && $avail>current_datetime()?wp_date('M j, Y',$avail->getTimestamp()):'Now')?></b></div>
<div><?=bk_icon('clock',22)?><small>Term</small><b><?=esc_html($m('term'))?></b></div>
<div><?=bk_icon('users',22)?><small>Housemates</small><b><?=(int)$m('housemates')?:'Just you'?></b></div>
<div><?=bk_icon('cap',22)?><small>Campus</small><b><?=esc_html($m('campus'))?></b></div>
</div>

<section class="stack"><h2>About this room</h2><p class="prose"><?=nl2br(esc_html(get_post_field('post_content',$id)))?></p></section>

<section class="stack"><h2>What’s included</h2>
<ul class="perks"><?php foreach(BF_PERKS as $k=>$label): $has=in_array($k,(array)$m('perks'),true); ?><li class="<?=$has?'':'off'?>"><?=bk_icon($k,20)?><span><?=esc_html($label)?></span><?php if(!$has): ?><span class="sr">(not included)</span><?php endif; ?></li><?php endforeach; ?></ul>
</section>

<section class="stack household" data-habits="<?=esc_attr(implode(',',(array)$m('habits')))?>">
<div class="between"><h2>Household vibe</h2><span class="match-meter" hidden><span class="ring"><b></b></span><small>your match</small></span></div>
<?php bk_habits($m('habits'),'chips vibe-list'); ?>
<p class="muted small vibe-hint">Pick your habits on the <a class="under" href="<?=bk_link('roommates')?>">roommate page</a> to see your match.</p>
</section>

<section class="host-card panel">
<?=bk_avatar($host,64)?>
<div class="stack tight">
<p class="eyebrow">Your host</p>
<h3><?=esc_html(get_the_author_meta('display_name',$host))?></h3>
<p class="muted"><?=esc_html(bf_umeta($host,'tagline'))?></p>
<div class="line wrap-line small"><?php bk_stars(bf_host_score($host),true); ?><span class="line"><?=bk_icon('chat',16)?>Replies <?=esc_html(bf_umeta($host,'reply')?:'within a day')?></span><span class="line"><?=bk_icon('home',16)?><?=count(bf_listings($host))?> listing<?=count(bf_listings($host))===1?'':'s'?></span></div>
</div>
<a class="pill" href="<?=bk_host_url($host)?>">View profile</a>
</section>

<section class="stack" id="reviews">
<h2>Reviews</h2>
<?php if($reviews): ?>
<div class="score-board">
<div class="big-score"><b><?=number_format($score[0],1)?></b><span class="stars"><?=str_repeat(bk_icon('star',16),(int)round($score[0]))?></span><small class="muted"><?=(int)$score[1]?> verified review<?=$score[1]===1?'':'s'?></small></div>
<div class="bars">
<?php foreach(['Overall'=>$score[0],'Listing accuracy'=>$score[2],'Host communication'=>$score[3]] as $label=>$v): ?>
<div class="bar-row"><span><?=esc_html($label)?></span><span class="bar"><i style="--w:<?=esc_attr($v/5*100)?>%"></i></span><b><?=number_format($v,1)?></b></div>
<?php endforeach; ?>
</div>
</div>
<div class="review-list two"><?php foreach($reviews as $r) bk_review($r); ?></div>
<?php else: ?><p class="muted">No reviews yet. Reviews come from students after a completed viewing or stay.</p><?php endif; ?>
</section>

<details class="report">
<summary><?=bk_icon('flag',17)?>Report this listing</summary>
<?php if(is_user_logged_in()): bk_form('report','stack'); bk_hidden('room',$id);
bk_select('reason','What’s wrong?',BF_REASONS); ?>
<label class="field"><span>Details for the moderator (optional)</span><textarea name="note" rows="3" maxlength="600"></textarea></label>
<button class="pill">Send report</button></form>
<?php else: ?><p class="muted"><a class="under" href="<?=esc_url(add_query_arg('back',$id,bf_url('login')))?>">Log in</a> to report a listing.</p><?php endif; ?>
</details>
</div>

<aside class="booking panel" id="book" data-busy="<?=esc_attr(wp_json_encode(bf_busy($id)))?>" data-rent="<?=$rent?>" data-deposit="<?=$deposit?>">
<div class="between"><p class="price big"><strong><?=bk_money($rent)?></strong> / month</p><?php bk_stars($score,true); ?></div>
<?php if($student): ?>
<div class="tabs" role="tablist" aria-label="Booking options">
<button role="tab" id="t-view" aria-controls="p-view" aria-selected="true">Viewing</button>
<button role="tab" id="t-res" aria-controls="p-res" aria-selected="false">Reserve</button>
<button role="tab" id="t-ask" aria-controls="p-ask" aria-selected="false">Ask</button>
<i aria-hidden="true"></i>
</div>
<div role="tabpanel" id="p-view" aria-labelledby="t-view">
<?php bk_form('viewing','stack request-form'); bk_hidden('room',$id); ?>
<div class="seg" role="radiogroup" aria-label="Viewing format"><label><input type="radio" name="format" value="in-person" checked><span><?=bk_icon('home',17)?>In person</span></label><label><input type="radio" name="format" value="video"><span><?=bk_icon('video',17)?>Video call</span></label></div>
<div class="grid2"><?php bk_select('date','Date',bf_view_slots($id)); bk_select('hour','Time (Boston)',$hours); ?></div>
<?php bk_message('Introduce yourself (optional)',false,'Program, move-in plans, a bit about your routine…'); ?>
<button class="btn wide"><?=is_user_logged_in()?'Request viewing':'Log in to request'?> <?=bk_icon('arrow')?></button>
<small class="muted center-text">Free to request. The exact address is shared once your host accepts.</small>
</form>
</div>
<div role="tabpanel" id="p-res" aria-labelledby="t-res" hidden>
<?php if($taken): ?><p class="notice soft">This room is reserved right now. Send your host a message to ask about upcoming availability.</p>
<?php else: bk_form('reserve','stack request-form'); bk_hidden('room',$id); ?>
<div class="grid2"><?php bk_input('movein','Move-in date',$earliest->format('Y-m-d'),'date','required min="'.esc_attr($earliest->format('Y-m-d')).'" max="'.esc_attr(current_datetime()->modify('+400 days')->format('Y-m-d')).'"');
bk_select('months','Stay length',array_combine(range(1,12),array_map(fn($n)=>$n.' month'.($n>1?'s':''),range(1,12))),$months); ?></div>
<dl class="breakdown">
<div><dt><?=bk_money($rent)?> × <span data-months><?=$months?></span> months</dt><dd data-total><?=bk_money($rent*$months)?></dd></div>
<div><dt>Security deposit <small>(refundable)</small></dt><dd><?=bk_money($deposit)?></dd></div>
<div><dt>Roomivy student fee</dt><dd class="free">$0</dd></div>
<div class="due"><dt>Due at move-in</dt><dd><?=bk_money($rent+$deposit)?></dd></div>
</dl>
<?php bk_message('Message to your host (optional)',false); ?>
<button class="btn wide"><?=is_user_logged_in()?'Request to reserve':'Log in to reserve'?> <?=bk_icon('arrow')?></button>
<small class="muted center-text">No payment now. Pay your host directly after you sign an agreement.</small>
</form><?php endif; ?>
</div>
<div role="tabpanel" id="p-ask" aria-labelledby="t-ask" hidden>
<?php bk_form('enquiry','stack request-form'); bk_hidden('room',$id); bk_message('Your question',true,'Is the room still free from September? Is there space for a bike?'); ?>
<button class="btn wide"><?=is_user_logged_in()?'Send message':'Log in to message'?> <?=bk_icon('chat')?></button>
</form>
</div>
<?php if(!is_user_logged_in()): ?><p class="small muted center-text">New to Roomivy? <a class="under" href="<?=esc_url(add_query_arg('back',$id,bf_url('join')))?>">Create a free student account</a></p><?php endif; ?>
<?php else: ?><p class="notice soft">Log in with a student account to book viewings or reserve rooms.</p><?php endif; ?>
</aside>
</div>

<?php
$similar=array_values(array_filter(bf_listings(),fn($r)=>$r->ID!==$id && (bf_meta($r->ID,'campus')===$m('campus') || bf_meta($r->ID,'area')===$m('area'))));
if(count($similar)<3) $similar=array_merge($similar,array_values(array_filter(bf_listings(),fn($r)=>$r->ID!==$id && !in_array($r,$similar,true))));
?>
<section class="stack similar">
<h2>More rooms near <?=esc_html($m('campus'))?></h2>
<div class="cards three"><?php foreach(array_slice($similar,0,3) as $i=>$r) bk_card($r,$i+4); ?></div>
</section>
</div>
<?php if($student): ?><div class="mobile-book"><p class="price"><strong><?=bk_money($rent)?></strong> / month</p><a class="btn" href="#book">Book a viewing</a></div><?php endif; ?>
