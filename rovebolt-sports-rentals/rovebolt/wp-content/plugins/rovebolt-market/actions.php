<?php
defined('ABSPATH') || exit;

function rb_post($key){
    $v=$_POST[$key]??'';
    return is_string($v) ? sanitize_text_field(wp_unslash($v)) : '';
}
function rb_text($key){
    return sanitize_textarea_field(wp_unslash(is_string($_POST[$key]??null)?$_POST[$key]:''));
}
function rb_return(){
    $id=absint(rb_post('back'));
    if($id && rb_live($id)) return get_permalink($id);
    return rb_url('account');
}
function rb_go($url,$notice=''){
    wp_safe_redirect($notice ? add_query_arg('notice',$notice,$url) : $url,303);
    exit;
}
function rb_fail($code='invalid'){
    $ref=wp_get_referer() ?: rb_url();
    rb_go(remove_query_arg('notice',$ref),$code);
}
function rb_auth($mode){
    if(is_user_logged_in()) rb_go(rb_url('account'));
    $email=sanitize_email(rb_post('email'));
    $pass=isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if(!is_email($email) || !$pass) rb_fail();
    if($mode==='join'){
        $name=rb_post('fullname');
        if(!$name || strlen($pass)<10 || strlen($pass)>256 || is_multisite()) rb_fail();
        if(email_exists($email)) rb_fail('exists');
        $id=wp_insert_user(['user_login'=>'rove_'.wp_generate_password(14,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pass,
            'role'=>rb_post('role')==='owner'?'rb_owner':'rb_renter']);
        if(is_wp_error($id)) rb_fail('exists');
        wp_set_auth_cookie($id,true,is_ssl());
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
        if(is_wp_error($user)) rb_fail('login');
    }
    rb_go(rb_return());
}
function rb_listing($profile){
    if(!rb_owner()) rb_fail();
    $shop=rb_own()[0]??null;
    $id=$profile?($shop->ID??0):absint(rb_post('gear'));
    $type=$profile?'rb_shop':'rb_gear';
    if($id && (!in_array($id,wp_list_pluck(rb_own($type),'ID'),true))) rb_fail();
    $name=rb_post('title');
    $desc=rb_text('description');
    $data=[];
    if(!$name || !$desc) rb_fail();
    if(!$profile){
        if(!$shop) rb_fail();
        $data['shop']=$shop->ID;
        foreach(['sport'=>RB_SPORTS,'area'=>RB_AREAS,'condition'=>RB_CONDITIONS] as $key=>$options){
            $data[$key]=rb_post($key);
            if(!in_array($data[$key],$options,true)) rb_fail();
        }
        $data['price']=filter_var(rb_post('price'),FILTER_VALIDATE_INT);
        if($data['price']<1 || $data['price']>5000) rb_fail();
        if(empty($_FILES['photo']['name']) && (!$id || !has_post_thumbnail($id))) rb_fail('image');
    }
    $photo=0;
    if(!empty($_FILES['photo']['name'])){
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>3145728 || !is_uploaded_file($file['tmp_name'])) rb_fail('image');
        $info=wp_getimagesize($file['tmp_name']);
        if(!$info || !in_array($info['mime'],['image/jpeg','image/webp','image/png'],true) || $info[0]*$info[1]>16000000) rb_fail('image');
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','webp'=>'image/webp','png'=>'image/png']]);
        if(is_wp_error($photo)) rb_fail('image');
    }

    $id=wp_insert_post(wp_slash(['ID'=>$id,'post_type'=>$type,'post_status'=>'pending','post_title'=>$name,'post_content'=>$desc,'post_author'=>get_current_user_id()]),true);
    if(is_wp_error($id)) rb_fail();
    rb_set($id,$data);
    if($photo) set_post_thumbnail($id,$photo);
    rb_go(rb_url('account'),'submitted');
}
function rb_send($thread,$body){
    global $wpdb;
    return $wpdb->insert($wpdb->prefix.'rb_messages',['thread'=>$thread,'sender'=>get_current_user_id(),'body'=>$body,'sent'=>current_time('mysql')]);
}
function rb_request($booking){
    global $wpdb;
    $id=absint(rb_post('gear'));
    $message=rb_text('message');
    if(!rb_renter() || !rb_live($id) || (!$booking && !$message)) rb_fail();
    
    $owner=(int)get_post_field('post_author',$id);

    $pickup=$return=null;
    $total=0;
    if($booking){
        $pickup=rb_post('pickup');
        $return=rb_post('return_on');
        $days=rb_dates($pickup,$return);
        if(!$days || $pickup<current_time('Y-m-d') || $return>rb_last_date() || array_intersect($days,rb_busy($id))) rb_fail('unavailable');
        $total=count($days)*(int)rb_meta($id,'price');
    }
    $table=$wpdb->prefix.'rb_threads';
    if(!$wpdb->insert($table,['renter'=>get_current_user_id(),'owner'=>$owner,'gear'=>$id,'pickup'=>$pickup,'return_on'=>$return,'price'=>$total,'state'=>$booking?'requested':'enquiry'])) rb_fail();
    $thread=$wpdb->insert_id;
    if(!rb_send($thread,$message?:'I would like to rent this gear on the dates shown.')){
        $wpdb->delete($table,['id'=>$thread]);
        rb_fail();
    }
    rb_go(add_query_arg('thread',$thread,rb_url('account')),'sent');
}
function rb_manage($mode){
    global $wpdb;
    $id=absint(rb_post('thread'));
    $row=$id?(rb_threads($id)[0]??null):null;
    if(!$row) rb_fail();
    $owner=get_current_user_id()===(int)$row->owner;
    $table=$wpdb->prefix.'rb_threads';
    $where=['id'=>$id,'state'=>$row->state];
    $notice='updated';
    if($mode==='reply'){
        $text=rb_text('message');
        if(!$text || !rb_send($id,$text)) rb_fail();
    }elseif($mode==='review'){
        $stars=(int)rb_post('stars');
        $text=rb_text('message');
        if($owner || $row->state!=='completed' || $stars<1 || $stars>5 || !$text) rb_fail();
        if(!$wpdb->update($table,['reviewed'=>1],$where+['reviewed'=>0])) rb_fail();
        $rid=wp_insert_post(wp_slash(['post_type'=>'rb_review','post_status'=>'pending','post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]),true);
        if(is_wp_error($rid)){
            $wpdb->update($table,['reviewed'=>0],$where);
            rb_fail();
        }
        rb_set($rid,['stars'=>$stars,'thread'=>$id,'gear'=>$row->gear]);
        $notice='review';
    }else{
        $state=rb_post('state');
        $valid=match($row->state){
            'requested'=>$owner?['confirmed','declined']:['cancelled'],
            'confirmed'=>$owner?['completed','cancelled']:['cancelled'],
            default=>[]
        };
        if(!in_array($state,$valid,true)) rb_fail();

        if($state==='confirmed' && (!rb_live($row->gear) || $row->pickup<current_time('Y-m-d'))) rb_fail('unavailable');
        if($state==='completed' && $row->return_on>current_time('Y-m-d')) rb_fail('early');

        // Reserve all inclusive dates atomically. The calendar key rejects overlapping approvals.
        $calendar=$wpdb->prefix.'rb_calendar';
        $prev=$wpdb->suppress_errors();
        $wpdb->query('START TRANSACTION');
        $ok=$wpdb->update($table,['state'=>$state],$where);
        if($ok && $state==='confirmed'){
            $dates=rb_dates($row->pickup,$row->return_on);
            $ok=(bool)$dates;
            foreach($dates as $day){
                if(!$wpdb->insert($calendar,['gear'=>$row->gear,'booked_day'=>$day,'thread'=>$id])){
                    $ok=false;
                    break;
                }
            }
        }
        if($ok && $state==='cancelled') $ok=$wpdb->delete($calendar,['thread'=>$id])!==false;
        $wpdb->query($ok?'COMMIT':'ROLLBACK');
        $wpdb->suppress_errors($prev);
        if(!$ok) rb_fail('unavailable');
    }
    rb_go(add_query_arg('thread',$id,rb_url('account')),$notice);
}
function rb_handle(){
    check_admin_referer('rb_market');
    $mode=rb_post('mode');
    if(in_array($mode,['login','join'],true)) rb_auth($mode);
    if(!is_user_logged_in()) rb_go(add_query_arg('back',absint(rb_post('gear')),rb_url('login')));
    if(in_array($mode,['profile','listing'],true)) rb_listing($mode==='profile');
    if(in_array($mode,['book','enquire'],true)) rb_request($mode==='book');
    if(in_array($mode,['reply','review','change'],true)) rb_manage($mode);
    rb_fail();
}
add_action('admin_post_rb_market','rb_handle');
add_action('admin_post_nopriv_rb_market','rb_handle');
