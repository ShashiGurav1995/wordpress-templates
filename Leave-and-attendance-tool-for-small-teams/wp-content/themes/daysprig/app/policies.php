<?php defined('ABSPATH') || exit;
$edit_ok=ds_can('policy.edit');
$tab=in_array(ds_query('tab'),['types','rules','holidays'],true)?ds_query('tab'):'types';
foreach(['type_save','type_delete'] as $a)if(ds_error($a))$tab='types';
if(ds_error('policy_save'))$tab='rules';
foreach(['holiday_add','holiday_delete','holidays_seed'] as $a)if(ds_error($a))$tab='holidays';
$types=ds_types($org);
if($edit_ok && $tab==='types' && !ds_meta($org,'types_seen'))ds_set($org,'types_seen',1);
$ek=ds_query('edit');
$et=$ek!=='' && isset($types[$ek])?$types[$ek]:null;
$adding=ds_query('add')==='1' || ds_error('type_save');
$tabs=['types'=>['Leave types','tree-palm'],'rules'=>['Work week and rules','clock'],'holidays'=>['Holidays','flag']];
?>
<nav class="tabs" aria-label="Policies" data-reveal>
    <?php foreach($tabs as $k=>[$l,$i]):?><a href="<?=esc_url(ds_app_url('policies',0,['tab'=>$k==='types'?'':$k]))?>" <?=$tab===$k?'aria-current="page"':''?>><?=dst_icon($i,17)?><?=esc_html($l)?></a><?php endforeach?>
</nav>
<?php if(!$edit_ok):?><p class="note" data-reveal><?=dst_icon('info',16)?>These are your workspace's rules. Only owners and admins can change them.</p><?php endif?>

<?php if($tab==='types'):
    $lim=(int)ds_limit($org,'types');?>
<section class="type-grid" data-stagger>
    <?php $i=0; foreach($types as $k=>$t):?>
    <article class="type-card" style="--c:<?=esc_attr(ds_color($t['color']))?>;--i:<?=$i++?>">
        <span class="tc-ico"><?=dst_icon($t['icon']??'sun',22)?></span>
        <h3><?=esc_html($t['label'])?></h3>
        <p class="tc-days"><?=$t['days']?'<b>'.esc_html(rtrim(rtrim(number_format((float)$t['days'],1),'0'),'.')).'</b> days a year':'<b>No limit</b>'?></p>
        <ul class="tc-flags">
            <li><?=dst_icon($t['paid']?'circle-dollar-sign':'circle-slash',15)?><?=$t['paid']?'Paid':'Unpaid'?></li>
            <li><?=dst_icon($t['approval']?'user-check':'zap',15)?><?=$t['approval']?'Needs approval':'Approved automatically'?></li>
            <?php if($k==='vacation' && ds_limit($org,'carryover')):?><li><?=dst_icon('redo-2',15)?>Up to <?=esc_html(ds_oset($org,'carry_cap',5))?> days carry over</li><?php endif?>
        </ul>
        <?php if($edit_ok):?><a class="btn sm ghost" href="<?=esc_url(ds_app_url('policies',0,['edit'=>$k]).'#type-form')?>">Edit</a><?php endif?>
    </article>
    <?php endforeach?>
    <?php if($edit_ok):?>
        <?php if(!$lim || count($types)<$lim):?>
            <a class="type-card add" href="<?=esc_url(ds_app_url('policies',0,['add'=>1]).'#type-form')?>" style="--i:<?=$i?>"><?=dst_icon('plus',26)?><span>Add a leave type</span><small>Parental, jury duty, study, bereavement…</small></a>
        <?php else:?>
            <div class="type-card add locked" style="--i:<?=$i?>"><?=dst_icon('lock',24)?><span>Sprout includes <?=(int)$lim?> leave types</span><?php if(ds_can('billing.manage')):?><a class="btn sm sun" href="<?=esc_url(ds_app_url('billing'))?>">Upgrade for more</a><?php endif?></div>
        <?php endif?>
    <?php endif?>
</section>
<?php dst_error('type_delete')?>

