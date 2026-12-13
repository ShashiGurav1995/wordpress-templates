<?php
defined('ABSPATH') || exit;
function rb_input($key,$source=null){
    $v=($source??$_POST)[$key]??'';
    return is_string($v)?sanitize_text_field(wp_unslash($v)):'';
}
function rb_body($key='message'){
    return sanitize_textarea_field(wp_unslash(is_string($_POST[$key]??null)?$_POST[$key]:''));
}
function rb_redirect($url,$notice=''){
    wp_safe_redirect($notice?add_query_arg('notice',rawurlencode($notice),$url):$url);
    exit;
}
function rb_fail($message){
    $ref=wp_get_referer()?:home_url('/');
    rb_redirect(remove_query_arg(['notice','auth'],$ref),$message);
}
function rb_auth($op){
    if(is_user_logged_in())rb_redirect(rb_url('account'));
    $email=sanitize_email(rb_input('email'));
    $password=wp_unslash($_POST['password']??'');
    if(!is_email($email) || !is_string($password) || !empty($_POST['website']))rb_fail('Please check your details.');
    if($op==='signup'){
        $name=rb_input('name');
        if(!$name || strlen($password)<10)rb_fail('Add your name and a password with at least 10 characters.');
        $role=rb_input('role')==='host'?'rb_host':'rb_guest';
        $user=wp_insert_user(['user_login'=>'rb_'.wp_generate_password(15,false),'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'role'=>$role]);
        if(is_wp_error($user))rb_fail('Unable to create this account. If you already have one, log in.');
        wp_set_current_user($user);
        wp_set_auth_cookie($user);
        if($role==='rb_host')rb_redirect(rb_url('account',['tab'=>'profile']));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user))rb_fail('Email or password did not match. Please try logging in again.');
    }
    $activity=absint(rb_input('return_activity'));
    if(get_post_type($activity)==='rb_activity' && get_post_status($activity)==='publish'){
        $link=get_permalink($activity);
        $date=rb_input('return_date');
        if(rb_date_valid($date))$link=add_query_arg('trip_date',$date,$link);
        $link=add_query_arg('guests',max(1,absint(rb_input('return_guests'))),$link);
        rb_redirect($link.'#enquire');
    }
    rb_redirect(rb_url('account'));
}
function rb_submit_profile(){
    if(!rb_is_host())rb_fail('A provider account is required.');
    $uid=get_current_user_id();
    $id=absint(rb_input('listing'));
    if($id && (!rb_can_manage($id) || get_post_type($id)!=='rb_activity'))rb_fail('Profile unavailable. Contact the administrator.');
    $host=rb_input('host');$bio=rb_body('bio');$duration=absint(rb_input('duration'));
    $capacity=absint(rb_input('capacity'));$days=array_values(array_intersect(range(1,7),array_filter((array)($_POST['days']??[]),'is_scalar')));
    if(!$host || !$bio || !$days || !$duration || $duration>1440 || !$capacity || $capacity>30)rb_fail('Enter provider details, duration, group size and available weekdays.');
    $title=rb_input('business');$city=rb_input('city');$category=rb_input('category');$price=(int)rb_input('price');$about=rb_body('about');
    if(!$title || !$city || !$about || !isset(rb_categories()[$category]) || $price<1)rb_fail('Complete all profile fields and enter a per-person price.');
    $features=rb_selected_features();
    $access=rb_body('access');
    if(!$features || !$access)rb_fail('Describe access and select at least one supported feature.');
    $photo=0;
    if(!empty($_FILES['photo']['name'])){
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>5242880 || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true))rb_fail('Choose a JPG, PNG or WebP image under 5 MB.');
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','webp'=>'image/webp','png'=>'image/png']]);
        if(is_wp_error($photo))rb_fail('Upload failed. Try a smaller photo.');
    }elseif(!$id || !has_post_thumbnail($id))rb_fail('Please add a portfolio photo.');
    $id=wp_insert_post(wp_slash(['ID'=>$id,'post_type'=>'rb_activity','post_status'=>'pending','post_author'=>$uid,'post_title'=>$title,'post_content'=>$about]),true);
    if(is_wp_error($id))rb_fail('Could not submit your profile.');
    foreach(compact('features','access','city','category','price','host','bio','duration','capacity','days') as $key=>$val)rb_set($id,$key,$val);
    if($photo)set_post_thumbnail($id,$photo);
    rb_redirect(rb_url('account',['tab'=>'profile','listing'=>$id]),'Your listing is in review.');
}
function rb_new_request(){
    $activity=absint(rb_input('activity'));
    if(get_post_type($activity)!=='rb_activity'||get_post_status($activity)!=='publish'||rb_is_host()||get_current_user_id()==get_post_field('post_author',$activity))rb_fail('Please use a traveler account to contact a provider.');
    $date=rb_input('day');$body=rb_body();$booking=rb_input('kind')==='book';
    $guests=absint(rb_input('guests'));
    if($booking && !$body)$body="I'd like to reserve $guests spot(s) on $date.";
    if(!$body || (($booking || $date) && !rb_date_valid($date)))rb_fail('Write a message and check the service date.');
    if(!$guests || rb_remaining($activity,$date)<$guests)rb_fail('There are not enough spots. Try another date or a smaller group.');
    $id=wp_insert_post(['post_type'=>'rb_request','post_status'=>'private','post_parent'=>$activity,'post_author'=>get_current_user_id(),'post_title'=>'Request for service '.$activity],true);
    if(is_wp_error($id))rb_fail('Could not send this request.');
    rb_set($id,'date',$date);
    rb_set($id,'status',$booking?'Requested':'Enquiry');
    rb_set($id,'guests',$guests);
    rb_set($id,'price',$guests*(int)rb_meta($activity,'price'));
    rb_message($id,$body);
    rb_redirect(rb_url('account',['thread'=>$id]),'Sent to the provider.');
}
function rb_message($id,$text){
    add_post_meta($id,'_rb_message',wp_slash(['from'=>get_current_user_id(),'text'=>$text,'time'=>current_time('mysql')]));
    wp_update_post(['ID'=>$id,'post_modified'=>current_time('mysql')]);
}
function rb_update_thread(){
    global $wpdb;
    $id=absint(rb_input('thread'));$p=get_post($id);
    if(!$p || $p->post_type!=='rb_request')rb_fail('Request not found.');
    $activity=$p->post_parent;
    $buyer=(int)$p->post_author===get_current_user_id();
    $manage=rb_can_manage($activity);
    if(!$buyer && !$manage)rb_fail('You do not have access to this request.');
    $op=rb_input('change');$text=rb_body();
    if($op==='reply' && $text){
        rb_message($id,$text);
        rb_redirect(rb_url('account',['thread'=>$id]));
    }
    // Serialize decisions for all requests on a listing, including two requests for one date.
    $lock='rb_'.get_current_blog_id().'_'.$activity;
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$lock)))rb_fail('Please try again shortly.');
    wp_cache_delete($id,'post_meta');
    $status=rb_meta($id,'status');$date=rb_meta($id,'date');
    $change='';$notice='';
    if($manage && $status==='Requested' && $op==='confirm' && rb_date_valid($date) && rb_remaining($activity,$date)>=(int)rb_meta($id,'guests') && get_post_status($activity)==='publish')$change='Confirmed';
    if($manage && $status==='Requested' && $op==='decline')$change='Declined';
    if($buyer && in_array($status,['Confirmed','Requested'],true) && $op==='cancel')$change='Cancelled';
    if($manage && $status==='Confirmed' && $op==='complete' && $date<=current_time('Y-m-d'))$change='Completed';
    if($buyer && $status==='Enquiry' && $op==='book'){
        $date=rb_input('day');
        if(get_post_status($activity)==='publish' && rb_date_valid($date) && rb_remaining($activity,$date)>=(int)rb_meta($id,'guests')){
            rb_set($id,'date',$date);
            $change='Requested';
        }
    }
    if($buyer && $status==='Completed' && $op==='review' && !rb_meta($id,'review') && $text){
        $rating=(int)rb_input('stars');
        if($rating>=1 && $rating<=5){
            $comment=rb_review_add($activity,wp_get_current_user()->display_name,$rating,$text);
            if($comment){rb_set($id,'review',$comment);$notice='Review sent for moderation.';}
        }
    }
    if($change){
        rb_set($id,'status',$change);
        rb_message($id,'Booking status: '.$change.'.');
        $notice='Booking updated.';
    }
    $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    rb_redirect(rb_url('account',['thread'=>$id]),$notice?:'Unable to update. Check the status, group size and available dates.');
}
function rb_handle(){
    check_admin_referer('rb_action');
    $op=rb_input('op');
    if(in_array($op,['signup','login'],true))rb_auth($op);
    if(!is_user_logged_in())rb_fail('Please log in to continue.');
    if($op==='profile')rb_submit_profile();
    if($op==='request')rb_new_request();
    if($op==='thread')rb_update_thread();
    rb_fail('Unknown action.');
}
add_action('admin_post_rb_action','rb_handle');
add_action('admin_post_nopriv_rb_action','rb_handle');
