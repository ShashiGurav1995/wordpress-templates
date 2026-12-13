<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(bcl_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Benchcall moderation','Benchcall'.$badge,'bcl_moderate','benchcall','bcl_moderation_page','dashicons-admin-tools',26);
    add_submenu_page('benchcall','Benchcall moderation','Moderation'.$badge,'bcl_moderate','benchcall','bcl_moderation_page');
});

function bcl_admin_button($op,$id,$label,$primary=false,$reason=false,$extra=''){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 8px 8px 0">
        <?php wp_nonce_field('bcl_moderate_'.$id)?>
        <input type="hidden" name="action" value="bcl_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>">
        <?=$extra?>
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the technician will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function bcl_moderation_page(){
    if(!current_user_can('bcl_moderate'))return;
    $services=bcl_posts('service',['post_status'=>'pending']);
    $reviews=bcl_posts('review',['post_status'=>'pending']);
    $reports=bcl_posts('report',['post_status'=>'pending']);
    $prices=bcl_category_prices();
    ?>
    <div class="wrap">
    <h1>Benchcall moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited repair listings stay hidden until they’re approved here. Reviews from confirmed repairs and reports from members wait in the same queue. Approval is an editorial check of the listing and the technician’s stated certification. It isn’t a skills test or a background check.</p>

    <h2>Listings waiting for review (<?=count($services)?>)</h2>
    <?php if(!$services):?><p>No listings are waiting.</p><?php endif?>
    <?php foreach($services as $s):
        $tech=get_userdata($s->post_author);$cert=get_user_meta($s->post_author,'bcl_cert',true);$verified=get_user_meta($s->post_author,'bcl_verified',true);
        $median=bcl_median($prices[bcl_meta($s,'category')]??[]);
        $price=(float)bcl_meta($s,'price');?>
    <div class="card" style="max-width:none">
        <h3><?=esc_html($s->post_title)?></h3>
        <p><strong>Technician:</strong> <?=esc_html($tech?$tech->display_name.' ('.$tech->user_email.')':'Unknown')?>. <strong>Stated certification:</strong> <?=esc_html($cert?:'None given')?><?=$verified?' (checked)':''?></p>
        <p><strong>Listing:</strong> <?=esc_html(bcl_meta($s,'category').', '.bcl_money($price).' per device'.((float)bcl_meta($s,'multi_price')?', '.bcl_money(bcl_meta($s,'multi_price')).' from '.BCL_MULTI_FROM.' devices':'').', callout '.bcl_money(bcl_meta($s,'callout')).', up to '.(int)bcl_meta($s,'max_items').' devices, '.(int)bcl_meta($s,'warranty').'-day warranty')?>
        <?php if($median):?><br><em>Live median for this category: <?=esc_html(bcl_money(round($median)))?>. <?=$price<$median*.4||$price>$median*2.5?'This price is far from the median; check it isn’t a typo.':''?></em><?php endif?></p>
        <p><strong>Works:</strong> <?=esc_html(implode(', ',(array)bcl_meta($s,'modes')).'; '.implode(', ',(array)bcl_meta($s,'windows')).' on '.implode(', ',(array)bcl_meta($s,'days')).', '.(int)bcl_meta($s,'lead').' days’ notice. Covers '.implode(', ',(array)bcl_meta($s,'areas')))?></p>
        <p><?=nl2br(esc_html($s->post_content))?></p>
        <p><strong>Repairs covered</strong><br><?=nl2br(esc_html(bcl_meta($s,'fixes')))?></p>
        <?php if(bcl_media($s)):?><p><img src="<?=esc_url(bcl_media($s))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php
        bcl_admin_button('approve',$s->ID,'Approve and publish',true,false,$cert && !$verified?'<label><input type="checkbox" name="verify" value="1"> I checked the technician’s certification</label>':'');
        bcl_admin_button('reject',$s->ID,'Reject',false,true);
        ?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div class="card" style="max-width:none">
        <p><strong><?=(int)bcl_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php bcl_admin_button('publish_review',$r->ID,'Publish review',true); bcl_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)bcl_meta($r,'reporter'));?>
    <div class="card" style="max-width:none">
        <p><strong><?=esc_html(bcl_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php bcl_admin_button('hide',$r->ID,'Hide listing',true,true); bcl_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=bcl_service'))?>">All listings</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=bcl_job&post_status=private'))?>">Jobs and messages</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=bcl_review'))?>">All reviews</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=bcl_report'))?>">All reports</a> · <a href="<?=esc_url(admin_url('admin.php?page=benchcall-samples'))?>">Sample listings</a></p>
    </div>
    <?php
}

add_action('admin_post_bcl_moderate',function(){
    $id=(int)($_POST['id']??0);
    if(!current_user_can('bcl_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('bcl_moderate_'.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($svc,$subject,$text){
        bcl_notify((int)$svc->post_author,$subject,$text,bcl_url('account',['tab'=>'listings']));
    };
    switch($post->post_type.':'.$op){
        case 'bcl_service:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            bcl_set($id,'approved',1);
            delete_post_meta($id,'_bcl_reject_reason');
            if(!empty($_POST['verify']))update_user_meta((int)$post->post_author,'bcl_verified',1);
            $notify($post,'Your listing is live',$post->post_title.' is now listed on Benchcall.');
            break;
        case 'bcl_service:reject':
            if(!$reason)wp_die('Add a reason for the technician.','Benchcall',['back_link'=>true]);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            bcl_set($id,'reject_reason',$reason);
            bcl_set($id,'approved',0);
            $notify($post,'Your listing needs changes',$reason);
            break;
        case 'bcl_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'bcl_review:delete_review':
            wp_trash_post($id);
            break;
        case 'bcl_report:hide':
            $svc=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the technician.','Benchcall',['back_link'=>true]);
            if($svc){
                wp_update_post(['ID'=>$svc->ID,'post_status'=>'draft']);
                bcl_set($svc,'reject_reason',$reason);
                bcl_set($svc,'approved',0);
                $notify($svc,'Your listing was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'bcl_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=benchcall&done=1'));
    exit;
});

// A technician column on the Users screen.
add_filter('manage_users_columns',fn($c)=>$c+['bcl_tech'=>'Benchcall technician']);
add_filter('manage_users_custom_column',function($out,$col,$uid){
    if($col!=='bcl_tech' || !bcl_is_tech($uid))return $out;
    return esc_html(count(bcl_tech_services($uid,'publish')).' live listing(s)'.(get_user_meta($uid,'bcl_verified',true)?', certification checked':''));
},10,3);
