<?php defined('ABSPATH') || exit;
$t=lw_type($doc);
$st=lw_status($doc);
$days=lw_days_until(lw_meta($doc,'expires'));
$can_edit=lw_can_doc($doc,'doc.edit');
$can_renew=lw_can_doc($doc,'doc.renew');
$can_del=lw_can_doc($doc,'doc.delete');
$archived=lw_meta($doc,'state')==='archived';
$renewal=lw_meta($doc,'renewal');
$sub=lw_meta($doc,'submission');
$file=lw_meta($doc,'file');
$members=lw_members($org);
$schedule=lw_schedule($doc);
$reminder_labels=['sent'=>'Sent','paused'=>'Paused','skipped'=>'Skipped','next'=>'Scheduled','processing'=>'Sending','in_app'=>'In-app alert only','failed'=>'Email failed','partial'=>'Some emails failed'];
$snooze=(string)lw_meta($doc,'snooze');
$holder_ok=lw_limit($org,'holder');
$token=(string)lw_meta($doc,'token');
$open_renew=lw_error('doc_renew_done')!=='' || lw_query('record')==='1';
// Default renewal due date: a week before expiry, or today if that has passed.
$exp_d=lw_date((string)lw_meta($doc,'expires'));
$due_default=$exp_d?max(lw_today(),$exp_d->modify('-7 days')->format('Y-m-d')):'';
$sug='';
if($exp_d && LW_TYPES[$t][3]){
    $month=$exp_d->modify('first day of this month')->modify('+'.LW_TYPES[$t][3].' months');
    $sug=sprintf('%s-%02d',$month->format('Y-m'),min((int)$exp_d->format('d'),(int)$month->format('t')));
}
?>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(lw_app_url('documents'))?>">Documents</a><?=lwt_icon('chevron-right',14)?><a href="<?=esc_url(lw_app_url('documents',0,['category'=>lw_meta($doc,'category')]))?>"><?=esc_html(lw_meta($doc,'category'))?></a></nav>
<div class="page-head doc-head">
    <div class="dh-title">
        <span class="t-ico big"><?=lwt_icon(lw_type_icon($t),24)?></span>
        <div>
            <h1 class="h-app"><?=esc_html(lw_name($doc->ID))?></h1>
            <p class="sub"><?=esc_html(lw_type_label($t))?><?=lw_meta($doc,'holder_name')?' · '.esc_html(lw_meta($doc,'holder_name')):''?></p>
            <p class="dh-pills"><?=lwt_status($doc)?><?php if($snooze && $snooze>=lw_today()):?> <span class="pill st-archived"><?=lwt_icon('bell-off',12)?>Paused until <?=esc_html(lw_date_label($snooze))?></span><?php endif?></p>
        </div>
    </div>
    <div class="head-actions">
        <?php if($can_edit && !$archived):?><a class="btn ghost" href="<?=esc_url(lw_app_url('edit',$doc->ID))?>"><?=lwt_icon('pencil',16)?>Edit</a><?php endif?>
        <?php if($can_renew && !$archived):?><a class="btn primary" href="#record" data-open="record"><?=lwt_icon('badge-check',17)?>Record renewal</a><?php endif?>
        <?php if($can_del):?>
        <details class="more"><summary class="btn ghost icon-only" aria-label="More actions"><?=lwt_icon('ellipsis',18)?></summary>
            <div class="more-menu">
                <?php if($archived):?>
                <form method="post"><?php lwt_nonce('doc_restore')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button type="submit"><?=lwt_icon('archive-restore',16)?>Restore</button></form>
                <?php else:?>
                <form method="post"><?php lwt_nonce('doc_archive')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button type="submit"><?=lwt_icon('archive',16)?>Archive</button></form>
                <?php endif?>
                <form method="post" class="danger-form"><?php lwt_nonce('doc_delete')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><label>Type <b>delete</b> to remove it and its files for good<input name="confirm" autocomplete="off" required pattern="delete"></label><button type="submit" class="danger"><?=lwt_icon('trash-2',16)?>Delete</button></form>
            </div>
        </details>
        <?php endif?>
    </div>
