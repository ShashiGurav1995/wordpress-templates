<?php defined('ABSPATH') || exit;
$clients=pfl_clients($ws); $info=pfl_plan_info($ws); $edit=(int)pfl_query('edit');
$editing=$edit?get_post($edit):null; if($editing&&(!pfl_in_ws($editing,$ws)||$editing->post_type!=='pfl_client'))$editing=null;
$people=pfl_members($ws,['client']);
?>
<div class="page-head"><div><p class="eyebrow">Clients</p><h1 class="h1 app-h1">Client companies</h1><p class="muted"><?php echo count($clients); ?> of <?php echo $info['clients']?(int)$info['clients']:'unlimited'; ?> on your <?php echo esc_html($info['label']); ?> plan. People from each client are free.</p></div></div>
<div class="split-app">
  <div class="panel">
    <?php if(!$clients): ?><div class="empty"><?php echo pft_icon('building-2'); ?><p>Add your first client company to start a project.</p></div><?php else: ?>
    <table class="tbl">
      <thead><tr><th scope="col">Company</th><th scope="col">People</th><th scope="col">Projects</th><th scope="col"><span class="sr">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach($clients as $c): $who=array_filter($people,fn($u)=>pfl_user_client($u)===$c->ID); $projs=pfl_projects($ws,$c->ID); ?>
        <tr>
          <th scope="row"><span class="co"><span class="ws-badge sm" style="--h:<?php echo ($c->ID*71)%360; ?>"><?php echo esc_html(pfl_initials($c->post_title)); ?></span><span><b><?php echo esc_html($c->post_title); ?></b><?php if($site=pfl_meta($c,'site')): ?><small><a href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(wp_parse_url($site,PHP_URL_HOST)); ?></a></small><?php endif; ?></span></span></th>
          <td><span class="stack"><?php foreach(array_slice($who,0,4) as $u)echo pft_avatar($u,'sm'); ?></span> <?php echo count($who)?'':'<a class="small" href="'.esc_url(pfl_app_url('team',['client'=>$c->ID])).'">Invite</a>'; ?></td>
          <td><?php echo count($projs); ?></td>
          <td class="row-actions"><a class="link-btn" href="<?php echo esc_url(pfl_app_url('clients',['edit'=>$c->ID])); ?>"><?php echo pft_icon('pencil'); ?><span class="sr">Edit <?php echo esc_html($c->post_title); ?></span></a>
            <?php if(!$projs&&!$who): ?><form method="post"><?php echo pft_form('client_delete'); ?><input type="hidden" name="client_id" value="<?php echo (int)$c->ID; ?>"><button class="link-btn danger" data-confirm="Delete this client?"><?php echo pft_icon('trash-2'); ?><span class="sr">Delete</span></button></form><?php endif; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <aside class="panel side-form">
    <h2 class="h4"><?php echo $editing?'Edit client':'Add a client'; ?></h2>
    <?php echo pft_error_box(); ?>
    <?php if(!$editing&&!pfl_limit_ok($ws,'clients')): ?>
      <p class="muted">You've reached the <?php echo (int)$info['clients']; ?> client companies in <?php echo esc_html($info['label']); ?>.</p>
      <?php if(pfl_can('view_billing')): ?><a class="btn btn-brand btn-block" href="<?php echo esc_url(pfl_app_url('billing')); ?>">See plans</a><?php endif; ?>
    <?php else: ?>
    <form method="post" class="form tight" action="<?php echo esc_url(pfl_app_url('clients',$editing?['edit'=>$editing->ID]:[])); ?>">
      <?php echo pft_form('client_save'); ?><input type="hidden" name="client_id" value="<?php echo $editing?(int)$editing->ID:0; ?>">
      <label class="field"><span>Company name</span><input name="company" required value="<?php echo esc_attr(pfl_old('company',$editing?$editing->post_title:'')); ?>" placeholder="Larkspur Coffee Roasters"></label>
      <label class="field"><span>Website <small>Optional</small></span><input type="url" name="site" value="<?php echo esc_attr(pfl_old('site',$editing?pfl_meta($editing,'site'):'')); ?>" placeholder="https://"></label>
      <button class="btn btn-brand btn-block"><?php echo $editing?'Save client':'Add client'; ?></button>
      <?php if($editing): ?><a class="btn btn-ghost btn-block" href="<?php echo esc_url(pfl_app_url('clients')); ?>">Cancel</a><?php endif; ?>
    </form>
    <?php endif; ?>
  </aside>
</div>
