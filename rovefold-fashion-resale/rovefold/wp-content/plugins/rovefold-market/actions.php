<?php
defined('ABSPATH') || exit;
add_action('template_redirect',function(){
    if (!isset($_POST['rf_action'])) return;
    $action=rf_input('rf_action');
    check_admin_referer('rf_'.$action);
    $uid=get_current_user_id();
    $id=absint(rf_input('id'));
    if (!$uid && in_array($action,['login','join'],true)) {
        $email=sanitize_email(rf_input('email'));
        $pass=is_string($_POST['password'] ?? null) ? wp_unslash($_POST['password']) : '';
        if ($action==='join') {
            if (rf_input('website') || !is_email($email) || strlen($pass)<10) rf_error('Use a valid email and at least 10 password characters.');
            $role=rf_choice('role',['seller','buyer']);
            if ($role==='seller') {
                rf_required('store',70); rf_required('city',70); rf_required('bio',600);
            }
            $uid=wp_insert_user(['user_login'=>'member_'.wp_generate_password(15,false),
                'user_email'=>$email,'user_pass'=>$pass,'display_name'=>rf_required('name',60),'role'=>'rf_'.$role]);
            if (is_wp_error($uid)) rf_error('Check your details or try logging in with that email.');
            if ($role==='seller') rf_seller($uid);
            wp_set_auth_cookie($uid);
        } else {
            $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
            if (is_wp_error($user)) rf_error('Check your email and password, then try again.');
        }
        rf_go(get_post_type($id)==='rf_piece' && rf_available($id) ? get_permalink($id) : rf_url('account'));
    }
    if (!$uid) rf_go(rf_url('login'));
    if ($action==='upgrade' && !rf_my_closet() && in_array('rf_buyer',wp_get_current_user()->roles,true)) {
        rf_seller($uid);
        rf_go(rf_url('account'),'submitted');
    }
    if ($action==='list') {
        $closet=rf_my_closet();
        if (!$closet || (int)get_post_field('post_author',$closet)!==$uid || get_post_status($closet)!=='publish') rf_error('Your seller profile needs approval first.');
        $meta=['closet'=>$closet,'category'=>rf_choice('category',RF_CATEGORIES),'fit'=>rf_choice('fit',RF_FITS),
            'condition'=>rf_choice('condition',RF_WEAR),'brand'=>rf_required('brand',60),'size'=>rf_required('size',20),
            'price'=>rf_required('price',8)];
        if (!preg_match('/^[1-9][0-9]{0,5}$/D',$meta['price'])) rf_error('Enter a whole dollar price between 1 and 999999.');
        $title=rf_required('title',100); $body=rf_required('description');
        $file=$_FILES['photo'] ?? [];
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name']) || $file['size']>5242880 ||
            !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true)) rf_error('Add a JPEG, PNG or WebP photo up to 5 MB.');
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
        if (is_wp_error($photo)) rf_error($photo->get_error_message());
        $piece=rf_insert('piece',$title,$body,$meta);
        set_post_thumbnail($piece,$photo);
        rf_go(rf_url('account'),'submitted');
    }
    if (in_array($action,['withdraw','resubmit'],true)) {
        if (get_post_type($id)!=='rf_piece' || (int)get_post_field('post_author',$id)!==$uid ||
            !$id || !rf_my_closet() || (int)rf_meta($id,'closet')!==rf_my_closet()) rf_error('Only the seller can change this listing.');
        rf_locked_piece($id,function() use ($id,$action) {
            $withdraw=$action==='withdraw';
            $allowed=$withdraw ? ['publish','pending'] : ['draft'];
            if (!in_array(get_post_status($id),$allowed,true) || rf_meta($id,'hold')) {
                throw new RuntimeException('Reserved or unavailable listings cannot be changed.');
            }
            $result=wp_update_post(['ID'=>$id,'post_status'=>$withdraw?'draft':'pending'],true);
            if (is_wp_error($result)) throw new RuntimeException($result->get_error_message());
        });
        rf_go(rf_url('account'),$action==='withdraw'?'withdrawn':'submitted');
    }
    if (in_array($action,['ask','reserve'],true)) {
        if (!rf_available($id)) rf_error('This piece is no longer available.');
        $seller=(int)get_post_field('post_author',$id);
        if ($seller===$uid) rf_error('You already own this piece.');
        $message=$action==='ask' ? rf_required('message') : rf_input('message');
        if (strlen($message)>1500) rf_error('Please shorten your message.');
        $state=$action==='ask'?'Enquiry':'Requested';
        $thread=rf_insert('thread',get_the_title($id).' / buyer #'.$uid,'',[
            'piece'=>$id,'seller'=>$seller,'buyer'=>$uid,'state'=>$state,'price'=>rf_meta($id,'price')
        ],'private');
        rf_message($thread,$state.($message ? ' — '.$message : ''));
        rf_go(rf_url('inbox',['chat'=>$thread]));
    }
    if (get_post_type($id)!=='rf_thread' || get_post_status($id)!=='private' || !rf_party($id)) rf_error('Conversation unavailable.');
    if ($action==='reply') {
        rf_message($id,rf_required('message'));
    } else {
        rf_transition($id,$action);
    }
    rf_go(rf_url('inbox',['chat'=>$id]));
});
function rf_message($id,$text) {
    add_post_meta($id,'_rf_message',wp_slash(['user'=>get_current_user_id(),'time'=>time(),'text'=>$text]));
}
function rf_party($id) {
    $uid=get_current_user_id();
    return $uid && in_array($uid,[(int)rf_meta($id,'seller'),(int)rf_meta($id,'buyer')],true);
}
function rf_options($id) {
    $seller=(int)rf_meta($id,'seller')===get_current_user_id();
    return match(rf_meta($id,'state')) {
        'Enquiry'=> $seller ? [] : ['request'=>'Requested'],
        'Requested'=> $seller ? ['accept'=>'Reserved','decline'=>'Declined'] : ['cancel'=>'Cancelled'],
        'Reserved'=> $seller ? ['complete'=>'Completed','cancel'=>'Cancelled'] : ['cancel'=>'Cancelled'],
        'Completed'=> !$seller && !rf_meta($id,'review') ? ['review'=>'Completed'] : [],
        default=>[]
    };
}
function rf_locked_piece($piece,$update) {
    global $wpdb;
    // Serialize competing requests for the same one-off garment.
    $lock='rf_'.md5($wpdb->prefix.'_'.$piece);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 4)',$lock))) rf_error('This piece is being updated. Try again.');
    try {
        wp_cache_delete($piece,'posts');
        wp_cache_delete($piece,'post_meta');
        $update();
    } catch (RuntimeException $e) {
        $error=$e->getMessage();
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
    if (isset($error)) rf_error($error);
}
function rf_transition($id,$action) {
    $piece=(int)rf_meta($id,'piece');
    rf_locked_piece($piece,function() use ($id,$piece,$action) {
        wp_cache_delete($id,'post_meta');
        $state=rf_options($id)[$action] ?? '';
        if (!$state) throw new RuntimeException('This action is no longer available.');
        if (in_array($action,['accept','request']) && !rf_available($piece)) throw new RuntimeException('This piece is already held or unavailable.');
        if ($action==='accept') rf_set($piece,'hold',$id);
        if ($action==='cancel' && (int)rf_meta($piece,'hold')===$id) delete_post_meta($piece,'_rf_hold');
        if ($action==='review') {
            $review=rf_insert('rating',get_the_title($piece),rf_required('message',900),[
                'closet'=>rf_meta($piece,'closet'),'stars'=>rf_choice('stars',['1','2','3','4','5']),'thread'=>$id]);
            rf_set($id,'review',$review);
        }
        rf_set($id,'state',$state);
        rf_message($id,$action==='review' ? 'Review submitted for moderation.' : $state);
    });
}
