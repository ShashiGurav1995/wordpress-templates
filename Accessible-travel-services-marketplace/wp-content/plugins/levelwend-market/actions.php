<?php
defined('ABSPATH') || exit;

function lvw_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function lvw_text($key){
    return sanitize_text_field(lvw_field($key));
}
function lvw_int($key){
    return (int)lvw_text($key);
}
function lvw_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function lvw_error($message){
    throw new RuntimeException($message);
}
function lvw_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))lvw_error('Your changes weren’t saved. Try again.');
    return $id;
}
function lvw_throttle($bucket,$limit,$seconds){
    $key='lvw_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)lvw_error('You’ve sent a lot in a short time. Wait a few minutes, then try again.');
    set_transient($key,$n+1,$seconds);
}
function lvw_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $message=['name'=>$system?'Levelwend':lvw_business($user->ID),'uid'=>$system?0:$user->ID,'date'=>wp_date('j M, H:i'),'text'=>$text];
    add_post_meta($id,'_lvw_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_lvw_seen_'.$user->ID,count(get_post_meta($id,'_lvw_message')));
}
function lvw_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))lvw_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)lvw_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))lvw_error($result['error']);
    return $result['url'];
}
function lvw_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}

function lvw_authenticate($mode){
    $email=sanitize_email(lvw_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)lvw_error('Enter your email address and password.');
    $return=(int)lvw_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(lvw_field('website')!=='' || time()-(int)lvw_field('loaded')<2)lvw_error('Your account wasn’t created. Reload the page and try again.');
        $name=mb_substr(lvw_text('your_name'),0,45);
        if(!$name || strlen($pass)<10)lvw_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())lvw_error('Sign-up is closed on this site.');
        $provider=lvw_field('role')==='provider';
        $id=wp_insert_user(['user_login'=>'lvw_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$provider?'lvw_provider':'lvw_traveller']);
        if(is_wp_error($id))lvw_error('That email address already has an account. Log in instead.');
        wp_set_auth_cookie($id,true);
        lvw_go($provider?lvw_url('account',['tab'=>'profile','welcome'=>1]):lvw_url('account',['tab'=>'needs','welcome'=>1]));
    }
    $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
    if(is_wp_error($user))lvw_error('The email address and password don’t match.');
    $live=$return && get_post_type($return)==='lvw_service' && get_post_status($return)==='publish';
    lvw_go($live?get_permalink($return).'#book':lvw_url('account'));
}

