<?php defined('ABSPATH') || exit;
$all=pfl_visible_proofs($ws);
$by=['draft'=>0,'in_review'=>0,'changes'=>0,'approved'=>0];
$overdue=[]; $approved30=0;
foreach($all as $p){
    $s=pfl_proof_status($p); if(isset($by[$s]))$by[$s]++;
    $due=(int)pfl_meta($p,'due',0);
    if($due&&$due<time()&&in_array($s,['draft','in_review','changes'],true))$overdue[]=$p;
    if($s==='approved'&&(int)pfl_meta($p,'approved',0)>time()-30*DAY_IN_SECONDS)$approved30++;
}
$hour=(int)wp_date('G');
$hello=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
if($role==='client'){
    $needs=pfl_visible_proofs($ws,['status'=>['in_review']]);
    $needs_title='Waiting for your review'; $needs_empty='Nothing needs your review right now. We\'ll alert you when something does.';
}elseif($role==='creative'){
    $needs=array_filter($all,fn($p)=>in_array(pfl_proof_status($p),['changes','draft'],true)&&(int)pfl_meta($p,'assignee',0)===$uid);
    $needs_title='Back on your desk'; $needs_empty='No changes waiting on you. Nice.';
}else{
    $needs=[];
    foreach(array_merge($overdue,array_filter($all,fn($p)=>pfl_proof_status($p)==='changes')) as $p)$needs[$p->ID]=$p;
    $needs=array_values($needs);
    $needs_title='Needs attention'; $needs_empty='Nothing overdue and no changes waiting.';
}
$total=max(1,array_sum($by));
$projects=pfl_visible_projects($ws);
$welcome=pfl_meta($ws,'welcome','');
?>
<div class="page-head">
  <div>
    <p class="eyebrow"><?php echo esc_html(wp_date('l j F')); ?></p>
    <h1 class="h1 app-h1" data-split><?php echo esc_html($hello.', '.strtok(pfl_user_name($uid),' ').'.'); ?></h1>
  </div>
  <?php if(pfl_can('export')): ?><a class="btn btn-ghost btn-sm" href="<?php echo esc_url(wp_nonce_url(pfl_app_url('export'),'pfl_export')); ?>"><?php echo pft_icon('download'); ?> Export approvals</a><?php endif; ?>
</div>
<?php if($role==='client'&&$welcome): ?><div class="welcome-note" data-reveal><?php echo pft_icon('quote'); ?><p><?php echo esc_html($welcome); ?><small>— <?php echo esc_html($ws->post_title); ?></small></p></div><?php endif; ?>

<div class="kpis">
  <?php $kp=[
    ['in_review','Waiting on client',$by['in_review'],'send'],
    ['changes','Changes requested',$by['changes'],'rotate-ccw'],
    ['approved','Approved, last 30 days',$approved30,'badge-check'],
    ['late','Overdue',count($overdue),'clock'],
  ]; foreach($kp as $i=>[$k,$label,$n,$ic]): ?>
    <a class="kpi kpi-<?php echo esc_attr($k); ?>" href="<?php echo esc_url(pfl_app_url('proofs',$k==='late'?[]:['status'=>$k])); ?>" data-reveal style="--d:<?php echo $i*0.06; ?>s">
      <span class="kpi-ico"><?php echo pft_icon($ic); ?></span><b data-count="<?php echo (int)$n; ?>"><?php echo (int)$n; ?></b><span><?php echo esc_html($label); ?></span>
    </a>
  <?php endforeach; ?>
</div>

