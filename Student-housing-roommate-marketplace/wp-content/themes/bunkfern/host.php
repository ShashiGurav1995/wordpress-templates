<?php
$uid=(int)get_queried_object_id();
if(!bk_host_public($uid)){
    echo '<div class="wrap empty-page stack"><h1>This host has no live listings</h1><a class="btn" href="'.bk_link().'#results">Browse rooms '.bk_icon('arrow').'</a></div>';
    return;
}
$user=get_userdata($uid);
$rooms=bf_listings($uid);
$score=bf_host_score($uid);
$reviews=bf_reviews(0,$uid);
?>
<div class="wrap host-page">
<section class="host-hero panel">
<?=bk_avatar($uid,112)?>
<div class="stack tight">
<p class="eyebrow">Bunkfern host</p>
<h1><?=esc_html($user->display_name)?></h1>
<p class="lede"><?=esc_html(bf_umeta($uid,'tagline'))?></p>
<div class="line wrap-line"><?php bk_badge('Verified host'); bk_stars($score); ?><span class="line muted"><?=bk_icon('chat',17)?>Replies <?=esc_html(bf_umeta($uid,'reply')?:'within a day')?></span><span class="line muted"><?=bk_icon('calendar',17)?>Hosting since <?=esc_html(wp_date('M Y',strtotime($user->user_registered)))?></span></div>
</div>
</section>
<div class="split host-split">
<section class="stack">
<h2>About <?=esc_html(strtok($user->display_name,' '))?></h2>
<p class="prose"><?=nl2br(esc_html(bf_umeta($uid,'about')))?></p>
<?php if(bf_umeta($uid,'habits')): ?><h3>At home</h3><?php bk_habits(bf_umeta($uid,'habits')); endif; ?>
</section>
<aside class="panel stack host-stats">
<div><b data-count="<?=count($rooms)?>"><?=count($rooms)?></b><small>live rooms</small></div>
<div><b><?=$score[1]?number_format($score[0],1):'New'?></b><small>average rating</small></div>
<div><b><?=$score[1]?number_format($score[2],1):'–'?></b><small>listing accuracy</small></div>
<div><b><?=$score[1]?number_format($score[3],1):'–'?></b><small>communication</small></div>
</aside>
</div>
<section class="stack">
<h2><?=esc_html(strtok($user->display_name,' '))?>’s rooms</h2>
<div class="cards three"><?php foreach($rooms as $i=>$r) bk_card($r,$i); ?></div>
</section>
<section class="stack">
<h2>Reviews of <?=esc_html(strtok($user->display_name,' '))?>’s rooms</h2>
<div class="review-list two"><?php foreach($reviews as $r) bk_review($r,true); if(!$reviews) echo '<p class="muted">No reviews yet.</p>'; ?></div>
</section>
</div>
