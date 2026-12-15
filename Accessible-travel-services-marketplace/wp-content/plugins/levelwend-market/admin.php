<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(lvw_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Levelwend moderation','Levelwend'.$badge,'lvw_moderate','levelwend','lvw_moderation_page','dashicons-location-alt',26);
    add_submenu_page('levelwend','Levelwend moderation','Moderation'.$badge,'lvw_moderate','levelwend','lvw_moderation_page');
    add_submenu_page('levelwend','Sample data','Sample data','manage_options','levelwend-samples','lvw_samples_page');
});

function lvw_admin_button($op,$id,$label,$primary=false,$reason=false,$target='post'){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;gap:6px;margin:0 6px 6px 0">
        <?php wp_nonce_field('lvw_moderate_'.$target.$id)?>
        <input type="hidden" name="action" value="lvw_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>"><input type="hidden" name="target" value="<?=esc_attr($target)?>">
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the member will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}
function lvw_admin_access($p){
    $rows=[];
    if((int)lvw_meta($p,'door_cm'))$rows[]='narrowest door '.(int)lvw_meta($p,'door_cm').' cm';
    if(lvw_meta($p,'steps')!=='')$rows[]=(int)lvw_meta($p,'steps')?(int)lvw_meta($p,'steps').' steps':'no steps';
    if((int)lvw_meta($p,'bed_cm'))$rows[]='bed height '.(int)lvw_meta($p,'bed_cm').' cm';
    if((int)lvw_meta($p,'chair_kg'))$rows[]='ramp or lift limit '.(int)lvw_meta($p,'chair_kg').' kg';
    echo '<p><strong>Measured:</strong> '.esc_html(implode(', ',$rows)?:'nothing measurable').'. <strong>Features:</strong> '.esc_html(implode(', ',array_map(fn($f)=>LVW_FEATURES[$f][0],lvw_features($p)))?:'none').'</p>';
    if(lvw_meta($p,'terrain'))echo '<p><strong>Surface:</strong> '.esc_html(lvw_meta($p,'terrain')).'</p>';
    echo '<p><strong>Access statement:</strong> '.nl2br(esc_html(lvw_meta($p,'statement'))).'</p>';
    if(lvw_meta($p,'limits'))echo '<p><strong>May not suit:</strong> '.nl2br(esc_html(lvw_meta($p,'limits'))).'</p>';
}

