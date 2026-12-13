<?php
defined('ABSPATH') || exit;

function pkn_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function pkn_text($key){
    return sanitize_text_field(pkn_field($key));
}
function pkn_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function pkn_error($message){
    throw new RuntimeException($message);
}
function pkn_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))pkn_error('Your changes weren’t saved. Try again.');
    return $id;
}
function pkn_throttle($bucket,$limit,$seconds){
    $key='pkn_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)pkn_error('You’ve sent a lot in a short time. Wait a few minutes, then send again.');
    set_transient($key,$n+1,$seconds);
}
function pkn_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $message=['name'=>$system?'Wattperch':$user->display_name,'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text];
    add_post_meta($id,'_pkn_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_pkn_seen_'.$user->ID,count(get_post_meta($id,'_pkn_message')));
}
function pkn_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))pkn_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)pkn_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))pkn_error($result['error']);
    return $result['url'];
}
function pkn_context(){
    $values=[];
    foreach(['connector','date','start','hours','intent'] as $key)$values[$key]=isset($_POST[$key])?pkn_text($key):pkn_query($key);
    return array_filter($values,fn($value)=>$value!=='');
}
function pkn_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}

function pkn_authenticate($mode){
    $email=sanitize_email(pkn_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)pkn_error('Enter your email address and password.');
    $return=(int)pkn_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(pkn_field('website')!=='' || time()-(int)pkn_field('loaded')<2)pkn_error('Your account wasn’t created. Reload the page and try again.');
        $name=pkn_text('name');
        if(!$name || strlen($pass)<10)pkn_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())pkn_error('Sign-up is closed on this site.');
        $host=pkn_field('role')==='host';
        $id=wp_insert_user(['user_login'=>'pkn_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$host?'pkn_host':'pkn_driver']);
        if(is_wp_error($id))pkn_error('That email address already has an account. Log in instead.');
        wp_set_auth_cookie($id,true);
        if($host)pkn_go(pkn_url('account',['tab'=>'chargers','edit'=>'new']));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))pkn_error('The email address and password don’t match.');
    }
    $listing=$return && get_post_type($return)==='pkn_charger' && get_post_status($return)==='publish';
    pkn_go($listing?add_query_arg(urlencode_deep(pkn_context()),get_permalink($return)).'#book':pkn_url('account'));
}

