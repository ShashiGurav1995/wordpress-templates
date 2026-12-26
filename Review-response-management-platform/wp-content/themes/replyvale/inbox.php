<?php defined('ABSPATH') || exit;
if($tab==='dashboard'||$tab==='inbox'):
    $table=vale_table('reviews');
    $condition=$wpdb->prepare("org=%d",$org->id);
    $page_no=max(1,absint(vale_get('pg')));
    $limit=$tab==='dashboard'?5:20;
    $stage=vale_get('stage');$q=vale_get('q');
    if($tab==='dashboard'):
        $stats=$wpdb->get_row("SELECT COUNT(*) total, SUM(stage='Replied') replied, SUM(stage='Pending') pending, SUM(stage!='Replied' AND rating<=3) urgent FROM $table WHERE $condition");
        $rate=$stats->total?round($stats->replied/$stats->total*100):0; ?>
    <div class="metrics">
    <?php foreach([['Open reviews',$stats->total-$stats->replied,'Open','inbox'],['Awaiting approval',(int)$stats->pending,'Pending','clock-3'],['3 stars or less',(int)$stats->urgent,'Low','star'],['Reply rate',$rate.'%','Replied','circle-check']] as [$metric,$value,$filter,$icon]):?>
        <a href="<?=rv_app('inbox',['stage'=>$filter])?>" class="card"><span><?=rv_icon($icon)?><?=$metric?></span><strong><?=$value?></strong></a>
    <?php endforeach;?></div>
    <div class="bar"><h3>Recently updated</h3><a class="text-link" href="<?=rv_app('inbox')?>">View all <?=rv_icon('arrow-right')?></a></div>
    <?php else:
        if(in_array($stage,['New','Draft','Pending','Approved','Replied'],true)) $condition.=$wpdb->prepare(' AND stage=%s',$stage);
        if(in_array($stage,['Open','Low'],true)) $condition.=" AND stage!='Replied'";
        if($stage==='Low') $condition.=' AND rating<=3';
        if($stage==='Mine') $condition.=$wpdb->prepare(' AND assignee=%d',$m->account);
        if($q!==''){
            $term='%'.$wpdb->esc_like($q).'%';
            $condition.=$wpdb->prepare(' AND (reviewer LIKE %s OR body LIKE %s OR platform LIKE %s)',$term,$term,$term);
        }?>
    <form class="inline" method="get">
        <input type="hidden" name="tab" value="inbox"><input type="search" aria-label="Search reviews" placeholder="Reviewer, platform or text" name="q" value="<?=esc_attr($q)?>">
        <select name="stage" aria-label="Review status"><?php foreach([''=>'All reviews','Open'=>'Open reviews','Mine'=>'Assigned to me','New'=>'Needs reply','Draft'=>'Draft','Pending'=>'In review','Approved'=>'Approved','Replied'=>'Replied','Low'=>'Open · 1–3 stars'] as $key=>$label):?><option value="<?=$key?>" <?php selected($key,$stage);?>><?=$label?></option><?php endforeach;?></select>
        <button class="btn light"><?=rv_icon('search')?>Filter</button>
    </form>
    <?php endif;
    $offset=($page_no-1)*$limit;
    $list=$wpdb->get_results("SELECT * FROM $table WHERE $condition ORDER BY updated DESC,id DESC LIMIT ".($limit+1)." OFFSET ".intval($offset));?>
    <div class="card list">
    <?php foreach(array_slice($list,0,$limit) as $review):?>
    <a href="<?=rv_app('review',['id'=>$review->id])?>" class="review-line">
        <div><strong><?=esc_html($review->reviewer)?></strong> <?=rv_stars($review->rating)?><p><?=esc_html(wp_trim_words($review->body,14))?></p>
        <small><?=esc_html($review->platform.' · '.($names[$review->assignee]??'Unassigned'))?> · <?=rv_time($review->updated)?></small></div>
        <span class="tag <?=$review->stage==='Replied'?'done':''?>"><?=rv_stage($review->stage)?></span><?=rv_icon('chevron-right')?>
    </a>
    <?php endforeach;
    if(!$list):?><div class="empty"><?=rv_icon('inbox',36)?><h3><?=$q||$stage?'No matching reviews':'Your inbox is ready'?></h3>
    <?php if($q||$stage):?><a class="text-link" href="<?=rv_app('inbox')?>">Clear filters</a>
    <?php else:?><p>Start with a customer review from any platform.</p><a href="<?=rv_app('edit')?>" class="btn">Add your first review</a><?php endif;?></div><?php endif;?>
    </div>
    <?php if($tab==='inbox'):?><div class="bar"><?php if($page_no>1):?><a href="<?=rv_app('inbox',['stage'=>$stage,'q'=>$q,'pg'=>$page_no-1])?>">← Previous</a><?php endif;if(count($list)>$limit):?><a href="<?=rv_app('inbox',['stage'=>$stage,'q'=>$q,'pg'=>$page_no+1])?>">Next →</a><?php endif;?></div><?php endif;
