<?php
defined('ABSPATH') || exit;
if(!$user): ?>
    <div class="wrap inner empty"><h2>Join Riffloft</h2><p>Sign up or log in to manage your spaces and bookings.</p><?php riff_auth_button('Sign up','signup','btn',$view==='list'?'host':'guest'); ?></div>
<?php return; endif;
if($view==='list'):
    if(!rl_host()): ?>
        <div class="wrap inner empty"><h2>Become a studio host</h2><p>List your spaces and manage requests with your current account.</p>
        <?php riff_post('become_host',[],''); ?><button class="btn">Enable hosting</button></form></div>
    <?php return; endif;
    $id=absint(rl_field('space'));
    if($id && (get_post_type($id)!=='rl_space' || (int)get_post_field('post_author',$id)!==$user)) rl_error('You cannot edit this space.');
    $d=rl_data($id);
?>
<section class="wrap inner narrow">
    <a class="back" href="<?= esc_url($member) ?>"><?= riff_icon('left',16) ?> Dashboard</a>
    <h1><?= $id?'Edit listing':'List your space' ?></h1>
    <p>All new and edited listings stay private until approved. Rates are in USD and times are in <?= esc_html(wp_timezone_string()) ?>.</p>
    <?php riff_post('listing',['space'=>$id],'stack box'); ?>
        <label>Space name<input name="title" maxlength="85" required value="<?= $id?esc_attr(get_the_title($id)):'' ?>"></label>
        <label>Space type<select name="type" required><?php foreach(RL_TYPES as $t): ?><option <?= selected($d['type'],$t,false) ?>><?= $t ?></option><?php endforeach; ?></select></label>
        <div class="pair">
            <label>Neighborhood<input name="area" required maxlength="70" value="<?= esc_attr($d['area']) ?>"></label>
            <label>City or borough<input name="city" required maxlength="70" value="<?= esc_attr($d['city']) ?>"></label>
        </div>
        <label>About the space<textarea rows="4" name="about" maxlength="4500" required><?= $id?esc_textarea(get_post_field('post_content',$id)):'' ?></textarea></label>
        <div class="pair">
            <label>Price per hour ($)<input type="number" name="rate" min="1" max="10000" value="<?= $d['rate']?:'' ?>" required></label>
            <label>Maximum guests<input type="number" min="1" max="500" name="guests" value="<?= (int)$d['guests'] ?>" required></label>
            <?php foreach(['open'=>'Opens daily','close'=>'Closes daily'] as $k=>$label): ?>
                <label><?= $label ?><select name="<?= $k ?>"><?php for($i=$k==='open'?0:1;$i<=($k==='open'?23:24);$i++): ?><option value="<?= $i ?>" <?= selected($i,$d[$k],false) ?>><?= riff_time($i) ?></option><?php endfor; ?></select></label>
            <?php endforeach; ?>
        </div>
        <label>Equipment<input name="gear" maxlength="400" value="<?= esc_attr($d['gear']) ?>" placeholder="Mixing console, amps, instruments…"></label>
        <strong>Amenities</strong>
        <div class="checks"><?php foreach(RL_FEATURES as $v): ?><label><input type="checkbox" name="features[]" value="<?= esc_attr($v) ?>" <?= checked(in_array($v,$d['features']),true,false) ?>> <?= esc_html($v) ?></label><?php endforeach; ?></div>
        <label>Cover photo (JPG, PNG or WebP, up to 5 MB)<?= $id?' · Leave blank to keep current photo':'' ?><input type="file" name="photo" accept="image/jpeg,image/webp,image/png" <?= $id?'':'required' ?>></label>
        <button class="btn">Submit for review</button>
    </form>
