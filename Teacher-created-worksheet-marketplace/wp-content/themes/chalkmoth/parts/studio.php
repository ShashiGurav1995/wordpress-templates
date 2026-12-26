<?php defined('ABSPATH') || exit;
$uid=get_current_user_id();
if(!cm_is_teacher()):?>
<div class="wrap account"><div class="account-sheet"><span class="holes"><i></i><i></i></span>
    <h1>The studio is for teachers</h1><p>Apply with a short profile. Once a moderator approves you, your studio opens here.</p>
    <a class="btn btn-pencil" href="<?=esc_url(cm_url('teach').'#apply')?>">Apply to teach</a></div></div>
<?php return;endif;
$tab=in_array(cm_get('tab'),['units','marking','sessions','profile'],true)?cm_get('tab'):'overview';
$edit=cm_get('unit');
if($edit)$tab='units';
$mine=get_posts(['post_type'=>'cm_unit','author'=>$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>-1,'orderby'=>'modified']);
$waiting=get_posts(['post_type'=>'cm_submission','post_status'=>'publish','numberposts'=>-1,'meta_query'=>[['key'=>'_cm_teacher','value'=>$uid],['key'=>'_cm_state','value'=>'waiting']],'orderby'=>'date','order'=>'ASC']);
$sales=array_map('maybe_unserialize',get_user_meta($uid,'_cm_sale'));
$mode=cm_mode();
$sales=array_values(array_filter($sales,fn($s)=>is_array($s)&&($s['mode']??'')===$mode));
usort($sales,fn($a,$b)=>$b['at']<=>$a['at']);
$month=strtotime(wp_date('Y-m-01'));
$share_all=array_sum(array_column($sales,'share'));
$share_month=array_sum(array_column(array_filter($sales,fn($s)=>$s['at']>=$month),'share'));
$tabs=['overview'=>['Overview','chart-column'],'units'=>['Units','layers'],'marking'=>['Marking','clipboard-check'],'sessions'=>['Sessions','calendar'],'profile'=>['Profile','user']];
$status_label=['publish'=>'Published','pending'=>'In review','draft'=>'Draft'];
/* Learners with progress on a set of worksheets: [user id => [completed, last activity]]. */
$learners=function($sheet_ids){
    $out=[];
    if(!$sheet_ids)return $out;
    foreach(get_users(['meta_key'=>'_cm_progress','number'=>500,'fields'=>'ID']) as $l){
        $p=cm_progress($l);$hit=array_intersect_key($p,array_flip($sheet_ids));
        if($hit)$out[$l]=[count(array_filter($hit,fn($r)=>!empty($r['passed']))),max(array_column($hit,'at'))];
    }
    uasort($out,fn($a,$b)=>$b[1]<=>$a[1]);
    return $out;
};
?>
<section class="wrap studio-head">
    <div><h1>Teacher studio</h1><p class="muted">Signed in as <?=esc_html(cm_name($uid))?>. <a href="<?=esc_url(cm_teacher_url($uid))?>">View your public page</a></p></div>
    <nav class="studio-tabs" aria-label="Studio sections">
        <?php foreach($tabs as $k=>[$label,$icon]):?><a href="<?=esc_url($k==='overview'?cm_url('studio'):add_query_arg('tab',$k,cm_url('studio')))?>" <?=$tab===$k?'aria-current="page"':''?>><?=cmt_icon($icon,18)?><?=esc_html($label)?><?php if($k==='marking'&&$waiting):?><span class="count"><?=count($waiting)?></span><?php endif;?></a><?php endforeach;?>
    </nav>
