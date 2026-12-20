<?php defined('ABSPATH') || exit;
$dashboard=$tab==='dashboard';
$isAlerts=$tab==='alerts';
$isCustomers=$tab==='customers';
$buyer=cv_query('buyer');
function cv_due($sale,$today) {
    if (!$sale->followup||$sale->stage==='Lost') return '—';
    $date=$sale->followup;
    $display=wp_date('M j, Y',strtotime($date.' UTC'),new DateTimeZone('UTC'));
    return $date<=$today?'<span class="warning">'.($date===$today?'Today':'Overdue · '.$display).'</span>':esc_html($display);
}
if ($dashboard): ?>
<div class="stats">
<?php foreach ([
['customers','Customers',count($customers),'users-round'],
['sales','Open quotes','$'.number_format($quote,2),'file-text'],
['sales','Orders in progress',$orders,'package'],
['alerts','Follow-ups due',$due,'bell']
] as [$target,$title,$total,$icon]): ?>
<a class="card" href="<?= cv_app($target,$title==='Open quotes'?['stage'=>'Quoted']:($title==='Orders in progress'?['stage'=>'Ordered']:[])) ?>">
<?= cv_icon($icon,22) ?><small><?= $title ?></small><strong><?= $total ?></strong></a>
<?php endforeach; ?></div>
<?php if ($due): ?><a class="notice between" href="<?= cv_app('alerts') ?>"><strong><?= cv_icon('bell',17) ?> <?= $due ?> follow-up<?= $due>1?'s':'' ?> due</strong><span>View alerts <?= cv_icon('arrow-right',16) ?></span></a><?php endif; ?>
<?php endif;
if ($isCustomers && !$buyer): ?>
<div class="card list">
<div class="between"><h2>Customer history</h2><input type="search" placeholder="Search customers" aria-label="Search customers" data-search></div>
<?php foreach ($customers as $history): $last=$history[0]; ?>
<a class="record" href="<?= cv_app('customers',['buyer'=>rawurlencode($last->customer)]) ?>"><strong><?= esc_html($last->customer) ?></strong><span><?= esc_html($last->contact) ?></span><small><?= count($history) ?> sale<?= count($history)>1?'s':'' ?></small><?= cv_icon('chevron-right',17) ?></a>
<?php endforeach; ?>
<p class="empty" <?= $customers?'hidden':'' ?>><?= $customers?'No customers match.':'Customers appear here when a sale is saved.' ?></p></div>
<?php else:
$data=match($tab) {
    'dashboard'=>array_slice($rows,0,6),
    'alerts'=>$alerts,
    'customers'=>$customers[mb_strtolower($buyer)]??[],
    default=>$rows
};
if ($isAlerts): ?><p>Follow-ups and reorder reminders, earliest first. Dates use <?= esc_html(wp_timezone_string()) ?> time.</p><?php endif; ?>
<div class="card list">
<div class="between">
<?php if ($dashboard): ?><h2>Recent sales</h2><a class="text-link" href="<?= cv_app('sales') ?>">View all <?= cv_icon('arrow-right',17) ?></a>
<?php elseif ($isCustomers): ?><h2><?= esc_html($buyer) ?></h2><a class="text-link" href="<?= cv_app('customers') ?>">All customers</a>
<?php else: ?><input type="search" placeholder="Search sales" aria-label="Search sales" data-search>
<select aria-label="Filter stage" data-filter><option value="">All stages</option><?php foreach(CV_STAGES as $stage): ?><option <?= selected(cv_query('stage'),$stage,false) ?>><?= $stage ?></option><?php endforeach; ?></select><?php endif; ?>
</div>
<?php if ($data): ?><div class="record labels"><span>Customer / products</span><span>Amount</span><span>Stage</span><span>Follow-up</span><span></span></div><?php endif; ?>
<?php foreach ($data as $sale): ?>
<a class="record" data-stage="<?= esc_attr($sale->stage) ?>" href="<?= cv_app('sales',['edit'=>$sale->id]) ?>">
<strong><?= esc_html($sale->customer) ?><small><?= esc_html($sale->item) ?></small></strong>
<span>$<?= number_format($sale->amount,2) ?></span><span class="tag <?= $sale->stage==='Quoted'?'t0':($sale->stage==='Ordered'?'t1':'') ?>"><?= esc_html($sale->stage) ?></span>
<small><?= cv_due($sale,$today) ?></small><?= cv_icon('chevron-right',17) ?></a>
<?php endforeach; ?>
<div class="empty" <?= $data?'hidden':'' ?>>
<?php if ($data): ?>No matching sales.
<?php elseif ($isAlerts): ?><?= cv_icon('calendar-clock',32) ?><p>No reminders scheduled. Add a follow-up date to a sale to see it here.</p>
<?php else: ?><?= cv_icon('package',38) ?><h2>No sales yet</h2><p><?= $editor?'Start a sale to track an inquiry, quote, or repeat order.':'Sales will appear here when your team adds them.' ?></p>
<?php if ($editor): ?><a href="<?= cv_app('sales',['edit'=>'new']) ?>" class="text-link">Add a sale <?= cv_icon('arrow-right',18) ?></a><?php endif; endif; ?></div>
</div>
<?php endif; ?>