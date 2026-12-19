<?php defined('ABSPATH') || exit;
/* The vendor portal. One page, reached by a private link; vendors never log in. */
$v=vf_portal_vendor();
$org=$v?(int)vf_meta($v,'org'):0;
$brand=$org && vf_limit($org,'branding')?vf_oset($org,'color',VF_COLORS[0]):VF_COLORS[0];
?><!doctype html>
<html <?php language_attributes()?>>
<head>
<meta charset="<?php bloginfo('charset')?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head()?>
</head>
<body <?php body_class('view-portal')?> style="--brand:<?=esc_attr($brand)?>">
<?php if(!$v):?>
<main class="portal-lost">
    <div class="lost-doc" aria-hidden="true"><?=vft_mark(84)?></div>
    <h1 class="h-sub">This link no longer works</h1>
    <p class="muted">It may have been replaced with a new one, or the setup was closed. Ask your contact at the business that invited you for a fresh link.</p>
</main>
<?php wp_footer()?></body></html>
<?php return; endif;
$state=vf_meta($v,'state');
$items=vf_items($v);
$docs=vf_current_docs($v);
$p=vf_progress($v);
$editable=vf_portal_can_edit($v);
$kick=vf_limit($org,'kickoff') && vf_oset($org,'kick_on',1);
$booking=vf_meta($v,'kickoff');
$booking=is_array($booking) && !empty($booking['date'])?$booking:null;
$show_kick=$kick && ($state!=='approved' || $booking) && $state!=='rejected';
$by=get_userdata((int)$v->post_author);
$contact=vf_meta($v,'contact_name');
$first=strtok((string)$contact,' ');
$due=vf_meta($v,'due');
$file_url=fn($doc)=>vf_portal_url($v).'file/'.(int)$doc->ID.'/';
$done=vf_query('done');
$messages=['profile'=>'Company details saved. Next, your documents.','uploaded'=>'File uploaded. Thank you.','removed'=>'File removed.','signed'=>'Signed. A record of your signature was saved.',
    'booked'=>'Kickoff call booked. A confirmation is on its way to your email.','unbooked'=>'Kickoff call cancelled.','submitted'=>'Sent. The team will review everything and email you.'];
$f=fn($k,$meta)=>vf_old($k,(string)vf_meta($v,$meta));
$countries=['US'=>'United States','CA'=>'Canada','MX'=>'Mexico','GB'=>'United Kingdom','IE'=>'Ireland','DE'=>'Germany','FR'=>'France','ES'=>'Spain','IT'=>'Italy','NL'=>'Netherlands','IN'=>'India','PH'=>'Philippines','CN'=>'China','JP'=>'Japan','KR'=>'South Korea','AU'=>'Australia','NZ'=>'New Zealand','BR'=>'Brazil','CO'=>'Colombia','ZA'=>'South Africa'];
$steps=[['details','Company details',$p['profile']],['documents','Documents',$p['sent']>=$p['need']]];
if($show_kick)$steps[]=['kickoff','Kickoff call',(bool)$booking];
if(in_array($state,VF_OPEN_STATES,true))$steps[]=['send','Send for review',false];
$err_any=$GLOBALS['vf_form']['action']??'';
$accept='.pdf,.jpg,.jpeg,.png,.docx,.xlsx';
?>
<a class="skip" href="#main">Skip to content</a>
<header class="portal-head">
    <div class="wrap ph-row">
        <div class="ph-org">
            <span class="ph-logo" aria-hidden="true"><?=esc_html(vft_initials(vf_name($org)))?></span>
            <div><b><?=esc_html(vf_name($org))?></b><small>Vendor setup for <?=esc_html(vf_name($v->ID))?></small></div>
        </div>
        <?=vft_ring($p['pct'],52,$p['pct'].'% done')?>
    </div>