<div class="dash-grid">
  <section class="panel" data-reveal>
    <div class="panel-head"><h2><?php echo esc_html($needs_title); ?></h2><a class="link-arrow" href="<?php echo esc_url(pfl_app_url('proofs')); ?>">All proofs <?php echo pft_icon('arrow-right'); ?></a></div>
    <?php if(!$needs): ?><div class="empty"><?php echo pft_icon('circle-check'); ?><p><?php echo esc_html($needs_empty); ?></p></div>
    <?php else: ?><div class="prows"><?php foreach(array_slice($needs,0,6) as $p)echo pft_proof_row($p); ?></div><?php endif; ?>
  </section>

  <section class="panel" data-reveal style="--d:.08s">
    <div class="panel-head"><h2>Pipeline</h2><span class="muted small"><?php echo array_sum($by); ?> active proofs</span></div>
    <div class="pipe" role="img" aria-label="<?php echo esc_attr(implode(', ',array_map(fn($k,$n)=>PFL_STATUSES[$k].': '.$n,array_keys($by),$by))); ?>">
      <?php foreach($by as $k=>$n): if(!$n)continue; ?><span class="pipe-seg seg-<?php echo esc_attr($k); ?>" style="--w:<?php echo round($n/$total*100,2); ?>%"></span><?php endforeach; ?>
    </div>
    <ul class="pipe-legend"><?php foreach($by as $k=>$n): if($role==='client'&&$k==='draft')continue; ?><li><i class="seg-<?php echo esc_attr($k); ?>"></i><?php echo esc_html(PFL_STATUSES[$k]); ?><b><?php echo (int)$n; ?></b></li><?php endforeach; ?></ul>
    <h3 class="panel-sub">Projects</h3>
    <ul class="proj-bars">
      <?php foreach(array_slice($projects,0,5) as $i=>$pr):
        $ps=pfl_visible_proofs($ws,['projects'=>[$pr->ID]]); $done=count(array_filter($ps,fn($x)=>pfl_proof_status($x)==='approved')); $pct=$ps?round($done/count($ps)*100):0; ?>
        <li><a href="<?php echo esc_url(pfl_app_url('proofs',['project'=>$pr->ID])); ?>"><span><i class="sw" style="--c:<?php echo esc_attr(pfl_meta($pr,'color','#2D5BFF')); ?>"></i><?php echo esc_html($pr->post_title); ?></span><small><?php echo $done; ?>/<?php echo count($ps); ?> approved</small></a><span class="bar"><i style="--w:<?php echo $pct; ?>%;--c:<?php echo esc_attr(pfl_meta($pr,'color','#2D5BFF')); ?>;--i:<?php echo $i; ?>"></i></span></li>
      <?php endforeach; if(!$projects): ?><li class="muted">No projects yet.<?php if(pfl_can('manage_projects')): ?> <a href="<?php echo esc_url(pfl_app_url('projects')); ?>">Create the first one</a>.<?php endif; ?></li><?php endif; ?>
    </ul>
  </section>

  <section class="panel span-2" data-reveal style="--d:.12s">
    <div class="panel-head"><h2>Recent activity</h2></div>
    <?php $acts=pfl_recent_activity($ws,10); if(!$acts): ?><div class="empty"><?php echo pft_icon('history'); ?><p>Activity shows up here as your team and clients work.</p></div>
    <?php else: ?><ul class="acts"><?php foreach($acts as $a)echo pft_activity_line($a); ?></ul><?php endif; ?>
  </section>
</div>
<?php if(!$all&&pfl_can('edit_proofs')): ?>
  <section class="panel onboard" data-reveal>
    <h2>Get your first approval in three steps</h2>
    <ol class="steps-mini">
      <li class="<?php echo pfl_clients($ws)?'done':''; ?>"><?php echo pft_icon('building-2'); ?><a href="<?php echo esc_url(pfl_app_url('clients')); ?>">Add a client company</a></li>
      <li class="<?php echo pfl_projects($ws)?'done':''; ?>"><?php echo pft_icon('briefcase'); ?><a href="<?php echo esc_url(pfl_app_url('projects')); ?>">Create a project</a></li>
      <li><?php echo pft_icon('upload'); ?><a href="<?php echo esc_url(pfl_app_url('proof-new')); ?>">Upload a proof and send it</a></li>
    </ol>
  </section>
<?php endif; ?>
