<?php defined('ABSPATH') || exit;
$list=dw_review_queue($org,$uid);
$can_check=dw_can('records.verify') || dw_can('records.verify_team');
?>
<header class="app-head">
    <div>
        <h1 class="h-app">Waiting for check</h1>
        <p class="muted"><?=$list?count($list).' certificate'.(count($list)===1?'':'s').' uploaded by employees. Check the file matches the course and the dates, then accept it or send it back.':'Nothing to check.'?></p>
    </div>
</header>
<?php dwt_error('record_review')?>
<?php if(!$can_check):?>
    <div class="card empty"><?=dwt_icon('lock',36)?><p>Your role doesn't check certificates.</p></div>
<?php elseif(!$list):?>
    <div class="card empty all-clear">
        <span class="stamp in" aria-hidden="true"><?=dwt_icon('badge-check',30)?>Checked</span>
        <h2 class="h-card">All caught up</h2>
        <p>When someone uploads a certificate, it lands here and you get an alert.</p>
    </div>
<?php else:?>
<div class="review-list">
<?php foreach($list as $i=>$r):$p=get_post((int)dw_meta($r,'person'));$c=get_post((int)dw_meta($r,'course'));$f=dw_meta($r,'file');
    $expected=$c?dw_expiry_for($c,(string)dw_meta($r,'done')):'';?>
    <article class="card review-card reveal" style="--i:<?=$i?>">
        <div class="rv-file">
            <?php if(is_array($f)):?>
                <a class="file-tile" href="<?=esc_url(dw_app_url('file',$r->ID))?>" target="_blank" rel="noopener"><?=dwt_icon(($f['mime']??'')==='application/pdf'?'file-text':'image',30)?><span><?=esc_html($f['name']??'Certificate')?></span><small><?=esc_html(dw_size_label($f['size']??0))?> · Open</small></a>
            <?php else:?><span class="file-tile none"><?=dwt_icon('file-x',30)?><span>No file attached</span></span><?php endif?>
        </div>
        <div class="rv-main">
            <h2 class="h-card"><a href="<?=esc_url(dw_app_url('person',$p->ID))?>"><?=esc_html(dw_name($p->ID))?></a>: <?=esc_html(dw_name($c->ID))?></h2>
            <dl class="facts">
                <div><dt>Completed</dt><dd><?=esc_html(dw_date_label(dw_meta($r,'done')))?></dd></div>
                <div><dt>Expires</dt><dd><?=dw_meta($r,'expires')?esc_html(dw_date_label(dw_meta($r,'expires'))):'Never'?><?php if($expected && $expected!==dw_meta($r,'expires')):?><small class="warn-text">Course rule gives <?=esc_html(dw_date_label($expected))?></small><?php endif?></dd></div>
                <div><dt>Provider</dt><dd><?=esc_html(dw_meta($r,'provider')?:'Not given')?></dd></div>
                <div><dt>Uploaded</dt><dd><?=esc_html(dw_ago($r->post_date))?> by <?=esc_html(dw_member_name((int)dw_meta($r,'by')))?></dd></div>
            </dl>
            <?php if(dw_meta($r,'note')):?><p class="quote-note">"<?=esc_html(dw_meta($r,'note'))?>"</p><?php endif?>
            <div class="verify-actions">
                <form method="post" class="accept-form">
                    <?php dwt_nonce('record_verify')?><input type="hidden" name="record_id" value="<?=$r->ID?>">
                    <label class="inline-label">Expiry<input type="date" name="expires_date" value="<?=esc_attr(dw_meta($r,'expires'))?>" aria-label="Expiry date, correct it if the certificate says otherwise"></label>
                    <button class="btn good" type="submit" data-stamp><?=dwt_icon('check',17)?>Accept</button>
                </form>
                <details class="inline-details">
                    <summary class="btn ghost"><?=dwt_icon('undo-2',16)?>Send back</summary>
                    <form method="post" class="form">
                        <?php dwt_nonce('record_reject')?><input type="hidden" name="record_id" value="<?=$r->ID?>">
                        <label>Tell <?=esc_html(strtok(dw_name($p->ID),' '))?> what's wrong<textarea name="reject_note" rows="2" required placeholder="The photo is blurry. Upload a clearer copy."></textarea></label>
                        <button class="btn danger" type="submit">Send back</button>
                    </form>
                </details>
            </div>
        </div>
    </article>
<?php endforeach?>
</div>
<?php endif?>
