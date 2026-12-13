<?php
defined('ABSPATH') || exit;

function lf_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? sanitize_text_field(wp_unslash($_POST[$name])) : '';
}
function lf_redirect($url){
    wp_safe_redirect($url,303);
    exit;
}
function lf_error($message){
    $back=wp_get_referer() ?: lf_url();
    lf_redirect(add_query_arg('lf_error',rawurlencode($message),remove_query_arg('lf_error',$back)));
}
function lf_create($type,$title,$body,$meta,$status='private',$parent=0){
    $id=wp_insert_post(wp_slash([
        'post_type'=>$type,'post_status'=>$status,'post_title'=>$title,'post_content'=>$body,
        'post_author'=>get_current_user_id(),'post_parent'=>$parent,'comment_status'=>'closed',
    ]),true);
    if(is_wp_error($id)) lf_error('Could not save. Please try again.');
    foreach($meta as $key=>$value) lf_set($id,$key,$value);
    return $id;
}

function lf_auth($action){
    $email=lf_field('email');
    $pass=isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if(!$email || !$pass) lf_error('Enter your email and password.');
    if($action==='signup'){
        $company=lf_field('company');
        $role=lf_field('role');
        if(!$company || !is_email($email) || strlen($pass)<10 || !in_array($role,['lf_seller','lf_buyer'],true))
            lf_error('Use a business name, valid email and at least 10 characters for your password.');
        $user=wp_insert_user(['user_login'=>'trade_'.wp_generate_password(16,false),'user_pass'=>$pass,'user_email'=>$email,'display_name'=>$company,'role'=>$role]);
        if(is_wp_error($user)) lf_error('Registration failed. If you already have an account, log in.');
    }
    $account=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
    if(is_wp_error($account)) lf_error('Check your login details and try again.');
    $lot=absint(lf_field('lot'));
    if(lf_available($lot) && !lf_seller($account->ID)) lf_redirect(get_permalink($lot).'#contact');
    lf_redirect(lf_url(lf_seller($account->ID) && $action==='signup'?'sell':'account'));
}

function lf_submit_lot(){
    $price=round((float)lf_field('price'),2);
    $retail=round((float)lf_field('retail'),2);
    $units=(int)lf_field('units');
    $category=lf_field('category');
    $grade=lf_field('grade');
    $location=lf_field('location');
    $brand=lf_field('brand');
    $title=lf_field('title');
    $body=lf_field('body');
    if(!lf_seller() || !$title || !$body || !$location || $price<0.01 || $price>10000000 || $units<1 || $units>10000000 ||
        ($retail && ($retail<$price || $retail>10000000)) || !in_array($category,LF_CATEGORIES,true) || !in_array($grade,LF_GRADES,true))
        lf_error('Check the lot details. Retail price must be at least the unit price.');
    if(empty($_FILES['photo']['tmp_name']) || $_FILES['photo']['size']>5000000 ||
       !in_array(wp_get_image_mime($_FILES['photo']['tmp_name']),['image/jpeg','image/png','image/webp'],true))
        lf_error('Upload a JPG, PNG or WebP photo up to 5 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    $image=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(is_wp_error($image)) lf_error('Photo upload failed. Check the file size and type.');
    $id=lf_create('lf_lot',$title,$body,compact('units','price','retail','brand','location','grade','category'),'pending');
    set_post_thumbnail($id,$image);
    lf_redirect(lf_url('account',['notice'=>'submitted']));
}

// WordPress add_option can update on a duplicate key. Serialize transitions on
// the same lot so competing confirmations cannot overwrite an existing hold.
function lf_lock_trade($lot){
    global $wpdb;
    $key='lf_'.md5(DB_NAME.$wpdb->prefix.':'.$lot);
    if(1!==(int)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 3)',$key)))
        lf_error('This lot is being updated. Please try again.');
    register_shutdown_function(static function()use($wpdb,$key){
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
    });
}
function lf_trade(){
    check_admin_referer('lf_trade');
    $action=lf_field('intent');
    $user=get_current_user_id();
    if(!$user && in_array($action,['signup','login'],true)) lf_auth($action);
    if(!$user) lf_redirect(lf_url('log-in'));
    if($action==='submit') lf_submit_lot();
    if($action==='profile' && lf_seller()){
        update_user_meta($user,'lf_bio',lf_field('body'));
        update_user_meta($user,'lf_city',lf_field('location'));
        lf_redirect(lf_url('account',['notice'=>'profile']));
    }

    $lot=absint(lf_field('lot'));
    $body=lf_field('body');
    if($action==='withdraw' && lf_seller() && $lot) lf_lock_trade($lot);
    if($action==='withdraw' && lf_seller() && get_post_type($lot)==='lf_lot' && (int)get_post_field('post_author',$lot)===$user && !get_option("lf_hold_$lot")){
        wp_update_post(['ID'=>$lot,'post_status'=>'draft']);
        lf_redirect(lf_url('account'));
    }
    if(in_array($action,['enquire','reserve'],true)){
        if(!lf_available($lot) || lf_seller() || (int)get_post_field('post_author',$lot)===$user)
            lf_error('This lot is unavailable or you need a buyer account.');
        if(!$body && $action==='enquire') lf_error('Add a message for the seller.');
        $seller=(int)get_post_field('post_author',$lot);
        $state=$action==='reserve'?'Requested':'Enquiry';
        $id=lf_create('lf_request',get_the_title($lot),$body ?: 'I would like to reserve this entire lot.',compact('seller','lot','state'));
        lf_redirect(lf_url('account',['thread'=>$id]));
    }

    $id=absint(lf_field('thread'));
    $request=get_post($id);
    $seller=(int)lf_meta($id,'seller');
    $lot=(int)lf_meta($id,'lot');

    if(!$id || !$request || $request->post_type!=='lf_request' || $request->post_status!=='private' ||
       !in_array($user,[$seller,(int)$request->post_author],true)) lf_error('Conversation unavailable.');
    $owner=$user===$seller;
    if(in_array($action,['accept','complete','cancel','review'],true)){
        lf_lock_trade($lot);
        wp_cache_delete($id,'post_meta');
    }
    $state=lf_meta($id,'state');
    if($action==='reply' && $body){
        lf_create('lf_reply','Message',$body,[],'private',$id);
    } elseif($action==='accept' && $owner && $state==='Requested'){

        if(!lf_available($lot) || !add_option("lf_hold_$lot",$id,'',false)) lf_error('Another reservation holds this lot.');
        lf_set($id,'state','Confirmed');
    } elseif($action==='complete' && $owner && $state==='Confirmed' && (int)get_option("lf_hold_$lot")===$id){
        lf_set($id,'state','Completed');
    } elseif($action==='cancel' && in_array($state,['Confirmed','Requested'],true)){
        if((int)get_option("lf_hold_$lot")===$id) delete_option("lf_hold_$lot");
        lf_set($id,'state',$owner?'Declined':'Cancelled');
    } elseif($action==='review' && !$owner && $state==='Completed' && $body){
        $stars=(int)lf_field('stars');
        if($stars<1 || $stars>5 || !add_post_meta($id,'_lf_reviewed',1,true)) lf_error('Check your rating or previous review.');
        lf_create('lf_review',lf_company($seller).' — '.$stars.'/5',$body,compact('seller','stars','lot'),'pending');
    } else lf_error('That action is unavailable. Please check the current status.');
    lf_redirect(lf_url('account',['thread'=>$id]));
}
add_action('admin_post_lf_trade','lf_trade');
add_action('admin_post_nopriv_lf_trade','lf_trade');
