<?php defined('ABSPATH') || exit;
$all=nq_visible_pos($org,$uid);
$tabs=['open'=>['Open',['draft','pending','changes','approved','issued','partial','received']],'pending'=>['In approval',['pending']],'changes'=>['Returned',['changes']],'approved'=>['Ready to send',['approved']],
    'issued'=>['Sent',['issued','partial']],'received'=>['Received',['received']],'closed'=>['Closed',['closed']],'draft'=>['Drafts',['draft']],'stopped'=>['Rejected or cancelled',['rejected','cancelled']],'all'=>['All',array_keys(NQ_STATUS)]];
$tab=nq_query('status','open');
if(!isset($tabs[$tab]))$tab='open';
$q=mb_strtolower(nq_query('q'));
$dept=nq_query('dept');
$mine=nq_query('mine')==='1';
$counts=[];
foreach($tabs as $k=>[,$sts])$counts[$k]=count(array_filter($all,fn($p)=>in_array(nq_status($p),$sts,true)));
$rows=array_filter($all,function($p)use($tabs,$tab,$q,$dept,$mine,$uid){
    if(!in_array(nq_status($p),$tabs[$tab][1],true))return false;
    if($dept!=='' && nq_meta($p,'dept')!==$dept)return false;
    if($mine && (int)nq_meta($p,'requester')!==$uid)return false;
    if($q!==''){
        $hay=mb_strtolower(nq_number($p).' '.nq_name($p->ID).' '.nq_name((int)nq_meta($p,'vendor')).' '.nq_member_name((int)nq_meta($p,'requester')).' '.implode(' ',array_column(nq_lines($p),'desc')));
        if(!str_contains($hay,$q))return false;
    }
    return true;
});
if($q!=='' && !$rows && $tab!=='all'){$tab='all';$rows=array_filter($all,fn($p)=>str_contains(mb_strtolower(nq_number($p).' '.nq_name($p->ID).' '.nq_name((int)nq_meta($p,'vendor'))),$q));}
?>
<header class="app-head">
    <div><h1 class="h-app">Purchase orders</h1><p class="sub"><?=nq_can('po.view')?'Every order in the workspace.':'The orders you raised, and any you were asked to approve.'?></p></div>
    <div class="head-actions">
        <?php if(nq_can('data.export')):?><a class="btn ghost" href="<?=esc_url(nq_limit($org,'csv')?nq_app_url('export'):nq_app_url('billing'))?>"><?=nqt_icon('download',17)?><?=nq_limit($org,'csv')?'Export CSV':'Export (Team plan)'?></a><?php endif?>
        <?php if(nq_can('po.create')):?><a class="btn primary" href="<?=esc_url(nq_app_url('new'))?>"><?=nqt_icon('plus',18)?>New purchase order</a><?php endif?>
    </div>
</header>
<nav class="seg" aria-label="Filter by status">
    <?php foreach($tabs as $k=>[$label]): if($k!=='open' && $k!=='all' && !$counts[$k])continue;?>
    <a href="<?=esc_url(nq_app_url('orders',0,['status'=>$k,'dept'=>$dept,'q'=>nq_query('q'),'mine'=>$mine?1:'']))?>" <?=$tab===$k?'aria-current="page"':''?>><?=esc_html($label)?><em><?=$counts[$k]?></em></a>
    <?php endforeach?>
</nav>
<form class="filters" method="get" action="<?=esc_url(nq_app_url('orders'))?>">
    <input type="hidden" name="status" value="<?=esc_attr($tab)?>">
    <label class="sr" for="f-q">Search</label><input id="f-q" type="search" name="q" placeholder="Search" value="<?=esc_attr(nq_query('q'))?>">
    <label class="sr" for="f-d">Department</label>
    <select id="f-d" name="dept" data-autosubmit><option value="">Every department</option><?php foreach(array_keys(nq_departments($org)) as $d):?><option <?=selected($dept,$d,false)?>><?=esc_html($d)?></option><?php endforeach?></select>
    <label class="check"><input type="checkbox" name="mine" value="1" <?=checked($mine,true,false)?> data-autosubmit> Only mine</label>
    <button class="btn ghost small" type="submit">Filter</button>
</form>
<?php if(!$rows):?>
    <div class="empty">
        <?=nqt_icon('receipt',40)?>
        <h2 class="h-card"><?=$all?'No orders match':'No purchase orders yet'?></h2>
        <p><?=$all?'Try another status or clear the search.':'Raise the first one. It goes to the right approvers on its own.'?></p>
        <?php if(!$all && nq_can('po.create')):?><a class="btn primary" href="<?=esc_url(nq_app_url('new'))?>">New purchase order</a><?php endif?>
    </div>
<?php else:?>
<div class="table-scroll">
<table class="list">
    <thead><tr><th scope="col">Order</th><th scope="col">Vendor</th><th scope="col">Department</th><th scope="col">Requested by</th><th scope="col">Status</th><th scope="col" class="num">Total</th></tr></thead>
    <tbody>
    <?php foreach($rows as $p): $st=nq_status($p);$i=nq_current_step($p);?>
        <tr data-href="<?=esc_url(nq_app_url('order',$p->ID))?>">
            <td><a href="<?=esc_url(nq_app_url('order',$p->ID))?>"><b><?=esc_html(nq_number($p))?></b><span><?=esc_html(nq_name($p->ID))?></span></a></td>
            <td><?=esc_html(nq_name((int)nq_meta($p,'vendor')))?></td>
            <td><?=esc_html(nq_meta($p,'dept'))?></td>
            <td><?=nqt_avatar(nq_member_name((int)nq_meta($p,'requester')),24)?> <?=esc_html(nq_member_name((int)nq_meta($p,'requester')))?></td>
            <td><?=nqt_status($p)?><?php if($st==='pending' && $i!==null):?><small class="with">with <?=esc_html(nq_who_label(nq_chain($p)[$i]['who'],$org,(string)nq_meta($p,'dept')))?></small><?php endif?></td>
            <td class="num"><?=esc_html(nq_money(nq_total($p),true))?></td>
        </tr>
    <?php endforeach?>
    </tbody>
</table>
</div>
<?php endif?>
