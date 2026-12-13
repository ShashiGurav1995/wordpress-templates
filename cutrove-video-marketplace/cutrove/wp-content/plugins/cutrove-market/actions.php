<?php
defined('ABSPATH') || exit;

function cv_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function cv_text($key){
    return sanitize_text_field(cv_field($key));
}
function cv_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function cv_error($message){
    throw new RuntimeException($message);
}
function cv_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))cv_error('Could not save your changes. Please try again.');
    return $id;
}
function cv_message($id,$text){
    $message=['name'=>wp_get_current_user()->display_name,'uid'=>get_current_user_id(),'date'=>current_time('M j, Y · H:i'),'text'=>$text];
    add_post_meta($id,'_cv_message',wp_slash($message));
}
function cv_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))cv_error('Image upload failed. Check the file size and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>2000000)cv_error('Choose a JPG, WebP or PNG image up to 2 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.pathinfo($file['name'],PATHINFO_EXTENSION);
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))cv_error($result['error']);
    return $result['url'];
}
function cv_authenticate($mode){
    $email=sanitize_email(cv_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)cv_error('Enter your email and password.');
    $return=(int)cv_field('return_id');
    if($mode==='join'){
        $name=cv_text('name');
        if(!$name || strlen($pass)<10)cv_error('Enter a name and at least 10 characters for your password.');
        if(is_multisite() || !get_option('users_can_register'))cv_error('Registration is currently closed.');
        $id=wp_insert_user(['user_login'=>'cut_'.wp_generate_password(16,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'role'=>cv_field('role')==='seller'?'cv_seller':'cv_buyer']);
        if(is_wp_error($id))cv_error('Could not create an account with that email. Try logging in.');
        wp_set_auth_cookie($id);
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))cv_error('The email and password did not match.');
    }
    cv_go($return && get_post_type($return)==='cv_editor' && get_post_status($return)==='publish'?get_permalink($return).'#contact':cv_url('account'));
}
function cv_submit_profile($uid){
    if(!cv_seller())cv_error('An editor account is required.');
    $post=cv_profile($uid);
    $name=cv_text('name');
    $about=sanitize_textarea_field(cv_field('about'));
    $data=[];
    foreach(['category','city','service','price','days','software'] as $key){
        $data[$key]=cv_text($key);
        if(!$data[$key])cv_error('Complete all service details.');
    }
    if(!$name || !$about || !in_array($data['category'],array_slice(array_keys(CV_CATEGORIES),1),true))cv_error('Please complete your profile.');
    if(!ctype_digit($data['price']) || $data['price']<1 || $data['price']>99999 || !ctype_digit($data['days']) || $data['days']<1 || $data['days']>90)cv_error('Check your price and delivery time.');
    $data['video']=esc_url_raw(cv_field('video'),['https']);
    if(!preg_match('~^https://[^ ]+\.mp4(\?.*)?$~i',$data['video']))cv_error('Add a public HTTPS link to your MP4 reel.');
    $data['cover']=cv_image('cover',$post?cv_meta($post,'cover'):'');
    $data['photo']=cv_image('photo',$post?cv_meta($post,'photo'):'');
    if(!$data['photo'] || !$data['cover'])cv_error('Please upload both a photo and a reel cover.');
    $id=cv_save(['ID'=>$post->ID??0,'post_author'=>$uid,'post_type'=>'cv_editor','post_title'=>$name,'post_content'=>$about,'post_status'=>'pending']);
    foreach($data as $k=>$v)cv_set($id,$k,$v);
    cv_go(cv_url('account',['tab'=>'profile','sent'=>1]));
}
function cv_contact($uid,$mode,$text){
    $editor=get_post((int)cv_field('editor'));
    if(!$editor || $editor->post_type!=='cv_editor' || $editor->post_status!=='publish' || (int)$editor->post_author===$uid)cv_error('This profile is unavailable.');
    if(!$text)cv_error('Include a message for the editor.');
    $deadline='';
    if($mode==='book'){
        $deadline=cv_text('deadline');
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$deadline,wp_timezone());
        $first=current_datetime()->modify('+'.(int)cv_meta($editor,'days').' days')->format('Y-m-d');
        if(!$date || $date->format('Y-m-d')!==$deadline || $deadline<$first)cv_error('Choose a deadline that allows for the delivery time.');
    }
    $state=$deadline?'Requested':'Enquiry';
    $id=cv_save(['post_type'=>'cv_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$editor->ID,
        'post_title'=>$editor->post_title.' · '.wp_get_current_user()->display_name.' · '.$state]);
    foreach(['seller'=>$editor->post_author,'state'=>$state,'deadline'=>$deadline,'price'=>cv_meta($editor,'price'),'service'=>cv_meta($editor,'service')] as $key=>$v)cv_set($id,$key,$v);
    cv_message($id,$text);
    cv_go(cv_url('account',['thread'=>$id]));
}
function cv_conversation($uid,$mode,$text){
    $id=(int)cv_field('thread');
    $thread=get_post($id);
    if(!cv_access($thread,$uid))cv_error('Conversation unavailable.');
    $provider=$uid===(int)cv_meta($thread,'seller');
    $state=cv_meta($thread,'state');
    if($mode==='reply' && $text){
        cv_message($id,$text);
    }elseif($mode==='change'){
        $next=cv_text('state');
        if(!isset(cv_transitions($state,$provider)[$next]) || !update_post_meta($id,'_cv_state',$next,$state))cv_error('This action is no longer available.');
        cv_message($id,'Booking status changed to '.strtolower($next).'.');
    }elseif($mode==='review' && !$provider && $state==='Completed' && $text && in_array(cv_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_cv_review','pending',true))cv_error('You already reviewed this booking.');
        $review=cv_save(['post_type'=>'cv_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        cv_set($review,'stars',(int)cv_field('stars'));
        cv_set($review,'booking',$id);
        cv_set($id,'review',$review);
    }else cv_error('Complete the form and try again.');
    cv_go(cv_url('account',['thread'=>$id]));
}
add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())cv_go(cv_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())cv_go(cv_url('account'));
    $mode=cv_text('cv_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(cv_field('cv_nonce'),'cv_market'))cv_error('Refresh the page and try again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))cv_authenticate($mode);
        if(!$uid)cv_go(cv_url('login'));
        if($mode==='profile')cv_submit_profile($uid);
        $text=sanitize_textarea_field(cv_field('message'));
        if(in_array($mode,['book','enquire'],true))cv_contact($uid,$mode,$text);
        cv_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['cv_notice']=$e->getMessage();
    }
});
