<?php defined('ABSPATH') || exit;
$id=(int)get_query_var('ds_id');
$types=ds_types($org);
if($id):
    $l=ds_get('leave',$id);
    $author=$l?(int)$l->post_author:0;
    // Anyone in the workspace sees that a person is off; details and actions are for them and their approvers.
    if(!$l || ($author!==$uid && !ds_can_approve_for($author) && !ds_can('leave.approve_any'))){ echo '<p class="empty-state">That request isn\'t available. <a href="'.esc_url(ds_app_url('leave')).'">Back to leave</a></p>'; return; }
    $u=get_userdata($author);
    $t=ds_type($org,ds_meta($l,'type'));
    $state=ds_meta($l,'state');
    $b=ds_balance($org,$author,ds_meta($l,'type'),(int)ds_meta($l,'year'));
    $cov=ds_coverage($org,$l);
    $clash=ds_coverage_clash($org,$l);
    $can_decide=$state==='pending' && ds_can_approve_for($author);
    $events=get_post_meta($l->ID,'_ds_event');
    $by=get_userdata((int)ds_meta($l,'decided_by'));
?>
<a class="back-link" href="<?=esc_url(ds_app_url('leave',0,['tab'=>$author===$uid?'':'approvals']))?>"><?=dst_icon('chevron-left',16)?>Leave</a>
<div class="detail-grid">
    <section class="card req-detail" data-reveal style="--c:<?=esc_attr(ds_color($t['color']??'slate'))?>">
        <div class="rd-head">
            <?=dst_avatar($u->display_name,$u->ID,48)?>
            <div><h2><?=esc_html($u->display_name)?></h2><p class="muted"><?=esc_html(DS_ROLES[ds_role($author)][0].' · '.ds_team_of($author))?> · asked <?=esc_html(ds_ago($l->post_date))?></p></div>
            <?=dst_state($state)?>
        </div>
        <div class="rd-what">
            <span class="rd-ico"><?=dst_icon($t['icon']??'sun',26)?></span>
            <div>
                <p class="rd-type"><?=esc_html($t['label']??ds_meta($l,'type'))?><?=!empty($t) && !$t['paid']?' <span class="tag">Unpaid</span>':''?></p>
                <p class="rd-dates"><?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?></p>
                <p class="muted"><?=esc_html(ds_days_label(ds_meta($l,'days')))?> of working time<?=ds_meta($l,'start')!==ds_meta($l,'end')?', '.esc_html(ds_date_label(ds_meta($l,'start'),'D M j').' to '.ds_date_label(ds_meta($l,'end'),'D M j, Y')):''?></p>
            </div>
        </div>
        <?php if(ds_meta($l,'note')):?><blockquote class="rd-note">"<?=esc_html(ds_meta($l,'note'))?>"</blockquote><?php endif?>
        <?php if(ds_meta($l,'reason')):?><p class="rd-reason <?=$state==='declined'?'bad':''?>"><?=dst_icon('message-square',16)?><span><b><?=esc_html($by?$by->display_name:'Approver')?>:</b> <?=esc_html(ds_meta($l,'reason'))?></span></p><?php endif?>

        <?php if($can_decide):?>
        <form method="post" class="decide" data-decide>
            <?php dst_nonce('leave_decide'); dst_error('leave_decide')?>
            <input type="hidden" name="leave_id" value="<?=(int)$l->ID?>">
            <?php if($clash):?><p class="warn-box"><?=dst_icon('triangle-alert',18)?><span>Your coverage rule allows <?=(int)ds_oset($org,'max_off')?> people off at once. That's already reached on <?=esc_html(implode(', ',array_map(fn($d)=>ds_date_label($d,'D M j'),array_keys($clash))))?>.</span></p>
                <label class="check"><input type="checkbox" name="override" value="1"> Approve anyway</label><?php endif?>
            <label>Note to <?=esc_html(strtok($u->display_name,' '))?> <span class="opt">Needed if you decline</span><textarea name="decision_note" rows="2" placeholder="e.g. Could you take the week after instead?"><?=esc_textarea(ds_old('decision_note'))?></textarea></label>
            <div class="decide-btns">
                <button class="btn ghost danger" name="decision" value="decline" type="submit"><?=dst_icon('x',17)?>Decline</button>
                <button class="btn primary" name="decision" value="approve" type="submit"><?=dst_icon('check',17)?>Approve</button>
            </div>
        </form>
        <?php endif?>

        <div class="rd-actions">
            <?php if($state==='pending' && $author===$uid):?><a class="btn ghost" href="<?=esc_url(ds_app_url('request',$l->ID))?>"><?=dst_icon('pencil',16)?>Change</a><?php endif?>
            <?php if(in_array($state,['pending','approved'],true) && ($author===$uid || ds_can_approve_for($author))):?>
                <form method="post" data-confirm="Cancel this leave?"><?php dst_nonce('leave_cancel')?><input type="hidden" name="leave_id" value="<?=(int)$l->ID?>"><button class="btn ghost" type="submit"><?=dst_icon('calendar-x',16)?>Cancel leave</button></form>
            <?php endif?>
            <?php if(ds_can('leave.approve_any') || ($author===$uid && in_array($state,['pending','cancelled','declined'],true))):?>
                <form method="post" data-confirm="Delete this request for good?"><?php dst_nonce('leave_delete')?><input type="hidden" name="leave_id" value="<?=(int)$l->ID?>"><button class="btn ghost danger" type="submit"><?=dst_icon('trash-2',16)?>Delete</button></form>
            <?php endif?>
        </div>
        <?php dst_error('leave_cancel'); dst_error('leave_delete')?>
    </section>

    <aside class="detail-side">
        <section class="card" data-reveal style="--d:.06s">
            <h2 class="card-h"><?=esc_html($t['label']??'Leave')?> balance, <?=(int)ds_meta($l,'year')?></h2>
            <?php if($b['limited']):?>
            <div class="bal-math">
                <p><span>Allowance<?=$b['carry']?' (incl. '.esc_html(ds_days_label($b['carry'])).' carried)':''?></span><b><?=esc_html(ds_days_label($b['allowance']))?></b></p>
                <p><span>Approved</span><b>−<?=esc_html(ds_days_label($b['taken']))?></b></p>
                <p><span>Pending</span><b><?=esc_html(ds_days_label($b['pending']))?></b></p>
                <p class="tot"><span><?=$state==='pending'?'Left if approved':'Left'?></span><b><?=esc_html(ds_days_label($state==='pending'?$b['left']-(float)ds_meta($l,'days'):$b['left']))?></b></p>
            </div>
            <?php else:?><p class="muted">No yearly limit. <?=esc_html(ds_days_label($b['taken']))?> taken this year.</p><?php endif?>
        </section>
        <section class="card" data-reveal style="--d:.12s">
            <h2 class="card-h">Also off those days</h2>
            <?php if($cov):?>
            <ul class="cov-list">
                <?php foreach($cov as $d=>$people):?><li class="<?=isset($clash[$d])?'full':''?>"><span><?=esc_html(ds_date_label($d,'D M j'))?></span><span class="cov-av"><?php foreach($people as $p){ $pu=get_userdata($p); if($pu)echo dst_avatar($pu->display_name,$pu->ID,24); }?></span><b><?=count($people)?><?=(int)ds_oset($org,'max_off')?' / '.(int)ds_oset($org,'max_off'):''?></b></li><?php endforeach?>
            </ul>
            <?php else:?><p class="muted"><?=dst_icon('circle-check',16)?> Nobody else is off.</p><?php endif?>
        </section>
        <section class="card" data-reveal style="--d:.18s">
            <h2 class="card-h">History</h2>
            <ol class="timeline">
                <?php foreach(array_reverse($events) as $e):?><li><time><?=esc_html(ds_ago($e['t']))?></time><?=esc_html($e['text'])?></li><?php endforeach?>
            </ol>
        </section>
    </aside>
