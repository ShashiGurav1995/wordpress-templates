<?php defined('ABSPATH') || exit;?>
<section class="wrap section plans">
<?php if ($view==='pricing'): ?>
<span class="overline">Pricing</span><h1>Room for every <em>client.</em></h1>
<p>Choose a plan by report count and team size. All plans include charts, share links and roles.</p>
<div class="cycle"><button data-cycle="monthly" aria-pressed="true">Monthly</button><button data-cycle="yearly" aria-pressed="false">Yearly</button></div>
<div class="columns">
<?php foreach(ridge_plans() as $id=>$plan):?>
<article class="card"><h3><?=$plan['name']?></h3>
<div class="price" data-monthly="<?=$plan['monthly']?>" data-yearly="<?=$plan['yearly']?>">$<?=$plan['monthly']?><small> / month</small></div>
<p><?=$plan['reports']?> reports<br><?=$plan['seats']?> workspace members<br>Unlimited client views</p>
<a class="button" data-plan="<?=$id?>" href="<?=esc_url(add_query_arg('plan',$id,$start))?>"><?=$id==='free'?'Start free':'Preview '.$plan['name']?> <?php ridge_icon('arrow-right');?></a></article>
<?php endforeach;?></div>
<p class="muted">Prices in USD. Paid plans are in preview mode. No card or payment required.</p>
<a class="text-link" href="<?=esc_url(ridge_url('compare'))?>">Portal vs spreadsheets <?php ridge_icon('arrow-right');?></a>
<?php else: ?>
<span class="overline">Compare workflows</span><h1>Client portal or <em>spreadsheet?</em></h1>
<p>Keep the spreadsheet for analysis and give clients a focused view of the results.</p>
<table><thead><tr><th>Task</th><th>Spreadsheet</th><th>Briefridge</th></tr></thead><tbody>
<?php foreach([
    ['Prepare a chart','Select ranges and configure chart settings.','Paste measurements into a metric to generate a chart.'],
    ['Send an update','Share a file or manage access to the workbook.','Send a read-only link for one report.'],
    ['Change visibility','Adjust file or sheet permissions.','Revoke a link or publish again at a new address.'],
    ['Explore raw data','Use filters, formulas and pivots.','Display selected metrics and a written summary.'],
    ['Track team changes','Review the workbook history.','See recent activity in workspace alerts.']
] as $r) echo '<tr><th>'.$r[0].'</th><td>'.$r[1].'</td><td>'.$r[2].'</td></tr>';?>
</tbody></table><a class="button" href="<?=esc_url(ridge_url('demo'))?>">Explore the demo <?php ridge_icon('arrow-right');?></a>
<?php endif;?></section>
