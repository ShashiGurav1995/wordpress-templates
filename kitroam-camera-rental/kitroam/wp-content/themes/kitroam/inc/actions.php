<?php
defined('ABSPATH') || exit;
function kr_days($start,$end){
    foreach([$start,$end] as $d){
        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$d) || !checkdate((int)substr($d,5,2),(int)substr($d,8), (int)substr($d,0,4)))return 0;
    }
    if($start<wp_date('Y-m-d') || $end<$start)return 0;
    return 1+(new DateTimeImmutable($start))->diff(new DateTimeImmutable($end))->days;
}
function kr_available($gear,$from,$until){
    return !kr_posts('kr_thread',['fields'=>'ids','posts_per_page'=>1,'meta_query'=>[
        ['key'=>'_kr_gear','value'=>$gear],
        ['key'=>'_kr_state','value'=>'Accepted'],
        ['key'=>'_kr_from','value'=>$until,'compare'=>'<='],
        ['key'=>'_kr_until','value'=>$from,'compare'=>'>=']
    ]]);
}
function kr_fields($action,$id=0){
    wp_nonce_field('kr_'.$action.'_'.$id,'kr_nonce',false);
    echo '<input type="hidden" name="kr_action" value="'.esc_attr($action).'"><input type="hidden" name="item" value="'.(int)$id.'">';
}
function kr_input($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function kr_go($dest,$notice=''){
    if($notice) $dest=add_query_arg('notice',rawurlencode($notice),$dest);
    wp_safe_redirect($dest,303);
    exit;
}
function kr_error($msg){
    kr_go(remove_query_arg('notice'),$msg);
}
function kr_return(){
    $dest=wp_validate_redirect(kr_get('next'),kr_url('account'));
    return $dest ?: kr_url('account');
}
function kr_insert($type,$title,$content,$meta,$status='publish'){
    $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_title'=>$title,'post_content'=>$content,'post_status'=>$status,'comment_status'=>'closed','ping_status'=>'closed']),true);
    if(is_wp_error($id)) kr_error('Could not save. Please try again.');
    foreach($meta as $key=>$value)kr_set($id,$key,$value);
    return $id;
}
function kr_member($thread,$uid){
    return $uid && get_post_type($thread)==='kr_thread' && get_post_status($thread)==='publish' &&
        in_array($uid,[(int)get_post_field('post_author',$thread),(int)kr_meta($thread,'owner')],true);
}
function kr_comment($id,$text){
    add_post_meta($id,'_kr_message',wp_slash(['by'=>get_current_user_id(),'at'=>current_time('mysql'),'body'=>mb_substr($text,0,1600)]));
}
function kr_login($join){
    if(is_user_logged_in())kr_go(kr_url('account'));
    $email=sanitize_email(kr_input('email'));
    $pass=is_string($_POST['password']??null) ? wp_unslash($_POST['password']) : '';
    if(!is_email($email)||!$pass) kr_error('Enter an email and password.');
    if($join){
        if(!get_option('users_can_register'))kr_error('Registration is closed.');
        $name=sanitize_text_field(kr_input('display'));
        if(!$name||strlen($pass)<10)kr_error('Enter your name and a password of at least 10 characters.');
        $id=wp_insert_user(['user_login'=>'member_'.wp_generate_password(16,false),'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'role'=>kr_input('role')==='owner'?'kr_owner':'kr_renter']);
        if(is_wp_error($id))kr_error('Could not create an account. If you already have one, log in.');
        wp_set_current_user($id);
        wp_set_auth_cookie($id);
    } else {
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
        if(is_wp_error($user))kr_error('Check your email and password.');
    }
    kr_go(kr_return());
}
function kr_submit_gear(){
    if(!kr_owner())kr_error('Create an owner profile first.');
    $title=sanitize_text_field(kr_input('title'));
    $type=kr_input('category');
    $city=sanitize_text_field(kr_input('city'));
    $price=filter_var(kr_input('price'),FILTER_VALIDATE_INT);
    $desc=kr_input('description');
    if(!$title || !$city || !$desc || !in_array($type,KR_TYPES,true) || $price<1 || $price>99999)kr_error('Complete all listing details and enter a whole dollar price.');
    $photo=$_FILES['photo']??[];
    if(empty($photo['tmp_name'])||$photo['size']>5*MB_IN_BYTES||!in_array(wp_get_image_mime($photo['tmp_name']),['image/jpeg','image/webp','image/png'],true))kr_error('Choose a JPG, PNG or WebP photo up to 5 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    $id=kr_insert('kr_gear',$title,$desc,compact('city','type','price'),'pending');
    $img=media_handle_upload('photo',$id,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(is_wp_error($img)){
        wp_delete_post($id,true);
        kr_error('Photo upload failed. Try a smaller JPG.');
    }
    set_post_thumbnail($id,$img);
    kr_go(kr_url('account',['tab'=>'listings']),'Listing submitted for admin review.');
}
function kr_request($id,$uid){
    $gear=get_post($id);
    if(!$gear || $gear->post_type!=='kr_gear'||$gear->post_status!=='publish'||(int)$gear->post_author===$uid)kr_error('This gear is unavailable.');
    $text=kr_input('message');
    $owner=$gear->post_author;
    $price=(int)kr_meta($id,'price');
    $meta=['gear'=>$id,'owner'=>$owner,'state'=>'Enquiry'];
    if(kr_input('kind')==='booking'){
        $from=kr_input('from'); $until=kr_input('until');
        $days=kr_days($from,$until);
        if(!$days)kr_error('Choose valid pickup and return dates, starting today or later.');
        if(!kr_available($id,$from,$until))kr_error('Already booked for these dates. Try another date range.');
        $meta['state']='Requested';
        $meta+=compact('from','until','price','days');
    } elseif(!$text) kr_error('Enter a question to send to the owner.');
    $thread=kr_insert('kr_thread',$gear->post_title.' — '.$meta['state'],'',$meta);
    if($text)kr_comment($thread,$text);
    kr_go(kr_url('account',['thread'=>$thread]),'Sent to the owner.');
}
function kr_thread_action($action,$id,$uid){
    global $wpdb;
    if(!kr_member($id,$uid))wp_die('Access denied.','',['response'=>403]);
    $url=kr_url('account',['thread'=>$id]);
    $owner=$uid===(int)kr_meta($id,'owner');
    $gear=(int)kr_meta($id,'gear');
    $msg=kr_input('message');
    if($action==='reply'){
        if(!$msg) kr_error('Enter a message.');
        kr_comment($id,$msg);
        kr_go($url);
    }
    // Serialize state changes for the same item, including competing accepts.
    $lock='kitroam_'.md5($wpdb->prefix.DB_NAME.$gear);
    if(!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$lock)))kr_error('Please try again.');
    $notice='This action is no longer available.';
    try {
        wp_cache_delete($id,'post_meta');
        $state=kr_meta($id,'state');
        $next=kr_input('state');
        if($action==='review' && !$owner && $state==='Returned' && !kr_meta($id,'review') && $msg && in_array((int)kr_input('stars'),range(1,5),true)){
            $review=kr_insert('kr_review',get_the_title($gear).' — '.wp_get_current_user()->display_name,$msg,['gear'=>$gear,'stars'=>(int)kr_input('stars'),'thread'=>$id],'pending');
            kr_set($id,'review',$review);
            $notice='Review submitted for moderation.';
        } elseif($action==='state'){
            $allowed=match($state){
                'Requested'=>$owner ? ['Accepted','Declined'] : ['Cancelled'],
                'Accepted'=>$owner && kr_meta($id,'until')<=wp_date('Y-m-d') ? ['Returned','Cancelled'] : ['Cancelled'],
                default=>[]
            };
            if(in_array($next,$allowed,true)){
                $from=kr_meta($id,'from'); $until=kr_meta($id,'until');
                if($next==='Accepted' && (get_post_status($gear)!=='publish'||!kr_days($from,$until)||!kr_available($gear,$from,$until))) {
                    $notice='Cannot accept this request. Check listing status and date availability.';
                }else{
                    kr_set($id,'state',$next);
                    $notice='Booking updated.';
                }
            }
        }
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));
    }
    kr_go($url,$notice);
}
add_action('template_redirect',function(){
    $uid=get_current_user_id();
    if(!$uid && is_page(['account','list-gear'])){
        $dest=is_page('list-gear')?'join':'login';
        kr_go(kr_url($dest,['next'=>get_permalink(),'role'=>is_page('list-gear')?'owner':'renter']));
    }
    if($uid && is_page(['join','login']))kr_go(kr_url('account'));
    if($_SERVER['REQUEST_METHOD']!=='POST'||!isset($_POST['kr_action']))return;
    $action=kr_input('kr_action'); $id=absint(kr_input('item'));
    if(!wp_verify_nonce(kr_input('kr_nonce'),'kr_'.$action.'_'.$id))wp_die('Please reload the page and try again.','',['response'=>403]);
    if(in_array($action,['login','join'],true))kr_login($action==='join');
    if(!$uid){
        $next=$action==='request'?add_query_arg(['from'=>kr_input('from'),'until'=>kr_input('until')],get_permalink($id)):kr_url('account');
        kr_go(kr_url('login',['next'=>$next]),'Log in to continue, then send your request.');
    }
    if($action==='profile'){
        $name=sanitize_text_field(kr_input('display'));
        if(!$name)kr_error('Please enter your name.');
        wp_update_user(['ID'=>$uid,'display_name'=>$name]);
        update_user_meta($uid,'kr_city',sanitize_text_field(kr_input('city')));
        update_user_meta($uid,'kr_bio',mb_substr(kr_input('bio'),0,500));
        if(kr_input('owner') && !kr_owner()){
            wp_get_current_user()->add_role('kr_owner');
            kr_go(kr_url('list-gear'));
        }
        kr_go(kr_url('account',['tab'=>'profile']),'Profile saved.');
    }
    if($action==='listing')kr_submit_gear();
    if($action==='request')kr_request($id,$uid);
    if(in_array($action,['reply','state','review'],true))kr_thread_action($action,$id,$uid);
});