function lvw_submit_service($uid){
    if(!lvw_is_provider())lvw_error('Only provider accounts can list services.');
    if(!lvw_umeta($uid,'business') || empty(((array)lvw_umeta($uid,'creds'))['insurance']))lvw_error('Fill in your provider profile, including your insurance, before adding a service.');
    $id=(int)lvw_field('service');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='lvw_service' || (int)$p->post_author!==$uid))lvw_error('That service isn’t yours to edit.');
    if(!$p && count(lvw_provider_services($uid))>=LVW_MAX_LISTINGS)lvw_error('Providers can have up to '.LVW_MAX_LISTINGS.' services.');
    $title=mb_substr(lvw_text('item_title'),0,80);
    $about=sanitize_textarea_field(lvw_field('about'));
    $cat=lvw_text('category');
    $place=lvw_text('place');
    if(!$title || !$about || !isset(LVW_CATS[$cat]) || !isset(LVW_PLACES[$place]))lvw_error('Add a title, a description, a category and a destination.');
    if(!lvw_can_list($uid,$cat))lvw_error(LVW_CATS[$cat][0].' needs this credential in your provider profile: '.LVW_CREDS[LVW_CATS[$cat][3]][0].'.');
    $unit=LVW_CATS[$cat][2];
    $f=[
        'cat'=>$cat,'place'=>$place,
        'price'=>round((float)lvw_text('price'),2),
        'cap'=>lvw_int('cap'),
        'days'=>lvw_multiselect('days',LVW_DAYS),
        'features'=>lvw_multiselect('features',array_keys(LVW_FEATURES)),
        'door_cm'=>lvw_int('door_cm'),
        // Blank means steps don't apply, for example to equipment or a planning call.
        'steps'=>lvw_text('steps')===''?'':lvw_int('steps'),
        'bed_cm'=>$unit==='night'?lvw_int('bed_cm'):0,
        'chair_kg'=>in_array($cat,['transfers','equipment','activities'],true)?lvw_int('chair_kg'):0,
        'terrain'=>mb_substr(lvw_text('terrain'),0,160),
        'statement'=>sanitize_textarea_field(mb_substr(lvw_field('statement'),0,1500)),
        'limits'=>sanitize_textarea_field(mb_substr(lvw_field('limits'),0,600)),
        'includes'=>mb_substr(lvw_text('includes'),0,200),
        'meeting'=>sanitize_textarea_field(mb_substr(lvw_field('meeting'),0,300)),
        'start'=>0,'duration'=>0,'min'=>1,'max'=>0,
    ];
    if($f['price']<1 || $f['price']>2000)lvw_error('Enter a price between £1 and £2,000.');
    if($f['cap']<1 || $f['cap']>50)lvw_error('Enter how many '.LVW_UNITS[$unit][3].' you offer, between 1 and 50.');
    if(!$f['days'])lvw_error('Choose at least one day you’re available.');
    if($f['door_cm'] && ($f['door_cm']<50 || $f['door_cm']>250))lvw_error('Enter the narrowest door or entry width in centimetres, between 50 and 250, or leave it blank if there isn’t one.');
    if($f['steps']!=='' && ($f['steps']<0 || $f['steps']>200))lvw_error('Enter the number of steps on the route, 0 if it’s step-free, or leave it blank if steps don’t apply.');
    if($f['bed_cm'] && ($f['bed_cm']<25 || $f['bed_cm']>110))lvw_error('Enter the bed height in centimetres, between 25 and 110.');
    if($f['chair_kg'] && ($f['chair_kg']<50 || $f['chair_kg']>1000))lvw_error('Enter the ramp or lift limit in kilograms, between 50 and 1,000.');
    if($f['steps']!=='' && $f['steps']>0 && in_array('step_free',$f['features'],true))lvw_error('A step-free route can’t have steps. Untick “Step-free route” or set the steps to 0.');
    if(mb_strlen($f['statement'])<40)lvw_error('Write an access statement of at least a couple of sentences: the route in, the space, and anything a traveller should know.');
    if($unit==='person'){
        $f['start']=lvw_int('start');
        $f['duration']=lvw_int('duration');
        $f['max']=lvw_int('max');
        if($f['start']<6 || $f['start']>21 || $f['duration']<30 || $f['duration']>600)lvw_error('Start between 06:00 and 21:00, and run for 30 minutes to 10 hours.');
        if($f['max']<1 || $f['max']>min(12,$f['cap']))lvw_error('Set the largest group one traveller can book, up to '.min(12,$f['cap']).'.');
    }
    if($unit==='night'){
        $f['min']=lvw_int('min_night');
        if($f['min']<1 || $f['min']>7)lvw_error('Set a minimum stay of 1 to 7 nights.');
    }
    if($unit==='hour'){
        $f['min']=lvw_int('min_hour');
        if($f['min']<1 || $f['min']>4)lvw_error('Set a minimum booking of 1 to 4 hours.');
    }
    $photo=lvw_image('photo',$p?lvw_meta($p,'photo'):'');
    if(!$photo)lvw_error('Add a photo of the service: the room, vehicle, route or equipment.');
    // Changing anything a traveller relies on for access means a moderator checks it again.
    $access=['features','door_cm','steps','bed_cm','chair_kg','terrain','statement'];
    $changed=!$p || array_filter($access,fn($k)=>lvw_meta($p,$k)!=$f[$k]);
    $id=lvw_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'lvw_service','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    if($p && lvw_meta($p,'photo')!==$photo)lvw_delete_upload(lvw_meta($p,'photo'));
    foreach($f+['photo'=>$photo] as $k=>$v)lvw_set($id,$k,$v);
    if($changed)delete_post_meta($id,'_lvw_access_checked');
    delete_post_meta($id,'_lvw_reject_reason');
    delete_post_meta($id,'_lvw_paused');
    lvw_go(lvw_url('account',['tab'=>'services','saved'=>1]));
}
function lvw_service_state($uid){
    $p=get_post((int)lvw_field('service'));
    if(!$p || $p->post_type!=='lvw_service' || (int)$p->post_author!==$uid)lvw_error('That service isn’t yours.');
    $op=lvw_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        lvw_set($p,'paused',1);
    }elseif($op==='resume' && lvw_meta($p,'paused')){
        // A paused service returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>lvw_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_lvw_paused');
    }elseif($op==='delete'){
        $open=array_filter(lvw_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>in_array(lvw_meta($t,'state'),['Requested','Confirmed'],true));
        if($open)lvw_error('This service has open bookings. Complete or cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else lvw_error('That action isn’t available for this service.');
    lvw_go(lvw_url('account',['tab'=>'services']));
}
function lvw_submit_profile($uid){
    if(!lvw_is_provider())lvw_error('Only provider accounts have a provider profile.');
    $business=mb_substr(lvw_text('business'),0,60);
    $name=mb_substr(lvw_text('your_name'),0,45);
    $base=lvw_text('base');
    $story=sanitize_textarea_field(lvw_field('story'));
    $languages=mb_substr(lvw_text('languages'),0,80);
    $reply=lvw_text('reply');
    if(!$business || !$name)lvw_error('Enter your business name and your own name.');
    if(!isset(LVW_PLACES[$base]))lvw_error('Choose the destination you’re based in.');
    if(mb_strlen($story)>900)lvw_error('Keep your story under 900 characters.');
    $creds=[];
    foreach(LVW_CREDS as $key=>$c){
        $ref=mb_substr(lvw_text('cred_'.$key),0,80);
        if($ref)$creds[$key]=$ref;
    }
    if(empty($creds['insurance']))lvw_error('Enter your public liability insurance. Every provider needs it before listing.');
    // Changing a credential means a moderator checks it again.
    if($creds!==(array)lvw_umeta($uid,'creds'))delete_user_meta($uid,'lvw_verified');
    $photo=lvw_image('photo',lvw_umeta($uid,'photo'));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    if(lvw_umeta($uid,'photo')!==$photo)lvw_delete_upload(lvw_umeta($uid,'photo'));
    foreach(compact('business','base','story','languages','creds','photo') as $k=>$v)update_user_meta($uid,'lvw_'.$k,$v);
    update_user_meta($uid,'lvw_led',lvw_field('led')==='1'?1:0);
    if(in_array($reply,LVW_REPLY,true))update_user_meta($uid,'lvw_reply',$reply);
    if(!lvw_umeta($uid,'since'))update_user_meta($uid,'lvw_since',wp_date('Y'));
    lvw_go(lvw_url('account',['tab'=>'profile','saved'=>1]));
}
function lvw_submit_needs($uid){
    $needs=lvw_multiselect('needs',array_keys(LVW_FEATURES));
    $width=lvw_int('width');
    if($width && ($width<40 || $width>120))lvw_error('Enter your wheelchair or scooter width in centimetres, between 40 and 120, or leave it blank.');
    update_user_meta($uid,'lvw_needs',$needs);
    update_user_meta($uid,'lvw_width',$width);
    lvw_go(lvw_field('apply')==='1'?lvw_url('services',['needs'=>implode(',',$needs),'width'=>$width?:'']):lvw_url('account',['tab'=>'needs','saved'=>1]));
}
function lvw_become_provider($uid){
    if(!lvw_role('traveller'))lvw_error('Your account can already list services, or isn’t a traveller account.');
    wp_get_current_user()->set_role('lvw_provider');
    lvw_go(lvw_url('account',['tab'=>'profile','welcome'=>1]));
}

function lvw_contact($uid,$mode,$text){
    $p=get_post((int)lvw_field('service'));
    if(!$p || $p->post_type!=='lvw_service' || $p->post_status!=='publish' || (int)$p->post_author===$uid)lvw_error('This service isn’t taking requests right now.');
    if(!$text && $mode==='enquire')lvw_error('Write your question for the provider.');
    lvw_throttle('thread',8,600);
    $provider=(int)$p->post_author;
    $unit=lvw_unit($p);
    $f=['kind'=>$mode==='enquire'?'enquiry':'booking','provider'=>$provider,'state'=>$mode==='enquire'?'Enquiry':'Requested'];
    if($mode==='book'){
        [$min,$max]=lvw_qty_range($p);
        $qty=$min===$max?$min:lvw_int('qty');
        $date=lvw_text('date');
        if($why=lvw_check($p,$date,$qty))lvw_error($why);
        $time=0;
        if(in_array($unit,['trip','hour','plan'],true)){
            $time=lvw_int('time');
            if($time<6 || $time>22)lvw_error('Choose a start time between 06:00 and 22:00.');
        }
        $f+=['date'=>$date,'qty'=>$qty,'time'=>$unit==='person'?(int)lvw_meta($p,'start'):$time,'unit_price'=>(float)lvw_meta($p,'price'),'total'=>lvw_total($p,$qty)];
    }
    $who=wp_get_current_user()->display_name;
    $id=lvw_save(['post_type'=>'lvw_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.' – '.$who]);
    foreach($f as $key=>$v)lvw_set($id,$key,$v);
    if($mode==='book'){
        if(!lvw_hold(get_post($id))){
            wp_delete_post($id,true);
            lvw_error(lvw_check($p,$f['date'],$f['qty'])?:'Those dates were just booked by someone else. Pick another date.');
        }
        lvw_message($id,'Booking request: '.lvw_summary($p,$f).' Your places are held while the provider confirms.',true);
        // The traveller's saved access needs travel with the request, so the provider sees them straight away.
        $needs=(array)lvw_umeta($uid,'needs');
        if($needs || lvw_umeta($uid,'width'))lvw_message($id,'Access profile: '.implode(', ',array_map(fn($k)=>LVW_FEATURES[$k][0]??$k,$needs)).((int)lvw_umeta($uid,'width')?($needs?'; ':'').'wheelchair width '.(int)lvw_umeta($uid,'width').' cm':'').'.',true);
    }
    if($text)lvw_message($id,$text);
    $url=lvw_url('account',['thread'=>$id]);
    lvw_notify($provider,($mode==='book'?'New booking request':'New question').' for '.$p->post_title,$who.($text?' wrote: '.$text:' sent a booking request.'),$url);
    lvw_go($url);
}
// "Sat 20 Dec, 2 nights, £236 total."
function lvw_summary($p,$f){
    $unit=lvw_unit($p);
    $parts=[lvw_date_label($f['date'])];
    if(!in_array($unit,['night','day'],true) && $f['time'])$parts[0].=' at '.lvw_hour_label($f['time']);
    if(!in_array($unit,['trip','plan'],true))$parts[]=$f['qty'].' '.($unit==='person'?($f['qty']===1?'guest':'guests'):lvw_unit_word($unit,(int)$f['qty']));
    $parts[]=lvw_money($f['total']).' total';
    return implode(', ',$parts).'.';
}
function lvw_report($uid){
    $p=get_post((int)lvw_field('service'));
    $reason=lvw_text('reason');
    $details=sanitize_textarea_field(lvw_field('details'));
    if(!$p || $p->post_type!=='lvw_service' || $p->post_status!=='publish' || !in_array($reason,lvw_report_reasons(),true))lvw_error('Choose a reason for your report.');
    lvw_throttle('report',5,3600);
    $id=lvw_save(['post_type'=>'lvw_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    lvw_set($id,'reason',$reason);
    lvw_set($id,'reporter',$uid);
    lvw_go(add_query_arg('reported',1,get_permalink($p)));
}
function lvw_report_reasons(){
    return ['Access details are wrong','Safety concern','Not as described','Pricing or payment problem','Spam or fake listing','Something else'];
}
function lvw_conversation($uid,$mode,$text){
    $id=(int)lvw_field('thread');
    $thread=get_post($id);
    if(!lvw_access($thread,$uid))lvw_error('This conversation isn’t available.');
    $is_provider=$uid===(int)lvw_meta($thread,'provider');
    $other=$is_provider?(int)$thread->post_author:(int)lvw_meta($thread,'provider');
    $state=lvw_meta($thread,'state');
    $p=get_post($thread->post_parent);
    $url=lvw_url('account',['thread'=>$id]);
    if($mode==='reply' && $text){
        lvw_throttle('msg',20,600);
        lvw_message($id,$text);
        lvw_notify($other,'New message about '.get_the_title($thread->post_parent),lvw_business($uid).' wrote: '.$text,$url);
    }elseif($mode==='change'){
        $next=lvw_text('state');
        if(!isset(lvw_transitions($thread,$is_provider)[$next]))lvw_error('That action isn’t available for this booking.');
        // Compare-and-set on the state, so a traveller cancelling and a provider confirming at once can’t both win.
        if(!update_post_meta($id,'_lvw_state',$next,$state))lvw_error('This booking was just updated. Check its new status.');
        if(in_array($next,['Cancelled','Declined'],true))lvw_release($thread);
        $notes=[
            'Confirmed'=>'Booking confirmed. The meeting point and arrival details are now visible to the traveller. Pay the provider directly, as agreed here.',
            'Declined'=>'The provider declined this request. The dates have been released.',
            'Cancelled'=>lvw_business($uid).' cancelled this booking. The dates have been released.',
            'Completed'=>'Marked as completed. The traveller can now leave a review.'
        ];
        lvw_message($id,$notes[$next],true);
        lvw_notify($other,'Booking '.strtolower($next),$notes[$next],$url);
    }elseif($mode==='offer' && $is_provider && $state==='Enquiry' && $p){
        [$min,$max]=lvw_qty_range($p);
        $qty=$min===$max?$min:lvw_int('qty');
        $date=lvw_text('date');
        $total=round((float)lvw_text('total'),2);
        $time=in_array(lvw_unit($p),['trip','hour','plan'],true)?lvw_int('time'):(int)lvw_meta($p,'start');
        if($why=lvw_check($p,$date,$qty))lvw_error($why);
        if($total<1 || $total>10000)lvw_error('Enter an offer total between £1 and £10,000.');
        if(in_array(lvw_unit($p),['trip','hour','plan'],true) && ($time<6 || $time>22))lvw_error('Choose a start time between 06:00 and 22:00.');
        $offer=['date'=>$date,'qty'=>$qty,'time'=>$time,'total'=>$total];
        lvw_set($id,'offer',$offer);
        lvw_message($id,'Custom offer: '.lvw_summary($p,$offer).' Accept it to confirm the booking.'.($text?' '.$text:''),true);
        lvw_notify($other,'A custom offer for '.$p->post_title,lvw_business($uid).' sent you an offer: '.lvw_summary($p,$offer),$url);
    }elseif($mode==='accept' && !$is_provider && $state==='Enquiry' && $p && $p->post_status==='publish'){
        $offer=lvw_meta($thread,'offer');
        if(!is_array($offer) || !isset($offer['date']))lvw_error('There’s no offer to accept yet.');
        if($why=lvw_check($p,$offer['date'],(int)$offer['qty']))lvw_error('This offer can’t be accepted any more. '.$why.' Ask the provider for a new one.');
        foreach(['kind'=>'booking','date'=>$offer['date'],'qty'=>(int)$offer['qty'],'time'=>(int)$offer['time'],'total'=>(float)$offer['total']] as $k=>$v)lvw_set($id,$k,$v);
        $thread=get_post($id);
        if(!lvw_hold($thread))lvw_error('Those dates were just booked by someone else. Ask the provider for another date.');
        if(!update_post_meta($id,'_lvw_state','Confirmed','Enquiry')){
            lvw_release($thread);
            lvw_error('This conversation was just updated. Check its new status.');
        }
        delete_post_meta($id,'_lvw_offer');
        lvw_message($id,'Offer accepted and booking confirmed: '.lvw_summary($p,$offer).' Pay the provider directly, as agreed here.',true);
        lvw_notify($other,'Offer accepted for '.$p->post_title,lvw_summary($p,$offer),$url);
    }elseif($mode==='review' && !$is_provider && $state==='Completed' && $text && in_array(lvw_field('stars'),['1','2','3','4','5'],true) && isset(LVW_ACCURACY[lvw_field('accuracy')])){
        if(!add_post_meta($id,'_lvw_review_lock',1,true))lvw_error('You’ve already reviewed this booking.');
        $review=lvw_save(['post_type'=>'lvw_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        lvw_set($review,'stars',(int)lvw_field('stars'));
        lvw_set($review,'accuracy',lvw_field('accuracy'));
        lvw_set($review,'booking',$id);
        lvw_set($id,'review',$review);
    }else lvw_error('Fill in the form, then send it again.');
    lvw_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())lvw_go(lvw_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())lvw_go(lvw_url('account'));
    // Provider pages exist only for providers with at least one live service.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!lvw_is_provider($uid) || !lvw_provider_services($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=lvw_text('lvw_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(lvw_field('lvw_nonce'),'lvw_market'))lvw_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))lvw_authenticate($mode);
        if(!$uid)lvw_go(lvw_url('login'));
        match($mode){
            'service'=>lvw_submit_service($uid),
            'service_state'=>lvw_service_state($uid),
            'profile'=>lvw_submit_profile($uid),
            'needs'=>lvw_submit_needs($uid),
            'become_provider'=>lvw_become_provider($uid),
            'report'=>lvw_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(lvw_field('message'));
        if(mb_strlen($text)>2000)lvw_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['book','enquire'],true))lvw_contact($uid,$mode,$text);
        lvw_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['lvw_notice']=$e->getMessage();
    }
});