</section>
<div class="wrap studio-body">
<?php if($tab==='overview'):
    $all_sheets=[];foreach($mine as $m)if($m->post_status==='publish')$all_sheets=array_merge($all_sheets,wp_list_pluck(cm_sheets($m->ID),'ID'));
    $people=$learners($all_sheets);[$avg,$n]=cm_teacher_rating($uid);
    $next=array_filter(cm_bookings(['meta_query'=>[['key'=>'_cm_teacher','value'=>$uid],['key'=>'_cm_state','value'=>'confirmed']]]),fn($b)=>(int)cm_meta($b->ID,'start')>time());?>
    <dl class="stat-row">
        <div><dt>Earned this month</dt><dd><?=esc_html($share_month?cm_money($share_month):'$0')?></dd></div>
        <div><dt>Earned in total</dt><dd><?=esc_html($share_all?cm_money($share_all):'$0')?></dd></div>
        <div><dt>Learners</dt><dd><?=count($people)?></dd></div>
        <div><dt>Rating</dt><dd><?=$n?number_format($avg,1).' <small>('.$n.')</small>':'None yet'?></dd></div>
    </dl>
    <?php if($mode!=='live'):?><p class="muted small"><?=cmt_icon('shield-check',16)?> Showing <?=$mode==='demo'?'simulated':'test'?> payments. Live sales are counted separately.</p><?php endif;?>
    <div class="studio-cols">
        <section class="panel"><h2>Recent sales</h2>
            <?php if(!$sales):?><p class="muted">No sales yet. Published units appear in the catalogue straight away.</p><?php endif;?>
            <table class="data-table slim"><tbody><?php foreach(array_slice($sales,0,8) as $s):?><tr><td><?=esc_html($s['label'])?></td><td class="muted"><?=esc_html(wp_date('j M',$s['at']))?></td><td class="num"><?=esc_html(cm_money($s['share']))?></td></tr><?php endforeach;?></tbody></table>
            <p class="muted small">You receive <?=CM_SHARE*100?>% of each price. Payouts are sent monthly by the site owner.</p>
        </section>
        <section class="panel"><h2>To do</h2>
            <ul class="todo">
                <li><a href="<?=esc_url(add_query_arg('tab','marking',cm_url('studio')))?>"><?=cmt_icon('clipboard-check',18)?><?=count($waiting)?> written <?=count($waiting)===1?'answer':'answers'?> to mark</a></li>
                <li><a href="<?=esc_url(add_query_arg('tab','sessions',cm_url('studio')))?>"><?=cmt_icon('calendar',18)?><?=count($next)?> upcoming <?=count($next)===1?'session':'sessions'?></a></li>
                <?php foreach($mine as $m):if($m->post_status==='draft'&&cm_meta($m->ID,'mod_note')):?><li class="warn"><a href="<?=esc_url(add_query_arg('unit',$m->ID,cm_url('studio')))?>"><?=cmt_icon('message-square',18)?>A moderator returned “<?=esc_html($m->post_title)?>”</a></li><?php endif;endforeach;?>
                <li><a href="<?=esc_url(add_query_arg('unit','new',cm_url('studio')))?>"><?=cmt_icon('plus',18)?>Start a new unit</a></li>
            </ul>
        </section>
    </div>
<?php elseif($tab==='units'&&!$edit):?>
    <div class="block-head"><h2>Your units</h2><a class="btn btn-pencil" href="<?=esc_url(add_query_arg('unit','new',cm_url('studio')))?>"><?=cmt_icon('plus',18)?>New unit</a></div>
    <?php if(!$mine):?><div class="empty"><p>Create your first unit: give it a title and price, then add worksheets.</p></div><?php endif;?>
    <table class="data-table"><thead><tr><th scope="col">Unit</th><th scope="col">Status</th><th scope="col">Worksheets</th><th scope="col">Price</th><th scope="col">Rating</th></tr></thead><tbody>
    <?php foreach($mine as $m):[$avg,$n]=cm_rating($m->ID);?><tr><th scope="row"><a href="<?=esc_url(add_query_arg('unit',$m->ID,cm_url('studio')))?>"><?=esc_html($m->post_title)?></a></th><td><span class="status s-<?=esc_attr($m->post_status)?>"><?=esc_html($status_label[$m->post_status]??$m->post_status)?></span></td><td><?=count(cm_sheets($m->ID,['publish','draft','pending']))?></td><td><?=esc_html(cm_money(cm_price($m->ID)))?></td><td><?=$n?number_format($avg,1).' ('.$n.')':'–'?></td></tr><?php endforeach;?>
    </tbody></table>
