<?php
defined('ABSPATH') || exit;

function bf_post($key){
    $v=$_POST[$key]??'';
    return is_string($v) ? sanitize_text_field(wp_unslash($v)) : '';
}
function bf_text($key,$max=2000){
    $v=is_string($_POST[$key]??null) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
    return mb_substr(trim($v),0,$max);
}
function bf_int($key,$min,$max){
    $v=filter_var(bf_post($key),FILTER_VALIDATE_INT);
    if($v===false || $v<$min || $v>$max) bf_fail();
    return $v;
}
function bf_pick($key,$options){
    $v=bf_post($key);
    if(!in_array($v,$options,true)) bf_fail();
    return $v;
}
function bf_many($key,$options){
    $in=array_map(fn($x)=>is_string($x)?sanitize_key($x):'',(array)($_POST[$key]??[]));
    return array_values(array_intersect($options,$in));
}
function bf_date($key,$from,$days){
    $v=bf_post($key);
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$v,wp_timezone());
    if(!$d || $d->format('Y-m-d')!==$v) bf_fail();
    $today=current_datetime()->setTime(0,0);
    if($d<$from->setTime(0,0) || $d>$today->modify("+$days days")) bf_fail('dates');
    return $v;
}
function bf_go($url,$notice=''){
    wp_safe_redirect($notice ? add_query_arg('notice',$notice,$url) : $url,303);
    exit;
}
function bf_fail($code='invalid'){
    $ref=wp_get_referer() ?: bf_url();
    bf_go(remove_query_arg('notice',$ref),$code);
}
function bf_return(){
    $id=absint(bf_post('back'));
    if(bf_intro_live($id)) return bf_url('roommates').'#intro-'.$id;
    return $id && bf_verified($id) ? get_permalink($id) : bf_url('account');
}
function bf_thread_url($id,$notice){
    return add_query_arg(['thread'=>$id,'notice'=>$notice],bf_url('account')).'#thread-'.$id;
}

function bf_auth($mode){
    if(is_user_logged_in()) bf_go(bf_url('account'));
    $email=sanitize_email(bf_post('email'));
    $pass=isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if(!is_email($email) || !$pass) bf_fail();
    if($mode==='join'){
        $name=mb_substr(bf_post('fullname'),0,60);
        if(!$name || strlen($pass)<10 || strlen($pass)>256 || is_multisite()) bf_fail();
        if(email_exists($email)) bf_fail('exists');
        $role=bf_post('role')==='host' ? 'bf_host' : 'bf_student';
        $id=wp_insert_user(['user_login'=>'ivy_'.strtolower(wp_generate_password(12,false)),'display_name'=>$name,'first_name'=>$name,'user_email'=>$email,'user_pass'=>$pass,'role'=>$role]);
        if(is_wp_error($id)) bf_fail('exists');
        wp_set_auth_cookie($id,true,is_ssl());
        if($role==='bf_host') bf_go(bf_url('account'),'welcome-host');
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
        if(is_wp_error($user)) bf_fail('login');
    }
    bf_go(bf_return());
}

function bf_profile(){
    $uid=get_current_user_id();
    if(!bf_is('student') && !bf_is('host')) bf_fail();
    $name=mb_substr(bf_post('fullname'),0,60);
    if(!$name) bf_fail();
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>$name]);
    update_user_meta($uid,'bf_tagline',mb_substr(bf_post('tagline'),0,80));
    update_user_meta($uid,'bf_about',bf_text('about',800));
    update_user_meta($uid,'bf_habits',bf_many('habits',array_keys(BF_HABITS)));
    if(bf_is('host')) update_user_meta($uid,'bf_reply',bf_pick('reply',['within an hour','within a few hours','within a day']));
    bf_go(bf_url('account'),'profile');
}

