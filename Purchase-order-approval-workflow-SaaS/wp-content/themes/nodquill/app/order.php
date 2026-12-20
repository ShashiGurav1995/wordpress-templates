<?php defined('ABSPATH') || exit;
$st=nq_status($po);
$vendor=(int)nq_meta($po,'vendor');
$lines=nq_lines($po);
$sub=nq_subtotal_of($lines);
$tax=(float)nq_meta($po,'tax');
$ship=(float)nq_meta($po,'shipping');
$total=nq_total($po);
$chain=nq_chain($po);
$cur=nq_current_step($po);
$dept=(string)nq_meta($po,'dept');
$req=(int)nq_meta($po,'requester');
$can_edit=nq_can_po($po,'po.edit') && in_array($st,['draft','changes'],true);
$can_act=nq_can_act($po,$uid);
$can_recv=nq_can_po($po,'po.receive') && in_array($st,['issued','partial','approved'],true);
$can_bill=nq_can('po.receive') && in_array($st,['issued','partial','received'],true);
$ack=nq_meta($po,'ack');
$match=nq_match($po);
$qty=fn($n)=>rtrim(rtrim(number_format((float)$n,2),'0'),'.');
$stamp=in_array($st,NQ_COMMITTED,true);
?>
<header class="app-head">
    <div>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(nq_app_url('orders'))?>">Purchase orders</a><?=nqt_icon('chevron-right',14)?><span><?=esc_html(nq_number($po))?></span></nav>
        <h1 class="h-app"><?=esc_html(nq_name($po->ID))?></h1>
        <p class="sub"><?=nqt_status($po)?> Raised by <?=esc_html(nq_member_name($req))?> <?=esc_html(nq_ago((string)nq_meta($po,'created')?:$po->post_date))?></p>
    </div>
    <div class="head-actions">
        <?php if($can_edit):?><a class="btn ghost" href="<?=esc_url(nq_app_url('edit',$po->ID))?>"><?=nqt_icon('pencil',17)?>Edit</a><?php endif?>
        <?php if(nq_can('po.create')):?><form method="post"><?php nqt_nonce('po_copy')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn ghost" type="submit"><?=nqt_icon('copy',17)?>Copy</button></form><?php endif?>
    </div>
</header>
<?php nqt_error('po_copy')?>

