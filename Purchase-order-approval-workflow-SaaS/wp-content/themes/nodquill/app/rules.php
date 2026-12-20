<?php defined('ABSPATH') || exit;
if(nq_can('rules.edit') && !nq_meta($org,'rules_seen'))nq_set($org,'rules_seen',1);
$rules=nq_rules($org);
$edit=nq_can('rules.edit');
$cap=nq_limit($org,'steps');
$depts=nq_departments($org);
$approvers=array_filter(nq_members($org),fn($m)=>nq_can('po.approve',$m->ID));
$route=[];
foreach(nq_route_rules($org) as $r)$route[]=['name'=>$r['name'],'min'=>(float)$r['min'],'dept'=>$r['dept'],'who'=>$r['who'],'label'=>NQ_APPROVERS[$r['who']]??nq_who_label($r['who'],$org)];
$heads=array_map(fn($c)=>$c['head']?nq_member_name($c['head']):'',$depts);
$who_select=function($cur)use($approvers){
    $o='';
    foreach(NQ_APPROVERS as $k=>$l)$o.='<option value="'.esc_attr($k).'" '.selected($cur,$k,false).'>'.esc_html($l).'</option>';
    $o.='<optgroup label="A specific person">';
    foreach($approvers as $m)$o.='<option value="u:'.$m->ID.'" '.selected($cur,'u:'.$m->ID,false).'>'.esc_html($m->display_name).'</option>';
    return $o.'</optgroup>';
};
$dept_select=fn($cur)=>'<option value="">Every department</option>'.implode('',array_map(fn($d)=>'<option '.selected($cur,$d,false).'>'.esc_html($d).'</option>',array_keys($depts)));
$fields=function($r)use($who_select,$dept_select){ ?>
    <label>Step name<input name="rule_name" required maxlength="40" value="<?=esc_attr($r['name']??'')?>" placeholder="Finance review"></label>
    <label>Applies from<span class="money-in"><span>$</span><input name="min" inputmode="decimal" required value="<?=esc_attr(isset($r['min'])?nqt_price($r['min']):'')?>"></span></label>
    <label>For<select name="rule_dept"><?=$dept_select($r['dept']??'')?></select></label>
    <label>Approved by<select name="who"><?=$who_select($r['who']??'dept_head')?></select></label>
<?php };
?>
<header class="app-head">
    <div><h1 class="h-app">Approval rules</h1><p class="sub">Steps run top to bottom. An order goes through every step it reaches, one after another. Orders under every step are approved straight away.</p></div>
</header>
<?php nqt_error('rule_save')?>
<?php if($cap):?><p class="notice warn"><?=nqt_icon('info',18)?><span>Starter runs <?=$cap?> approval step. Turn on more steps with Team or Business<?=nq_can('billing.manage')?', <a href="'.esc_url(nq_app_url('billing')).'">see plans</a>':''?>.</span></p><?php endif?>
<div class="rules-layout">
    <section>
        <?php if(!$rules):?><div class="empty"><?=nqt_icon('git-branch',40)?><h2 class="h-card">No approval steps</h2><p>Every order is approved as soon as it's sent. Add a step to require a signature.</p></div><?php endif?>
        <ol class="rule-flow">
            <?php $keys=array_keys($rules);foreach($rules as $id=>$r): $n=array_search($id,$keys,true);?>
            <li class="rule<?=$r['on']?'':' off'?>">
                <span class="rule-n"><?=$n+1?></span>
                <div class="rule-body">
                    <h2><?=esc_html($r['name'])?><?php if(!$r['on']):?> <span class="chip st-draft">Off</span><?php endif?></h2>
                    <p>From <b><?=esc_html(nq_money($r['min']))?></b>, <?=$r['dept']?'in <b>'.esc_html($r['dept']).'</b>':'in every department'?>, approved by <b><?=esc_html(nq_who_label($r['who'],$org,$r['dept']))?></b>.</p>
                    <?php if($edit):?>
                    <div class="rule-tools">
                        <form method="post"><?php nqt_nonce('rule_toggle')?><input type="hidden" name="rule_id" value="<?=esc_attr($id)?>"><button class="btn ghost small" type="submit"><?=nqt_icon($r['on']?'circle-pause':'play',15)?><?=$r['on']?'Turn off':'Turn on'?></button></form>
                        <?php if($n>0):?><form method="post"><?php nqt_nonce('rule_move')?><input type="hidden" name="rule_id" value="<?=esc_attr($id)?>"><input type="hidden" name="dir" value="up"><button class="icon-btn" type="submit" aria-label="Move up"><?=nqt_icon('arrow-up',16)?></button></form><?php endif?>
                        <?php if($n<count($rules)-1):?><form method="post"><?php nqt_nonce('rule_move')?><input type="hidden" name="rule_id" value="<?=esc_attr($id)?>"><input type="hidden" name="dir" value="down"><button class="icon-btn" type="submit" aria-label="Move down"><?=nqt_icon('arrow-down',16)?></button></form><?php endif?>
                        <form method="post" data-confirm="Delete the step &quot;<?=esc_attr($r['name'])?>&quot;?"><?php nqt_nonce('rule_delete')?><input type="hidden" name="rule_id" value="<?=esc_attr($id)?>"><button class="icon-btn" type="submit" aria-label="Delete step"><?=nqt_icon('trash-2',16)?></button></form>
                    </div>
                    <details class="inline-form"><summary>Edit this step</summary>
                        <form method="post" class="form grid2"><?php nqt_nonce('rule_save')?><input type="hidden" name="rule_id" value="<?=esc_attr($id)?>"><?php $fields($r)?><button class="btn primary" type="submit">Save step</button></form>
                    </details>
                    <?php endif?>
                </div>
            </li>
            <?php endforeach?>
        </ol>
        <?php if($edit):?>
        <details class="card add-rule"<?=nq_error('rule_save') && nq_post('rule_id')===''?' open':''?>>
            <summary><?=nqt_icon('plus',18)?>Add a step</summary>
            <form method="post" class="form grid2"><?php nqt_nonce('rule_save')?><input type="hidden" name="rule_id" value=""><?php $fields(['min'=>'','dept'=>'','who'=>'role:admin'])?><button class="btn primary" type="submit">Add step</button></form>
        </details>
        <?php endif?>
    </section>
    <aside>
        <section class="slip-card sticky" data-route-test data-route="<?=esc_attr(wp_json_encode($route))?>" data-heads="<?=esc_attr(wp_json_encode($heads))?>">
            <h2><?=nqt_icon('route',18)?>Try an order</h2>
            <label>Order total<span class="money-in"><span>$</span><input type="number" min="0" step="50" value="3000" data-t-amount inputmode="decimal"></span></label>
            <label>Department<select data-t-dept><?php foreach(array_keys($depts) as $d):?><option><?=esc_html($d)?></option><?php endforeach?></select></label>
            <ol class="route" data-t-route aria-live="polite"></ol>
            <p class="small-print">Whoever raises an order never signs it. Their step goes to the other owners and finance admins.</p>
        </section>
    </aside>
</div>
