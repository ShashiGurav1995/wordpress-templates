<?php defined('ABSPATH') || exit;
$org=bw_org();
$uid=get_current_user_id();
$me=wp_get_current_user();
$screen=get_query_var('bw_app');
$screens=[
    'dashboard'=>['Dashboard','layout-dashboard','quote.view'],
    'quotes'=>['Quotes','file-text','quote.view'],
    'quote'=>['Quote','file-text','quote.view'],
    'price-book'=>['Price book','book-open','quote.view'],
    'team'=>['Team','users','quote.view'],
    'billing'=>['Billing','credit-card','quote.view'],
    'settings'=>['Settings','settings','quote.view'],
    'alerts'=>['Alerts','bell','quote.view'],
];
$nav=['dashboard','quotes','price-book','team','billing','settings'];
bw_sweep_org($org);
$unread=bw_unread($org,$uid);
$open_count=count(bw_posts('quote',$org,['fields'=>'ids','meta_query'=>[['key'=>'_bw_state','value'=>BW_OPEN,'compare'=>'IN']]]));
$done_msgs=[
    'welcome'=>'Your workspace is ready, with a price book and job templates for your trade.',
    'joined'=>'You joined the workspace.',
    'saved'=>'Quote saved.','sent'=>'Quote sent. You\'ll get an alert when the client opens it.','copied'=>'Quote copied as a new draft.',
    'deleted'=>'Quote deleted.','reverted'=>'Quote moved back to draft.',
    'item_saved'=>'Price book item saved.','item_deleted'=>'Item deleted from the price book.','tpl_saved'=>'Job template saved.','tpl_deleted'=>'Job template deleted.',
    'invited'=>'Invite sent.','revoked'=>'Invite revoked.','role'=>'Role updated.','removed'=>'Removed from the workspace.',
    'settings'=>'Settings saved.','plan'=>'Plan updated.','cancelled'=>'Your plan will cancel at the end of the period.','resumed'=>'Your plan will renew as usual.',
    'read'=>'All alerts marked as read.',
];
$done=$done_msgs[bw_query('done')]??'';
if(!isset($screens[$screen])){
    status_header(404);
    $screens[$screen]=['Not found','info','quote.view'];
}
$title=$screens[$screen][0];
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html($title.' | '.bw_name($org).' | Bidwren')?></title>
<?php wp_head()?>
</head>
<body class="app-body-wrap">
<a class="skip" href="#app-main">Skip to content</a>
<div class="app">
    <aside class="side" id="side" data-side>
        <?php bwt_brand('brand side-brand')?>
        <div class="ws">
            <p class="ws-name"><?=esc_html(bw_name($org))?></p>
            <p class="ws-plan"><span class="plan-chip p-<?=esc_attr(bw_plan($org))?>"><?=esc_html(BW_PLANS[bw_plan($org)]['name'])?></span><?=esc_html(bw_status_label($org))?></p>
        </div>
        <nav class="side-nav" aria-label="App">
            <?php foreach($nav as $key):[$label,$icon]=$screens[$key];
                $cur=$screen===$key || ($key==='quotes' && $screen==='quote');?>
                <a href="<?=esc_url(bw_app_url($key))?>" <?=$cur?'aria-current="page"':''?>><?=bwt_icon($icon,19)?><span><?=esc_html($label)?></span><?php if($key==='quotes' && $open_count):?><em><?=(int)$open_count?></em><?php endif?></a>
            <?php endforeach?>
        </nav>
        <div class="side-user">
            <?=bwt_avatar($me->display_name,$uid,34)?>
            <span><b><?=esc_html($me->display_name)?></b><?=esc_html(BW_ROLES[bw_role()][0])?></span>
            <a class="icon-btn" href="<?=esc_url(wp_logout_url(home_url('/')))?>" title="Log out"><?=bwt_icon('log-out',18)?><span class="sr">Log out</span></a>
        </div>
    </aside>
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn side-toggle" type="button" aria-controls="side" aria-expanded="false" data-side-toggle><?=bwt_icon('menu',21)?><span class="sr">Menu</span></button>
            <h1 class="app-title"><?=esc_html($screen==='quote'?(get_query_var('bw_id')?'Quote':'New quote'):$title)?></h1>
            <div class="top-actions">
                <details class="bell" data-bell>
                    <summary aria-label="Alerts, <?=(int)$unread?> unread"><?=bwt_icon('bell',20)?><?php if($unread):?><em data-unread><?=(int)min(99,$unread)?></em><?php endif?></summary>
                    <div class="bell-panel">
                        <p class="bell-head"><b>Alerts</b><a href="<?=esc_url(bw_app_url('alerts'))?>">See all</a></p>
                        <?php $seen=(int)get_user_meta($uid,'bw_seen_alert',true); $recent=bw_alerts($org,6);?>
                        <ul class="feed compact">
                        <?php foreach($recent as $a):?>
                            <li class="k-<?=esc_attr(bw_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=bwt_alert_icon(bw_meta($a,'kind'))?><a href="<?=esc_url(bw_meta($a,'quote')?bw_app_url('quote',bw_meta($a,'quote')):bw_app_url('alerts'))?>"><?=esc_html($a->post_title)?></a><time><?=esc_html(bw_ago($a->post_date))?></time></li>
                        <?php endforeach; if(!$recent):?><li class="empty">No alerts yet. You'll see one when a client opens a quote.</li><?php endif?>
                        </ul>
                    </div>
                </details>
                <?php if(bw_can('quote.create')):?><a class="btn primary" href="<?=esc_url(bw_app_url('quote'))?>"><?=bwt_icon('plus',18)?><span>New quote</span></a><?php endif?>
            </div>
        </header>
        <?php if($done):?><div class="toast" role="status" data-toast><?=bwt_icon('circle-check',19)?><span><?=esc_html($done)?></span><button type="button" class="icon-btn" data-toast-close><?=bwt_icon('x',16)?><span class="sr">Dismiss</span></button></div><?php endif?>
        <div class="app-content" id="app-main">
            <?php
            $file=__DIR__.'/'.$screen.'.php';
            if(isset($screens[$screen]) && is_file($file))require $file;
            else echo '<p class="empty-state">That screen doesn\'t exist. <a href="'.esc_url(bw_app_url()).'">Go to the dashboard</a></p>';
            ?>
        </div>
    </div>
</div>
<?php wp_footer()?>
</body>
</html>
