<?php defined('ABSPATH') || exit;
$is_new=!$po;
$val=fn($k,$d='')=>nq_old($k,$po?(string)nq_meta($po,$k):$d);
$lines=isset($GLOBALS['nq_form'])?array_map(null,nq_post_list('line_desc'),nq_post_list('line_sku'),nq_post_list('line_qty'),nq_post_list('line_price')):array_map(fn($l)=>[$l['desc'],$l['sku'],$l['qty'],$l['price']],$po?nq_lines($po):[]);
if(!$lines)$lines=[['','','1','']];
$vendors=nq_vendors($org,true);
$depts=nq_departments($org);
$pick_vendor=(int)nq_old('vendor_id',$po?(string)nq_meta($po,'vendor'):nq_query('vendor'));
$my_dept='';
foreach($depts as $d=>$c)if((int)$c['head']===$uid){$my_dept=$d;break;}
$spend=nq_limit($org,'budgets')?nq_spend($org):[];
$route=[];
foreach(nq_route_rules($org) as $r)$route[]=['name'=>$r['name'],'min'=>(float)$r['min'],'dept'=>$r['dept'],'who'=>$r['who'],'label'=>NQ_APPROVERS[$r['who']]??nq_who_label($r['who'],$org)];
$heads=[];$budgets=[];
foreach($depts as $d=>$c){
    $heads[$d]=$c['head']?nq_member_name($c['head']):'';
    if($spend && (float)$c['budget']>0)$budgets[$d]=['b'=>(float)$c['budget'],'c'=>$spend[$d]['committed']-($po && in_array(nq_status($po),NQ_COMMITTED,true)?nq_total($po):0)];
}
?>
<header class="app-head">
    <div>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(nq_app_url('orders'))?>">Purchase orders</a><?=nqt_icon('chevron-right',14)?><span><?=$is_new?'New':esc_html(nq_number($po))?></span></nav>
        <h1 class="h-app"><?=$is_new?'New purchase order':'Edit '.esc_html(nq_number($po))?></h1>
    </div>
</header>
<?php if($is_new && !nq_po_room($org)):?>
    <div class="empty"><?=nqt_icon('receipt',40)?><h2 class="h-card">You've used this month's <?=nq_limit($org,'pos')?> orders</h2><p>Starter includes <?=nq_limit($org,'pos')?> purchase orders a month. Team has no limit.</p><?php if(nq_can('billing.manage')):?><a class="btn primary" href="<?=esc_url(nq_app_url('billing'))?>">See plans</a><?php endif?></div>
<?php return; endif?>
<?php if(!$vendors):?>
    <div class="empty"><?=nqt_icon('store',40)?><h2 class="h-card">Add a vendor first</h2><p>Every purchase order goes to a vendor.</p><?php if(nq_can('vendors.edit')):?><a class="btn primary" href="<?=esc_url(nq_app_url('vendor',0,['back'=>'new']))?>">Add a vendor</a><?php else:?><p class="sub">Ask a finance admin to add the vendor you buy from.</p><?php endif?></div>
