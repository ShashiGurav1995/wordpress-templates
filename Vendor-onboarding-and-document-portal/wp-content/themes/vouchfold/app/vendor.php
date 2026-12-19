<?php defined('ABSPATH') || exit;
$v=vf_get('vendor',$id);
if(!$v || !vf_can_see($v)){
    status_header(404);
    echo '<div class="empty-state"><span class="es-art" aria-hidden="true">'.vft_mark(64).'</span><p>That vendor doesn\'t exist, or you can\'t see it.</p><a class="btn ghost" href="'.esc_url(vf_app_url('vendors')).'">Back to vendors</a></div>';
    return;
}
$state=vf_meta($v,'state');
$p=vf_progress($v);
$items=vf_items($v);
$docs=vf_current_docs($v);
$all_docs=vf_docs($v);
$inv=get_userdata((int)$v->post_author);
$can_review=vf_can('doc.review');
$can_edit=vf_can_edit_vendor($v);
$can_items=vf_can('vendor.edit') && !in_array($state,['rejected','archived'],true);
$booking=vf_meta($v,'kickoff');
$booking=is_array($booking) && !empty($booking['date'])?$booking:null;
$open=in_array($state,VF_OPEN_STATES,true);
$err=$GLOBALS['vf_form']['action']??'';
$missing_types=array_diff_key(VF_DOC_TYPES,array_flip(array_column($items,'key')));
$who=function($e){
    if(!empty($e['uid']) && ($u=get_userdata((int)$e['uid'])))return $u->display_name;
    return $e['who']?:'Vouchfold';
};
?>
<a class="back-link" href="<?=esc_url(vf_app_url('vendors'))?>"><?=vft_icon('chevron-left',16)?>Vendors</a>

<section class="card v-hero" data-reveal>
    <div class="vh-main">
        <?=vft_avatar(vf_name($v->ID),$v->ID,56)?>
        <div>
            <h2><?=esc_html(vf_name($v->ID))?> <?=vft_state($state)?></h2>
            <p class="muted"><?=vft_icon('user',14)?><?=esc_html(vf_meta($v,'contact_name'))?> · <a href="mailto:<?=esc_attr(vf_meta($v,'contact_email'))?>"><?=esc_html(vf_meta($v,'contact_email'))?></a></p>
            <p class="muted small"><?=esc_html(vf_meta($v,'packet'))?> checklist · invited by <?=esc_html($inv?$inv->display_name:'someone who left')?> <?=esc_html(vf_ago($v->post_date))?><?=vf_meta($v,'category')?' · '.esc_html(vf_meta($v,'category')):''?><?=vf_meta($v,'due') && $open?' · due '.esc_html(vf_date_label(vf_meta($v,'due'),'M j')):''?></p>
        </div>
    </div>
    <div class="vh-side">
        <?=vft_ring($p['pct'],70,$p['pct'].'% of the checklist sent')?>
        <div class="vh-actions">
            <?php if(vf_can('vendor.invite') && !in_array($state,['rejected','archived'],true)):?>
            <button class="btn sm ghost" type="button" data-copy="<?=esc_attr(vf_portal_url($v))?>"><?=vft_icon('link',15)?>Copy portal link</button>
            <form method="post"><?php vft_nonce('vendor_resend')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><button class="btn sm ghost" type="submit"><?=vft_icon('mail',15)?><?=$state==='invited'?'Resend invite':'Email a reminder'?></button></form>
            <?php endif?>
        </div>
    </div>
    <?php vft_error('vendor_resend')?>
</section>

<?php if($state==='archived'):?><p class="note"><?=vft_icon('archive',16)?>Archived. The portal link doesn't work and the vendor doesn't count toward your plan.</p><?php endif?>

