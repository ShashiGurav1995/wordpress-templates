<?php defined('ABSPATH') || exit;
$customers=tl_posts('customer',$org,['orderby'=>'title','order'=>'ASC']);
$subs=tl_posts('sub',$org);
$invs=tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'paid']]]);
$by=[];
foreach($subs as $s){
    $c=(int)tl_meta($s,'customer');
    $by[$c]['subs'][]=$s;
    $by[$c]['mrr']=($by[$c]['mrr']??0)+(float)tl_meta($s,'mrr');
}
foreach($invs as $i){ $c=(int)tl_meta($i,'customer'); $by[$c]['paid']=($by[$c]['paid']??0)+(float)tl_meta($i,'total'); }
$q=mb_strtolower(tl_query('q'));
if($q)$customers=array_filter($customers,fn($c)=>str_contains(mb_strtolower($c->post_title.' '.tl_meta($c,'email').' '.tl_meta($c,'company')),$q));
$open=tl_query('open')==='new'?'new':(int)tl_query('open');
$sel=is_int($open) && $open?tl_get('customer',$open):null;
$manage=tl_can('sub.manage');
$show_form=$manage && ($open==='new' || $sel || tl_error('customer_save'));
$f=fn($k,$d='')=>tl_old($k,$sel?$d:'');
?>
<div class="list-head">
    <form class="search" method="get" action="<?=esc_url(tl_app_url('customers'))?>"><label><span class="sr">Search customers</span><?=tlt_icon('search',18)?><input type="search" name="q" value="<?=esc_attr(tl_query('q'))?>" placeholder="Search by name, email or company"></label></form>
    <?php if($manage):?><a class="btn primary" href="<?=esc_url(tl_app_url('customers',0,['open'=>'new']))?>"><?=tlt_icon('user-plus',17)?>Add customer</a><?php endif?>
