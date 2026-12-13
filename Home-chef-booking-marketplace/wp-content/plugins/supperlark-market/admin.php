<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(slk_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Supperlark moderation','Supperlark'.$badge,'slk_moderate','supperlark','slk_moderation_page','dashicons-food',26);
    add_submenu_page('supperlark','Supperlark moderation','Moderation'.$badge,'slk_moderate','supperlark','slk_moderation_page');
});

function slk_admin_button($op,$id,$label,$primary=false,$reason=false,$extra=''){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 8px 8px 0">
        <?php wp_nonce_field('slk_moderate_'.$id)?>
        <input type="hidden" name="action" value="slk_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>">
        <?=$extra?>
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the chef will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function slk_moderation_page(){
    if(!current_user_can('slk_moderate'))return;
    $menus=slk_posts('menu',['post_status'=>'pending']);
    $reviews=slk_posts('review',['post_status'=>'pending']);
    $reports=slk_posts('report',['post_status'=>'pending']);
    ?>
    <div class="wrap">
    <h1>Supperlark moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited menus stay hidden until they’re approved here. Reviews from served meals and reports from members wait in the same queue. Approval is an editorial check of the menu and the chef’s stated certificate. It isn’t a kitchen inspection.</p>

    <h2>Menus waiting for review (<?=count($menus)?>)</h2>
    <?php if(!$menus):?><p>No menus are waiting.</p><?php endif?>
    <?php foreach($menus as $m):$chef=get_userdata($m->post_author);$cert=get_user_meta($m->post_author,'slk_cert',true);$verified=get_user_meta($m->post_author,'slk_verified',true);?>
    <div class="card" style="max-width:none">
        <h3><?=esc_html($m->post_title)?></h3>
        <p><strong>Chef:</strong> <?=esc_html($chef?$chef->display_name.' ('.$chef->user_email.')':'Unknown')?>. <strong>Stated certificate:</strong> <?=esc_html($cert?:'None given')?><?=$verified?' (checked)':''?></p>
        <p><strong>Menu:</strong> <?=esc_html(slk_meta($m,'format').', '.slk_meta($m,'cuisine').', '.(int)slk_meta($m,'courses').' courses, '.slk_money(slk_meta($m,'price')).' per guest'.((float)slk_meta($m,'group_price')?', '.slk_money(slk_meta($m,'group_price')).' from '.SLK_GROUP_FROM.' guests':'').', '.(int)slk_meta($m,'min_guests').'–'.(int)slk_meta($m,'max_guests').' guests')?></p>
        <p><strong>Cooks:</strong> <?=esc_html(implode(', ',(array)slk_meta($m,'services')).' on '.implode(', ',(array)slk_meta($m,'days')).', '.(int)slk_meta($m,'lead').' days’ notice. Travels to '.implode(', ',(array)slk_meta($m,'areas')))?></p>
        <p><?=nl2br(esc_html($m->post_content))?></p>
        <p><strong>Courses</strong><br><?=nl2br(esc_html(slk_meta($m,'dishes')))?></p>
        <?php if(slk_media($m)):?><p><img src="<?=esc_url(slk_media($m))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php
        slk_admin_button('approve',$m->ID,'Approve and publish',true,false,$cert && !$verified?'<label><input type="checkbox" name="verify" value="1"> I checked the chef’s certificate</label>':'');
        slk_admin_button('reject',$m->ID,'Reject',false,true);
        ?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div class="card" style="max-width:none">
        <p><strong><?=(int)slk_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php slk_admin_button('publish_review',$r->ID,'Publish review',true); slk_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)slk_meta($r,'reporter'));?>
    <div class="card" style="max-width:none">
        <p><strong><?=esc_html(slk_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php slk_admin_button('hide',$r->ID,'Hide menu',true,true); slk_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=slk_menu'))?>">All menus</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=slk_thread&post_status=private'))?>">Bookings and messages</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=slk_review'))?>">All reviews</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=slk_report'))?>">All reports</a> · <a href="<?=esc_url(admin_url('admin.php?page=supperlark-samples'))?>">Sample menus</a></p>
    </div>
    <?php
}

add_action('admin_post_slk_moderate',function(){
    $id=(int)($_POST['id']??0);
    if(!current_user_can('slk_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('slk_moderate_'.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($menu,$subject,$text){
        slk_notify((int)$menu->post_author,$subject,$text,slk_url('account',['tab'=>'menus']));
    };
    switch($post->post_type.':'.$op){
        case 'slk_menu:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            slk_set($id,'approved',1);
            delete_post_meta($id,'_slk_reject_reason');
            if(!empty($_POST['verify']))update_user_meta((int)$post->post_author,'slk_verified',1);
            $notify($post,'Your menu is live',$post->post_title.' is now listed on Supperlark.');
            break;
        case 'slk_menu:reject':
            if(!$reason)wp_die('Add a reason for the chef.','Supperlark',['back_link'=>true]);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            slk_set($id,'reject_reason',$reason);
            slk_set($id,'approved',0);
            $notify($post,'Your menu needs changes',$reason);
            break;
        case 'slk_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'slk_review:delete_review':
            wp_trash_post($id);
            break;
        case 'slk_report:hide':
            $menu=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the chef.','Supperlark',['back_link'=>true]);
            if($menu){
                wp_update_post(['ID'=>$menu->ID,'post_status'=>'draft']);
                slk_set($menu,'reject_reason',$reason);
                slk_set($menu,'approved',0);
                $notify($menu,'Your menu was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'slk_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=supperlark&done=1'));
    exit;
});

// A Verified badge column on the Users screen for chefs.
add_filter('manage_users_columns',fn($c)=>$c+['slk_chef'=>'Supperlark chef']);
add_filter('manage_users_custom_column',function($out,$col,$uid){
    if($col!=='slk_chef' || !slk_is_chef($uid))return $out;
    return esc_html(count(slk_chef_menus($uid,'publish')).' live menu(s)'.(get_user_meta($uid,'slk_verified',true)?', certificate checked':''));
},10,3);
