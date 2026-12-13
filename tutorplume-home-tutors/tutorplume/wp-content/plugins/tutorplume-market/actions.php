<?php
defined('ABSPATH') || exit;

function tp_post($key){
    $v=$_POST[$key]??'';
    return is_string($v) ? sanitize_text_field(wp_unslash($v)) : '';
}
function tp_text($key){
    return sanitize_textarea_field(wp_unslash(is_string($_POST[$key]??null)?$_POST[$key]:''));
}
function tp_return(){
    $id=absint(tp_post('back'));
    if($id && tp_verified($id)) return get_permalink($id);
    return tp_url('account');
}
function tp_go($url,$notice=''){
    wp_safe_redirect($notice ? add_query_arg('notice',$notice,$url) : $url,303);
    exit;
}
function tp_fail($code='invalid'){
    $ref=wp_get_referer() ?: tp_url();
    tp_go(remove_query_arg('notice',$ref),$code);
}
function tp_auth($mode){
    if(is_user_logged_in()) tp_go(tp_url('account'));
    $email=sanitize_email(tp_post('email'));
    $pass=isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if(!is_email($email) || !$pass) tp_fail();
    if($mode==='join'){
        $name=tp_post('fullname');
        if(!$name || strlen($pass)<10 || strlen($pass)>256 || is_multisite()) tp_fail();
        if(email_exists($email)) tp_fail('exists');
        $id=wp_insert_user(['user_login'=>'plume_'.wp_generate_password(14,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pass,
            'role'=>tp_post('role')==='teacher'?'tp_teacher':'tp_family']);
        if(is_wp_error($id)) tp_fail('exists');
        wp_set_auth_cookie($id,true,is_ssl());
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
        if(is_wp_error($user)) tp_fail('login');
    }
    tp_go(tp_return());
}
function tp_profile(){
    if(!tp_teacher()) tp_fail();
    $post=tp_own();
    $days=array_values(array_intersect(array_keys(TP_DAYS),array_map('absint',(array)($_POST['days']??[]))));
    $data=compact('days');
    foreach(['subject'=>TP_SUBJECTS,'area'=>TP_AREAS,'level'=>TP_LEVELS] as $key=>$options){
        $data[$key]=tp_post($key);
        if(!in_array($data[$key],$options,true)) tp_fail();
    }
    foreach(['price'=>[5,500],'years'=>[0,80],'start'=>[8,20],'end'=>[8,20]] as $key=>[$min,$max]){
        $data[$key]=filter_var(tp_post($key),FILTER_VALIDATE_INT);
        if($data[$key]===false || $data[$key]<$min || $data[$key]>$max) tp_fail();
    }
    $data['qualification']=tp_post('qualification');
    $data['speciality']=tp_post('speciality');
    $name=tp_post('fullname');
    $bio=tp_text('bio');
    if(!$days || !$name || !$bio || !$data['qualification'] || !$data['speciality'] || $data['start']>$data['end']) tp_fail();
    $photo=0;
    if(!empty($_FILES['photo']['name'])){
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>3145728 || !is_uploaded_file($file['tmp_name'])) tp_fail('image');
        $info=wp_getimagesize($file['tmp_name']);
        if(!$info || !in_array($info['mime'],['image/jpeg','image/webp','image/png'],true) || $info[0]*$info[1]>16000000) tp_fail('image');
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $photo=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','webp'=>'image/webp','png'=>'image/png']]);
        if(is_wp_error($photo)) tp_fail('image');
    }
    $id=wp_insert_post(wp_slash(['ID'=>$post->ID??0,'post_type'=>'tp_tutor','post_status'=>'pending','post_title'=>$name,'post_content'=>$bio,'post_author'=>get_current_user_id()]),true);
    if(is_wp_error($id)) tp_fail();
    tp_set($id,$data);
    if($photo) set_post_thumbnail($id,$photo);
    tp_go(tp_url('account'),'submitted');
}
function tp_send($thread,$body){
    global $wpdb;
    return $wpdb->insert($wpdb->prefix.'tp_messages',['thread'=>$thread,'sender'=>get_current_user_id(),'body'=>$body,'sent'=>current_time('mysql')]);
}
function tp_request($booking){
    global $wpdb;
    $id=absint(tp_post('tutor'));
    $message=tp_text('message');
    if(!tp_family() || !tp_verified($id) || (!$booking && !$message)) tp_fail();
    
    $teacher=(int)get_post_field('post_author',$id);
    $lesson=null;
    if($booking){
        $date=tp_post('date');
        $hour=(int)tp_post('hour');
        if(!isset(tp_slots($id)[$date]) || $hour<tp_meta($id,'start') || $hour>tp_meta($id,'end')) tp_fail('unavailable');
        $lesson=sprintf('%s %02d:00:00',$date,$hour);
        if($wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}tp_threads WHERE reserved=%s",$teacher.'-'.$lesson))) tp_fail('unavailable');
    }
    $table=$wpdb->prefix.'tp_threads';
    if(!$wpdb->insert($table,['family'=>get_current_user_id(),'teacher'=>$teacher,'tutor'=>$id,'lesson'=>$lesson,'price'=>tp_meta($id,'price'),'state'=>$booking?'requested':'enquiry'])) tp_fail();
    $thread=$wpdb->insert_id;
    if(!tp_send($thread,$message?:'I would like to book this one-hour lesson.')){
        $wpdb->delete($table,['id'=>$thread]);
        tp_fail();
    }
    tp_go(add_query_arg('thread',$thread,tp_url('account')),'sent');
}
function tp_manage($mode){
    global $wpdb;
    $id=absint(tp_post('thread'));
    $row=$id?(tp_threads($id)[0]??null):null;
    if(!$row) tp_fail();
    $teacher=get_current_user_id()===(int)$row->teacher;
    $table=$wpdb->prefix.'tp_threads';
    $where=['id'=>$id,'state'=>$row->state];
    $notice='updated';
    if($mode==='reply'){
        $text=tp_text('message');
        if(!$text || !tp_send($id,$text)) tp_fail();
    }elseif($mode==='review'){
        $stars=(int)tp_post('stars');
        $text=tp_text('message');
        if($teacher || $row->state!=='completed' || $stars<1 || $stars>5 || !$text) tp_fail();
        if(!$wpdb->update($table,['reviewed'=>1],$where+['reviewed'=>0])) tp_fail();
        $rid=wp_insert_post(wp_slash(['post_type'=>'tp_review','post_status'=>'pending','post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]),true);
        if(is_wp_error($rid)){
            $wpdb->update($table,['reviewed'=>0],$where);
            tp_fail();
        }
        tp_set($rid,['stars'=>$stars,'thread'=>$id,'tutor'=>$row->tutor]);
        $notice='review';
    }else{
        $state=tp_post('state');
        $valid=match($row->state){
            'requested'=>$teacher?['confirmed','declined']:['cancelled'],
            'confirmed'=>$teacher?['completed','cancelled']:['cancelled'],
            default=>[]
        };
        if(!in_array($state,$valid,true)) tp_fail();
        $changes=['state'=>$state];
        $start=new DateTimeImmutable($row->lesson,wp_timezone());
        if($state==='confirmed'){
            if(!tp_verified($row->tutor) || $start<=current_datetime()) tp_fail('unavailable');
            $changes['reserved']=$row->teacher.'-'.$row->lesson;
        }
        if($state==='completed' && $start->modify('+1 hour')>current_datetime()) tp_fail('early');
        if($state==='cancelled') $changes['reserved']=null;
        $prev=$wpdb->suppress_errors();
        $ok=$wpdb->update($table,$changes,$where);
        $wpdb->suppress_errors($prev);
        if(!$ok) tp_fail('unavailable');
    }
    tp_go(add_query_arg('thread',$id,tp_url('account')),$notice);
}
function tp_handle(){
    check_admin_referer('tp_market');
    $mode=tp_post('mode');
    if(in_array($mode,['login','join'],true)) tp_auth($mode);
    if(!is_user_logged_in()) tp_go(add_query_arg('back',absint(tp_post('tutor')),tp_url('login')));
    if($mode==='profile') tp_profile();
    if(in_array($mode,['book','enquire'],true)) tp_request($mode==='book');
    if(in_array($mode,['reply','review','change'],true)) tp_manage($mode);
    tp_fail();
}
add_action('admin_post_tp_market','tp_handle');
add_action('admin_post_nopriv_tp_market','tp_handle');

