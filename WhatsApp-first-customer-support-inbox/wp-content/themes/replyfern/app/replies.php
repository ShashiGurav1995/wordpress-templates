<?php defined('ABSPATH') || exit;
$tab=rf_query('tab')==='templates' || in_array($GLOBALS['rf_form']['action']??'',['tpl_save'],true)?'templates':'replies';
$replies=rf_replies($org);
$tpls=rf_templates($org);
$edit=rf_can('replies.edit');
$er=rf_query('edit');
$editing=isset($replies[$er])?$replies[$er]:null;
$et=rf_query('tpl');
$etpl=isset($tpls[$et]) && $tpls[$et]['status']!=='pending'?$tpls[$et]:null;
?>
<header class="app-head">
    <div><h1 class="h-app">Quick replies and templates</h1><p class="sub">Quick replies are for the 24-hour window: type <kbd>/</kbd> in a reply. Templates are approved by WhatsApp and are the only messages you can send after the window closes.</p></div>
</header>
<div class="seg-tabs" role="tablist">
    <a role="tab" aria-selected="<?=$tab==='replies'?'true':'false'?>" href="<?=esc_url(rf_app_url('replies'))?>"><?=rft_icon('message-circle-reply',17)?>Quick replies <em><?=count($replies)?></em></a>
    <a role="tab" aria-selected="<?=$tab==='templates'?'true':'false'?>" href="<?=esc_url(rf_app_url('replies',0,['tab'=>'templates']))?>"><?=rft_icon('file-badge',17)?>Templates <em><?=count($tpls)?></em></a>
</div>
<?php if($tab==='replies'):?>
<div class="split wide-first">
    <section class="card">
        <?php if(!$replies):?><p class="empty-line">No quick replies yet.</p><?php else:?>
        <ul class="qr-list">
            <?php foreach($replies as $k=>$r):?>
            <li>
                <div class="qr-top"><code><?=esc_html($r['short'])?></code><b><?=esc_html($r['title'])?></b><small><?=(int)($r['uses']??0)?> uses</small>
                <?php if($edit):?><a class="icon-btn" href="<?=esc_url(rf_app_url('replies',0,['edit'=>$k]))?>" aria-label="Edit <?=esc_attr($r['title'])?>"><?=rft_icon('pencil',16)?></a>
                <form method="post" data-confirm="Delete the quick reply <?=esc_attr($r['short'])?>?"><?php rft_nonce('reply_delete')?><input type="hidden" name="reply_id" value="<?=esc_attr($k)?>"><button class="icon-btn" type="submit" aria-label="Delete <?=esc_attr($r['title'])?>"><?=rft_icon('trash-2',16)?></button></form><?php endif?></div>
                <p><?=esc_html($r['text'])?></p>
            </li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <?php if(rf_limit($org,'replies')):?><p class="sub small"><?=count($replies)?> of <?=rf_limit($org,'replies')?> on Starter.</p><?php endif?>
    </section>
    <?php if($edit):?>
    <section class="card" id="reply-form">
        <h2 class="h-card"><?=$editing?'Edit quick reply':'New quick reply'?></h2>
        <form method="post" class="form" data-preview-form>
            <?php rft_nonce('reply_save')?><?php rft_error('reply_save')?><input type="hidden" name="reply_id" value="<?=esc_attr($editing?$er:rf_old('reply_id'))?>">
            <label><span>Shortcut <small>What you type after /</small></span><input name="short" required maxlength="21" placeholder="/prices" value="<?=esc_attr(rf_old('short',$editing['short']??''))?>"></label>
            <label>Name<input name="reply_title" required maxlength="60" placeholder="Price list" value="<?=esc_attr(rf_old('reply_title',$editing['title']??''))?>"></label>
            <label><span>Reply <small>{name}, {agent} and {business} fill themselves in</small></span><textarea name="reply_text" rows="5" required maxlength="1500" data-preview-src><?=esc_textarea(rf_old_text('reply_text',$editing['text']??''))?></textarea></label>
            <div class="preview-phone" aria-live="polite"><p class="sub small">Preview</p><div class="bub b-out"><p data-preview data-name="Ana" data-agent="<?=esc_attr(rf_first_name($uid))?>" data-business="<?=esc_attr(rf_name($org))?>"></p></div></div>
            <p class="actions"><button class="btn primary" type="submit">Save quick reply</button><?php if($editing):?> <a class="btn ghost" href="<?=esc_url(rf_app_url('replies'))?>">Cancel</a><?php endif?></p>
        </form>
    </section>
    <?php endif?>
