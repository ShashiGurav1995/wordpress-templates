<?php
defined('ABSPATH') || exit;
/* Lesson bodies, shared by the preview dialog on the course page and the lesson viewer in the app.
 * Quizzes and assignments are rendered by the viewer, which owns their forms. */
function nbt_lesson_body($lesson){
    $type=nb_lesson_type($lesson);
    $body=(string)get_post_field('post_content',$lesson->ID,'raw');
    ob_start();
    if($type==='slides'){
        $slides=nb_slides($lesson);?>
        <div class="slides" data-slides>
            <div class="slide-track">
                <?php foreach($slides as $i=>$s):?><section class="slide<?=$i===0?' on':''?>" data-slide aria-label="Card <?=$i+1?> of <?=count($slides)?>"><div class="slide-in"><?=nb_format($s)?></div></section><?php endforeach?>
            </div>
            <div class="slide-nav">
                <button type="button" class="sbtn" data-prev disabled aria-label="Previous card"><?=nbt_icon('arrow-left',18)?></button>
                <span class="slide-dots" aria-hidden="true"><?php foreach($slides as $i=>$s):?><i class="<?=$i===0?'on':''?>"></i><?php endforeach?></span>
                <span class="slide-count" aria-live="polite"><b data-slide-n>1</b> of <?=count($slides)?></span>
                <button type="button" class="sbtn" data-next aria-label="Next card"><?=nbt_icon('arrow-right',18)?></button>
            </div>
        </div>
    <?php }elseif($type==='video'){
        $embed=nb_video_embed((string)nb_meta($lesson,'video'));?>
        <div class="video" data-video="<?=esc_attr($embed)?>">
            <button type="button" class="video-play" data-video-play><?=nbt_icon('play',30)?><span>Play video</span><small>Loads from <?=esc_html(str_contains($embed,'vimeo')?'Vimeo':'YouTube')?> when you press play</small></button>
            <noscript><a href="<?=esc_url((string)nb_meta($lesson,'video'))?>">Watch the video</a></noscript>
        </div>
        <?php if($body):?><div class="prose lesson-text"><?=nb_format($body)?></div><?php endif?>
    <?php }else{?>
        <div class="prose lesson-text"><?=nb_format($body)?></div>
    <?php }
    return ob_get_clean();
}
function nbt_type_chip($lesson){
    $t=nb_lesson_type($lesson);
    return '<span class="type t-'.esc_attr($t).'">'.nbt_icon(NB_TYPES[$t][1],14).esc_html(NB_TYPES[$t][0]).'</span>';
}
