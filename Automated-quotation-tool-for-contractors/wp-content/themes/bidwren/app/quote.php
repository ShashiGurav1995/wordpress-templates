<?php defined('ABSPATH') || exit;
$id=(int)get_query_var('bw_id');
$q=$id?bw_get('quote',$id):null;
if($id && !$q){ echo '<p class="empty-state">That quote isn\'t in this workspace. <a href="'.esc_url(bw_app_url('quotes')).'">Back to quotes</a></p>'; return; }
$can_edit=$q?bw_can_edit_quote($q):bw_can('quote.create');
$editing=$can_edit && (!$q || bw_query('edit')==='1' || bw_error('quote_save'));
$margins=bw_can('pricebook.edit');
if(!$q && !bw_can('quote.create')){ echo '<p class="empty-state">Your role can\'t create quotes. Ask an owner or admin to change your role.</p>'; return; }
if(!$q && bw_limit($org,'quotes') && bw_quotes_this_month($org)>=bw_limit($org,'quotes')):?>
    <div class="empty-state big"><?=bwt_icon('file-text',34)?><h2>You've used this month's <?=(int)bw_limit($org,'quotes')?> Starter quotes</h2><p>Crew includes unlimited quotes for up to 5 people.</p><a class="btn primary" href="<?=esc_url(bw_app_url('billing'))?>">See plans</a></div>
<?php return; endif;

if($editing):
    $tpls=bw_posts('tpl',$org,['orderby'=>'title','order'=>'ASC']);
    $items=bw_posts('item',$org,['orderby'=>'title','order'=>'ASC']);
    $tpl_data=[];
    foreach($tpls as $t)$tpl_data[$t->ID]=['name'=>$t->post_title,'measure'=>bw_meta($t,'measure'),'unit'=>bw_meta($t,'unit'),'typical'=>(float)bw_meta($t,'typical'),'lines'=>bw_template_lines($t,1),'rows'=>bw_meta($t,'lines')];
    $item_data=[];
    foreach($items as $it)$item_data[$it->ID]=['label'=>$it->post_title,'unit'=>bw_meta($it,'unit'),'rate'=>(float)bw_meta($it,'rate'),'cost'=>(float)bw_meta($it,'cost'),'kind'=>bw_meta($it,'kind')];
    $posted=isset($GLOBALS['bw_form']);
    $val=fn($key,$meta,$default='')=>$posted?bw_old($key,$default):($q?bw_meta($q,$meta):$default);
    $lines=$q?(array)bw_meta($q,'lines'):[];
    if($posted){
        $lines=[];
        foreach(bw_post_list('line_label') as $i=>$l)$lines[]=['item'=>(int)(bw_post_list('line_item')[$i]??0),'label'=>$l,'unit'=>bw_post_list('line_unit')[$i]??'each','qty'=>(float)(bw_post_list('line_qty')[$i]??0),'rate'=>(float)(bw_post_list('line_rate')[$i]??0),'kind'=>bw_post_list('line_kind')[$i]??'labor'];
    }
    $tpl_sel=(int)$val('tpl','tpl',$tpls?$tpls[0]->ID:0);
    ?>
