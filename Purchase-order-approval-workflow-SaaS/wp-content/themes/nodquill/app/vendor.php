<?php defined('ABSPATH') || exit;
$v=$vendor;
$edit=nq_can('vendors.edit');
$f=fn($k,$d='')=>nq_old($k,$v?(string)nq_meta($v,$k):$d);
$pos=$v?nq_visible_pos($org,$uid,['meta_query'=>[['key'=>'_nq_vendor','value'=>$v->ID]]]):[];
?>
<header class="app-head">
    <div>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(nq_app_url('vendors'))?>">Vendors</a><?=nqt_icon('chevron-right',14)?><span><?=$v?esc_html(nq_name($v->ID)):'New'?></span></nav>
        <h1 class="h-app"><?=$v?esc_html(nq_name($v->ID)):'Add a vendor'?><?=$v && nq_meta($v,'archived')?' <span class="chip st-cancelled">Archived</span>':''?></h1>
        <?php if($v):?><p class="sub"><?=esc_html(nq_money(nq_vendor_spend($v)))?> approved spend across <?=count($pos)?> <?=count($pos)===1?'order':'orders'?></p><?php endif?>
    </div>
    <?php if($v && nq_can('po.create') && !nq_meta($v,'archived')):?><a class="btn primary" href="<?=esc_url(nq_app_url('new',0,['vendor'=>$v->ID]))?>"><?=nqt_icon('plus',18)?>New order to this vendor</a><?php endif?>
</header>
<div class="split">
    <section class="card">
        <h2 class="h-card"><?=$edit?'Details':'Contact'?></h2>
        <?php if($edit):?>
        <form method="post" class="form grid2">
            <?php nqt_nonce('vendor_save')?><?php nqt_error('vendor_save')?>
            <input type="hidden" name="vendor_id" value="<?=$v?$v->ID:0?>">
            <input type="hidden" name="back" value="<?=esc_attr(nq_query('back'))?>">
            <label class="full">Business name<input name="vendor_name" required value="<?=esc_attr(nq_old('vendor_name',$v?nq_name($v->ID):''))?>"></label>
            <label>Contact person<input name="contact" value="<?=esc_attr($f('contact'))?>"></label>
            <label>Email for orders<input type="email" name="vendor_email" value="<?=esc_attr($f('email'))?>"></label>
            <label>Phone<input name="phone" type="tel" value="<?=esc_attr($f('phone'))?>"></label>
            <label>Payment terms<select name="terms"><?php foreach(NQ_TERMS as $t):?><option <?=selected($f('terms','Net 30'),$t,false)?>><?=esc_html($t)?></option><?php endforeach?></select></label>
            <label>Usual category<select name="vendor_category"><?php foreach(NQ_CATEGORIES as $c):?><option <?=selected($f('category'),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            <label>Address<textarea name="vendor_address" rows="3"><?=esc_textarea(nq_old_text('vendor_address',$v?(string)nq_meta($v,'address'):''))?></textarea></label>
            <label class="full"><span>Notes <small>Only your team sees these</small></span><textarea name="vendor_notes" rows="2"><?=esc_textarea(nq_old_text('vendor_notes',$v?(string)nq_meta($v,'vnotes'):''))?></textarea></label>
            <button class="btn primary" type="submit"><?=$v?'Save vendor':'Add vendor'?></button>
        </form>
        <?php if($v):?><form method="post" class="danger-zone"><?php nqt_nonce('vendor_archive')?><input type="hidden" name="vendor_id" value="<?=$v->ID?>"><button class="btn ghost small" type="submit"><?=nqt_icon(nq_meta($v,'archived')?'archive-restore':'archive',16)?><?=nq_meta($v,'archived')?'Restore vendor':'Archive vendor'?></button><small>Archived vendors can't get new orders. Their history stays.</small></form><?php endif?>
        <?php else:?>
        <dl class="dl">
            <div><dt>Contact</dt><dd><?=esc_html(nq_meta($v,'contact')?:'Not set')?></dd></div>
            <div><dt>Email</dt><dd><?=esc_html(nq_meta($v,'email')?:'Not set')?></dd></div>
            <div><dt>Phone</dt><dd><?=esc_html(nq_meta($v,'phone')?:'Not set')?></dd></div>
            <div><dt>Terms</dt><dd><?=esc_html(nq_meta($v,'terms'))?></dd></div>
        </dl>
        <?php endif?>
    </section>
    <?php if($v):?>
    <section class="card">
        <h2 class="h-card">Orders</h2>
        <?php if(!$pos):?><p class="empty-line">No orders to this vendor yet.</p><?php else:?>
        <ul class="po-rows">
            <?php foreach($pos as $p):?><li><a href="<?=esc_url(nq_app_url('order',$p->ID))?>"><span class="pr-main"><b><?=esc_html(nq_number($p))?></b> <?=esc_html(nq_name($p->ID))?><small><?=esc_html(nq_date_label((string)nq_meta($p,'created'),'M j, Y'))?></small></span><span class="pr-amt"><?=esc_html(nq_money(nq_total($p)))?><?=nqt_status($p)?></span></a></li><?php endforeach?>
        </ul>
        <?php endif?>
    </section>
    <?php endif?>
</div>
