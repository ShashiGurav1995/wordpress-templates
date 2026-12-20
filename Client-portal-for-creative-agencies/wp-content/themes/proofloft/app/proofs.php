<?php defined('ABSPATH') || exit;
$status=pfl_query('status'); $project=(int)pfl_query('project'); $q=pfl_query('q'); $layout=pfl_query('layout','board')==='list'?'list':'board';
$tabs=['' =>'All active','draft'=>'Draft','in_review'=>'In review','changes'=>'Changes requested','approved'=>'Approved'];
if($role==='client')unset($tabs['draft']);
if(pfl_can('delete_proofs'))$tabs['archived']='Archived';
if(!isset($tabs[$status]))$status='';
$args=['search'=>$q];
if($project)$args['projects']=[$project];
if($status)$args['status']=[$status];
else $args['status']=['draft','in_review','changes','approved'];
$proofs=pfl_visible_proofs($ws,$args);
$projects=pfl_visible_projects($ws);
$base=array_filter(['project'=>$project?:null,'q'=>$q?:null,'layout'=>$layout==='list'?'list':null]);
?>
<div class="page-head">
  <div><p class="eyebrow">Proofs</p><h1 class="h1 app-h1"><?php echo $q?esc_html('Results for "'.$q.'"'):'Everything in review'; ?></h1></div>
  <div class="seg" role="group" aria-label="Layout">
    <a href="<?php echo esc_url(pfl_app_url('proofs',array_merge($base,['status'=>$status?:null,'layout'=>null]))); ?>" <?php if($layout==='board')echo 'aria-current="true"'; ?>><?php echo pft_icon('kanban'); ?><span class="sr">Board</span></a>
    <a href="<?php echo esc_url(pfl_app_url('proofs',array_merge($base,['status'=>$status?:null,'layout'=>'list']))); ?>" <?php if($layout==='list')echo 'aria-current="true"'; ?>><?php echo pft_icon('list'); ?><span class="sr">List</span></a>
  </div>
</div>
<div class="filters">
  <nav class="tabs" aria-label="Filter by status">
    <?php foreach($tabs as $k=>$label): ?><a href="<?php echo esc_url(pfl_app_url('proofs',array_merge($base,['status'=>$k?:null]))); ?>" <?php if($status===$k)echo 'aria-current="page"'; ?>><?php echo esc_html($label); ?></a><?php endforeach; ?>
  </nav>
  <form method="get" action="<?php echo esc_url(pfl_url('app')); ?>" class="filter-form">
    <input type="hidden" name="view" value="proofs"><?php if($status): ?><input type="hidden" name="status" value="<?php echo esc_attr($status); ?>"><?php endif; ?><?php if($layout==='list'): ?><input type="hidden" name="layout" value="list"><?php endif; ?><?php if($q): ?><input type="hidden" name="q" value="<?php echo esc_attr($q); ?>"><?php endif; ?>
    <label class="sr" for="fp">Project</label>
    <select id="fp" name="project" data-autosubmit><option value="">All projects</option><?php foreach($projects as $pr): ?><option value="<?php echo (int)$pr->ID; ?>" <?php selected($project,$pr->ID); ?>><?php echo esc_html($pr->post_title); ?></option><?php endforeach; ?></select>
    <noscript><button class="btn btn-ghost btn-sm">Filter</button></noscript>
  </form>
</div>
<?php if(!$proofs): ?>
  <div class="panel empty big"><?php echo pft_icon('inbox'); ?><h2>No proofs here</h2><p class="muted"><?php echo $role==='client'?'When your agency sends you work to review, it appears here.':'Try another filter, or upload something new.'; ?></p><?php if(pfl_can('edit_proofs')&&pfl_writable($ws)): ?><a class="btn btn-brand" href="<?php echo esc_url(pfl_app_url('proof-new',$project?['project'=>$project]:[])); ?>"><?php echo pft_icon('plus'); ?> New proof</a><?php endif; ?></div>
<?php elseif($layout==='list'||$status): ?>
  <div class="panel"><div class="prows"><?php foreach($proofs as $p)echo pft_proof_row($p); ?></div></div>
<?php else:
  $cols=['draft'=>[],'in_review'=>[],'changes'=>[],'approved'=>[]];
  if($role==='client')unset($cols['draft']);
  foreach($proofs as $p){ $s=pfl_proof_status($p); if(isset($cols[$s]))$cols[$s][]=$p; } ?>
  <div class="board" style="--cols:<?php echo count($cols); ?>">
    <?php foreach($cols as $k=>$items): ?>
      <section class="col col-<?php echo esc_attr($k); ?>">
        <h2><?php echo pft_status($k); ?><span class="count"><?php echo count($items); ?></span></h2>
        <?php foreach($items as $i=>$p): $m=pft_proof_meta($p); $as=(int)pfl_meta($p,'assignee',0); ?>
          <a class="bcard" href="<?php echo esc_url(pfl_app_url('proof',['id'=>$p->ID])); ?>" style="--i:<?php echo $i; ?>">
            <span class="bcard-img"><?php echo pft_thumb($p); ?><em>v<?php echo (int)$m['n']; ?></em></span>
            <b><?php echo esc_html($p->post_title); ?></b>
            <small><i class="sw" style="--c:<?php echo esc_attr($m['color']); ?>"></i><?php echo esc_html($m['client']?$m['client']->post_title:''); ?></small>
            <span class="bcard-foot"><?php echo pft_due($m['due'],$m['status']); ?><?php if($as)echo pft_avatar($as,'sm'); ?></span>
          </a>
        <?php endforeach; if(!$items): ?><p class="col-empty">Nothing here</p><?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
