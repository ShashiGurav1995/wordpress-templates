<?php defined('ABSPATH') || exit;
$p=$person;
$courses=dw_courses($org);
$reqs=dw_requirements_for($p,$courses);
$rate=dw_person_rate($p,$courses);
$records=dw_posts('record',$org,['meta_query'=>[['key'=>'_dw_person','value'=>$p->ID]]]);
usort($records,fn($a,$b)=>strcmp((string)dw_meta($b,'done'),(string)dw_meta($a,'done')) ?: $b->ID<=>$a->ID);
$left=(bool)dw_meta($p,'left');
$can_edit=dw_can_person($p,'edit');
$can_add=dw_can_person($p,'add') && !$left;
$can_verify=dw_can_person($p,'verify');
$can_book=dw_can_person($p,'book') && !$left;
$is_me=(int)dw_meta($p,'user')===$uid;
$pre=(int)dw_query('course');
$booked=dw_person_sessions($org,$p);
$mgr=(int)dw_meta($p,'manager');
$bad=count(array_filter($reqs,fn($r)=>in_array($r['state'],['expired','overdue'],true)));
$editing=dw_error('person_save')!=='';
?>
<a class="back" href="<?=esc_url(dw_app_url($staff?'people':''))?>"><?=dwt_icon('arrow-left',16)?><?=$staff?'People':'Dashboard'?></a>
<header class="person-head card">
    <div class="ph-badge">
        <span class="b-slot" aria-hidden="true"></span>
        <?=dwt_avatar(dw_name($p->ID),64)?>
        <div>
            <h1 class="h-app"><?=esc_html(dw_name($p->ID))?><?=$is_me?' <small class="muted">(you)</small>':''?></h1>
            <p class="muted"><?=esc_html(dw_meta($p,'position'))?> · <?=esc_html(dw_meta($p,'site'))?><?=dw_meta($p,'empno')?' · #'.esc_html(dw_meta($p,'empno')):''?></p>
            <p class="ph-tags">
                <?php if($left):?><span class="chip st-expired sm">Left <?=esc_html(dw_date_label(dw_meta($p,'left')))?></span><?php endif?>
                <span class="chip plain sm"><?=dwt_icon('user',13)?>Manager: <?=esc_html($mgr?dw_member_name($mgr):'None')?></span>
                <span class="chip plain sm"><?=dwt_icon('calendar',13)?>Started <?=esc_html(dw_date_label(dw_meta($p,'start')))?></span>
                <?php if(dw_meta($p,'user')):?><span class="chip plain sm"><?=dwt_icon('key-round',13)?>Has a login</span><?php endif?>
            </p>
        </div>
    </div>
    <div class="ph-ring">
        <?=$rate===null?'<p class="muted">No courses apply to this position.</p>':dwt_ring($rate,104,'in date')?>
        <?php if($bad):?><p class="bad-note"><?=dwt_icon('shield-alert',15)?><?=$bad?> lapsed or missing</p><?php endif?>
    </div>
    <div class="ph-actions">
        <?php if($can_add):?><a class="btn primary" href="#record" data-scroll><?=dwt_icon('clipboard-pen',17)?><?=$can_verify?'Record training':'Upload a certificate'?></a><?php endif?>
        <?php if($can_edit):?><button class="btn ghost" type="button" data-open="edit-panel"><?=dwt_icon('pencil',17)?>Edit details</button><?php endif?>
    </div>
</header>

