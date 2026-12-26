<?php defined('ABSPATH') || exit;
$u=get_queried_object();$id=$u->ID;$uid=get_current_user_id();
$teacher=(int)$u->post_author;
$sheets=cm_sheets($id,$u->post_status==='publish'?'publish':['publish','draft','pending']);
[$count,$done,$minutes,$next]=cm_unit_stats($id);
[$avg,$n]=cm_rating($id);
$open=cm_can_open($id);
$price=cm_price($id);
$s=cm_term($id,'cm_subject');$g=cm_term($id,'cm_grade');
$reviews=cm_reviews(['post_parent'=>$id]);
$can_review=$uid&&$uid!==$teacher&&$open&&array_filter($sheets,fn($x)=>cm_sheet_done($x->ID))&&!get_option('cm_rev_'.$id.'_'.$uid);
$preview=array_values(array_filter($sheets,fn($x)=>cm_meta($x->ID,'preview')))[0]??null;
$owned=$uid&&in_array($id,cm_owned(),true);
?>
<div class="wrap unit-page">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(cm_url('worksheets'))?>">Worksheets</a><span aria-hidden="true">/</span><?php if($s):?><a href="<?=esc_url(get_term_link($s))?>"><?=esc_html($s->name)?></a><span aria-hidden="true">/</span><?php endif;?><span aria-current="page"><?=esc_html($u->post_title)?></span></nav>
    <?php if($u->post_status!=='publish'):?><p class="notice-line"><?=cmt_icon('eye',18)?> Preview. This unit is <?=esc_html($u->post_status==='pending'?'waiting for moderator review':'a draft')?> and only you can see it.</p><?php endif;?>
    <div class="unit-hero">
        <div class="unit-intro">
            <h1><?=esc_html($u->post_title)?></h1>
            <p class="lead"><?=esc_html(cm_meta($id,'intro'))?></p>
            <ul class="unit-facts">
                <?php if($n):?><li><a href="#reviews"><?=cmt_stars($avg)?> <?=number_format($avg,1)?> from <?=$n?> <?=$n===1?'review':'reviews'?></a></li><?php endif;?>
                <li><?=cmt_icon('file-text',18)?><?=$count?> worksheets</li>
                <li><?=cmt_icon('clock',18)?>About <?=$minutes?> minutes</li>
                <?php if($g):?><li><?=cmt_icon('graduation-cap',18)?><a href="<?=esc_url(get_term_link($g))?>"><?=esc_html($g->name)?></a></li><?php endif;?>
                <li><?=cmt_icon('printer',18)?>Online or printed</li>
            </ul>
            <a class="byline" href="<?=esc_url(cm_teacher_url($teacher))?>"><?=cmt_avatar($teacher)?><span>Written by <strong><?=esc_html(cm_name($teacher))?></strong><span class="muted"><?=esc_html(cm_umeta($teacher,'headline',''))?></span></span></a>
        </div>
        <aside class="buy-card" aria-label="Get this unit">
            <?=cmt_paper($id,'big')?>
            <?php if($open&&$uid):?>
                <p class="buy-state"><?=cmt_icon('circle-check',18)?><?=$price?($owned?'You own this unit.':(cm_has_pass()?'Open with your Classroom Pass.':'You can open this unit.')):'Free unit.'?></p>
                <?php cmt_bar($done,$count);?><p class="muted small"><?=$done?> of <?=$count?> worksheets complete</p>
                <?php if($next):?><a class="btn btn-pencil btn-block" href="<?=esc_url(get_permalink($next))?>"><?=$done?'Continue':'Start'?> with “<?=esc_html($next->post_title)?>”</a><?php endif;?>
                <?php if(!$price&&!cm_on_desk($id)):?><form method="post"><?php cm_form('enroll','<input type="hidden" name="cm_unit_id" value="'.$id.'">');?><button class="btn btn-ghost btn-block"><?=cmt_icon('bookmark',18)?>Add to my desk</button></form><?php endif;?>
            <?php elseif($open):?>
                <p class="price-big">Free</p>
                <?php if($next):?><a class="btn btn-pencil btn-block" href="<?=esc_url(get_permalink($next))?>">Start the first worksheet</a><?php endif;?>
                <p class="muted small"><a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(get_permalink($id)),cm_url('signup')))?>">Create a free account</a> to save your progress.</p>
            <?php else:?>
                <p class="price-big"><?=esc_html(cm_money($price))?> <small>one payment, yours to keep</small></p>
                <a class="btn btn-pencil btn-block" href="<?=esc_url(add_query_arg('item','unit-'.$id,cm_url('checkout')))?>">Buy this unit</a>
                <?php if($preview):?><a class="btn btn-ghost btn-block" href="<?=esc_url(get_permalink($preview))?>">Try the free sample sheet</a><?php endif;?>
                <p class="muted small">Or open every unit with the <a href="<?=esc_url(cm_url('pricing'))?>">Classroom Pass</a> for <?=esc_html(cm_money(CM_PASS_PRICE))?> a year.</p>
            <?php endif;?>
        </aside>
    </div>

    <div class="unit-cols">
        <div>
            <section aria-labelledby="sheets-h">
                <h2 id="sheets-h">Worksheets in this unit</h2>
                <ol class="sheet-list">
                <?php foreach($sheets as $i=>$x):$xd=cm_sheet_done($x->ID);$xo=cm_sheet_open($x->ID);$q=cm_questions($x->ID);$written=count(array_filter($q,fn($k)=>$k['t']==='response'));?>
                    <li class="<?=$xd?'is-done':''?>">
                        <a href="<?=esc_url($xo?get_permalink($x):add_query_arg('item','unit-'.$id,cm_url('checkout')))?>">
                            <span class="sheet-n"><?=$xd?cmt_icon('check',18):$i+1?></span>
                            <span class="sheet-t"><strong><?=esc_html($x->post_title)?></strong><span class="muted"><?=count($q)?> questions<?=$written?', '.$written.' written':''?>, <?=(int)cm_meta($x->ID,'minutes')?> min</span></span>
                            <?php if(!$xo):?><span class="tag"><?=cmt_icon('lock',14)?>Locked</span><?php elseif(cm_meta($x->ID,'preview')&&!$open):?><span class="tag tag-free">Free sample</span><?php endif;?>
                        </a>
                    </li>
                <?php endforeach;?>
                </ol>
            </section>
            <section class="prose" aria-labelledby="about-h"><h2 id="about-h">About this unit</h2><?=wp_kses_post(wpautop($u->post_content))?></section>
        </div>
        <section id="reviews" class="reviews" aria-labelledby="rev-h">
            <h2 id="rev-h">Reviews</h2>
            <?php if($n):?><p class="rating-sum"><span class="rating-num"><?=number_format($avg,1)?></span><?=cmt_stars($avg,18)?><span class="muted"><?=$n?> <?=$n===1?'review':'reviews'?> from people who completed a worksheet</span></p><?php endif;?>
            <?php if($can_review):?>
            <form method="post" class="review-form">
                <?php cm_form('review','<input type="hidden" name="cm_unit_id" value="'.$id.'">');cmt_error();?>
                <fieldset class="star-pick"><legend>Your rating</legend>
                    <?php for($i=5;$i>=1;$i--):?><input type="radio" id="star<?=$i?>" name="cm_stars" value="<?=$i?>" required><label for="star<?=$i?>" title="<?=$i?> stars"><?=cmt_icon('star',26)?><span class="sr"><?=$i?> stars</span></label><?php endfor;?>
                </fieldset>
                <label>How did the unit work for you?<textarea name="cm_review" rows="4" minlength="20" maxlength="1200" required></textarea></label>
                <label>You are a… <span class="muted">(optional)</span><input name="cm_reviewer" maxlength="40" placeholder="Parent, Grade 4 teacher, learner"></label>
                <button class="btn btn-ink">Publish review</button>
            </form>
            <?php elseif($uid&&$open&&!get_option('cm_rev_'.$id.'_'.$uid)&&$uid!==$teacher):?><p class="muted">Complete a worksheet in this unit to leave a review.</p><?php endif;?>
            <?php foreach($reviews as $r):?>
                <article class="review">
                    <header><?=cmt_avatar($r->post_author,'sm')?><span><strong><?=esc_html(cm_name($r->post_author))?></strong><span class="muted"><?=esc_html(cm_meta($r->ID,'role'))?></span></span><?=cmt_stars((int)cm_meta($r->ID,'stars'),14)?></header>
                    <p><?=esc_html($r->post_content)?></p>
                    <time class="muted small" datetime="<?=esc_attr(get_the_date('c',$r))?>"><?=esc_html(get_the_date('',$r))?></time>
                </article>
            <?php endforeach;if(!$reviews):?><p class="muted">No reviews yet. Reviews open to anyone who completes a worksheet in this unit.</p><?php endif;?>
        </section>
    </div>
</div>
