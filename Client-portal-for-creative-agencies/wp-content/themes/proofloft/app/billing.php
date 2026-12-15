<?php defined('ABSPATH') || exit;
$plan=pfl_plan($ws); $info=pfl_plan_info($ws); $cycle=pfl_meta($ws,'cycle','month'); $st=pfl_sub_status($ws);
$invoices=(array)pfl_meta($ws,'invoices',[]); $manage=pfl_can('manage_billing');
$seats=pfl_seats_used($ws); $clients=count(pfl_clients($ws));
$labels=['trialing'=>'Free trial','active'=>'Active','cancelled'=>'Cancelled, ends at period end','expired'=>'Ended, read-only'];
?>
<div class="page-head"><div><p class="eyebrow">Billing</p><h1 class="h1 app-h1">Plan and invoices</h1></div><?php if(pfl_test_billing()): ?><span class="tag tag-warn"><?php echo pft_icon('zap'); ?> Test mode: no cards are charged</span><?php endif; ?></div>
<div class="bill-top">
  <section class="panel cur-plan" data-reveal>
    <p class="mono">Current plan</p>
    <h2 class="h2"><?php echo esc_html($info['label']); ?> <small><?php echo esc_html(pfl_money(pfl_price($plan,$cycle)).' / '.$cycle); ?></small></h2>
    <p><span class="chip chip-<?php echo $st==='active'?'approved':($st==='expired'?'changes':'in_review'); ?>"><i></i><?php echo esc_html($labels[$st]); ?></span>
      <?php if($st==='trialing'): ?><span class="muted"><?php echo esc_html(pfl_trial_days_left($ws).' days left, ends '.pfl_date(pfl_meta($ws,'trial_ends'),'j F')); ?></span>
      <?php elseif($st==='active'): ?><span class="muted">Renews <?php echo esc_html(pfl_date(pfl_meta($ws,'renews'),'j F Y')); ?></span>
      <?php elseif($st==='cancelled'): ?><span class="muted">Access until <?php echo esc_html(pfl_date(pfl_meta($ws,'renews'),'j F Y')); ?></span><?php endif; ?></p>
    <div class="usage">
      <div><span>Agency seats</span><b><?php echo $seats; ?> / <?php echo (int)$info['seats']; ?></b><span class="bar"><i style="--w:<?php echo min(100,round($seats/$info['seats']*100)); ?>%"></i></span></div>
      <div><span>Client companies</span><b><?php echo $clients; ?> / <?php echo $info['clients']?(int)$info['clients']:'∞'; ?></b><span class="bar"><i style="--w:<?php echo $info['clients']?min(100,round($clients/$info['clients']*100)):8; ?>%"></i></span></div>
    </div>
    <?php if($manage&&$st==='active'): ?><form method="post"><?php echo pft_form('plan_cancel'); ?><button class="link-btn danger" data-confirm="Cancel the subscription? Everything keeps working until the end of the period."><?php echo pft_icon('x'); ?> Cancel subscription</button></form><?php endif; ?>
    <?php if($manage&&$st==='cancelled'): ?><form method="post"><?php echo pft_form('plan_resume'); ?><button class="btn btn-ink btn-sm">Keep my subscription</button></form><?php endif; ?>
  </section>
</div>
<?php if($manage): ?>
<section class="panel" data-reveal>
  <div class="panel-head"><h2>Change plan</h2>
    <div class="cycle small" data-cycle role="radiogroup" aria-label="Billing cycle"><button type="button" role="radio" aria-checked="<?php echo $cycle==='month'?'true':'false'; ?>" data-c="month">Monthly</button><button type="button" role="radio" aria-checked="<?php echo $cycle==='year'?'true':'false'; ?>" data-c="year">Yearly <span class="save">−17%</span></button><span class="cycle-thumb" aria-hidden="true"></span></div>
  </div>
  <div class="plans in-app">
    <?php foreach(PFL_PLANS as $k=>$p): $is=$k===$plan; ?>
      <form method="post" class="plan<?php echo $is?' plan-cur':''; ?>"><?php echo pft_form('plan_change'); ?>
        <input type="hidden" name="plan" value="<?php echo esc_attr($k); ?>"><input type="hidden" name="cycle" value="<?php echo esc_attr($cycle); ?>" data-cycle-input>
        <h3 class="plan-name"><?php echo esc_html($p['label']); ?></h3>
        <p class="plan-price"><span class="cur">$</span><span class="num" data-month="<?php echo (int)$p['month']; ?>" data-year="<?php echo (int)$p['month']*10; ?>"><?php echo (int)pfl_price($k,$cycle); ?></span><span class="per" data-month="/month" data-year="/year">/<?php echo esc_html($cycle); ?></span></p>
        <ul class="ticks small"><?php foreach(array_slice($p['points'],0,3) as $pt): ?><li><?php echo pft_icon('check'); ?><?php echo esc_html($pt); ?></li><?php endforeach; ?></ul>
        <button class="btn <?php echo $is?'btn-ghost':'btn-brand'; ?> btn-block"><?php echo $is&&$st==='active'?'Switch billing cycle':($is?'Start this plan':'Switch to '.esc_html($p['label'])); ?></button>
      </form>
    <?php endforeach; ?>
  </div>
  <p class="small muted"><?php echo pft_icon('lock'); ?> Billing-ready: plan limits, invoices and plan changes run here in test mode. Connect a payment provider through the <code>pfl_checkout_url</code> filter to take real payments.</p>
</section>
<?php else: ?><p class="muted">Only an owner can change the plan.</p><?php endif; ?>
<section class="panel" data-reveal>
  <div class="panel-head"><h2>Invoices</h2></div>
  <?php if(!$invoices): ?><div class="empty"><?php echo pft_icon('receipt'); ?><p>No invoices yet. They appear here once a plan starts.</p></div><?php else: ?>
  <table class="tbl"><thead><tr><th scope="col">Invoice</th><th scope="col">Date</th><th scope="col">Plan</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead><tbody>
    <?php foreach($invoices as $inv): ?><tr><th scope="row"><code><?php echo esc_html($inv['no']); ?></code></th><td><?php echo esc_html(pfl_date($inv['date'],'j M Y')); ?></td><td><?php echo esc_html((PFL_PLANS[$inv['plan']]['label']??$inv['plan']).', '.$inv['cycle'].'ly'); ?></td><td><?php echo esc_html(pfl_money($inv['amount'])); ?></td><td><span class="tag"><?php echo esc_html($inv['status']); ?></span></td></tr><?php endforeach; ?>
  </tbody></table>
  <?php endif; ?>
</section>
