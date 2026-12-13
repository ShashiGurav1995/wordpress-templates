<?php
defined('ABSPATH') || exit;
function vf_input($key,$source=null){
    $v=($source??$_POST)[$key]??'';
    return is_string($v)?sanitize_text_field(wp_unslash($v)):'';
}
function vf_body($key='message'){
    return sanitize_textarea_field(wp_unslash(is_string($_POST[$key]??null)?$_POST[$key]:''));
}
function vf_redirect($url,$notice=''){
    wp_safe_redirect($notice?add_query_arg('notice',rawurlencode($notice),$url):$url);
    exit;
}
function vf_fail($message){
    $ref=wp_get_referer()?:home_url('/');
    vf_redirect(remove_query_arg(['notice','auth'],$ref),$message);
}
function vf_auth($op){
    if(is_user_logged_in())vf_redirect(vf_url('account'));
    $email=sanitize_email(vf_input('email'));
    $password=wp_unslash($_POST['password']??'');
    if(!is_email($email) || !is_string($password) || !empty($_POST['website']))vf_fail('Please check your details.');
    if($op==='signup'){
        $name=vf_input('name');
        if(!$name || strlen($password)<10)vf_fail('Add your name and a password with at least 10 characters.');
        $role=vf_input('role')==='provider'?'vf_provider':'vf_couple';
        $user=wp_insert_user(['user_login'=>'vf_'.wp_generate_password(15,false),'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'role'=>$role]);
        if(is_wp_error($user))vf_fail('Unable to create this account. If you already have one, log in.');
        wp_set_current_user($user);
        wp_set_auth_cookie($user);
        if($role==='vf_provider')vf_redirect(vf_url('account',['tab'=>'profile']));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user))vf_fail('Email or password did not match. Please try logging in again.');
    }
    $vendor=absint(vf_input('return_vendor'));
    if(get_post_type($vendor)==='vf_vendor' && get_post_status($vendor)==='publish'){
        $link=get_permalink($vendor);
        $date=vf_input('return_date');
        if(vf_date_valid($date))$link=add_query_arg('wedding_date',$date,$link);
        vf_redirect($link.'#enquire');
    }
    vf_redirect(vf_url('account'));
}
function vf_submit_profile(){
    if(!vf_is_provider())vf_fail('A vendor account is required.');
    $uid=get_current_user_id();
    $id=(int)get_user_meta($uid,'vf_profile',true);
    if($id && (!vf_can_manage($id) || get_post_type($id)!=='vf_vendor'))vf_fail('Profile unavailable. Contact the administrator.');
    $title=vf_input('business');$city=vf_input('city');$category=vf_input('category');$price=(int)vf_input('price');$about=vf_body('about');
    if(!$title || !$city || !$about || !isset(vf_categories()[$category]) || $price<1)vf_fail('Complete all profile fields and enter a starting price.');
    $photo=0;
    if(!empty($_FILES['photo']['name'])){
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>5242880 || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true))vf_fail('Choose a JPG, PNG or WebP image under 5 MB.');
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','webp'=>'image/webp','png'=>'image/png']]);
        if(is_wp_error($photo))vf_fail('Upload failed. Try a smaller photo.');
    }elseif(!$id || !has_post_thumbnail($id))vf_fail('Please add a portfolio photo.');
    $id=wp_insert_post(wp_slash(['ID'=>$id,'post_type'=>'vf_vendor','post_status'=>'pending','post_author'=>$uid,'post_title'=>$title,'post_content'=>$about]),true);
    if(is_wp_error($id))vf_fail('Could not submit your profile.');
    update_user_meta($uid,'vf_profile',$id);
    foreach(compact('city','category','price') as $key=>$val)vf_set($id,$key,$val);
    if($photo)set_post_thumbnail($id,$photo);
    vf_redirect(vf_url('account',['tab'=>'profile']),'Your listing is in review.');
}
function vf_new_request(){
    $vendor=absint(vf_input('vendor'));
    if(get_post_type($vendor)!=='vf_vendor'||get_post_status($vendor)!=='publish'||vf_is_provider()||get_current_user_id()==get_post_field('post_author',$vendor))vf_fail('Please use a couple account to contact a published vendor.');
    $date=vf_input('day');$body=vf_body();$booking=vf_input('kind')==='book';
    if(!$body || (($booking || $date) && !vf_date_valid($date)))vf_fail('Write a message and check the wedding date.');
    if($date && vf_busy($vendor,$date))vf_fail('That date is booked. Choose another date.');
    $id=wp_insert_post(['post_type'=>'vf_request','post_status'=>'private','post_parent'=>$vendor,'post_author'=>get_current_user_id(),'post_title'=>'Request for vendor '.$vendor],true);
    if(is_wp_error($id))vf_fail('Could not send this request.');
    vf_set($id,'date',$date);
    vf_set($id,'status',$booking?'Requested':'Enquiry');
    vf_set($id,'price',vf_meta($vendor,'price'));
    vf_message($id,$body);
    vf_redirect(vf_url('account',['thread'=>$id]),'Sent to the vendor.');
}
function vf_message($id,$text){
    add_post_meta($id,'_vf_message',wp_slash(['from'=>get_current_user_id(),'text'=>$text,'time'=>current_time('mysql')]));
    wp_update_post(['ID'=>$id,'post_modified'=>current_time('mysql')]);
}
function vf_update_thread(){
    global $wpdb;
    $id=absint(vf_input('thread'));$p=get_post($id);
    if(!$p || $p->post_type!=='vf_request')vf_fail('Request not found.');
    $vendor=$p->post_parent;
    $buyer=(int)$p->post_author===get_current_user_id();
    $manage=vf_can_manage($vendor);
    if(!$buyer && !$manage)vf_fail('You do not have access to this request.');
    $op=vf_input('change');$text=vf_body();
    if($op==='reply' && $text){
        vf_message($id,$text);
        vf_redirect(vf_url('account',['thread'=>$id]));
    }
    // Serialize decisions for all requests on a listing, including two requests for one date.
    $lock='vf_'.get_current_blog_id().'_'.$vendor;
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$lock)))vf_fail('Please try again shortly.');
    wp_cache_delete($id,'post_meta');
    $status=vf_meta($id,'status');$date=vf_meta($id,'date');
    $change='';$notice='';
    if($manage && $status==='Requested' && $op==='confirm' && vf_date_valid($date) && !vf_busy($vendor,$date) && get_post_status($vendor)==='publish')$change='Confirmed';
    if($manage && $status==='Requested' && $op==='decline')$change='Declined';
    if($buyer && in_array($status,['Confirmed','Requested'],true) && $op==='cancel')$change='Cancelled';
    if($manage && $status==='Confirmed' && $op==='complete' && $date<=current_time('Y-m-d'))$change='Completed';
    if($buyer && $status==='Enquiry' && $op==='book'){
        $date=vf_input('day');
        if(vf_date_valid($date) && !vf_busy($vendor,$date)){
            vf_set($id,'date',$date);
            $change='Requested';
        }
    }
    if($buyer && $status==='Completed' && $op==='review' && !vf_meta($id,'review') && $text){
        $rating=(int)vf_input('stars');
        if($rating>=1 && $rating<=5){
            $comment=vf_review_add($vendor,wp_get_current_user()->display_name,$rating,$text);
            if($comment){vf_set($id,'review',$comment);$notice='Review sent for moderation.';}
        }
    }
    if($change){
        vf_set($id,'status',$change);
        vf_message($id,'Booking status: '.$change.'.');
        $notice='Booking updated.';
    }
    $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    vf_redirect(vf_url('account',['thread'=>$id]),$notice?:'Unable to update. Check the booking status and date.');
}
function vf_handle(){
    check_admin_referer('vf_action');
    $op=vf_input('op');
    if(in_array($op,['signup','login'],true))vf_auth($op);
    if(!is_user_logged_in())vf_fail('Please log in to continue.');
    if($op==='profile')vf_submit_profile();
    if($op==='request')vf_new_request();
    if($op==='thread')vf_update_thread();
    vf_fail('Unknown action.');
}
add_action('admin_post_vf_action','vf_handle');
add_action('admin_post_nopriv_vf_action','vf_handle');
