<?php defined('ABSPATH') || exit;
$all=dw_courses($org,false);
$active=array_values(array_filter($all,fn($c)=>!dw_meta($c,'archived')));
$archived=array_values(array_filter($all,fn($c)=>dw_meta($c,'archived')));
$can=dw_can('courses.edit');
$room=dw_course_room($org);
$have=array_map(fn($x)=>strtolower(dw_name($x->ID)),$all);
$lib=array_filter(DW_LIBRARY,fn($l)=>!in_array(strtolower($l[0]),$have,true));
$people=dw_people($org);
$open=dw_error('course_save')?'add':((dw_error('course_library') || !$all)?'library':'');
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Required courses</h1>
        <p class="muted"><?=count($active)?> required<?=dw_limit($org,'courses')?' of '.dw_limit($org,'courses').' on '.esc_html(DW_PLANS[$plan]['name']):''?>. Each course says who needs it and how often.</p>
    </div>
    <?php if($can):?>
    <div class="head-actions">
        <?php if($lib):?><button class="btn ghost" type="button" data-open="library-panel"><?=dwt_icon('library',18)?>Course library</button><?php endif?>
        <button class="btn primary" type="button" data-open="course-panel" <?=$room?'':'disabled title="Your plan is full"'?>><?=dwt_icon('plus',18)?>Add a course</button>
    </div>
    <?php endif?>
</header>

<?php if($can && $lib):?>
<section class="card panel" id="library-panel" <?=$open==='library'?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('library',20)?>Course library</h2>
    <p class="muted">Common workplace courses with their usual renewal interval. Tick the ones you need, then choose who needs each one. Rules vary by state and industry: check what applies to you.</p>
    <form method="post" class="form">
        <?php dwt_nonce('course_library')?><?php dwt_error('course_library')?>
        <div class="lib-grid">
        <?php foreach($lib as $k=>[$t,$cat,$renew,$del,$grace,$rule]):?>
            <label class="lib-item">
                <input type="checkbox" name="library[]" value="<?=esc_attr($k)?>">
                <span class="lib-card">
                    <b><?=esc_html($t)?></b>
                    <span class="lib-meta"><span class="chip plain sm"><?=esc_html(dw_renew_label($renew))?></span><span class="chip plain sm"><?=esc_html($cat)?></span></span>
                    <small><?=esc_html($rule)?></small>
                </span>
            </label>
        <?php endforeach?>
        </div>
        <p><button class="btn primary" type="submit">Add the ticked courses</button><?php if($room!==PHP_INT_MAX):?> <span class="muted">Room for <?=$room?> more.</span><?php endif?></p>
    </form>
</section>
<?php endif?>

<?php if($can):?>
<section class="card panel" id="course-panel" <?=$open==='add'?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('award',20)?>Add a course</h2>
    <?php $form_course=null; include __DIR__.'/course-form.php';?>
</section>
<?php endif?>

<?php if(!$active):?>
    <div class="card empty">
        <?=dwt_icon('award',40)?>
        <h2 class="h-card">No required courses yet</h2>
        <p>Start from the library, or add your own. A course can be anything you need on file: a licence, a card, a toolbox talk.</p>
    </div>
<?php else:?>
<div class="course-grid">
<?php foreach($active as $i=>$c):
    $need=array_values(array_filter($people,fn($p)=>dw_course_applies($c,$p)));
    $s=dw_summary($org,$need,[$c]);
    $bad=$s['n']['expired']+$s['n']['overdue'];
    $pos=dw_course_positions($c);?>
    <a class="course-card card reveal" style="--i:<?=$i?>" href="<?=esc_url(dw_app_url('course',$c->ID))?>">
        <span class="cc-code"><?=esc_html(dw_meta($c,'code')?:'?')?></span>
        <h2 class="h-card"><?=esc_html(dw_name($c->ID))?></h2>
        <p class="muted"><?=esc_html(dw_renew_label(dw_meta($c,'renew')))?> · <?=esc_html(DW_DELIVERY[dw_meta($c,'delivery')]??'')?></p>
        <p class="cc-who"><?=dwt_icon('users',14)?><?=esc_html($pos?implode(', ',$pos):'Everyone')?></p>
        <div class="cc-foot">
            <span class="bar <?=$s['rate']>=95?'good':($s['rate']>=80?'warn':'bad')?>"><i style="--w:<?=$s['rate']?>%"></i></span>
            <span><b><?=$s['ok']?></b>/<?=$s['total']?> in date</span>
            <?php if($bad):?><span class="chip st-expired sm"><?=$bad?> lapsed</span><?php elseif($s['n']['expiring']):?><span class="chip st-expiring sm"><?=$s['n']['expiring']?> expiring</span><?php endif?>
        </div>
    </a>
<?php endforeach?>
</div>
<?php endif?>

<?php if($archived):?>
<details class="card archived">
    <summary><?=dwt_icon('archive',17)?><?=count($archived)?> archived course<?=count($archived)===1?'':'s'?></summary>
    <ul class="mini-list"><?php foreach($archived as $c):?><li><a href="<?=esc_url(dw_app_url('course',$c->ID))?>"><b><?=esc_html(dw_name($c->ID))?></b><small>Not required. Records are kept.</small></a></li><?php endforeach?></ul>
</details>
<?php endif?>
