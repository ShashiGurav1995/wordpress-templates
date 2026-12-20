<?php defined('ABSPATH') || exit;
// The holder's page: one document, one upload, no account.
$doc=lw_renew_doc();
if(!$doc)status_header(404);
$org=$doc?(int)lw_meta($doc,'org'):0;
$color=$org && lw_limit($org,'brand')?(string)lw_oset($org,'color',LW_COLORS[0]):LW_COLORS[0];
$sent=lw_query('done')==='sent';
$sub=$doc?lw_meta($doc,'submission'):null;
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="referrer" content="no-referrer">
<?php wp_head()?>
</head>
<body <?php body_class('view-renew')?> style="--brand:<?=esc_attr($color)?>">
<main class="renew">
    <?php if(!$doc):?>
    <div class="renew-card center">
        <?=lwt_mark(64)?>
        <h1 class="h-auth">This link has been turned off</h1>
        <p class="sub">The document may already be renewed, or the link was replaced with a new one. Ask the person who sent it for a fresh link.</p>
    </div>
    <?php else:
        $days=lw_days_until(lw_meta($doc,'expires'));?>
    <header class="renew-head">
        <span class="renew-org"><span class="org-dot"><?=esc_html(lwt_initials(lw_name($org)))?></span><?=esc_html(lw_name($org))?></span>
        <span class="renew-by">Secure upload by <?=lwt_mark(20)?> Lapsewren</span>
    </header>
    <div class="renew-card">
        <?php if($sent || is_array($sub)):?>
            <div class="renew-done">
                <span class="done-ico"><?=lwt_icon('badge-check',34)?></span>
                <h1 class="h-auth">Thanks<?=lw_meta($doc,'holder_name')?', '.esc_html(strtok((string)lw_meta($doc,'holder_name'),' ')):''?>. We have it.</h1>
                <p class="sub"><?=esc_html(lw_name($org))?> will check your renewed <?=esc_html(lw_name($doc->ID))?> and update their records. You don't need to do anything else.</p>
                <?php if(is_array($sub)):?><p class="small-print">Uploaded <?=esc_html(lw_ago($sub['at']))?>: <?=esc_html($sub['file']['name']??'file')?>, expiring <?=esc_html(lw_date_label($sub['expires'],'F j, Y'))?>. Sent the wrong file? Upload again below and it replaces this one.</p><?php endif?>
            </div>
        <?php endif?>
        <?php if(!$sent):?>
        <p class="eyebrow">Renewal requested</p>
        <h1 class="h-auth"><?=esc_html(lw_name($doc->ID))?></h1>
        <p class="sub"><?=lw_meta($doc,'holder_name')?'For '.esc_html(lw_meta($doc,'holder_name')).'. ':''?>The copy on file <?=$days<0?'expired':'expires'?> on <b><?=esc_html(lw_date_label(lw_meta($doc,'expires'),'F j, Y'))?></b> <span class="pill st-<?=esc_attr(lw_status($doc))?>"><?=esc_html(lw_countdown($days))?></span></p>
        <?php if(lw_limit($org,'brand') && lw_meta($org,'note')):?><p class="renew-note"><?=lwt_icon('message-circle',17)?><?=esc_html(lw_meta($org,'note'))?></p><?php endif?>
        <?php lwt_error('renew_submit')?>
        <form method="post" enctype="multipart/form-data" class="stack" data-renew>
            <?php lwt_nonce('renew_submit')?>
            <label class="drop-zone" data-drop>
                <input type="file" name="renew_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required data-drop-input>
                <span class="dz-ico"><?=lwt_icon('cloud-upload',30)?></span>
                <b data-drop-name>Choose the renewed document</b>
                <small>PDF, or a clear photo (JPG or PNG), up to <?=esc_html(lw_size_label(lw_upload_limit()))?></small>
            </label>
            <div class="two-col">
                <label>New expiry date<input type="date" name="new_expires" required min="<?=esc_attr(lw_now()->modify('+1 day')->format('Y-m-d'))?>" value="<?=esc_attr(lw_old('new_expires'))?>"></label>
                <label>Issue date <small>Optional</small><input type="date" name="new_issued" value="<?=esc_attr(lw_old('new_issued'))?>"></label>
            </div>
            <label>Note for <?=esc_html(lw_name($org))?> <small>Optional</small><textarea name="holder_note" rows="2"><?=esc_textarea(lw_old_text('holder_note'))?></textarea></label>
            <button class="btn primary big wide" type="submit" data-renew-btn><?=lwt_icon('send',18)?>Send the renewed copy</button>
            <p class="fine"><?=lwt_icon('lock',14)?>Only <?=esc_html(lw_name($org))?> can open what you upload. This link works only for this document.</p>
        </form>
        <?php endif?>
    </div>
    <?php endif?>
</main>
<?php wp_footer()?>
</body>
</html>
