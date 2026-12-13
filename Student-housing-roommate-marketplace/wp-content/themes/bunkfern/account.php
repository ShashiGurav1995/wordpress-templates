<?php
if(!is_user_logged_in()):
    $join=is_page('join');
    $back=absint(bk_arg('back'));
    $host=bk_arg('role')==='host';
    $other=bf_url($join?'login':'join');
    ?>
    <div class="wrap auth-wrap">
    <div class="auth panel stack">
    <?=bk_logo(56)?>
    <h1><?=$join?($host?'List your room on Roomivy':'Create your free account'):'Welcome back'?></h1>
    <?php if($back && bf_verified($back)): ?><p class="muted">Continue to request <b><?=esc_html(get_the_title($back))?></b>.</p><?php endif; ?>
    <?php bk_form($join?'join':'login'); bk_hidden('back',$back);
    if($join): ?>
    <div class="seg role-seg" role="radiogroup" aria-label="Account type">
    <label><input type="radio" name="role" value="student" <?=checked(!$host,true,false)?>><span><?=bk_icon('cap',18)?>I’m looking for a room</span></label>
    <label><input type="radio" name="role" value="host" <?=checked($host,true,false)?>><span><?=bk_icon('home',18)?>I have a room to let</span></label>
    </div>
    <?php bk_input('fullname','Full name','','text','required maxlength="60" autocomplete="name"');
    endif;
    bk_input('email','Email','','email','required autocomplete="email"');
    bk_input('password','Password'.($join?' (at least 10 characters)':''),'','password','required autocomplete="'.($join?'new-password':'current-password').'"'.($join?' minlength="10"':'')); ?>
    <button class="btn wide"><?=$join?'Create account':'Log in'?> <?=bk_icon('arrow')?></button>
    </form>
    <?php if(!$join): ?><a class="under small" href="<?=esc_url(wp_lostpassword_url(bf_url('login')))?>">Forgot your password?</a><?php endif; ?>
    <p class="small"><?=$join?'Already have an account?':'New to Roomivy?'?> <a class="under" href="<?=esc_url($back?add_query_arg('back',$back,$other):$other)?>"><?=$join?'Log in':'Sign up free'?></a></p>
    </div>
    <aside class="auth-side stack">
    <h2><?=$join&&$host?'Why host with Roomivy':'Why students use Roomivy'?></h2>
    <?php foreach($join&&$host?[['verified','Earn a verified badge after a quick manual check'],['users','Choose roommates whose habits fit your home'],['calendar','Set your own viewing days and hours'],['wallet','Free to list. Rent is paid to you directly']]:[['shield','Every host is checked by a moderator'],['sparkle','Vibe match with your future housemates'],['pin','Exact address shared only after acceptance'],['wallet','No student fees, ever']] as [$i,$t]): ?>
    <p class="line"><span class="p-ico small"><?=bk_icon($i,20)?></span><?=esc_html($t)?></p>
    <?php endforeach; ?>
    </aside>
    </div>
    <?php
    return;
endif;

$uid=get_current_user_id();
$is_host=bf_is('host');
$is_student=bf_is('student');
$me=wp_get_current_user();
?>
<div class="wrap account">
<div class="account-head">
<div class="line"><?=bk_avatar($uid,56)?><div><p class="eyebrow"><?=$is_host?'Host dashboard':($is_student?'Student account':'Account')?></p><h1><?=esc_html($me->display_name)?></h1></div></div>
<a class="pill" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a>
</div>
<?php if(!$is_host && !$is_student): ?>
<p class="notice">Use a student or host account to use the marketplace. <a class="under" href="<?=esc_url(admin_url())?>">Go to the WordPress dashboard</a></p>
<?php return; endif;
$threads=bf_threads();
$count=fn($states,$kind='')=>count(array_filter($threads,fn($t)=>in_array($t->state,$states,true) && (!$kind || $t->kind===$kind)));
?>
<div class="kpis">
<?php if($is_host): $own=bf_own_rooms(); ?>
<div><b><?=$count(['requested'])?></b><small>new requests</small></div>
<div><b><?=$count(['accepted'],'viewing')?></b><small>upcoming viewings</small></div>
<div><b><?=count(array_filter($own,fn($r)=>bf_verified($r->ID)))?>/<?=count($own)?></b><small>rooms live</small></div>
<?php $hs=bf_host_score($uid); ?><div><b><?=$hs[1]?number_format($hs[0],1):'New'?></b><small>host rating</small></div>
<?php else: ?>
<div><b><?=$count(['requested'])?></b><small>awaiting reply</small></div>
<div><b><?=$count(['accepted'])?></b><small>accepted</small></div>
<div><b class="saved-total">0</b><small>saved rooms</small></div>
<div><b><?=count(array_filter((array)bf_umeta($uid,'habits')))?></b><small>vibe habits set</small></div>
<?php endif; ?>
</div>