function pkn_submit_charger($uid){
    if(!pkn_is_host())pkn_error('Only host accounts can list a charger.');
    $id=(int)pkn_field('charger');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='pkn_charger' || (int)$p->post_author!==$uid))pkn_error('That listing isn’t yours to edit.');
    if(!$p && count(pkn_host_chargers($uid))>=5)pkn_error('Hosts can list up to 5 chargers.');
    $title=pkn_text('title');
    $about=sanitize_textarea_field(pkn_field('about'));
    $area=pkn_text('area');
    $access=pkn_text('access');
    $level=pkn_text('level');
    $kw=round((float)pkn_text('kw'),1);
    $rate=round((float)pkn_text('rate'),2);
    $open=(int)pkn_text('open');
    $close=(int)pkn_text('close');
    $connectors=pkn_multiselect('connectors',array_keys(PKN_CONNECTORS));
    $days=pkn_multiselect('days',PKN_DAYS);
    $amenities=pkn_multiselect('amenities',array_keys(PKN_AMENITIES));
    $policy=pkn_text('policy');
    $instant=pkn_field('instant')==='1'?1:0;
    $address=sanitize_textarea_field(pkn_field('address'));
    $arrival=sanitize_textarea_field(pkn_field('arrival'));
    if(!$title || !$about || !isset(PKN_AREAS[$area]) || !in_array($access,PKN_ACCESS,true) || !in_array($level,PKN_LEVELS,true) || !isset(PKN_POLICIES[$policy]))pkn_error('Fill in every field in the listing details.');
    if(!$address)pkn_error('Add the street address. Drivers see it only after you confirm their booking.');
    if(!$connectors || !$days)pkn_error('Choose at least one connector and one available day.');
    $max=$level==='DC fast'?350:19.2;
    if($kw<1 || $kw>$max)pkn_error($level==='DC fast'?'Enter a DC fast output between 1 and 350 kW.':'Enter a Level 2 output between 1 and 19.2 kW.');
    if($rate<0.5 || $rate>99)pkn_error('Enter an hourly price between $0.50 and $99.');
    if($open<0 || $close>24 || $close-$open<1)pkn_error('Choose opening hours that end after they start.');
    if($level==='Level 2' && $connectors!==array_values(array_intersect($connectors,['J1772','NACS'])))pkn_error('Level 2 chargers use J1772 or NACS. Choose DC fast for CCS1 or CHAdeMO.');
    $photo=pkn_image('photo',$p?pkn_meta($p,'photo'):'');
    if(!$photo)pkn_error('Add a photo of the charger and parking spot.');
    [$lat,$lng]=PKN_AREAS[$area];
    $offset=fn()=>(wp_rand(-30,30))/10000;
    $id=pkn_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'pkn_charger','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    if(!$p || pkn_meta($p,'area')!==$area){
        pkn_set($id,'lat',round($lat+$offset(),4));
        pkn_set($id,'lng',round($lng+$offset(),4));
    }
    foreach(compact('area','access','level','kw','rate','open','close','connectors','days','amenities','policy','instant','address','arrival','photo') as $k=>$v)pkn_set($id,$k,$v);
    delete_post_meta($id,'_pkn_reject_reason');
    delete_post_meta($id,'_pkn_paused');
    pkn_go(pkn_url('account',['tab'=>'chargers','saved'=>1]));
}
function pkn_charger_state($uid){
    $p=get_post((int)pkn_field('charger'));
    if(!$p || $p->post_type!=='pkn_charger' || (int)$p->post_author!==$uid)pkn_error('That listing isn’t yours.');
    $op=pkn_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        pkn_set($p,'paused',1);
    }elseif($op==='resume' && pkn_meta($p,'paused')){
        // A paused listing returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>pkn_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_pkn_paused');
    }elseif($op==='delete'){
        $upcoming=array_filter(pkn_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>pkn_meta($t,'state')==='Confirmed' && pkn_session_end($t)>pkn_now());
        if($upcoming)pkn_error('This charger has confirmed bookings coming up. Cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else pkn_error('That action isn’t available for this listing.');
    pkn_go(pkn_url('account',['tab'=>'chargers']));
}
function pkn_submit_profile($uid){
    $bio=sanitize_textarea_field(pkn_field('bio'));
    $name=pkn_text('name');
    $response=pkn_text('response');
    if(!$name)pkn_error('Enter the name drivers will see.');
    if(mb_strlen($bio)>800)pkn_error('Keep your introduction under 800 characters.');
    $photo=pkn_image('photo',get_user_meta($uid,'pkn_photo',true));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    update_user_meta($uid,'pkn_bio',$bio);
    update_user_meta($uid,'pkn_photo',$photo);
    if(in_array($response,['within an hour','within a few hours','within a day'],true))update_user_meta($uid,'pkn_response',$response);
    pkn_go(pkn_url('account',['tab'=>'profile','saved'=>1]));
}

function pkn_reserve($thread){
    $p=get_post($thread->post_parent);
    $date=pkn_meta($thread,'date');$start=(int)pkn_meta($thread,'start');$hours=(int)pkn_meta($thread,'hours');
    if(!$p || $p->post_status!=='publish' || !pkn_available($p,$date,$start,$hours))pkn_error('Those hours are no longer free. Ask the driver to pick another time.');
    for($h=$start;$h<$start+$hours;$h++){
        if(!add_option(pkn_slot($p->ID,$date,$h),$thread->ID,'',false)){
            pkn_release($thread);
            pkn_error('Someone just booked those hours. Pick another time.');
        }
    }
}
function pkn_contact($uid,$mode,$text){
    $p=get_post((int)pkn_field('charger'));
    if(!$p || $p->post_type!=='pkn_charger' || $p->post_status!=='publish' || (int)$p->post_author===$uid)pkn_error('This charger isn’t taking requests right now.');
    if(!$text)pkn_error('Write a short message to the host.');
    $connector=pkn_text('connector');
    if(!in_array($connector,(array)pkn_meta($p,'connectors'),true))pkn_error('Choose a connector this charger offers.');
    $vehicle=mb_substr(pkn_text('vehicle'),0,60);
    pkn_throttle('thread',8,600);
    $date='';$start=0;$hours=0;$total=0;
    if($mode==='book'){
        $date=pkn_text('date');$start=(int)pkn_text('start');$hours=(int)pkn_text('hours');
        if(!pkn_available($p,$date,$start,$hours))pkn_error('Those hours aren’t available. Pick a time inside the charger’s opening hours that isn’t already booked.');
        $total=round((float)pkn_meta($p,'rate')*$hours,2);
    }
    $instant=$mode==='book' && pkn_meta($p,'instant');
    $state=$mode==='book'?'Requested':'Enquiry';
    $host=(int)$p->post_author;
    $id=pkn_save(['post_type'=>'pkn_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,
        'post_title'=>$p->post_title.' – '.wp_get_current_user()->display_name]);
    foreach(compact('host','state','connector','vehicle','date','start','hours','total') as $key=>$v)pkn_set($id,$key,$v);
    pkn_message($id,$text);
    if($instant){
        try{
            pkn_reserve(get_post($id));
            pkn_set($id,'state','Confirmed');
            pkn_message($id,'Instant booking confirmed. The address and arrival notes are now visible to the driver.',true);
        }catch(RuntimeException $e){
            wp_delete_post($id,true);
            throw $e;
        }
    }
    $url=pkn_url('account',['thread'=>$id]);
    pkn_notify($host,$instant?'New instant booking':($mode==='book'?'New booking request':'New question about your charger'),wp_get_current_user()->display_name.' wrote: '.$text,$url);
    pkn_go($url);
}
function pkn_report($uid){
    $p=get_post((int)pkn_field('charger'));
    $reason=pkn_text('reason');
    $details=sanitize_textarea_field(pkn_field('details'));
    $reasons=['Charger doesn’t match the listing','Unsafe equipment or parking','Pricing or payment problem','Spam or fake listing','Something else'];
    if(!$p || $p->post_type!=='pkn_charger' || $p->post_status!=='publish' || !in_array($reason,$reasons,true))pkn_error('Choose a reason for your report.');
    pkn_throttle('report',5,3600);
    $id=pkn_save(['post_type'=>'pkn_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    pkn_set($id,'reason',$reason);
    pkn_set($id,'reporter',$uid);
    pkn_go(add_query_arg('reported',1,get_permalink($p)));
}
function pkn_conversation($uid,$mode,$text){
    $id=(int)pkn_field('thread');
    $thread=get_post($id);
    if(!pkn_access($thread,$uid))pkn_error('This conversation isn’t available.');
    $is_host=$uid===(int)pkn_meta($thread,'host');
    $other=$is_host?(int)$thread->post_author:(int)pkn_meta($thread,'host');
    $state=pkn_meta($thread,'state');
    $url=pkn_url('account',['thread'=>$id]);
    if($mode==='reply' && $text){
        pkn_throttle('msg',20,600);
        pkn_message($id,$text);
        pkn_notify($other,'New message about '.get_the_title($thread->post_parent),wp_get_current_user()->display_name.' wrote: '.$text,$url);
    }elseif($mode==='change'){
        $next=pkn_text('state');
        if(!isset(pkn_transitions($state,$is_host,$thread)[$next]))pkn_error('That action isn’t available for this booking.');
        if($next==='Confirmed')pkn_reserve($thread);
        if(!update_post_meta($id,'_pkn_state',$next,$state)){
            if($next==='Confirmed')pkn_release($thread);
            pkn_error('This booking was just updated. Check its new status.');
        }
        if(in_array($next,['Cancelled','Declined'],true))pkn_release($thread);
        $notes=['Confirmed'=>'Booking confirmed. The address and arrival notes are now visible to the driver.','Declined'=>'The host declined this request.',
            'Cancelled'=>wp_get_current_user()->display_name.' cancelled this booking.','Completed'=>'Session marked complete. The driver can now leave a review.'];
        pkn_message($id,$notes[$next],true);
        pkn_notify($other,'Booking '.strtolower($next),$notes[$next],$url);
    }elseif($mode==='review' && !$is_host && $state==='Completed' && $text && in_array(pkn_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_pkn_review','pending',true))pkn_error('You’ve already reviewed this session.');
        $review=pkn_save(['post_type'=>'pkn_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        pkn_set($review,'stars',(int)pkn_field('stars'));
        pkn_set($review,'booking',$id);
        pkn_set($id,'review',$review);
    }else pkn_error('Fill in the form, then send it again.');
    pkn_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())pkn_go(pkn_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())pkn_go(pkn_url('account'));
    // Host pages exist only for hosts with at least one published charger.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!pkn_is_host($uid) || !pkn_host_chargers($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=pkn_text('pkn_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(pkn_field('pkn_nonce'),'pkn_market'))pkn_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))pkn_authenticate($mode);
        if(!$uid)pkn_go(pkn_url('login'));
        match($mode){
            'charger'=>pkn_submit_charger($uid),
            'charger_state'=>pkn_charger_state($uid),
            'profile'=>pkn_submit_profile($uid),
            'report'=>pkn_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(pkn_field('message'));
        if(mb_strlen($text)>2000)pkn_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['book','enquire'],true))pkn_contact($uid,$mode,$text);
        pkn_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['pkn_notice']=$e->getMessage();
    }
});
