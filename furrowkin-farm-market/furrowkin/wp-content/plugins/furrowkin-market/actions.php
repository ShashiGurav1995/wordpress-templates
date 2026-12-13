<?php
defined('ABSPATH') || exit;

function fk_input($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function fk_require($condition,$message='Check the fields and try again.'){
    if(!$condition) throw new RuntimeException($message);
}
function fk_fields(...$keys){
    foreach($keys as $key) fk_require(fk_input($key)!=='','Please complete all required fields.');
}
function fk_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function fk_create($type,$title,$body,$fields=[],$parent=0,$status='pending',$author=0){
    $id=wp_insert_post(wp_slash(['post_type'=>'fk_'.$type,'post_title'=>$title,'post_content'=>$body,'post_status'=>$status,'post_parent'=>$parent,'post_author'=>$author ?: get_current_user_id()]),true);
    fk_require(!is_wp_error($id),'Could not save your changes.');
    foreach($fields as $key=>$value) fk_set($id,$key,$value);
    return $id;
}
function fk_photo(){
    if(empty($_FILES['photo']['name'])) return 0;
    $file=$_FILES['photo'];
    fk_require(!$file['error'] && $file['size']<4*1024*1024 && in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true),'Choose a JPEG, PNG or WebP under 4 MB.');
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/file.php';
    $id=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    fk_require(!is_wp_error($id),'Photo upload failed. Please choose a different image.');
    return $id;
}
function fk_message($id,$uid,$body){
    add_post_meta($id,'_fk_message',wp_slash([get_userdata($uid)->display_name,wp_date('M j, g:i a'),$body]));
}
function fk_save_offer($farm,$uid){
    $id=absint(fk_input('id'));
    if($id){
        $old=get_post($id);
        fk_require($old && $old->post_type==='fk_produce' && (int)$old->post_parent===$farm->ID && (int)$old->post_author===$uid && $old->post_status!=='trash');
        if(fk_input('intent')==='hide'){
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            return;
        }
    }
    fk_fields('title','description','category','price','unit');
    $category=fk_input('category');
    $unit=fk_input('unit');
    $price=fk_input('price');
    fk_require(in_array($category,array_slice(FK_CATEGORIES,1),true) && in_array($unit,FK_UNITS,true));
    fk_require(preg_match('/^\d{1,5}(\.\d{1,2})?$/',$price) && $price>0,'Enter a positive price in dollars.');
    $fields=['category'=>$category,'cents'=>(int)round((float)$price*100),'unit'=>$unit];
    $photo=fk_photo();
    fk_require($photo || ($id && (has_post_thumbnail($id) || fk_meta($id,'image'))),'Include a photo of your produce.');
    if(!$id){
        $id=fk_create('produce',fk_input('title'),fk_input('description'),$fields,$farm->ID);
    }else{
        wp_update_post(wp_slash(['ID'=>$id,'post_status'=>'pending','post_title'=>fk_input('title'),'post_content'=>fk_input('description')]));
        foreach($fields as $key=>$value) fk_set($id,$key,$value);
    }
    if($photo) set_post_thumbnail($id,$photo);
}
function fk_open_thread($intent,$uid){
    $item=get_post(absint(fk_input('item')));
    fk_require($item && $item->post_type==='fk_produce' && $item->post_status==='publish','This item is unavailable.');
    $farm=get_post($item->post_parent);
    fk_require($farm && $farm->post_status==='publish' && $farm->post_type==='fk_farm' && (int)$farm->post_author!==$uid,'Choose an item from another farm.');
    $fields=['seller'=>$farm->post_author,'state'=>'Enquiry','farm'=>$farm->ID];
    if($intent==='book'){
        $qty=(int)fk_input('quantity');
        $date=fk_input('date');
        fk_require($qty>=1 && $qty<=99 && isset(fk_dates($farm)[$date]),'Select an available date and quantity.');
        $fields=['state'=>'Requested','quantity'=>$qty,'date'=>$date,'unit'=>fk_meta($item,'unit'),'total'=>fk_total($item,$qty),'pickup'=>fk_meta($farm,'pickup')]+$fields;
    }else{
        fk_fields('message');
    }
    $id=fk_create('thread',$item->post_title,'',$fields,$item->ID,'private');
    if(fk_input('message')!=='') fk_message($id,$uid,fk_input('message'));
    fk_go(fk_url('account',['thread'=>$id]));
}
function fk_manage_thread($intent,$uid){
    $id=absint(fk_input('id'));
    $thread=get_post($id);
    fk_require($id && fk_thread_access($thread,$uid),'This conversation is unavailable.');
    $seller=(int)fk_meta($id,'seller')===$uid;
    $state=fk_meta($id,'state');
    if($intent==='reply'){
        fk_fields('message');
        fk_message($id,$uid,fk_input('message'));
    }elseif($intent==='review'){
        $stars=(int)fk_input('stars');
        fk_fields('message');
        fk_require(!$seller && $state==='Collected' && $stars>=1 && $stars<=5 && !fk_meta($id,'review'),'A review requires a completed pickup.');
        $rid=fk_create('review',$thread->post_title,fk_input('message'),['booking'=>$id,'stars'=>$stars],fk_meta($id,'farm'));
        fk_set($id,'review',$rid);
    }else{
        $allowed=$seller ? ['Requested'=>['Confirmed','Declined'],'Confirmed'=>['Collected','Cancelled']] : ['Requested'=>['Cancelled'],'Confirmed'=>['Cancelled']];
        $next=fk_input('state');
        fk_require(in_array($next,$allowed[$state]??[],true),'This request has already changed.');
        fk_require(update_post_meta($id,'_fk_state',$next,$state),'Please refresh the conversation.');
    }
    fk_go(fk_url('account',['thread'=>$id]));
}
function fk_process($intent){
    fk_require(wp_verify_nonce(fk_input('token'),'fk_'.$intent),'This form expired. Refresh and try again.');
    $uid=get_current_user_id();
    if(!$uid && in_array($intent,['join','login'],true)){
        fk_fields('email','password');
        $email=fk_input('email');
        $password=wp_unslash($_POST['password']);
        if($intent==='join'){
            fk_fields('name');
            fk_require(is_email($email) && strlen($password)>=10 && !fk_input('website'),'Use a valid email and a password with at least 10 characters.');
            $seller=fk_input('role')==='seller';
            if($seller) fk_fields('farm');
            $uid=wp_insert_user(['user_login'=>'member_'.wp_generate_password(16,false),'user_email'=>$email,'display_name'=>fk_input('name'),'user_pass'=>$password,'role'=>$seller?'fk_seller':'fk_buyer']);
            fk_require(!is_wp_error($uid),'Could not create this account. If you already have one, log in.');
            if($seller) fk_create('farm',fk_input('farm'),'',[],0,'draft',$uid);
            wp_set_auth_cookie($uid,true);
        }else{
            $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
            fk_require(!is_wp_error($user),'Email or password incorrect.');
        }
        $return=absint(fk_input('return'));
        fk_go($return && get_post_type($return)==='fk_produce' ? get_permalink($return) : fk_url('account'));
    }
    fk_require($uid,'Please log in first.');
    if($intent==='save'){
        $id=absint(fk_input('item'));
        fk_require(get_post_type($id)==='fk_produce' && get_post_status($id)==='publish');
        $saved=fk_saved();
        $saved=in_array($id,$saved,true)?array_diff($saved,[$id]):array_merge($saved,[$id]);
        update_user_meta($uid,'fk_saved',array_values($saved));
        if(fk_input('ajax')) wp_send_json_success(['saved'=>in_array($id,$saved,true)]);
        fk_go(wp_get_referer() ?: fk_url('saved'));
    }
    if(in_array($intent,['book','ask'],true)) fk_open_thread($intent,$uid);
    if(in_array($intent,['reply','review','status'],true)) fk_manage_thread($intent,$uid);
    if($intent==='sell' && in_array('fk_buyer',wp_get_current_user()->roles,true)){
        fk_fields('farm');
        wp_get_current_user()->set_role('fk_seller');
        fk_create('farm',fk_input('farm'),'',[],0,'draft');
        fk_go(fk_url('account'));
    }
    $farm=fk_farm($uid);
    fk_require($farm && in_array('fk_seller',wp_get_current_user()->roles,true),'A seller account is required.');
    if($intent==='profile'){
        fk_fields('farm','description','pickup','town');
        $days=array_values(array_intersect(FK_DAYS,array_filter((array)($_POST['days']??[]),'is_string')));
        fk_require($days && in_array(fk_input('town'),array_slice(FK_TOWNS,1),true),'Choose a pickup town and at least one day.');
        $photo=fk_photo();
        wp_update_post(wp_slash(['ID'=>$farm->ID,'post_title'=>fk_input('farm'),'post_content'=>fk_input('description'),'post_status'=>'pending']));
        foreach(['days'=>$days,'town'=>fk_input('town'),'pickup'=>fk_input('pickup')] as $key=>$value) fk_set($farm,$key,$value);
        if($photo) set_post_thumbnail($farm->ID,$photo);
    }elseif(in_array($intent,['offer','hide'],true)){
        fk_save_offer($farm,$uid);
    }else fk_require(false);
    fk_go(fk_url('account',['updated'=>$intent]));
}
add_action('template_redirect',function(){
    if(empty($_POST['intent'])) return;
    try{
        fk_process(fk_input('intent'));
    }catch(RuntimeException $e){
        if(fk_input('ajax')) wp_send_json_error($e->getMessage(),400);
        $GLOBALS['fk_error']=$e->getMessage();
    }
},2);
