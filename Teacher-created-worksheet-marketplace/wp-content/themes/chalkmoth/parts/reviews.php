<?php defined('ABSPATH') || exit;
$stars=absint(cm_get('stars'));
$all=cm_reviews([]);
$counts=array_fill(1,5,0);foreach($all as $r)$counts[max(1,min(5,(int)cm_meta($r->ID,'stars')))]++;
$list=$stars?array_filter($all,fn($r)=>(int)cm_meta($r->ID,'stars')===$stars):$all;
$total=count($all);$avg=$total?array_sum(array_map(fn($k,$v)=>$k*$v,array_keys($counts),$counts))/$total:0;
?>
<section class="page-head wrap">
    <h1>Worksheet reviews</h1>
    <p class="lead">Only people who completed at least one worksheet in a unit can review it, and each person reviews a unit once.</p>
</section>
<div class="wrap reviews-page">
    <aside class="rating-box">
        <p class="rating-num"><?=number_format($avg,1)?></p><?=cmt_stars($avg,20)?><p class="muted"><?=$total?> reviews</p>
        <ul class="dist">
        <?php for($i=5;$i>=1;$i--):$p=$total?round(100*$counts[$i]/$total):0;?>
            <li><a href="<?=esc_url($stars===$i?cm_url('reviews'):add_query_arg('stars',$i,cm_url('reviews')))?>" class="<?=$stars===$i?'is-on':''?>"><span><?=$i?> star</span><span class="dist-bar"><span style="--p:<?=$p?>%"></span></span><span class="muted"><?=$counts[$i]?></span></a></li>
        <?php endfor;?>
        </ul>
        <?php if($stars):?><a class="text-link" href="<?=esc_url(cm_url('reviews'))?>">Show all ratings</a><?php endif;?>
    </aside>
    <div class="review-stack">
    <?php foreach($list as $r):?>
        <article class="review">
            <header><?=cmt_avatar($r->post_author,'sm')?><span><strong><?=esc_html(cm_name($r->post_author))?></strong><span class="muted"><?=esc_html(cm_meta($r->ID,'role'))?></span></span><?=cmt_stars((int)cm_meta($r->ID,'stars'),14)?></header>
            <p><?=esc_html($r->post_content)?></p>
            <p class="small muted">On <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a> by <?=esc_html(cm_name(get_post_field('post_author',$r->post_parent)))?>, <?=esc_html(get_the_date('',$r))?></p>
        </article>
    <?php endforeach;if(!$list):?><p class="empty">No reviews with this rating yet.</p><?php endif;?>
    </div>
</div>
