<?php defined('ABSPATH') || exit;
$p=$me;
$courses=dw_courses($org);
$reqs=dw_requirements_for($p,$courses);
$rate=dw_person_rate($p,$courses)??100;
$order=array_flip(array_keys(DW_STATES));
uasort($reqs,fn($a,$b)=>$order[$a['state']]<=>$order[$b['state']] ?: ($a['days']??9999)<=>($b['days']??9999));
$mine=dw_person_sessions($org,$p);
$idx=dw_index($org);
$hist=[];
foreach($idx['all'][$p->ID]??[] as $list)foreach($list as $r)$hist[]=$r;
usort($hist,fn($a,$b)=>$b->ID<=>$a->ID);
$pick=(int)dw_query('course');
$can_book=dw_limit($org,'sessions');
?>
<header class="app-head">
    <div class="me-head">
        <?=dwt_avatar(dw_name($p->ID),56)?>
        <div>
            <p class="app-kicker"><?=esc_html(dw_meta($p,'position'))?>, <?=esc_html(dw_meta($p,'site'))?></p>
            <h1 class="h-app">My training</h1>
            <p class="muted"><?=dw_meta($p,'manager')?'Your manager is '.esc_html(dw_member_name((int)dw_meta($p,'manager'))).'.':''?> Upload a certificate when you finish a course, and it counts once it's checked.</p>
        </div>
    </div>
    <?=dwt_ring($rate,104,'in date')?>
</header>

<section class="req-cards">
    <?php if(!$reqs):?><div class="card empty-line">No training is required for your position yet.</div><?php endif?>
    <?php foreach($reqs as $cid=>$r):$open=$can_book?dw_open_sessions_for($org,$cid):[];$booked=array_values(array_filter($mine,fn($s)=>(int)dw_meta($s,'course')===$cid));?>
    <article class="req-card st-<?=esc_attr($r['state'])?>">
        <span class="b-slot" aria-hidden="true"></span>
        <header><h2><?=esc_html(dw_name($cid))?></h2><?=dwt_state($r['state'],true)?></header>
        <p class="rc-note"><?=esc_html(dwt_req_note($r))?></p>
        <?php if($r['expires'] && $r['record']):$len=max(1,(int)dw_meta($cid,'renew')*30);$left=max(0,min(100,(int)round(($r['days']??0)/$len*100)));?><span class="life" style="--l:<?=$left?>%" aria-hidden="true"><i></i></span><?php endif?>
        <footer>
            <?php if($booked):?>
                <span class="mini-ok"><?=dwt_icon('calendar-check',15)?>Booked <?=esc_html(dw_date_label(dw_meta($booked[0],'date'),'D, M j'))?>, <?=esc_html(dw_time_label(dw_meta($booked[0],'time')))?></span>
                <form method="post" data-confirm="Give up your seat?"><?php dwt_nonce('session_unbook')?><input type="hidden" name="session_id" value="<?=$booked[0]->ID?>"><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="back" value="me"><button class="linkish" type="submit">Cancel</button></form>
            <?php elseif($open && $r['state']!=='valid' && dw_seats_left($open[0])):?>
                <form method="post"><?php dwt_nonce('session_book')?><input type="hidden" name="session_id" value="<?=$open[0]->ID?>"><input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="back" value="me"><button class="btn primary xs" type="submit"><?=dwt_icon('calendar-plus',15)?>Book <?=esc_html(dw_date_label(dw_meta($open[0],'date'),'M j'))?>, <?=dw_seats_left($open[0])?> left</button></form>
            <?php endif?>
            <?php if($r['state']!=='pending'):?><a class="btn ghost xs" href="<?=esc_url(dw_app_url('',0,['course'=>$cid]))?>#upload"><?=dwt_icon('upload',15)?>Upload</a><?php endif?>
        </footer>
    </article>
    <?php endforeach?>
</section>

