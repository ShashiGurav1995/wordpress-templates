<?php defined('ABSPATH') || exit;
$docs=sw_visible_docs($org,$uid);
$mine=sw_review_queue($org,$uid);
$in_review=array_values(array_filter($docs,fn($d)=>sw_work_state($d)==='review' && !in_array($d,$mine,true)));
$sent=array_values(array_filter($docs,fn($d)=>(int)sw_meta($d,'work_by')===$uid && sw_work($d) && !sw_meta($d,'archived')));
$row=function($d)use($org){ $w=sw_work($d);$r=(int)sw_meta($d,'reviewer');?>
    <li><a href="<?=esc_url(sw_app_url('doc',$d->ID,['view'=>'draft']))?>">
        <?=swt_tab($org,(string)sw_meta($d,'space'),false)?>
        <span class="dr-main"><b><?=esc_html($w['title'])?></b><small><?=esc_html(sw_member_name((int)sw_meta($d,'work_by')))?>, <?=sw_live($d)?'version '.(sw_version($d)+1):'first version'?><?=$r && sw_work_state($d)==='review'?', reviewer '.esc_html(sw_member_name($r)):''?><?=sw_meta($d,'work_note')?'. '.esc_html(wp_trim_words((string)sw_meta($d,'work_note'),14)):''?></small></span>
        <span class="dr-end"><span class="chip st-<?=esc_attr(sw_work_state($d))?>"><?=esc_html(SW_STATES[sw_work_state($d)])?></span><?php if(sw_meta($d,'submitted_at') && sw_work_state($d)==='review'):?><small>sent <?=esc_html(sw_ago((string)sw_meta($d,'submitted_at')))?></small><?php endif?></span>
    </a></li>
<?php };
?>
<header class="app-head">
    <div><h1 class="h-app">Reviews</h1><p class="sub">Changes wait here until a reviewer publishes them. Everyone keeps reading the current version meanwhile.</p></div>
</header>
<section class="card">
    <header><h2 class="h-card"><?=swt_icon('square-pen',20)?>Waiting for you</h2><span class="sub"><?=count($mine)?></span></header>
    <?php if(!$mine):?><p class="empty-line"><?=swt_icon('circle-check',18)?>Nothing is waiting for your review.</p><?php else:?><ul class="doc-rows"><?php foreach($mine as $d)$row($d)?></ul><?php endif?>
</section>
<?php if($sent):?>
<section class="card">
    <header><h2 class="h-card"><?=swt_icon('pen-line',20)?>Your drafts and changes</h2></header>
    <ul class="doc-rows"><?php foreach($sent as $d)$row($d)?></ul>
</section>
<?php endif?>
<?php if($in_review && (sw_can('doc.edit') || sw_can('doc.review'))):?>
<section class="card">
    <header><h2 class="h-card"><?=swt_icon('inbox',20)?>With other reviewers</h2></header>
    <ul class="doc-rows"><?php foreach($in_review as $d)$row($d)?></ul>
</section>
<?php endif?>