</header>
<main id="main" class="portal wrap">
    <?php if($done && isset($messages[$done])):?>
        <p class="toast show" role="status" data-toast><?=vft_icon('circle-check',18)?><?=esc_html($messages[$done])?></p>
    <?php endif?>

    <section class="p-intro" data-reveal>
        <?php if($state==='rejected'):?>
            <h1 class="h-page">This vendor setup is closed</h1>
            <p class="lead"><?=esc_html(vf_name($org))?> isn't able to set up <?=esc_html(vf_name($v->ID))?> as a vendor right now. If you think this is a mistake, contact <?=esc_html($by?$by->display_name:'the person who invited you')?>.</p>
        <?php elseif($state==='approved'):?>
            <div class="p-approved"><span class="p-seal" data-seal><?=vft_icon('stamp',30)?></span><div>
                <h1 class="h-page">You're an approved vendor</h1>
                <p class="lead"><?=esc_html(vf_name($org))?> approved <?=esc_html(vf_name($v->ID))?>. Keep this link: it's where you'll upload renewals when a document expires.</p>
            </div></div>
        <?php elseif($state==='submitted'):?>
            <h1 class="h-page">Thanks, <?=esc_html($first)?>. It's with the team.</h1>
            <p class="lead">You sent everything on <?=esc_html(mysql2date('F j',(string)vf_meta($v,'submitted_at')))?>. <?=esc_html(vf_name($org))?> will review it and email <?=esc_html(vf_meta($v,'contact_email'))?>. Your details are locked while they review.</p>
        <?php else:?>
            <h1 class="h-page">Hi <?=esc_html($first)?>, let's get <?=esc_html(vf_name($v->ID))?> set up</h1>
            <p class="lead"><?=esc_html(vf_name($org))?> needs a few details and documents before your first order or payment. It takes about ten minutes, and you can stop and come back with this same link.<?php if($due):?> Please finish by <b><?=esc_html(vf_date_label($due,'l, F j'))?></b>.<?php endif?></p>
            <?php if($state==='changes' && vf_meta($v,'changes_note')):?>
                <div class="p-changes"><?=vft_icon('message-square',18)?><div><b>The team asked for a few changes</b><p><?=esc_html(vf_meta($v,'changes_note'))?></p></div></div>
            <?php endif?>
            <?php $welcome=vf_limit($org,'branding')?trim((string)vf_meta($org,'welcome')):''; $msg=trim((string)vf_meta($v,'message'));
            if($welcome || $msg):?>
                <blockquote class="p-note"><?php if($msg):?><p><?=nl2br(esc_html($msg))?></p><?php elseif($welcome):?><p><?=nl2br(esc_html($welcome))?></p><?php endif?><footer><?=vft_avatar($by?$by->display_name:vf_name($org),1,28)?><?=esc_html($by?$by->display_name:vf_name($org))?></footer></blockquote>
            <?php endif?>
        <?php endif?>
    </section>