<?php elseif($tab==='units'):
    $u=$edit==='new'?null:get_post(absint($edit));
    if(($edit!=='new'&&!$u)||($u&&($u->post_type!=='cm_unit'||!current_user_can('edit_post',$u->ID)))):
        echo '<p class="empty">You can only edit your own units. <a href="'.esc_url(add_query_arg('tab','units',cm_url('studio'))).'">Back to your units</a></p>';
    else:
    $sheets=$u?cm_sheets($u->ID,['publish','draft','pending']):[];
    $s_edit=absint(cm_get('sheet'));$se=$s_edit?get_post($s_edit):null;
    if($se&&(int)$se->post_parent!==(int)($u->ID??0))$se=null;
    $subj=$u?cm_term($u->ID,'cm_subject'):null;$grd=$u?cm_term($u->ID,'cm_grade'):null;?>
    <p><a class="text-link" href="<?=esc_url(add_query_arg('tab','units',cm_url('studio')))?>"><?=cmt_icon('chevron-left',16)?>All units</a></p>
    <?php if($u&&cm_meta($u->ID,'mod_note')&&$u->post_status==='draft'):?><p class="notice-line"><?=cmt_icon('message-square',18)?>Moderator note: <?=esc_html(cm_meta($u->ID,'mod_note'))?></p><?php endif;?>
    <div class="editor-grid">
        <form method="post" class="stack-form panel">
            <h2><?=$u?'Unit details':'New unit'?> <?php if($u):?><span class="status s-<?=esc_attr($u->post_status)?>"><?=esc_html($status_label[$u->post_status]??'')?></span><?php endif;?></h2>
            <?php cm_form('unit','<input type="hidden" name="cm_unit_id" value="'.(int)($u->ID??0).'">');if(!$se)cmt_error();?>
            <label>Title<input name="cm_heading" maxlength="90" required value="<?=esc_attr($u->post_title??'')?>"></label>
            <label>One-line summary<input name="cm_intro" maxlength="220" required value="<?=esc_attr($u?cm_meta($u->ID,'intro'):'')?>" placeholder="What learners will be able to do after the unit"></label>
            <div class="two">
                <label>Subject<select name="cm_subject_id" required><option value="">Choose</option><?php foreach(get_terms(['taxonomy'=>'cm_subject','hide_empty'=>false]) as $t):?><option value="<?=$t->term_id?>" <?php selected($subj->term_id??0,$t->term_id)?>><?=esc_html($t->name)?></option><?php endforeach;?></select></label>
                <label>Grade band<select name="cm_grade_id" required><option value="">Choose</option><?php foreach(get_terms(['taxonomy'=>'cm_grade','hide_empty'=>false]) as $t):?><option value="<?=$t->term_id?>" <?php selected($grd->term_id??0,$t->term_id)?>><?=esc_html($t->name)?></option><?php endforeach;?></select></label>
            </div>
            <label>Price in US dollars <span class="muted">(0 for free, $1 to $50)</span><input type="number" name="cm_price" min="0" max="50" step="0.5" value="<?=esc_attr($u?cm_price($u->ID)/100:5)?>"></label>
            <label>Description<textarea name="cm_about" rows="6" maxlength="6000"><?=esc_textarea($u->post_content??'')?></textarea></label>
            <div class="row">
                <button class="btn btn-ink">Save unit</button>
                <?php if($u&&$u->post_status==='draft'):?><button class="btn btn-pencil" name="cm_send" value="1">Save and send for review</button><?php endif;?>
                <?php if($u):?><a class="text-link" href="<?=esc_url($u->post_status==='publish'?get_permalink($u):get_preview_post_link($u))?>" target="_blank">Preview</a><?php endif;?>
            </div>
            <?php if($u&&$u->post_status==='pending'):?><p class="muted small">A moderator is reviewing this unit. You can keep editing; changes are included in the review.</p><?php endif;?>
        </form>
        <?php if($u):?>
        <section id="sheets" class="panel">
            <h2>Worksheets</h2>
            <ol class="sheet-admin">
            <?php foreach($sheets as $s):?><li><a href="<?=esc_url(add_query_arg(['unit'=>$u->ID,'sheet'=>$s->ID],cm_url('studio')).'#sheet-form')?>"><?=esc_html($s->post_title)?></a><span class="muted small"><?=count(cm_questions($s->ID))?> questions<?=cm_meta($s->ID,'preview')?', free sample':''?></span>
                <form method="post"><?php cm_form('sheet_delete','<input type="hidden" name="cm_sheet_id" value="'.$s->ID.'">');?><button class="link-btn danger" data-confirm="Remove this worksheet?"><?=cmt_icon('trash-2',16)?><span class="sr">Remove <?=esc_html($s->post_title)?></span></button></form></li><?php endforeach;?>
            </ol>
            <form method="post" id="sheet-form" class="stack-form sheet-editor">
                <h3><?=$se?'Edit “'.esc_html($se->post_title).'”':'Add a worksheet'?></h3>
                <?php cm_form('sheet_save','<input type="hidden" name="cm_unit_id" value="'.$u->ID.'"><input type="hidden" name="cm_sheet_id" value="'.(int)($se->ID??0).'">');if($se||cm_post('cm_action')==='sheet_save')cmt_error();?>
                <div class="two"><label>Title<input name="cm_heading" maxlength="90" required value="<?=esc_attr($se->post_title??cm_post('cm_heading'))?>"></label><label>Minutes<input type="number" name="cm_minutes" min="1" max="120" required value="<?=esc_attr($se?cm_meta($se->ID,'minutes'):10)?>"></label></div>
                <label>Instructions and example<textarea name="cm_body" rows="5" maxlength="12000"><?=esc_textarea($se->post_content??cm_post('cm_body'))?></textarea></label>
                <label>Questions<textarea name="cm_questions" rows="10" class="mono-area" required data-qpreview><?=esc_textarea($se?cm_questions_text(cm_questions($se->ID)):(cm_post('cm_questions')?:"? What is 7 × 8?\n* 54\n+ 56\n* 64\n\n? Write the missing number: 6 × ___ = 42\n= 7|seven\n\n? Explain how you checked your answer.\n~"))?></textarea></label>
                <p class="muted small">Start each question with <code>?</code>. Add choices with <code>*</code>, and mark the correct one with <code>+</code>. Give a fill-in answer with <code>=</code>, separating accepted answers with <code>|</code>. Write <code>~</code> for a written answer you mark yourself.</p>
                <div class="q-preview" aria-live="polite" data-qpreview-out></div>
                <label class="check"><input type="checkbox" name="cm_preview" value="1" <?php checked($se?cm_meta($se->ID,'preview'):'')?>> Free sample: anyone can open this worksheet</label>
                <div class="row"><button class="btn btn-ink"><?=$se?'Save worksheet':'Add worksheet'?></button><?php if($se):?><a class="text-link" href="<?=esc_url(add_query_arg('unit',$u->ID,cm_url('studio')).'#sheets')?>">Cancel</a><?php endif;?></div>
            </form>
        </section>
        <?php $people=$learners(wp_list_pluck($sheets,'ID'));if($people):?>
        <section class="panel wide"><h2>Learners on this unit</h2>
            <table class="data-table slim"><thead><tr><th scope="col">Learner</th><th scope="col">Completed</th><th scope="col">Last activity</th></tr></thead><tbody>
            <?php foreach($people as $l=>[$c,$at]):?><tr><td><?=esc_html(cm_name($l))?></td><td><?=$c?> of <?=count($sheets)?></td><td class="muted"><?=esc_html(cm_when($at))?></td></tr><?php endforeach;?>
            </tbody></table></section>
        <?php endif;endif;?>
    </div>
    <?php endif;?>
