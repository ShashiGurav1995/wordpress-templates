<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(pkn_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Wattperch moderation','Wattperch'.$badge,'pkn_moderate','plugkin','pkn_moderation_page','dashicons-car',26);
    add_submenu_page('plugkin','Wattperch moderation','Moderation'.$badge,'pkn_moderate','plugkin','pkn_moderation_page');
});

function pkn_admin_button($op,$id,$label,$primary=false,$reason=false){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;gap:6px;margin:0 6px 6px 0">
        <?php wp_nonce_field('pkn_moderate_'.$id)?>
        <input type="hidden" name="action" value="pkn_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>">
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the host will see" style="min-width:220px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function pkn_moderation_page(){
    if(!current_user_can('pkn_moderate'))return;
    $chargers=pkn_posts('charger',['post_status'=>'pending']);
    $reviews=pkn_posts('review',['post_status'=>'pending']);
    $reports=pkn_posts('report',['post_status'=>'pending']);
    ?>
    <div class="wrap">
    <h1>Wattperch moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited listings stay hidden until they’re approved here. Reviews from completed sessions and reports from members also wait in this queue. Approval is an editorial check of the listing. It isn’t an electrical inspection.</p>

    <h2>Chargers waiting for review (<?=count($chargers)?>)</h2>
    <?php if(!$chargers):?><p>No chargers are waiting.</p><?php endif?>
    <?php foreach($chargers as $c):$host=get_userdata($c->post_author);?>
    <div class="card" style="max-width:none">
        <h3><?=esc_html($c->post_title)?></h3>
        <p><strong>Host:</strong> <?=esc_html($host?$host->display_name.' ('.$host->user_email.')':'Unknown')?></p>
        <p><strong>Charger:</strong> <?=esc_html(pkn_meta($c,'level').', '.pkn_meta($c,'kw').' kW, '.implode(', ',(array)pkn_meta($c,'connectors')).', '.pkn_money(pkn_meta($c,'rate')).' per hour')?></p>
        <p><strong>Where:</strong> <?=esc_html(pkn_meta($c,'access').' in '.pkn_meta($c,'area'))?>. <strong>Private address:</strong> <?=esc_html(pkn_meta($c,'address'))?></p>
        <p><strong>Hours:</strong> <?=esc_html(implode(', ',(array)pkn_meta($c,'days')).', '.pkn_hour_label(pkn_meta($c,'open')).' to '.pkn_hour_label(pkn_meta($c,'close')))?></p>
        <p><?=nl2br(esc_html($c->post_content))?></p>
        <?php if(pkn_media($c)):?><p><img src="<?=esc_url(pkn_media($c))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php pkn_admin_button('approve',$c->ID,'Approve and publish',true); pkn_admin_button('reject',$c->ID,'Reject',false,true)?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div class="card" style="max-width:none">
        <p><strong><?=(int)pkn_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php pkn_admin_button('publish_review',$r->ID,'Publish review',true); pkn_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)pkn_meta($r,'reporter'));?>
    <div class="card" style="max-width:none">
        <p><strong><?=esc_html(pkn_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php pkn_admin_button('hide',$r->ID,'Hide listing',true,true); pkn_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=pkn_charger'))?>">All chargers</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=pkn_thread&post_status=private'))?>">Conversations and bookings</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=pkn_review'))?>">All reviews</a> · <a href="<?=esc_url(admin_url('edit.php?post_type=pkn_report'))?>">All reports</a> · <a href="<?=esc_url(admin_url('admin.php?page=plugkin-samples'))?>">Sample listings</a></p>
    </div>
    <?php
}

add_action('admin_post_pkn_moderate',function(){
    $id=(int)($_POST['id']??0);
    if(!current_user_can('pkn_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('pkn_moderate_'.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($charger,$subject,$text){
        pkn_notify((int)$charger->post_author,$subject,$text,pkn_url('account',['tab'=>'chargers']));
    };
    switch($post->post_type.':'.$op){
        case 'pkn_charger:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            pkn_set($id,'approved',1);
            delete_post_meta($id,'_pkn_reject_reason');
            $notify($post,'Your charger is live',$post->post_title.' is now listed on Wattperch.');
            break;
        case 'pkn_charger:reject':
            if(!$reason)wp_die('Add a reason for the host.','Wattperch',['back_link'=>true]);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            pkn_set($id,'reject_reason',$reason);
            pkn_set($id,'approved',0);
            $notify($post,'Your charger needs changes',$reason);
            break;
        case 'pkn_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'pkn_review:delete_review':
            wp_trash_post($id);
            break;
        case 'pkn_report:hide':
            $charger=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the host.','Wattperch',['back_link'=>true]);
            if($charger){
                wp_update_post(['ID'=>$charger->ID,'post_status'=>'draft']);
                pkn_set($charger,'reject_reason',$reason);
                pkn_set($charger,'approved',0);
                $notify($charger,'Your charger was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'pkn_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=plugkin&done=1'));
    exit;
});