elseif((!$r && ($id||$tab==='review')) || ($tab==='edit' && $id && !$manage)):?>
<p class="card">This review is unavailable.</p>
<?php elseif($tab==='edit'):?>
<form method="post" class="card stack">
<?php vale_form('record');rv_fields($r); if($r):?><p>Saving changes resets approval and returns any response to drafts.</p><?php endif;?>
<label>Reviewer name<input name="reviewer" maxlength="120" required value="<?=esc_attr($r->reviewer??'')?>"></label>
<div class="pair"><label>Platform<select name="platform"><?php foreach(vale_sources() as $source):?><option <?php selected($source,$r->platform??'');?>><?=$source?></option><?php endforeach;?></select></label>
<label>Rating<select name="rating"><?php foreach(range(5,1) as $rating):?><option value="<?=$rating?>" <?php selected($rating,$r->rating??5);?>><?=$rating?> star<?=$rating>1?'s':''?></option><?php endforeach;?></select></label></div>
<label>Review<textarea name="body" rows="5" required maxlength="5000"><?=esc_textarea($r->body??'')?></textarea></label>
<label>Original review link (optional)<input type="url" name="link" placeholder="https://" value="<?=esc_attr($r->link??'')?>"></label>
<label>Assign to<select name="assignee"><?php foreach($names as $account=>$name):?><option value="<?=(int)$account?>" <?php selected($account,$r->assignee??0);?>><?=esc_html($name)?></option><?php endforeach;?></select></label>
<button class="btn"><?=$r?'Update review':'Save review'?> <?=rv_icon('arrow-right')?></button>
</form>
<?php else:
$editable=in_array($r->stage,['New','Draft'],true) && ($manage || !$r->assignee || $r->assignee===$m->account);?>
<section class="card stack">
<div class="bar"><h3><?=esc_html($r->reviewer)?></h3><span class="tag <?=$r->stage==='Replied'?'done':''?>"><?=rv_stage($r->stage)?></span></div>
<?=rv_stars($r->rating)?>
<p class="verbatim"><?=esc_html($r->body)?></p>
<small><?=esc_html($r->platform.' · '.($names[$r->assignee]??'Unassigned'))?> · <?=rv_time($r->updated)?></small>
<div class="inline">
<?php if($r->link):?><a class="text-link" target="_blank" rel="noopener noreferrer" href="<?=esc_url($r->link,['http','https'])?>">Open original <?=rv_icon('external-link',15)?></a><?php endif;?>
<?php if($manage):?><a class="text-link" href="<?=rv_app('edit',['id'=>$id])?>"><?=rv_icon('pencil',16)?>Edit review</a>
<form method="post"><?php vale_form('delete');rv_fields($r);?><button class="danger" data-confirm="Delete this review and its reply permanently?"><?=rv_icon('trash-2',16)?>Delete</button></form><?php endif;?>
</div></section>
<form class="card stack" method="post">
<?php vale_form('respond');rv_fields($r);?>
<label>Response<textarea id="reply" name="reply" placeholder="<?=$editable?'Draft your reply…':'No response yet'?>" rows="6" maxlength="5000" <?=$editable?'required':'readonly'?>><?=esc_textarea($r->reply)?></textarea></label>
<?php if($r->stage==='Approved'):?><p>Copy this response and post it on <?=esc_html($r->platform)?>. Then mark it as replied.</p>
<?php elseif($r->stage==='Pending'):?><p>A manager or owner needs to review this draft.</p>
<?php elseif(!$editable && !$manage && $r->stage!=='Replied'):?><p>Only the assigned contributor, a manager or the owner can edit this draft.</p><?php endif;?>
<div class="inline">
<?php if($editable):?><button class="btn light" name="step" value="Draft">Save draft</button><button class="btn" name="step" value="Pending">Request approval</button>
<?php elseif($manage):?>
<button class="btn light" name="step" value="Draft">Return to draft</button>
<?php if($r->stage==='Pending'):?><button class="btn" name="step" value="Approved">Approve reply</button>
<?php elseif($r->stage==='Approved'):?><button type="button" class="btn light" data-copy="reply"><?=rv_icon('copy')?>Copy reply</button><button class="btn" name="step" value="Replied">Mark as replied</button><?php endif;endif;?>
</div></form>
<?php endif;?>