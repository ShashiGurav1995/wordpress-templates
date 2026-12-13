<?php
defined('ABSPATH') || exit;

function wgb_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function wgb_text($key){
    return sanitize_text_field(wgb_field($key));
}
function wgb_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function wgb_error($message){
    throw new RuntimeException($message);
}
function wgb_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))wgb_error('Could not save your changes. Please try again.');
    return $id;
}
function wgb_message($id,$text){
    $message=['name'=>wp_get_current_user()->display_name,'uid'=>get_current_user_id(),'date'=>current_time('M j, Y · H:i'),'text'=>$text];
    add_post_meta($id,'_wgb_message',wp_slash($message));
}
function wgb_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))wgb_error('Image upload failed. Check the file size and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>2000000)wgb_error('Choose a JPG, WebP or PNG image up to 2 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.pathinfo($file['name'],PATHINFO_EXTENSION);
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))wgb_error($result['error']);
    return $result['url'];
}
function wgb_authenticate($mode){
    $email=sanitize_email(wgb_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)wgb_error('Enter your email and password.');
    $return=(int)wgb_field('return_id');
    if($mode==='join'){
        $name=wgb_text('name');
        if(!$name || strlen($pass)<10)wgb_error('Enter a name and at least 10 characters for your password.');
        if(is_multisite() || !get_option('users_can_register'))wgb_error('Registration is currently closed.');
        $id=wp_insert_user(['user_login'=>'wag_'.wp_generate_password(16,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'role'=>wgb_field('role')==='seller'?'wgb_seller':'wgb_buyer']);
        if(is_wp_error($id))wgb_error('Could not create an account with that email. Try logging in.');
        wp_set_auth_cookie($id);
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))wgb_error('The email and password did not match.');
    }
    wgb_go($return && get_post_type($return)==='wgb_sitter' && get_post_status($return)==='publish'?add_query_arg(urlencode_deep(wgb_context()),get_permalink($return)).'#contact':wgb_url('account'));
}
function wgb_context(){
    $values=[];
    foreach(['care','pet_type','start_date','end_date','intent'] as $key){
        $values[$key]=wgb_text($key)?:wgb_query($key);
    }
    return array_filter($values);
}
function wgb_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}
function wgb_submit_profile($uid){
    if(!wgb_seller())wgb_error('A sitter account is required.');
    $p=wgb_profile($uid);
    $name=wgb_text('name');
    $about=sanitize_textarea_field(wgb_field('about'));
    $area=wgb_text('area');
    $experience=wgb_text('experience');
    $pets=wgb_multiselect('pets',['Dog','Cat']);
    $days=wgb_multiselect('days',WGB_DAYS);
    $rates=[];
    foreach(array_keys(WGB_SERVICES) as $i=>$service){
        $price=wgb_text('rate'.$i);
        if($price==='')continue;
        if(!ctype_digit($price) || $price<1 || $price>999)wgb_error('Enter a whole dollar rate between $1 and $999 for each service.');
        $rates[$service]=(int)$price;
    }
    if(!$name || !$about || !in_array($area,WGB_AREAS,true) || !ctype_digit($experience) || $experience>80)wgb_error('Please complete your profile.');
    if(!$pets || !$days || !$rates)wgb_error('Choose at least one pet type, service rate and available day.');
    if(!in_array('Dog',$pets,true) && isset($rates['Dog walking']))wgb_error('Dog walking requires dogs to be selected.');
    if($pets===['Dog','Cat'] && array_keys($rates)===['Dog walking'])wgb_error('Add a service for cats or deselect Cat.');
    $photo=wgb_image('photo',$p?wgb_meta($p,'photo'):'');
    if(!$photo)wgb_error('Choose a profile photo.');
    $id=wgb_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'wgb_sitter','post_title'=>$name,'post_content'=>$about,'post_status'=>'pending']);
    foreach(compact('area','experience','pets','days','rates','photo') as $k=>$v)wgb_set($id,$k,$v);
    wgb_go(wgb_url('account',['tab'=>'profile']));
}
function wgb_contact($uid,$mode,$text){
    $sitter=get_post((int)wgb_field('sitter_id'));
    if(!$sitter || $sitter->post_type!=='wgb_sitter' || $sitter->post_status!=='publish' || (int)$sitter->post_author===$uid)wgb_error('This listing is unavailable.');
    if(!$text)wgb_error('Include a message for your sitter.');
    $service=wgb_text('care');
    $pet=wgb_text('pet_type');
    $rates=wgb_rates($sitter,$pet);
    if(!isset($rates[$service]) || !in_array($pet,wgb_meta($sitter,'pets'),true))wgb_error('Choose a service for your pet type.');
    $dates=[];
    if($mode==='book'){
        $dates=wgb_dates(wgb_text('start_date'),wgb_text('end_date'));
        if(!wgb_available($sitter,$dates))wgb_error('Choose up to 31 available dates starting today or later. Check the sitter’s schedule.');
    }
    $state=$dates?'Requested':'Enquiry';
    $seller=$sitter->post_author;
    $total=$rates[$service]*count($dates);
    $id=wgb_save(['post_type'=>'wgb_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$sitter->ID,
        'post_title'=>$sitter->post_title.' · '.wp_get_current_user()->display_name.' · '.$service]);
    foreach(compact('seller','state','service','pet','dates','total') as $key=>$v)wgb_set($id,$key,$v);
    wgb_message($id,$text);
    wgb_go(wgb_url('account',['thread'=>$id]));
}
function wgb_reserve($thread){
    $sitter=get_post($thread->post_parent);
    $dates=wgb_meta($thread,'dates');
    if(!$sitter || $sitter->post_status!=='publish' || !wgb_available($sitter,$dates))wgb_error('This request is outside your availability or the dates are already booked.');
    foreach($dates as $date=>$day){
        if(!add_option(wgb_slot($sitter->ID,$date),$thread->ID,'',false)){
            wgb_release($thread);
            wgb_error('These dates have already been booked.');
        }
    }
}
function wgb_conversation($uid,$mode,$text){
    $id=(int)wgb_field('thread');
    $thread=get_post($id);
    if(!wgb_access($thread,$uid))wgb_error('Conversation unavailable.');
    $provider=$uid===(int)wgb_meta($thread,'seller');
    $state=wgb_meta($thread,'state');
    if($mode==='reply' && $text){
        wgb_message($id,$text);
    }elseif($mode==='change'){
        $next=wgb_text('state');
        if(!isset(wgb_transitions($state,$provider,$thread)[$next]))wgb_error('This action is unavailable.');
        if($next==='Confirmed')wgb_reserve($thread);
        if(!update_post_meta($id,'_wgb_state',$next,$state)){
            if($next==='Confirmed')wgb_release($thread);
            wgb_error('This request has already changed.');
        }
        if($next==='Cancelled')wgb_release($thread);
        wgb_message($id,'Booking status changed to '.strtolower($next).'.');
    }elseif($mode==='review' && !$provider && $state==='Completed' && $text && in_array(wgb_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_wgb_review','pending',true))wgb_error('You already reviewed this booking.');
        $review=wgb_save(['post_type'=>'wgb_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        wgb_set($review,'stars',(int)wgb_field('stars'));
        wgb_set($review,'booking',$id);
        wgb_set($id,'review',$review);
    }else wgb_error('Complete the form and try again.');
    wgb_go(wgb_url('account',['thread'=>$id]));
}
add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())wgb_go(wgb_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())wgb_go(wgb_url('account'));
    $mode=wgb_text('wgb_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(wgb_field('wgb_nonce'),'wgb_market'))wgb_error('Refresh the page and try again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))wgb_authenticate($mode);
        if(!$uid)wgb_go(wgb_url('login'));
        if($mode==='profile')wgb_submit_profile($uid);
        $text=sanitize_textarea_field(wgb_field('message'));
        if(in_array($mode,['book','enquire'],true))wgb_contact($uid,$mode,$text);
        wgb_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['wgb_notice']=$e->getMessage();
    }
});