<div class="order-grid">
    <div class="order-main">
        <?php if($st==='changes' && nq_meta($po,'return_note')):?><p class="notice warn"><?=nqt_icon('undo-2',18)?><span><b>Changes requested:</b> <?=esc_html(nq_meta($po,'return_note'))?></span></p><?php endif?>
        <?php if($st==='rejected'):?><p class="notice bad"><?=nqt_icon('ban',18)?><span><b>Rejected:</b> <?=esc_html(nq_meta($po,'return_note'))?></span></p><?php endif?>
        <?php if($st==='cancelled'):?><p class="notice bad"><?=nqt_icon('circle-x',18)?><span><b>Cancelled.</b> <?=esc_html(nq_meta($po,'cancel_note'))?></span></p><?php endif?>

        <article class="po-doc in-app<?=$stamp?' is-approved':''?><?=nq_query('done')==='approved'?' stamp-now':''?>">
            <header class="po-doc-head">
                <div><p class="po-from"><?=esc_html(nq_name($org))?></p><p class="addr"><?=esc_html($dept)?>, <?=esc_html(nq_meta($po,'category'))?></p></div>
                <div class="po-id"><p class="po-no"><?=esc_html(nq_number($po))?></p><?php if(nq_meta($po,'needed_by')):?><p>Needed by <?=esc_html(nq_date_label(nq_meta($po,'needed_by'),'M j, Y'))?></p><?php endif?></div>
            </header>
            <div class="po-parties">
                <div><h2>Vendor</h2><p><a href="<?=esc_url(nq_app_url('vendor',$vendor))?>"><b><?=esc_html(nq_name($vendor))?></b></a><br><?=esc_html(nq_meta($vendor,'terms'))?></p></div>
                <div><h2>Ship to</h2><p><?=nl2br(esc_html((string)nq_meta($po,'ship_to')?:'Not set'))?></p></div>
                <?php if(nq_meta($po,'reason')):?><div><h2>Why we need it</h2><p><?=nl2br(esc_html((string)nq_meta($po,'reason')))?></p></div><?php endif?>
            </div>
            <div class="table-scroll">
            <table class="po-lines">
                <thead><tr><th>Item</th><th>SKU</th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Amount</th><?php if(in_array($st,['issued','partial','received','closed'],true)):?><th class="num">Received</th><?php endif?></tr></thead>
                <tbody>
                <?php if(!$lines):?><tr><td colspan="5" class="sub">No lines yet.</td></tr><?php endif?>
                <?php foreach($lines as $l):?>
                    <tr><td><?=esc_html($l['desc'])?></td><td><?=esc_html($l['sku'])?></td><td class="num"><?=esc_html($qty($l['qty']))?></td><td class="num"><?=esc_html(nq_money($l['price'],true))?></td><td class="num"><?=esc_html(nq_money((float)$l['qty']*(float)$l['price'],true))?></td>
                    <?php if(in_array($st,['issued','partial','received','closed'],true)):$g=(float)($l['got']??0);?><td class="num"><span class="got<?=$g>=(float)$l['qty']?' full':($g>0?' part':'')?>"><?=esc_html($qty($g))?></span></td><?php endif?></tr>
                <?php endforeach?>
                </tbody>
                <tfoot>
                    <tr><th colspan="4">Subtotal</th><td class="num"><?=esc_html(nq_money($sub,true))?></td></tr>
                    <?php if($tax):?><tr><th colspan="4">Sales tax <?=esc_html($tax)?>%</th><td class="num"><?=esc_html(nq_money($sub*$tax/100,true))?></td></tr><?php endif?>
                    <?php if($ship):?><tr><th colspan="4">Shipping</th><td class="num"><?=esc_html(nq_money($ship,true))?></td></tr><?php endif?>
                    <tr class="grand"><th colspan="4">Total</th><td class="num"><?=esc_html(nq_money($total,true))?></td></tr>
                </tfoot>
            </table>
            </div>
            <?php if(nq_meta($po,'notes')):?><div class="po-notes"><h2>Note to the vendor</h2><p><?=nl2br(esc_html((string)nq_meta($po,'notes')))?></p></div><?php endif?>
            <?php $q=nq_meta($po,'quote');if(is_array($q)):?><p class="attach"><a href="<?=esc_url(nq_app_url('file',$po->ID,['f'=>'quote']))?>" target="_blank" rel="noopener"><?=nqt_icon('paperclip',16)?><?=esc_html($q['name'])?></a><small><?=esc_html(nq_size_label($q['size']))?></small></p><?php endif?>
            <div class="stamp" aria-hidden="true"><b>Approved</b><span><?=esc_html(nq_date_label((string)nq_meta($po,'approved_at'),'M j, Y'))?></span></div>
        </article>

        <?php if($can_recv && $st!=='approved'):?>
        <section class="card" id="receive">
            <header><h2 class="h-card"><?=nqt_icon('package-check',20)?>Receive the delivery</h2></header>
            <p class="sub">Count what arrived and enter the total received so far for each line.</p>
            <form method="post" class="recv">
                <?php nqt_nonce('po_receive')?><?php nqt_error('po_receive')?>
                <input type="hidden" name="po_id" value="<?=$po->ID?>">
                <?php foreach($lines as $i=>$l):?>
                <label><span><?=esc_html($l['desc'])?><small>Ordered <?=esc_html($qty($l['qty']))?></small></span><input type="number" name="got[]" min="0" step="any" value="<?=esc_attr($qty($l['got']??0))?>" inputmode="decimal"><button type="button" class="btn ghost small" data-fill="<?=esc_attr($qty($l['qty']))?>">All</button></label>
                <?php endforeach?>
                <button class="btn primary" type="submit"><?=nqt_icon('package-check',18)?>Record delivery</button>
            </form>
        </section>
        <?php endif?>

        <?php if($can_bill || $match):?>
        <section class="card" id="match">
            <header><h2 class="h-card"><?=nqt_icon('scale',20)?>Invoice check</h2></header>
            <?php if($match):$inv=nq_meta($po,'invoice');?>
                <table class="match-table">
                    <tr><th>Ordered</th><td><?=esc_html(nq_money($total,true))?></td></tr>
                    <tr><th>Received</th><td><?=esc_html(nq_money($match['received'],true))?></td></tr>
                    <tr><th>Billed on <?=esc_html($inv['no'])?></th><td><?=esc_html(nq_money($match['billed'],true))?></td></tr>
                </table>
                <p class="verdict <?=$match['ok']?'ok':'held'?>"><?=nqt_icon($match['ok']?'circle-check':'scale',20)?><?=$match['ok']?'Matches what was received.':'Held. The bill is '.esc_html(nq_money(abs($match['diff']),true)).($match['diff']>0?' more':' less').' than what was received, outside the '.NQ_MATCH_TOLERANCE.'% tolerance.'?></p>
                <?php $f=nq_meta($po,'invoice_file');if(is_array($f)):?><p class="attach"><a href="<?=esc_url(nq_app_url('file',$po->ID,['f'=>'invoice']))?>" target="_blank" rel="noopener"><?=nqt_icon('paperclip',16)?><?=esc_html($f['name'])?></a></p><?php endif?>
            <?php endif?>
            <?php if($can_bill):?>
            <details class="inline-form"<?=nq_error('po_invoice')?' open':''?><?=$match?'':' open'?>>
                <summary><?=$match?'Replace the invoice':'Record the vendor\'s invoice'?></summary>
                <form method="post" enctype="multipart/form-data" class="form grid2">
                    <?php nqt_nonce('po_invoice')?><?php nqt_error('po_invoice')?>
                    <input type="hidden" name="po_id" value="<?=$po->ID?>">
                    <label>Invoice number<input name="invoice_no" required value="<?=esc_attr(nq_old('invoice_no'))?>"></label>
                    <label>Invoice total<span class="money-in"><span>$</span><input name="invoice_amount" inputmode="decimal" required value="<?=esc_attr(nq_old('invoice_amount'))?>"></span></label>
                    <label>Invoice date<input type="date" name="invoice_date" value="<?=esc_attr(nq_old('invoice_date'))?>"></label>
                    <label><span>File <small>PDF, JPG or PNG</small></span><input type="file" name="invoice_upload" accept=".pdf,.jpg,.jpeg,.png"></label>
                    <button class="btn primary" type="submit">Check the invoice</button>
                </form>
            </details>
            <?php endif?>
            <?php if($st==='received' && $match && nq_can('po.receive')):?>
            <form method="post" class="close-form">
                <?php nqt_nonce('po_close')?><input type="hidden" name="po_id" value="<?=$po->ID?>">
                <?php if(!$match['ok']):?><label class="check"><input type="checkbox" name="override" value="1"> Close anyway, the difference is agreed with the vendor</label><?php endif?>
                <button class="btn <?=$match['ok']?'primary':'ghost'?>" type="submit"><?=nqt_icon('check-check',18)?>Close the order</button>
            </form>
            <?php endif?>
        </section>
        <?php endif?>

        <section class="card" id="activity">
            <header><h2 class="h-card"><?=nqt_icon('history',20)?>Activity</h2></header>
            <form method="post" class="comment">
                <?php nqt_nonce('po_comment')?><?php nqt_error('po_comment')?>
                <input type="hidden" name="po_id" value="<?=$po->ID?>">
                <label class="sr" for="cmt">Comment</label><textarea id="cmt" name="comment" rows="2" placeholder="Ask a question or leave a note for the team"></textarea>
                <button class="btn ghost small" type="submit">Comment</button>
            </form>
            <ol class="timeline">
                <?php foreach(nq_events($po) as $e):?>
                <li class="k-<?=esc_attr($e['kind'])?>"><span class="t-dot"></span><div><p><?=$e['uid']?'<b>'.esc_html(nq_member_name($e['uid'])).'</b> ':''?><?=$e['kind']==='note'?'<span class="t-note">'.esc_html($e['text']).'</span>':esc_html($e['text'])?></p><small><?=esc_html(nq_date_label($e['t'],'M j').', '.date_i18n('g:i a',strtotime($e['t'])))?></small></div></li>
                <?php endforeach?>
            </ol>
        </section>
    </div>

    <aside class="order-side">
        <section class="slip-card">
            <h2><?=nqt_icon('route',18)?>Approval route</h2>
            <?php if(!$chain && in_array($st,['draft','changes'],true)):$pv=nq_route_preview($org,$total,$dept);?>
                <p class="sub"><?=$pv?'When sent, this order will need:':'Under every approval threshold. It will be approved as soon as it\'s sent.'?></p>
                <?php if($pv):?><ol class="route"><?php foreach($pv as $s):?><li class="r-wait"><span class="r-dot"></span><div><b><?=esc_html($s['name'])?></b><small><?=esc_html($s['who'])?></small></div></li><?php endforeach?></ol><?php endif?>
            <?php elseif(!$chain):?>
                <p class="sub"><?=nqt_icon('zap',16)?>Approved automatically, under every approval threshold.</p>
            <?php else:?>
            <ol class="route">
                <?php foreach($chain as $i=>$s):
                    $cls=match($s['state']){'approved'=>'r-ok','returned'=>'r-back','rejected'=>'r-no',default=>($i===$cur && $st==='pending'?'r-now':'r-wait')};?>
                <li class="<?=$cls?>"><span class="r-dot"></span><div>
                    <b><?=esc_html($s['name'])?></b>
                    <?php if($s['state']==='approved'):?>
                        <span class="sig"><?=esc_html($s['sig'])?></span><small><?=esc_html(nq_member_name($s['by']))?>, <?=esc_html(nq_date_label($s['at'],'M j').' '.date_i18n('g:i a',strtotime($s['at'])))?></small><?php if($s['note']):?><q><?=esc_html($s['note'])?></q><?php endif?>
                    <?php elseif(in_array($s['state'],['returned','rejected'],true)):?>
                        <small><?=$s['state']==='returned'?'Sent back':'Rejected'?> by <?=esc_html(nq_member_name($s['by']))?></small>
                    <?php elseif($i===$cur && $st==='pending'):$signers=nq_step_signers($po,$s);?>
                        <small>With <?=esc_html(implode(' or ',array_map('nq_member_name',$signers)))?>, waiting <?=esc_html(nq_duration(nq_hours_since($s['since']?:(string)nq_meta($po,'submitted_at'))))?></small>
                    <?php else:?>
                        <small><?=esc_html(nq_who_label($s['who'],$org,$dept))?></small>
                    <?php endif?>
                </div></li>
                <?php endforeach?>
            </ol>
            <?php endif?>
        </section>

        <?php if($can_act):$bnote=nq_budget_note($org,$dept,$total,$po);$b=(float)(nq_departments($org)[$dept]['budget']??0);$spent=nq_spend($org)[$dept]['committed']??0;?>
        <section class="card decide" data-decide>
            <h2 class="h-card">Your decision</h2>
            <p class="sub"><?=esc_html(nq_chain($po)[$cur]['name'])?> for <?=esc_html(nq_money($total,true))?>.</p>
            <?php if(nq_limit($org,'budgets') && $b>0):?>
            <div class="bud mini"><p><b><?=esc_html($dept)?> in <?=esc_html(nq_now()->format('F'))?></b><span><?=esc_html(nq_money($spent))?> of <?=esc_html(nq_money($b))?></span></p>
                <div class="bud-bar" style="--c:<?=min(100,round($spent/$b*100))?>%;--p:<?=min(100-min(100,round($spent/$b*100)),round($total/$b*100))?>%"><i class="c"></i><i class="p"></i></div></div>
            <?php endif?>
            <?php if($bnote):?><p class="notice warn small"><?=nqt_icon('piggy-bank',16)?><?=esc_html($bnote)?></p><?php endif?>
            <form method="post">
                <?php wp_nonce_field('nq_form','nq_nonce',false)?><?php nqt_error('po_decide')?>
                <input type="hidden" name="po_id" value="<?=$po->ID?>">
                <label>Sign with your name<input name="signature" value="<?=esc_attr(nq_old('signature',$user->display_name))?>" autocomplete="name" data-sig-input></label>
                <p class="sig-preview" aria-hidden="true" data-sig-preview><?=esc_html($user->display_name)?></p>
                <label><span>Note <small>Needed to send back or reject</small></span><textarea name="decision_note" rows="2"><?=esc_textarea(nq_old_text('decision_note'))?></textarea></label>
                <div class="decide-btns">
                    <button class="btn primary" type="submit" name="nq_action" value="po_approve"><?=nqt_icon('stamp',18)?>Approve and sign</button>
                    <button class="btn ghost" type="submit" name="nq_action" value="po_return"><?=nqt_icon('undo-2',17)?>Send back</button>
                    <button class="btn danger-ghost" type="submit" name="nq_action" value="po_reject"><?=nqt_icon('ban',17)?>Reject</button>
                </div>
            </form>
        </section>
        <?php endif?>

        <?php if($can_edit):?>
        <section class="card">
            <h2 class="h-card"><?=$st==='changes'?'Fix and send again':'Ready to send?'?></h2>
            <form method="post"><?php nqt_nonce('po_submit')?><?php nqt_error('po_submit')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn primary wide" type="submit" <?=$lines?'':'disabled'?>><?=nqt_icon('send',18)?>Send for approval</button></form>
            <form method="post" class="danger-zone" data-confirm="Delete this draft? This can't be undone."><?php nqt_nonce('po_delete')?><?php nqt_error('po_delete')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn danger-ghost small" type="submit"><?=nqt_icon('trash-2',16)?>Delete</button></form>
        </section>
        <?php endif?>

        <?php if($st==='pending' && nq_can_po($po,'po.edit')):?>
        <section class="card"><p class="sub">Need to change something? Pull it back to draft. Approvals so far will be cleared.</p>
            <form method="post"><?php nqt_nonce('po_withdraw')?><?php nqt_error('po_withdraw')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn ghost small" type="submit"><?=nqt_icon('undo-2',16)?>Pull back to draft</button></form></section>
        <?php endif?>

        <?php if($st==='approved' && nq_can_po($po,'po.issue')):$ve=(string)nq_meta($vendor,'email');?>
        <section class="card send-card">
            <h2 class="h-card"><?=nqt_icon('send',20)?>Send to <?=esc_html(nq_name($vendor))?></h2>
            <p class="sub">The vendor gets a private link to view, print and acknowledge the order. No account needed.</p>
            <form method="post"><?php nqt_nonce('po_issue')?><?php nqt_error('po_issue')?><input type="hidden" name="po_id" value="<?=$po->ID?>">
                <?php if(is_email($ve)):?><label class="check"><input type="checkbox" name="send" value="1" checked> Email the link to <?=esc_html($ve)?></label><?php else:?><p class="small-print">This vendor has no email. You'll get a link to share.</p><?php endif?>
                <button class="btn primary wide" type="submit"><?=nqt_icon('send',18)?>Send the order</button></form>
        </section>
        <?php endif?>

        <?php if(in_array($st,['issued','partial','received','closed'],true) && nq_meta($po,'token')):?>
        <section class="card">
            <h2 class="h-card"><?=nqt_icon('link',20)?>Vendor link</h2>
            <?php if(is_array($ack)):?><p class="notice ok small"><?=nqt_icon('handshake',16)?><span><?=esc_html($ack['name'])?> acknowledged it. Ships <?=esc_html(nq_date_label($ack['ship'],'l, M j'))?>.<?=$ack['note']?' "'.esc_html($ack['note']).'"':''?></span></p>
            <?php elseif(in_array($st,['issued','partial'],true)):?><p class="sub">Not acknowledged yet.</p><?php endif?>
            <?php if(nq_can_po($po,'po.issue') || $req===$uid):?>
            <div class="copy-box"><input readonly value="<?=esc_attr(nq_vendor_url($po))?>" aria-label="Vendor link" data-copy-src><button class="btn ghost small" type="button" data-copy><?=nqt_icon('copy',15)?>Copy</button></div>
            <p><a class="text-link" href="<?=esc_url(nq_vendor_url($po))?>" target="_blank" rel="noopener">Open the vendor's view<?=nqt_icon('external-link',14)?></a></p>
            <?php endif?>
            <?php if(nq_can_po($po,'po.issue') && in_array($st,['issued','partial'],true)):?><form method="post"><?php nqt_nonce('po_relink')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn ghost small" type="submit"><?=nqt_icon('refresh-cw',15)?>Replace the link</button></form><?php endif?>
        </section>
        <?php endif?>

        <?php if(nq_can_po($po,'po.cancel') && in_array($st,['approved','issued','partial'],true)):?>
        <details class="card danger">
            <summary>Cancel this order</summary>
            <form method="post"><?php nqt_nonce('po_cancel')?><?php nqt_error('po_cancel')?><input type="hidden" name="po_id" value="<?=$po->ID?>">
                <label>Reason <small><?=$st==='approved'?'Optional':'The vendor sees this'?></small><textarea name="cancel_note" rows="2"></textarea></label>
                <button class="btn danger-ghost" type="submit">Cancel the order</button></form>
        </details>
        <?php elseif(in_array($st,['pending'],true) && ($req===$uid || nq_can('po.edit'))):?>
        <details class="card danger"><summary>Cancel this request</summary><form method="post"><?php nqt_nonce('po_cancel')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><label><span>Reason <small>Optional</small></span><textarea name="cancel_note" rows="2"></textarea></label><button class="btn danger-ghost" type="submit">Cancel the request</button></form></details>
        <?php endif?>

        <?php if(in_array($st,['rejected','cancelled'],true) && nq_can('po.cancel')):?>
        <form method="post" class="danger-zone" data-confirm="Delete this order and its files? This can't be undone."><?php nqt_nonce('po_delete')?><?php nqt_error('po_delete')?><input type="hidden" name="po_id" value="<?=$po->ID?>"><button class="btn danger-ghost small" type="submit"><?=nqt_icon('trash-2',16)?>Delete order</button></form>
        <?php endif?>
    </aside>
</div>
