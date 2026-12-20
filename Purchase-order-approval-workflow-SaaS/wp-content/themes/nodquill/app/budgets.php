<?php defined('ABSPATH') || exit;
$depts=nq_departments($org);
$edit=nq_can('budgets.edit');
$has=nq_limit($org,'budgets');
$spend=nq_spend($org);
$approvers=array_filter(nq_members($org),fn($m)=>nq_can('po.approve',$m->ID));
$rows=isset($GLOBALS['nq_form'])&&nq_error('dept_save')?array_map(null,nq_post_list('dept_name'),nq_post_list('dept_budget'),nq_post_list('dept_head'),nq_post_list('dept_was')):array_map(fn($n,$c)=>[$n,(string)$c['budget'],(string)$c['head'],$n],array_keys($depts),$depts);
?>
<header class="app-head">
    <div><h1 class="h-app">Departments and budgets</h1><p class="sub">Every order belongs to a department. Its head signs the "department head" step<?=$has?', and its monthly budget shows to approvers before they sign':''?>.</p></div>
</header>
<?php if($has):?>
<section class="card">
    <header><h2 class="h-card"><?=esc_html(nq_now()->format('F Y'))?></h2></header>
    <div class="bud-table">
    <?php foreach($depts as $d=>$c): $b=(float)$c['budget'];$cm=$spend[$d]['committed'];$pd=$spend[$d]['pending'];?>
        <div class="bud big">
            <p><b><?=esc_html($d)?></b><span class="<?=$b && $cm>$b?'over':''?>"><?=$b?esc_html(nq_money($cm)).' of '.esc_html(nq_money($b)).($pd?', '.esc_html(nq_money($pd)).' in approval':''):'No budget set'?></span></p>
            <?php if($b):?><div class="bud-bar" style="--c:<?=min(100,round($cm/$b*100))?>%;--p:<?=min(100-min(100,round($cm/$b*100)),round($pd/$b*100))?>%"><i class="c"></i><i class="p"></i></div><?php endif?>
            <small><?=$b?($cm>$b?'Over by '.esc_html(nq_money($cm-$b)):esc_html(nq_money(max(0,$b-$cm))).' left'):''?></small>
        </div>
    <?php endforeach?>
    </div>
    <p class="bud-key"><span class="k-c"></span>Approved this month <span class="k-p"></span>In approval</p>
</section>
<?php else:?>
<p class="notice warn"><?=nqt_icon('piggy-bank',18)?><span>Monthly budgets are on Team and Business. On Starter, departments decide who signs the department head step.<?=nq_can('billing.manage')?' <a href="'.esc_url(nq_app_url('billing')).'">See plans</a>.':''?></span></p>
<?php endif?>
<section class="card">
    <header><h2 class="h-card">Departments</h2></header>
    <?php if($edit):?>
    <form method="post" data-dept-form>
        <?php nqt_nonce('dept_save')?><?php nqt_error('dept_save')?>
        <div class="table-scroll">
        <table class="line-edit dept-edit">
            <thead><tr><th>Name</th><th>Head <small>Signs the department head step</small></th><?php if($has):?><th class="num">Monthly budget</th><?php endif?><th><span class="sr">Remove</span></th></tr></thead>
            <tbody data-lines>
            <?php foreach($rows as [$n,$b,$h,$was]):?>
            <tr>
                <td><input name="dept_name[]" value="<?=esc_attr($n)?>" aria-label="Department name"><input type="hidden" name="dept_was[]" value="<?=esc_attr($was)?>"></td>
                <td><select name="dept_head[]" aria-label="Department head"><option value="0">Nobody, use owners</option><?php foreach($approvers as $m):?><option value="<?=$m->ID?>" <?=selected((int)$h,$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></td>
                <?php if($has):?><td><span class="money-in"><span>$</span><input name="dept_budget[]" value="<?=esc_attr($b===''?'0':nqt_price((float)$b))?>" inputmode="decimal" class="num" aria-label="Monthly budget"></span></td><?php else:?><input type="hidden" name="dept_budget[]" value="<?=esc_attr($b)?>"><?php endif?>
                <td><button type="button" class="icon-btn" data-remove aria-label="Remove department"><?=nqt_icon('x',16)?></button></td>
            </tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <p class="actions"><button type="button" class="btn ghost small" data-add-line><?=nqt_icon('plus',16)?>Add a department</button> <button class="btn primary" type="submit">Save departments</button></p>
        <p class="small-print">Renaming a department moves its orders and rules with it. A department with open orders can't be removed until they close.</p>
    </form>
    <?php else:?>
    <ul class="po-rows"><?php foreach($depts as $d=>$c):?><li><span class="pr-main"><b><?=esc_html($d)?></b><small>Head: <?=esc_html($c['head']?nq_member_name($c['head']):'Owners')?></small></span><?php if($has && $c['budget']):?><span class="pr-amt"><?=esc_html(nq_money($c['budget']))?> a month</span><?php endif?></li><?php endforeach?></ul>
    <?php endif?>
</section>
