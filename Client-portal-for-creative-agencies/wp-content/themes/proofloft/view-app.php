<?php defined('ABSPATH') || exit;
$uid=get_current_user_id(); $ws=pfl_ws(); $role=pfl_role();
$views=['dashboard'=>'Dashboard','proofs'=>'Proofs','proof'=>'Proof','proof-new'=>'New proof','projects'=>'Projects','clients'=>'Clients','team'=>'Team','billing'=>'Billing','settings'=>'Settings','alerts'=>'Alerts'];
$view=pfl_query('view','dashboard'); if(!isset($views[$view]))$view='dashboard';
$gate=['proof-new'=>'edit_proofs','clients'=>'manage_clients','billing'=>'view_billing','projects'=>'see_all_work','team'=>'see_all_work'];
if($ws&&isset($gate[$view])&&!pfl_can($gate[$view])&&!($view==='projects'&&$role==='client'))$view='dashboard';
$flash=pfl_take_flash();
$color=$ws?(pfl_plan_info($ws)['brand']?pfl_meta($ws,'color','#FF4D1F'):'#FF4D1F'):'#FF4D1F';
$unread=$ws?pfl_unread():0;
$waiting=$ws?count(pfl_visible_proofs($ws,['status'=>$role==='client'?['in_review']:['changes']])):0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('app-body'); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#app-main">Skip to content</a>
<?php if(!$ws): ?>
  <main class="no-ws" id="app-main">
    <?php echo pft_logo(); ?>
    <h1 class="h1">You're not in a workspace yet</h1>
    <p class="muted">This login isn't part of a Proofloft workspace. Start your own, or open the invitation link your agency sent you.</p>
    <div class="row-btns"><a class="btn btn-red" href="<?php echo esc_url(pfl_url('signup')); ?>">Start a workspace</a><a class="btn btn-ghost" href="<?php echo esc_url(wp_logout_url(pfl_url('login'))); ?>">Log out</a></div>
  </main>
<?php wp_footer(); ?></body></html>
<?php return; endif; ?>
<div class="app" style="--brand:<?php echo esc_attr($color); ?>" data-app>
  <aside class="side" id="app-side">
    <div class="side-top">
      <?php echo pft_logo(pfl_app_url()); ?>
      <div class="ws-name"><span class="ws-badge" style="--h:<?php echo ($ws->ID*53)%360; ?>"><?php echo esc_html(pfl_initials($ws->post_title)); ?></span><span><b><?php echo esc_html($ws->post_title); ?></b><small><?php echo esc_html(PFL_ROLES[$role]); ?><?php if($role==='client'&&($c=get_post(pfl_user_client())))echo ' · '.esc_html($c->post_title); ?></small></span></div>
    </div>
    <nav class="side-nav" aria-label="Workspace">
      <?php
      $nav=[['dashboard','layout-dashboard','Dashboard',true],['proofs','folder-kanban','Proofs',true],['projects','briefcase','Projects',true],['clients','building-2','Clients',pfl_can('manage_clients')],['team','users','Team',pfl_can('see_all_work')],['alerts','bell','Alerts',true],['billing','credit-card','Billing',pfl_can('view_billing')],['settings','settings','Settings',true]];
      foreach($nav as [$k,$ic,$label,$show]){
          if(!$show)continue;
          $cur=$view===$k||($k==='proofs'&&in_array($view,['proof','proof-new'],true));
          $badge=$k==='alerts'&&$unread?'<em class="badge">'.$unread.'</em>':($k==='proofs'&&$waiting?'<em class="badge soft">'.$waiting.'</em>':'');
          echo '<a href="'.esc_url(pfl_app_url($k)).'"'.($cur?' aria-current="page"':'').'>'.pft_icon($ic).'<span>'.esc_html($label).'</span>'.$badge.'</a>';
      }
      ?>
    </nav>
    <div class="side-foot">
      <a class="side-link" href="<?php echo esc_url(home_url('/')); ?>"><?php echo pft_icon('globe'); ?> Proofloft website</a>
      <div class="me"><?php echo pft_avatar($uid); ?><span><b><?php echo esc_html(pfl_user_name($uid)); ?></b><small><?php echo esc_html(wp_get_current_user()->user_email); ?></small></span><a href="<?php echo esc_url(wp_logout_url(pfl_url('login'))); ?>" title="Log out"><?php echo pft_icon('log-out'); ?><span class="sr">Log out</span></a></div>
    </div>
  </aside>
  <div class="app-main">
    <header class="topbar">
      <button class="side-btn" type="button" aria-controls="app-side" aria-expanded="false" data-side><?php echo pft_icon('menu'); ?><span class="sr">Menu</span></button>
      <form class="search" method="get" action="<?php echo esc_url(pfl_url('app')); ?>" role="search">
        <input type="hidden" name="view" value="proofs"><?php echo pft_icon('search'); ?>
        <label class="sr" for="q">Search proofs</label><input id="q" name="q" placeholder="Search proofs" value="<?php echo esc_attr(pfl_query('q')); ?>">
      </form>
      <div class="top-actions">
        <a class="bell<?php echo $unread?' has':''; ?>" href="<?php echo esc_url(pfl_app_url('alerts')); ?>" aria-label="Alerts, <?php echo (int)$unread; ?> unread"><?php echo pft_icon('bell'); ?><?php if($unread): ?><em><?php echo (int)$unread; ?></em><?php endif; ?></a>
        <?php if(pfl_can('edit_proofs')&&pfl_writable($ws)): ?><a class="btn btn-brand btn-sm" href="<?php echo esc_url(pfl_app_url('proof-new')); ?>"><?php echo pft_icon('plus'); ?> New proof</a><?php endif; ?>
      </div>
    </header>
    <?php $st=pfl_sub_status($ws);
    if($st==='trialing'&&$role!=='client'): ?>
      <div class="banner"><?php echo pft_icon('sparkles'); ?><span><?php echo esc_html(sprintf('%d days left in your %s trial.',pfl_trial_days_left($ws),pfl_plan_info($ws)['label'])); ?></span><?php if(pfl_can('view_billing')): ?><a href="<?php echo esc_url(pfl_app_url('billing')); ?>">Choose a plan</a><?php endif; ?></div>
    <?php elseif($st==='expired'): ?>
      <div class="banner banner-warn"><?php echo pft_icon('lock'); ?><span>This workspace is read-only. Reviews and comments still work, but nobody can add new work.</span><?php if(pfl_can('manage_billing')): ?><a href="<?php echo esc_url(pfl_app_url('billing')); ?>">Pick a plan</a><?php endif; ?></div>
    <?php endif; ?>
    <main class="app-content" id="app-main">
      <?php if($flash): ?><div class="toast toast-<?php echo esc_attr($flash[1]); ?>" role="status" data-toast><?php echo pft_icon($flash[1]==='ok'?'circle-check':'circle-alert'); ?><span><?php echo esc_html($flash[0]); ?></span><button type="button" aria-label="Dismiss" data-dismiss><?php echo pft_icon('x'); ?></button></div><?php endif; ?>
      <?php include __DIR__.'/app/'.$view.'.php'; ?>
    </main>
  </div>
  <div class="side-scrim" data-side-scrim></div>
</div>
<?php wp_footer(); ?>
</body>
</html>
