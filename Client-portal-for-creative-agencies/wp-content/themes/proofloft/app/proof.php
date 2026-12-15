<?php defined('ABSPATH') || exit;
$p=get_post((int)pfl_query('id'));
if(!pfl_can_see_proof($p)): ?>
  <div class="panel empty big"><?php echo pft_icon('lock'); ?><h1 class="h3">That proof isn't available</h1><p class="muted">It may have been archived, or it belongs to another client.</p><a class="btn btn-ghost" href="<?php echo esc_url(pfl_app_url('proofs')); ?>">Back to proofs</a></div>
<?php return; endif;
$m=pft_proof_meta($p); $status=$m['status']; $versions=pfl_versions($p); $count=count($versions);
$vn=(int)pfl_query('v',(string)$count); if($vn<1||$vn>$count)$vn=$count;
$v=$versions[$vn-1]??null;
$is_client=$role==='client';
$acts=pfl_activity_for_proof($p->ID,!$is_client);
$pins=[]; foreach($acts as $a){ if($a->kind==='comment'&&$a->pin&&(int)$a->version===$vn)$pins[$a->id]=count($pins)+1; }
$is_img=$v&&!empty($v['file'])&&str_starts_with($v['mime']??'','image/');
$can_review=$status==='in_review'&&pfl_can('review_proofs')&&$vn===$count;
$can_edit=pfl_can('edit_proofs')&&pfl_writable($ws)&&$status!=='archived';
$assignee=(int)pfl_meta($p,'assignee',0);
?>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(pfl_app_url('proofs')); ?>">Proofs</a><?php echo pft_icon('chevron-right'); ?><?php if($m['project']): ?><a href="<?php echo esc_url(pfl_app_url('proofs',['project'=>$m['project']->ID])); ?>"><?php echo esc_html($m['project']->post_title); ?></a><?php echo pft_icon('chevron-right'); ?><?php endif; ?><span aria-current="page"><?php echo esc_html($p->post_title); ?></span></nav>
<div class="proof-head">
  <div>
    <h1 class="h1 app-h1"><?php echo esc_html($p->post_title); ?></h1>
    <p class="muted"><i class="sw" style="--c:<?php echo esc_attr($m['color']); ?>"></i><?php echo esc_html(($m['client']?$m['client']->post_title.' · ':'').PFL_KINDS[pfl_meta($p,'kind','design')]); ?><?php echo pft_due($m['due'],$status); ?></p>
  </div>
  <div class="proof-head-r"><?php echo pft_status($status); ?>
    <?php if(pfl_can('edit_proofs')): ?><a class="btn btn-ghost btn-sm" href="<?php echo esc_url(pfl_app_url('proof-new',['id'=>$p->ID])); ?>"><?php echo pft_icon('pencil'); ?> Edit details</a><?php endif; ?>
  </div>
</div>

