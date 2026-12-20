<?php defined('ABSPATH') || exit;
$id=(int)pfl_query('id'); $p=$id?get_post($id):null;
if($p&&!pfl_can_see_proof($p))$p=null;
$editing=(bool)$p;
$projects=array_filter(pfl_projects($ws),fn($x)=>pfl_meta($x,'state','active')==='active'||($p&&(int)pfl_meta($p,'project')===$x->ID));
$team=pfl_members($ws,['owner','manager','creative']);
$cur=[
  'item_title'=>pfl_old('item_title',$p?$p->post_title:''),
  'project'=>(int)pfl_old('project',$p?pfl_meta($p,'project'):pfl_query('project')),
  'kind'=>pfl_old('kind',$p?pfl_meta($p,'kind','design'):'design'),
  'brief'=>pfl_old('brief',$p?$p->post_content:''),
  'due'=>pfl_old('due',$p&&pfl_meta($p,'due')?wp_date('Y-m-d',(int)pfl_meta($p,'due')):''),
  'assignee'=>(int)pfl_old('assignee',$p?pfl_meta($p,'assignee'):$uid),
];
?>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(pfl_app_url('proofs')); ?>">Proofs</a><?php echo pft_icon('chevron-right'); ?><span aria-current="page"><?php echo $editing?'Edit details':'New proof'; ?></span></nav>
<div class="page-head"><div><h1 class="h1 app-h1"><?php echo $editing?esc_html('Edit "'.$p->post_title.'"'):'Upload something for review'; ?></h1><p class="muted"><?php echo $editing?'Change the details. To change the work itself, upload a new version from the proof page.':'One proof per piece of work. Each upload after this becomes a new version.'; ?></p></div></div>
<?php if(!$projects): ?>
  <div class="panel empty big"><?php echo pft_icon('briefcase'); ?><h2>Create a project first</h2><p class="muted">Every proof belongs to a project, and every project to a client.</p><?php if(pfl_can('manage_projects')): ?><a class="btn btn-brand" href="<?php echo esc_url(pfl_app_url('projects')); ?>">Create a project</a><?php else: ?><p>Ask an account manager to create one.</p><?php endif; ?></div>
<?php return; endif; ?>
<form method="post" enctype="multipart/form-data" class="panel form form-wide" action="<?php echo esc_url(pfl_app_url('proof-new',$editing?['id'=>$p->ID]:[])); ?>">
  <?php echo pft_error_box(); ?>
  <?php echo pft_form('proof_save'); ?><input type="hidden" name="proof_id" value="<?php echo $editing?(int)$p->ID:0; ?>">
  <div class="grid-2">
    <label class="field span-2"><span>Title</span><input name="item_title" required maxlength="120" value="<?php echo esc_attr($cur['item_title']); ?>" placeholder="Bag label sketches"></label>
    <label class="field"><span>Project</span><select name="project" required><option value="">Choose…</option><?php foreach($projects as $pr): $cl=get_post(pfl_meta($pr,'client')); ?><option value="<?php echo (int)$pr->ID; ?>" <?php selected($cur['project'],$pr->ID); ?>><?php echo esc_html($pr->post_title.($cl?' · '.$cl->post_title:'')); ?></option><?php endforeach; ?></select></label>
    <label class="field"><span>Kind of work</span><select name="kind"><?php foreach(PFL_KINDS as $k=>$l): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($cur['kind'],$k); ?>><?php echo esc_html($l); ?></option><?php endforeach; ?></select></label>
    <label class="field"><span>Review due <small>Optional</small></span><input type="date" name="due" value="<?php echo esc_attr($cur['due']); ?>"></label>
    <label class="field"><span>Owner at the agency</span><select name="assignee"><?php foreach($team as $t): ?><option value="<?php echo (int)$t; ?>" <?php selected($cur['assignee'],$t); ?>><?php echo esc_html(pfl_user_name($t)); ?></option><?php endforeach; ?></select></label>
    <label class="field span-2"><span>Brief or context for the client <small>Optional</small></span><textarea name="brief" rows="4"><?php echo esc_textarea($cur['brief']); ?></textarea></label>
  </div>
  <?php if(!$editing): ?>
    <fieldset class="fieldset"><legend>Version 1</legend>
      <label class="drop" data-drop><input type="file" name="asset" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.mp4"><span><?php echo pft_icon('upload'); ?><b>Drop a file or choose one</b><small>JPG, PNG, GIF, WebP, PDF or MP4, up to <?php echo PFL_MAX_UPLOAD; ?> MB</small></span></label>
      <label class="field"><span>Or share a link instead <small>A staging site, a video, a deck</small></span><input type="url" name="asset_link" value="<?php echo esc_attr(pfl_old('asset_link')); ?>" placeholder="https://"></label>
      <label class="field"><span>Note for this version <small>Optional</small></span><input name="version_note" value="<?php echo esc_attr(pfl_old('version_note')); ?>" placeholder="First pass at three directions"></label>
      <label class="check"><input type="checkbox" name="send_now" value="1" <?php checked(!empty($_POST)?!empty($_POST['send_now']):true); ?>> Send to the client now. Untick to keep it as a draft only your team sees.</label>
    </fieldset>
  <?php endif; ?>
  <div class="row-btns"><button class="btn btn-brand btn-lg"><?php echo $editing?'Save details':'Create proof'; ?></button><a class="btn btn-ghost btn-lg" href="<?php echo esc_url($editing?pfl_app_url('proof',['id'=>$p->ID]):pfl_app_url('proofs')); ?>">Cancel</a></div>
</form>
