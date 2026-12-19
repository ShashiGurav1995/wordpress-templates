<?php defined('ABSPATH') || exit;
$q=mb_strtolower(vf_query('q'));
$st=vf_query('st');
$cat=vf_query('cat');
$all=vf_visible_vendors($org,$uid);
$counts=['all'=>0,'open'=>0]+array_fill_keys(array_keys(VF_STATES),0);
foreach($all as $v){
    $s=vf_meta($v,'state');
    $counts[$s]++;
    if($s!=='archived')$counts['all']++;
    if(in_array($s,VF_OPEN_STATES,true))$counts['open']++;
}
$list=array_filter($all,function($v) use($q,$st,$cat){
    $s=vf_meta($v,'state');
    if($st==='' && $s==='archived')return false;
    if($st==='open' && !in_array($s,VF_OPEN_STATES,true))return false;
    if($st!=='' && $st!=='open' && $s!==$st)return false;
    if($cat!=='' && vf_meta($v,'category')!==$cat)return false;
    if($q!=='' && !str_contains(mb_strtolower(vf_name($v->ID).' '.vf_meta($v,'contact_name').' '.vf_meta($v,'contact_email').' '.vf_meta($v,'legal_name')),$q))return false;
    return true;
});
$tabs=[''=>'All','open'=>'Onboarding','submitted'=>'In review','approved'=>'Approved','rejected'=>'Rejected','archived'=>'Archived'];
$cats=(array)vf_oset($org,'categories',[]);
$today=vf_today();
$can_export=vf_can('reports.export');
?>
<div class="list-top" data-reveal>
    <nav class="tabs" aria-label="Filter by status">
        <?php foreach($tabs as $k=>$label): $n=$k===''?$counts['all']:$counts[$k];?>
            <a href="<?=esc_url(vf_app_url('vendors',0,['st'=>$k,'q'=>vf_query('q'),'cat'=>$cat]))?>" <?=$st===$k?'aria-current="page"':''?>><?=esc_html($label)?><span><?=(int)$n?></span></a>
        <?php endforeach?>
    </nav>
    <div class="list-tools">
        <form class="filter-form" data-autosubmit>
            <input type="hidden" name="st" value="<?=esc_attr($st)?>"><?php if(vf_query('q')):?><input type="hidden" name="q" value="<?=esc_attr(vf_query('q'))?>"><?php endif?>
            <label><span class="sr">Category</span><select name="cat"><option value="">All categories</option><?php foreach($cats as $c):?><option <?=selected($cat,$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
        </form>
        <?php if($can_export):?>
            <?php if(vf_limit($org,'export')):?>
                <a class="btn sm ghost" href="<?=esc_url(wp_nonce_url(vf_app_url('export',0,['what'=>'vendors']),'vf_export'))?>"><?=vft_icon('download',15)?>Export approved</a>
            <?php else:?>
                <a class="btn sm ghost locked" href="<?=esc_url(vf_app_url('billing'))?>" title="Exports come with Growth and Scale"><?=vft_icon('lock',15)?>Export</a>
            <?php endif?>
        <?php endif?>
    </div>
</div>
<?php if(vf_query('q')):?><p class="muted small">Showing vendors matching “<?=esc_html(vf_query('q'))?>”. <a href="<?=esc_url(vf_app_url('vendors',0,['st'=>$st]))?>">Clear</a></p><?php endif?>

<section class="card" data-reveal style="--d:.05s">
<?php if($list):?>
    <div class="table-wrap">
    <table class="list vendors-t" data-sortable>
        <thead><tr><th scope="col">Vendor</th><th scope="col">Status</th><th scope="col">Progress</th><th scope="col">Checklist</th><th scope="col">Invited by</th><th scope="col">Due or approved</th></tr></thead>
        <tbody data-stagger>
        <?php foreach($list as $v): $p=vf_progress($v); $s=vf_meta($v,'state'); $inv=get_userdata((int)$v->post_author); $due=vf_meta($v,'due');?>
            <tr>
                <th scope="row"><a class="who-cell" href="<?=esc_url(vf_app_url('vendor',$v->ID))?>"><?=vft_avatar(vf_name($v->ID),$v->ID,34)?><span><b><?=esc_html(vf_name($v->ID))?></b><small><?=esc_html(vf_meta($v,'contact_name'))?><?=vf_meta($v,'category')?' · '.esc_html(vf_meta($v,'category')):''?></small></span></a></th>
                <td><?=vft_state($s)?><?php if($p['review'] && vf_can('doc.review')):?> <span class="tag rev"><?=(int)$p['review']?> to review</span><?php endif?><?php if($p['expired']):?> <span class="tag bad">expired doc</span><?php endif?></td>
                <td><span class="bar" style="--p:<?=(int)$p['pct']?>%"><i></i></span><small class="muted"><?=(int)$p['sent']?>/<?=(int)$p['need']?> docs<?=$p['profile']?'':' · details missing'?></small></td>
                <td><?=esc_html(vf_meta($v,'packet'))?></td>
                <td><?=esc_html($inv?$inv->display_name:'')?></td>
                <td><?php if($s==='approved'):?><?=esc_html(mysql2date('M j, Y',(string)vf_meta($v,'approved_at')))?><?php elseif($due):?><span class="<?=in_array($s,VF_OPEN_STATES,true) && $due<$today?'late':''?>"><?=esc_html(vf_date_label($due,'M j, Y'))?></span><?php else:?>–<?php endif?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
<?php else:?>
    <div class="empty-state">
        <span class="es-art" aria-hidden="true"><?=vft_mark(64)?></span>
        <p><?=$counts['all']?'No vendors match.':'No vendors yet.'?></p>
        <?php if(vf_can('vendor.invite')):?><a class="btn primary" href="<?=esc_url(vf_app_url('invite'))?>"><?=vft_icon('plus',17)?>Invite a vendor</a><?php endif?>
    </div>
<?php endif?>
</section>
<?php if(!vf_can('vendor.view_all')):?><p class="note small"><?=vft_icon('info',15)?>As a requester you see the vendors you invited.</p><?php endif?>