function lvw_moderation_page(){
    if(!current_user_can('lvw_moderate'))return;
    $services=lvw_posts('service',['post_status'=>'pending']);
    $unchecked=array_values(array_filter(lvw_live(),fn($p)=>!lvw_meta($p,'access_checked')));
    $providers=lvw_unchecked_providers();
    $reviews=lvw_posts('review',['post_status'=>'pending']);
    $reports=lvw_posts('report',['post_status'=>'pending']);
    $card='class="card" style="max-width:none"';
    ?>
    <div class="wrap">
    <h1>Levelwend moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited services stay hidden until they’re approved here. Approve with <b>access checked</b> only after you’ve confirmed the measurements and features with the provider, for example from photos of a tape measure in each doorway or a video call. Travellers see that badge and rely on it.</p>

    <h2>Services waiting for review (<?=count($services)?>)</h2>
    <?php if(!$services):?><p>No services are waiting.</p><?php endif?>
    <?php foreach($services as $p):$u=get_userdata($p->post_author);[$min,$max]=lvw_qty_range($p);?>
    <div <?=$card?>>
        <h3><?=esc_html($p->post_title)?> <small>(<?=esc_html(lvw_cat($p)[0].', '.lvw_place($p))?>)</small></h3>
        <p><strong>Provider:</strong> <?=esc_html($u?lvw_business($u->ID).', '.$u->display_name.' ('.$u->user_email.')':'Unknown')?><?=$u && lvw_verified($u->ID)?' (credentials checked)':' (credentials not checked yet)'?></p>
        <p><strong>Price:</strong> <?=esc_html(lvw_money(lvw_meta($p,'price')).' per '.lvw_unit_word(lvw_unit($p)).', '.lvw_meta($p,'cap').' '.LVW_UNITS[lvw_unit($p)][3].', open '.implode(', ',(array)lvw_meta($p,'days')))?><?=lvw_unit($p)==='person'?esc_html(', starts '.lvw_hour_label(lvw_meta($p,'start')).' for '.lvw_meta($p,'duration').' minutes'):''?></p>
        <?php lvw_admin_access($p)?>
        <?php if(lvw_meta($p,'meeting')):?><p><strong>Private meeting point:</strong> <?=esc_html(lvw_meta($p,'meeting'))?></p><?php endif?>
        <p><?=nl2br(esc_html($p->post_content))?></p>
        <?php if(lvw_media($p)):?><p><img src="<?=esc_url(lvw_media($p))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php lvw_admin_button('approve_checked',$p->ID,'Approve, access checked',true); lvw_admin_button('approve',$p->ID,'Approve without access check'); lvw_admin_button('reject',$p->ID,'Return to provider',false,true)?>
    </div>
    <?php endforeach?>

    <h2>Live services without an access check (<?=count($unchecked)?>)</h2>
    <?php if(!$unchecked):?><p>Every live service has checked access details.</p><?php endif?>
    <?php foreach($unchecked as $p):?>
    <div <?=$card?>>
        <p><a href="<?=esc_url(get_permalink($p))?>"><strong><?=esc_html($p->post_title)?></strong></a> from <?=esc_html(lvw_business((int)$p->post_author))?></p>
        <?php lvw_admin_access($p)?>
        <?php lvw_admin_button('access_ok',$p->ID,'Mark access checked',true)?>
    </div>
    <?php endforeach?>

    <h2>Provider credentials to check (<?=count($providers)?>)</h2>
    <?php if(!$providers):?><p>Every provider with a service has checked credentials.</p><?php endif?>
    <?php foreach($providers as $u):?>
    <div <?=$card?>>
        <p><strong><?=esc_html(lvw_business($u->ID))?></strong>, <?=esc_html($u->display_name.' in '.(LVW_PLACES[lvw_umeta($u->ID,'base')][0]??''))?> (<?=esc_html($u->user_email)?>)</p>
        <ul style="list-style:disc;margin-left:20px"><?php foreach((array)lvw_umeta($u->ID,'creds') as $key=>$ref):?><li><?=esc_html((LVW_CREDS[$key][0]??$key).': ')?><b><?=esc_html($ref)?></b></li><?php endforeach?></ul>
        <?php lvw_admin_button('verify',$u->ID,'Mark credentials checked',true,false,'user'); lvw_admin_button('unverify',$u->ID,'Ask for a correction',false,true,'user')?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div <?=$card?>>
        <p><strong><?=(int)lvw_meta($r,'stars')?> of 5 stars</strong>, access details <?=esc_html(strtolower(LVW_ACCURACY[lvw_meta($r,'accuracy')]??'not rated'))?>, from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php lvw_admin_button('publish_review',$r->ID,'Publish review',true); lvw_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)lvw_meta($r,'reporter'));?>
    <div <?=$card?>>
        <p><strong><?=esc_html(lvw_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php lvw_admin_button('hide',$r->ID,'Hide service',true,true); lvw_admin_button('uncheck',$r->ID,'Remove access badge'); lvw_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=lvw_service'))?>">All services</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lvw_thread&post_status=private'))?>">Bookings and questions</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lvw_review'))?>">All reviews</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lvw_report'))?>">All reports</a><?php if(current_user_can('manage_options')):?> | <a href="<?=esc_url(admin_url('admin.php?page=levelwend-samples'))?>">Sample data</a><?php endif?></p>
    </div>
    <?php
}

