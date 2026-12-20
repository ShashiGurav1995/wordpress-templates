<dialog id="<?=$job?'edit-'.(int)$job->id:'add'?>">
<form class="stack" method="post">
<div class="row"><h3><?=$job?'Edit recurring job':'New recurring job'?></h3><button class="close" type="button" aria-label="Close"><?=rv_icon('x')?></button></div>
<?php rl_form($job?'edit':'create',$tab); ?>
<input type="hidden" name="id" value="<?=(int)($job->id??0)?>">
<label>Job name<input name="title" required maxlength="180" value="<?=esc_attr($job->title??'')?>" placeholder="HVAC inspection"></label>
<label>Location<input name="location" maxlength="180" value="<?=esc_attr($job->location??'')?>" placeholder="Building A · Roof"></label>
<label>Assigned to<select name="assignee"><?php foreach($names as $id=>$name): ?><option value="<?=(int)$id?>" <?php selected($job->assignee??get_current_user_id(),$id); ?>><?=esc_html($name)?></option><?php endforeach; ?></select></label>
<div class="fields">
<label><?=$job?'Next':'First'?> due date<input type="date" name="due" required value="<?=esc_attr($job->due??$today)?>" min="1000-01-01" max="9998-12-31"></label>
<label>Repeats<select name="cadence"><?php foreach(rl_cadences() as $slug=>$period): ?><option value="<?=esc_attr($slug)?>" <?php selected($job->cadence??'monthly',$slug); ?>><?=esc_html($period)?></option><?php endforeach; ?></select></label>
</div>
<label>Instructions<textarea name="notes" rows="3" maxlength="4000"><?=esc_textarea($job->notes??'')?></textarea></label>
<button class="btn"><?=$job?'Save changes':'Create job'?> <?=rv_icon('check')?></button>
</form></dialog>