<div class="workspace">
<aside class="stack side">
<details class="panel" <?=bf_umeta($uid,'tagline')?'':'open'?>>
<summary><?=bk_icon('users',19)?><?=$is_host?'Public profile':'Account details'?></summary>
<?php bk_form('profile');
bk_input('fullname','Display name',$me->display_name,'text','required maxlength="60"');
bk_input('tagline',$is_host?'Tagline (e.g. “PhD student at BU”)':'School and program',bf_umeta($uid,'tagline'),'text','maxlength="80"'); ?>
<label class="field"><span><?=$is_host?'About you and your home':'About you'?></span><textarea name="about" rows="4" maxlength="800"><?=esc_textarea(bf_umeta($uid,'about'))?></textarea></label>
<?php bk_checks('habits',$is_host?'Your household habits':'Your habits (used for vibe match)',BF_HABITS,(array)bf_umeta($uid,'habits'));
if($is_host) bk_select('reply','Typical reply time',bk_options(['within an hour','within a few hours','within a day']),bf_umeta($uid,'reply')?:'within a day'); ?>
<button class="btn">Save profile</button>
<?php if($is_host && bk_host_public($uid)): ?><a class="under small" href="<?=bk_host_url($uid)?>">View public host profile</a><?php endif; ?>
</form>
</details>
<?php if($is_host): ?>
<div class="panel stack">
<h2>Your rooms</h2>
<?php foreach($own as $room):
    $state=bf_verified($room->ID)?'Live':($room->post_status==='draft'?'Hidden by moderator':'Awaiting verification'); ?>
    <div class="room-row">
    <img src="<?=bk_img($room->ID)?>" width="72" height="54" alt="">
    <div><b><?=esc_html($room->post_title)?></b><small class="status <?=bf_verified($room->ID)?'ok':'wait'?>"><?=esc_html($state)?><?=bf_taken($room->ID)?' · Reserved':''?></small></div>
    <?php if(bf_verified($room->ID)): ?><a class="icon-btn" href="<?=esc_url(get_permalink($room))?>" aria-label="View listing"><?=bk_icon('arrow',18)?></a><?php endif; ?>
    </div>
    <details><summary class="under small">Edit listing</summary><?php bk_room_form($room); ?></details>
<?php endforeach; ?>
<?php if(count($own)<5): ?>
<details id="list-room" class="add-room" <?=$own?'':'open'?>><summary class="btn ghost"><?=bk_icon('home',18)?>Add a room</summary><?php bk_room_form(); ?></details>
<?php endif; ?>
</div>
<?php else:
$intro=bf_intro($uid);
$iid=$intro->ID??0;
?>
<details class="panel" id="introduce" <?=bk_arg('notice')==='intro'||bk_arg('notice')==='withdrawn'?'open':''?>>
<summary><?=bk_icon('users',20)?>Roommate introduction <?=bk_icon('down',18)?></summary>
<?php if($intro): ?>
<p class="notice soft"><?=match($intro->post_status){'publish'=>'Public in Find roommates','pending'=>'Awaiting review',default=>'Hidden from search'}?></p>
<?php endif; ?>
<?php bk_form('intro'); ?>
<p class="muted small">These details will be public after review. Leave out contact details and your address. Only signed-in students can message you.</p>
<?php
bk_input('nickname','Public name',$intro->post_title??'','text','required maxlength="40"');
bk_select('campus','Campus',bk_options(BF_CAMPUSES),bf_meta($iid,'campus'));
bk_input('budget','Monthly budget ($)',bf_meta($iid,'rent'),'number','required min="200" max="6000"');
bk_checks('habits','Living habits',BF_HABITS,(array)bf_meta($iid,'habits')); ?>
<label class="field">Introduction<textarea name="intro" rows="4" maxlength="500" required><?=esc_textarea($intro->post_content??'')?></textarea></label>
<button class="btn">Submit for review</button>
</form>
<?php if($intro && $intro->post_status!=='draft'): bk_form('withdraw'); ?>
<button class="under">Withdraw introduction</button></form>
<?php endif; ?>
</details>
<div class="panel stack">
<h2>Find your room</h2>
<a class="line" href="<?=bk_link('roommates')?>"><?=bk_icon('users',19)?>Find roommates</a>
<a class="line" href="<?=bk_link('saved')?>"><?=bk_icon('heart',19)?>Saved rooms</a>
<a class="line" href="<?=bk_link('compare')?>"><?=bk_icon('filters',19)?>Compare saved rooms</a>
<a class="line" href="<?=bk_link('room-prices')?>"><?=bk_icon('wallet',19)?>Boston room prices</a>
<a class="btn" href="<?=bk_link()?>#results">Browse rooms <?=bk_icon('arrow')?></a>
</div>
<?php endif; ?>
</aside>

