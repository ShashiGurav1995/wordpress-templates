<?php defined('ABSPATH') || exit;
/* The catalogue. Filters are a plain GET form, so they work without scripts; site.js filters the same cards instantly. */
$topic=nbt_topic_key()?:(isset(NB_TOPICS[nb_query('topic')])?nb_query('topic'):'');
$on_topic=nbt_view()==='topic';
$q=mb_strtolower(nb_query('q'));
$level=isset(NB_LEVELS[nb_query('level')])?nb_query('level'):'';
$length=isset(NB_LENGTHS[nb_query('length')])?nb_query('length'):'';
$price=in_array(nb_query('price'),['free','paid'],true)?nb_query('price'):'';
$rated=nb_query('rated')==='4';
$sort=isset(NB_SORTS[nb_query('sort')])?nb_query('sort'):'popular';
$all=nb_public_courses();
$pool=$on_topic?array_values(array_filter($all,fn($c)=>nb_topic($c)===$topic)):$all;
$match=function($c)use($topic,$q,$level,$length,$price,$rated){
    if($topic && nb_topic($c)!==$topic)return false;
    if($level && nb_level($c)!==$level)return false;
    if($length){[$x,$lo,$hi]=NB_LENGTHS[$length];$m=nb_course_minutes($c);if($m<$lo || $m>$hi)return false;}
    if($price==='free' && !nb_is_free($c))return false;
    if($price==='paid' && nb_is_free($c))return false;
    if($rated && nb_rating($c)<4)return false;
    if($q!==''){
        $hay=mb_strtolower(nb_name($c->ID).' '.nb_meta($c,'subtitle').' '.nb_user_name($c->post_author).' '.NB_TOPICS[nb_topic($c)][0]);
        foreach(preg_split('/\s+/',$q) as $w)if($w!=='' && !str_contains($hay,$w))return false;
    }
    return true;
};
usort($pool,fn($a,$b)=>match($sort){
    'rating'=>nb_rating($b)<=>nb_rating($a) ?: nb_review_count($b)<=>nb_review_count($a),
    'new'=>strcmp($b->post_date,$a->post_date),
    'short'=>nb_course_minutes($a)<=>nb_course_minutes($b),
    default=>nb_learner_count($b)<=>nb_learner_count($a),
});
$shown=array_values(array_filter($pool,$match));
$base=$on_topic?nb_topic_url($topic):nb_url('courses');
$t=$topic?NB_TOPICS[$topic]:null;
?>
<section class="cat-hero<?=$t?' has-topic':''?>" style="<?=$t?'--c:'.esc_attr($t[3]):''?>">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(home_url('/'))?>">Home</a><?=nbt_icon('chevron-right',14)?><?php if($on_topic):?><a href="<?=esc_url(nb_url('courses'))?>">Courses</a><?=nbt_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($t[0])?></span><?php else:?><span aria-current="page">Courses</span><?php endif?></nav>
        <?php if($on_topic):?>
            <span class="cat-ico" aria-hidden="true"><?=nbt_icon($t[1],30)?></span>
            <h1 class="h-page"><?=esc_html($t[0])?> courses</h1>
            <p class="lead"><?=esc_html($t[2])?> Every course here takes under an hour and ends with a certificate.</p>
        <?php else:?>
            <h1 class="h-page">Short courses for the work you do</h1>
            <p class="lead"><?=count($all)?> micro-courses in lessons of 5 to 10 minutes, each with quizzes and a certificate. Start with a free course, or filter by what fits this week.</p>
        <?php endif?>
    </div>
