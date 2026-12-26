<?php defined('ABSPATH') || exit;
$subject=sanitize_title(cm_get('subject'));
$teachers=cm_teachers();
$rows=[];
foreach($teachers as $t){
    $units=cm_units(['author'=>$t->ID]);
    $subs=[];foreach($units as $u)if($s=cm_term($u->ID,'cm_subject'))$subs[$s->slug]=$s->name;
    if($subject&&!isset($subs[$subject]))continue;
    $rows[]=[$t,$units,$subs,cm_teacher_rating($t->ID),cm_rate($t->ID),count(cm_slots($t->ID))];
}
usort($rows,fn($a,$b)=>[$b[5]>0,$b[3][0]]<=>[$a[5]>0,$a[3][0]]);
$rates=array_filter(array_map(fn($r)=>$r[4],$rows));
?>
<section class="page-head wrap">
    <h1>Book a session with the teacher who wrote the worksheet</h1>
    <p class="lead">Thirty minutes on video to work through a unit, plan how to use it with a class, or get unstuck. Prices are set by each teacher<?=$rates?', from '.esc_html(cm_money(min($rates))).' to '.esc_html(cm_money(max($rates))):''?>.</p>
    <nav class="pill-row" aria-label="Filter by subject">
        <a class="pill-link <?=$subject?'':'is-on'?>" href="<?=esc_url(cm_url('teachers'))?>">All subjects</a>
        <?php foreach(get_terms(['taxonomy'=>'cm_subject','hide_empty'=>true]) as $s):?><a class="pill-link <?=$subject===$s->slug?'is-on':''?>" href="<?=esc_url(add_query_arg('subject',$s->slug,cm_url('teachers')))?>"><?=esc_html($s->name)?></a><?php endforeach;?>
    </nav>
</section>
<div class="wrap teacher-list">
    <?php foreach($rows as [$t,$units,$subs,[$avg,$n],$rate,$open]):?>
    <article class="teacher-card">
        <?=cmt_avatar($t->ID,'lg')?>
        <div class="tc-main">
            <h2><a href="<?=esc_url(cm_teacher_url($t->ID))?>"><?=esc_html($t->display_name)?></a></h2>
            <p class="tc-head"><?=esc_html(cm_umeta($t->ID,'headline',''))?></p>
            <p class="muted"><?=esc_html(wp_trim_words(cm_umeta($t->ID,'bio',''),30))?></p>
            <p class="tc-tags"><?php foreach($subs as $slug=>$name):?><span class="tag" style="--h:<?=CMT_HUES[$slug]??212?>"><?=esc_html($name)?></span><?php endforeach;?><span class="muted small"><?=count($units)?> <?=count($units)===1?'unit':'units'?></span></p>
        </div>
        <div class="tc-side">
            <?php if($n):?><p><?=cmt_stars($avg,15)?> <strong><?=number_format($avg,1)?></strong> <span class="muted">(<?=$n?>)</span></p><?php endif;?>
            <?php if($rate&&$open):?><p class="tc-price"><strong><?=esc_html(cm_money($rate))?></strong> <span class="muted">/ <?=CM_SESSION_MINUTES?> min</span></p><p class="muted small"><?=$open?> open times in the next two weeks</p>
            <a class="btn btn-pencil" href="<?=esc_url(cm_teacher_url($t->ID).'#book')?>">See times</a>
            <?php else:?><p class="muted small">Not taking sessions right now</p><a class="btn btn-ghost" href="<?=esc_url(cm_teacher_url($t->ID))?>">See units</a><?php endif;?>
        </div>
    </article>
    <?php endforeach;?>
    <?php if(!$rows):?><div class="empty"><p>No teachers teach this subject yet.</p><a class="btn btn-ink" href="<?=esc_url(cm_url('teachers'))?>">Show all teachers</a></div><?php endif;?>
</div>