<div class="proof-grid">
  <section class="viewer" aria-label="Version <?php echo (int)$vn; ?>">
    <div class="viewer-bar">
      <nav class="vtabs" aria-label="Versions"><?php foreach($versions as $row): ?><a href="<?php echo esc_url(pfl_app_url('proof',['id'=>$p->ID,'v'=>$row['n']])); ?>" <?php if((int)$row['n']===$vn)echo 'aria-current="true"'; ?>>v<?php echo (int)$row['n']; ?></a><?php endforeach; ?></nav>
      <?php if($v): ?><span class="muted small"><?php echo esc_html(pfl_user_name((int)$v['by']).' · '.pfl_ago((int)$v['at'])); ?></span><?php endif; ?>
      <?php if($v&&!empty($v['file'])): ?><a class="icon-btn" href="<?php echo esc_url(add_query_arg('download',1,pfl_asset_url($p,$vn))); ?>" title="Download"><?php echo pft_icon('download'); ?><span class="sr">Download version <?php echo (int)$vn; ?></span></a><?php endif; ?>
    </div>
    <div class="viewer-stage<?php echo $status==='approved'&&$vn===$count?' is-approved':''; ?><?php echo isset($_GET['stamp'])?' stamp-now':''; ?>">
      <?php if($is_img): ?>
        <div class="canvas" data-canvas <?php if(pfl_can('comment'))echo 'data-pinnable'; ?>>
          <img src="<?php echo esc_url(pfl_asset_url($p,$vn)); ?>" alt="<?php echo esc_attr($p->post_title.', version '.$vn); ?>">
          <?php foreach($acts as $a): if(!isset($pins[$a->id]))continue; [$x,$y]=array_map('floatval',explode(',',$a->pin)); ?>
            <a class="pin" href="#c<?php echo (int)$a->id; ?>" style="--x:<?php echo $x; ?>%;--y:<?php echo $y; ?>%" data-pin="<?php echo (int)$a->id; ?>"><b><?php echo (int)$pins[$a->id]; ?></b><span class="sr">Comment <?php echo (int)$pins[$a->id]; ?></span></a>
          <?php endforeach; ?>
          <span class="pin pin-new" hidden><b>+</b></span>
        </div>
        <?php if(pfl_can('comment')): ?><p class="hint"><?php echo pft_icon('mouse-pointer-2'); ?> Click anywhere on the image to pin a comment to that spot.</p><?php endif; ?>
      <?php elseif($v&&!empty($v['file'])&&$v['mime']==='application/pdf'): ?>
        <iframe class="pdf" src="<?php echo esc_url(pfl_asset_url($p,$vn)); ?>" title="<?php echo esc_attr($p->post_title.' PDF'); ?>"></iframe>
      <?php elseif($v&&!empty($v['file'])&&$v['mime']==='video/mp4'): ?>
        <video class="vid" controls preload="metadata" src="<?php echo esc_url(pfl_asset_url($p,$vn)); ?>"></video>
      <?php elseif($v&&!empty($v['link'])): $host=wp_parse_url($v['link'],PHP_URL_HOST); ?>
        <div class="linkcard">
          <span class="linkcard-ico"><?php echo pft_icon(pfl_meta($p,'kind')==='video'?'clapperboard':(pfl_meta($p,'kind')==='web'?'monitor':'link')); ?></span>
          <b><?php echo esc_html($host); ?></b>
          <p class="muted">This version is shared as a link. Open it, then come back here to comment or approve.</p>
          <a class="btn btn-ink" href="<?php echo esc_url($v['link']); ?>" target="_blank" rel="noopener noreferrer"><?php echo pft_icon('external-link'); ?> Open version <?php echo (int)$vn; ?></a>
        </div>
      <?php endif; ?>
      <?php if($status==='approved'&&$vn===$count): ?><span class="stamp big" aria-hidden="true">Approved<small>v<?php echo (int)$count; ?> · <?php echo esc_html(pfl_user_name((int)pfl_meta($p,'approved_by'))); ?> · <?php echo esc_html(pfl_date(pfl_meta($p,'approved',0),'j M Y')); ?></small></span><?php endif; ?>
    </div>
    <?php if($v&&$v['note']): ?><p class="vnote"><b>Version <?php echo (int)$vn; ?> note:</b> <?php echo esc_html($v['note']); ?></p><?php endif; ?>
    <?php if($p->post_content): ?><details class="brief" open><summary>Brief</summary><p><?php echo nl2br(esc_html($p->post_content)); ?></p></details><?php endif; ?>
  </section>

  <aside class="proof-side">
    <div class="panel action-box">
      <?php if($status==='approved'): ?>
        <p class="ok-line"><?php echo pft_icon('badge-check'); ?> Approved by <b><?php echo esc_html(pfl_user_name((int)pfl_meta($p,'approved_by'))); ?></b>, <?php echo esc_html(pfl_date(pfl_meta($p,'approved',0),'j M Y, g:i a')); ?></p>
      <?php elseif($can_review): ?>
        <h2 class="h4"><?php echo $is_client?'Your review':'Record the client\'s decision'; ?></h2>
        <form method="post" class="form tight"><?php echo pft_form('proof_review'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><input type="hidden" name="decision" value="approve">
          <button class="btn btn-go btn-block btn-lg" data-confirm="<?php echo esc_attr('Approve version '.$count.'? Your name and the time are recorded.'); ?>"><?php echo pft_icon('check'); ?> Approve v<?php echo (int)$count; ?></button>
        </form>
        <details class="changes-box"><summary class="btn btn-ghost btn-block"><?php echo pft_icon('rotate-ccw'); ?> Request changes</summary>
          <form method="post" class="form tight"><?php echo pft_form('proof_review'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><input type="hidden" name="decision" value="changes">
            <label class="field"><span>What should change?</span><textarea name="feedback" rows="3" required minlength="3"></textarea></label>
            <button class="btn btn-ink btn-block">Send to the team</button>
          </form>
        </details>
      <?php elseif($status==='in_review'): ?>
        <p class="muted"><?php echo pft_icon('send'); ?> With the client for review<?php echo $vn<$count?'. You\'re looking at an older version.':'.'; ?></p>
      <?php elseif($status==='changes'): ?>
        <p class="muted"><?php echo pft_icon('rotate-ccw'); ?> <?php echo $is_client?'Your agency is working on the changes.':'The client asked for changes. Upload a new version when it\'s ready.'; ?></p>
      <?php elseif($status==='draft'): ?>
        <p class="muted"><?php echo pft_icon('eye'); ?> Draft. Only your team can see it.</p>
      <?php elseif($status==='archived'): ?>
        <p class="muted"><?php echo pft_icon('archive'); ?> Archived. Clients can't see it.</p>
      <?php endif; ?>

      <?php if($can_edit&&$status==='draft'): ?>
        <form method="post" class="form tight"><?php echo pft_form('proof_send'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><button class="btn btn-brand btn-block"><?php echo pft_icon('send'); ?> Send v<?php echo (int)$count; ?> to the client</button></form>
      <?php endif; ?>
      <?php if($can_edit): ?>
        <details class="upload-box" <?php if($status==='changes')echo 'open'; ?>><summary class="btn btn-ghost btn-block"><?php echo pft_icon('upload'); ?> Upload version <?php echo $count+1; ?></summary>
          <form method="post" enctype="multipart/form-data" class="form tight"><?php echo pft_form('proof_version'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>">
            <label class="drop" data-drop><input type="file" name="asset" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.mp4"><span><?php echo pft_icon('upload'); ?><b>Choose a file</b><small>Image, PDF or MP4 up to <?php echo PFL_MAX_UPLOAD; ?> MB</small></span></label>
            <label class="field"><span>Or a link</span><input type="url" name="asset_link" placeholder="https://"></label>
            <label class="field"><span>What changed?</span><textarea name="version_note" rows="2"></textarea></label>
            <label class="check"><input type="checkbox" name="send_now" value="1" checked> Send to the client for review</label>
            <button class="btn btn-ink btn-block">Upload</button>
          </form>
        </details>
      <?php endif; ?>
      <dl class="facts">
        <div><dt>Owner</dt><dd><?php echo $assignee?pft_avatar($assignee,'sm').' '.esc_html(pfl_user_name($assignee)):'Unassigned'; ?></dd></div>
        <div><dt>Versions</dt><dd><?php echo (int)$count; ?></dd></div>
        <div><dt>Created</dt><dd><?php echo esc_html(get_the_date('j M Y',$p)); ?></dd></div>
      </dl>
      <?php if(pfl_can('delete_proofs')): ?>
        <div class="danger-row">
          <?php if($status==='archived'): ?>
            <form method="post"><?php echo pft_form('proof_restore'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><button class="link-btn"><?php echo pft_icon('rotate-ccw'); ?> Restore</button></form>
            <form method="post"><?php echo pft_form('proof_delete'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><button class="link-btn danger" data-confirm="Delete this proof, every version and every comment? This can't be undone."><?php echo pft_icon('trash-2'); ?> Delete for good</button></form>
          <?php else: ?>
            <form method="post"><?php echo pft_form('proof_archive'); ?><input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><button class="link-btn" data-confirm="Archive this proof? Clients will no longer see it."><?php echo pft_icon('archive'); ?> Archive</button></form>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <section class="panel thread" id="thread" aria-label="Comments and history">
      <h2 class="h4">Comments and history</h2>
      <ol class="msgs">
        <?php foreach($acts as $a): $pin=$pins[$a->id]??0; ?>
          <?php if($a->kind==='comment'): ?>
            <li class="msg<?php echo $a->internal?' internal':''; ?><?php echo (int)$a->version!==$vn?' other-v':''; ?>" id="c<?php echo (int)$a->id; ?>" <?php if($pin)echo 'data-pin-ref="'.(int)$a->id.'"'; ?>>
              <?php echo pft_avatar((int)$a->user_id,'sm'); ?>
              <div><p class="msg-meta"><b><?php echo esc_html(pfl_user_name((int)$a->user_id)); ?></b><span class="tag-v">v<?php echo (int)$a->version; ?></span><?php if($pin): ?><span class="pin-no"><?php echo (int)$pin; ?></span><?php endif; ?><?php if($a->internal): ?><span class="tag">Internal</span><?php endif; ?><time><?php echo esc_html(pfl_ago((int)$a->created)); ?></time></p><p><?php echo nl2br(esc_html($a->body)); ?></p></div>
            </li>
          <?php else: ?>
            <li class="evt evt-<?php echo esc_attr($a->kind); ?>"><span class="evt-dot"></span><p><b><?php echo esc_html(pfl_user_name((int)$a->user_id)); ?></b> <?php echo esc_html($a->body); ?> <time><?php echo esc_html(pfl_ago((int)$a->created)); ?></time></p></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ol>
      <?php if(pfl_can('comment')&&$status!=='archived'): ?>
        <form method="post" class="form tight comment-form" data-comment-form><?php echo pft_form('proof_comment'); ?>
          <input type="hidden" name="proof_id" value="<?php echo (int)$p->ID; ?>"><input type="hidden" name="version" value="<?php echo (int)$vn; ?>">
          <input type="hidden" name="pin_x" value=""><input type="hidden" name="pin_y" value="">
          <p class="pin-hint" hidden data-pin-hint><?php echo pft_icon('pin'); ?> Pinned to the spot you clicked. <button type="button" class="link-btn" data-unpin>Remove pin</button></p>
          <label class="sr" for="cmt">Comment</label>
          <textarea id="cmt" name="comment" rows="3" placeholder="<?php echo esc_attr($is_img?'Write a comment, or click the image first to pin it':'Write a comment'); ?>" required></textarea>
          <div class="comment-foot"><?php if(!$is_client): ?><label class="check"><input type="checkbox" name="internal" value="1"> Internal note, hidden from the client</label><?php endif; ?><button class="btn btn-ink btn-sm"><?php echo pft_icon('send'); ?> Post</button></div>
        </form>
      <?php endif; ?>
    </section>
  </aside>
</div>
