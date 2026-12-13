<?php
defined('ABSPATH') || exit;
function ol_input($key,$source=null){
    $v=($source??$_POST)[$key]??'';
    return is_string($v)?sanitize_text_field(wp_unslash($v)):'';
}
function ol_body($key='message'){
    return sanitize_textarea_field(wp_unslash(is_string($_POST[$key]??null)?$_POST[$key]:''));
}
function ol_redirect($url,$notice=''){
    wp_safe_redirect($notice?add_query_arg('notice',rawurlencode($notice),$url):$url);
    exit;
}
function ol_fail($message){
    $ref=wp_get_referer()?:home_url('/');
    ol_redirect(remove_query_arg(['notice','auth'],$ref),$message);
}
function ol_auth($op){
    if(is_user_logged_in())ol_redirect(ol_url('account'));
    $email=sanitize_email(ol_input('email'));
    $password=wp_unslash($_POST['password']??'');
    if(!is_email($email) || !is_string($password) || !empty($_POST['website']))ol_fail('Please check your details.');
    if($op==='signup'){
        $name=ol_input('name');
        if(!$name || strlen($password)<10)ol_fail('Add your name and a password with at least 10 characters.');
        $role=ol_input('role')==='host'?'ol_host':'ol_guest';
        $user=wp_insert_user(['user_login'=>'ol_'.wp_generate_password(15,false),'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'role'=>$role]);
        if(is_wp_error($user))ol_fail('Unable to create this account. If you already have one, log in.');
        wp_set_current_user($user);
        wp_set_auth_cookie($user);
        if($role==='ol_host')ol_redirect(ol_url('account',['tab'=>'profile']));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user))ol_fail('Email or password did not match. Please try logging in again.');
    }
    $activity=absint(ol_input('return_activity'));
    if(get_post_type($activity)==='ol_activity' && get_post_status($activity)==='publish'){
        $link=get_permalink($activity);
        $date=ol_input('return_date');
        if(ol_date_valid($date))$link=add_query_arg('trip_date',$date,$link);
        $link=add_query_arg('guests',max(1,absint(ol_input('return_guests'))),$link);
        ol_redirect($link.'#enquire');
    }
    ol_redirect(ol_url('account'));
}
function ol_submit_profile(){
    if(!ol_is_host())ol_fail('A host account is required.');
    $uid=get_current_user_id();
    $id=absint(ol_input('listing'));
    if($id && (!ol_can_manage($id) || get_post_type($id)!=='ol_activity'))ol_fail('Profile unavailable. Contact the administrator.');
    $host=ol_input('host');$bio=ol_body('bio');$duration=absint(ol_input('duration'));
    $capacity=absint(ol_input('capacity'));$days=array_values(array_intersect(range(1,7),array_filter((array)($_POST['days']??[]),'is_scalar')));
    if(!$host || !$bio || !$days || !$duration || $duration>1440 || !$capacity || $capacity>30)ol_fail('Enter host details, duration, group size and available weekdays.');
    $title=ol_input('business');$city=ol_input('city');$category=ol_input('category');$price=(int)ol_input('price');$about=ol_body('about');
    if(!$title || !$city || !$about || !isset(ol_categories()[$category]) || $price<1)ol_fail('Complete all profile fields and enter a per-person price.');
    $photo=0;
    if(!empty($_FILES['photo']['name'])){
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>5242880 || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true))ol_fail('Choose a JPG, PNG or WebP image under 5 MB.');
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','webp'=>'image/webp','png'=>'image/png']]);
        if(is_wp_error($photo))ol_fail('Upload failed. Try a smaller photo.');
    }elseif(!$id || !has_post_thumbnail($id))ol_fail('Please add a portfolio photo.');
    $id=wp_insert_post(wp_slash(['ID'=>$id,'post_type'=>'ol_activity','post_status'=>'pending','post_author'=>$uid,'post_title'=>$title,'post_content'=>$about]),true);
    if(is_wp_error($id))ol_fail('Could not submit your profile.');
    foreach(compact('city','category','price','host','bio','duration','capacity','days') as $key=>$val)ol_set($id,$key,$val);
    if($photo)set_post_thumbnail($id,$photo);
    ol_redirect(ol_url('account',['tab'=>'profile','listing'=>$id]),'Your listing is in review.');
}
function ol_new_request(){
    $activity=absint(ol_input('activity'));
    if(get_post_type($activity)!=='ol_activity'||get_post_status($activity)!=='publish'||ol_is_host()||get_current_user_id()==get_post_field('post_author',$activity))ol_fail('Please use a guest account to contact a host.');
    $date=ol_input('day');$body=ol_body();$booking=ol_input('kind')==='book';
    $guests=absint(ol_input('guests'));
    if($booking && !$body)$body="I'd like to reserve $guests spot(s) on $date.";
    if(!$body || (($booking || $date) && !ol_date_valid($date)))ol_fail('Write a message and check the experience date.');
    if(!$guests || ol_remaining($activity,$date)<$guests)ol_fail('There are not enough spots. Try another date or a smaller group.');
    $id=wp_insert_post(['post_type'=>'ol_request','post_status'=>'private','post_parent'=>$activity,'post_author'=>get_current_user_id(),'post_title'=>'Request for activity '.$activity],true);
    if(is_wp_error($id))ol_fail('Could not send this request.');
    ol_set($id,'date',$date);
    ol_set($id,'status',$booking?'Requested':'Enquiry');
    ol_set($id,'guests',$guests);
    ol_set($id,'price',$guests*(int)ol_meta($activity,'price'));
    ol_message($id,$body);
    ol_redirect(ol_url('account',['thread'=>$id]),'Sent to the host.');
}
function ol_message($id,$text){
    add_post_meta($id,'_ol_message',wp_slash(['from'=>get_current_user_id(),'text'=>$text,'time'=>current_time('mysql')]));
    wp_update_post(['ID'=>$id,'post_modified'=>current_time('mysql')]);
}
function ol_update_thread(){
    global $wpdb;
    $id=absint(ol_input('thread'));$p=get_post($id);
    if(!$p || $p->post_type!=='ol_request')ol_fail('Request not found.');
    $activity=$p->post_parent;
    $buyer=(int)$p->post_author===get_current_user_id();
    $manage=ol_can_manage($activity);
    if(!$buyer && !$manage)ol_fail('You do not have access to this request.');
    $op=ol_input('change');$text=ol_body();
    if($op==='reply' && $text){
        ol_message($id,$text);
        ol_redirect(ol_url('account',['thread'=>$id]));
    }
    // Serialize decisions for all requests on a listing, including two requests for one date.
    $lock='ol_'.get_current_blog_id().'_'.$activity;
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$lock)))ol_fail('Please try again shortly.');
    wp_cache_delete($id,'post_meta');
    $status=ol_meta($id,'status');$date=ol_meta($id,'date');
    $change='';$notice='';
    if($manage && $status==='Requested' && $op==='confirm' && ol_date_valid($date) && ol_remaining($activity,$date)>=(int)ol_meta($id,'guests') && get_post_status($activity)==='publish')$change='Confirmed';
    if($manage && $status==='Requested' && $op==='decline')$change='Declined';
    if($buyer && in_array($status,['Confirmed','Requested'],true) && $op==='cancel')$change='Cancelled';
    if($manage && $status==='Confirmed' && $op==='complete' && $date<=current_time('Y-m-d'))$change='Completed';
    if($buyer && $status==='Enquiry' && $op==='book'){
        $date=ol_input('day');
        if(ol_date_valid($date) && ol_remaining($activity,$date)>=(int)ol_meta($id,'guests')){
            ol_set($id,'date',$date);
            $change='Requested';
        }
    }
    if($buyer && $status==='Completed' && $op==='review' && !ol_meta($id,'review') && $text){
        $rating=(int)ol_input('stars');
        if($rating>=1 && $rating<=5){
            $comment=ol_review_add($activity,wp_get_current_user()->display_name,$rating,$text);
            if($comment){ol_set($id,'review',$comment);$notice='Review sent for moderation.';}
        }
    }
    if($change){
        ol_set($id,'status',$change);
        ol_message($id,'Booking status: '.$change.'.');
        $notice='Booking updated.';
    }
    $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    ol_redirect(ol_url('account',['thread'=>$id]),$notice?:'Unable to update. Check the status, group size and available dates.');
}
function ol_handle(){
    check_admin_referer('ol_action');
    $op=ol_input('op');
    if(in_array($op,['signup','login'],true))ol_auth($op);
    if(!is_user_logged_in())ol_fail('Please log in to continue.');
    if($op==='profile')ol_submit_profile();
    if($op==='request')ol_new_request();
    if($op==='thread')ol_update_thread();
    ol_fail('Unknown action.');
}
add_action('admin_post_ol_action','ol_handle');
add_action('admin_post_nopriv_ol_action','ol_handle');