<?php elseif($tab==='marking'):
    $marked=get_posts(['post_type'=>'cm_submission','post_status'=>'publish','numberposts'=>10,'meta_query'=>[['key'=>'_cm_teacher','value'=>$uid],['key'=>'_cm_state','value'=>['good','redo'],'compare'=>'IN']],'orderby'=>'modified']);?>
    <h2>Written answers to mark</h2>
    <?php cmt_error();if(!$waiting):?><div class="empty"><p>Nothing to mark. Written answers appear here when learners hand them in.</p></div><?php endif;?>
    <?php foreach($waiting as $s):?>
    <article class="mark-card panel">
        <header><?=cmt_avatar($s->post_author,'sm')?><span><strong><?=esc_html(cm_name($s->post_author))?></strong><span class="muted"><?=esc_html(get_the_title($s->post_parent))?>, <?=esc_html(get_the_title(cm_meta($s->ID,'unit')))?>, handed in <?=esc_html(human_time_diff(get_post_timestamp($s,'modified')))?> ago</span></span></header>
        <div class="answer"><?=nl2br(esc_html($s->post_content))?></div>
        <form method="post" class="stack-form">
            <?php cm_form('grade','<input type="hidden" name="cm_submission" value="'.$s->ID.'">');?>
            <label>Note for the learner<textarea name="cm_feedback" rows="3" maxlength="2000" required></textarea></label>
            <div class="row"><label class="pill"><input type="radio" name="cm_verdict" value="good" checked><span>Good work</span></label><label class="pill"><input type="radio" name="cm_verdict" value="redo"><span>Ask to try again</span></label><button class="btn btn-ink">Send feedback</button></div>
        </form>
    </article>
    <?php endforeach;if($marked):?>
    <h2>Recently marked</h2>
    <ul class="mark-list"><?php foreach($marked as $s):?><li class="<?=esc_attr(cm_meta($s->ID,'state'))?>"><strong><?=esc_html(cm_name($s->post_author))?></strong>, <?=esc_html(get_the_title($s->post_parent))?><span class="hand note-line"><?=esc_html(cm_meta($s->ID,'feedback'))?></span></li><?php endforeach;?></ul>
    <?php endif;?>