<?php if($edit_ok && ($et || $adding)): $t=$et??['label'=>'','color'=>'teal','days'=>0,'paid'=>true,'approval'=>true,'icon'=>'sprout'];?>
<section class="card type-form" id="type-form" data-reveal>
    <div class="card-head"><h2><?=$et?'Edit '.esc_html($et['label']):'New leave type'?></h2><a class="icon-btn" href="<?=esc_url(ds_app_url('policies'))?>" title="Close"><?=dst_icon('x',18)?><span class="sr">Close</span></a></div>
    <form method="post" class="stack-form">
        <?php dst_nonce('type_save'); dst_error('type_save')?>
        <input type="hidden" name="type_key" value="<?=esc_attr($et?$ek:'')?>">
        <div class="two">
            <label>Name<input name="type_label" maxlength="40" required value="<?=esc_attr(ds_old('type_label',$t['label']))?>" placeholder="e.g. Parental"></label>
            <label>Days a year <span class="opt">0 for no limit</span><input type="number" name="type_days" min="0" max="60" step="0.5" value="<?=esc_attr(ds_old('type_days',(string)(float)$t['days']))?>"></label>
        </div>
        <fieldset class="swatches"><legend>Colour on the calendar</legend>
            <?php foreach(DS_COLORS as $ck=>$hex):?><label class="swatch" style="--c:<?=esc_attr($hex)?>"><input type="radio" name="type_color" value="<?=esc_attr($ck)?>" <?=checked(ds_old('type_color',$t['color']),$ck,false)?>><span class="sr"><?=esc_html(ucfirst($ck))?></span></label><?php endforeach?>
        </fieldset>
        <fieldset class="icon-pick"><legend>Icon</legend>
            <?php foreach(DS_TYPE_ICONS as $ic):?><label><input type="radio" name="type_icon" value="<?=esc_attr($ic)?>" <?=checked(ds_old('type_icon',$t['icon']??'sun'),$ic,false)?>><span><?=dst_icon($ic,20,$ic)?></span></label><?php endforeach?>
        </fieldset>
        <div class="toggles">
            <label class="switch"><input type="checkbox" name="type_paid" value="1" <?=checked((bool)$t['paid'])?>><span></span>Paid leave</label>
            <label class="switch"><input type="checkbox" name="type_approval" value="1" <?=checked((bool)$t['approval'])?>><span></span>Needs a manager's approval</label>
        </div>
        <p class="small muted">Turn approval off for leave people can't plan, like sick days: it's logged straight away and their manager gets an alert.</p>
        <div class="row-btns"><button class="btn primary" type="submit">Save leave type</button></div>
    </form>
    <?php if($et):?>
    <form method="post" data-confirm="Remove <?=esc_attr($et['label'])?>? This only works if nobody has used it yet."><?php dst_nonce('type_delete')?><input type="hidden" name="type_key" value="<?=esc_attr($ek)?>"><button class="btn sm ghost danger" type="submit"><?=dst_icon('trash-2',15)?>Remove this type</button></form>
    <?php endif?>
</section>
<?php endif?>

<?php elseif($tab==='rules'):
    $wd=(array)ds_oset($org,'work_days',['Mon','Tue','Wed','Thu','Fri']);?>
<section class="card rules-card" data-reveal>
    <form method="post" class="stack-form">
        <?php dst_nonce('policy_save'); dst_error('policy_save')?>
        <fieldset class="daypick"><legend>Work days</legend>
            <?php foreach(DS_DAYS as $d):?><label><input type="checkbox" name="work_days[]" value="<?=esc_attr($d)?>" <?=checked(in_array($d,$wd,true))?> <?=disabled(!$edit_ok,true,false)?>><span><?=esc_html($d)?></span></label><?php endforeach?>
        </fieldset>
        <p class="small muted">Leave only counts work days, so a Friday-to-Monday request on a Monday-to-Friday week uses two days.</p>
        <div class="three">
            <label>Shift starts<input type="time" name="start_time" value="<?=esc_attr(ds_oset($org,'start_time','09:00'))?>" <?=disabled(!$edit_ok,true,false)?>></label>
            <label>Shift ends<input type="time" name="end_time" value="<?=esc_attr(ds_oset($org,'end_time','17:00'))?>" <?=disabled(!$edit_ok,true,false)?>></label>
            <label>Late after <span class="opt">minutes of grace</span><input type="number" name="grace" min="0" max="120" value="<?=esc_attr(ds_oset($org,'grace',10))?>" <?=disabled(!$edit_ok,true,false)?>></label>
        </div>
        <div class="two">
            <label>Most people off at once <span class="opt">0 for no limit</span><input type="number" name="max_off" min="0" max="100" value="<?=esc_attr(ds_oset($org,'max_off',2))?>" <?=disabled(!$edit_ok,true,false)?>></label>
            <label>Vacation days that carry over <?=ds_limit($org,'carryover')?'':'<span class="opt">Grove</span>'?><input type="number" name="carry_cap" min="0" max="30" step="0.5" value="<?=esc_attr(ds_oset($org,'carry_cap',5))?>" <?=disabled(!$edit_ok,true,false)?>></label>
        </div>
        <ul class="ticks small">
            <li><?=dst_icon('users',16)?>When a request would put more people off than the limit, approvers see a warning and must override it on purpose.</li>
            <li><?=dst_icon('clock',16)?>A clock-in after the start time plus grace is marked late and approvers get an alert.</li>
            <li><?=dst_icon('moon',16)?>Shifts nobody clocked out of close at the end time and are flagged for a fix.</li>
        </ul>
        <?php if($edit_ok):?><div class="row-btns"><button class="btn primary" type="submit">Save rules</button></div><?php endif?>
    </form>