</section>
<section class="wrap catalog" data-catalog>
    <form class="filters" id="filters" method="get" action="<?=esc_url($base)?>" data-filters>
        <div class="f-search"><label class="sr" for="cq">Search courses</label><?=nbt_icon('search',18)?><input id="cq" name="q" type="search" value="<?=esc_attr(nb_query('q'))?>" placeholder="Search by skill, tool or instructor"></div>
        <button class="btn ghost f-toggle" type="button" aria-expanded="false" aria-controls="f-panel" data-f-toggle><?=nbt_icon('sliders-horizontal',17)?>Filters</button>
        <div class="f-panel" id="f-panel">
            <?php if(!$on_topic):?>
            <fieldset><legend>Topic</legend>
                <label class="f-opt"><input type="radio" name="topic" value="" <?=checked($topic,'',false)?>><span>All topics</span></label>
                <?php foreach(NB_TOPICS as $slug=>$tt):?><label class="f-opt"><input type="radio" name="topic" value="<?=esc_attr($slug)?>" <?=checked($topic,$slug,false)?>><span><i style="--c:<?=esc_attr($tt[3])?>"></i><?=esc_html($tt[0])?></span></label><?php endforeach?>
            </fieldset>
            <?php endif?>
            <fieldset><legend>Length</legend>
                <label class="f-opt"><input type="radio" name="length" value="" <?=checked($length,'',false)?>><span>Any length</span></label>
                <?php foreach(NB_LENGTHS as $k=>[$label]):?><label class="f-opt"><input type="radio" name="length" value="<?=esc_attr($k)?>" <?=checked($length,$k,false)?>><span><?=esc_html($label)?></span></label><?php endforeach?>
            </fieldset>
            <fieldset><legend>Level</legend>
                <label class="f-opt"><input type="radio" name="level" value="" <?=checked($level,'',false)?>><span>Any level</span></label>
                <?php foreach(NB_LEVELS as $k=>$label):?><label class="f-opt"><input type="radio" name="level" value="<?=esc_attr($k)?>" <?=checked($level,$k,false)?>><span><?=esc_html($label)?></span></label><?php endforeach?>
            </fieldset>
            <fieldset><legend>Price</legend>
                <label class="f-opt"><input type="radio" name="price" value="" <?=checked($price,'',false)?>><span>Free and paid</span></label>
                <label class="f-opt"><input type="radio" name="price" value="free" <?=checked($price,'free',false)?>><span>Free</span></label>
                <label class="f-opt"><input type="radio" name="price" value="paid" <?=checked($price,'paid',false)?>><span>Paid, or with Plus</span></label>
            </fieldset>
            <label class="f-opt f-check"><input type="checkbox" name="rated" value="4" <?=checked($rated,true,false)?>><span><?=nbt_icon('star',15)?>Rated 4 and up</span></label>
            <noscript><button class="btn ink wide" type="submit">Show courses</button></noscript>
        </div>
    </form>
    <div class="results">
        <div class="r-bar">
            <p class="r-count" aria-live="polite"><b data-count-shown><?=count($shown)?></b> <span data-count-word><?=count($shown)===1?'course':'courses'?></span></p>
            <label class="r-sort"><span>Sort</span><select name="sort" form="filters" data-sort>
                <?php foreach(NB_SORTS as $k=>$label):?><option value="<?=esc_attr($k)?>" <?=selected($sort,$k,false)?>><?=esc_html($label)?></option><?php endforeach?>
            </select></label>
        </div>
        <div class="active-filters" data-active></div>
        <div class="cgrid" data-grid>
            <?php foreach($pool as $c):$vis=$match($c);?>
                <?=str_replace('data-card>','data-card'.($vis?'':' hidden').'>',nbt_course_card($c))?>
            <?php endforeach?>
        </div>
        <div class="empty" data-empty <?=$shown?'hidden':''?>>
            <?=nbt_bloom(0,5,90,'#E8457A',false)?>
            <h2>No courses match yet</h2>
            <p>Try fewer filters, or a broader word. New courses are added every month.</p>
            <a class="btn ghost" href="<?=esc_url($base)?>" data-clear>Clear filters</a>
        </div>
    </div>
</section>
<?php if($on_topic):
$others=array_diff_key(NB_TOPICS,[$topic=>1]);?>
<section class="sec wrap">
    <h2 class="h-sub">Other topics</h2>
    <div class="topic-pills"><?php foreach($others as $slug=>$tt):?><a href="<?=esc_url(nb_topic_url($slug))?>" style="--c:<?=esc_attr($tt[3])?>"><?=nbt_icon($tt[1],16)?><?=esc_html($tt[0])?></a><?php endforeach?></div>
</section>
<?php endif?>
<section class="sec wrap plus-strip" data-reveal>
    <div><h2 class="h-sub">Every course, one price</h2><p>Plus opens every paid course and office hours with instructors for $<?=NB_PLUS['year']?> a month billed yearly. Try it free for <?=NB_PLUS['trial']?> days.</p></div>
    <a class="btn bloom" href="<?=esc_url(nb_url('pricing'))?>">See Plus</a>
</section>