<div class="v-grid">
<div class="v-main">
    <section class="card" id="docs" data-reveal>
        <div class="card-head"><h2>Documents</h2><span class="muted"><?=(int)$p['approved']?> of <?=(int)$p['need']?> required approved<?=$p['review']?' · '.(int)$p['review'].' to review':''?></span></div>
        <?php foreach(['doc_review','item_remove'] as $a)vft_error($a)?>
        <ul class="doc-rows">
        <?php foreach($items as $it):
            $d=$docs[$it['key']]??null;
            $ds=vf_doc_state($d);
            $older=array_values(array_filter($all_docs,fn($x)=>vf_meta($x,'item')===$it['key'] && (!$d || $x->ID!==$d->ID)));
        ?>
            <li class="doc-row st-<?=esc_attr($ds)?>" id="doc-<?=esc_attr($it['key'])?>">
                <div class="dr-head">
                    <span class="pi-ico"><?=vft_icon($it['icon'],19)?></span>
                    <div class="grow"><b><?=esc_html($it['label'])?><?php if(!$it['required']):?> <span class="opt">Optional</span><?php endif?></b>
                        <?php if($d && $it['kind']==='upload'):?>
                            <small><a href="<?=esc_url(vf_app_url('file',$d->ID))?>" target="_blank" rel="noopener"><?=vft_icon('paperclip',13)?><?=esc_html(vf_meta($d,'filename'))?></a> · <?=esc_html(vf_file_size_label(vf_meta($d,'size')))?> · uploaded <?=esc_html(vf_ago($d->post_date))?><?=vf_meta($d,'expires')?' · valid until '.esc_html(vf_date_label(vf_meta($d,'expires'),'M j, Y')):''?></small>
                        <?php elseif($d && $it['kind']==='sign'):?>
                            <small><?=vft_icon('signature',13)?>Signed by <?=esc_html(vf_meta($d,'signer'))?>, <?=esc_html(vf_meta($d,'signer_title'))?>, <?=esc_html(mysql2date('M j, Y g:i a',(string)vf_meta($d,'signed_at')))?></small>
                        <?php else:?><small><?=$it['kind']==='sign'?'Signed in the portal':'Not uploaded yet'?></small><?php endif?>
                    </div>
                    <?=vft_doc_state($d,$org,$it)?>
                    <?php if($can_items && count($items)>1):?>
                    <form method="post" class="inline" data-confirm="Take <?=esc_attr($it['label'])?> off this vendor's checklist?"><?php vft_nonce('item_remove')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="item_key" value="<?=esc_attr($it['key'])?>"><button class="icon-btn sm" type="submit" title="Remove from checklist"><?=vft_icon('x',15)?><span class="sr">Remove <?=esc_html($it['label'])?></span></button></form>
                    <?php endif?>
                </div>
                <?php if($ds==='rejected' && vf_meta($d,'note')):?><p class="pi-note"><?=vft_icon('message-square',14)?><span>Your note: <?=esc_html(vf_meta($d,'note'))?></span></p><?php endif?>
                <?php if($ds==='uploaded' && $can_review):?>
                <form method="post" class="review-form" data-review>
                    <?php vft_nonce('doc_review')?>
                    <input type="hidden" name="doc_id" value="<?=(int)$d->ID?>">
                    <?php if(vf_meta($d,'stated_expires')):?><p class="small muted">The vendor says this expires <?=esc_html(vf_date_label(vf_meta($d,'stated_expires'),'M j, Y'))?>. Check it against the document.</p><?php endif?>
                    <div class="rv-row">
                        <?php if($it['expires']):?><label>Expiry date on the document<input type="date" name="expires_on" min="<?=esc_attr(vf_now()->modify('+1 day')->format('Y-m-d'))?>" value="<?=esc_attr(vf_old('expires_on',(string)vf_meta($d,'stated_expires')))?>"></label><?php endif?>
                        <label class="grow">Note to the vendor if rejecting<input name="review_note" maxlength="400" placeholder="<?=esc_attr(['coi'=>'We need to be listed as certificate holder.','w9'=>'The name doesn\'t match your legal business name.','bank'=>'The account on the letter doesn\'t match your payment details.','license'=>'This license has expired.'][$it['key']]??'Say what needs fixing, for example the scan is unreadable.')?>" value="<?=esc_attr(vf_old('review_note'))?>"></label>
                    </div>
                    <div class="rv-btns">
                        <a class="btn sm ghost" href="<?=esc_url(vf_app_url('file',$d->ID))?>" target="_blank" rel="noopener"><?=vft_icon('eye',15)?>Open file</a>
                        <button class="btn sm ghost danger" type="submit" name="decision" value="reject"><?=vft_icon('circle-x',15)?>Reject</button>
                        <button class="btn sm ok" type="submit" name="decision" value="approve"><?=vft_icon('circle-check',15)?>Approve</button>
                    </div>
                </form>
                <?php endif?>
                <?php if($older):?>
                <details class="older"><summary><?=count($older)?> earlier <?=count($older)===1?'version':'versions'?></summary>
                    <ul><?php foreach($older as $o):?><li><?=vft_doc_state($o,$org)?> <?php if(vf_meta($o,'kind')==='upload'):?><a href="<?=esc_url(vf_app_url('file',$o->ID))?>" target="_blank" rel="noopener"><?=esc_html(vf_meta($o,'filename'))?></a><?php endif?> <small class="muted"><?=esc_html(mysql2date('M j, Y',$o->post_date))?><?=vf_meta($o,'note')?' · '.esc_html(vf_meta($o,'note')):''?></small></li><?php endforeach?></ul>
                </details>
                <?php endif?>
            </li>
        <?php endforeach?>
        </ul>
        <?php if($can_items):?>
        <details class="add-item"<?=$err==='item_add'?' open':''?>>
            <summary class="btn sm ghost"><?=vft_icon('plus',15)?>Ask for another document</summary>
            <form method="post" class="stack-form" data-add-item>
                <?php vft_nonce('item_add'); vft_error('item_add')?>
                <input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
                <div class="two">
                    <label>Document<select name="item_type" data-item-type><?php foreach($missing_types as $k=>$t):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('item_type'),$k,false)?>><?=esc_html($t['label'])?></option><?php endforeach?><option value="custom" <?=selected(vf_old('item_type'),'custom',false)?>>Something else…</option></select></label>
                    <label data-custom-only>Name it<input name="item_label" maxlength="60" value="<?=esc_attr(vf_old('item_label'))?>" placeholder="Vehicle registration"></label>
                </div>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="item_required" value="1" checked> Required</label>
                    <label class="check" data-custom-only><input type="checkbox" name="item_expires" value="1"> It expires</label>
                </div>
                <label>Why you need it <span class="opt">Optional, goes in the email</span><input name="item_why" maxlength="200" value="<?=esc_attr(vf_old_text('item_why'))?>"></label>
                <button class="btn sm primary" type="submit">Add and tell the vendor</button>
            </form>
        </details>
        <?php endif?>
    </section>

    <section class="card" id="details" data-reveal>
        <div class="card-head"><h2>Company and payment details</h2><?=$p['profile']?'<span class="dstate ds-approved">'.vft_icon('circle-check',14).'Complete</span>':'<span class="dstate ds-missing">Not complete</span>'?></div>
        <dl class="kv">
            <div><dt>Legal name</dt><dd><?=esc_html(vf_meta($v,'legal_name')?:'–')?><?=vf_meta($v,'dba')?' <small class="muted">DBA '.esc_html(vf_meta($v,'dba')).'</small>':''?></dd></div>
            <div><dt>Type</dt><dd><?=esc_html(VF_ENTITIES[vf_meta($v,'entity')]??'–')?></dd></div>
            <div><dt>Taxpayer ID</dt><dd><?=vf_meta($v,'tax_last4')?esc_html(strtoupper((string)vf_meta($v,'tax_kind')).' ••••'.vf_meta($v,'tax_last4')):'–'?></dd></div>
            <div><dt>Address</dt><dd><?=esc_html(trim(implode(', ',array_filter([vf_meta($v,'address1'),vf_meta($v,'address2'),vf_meta($v,'city'),trim(vf_meta($v,'addr_state').' '.vf_meta($v,'zip')),vf_meta($v,'country')!=='US'?vf_meta($v,'country'):'']))))?:'–'?></dd></div>
            <div><dt>Phone</dt><dd><?=esc_html(vf_meta($v,'phone')?:'–')?></dd></div>
            <div><dt>Website</dt><dd><?=vf_meta($v,'website')?'<a href="'.esc_url(vf_meta($v,'website')).'" rel="noopener nofollow" target="_blank">'.esc_html(preg_replace('#^https?://#','',(string)vf_meta($v,'website'))).'</a>':'–'?></dd></div>
            <div><dt>Remittance email</dt><dd><?=esc_html(vf_meta($v,'remit_email')?:'–')?></dd></div>
            <div><dt>Bank</dt><dd><?=vf_meta($v,'bank_name')?esc_html(vf_meta($v,'bank_name')):'–'?><?=vf_meta($v,'routing')?' <small class="muted">routing '.esc_html(vf_meta($v,'routing')).' '.(vf_routing_ok((string)vf_meta($v,'routing'))?'✓':'').'</small>':''?><?=vf_meta($v,'acct_last4')?' · account ••••'.esc_html(vf_meta($v,'acct_last4')):''?></dd></div>
            <div><dt>Payment terms</dt><dd><?=esc_html(VF_TERMS[vf_meta($v,'terms')]??'–')?><?=vf_meta($v,'track1099')?' · <span class="tag">1099</span>':''?></dd></div>
        </dl>
        <p class="small muted"><?=vft_icon('lock',13)?>Only the last four digits of the taxpayer ID and account are stored. The full numbers are on the W-9 and bank letter.</p>
        <?php if($can_edit):?>
        <details class="edit-vendor"<?=$err==='vendor_update'?' open':''?>>
            <summary class="btn sm ghost"><?=vft_icon('pencil',15)?>Edit contact and terms</summary>
            <form method="post" class="stack-form">
                <?php vft_nonce('vendor_update'); vft_error('vendor_update')?>
                <input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
                <div class="two">
                    <label>Company name<input name="company" value="<?=esc_attr(vf_old('company',vf_name($v->ID)))?>" required maxlength="100"></label>
                    <label>Category<select name="category"><option value="">None</option><?php foreach((array)vf_oset($org,'categories',[]) as $c):?><option <?=selected(vf_old('category',(string)vf_meta($v,'category')),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
                </div>
                <div class="two">
                    <label>Contact's name<input name="contact_name" value="<?=esc_attr(vf_old('contact_name',(string)vf_meta($v,'contact_name')))?>" required maxlength="80"></label>
                    <label>Contact's email<input type="email" name="contact_email" value="<?=esc_attr(vf_old('contact_email',(string)vf_meta($v,'contact_email')))?>" required></label>
                </div>
                <div class="two">
                    <label>Finish by<input type="date" name="due_date" value="<?=esc_attr(vf_old('due_date',(string)vf_meta($v,'due')))?>"></label>
                    <?php if(vf_can('vendor.edit')):?>
                    <label>Payment terms<select name="pay_terms"><?php foreach(VF_TERMS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(vf_old('pay_terms',(string)vf_meta($v,'terms')),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <?php endif?>
                </div>
                <?php if(vf_can('vendor.edit')):?><label class="check"><input type="checkbox" name="track1099" value="1" <?=checked((bool)vf_meta($v,'track1099'))?>> Track payments for a 1099</label><?php endif?>
                <button class="btn sm primary" type="submit">Save</button>
            </form>
        </details>
        <?php endif?>
    </section>

    <section class="card" id="activity" data-reveal>
        <div class="card-head"><h2>Activity and notes</h2></div>
        <form method="post" class="note-form">
            <?php vft_nonce('vendor_note'); vft_error('vendor_note')?>
            <input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
            <label class="grow"><span class="sr">Add a note for your team</span><textarea name="note_text" rows="2" maxlength="1000" placeholder="Add a note for your team. Vendors never see these."></textarea></label>
            <button class="btn sm ghost" type="submit">Add note</button>
        </form>
        <ol class="timeline-list">
            <?php foreach(vf_events($v) as $e):?>
            <li class="<?=!empty($e['note'])?'is-note':''?>"><span class="tl-dot"></span><p><?php if(!empty($e['note'])):?><b><?=esc_html($who($e))?>:</b> <?php endif?><?=esc_html($e['text'])?></p><time><?=esc_html(mysql2date('M j, g:i a',$e['t']))?></time></li>
            <?php endforeach?>
        </ol>
    </section>
</div>

<aside class="v-side">
    <section class="card decide" id="decide" data-reveal>
        <h2 class="card-h"><?=vft_icon('stamp',19)?>Decision</h2>
        <?php vft_error('vendor_decide')?>
        <?php if(in_array($state,['submitted','changes','started'],true)):
            $approver=vf_can_approve($v);?>
            <div class="steps-done">
                <p class="<?=$p['profile']?'ok':''?>"><?=vft_icon($p['profile']?'circle-check':'circle-dashed',16)?>Company and bank details</p>
                <p class="<?=$p['all_approved']?'ok':''?>"><?=vft_icon($p['all_approved']?'circle-check':'circle-dashed',16)?><?=(int)$p['approved']?> of <?=(int)$p['need']?> required documents approved</p>
                <p class="<?=$state==='submitted'?'ok':''?>"><?=vft_icon($state==='submitted'?'circle-check':'circle-dashed',16)?>Sent for review by the vendor</p>
            </div>
            <?php if(vf_can('vendor.approve')):?>
            <form method="post">
                <?php vft_nonce('vendor_decide')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="decision" value="approve">
                <label>Note <span class="opt">Optional, emailed to the vendor</span><textarea name="decision_note" rows="2" maxlength="800"></textarea></label>
                <button class="btn wax wide" type="submit" <?=!$approver || !$p['all_approved']?'disabled':''?>><?=vft_icon('stamp',17)?>Approve vendor</button>
                <?php if(!$approver):?><p class="small muted two-person"><?=vft_icon('users',14)?>You invited this vendor, so a teammate gives the final approval.</p>
                <?php elseif(!$p['all_approved']):?><p class="small muted">Approve every required document first.</p><?php endif?>
            </form>
            <?php endif?>
            <?php if($can_review):?>
            <details class="decide-more"<?=$err==='vendor_decide' && vf_old('decision')==='changes'?' open':''?>><summary>Ask for changes</summary>
                <form method="post">
                    <?php vft_nonce('vendor_decide')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="decision" value="changes">
                    <label>Message to the vendor<textarea name="decision_note" rows="3" maxlength="800" required placeholder="<?=esc_attr('For example: please upload a certificate that lists '.vf_name($org).' as certificate holder.')?>"><?=esc_textarea(vf_old('decision')==='changes'?vf_old_text('decision_note'):'')?></textarea></label>
                    <button class="btn sm primary" type="submit"><?=vft_icon('send',15)?>Send to the vendor</button>
                </form>
            </details>
            <?php endif?>
            <?php if(vf_can('vendor.approve')):?>
            <details class="decide-more"<?=$err==='vendor_decide' && vf_old('decision')==='reject'?' open':''?>><summary>Reject</summary>
                <form method="post">
                    <?php vft_nonce('vendor_decide')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="decision" value="reject">
                    <label>Reason, kept on the record<textarea name="decision_note" rows="2" maxlength="800" required></textarea></label>
                    <label class="check"><input type="checkbox" name="tell" value="1"> Email the vendor this reason</label>
                    <button class="btn sm ghost danger" type="submit">Reject vendor</button>
                </form>
            </details>
            <?php endif?>
        <?php elseif($state==='invited'):?>
            <p class="muted small">Waiting for <?=esc_html(vf_meta($v,'contact_name'))?> to open the portal. Sent <?=esc_html(vf_ago((string)vf_meta($v,'invited_at')?:$v->post_date))?>.</p>
        <?php elseif($state==='approved'):
            $dec=get_userdata((int)vf_meta($v,'decided_by'));?>
            <div class="approved-badge"><span class="p-seal"><?=vft_icon('stamp',26)?></span><p><b>Approved</b><small><?=esc_html(mysql2date('M j, Y',(string)vf_meta($v,'approved_at')))?><?=$dec?' by '.esc_html($dec->display_name):''?></small></p></div>
            <?php if(vf_can('vendor.approve')):?>
            <details class="decide-more"><summary>Reopen the setup</summary>
                <form method="post">
                    <?php vft_nonce('vendor_decide')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="decision" value="reopen">
                    <p class="small muted">The vendor can edit their details again, for example to change bank accounts, and will need approving again.</p>
                    <label>Why <span class="opt">Optional</span><textarea name="decision_note" rows="2" maxlength="800"></textarea></label>
                    <button class="btn sm ghost" type="submit">Reopen</button>
                </form>
            </details>
            <?php endif?>
        <?php elseif($state==='rejected'):?>
            <p class="muted small">Rejected. The vendor can't change anything in the portal.</p>
            <?php if(vf_can('vendor.approve')):?>
            <form method="post"><?php vft_nonce('vendor_decide')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>"><input type="hidden" name="decision" value="reopen"><button class="btn sm ghost" type="submit">Reopen</button></form>
            <?php endif?>
        <?php else:?>
            <p class="muted small">Restore the vendor to make a decision.</p>
        <?php endif?>
    </section>

    <section class="card" data-reveal style="--d:.05s">
        <h2 class="card-h"><?=vft_icon('calendar-check',19)?>Kickoff call</h2>
        <?php if($booking): $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$booking['date'].' '.$booking['time'],wp_timezone());?>
            <div class="kick-booked sm"><span class="kb-date"><small><?=esc_html($when->format('M'))?></small><b><?=esc_html($when->format('j'))?></b><small><?=esc_html($when->format('D'))?></small></span><div><b><?=esc_html($when->format('g:i a'))?></b><p class="muted small"><?=(int)$booking['len']?> minutes with <?=esc_html(vf_meta($v,'contact_name'))?></p></div></div>
        <?php elseif(!vf_limit($org,'kickoff')):?><p class="muted small">Kickoff calls come with Growth and Scale.</p>
        <?php elseif(!vf_oset($org,'kick_on',1)):?><p class="muted small">Kickoff calls are turned off in Settings.</p>
        <?php else:?><p class="muted small">Not booked. The vendor can pick a time in their portal.</p><?php endif?>
    </section>

    <?php if(vf_can('vendor.delete') || vf_can('vendor.edit')):?>
    <section class="card danger-zone" data-reveal style="--d:.1s">
        <h2 class="card-h"><?=vft_icon('settings-2',19)?>Manage</h2>
        <?php foreach(['vendor_archive','vendor_relink','vendor_delete'] as $a)vft_error($a)?>
        <?php if(vf_can('vendor.edit') && $state!=='archived'):?>
        <form method="post" class="mg-row" data-confirm="Make a new portal link? The current link stops working straight away.">
            <?php vft_nonce('vendor_relink')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
            <label class="check small"><input type="checkbox" name="send" value="1" checked> Email it to the vendor</label>
            <button class="btn sm ghost" type="submit"><?=vft_icon('refresh-cw',15)?>New portal link</button>
        </form>
        <?php endif?>
        <?php if(vf_can('vendor.delete')):?>
        <form method="post" class="mg-row">
            <?php vft_nonce('vendor_archive')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
            <span class="small muted"><?=$state==='archived'?'Bring this vendor back.':'Hide it and switch off the link. Documents are kept.'?></span>
            <button class="btn sm ghost" type="submit"><?=vft_icon($state==='archived'?'archive-restore':'archive',15)?><?=$state==='archived'?'Restore':'Archive'?></button>
        </form>
        <details class="decide-more"<?=$err==='vendor_delete'?' open':''?>><summary class="danger">Delete for good</summary>
            <form method="post">
                <?php vft_nonce('vendor_delete')?><input type="hidden" name="vendor_id" value="<?=(int)$v->ID?>">
                <p class="small muted">Deletes the vendor, every document and every file. This can't be undone.</p>
                <label>Type <b><?=esc_html(vf_name($v->ID))?></b> to confirm<input name="confirm_name" autocomplete="off" required></label>
                <button class="btn sm ghost danger" type="submit"><?=vft_icon('trash-2',15)?>Delete</button>
            </form>
        </details>
        <?php endif?>
    </section>
    <?php endif?>
</aside>
</div>
