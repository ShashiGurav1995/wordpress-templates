<?php defined('ABSPATH') || exit;
$q=mb_strtolower(dw_query('q'));
$show_left=dw_query('left')==='1';
$list=dw_visible_people($org,$uid,!$show_left);
if($show_left)$list=array_values(array_filter($list,fn($p)=>dw_meta($p,'left')));
if($q!=='')$list=array_values(array_filter($list,fn($p)=>str_contains(mb_strtolower(dw_name($p->ID).' '.dw_meta($p,'position').' '.dw_meta($p,'site').' '.dw_meta($p,'email').' '.dw_meta($p,'empno')),$q)));
$courses=dw_courses($org);
$can_add=dw_can('people.edit') || dw_can('people.edit_team');
$recording=dw_query('record')==='1';
$room=dw_people_room($org);
$open_form=dw_error('person_save')?'add':(dw_error('person_import')?'import':'');
$mgrs=dw_managers($org);
?>
<header class="app-head">
    <div>
        <h1 class="h-app"><?=$show_left?'People who have left':'People'?></h1>
        <p class="muted"><?=count($list)?> <?=count($list)===1?'person':'people'?><?=$q!==''?' matching "'.esc_html(dw_query('q')).'"':''?><?=dw_can('train.view')?'':', on your team'?></p>
    </div>
    <div class="head-actions">
        <a class="linkish" href="<?=esc_url(dw_app_url('people',0,$show_left?[]:['left'=>1]))?>"><?=$show_left?'Show the active roster':'Show leavers'?></a>
        <?php if($can_add && !$show_left):?>
        <button class="btn ghost" type="button" data-open="import-panel" <?=dw_can('people.edit')?'':'hidden'?>><?=dwt_icon('clipboard-paste',18)?>Paste a roster</button>
        <button class="btn primary" type="button" data-open="add-panel"><?=dwt_icon('user-plus',18)?>Add a person</button>
        <?php endif?>
    </div>
</header>

<?php if($recording && $list && (dw_can('records.add') || dw_can('records.add_team'))):?>
<section class="card quick-record" id="record">
    <h2 class="h-card"><?=dwt_icon('clipboard-pen',20)?>Record training</h2>
    <form method="post" enctype="multipart/form-data" class="form grid-form" data-record-form>
        <?php dwt_nonce('record_save')?><?php dwt_error('record_save')?>
        <label>Person<select name="person_id" required><option value="">Choose a person</option><?php foreach(dw_visible_people($org,$uid) as $p): if(!dw_can_person($p,'add'))continue;?><option value="<?=$p->ID?>" <?=selected((int)dw_old('person_id'),$p->ID,false)?>><?=esc_html(dw_name($p->ID).' ('.dw_meta($p,'position').')')?></option><?php endforeach?></select></label>
        <label>Course<select name="course_id" required data-renew-src><option value="">Choose a course</option><?php foreach($courses as $c):?><option value="<?=$c->ID?>" data-renew="<?=(int)dw_meta($c,'renew')?>" <?=selected((int)dw_old('course_id'),$c->ID,false)?>><?=esc_html(dw_name($c->ID))?></option><?php endforeach?></select></label>
        <label>Completed on<input type="date" name="done_date" max="<?=esc_attr(dw_today())?>" required value="<?=esc_attr(dw_old('done_date'))?>" data-done></label>
        <label><span>Expires <small>Worked out from the course</small></span><input type="date" name="expires_date" value="<?=esc_attr(dw_old('expires_date'))?>" data-expires></label>
        <label><span>Provider or trainer <small>Optional</small></span><input name="provider" value="<?=esc_attr(dw_old('provider'))?>"></label>
        <label><span>Certificate <small>PDF, JPG or PNG</small></span><input type="file" name="cert_file" accept=".pdf,.jpg,.jpeg,.png"></label>
        <p class="span2"><button class="btn primary" type="submit"><?=dwt_icon('check',17)?>Record and accept</button> <a class="linkish" href="<?=esc_url(dw_app_url('people'))?>">Close</a></p>
    </form>
</section>
<?php endif?>