<section class="stack inbox">
<div class="between"><h2>Requests & messages</h2>
<div class="inbox-filter" role="group" aria-label="Filter conversations"><button type="button" aria-pressed="true" data-kind="">All</button><button type="button" aria-pressed="false" data-kind="viewing">Viewings</button><button type="button" aria-pressed="false" data-kind="reserve">Reservations</button><button type="button" aria-pressed="false" data-kind="enquiry">Messages</button></div></div>
<?php if(!$threads): ?>
<div class="empty panel"><?=bk_icon('chat',30)?><p class="muted"><?=$is_host?'Requests from students will appear here once your room is live.':'Your viewing requests, reservations and messages will appear here.'?></p></div>
<?php endif;
$open=absint(bk_arg('thread'));
foreach($threads as $i=>$t):
    $tid=(int)$t->id;
    $other=get_userdata((int)$t->host===$uid?(int)$t->student:(int)$t->host);
    $oname=$other->display_name??'Former member';
    $slot=$t->slot?new DateTimeImmutable($t->slot,wp_timezone()):null;
    $kind=['viewing'=>'Viewing','reserve'=>'Reservation','enquiry'=>'Message'][$t->kind]??'';
    $label=match($t->state){'open'=>'Open','requested'=>'Awaiting host','accepted'=>'Accepted','declined'=>'Declined','cancelled'=>'Cancelled','completed'=>$t->kind==='reserve'?'Moved in':'Completed',default=>ucfirst($t->state)};
    ?>
    <details class="thread panel" id="thread-<?=$tid?>" data-kind="<?=esc_attr($t->kind)?>" <?=($open?$open===$tid:!$i)?'open':''?>>
    <summary>
    <?=bk_avatar((int)$t->host===$uid?(int)$t->student:(int)$t->host,40)?>
    <span class="t-main"><b><?=esc_html($oname)?></b><small class="muted"><?=get_post_type($t->room)==='bf_intro'?'Roommate introduction':esc_html(get_the_title($t->room))?></small></span>
    <span class="t-side"><span class="kind k-<?=esc_attr($t->kind)?>"><?=esc_html($kind)?></span><span class="state s-<?=esc_attr($t->state)?>"><?=esc_html($label)?></span></span>
    </summary>
    <div class="stack t-body">
    <?php if($t->kind!=='enquiry' && $slot): ?>
    <p class="t-info"><?=bk_icon($t->kind==='viewing'?($t->format==='video'?'video':'home'):'key',18)?>
    <?php if($t->kind==='viewing'): ?><?=esc_html(($t->format==='video'?'Video call':'In-person viewing').' · '.wp_date('D j M Y, g:i a',$slot->getTimestamp()))?> Boston time
    <?php else: ?>Move in <?=esc_html(wp_date('D j M Y',$slot->getTimestamp()))?> · <?=(int)$t->months?> month<?=$t->months>1?'s':''?> · <?=bk_money($t->rent)?>/mo · Due at move-in <?=bk_money($t->rent+$t->deposit)?><?php endif; ?>
    </p><?php endif; ?>
    <?php if(bf_meta($t->room,'sample')): ?><small class="muted">Sample host · This inbox is not monitored.</small><?php endif; ?>
    <div class="messages">
    <?php foreach(bf_messages($tid) as $msg): $mine=(int)$msg->sender===$uid; ?>
    <div class="bubble <?=$mine?'mine':''?>"><p><?=nl2br(esc_html($msg->body))?></p><small><?=$mine?'You':esc_html($oname)?> · <?=esc_html(wp_date('M j, g:i a',strtotime(get_gmt_from_date($msg->sent).' UTC')))?></small></div>
    <?php endforeach; ?>
    </div>
    <?php bk_form('reply','reply-form',$tid); ?>
    <label class="sr" for="reply-<?=$tid?>">Reply</label><textarea id="reply-<?=$tid?>" name="message" rows="1" maxlength="1500" required placeholder="Write a message…"></textarea><button class="icon-btn send" aria-label="Send message"><?=bk_icon('arrow',18)?></button>
    </form>
    <?php
    $actions=match($t->state){
        'requested'=>$is_host?['accepted'=>$t->kind==='viewing'?'Accept viewing':'Accept reservation','declined'=>'Decline']:['cancelled'=>'Cancel request'],
        'accepted'=>($is_host?['completed'=>$t->kind==='viewing'?'Mark viewing done':'Mark moved in']:[])+['cancelled'=>'Cancel'],
        default=>[]
    };
    if($t->kind==='enquiry') $actions=[];
    if($actions){
        bk_form('change','line wrap-line',$tid);
        foreach($actions as $val=>$text) echo '<button name="state" value="'.esc_attr($val).'" class="'.($val==='accepted'||$val==='completed'?'btn small':'pill').'">'.esc_html($text).'</button>';
        echo '</form>';
    }
    if($is_host && $t->kind==='reserve' && $t->state==='completed' && $t->reserved){
        bk_form('relist','line',$tid); echo '<button class="pill">Relist this room for new students</button></form>';
    }
    if(!$is_host && $t->state==='completed' && $t->kind!=='enquiry' && !$t->reviewed):
        bk_form('review','stack review-form',$tid); ?>
        <h3>Review your <?=$t->kind==='reserve'?'stay':'viewing'?></h3>
        <div class="grid3"><?php foreach(['stars'=>'Overall','accuracy'=>'Listing accuracy','communication'=>'Host communication'] as $k=>$lab) bk_select($k,$lab,[5=>'5 · Excellent',4=>'4 · Good',3=>'3 · Okay',2=>'2 · Poor',1=>'1 · Bad']); ?></div>
        <?php bk_message('Public review (shown with your display name)'); ?>
        <button class="pill">Submit for moderation</button></form>
    <?php endif; ?>
    </div>
    </details>
