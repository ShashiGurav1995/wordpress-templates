<?php defined('ABSPATH') || exit;
$show_arch=nq_query('archived')==='1';
$all=nq_vendors($org);
$list=array_filter($all,fn($v)=>$show_arch?(bool)nq_meta($v,'archived'):!nq_meta($v,'archived'));
$q=mb_strtolower(nq_query('q'));
if($q!=='')$list=array_filter($list,fn($v)=>str_contains(mb_strtolower(nq_name($v->ID).' '.nq_meta($v,'contact').' '.nq_meta($v,'email')),$q));
$pos=nq_posts('po',$org);
$stats=[];
foreach($pos as $p){
    $v=(int)nq_meta($p,'vendor');
    $stats[$v]??=['open'=>0,'spend'=>0,'last'=>''];
    if(in_array(nq_status($p),['approved','issued','partial'],true))$stats[$v]['open']++;
    if(in_array(nq_status($p),NQ_COMMITTED,true)){$stats[$v]['spend']+=nq_total($p);$stats[$v]['last']=max($stats[$v]['last'],(string)nq_meta($p,'approved_at'));}
}
?>
<header class="app-head">
    <div><h1 class="h-app">Vendors</h1><p class="sub">The businesses you buy from, with their terms and what you've spent with them.</p></div>
    <?php if(nq_can('vendors.edit')):?><a class="btn primary" href="<?=esc_url(nq_app_url('vendor'))?>"><?=nqt_icon('plus',18)?>Add vendor</a><?php endif?>
</header>
<form class="filters" method="get" action="<?=esc_url(nq_app_url('vendors'))?>">
    <label class="sr" for="v-q">Search vendors</label><input id="v-q" type="search" name="q" placeholder="Search vendors" value="<?=esc_attr(nq_query('q'))?>">
    <label class="check"><input type="checkbox" name="archived" value="1" <?=checked($show_arch,true,false)?> data-autosubmit> Show archived</label>
</form>
<?php if(!$list):?>
    <div class="empty"><?=nqt_icon('store',40)?><h2 class="h-card"><?=$all?'No vendors match':'No vendors yet'?></h2><p><?=$all?'Clear the search to see them all.':'Add the businesses you buy from regularly, with their email so approved orders can go straight to them.'?></p><?php if(!$all && nq_can('vendors.edit')):?><a class="btn primary" href="<?=esc_url(nq_app_url('vendor'))?>">Add vendor</a><?php endif?></div>
<?php else:?>
<div class="table-scroll">
<table class="list">
    <thead><tr><th scope="col">Vendor</th><th scope="col">Category</th><th scope="col">Terms</th><th scope="col" class="num">Open orders</th><th scope="col" class="num">Approved spend</th><th scope="col">Last order</th></tr></thead>
    <tbody>
    <?php foreach($list as $v): $s=$stats[$v->ID]??['open'=>0,'spend'=>0,'last'=>''];?>
    <tr data-href="<?=esc_url(nq_app_url('vendor',$v->ID))?>">
        <td><a href="<?=esc_url(nq_app_url('vendor',$v->ID))?>"><b><?=esc_html(nq_name($v->ID))?></b><span><?=esc_html(nq_meta($v,'contact'))?><?=nq_meta($v,'email')?', '.esc_html(nq_meta($v,'email')):''?></span></a></td>
        <td><?=esc_html(nq_meta($v,'category'))?></td>
        <td><?=esc_html(nq_meta($v,'terms'))?></td>
        <td class="num"><?=$s['open']?></td>
        <td class="num"><?=esc_html(nq_money($s['spend']))?></td>
        <td><?=$s['last']?esc_html(nq_date_label($s['last'],'M j, Y')):'Never'?></td>
    </tr>
    <?php endforeach?>
    </tbody>
</table>
</div>
<?php endif?>
