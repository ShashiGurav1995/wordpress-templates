<?php defined('ABSPATH') || exit;
/* The worksheet viewer: instructions, questions, marks from the last hand-in, the teacher's note, and the unit's other sheets. */
global $cm_attempt;
$x=get_queried_object();$id=$x->ID;$unit=(int)$x->post_parent;$uid=get_current_user_id();
$open=cm_sheet_open($id);
$all=cm_sheets($unit);
$pos=array_search($id,wp_list_pluck($all,'ID'),true);
$prev=$pos!==false&&$pos>0?$all[$pos-1]:null;$next=$pos!==false?($all[$pos+1]??null):null;
$qs=cm_questions($id);
$attempt=$cm_attempt??(cm_progress()[$id]??null);
$sub=$uid?get_posts(['post_type'=>'cm_submission','post_parent'=>$id,'author'=>$uid,'post_status'=>'publish','numberposts'=>1]):[];
$sub=$sub[0]??null;
[$count,$done]=cm_unit_stats($unit);
$teacher=(int)get_post_field('post_author',$unit);
$letters='ABCDEFG';
?>
<div class="wrap sheet-page">
    <aside class="sheet-side" aria-label="Worksheets in this unit">
        <a class="side-unit" href="<?=esc_url(get_permalink($unit))?>"><?=cmt_icon('chevron-left',18)?><?=esc_html(get_the_title($unit))?></a>
        <?php if($uid):cmt_bar($done,$count);?><p class="muted small"><?=$done?> of <?=$count?> complete</p><?php endif;?>
        <ol class="side-list">
            <?php foreach($all as $i=>$s):$sd=cm_sheet_done($s->ID);?>
            <li><a href="<?=esc_url(cm_sheet_open($s->ID)?get_permalink($s):get_permalink($unit))?>" class="<?=$s->ID===$id?'is-here':''?> <?=$sd?'is-done':''?>" <?=$s->ID===$id?'aria-current="page"':''?>>
                <span class="sheet-n"><?=$sd?cmt_icon('check',14):$i+1?></span><?=esc_html($s->post_title)?><?php if(!cm_sheet_open($s->ID)):?><?=cmt_icon('lock',14,'icon lock')?><?php endif;?></a></li>
            <?php endforeach;?>
        </ol>
    </aside>

    <article class="worksheet <?=$attempt?'is-marked':''?>">
        <span class="holes"><i></i><i></i><i></i></span>
        <header class="ws-head">
            <div class="sheet-name print-only"><span>Name</span><b></b><span>Date</span><b></b></div>
            <p class="ws-kicker">Worksheet <?=$pos!==false?$pos+1:1?> of <?=count($all)?>, by <a href="<?=esc_url(cm_teacher_url($teacher))?>"><?=esc_html(cm_name($teacher))?></a></p>
            <h1><?=esc_html($x->post_title)?></h1>
            <p class="ws-tools"><span><?=cmt_icon('clock',16)?><?=(int)cm_meta($id,'minutes')?> minutes</span><span><?=cmt_icon('list-checks',16)?><?=count($qs)?> questions</span><button type="button" class="link-btn" data-print><?=cmt_icon('printer',16)?>Print</button></p>
        </header>
        <?php if(!$open):?>
            <div class="locked">
                <?=cmt_icon('lock',28)?>
                <h2>This worksheet is part of a paid unit</h2>
                <p>Buy “<?=esc_html(get_the_title($unit))?>” for <?=esc_html(cm_money(cm_price($unit)))?>, or open every unit with the Classroom Pass.</p>
                <p class="row"><a class="btn btn-pencil" href="<?=esc_url(add_query_arg('item','unit-'.$unit,cm_url('checkout')))?>">Buy this unit</a><a class="btn btn-ghost" href="<?=esc_url(cm_url('pricing'))?>">See the Classroom Pass</a></p>
            </div>
        <?php else:?>
            <div class="ws-body prose"><?=wp_kses_post(wpautop($x->post_content))?></div>
            <?php if($attempt):$auto=(int)$attempt['auto'];$right=(int)$attempt['right'];?>
            <div id="result" class="result <?=$attempt['passed']?'pass':'retry'?>" tabindex="-1">
                <span class="hand score"><?=$auto?$right.'/'.$auto:cmt_icon('check',30)?></span>
                <div>
                    <h2><?=$attempt['passed']?($auto&&$right===$auto?'All correct.':'Worksheet complete.'):'Not quite yet.'?></h2>
                    <p><?php if($auto):?>You got <?=$right?> of <?=$auto?> checked answers right<?=!$attempt['passed']?'. Get '.ceil(CM_PASS_MARK*$auto).' right to complete the sheet':''?>.<?php endif;?>
                    <?php if(in_array('p',$attempt['marks'],true)):?> Your written answer went to <?=esc_html(cm_name($teacher))?> for marking.<?php endif;?>
                    <?php if(!$uid):?> <a href="<?=esc_url(add_query_arg('redirect_to',rawurlencode(get_permalink($id)),cm_url('signup')))?>">Create a free account</a> to keep your marks.<?php endif;?></p>
                </div>
            </div>
            <?php endif;?>
            <?php if($sub&&cm_meta($sub->ID,'feedback')):$v=cm_meta($sub->ID,'state');?>
            <div class="teacher-note <?=$v==='redo'?'redo':''?>"><p class="hand"><?=esc_html(cm_meta($sub->ID,'feedback'))?></p><p class="muted small"><?=esc_html(cm_name($teacher))?>, <?=$v==='redo'?'asked you to try the written answer again':'marked your written answer'?></p></div>
            <?php elseif($sub):?><p class="muted small waiting-note"><?=cmt_icon('inbox',16)?> Your written answer is waiting for <?=esc_html(cm_name($teacher))?> to mark it.</p><?php endif;?>
            <form method="post" class="questions" action="<?=esc_url(get_permalink($id))?>#result">
                <?php cm_form('sheet','<input type="hidden" name="cm_sheet_id" value="'.$id.'">');cmt_error();?>
                <?php foreach($qs as $i=>$q):$mark=$attempt['marks'][$i]??null;$given=(string)($attempt['given'][$i]??'');?>
                <fieldset class="q q-<?=esc_attr($q['t'])?> <?=$mark===1?'is-right':($mark===0?'is-wrong':'')?>">
                    <legend><span class="qnum"><?=$i+1?>.</span> <?=esc_html($q['q'])?></legend>
                    <?php if($mark===1):?><svg class="pen-mark tick" viewBox="0 0 80 60" aria-hidden="true"><path d="M8 32 L28 52 L72 6"/></svg><span class="sr">Correct.</span>
                    <?php elseif($mark===0):?><svg class="pen-mark cross" viewBox="0 0 60 60" aria-hidden="true"><path d="M10 10 L50 50 M50 10 L10 50"/></svg><span class="sr">Not right yet.</span><?php endif;?>
                    <?php if($q['t']==='choice'):?>
                        <div class="choices"><?php foreach($q['o'] as $k=>$o):?>
                        <label class="choice"><input type="radio" name="cm_answer[<?=$i?>]" value="<?=$k?>" <?php checked($given,(string)$k)?> required><span class="bubble"><?=$letters[$k]??''?></span><span><?=esc_html($o)?></span></label>
                        <?php endforeach;?></div>
                    <?php elseif($q['t']==='blank'):?>
                        <label class="blank"><span class="sr">Your answer</span><input name="cm_answer[<?=$i?>]" value="<?=esc_attr($given)?>" autocomplete="off" required maxlength="200"></label>
                    <?php else:?>
                        <label class="written"><span class="sr">Your written answer</span><textarea name="cm_answer[<?=$i?>]" rows="4" maxlength="4000" required><?=esc_textarea($given)?></textarea></label>
                        <span class="print-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                    <?php endif;?>
                    <?php if($mark===0&&!$attempt['passed']):?><p class="hint">Look back at the example at the top of the sheet, then try again.</p><?php endif;?>
                </fieldset>
                <?php endforeach;?>
                <div class="hand-in">
                    <button class="btn btn-pencil"><?=$attempt?'Hand in again':'Hand in'?></button>
                    <?php if(!$uid):?><span class="muted small">You can try it now. Log in to save your marks.</span><?php endif;?>
                </div>
            </form>
        <?php endif;?>
        <nav class="ws-nav" aria-label="Worksheet navigation">
            <?php if($prev):?><a href="<?=esc_url(get_permalink($prev))?>"><?=cmt_icon('chevron-left',18)?><?=esc_html($prev->post_title)?></a><?php else:?><span></span><?php endif;?>
            <?php if($next):?><a class="next" href="<?=esc_url(get_permalink($next))?>"><?=esc_html($next->post_title)?><?=cmt_icon('chevron-right',18)?></a><?php endif;?>
        </nav>
    </article>
</div>
