<?php
defined('ABSPATH') || exit;
$u=get_queried_object();
$uid=$u->ID;
$items=lvw_provider_services($uid,'publish');
$reviews=array_merge(...array_map(fn($p)=>lvw_reviews($p->ID),$items?:[]))?:[];
usort($reviews,fn($a,$b)=>strcmp($b->post_date,$a->post_date));
$acc_n=0;$acc_sum=0;
foreach($items as $p){[$pct,$c]=lvw_accuracy($p->ID);$acc_n+=$c;$acc_sum+=$pct*$c;}
[$score,$count]=lvw_provider_rating($uid);
?>
<section class="wrap section provider-page">
<header class="provider-hero" data-reveal>
    <?=lvt_avatar($uid,112)?>
    <div>
        <p class="svc-kicker"><?=lvt_icon('map-pin',17)?><?=esc_html(LVW_PLACES[lvw_umeta($uid,'base')][0]??'')?>, <?=esc_html(LVW_PLACES[lvw_umeta($uid,'base')][1]??'')?></p>
        <h1><?=esc_html(lvw_business($uid))?></h1>
        <p class="provider-meta"><?=lvt_stars($uid,true)?>
            <?php if(lvw_umeta($uid,'led')):?><span class="pill led"><?=lvt_icon('heart-handshake',14)?>Disabled-led business</span><?php endif?>
            <?php if(lvw_verified($uid)):?><span class="pill ok"><?=lvt_icon('shield-check',14)?>Credentials checked</span><?php endif?></p>
        <?php if(lvw_umeta($uid,'story')):?><p class="lede"><?=esc_html(lvw_umeta($uid,'story'))?></p><?php endif?>
    </div>
</header>
<dl class="stat-row" data-reveal>
    <div><dt>Services</dt><dd data-count="<?=count($items)?>"><?=count($items)?></dd></div>
    <div><dt>Rating</dt><dd><?=esc_html($count?$score:'New')?></dd></div>
    <div><dt>Access accurate</dt><dd><?=$acc_n?'<span data-count="'.(int)round($acc_sum/$acc_n).'">'.(int)round($acc_sum/$acc_n).'</span>%':'–'?></dd></div>
    <div><dt>Replies</dt><dd class="small"><?=esc_html(ucfirst(lvw_umeta($uid,'reply')?:'within a day'))?></dd></div>
    <div><dt>Since</dt><dd><?=esc_html(lvw_umeta($uid,'since'))?></dd></div>
</dl>
<div class="two-col">
    <div>
        <h2>Services</h2>
        <div class="grid cards two"><?php foreach($items as $i=>$p)lvt_card($p,$i)?></div>
        <h2>Reviews</h2>
        <?php lvt_reviews_list(0,8,$reviews)?>
    </div>
    <aside class="side-panel">
        <h2>Contact and credentials</h2>
        <dl class="facts stacked">
            <div><dt>Run by</dt><dd><?=esc_html($u->display_name)?></dd></div>
            <?php if(lvw_umeta($uid,'languages')):?><div><dt>Languages</dt><dd><?=esc_html(lvw_umeta($uid,'languages'))?></dd></div><?php endif?>
            <div><dt>Declared credentials</dt><dd><?=esc_html(implode(', ',lvt_creds($uid))?:'None yet')?></dd></div>
            <div><dt>Checked by Levelwend</dt><dd><?=lvw_verified($uid)?'Yes. A moderator has seen the documents.':'Not yet.'?></dd></div>
        </dl>
        <p class="fine">To ask a question, open one of the services and choose “Ask a question”. Messages stay on Levelwend so moderators can help if something goes wrong.</p>
    </aside>
</div>
</section>