<form method="post" class="editor" data-editor data-templates='<?=esc_attr(wp_json_encode($tpl_data))?>' data-items='<?=esc_attr(wp_json_encode($item_data))?>' data-margins="<?=$margins?'1':'0'?>">
    <?php bwt_nonce('quote_save'); bwt_error('quote_save')?>
    <input type="hidden" name="quote_id" value="<?=(int)($q->ID??0)?>">
    <div class="ed-main">
        <section class="panel">
            <h2>Client</h2>
            <div class="field-row">
                <label class="field"><span>Client name</span><input name="client_name" required value="<?=esc_attr($val('client_name','client'))?>" autocomplete="off"></label>
                <label class="field"><span>Email <em>Needed to send</em></span><input type="email" name="client_email" value="<?=esc_attr($val('client_email','email'))?>" autocomplete="off"></label>
                <label class="field"><span>Phone</span><input name="client_phone" value="<?=esc_attr($val('client_phone','phone'))?>" autocomplete="off"></label>
            </div>
            <label class="field"><span>Job site address</span><input name="site_address" value="<?=esc_attr($val('site_address','address'))?>" autocomplete="off"></label>
        </section>
        <section class="panel job">
            <h2>Job</h2>
            <div class="field-row">
                <label class="field"><span>Job template</span>
                    <select name="tpl" data-tpl>
                        <option value="0">Custom job, no template</option>
                        <?php foreach($tpls as $t):?><option value="<?=$t->ID?>" <?=selected($tpl_sel,$t->ID,false)?>><?=esc_html($t->post_title)?></option><?php endforeach?>
                    </select>
                </label>
                <label class="field"><span data-measure-label><?=esc_html($tpl_sel && isset($tpl_data[$tpl_sel])?$tpl_data[$tpl_sel]['measure'].' ('.$tpl_data[$tpl_sel]['unit'].')':'Measurement')?></span><input type="number" name="measure" min="0" step="any" inputmode="decimal" value="<?=esc_attr($val('measure','measure',$tpl_sel && isset($tpl_data[$tpl_sel])?$tpl_data[$tpl_sel]['typical']:''))?>" data-measure></label>
                <label class="field"><span>Job title on the quote</span><input name="job_title" value="<?=esc_attr($val('job_title','job'))?>" placeholder="Uses the template name" data-job-title></label>
            </div>
            <div class="fill-row">
                <button type="button" class="btn yellow" data-fill><?=bwt_icon('sparkles',18)?>Fill lines from template</button>
                <p class="fine" data-fill-note><?=$lines?'Filling replaces the lines below.':'Lines fill in from your price book. Without JavaScript, they fill when you save.'?></p>
            </div>
        </section>
        <section class="panel flush">
            <h2 class="pad-h">Lines</h2>
            <div class="lines-wrap">
            <table class="lines" data-lines>
                <thead><tr><th scope="col">Description</th><th scope="col">Qty</th><th scope="col">Unit</th><th scope="col">Rate</th><th scope="col">Type</th><th scope="col" class="num">Amount</th><th><span class="sr">Remove</span></th></tr></thead>
                <tbody>
                <?php foreach($lines?:[] as $l) bwt_line_row($l)?>
                </tbody>
            </table>
            </div>
            <template data-line-tpl><?php bwt_line_row(['item'=>0,'label'=>'','unit'=>'each','qty'=>1,'rate'=>0,'kind'=>'labor'])?></template>
            <div class="add-row">
                <label class="field inline"><span class="sr">Add from price book</span>
                    <select data-add-item><option value="">Add from price book</option><?php foreach($items as $it):?><option value="<?=$it->ID?>"><?=esc_html($it->post_title.' ('.bw_money(bw_meta($it,'rate')).'/'.bw_meta($it,'unit').')')?></option><?php endforeach?></select>
                </label>
                <button type="button" class="btn ghost" data-add-custom><?=bwt_icon('plus',17)?>Custom line</button>
            </div>
        </section>
        <section class="panel">
            <h2>Notes for the client</h2>
            <label class="field"><span class="sr">Notes</span><textarea name="notes" rows="3" placeholder="What's included, access, cleanup"><?=esc_textarea($posted?bw_post_text('notes'):($q?bw_meta($q,'notes'):''))?></textarea></label>
        </section>
    </div>
    <aside class="ed-side">
        <section class="panel sticky totals" data-totals>
            <h2>Totals</h2>
            <div class="field-row two">
                <label class="field"><span>Discount ($)</span><input type="number" name="discount" min="0" step="0.01" value="<?=esc_attr($val('discount','discount',0))?>" data-discount></label>
                <label class="field"><span>Tax (%)</span><input type="number" name="tax" min="0" max="30" step="0.01" value="<?=esc_attr($val('tax','tax',bw_oset($org,'tax',0)))?>" data-tax></label>
                <label class="field"><span>Deposit (%)</span><input type="number" name="deposit" min="0" max="100" step="1" value="<?=esc_attr($val('deposit','deposit',bw_oset($org,'deposit',0)))?>" data-deposit></label>
                <label class="field"><span>Valid until</span><input type="date" name="valid_until" value="<?=esc_attr($val('valid_until','valid_until',bw_now()->modify('+'.(int)bw_oset($org,'valid_days',30).' days')->format('Y-m-d')))?>"></label>
            </div>
            <dl class="sum">
                <div><dt>Subtotal</dt><dd data-sum="subtotal">$0</dd></div>
                <div><dt>Discount</dt><dd data-sum="discount">$0</dd></div>
                <div><dt>Tax</dt><dd data-sum="tax">$0</dd></div>
                <div class="grand"><dt>Total</dt><dd data-sum="total">$0</dd></div>
                <div><dt>Deposit to book</dt><dd data-sum="deposit">$0</dd></div>
                <?php if($margins):?><div class="margin"><dt>Estimated margin <em>Only owners and admins see this</em></dt><dd data-sum="margin">&ndash;</dd></div><?php endif?>
            </dl>
            <div class="ed-actions">
                <button class="btn primary wide" type="submit" name="send" value="1"><?=bwt_icon('send',18)?><?=$q && bw_meta($q,'sent_at')?'Save and send again':'Save and send'?></button>
                <button class="btn ghost wide" type="submit" name="send" value="0">Save draft</button>
                <?php if($q):?><a class="btn link" href="<?=esc_url(bw_app_url('quote',$q->ID))?>">Cancel editing</a><?php endif?>
            </div>
        </section>
    </aside>
