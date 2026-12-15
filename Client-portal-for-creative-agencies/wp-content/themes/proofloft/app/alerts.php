<?php defined('ABSPATH') || exit;
$alerts=pfl_alerts();
$icons=['review'=>'send','approved'=>'badge-check','changes'=>'rotate-ccw','comment'=>'message-square','due'=>'clock','team'=>'user-plus','billing'=>'credit-card'];
?>
<div class="page-head"><div><p class="eyebrow">Alerts</p><h1 class="h1 app-h1">What's happened</h1></div>
  <?php if($unread): ?><form method="post"><?php echo pft_form('alerts_read'); ?><button class="btn btn-ghost btn-sm"><?php echo pft_icon('check-check'); ?> Mark all as read</button></form><?php endif; ?>
</div>
<div class="panel">
  <?php if(!$alerts): ?><div class="empty big"><?php echo pft_icon('bell'); ?><p>No alerts yet. You'll hear about new work, feedback and due dates here.</p></div>
  <?php else: ?>
  <ul class="alerts">
    <?php foreach($alerts as $i=>$a): ?>
      <li class="<?php echo $a->seen?'':'unread'; ?>" style="--i:<?php echo $i; ?>"><a href="<?php echo esc_url(pfl_app_url('alerts',['open'=>(int)$a->id])); ?>">
        <span class="al-ico al-<?php echo esc_attr($a->kind); ?>"><?php echo pft_icon($icons[$a->kind]??'bell'); ?></span>
        <span class="al-txt"><?php echo esc_html($a->msg); ?><small><?php echo esc_html(pfl_ago((int)$a->created)); ?></small></span>
        <?php if(!$a->seen): ?><i class="dot" aria-label="Unread"></i><?php endif; ?>
      </a></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</div>