</div>
<?php return; endif;

// List view
$tab=ds_query('tab');
$approver=ds_is_approver();
if(!in_array($tab,['','approvals','everyone'],true) || ($tab!=='' && !$approver))$tab='';
$yr=(int)ds_query('yr',ds_now()->format('Y'));
if($tab==='approvals'){
    $rows=array_filter(ds_posts('leave',$org,['order'=>'ASC','meta_query'=>[['key'=>'_ds_state','value'=>'pending']]]),fn($l)=>ds_can_approve_for((int)$l->post_author));
}elseif($tab==='everyone'){
    $rows=array_filter(ds_posts('leave',$org,['numberposts'=>200,'orderby'=>'meta_value','meta_key'=>'_ds_start','order'=>'DESC','meta_query'=>[['key'=>'_ds_year','value'=>$yr]]]),fn($l)=>ds_can_approve_for((int)$l->post_author) || ds_can('leave.approve_any'));
}else{
    $rows=ds_posts('leave',$org,['author'=>$uid,'orderby'=>'meta_value','meta_key'=>'_ds_start','order'=>'DESC','meta_query'=>[['key'=>'_ds_year','value'=>$yr]]]);
}
$pending_n=$approver?count(array_filter(ds_posts('leave',$org,['meta_query'=>[['key'=>'_ds_state','value'=>'pending']]]),fn($l)=>ds_can_approve_for((int)$l->post_author))):0;
?>
<div class="tabbar" data-reveal>
    <nav class="tabs-nav" aria-label="Leave lists">
        <a href="<?=esc_url(ds_app_url('leave'))?>" <?=$tab===''?'aria-current="page"':''?>>Your leave</a>
        <?php if($approver):?>
            <a href="<?=esc_url(ds_app_url('leave',0,['tab'=>'approvals']))?>" <?=$tab==='approvals'?'aria-current="page"':''?>>To approve<?=$pending_n?' <em>'.(int)$pending_n.'</em>':''?></a>
            <a href="<?=esc_url(ds_app_url('leave',0,['tab'=>'everyone']))?>" <?=$tab==='everyone'?'aria-current="page"':''?>><?=ds_can('leave.approve_any')?'Everyone':'Your team'?></a>
        <?php endif?>
    </nav>
    <?php if($tab!=='approvals'):?>
    <form class="yr-pick" data-autosubmit><input type="hidden" name="tab" value="<?=esc_attr($tab)?>"><label><span class="sr">Year</span><select name="yr"><?php for($y2=(int)ds_now()->format('Y')+1;$y2>=(int)ds_now()->format('Y')-2;$y2--):?><option <?=selected($yr,$y2,false)?>><?=$y2?></option><?php endfor?></select></label><noscript><button class="btn sm ghost">Show</button></noscript></form>
    <?php endif?>
