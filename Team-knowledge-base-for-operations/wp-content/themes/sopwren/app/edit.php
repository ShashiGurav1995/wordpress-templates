<?php defined('ABSPATH') || exit;
$is_new=!$doc;
if($is_new && !sw_doc_room($org)):?>
    <div class="empty"><?=swt_icon('library',40)?><h2 class="h-card">Your library is full</h2><p>Starter holds <?=sw_limit($org,'docs')?> documents. Archive one you no longer use, or move to Team for unlimited documents.</p><?php if(sw_can('billing.manage')):?><a class="btn primary" href="<?=esc_url(sw_app_url('billing'))?>">See plans</a><?php endif?></div>
<?php return; endif;
$tpl=$is_new?(SW_TEMPLATES[sw_query('tpl')]??null):null;
$base=$doc?(sw_work($doc)?:sw_live($doc)):null;
if(!$base && $tpl)$base=['title'=>$tpl['title'],'summary'=>$tpl['summary'],'when'=>$tpl['when'],'tags'=>'','steps'=>array_map(fn($s)=>['t'=>$s[0],'w'=>$s[1]],$tpl['steps'])];
$base??=['title'=>'','summary'=>'','when'=>'','tags'=>'','steps'=>[]];
$posted=isset($GLOBALS['sw_form']);
if($posted){
    $warn=array_map('intval',(array)($_POST['step_warn']??[]));
    $steps=[];
    foreach(sw_post_list('step_text') as $i=>$t)$steps[]=['t'=>$t,'w'=>in_array($i,$warn,true)?1:0];
}else $steps=$base['steps'];
while(count($steps)<3)$steps[]=['t'=>'','w'=>0];
$val=fn($k,$d)=>$posted?sw_old($k):$d;
$space=$val('space',$doc?(string)sw_meta($doc,'space'):(isset($spaces[sw_query('space')])?sw_query('space'):($tpl?array_key_first($spaces):array_key_first($spaces))));
$type=$val('doc_type',$doc?sw_type($doc):($tpl['type']??'procedure'));
$interval=(int)$val('interval',(string)($doc?(int)sw_meta($doc,'interval'):(int)sw_oset($org,'interval',180)));
$owner=(int)$val('doc_owner',(string)($doc?(int)sw_meta($doc,'owner'):$uid));
$reads_on=$posted?sw_post('reads_on')==='1':($doc && sw_meta($doc,'reads_on'));
$readers=$posted?array_map('intval',(array)($_POST['readers']??[])):($doc && is_array(sw_meta($doc,'readers'))?array_map('intval',sw_meta($doc,'readers')):[]);
$audience=$posted?sw_post('audience'):($readers?'some':'all');
$live=$doc?sw_live($doc):null;
$members=sw_members($org);
$editors=array_filter($members,fn($m)=>sw_can('doc.edit',$m->ID));
$author=$doc?((int)sw_meta($doc,'work_by')?:$uid):$uid;
$revs=array_filter($members,fn($m)=>$m->ID!==$author && sw_can('doc.review',$m->ID));
$direct=sw_can_publish_direct($org,$uid);
?>
<header class="app-head">
    <div>
        <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(sw_app_url('docs'))?>">Library</a><?=swt_icon('chevron-right',14)?><?php if($doc):?><a href="<?=esc_url(sw_app_url('doc',$doc->ID))?>"><?=esc_html(sw_shown($doc)['title'])?></a><?php else:?><span>New</span><?php endif?></nav>
        <h1 class="h-app"><?=$is_new?'New document':($live?'Version '.(sw_version($doc)+1).' of '.esc_html($live['title']):'Edit draft')?></h1>
        <?php if($live):?><p class="sub">Everyone keeps reading version <?=sw_version($doc)?> until this one is <?=$direct?'published':'reviewed and published'?>.</p><?php endif?>
    </div>
</header>