</section>

<?php else:
    $hy=(int)ds_query('hy',ds_now()->format('Y'));
    if($hy<2020 || $hy>2100)$hy=(int)ds_now()->format('Y');
    $hols=array_values(array_filter(ds_holidays($org),fn($h)=>str_starts_with($h['date'],$hy.'-')));
    $fed=array_column(ds_federal_holidays($hy),'date');
    $missing=array_diff($fed,array_column($hols,'date'));?>
<div class="hol-wrap">
<section class="card hol-card" data-reveal>
    <div class="card-head">
        <div class="cal-nav">
            <a class="icon-btn" href="<?=esc_url(ds_app_url('policies',0,['tab'=>'holidays','hy'=>$hy-1]))?>" title="<?=$hy-1?>"><?=dst_icon('chevron-left',18)?><span class="sr"><?=$hy-1?></span></a>
            <h2><?=(int)$hy?> holidays</h2>
            <a class="icon-btn" href="<?=esc_url(ds_app_url('policies',0,['tab'=>'holidays','hy'=>$hy+1]))?>" title="<?=$hy+1?>"><?=dst_icon('chevron-right',18)?><span class="sr"><?=$hy+1?></span></a>
        </div>
        <span class="muted"><?=count($hols)?> days off for everyone</span>
    </div>
    <?php dst_error('holiday_delete')?>
    <ul class="hol-list big" data-stagger>
        <?php foreach($hols as $i=>$h): $past=$h['date']<ds_now()->format('Y-m-d');?>
        <li class="<?=$past?'past':''?>" style="--i:<?=(int)$i?>">
            <span class="date-tile"><small><?=esc_html(ds_date_label($h['date'],'M'))?></small><b><?=esc_html(ds_date_label($h['date'],'j'))?></b></span>
            <span class="grow"><b><?=esc_html($h['name'])?></b><small><?=esc_html(ds_date_label($h['date'],'l'))?><?=in_array($h['date'],$fed,true)?' · US federal':''?></small></span>
            <?php if($edit_ok):?><form method="post"><?php dst_nonce('holiday_delete')?><input type="hidden" name="holiday_date" value="<?=esc_attr($h['date'])?>"><button class="icon-btn" type="submit" title="Remove <?=esc_attr($h['name'])?>"><?=dst_icon('trash-2',16)?><span class="sr">Remove <?=esc_html($h['name'])?></span></button></form><?php endif?>
        </li>
        <?php endforeach; if(!$hols):?><li class="empty">No holidays for <?=(int)$hy?> yet.</li><?php endif?>
    </ul>
</section>
<?php if($edit_ok):?>
<aside class="hol-side">
    <section class="card" data-reveal style="--d:.06s">
        <h2 class="card-h">Add a holiday</h2>
        <form method="post" class="stack-form">
            <?php dst_nonce('holiday_add'); dst_error('holiday_add')?>
            <label>Date<input type="date" name="holiday_date" required value="<?=esc_attr(ds_old('holiday_date'))?>"></label>
            <label>Name<input name="holiday_label" maxlength="60" required value="<?=esc_attr(ds_old('holiday_label'))?>" placeholder="e.g. Staff summer party"></label>
            <button class="btn primary" type="submit">Add holiday</button>
        </form>
    </section>
    <?php if($missing):?>
    <section class="card" data-reveal style="--d:.1s">
        <h2 class="card-h">US federal holidays</h2>
        <p class="small muted"><?=count($missing)?> of the <?=count($fed)?> federal holidays for <?=(int)$hy?> aren't on your list. Add them all, observed dates included.</p>
        <form method="post"><?php dst_nonce('holidays_seed'); dst_error('holidays_seed')?><input type="hidden" name="seed_year" value="<?=(int)$hy?>"><button class="btn ghost wide" type="submit"><?=dst_icon('flag',16)?>Add <?=(int)$hy?> federal holidays</button></form>
        <p class="small"><a href="<?=esc_url(ds_url('guides/federal-holidays'))?>">How observed dates work</a></p>
    </section>
    <?php endif?>
</aside>
<?php endif?>
</div>
<?php endif?>
