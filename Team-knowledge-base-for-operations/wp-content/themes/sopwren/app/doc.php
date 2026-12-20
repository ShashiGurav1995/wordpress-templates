<?php defined('ABSPATH') || exit;
$live=sw_live($doc);
$work=sw_work($doc);
$wstate=sw_work_state($doc);
$state=sw_state($doc);
$sp=(string)sw_meta($doc,'space');
$owner=(int)sw_meta($doc,'owner');
$by=(int)sw_meta($doc,'work_by');
$can_edit=sw_can_doc($doc,'edit');
$can_review=sw_can_doc($doc,'review');
$see_work=$work && ($by===$uid || sw_can('doc.edit') || sw_can('doc.review'));
$mode=(!$live || (sw_query('view')==='draft' && $see_work))?'draft':'live';
$old=null;
if($mode==='live' && ($vq=(int)sw_query('v')) && $vq!==sw_version($doc)){
    foreach(sw_versions($doc) as $x)if((int)$x['v']===$vq)$old=$x;
}
$c=$old?:($mode==='draft'?$work:$live);
$archived=(bool)sw_meta($doc,'archived');
$flags=sw_flags($doc);
$open_flags=array_filter($flags,fn($f)=>!empty($f['open']));
$reads=sw_reads_on($doc);
$needs=sw_needs_read($doc,$uid);
$acked=$reads && in_array($uid,sw_audience($doc),true) && sw_acked($doc,$uid);
if($mode==='live' && !$old && !sw_query('done'))sw_set($doc,'views',(int)sw_meta($doc,'views')+1);
$diff=$mode==='draft' && $live?swt_step_diff($live['steps'],$work['steps']):null;
$err_any=sw_error('doc_work').sw_error('doc_review').sw_error('doc_manage').sw_error('doc_share');
?>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(sw_app_url('docs'))?>">Library</a><?=swt_icon('chevron-right',14)?><a href="<?=esc_url(sw_app_url('docs',0,['space'=>$sp]))?>"><?=esc_html($sp)?></a></nav>

<article class="doc-wrap" style="--tab:<?=esc_attr(sw_space_color($org,$sp))?>">
<header class="doc-head">
    <span class="doc-tab"><?=swt_type_icon($doc,16)?><?=esc_html($sp)?></span>
    <h1 class="h-doc"><?=esc_html($c['title'])?></h1>
    <p class="doc-meta">
        <?=swt_state($doc)?><?=swt_work_chip($doc)?>
        <span><?=esc_html(SW_TYPES[sw_type($doc)][0])?></span>
        <?php if($live):?><span>Version <?=(int)($old?$old['v']:$live['v'])?></span><?php endif?>
        <span>Owner <?=esc_html(sw_member_name($owner))?></span>
        <?php if($live && !$archived):?><span class="<?=$state==='stale'?'late':''?>"><?=esc_html(sw_due_label($doc))?></span><?php endif?>
    </p>
    <div class="doc-actions">
        <?php if($can_edit && !$old):?><a class="btn primary small" href="<?=esc_url(sw_app_url('edit',$doc->ID))?>"><?=swt_icon('square-pen',17)?><?=$work?'Edit draft':($live?'Start version '.(sw_version($doc)+1):'Edit')?></a><?php endif?>
        <button class="btn ghost small" type="button" data-print><?=swt_icon('printer',17)?>Print</button>
        <?php if(sw_can('doc.create') && !$archived):?>
        <form method="post"><?php swt_nonce('doc_copy')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit"><?=swt_icon('copy',17)?>Copy</button></form>
        <?php endif?>
    </div>
</header>

<?php if($err_any):?><?php swt_error('doc_work');swt_error('doc_review');swt_error('doc_manage');swt_error('doc_share');?><?php endif?>

<?php if($archived):?>
<p class="banner muted"><?=swt_icon('archive',18)?><span>Archived <?=esc_html(sw_ago((string)sw_meta($doc,'archived')))?>. Nobody sees it in the library or on reading lists.</span></p>
<?php elseif($old):?>
<p class="banner"><?=swt_icon('history',18)?><span>You're reading version <?=(int)$old['v']?>, published <?=esc_html(sw_date_label($old['at'],'M j, Y'))?>. It was replaced by a later version.</span><a href="<?=esc_url(sw_app_url('doc',$doc->ID))?>">Read the current version</a></p>
<?php elseif($see_work && $live):?>
<div class="view-switch" role="group" aria-label="Which version">
    <a href="<?=esc_url(sw_app_url('doc',$doc->ID))?>" <?=$mode==='live'?'aria-current="page"':''?>>Current, version <?=sw_version($doc)?></a>
    <a href="<?=esc_url(sw_app_url('doc',$doc->ID,['view'=>'draft']))?>" <?=$mode==='draft'?'aria-current="page"':''?>>Changes for version <?=sw_version($doc)+1?> <span class="chip st-<?=esc_attr($wstate)?> soft"><?=esc_html(strtolower(SW_STATES[$wstate]))?></span></a>
