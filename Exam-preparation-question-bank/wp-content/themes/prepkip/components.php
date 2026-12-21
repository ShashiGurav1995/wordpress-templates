<?php
defined('ABSPATH')||exit;
function pk_art($exam){
    $i=array_search($exam,['SAT','ACT','GRE','IELTS','GMAT','TOEFL'],true);
    return $i===false?6:$i;
}
function pk_picture($exam){
    $i=pk_art($exam);
    return '<svg class="art" aria-hidden="true" viewBox="0 0 80 80"><use href="'.esc_url(get_theme_file_uri('assets/exams.svg')).'#art'.$i.'"/></svg>';
}
function pk_quiz($c,$start=''){
    $items=$c['items'];
    if(!$items){echo '<p>Practice questions coming soon.</p>';return;}
    foreach($items as &$q)unset($q['correct'],$q['why']);
    unset($q);
    $pos=array_search($start,array_column($items,'uid'),true)?:0;
    ?>
    <section class="quiz panel" data-id="<?=$c['id']?>" data-start="<?=$pos?>" data-items="<?=esc_attr(wp_json_encode($items))?>" aria-label="Practice quiz">
    <div class="row qtop"><span class="tag"><?=esc_html($c['exam'].' '.$c['subject'])?></span><span class="count">Question <?=$pos+1?> of <?=count($items)?></span><button class="bare save" aria-label="Save question" aria-pressed="false" title="Save question"><?=pk_icon('bookmark',23)?></button></div>
    <div class="track"><i></i></div>
    <div class="question" aria-live="polite"><h2 tabindex="-1"><?=esc_html($items[$pos]['q'])?></h2><div class="choices"></div></div>
    <div class="feedback" role="status"></div>
    <div class="row qfoot"><button class="btn submit">Check answer</button><button class="bare skipq">Skip <?=pk_icon('arrow-right',17)?></button></div>
    </section><?php
}
function pk_card($c,$mode='learn'){
    $locked=$c['plus']&&!pk_plus();
    $practice=$mode==='bank';
    $link=$practice?($locked?pk_url('pricing'):$c['url'].'?practice=1'):$c['url'];
    $keys=array_map(fn($q)=>$c['id'].'-'.$q['uid'],$c['items']);
    ?><a class="course panel tone<?=pk_art($c['exam'])?>" href="<?=esc_url($link)?>" data-id="<?=$c['id']?>" data-exam="<?=esc_attr($c['exam'])?>" data-keys="<?=esc_attr(wp_json_encode($keys))?>">
    <div class="row"><span class="tag"><?=esc_html($c['exam'].' · '.$c['subject'])?></span><small><?=$locked?pk_icon('lock',14):''?> <?=$c['plus']?'Plus':'Free'?></small></div>
    <h3><?=esc_html($c['name'])?></h3>
    <p><?=pk_icon('list-checks',18)?> <?=count($keys)?> questions <?=pk_icon('book-open',17)?> 1 lesson</p>
    <div class="row cardfoot"><span><?=$practice?($locked?'Explore Plus':'Start practice'):'View lesson'?></span><?=pk_icon('arrow-right')?></div></a><?php
}
