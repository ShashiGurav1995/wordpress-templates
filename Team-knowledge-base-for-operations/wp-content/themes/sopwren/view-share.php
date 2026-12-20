<?php defined('ABSPATH') || exit;
$doc=sw_share_doc();
if(!$doc)status_header(404);
$org=$doc?(int)sw_meta($doc,'org'):0;
$l=$doc?sw_live($doc):null;
$color=$org?sw_oset($org,'color',SW_COLORS[0]):SW_COLORS[0];
$sp=$doc?(string)sw_meta($doc,'space'):'';
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="referrer" content="no-referrer">
<?php wp_head()?>
</head>
<body <?php body_class('view-share')?> style="--brand:<?=esc_attr($color)?>">
<a class="skip" href="#main">Skip to content</a>
<header class="share-head">
    <div class="wrap share-row">
        <?php if($doc):?><span class="share-org"><span class="org-dot"><?=esc_html(swt_initials(sw_name($org)))?></span><b><?=esc_html(sw_name($org))?></b></span><?php endif?>
        <a class="share-by" href="<?=esc_url(home_url('/'))?>"><?=swt_mark(22)?>Shared with Sopwren</a>
    </div>
</header>
<main id="main" class="wrap share-main">
<?php if(!$doc):?>
    <div class="empty big">
        <?=swt_icon('link-2',44)?>
        <h1 class="h-page">This link no longer works</h1>
        <p>The document may have been archived, or the link was turned off or replaced. Ask whoever sent it for a new one.</p>
    </div>
<?php else:?>
    <article class="doc-wrap share-doc" style="--tab:<?=esc_attr(sw_space_color($org,$sp))?>">
        <header class="doc-head">
            <span class="doc-tab"><?=swt_type_icon($doc,16)?><?=esc_html($sp)?></span>
            <h1 class="h-doc"><?=esc_html($l['title'])?></h1>
            <p class="doc-meta"><span>Version <?=(int)$l['v']?></span><span>Published <?=esc_html(sw_date_label($l['at'],'M j, Y'))?></span><span>Owner <?=esc_html(sw_member_name((int)sw_meta($doc,'owner')))?></span></p>
            <div class="doc-actions"><button class="btn ghost small" type="button" data-print><?=swt_icon('printer',17)?>Print</button></div>
        </header>
        <div class="doc-body">
            <?php if($l['summary']):?><p class="doc-summary"><?=esc_html($l['summary'])?></p><?php endif?>
            <?php if($l['when']):?><p class="doc-when"><?=swt_icon('clock',18)?><span><b>When:</b> <?=esc_html($l['when'])?></span></p><?php endif?>
            <?php swt_steps($l['steps'])?>
            <p class="doc-sig"><?=swt_icon('badge-check',17)?>This is the current version. If you were sent a printed copy, check its version number against this page.</p>
        </div>
    </article>
<?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