<?php elseif($tab==='sessions'):
    $h=cm_hours($uid);
    $books=array_filter(cm_bookings(['meta_query'=>[['key'=>'_cm_teacher','value'=>$uid]]]),fn($b)=>(int)cm_meta($b->ID,'start')>time()-HOUR_IN_SECONDS&&in_array(cm_meta($b->ID,'state'),['confirmed','conflict'],true));?>
    <div class="studio-cols">
        <form method="post" class="stack-form panel">
            <h2>When you take sessions</h2>
            <?php cm_form('hours');cmt_error();?>
            <fieldset><legend>Days</legend><div class="row wrap-row"><?php foreach([1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',7=>'Sun'] as $d=>$l):?><label class="pill"><input type="checkbox" name="cm_days[]" value="<?=$d?>" <?php checked(in_array($d,$h['days'],true))?>><span><?=$l?></span></label><?php endforeach;?></div></fieldset>
            <fieldset><legend>Start times <span class="muted">(<?=esc_html(wp_timezone_string())?>)</span></legend><div class="row wrap-row"><?php for($i=7;$i<=21;$i++):?><label class="pill"><input type="checkbox" name="cm_hours[]" value="<?=$i?>" <?php checked(in_array($i,$h['hours'],true))?>><span><?=esc_html(wp_date('g a',mktime($i,0,0)))?></span></label><?php endfor;?></div></fieldset>
            <label>Price for <?=CM_SESSION_MINUTES?> minutes, in US dollars <span class="muted">(0 to stop taking bookings)</span><input type="number" name="cm_rate" min="0" max="150" step="1" value="<?=esc_attr(cm_rate($uid)/100)?>"></label>
            <button class="btn btn-ink">Save session times</button>
            <p class="muted small">You receive <?=CM_SHARE*100?>% of each session price. Learners can book up to two weeks ahead and at least three hours before the start.</p>
        </form>
        <section class="panel"><h2>Upcoming sessions</h2>
            <?php if(!$books):?><p class="muted">No sessions booked yet.</p><?php endif;?>
            <ul class="sess-list"><?php foreach($books as $b):$start=(int)cm_meta($b->ID,'start');?>
                <li><span class="sess-date"><strong><?=esc_html(wp_date('j',$start))?></strong><?=esc_html(wp_date('M',$start))?></span>
                <span><strong><?=esc_html(wp_date('D g:i a',$start))?></strong> with <?=esc_html(cm_name($b->post_author))?><?php if($b->post_content):?><span class="muted small">“<?=esc_html(wp_trim_words($b->post_content,20))?>”</span><?php endif;?><?php if(cm_meta($b->ID,'state')==='conflict'):?><span class="small danger">Double-booked after an expired hold. Refund this learner.</span><?php endif;?></span>
                <form method="post"><?php cm_form('cancel','<input type="hidden" name="cm_booking" value="'.$b->ID.'">');?><button class="link-btn danger" data-confirm="Cancel this session? The learner will need a refund.">Cancel</button></form></li>
            <?php endforeach;?></ul>
        </section>
    </div>
<?php else:?>
    <form method="post" class="stack-form panel narrow">
        <h2>Your public profile</h2>
        <?php cm_form('profile');cmt_error();?>
        <label>Headline<input name="cm_headline" maxlength="90" required value="<?=esc_attr(cm_umeta($uid,'headline',''))?>"></label>
        <label>Subjects<input name="cm_subjects" maxlength="120" value="<?=esc_attr(cm_umeta($uid,'subjects',''))?>"></label>
        <label>About you<textarea name="cm_bio" rows="7" minlength="60" maxlength="1500" required><?=esc_textarea(cm_umeta($uid,'bio',''))?></textarea></label>
        <button class="btn btn-ink">Save profile</button>
    </form>
<?php endif;?>
</div>
