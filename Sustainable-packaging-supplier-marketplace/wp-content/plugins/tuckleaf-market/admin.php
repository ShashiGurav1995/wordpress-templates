<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(tkl_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Tuckleaf moderation','Tuckleaf'.$badge,'tkl_moderate','tuckleaf','tkl_moderation_page','dashicons-archive',26);
    add_submenu_page('tuckleaf','Tuckleaf moderation','Moderation'.$badge,'tkl_moderate','tuckleaf','tkl_moderation_page');
    add_submenu_page('tuckleaf','Sample data','Sample data','manage_options','tuckleaf-samples','tkl_samples_page');
});

function tkl_admin_button($op,$id,$label,$primary=false,$reason=false,$target='post'){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;gap:6px;margin:0 6px 6px 0">
        <?php wp_nonce_field('tkl_moderate_'.$target.$id)?>
        <input type="hidden" name="action" value="tkl_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>"><input type="hidden" name="target" value="<?=esc_attr($target)?>">
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the supplier will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function tkl_moderation_page(){
    if(!current_user_can('tkl_moderate'))return;
    $items=tkl_posts('item',['post_status'=>'pending']);
    $suppliers=tkl_unchecked_suppliers();
    $reviews=tkl_posts('review',['post_status'=>'pending']);
    $reports=tkl_posts('report',['post_status'=>'pending']);
    $card='class="card" style="max-width:none"';
    ?>
    <div class="wrap">
    <h1>Tuckleaf moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited listings stay hidden until they’re approved here. Check that the price tiers make sense, that the photo shows the item, and that every environmental claim is backed by a certificate the supplier holds. Checking a certificate means looking the number up in the certifier’s public database (FSC, BPI and TÜV Austria all publish one). It isn’t a lab test of the packaging.</p>

    <h2>Listings waiting for review (<?=count($items)?>)</h2>
    <?php if(!$items):?><p>No listings are waiting.</p><?php endif?>
    <?php foreach($items as $p):$u=get_userdata($p->post_author);$service=tkl_is_service($p);?>
    <div <?=$card?>>
        <h3><?=esc_html($p->post_title)?> <small>(<?=$service?'service':'packaging'?>, <?=esc_html((TKL_CATEGORIES+TKL_SERVICES)[tkl_meta($p,'cat')][0]??'')?>)</small></h3>
        <p><strong>Supplier:</strong> <?=esc_html($u?tkl_company($u->ID).', '.$u->display_name.' ('.$u->user_email.'), '.tkl_place($u->ID):'Unknown')?>. <strong>Certificates:</strong> <?=esc_html(implode(', ',tkl_certs($p->post_author))?:'none')?><?=tkl_verified($p->post_author)?' (checked)':' (not checked yet)'?></p>
        <?php if($service):?>
        <p><strong>Session:</strong> <?=esc_html(tkl_money(tkl_meta($p,'rate')).' an hour, '.tkl_meta($p,'length').' h, '.implode(' / ',array_map(fn($m)=>TKL_MODES[$m]??$m,(array)tkl_meta($p,'mode'))).', '.implode(', ',(array)tkl_meta($p,'days')).' starting '.implode(', ',array_map('tkl_hour_label',(array)tkl_meta($p,'starts'))))?>. <strong>Includes:</strong> <?=esc_html(tkl_meta($p,'includes'))?>. <strong>Private meeting details:</strong> <?=esc_html(tkl_meta($p,'meet'))?></p>
        <?php else:?>
        <p><strong>Item:</strong> <?=esc_html(tkl_meta($p,'material').', '.tkl_meta($p,'size').', sold as '.tkl_meta($p,'unit').' in cases of '.tkl_case($p).', '.tkl_num(tkl_left($p)).' in stock, ships in '.tkl_meta($p,'lead').' working days')?></p>
        <p><strong>Price tiers:</strong> <?=esc_html(implode(' · ',array_map(fn($t)=>tkl_num($t[0]).'+ at '.tkl_money($t[1],true),tkl_tiers($p))))?></p>
        <p><strong>Claims:</strong>
        <?php foreach(tkl_claims($p) as $c):?>
            <?=esc_html($c['label'])?><?=$c['cert']?' — needs '.esc_html($c['cert']).(in_array($c['cert'],tkl_certs($p->post_author),true)?', number '.esc_html((tkl_umeta($p->post_author,'cert_no')?:[])[$c['cert']]??'').(tkl_verified($p->post_author)?' ✓':' (unchecked)'):' — NOT HELD'):''?>.
        <?php endforeach?>
        </p>
        <?php if(tkl_meta($p,'specs')):?><p><strong>Specs:</strong> <?=nl2br(esc_html(tkl_meta($p,'specs')))?></p><?php endif?>
        <?php endif?>
        <p><?=nl2br(esc_html($p->post_content))?></p>
        <?php if(tkl_media($p)):?><p><img src="<?=esc_url(tkl_media($p))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php tkl_admin_button('approve',$p->ID,'Approve and publish',true); tkl_admin_button('reject',$p->ID,'Return to supplier',false,true)?>
    </div>
    <?php endforeach?>

    <h2>Supplier certificates to check (<?=count($suppliers)?>)</h2>
    <?php if(!$suppliers):?><p>Every supplier with a listing has had their certificates checked.</p><?php endif?>
    <?php foreach($suppliers as $u):$nos=tkl_umeta($u->ID,'cert_no')?:[];?>
    <div <?=$card?>>
        <p><strong><?=esc_html(tkl_company($u->ID))?></strong>, <?=esc_html(tkl_umeta($u->ID,'type').' in '.tkl_place($u->ID))?>. <?=esc_html($u->display_name.' ('.$u->user_email.')')?></p>
        <ul style="list-style:disc;margin-left:20px">
        <?php foreach(tkl_certs($u->ID) as $c):?><li><?=esc_html($c)?>: <b><?=esc_html($nos[$c]??'')?></b></li><?php endforeach?>
        </ul>
        <?php tkl_admin_button('verify',$u->ID,'Mark certificates checked',true,false,'user'); tkl_admin_button('unverify',$u->ID,'Ask for a correction',false,true,'user')?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div <?=$card?>>
        <p><strong><?=(int)tkl_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php tkl_admin_button('publish_review',$r->ID,'Publish review',true); tkl_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)tkl_meta($r,'reporter'));?>
    <div <?=$card?>>
        <p><strong><?=esc_html(tkl_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php tkl_admin_button('hide',$r->ID,'Hide listing',true,true); tkl_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=tkl_item'))?>">All listings</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=tkl_thread&post_status=private'))?>">Orders, bookings and questions</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=tkl_review'))?>">All reviews</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=tkl_report'))?>">All reports</a><?php if(current_user_can('manage_options')):?> | <a href="<?=esc_url(admin_url('admin.php?page=tuckleaf-samples'))?>">Sample data</a><?php endif?></p>
    </div>
    <?php
}