</div>
<?php else:?>
<?php rft_error('tpl_save')?>
<div class="split wide-first">
    <section class="card">
        <?php if(!$tpls):?><p class="empty-line">No templates yet. Write one for appointment reminders or following up after the window closes.</p><?php else:?>
        <ul class="tpl-list">
            <?php foreach($tpls as $k=>$t):?>
            <li id="tpl-<?=esc_attr($k)?>">
                <div class="qr-top"><code><?=esc_html($t['name'])?></code><span class="chip tpl-<?=esc_attr($t['status'])?>"><?=esc_html(RF_TEMPLATE_STATES[$t['status']])?></span><small><?=esc_html(ucfirst($t['category']))?></small>
                <?php if($edit && $t['status']!=='pending'):?><a class="icon-btn" href="<?=esc_url(rf_app_url('replies',0,['tab'=>'templates','tpl'=>$k]).'#tpl-form')?>" aria-label="Edit <?=esc_attr($t['name'])?>"><?=rft_icon('pencil',16)?></a><?php endif?>
                <?php if($edit):?><form method="post" data-confirm="Delete the template <?=esc_attr($t['name'])?>?"><?php rft_nonce('tpl_delete')?><input type="hidden" name="tpl_id" value="<?=esc_attr($k)?>"><button class="icon-btn" type="submit" aria-label="Delete <?=esc_attr($t['name'])?>"><?=rft_icon('trash-2',16)?></button></form><?php endif?></div>
                <div class="bub b-out tpl-prev"><p><?=esc_html(rf_fill_template($t['body'],$t['samples']??[]))?></p></div>
                <?php if($t['status']==='rejected' && $t['note']):?><p class="tpl-note bad"><?=rft_icon('circle-x',15)?><?=esc_html($t['note'])?> Edit it and submit again.</p><?php endif?>
                <?php if($edit && in_array($t['status'],['draft','rejected'],true)):?>
                <form method="post"><?php rft_nonce('tpl_submit')?><input type="hidden" name="tpl_id" value="<?=esc_attr($k)?>"><button class="btn ghost small" type="submit"><?=rft_icon('send',15)?>Submit for approval</button></form>
                <?php endif?>
                <?php if($t['status']==='pending' && $t['note']==='test'):?>
                    <?php if(rf_can('inboxes.edit')):?>
                    <div class="test-decide"><p class="sub small"><?=rft_icon('plug',14)?>Test mode: no WhatsApp provider is connected, so decide it here.</p>
                        <form method="post" class="inline-form"><?php rft_nonce('tpl_decide')?><input type="hidden" name="tpl_id" value="<?=esc_attr($k)?>"><button class="btn primary small" name="decision" value="approve" type="submit">Approve</button></form>
                        <form method="post" class="inline-form"><?php rft_nonce('tpl_decide')?><input type="hidden" name="tpl_id" value="<?=esc_attr($k)?>"><label class="sr" for="why-<?=esc_attr($k)?>">Reason</label><input id="why-<?=esc_attr($k)?>" name="reason" placeholder="Reason for rejecting"><button class="btn ghost small" name="decision" value="reject" type="submit">Reject</button></form></div>
                    <?php else:?><p class="sub small">Waiting for an owner or supervisor to decide it in test mode.</p><?php endif?>
                <?php endif?>
            </li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <?php if(rf_limit($org,'templates')):?><p class="sub small"><?=count($tpls)?> of <?=rf_limit($org,'templates')?> on Starter.</p><?php endif?>
    </section>
    <?php if($edit):?>
    <section class="card" id="tpl-form">
        <h2 class="h-card"><?=$etpl?'Edit template':'New template'?></h2>
        <?php if($etpl && $etpl['status']==='approved'):?><p class="notice"><?=rft_icon('info',17)?><span>Saving changes makes this a draft again, and it needs approval before it can be sent.</span></p><?php endif?>
        <form method="post" class="form" data-tpl-form>
            <?php rft_nonce('tpl_save')?><input type="hidden" name="tpl_id" value="<?=esc_attr($etpl?$et:rf_old('tpl_id'))?>">
            <label><span>Name <small>Lowercase and underscores</small></span><input name="tpl_name" required maxlength="60" placeholder="appointment_reminder" value="<?=esc_attr(rf_old('tpl_name',$etpl['name']??''))?>"></label>
            <label>Category<select name="category"><?php foreach(RF_TEMPLATE_CATS as $k=>$l):?><option value="<?=$k?>" <?=selected(rf_old('category',$etpl['category']??'utility'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <label><span>Message <small>Use {{1}}, {{2}} for what changes each time</small></span><textarea name="body" rows="5" required maxlength="1024" data-tpl-body placeholder="Hi {{1}}, a reminder of your appointment on {{2}}. Reply here to change it."><?=esc_textarea(rf_old_text('body',$etpl['body']??''))?></textarea></label>
            <div class="tpl-samples" data-tpl-samples>
                <?php foreach(($etpl['samples']??['']) as $i=>$s):?><label><span>Example for {{<?=$i+1?>}}</span><input name="samples[]" value="<?=esc_attr($s)?>"></label><?php endforeach?>
            </div>
            <ul class="tpl-checks" data-tpl-checks aria-live="polite"></ul>
            <p class="sub small">WhatsApp reviews each template. Keep offers in Marketing, say who you are, and don't start or end with a placeholder.</p>
            <p class="actions"><button class="btn primary" type="submit">Save as draft</button><?php if($etpl):?> <a class="btn ghost" href="<?=esc_url(rf_app_url('replies',0,['tab'=>'templates']))?>">Cancel</a><?php endif?></p>
        </form>
    </section>
    <?php endif?>
</div>
<?php endif?>