</section>
<?php return; endif;
$admin=current_user_can('manage_options');
$threads=rl_threads($admin?0:$user);
$selected=absint(rl_field('thread')) ?: ($threads[0]->ID??0);
$my=wp_get_current_user();
?>
<section class="wrap inner">
    <div class="row"><h1>Dashboard</h1><button class="btn outline" data-open="profile">Edit profile</button></div>
    <p>Signed in as <?= esc_html($my->display_name) ?> <?= $admin?' · <a class="link" href="'.esc_url(admin_url('edit.php?post_type=rl_space&page=riffloft')).'">Moderation</a>':'' ?></p>
    <h2 class="block-title">Messages & bookings</h2>
    <?php if(!$threads): ?>
        <div class="empty"><h3>Your inbox is empty</h3><p>Booking requests and conversations will appear here.</p><a class="btn outline" href="<?= esc_url(rl_url()) ?>#spaces">Explore spaces</a></div>
    <?php else: ?>
    <div class="inbox">
        <div class="threads">
            <?php foreach($threads as $t):
                $r=rl_reservation($t->ID);
                $other=rl_party($t->ID,'guest')===$user?'host':'guest';
                if($selected===$t->ID) $thread=$t; ?>
                <a class="<?= $selected===$t->ID?'chosen':'' ?>" href="<?= esc_url(rl_url(['view'=>'dashboard','thread'=>$t->ID])) ?>#chat">
                    <b><?= esc_html($t->post_title) ?></b><br>
                    <?= esc_html(riff_host_name(rl_party($t->ID,$other))) ?><br>
                    <small><?= esc_html($r?$r['date'].' · '.$r['state']:'Enquiry') ?></small>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="box" id="chat">
            <?php if(isset($thread)):
                $id=$thread->ID;
                $r=rl_reservation($id);
                $is_guest=rl_party($id,'guest')===$user;
                $args=['thread'=>$id]; ?>
                <h3><?= esc_html($thread->post_title) ?></h3>
                <?php if($r): ?>
                <p><b><?= esc_html($r['state']) ?></b> · <?= esc_html($r['date'].' · '.riff_time($r['hour']).' – '.riff_time($r['hour']+$r['duration']).' · '.$r['guests'].($r['guests']===1?' guest':' guests').' · $'.$r['total']) ?></p>
                <div class="choices">
                    <?php if(!$is_guest && $r['state']==='Requested'):
                        foreach(['accept'=>'Accept','decline'=>'Decline'] as $task=>$label):
                            riff_post($task,$args,''); ?><button class="btn <?= $task==='decline'?'outline':'' ?>"><?= $label ?></button></form>
                        <?php endforeach;
                    endif;
                    if(in_array($r['state'],['Requested','Confirmed']) && ($is_guest || $r['state']==='Confirmed') && rl_day($r['date'])->setTime($r['hour'],0)>current_datetime()):
                        riff_post('cancel',$args,'confirm'); ?><button class="link">Cancel <?= $r['state']==='Requested'?'request':'booking' ?></button></form>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php foreach(get_post_meta($id,'_line',false) as [$sender,$stamp,$line]): ?>
                    <div class="bubble <?= $sender===$user?'mine':'' ?>">
                        <small><?= esc_html(($sender===$user?'You':riff_host_name($sender)).' · '.wp_date('M j, g:i a',$stamp)) ?></small>
                        <p><?= esc_html($line) ?></p>
                    </div>
                <?php endforeach; ?>
                <?php riff_post('reply',$args); ?>
                    <label>Message<textarea rows="2" name="message" required maxlength="1500" placeholder="Write a reply…"></textarea></label>
                    <button class="btn">Send message</button>
                </form>
                <?php if($is_guest && $r && $r['state']==='Confirmed' && rl_ended($r) && !get_post_meta($id,'_reviewed',true)):
                    riff_post('review',$args); ?>
                    <h3>Rate your session</h3>
                    <label>Rating<select name="stars"><?php for($i=5;$i>0;$i--): ?><option value="<?= $i ?>"><?= $i ?> / 5</option><?php endfor; ?></select></label>
                    <label>Review<textarea name="message" maxlength="1200" rows="3" required></textarea></label>
                    <button class="btn">Submit review</button>
                </form>
                <?php endif; ?>
            <?php else: ?>Select a conversation.<?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="row block-title"><h2>Your spaces</h2><a class="btn" href="<?= esc_url($list) ?>"><?= riff_icon('plus',18) ?> List your space</a></div>
    <?php foreach(rl_spaces($user,true) as $p): ?>
        <div class="listing row">
            <img src="<?= esc_url(rl_image($p->ID)) ?>" alt="">
            <div><h3><?= esc_html($p->post_title) ?></h3><?= esc_html(['publish'=>'Published','pending'=>'Awaiting review','draft'=>'Draft'][$p->post_status]) ?></div>
            <?php if($p->post_status==='publish'): ?><a class="link" href="<?= esc_url(get_permalink($p)) ?>">View</a><?php endif; ?>
            <a class="link" href="<?= esc_url(rl_url(['view'=>'list','space'=>$p->ID])) ?>">Edit</a>
        </div>
    <?php endforeach; ?>
</section>
<dialog id="profile" aria-labelledby="profileTitle">
    <button class="x" data-close aria-label="Close"><?= riff_icon('close') ?></button><h2 id="profileTitle">Edit profile</h2>
    <?php riff_post('profile'); ?>
        <label>Display name<input name="full_name" required maxlength="70" value="<?= esc_attr($my->display_name) ?>"></label>
        <label>About you<textarea name="bio" maxlength="800" rows="4"><?= esc_textarea($my->description) ?></textarea></label>
        <button class="btn">Save changes</button>
    </form>
</dialog>