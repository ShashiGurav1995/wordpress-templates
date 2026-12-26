<?php defined('ABSPATH')||exit;
if(is_singular('pk_course')):
    the_post();
    $c=pk_course(get_the_ID());
    $locked=$c['plus']&&!pk_plus();
    $practice=isset($_GET['practice'])&&!$locked;
    ?>
    <div class="reading">
    <a class="back" href="<?=esc_url($practice?$c['url']:pk_url('courses').'?exam='.rawurlencode($c['exam']))?>"><?=pk_icon('arrow-left',17)?> <?=$practice?'Back to lesson':'All '.esc_html($c['exam']).' courses'?></a>
    <?php if($practice): pk_quiz($c,sanitize_key($_GET['q']??''));
    else:?>
    <article class="panel lesson tone<?=pk_art($c['exam'])?>"><span class="tag"><?=esc_html($c['exam'].' · '.$c['subject'])?></span>
    <h1><?=esc_html($c['name'])?></h1><?php the_content();?>
    <div class="actions"><button class="btn white" id="complete" data-course="<?=$c['id']?>">Mark complete</button>
    <?php if($c['items']):?><a class="btn" href="<?=esc_url($locked?pk_url('pricing'):$c['url'].'?practice=1')?>"><?=$locked?'Unlock Plus practice':'Practice now'?> <?=pk_icon($locked?'lock':'arrow-right')?></a><?php endif;?></div>
    </article><?php endif;?></div>
<?php elseif(is_page('progress')): ?>
    <div class="heading row"><h1>My progress</h1><?php if($uid):?><span class="tag"><?=esc_html(wp_get_current_user()->display_name)?> · <?=pk_plus()?'Plus':'Free'?></span><?php endif;?></div>
    <?php if(!$uid):?><p>Guest progress stays in this browser. <a class="link" href="<?=pk_url('account')?>">Log in</a> to track future sessions across devices.</p><?php endif;?>
    <?php if(isset($_GET['welcome'])&&pk_plus()):?><div class="notice">Payment confirmed. You have access to all Plus sets.</div><?php endif;?>
    <div class="cards stats"><?php foreach(['Questions answered','Accuracy','Lessons completed'] as $i=>$label):?><div class="panel tone<?=$i?>"><strong id="metric<?=$i?>">0</strong><?=$label?></div><?php endforeach;?></div>
    <p class="fine">Accuracy uses your latest answer to each question.</p>
    <h2>Saved questions</h2><div class="saved-list">
    <?php foreach($all as $c): if($c['plus']&&!pk_plus())continue; foreach($c['items'] as $q):?>
    <a hidden class="saved" data-key="<?=$c['id'].'-'.$q['uid']?>" href="<?=esc_url($c['url'].'?practice=1&q='.$q['uid'])?>"><b><?=esc_html($c['exam'])?></b> <?=esc_html($q['q'])?> <?=pk_icon('arrow-right')?></a>
    <?php endforeach;endforeach; ?>
    <p id="empty">Use the bookmark on a question to save it here.</p></div>
    <div class="heading row"><h2>Course progress</h2><a href="<?=pk_url('question-bank')?>">Practice <?=pk_icon('arrow-right')?></a></div>
    <div class="cards"><?php foreach($all as $c)pk_card($c);?></div>
<?php else:
    $bank=is_page('question-bank');
    $filter=sanitize_text_field(wp_unslash($_GET['exam']??''));?>
    <h1><?=$bank?'Question bank':'Explore courses'?></h1>
    <p><?=$bank?'Choose a practice set. Check each answer and learn from the explanation.':'Find a short lesson by exam, then put it to work in a quiz.'?></p>
    <div class="filters"><label><?=pk_icon('search')?><input type="search" id="search" placeholder="Search by exam or topic" aria-label="Search by exam or topic"></label>
    <select id="exam" aria-label="Exam"><option value="">All exams</option><?php foreach($exams as $exam=>$n):?><option <?=selected($filter,$exam,false)?>><?=esc_html($exam)?></option><?php endforeach;?></select>
    <select id="access" aria-label="Access"><option value="">All plans</option><option>Free</option><option>Plus</option></select></div>
    <div class="cards"><?php foreach($all as $c)pk_card($c,$bank?'bank':'learn');?></div><p hidden id="nothing">No matching sets. Try another exam or clear your filters.</p>
<?php endif;?>