<?php if($is_new && !$tpl && !$posted):?>
<section class="tpl-row" aria-label="Start from a template">
    <h2 class="sub">Start from a template, or write from scratch below.</h2>
    <div class="tpl-cards">
        <?php foreach(SW_TEMPLATES as $k=>$t):?><a class="tpl" href="<?=esc_url(sw_app_url('new',0,['tpl'=>$k,'space'=>sw_query('space')]))?>"><?=swt_icon(SW_TYPES[$t['type']][1],20)?><b><?=esc_html($t['title'])?></b><small><?=count($t['steps'])?> steps, <?=esc_html(strtolower(SW_TYPES[$t['type']][0]))?></small></a><?php endforeach?>
    </div>
</section>
<?php endif?>

<form method="post" class="doc-form" data-doc-form>
    <?php swt_nonce('doc_save')?>
    <input type="hidden" name="doc_id" value="<?=$doc?$doc->ID:0?>">
    <div class="doc-form-main">
        <?php swt_error('doc_save')?>
        <section class="card sheet">
            <label class="title-field"><span class="sr">Title</span><input name="doc_title" required maxlength="140" placeholder="Title, such as Closing the kitchen" value="<?=esc_attr($val('doc_title',$base['title']))?>"></label>
            <div class="grid2">
                <label><span>Space</span><select name="space"><?php foreach($spaces as $n=>$s):?><option <?=selected($space,$n,false)?>><?=esc_html($n)?></option><?php endforeach?></select></label>
                <label><span>Kind of document</span><select name="doc_type"><?php foreach(SW_TYPES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected($type,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            </div>
            <label><span>Summary <small>One or two sentences: what this is for</small></span><textarea name="summary" rows="2" maxlength="600"><?=esc_textarea($posted?sw_old_text('summary'):$base['summary'])?></textarea></label>
            <label><span>When it applies <small>The trigger: a time, an event, a role</small></span><input name="when_text" maxlength="300" placeholder="Every morning at opening, by the first person in" value="<?=esc_attr($posted?sw_old_text('when_text'):$base['when'])?>"></label>
        </section>

        <section class="card">
            <header><h2 class="h-card"><?=swt_icon('list-ordered',20)?>Steps</h2><span class="sub">One action per step. Mark anything that can hurt someone or break something as a warning.</span></header>
            <ol class="step-edit" data-steps>
                <?php foreach($steps as $i=>$s):?>
                <li class="step-row<?=$s['w']?' is-warn':''?>">
                    <span class="step-n" aria-hidden="true"></span>
                    <label class="step-text"><span class="sr">Step text</span><textarea name="step_text[]" rows="2" maxlength="1000" placeholder="Do one thing, in plain words"><?=esc_textarea($s['t'])?></textarea></label>
                    <div class="step-tools">
                        <label class="warn-toggle" title="Mark as a warning"><input type="checkbox" name="step_warn[]" value="<?=$i?>" <?=checked($s['w'],1,false)?> data-warn><?=swt_icon('triangle-alert',16)?><span>Warning</span></label>
                        <button type="button" class="icon-btn" data-up aria-label="Move up"><?=swt_icon('arrow-up',16)?></button>
                        <button type="button" class="icon-btn" data-down aria-label="Move down"><?=swt_icon('arrow-down',16)?></button>
                        <button type="button" class="icon-btn" data-remove aria-label="Remove step"><?=swt_icon('x',16)?></button>
                    </div>
                </li>
                <?php endforeach?>
            </ol>
            <button type="button" class="btn ghost small" data-add-step><?=swt_icon('plus',16)?>Add a step</button>
            <label><span>Tags <small>Comma separated, for search</small></span><input name="tags" maxlength="200" value="<?=esc_attr($val('tags',(string)($base['tags']??'')))?>" placeholder="washer, start-up"></label>
        </section>

        <?php if(sw_can('doc.edit') || sw_can('reads.assign')):?>
        <section class="card">
            <h2 class="h-card"><?=swt_icon('settings',20)?>Ownership and reading</h2>
            <?php if(sw_can('doc.edit')):?>
            <div class="grid2">
                <label><span>Owner <small>Gets the review reminders and flags</small></span><select name="doc_owner"><?php foreach($editors as $m):?><option value="<?=$m->ID?>" <?=selected($owner,$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
                <label><span>Review it</span><select name="interval"><?php foreach(SW_INTERVALS as $d=>$l):?><option value="<?=$d?>" <?=selected($interval,$d,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            </div>
            <?php endif?>
            <?php if(sw_can('reads.assign')):?>
            <fieldset class="reads-set<?=sw_limit($org,'reads')?'':' locked'?>">
                <legend class="sr">Required reading</legend>
                <label class="switch"><input type="checkbox" name="reads_on" value="1" <?=checked($reads_on,true,false)?> <?=sw_limit($org,'reads')?'':'disabled'?> data-reads><span class="sw-ui" aria-hidden="true"></span><span><b>Required reading</b><small><?=sw_limit($org,'reads')?'People read it and sign that they understood it.':'Read-and-sign is on the Team and Business plans.'?></small></span></label>
                <div class="audience" data-audience <?=$reads_on?'':'hidden'?>>
                    <label class="radio"><input type="radio" name="audience" value="all" <?=checked($audience!=='some',true,false)?> data-aud><span>Everyone in the workspace</span></label>
                    <label class="radio"><input type="radio" name="audience" value="some" <?=checked($audience,'some',false)?> data-aud><span>Chosen people</span></label>
                    <div class="people-pick" data-people <?=$audience==='some'?'':'hidden'?>>
                        <?php foreach($members as $m):?><label class="check"><input type="checkbox" name="readers[]" value="<?=$m->ID?>" <?=checked(in_array($m->ID,$readers,true),true,false)?>><span><?=esc_html($m->display_name)?></span></label><?php endforeach?>
                    </div>
                </div>
            </fieldset>
            <?php endif?>
        </section>
        <?php endif?>
    </div>

    <aside class="doc-form-side">
        <section class="card sticky publish-card">
            <h2 class="h-card"><?=swt_icon('send-horizontal',20)?><?=$live?'Version '.(sw_version($doc)+1):'Publishing'?></h2>
            <?php if($live):?><label><span>What changed? <small>Readers see this</small></span><textarea name="change_note" rows="3" maxlength="300" placeholder="Added the push test after two carts tipped"><?=esc_textarea($posted?sw_old_text('change_note'):(string)sw_meta($doc,'work_note'))?></textarea></label><?php endif?>
            <?php if($revs):?>
            <label><span>Reviewer</span><select name="reviewer"><option value="0">Space lead or any reviewer</option><?php foreach($revs as $m):?><option value="<?=$m->ID?>" <?=selected((int)($posted?sw_post('reviewer'):sw_default_reviewer($org,$space,$author)),$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label>
            <?php endif?>
            <?php if($live && $direct && sw_meta($doc,'reads_on')):?><label class="check"><input type="checkbox" name="reask" value="1" checked><span>Ask everyone to sign again if I publish</span></label><?php endif?>
            <div class="form-btns">
                <?php if($revs):?><button class="btn primary wide" type="submit" name="intent" value="review"><?=swt_icon('send-horizontal',18)?>Send for review</button><?php endif?>
                <?php if($direct):?><button class="btn <?=$revs?'ghost':'primary'?> wide" type="submit" name="intent" value="publish"><?=swt_icon('badge-check',18)?>Publish now</button><?php endif?>
                <button class="btn ghost wide" type="submit" name="intent" value="draft">Save draft</button>
            </div>
            <p class="small-print"><?=$direct?($revs?'This workspace lets you publish without a review. A second pair of eyes still helps.':'Nobody else can review yet, so you publish directly.'):'A reviewer checks every change before it goes live. You can\'t review your own.'?></p>
        </section>
    </aside>
</form>
