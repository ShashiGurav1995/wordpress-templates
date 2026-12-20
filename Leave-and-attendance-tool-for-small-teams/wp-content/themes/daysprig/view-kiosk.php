<?php defined('ABSPATH') || exit;
$org=ds_org_by_kiosk(get_query_var('ds_kiosk'));
$active=$org && ds_limit($org,'kiosk');
if(!$org)status_header(404);
$mkey=preg_replace('/[^A-Za-z0-9]/','',ds_query('done'));
$msg=$org && strlen($mkey)===16?get_transient('ds_kiosk_msg_'.$mkey):null;
if($msg){ delete_transient('ds_kiosk_msg_'.$mkey); if((int)$msg['org']!==$org)$msg=null; }
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=esc_html(($org?ds_name($org).' ':'').'Kiosk | Dayglint')?></title>
<?php wp_head()?>
</head>
<body class="kiosk-body">
<?php wp_body_open()?>
<main class="kiosk" data-kiosk>
    <header class="k-head">
        <?=dst_mark(40)?>
        <span><b><?=esc_html($org?ds_name($org):'Dayglint')?></b>Time clock</span>
        <time class="k-clock" data-kclock><?=esc_html(ds_now()->format('g:i'))?><small><?=esc_html(ds_now()->format('a'))?></small></time>
    </header>
<?php if(!$active):?>
    <div class="k-off"><?=dst_icon('lock',36)?><h1>This kiosk isn't active</h1><p>Ask your Dayglint admin for the current kiosk link. Kiosks are part of the Grove plan.</p></div>
<?php else:?>
    <p class="k-date"><?=esc_html(ds_now()->format('l, F j'))?></p>
    <?php if($msg):?>
        <div class="k-msg <?=$msg['state']==='in'?'in':'out'?>" role="status" data-kmsg>
            <span class="k-ico"><?=dst_icon($msg['state']==='in'?'log-in':'log-out',30)?></span>
            <h1><?=esc_html(($msg['state']==='in'?($msg['resumed']?'Welcome back, ':'Good to see you, '):'See you next time, ').strtok($msg['who'],' '))?></h1>
            <p><?=esc_html($msg['state']==='in'?($msg['resumed']?'Back from your break at ':'Clocked in at ').ds_time_label($msg['at']).($msg['late']?'. That\'s after your start time.':''):'Clocked out at '.ds_time_label($msg['at']).' · '.ds_hm($msg['worked']).' today')?></p>
        </div>
    <?php else:?>
        <h1 class="k-title">Enter your PIN to clock in or out</h1>
    <?php endif?>
    <form method="post" class="k-pad" data-kpad>
        <?php dst_nonce('kiosk_punch')?>
        <?php if(ds_error('kiosk_punch')):?><p class="k-err" role="alert"><?=esc_html(ds_error('kiosk_punch'))?></p><?php endif?>
        <label class="sr" for="kpin">PIN</label>
        <input id="kpin" name="pin" inputmode="numeric" pattern="\d{4}" maxlength="4" autocomplete="off" required data-kpin>
        <div class="k-dots" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <div class="k-keys">
            <?php foreach([1,2,3,4,5,6,7,8,9] as $k):?><button type="button" data-key="<?=$k?>"><?=$k?></button><?php endforeach?>
            <button type="button" data-key="clear" class="soft">Clear</button>
            <button type="button" data-key="0">0</button>
            <button type="button" data-key="back" class="soft"><?=dst_icon('delete',22)?><span class="sr">Delete</span></button>
        </div>
        <noscript><button class="btn primary lg">Clock in or out</button></noscript>
    </form>
<?php endif?>
    <p class="k-foot">Powered by Dayglint</p>
</main>
<?php wp_footer()?>
</body>
</html>
