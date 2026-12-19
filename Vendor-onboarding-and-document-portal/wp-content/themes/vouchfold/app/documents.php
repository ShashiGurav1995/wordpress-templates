<?php defined('ABSPATH') || exit;
$show=vf_query('show','review');
$tabs=['review'=>'To review','expiring'=>'Expiring','expired'=>'Expired','missing'=>'Not sent','all'=>'All'];
if(!isset($tabs[$show]))$show='review';
$rows=[];$counts=array_fill_keys(array_keys($tabs),0);
foreach(vf_visible_vendors($org,$uid,['meta_query'=>[['key'=>'_vf_state','value'=>['archived','rejected'],'compare'=>'NOT IN']]]) as $v){
    $docs=vf_current_docs($v);
    foreach(vf_items($v) as $it){
        $d=$docs[$it['key']]??null;
        $st=vf_doc_state($d);
        $tags=['all'];
        if($st==='uploaded')$tags[]='review';
        if($st==='expired')$tags[]='expired';
        if(vf_doc_expiring($d,$org))$tags[]='expiring';
        if(in_array($st,['missing','rejected'],true) && $it['required'])$tags[]='missing';
        foreach($tags as $t)$counts[$t]++;
        if(in_array($show,$tags,true))$rows[]=[$v,$it,$d,$st];
    }
}
if(in_array($show,['expiring','expired'],true))usort($rows,fn($a,$b)=>strcmp((string)vf_meta($a[2],'expires'),(string)vf_meta($b[2],'expires')));
?>
<div class="list-top" data-reveal>
    <nav class="tabs" aria-label="Filter documents">
        <?php foreach($tabs as $k=>$label):?>
            <a href="<?=esc_url(vf_app_url('documents',0,['show'=>$k]))?>" <?=$show===$k?'aria-current="page"':''?>><?=esc_html($label)?><span><?=(int)$counts[$k]?></span></a>
        <?php endforeach?>
    </nav>
    <?php if(vf_can('reports.export')):?>
    <div class="list-tools">
        <?php if(vf_limit($org,'export')):?>
            <a class="btn sm ghost" href="<?=esc_url(wp_nonce_url(vf_app_url('export',0,['what'=>'documents']),'vf_export'))?>"><?=vft_icon('download',15)?>Export documents</a>
        <?php else:?>
            <a class="btn sm ghost locked" href="<?=esc_url(vf_app_url('billing'))?>" title="Exports come with Growth and Scale"><?=vft_icon('lock',15)?>Export</a>
        <?php endif?>
    </div>
    <?php endif?>
</div>
<section class="card" data-reveal style="--d:.05s">
<?php if($rows):?>
    <div class="table-wrap">
    <table class="list docs-t">
        <thead><tr><th scope="col">Vendor</th><th scope="col">Document</th><th scope="col">Status</th><th scope="col">Expires</th><th scope="col">Updated</th><th scope="col"><span class="sr">Open</span></th></tr></thead>
        <tbody data-stagger>
        <?php foreach($rows as [$v,$it,$d,$st]): $exp=$d?(string)vf_meta($d,'expires'):'';?>
            <tr>
                <th scope="row"><a class="who-cell" href="<?=esc_url(vf_app_url('vendor',$v->ID).'#doc-'.$it['key'])?>"><?=vft_avatar(vf_name($v->ID),$v->ID,30)?><span><b><?=esc_html(vf_name($v->ID))?></b><small><?=esc_html(VF_STATES[vf_meta($v,'state')])?></small></span></a></th>
                <td><?=vft_icon($it['icon'],16)?> <?=esc_html($it['label'])?><?=$it['required']?'':' <span class="opt">Optional</span>'?></td>
                <td><?=vft_doc_state($d,$org,$it)?></td>
                <td><?php if($exp): $days=vf_days_until($exp);?><span class="<?=$days<0?'late':($days<=30?'soon':'')?>"><?=esc_html(vf_date_label($exp,'M j, Y'))?></span><?php else:?>–<?php endif?></td>
                <td><?=$d?esc_html(vf_ago($d->post_date)):'–'?></td>
                <td class="num"><?php if($d && vf_meta($d,'kind')==='upload'):?><a class="icon-btn sm" href="<?=esc_url(vf_app_url('file',$d->ID))?>" target="_blank" rel="noopener" title="Open file"><?=vft_icon('external-link',15)?><span class="sr">Open file</span></a><?php endif?><?php if($st==='uploaded' && vf_can('doc.review')):?><a class="btn sm ghost" href="<?=esc_url(vf_app_url('vendor',$v->ID).'#doc-'.$it['key'])?>">Review</a><?php endif?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
<?php else:?>
    <div class="empty-state"><span class="es-art" aria-hidden="true"><?=vft_icon('folder-check',42)?></span><p><?=['review'=>'Nothing waiting for review.','expiring'=>'Nothing expires in the next '.(int)vf_oset($org,'remind_days',30).' days.','expired'=>'No expired documents.','missing'=>'Every required document has been sent.','all'=>'No documents yet.'][$show]?></p></div>
<?php endif?>
</section>
<p class="small muted"><?=vft_icon('lock',13)?>Files are stored outside the public web folder and open only for signed-in teammates who can see the vendor.</p>