</div>
<?php foreach(['doc_restore','doc_archive','doc_delete','doc_renew_start','doc_renew_cancel','doc_link','doc_link_off','doc_sub_reject','doc_snooze','doc_note'] as $a)lwt_error($a)?>

<div class="doc-grid">
    <div class="doc-main">
        <section class="panel life-panel st-<?=$st?>" data-reveal>
            <?=lwt_life_ring($doc,128)?>
            <div>
                <p class="eyebrow"><?=$days!==null && $days<0?'Expired':'Expires'?></p>
                <p class="life-date"><?=esc_html(lw_date_label(lw_meta($doc,'expires'),'l, F j, Y'))?></p>
                <p class="sub"><?=lw_meta($doc,'issued')?'Issued '.esc_html(lw_date_label(lw_meta($doc,'issued'),'M j, Y')).' · ':''?><?=esc_html(lw_countdown($days))?></p>
                <?php if($next=lw_next_reminder($doc)):?><p class="next-rem"><?=lwt_icon('bell-ring',16)?>Next reminder <?=esc_html(lw_date_label($next['date'],'D, M j'))?> to <?=esc_html(implode(', ',array_map(fn($k)=>LW_RECIPIENTS[$k],$next['rule']['to'])))?></p><?php endif?>
            </div>
        </section>

        <?php if(is_array($sub)):?>
        <section class="panel upload-panel" data-reveal>
            <header class="panel-head"><h2 class="h-panel"><?=lwt_icon('cloud-upload',19)?>New copy from the holder</h2><span class="sub"><?=esc_html(lw_ago($sub['at']))?></span></header>
            <div class="up-file">
                <a class="file-card" href="<?=esc_url(lw_app_url('file',$doc->ID,['v'=>'sub']))?>" target="_blank" rel="noopener"><?=lwt_icon('file-check',22)?><span><b><?=esc_html($sub['file']['name']??'Upload')?></b><small><?=esc_html(lw_size_label($sub['file']['size']??0))?> · opens in a new tab</small></span></a>
                <dl class="mini-dl"><dt>New expiry</dt><dd><?=esc_html(lw_date_label($sub['expires'],'M j, Y'))?></dd><?php if(!empty($sub['issued'])):?><dt>Issued</dt><dd><?=esc_html(lw_date_label($sub['issued'],'M j, Y'))?></dd><?php endif?></dl>
            </div>
            <?php if(!empty($sub['note'])):?><p class="quote-note"><?=lwt_icon('message-circle',16)?><?=esc_html($sub['note'])?></p><?php endif?>
            <?php if($can_renew):?>
            <div class="up-actions">
                <form method="post"><?php lwt_nonce('doc_renew_done')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><input type="hidden" name="use_sub" value="1"><input type="hidden" name="new_expires" value="<?=esc_attr($sub['expires'])?>"><input type="hidden" name="new_issued" value="<?=esc_attr($sub['issued']??'')?>"><button class="btn primary" type="submit" data-confirm-stamp><?=lwt_icon('badge-check',17)?>Looks right: record the renewal</button></form>
                <details class="inline"><summary class="btn ghost">Send it back</summary>
                    <form method="post" class="stack"><?php lwt_nonce('doc_sub_reject')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><label>What's wrong? <small>The holder sees this</small><textarea name="reject_note" rows="2" placeholder="The photo is blurry. Please upload a clearer one."></textarea></label><button class="btn ghost" type="submit">Send back</button></form>
                </details>
            </div>
            <?php endif?>
        </section>
        <?php endif?>

        <?php if($can_renew && !$archived):?>
        <section class="panel renew-panel" id="record" data-reveal>
            <header class="panel-head"><h2 class="h-panel"><?=lwt_icon('refresh-cw',18)?>Renewal</h2></header>
            <?php if(is_array($renewal)):$late=!empty($renewal['due']) && $renewal['due']<lw_today();?>
                <div class="ren-now">
                    <?=lwt_avatar(lw_member_name($renewal['to']),40)?>
                    <div><b><?=esc_html(lw_member_name($renewal['to']))?> is renewing this</b><small>Started <?=esc_html(lw_ago($renewal['at']))?> by <?=esc_html(lw_member_name($renewal['by']))?><?=!empty($renewal['due'])?' · due '.esc_html(lw_date_label($renewal['due'],'M j')):''?></small><?php if(!empty($renewal['note'])):?><p><?=esc_html($renewal['note'])?></p><?php endif?></div>
                    <?php if($late):?><span class="pill st-expired">Overdue</span><?php endif?>
                </div>
            <?php else:?>
                <details class="inline"<?=lw_error('doc_renew_start')?' open':''?>><summary class="btn ghost"><?=lwt_icon('user-check',16)?>Assign the renewal</summary>
                    <form method="post" class="form-grid"><?php lwt_nonce('doc_renew_start')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                        <label>Who renews it<select name="assignee"><?php foreach($members as $m):?><option value="<?=$m->ID?>" <?=selected((int)lw_meta($doc,'owner'),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
                        <label>Due by <small>Optional</small><input type="date" name="due" min="<?=esc_attr(lw_today())?>" value="<?=esc_attr($due_default)?>"></label>
                        <label class="span2">Note <small>Optional</small><textarea name="renew_note" rows="2"></textarea></label>
                        <button class="btn primary" type="submit">Start renewal</button>
                    </form>
                </details>
            <?php endif?>
            <details class="record"<?=$open_renew?' open':''?> data-record>
                <summary class="btn <?=is_array($renewal)?'primary':'ghost'?>"><?=lwt_icon('badge-check',16)?>Record the renewed document</summary>
                <?php lwt_error('doc_renew_done')?>
                <form method="post" enctype="multipart/form-data" class="form-grid">
                    <?php lwt_nonce('doc_renew_done')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                    <label>New expiry date<input type="date" name="new_expires" required min="<?=esc_attr(lw_now()->modify('+1 day')->format('Y-m-d'))?>" value="<?=esc_attr(lw_old('new_expires',$sug && $sug>lw_today()?$sug:''))?>"><?php if($sug):?><small class="hint">Suggested from a typical <?=LW_TYPES[$t][3]?>-month term. Check the document.</small><?php endif?></label>
                    <label>New issue date <small>Optional</small><input type="date" name="new_issued" value="<?=esc_attr(lw_old('new_issued',lw_today()))?>"></label>
                    <label class="span2 file-in">New file <small>PDF, JPG or PNG up to <?=esc_html(lw_size_label(lw_upload_limit()))?>. The current file moves to the version history.</small><input type="file" name="renew_file" accept=".pdf,.jpg,.jpeg,.png"></label>
                    <div class="span2 row-actions"><button class="btn primary" type="submit" data-confirm-stamp>Save renewal</button>
                    <?php if(is_array($renewal)):?></div></form><form method="post" class="inline-form"><?php lwt_nonce('doc_renew_cancel')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit">Stop the renewal</button></form><?php else:?></div></form><?php endif?>
            </details>
        </section>
        <?php endif?>

        <section class="panel" data-reveal>
            <header class="panel-head"><h2 class="h-panel"><?=lwt_icon('alarm-clock',18)?>Reminder schedule</h2><a class="link" href="<?=esc_url(lw_app_url('rules'))?>">Rules<?=lwt_icon('arrow-right',15)?></a></header>
            <?php if(!$schedule):?>
                <div class="empty"><?=lwt_icon('bell-off',28)?><p>No reminder rule covers this document. <?=lw_can('rules.edit')?'<a href="'.esc_url(lw_app_url('rules')).'">Add a rule</a> for its type or category.':'Ask an admin to add a rule.'?></p></div>
            <?php else:?>
            <ol class="sched-list">
                <?php foreach($schedule as $s):
                    $state=$s['state'];?>
                <li class="s-<?=esc_attr($state)?>"><span class="s-dot"><?=$state==='sent'?lwt_icon('check',13):''?></span>
                    <div><b><?=esc_html(lw_date_label($s['date'],'D, M j, Y'))?></b> <span class="sub"><?=$s['days']?esc_html($s['days'].' days before'):'On the day'?></span>
                    <small><?=esc_html($reminder_labels[$state]??'Unknown')?> · Rule recipients: <?=esc_html(implode(', ',array_map(fn($k)=>LW_RECIPIENTS[$k],$s['rule']['to'])))?><?=in_array('holder',$s['rule']['to'],true) && !$holder_ok?' (holder reminders need Team)':''?></small></div></li>
                <?php endforeach?>
            </ol>
            <?php if($can_renew && !$archived):?>
            <form method="post" class="snooze"><?php lwt_nonce('doc_snooze')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                <?php if($snooze && $snooze>=lw_today()):?><input type="hidden" name="until" value=""><button class="btn ghost small" type="submit"><?=lwt_icon('bell-ring',15)?>Turn reminders back on</button>
                <?php else:?><label><?=lwt_icon('bell-off',15)?>Pause reminders until<input type="date" name="until" min="<?=esc_attr(lw_now()->modify('+1 day')->format('Y-m-d'))?>" required></label><button class="btn ghost small" type="submit">Pause</button><?php endif?>
            </form>
            <?php endif?>
            <?php endif?>
        </section>

        <section class="panel" id="activity" data-reveal>
            <header class="panel-head"><h2 class="h-panel"><?=lwt_icon('history',18)?>Activity</h2></header>
            <form method="post" class="note-form"><?php lwt_nonce('doc_note')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><?=lwt_avatar($user->display_name,32)?><label class="sr" for="note">Add a note</label><textarea id="note" name="note" rows="1" placeholder="Add a note for the team" required></textarea><button class="btn ghost small" type="submit">Post</button></form>
            <ol class="activity">
                <?php foreach(lw_events($doc) as $e):?>
                <li class="ev-<?=esc_attr($e['kind'])?>">
                    <?=$e['uid']?lwt_avatar(lw_member_name($e['uid']),28):'<span class="sys-ico">'.lwt_icon($e['kind']==='reminder'?'bell':($e['kind']==='upload'?'cloud-upload':($e['kind']==='expired'?'triangle-alert':'sparkle')),14).'</span>'?>
                    <div><?php if($e['kind']==='note'):?><b><?=esc_html(lw_member_name($e['uid']))?></b><p class="note-text"><?=esc_html($e['text'])?></p><?php else:?><span><?=$e['uid']?'<b>'.esc_html(lw_member_name($e['uid'])).'</b> · ':''?><?=esc_html($e['text'])?></span><?php endif?><small><?=esc_html(lw_ago($e['t']))?></small></div>
                </li>
                <?php endforeach?>
            </ol>
        </section>
    </div>

    <aside class="doc-side">
        <section class="panel" data-reveal>
            <h2 class="h-panel">Details</h2>
            <dl class="dl">
                <dt>Holder</dt><dd><?=esc_html(lw_meta($doc,'holder_name')?:'—')?><?=lw_meta($doc,'holder_email')?'<small>'.esc_html(lw_meta($doc,'holder_email')).'</small>':''?></dd>
                <dt>Owner</dt><dd class="with-av"><?=lwt_avatar(lw_member_name(lw_meta($doc,'owner')),24)?><?=esc_html(lw_member_name(lw_meta($doc,'owner')))?></dd>
                <dt>Category</dt><dd><span class="tag"><?=esc_html(lw_meta($doc,'category'))?></span></dd>
                <dt>Type</dt><dd><?=esc_html(lw_type_label($t))?></dd>
                <dt>Number</dt><dd><?=esc_html(lw_meta($doc,'ref')?:'—')?></dd>
                <dt>Issued</dt><dd><?=esc_html(lw_date_label(lw_meta($doc,'issued'),'M j, Y')?:'—')?></dd>
                <dt>Expires</dt><dd><?=esc_html(lw_date_label(lw_meta($doc,'expires'),'M j, Y'))?></dd>
                <dt>Added</dt><dd><?=esc_html(get_the_date('M j, Y',$doc))?></dd>
            </dl>
            <?php if(lw_meta($doc,'notes')):?><p class="doc-notes"><?=nl2br(esc_html(lw_meta($doc,'notes')))?></p><?php endif?>
        </section>

        <section class="panel" data-reveal>
            <h2 class="h-panel">Current file</h2>
            <?php if(is_array($file)):?>
            <a class="file-card" href="<?=esc_url(lw_app_url('file',$doc->ID))?>" target="_blank" rel="noopener"><?=lwt_icon($file['mime']==='application/pdf'?'file-text':'file',22)?><span><b><?=esc_html($file['name'])?></b><small><?=esc_html(lw_size_label($file['size']))?> · added <?=esc_html(lw_ago($file['at']??$doc->post_date))?></small></span></a>
            <a class="link small" href="<?=esc_url(lw_app_url('file',$doc->ID,['dl'=>'1']))?>"><?=lwt_icon('download',14)?>Download</a>
            <?php else:?><p class="sub">No file attached. <?=$can_edit?'<a href="'.esc_url(lw_app_url('edit',$doc->ID)).'">Attach one</a>.':''?></p><?php endif?>
        </section>

        <?php if($can_renew && !$archived):?>
        <section class="panel holder-panel" data-reveal>
            <h2 class="h-panel"><?=lwt_icon('link',17)?>Holder upload link</h2>
            <?php if(!$holder_ok):?>
                <p class="sub">Send the holder a private link to upload the renewed copy themselves. Available on Team and Business.</p>
                <?php if(lw_can('team.manage')):?><a class="btn ghost small" href="<?=esc_url(lw_app_url('billing'))?>">See plans</a><?php endif?>
            <?php elseif($token):?>
                <p class="sub">Anyone with this link can upload a new copy of this document only. Nothing else is visible to them.</p>
                <div class="copy-field"><input readonly value="<?=esc_attr(lw_renew_url($doc))?>" aria-label="Holder link" data-copy-src><button class="btn ghost small" type="button" data-copy><?=lwt_icon('copy',15)?><span>Copy</span></button></div>
                <div class="row-actions">
                    <?php if(is_email((string)lw_meta($doc,'holder_email'))):?><form method="post"><?php lwt_nonce('doc_link')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><input type="hidden" name="send" value="1"><button class="btn ghost small" type="submit"><?=lwt_icon('send',15)?>Email a new link</button></form><?php endif?>
                    <form method="post"><?php lwt_nonce('doc_link_off')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit">Turn off</button></form>
                </div>
            <?php else:?>
                <p class="sub">The holder uploads the renewed copy and its new expiry date. No account needed. You check it before it's recorded.</p>
                <form method="post" class="row-actions"><?php lwt_nonce('doc_link')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                    <?php if(is_email((string)lw_meta($doc,'holder_email'))):?><button class="btn primary small" type="submit" name="send" value="1"><?=lwt_icon('send',15)?>Email the link to <?=esc_html(strtok((string)lw_meta($doc,'holder_name'),' ')?:'the holder')?></button><?php endif?>
                    <button class="btn ghost small" type="submit" name="send" value="0">Create a link to copy</button>
                </form>
            <?php endif?>
        </section>
        <?php endif?>

        <?php $versions=lw_versions($doc);if($versions):?>
        <section class="panel" data-reveal>
            <h2 class="h-panel"><?=lwt_icon('history',17)?>Earlier versions</h2>
            <ol class="versions">
                <?php foreach($versions as $i=>$v):?>
                <li><span class="v-dates"><?=esc_html(($v['issued']?lw_date_label($v['issued'],'M Y').' – ':'').lw_date_label($v['expires'],'M j, Y'))?></span><small>Replaced <?=esc_html(lw_date_label($v['replaced'],'M j, Y'))?></small><?php if(!empty($v['file'])):?><a class="link small" href="<?=esc_url(lw_app_url('file',$doc->ID,['v'=>(string)$i]))?>" target="_blank" rel="noopener"><?=lwt_icon('paperclip',13)?><?=esc_html($v['file']['name'])?></a><?php endif?></li>
                <?php endforeach?>
            </ol>
        </section>
        <?php endif?>
    </aside>
</div>
<div class="stamp-fx" aria-hidden="true" data-stamp><span><?=lwt_icon('badge-check',44)?>Renewed</span></div>
