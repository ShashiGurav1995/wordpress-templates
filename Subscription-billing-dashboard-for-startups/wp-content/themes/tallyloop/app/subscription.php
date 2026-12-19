<?php defined('ABSPATH') || exit;
$id=(int)get_query_var('tl_id');
$sub=$id?tl_get('sub',$id):null;
if($id && !$sub){ status_header(404); echo '<p class="empty-state">That subscription doesn\'t exist in this workspace. <a href="'.esc_url(tl_app_url('subscriptions')).'">Back to subscriptions</a></p>'; return; }
$manage=tl_can('sub.manage');
$editing=!$sub || (tl_query('edit') && $manage) || tl_error('sub_save');
$plans=tl_posts('plan',$org,['orderby'=>'title','order'=>'ASC']);
$plan_data=[];
foreach($plans as $p)$plan_data[$p->ID]=['price'=>(float)tl_meta($p,'price'),'interval'=>tl_meta($p,'interval'),'trial'=>(int)tl_meta($p,'trial_days')];

if($editing):
    if(!$manage){ echo '<p class="empty-state">'.tlt_icon('lock',22).'Your role can view subscriptions but not change them.</p>'; return; }
    $customers=tl_posts('customer',$org,['orderby'=>'title','order'=>'ASC']);
    $cur_plan=(int)tl_old('plan_id',$sub?tl_meta($sub,'plan'):(tl_query('plan')?:($plans[0]->ID??0)));
    $cur_cust=tl_old('customer_id',tl_query('customer')?:($customers?'':'new'));
    $max=tl_limit($org,'subs');