/** A separately moderated introduction never publishes private account fields. */
function bf_save_intro($mode){
    if(!bf_is('student')) bf_fail();
    $uid=get_current_user_id();
    $intro=bf_intro($uid);
    if($mode==='withdraw'){
        if(!$intro || !wp_update_post(['ID'=>$intro->ID,'post_status'=>'draft'])) bf_fail();
        bf_go(bf_url('account'),'withdrawn');
    }
    $name=mb_substr(bf_post('nickname'),0,40);
    $body=bf_text('intro',500);
    if(!$name || !$body) bf_fail();
    $meta=[
        'campus'=>bf_pick('campus',BF_CAMPUSES),
        'rent'=>bf_int('budget',200,6000),
        'habits'=>bf_many('habits',array_keys(BF_HABITS)),
    ];
    $id=wp_insert_post(wp_slash([
        'ID'=>$intro->ID??0,'post_type'=>'bf_intro','post_status'=>'pending',
        'post_author'=>$uid,'post_title'=>$name,'post_content'=>$body,
    ]),true);
    if(is_wp_error($id)) bf_fail();
    bf_set($id,$meta);
    bf_go(bf_url('account'),'intro');
}

function bf_photos(){
    if(empty($_FILES['photos']['name']) || !is_array($_FILES['photos']['name'])) return [];
    $f=$_FILES['photos'];
    $files=[];
    foreach($f['name'] as $i=>$name){
        if($name==='' && (int)$f['error'][$i]===UPLOAD_ERR_NO_FILE) continue;
        $files[]=['name'=>$name,'type'=>$f['type'][$i],'tmp_name'=>$f['tmp_name'][$i],'error'=>$f['error'][$i],'size'=>$f['size'][$i]];
    }
    if(count($files)>4) bf_fail('image');
    foreach($files as $file){
        if($file['error'] || $file['size']>4194304 || !is_uploaded_file($file['tmp_name'])) bf_fail('image');
        $info=wp_getimagesize($file['tmp_name']);
        if(!$info || !in_array($info['mime'],['image/jpeg','image/png','image/webp'],true) || $info[0]*$info[1]>24000000) bf_fail('image');
    }
    if(!$files) return [];
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    $ids=[];
    foreach($files as $i=>$file){
        $_FILES['bf_photo_'.$i]=$file;
        $id=media_handle_upload('bf_photo_'.$i,0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
        if(is_wp_error($id)){
            foreach($ids as $done) wp_delete_attachment($done,true);
            bf_fail('image');
        }
        $ids[]=$id;
    }
    return $ids;
}

function bf_room_save(){
    if(!bf_is('host')) bf_fail();
    $uid=get_current_user_id();
    $rid=absint(bf_post('room'));
    if($rid && (get_post_type($rid)!=='bf_room' || (int)get_post_field('post_author',$rid)!==$uid)) bf_fail();
    if(!$rid && count(bf_own_rooms())>=5) bf_fail('limit');
    $data=[
        'area'=>bf_pick('area',BF_AREAS),'campus'=>bf_pick('campus',BF_CAMPUSES),
        'type'=>bf_pick('type',BF_TYPES),'term'=>bf_pick('term',BF_TERMS),
        'rent'=>bf_int('rent',200,6000),'deposit'=>bf_int('deposit',0,12000),
        'minutes'=>bf_int('minutes',1,90),'housemates'=>bf_int('housemates',0,8),
        'start'=>bf_int('start',9,20),'end'=>bf_int('end',9,20),
        'available'=>bf_date('available',current_datetime(),400),
        'habits'=>bf_many('habits',array_keys(BF_HABITS)),'perks'=>bf_many('perks',array_keys(BF_PERKS)),
        'days'=>array_values(array_intersect(array_keys(BF_DAYS),array_map('absint',(array)($_POST['days']??[])))),
    ];
    $title=mb_substr(bf_post('headline'),0,90);
    $body=bf_text('description',2000);
    if(mb_strlen($title)<8 || !$body || !$data['days'] || $data['start']>$data['end']) bf_fail();
    $photos=bf_photos();
    if(!$rid && !$photos) bf_fail('image');
    $id=wp_insert_post(wp_slash(['ID'=>$rid,'post_type'=>'bf_room','post_status'=>'pending','post_title'=>$title,'post_content'=>$body,'post_author'=>$uid]),true);
    if(is_wp_error($id)) bf_fail();
    if($photos){
        foreach(bf_gallery($id) as $old) wp_delete_attachment($old,true);
        $data['gallery']=$photos;
        set_post_thumbnail($id,$photos[0]);
        foreach($photos as $p) wp_update_post(['ID'=>$p,'post_parent'=>$id]);
    }
    bf_set($id,$data);
    delete_post_meta($id,'_bf_checked');
    bf_go(bf_url('account'),'submitted');
}

function bf_send($thread,$body){
    global $wpdb;
    return $wpdb->insert($wpdb->prefix.'bf_messages',['thread'=>$thread,'sender'=>get_current_user_id(),'body'=>$body,'sent'=>current_time('mysql')]);
}

function bf_request($kind){
    global $wpdb;
    $id=absint(bf_post('room'));
    $message=bf_text('message',1500);
    $peer=$kind==='enquiry' && bf_intro_live($id);
    if(!bf_is('student') || (!$peer && !bf_verified($id)) || ($kind==='enquiry' && !$message)) bf_fail();
    $host=(int)get_post_field('post_author',$id);
    $uid=get_current_user_id();
    if(!$host || $host===$uid) bf_fail();
    $table=$wpdb->prefix.'bf_threads';
    $open=$wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE student=%d AND room=%d AND kind=%s AND state IN ('open','requested','accepted')",$uid,$id,$kind));
    if($open){
        if($kind==='enquiry'){
            if(!bf_send($open,$message)) bf_fail();
            bf_go(bf_thread_url($open,'replied'));
        }
        bf_go(bf_thread_url($open,'duplicate'));
    }
    $row=['student'=>$uid,'host'=>$host,'room'=>$id,'kind'=>$kind,'rent'=>(int)bf_meta($id,'rent'),'deposit'=>(int)bf_meta($id,'deposit'),'state'=>$kind==='enquiry'?'open':'requested','created'=>current_time('mysql')];
    if($kind==='viewing'){
        $date=bf_post('date');
        $hour=(int)bf_post('hour');
        if(!isset(bf_view_slots($id)[$date]) || $hour<(int)bf_meta($id,'start') || $hour>(int)bf_meta($id,'end')) bf_fail('unavailable');
        $row['slot']=sprintf('%s %02d:00:00',$date,$hour);
        $row['format']=bf_pick('format',['in-person','video']);
        if($wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE reserved=%s",'view-'.$host.'-'.$row['slot']))) bf_fail('unavailable');
        $default='I would like to view this room.';
    }elseif($kind==='reserve'){
        if(bf_taken($id)) bf_fail('unavailable');
        $earliest=max(current_datetime()->modify('+1 day')->setTime(0,0),new DateTimeImmutable(bf_meta($id,'available'),wp_timezone()));
        $row['slot']=bf_date('movein',$earliest,400).' 12:00:00';
        $row['months']=bf_int('months',1,12);
        $default='I would like to reserve this room.';
    }else{
        $default='';
    }
    if(!$wpdb->insert($table,$row)) bf_fail();
    $thread=$wpdb->insert_id;
    if(!bf_send($thread,$message?:$default)){
        $wpdb->delete($table,['id'=>$thread]);
        bf_fail();
    }
    bf_go(bf_thread_url($thread,$kind==='enquiry'?'replied':'sent'));
}

function bf_manage($mode){
    global $wpdb;
    $id=absint(bf_post('thread'));
    $row=$id ? (bf_threads($id)[0]??null) : null;
    if(!$row) bf_fail();
    $host=get_current_user_id()===(int)$row->host;
    $table=$wpdb->prefix.'bf_threads';
    $where=['id'=>$id,'state'=>$row->state];
    $notice='updated';
    if($mode==='reply'){
        $text=bf_text('message',1500);
        if(!$text || !bf_send($id,$text)) bf_fail();
        bf_go(bf_thread_url($id,'replied'));
    }
    if($mode==='review'){
        $scores=[];
        foreach(['stars','accuracy','communication'] as $k) $scores[$k]=bf_int($k,1,5);
        $text=bf_text('message',1200);
        if($host || $row->state!=='completed' || $row->kind==='enquiry' || !$text) bf_fail();
        if(!$wpdb->update($table,['reviewed'=>1],$where+['reviewed'=>0])) bf_fail();
        $rid=wp_insert_post(wp_slash(['post_type'=>'bf_review','post_status'=>'pending','post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]),true);
        if(is_wp_error($rid)){
            $wpdb->update($table,['reviewed'=>0],$where);
            bf_fail();
        }
        bf_set($rid,$scores+['thread'=>$id,'room'=>(int)$row->room,'kind'=>$row->kind==='reserve'?'stay':'viewing']);
        bf_go(bf_thread_url($id,'review'));
    }
    if($mode==='relist'){
        if(!$host || $row->kind!=='reserve' || $row->state!=='completed' || !$row->reserved) bf_fail();
        $wpdb->update($table,['reserved'=>null],$where);
        bf_go(bf_thread_url($id,'relisted'));
    }
    $state=bf_post('state');
    $valid=match($row->state){
        'requested'=>$host?['accepted','declined']:['cancelled'],
        'accepted'=>$host?['completed','cancelled']:['cancelled'],
        default=>[]
    };
    if($row->kind==='enquiry' || !in_array($state,$valid,true)) bf_fail();
    $changes=['state'=>$state];
    $slot=new DateTimeImmutable($row->slot,wp_timezone());
    $now=current_datetime();
    if($state==='accepted'){
        if(!bf_verified($row->room) || $slot<=$now) bf_fail('unavailable');
        $changes['reserved']=$row->kind==='viewing' ? 'view-'.$row->host.'-'.$row->slot : 'room-'.$row->room;
    }
    if($state==='completed'){
        if(($row->kind==='viewing' ? $slot->modify('+30 minutes') : $slot)>$now) bf_fail('early');
        if($row->kind==='viewing') $changes['reserved']=null;
    }
    if(in_array($state,['cancelled','declined'],true)) $changes['reserved']=null;
    $prev=$wpdb->suppress_errors();
    $ok=$wpdb->update($table,$changes,$where);
    $wpdb->suppress_errors($prev);
    if(!$ok) bf_fail('unavailable');
    if($state!=='completed' || $row->kind!=='reserve') bf_send($id,match($state){
        'accepted'=>$row->kind==='viewing'?'Viewing accepted. I will share the exact address here.':'Reservation accepted. Let’s confirm the lease and deposit details here.',
        'declined'=>'Sorry, I can’t accept this request.',
        'cancelled'=>'This request has been cancelled.',
        default=>'Marked as complete.'
    });
    bf_go(bf_thread_url($id,$notice));
}

function bf_report(){
    $id=absint(bf_post('room'));
    $reason=bf_post('reason');
    if(!bf_verified($id) || !isset(BF_REASONS[$reason])) bf_fail();
    $uid=get_current_user_id();
    $dupe=get_posts(['post_type'=>'bf_report','post_status'=>'any','numberposts'=>1,'fields'=>'ids','meta_query'=>[['key'=>'_bf_room','value'=>$id],['key'=>'_bf_reporter','value'=>$uid]]]);
    if(!$dupe){
        $rid=wp_insert_post(wp_slash(['post_type'=>'bf_report','post_status'=>'pending','post_title'=>'Report · '.get_the_title($id),'post_content'=>bf_text('note',600)]),true);
        if(is_wp_error($rid)) bf_fail();
        bf_set($rid,['room'=>$id,'reason'=>$reason,'reporter'=>$uid]);
    }
    bf_go(get_permalink($id),'reported');
}

function bf_handle(){
    check_admin_referer('bf_market');
    $mode=bf_post('mode');
    if(in_array($mode,['login','join'],true)) bf_auth($mode);
    if(!is_user_logged_in()) bf_go(add_query_arg('back',absint(bf_post('room')),bf_url('login')),'signin');
    match($mode){
        'profile'=>bf_profile(),
        'intro','withdraw'=>bf_save_intro($mode),
        'room'=>bf_room_save(),
        'viewing','reserve','enquiry'=>bf_request($mode),
        'reply','review','change','relist'=>bf_manage($mode),
        'report'=>bf_report(),
        default=>bf_fail()
    };
}
add_action('admin_post_bf_market','bf_handle');
add_action('admin_post_nopriv_bf_market','bf_handle');