<?php endforeach; ?>
</section>
</div>
</div>
<?php
function bk_room_form($room=null){
    $rid=$room->ID??0;
    $v=fn($k,$d='')=>$rid?bf_meta($rid,$k):$d;
    bk_form('room','stack room-form');
    bk_hidden('room',$rid);
    echo '<p class="notice soft small">'.bk_icon('shield',17).'A moderator verifies your identity and right to let before the room goes live. Editing a live room sends it back for review. Only upload photos of the room and shared spaces. Never upload ID documents.</p>';
    bk_input('headline','Listing headline',$room->post_title??'','text','required minlength="8" maxlength="90" placeholder="Sunny private room near BU"');
    echo '<label class="field"><span>Description</span><textarea name="description" rows="5" maxlength="2000" required>'.esc_textarea($room->post_content??'').'</textarea></label>';
    echo '<label class="field"><span>'.($rid?'Replace photos (optional, up to 4)':'Photos (1–4, JPG/PNG/WebP up to 4 MB)').'</span><input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple '.($rid?'':'required').'></label>';
    echo '<div class="grid2">';
    bk_select('area','Neighborhood',bk_options(BF_AREAS),$v('area'));
    bk_select('campus','Nearest campus',bk_options(BF_CAMPUSES),$v('campus'));
    bk_select('type','Room type',bk_options(BF_TYPES),$v('type'));
    bk_select('term','Lease term',bk_options(BF_TERMS),$v('term'));
    bk_input('rent','Monthly rent ($)',$v('rent'),'number','required min="200" max="6000"');
    bk_input('deposit','Deposit ($)',$v('deposit','0'),'number','required min="0" max="12000"');
    bk_input('available','Available from',$v('available',wp_date('Y-m-d',strtotime('+14 days'))),'date','required min="'.esc_attr(wp_date('Y-m-d')).'"');
    bk_input('minutes','Minutes to campus',$v('minutes'),'number','required min="1" max="90"');
    bk_input('housemates','Other housemates',$v('housemates','0'),'number','required min="0" max="8"');
    echo '</div>';
    bk_checks('habits','Household vibe',BF_HABITS,(array)$v('habits',[]));
    bk_checks('perks','Included',BF_PERKS,(array)$v('perks',[]),true);
    echo '<fieldset class="checks"><legend>Viewing days</legend><div>';
    foreach(BF_DAYS as $k=>$day) echo '<label class="tick"><input type="checkbox" name="days[]" value="'.$k.'" '.checked(in_array($k,array_map('intval',(array)$v('days',[])),true),true,false).'><span>'.esc_html($day).'</span></label>';
    echo '</div></fieldset><div class="grid2">';
    $hours=[];
    foreach(range(9,20) as $h) $hours[$h]=gmdate('g:i a',gmmktime($h,0,0,1,1,2000));
    bk_select('start','Earliest viewing',$hours,$v('start',12));
    bk_select('end','Latest viewing',$hours,$v('end',18));
    echo '</div><button class="btn">'.($rid?'Save and resubmit':'Submit for verification').'</button></form>';
}