<?php if($state!=='rejected'):?>
    <nav class="p-steps" aria-label="Steps">
        <?php foreach($steps as $i=>[$id,$label,$ok]):?>
            <a href="#<?=esc_attr($id)?>" class="<?=$ok?'ok':''?>"><span><?=$ok?vft_icon('check',14):$i+1?></span><?=esc_html($label)?></a>
        <?php endforeach?>
    </nav>

    <section class="p-sec" id="details" aria-labelledby="details-h">
        <header class="p-sec-head"><h2 id="details-h"><span class="p-n">1</span>Company and payment details</h2><?php if($p['profile']):?><span class="dstate ds-approved"><?=vft_icon('circle-check',14)?>Done</span><?php endif?></header>
        <?php if($editable):?>
        <form method="post" class="p-form" data-portal-profile>
            <?php vft_nonce('portal_profile'); vft_error('portal_profile')?>
            <fieldset>
                <legend>Your business</legend>
                <div class="two">
                    <label>Legal business name<input name="vf_legal" value="<?=esc_attr($f('vf_legal','legal_name')?:vf_name($v->ID))?>" required maxlength="100" autocomplete="organization"><small>Exactly as on your tax return and W-9.</small></label>
                    <label>Trade name (DBA) <span class="opt">Optional</span><input name="vf_dba" value="<?=esc_attr($f('vf_dba','dba'))?>" maxlength="100"></label>
                </div>
                <div class="two">
                    <label>Type of business<select name="vf_entity" required><option value="">Choose</option><?php foreach(VF_ENTITIES as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected($f('vf_entity','entity'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <label>Website <span class="opt">Optional</span><input name="vf_site" type="url" value="<?=esc_attr($f('vf_site','website'))?>" placeholder="https://" autocomplete="url"></label>
                </div>
                <div class="two">
                    <label>Taxpayer ID type<select name="vf_taxkind" required data-taxkind>
                        <?php foreach(['ein'=>'EIN (most businesses)','ssn'=>'SSN (sole proprietor)','foreign'=>'Foreign tax ID'] as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected($f('vf_taxkind','tax_kind')?:'ein',$k,false)?>><?=esc_html($l)?></option><?php endforeach?>
                    </select></label>
                    <?php $l4=(string)vf_meta($v,'tax_last4');?>
                    <label>Taxpayer ID number<input name="vf_taxid" inputmode="numeric" autocomplete="off" maxlength="20" <?=$l4?'placeholder="On file, ending '.esc_attr($l4).'"':'required'?>><small><?=vft_icon('lock',12)?>We keep only the last four digits. The full number stays on your W-9.</small></label>
                </div>
            </fieldset>
            <fieldset>
                <legend>Address and contact</legend>
                <label>Street address<input name="vf_addr1" value="<?=esc_attr($f('vf_addr1','address1'))?>" required maxlength="100" autocomplete="address-line1"></label>
                <label>Suite or unit <span class="opt">Optional</span><input name="vf_addr2" value="<?=esc_attr($f('vf_addr2','address2'))?>" maxlength="100" autocomplete="address-line2"></label>
                <div class="three">
                    <label>City<input name="vf_city" value="<?=esc_attr($f('vf_city','city'))?>" required maxlength="60" autocomplete="address-level2"></label>
                    <label>State or region<input name="vf_region" value="<?=esc_attr($f('vf_region','addr_state'))?>" maxlength="40" autocomplete="address-level1" placeholder="CO"></label>
                    <label>ZIP or postal code<input name="vf_zip" value="<?=esc_attr($f('vf_zip','zip'))?>" required maxlength="12" autocomplete="postal-code"></label>
                </div>
                <div class="three">
                    <label>Country<select name="vf_country" data-country autocomplete="country"><?php foreach($countries as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected($f('vf_country','country')?:'US',$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
                    <label>Phone<input name="vf_phone" type="tel" value="<?=esc_attr($f('vf_phone','phone'))?>" required maxlength="30" autocomplete="tel"></label>
                    <label>Remittance email<input name="vf_remit" type="email" value="<?=esc_attr($f('vf_remit','remit_email')?:vf_meta($v,'contact_email'))?>" required autocomplete="email"><small>Where payment notices go.</small></label>
                </div>
            </fieldset>
            <fieldset class="bank">
                <legend>Bank account for payments</legend>
                <p class="bank-note"><?=vft_icon('shield-check',16)?><span><?=esc_html(vf_name($org))?> will never ask you to change bank details by email. Only the last four digits of your account are stored.</span></p>
                <div class="two">
                    <label>Bank name<input name="vf_bank" value="<?=esc_attr($f('vf_bank','bank_name'))?>" required maxlength="60"></label>
                    <label data-us-only>Routing number<span class="routing-wrap"><input name="vf_routing" value="<?=esc_attr($f('vf_routing','routing'))?>" inputmode="numeric" maxlength="9" pattern="\d{9}" autocomplete="off" data-routing-input><i class="routing-ok" data-routing-state aria-live="polite"></i></span><small>Nine digits, bottom left of a check.</small></label>
                </div>
                <?php $a4=(string)vf_meta($v,'acct_last4');?>
                <div class="two">
                    <label>Account number<input name="vf_acct" inputmode="numeric" autocomplete="off" maxlength="17" <?=$a4?'placeholder="On file, ending '.esc_attr($a4).'"':'required'?> data-acct></label>
                    <label>Account number again<input name="vf_acct2" inputmode="numeric" autocomplete="off" maxlength="17" <?=$a4?'':'required'?> data-acct2><small data-acct-match></small></label>
                </div>
            </fieldset>
            <button class="btn primary lg" type="submit"><?=vft_icon('save',18)?>Save and continue</button>
        </form>
        <?php else:?>
        <dl class="p-summary">
            <div><dt>Legal name</dt><dd><?=esc_html(vf_meta($v,'legal_name')?:'Not given')?></dd></div>
            <div><dt>Type</dt><dd><?=esc_html(VF_ENTITIES[vf_meta($v,'entity')]??'')?></dd></div>
            <div><dt>Taxpayer ID</dt><dd><?=vf_meta($v,'tax_last4')?esc_html(strtoupper((string)vf_meta($v,'tax_kind')).' ending '.vf_meta($v,'tax_last4')):''?></dd></div>
            <div><dt>Address</dt><dd><?=esc_html(trim(vf_meta($v,'address1').', '.vf_meta($v,'city').' '.vf_meta($v,'addr_state').' '.vf_meta($v,'zip'),', '))?></dd></div>
            <div><dt>Bank</dt><dd><?=esc_html(vf_meta($v,'bank_name').(vf_meta($v,'acct_last4')?', account ending '.vf_meta($v,'acct_last4'):''))?></dd></div>
            <div><dt>Remittance email</dt><dd><?=esc_html(vf_meta($v,'remit_email'))?></dd></div>
        </dl>
        <p class="small-note"><?=vft_icon('lock',14)?>Locked while <?=esc_html(vf_name($org))?> has them. To change anything, including the bank account, contact <?=esc_html($by?$by->display_name:'your contact')?>.</p>
        <?php endif?>
    </section>

    <section class="p-sec" id="documents" aria-labelledby="docs-h">
        <header class="p-sec-head"><h2 id="docs-h"><span class="p-n">2</span>Documents and agreements</h2><span class="p-count"><?=(int)$p['sent']?> of <?=(int)$p['need']?> required sent</span></header>
        <?php if(in_array($err_any,['portal_upload','portal_remove','portal_sign'],true)):?><?php vft_error($err_any)?><?php endif?>
        <ol class="p-items">
        <?php foreach($items as $it):
            $doc=$docs[$it['key']]??null;
            $st=vf_doc_state($doc);
            $can_up=$it['kind']==='upload' && vf_portal_can_upload($v,$it,$doc);
            $expiring=vf_doc_expiring($doc,$org);
            $sign_open=$it['kind']==='sign' && $st!=='approved' && ($editable || $state==='approved');
        ?>
            <li class="p-item st-<?=esc_attr($st)?><?=$expiring?' expiring':''?>" id="item-<?=esc_attr($it['key'])?>">
                <div class="pi-head">
                    <span class="pi-ico"><?=vft_icon($it['icon'],20)?></span>
                    <div class="pi-name"><b><?=esc_html($it['label'])?><?php if(!$it['required']):?> <span class="opt">Optional</span><?php endif?></b><small><?=esc_html($it['hint'])?></small></div>
                    <?=vft_doc_state($doc,$org,$it)?>
                </div>
                <?php if($doc && $it['kind']==='upload'):?>
                    <div class="pi-file">
                        <a href="<?=esc_url($file_url($doc))?>" target="_blank" rel="noopener"><?=vft_icon('paperclip',15)?><?=esc_html(vf_meta($doc,'filename'))?></a>
                        <small><?=esc_html(vf_file_size_label(vf_meta($doc,'size')))?><?=vf_meta($doc,'expires')?' · valid until '.esc_html(vf_date_label(vf_meta($doc,'expires'),'M j, Y')):''?></small>
                        <?php if($st==='uploaded' && $editable):?>
                        <form method="post" class="inline"><?php vft_nonce('portal_remove')?><input type="hidden" name="vf_doc" value="<?=(int)$doc->ID?>"><button class="link-btn danger" type="submit"><?=vft_icon('trash-2',14)?>Remove</button></form>
                        <?php endif?>
                    </div>
                    <?php if($st==='rejected' && vf_meta($doc,'note')):?><p class="pi-note"><?=vft_icon('message-square',15)?><span><b>From the reviewer:</b> <?=esc_html(vf_meta($doc,'note'))?></span></p><?php endif?>
                <?php elseif($doc && $it['kind']==='sign' && $st==='approved'):?>
                    <p class="pi-signed"><?=vft_icon('signature',15)?>Signed by <?=esc_html(vf_meta($doc,'signer'))?>, <?=esc_html(vf_meta($doc,'signer_title'))?>, on <?=esc_html(mysql2date('M j, Y \a\t g:i a',(string)vf_meta($doc,'signed_at')))?></p>
                <?php endif?>
                <?php if($can_up):?>
                <form method="post" enctype="multipart/form-data" class="dropzone" data-dropzone data-max="<?=(int)vf_upload_limit()?>">
                    <?php vft_nonce('portal_upload')?>
                    <input type="hidden" name="vf_item" value="<?=esc_attr($it['key'])?>">
                    <label class="dz-target">
                        <input type="file" name="vf_file" accept="<?=esc_attr($accept)?>" required data-dz-input>
                        <span class="dz-ico"><?=vft_icon('file-up',24)?></span>
                        <span class="dz-text"><b><?=$doc?($expiring || $st==='expired'?'Upload the renewal':'Replace the file'):'Drop the file here or choose one'?></b><small>PDF, JPG, PNG, Word or Excel, up to <?=esc_html(vf_file_size_label(vf_upload_limit()))?></small></span>
                        <span class="dz-picked" data-dz-name></span>
                    </label>
                    <?php if($it['expires']):?><label class="dz-exp">Expiry date on the document <span class="opt">Optional</span><input type="date" name="vf_expires" min="<?=esc_attr(vf_today())?>"></label><?php endif?>
                    <button class="btn primary" type="submit" data-dz-submit><?=vft_icon('upload',17)?>Upload</button>
                    <span class="dz-bar" aria-hidden="true"><i></i></span>
                </form>
                <?php endif?>
                <?php if($sign_open):?>
                <details class="sign-box"<?=vf_error('portal_sign') && vf_old('vf_item')===$it['key']?' open':''?>>
                    <summary><?=vft_icon('pen-line',16)?>Read and sign</summary>
                    <div class="agreement" tabindex="0"><p><?=esc_html(VF_AGREEMENTS[$it['key']]??'Read the agreement your contact sent you.')?></p></div>
                    <form method="post" class="sign-form" data-sign>
                        <?php vft_nonce('portal_sign')?>
                        <input type="hidden" name="vf_item" value="<?=esc_attr($it['key'])?>">
                        <div class="two">
                            <label>Full name<input name="vf_signer" value="<?=esc_attr(vf_old('vf_signer',$contact))?>" required maxlength="80" autocomplete="name" data-sign-name></label>
                            <label>Job title<input name="vf_signer_title" value="<?=esc_attr(vf_old('vf_signer_title'))?>" required maxlength="60" autocomplete="organization-title"></label>
                        </div>
                        <p class="sign-preview" aria-hidden="true"><span data-sign-preview><?=esc_html(vf_old('vf_signer',$contact))?></span></p>
                        <label class="check"><input type="checkbox" name="vf_agree" value="1" required> I agree to this on behalf of <?=esc_html(vf_meta($v,'legal_name')?:vf_name($v->ID))?>, and I'm allowed to sign for it.</label>
                        <button class="btn primary" type="submit"><?=vft_icon('signature',17)?>Sign</button>
                    </form>
                </details>
                <?php endif?>
            </li>
        <?php endforeach?>
        </ol>
    </section>

    <?php if($show_kick):
        $except=$booking?$booking['date'].' '.$booking['time']:'';
        $cal=vf_kick_calendar($org,$except);
        $pick=vf_old('vf_date',$booking['date']??'');
        if(!$pick || empty($cal[$pick]))foreach($cal as $d=>$t)if($t){$pick=$d;break;}
    ?>
    <section class="p-sec" id="kickoff" aria-labelledby="kick-h">
        <header class="p-sec-head"><h2 id="kick-h"><span class="p-n">3</span>Kickoff call <span class="opt">Optional</span></h2><?php if($booking):?><span class="dstate ds-approved"><?=vft_icon('calendar-check',14)?>Booked</span><?php endif?></header>
        <?php if(vf_error('portal_book'))vft_error('portal_book')?>
        <?php if($booking): $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$booking['date'].' '.$booking['time'],wp_timezone());?>
            <div class="kick-booked">
                <span class="kb-date"><small><?=esc_html($when->format('M'))?></small><b><?=esc_html($when->format('j'))?></b><small><?=esc_html($when->format('D'))?></small></span>
                <div><b><?=esc_html($when->format('l, F j \a\t g:i a'))?></b><p class="muted"><?=(int)$booking['len']?> minutes with <?=esc_html($by?$by->display_name:vf_name($org))?> from <?=esc_html(vf_name($org))?>. Times are in <?=esc_html(wp_timezone_string())?>.</p></div>
                <form method="post"><?php vft_nonce('portal_unbook')?><button class="link-btn danger" type="submit">Cancel the call</button></form>
            </div>
            <details class="kick-move"><summary>Move it to another time</summary>
        <?php else:?>
            <p class="muted">A short call to meet the team, confirm how ordering and invoicing work, and ask questions. Pick a time that suits you. Times are in <?=esc_html(wp_timezone_string())?>.</p>
        <?php endif?>
        <?php if(array_filter($cal)):?>
            <form method="post" class="booker compact" data-booker>
                <?php vft_nonce('portal_book')?>
                <div class="day-chips" role="radiogroup" aria-label="Day">
                    <?php $i=0; foreach($cal as $d=>$times): $dd=vf_date($d);?>
                    <label class="day-chip<?=!$times?' full':''?>" style="--i:<?=$i++?>">
                        <input type="radio" name="vf_date" value="<?=esc_attr($d)?>" <?=checked($pick,$d,false)?> <?=disabled(!$times,true,false)?>>
                        <span><small><?=esc_html($dd->format('D'))?></small><b><?=esc_html($dd->format('j'))?></b><small><?=esc_html($dd->format('M'))?></small></span>
                        <em><?=$times?count($times).' open':'Full'?></em>
                    </label>
                    <?php endforeach?>
                </div>
                <div class="times">
                    <?php foreach($cal as $d=>$times):?>
                    <div class="time-group" data-day="<?=esc_attr($d)?>">
                        <?php foreach($times as $j=>$t):?>
                            <label class="time-chip" style="--i:<?=$j?>"><input type="radio" name="vf_time" value="<?=esc_attr($t)?>" data-for="<?=esc_attr($d)?>" <?=checked($booking && $booking['date']===$d && $booking['time']===$t,true,false)?>><span><?=esc_html(vf_time_label($t))?></span></label>
                        <?php endforeach?>
                    </div>
                    <?php endforeach?>
                </div>
                <button class="btn primary" type="submit"><?=vft_icon('calendar-check',17)?><?=$booking?'Move the call':'Book the call'?></button>
            </form>
        <?php else:?>
            <p class="muted">No times are open in the next two weeks. <?=esc_html($by?$by->display_name:'Your contact')?> will be in touch to find one.</p>
        <?php endif?>
        <?php if($booking):?></details><?php endif?>
    </section>
    <?php endif?>

    <?php if(in_array($state,VF_OPEN_STATES,true)):
        $todo=[];
        if(!$p['profile'])$todo[]=['#details','Company and payment details'];
        foreach($items as $it){
            if(!$it['required'])continue;
            $st=vf_doc_state($docs[$it['key']]??null);
            if(!in_array($st,['uploaded','approved'],true))$todo[]=['#item-'.$it['key'],$it['label'].($st==='rejected'?' (new file needed)':($st==='expired'?' (expired)':''))];
        }
    ?>
    <section class="p-sec p-send" id="send" aria-labelledby="send-h">
        <header class="p-sec-head"><h2 id="send-h"><span class="p-n"><?=count($steps)?></span>Send for review</h2></header>
        <?php vft_error('portal_submit')?>
        <?php if($todo):?>
            <p>Almost there. Still to do:</p>
            <ul class="todo"><?php foreach($todo as [$href,$label]):?><li><a href="<?=esc_attr($href)?>"><?=vft_icon('circle-dashed',16)?><?=esc_html($label)?></a></li><?php endforeach?></ul>
            <button class="btn primary lg" type="button" disabled><?=vft_icon('send',18)?>Send for review</button>
        <?php else:?>
            <p>Everything required is here. Once you send it, your details lock while <?=esc_html(vf_name($org))?> reviews them.</p>
            <form method="post"><?php vft_nonce('portal_submit')?><button class="btn wax lg magnet" type="submit"><?=vft_icon('send',18)?>Send for review</button></form>
        <?php endif?>
    </section>
    <?php endif?>
<?php endif?>
</main>
<footer class="portal-foot wrap">
    <p><?=vft_icon('lock',14)?>This page is private to <?=esc_html(vf_name($v->ID))?>. Don't forward the link. Files are stored privately and only <?=esc_html(vf_name($org))?>'s team can open them.</p>
    <p class="pf-brand">Secured with <?php vft_brand()?></p>
</footer>
<?php wp_footer()?>
</body>
</html>
