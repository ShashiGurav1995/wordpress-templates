<?php defined('ABSPATH') || exit;
$p=dw_passport_person();
if(!$p)status_header(404);
nocache_headers();
$org=$p?(int)dw_meta($p,'org'):0;
$reqs=$p?dw_requirements_for($p):[];
$color=$org && dw_limit($org,'custom')?dw_oset($org,'color',DW_COLORS[0]):DW_COLORS[0];
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-passport')?> style="--brand:<?=esc_attr($color)?>">
<main class="pass-page">
<?php if(!$p):?>
    <div class="pass-card lost">
        <?=dwt_mark(56)?>
        <h1 class="h-page">This passport link doesn't work</h1>
        <p>It was turned off or replaced. Ask the employer for a new link.</p>
    </div>
<?php else:
    $ok=count(array_filter($reqs,fn($r)=>$r['record'] && ($r['expires']==='' || $r['days']>=0)));?>
    <article class="pass-card" data-pass>
        <span class="b-slot" aria-hidden="true"></span>
        <header class="pass-head">
            <p class="pass-org"><?=esc_html(dw_name($org))?></p>
            <h1><?=esc_html(dw_name($p->ID))?></h1>
            <p><?=esc_html(dw_meta($p,'position'))?>, <?=esc_html(dw_meta($p,'site'))?><?=dw_meta($p,'empno')?' &middot; '.esc_html(dw_meta($p,'empno')):''?></p>
            <p class="pass-sum <?=$ok===count($reqs)?'good':'bad'?>"><?=dwt_icon($ok===count($reqs)?'shield-check':'shield-alert',20)?><?=$reqs?esc_html($ok.' of '.count($reqs).' required courses in date'):'No required courses'?></p>
        </header>
        <ul class="pass-list">
            <?php foreach($reqs as $cid=>$r):$rec=$r['record'];
                // Outsiders see the accepted record only: an upload still waiting for a check doesn't count.
                $st=$rec?($r['expires']===''?'valid':($r['days']<0?'expired':($r['days']<=dw_warn_days($org)?'expiring':'valid'))):'missing';?>
            <li class="pass-row st-<?=esc_attr($st)?>">
                <span><b><?=esc_html(dw_name($cid))?></b><small><?php if($rec):?>Completed <?=esc_html(dw_date_label(dw_meta($rec,'done')))?><?=dw_meta($rec,'provider')?' with '.esc_html(dw_meta($rec,'provider')):''?><?php else:?>No accepted record<?php endif?></small></span>
                <span class="pass-exp"><?php if($rec):?><?=$r['expires']?esc_html(($st==='expired'?'Expired ':'Valid to ').dw_date_label($r['expires'])):'Never expires'?><?=dwt_state($st,true)?><?php else:?><span class="chip st-overdue sm">Not completed</span><?php endif?></span>
            </li>
            <?php endforeach?>
        </ul>
        <footer class="pass-foot">
            <p>Checked against <?=esc_html(dw_name($org))?>'s training records on <?=esc_html(dw_now()->format('F j, Y, g:i a'))?> (<?=esc_html(wp_timezone_string())?>). Certificates are kept by the employer.</p>
            <p><button class="btn ghost sm" type="button" data-print><?=dwt_icon('printer',16)?>Print or save as PDF</button></p>
            <p class="pass-by"><?=dwt_mark(20)?>Training passport by Drillwren</p>
        </footer>
    </article>
<?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
