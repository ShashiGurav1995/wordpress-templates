<?php defined('ABSPATH') || exit;
$ct=rf_conv_contact($conv);
$cname=rf_contact_name($ct);
$msgs=rf_msgs($conv);
$left=rf_window_left($conv);
$status=rf_status($conv);
$a=rf_assignee($conv);
$can_reply=rf_can_conv($conv,'reply');
$can_note=rf_can_conv($conv,'note');
$num=rf_number($org,rf_meta($conv,'number'));
$tpls=rf_approved_templates($org);
$opted=$ct && rf_meta($ct,'opted_out');
// Mark as read only when the viewer is the one who answers it, or nobody is assigned yet.
if(!$a || $a===$uid)rf_mark_seen($conv,$uid);
$replies=[];
foreach(rf_replies($org) as $k=>$r)$replies[]=['id'=>$k,'short'=>$r['short'],'title'=>$r['title'],'text'=>rf_fill_reply($r['text'],$conv,$uid)];
$resp=array_column(is_array(rf_meta($conv,'resp'))?rf_meta($conv,'resp'):[],'s');
$keep=array_filter(['view'=>rf_query('view'),'box'=>rf_query('box'),'q'=>rf_query('q')]);
$wcls=rft_window_class($left);
$mode=rf_old('mode','')==='template' || ($left<=0)?'template':'text';
$tab=isset($GLOBALS['rf_form']) && ($GLOBALS['rf_form']['action']??'')==='conv_note'?'note':($left>0?'reply':'template');
?>
<h1 class="sr">Conversation with <?=esc_html($cname)?></h1>
<div class="desk has-thread">
    <?php require __DIR__.'/list.php'?>
    <section class="thread" aria-label="Messages">
        <header class="th-head">
            <a class="th-back" href="<?=esc_url(rf_app_url('inbox',0,$keep))?>"><?=rft_icon('chevron-left',20)?><span class="sr">Back to the inbox</span></a>
            <?=rft_avatar($cname,40)?>
            <span class="th-who"><b><?=esc_html($cname)?></b><small><?=esc_html($ct?rf_phone_label(rf_meta($ct,'phone')):'')?><?=$num?' to '.esc_html($num['label']):''?></small></span>
            <span class="th-tags"><?=rft_inbox($org,(string)rf_meta($conv,'inbox'))?><?=rft_status($conv)?></span>
            <?php if(in_array($status,['open','pending'],true)):?>
            <span class="th-window w-<?=$wcls?>"><?=rft_ring($left,34,false)?><span><b><?=esc_html(rf_window_label($left))?></b><small>Reply window</small></span></span>
            <?php endif?>
        </header>
        <div class="th-msgs" data-thread>
            <?php $day='';foreach($msgs as $m):
                $d=rf_date_label(substr($m['t'],0,10),'l, F j');
                if($d!==$day){$day=$d;echo '<p class="th-day"><span>'.esc_html(substr($m['t'],0,10)===rf_today()?'Today':$d).'</span></p>';}
                $time=rf_clock($m['t']);
                if($m['dir']==='sys'):?>
                <p class="th-sys"><?=esc_html($m['text'])?><small><?=esc_html($time)?></small></p>
                <?php elseif($m['dir']==='note'):?>
                <div class="bub b-note"><p><?=preg_replace('/(@[\p{L}]+)/u','<b>$1</b>',esc_html($m['text']))?></p><span class="bub-meta"><?=rft_icon('lock-keyhole',12)?><?=esc_html(rf_first_name($m['by']))?>, internal note, <?=esc_html($time)?></span></div>
                <?php elseif($m['dir']==='in'):?>
                <?=rft_bubble($m['text'],'in',esc_html($time))?>
                <?php else:
                    $who=$m['dir']==='auto'?'Away reply':(($m['kind']??'')==='csat'?'Rating request':rf_first_name($m['by']));
                    $meta=($m['tpl']??''?'<span class="tpl-badge">'.rft_icon('file-badge',12).esc_html($m['tpl']).'</span>':'').esc_html($who.', '.$time).' '.rft_ticks($m['status']??'test');?>
                <?=rft_bubble($m['text'],'out',$meta,$m['dir']==='auto'?'b-auto':'')?>
                <?php endif?>
            <?php endforeach?>
            <span id="thread-end"></span>
        </div>
        <div class="composer" id="composer">
            <?php if(!$can_reply && !$can_note):?>
                <p class="comp-note"><?=rft_icon('eye',17)?>You can read this conversation.</p>
            <?php else:
                $why='';
                if(!$can_reply){
                    if(!rf_can('conv.reply'))$why='Your role reads conversations and leaves notes. It doesn\'t message customers.';
                    elseif($status==='spam')$why='This conversation is marked as spam.';
                    elseif($ct && rf_meta($ct,'blocked'))$why=$cname.' is blocked.';
                    elseif($a)$why='Assigned to '.rf_member_name($a).'. Leave a note, or ask a supervisor to reassign it.';
                }?>
            <div class="comp-tabs" role="tablist" aria-label="Write">
                <?php if($can_reply && $left>0):?><button type="button" role="tab" data-ctab="reply" aria-selected="<?=$tab==='reply'?'true':'false'?>"><?=rft_icon('message-circle-reply',16)?>Reply</button><?php endif?>
                <?php if($can_reply):?><button type="button" role="tab" data-ctab="template" aria-selected="<?=$tab==='template'?'true':'false'?>"><?=rft_icon('file-badge',16)?>Template</button><?php endif?>
                <?php if($can_note):?><button type="button" role="tab" data-ctab="note" aria-selected="<?=$tab==='note' || !$can_reply?'true':'false'?>"><?=rft_icon('at-sign',16)?>Internal note</button><?php endif?>
            </div>
            <?php rft_error('conv_reply')?>
            <?php if($why):?><p class="comp-note"><?=rft_icon('info',17)?><?=esc_html($why)?></p><?php endif?>
            <?php if($can_reply && $left>0):?>
            <form method="post" class="comp-panel" data-cpanel="reply" <?=$tab!=='reply'?'data-hide':''?>>
                <?php rft_nonce('conv_reply')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>"><input type="hidden" name="mode" value="text"><input type="hidden" name="qr" value="" data-qr-id>
                <label class="sr" for="reply-text">Reply to <?=esc_html($cname)?></label>
                <div class="qr-wrap">
                    <textarea id="reply-text" name="message" rows="3" maxlength="4096" placeholder="Write a reply. Type / for quick replies." data-reply><?=esc_textarea(rf_old('mode')==='text'?rf_old_text('message'):'')?></textarea>
                    <ul class="qr-menu" role="listbox" aria-label="Quick replies" data-qr-menu hidden></ul>
                    <script type="application/json" data-qr-data><?=wp_json_encode($replies,JSON_HEX_TAG|JSON_HEX_AMP)?></script>
                </div>
                <div class="comp-bar">
                    <details class="qr-pick"><summary><?=rft_icon('message-circle-reply',16)?>Quick replies</summary>
                        <div class="qr-pick-list"><?php foreach($replies as $r):?><button type="button" data-qr-insert="<?=esc_attr($r['id'])?>"><b><?=esc_html($r['short'])?></b><span><?=esc_html($r['title'])?></span></button><?php endforeach?><?php if(!$replies):?><p>No quick replies yet.</p><?php endif?></div>
                    </details>
                    <span class="comp-count" data-count></span>
                    <span class="comp-send">
                        <button class="btn ghost small" name="intent" value="resolve" type="submit">Send and resolve</button>
                        <button class="btn ghost small" name="intent" value="pending" type="submit">Send and wait</button>
                        <button class="btn primary" name="intent" value="send" type="submit"><?=rft_icon('send-horizontal',17)?>Send</button>
                    </span>
                </div>
            </form>
            <?php endif?>
            <?php if($can_reply):?>
            <form method="post" class="comp-panel" data-cpanel="template" <?=$tab!=='template'?'data-hide':''?>>
                <?php rft_nonce('conv_reply')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>"><input type="hidden" name="mode" value="template">
                <?php if($left<=0):?><p class="comp-closed"><?=rft_icon('lock-keyhole',17)?><span><b>The 24-hour window is closed.</b> <?=esc_html($cname)?> last wrote <?=esc_html(rf_ago((string)rf_meta($conv,'last_in'))?:'never')?>. Send an approved template; the window opens again when they reply.</span></p><?php endif?>
                <?php if(!$tpls):?>
                    <p class="comp-note"><?=rft_icon('file-badge',17)?>No approved templates yet. <?php if(rf_can('replies.edit')):?><a href="<?=esc_url(rf_app_url('replies',0,['tab'=>'templates']))?>">Write one</a><?php endif?></p>
                <?php else:?>
                <fieldset class="tpl-pick"><legend class="sr">Template</legend>
                    <?php $first=true;foreach($tpls as $tid=>$t): $n=rf_template_vars($t['body']);$blocked=$t['category']==='marketing' && $opted;?>
                    <label class="tpl-opt<?=$blocked?' blocked':''?>"><input type="radio" name="template" value="<?=esc_attr($tid)?>" <?=checked(rf_old('template',$first && !$blocked?$tid:''),$tid,false)?> <?=$blocked?'disabled':''?> data-tpl-radio>
                        <span><b><?=esc_html($t['name'])?></b><small><?=esc_html(ucfirst($t['category']))?><?=$blocked?', blocked: '.esc_html($cname).' opted out of marketing':''?></small><span class="tpl-body"><?=esc_html($t['body'])?></span></span></label>
                    <?php if($n && !$blocked):?>
                    <div class="tpl-vars" data-tpl-vars="<?=esc_attr($tid)?>">
                        <?php for($i=1;$i<=$n;$i++):
                            $guess=$i===1 && $ct?strtok(rf_name($ct->ID),' '):($i===2 && str_contains($t['body'],"it's {{2}}")?rf_first_name($uid):'');?>
                        <label><span>{{<?=$i?>}} <small><?=esc_html($t['samples'][$i-1]??'')?></small></span><input name="tvars[<?=esc_attr($tid)?>][]" value="<?=esc_attr($guess)?>" maxlength="200"></label>
                        <?php endfor?>
                    </div>
                    <?php endif;$first=$first && $blocked;endforeach?>
                </fieldset>
                <div class="comp-bar"><span class="comp-count"></span><span class="comp-send">
                    <button class="btn ghost small" name="intent" value="pending" type="submit">Send and wait</button>
                    <button class="btn primary" name="intent" value="send" type="submit"><?=rft_icon('send-horizontal',17)?>Send template</button></span></div>
                <?php endif?>
            </form>
            <?php endif?>
            <?php if($can_note):?>
            <form method="post" class="comp-panel note" data-cpanel="note" <?=$tab!=='note' && $can_reply?'data-hide':''?>>
                <?php rft_nonce('conv_note')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <?php rft_error('conv_note')?>
                <label class="sr" for="note-text">Internal note</label>
                <textarea id="note-text" name="note" rows="2" maxlength="2000" placeholder="Only your team sees this. @mention someone to tell them, such as @<?=esc_attr(rf_first_name($uid))?>."><?=esc_textarea(rf_old_text('note'))?></textarea>
                <div class="comp-bar"><span class="comp-count"><?=rft_icon('lock-keyhole',14)?>Not sent to the customer</span><span class="comp-send"><button class="btn note-btn" type="submit"><?=rft_icon('at-sign',17)?>Add note</button></span></div>
            </form>
            <?php endif?>
            <?php endif?>
        </div>
    </section>
    <aside class="th-side" aria-label="Details">
        <?php rft_error('conv_side')?>
        <section class="side-card">
            <h2 class="h-small">Assigned to</h2>
            <?php if($a):?><p class="who-line"><?=rft_avatar(rf_member_name($a),30)?><b><?=esc_html(rf_member_name($a))?><?=$a===$uid?' (you)':''?></b></p>
            <?php else:?><p class="who-line muted"><?=rft_icon('user-round',20)?>Nobody yet</p><?php endif?>
            <?php if(rf_can_conv($conv,'take')):?>
            <form method="post"><?php rft_nonce('conv_take')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>"><button class="btn primary wide" type="submit"><?=rft_icon('user-round-plus',17)?>Take it</button></form>
            <?php endif?>
            <?php if(rf_can_conv($conv,'assign')):?>
            <form method="post" class="inline-form"><?php rft_nonce('conv_assign')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <label class="sr" for="assignee">Assign to</label>
                <select id="assignee" name="assignee" data-autosubmit><option value="0">Unassigned</option><?php foreach(rf_agents($org) as $m):?><option value="<?=$m->ID?>" <?=selected($a,$m->ID,false)?>><?=esc_html($m->display_name.(rf_away($m->ID)?' (away)':''))?></option><?php endforeach?></select>
                <button class="btn ghost small no-js-only" type="submit">Assign</button>
            </form>
            <?php endif?>
        </section>
        <?php if(rf_can_conv($conv,'status')):?>
        <section class="side-card">
            <h2 class="h-small">Status</h2>
            <form method="post" class="status-row"><?php rft_nonce('conv_status')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <?php foreach(['open'=>'Open','pending'=>'Waiting','resolved'=>'Resolve'] as $k=>$l):?><button class="seg<?=$status===$k?' on':''?>" name="status" value="<?=$k?>" type="submit" <?=$status===$k?'aria-pressed="true" disabled':'aria-pressed="false"'?>><?=esc_html($l)?></button><?php endforeach?>
            </form>
            <?php if($status!=='resolved' && rf_limit($org,'csat') && rf_oset($org,'csat_on',1)):?><p class="sub small"><?=$left>0?'Resolving asks the customer for a rating.':'The window is closed, so resolving won\'t ask for a rating.'?></p><?php endif?>
        </section>
        <?php endif?>
        <section class="side-card">
            <h2 class="h-small">Details</h2>
            <?php if(rf_can_conv($conv,'status')):?>
            <form method="post" class="form tight"><?php rft_nonce('conv_details')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <label>Inbox<select name="inbox" <?=rf_can_conv($conv,'assign')?'':'disabled'?>><?php foreach(rf_inboxes($org) as $n=>$b):?><option value="<?=esc_attr($n)?>" <?=selected((string)rf_meta($conv,'inbox'),$n,false)?>><?=esc_html($n)?></option><?php endforeach?></select></label>
                <?php if(!rf_can_conv($conv,'assign')):?><input type="hidden" name="inbox" value="<?=esc_attr((string)rf_meta($conv,'inbox'))?>"><?php endif?>
                <label>Priority<select name="priority"><?php foreach(RF_PRIORITIES as $k=>$l):?><option value="<?=$k?>" <?=selected(rf_priority($conv),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                <label><span>Tags <small>Comma separated</small></span><input name="tags" value="<?=esc_attr((string)rf_meta($conv,'tags'))?>" maxlength="160"></label>
                <button class="btn ghost small" type="submit">Save details</button>
            </form>
            <?php else:?>
            <dl class="dl"><dt>Inbox</dt><dd><?=esc_html(rf_meta($conv,'inbox'))?></dd><dt>Priority</dt><dd><?=esc_html(RF_PRIORITIES[rf_priority($conv)])?></dd><?php if(rf_meta($conv,'tags')):?><dt>Tags</dt><dd><?=esc_html(rf_meta($conv,'tags'))?></dd><?php endif?></dl>
            <?php endif?>
        </section>
        <section class="side-card">
            <h2 class="h-small">Contact</h2>
            <p class="who-line"><?=rft_avatar($cname,30)?><a href="<?=esc_url(rf_app_url('contact',$ct->ID))?>"><?=esc_html($cname)?></a></p>
            <dl class="dl">
                <dt>Phone</dt><dd><?=esc_html(rf_phone_label(rf_meta($ct,'phone')))?></dd>
                <?php if(rf_meta($ct,'email')):?><dt>Email</dt><dd><?=esc_html(rf_meta($ct,'email'))?></dd><?php endif?>
                <?php if(rf_meta($ct,'tags')):?><dt>Tags</dt><dd><?=esc_html(rf_meta($ct,'tags'))?></dd><?php endif?>
                <dt>Marketing</dt><dd><?=$opted?'<span class="chip st-spam">Opted out</span>':'Can receive'?></dd>
            </dl>
            <?php if(rf_meta($ct,'notes')):?><p class="contact-note"><?=esc_html(rf_meta($ct,'notes'))?></p><?php endif?>
        </section>
        <section class="side-card">
            <h2 class="h-small">This conversation</h2>
            <dl class="dl">
                <dt>Opened</dt><dd><?=esc_html(rf_clock((string)rf_meta($conv,'opened_at')))?></dd>
                <dt>First replies</dt><dd><?=$resp?esc_html(rf_duration(rf_median($resp))).' median':'None yet'?></dd>
                <?php if(rf_waiting($conv)):?><dt>Waiting</dt><dd><span class="wait <?=esc_attr(rf_sla_state($conv))?>"><?=esc_html(rf_duration(rf_waiting($conv)))?></span></dd><?php endif?>
                <?php if(rf_meta($conv,'csat')):?><dt>Rating</dt><dd class="stars" aria-label="<?=(int)rf_meta($conv,'csat')?> out of 5"><?=str_repeat('★',(int)rf_meta($conv,'csat'))?><span><?=str_repeat('★',5-(int)rf_meta($conv,'csat'))?></span></dd><?php endif?>
            </dl>
        </section>
        <?php if(rf_can('inboxes.edit') && $ct && !rf_meta($ct,'blocked')):?>
        <section class="side-card sim">
            <h2 class="h-small"><?=rft_icon('smartphone',15)?>Test mode: reply as the customer</h2>
            <form method="post" class="form tight"><?php rft_nonce('conv_sim')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <?php rft_error('conv_sim')?>
                <label class="sr" for="sim-text">Customer's message</label>
                <textarea id="sim-text" name="sim_text" rows="2" maxlength="1000" placeholder="Write what <?=esc_attr(strtok($cname,' '))?> sends"></textarea>
                <button class="btn ghost small" type="submit">Receive it</button>
            </form>
        </section>
        <?php endif?>
        <?php if(rf_can_conv($conv,'delete')):?>
        <details class="side-card danger">
            <summary class="h-small">Spam and delete</summary>
            <form method="post"><?php rft_nonce('conv_spam')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>"><button class="btn ghost small" type="submit"><?=rft_icon('ban',15)?><?=$status==='spam'?'Not spam':'Mark as spam'?></button></form>
            <form method="post" class="form tight"><?php rft_nonce('conv_delete')?><input type="hidden" name="conv_id" value="<?=$conv->ID?>">
                <label><span>Type DELETE to remove every message</span><input name="confirm" autocomplete="off"></label>
                <button class="btn danger-ghost small" type="submit"><?=rft_icon('trash-2',15)?>Delete conversation</button>
            </form>
        </details>
        <?php endif?>
    </aside>
</div>
