<?php defined('ABSPATH') || exit;
$uid=get_current_user_id();$me=wp_get_current_user();
$prog=cm_progress();
$ids=array_merge(cm_owned(),cm_enrolled(),array_map('wp_get_post_parent_id',array_keys($prog)));
$ids=array_values(array_unique(array_filter(array_map('intval',$ids),'cm_live_unit')));
$units=$ids?get_posts(['post_type'=>'cm_unit','post__in'=>$ids,'orderby'=>'post__in','numberposts'=>-1]):[];
usort($units,function($a,$b)use($prog){
    $last=fn($u)=>max(array_merge([0],array_map(fn($s)=>(int)($prog[$s->ID]['at']??0),cm_sheets($u->ID))));
    return $last($b)<=>$last($a);
});
$subs=get_posts(['post_type'=>'cm_submission','author'=>$uid,'post_status'=>'publish','numberposts'=>8,'orderby'=>'modified']);
$bookings=cm_bookings(['author'=>$uid]);
$upcoming=array_filter($bookings,fn($b)=>(int)cm_meta($b->ID,'start')>time()-HOUR_IN_SECONDS&&in_array(cm_meta($b->ID,'state'),['confirmed','held','conflict'],true));
$done_total=count(array_filter($prog,fn($p)=>!empty($p['passed'])));
?>
<section class="wrap desk-head">
    <div>
        <h1>Hi <?=esc_html($me->first_name?:$me->display_name)?></h1>
        <p class="lead"><?=$done_total?'You have completed '.$done_total.' '.($done_total===1?'worksheet':'worksheets').'.':'Pick a unit and hand in your first worksheet.'?></p>
    </div>
    <div class="desk-actions">
        <?php if(cm_has_pass()):?><span class="tag tag-pass"><?=cmt_icon('badge-check',16)?>Classroom Pass until <?=esc_html(wp_date('j M Y',cm_pass_until()))?></span><?php endif;?>
        <?php if(cm_is_teacher()):?><a class="btn btn-ink" href="<?=esc_url(cm_url('studio'))?>"><?=cmt_icon('square-pen',18)?>Teacher studio</a><?php endif;?>
        <a class="btn btn-ghost" href="<?=esc_url(wp_logout_url(home_url('/')))?>"><?=cmt_icon('log-out',18)?>Log out</a>
    </div>
</section>
<div class="wrap desk-grid">
    <section aria-labelledby="desk-units-h">
        <h2 id="desk-units-h">Your units</h2>
        <?php if(!$units):?>
            <div class="empty"><?=cmt_motif('math')?><p>Your desk is empty. Free units and units you buy appear here with your progress.</p><a class="btn btn-pencil" href="<?=esc_url(cm_url('worksheets'))?>">Find a unit</a></div>
        <?php endif;?>
        <div class="desk-units">
        <?php foreach($units as $u):[$count,$done,$min,$next]=cm_unit_stats($u->ID);$complete=$count&&$done===$count;?>
            <article class="desk-unit <?=$complete?'is-complete':''?>">
                <?=cmt_paper($u->ID,'small')?>
                <div>
                    <h3><a href="<?=esc_url(get_permalink($u))?>"><?=esc_html($u->post_title)?></a></h3>
                    <p class="muted small">by <?=esc_html(cm_name($u->post_author))?></p>
                    <?php cmt_bar($done,$count);?>
                    <p class="small"><?=$done?> of <?=$count?> worksheets<?=$complete?', unit complete':''?></p>
                </div>
                <?php if($complete):?><span class="hand stamp">Done!</span><?php elseif($next&&cm_sheet_open($next->ID)):?><a class="btn btn-small btn-pencil" href="<?=esc_url(get_permalink($next))?>"><?=$done?'Continue':'Start'?></a><?php else:?><a class="btn btn-small btn-ghost" href="<?=esc_url(get_permalink($u))?>">Unlock</a><?php endif;?>
            </article>
        <?php endforeach;?>
        </div>
    </section>
    <div class="desk-side">
        <section aria-labelledby="desk-sess-h" class="panel">
            <h2 id="desk-sess-h">Sessions</h2>
            <?php if(!$upcoming):?><p class="muted">No sessions booked. <a href="<?=esc_url(cm_url('teachers'))?>">Find a teacher</a>.</p><?php endif;?>
            <ul class="sess-list">
            <?php foreach($upcoming as $b):$state=cm_meta($b->ID,'state');$t=(int)cm_meta($b->ID,'teacher');$start=(int)cm_meta($b->ID,'start');?>
                <li>
                    <span class="sess-date"><strong><?=esc_html(wp_date('j',$start))?></strong><?=esc_html(wp_date('M',$start))?></span>
                    <span><strong><?=esc_html(wp_date('D g:i a',$start))?></strong> with <a href="<?=esc_url(cm_teacher_url($t))?>"><?=esc_html(cm_name($t))?></a>
                    <span class="muted small"><?=$state==='held'?(cm_booking_live($b->ID)?'Waiting for payment':'Hold expired'):($state==='conflict'?'Time was taken while you paid. We will refund you.':'Confirmed'.(cm_meta($b->ID,'paid')&&cm_meta($b->ID,'paid')!=='live'?' ('.esc_html(cm_meta($b->ID,'paid')).' payment)':''))?></span></span>
                    <?php if($state==='held'&&cm_booking_live($b->ID)):?><a class="btn btn-small btn-pencil" href="<?=esc_url(add_query_arg('item','session-'.$b->ID,cm_url('checkout')))?>">Pay</a><?php endif;?>
                    <?php if(in_array($state,['held','confirmed'],true)&&($state==='held'||$start>time()+DAY_IN_SECONDS)):?>
                    <form method="post"><?php cm_form('cancel','<input type="hidden" name="cm_booking" value="'.$b->ID.'">');?><button class="link-btn danger">Cancel</button></form><?php endif;?>
                </li>
            <?php endforeach;?>
            </ul>
        </section>
        <section aria-labelledby="desk-marks-h" class="panel">
            <h2 id="desk-marks-h">Teacher marking</h2>
            <?php if(!$subs):?><p class="muted">Written answers you hand in show here with the teacher's note.</p><?php endif;?>
            <ul class="mark-list">
            <?php foreach($subs as $s):$state=cm_meta($s->ID,'state');?>
                <li class="<?=esc_attr($state)?>"><a href="<?=esc_url(get_permalink($s->post_parent))?>"><?=esc_html(get_the_title($s->post_parent))?></a>
                <?php if($state==='waiting'):?><span class="muted small">Waiting for <?=esc_html(cm_name(cm_meta($s->ID,'teacher')))?></span>
                <?php else:?><span class="hand note-line"><?=esc_html(cm_meta($s->ID,'feedback'))?></span><span class="muted small"><?=$state==='redo'?'Try the written answer again':'Marked'?></span><?php endif;?></li>
            <?php endforeach;?>
            </ul>
        </section>
        <?php if(!cm_is_teacher()):?><section class="panel panel-quiet"><h2>Teach on Chalkmoth</h2><p class="muted">Sell your own worksheets and keep 80%.</p><a class="text-link" href="<?=esc_url(cm_url('teach'))?>">How it works</a></section><?php endif;?>
    </div>
</div>
