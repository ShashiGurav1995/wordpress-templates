<?php defined('ABSPATH') || exit;
$list=sw_reading_list($org,$uid);
$signed=array_values(array_filter(sw_docs($org,['meta_query'=>[['key'=>'_sw_reads_on','value'=>'1']]]),fn($d)=>sw_reads_on($d) && in_array($uid,sw_audience($d),true) && sw_acked($d,$uid)));
?>
<header class="app-head">
    <div><h1 class="h-app">To read</h1><p class="sub">Documents you're asked to read and sign. When one changes, it comes back here.</p></div>
</header>
<?php if(!$list):?>
<div class="empty"><?=swt_icon('book-check',40)?><h2 class="h-card">You're up to date</h2><p>You've signed every document you were asked to read.</p></div>
<?php else:?>
<ol class="read-queue">
    <?php foreach($list as $i=>$d): $l=sw_live($d);$a=sw_acks($d)[$uid]??null;?>
    <li style="--tab:<?=esc_attr(sw_space_color($org,(string)sw_meta($d,'space')))?>">
        <a href="<?=esc_url(sw_app_url('doc',$d->ID))?>#sign">
            <span class="rq-n"><?=$i+1?></span>
            <span class="dr-main"><b><?=esc_html($l['title'])?></b><small><?=esc_html(sw_meta($d,'space'))?>, version <?=(int)$l['v']?>, <?=count($l['steps'])?> steps<?=$a?'. Changed since you signed version '.(int)$a['v']:''?></small><?php if($a && $l['note']):?><span class="li-sum">What changed: <?=esc_html($l['note'])?></span><?php endif?></span>
            <span class="btn primary small">Read and sign</span>
        </a>
    </li>
    <?php endforeach?>
</ol>
<?php endif?>
<?php if($signed):?>
<section class="card">
    <header><h2 class="h-card"><?=swt_icon('circle-check',20)?>Signed</h2></header>
    <ul class="doc-rows">
        <?php foreach($signed as $d): $a=sw_acks($d)[$uid];?>
        <li><a href="<?=esc_url(sw_app_url('doc',$d->ID))?>"><?=swt_tab($org,(string)sw_meta($d,'space'),false)?><span class="dr-main"><b><?=esc_html(sw_name($d->ID))?></b><small>Version <?=(int)$a['v']?>, signed <?=esc_html(sw_date_label($a['at'],'M j, Y'))?></small></span></a></li>
        <?php endforeach?>
    </ul>
</section>
<?php endif?>