</form>
<?php return; endif;

/* Read view */
$t=bw_quote_totals($q);
$state=bw_meta($q,'state');
$author=get_userdata($q->post_author);
$events=array_reverse((array)get_post_meta($q->ID,'_bw_event'));
?>
<div class="qv">
    <div class="qv-main">
        <section class="panel qv-head">
            <div class="qv-title">
                <p class="qv-num"><?=esc_html(bw_meta($q,'number'))?> <?=bwt_status($state)?></p>
                <h2><?=esc_html(bw_meta($q,'client'))?></h2>
                <p class="muted"><?=esc_html(bw_meta($q,'job'))?><?=(float)bw_meta($q,'measure')?esc_html(', '.number_format((float)bw_meta($q,'measure')).' '.bw_meta($q,'unit')):''?><?=bw_meta($q,'address')?esc_html(', '.bw_meta($q,'address')):''?></p>
            </div>
            <div class="qv-actions">
                <?php if($can_edit && in_array($state,['draft','sent','viewed','changes','expired'],true) && bw_meta($q,'email')):?>
                <form method="post"><?php bwt_nonce('quote_send')?><input type="hidden" name="quote_id" value="<?=$q->ID?>"><button class="btn primary" type="submit"><?=bwt_icon('send',17)?><?=bw_meta($q,'sent_at')?'Send again':'Send to client'?></button></form>
                <?php endif?>
                <?php if($can_edit && $state!=='accepted'):?><a class="btn ghost" href="<?=esc_url(bw_app_url('quote',$q->ID,['edit'=>1]))?>"><?=bwt_icon('pencil',17)?>Edit</a><?php endif?>
                <details class="more">
                    <summary class="btn ghost"><?=bwt_icon('chevron-down',17)?>More</summary>
                    <div class="more-menu">
                        <a href="<?=esc_url(bw_quote_link($q))?>" target="_blank" rel="noopener"><?=bwt_icon('eye',17)?>Preview client view</a>
                        <?php if(bw_can('quote.create')):?><form method="post"><?php bwt_nonce('quote_duplicate')?><input type="hidden" name="quote_id" value="<?=$q->ID?>"><button type="submit"><?=bwt_icon('copy',17)?>Copy as new quote</button></form><?php endif?>
                        <?php if($can_edit && in_array($state,['sent','viewed','changes','declined','expired'],true)):?><form method="post"><?php bwt_nonce('quote_revert')?><input type="hidden" name="quote_id" value="<?=$q->ID?>"><button type="submit"><?=bwt_icon('refresh-cw',17)?>Move back to draft</button></form><?php endif?>
                        <?php if(bw_can('quote.edit_any') || ($state==='draft' && (int)$q->post_author===$uid)):?><form method="post" data-confirm="Delete <?=esc_attr(bw_meta($q,'number'))?>? This can't be undone."><?php bwt_nonce('quote_delete')?><input type="hidden" name="quote_id" value="<?=$q->ID?>"><button type="submit" class="danger"><?=bwt_icon('trash-2',17)?>Delete quote</button></form><?php endif?>
                    </div>
                </details>
            </div>
            <?php foreach(['quote_send','quote_duplicate','quote_revert','quote_delete'] as $a)bwt_error($a)?>
        </section>

        <?php if($state==='changes' && bw_meta($q,'change_note')):?>
            <p class="callout warn"><?=bwt_icon('message-square',19)?><span><b>Client asked for changes:</b> <?=esc_html(bw_meta($q,'change_note'))?></span></p>
        <?php elseif($state==='declined'):?>
            <p class="callout bad"><?=bwt_icon('circle-x',19)?><span><b>Declined.</b> <?=esc_html(bw_meta($q,'decline_reason')?:'No reason given.')?></span></p>
        <?php elseif($state==='accepted'):?>
            <p class="callout ok"><?=bwt_icon('circle-check',19)?><span><b>Signed by <?=esc_html(bw_meta($q,'signer'))?></b> on <?=esc_html(mysql2date('M j, Y \a\t g:i a',bw_meta($q,'accepted_at')))?>.<?php if(bw_meta($q,'start')):?> Starts <?=esc_html(bw_date_label(bw_meta($q,'start'),'l, F j'))?>.<?php endif?> Deposit due: <?=esc_html(bw_money($t['deposit']))?>.</span></p>
        <?php endif?>

        <?php if(in_array($state,BW_OPEN,true) || $state==='accepted'):?>
        <section class="panel share">
            <label class="field"><span>Client link</span>
                <span class="copy-row"><input readonly value="<?=esc_attr(bw_quote_link($q))?>" data-copy-src><button class="btn ghost" type="button" data-copy><?=bwt_icon('copy',17)?><span>Copy link</span></button></span>
            </label>
        </section>
        <?php endif?>

        <section class="panel flush">
            <div class="table-scroll">
            <table class="data lines-view">
                <thead><tr><th scope="col">Description</th><th scope="col">Qty</th><th scope="col">Rate</th><th scope="col">Type</th><th scope="col" class="num">Amount</th></tr></thead>
                <tbody>
                <?php foreach((array)bw_meta($q,'lines') as $l):?>
                    <tr><td><?=esc_html($l['label'])?></td><td><?=esc_html(rtrim(rtrim(number_format($l['qty'],2),'0'),'.').' '.$l['unit'])?></td><td><?=esc_html(bw_money($l['rate']))?></td><td><span class="kind k-<?=esc_attr($l['kind'])?>"><?=esc_html(BW_KINDS[$l['kind']]??'')?></span></td><td class="num"><?=esc_html(bw_money(round($l['qty']*$l['rate'],2)))?></td></tr>
                <?php endforeach?>
                </tbody>
            </table>
            </div>
        </section>
        <?php if(bw_meta($q,'notes')):?><section class="panel"><h2>Notes for the client</h2><p><?=nl2br(esc_html(bw_meta($q,'notes')))?></p></section><?php endif?>
    </div>
    <aside class="qv-side">
        <section class="panel">
            <h2>Totals</h2>
            <dl class="sum">
                <div><dt>Subtotal</dt><dd><?=esc_html(bw_money($t['subtotal']))?></dd></div>
                <?php if($t['discount']):?><div><dt>Discount</dt><dd>-<?=esc_html(bw_money($t['discount']))?></dd></div><?php endif?>
                <div><dt>Tax (<?=esc_html((float)bw_meta($q,'tax'))?>%)</dt><dd><?=esc_html(bw_money($t['tax']))?></dd></div>
                <div class="grand"><dt>Total</dt><dd><?=esc_html(bw_money($t['total']))?></dd></div>
                <div><dt>Deposit (<?=esc_html((float)bw_meta($q,'deposit'))?>%)</dt><dd><?=esc_html(bw_money($t['deposit']))?></dd></div>
                <?php if($margins && $t['margin']!==null):?><div class="margin"><dt>Estimated margin</dt><dd><?=esc_html($t['margin'])?>%</dd></div><?php endif?>
            </dl>
            <p class="fine">Valid until <?=esc_html(bw_date_label(bw_meta($q,'valid_until'),'M j, Y'))?>. Owner: <?=esc_html($author?$author->display_name:'Former member')?>.</p>
        </section>
        <section class="panel">
            <h2>Activity</h2>
            <ol class="timeline">
                <?php foreach($events as $e):?><li><span><?=esc_html($e['text'])?></span><time><?=esc_html(mysql2date('M j, g:i a',$e['t']))?></time></li><?php endforeach?>
            </ol>
        </section>
    </aside>
</div>
