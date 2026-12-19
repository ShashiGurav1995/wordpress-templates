<?php defined('ABSPATH') || exit;
function cv_app($tab='', $args=[]) {
    return cv_link('workspace',array_merge($tab ? ['tab'=>$tab]:[],$args));
}
$wid=cv_wid();
$role=cv_role();
$owner=$role==='Owner';
$editor=$owner || $role==='Sales rep';
$me=wp_get_current_user();
$tab=cv_query('tab')?:'dashboard';
$today=current_time('Y-m-d');
$links=['dashboard'=>['layout-dashboard','Dashboard'],'sales'=>['columns-3','Sales'],'customers'=>['users-round','Customers'],'alerts'=>['bell','Alerts'],'team'=>['users-round','Team']];
if ($owner) $links['billing']=['credit-card','Billing'];
if (!isset($links[$tab])) $tab='dashboard';
$rows=$wid ? cv_sales($wid) : [];
$customers=$alerts=[];
$quote=0; $orders=0; $due=0;
foreach ($rows as $row) {
    $key=mb_strtolower($row->customer);
    $customers[$key][]=$row;
    if ($row->stage==='Quoted') $quote+=$row->amount;
    if ($row->stage==='Ordered') $orders++;
    if ($row->followup && $row->stage!=='Lost') {
        $alerts[]=$row;
        if ($row->followup<=$today) $due++;
    }
}
usort($alerts,fn($a,$b)=>strcmp($a->followup,$b->followup));
$org=get_option('cv_org_'.$wid);
$messages=['saved'=>'Changes saved.','deleted'=>'Sale deleted.','invited'=>'Invitation created. Share the link below with your teammate.','preview'=>'Preview plan updated. No payment was taken.','checkout'=>'Checkout complete. Refresh after Stripe confirms your subscription.'];
?>
<div class="app">
<header class="bar wrap"><a href="<?= cv_link() ?>"><?= cv_logo() ?></a>
<div class="inline"><span><?= esc_html($me->display_name) ?></span><a class="text-link" href="<?= esc_url(wp_logout_url(cv_url())) ?>"><?= cv_icon('log-out',17) ?>Log out</a></div></header>
<div class="wrap shell">
<?php if ($wid): ?>
<aside><strong><?= esc_html($org) ?></strong><small><?= esc_html($role) ?></small>
<div class="side"><?php foreach ($links as $id=>[$icon,$label]): ?>
<a href="<?= cv_app($id) ?>" <?= $tab===$id?'aria-current="page"':'' ?>><?= cv_icon($icon,19) ?><?= $label ?><?php if ($id==='alerts' && $due): ?><b><?= $due ?></b><?php endif; ?></a>
<?php endforeach; ?></div></aside><?php endif; ?>
<main>
<?php if (!empty($GLOBALS['cv_error'])): ?><div class="error" role="alert"><?= esc_html($GLOBALS['cv_error']) ?></div>
<?php elseif (isset($messages[cv_query('notice')])): ?><div class="notice" role="status"><?= $messages[cv_query('notice')] ?></div><?php endif; ?>
<?php if (!$wid): ?>
<form method="post" class="card stack"><?php cv_form('setup') ?><h1>Create a workspace</h1><p>Have a team invitation? Open that link to join your team.</p>
<label>Company name<input name="organization" required maxlength="100"></label><button class="button">Create workspace</button></form>
<?php else: ?>
<div class="between heading"><h1><?= $links[$tab][1] ?></h1>
<?php if ($editor && !in_array($tab,['billing','team'],true) && !cv_query('edit') && !cv_query('repeat')): ?>
<a href="<?= cv_app('sales',['edit'=>'new']) ?>" class="button"><?= cv_icon('plus',18) ?>New sale</a><?php endif; ?></div>
<?php if ($tab==='team'||$tab==='billing') require __DIR__.'/team.php';
elseif ($tab==='sales' && (cv_query('edit')||cv_query('repeat'))) require __DIR__.'/sale.php';
else require __DIR__.'/records.php'; endif; ?>
</main></div></div>