<div class="two-col">
    <section class="card" id="upload">
        <h2 class="h-card"><?=dwt_icon('upload',20)?>Upload a certificate</h2>
        <form method="post" enctype="multipart/form-data" class="form" data-record-form>
            <?php dwt_nonce('record_save')?><?php dwt_error('record_save')?>
            <input type="hidden" name="person_id" value="<?=$p->ID?>"><input type="hidden" name="back" value="me">
            <label>Course<select name="course_id" required data-renew-src><option value="">Choose one</option><?php foreach($reqs as $cid=>$r):?><option value="<?=$cid?>" data-renew="<?=(int)dw_meta($cid,'renew')?>" <?=selected((int)dw_old('course_id',(string)$pick),$cid,false)?>><?=esc_html(dw_name($cid))?></option><?php endforeach?></select></label>
            <div class="row2">
                <label>Completed on<input type="date" name="done_date" max="<?=esc_attr(dw_today())?>" required value="<?=esc_attr(dw_old('done_date'))?>" data-done></label>
                <label><span>Expires <small>Worked out for you</small></span><input type="date" name="expires_date" value="<?=esc_attr(dw_old('expires_date'))?>" data-expires></label>
            </div>
            <div class="row2">
                <label><span>Provider <small>Optional</small></span><input name="provider" value="<?=esc_attr(dw_old('provider'))?>"></label>
                <label><span>Certificate number <small>Optional</small></span><input name="cert_no" value="<?=esc_attr(dw_old('cert_no'))?>"></label>
            </div>
            <label class="drop" data-drop><input type="file" name="cert_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-file><span class="drop-ui"><?=dwt_icon('file-up',26)?><b data-file-name>Choose the certificate, or drop it here</b><small>PDF, JPG or PNG, up to <?=esc_html(dw_size_label(dw_upload_limit()))?>. A photo of the card is fine.</small></span></label>
            <button class="btn primary" type="submit"><?=dwt_icon('send',17)?>Send for checking</button>
        </form>
    </section>
    <section class="card">
        <h2 class="h-card"><?=dwt_icon('history',20)?>My records</h2>
        <?php if(!$hist):?><p class="empty-line">Nothing recorded yet.</p><?php else:?>
        <ul class="rec-list">
            <?php foreach(array_slice($hist,0,12) as $rec):$st=(string)dw_meta($rec,'state');?>
            <li class="rs-<?=esc_attr($st)?>"><span><b><?=esc_html(dw_name((int)dw_meta($rec,'course')))?></b><small>Completed <?=esc_html(dw_date_label(dw_meta($rec,'done')))?><?=dw_meta($rec,'expires')?', valid to '.esc_html(dw_date_label(dw_meta($rec,'expires'))):''?></small><?php if($st==='rejected'):?><small class="bad-note">Sent back: <?=esc_html(dw_meta($rec,'reject_note'))?></small><?php endif?></span><span class="chip rec-<?=esc_attr($st)?> sm"><?=esc_html(DW_RECORD_STATES[$st]??'')?></span><?php if(is_array(dw_meta($rec,'file'))):?><a class="icon-link" href="<?=esc_url(dw_app_url('file',$rec->ID))?>" target="_blank" rel="noopener" aria-label="Open the certificate"><?=dwt_icon('paperclip',16)?></a><?php endif?></li>
            <?php endforeach?>
        </ul>
        <?php endif?>
        <?php if(dw_meta($p,'token') && dw_limit($org,'passport')):?>
        <h3 class="h-sub"><?=dwt_icon('id-card',18)?>Your training passport</h3>
        <p class="muted">Share this link with a client or site manager who asks for proof of your training.</p>
        <div class="copy-row"><input readonly value="<?=esc_attr(dw_passport_url($p))?>" data-copy-src aria-label="Passport link"><button class="btn ghost sm" type="button" data-copy><?=dwt_icon('copy',16)?><span>Copy</span></button></div>
        <?php endif?>
    </section>
</div>