</div>
<?php endif?>
<?php if($mode==='draft' && $wstate==='changes' && is_array($rn=sw_meta($doc,'review_note'))):?>
<p class="banner warn"><?=swt_icon('undo-2',18)?><span><b><?=esc_html(sw_member_name((int)$rn['by']))?> asked for changes:</b> "<?=esc_html($rn['text'])?>"</span></p>
<?php endif?>
<?php if($mode==='draft' && sw_meta($doc,'work_note')):?>
<p class="banner note"><?=swt_icon('sticky-note',18)?><span><b>What changed:</b> <?=esc_html(sw_meta($doc,'work_note'))?></span></p>
<?php endif?>

<div class="doc-grid">
    <div class="doc-body<?=sw_type($doc)==='checklist' && $mode==='live' && !$old?' is-checklist':''?>" id="doc-body">
        <?php if($diff && $work['title']!==$live['title']):?><p class="diff-title"><del><?=esc_html($live['title'])?></del> <ins><?=esc_html($work['title'])?></ins></p><?php endif?>
        <?php if($c['summary']):?><p class="doc-summary"><?=esc_html($c['summary'])?></p><?php endif?>
        <?php if($c['when']):?><p class="doc-when"><?=swt_icon('clock',18)?><span><b>When:</b> <?=esc_html($c['when'])?></span></p><?php endif?>
        <?php if($diff):?>
            <ol class="steps diff">
                <?php $n=0;foreach($diff as $s): if($s['op']!=='del')$n++;?>
                <li class="<?=esc_attr($s['op'])?><?=!empty($s['w'])?' warn':''?>" <?=$s['op']==='del'?'value="'.$n.'"':''?>>
                    <?php if($s['op']==='add'):?><span class="d-tag">Added</span><?php elseif($s['op']==='del'):?><span class="d-tag">Removed</span><?php endif?>
                    <?php if(!empty($s['w'])):?><span class="warn-tag"><?=swt_icon('triangle-alert',15)?>Warning</span><?php endif?>
                    <span class="step-t"><?=esc_html($s['t'])?></span>
                </li>
                <?php endforeach?>
            </ol>
        <?php elseif(sw_type($doc)==='checklist' && $mode==='live' && !$old && $c['steps']):?>
            <ol class="steps checklist" data-checklist>
                <?php foreach($c['steps'] as $i=>$s):?>
                <li<?=!empty($s['w'])?' class="warn"':''?>><label><input type="checkbox" data-tick><span class="tick-box" aria-hidden="true"><?=swt_icon('check',15)?></span><?php if(!empty($s['w'])):?><span class="warn-tag"><?=swt_icon('triangle-alert',15)?>Warning</span><?php endif?><span class="step-t"><?=esc_html($s['t'])?></span></label></li>
                <?php endforeach?>
            </ol>
            <p class="check-count" data-check-count aria-live="polite"></p>
        <?php else: swt_steps($c['steps']); endif?>
        <?php if(!$c['steps'] && !$c['summary']):?><p class="sub">This draft is empty. <?php if($can_edit):?><a href="<?=esc_url(sw_app_url('edit',$doc->ID))?>">Add the steps</a>.<?php endif?></p><?php endif?>
        <?php if(!empty($c['tags'])):?><p class="tags"><?php foreach(array_filter(array_map('trim',explode(',',$c['tags']))) as $t):?><a href="<?=esc_url(sw_app_url('docs',0,['q'=>$t]))?>">#<?=esc_html($t)?></a><?php endforeach?></p><?php endif?>
        <?php if($live && $mode==='live'):?>
        <p class="doc-sig"><?=swt_icon('badge-check',17)?>Version <?=(int)$c['v']?> written by <?=esc_html(sw_member_name((int)$c['by']))?><?=(int)$c['rev'] && (int)$c['rev']!==(int)$c['by']?', reviewed by '.esc_html(sw_member_name((int)$c['rev'])):''?>, published <?=esc_html(sw_date_label($c['at'],'M j, Y'))?>.<?=$c['note']?' '.esc_html($c['note']):''?></p>
        <?php endif?>
    </div>

    <aside class="doc-side">
        <?php if($needs && $mode==='live' && !$old):?>
        <section class="card sign-card" id="sign">
            <h2 class="h-card"><?=swt_icon('book-check',20)?>Read and sign</h2>
            <p><?=sw_acks($doc)[$uid]??null?'This document changed since you signed version '.(int)sw_acks($doc)[$uid]['v'].'. Read version '.sw_version($doc).' and sign again.':'This is required reading for you. Read it to the end, then sign.'?></p>
            <?php swt_error('doc_ack')?>
            <form method="post">
                <?php swt_nonce('doc_ack')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                <label class="check"><input type="checkbox" name="understood" value="1" required><span>I have read and understood version <?=sw_version($doc)?></span></label>
                <button class="btn primary wide" type="submit"><?=swt_icon('signature',18)?>Sign</button>
            </form>
        </section>
        <?php elseif($acked && $mode==='live'):?>
        <p class="signed-note"><?=swt_icon('circle-check',18)?>You signed version <?=(int)sw_acks($doc)[$uid]['v']?> on <?=esc_html(sw_date_label(sw_acks($doc)[$uid]['at'],'M j'))?>.</p>
        <?php endif?>

        <?php if($can_review):?>
        <section class="card review-card" id="review">
            <h2 class="h-card"><?=swt_icon('square-pen',20)?>Your review</h2>
            <p><?=esc_html(sw_member_name($by))?> sent <?=$live?'changes for version '.(sw_version($doc)+1):'the first version'?> <?=esc_html(sw_ago((string)sw_meta($doc,'submitted_at')))?>.<?php if($mode!=='draft'):?> <a href="<?=esc_url(sw_app_url('doc',$doc->ID,['view'=>'draft']))?>">Read the changes</a> first.<?php endif?></p>
            <form method="post">
                <?php wp_nonce_field('sw_form','sw_nonce',false)?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                <label><span>Note to the author</span><textarea name="review_note" rows="3" placeholder="Required when you ask for changes"><?=esc_textarea(sw_old_text('review_note'))?></textarea></label>
                <?php if(sw_reads_on($doc) && $live):?><label class="check"><input type="checkbox" name="reask" value="1" checked><span>Ask everyone to read and sign the new version</span></label><?php endif?>
                <div class="btn-row">
                    <button class="btn primary" type="submit" name="sw_action" value="doc_approve"><?=swt_icon('badge-check',18)?>Approve and publish</button>
                    <button class="btn ghost" type="submit" name="sw_action" value="doc_return"><?=swt_icon('undo-2',18)?>Ask for changes</button>
                </div>
            </form>
        </section>
        <?php endif?>

        <?php if($work && ($by===$uid || sw_can('doc.edit')) && !$archived):?>
        <section class="card">
            <h2 class="h-card"><?=swt_icon('pen-line',20)?><?=$live?'Version '.(sw_version($doc)+1):'Draft'?></h2>
            <p class="sub"><?=esc_html(SW_STATES[$wstate])?>, by <?=esc_html(sw_member_name($by))?>.<?php if($wstate==='review'):?> Waiting for <?=($r=(int)sw_meta($doc,'reviewer'))?esc_html(sw_member_name($r)):'a reviewer'?>.<?php endif?></p>
            <?php if(in_array($wstate,['draft','changes'],true) && $can_edit): $revs=array_filter(sw_members($org),fn($m)=>$m->ID!==$by && sw_can('doc.review',$m->ID));?>
            <form method="post" class="stack">
                <?php swt_nonce('doc_submit')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                <label><span>Reviewer</span><select name="reviewer"><option value="0">Space lead or any reviewer</option><?php foreach($revs as $m):?><option value="<?=$m->ID?>" <?=selected(sw_default_reviewer($org,$sp,$by),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
                <button class="btn primary wide" type="submit"><?=swt_icon('send-horizontal',18)?>Send for review</button>
            </form>
            <?php endif?>
            <div class="btn-row">
                <?php if($wstate==='review' && ($by===$uid || sw_can('doc.edit'))):?>
                <form method="post"><?php swt_nonce('doc_withdraw')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit">Pull back</button></form>
                <?php endif?>
                <?php if($wstate!=='review' || $by===$uid):?>
                <form method="post" data-confirm="<?=$live?'Discard these changes? The published version stays as it is.':'Delete this draft for good?'?>"><?php swt_nonce('doc_discard')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small danger" type="submit"><?=$live?'Discard changes':'Delete draft'?></button></form>
                <?php endif?>
            </div>
        </section>
        <?php endif?>

        <?php if($live && sw_can('doc.edit') && !$archived && !$work && ($state==='stale' || (($dd=sw_days_until((string)sw_meta($doc,'review_due')))!==null && $dd<=SW_DUE_SOON))):?>
        <section class="card due-card">
            <h2 class="h-card"><?=swt_icon('calendar-clock',20)?><?=$state==='stale'?'Review overdue':'Review coming up'?></h2>
            <p>Read it through. If nothing has changed, confirm it. Otherwise start a new version.</p>
            <form method="post"><?php swt_nonce('doc_confirm')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn primary wide" type="submit"><?=swt_icon('circle-check',18)?>Still correct</button></form>
        </section>
        <?php endif?>

        <?php if($reads && sw_can('reads.view') && $mode==='live' && !$old): $st=sw_read_stats($doc);?>
        <section class="card" id="reads">
            <header><h2 class="h-card"><?=swt_icon('users',20)?>Read report</h2><span class="sub"><?=$st['done']?> of <?=$st['total']?></span></header>
            <div class="meter big" role="img" aria-label="<?=$st['pct']?>% signed"><i style="width:<?=$st['pct']?>%"></i></div>
            <?php swt_error('doc_reads')?>
            <ul class="read-list">
                <?php $aud=sw_audience($doc);usort($aud,fn($a,$b)=>sw_acked($doc,$a)<=>sw_acked($doc,$b));foreach($aud as $r): $a=sw_acks($doc)[$r]??null;$ok=sw_acked($doc,$r);?>
                <li class="<?=$ok?'ok':''?>"><?=swt_avatar(sw_member_name($r),26)?><span><?=esc_html(sw_member_name($r))?><small><?=$ok?'Signed '.esc_html(sw_date_label($a['at'],'M j')):($a?'Signed version '.(int)$a['v'].' only':'Not signed')?></small></span><?=$ok?swt_icon('circle-check',18,'Signed'):swt_icon('clock',18,'Waiting')?></li>
                <?php endforeach?>
            </ul>
            <div class="btn-row">
                <?php if(sw_can('reads.assign') && $st['done']<$st['total'] && sw_limit($org,'remind')):?>
                <form method="post"><?php swt_nonce('doc_remind')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit"><?=swt_icon('bell',16)?>Remind</button></form>
                <?php endif?>
                <?php if(sw_limit($org,'csv')):?><a class="btn ghost small" href="<?=esc_url(sw_app_url('export',0,['doc'=>$doc->ID]))?>"><?=swt_icon('download',16)?>CSV</a><?php endif?>
            </div>
        </section>
        <?php endif?>

        <?php if($live && !$archived):?>
        <section class="card" id="flags">
            <header><h2 class="h-card"><?=swt_icon('flag',20)?>Out of date?</h2><?php if($open_flags):?><span class="chip st-flag"><?=count($open_flags)?> open</span><?php endif?></header>
            <?php swt_error('doc_flag')?>
            <?php foreach($flags as $i=>$f): if(empty($f['open']))continue;?>
            <div class="flag-item">
                <p><b><?=esc_html(sw_member_name((int)$f['uid']))?></b>, <?=esc_html(sw_ago($f['at']))?></p>
                <blockquote><?=esc_html($f['note'])?></blockquote>
                <?php if(sw_can('doc.edit')):?>
                <details class="mini"><summary>Close without changes</summary>
                    <form method="post" class="stack"><?php swt_nonce('flag_resolve')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><input type="hidden" name="flag" value="<?=$i?>">
                        <label><span>Reply</span><input name="resolve_note" placeholder="Why it's still right"></label><button class="btn ghost small" type="submit">Close flag</button></form>
                </details>
                <?php endif?>
            </div>
            <?php endforeach?>
            <?php if(!array_filter($open_flags,fn($f)=>(int)$f['uid']===$uid)):?>
            <details class="mini"<?=sw_error('doc_flag')?' open':''?>><summary><?=swt_icon('flag',16)?>Flag something out of date</summary>
                <form method="post" class="stack"><?php swt_nonce('doc_flag')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                    <label><span>What's wrong?</span><textarea name="flag_note" rows="3" required placeholder="For example: step 3 names the old supplier"><?=esc_textarea(sw_old_text('flag_note'))?></textarea></label>
                    <button class="btn ghost small" type="submit">Send to the owner</button></form>
            </details>
            <?php else:?><p class="sub">You flagged this. The owner will close it with a new version or a reply.</p><?php endif?>
        </section>
        <?php endif?>

        <?php if(sw_can('doc.archive') && $live && !$archived):?>
        <section class="card" id="share">
            <h2 class="h-card"><?=swt_icon('share-2',20)?>Share link</h2>
            <?php if(!sw_limit($org,'share')):?>
                <p class="sub">Share a document with temps and contractors who don't have an account. On the Business plan.</p>
            <?php elseif(sw_meta($doc,'share_on')):?>
                <p class="sub">Anyone with this link can read the current version.</p>
                <div class="copy-field"><input readonly value="<?=esc_attr(sw_share_url($doc))?>" aria-label="Share link" data-copy-src><button class="btn ghost small" type="button" data-copy><?=swt_icon('copy',16)?>Copy</button></div>
                <div class="btn-row">
                    <form method="post"><?php swt_nonce('doc_share')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><input type="hidden" name="relink" value="1"><button class="btn ghost small" type="submit">New link</button></form>
                    <form method="post"><?php swt_nonce('doc_unshare')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit">Turn off</button></form>
                </div>
            <?php else:?>
                <p class="sub">Give temps, contractors or customers a link to the current version. No account needed.</p>
                <form method="post"><?php swt_nonce('doc_share')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit"><?=swt_icon('link-2',16)?>Turn on the link</button></form>
            <?php endif?>
        </section>
        <?php endif?>

        <?php $vers=sw_versions($doc);if($live):?>
        <section class="card">
            <h2 class="h-card"><?=swt_icon('history',20)?>Versions</h2>
            <ol class="ver-list">
                <li class="<?=!$old?'on':''?>"><a href="<?=esc_url(sw_app_url('doc',$doc->ID))?>"><b>v<?=sw_version($doc)?></b><span>Current<small><?=esc_html(sw_date_label($live['at'],'M j, Y'))?></small></span></a></li>
                <?php foreach($vers as $x):?><li class="<?=$old && (int)$old['v']===(int)$x['v']?'on':''?>"><a href="<?=esc_url(sw_app_url('doc',$doc->ID,['v'=>(int)$x['v']]))?>"><b>v<?=(int)$x['v']?></b><span><?=esc_html($x['note']?:'First version')?><small><?=esc_html(sw_date_label($x['at'],'M j, Y'))?></small></span></a></li><?php endforeach?>
            </ol>
            <?php if(sw_limit($org,'history') && sw_version($doc)>sw_limit($org,'history')):?><p class="sub">Starter keeps the last <?=sw_limit($org,'history')?> versions.</p><?php endif?>
        </section>
        <?php endif?>

        <?php if(sw_can('doc.archive')):?>
        <section class="card quiet">
            <?php if(!$archived):?>
            <form method="post" data-confirm="Archive this document? It leaves the library and reading lists."><?php swt_nonce('doc_archive')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn ghost small" type="submit"><?=swt_icon('archive',16)?>Archive</button></form>
            <?php else:?>
            <form method="post"><?php swt_nonce('doc_restore')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>"><button class="btn primary small" type="submit"><?=swt_icon('archive-restore',16)?>Restore</button></form>
            <details class="mini"><summary>Delete for good</summary>
                <form method="post" class="stack"><?php swt_nonce('doc_delete')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
                    <label><span>Type the title to confirm</span><input name="confirm_title" autocomplete="off"></label><button class="btn ghost small danger" type="submit"><?=swt_icon('trash-2',16)?>Delete</button></form>
            </details>
            <?php endif?>
        </section>
        <?php endif?>
    </aside>
</div>

<section class="card activity" id="activity">
    <h2 class="h-card"><?=swt_icon('message-square-text',20)?>Activity</h2>
    <?php swt_error('doc_comment')?>
    <form method="post" class="comment-form">
        <?php swt_nonce('doc_comment')?><input type="hidden" name="doc_id" value="<?=$doc->ID?>">
        <label class="sr" for="comment">Comment</label>
        <textarea id="comment" name="comment" rows="2" placeholder="Ask a question or suggest a change"></textarea>
        <button class="btn ghost small" type="submit">Comment</button>
    </form>
    <ol class="timeline">
        <?php foreach(sw_events($doc) as $e):?>
        <li class="ev-<?=esc_attr($e['kind'])?>"><span class="dot" aria-hidden="true"></span><p><?php if($e['uid']):?><b><?=esc_html(sw_member_name($e['uid']))?></b> <?php endif?><?=$e['kind']==='note'?'<span class="quote">'.esc_html($e['text']).'</span>':esc_html($e['text'])?></p><time datetime="<?=esc_attr(get_gmt_from_date($e['t'],'c'))?>"><?=esc_html(sw_ago($e['t']))?></time></li>
        <?php endforeach?>
    </ol>
</section>
</article>
