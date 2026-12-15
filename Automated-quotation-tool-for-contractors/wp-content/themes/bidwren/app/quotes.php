<?php defined('ABSPATH') || exit;
$all=bw_posts('quote',$org);
$filters=['all'=>'All','draft'=>'Drafts','open'=>'Waiting on client','accepted'=>'Accepted','declined'=>'Declined','expired'=>'Expired'];
$filter=isset($filters[bw_query('show')])?bw_query('show'):'all';
$find=mb_strtolower(bw_query('find'));
$match=function($q,$f){
    $s=bw_meta($q,'state');
    return $f==='all' || ($f==='open'?in_array($s,BW_OPEN,true):$s===$f);
};
$rows=array_filter($all,fn($q)=>$match($q,$filter) && (!$find || str_contains(mb_strtolower(bw_meta($q,'client').' '.bw_meta($q,'number').' '.bw_meta($q,'job')),$find)));
$used=bw_quotes_this_month($org);$limit=bw_limit($org,'quotes');
?>
<?php foreach(['quote_delete','quote_duplicate','quote_send','quote_revert'] as $a)bwt_error($a)?>
<div class="list-head">
    <nav class="seg" aria-label="Filter quotes">
        <?php foreach($filters as $k=>$label): $n=count(array_filter($all,fn($q)=>$match($q,$k)));?>
        <a href="<?=esc_url(bw_app_url('quotes',0,['show'=>$k==='all'?'':$k,'find'=>bw_query('find')]))?>" <?=$filter===$k?'aria-current="page"':''?>><?=esc_html($label)?> <span><?=$n?></span></a>
        <?php endforeach?>
    </nav>
    <form class="search" role="search" method="get" action="<?=esc_url(bw_app_url('quotes'))?>">
        <?php if($filter!=='all'):?><input type="hidden" name="show" value="<?=esc_attr($filter)?>"><?php endif?>
        <label><?=bwt_icon('search',18)?><span class="sr">Search quotes</span><input type="search" name="find" placeholder="Client, number or job" value="<?=esc_attr(bw_query('find'))?>"></label>
    </form>
</div>
<?php if($limit):?><p class="usage-line"><?=bwt_icon('info',17)?><?=(int)$used?> of <?=(int)$limit?> Starter quotes used this month. <a href="<?=esc_url(bw_app_url('billing'))?>">Upgrade for unlimited quotes</a></p><?php endif?>
<?php if($rows):?>
<div class="table-scroll panel flush">
    <table class="data">
        <thead><tr><th scope="col">Quote</th><th scope="col">Client</th><th scope="col">Job</th><th scope="col" class="num">Total</th><th scope="col">Status</th><th scope="col">Valid until or start</th><th scope="col">Owner</th></tr></thead>
        <tbody>
        <?php foreach($rows as $q): $a=get_userdata($q->post_author); $s=bw_meta($q,'state');?>
            <tr>
                <td><a class="row-link" href="<?=esc_url(bw_app_url('quote',$q->ID))?>"><?=esc_html(bw_meta($q,'number'))?></a></td>
                <td><?=esc_html(bw_meta($q,'client'))?></td>
                <td><?=esc_html(bw_meta($q,'job'))?></td>
                <td class="num"><?=esc_html(bw_money(bw_meta($q,'total')))?></td>
                <td><?=bwt_status($s)?></td>
                <td><?=$s==='accepted'?(bw_meta($q,'start')?esc_html('Starts '.bw_date_label(bw_meta($q,'start'),'M j')):'Accepted'):esc_html(bw_date_label(bw_meta($q,'valid_until'),'M j, Y'))?></td>
                <td><?=$a?bwt_avatar($a->display_name,$a->ID,26).' <span class="who">'.esc_html($a->display_name).'</span>':''?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
</div>
<?php elseif($all):?>
    <p class="empty-state">No quotes match. <a href="<?=esc_url(bw_app_url('quotes'))?>">Clear the filters</a></p>
<?php else:?>
    <div class="empty-state big">
        <?=bwt_icon('ruler',34)?>
        <h2>Your first quote takes about two minutes</h2>
        <p>Pick a job template, enter the measurement and Bidwren fills in every line from your price book.</p>
        <?php if(bw_can('quote.create')):?><a class="btn primary" href="<?=esc_url(bw_app_url('quote'))?>"><?=bwt_icon('plus',18)?>Build a quote</a><?php endif?>
    </div>
<?php endif?>
