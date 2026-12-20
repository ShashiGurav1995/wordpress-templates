<?php defined('ABSPATH') || exit;
$projects=pfl_visible_projects($ws); $clients=pfl_clients($ws); $edit=(int)pfl_query('edit');
$editing=$edit?get_post($edit):null; if($editing&&(!pfl_in_ws($editing,$ws)||$editing->post_type!=='pfl_project'))$editing=null;
$manage=pfl_can('manage_projects');
?>
<div class="page-head"><div><p class="eyebrow">Projects</p><h1 class="h1 app-h1"><?php echo $role==='client'?'Your projects':'Projects'; ?></h1></div></div>
<div class="split-app<?php echo $manage?'':' one'; ?>">
  <div class="cards-grid">
    <?php if(!$projects): ?><div class="panel empty"><?php echo pft_icon('briefcase'); ?><p>No projects yet.</p></div><?php endif; ?>
    <?php foreach($projects as $i=>$pr):
      $ps=pfl_visible_proofs($ws,['projects'=>[$pr->ID]]); $done=count(array_filter($ps,fn($x)=>pfl_proof_status($x)==='approved'));
      $waiting=count(array_filter($ps,fn($x)=>pfl_proof_status($x)==='in_review'));
      $cl=get_post(pfl_meta($pr,'client')); $col=pfl_meta($pr,'color','#2D5BFF'); $wrapped=pfl_meta($pr,'state','active')==='wrapped'; ?>
      <article class="panel proj<?php echo $wrapped?' wrapped':''; ?>" style="--c:<?php echo esc_attr($col); ?>;--d:<?php echo $i*0.05; ?>s" data-reveal>
        <div class="proj-top"><span class="sw lg" style="--c:<?php echo esc_attr($col); ?>"></span><?php if($wrapped): ?><span class="tag">Wrapped</span><?php endif; ?></div>
        <h2 class="h4"><a href="<?php echo esc_url(pfl_app_url('proofs',['project'=>$pr->ID])); ?>"><?php echo esc_html($pr->post_title); ?></a></h2>
        <p class="muted small"><?php echo esc_html($cl?$cl->post_title:'No client'); ?></p>
        <div class="ring" style="--p:<?php echo $ps?round($done/count($ps)*100):0; ?>" role="img" aria-label="<?php echo esc_attr("$done of ".count($ps).' approved'); ?>"><span><?php echo $done; ?>/<?php echo count($ps); ?></span></div>
        <p class="small"><?php echo (int)$waiting; ?> waiting on the client · <?php echo count($ps)-$done-$waiting; ?> in progress</p>
        <?php if($manage): ?>
          <div class="proj-actions">
            <a class="link-btn" href="<?php echo esc_url(pfl_app_url('projects',['edit'=>$pr->ID])); ?>"><?php echo pft_icon('pencil'); ?> Edit</a>
            <form method="post"><?php echo pft_form('project_status'); ?><input type="hidden" name="project_id" value="<?php echo (int)$pr->ID; ?>"><button class="link-btn"><?php echo pft_icon($wrapped?'rotate-ccw':'archive'); ?> <?php echo $wrapped?'Reopen':'Wrap up'; ?></button></form>
            <?php if(!$ps): ?><form method="post"><?php echo pft_form('project_delete'); ?><input type="hidden" name="project_id" value="<?php echo (int)$pr->ID; ?>"><button class="link-btn danger" data-confirm="Delete this empty project?"><?php echo pft_icon('trash-2'); ?> Delete</button></form><?php endif; ?>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if($manage): ?>
  <aside class="panel side-form">
    <h2 class="h4"><?php echo $editing?'Edit project':'New project'; ?></h2>
    <?php if(!$clients): ?><p class="muted">Add a client company first.</p><a class="btn btn-brand btn-block" href="<?php echo esc_url(pfl_app_url('clients')); ?>">Add a client</a>
    <?php else: ?>
    <?php echo pft_error_box(); ?>
    <form method="post" class="form tight" action="<?php echo esc_url(pfl_app_url('projects',$editing?['edit'=>$editing->ID]:[])); ?>">
      <?php echo pft_form('project_save'); ?><input type="hidden" name="project_id" value="<?php echo $editing?(int)$editing->ID:0; ?>">
      <label class="field"><span>Project name</span><input name="item_title" required value="<?php echo esc_attr(pfl_old('item_title',$editing?$editing->post_title:'')); ?>" placeholder="Spring packaging refresh"></label>
      <label class="field"><span>Client</span><select name="client" required><?php foreach($clients as $c): ?><option value="<?php echo (int)$c->ID; ?>" <?php selected((int)pfl_old('client',$editing?pfl_meta($editing,'client'):0),$c->ID); ?>><?php echo esc_html($c->post_title); ?></option><?php endforeach; ?></select></label>
      <fieldset class="colors"><legend>Color</legend><?php $sel=pfl_old('color',$editing?pfl_meta($editing,'color'):PFL_COLORS[1]); foreach(PFL_COLORS as $c): ?><label style="--c:<?php echo esc_attr($c); ?>"><input type="radio" name="color" value="<?php echo esc_attr($c); ?>" <?php checked($sel,$c); ?>><span class="sr"><?php echo esc_html($c); ?></span></label><?php endforeach; ?></fieldset>
      <button class="btn btn-brand btn-block"><?php echo $editing?'Save project':'Create project'; ?></button>
      <?php if($editing): ?><a class="btn btn-ghost btn-block" href="<?php echo esc_url(pfl_app_url('projects')); ?>">Cancel</a><?php endif; ?>
    </form>
    <?php endif; ?>
  </aside>
  <?php endif; ?>
</div>