</div>
<?php tlt_error('customer_delete')?>
<div class="split<?=$show_form || $sel?' has-side':''?>">
    <section class="panel flush">
    <?php if($customers):?>
        <div class="table-scroll"><table class="data">
            <thead><tr><th scope="col">Customer</th><th scope="col">Subscriptions</th><th scope="col" class="num">MRR</th><th scope="col" class="num">Paid to date</th><th scope="col">Payment method</th></tr></thead>
            <tbody>
            <?php foreach($customers as $c): $b=$by[$c->ID]??[]; $live=array_filter($b['subs']??[],fn($s)=>in_array(tl_meta($s,'status'),TL_LIVE,true));?>
                <tr class="<?=$sel && $sel->ID===$c->ID?'is-sel':''?>">
                    <td><a class="row-link" href="<?=esc_url(tl_app_url('customers',0,['open'=>$c->ID,'q'=>tl_query('q')]))?>"><b><?=esc_html($c->post_title)?></b><small><?=esc_html(tl_meta($c,'email'))?></small></a></td>
                    <td><?=count($live)?> live<?=count($b['subs']??[])>count($live)?' <small class="muted">'.(count($b['subs'])-count($live)).' ended</small>':''?></td>
                    <td class="num mono"><?=esc_html(tl_money($b['mrr']??0))?></td>
                    <td class="num mono"><?=esc_html(tl_money($b['paid']??0))?></td>
                    <td><span class="card-tag c-<?=esc_attr(tl_meta($c,'card'))?>"><?=tlt_icon(tl_meta($c,'card')==='none'?'mail':'credit-card',15)?><?=esc_html(TL_CARDS[tl_meta($c,'card')]??'')?></span></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table></div>
    <?php else:?>
        <div class="empty-state"><?=tlt_icon('users',28)?><p><?=$q?'No customers match that search.':'No customers yet. Add one here, or while starting a subscription.'?></p></div>
    <?php endif?>
    </section>
    <?php if($show_form || $sel):?>
    <aside class="panel side-panel">
        <a class="icon-btn close-side" href="<?=esc_url(tl_app_url('customers',0,['q'=>tl_query('q')]))?>" title="Close"><?=tlt_icon('x',18)?><span class="sr">Close</span></a>
        <?php if($show_form):?>
        <h2><?=$sel?'Edit '.esc_html($sel->post_title):'New customer'?></h2>
        <form method="post" class="stack">
            <?php tlt_nonce('customer_save'); tlt_error('customer_save')?>
            <?php if($sel):?><input type="hidden" name="customer_id" value="<?=(int)$sel->ID?>"><?php endif?>
            <label class="field"><span>Name</span><input name="cust_name" required value="<?=esc_attr($f('cust_name',$sel?$sel->post_title:''))?>"></label>
            <label class="field"><span>Billing email</span><input type="email" name="cust_email" required value="<?=esc_attr($f('cust_email',$sel?tl_meta($sel,'email'):''))?>"></label>
            <div class="field-row">
                <label class="field"><span>Company <em>Optional</em></span><input name="cust_company" value="<?=esc_attr($f('cust_company',$sel?tl_meta($sel,'company'):''))?>"></label>
                <label class="field"><span>Country <em>Optional</em></span><input name="country" value="<?=esc_attr($f('country',$sel?tl_meta($sel,'country'):''))?>"></label>
            </div>
            <label class="field"><span>Payment method <em>Test mode</em></span><select name="card"><?php foreach(TL_CARDS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('card',$sel?tl_meta($sel,'card'):'ok'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <p class="hint">Switching a declining card to one that pays is how you test a customer updating their card. With a real provider connected, the customer does this themselves.</p>
            <label class="field"><span>Notes <em>Only your team sees these</em></span><textarea name="cust_notes" rows="3"><?=esc_textarea(tl_old('cust_notes',$sel?tl_meta($sel,'notes'):''))?></textarea></label>
            <button class="btn primary block" type="submit">Save customer</button>
        </form>
        <?php else:?>
        <h2><?=esc_html($sel->post_title)?></h2>
        <dl class="facts">
            <div><dt>Email</dt><dd><?=esc_html(tl_meta($sel,'email'))?></dd></div>
            <div><dt>Company</dt><dd><?=esc_html(tl_meta($sel,'company')?:'None')?></dd></div>
            <div><dt>Country</dt><dd><?=esc_html(tl_meta($sel,'country')?:'None')?></dd></div>
            <div><dt>Payment method</dt><dd><?=esc_html(TL_CARDS[tl_meta($sel,'card')]??'')?></dd></div>
        </dl>
        <?php endif?>
        <?php if($sel):?>
        <h3 class="side-h">Subscriptions</h3>
        <ul class="mini-list">
            <?php foreach($by[$sel->ID]['subs']??[] as $s):?><li><a href="<?=esc_url(tl_app_url('subscription',$s->ID))?>"><span><b><?=esc_html(tl_meta($s,'plan_name'))?></b>x<?=(int)tl_meta($s,'qty')?></span><?=tlt_status(tl_meta($s,'status'))?></a></li><?php endforeach?>
            <?php if(empty($by[$sel->ID]['subs'])):?><li class="empty">No subscriptions yet.</li><?php endif?>
        </ul>
        <?php if($manage):?><a class="btn ghost block" href="<?=esc_url(tl_app_url('subscription',0,['customer'=>$sel->ID]))?>"><?=tlt_icon('plus',17)?>Start a subscription</a><?php endif?>
        <?php if(tl_can('invoice.void')):?>
        <form method="post" data-confirm="Delete <?=esc_attr($sel->post_title)?> and their ended subscriptions?"><?php tlt_nonce('customer_delete')?><input type="hidden" name="customer_id" value="<?=(int)$sel->ID?>"><button class="link-btn danger" type="submit"><?=tlt_icon('trash-2',15)?>Delete customer</button></form>
        <?php endif?>
        <?php endif?>
    </aside>
    <?php endif?>
</div>
