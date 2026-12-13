<?php
defined('ABSPATH') || exit;
$intros=get_posts(['post_type'=>'bf_intro','post_status'=>'publish','numberposts'=>-1]);
$households=array_filter(bf_listings(),fn($r)=>!bf_taken($r->ID) && (int)bf_meta($r->ID,'housemates')>0);
?>
<section class="wrap page-head stack">
<p class="eyebrow">Boston · Student housing</p>
<h1>Find roommates</h1>
<div class="between wrap-line">
<p class="lede">Meet students looking for a place or get to know the people in a shared home.</p>
<?php if(!is_user_logged_in() || bf_is('student')): ?>
<a class="btn" href="<?=is_user_logged_in()?bk_link('account').'#introduce':bk_link('join')?>"><?=bk_icon('plus',18)?>Introduce yourself</a>
<?php endif; ?>
</div>
</section>
<section class="wrap people stack">
<div class="grid3">
<?php bk_select('group','Looking for',['student'=>'Students seeking a room','home'=>'Households with a room'],'','Everyone');
bk_select('campus','Campus',bk_options(BF_CAMPUSES),'','Any campus');
bk_select('budget','Monthly rent or budget',[900=>'Up to $900',1200=>'Up to $1,200',1500=>'Up to $1,500',2000=>'Up to $2,000'],'','Any budget'); ?>
</div>
<div class="vibe">
<p><?=bk_icon('sparkle',19)?><b>Living habits</b><span class="muted">Choose what matters to you. The closest matches appear first.</span></p>
<div class="vibe-chips"><?php foreach(BF_HABITS as $k=>$label): ?><button type="button" data-vibe="<?=esc_attr($k)?>" aria-pressed="false"><?=esc_html($label)?></button><?php endforeach; ?></div>
</div>
<div class="between"><b class="person-count" aria-live="polite"></b><button class="under" type="button" data-reset-people>Reset filters</button></div>
<div class="people-grid">
<?php foreach(array_merge($intros,$households) as $item):
    $id=$item->ID;
    $peer=$item->post_type==='bf_intro';
    $author=(int)$item->post_author;
    if($peer && !bf_intro_live($id)) continue;
    $habits=(array)bf_meta($id,'habits');
    $rent=(int)bf_meta($id,'rent');
    $campus=bf_meta($id,'campus');
    $name=$peer?$item->post_title:get_the_author_meta('display_name',$author);
    $url=$peer?bf_url('account').'#introduce':get_permalink($id);
    ?>
    <article class="person stack panel" id="intro-<?=$id?>" data-group="<?=$peer?'student':'home'?>" data-habits="<?=esc_attr(implode(',',$habits))?>" data-campus="<?=esc_attr($campus)?>" data-budget="<?=$rent?>">
    <div class="between">
    <small class="pill-tag"><?=$peer?'Looking for a room':esc_html(bf_meta($id,'area').' · '.(int)bf_meta($id,'housemates').' housemate'.((int)bf_meta($id,'housemates')===1?'':'s'))?></small>
    <b class="percent small"></b>
    </div>
    <div class="line">
    <?php if($peer): ?><span class="avatar" style="--s:48px;--bg:var(--tint)"><?=esc_html(mb_strtoupper(mb_substr($name,0,1)))?></span>
    <?php else: ?><img src="<?=bk_img($id)?>" width="64" height="56" alt=""><?php endif; ?>
    <div><h3><?php if($peer): echo esc_html($name); else: ?><a href="<?=bk_host_url($author)?>"><?=esc_html($name)?> <?=bk_icon('verified',16)?></a><?php endif; ?></h3>
    <small class="muted"><?=esc_html($campus)?> · <?=$peer?'Up to ':''?><?=bk_money($rent)?>/mo</small></div>
    </div>
    <p><?=$peer?nl2br(esc_html($item->post_content)):esc_html($item->post_title)?></p>
    <?php bk_habits($habits); ?>
    <div class="person-actions">
    <?php if(!$peer): ?>
    <a class="pill" href="<?=esc_url($url)?>">View room</a>
    <?php if(!is_user_logged_in() || bf_is('student')): ?><a class="btn" href="<?=esc_url(add_query_arg('ask',1,$url))?>#book">Ask host <?=bk_icon('chat',17)?></a><?php endif; ?>
    <?php elseif($author===get_current_user_id()): ?>
    <a class="pill" href="<?=esc_url($url)?>">Edit introduction</a>
    <?php elseif(!is_user_logged_in()): ?>
    <a class="pill" href="<?=esc_url(add_query_arg('back',$id,bf_url('login')))?>">Log in to message</a>
    <?php elseif(bf_is('student')): ?>
    <details><summary class="btn">Message <?=bk_icon('chat',17)?></summary>
    <?php bk_form('enquiry'); bk_hidden('room',$id); bk_message('Your message'); ?>
    <button class="btn">Send message</button></form></details>
    <?php endif; ?>
    </div>
    </article>
<?php endforeach; ?>
</div>
<p class="people-empty empty" hidden>No matches yet. Try another campus or a higher budget.</p>
</section>