<?php if($can_add && !$show_left):?>
<section class="card panel" id="add-panel" <?=$open_form==='add'?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('user-plus',20)?>Add a person</h2>
    <?php if(!$room):?><p class="banner warn"><?=dwt_icon('triangle-alert',18)?><span>You're tracking <?=dw_limit($org,'people')?> people, the most <?=esc_html(DW_PLANS[$plan]['name'])?> allows. <?php if(dw_can('billing.manage')):?><a href="<?=esc_url(dw_app_url('billing'))?>">Upgrade</a> or mark leavers as left.<?php endif?></span></p><?php endif?>
    <form method="post" class="form grid-form">
        <?php dwt_nonce('person_save')?><?php dwt_error('person_save')?>
        <label>Full name<input name="person_name" required value="<?=esc_attr(dw_old('person_name'))?>"></label>
        <label><span>Email <small>Optional, needed for reminders and a login</small></span><input type="email" name="person_email" value="<?=esc_attr(dw_old('person_email'))?>"></label>
        <label>Position<select name="position" required><?php foreach(dw_positions($org) as $s):?><option <?=selected(dw_old('position'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
        <label>Site<select name="site" required><?php foreach(dw_sites($org) as $s):?><option <?=selected(dw_old('site'),$s,false)?>><?=esc_html($s)?></option><?php endforeach?></select></label>
        <label><span>Start date <small>New-starter deadlines count from here</small></span><input type="date" name="start_date" value="<?=esc_attr(dw_old('start_date',dw_today()))?>"></label>
        <?php if(dw_can('people.edit')):?><label>Manager<select name="manager"><option value="0">No manager</option><?php foreach($mgrs as $m):?><option value="<?=$m->ID?>" <?=selected((int)dw_old('manager',(string)$uid),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label><?php endif?>
        <label><span>Employee number <small>Optional</small></span><input name="empno" value="<?=esc_attr(dw_old('empno'))?>"></label>
        <p class="span2"><button class="btn primary" type="submit" <?=$room?'':'disabled'?>>Add to the roster</button> <button class="linkish" type="button" data-close="add-panel">Cancel</button></p>
    </form>
</section>
<?php if(dw_can('people.edit')):?>
<section class="card panel" id="import-panel" <?=$open_form==='import'?'':'hidden'?>>
    <h2 class="h-card"><?=dwt_icon('clipboard-paste',20)?>Paste a roster</h2>
    <p class="muted">One person per line: <code>Name, email, position, site, start date</code>. Email, site and start date can be left empty. Positions must match yours: <?=esc_html(implode(', ',dw_positions($org)))?>. Room for <?=$room===PHP_INT_MAX?'any number of':$room?> more.</p>
    <form method="post" class="form">
        <?php dwt_nonce('person_import')?><?php dwt_error('person_import')?>
        <label class="sr" for="roster">Roster</label>
        <textarea id="roster" name="roster" rows="6" placeholder="Ben Carter, ben@example.com, <?=esc_attr(dw_positions($org)[0])?>, <?=esc_attr(dw_sites($org)[0])?>, <?=esc_attr(dw_today())?>" data-roster><?=esc_textarea(dw_old_text('roster'))?></textarea>
        <p class="muted" data-roster-count></p>
        <label>Manager for everyone in this list<select name="manager"><option value="0">No manager</option><?php foreach($mgrs as $m):?><option value="<?=$m->ID?>"><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
        <p><button class="btn primary" type="submit">Import</button> <button class="linkish" type="button" data-close="import-panel">Cancel</button></p>
    </form>
</section>
<?php endif?>
<?php endif?>

<?php if(!$list):?>
    <div class="card empty">
        <?=dwt_icon('users',40)?>
        <h2 class="h-card"><?=$q!==''?'Nobody matches that search':($show_left?'Nobody has left':'Nobody on the roster yet')?></h2>
        <p><?=$q!==''||$show_left?'':'Add people one at a time, or paste your roster from a spreadsheet or payroll export.'?></p>
    </div>
<?php else:?>
<div class="card table-card">
    <div class="table-wrap">
    <table class="list-table">
        <thead><tr><th scope="col">Person</th><th scope="col">Position</th><th scope="col">Site</th><th scope="col">Manager</th><th scope="col">Next expiry</th><th scope="col">In date</th></tr></thead>
        <tbody>
        <?php foreach($list as $p):$rate=dw_person_rate($p,$courses);$next=dw_next_expiry($p);$reqs=dw_requirements_for($p,$courses);$bad=count(array_filter($reqs,fn($r)=>in_array($r['state'],['expired','overdue'],true)));?>
            <tr>
                <td><a class="person-cell" href="<?=esc_url(dw_app_url('person',$p->ID))?>"><?=dwt_avatar(dw_name($p->ID),32)?><span><b><?=esc_html(dw_name($p->ID))?></b><small><?=dw_meta($p,'user')?dwt_icon('key-round',12).' Has a login':(dw_meta($p,'left')?'Left '.esc_html(dw_date_label(dw_meta($p,'left'))):'Started '.esc_html(dw_date_label(dw_meta($p,'start'))))?></small></span></a></td>
                <td><?=esc_html(dw_meta($p,'position'))?></td>
                <td><?=esc_html(dw_meta($p,'site'))?></td>
                <td><?=esc_html(dw_meta($p,'manager')?dw_member_name((int)dw_meta($p,'manager')):'None')?></td>
                <td><?php if($next):?><?=esc_html(dw_date_label($next['expires']))?><small class="block"><?=esc_html(dw_name($next['course']))?></small><?php else:?><span class="muted">None</span><?php endif?></td>
                <td><?php if($rate===null):?><span class="muted">Nothing required</span><?php else:?><span class="rate-cell"><span class="bar <?=$rate>=95?'good':($rate>=80?'warn':'bad')?>"><i style="--w:<?=$rate?>%"></i></span><b><?=$rate?>%</b><?=$bad?' <span class="chip st-expired sm">'.$bad.' lapsed</span>':''?></span><?php endif?></td>
            </tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
</div>
<?php endif?>
