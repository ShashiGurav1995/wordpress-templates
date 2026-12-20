<?php
defined('ABSPATH') || exit;

// Post/redirect/get keeps form submissions out of the navigation history.
function rl_go($params=[],$notice='') {
    if($notice) $params['notice']=$notice;
    wp_safe_redirect(rl_url($params),303);
    exit;
}
function rl_error($message) {
    wp_die(esc_html($message),'Riffloft',['response'=>400,'back_link'=>true]);
}
function rl_account($action) {
    $email=sanitize_email(rl_field('email'));
    $password=isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    $target=absint(rl_field('target'));
    $host=rl_field('role')==='host';
    $back=['account'=>$action,'target'=>$target,'role'=>$host?'host':'guest'];
    if(!is_email($email) || !$password) rl_go($back,'invalid');
    if($action==='signup'){
        $name=rl_field('full_name');
        if(!$name || strlen($password)<8 || strlen($password)>256) rl_go($back,'invalid');
        $user=wp_insert_user(['user_login'=>'member_'.wp_generate_password(14,false),'user_email'=>$email,
            'user_pass'=>$password,'display_name'=>$name,'role'=>$host?'rl_host':'rl_guest']);
        if(is_wp_error($user)) rl_go($back,'exists');
        wp_set_auth_cookie($user,true);
    } else {
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user)) rl_go($back,'login');
    }
    if($target && get_post_type($target)==='rl_space') {
        wp_safe_redirect(get_permalink($target),303);
        exit;
    }
    rl_go(['view'=>$host && $action==='signup'?'list':'dashboard']);
}

function rl_save_space($user) {
    $id=absint(rl_field('space'));
    if(!rl_host() || ($id && (get_post_type($id)!=='rl_space' || (int)get_post_field('post_author',$id)!==$user))) rl_error('Only the host can update this space.');
    $title=rl_field('title');
    $body=sanitize_textarea_field(wp_unslash($_POST['about']??''));
    $data=$id ? rl_data($id) : [];
    foreach(['area','city','type','gear'] as $key) $data[$key]=rl_field($key);
    foreach(['rate','guests','open','close'] as $key) $data[$key]=(int)rl_field($key);
    $data['features']=array_values(array_intersect(RL_FEATURES,(array)($_POST['features']??[])));
    if(!$title || !$body || !$data['area'] || !$data['city'] || !in_array($data['type'],RL_TYPES,true)
        || $data['rate']<1 || $data['rate']>10000 || $data['guests']<1 || $data['guests']>500
        || $data['open']<0 || $data['close']>24 || $data['open']>=$data['close']) rl_error('Check the listing details, hourly rate and opening hours.');
    $image=0;
    if(!empty($_FILES['photo']['name'])){
        $file=$_FILES['photo'];
        if($file['error'] || $file['size']>5242880 || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true)) rl_error('Choose a JPG, PNG or WebP up to 5 MB.');
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $image=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
        if(is_wp_error($image)) rl_error($image->get_error_message());
    } elseif(!$id) rl_error('A cover photo is required.');
    $id=wp_insert_post(wp_slash(['ID'=>$id,'post_type'=>'rl_space','post_author'=>$user,'post_title'=>$title,
        'post_content'=>$body,'post_status'=>'pending','comment_status'=>'closed','meta_input'=>['_rl_data'=>$data]]),true);
    if(is_wp_error($id)) rl_error('Unable to save this listing.');
    if($image) set_post_thumbnail($id,$image);
    rl_go(['view'=>'dashboard'],'submitted');
}

function rl_start_thread($user,$booking) {
    $space=absint(rl_field('space'));
    $owner=(int)get_post_field('post_author',$space);
    if(get_post_type($space)!=='rl_space' || get_post_status($space)!=='publish' || $owner===$user) rl_error('This space is unavailable.');
    $message=rl_field('message');
    $meta=['_host'=>$owner,'_guest'=>$user];
    if($booking){
        $data=rl_data($space);
        $hour=(int)rl_field('hour');
        $duration=(int)rl_field('duration');
        $date=rl_field('day');
        $guests=(int)rl_field('guests');
        if($duration<1 || $duration>12 || $guests<1 || $guests>$data['guests'] || !rl_open($space,$date,$hour,$duration)) {
            wp_safe_redirect(add_query_arg('notice','unavailable',get_permalink($space)),303);
            exit;
        }
        $meta['_reservation']=compact('date','hour','duration','guests')+['total'=>$duration*$data['rate'],'state'=>'Requested'];
    } elseif(!$message) rl_error('Enter your message.');
    $thread=wp_insert_post(wp_slash(['post_type'=>'rl_thread','post_title'=>get_the_title($space),'post_status'=>'private',
        'post_author'=>$user,'post_parent'=>$space,'meta_input'=>$meta]),true);
    if(is_wp_error($thread)) rl_error('Could not send the request.');
    if($message) add_post_meta($thread,'_line',wp_slash([$user,time(),$message]));
    rl_go(['view'=>'dashboard','thread'=>$thread],$booking?'requested':'sent');
}

