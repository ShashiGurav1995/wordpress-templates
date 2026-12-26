<?php
defined('ABSPATH') || exit;
if(is_singular('rl_course')){
    $cid=get_queried_object_id();
    $course=rl_course($cid);
}
?>
<div class="wrap section inner">
<?php if(is_page('reviews')):?>
    <h1>Student reviews</h1>
    <p>Explore sample feedback from our demo music lessons.</p>
    <div class="three"><?php foreach($courses as $c) rf_review($c);?></div>
<?php elseif(is_page('pricing')):?>
    <h1>Live music lesson pricing</h1>
    <p>Compare 45-minute private online lessons. All prices are in USD, with no subscription. <?=rl_stripe()?'Pay by card at checkout.':'Pay your instructor at the lesson.'?></p>
    <div class="panel prices">
        <?php foreach($courses as $c): $d=rl_data($c->ID);?>
        <a class="price" href="<?=rf_link('book',['course'=>$c->ID])?>">
            <?=rf_photo($c->ID)?>
            <div><h3><?=esc_html($d['teacher'])?></h3><p><?=esc_html($d['instrument'].' · '.$d['level'])?></p></div>
            <span><?=esc_html($c->post_title)?></span>
            <strong>$<?=(int)$d['rate']?></strong>
            <b>Book <?=rf_icon('arrow-right')?></b>
        </a>
        <?php endforeach;?>
    </div>
<?php elseif($course && (is_page('book') || is_singular('rl_course'))):
    $d=rl_data($cid);
    $booking=is_page('book');
?>
    <a class="back" href="<?=$booking?esc_url(get_permalink($cid)):rf_link('teachers')?>"><?=rf_icon('chevron-left',16)?> <?=$booking?'Course details':'All teachers'?></a>
    <div class="columns">
        <aside class="panel profile">
            <div class="cover"><?=rf_photo($cid)?></div>
            <h2><?=esc_html($d['teacher'])?></h2>
            <p><?=esc_html($d['style'])?></p>
            <div class="row"><?=rf_icon('video')?> Live, one-on-one</div>
            <div class="row"><?=rf_icon('clock')?> 45 minutes · $<?=(int)$d['rate']?> USD</div>
            <?php if(!$booking) rf_button('Book a lesson',rl_url('book',['course'=>$cid]));?>
        </aside>
        <div class="content">
            <b class="kicker"><?=esc_html($d['instrument'].' · '.$d['level'])?></b>
            <h1><?=$booking?'Book your lesson':esc_html($course->post_title)?></h1>
            <?php if(!$booking):?>
                <?=wp_kses_post(wpautop($course->post_content))?>
                <h3>Practice between lessons</h3>
                <p>Try three guided exercises and a short quiz at your own pace. Log in to save your progress.</p>
                <?php rf_button('Open lesson viewer',rl_url('practice',['course'=>$cid]),'outline'); ?>
                <div class="space"><?php rf_review($course);?></div>
            <?php else:
                $days=[];
                foreach(rl_slots($cid) as $ts) $days[wp_date('D, M j',$ts)][]=$ts;
                $selected=absint(rl_request('slot'));
                $current=wp_date('D, M j',$selected);
                $current=isset($days[$current])?$current:array_key_first($days);
            ?>
                <p><?=esc_html($course->post_title)?> · Times in <?=esc_html(wp_timezone_string())?>.</p>
                <?php if(!$days):?>
                    <p>No openings in the next two weeks.</p>
                    <?php rf_button('Find another teacher',rl_url('teachers'));?>
                <?php else:?>
                <form method="post" class="schedule">
                    <?php rf_form('book',['course'=>$cid,'rate'=>$d['rate']]);?>
                    <h3>Choose a day</h3>
                    <div class="choices">
                    <?php foreach($days as $date=>$slots):?>
                        <button type="button" data-day="<?=esc_attr($date)?>" aria-pressed="<?=$current===$date?'true':'false'?>"><?=esc_html($date)?></button>
                    <?php endforeach;?>
                    </div>
                    <h3>Choose a time</h3>
                    <?php foreach($days as $date=>$slots):?>
                        <div class="choices" data-slots="<?=esc_attr($date)?>" <?=$current!==$date?'hidden':''?>>
                        <?php foreach($slots as $ts):?>
                            <label>
                                <input type="radio" name="slot" value="<?=$ts?>" required <?=checked($selected,$ts,false)?> <?=disabled($current!==$date,true,false)?>>
                                <span><?=esc_html(wp_date('g:i a',$ts))?></span>
                            </label>
                        <?php endforeach;?>
                        </div>
                    <?php endforeach;?>
                    <p><strong>Total $<?=(int)$d['rate']?> USD</strong> · <?=rl_stripe()?'Pay securely with Stripe.':'Pay at your lesson. No payment today.'?></p>
                    <button class="btn"><?=$logged?(rl_stripe()?'Continue to checkout':'Confirm booking'):'Log in to book'?> <?=rf_icon('arrow-right')?></button>
                    <?php if(!$logged):?><p>New here? You can create an account on the next screen. Slots are held only after confirmation.</p><?php endif;?>
                </form>
                <?php endif;?>
            <?php endif;?>
        </div>
    </div>
<?php else:
    $catalog=is_page('courses');
    $find=rl_request('find');
    $instrument=rl_request('instrument');
    $level=rl_request('level');
    $sort=rl_request('sort');
    $results=array_filter($courses,function($c)use($find,$instrument,$level){
        $d=rl_data($c->ID);
        $match=stripos(implode(' ',[$c->post_title,$d['teacher'],$d['style'],$d['instrument'],$d['level'],$d['instrument']==='Singing'?'vocals voice':'']),$find)!==false;
        return $match && (!$instrument || $instrument===$d['instrument']) && (!$level || $level===$d['level']);
    });
    if($sort==='price') usort($results,fn($a,$b)=>rl_data($a->ID)['rate']<=>rl_data($b->ID)['rate']);
?>
    <h1><?=$catalog?'Music courses':(is_page('book')?'Book a live music lesson':'Find a teacher')?></h1>
    <p><?=$catalog?'Browse guided practice, quizzes and live instruction.':'Choose a teacher to explore their lessons and see available times.'?></p>
    <form class="filters" method="get">
        <input type="search" aria-label="Search" name="find" placeholder="Teacher, style or course" value="<?=esc_attr($find)?>">
        <?php foreach(['instrument'=>['All instruments',rl_instruments()],'level'=>['All levels',['Beginner','Intermediate','Advanced']]] as $key=>[$label,$values]):?>
            <select name="<?=$key?>" aria-label="<?=$label?>"><option value=""><?=$label?></option>
                <?php foreach($values as $v):?><option <?=selected($$key,$v,false)?>><?=$v?></option><?php endforeach;?>
            </select>
        <?php endforeach;?>
        <select name="sort" aria-label="Sort by"><option value="">Recommended</option><option value="price" <?=selected($sort,'price',false)?>>Lowest price</option></select>
        <button class="btn">Search <?=rf_icon('search',18)?></button>
        <a class="under" href="<?=esc_url(get_permalink())?>">Reset</a>
    </form>
    <div class="grid"><?php foreach($results as $c) rf_card($c,$catalog);?></div>
    <?php if(!$results):?><div class="panel"><h3>No matches</h3><p>Try another instrument, teacher or level.</p><a class="under" href="<?=esc_url(get_permalink())?>">Clear filters</a></div><?php endif;?>
<?php endif;?>
</div>