?>
<form method="post" class="sub-form" data-sub-form data-plans="<?=esc_attr(wp_json_encode($plan_data))?>">
    <?php tlt_nonce('sub_save'); tlt_error('sub_save')?>
    <?php if($sub):?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>"><?php endif?>
    <div class="form-grid">
        <div class="form-main">
            <section class="panel">
                <h2>Customer</h2>
                <?php if($sub):?>
                    <p class="fixed-val"><?=tlt_avatar(tl_name((int)tl_meta($sub,'customer')),0,34)?><b><?=esc_html(tl_name((int)tl_meta($sub,'customer')))?></b><span><?=esc_html(tl_meta((int)tl_meta($sub,'customer'),'email'))?></span></p>
                <?php else:?>
                <label class="field"><span>Who is subscribing?</span>
                    <select name="customer_id" data-cust-pick>
                        <?php if($customers):?><option value="">Choose a customer</option><?php endif?>
                        <?php foreach($customers as $c):?><option value="<?=(int)$c->ID?>" <?=selected((string)$cur_cust,(string)$c->ID,false)?>><?=esc_html($c->post_title.' ('.tl_meta($c,'email').')')?></option><?php endforeach?>
                        <option value="new" <?=selected($cur_cust,'new',false)?>>Add a new customer</option>
                    </select>
                </label>
                <fieldset class="new-cust" data-new-cust>
                    <legend>New customer</legend>
                    <div class="field-row">
                        <label class="field"><span>Name</span><input name="new_cust_name" value="<?=esc_attr(tl_old('new_cust_name'))?>" autocomplete="off"></label>
                        <label class="field"><span>Billing email</span><input type="email" name="new_cust_email" value="<?=esc_attr(tl_old('new_cust_email'))?>" autocomplete="off"></label>
                    </div>
                    <div class="field-row">
                        <label class="field"><span>Company <em>Optional</em></span><input name="new_cust_company" value="<?=esc_attr(tl_old('new_cust_company'))?>"></label>
                        <label class="field"><span>Payment method <em>Test mode</em></span><select name="new_card"><?php foreach(TL_CARDS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('new_card','ok'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    </div>
                </fieldset>
                <?php endif?>
            </section>
            <section class="panel">
                <h2>Plan</h2>
                <div class="plan-pick">
                <?php foreach($plans as $p): $active=tl_meta($p,'active'); if(!$active && $cur_plan!==$p->ID)continue;?>
                    <label class="plan-opt">
                        <input type="radio" name="plan_id" value="<?=(int)$p->ID?>" <?=checked($cur_plan,$p->ID,false)?> required>
                        <span><b><?=esc_html($p->post_title)?></b><em class="mono"><?=esc_html(tl_money(tl_meta($p,'price')))?> / <?=tl_meta($p,'interval')==='year'?'year':'month'?></em><small><?=esc_html(tl_meta($p,'desc'))?><?=(int)tl_meta($p,'trial_days')?' '.(int)tl_meta($p,'trial_days').'-day trial.':''?></small></span>
                    </label>
                <?php endforeach; if(!$plans):?><p class="empty">You have no plans yet. <a href="<?=esc_url(tl_app_url('plans'))?>">Create one first</a>.</p><?php endif?>
                </div>
                <div class="field-row">
                    <label class="field"><span>Quantity <em>Seats or units</em></span><input type="number" name="qty" min="1" max="10000" step="1" value="<?=esc_attr(tl_old('qty',$sub?tl_meta($sub,'qty'):1))?>" data-q></label>
                    <label class="field"><span>Discount</span><span class="affix"><input type="number" name="discount" min="0" max="100" step="0.5" value="<?=esc_attr(tl_old('discount',$sub?tl_meta($sub,'discount'):0))?>" data-d><i>%</i></span></label>
                </div>
                <?php if(!$sub):?><label class="check"><input type="checkbox" name="with_trial" value="1" <?=checked(tl_old('with_trial','1'),'1',false)?> data-t> Start with the plan's free trial, if it has one</label><?php endif?>
            </section>
        </div>
        <aside class="form-side">
            <section class="panel preview" data-preview>
                <h2>What happens next</h2>
                <p class="pv-amt"><b data-pv-amt>$0</b><span data-pv-per>per month</span></p>
                <p class="pv-line"><?=tlt_icon('chart-line',17)?><span>Adds <b data-pv-mrr>$0</b> to MRR</span></p>
                <p class="pv-line" data-pv-when><?=tlt_icon('receipt-text',17)?><span><?=$sub?'Changes apply from the next renewal on '.esc_html(tl_date_label(tl_meta($sub,'period_end'),'M j')).'.':'First invoice is issued today and charged to the card on file.'?></span></p>
                <?php if(!$sub && $max):?><p class="fine"><?=tl_live_subs($org)?> of <?=number_format($max)?> live subscriptions on <?=esc_html(TL_PLANS[tl_plan($org)]['name'])?>.</p><?php endif?>
                <button class="btn primary block big" type="submit"><?=$sub?'Save changes':'Start subscription'?></button>
                <a class="btn ghost block" href="<?=esc_url($sub?tl_app_url('subscription',$sub->ID):tl_app_url('subscriptions'))?>">Cancel</a>
            </section>
        </aside>
    </div>
</form>
<?php return; endif;

$st=tl_meta($sub,'status');
$cust=(int)tl_meta($sub,'customer');
$invs=tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_sub','value'=>$sub->ID]]]);
$events=array_reverse((array)get_post_meta($sub->ID,'_tl_event'));
$moves=tl_posts('move',$org,['meta_query'=>[['key'=>'_tl_sub','value'=>$sub->ID]],'orderby'=>'date','order'=>'DESC']);
$mrr=(float)tl_meta($sub,'mrr');
?>
<div class="record">
    <header class="rec-head panel">
        <div class="rec-title">
            <?=tlt_avatar(tl_name($cust),$cust,48)?>
            <div>
                <h2><?=esc_html(tl_name($cust))?> <?=tlt_status($st)?></h2>
                <p><?=esc_html(tl_meta($sub,'plan_name'))?>, <?=(int)tl_meta($sub,'qty')?> × <?=esc_html(tl_money(tl_meta($sub,'price')))?> <?=tl_meta($sub,'interval')==='year'?'a year':'a month'?><?=tl_meta($sub,'discount')>0?', '.esc_html((float)tl_meta($sub,'discount')).'% off':''?></p>
            </div>
        </div>
        <div class="rec-figs">
            <div><span>MRR</span><b class="mono"><?=esc_html(tl_money($mrr))?></b></div>
            <div><span><?=$st==='trialing'?'Trial ends':($st==='canceled'?'Canceled':($st==='paused'?'Paused':'Next renewal'))?></span><b><?=esc_html(tl_date_label($st==='canceled'?tl_meta($sub,'canceled_at'):($st==='paused'?tl_meta($sub,'paused_at'):tl_meta($sub,'period_end')),'M j, Y'))?></b></div>
        </div>
        <?php if($manage):?>
        <div class="rec-actions">
            <?php if($st!=='canceled'):?><a class="btn ghost" href="<?=esc_url(tl_app_url('subscription',$sub->ID,['edit'=>1]))?>"><?=tlt_icon('pencil',17)?>Change plan</a><?php endif?>
            <?php if(in_array($st,['active','past_due'],true)):?><form method="post"><?php tlt_nonce('sub_pause')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>"><button class="btn ghost" type="submit"><?=tlt_icon('pause',17)?>Pause</button></form><?php endif?>
            <?php if($st==='paused'):?><form method="post"><?php tlt_nonce('sub_resume')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>"><button class="btn primary" type="submit"><?=tlt_icon('play',17)?>Resume</button></form><?php endif?>
            <?php if($st==='canceled'):?><form method="post"><?php tlt_nonce('sub_reactivate')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>"><button class="btn primary" type="submit"><?=tlt_icon('rotate-ccw',17)?>Reactivate</button></form><?php endif?>
            <?php if(tl_meta($sub,'cancel_at_end')):?><form method="post"><?php tlt_nonce('sub_uncancel')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>"><button class="btn primary" type="submit">Keep subscription</button></form>
            <?php elseif($st!=='canceled'):?>
            <details class="more cancel-pop">
                <summary class="btn ghost danger"><?=tlt_icon('circle-x',17)?>Cancel</summary>
                <form method="post" class="pop stack">
                    <?php tlt_nonce('sub_cancel')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>">
                    <fieldset class="radio-list"><legend>When</legend>
                        <?php if($st!=='trialing'):?><label><input type="radio" name="when" value="end" checked> At the end of the period, <?=esc_html(tl_date_label(tl_meta($sub,'period_end'),'M j'))?></label><?php endif?>
                        <label><input type="radio" name="when" value="now" <?=$st==='trialing'?'checked':''?>> Right away</label>
                    </fieldset>
                    <label class="field"><span>Reason</span><select name="reason"><option value="price">Too expensive</option><option value="feature">Missing a feature</option><option value="switched">Switched to another product</option><option value="unused">Not using it enough</option><option value="closed">Company closed</option><option value="other">Other</option></select></label>
                    <label class="field"><span>Note <em>Optional</em></span><textarea name="cancel_note" rows="2"></textarea></label>
                    <button class="btn danger-solid" type="submit">Cancel subscription</button>
                </form>
            </details>
            <?php endif?>
        </div>
        <?php endif?>
    </header>
    <?php foreach(['sub_pause','sub_resume','sub_cancel','sub_uncancel','sub_reactivate','sub_delete'] as $a)tlt_error($a)?>
    <?php if($st==='past_due'):?><p class="banner bad"><?=tlt_icon('triangle-alert',19)?><span>A payment failed. Tallyloop is retrying it on schedule. You can retry now, send a reminder or mark it paid from the invoice.</span></p><?php endif?>
    <?php if(tl_meta($sub,'cancel_at_end')):?><p class="banner warn"><?=tlt_icon('clock',19)?><span>Set to cancel on <?=esc_html(tl_date_label(tl_meta($sub,'period_end'),'F j, Y'))?> (<?=esc_html(tl_meta($sub,'cancel_reason'))?>). It keeps working until then.</span></p><?php endif?>
    <div class="rec-grid">
        <section class="panel flush">
            <h2 class="pad-h">Invoices</h2>
            <?php if($invs):?>
            <div class="table-scroll"><table class="data">
                <thead><tr><th scope="col">Invoice</th><th scope="col">Issued</th><th scope="col" class="num">Total</th><th scope="col">Status</th></tr></thead>
                <tbody><?php foreach($invs as $i):?><tr><td><a class="row-link mono" href="<?=esc_url(tl_app_url('invoice',$i->ID))?>"><?=esc_html(tl_meta($i,'number'))?></a></td><td><?=esc_html(tl_date_label(tl_meta($i,'issued'),'M j, Y'))?></td><td class="num mono"><?=esc_html(tl_money(tl_meta($i,'total')))?></td><td><?=tlt_inv_status(tl_meta($i,'status'))?></td></tr><?php endforeach?></tbody>
            </table></div>
            <?php else:?><p class="empty pad-h"><?=$st==='trialing'?'The first invoice is issued when the trial ends on '.esc_html(tl_date_label(tl_meta($sub,'period_end'),'M j')).'.':'No invoices yet.'?></p><?php endif?>
        </section>
        <aside class="rec-side">
            <section class="panel">
                <h2>Details</h2>
                <dl class="facts">
                    <div><dt>Customer</dt><dd><a href="<?=esc_url(tl_app_url('customers',0,['open'=>$cust]))?>"><?=esc_html(tl_name($cust))?></a></dd></div>
                    <div><dt>Payment method</dt><dd><?=esc_html(TL_CARDS[tl_meta($cust,'card')]??'')?></dd></div>
                    <div><dt>Started</dt><dd><?=esc_html(tl_date_label(tl_meta($sub,'started'),'M j, Y'))?></dd></div>
                    <div><dt>Current period</dt><dd><?=esc_html(tl_date_label(tl_meta($sub,'period_start'),'M j').' to '.tl_date_label(tl_meta($sub,'period_end'),'M j, Y'))?></dd></div>
                    <div><dt>Started by</dt><dd><?=esc_html(get_the_author_meta('display_name',$sub->post_author))?></dd></div>
                </dl>
            </section>
            <section class="panel">
                <h2>MRR movements</h2>
                <?php if($moves):?><ul class="mv-list"><?php foreach($moves as $m): $d=(float)tl_meta($m,'delta');?><li class="mv-<?=esc_attr(tl_meta($m,'kind'))?>"><span><?=esc_html(TL_MOVES[tl_meta($m,'kind')]??'')?></span><time><?=esc_html(get_the_date('M j, Y',$m))?></time><b class="mono"><?=esc_html(($d>=0?'+':'-').tl_money(abs($d)))?></b></li><?php endforeach?></ul>
                <?php else:?><p class="empty">No MRR yet. Trials and paused plans don't count.</p><?php endif?>
            </section>
        </aside>
    </div>
    <section class="panel">
        <h2>Timeline</h2>
        <ol class="timeline">
            <?php foreach($events as $e):?><li><time><?=esc_html(mysql2date('M j, Y g:i a',$e['t']))?></time><span><?=esc_html($e['text'])?></span></li><?php endforeach?>
        </ol>
    </section>
    <?php if(tl_can('invoice.void')):?>
    <form method="post" class="danger-zone" data-confirm="Delete this subscription and all its invoices? Its MRR history is removed too.">
        <?php tlt_nonce('sub_delete')?><input type="hidden" name="sub_id" value="<?=(int)$sub->ID?>">
        <p>Deleting removes the subscription, its invoices and its MRR history. Cancel it instead if you want to keep the record.</p>
        <button class="btn ghost danger" type="submit"><?=tlt_icon('trash-2',17)?>Delete subscription</button>
    </form>
    <?php endif?>
</div>