add_action('admin_post_lvw_moderate',function(){
    $id=(int)($_POST['id']??0);
    $target=($_POST['target']??'')==='user'?'user':'post';
    if(!current_user_can('lvw_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('lvw_moderate_'.$target.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $back=['back_link'=>true];
    $done=fn()=>wp_safe_redirect(admin_url('admin.php?page=levelwend&done=1'));
    if($target==='user'){
        $u=get_userdata($id);
        if(!$u)wp_die('That member no longer exists.');
        $url=lvw_url('account',['tab'=>'profile']);
        if($op==='verify'){
            update_user_meta($id,'lvw_verified',1);
            delete_user_meta($id,'lvw_creds_note');
            lvw_notify($id,'Your credentials are checked','Your services now show “Credentials checked”.',$url);
        }elseif($op==='unverify'){
            if(!$reason)wp_die('Add a reason for the provider.','Levelwend',$back);
            delete_user_meta($id,'lvw_verified');
            update_user_meta($id,'lvw_creds_note',$reason);
            lvw_notify($id,'Please check your credentials',$reason,$url);
        }else wp_die('That action isn’t available.');
        $done();
        exit;
    }
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($item,$subject,$text){
        lvw_notify((int)$item->post_author,$subject,$text,lvw_url('account',['tab'=>'services']));
    };
    switch($post->post_type.':'.$op){
        case 'lvw_service:approve_checked':
            lvw_set($id,'access_checked',wp_date('Y-m-d'));
            // fall through
        case 'lvw_service:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            lvw_set($id,'approved',1);
            delete_post_meta($id,'_lvw_reject_reason');
            $notify($post,'Your service is live',$post->post_title.' is now on Levelwend.');
            break;
        case 'lvw_service:access_ok':
            lvw_set($id,'access_checked',wp_date('Y-m-d'));
            break;
        case 'lvw_service:reject':
            if(!$reason)wp_die('Add a reason for the provider.','Levelwend',$back);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            lvw_set($id,'reject_reason',$reason);
            lvw_set($id,'approved',0);
            $notify($post,'Your service needs changes',$reason);
            break;
        case 'lvw_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'lvw_review:delete_review':
            wp_trash_post($id);
            break;
        case 'lvw_report:hide':
            $item=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the provider.','Levelwend',$back);
            if($item){
                wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']);
                lvw_set($item,'reject_reason',$reason);
                lvw_set($item,'approved',0);
                $notify($item,'Your service was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'lvw_report:uncheck':
            delete_post_meta($post->post_parent,'_lvw_access_checked');
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'lvw_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    $done();
    exit;
});

function lvw_samples_page(){
    if(!current_user_can('manage_options'))return;
    $has=(bool)lvw_posts('service',['post_status'=>'any','meta_key'=>'_lvw_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    ?>
    <div class="wrap"><h1>Levelwend sample data</h1>
    <?php if(isset($_GET['error'])):?><div class="notice notice-error"><p><?=esc_html(sanitize_text_field(wp_unslash($_GET['error'])))?></p></div><?php endif?>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Done.</p></div><?php endif?>
    <p>Sample data adds 15 fictional providers and 17 services across eight UK destinations, with illustrative ratings and reviews. Use it on a test site only. Sample services are left out of the sitemap and structured data, and are marked noindex.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('lvw_samples')?>
        <input type="hidden" name="action" value="lvw_samples">
        <?php if($has):?><button class="button" name="op" value="remove">Remove sample data</button>
        <?php else:?><button class="button button-primary" name="op" value="install">Load sample data</button><?php endif?>
    </form></div>
    <?php
}
add_action('admin_post_lvw_samples',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('lvw_samples');
    try{
        ($_POST['op']??'')==='remove'?lvw_demo_remove():lvw_demo_install();
        wp_safe_redirect(admin_url('admin.php?page=levelwend-samples&done=1'));
    }catch(RuntimeException $e){
        wp_safe_redirect(admin_url('admin.php?page=levelwend-samples&error='.rawurlencode($e->getMessage())));
    }
    exit;
});
