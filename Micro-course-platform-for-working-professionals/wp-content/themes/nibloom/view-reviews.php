<?php defined('ABSPATH') || exit;
$live=array_map(fn($c)=>$c->ID,nb_public_courses());
$reviews=array_values(array_filter(get_posts(['post_type'=>'nb_review','post_status'=>'any','numberposts'=>-1]),fn($r)=>!nb_meta($r,'hidden') && in_array((int)nb_meta($r,'course'),$live,true)));
$topic=isset(NB_TOPICS[nb_query('topic')])?nb_query('topic'):'';
$n=array_fill_keys([5,4,3,2,1],0);
foreach($reviews as $r)$n[(int)nb_meta($r,'rating')]=($n[(int)nb_meta($r,'rating')]??0)+1;
$avg=$reviews?array_sum(array_map(fn($r)=>(int)nb_meta($r,'rating'),$reviews))/count($reviews):0;
$samples=count(array_filter($reviews,'nb_is_sample'));
$courses=nb_public_courses();
usort($courses,fn($a,$b)=>nb_rating($b)<=>nb_rating($a));
?>
<section class="page-hero wrap center">
    <p class="kicker"><?=nbt_icon('star',16)?>Reviews</p>
    <h1 class="h-page">What learners say about Nibloom</h1>
    <p class="lead narrow">Every review here was written by a learner after finishing at least <?=NB_REVIEW_AFTER?> lessons of the course. Moderators remove spam and personal details, never bad ratings.</p>
    <?php if($samples):?><p class="sample-note"><?=nbt_icon('info',16)?>This site shows sample data: <?=$samples?> of these reviews are fictional and marked as samples.</p><?php endif?>
</section>
<?php if($reviews):?>
<section class="wrap rev-page">
    <aside class="rev-side">
        <div class="rev-sum vertical" data-reveal>
            <div class="rs-big"><b><?=esc_html(number_format($avg,1))?></b><?=nbt_stars($avg,22)?><small><?=count($reviews)?> reviews across <?=count(array_unique(array_map(fn($r)=>(int)nb_meta($r,'course'),$reviews)))?> courses</small></div>
            <div class="rs-bars"><?php foreach($n as $s=>$k):?><span><em><?=$s?> star</em><i class="bar"><i style="--p:<?=round($k/count($reviews)*100)?>%"></i></i><small><?=$k?></small></span><?php endforeach?></div>
        </div>
        <div class="rev-courses" data-reveal>
            <h2 class="h-sub small">Top rated</h2>
            <?php foreach(array_slice(array_filter($courses,fn($c)=>nb_review_count($c)),0,5) as $c):?>
            <a href="<?=esc_url(nb_course_url($c).'#reviews')?>"><span class="dot" style="--c:<?=esc_attr(nbt_topic_color(nb_topic($c)))?>"></span><span><?=esc_html(nb_name($c->ID))?><small><?=esc_html(number_format(nb_rating($c),1))?> · <?=nb_review_count($c)?> reviews</small></span></a>
            <?php endforeach?>
        </div>
    </aside>
    <div>
        <div class="rev-filter" role="group" aria-label="Filter by topic" data-rev-filter>
            <a href="<?=esc_url(nb_url('reviews'))?>" data-topic="" <?=$topic===''?'aria-current="true"':''?>>All</a>
            <?php foreach(NB_TOPICS as $slug=>$t):if(!array_filter($reviews,fn($r)=>nb_topic((int)nb_meta($r,'course'))===$slug))continue;?><a href="<?=esc_url(nb_url('reviews',['topic'=>$slug]))?>" data-topic="<?=esc_attr($slug)?>" <?=$topic===$slug?'aria-current="true"':''?>><?=esc_html($t[0])?></a><?php endforeach?>
        </div>
        <div class="rev-grid">
            <?php foreach($reviews as $r):$c=nb_get_course((int)nb_meta($r,'course'));$t=nb_topic($c);?>
            <figure class="rev card" data-rev-topic="<?=esc_attr($t)?>" <?=$topic && $topic!==$t?'hidden':''?>>
                <div class="rev-top"><?=nbt_stars((int)nb_meta($r,'rating'),15)?><small><?=esc_html(nb_date_label($r->post_date,'M Y'))?></small></div>
                <blockquote><?=esc_html(nb_meta($r,'text'))?></blockquote>
                <figcaption><?=nbt_avatar(nb_user_name((int)nb_meta($r,'user')),34)?><span><b><?=esc_html(nb_user_name((int)nb_meta($r,'user')))?></b><small><?=esc_html(nb_meta($r,'role'))?></small></span></figcaption>
                <a class="rev-course" href="<?=esc_url(nb_course_url($c))?>" style="--c:<?=esc_attr(nbt_topic_color($t))?>"><?=nbt_icon(NB_TOPICS[$t][1],14)?><?=esc_html(nb_name($c->ID))?></a>
                <?php if(nb_meta($r,'reply')):?><div class="reply"><b><?=esc_html(nb_user_name($c->post_author))?> replied</b><p><?=esc_html(nb_meta($r,'reply'))?></p></div><?php endif?>
                <?php if(nb_is_sample($r)):?><span class="sample-tag">Sample review</span><?php endif?>
            </figure>
            <?php endforeach?>
        </div>
    </div>
</section>
<?php else:?>
<section class="wrap narrow center"><p class="lead">No reviews yet. Learners can review a course once they have finished <?=NB_REVIEW_AFTER?> lessons.</p><a class="btn bloom" href="<?=esc_url(nb_url('courses'))?>">Browse courses</a></section>
<?php endif?>
