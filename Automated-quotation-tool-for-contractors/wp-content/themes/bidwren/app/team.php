<?php defined('ABSPATH') || exit;
$manage=bw_can('team.manage');
$members=bw_members($org);
$invites=bw_pending_invites($org);
$seats=bw_limit($org,'seats');$used=bw_seats_used($org);
$i_am_owner=bw_role()==='owner';
?>
<div class="team-grid">
    <div>
        <section class="panel flush">
            <h2 class="pad-h">People <span class="meter-text"><?=(int)$used?> of <?=(int)$seats?> seats used</span></h2>
            <div class="meter" style="--fill:<?=min(100,round($used/$seats*100))?>%"><i></i></div>
            <?php foreach(['member_role','member_remove','invite_revoke'] as $a)bwt_error($a)?>
            <ul class="people">
            <?php foreach($members as $m): $role=bw_role($m->ID); $locked=!$manage || ($role==='owner' && !$i_am_owner);?>
                <li>
                    <?=bwt_avatar($m->display_name,$m->ID,38)?>
                    <span class="person"><b><?=esc_html($m->display_name)?><?=$m->ID===$uid?' <em>You</em>':''?></b><?=esc_html(str_ends_with($m->user_email,'.invalid')?'Sample account':$m->user_email)?></span>
                    <?php if($locked || $m->ID===$uid):?>
                        <span class="role-chip r-<?=esc_attr($role)?>"><?=esc_html(BW_ROLES[$role][0])?></span>
                    <?php else:?>
                        <form method="post" class="role-form" data-autosubmit>
                            <?php bwt_nonce('member_role')?>
                            <input type="hidden" name="member" value="<?=$m->ID?>">
                            <label><span class="sr">Role for <?=esc_html($m->display_name)?></span>
                                <select name="member_role"><?php foreach(BW_ROLES as $k=>$r): if($k==='owner' && !$i_am_owner)continue;?><option value="<?=esc_attr($k)?>" <?=selected($role,$k,false)?>><?=esc_html($r[0])?></option><?php endforeach?></select>
                            </label>
                            <noscript><button class="btn ghost" type="submit">Save</button></noscript>
                        </form>
                        <form method="post" data-confirm="Remove <?=esc_attr($m->display_name)?> from the workspace? Their quotes stay.">
                            <?php bwt_nonce('member_remove')?><input type="hidden" name="member" value="<?=$m->ID?>">
                            <button class="icon-btn danger" type="submit" title="Remove"><?=bwt_icon('trash-2',17)?><span class="sr">Remove <?=esc_html($m->display_name)?></span></button>
                        </form>
                    <?php endif?>
                </li>
            <?php endforeach?>
            <?php foreach($invites as $token=>$inv):?>
                <li class="pending">
                    <span class="avatar ghost" style="--s:38px" aria-hidden="true"><?=bwt_icon('mail',17)?></span>
                    <span class="person"><b><?=esc_html($inv['email'])?></b>Invited as <?=esc_html(BW_ROLES[$inv['role']][0])?>, <?=esc_html(bw_ago($inv['date']))?></span>
                    <?php if($manage):?>
                    <span class="copy-row small"><input readonly value="<?=esc_attr(bw_url('signup',['invite'=>$token]))?>" data-copy-src aria-label="Invite link"><button class="btn ghost" type="button" data-copy><?=bwt_icon('copy',16)?><span>Copy link</span></button></span>
                    <form method="post"><?php bwt_nonce('invite_revoke')?><input type="hidden" name="invite" value="<?=esc_attr($token)?>"><button class="btn link danger" type="submit">Revoke</button></form>
                    <?php endif?>
                </li>
            <?php endforeach?>
            </ul>
        </section>
        <?php if($manage):?>
        <section class="panel">
            <h2>Invite someone</h2>
            <?php if($used>=$seats):?>
                <p class="callout warn"><?=bwt_icon('users',19)?><span>All <?=(int)$seats?> seat<?=$seats>1?'s are':' is'?> in use. <a href="<?=esc_url(bw_app_url('billing'))?>">Upgrade your plan</a> to add people.</span></p>
            <?php else:?>
            <form method="post" class="invite-form">
                <?php bwt_nonce('invite'); bwt_error('invite')?>
                <label class="field"><span>Email</span><input type="email" name="invite_email" required value="<?=esc_attr(bw_old('invite_email'))?>"></label>
                <label class="field"><span>Role</span><select name="invite_role"><?php foreach(BW_ROLES as $k=>$r): if($k==='owner' && !$i_am_owner)continue;?><option value="<?=esc_attr($k)?>" <?=selected(bw_old('invite_role','estimator'),$k,false)?>><?=esc_html($r[0])?></option><?php endforeach?></select></label>
                <button class="btn primary" type="submit"><?=bwt_icon('user-plus',18)?>Send invite</button>
            </form>
            <?php endif?>
        </section>
        <?php endif?>
    </div>
    <section class="panel flush">
        <h2 class="pad-h">What each role can do</h2>
        <div class="table-scroll">
        <table class="data perm">
            <thead><tr><th scope="col">Permission</th><?php foreach(BW_ROLES as $r):?><th scope="col"><?=esc_html($r[0])?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(BW_PERMISSIONS as $perm=>$label):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach(BW_ROLES as $r):?><td><?=in_array($perm,$r[2],true)?'<span class="yes">'.bwt_icon('check',17,'Yes').'</span>':'<span class="nil" aria-label="No">&ndash;</span>'?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
        </div>
        <ul class="role-notes">
            <?php foreach(BW_ROLES as $k=>$r):?><li><span class="role-chip r-<?=esc_attr($k)?>"><?=esc_html($r[0])?></span><?=esc_html($r[1])?></li><?php endforeach?>
        </ul>
    </section>
</div>