<?php return; endif?>
<form method="post" enctype="multipart/form-data" class="po-form" data-po-form data-route="<?=esc_attr(wp_json_encode($route))?>" data-heads="<?=esc_attr(wp_json_encode($heads))?>" data-budgets="<?=esc_attr(wp_json_encode((object)$budgets))?>" data-me="<?=esc_attr($user->display_name)?>">
    <?php nqt_nonce('po_save')?>
    <input type="hidden" name="po_id" value="<?=$po?$po->ID:0?>">
    <div class="po-form-main">
        <?php nqt_error('po_save')?>
        <section class="card">
            <h2 class="h-card">What and from whom</h2>
            <label class="full">What is this order for?<input name="item_title" required maxlength="120" placeholder="Grain for the October brew schedule" value="<?=esc_attr(nq_old('item_title',$po?nq_name($po->ID):''))?>"></label>
            <div class="grid2">
                <label>Vendor<select name="vendor_id" required><option value="">Choose a vendor</option><?php foreach($vendors as $v):?><option value="<?=$v->ID?>" <?=selected($pick_vendor,$v->ID,false)?>><?=esc_html(nq_name($v->ID))?></option><?php endforeach?></select>
                    <?php if(nq_can('vendors.edit')):?><small><a href="<?=esc_url(nq_app_url('vendor',0,['back'=>'new']))?>">Add a new vendor</a></small><?php endif?></label>
                <label>Department<select name="department" required data-dept><?php foreach(array_keys($depts) as $d):?><option <?=selected($val('dept',$my_dept),$d,false)?>><?=esc_html($d)?></option><?php endforeach?></select></label>
                <label>Category<select name="category"><?php foreach(NQ_CATEGORIES as $c):?><option <?=selected($val('category'),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
                <label><span>Needed by <small>Optional</small></span><input type="date" name="needed_by" value="<?=esc_attr($val('needed_by'))?>"></label>
            </div>
        </section>
        <section class="card">
            <h2 class="h-card">Line items</h2>
            <div class="table-scroll">
            <table class="line-edit">
                <thead><tr><th>Description</th><th>SKU <small>Optional</small></th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Amount</th><th><span class="sr">Remove</span></th></tr></thead>
                <tbody data-lines>
                <?php foreach($lines as [$d,$s,$q,$p]):?>
                    <tr>
                        <td><input name="line_desc[]" value="<?=esc_attr($d)?>" aria-label="Description" placeholder="What you're buying"></td>
                        <td><input name="line_sku[]" value="<?=esc_attr($s)?>" aria-label="SKU"></td>
                        <td><input name="line_qty[]" value="<?=esc_attr($q)?>" inputmode="decimal" aria-label="Quantity" class="num" data-q></td>
                        <td><input name="line_price[]" value="<?=esc_attr($p)?>" inputmode="decimal" aria-label="Unit price" class="num" data-p></td>
                        <td class="num" data-amt>$0.00</td>
                        <td><button type="button" class="icon-btn" data-remove aria-label="Remove line"><?=nqt_icon('x',16)?></button></td>
                    </tr>
                <?php endforeach?>
                </tbody>
            </table>
            </div>
            <button type="button" class="btn ghost small" data-add-line><?=nqt_icon('plus',16)?>Add a line</button>
            <div class="totals">
                <label>Sales tax<span class="money-in"><input name="tax" inputmode="decimal" value="<?=esc_attr($val('tax','0'))?>" data-tax><span>%</span></span></label>
                <label>Shipping<span class="money-in"><span>$</span><input name="shipping" inputmode="decimal" value="<?=esc_attr($val('shipping','0'))?>" data-ship></span></label>
                <p><span>Subtotal</span><b data-subtotal>$0.00</b></p>
                <p class="grand"><span>Total</span><b data-total>$0.00</b></p>
            </div>
        </section>
        <section class="card">
            <h2 class="h-card">Details</h2>
            <label class="full"><span>Why we need it <small>Only your team sees this</small></span><textarea name="reason" rows="2"><?=esc_textarea(nq_old_text('reason',$po?(string)nq_meta($po,'reason'):''))?></textarea></label>
            <div class="grid2">
                <label>Ship to<textarea name="ship_to" rows="3"><?=esc_textarea(nq_old_text('ship_to',$po?(string)nq_meta($po,'ship_to'):(string)nq_meta($org,'address')))?></textarea></label>
                <label><span>Note to the vendor <small>Printed on the order</small></span><textarea name="notes" rows="3"><?=esc_textarea(nq_old_text('notes',$po?(string)nq_meta($po,'notes'):''))?></textarea></label>
            </div>
            <label class="drop">Quote or estimate <small>PDF, JPG or PNG up to <?=esc_html(nq_size_label(nq_upload_limit()))?></small><input type="file" name="quote_file" accept=".pdf,.jpg,.jpeg,.png"></label>
            <?php $q=$po?nq_meta($po,'quote'):null;if(is_array($q)):?><p class="attach"><?=nqt_icon('paperclip',16)?><?=esc_html($q['name'])?> <label class="check"><input type="checkbox" name="remove_quote" value="1"> Remove</label></p><?php endif?>
        </section>
    </div>
    <aside class="po-form-side">
        <section class="slip-card sticky">
            <h2><?=nqt_icon('route',18)?>This order will need</h2>
            <ol class="route" data-route-out aria-live="polite"></ol>
            <p class="small-print" data-route-note></p>
            <div class="bud mini" data-bud hidden><p><b data-bud-name></b><span data-bud-text></span></p><div class="bud-bar" data-bud-bar><i class="c"></i><i class="p"></i></div><small data-bud-warn></small></div>
            <div class="form-btns">
                <button class="btn primary wide" type="submit" name="intent" value="submit"><?=nqt_icon('send',18)?>Send for approval</button>
                <button class="btn ghost wide" type="submit" name="intent" value="draft">Save as draft</button>
            </div>
            <p class="small-print">You can't approve your own order. If a step would go to you, the other owners and finance admins sign it.</p>
        </section>
    </aside>
</form>