// Serialize host decisions per space, then recheck overlaps under the lock.
function rl_decide($id,$space,$choice,$host) {
    global $wpdb;
    $lock='rl_'.md5($wpdb->prefix.DB_NAME.$space);
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$lock))) return 'busy';
    try {
        wp_cache_delete($id,'post_meta');
        $r=rl_reservation($id);
        if(!$r) return 'busy';
        if($choice==='cancel' && in_array($r['state'],['Requested','Confirmed'],true) && rl_day($r['date'])->setTime($r['hour'],0)>current_datetime()) $r['state']='Cancelled';
        elseif($host && $r['state']==='Requested' && $choice==='decline') $r['state']='Declined';
        elseif($host && $r['state']==='Requested' && $choice==='accept'){
            if(get_post_status($space)!=='publish' || !rl_open($space,$r['date'],$r['hour'],$r['duration'],$id)) return 'unavailable';
            $r['state']='Confirmed';
        } else return 'busy';
        update_post_meta($id,'_reservation',$r);
        return 'updated';
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
}
function rl_ended($r) {
    return $r && rl_day($r['date'])->setTime($r['hour']+$r['duration'],0)<=current_datetime();
}
function rl_conversation($user,$action) {
    $id=absint(rl_field('thread'));
    $guest=rl_party($id,'guest')===$user;
    $host=rl_party($id,'host')===$user || current_user_can('manage_options');
    if(get_post_type($id)!=='rl_thread' || (!$host && !$guest)) rl_error('You cannot access this conversation.');
    $space=(int)get_post_field('post_parent',$id);
    $notice='sent';
    if($action==='reply'){
        $message=rl_field('message');
        if(!$message) rl_error('Write a message first.');
        add_post_meta($id,'_line',wp_slash([$user,time(),$message]));
    } elseif($action==='review'){
        $r=rl_reservation($id);
        $stars=intval(rl_field('stars'));
        $review=rl_field('message');
        if(!$guest || !rl_ended($r) || $r['state']!=='Confirmed' || $stars<1 || $stars>5 || !$review || !add_post_meta($id,'_reviewed',1,true)) rl_error('One review is allowed per completed booking.');
        $comment=wp_insert_comment(['comment_post_ID'=>$space,'comment_author'=>wp_get_current_user()->display_name,
            'user_id'=>$user,'comment_content'=>$review,'comment_approved'=>0,'comment_meta'=>['stars'=>$stars,'_rl_thread'=>$id]]);
        if(!$comment){ delete_post_meta($id,'_reviewed'); rl_error('Unable to submit the review.'); }
        $notice='review';
    } else $notice=rl_decide($id,$space,$action,$host);
    wp_update_post(['ID'=>$id,'post_modified'=>current_time('mysql')]);
    rl_go(['view'=>'dashboard','thread'=>$id],$notice);
}
function rl_process() {
    if($_SERVER['REQUEST_METHOD']!=='POST') rl_error('Please use a Riffloft form.');
    check_admin_referer('riffloft');
    $action=rl_field('task');
    $user=get_current_user_id();
    if(!$user){
        if(in_array($action,['login','signup'],true)) rl_account($action);
        rl_go(['account'=>'login']);
    }
    switch($action){
        case 'become_host':
            if(in_array('rl_guest',wp_get_current_user()->roles,true)) wp_get_current_user()->set_role('rl_host');
            rl_go(['view'=>'list']);
        case 'profile':
            if(rl_field('full_name')) wp_update_user(['ID'=>$user,'display_name'=>rl_field('full_name'),'description'=>rl_field('bio')]);
            rl_go(['view'=>'dashboard'],'updated');
        case 'listing': rl_save_space($user);
        case 'book': case 'ask': rl_start_thread($user,$action==='book');
        case 'reply': case 'review': case 'accept': case 'decline': case 'cancel': rl_conversation($user,$action);
        default: rl_error('Unknown action.');
    }
}
add_action('admin_post_riffloft','rl_process');
add_action('admin_post_nopriv_riffloft','rl_process');