</div>

<?php if($tab===''):?>
<div class="bal-strip" data-reveal>
    <?php foreach($types as $k=>$t): $b=ds_balance($org,$uid,$k,$yr);?>
    <div class="bs" style="--c:<?=esc_attr(ds_color($t['color']))?>"><span class="bs-ico"><?=dst_icon($t['icon']??'sun',18)?></span><span><b><?=$b['limited']?esc_html(rtrim(rtrim(number_format($b['left'],1),'0'),'.')):esc_html(rtrim(rtrim(number_format($b['taken'],1),'0'),'.'))?></b><small><?=esc_html($t['label'])?> · <?=$b['limited']?'left of '.esc_html(rtrim(rtrim(number_format($b['allowance'],1),'0'),'.')):'taken'?></small></span></div>
    <?php endforeach?>
</div>
<?php endif?>

<section class="card list-card" data-reveal style="--d:.06s">
<?php if($rows):?>
    <table class="list">
        <thead><tr><?php if($tab):?><th>Person</th><?php endif?><th>Type</th><th>Dates</th><th class="num">Days</th><th>Status</th><th><span class="sr">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach($rows as $l): $u=get_userdata($l->post_author); $clash=$tab==='approvals'?ds_coverage_clash($org,$l):[];?>
            <tr>
                <?php if($tab):?><td><span class="who-cell"><?=dst_avatar($u?$u->display_name:'?',$l->post_author,28)?><span><b><?=esc_html($u?$u->display_name:'Former member')?></b><small><?=esc_html(ds_team_of($l->post_author))?></small></span></span></td><?php endif?>
                <td><?=dst_type_chip($org,ds_meta($l,'type'))?></td>
                <td><a href="<?=esc_url(ds_app_url('leave',$l->ID))?>"><?=esc_html(ds_range_label(ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'half')))?></a><?php if($clash):?><small class="warn"><?=dst_icon('triangle-alert',13)?>Coverage limit</small><?php endif?><?php if(ds_meta($l,'note')):?><small class="muted ellip"><?=esc_html(ds_meta($l,'note'))?></small><?php endif?></td>
                <td class="num"><?=esc_html(rtrim(rtrim(number_format((float)ds_meta($l,'days'),1),'0'),'.'))?></td>
                <td><?=dst_state(ds_meta($l,'state'))?></td>
                <td class="row-act">
                    <?php if($tab==='approvals' && !$clash):?>
                        <form method="post"><?php dst_nonce('leave_decide')?><input type="hidden" name="leave_id" value="<?=(int)$l->ID?>"><button class="btn sm primary" name="decision" value="approve"><?=dst_icon('check',15)?>Approve</button></form>
                    <?php endif?>
                    <a class="btn sm ghost" href="<?=esc_url(ds_app_url('leave',$l->ID))?>"><?=$tab==='approvals'?'Review':'Open'?></a>
                </td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
<?php else:?>
    <div class="empty-state big">
        <span class="es-ico"><?=dst_icon($tab==='approvals'?'sparkles':'tree-palm',30)?></span>
        <p><?=$tab==='approvals'?'Nothing is waiting for your approval.':($tab==='everyone'?'No leave on file for '.(int)$yr.'.':'You haven\'t requested any leave for '.(int)$yr.' yet.')?></p>
        <?php if($tab===''):?><a class="btn primary" href="<?=esc_url(ds_app_url('request'))?>"><?=dst_icon('calendar-plus',17)?>Request time off</a><?php endif?>
    </div>
<?php endif?>
<?php dst_error('leave_decide')?>
</section>
