<?php defined('ABSPATH') || exit;
global $cmt_teacher;
$t=$cmt_teacher;$tid=$t->ID;$uid=get_current_user_id();
$units=cm_units(['author'=>$tid]);
[$avg,$n]=cm_teacher_rating($tid);
$rate=cm_rate($tid);
$slots=cm_slots($tid);
$by_day=[];foreach($slots as $ts)$by_day[wp_date('Y-m-d',$ts)][]=$ts;
$reviews=$units?cm_reviews(['post_parent__in'=>wp_list_pluck($units,'ID'),'numberposts'=>6]):[];
?>
<div class="wrap teacher-page">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(cm_url('teachers'))?>">Teachers</a><span aria-hidden="true">/</span><span aria-current="page"><?=esc_html($t->display_name)?></span></nav>
    <div class="teacher-hero">
        <?=cmt_avatar($tid,'xl')?>
        <div>
            <h1><?=esc_html($t->display_name)?></h1>
            <p class="lead"><?=esc_html(cm_umeta($tid,'headline',''))?></p>
            <ul class="unit-facts">
                <?php if($n):?><li><?=cmt_stars($avg)?> <?=number_format($avg,1)?> across <?=$n?> reviews</li><?php endif;?>
                <li><?=cmt_icon('layers',18)?><?=count($units)?> <?=count($units)===1?'unit':'units'?></li>
                <?php if(cm_umeta($tid,'subjects','')):?><li><?=cmt_icon('book-open',18)?><?=esc_html(cm_umeta($tid,'subjects',''))?></li><?php endif;?>
                <?php if($rate):?><li><?=cmt_icon('video',18)?><?=esc_html(cm_money($rate))?> for <?=CM_SESSION_MINUTES?> minutes</li><?php endif;?>
            </ul>
        </div>
    </div>
    <div class="teacher-cols">
        <div>
            <section class="prose" aria-labelledby="about-h"><h2 id="about-h">About <?=esc_html(strtok($t->display_name,' '))?></h2><?=wp_kses_post(wpautop(esc_html(cm_umeta($tid,'bio',''))))?></section>
            <section aria-labelledby="units-h"><h2 id="units-h">Units by <?=esc_html(strtok($t->display_name,' '))?></h2>
                <?php if($units):?><div class="unit-grid compact"><?php foreach($units as $u)cmt_card($u);?></div><?php else:?><p class="muted">No published units yet.</p><?php endif;?>
            </section>
            <?php if($reviews):?><section class="reviews" aria-labelledby="trev-h"><h2 id="trev-h">What learners say</h2>
                <?php foreach($reviews as $r):?><article class="review"><header><?=cmt_avatar($r->post_author,'sm')?><span><strong><?=esc_html(cm_name($r->post_author))?></strong><span class="muted">on <?=esc_html(get_the_title($r->post_parent))?></span></span><?=cmt_stars((int)cm_meta($r->ID,'stars'),14)?></header><p><?=esc_html($r->post_content)?></p></article><?php endforeach;?>
            </section><?php endif;?>
        </div>
        <aside class="book-card" id="book" aria-labelledby="book-h">
            <h2 id="book-h">Book a session</h2>
            <?php if(!$rate||!$slots):?>
                <p class="muted"><?=esc_html(strtok($t->display_name,' '))?> isn't taking sessions right now. Their units are still open to buy.</p>
            <?php else:?>
                <p><?=CM_SESSION_MINUTES?> minutes on video, <?=esc_html(cm_money($rate))?>. Times are shown in <?=esc_html(wp_timezone_string())?>.</p>
                <form method="post" class="slot-form" data-slots>
                    <?php cm_form('book','<input type="hidden" name="cm_teacher_id" value="'.$tid.'">');cmt_error();?>
                    <fieldset><legend class="sr">Choose a time</legend>
                    <div class="days">
                    <?php foreach(array_slice($by_day,0,6,true) as $day=>$times):?>
                        <div class="day"><p class="day-h"><strong><?=esc_html(wp_date('D',$times[0]))?></strong><?=esc_html(wp_date('j M',$times[0]))?></p>
                        <?php foreach($times as $ts):$taken=cm_slot_taken($tid,$ts);?>
                            <label class="slot <?=$taken?'is-taken':''?>"><input type="radio" name="cm_start" value="<?=$ts?>" <?=$taken?'disabled':''?> required><span><?=esc_html(wp_date('g:i a',$ts))?></span><?php if($taken):?><span class="sr">, booked</span><?php endif;?></label>
                        <?php endforeach;?></div>
                    <?php endforeach;?>
                    </div></fieldset>
                    <label>What would you like to work on? <span class="muted">(optional)</span><textarea name="cm_note" rows="3" maxlength="600" placeholder="The unit, the sheet, or what you're stuck on"></textarea></label>
                    <?php if($uid===$tid):?><p class="muted small">This is your own page. Learners book from here.</p>
                    <?php elseif($uid):?><button class="btn btn-pencil btn-block">Continue to payment</button><p class="muted small">The time is held for <?=CM_HOLD_MINUTES?> minutes while you pay. Cancel free up to 24 hours before.</p>
                    <?php else:?><a class="btn btn-pencil btn-block" href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(cm_teacher_url($tid).'#book'),cm_url('login')))?>">Log in to book</a><?php endif;?>
                </form>
            <?php endif;?>
        </aside>
    </div>
</div>