add_action('admin_post_tkl_moderate',function(){
    $id=(int)($_POST['id']??0);
    $target=($_POST['target']??'')==='user'?'user':'post';
    if(!current_user_can('tkl_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('tkl_moderate_'.$target.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $back=['back_link'=>true];
    if($target==='user'){
        $u=get_userdata($id);
        if(!$u)wp_die('That member no longer exists.');
        $url=tkl_url('account',['tab'=>'profile']);
        switch($op){
            case 'verify':
                update_user_meta($id,'tkl_verified',1);
                delete_user_meta($id,'tkl_cert_note');
                tkl_notify($id,'Your certificates are checked','Your listings now show “Claims checked”.',$url);
                break;
            case 'unverify':
                if(!$reason)wp_die('Add a reason for the supplier.','Tuckleaf',$back);
                delete_user_meta($id,'tkl_verified');
                update_user_meta($id,'tkl_cert_note',$reason);
                tkl_notify($id,'Please check your certificate details',$reason,$url);
                break;
            default:
                wp_die('That action isn’t available.');
        }
        wp_safe_redirect(admin_url('admin.php?page=tuckleaf&done=1'));
        exit;
    }
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($item,$subject,$text){
        tkl_notify((int)$item->post_author,$subject,$text,tkl_url('account',['tab'=>'listings']));
    };
    switch($post->post_type.':'.$op){
        case 'tkl_item:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            tkl_set($id,'approved',1);
            delete_post_meta($id,'_tkl_reject_reason');
            $notify($post,'Your listing is live',$post->post_title.' is now on Tuckleaf.');
            break;
        case 'tkl_item:reject':
            if(!$reason)wp_die('Add a reason for the supplier.','Tuckleaf',$back);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            tkl_set($id,'reject_reason',$reason);
            delete_post_meta($id,'_tkl_approved');
            $notify($post,'Your listing needs changes',$reason);
            break;
        case 'tkl_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'tkl_review:delete_review':
            wp_trash_post($id);
            break;
        case 'tkl_report:hide':
            $item=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the supplier.','Tuckleaf',$back);
            if($item){
                wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']);
                tkl_set($item,'reject_reason',$reason);
                delete_post_meta($item->ID,'_tkl_approved');
                $notify($item,'Your listing was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'tkl_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=tuckleaf&done=1'));
    exit;
});

function tkl_samples_page(){
    if(!current_user_can('manage_options'))return;
    $has=(bool)tkl_posts('item',['post_status'=>'any','meta_key'=>'_tkl_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    ?>
    <div class="wrap"><h1>Tuckleaf sample data</h1>
    <?php if(isset($_GET['error'])):?><div class="notice notice-error"><p><?=esc_html(sanitize_text_field(wp_unslash($_GET['error'])))?></p></div><?php endif?>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Done.</p></div><?php endif?>
    <p>Sample data adds 9 fictional suppliers, 13 packaging listings and 5 bookable services with illustrative ratings and reviews. Use it on a test site only. Sample listings are left out of the sitemap and structured data, and are marked noindex.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('tkl_samples')?>
        <input type="hidden" name="action" value="tkl_samples">
        <?php if($has):?><button class="button" name="op" value="remove">Remove sample data</button>
        <?php else:?><button class="button button-primary" name="op" value="install">Load sample data</button><?php endif?>
    </form></div>
    <?php
}
add_action('admin_post_tkl_samples',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('tkl_samples');
    try{
        ($_POST['op']??'')==='remove'?tkl_demo_remove():tkl_demo_install();
        wp_safe_redirect(admin_url('admin.php?page=tuckleaf-samples&done=1'));
    }catch(RuntimeException $e){
        wp_safe_redirect(admin_url('admin.php?page=tuckleaf-samples&error='.rawurlencode($e->getMessage())));
    }
    exit;
});