<?php if($can_edit):?>
<section class="card panel" id="edit-panel" <?=$editing?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('pencil',20)?>Edit details</h2>
    <form method="post" class="form grid-form">
        <?php dwt_nonce('person_save')?><?php dwt_error('person_save')?>
        <input type="hidden" name="person_id" value="<?=$p->ID?>">
        <label>Full name<input name="person_name" required value="<?=esc_attr(dw_old('person_name',dw_name($p->ID)))?>"></label>
        <label><span>Email <small>For reminders and a login</small></span><input type="email" name="person_email" value="<?=esc_attr(dw_old('person_email',dw_meta($p,'email')))?>"></label>
        <label>Position<select name="position"><?php foreach(dw_positions($org) as $s):?><option <?=selected(dw_old('position',dw_meta($p,'position')),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
        <label>Site<select name="site"><?php foreach(dw_sites($org) as $s):?><option <?=selected(dw_old('site',dw_meta($p,'site')),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
        <label>Start date<input type="date" name="start_date" value="<?=esc_attr(dw_old('start_date',dw_meta($p,'start')))?>"></label>
        <?php if(dw_can('people.edit')):?><label>Manager<select name="manager"><option value="0">No manager</option><?php foreach(dw_managers($org) as $m):?><option value="<?=$m->ID?>" <?=selected((int)dw_old('manager',(string)$mgr),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
        <label><span>Employee number <small>Optional</small></span><input name="empno" value="<?=esc_attr(dw_old('empno',dw_meta($p,'empno')))?>"></label>
        <label><span>Phone <small>Optional</small></span><input name="phone" value="<?=esc_attr(dw_old('phone',dw_meta($p,'phone')))?>"></label><?php endif?>
        <p class="span2"><button class="btn primary" type="submit">Save details</button> <button class="linkish" type="button" data-close="edit-panel">Cancel</button></p>
    </form>
</section>
<?php endif?>

<div class="cols-2-1">
<div class="stack">
<section class="card" id="training">
    <header class="card-head"><h2 class="h-card">Required training</h2><span class="muted"><?=count($reqs)?> course<?=count($reqs)===1?'':'s'?> for <?=esc_html(dw_meta($p,'position'))?></span></header>
    <?php dwt_error('record_review')?><?php dwt_error('session_book')?>
    <?php if(!$reqs):?>
        <p class="empty-line"><?=dwt_icon('circle-check',18)?>No required courses apply to this position<?=$left?', or this person has left':''?>.</p>
    <?php else:?>
    <ul class="req-list">
    <?php foreach($reqs as $r):$c=get_post($r['course']);$rec=$r['record'];$pend=$r['pending'];
        $open=($can_book && dw_limit($org,'sessions'))?array_values(array_filter(dw_open_sessions_for($org,$c->ID),fn($s)=>dw_seats_left($s)>0 && !in_array($p->ID,dw_booked_people($s),true))):[];
        $mine=array_values(array_filter($booked,fn($s)=>(int)dw_meta($s,'course')===$c->ID));?>
        <li class="req st-<?=esc_attr($r['state'])?>" id="c<?=$c->ID?>">
            <span class="req-dot" aria-hidden="true"></span>
            <div class="req-main">
                <p class="req-title"><?php if($staff):?><a href="<?=esc_url(dw_app_url('course',$c->ID))?>"><?=esc_html(dw_name($c->ID))?></a><?php else:?><?=esc_html(dw_name($c->ID))?><?php endif?> <?=dwt_state($r['state'],true)?></p>
                <p class="muted"><?=esc_html(dwt_req_note($r))?><?=$rec && dw_meta($rec,'provider')?' · '.esc_html(dw_meta($rec,'provider')):''?></p>
                <?php if($r['expires'] && $rec):$span=max(1,(strtotime($r['expires'])-strtotime((string)dw_meta($rec,'done')))/86400);$life=max(0,min(100,round(($r['days']??0)/$span*100)));?>
                    <span class="life" style="--l:<?=$life?>%" aria-hidden="true"><i></i></span>
                <?php endif?>
                <?php foreach($mine as $s):?><p class="mini-ok"><?=dwt_icon('calendar-check',14)?>Booked: <a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><?=esc_html(dw_date_label(dw_meta($s,'date'),'D, M j'))?> at <?=esc_html(dw_time_label(dw_meta($s,'time')))?></a></p><?php endforeach?>
                <?php if($pend && $can_verify && (int)dw_meta($pend,'by')!==$uid):?>
                <div class="verify-box">
                    <p><?=dwt_icon('file-up',15)?>Uploaded by <?=esc_html(dw_member_name((int)dw_meta($pend,'by')))?>: completed <?=esc_html(dw_date_label(dw_meta($pend,'done')))?><?=dw_meta($pend,'expires')?', expires '.esc_html(dw_date_label(dw_meta($pend,'expires'))):''?>.
                    <?php if(is_array(dw_meta($pend,'file'))):?><a href="<?=esc_url(dw_app_url('file',$pend->ID))?>" target="_blank" rel="noopener">Open the certificate</a><?php endif?></p>
                    <div class="verify-actions">
                        <form method="post"><?php dwt_nonce('record_verify')?><input type="hidden" name="record_id" value="<?=$pend->ID?>"><input type="hidden" name="back" value="person"><button class="btn sm good" type="submit"><?=dwt_icon('check',15)?>Accept</button></form>
                        <details class="inline-details"><summary class="btn sm ghost">Send back</summary>
                            <form method="post" class="form"><?php dwt_nonce('record_reject')?><input type="hidden" name="record_id" value="<?=$pend->ID?>"><input type="hidden" name="back" value="person">
                            <label>What's wrong<textarea name="reject_note" rows="2" required placeholder="The certificate is for a different course"></textarea></label><button class="btn sm danger" type="submit">Send back</button></form>
                        </details>
                    </div>
                </div>
                <?php endif?>
            </div>
            <div class="req-actions">
                <?php if($open && !$mine && !in_array($r['state'],['valid','pending'],true)):?>
                <form method="post" class="book-inline"><?php dwt_nonce('session_book')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="back" value="person">
                    <label class="sr" for="bk<?=$c->ID?>">Session</label>
                    <select id="bk<?=$c->ID?>" name="session_id"><?php foreach($open as $s):?><option value="<?=$s->ID?>"><?=esc_html(dw_date_label(dw_meta($s,'date'),'M j').', '.dw_time_label(dw_meta($s,'time')).' ('.dw_seats_left($s).' left)')?></option><?php endforeach?></select>
                    <button class="btn sm ghost" type="submit"><?=dwt_icon('calendar-plus',15)?>Book</button>
                </form>
                <?php endif?>
                <?php if($can_add && $r['state']!=='pending'):?><a class="btn sm <?=in_array($r['state'],['expired','overdue','due','expiring'],true)?'primary':'ghost'?>" href="<?=esc_url(dw_app_url('person',$p->ID,['course'=>$c->ID]))?>#record"><?=dwt_icon('plus',15)?>Record</a><?php endif?>
            </div>
        </li>
    <?php endforeach?>
    </ul>
    <?php endif?>
</section>

<?php if($can_add && $courses):?>
<section class="card" id="record">
    <h2 class="h-card"><?=dwt_icon('clipboard-pen',20)?><?=$can_verify?'Record training':'Upload a certificate'?></h2>
    <p class="muted"><?=$can_verify?'You can check training for '.esc_html(dw_name($p->ID)).', so it is accepted straight away.':'A manager checks it before it counts.'?></p>
    <form method="post" enctype="multipart/form-data" class="form grid-form" data-record-form>
        <?php dwt_nonce('record_save')?><?php dwt_error('record_save')?>
        <input type="hidden" name="person_id" value="<?=$p->ID?>">
        <label>Course<select name="course_id" required data-renew-src><option value="">Choose a course</option><?php foreach($courses as $c):?><option value="<?=$c->ID?>" data-renew="<?=(int)dw_meta($c,'renew')?>" <?=selected((int)dw_old('course_id',(string)$pre),$c->ID,false)?>><?=esc_html(dw_name($c->ID))?><?=dw_course_applies($c,$p)?'':' (not required)'?></option><?php endforeach?></select></label>
        <label>Completed on<input type="date" name="done_date" required max="<?=esc_attr(dw_today())?>" value="<?=esc_attr(dw_old('done_date'))?>" data-done></label>
        <label><span>Expires <small data-renew-note>Worked out from the course</small></span><input type="date" name="expires_date" value="<?=esc_attr(dw_old('expires_date'))?>" data-expires></label>
        <label class="check"><input type="checkbox" name="no_expiry" value="1" <?=checked(dw_old('no_expiry'),'1',false)?>>This certificate never expires</label>
        <label><span>Provider or trainer <small>Optional</small></span><input name="provider" maxlength="80" value="<?=esc_attr(dw_old('provider'))?>"></label>
        <label><span>Certificate number <small>Optional</small></span><input name="cert_no" maxlength="40" value="<?=esc_attr(dw_old('cert_no'))?>"></label>
        <label class="drop span2" data-drop><input type="file" name="cert_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-file><span class="drop-ui"><?=dwt_icon('file-up',26)?><b data-file-name>Choose the certificate, or drop it here</b><small>PDF, JPG or PNG, up to <?=esc_html(dw_size_label(dw_upload_limit()))?></small></span></label>
        <label class="span2"><span>Note <small>Optional</small></span><textarea name="record_note" rows="2"><?=esc_textarea(dw_old_text('record_note'))?></textarea></label>
        <p class="span2"><button class="btn primary" type="submit"><?=dwt_icon('check',17)?><?=$can_verify?'Record and accept':'Upload for checking'?></button></p>
    </form>
</section>
<?php endif?>

<section class="card">
    <header class="card-head"><h2 class="h-card">Training records</h2><span class="muted"><?=count($records)?> on file</span></header>
    <?php if(!$records):?><p class="empty-line"><?=dwt_icon('folder-open',18)?>No records yet.</p><?php else:?>
    <div class="table-wrap">
    <table class="list-table compact">
        <thead><tr><th scope="col">Course</th><th scope="col">Completed</th><th scope="col">Expires</th><th scope="col">Status</th><th scope="col"><span class="sr">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach($records as $rec):$st=(string)dw_meta($rec,'state');$f=dw_meta($rec,'file');
            $deletable=dw_can('records.verify') || ((int)dw_meta($rec,'by')===$uid && $st==='pending');?>
            <tr>
                <td><b><?=esc_html(dw_name((int)dw_meta($rec,'course')))?></b><small class="block"><?=esc_html(match((string)dw_meta($rec,'source')){'session'=>'From a session','sample'=>'Imported','default'=>'Uploaded',default=>'Uploaded'})?><?=dw_meta($rec,'provider')?', '.esc_html(dw_meta($rec,'provider')):''?></small></td>
                <td><?=esc_html(dw_date_label(dw_meta($rec,'done')))?></td>
                <td><?=dw_meta($rec,'expires')?esc_html(dw_date_label(dw_meta($rec,'expires'))):'<span class="muted">Never</span>'?></td>
                <td><?=match($st){'verified'=>'<span class="chip st-valid sm">Accepted</span><small class="block">by '.esc_html(dw_member_name((int)dw_meta($rec,'verified_by'))).'</small>','pending'=>dwt_state('pending',true),'rejected'=>'<span class="chip st-expired sm">Sent back</span><small class="block">"'.esc_html(dw_meta($rec,'reject_note')).'"</small>',default=>esc_html($st)}?></td>
                <td class="row-actions">
                    <?php if(is_array($f)):?><a class="icon-btn" href="<?=esc_url(dw_app_url('file',$rec->ID))?>" target="_blank" rel="noopener" title="Open <?=esc_attr($f['name']??'file')?>"><?=dwt_icon('paperclip',16,'Open certificate')?></a><?php endif?>
                    <?php if($deletable):?><form method="post" data-confirm="Delete this <?=esc_attr(dw_name((int)dw_meta($rec,'course')))?> record? This can't be undone."><?php dwt_nonce('record_delete')?><input type="hidden" name="record_id" value="<?=$rec->ID?>"><button class="icon-btn danger" type="submit" title="Delete record"><?=dwt_icon('trash-2',16,'Delete record')?></button></form><?php endif?>
                </td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
    <?php endif?>
</section>
</div>

<aside class="stack">
    <?php if(dw_limit($org,'passport') && !$left):$tok=(string)dw_meta($p,'token');?>
    <section class="card passport-card" id="passport">
        <h2 class="h-card"><?=dwt_icon('id-card',20)?>Training passport</h2>
        <p class="muted">A read-only page listing accepted, in-date training. Send it to a client site or an inspector instead of a stack of certificates.</p>
        <?php dwt_error('person_passport')?>
        <?php if($tok):?>
            <div class="copy-row"><input readonly value="<?=esc_attr(dw_passport_url($p))?>" data-copy-src aria-label="Passport link"><button class="btn sm ghost" type="button" data-copy><?=dwt_icon('copy',15)?>Copy</button></div>
            <p class="passport-links"><a href="<?=esc_url(dw_passport_url($p))?>" target="_blank" rel="noopener">Open the passport</a>
            <?php if($can_add):?>
                <form method="post" class="inline" data-confirm="Make a new link? The old link stops working."><?php dwt_nonce('person_passport')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="do" value="relink"><button class="linkish" type="submit">New link</button></form>
                <form method="post" class="inline"><?php dwt_nonce('person_passport')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="do" value="off"><button class="linkish danger" type="submit">Turn off</button></form>
            <?php endif?></p>
        <?php elseif($can_add):?>
            <form method="post"><?php dwt_nonce('person_passport')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="do" value="on"><button class="btn ghost" type="submit"><?=dwt_icon('link',16)?>Make a passport link</button></form>
        <?php else:?><p class="muted">No passport link yet.</p><?php endif?>
    </section>
    <?php endif?>

    <?php if($booked):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('calendar-check',20)?>Booked sessions</h2>
        <ul class="mini-list">
        <?php foreach($booked as $s):?>
            <li><a href="<?=esc_url(dw_app_url('session',$s->ID))?>"><b><?=esc_html(dw_name((int)dw_meta($s,'course')))?></b><small><?=esc_html(dw_date_label(dw_meta($s,'date'),'D, M j').' at '.dw_time_label(dw_meta($s,'time')).', '.dw_meta($s,'location'))?></small></a></li>
        <?php endforeach?>
        </ul>
    </section>
    <?php endif?>

    <?php if($can_edit && !$left && !dw_meta($p,'user')):?>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('key-round',20)?>Employee login</h2>
        <?php if(!dw_limit($org,'self')):?>
            <p class="muted">On Team and Business, people get their own login to see their training, upload certificates and book sessions. Employee logins are free.</p>
        <?php elseif(!is_email((string)dw_meta($p,'email'))):?>
            <p class="muted">Add an email address to invite <?=esc_html(dw_name($p->ID))?> to log in.</p>
        <?php else:?>
            <p class="muted">Let <?=esc_html(strtok(dw_name($p->ID),' '))?> see their own training, upload certificates and book sessions. Employee logins don't use a staff seat.</p>
            <?php dwt_error('person_invite')?>
            <form method="post"><?php dwt_nonce('person_invite')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><button class="btn ghost" type="submit"><?=dwt_icon('send',16)?>Invite to log in</button></form>
        <?php endif?>
    </section>
    <?php endif?>

    <section class="card">
        <h2 class="h-card"><?=dwt_icon('history',20)?>History</h2>
        <?php $ev=array_slice(dw_events($p),0,14);?>
        <?php if(!$ev):?><p class="muted">Nothing yet.</p><?php else:?>
        <ol class="events">
            <?php foreach($ev as $e):?><li class="ev-<?=esc_attr($e['kind']??'event')?>"><p><?=esc_html($e['text'])?></p><small><?=esc_html(dw_ago($e['t']))?><?=!empty($e['uid'])?' · '.esc_html(dw_member_name($e['uid'])):''?></small></li><?php endforeach?>
        </ol>
        <?php endif?>
    </section>

    <?php if($can_edit):?>
    <section class="card danger-zone">
        <h2 class="h-card"><?=dwt_icon('door-open',20)?><?=$left?'Back on the roster':'Leaving'?></h2>
        <?php dwt_error('person_status')?>
        <p class="muted"><?=$left?'Bring this person back to track their training again.':'Mark as left when someone leaves. Their records are kept for audits and they stop counting against your plan.'?></p>
        <form method="post"><?php dwt_nonce('person_leave')?><input type="hidden" name="person_id" value="<?=$p->ID?>"><button class="btn ghost" type="submit"><?=$left?'Bring back':'Mark as left'?></button></form>
        <?php if(dw_can('people.edit')):?>
        <details class="delete-details">
            <summary class="linkish danger">Delete for good</summary>
            <?php dwt_error('person_delete')?>
            <form method="post" class="form">
                <?php dwt_nonce('person_delete')?><input type="hidden" name="person_id" value="<?=$p->ID?>">
                <p class="muted">This deletes <?=esc_html(dw_name($p->ID))?> and every training record and certificate on file. Auditors may ask for these, so most teams mark people as left instead.</p>
                <label>Type their name to confirm<input name="confirm_name" autocomplete="off" required></label>
                <button class="btn danger" type="submit">Delete person and records</button>
            </form>
        </details>
        <?php endif?>
    </section>
    <?php endif?>
</aside>
</div>
