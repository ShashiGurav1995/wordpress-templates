<?php
defined('ABSPATH') || exit;

function slk_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function slk_text($key){
    return sanitize_text_field(slk_field($key));
}
function slk_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function slk_error($message){
    throw new RuntimeException($message);
}
function slk_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))slk_error('Your changes weren’t saved. Try again.');
    return $id;
}
function slk_throttle($bucket,$limit,$seconds){
    $key='slk_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)slk_error('You’ve sent a lot in a short time. Wait a few minutes, then try again.');
    set_transient($key,$n+1,$seconds);
}
function slk_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $message=['name'=>$system?'Supperlark':$user->display_name,'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text];
    add_post_meta($id,'_slk_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_slk_seen_'.$user->ID,count(get_post_meta($id,'_slk_message')));
}
function slk_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))slk_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)slk_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))slk_error($result['error']);
    return $result['url'];
}
// Search context carried from results to a menu and through sign-up.
function slk_context(){
    $values=[];
    foreach(['date','service','guests','intent'] as $key)$values[$key]=slk_text($key)?:slk_query($key);
    return array_filter($values);
}
function slk_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}

function slk_authenticate($mode){
    $email=sanitize_email(slk_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)slk_error('Enter your email address and password.');
    $return=(int)slk_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(slk_field('website')!=='' || time()-(int)slk_field('loaded')<2)slk_error('Your account wasn’t created. Reload the page and try again.');
        $name=slk_text('name');
        if(!$name || strlen($pass)<10)slk_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())slk_error('Sign-up is closed on this site.');
        $chef=slk_field('role')==='chef';
        $id=wp_insert_user(['user_login'=>'slk_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$chef?'slk_chef':'slk_guest']);
        if(is_wp_error($id))slk_error('That email address already has an account. Log in instead.');
        wp_set_auth_cookie($id,true);
        if($chef)slk_go(slk_url('account',['tab'=>'profile','welcome'=>1]));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))slk_error('The email address and password don’t match.');
    }
    $menu=$return && get_post_type($return)==='slk_menu' && get_post_status($return)==='publish';
    slk_go($menu?add_query_arg(urlencode_deep(slk_context()),get_permalink($return)).'#book':slk_url('account'));
}

function slk_submit_menu($uid){
    if(!slk_is_chef())slk_error('Only chef accounts can publish a menu.');
    $id=(int)slk_field('menu');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='slk_menu' || (int)$p->post_author!==$uid))slk_error('That menu isn’t yours to edit.');
    if(!$p && count(slk_chef_menus($uid))>=SLK_MAX_MENUS)slk_error('Chefs can publish up to '.SLK_MAX_MENUS.' menus.');
    $title=slk_text('title');
    $about=sanitize_textarea_field(slk_field('about'));
    $dishes=sanitize_textarea_field(slk_field('dishes'));
    $cuisine=slk_text('cuisine');
    $format=slk_text('format');
    $price=round((float)slk_text('price'),2);
    $group_price=round((float)slk_text('group_price'),2);
    $min_guests=(int)slk_text('min_guests');
    $max_guests=(int)slk_text('max_guests');
    $courses=(int)slk_text('courses');
    $lead=(int)slk_text('lead');
    $hours=round((float)slk_text('hours'),1);
    $diets=slk_multiselect('diets',SLK_DIETS);
    $includes=slk_multiselect('includes',array_keys(SLK_INCLUDES));
    $services=slk_multiselect('services',array_keys(SLK_SERVICES));
    $days=slk_multiselect('days',SLK_DAYS);
    $areas=slk_multiselect('areas',SLK_AREAS);
    $policy=slk_text('policy');
    $instant=slk_field('instant')==='1'?1:0;
    if(!$title || !$about || !$dishes || !in_array($cuisine,SLK_CUISINES,true) || !isset(SLK_FORMATS[$format]) || !isset(SLK_POLICIES[$policy]))slk_error('Fill in every field in the menu details.');
    if(!$services || !$days || !$areas)slk_error('Choose at least one meal, one day and one neighborhood you travel to.');
    if($price<15 || $price>500)slk_error('Enter a price per guest between $15 and $500.');
    if($group_price && ($group_price>=$price || $group_price<10))slk_error('A group price must be lower than the regular price per guest.');
    if($min_guests<1 || $max_guests>SLK_MAX_GUESTS || $max_guests<$min_guests)slk_error('Choose a guest range between 1 and '.SLK_MAX_GUESTS.', with the minimum no higher than the maximum.');
    if($courses<1 || $courses>12 || $lead<1 || $lead>30 || $hours<1 || $hours>8)slk_error('Check the number of courses, the notice you need and how long you stay.');
    $photo=slk_image('photo',$p?slk_meta($p,'photo'):'');
    if(!$photo)slk_error('Add a photo of a dish from this menu.');
    $id=slk_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'slk_menu','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    foreach(compact('dishes','cuisine','format','price','group_price','min_guests','max_guests','courses','lead','hours','diets','includes','services','days','areas','policy','instant','photo') as $k=>$v)slk_set($id,$k,$v);
    delete_post_meta($id,'_slk_reject_reason');
    delete_post_meta($id,'_slk_paused');
    slk_go(slk_url('account',['tab'=>'menus','saved'=>1]));
}
function slk_menu_state($uid){
    $p=get_post((int)slk_field('menu'));
    if(!$p || $p->post_type!=='slk_menu' || (int)$p->post_author!==$uid)slk_error('That menu isn’t yours.');
    $op=slk_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        slk_set($p,'paused',1);
    }elseif($op==='resume' && slk_meta($p,'paused')){
        // A paused menu returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>slk_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_slk_paused');
    }elseif($op==='delete'){
        $upcoming=array_filter(slk_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>slk_meta($t,'state')==='Confirmed' && slk_date(slk_meta($t,'date'))>=slk_today());
        if($upcoming)slk_error('This menu has confirmed bookings coming up. Cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else slk_error('That action isn’t available for this menu.');
    slk_go(slk_url('account',['tab'=>'menus']));
}
function slk_submit_profile($uid){
    $bio=sanitize_textarea_field(slk_field('bio'));
    $name=slk_text('name');
    $response=slk_text('response');
    $specialty=mb_substr(slk_text('specialty'),0,80);
    $cert=mb_substr(slk_text('cert'),0,80);
    if(!$name)slk_error('Enter the name guests will see.');
    if(mb_strlen($bio)>900)slk_error('Keep your introduction under 900 characters.');
    $photo=slk_image('photo',get_user_meta($uid,'slk_photo',true));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    update_user_meta($uid,'slk_bio',$bio);
    update_user_meta($uid,'slk_photo',$photo);
    update_user_meta($uid,'slk_specialty',$specialty);
    // Changing the stated certificate clears the moderator's check.
    if($cert!==get_user_meta($uid,'slk_cert',true))delete_user_meta($uid,'slk_verified');
    update_user_meta($uid,'slk_cert',$cert);
    if(in_array($response,['within an hour','within a few hours','within a day'],true))update_user_meta($uid,'slk_response',$response);
    slk_go(slk_url('account',['tab'=>slk_chef_menus($uid)?'profile':'menus','saved'=>1]+(slk_chef_menus($uid)?[]:['edit'=>'new'])));
}
// Chefs block a date and meal they can't cook. A blocked slot holds the value "blocked" and is never taken by a booking.
function slk_blocks($uid){
    if(!slk_is_chef())slk_error('Only chefs can block dates.');
    $date=slk_text('date');
    $d=slk_date($date);
    if(!$d || $d<slk_today() || $d>slk_today()->modify('+'.SLK_HORIZON.' days'))slk_error('Choose a date in the next '.SLK_HORIZON.' days.');
    $services=slk_multiselect('services',array_keys(SLK_SERVICES));
    if(!$services)slk_error('Choose lunch, dinner or both.');
    $unblock=slk_text('op')==='unblock';
    foreach($services as $s){
        $key=slk_slot($uid,$date,$s);
        if($unblock){ if(get_option($key)==='blocked')delete_option($key); }
        elseif(!add_option($key,'blocked','',false) && get_option($key)!=='blocked')slk_error('You already have a booking for '.strtolower($s).' on '.$d->format('M j').'.');
    }
    slk_go(slk_url('account',['tab'=>'calendar']));
}

// Taking a slot is a single atomic insert, so two guests can never confirm the same chef, date and meal.
function slk_reserve($thread,$check_rules){
    $menu=get_post($thread->post_parent);
    $date=slk_meta($thread,'date');$service=slk_meta($thread,'service');
    $d=slk_date($date);
    if(!$menu || $menu->post_status!=='publish' || !$d || $d<=slk_today())slk_error('That date can no longer be booked.');
    if($check_rules && !slk_bookable($menu,$date,$service))slk_error('That date or meal isn’t open on this menu any more.');
    if(!add_option(slk_slot(slk_meta($thread,'chef'),$date,$service),$thread->ID,'',false))slk_error('The chef is already booked for that meal. Pick another date.');
}
function slk_contact($uid,$mode,$text){
    $p=get_post((int)slk_field('menu'));
    if(!$p || $p->post_type!=='slk_menu' || $p->post_status!=='publish' || (int)$p->post_author===$uid)slk_error('This menu isn’t taking requests right now.');
    if(!$text)slk_error('Write a short message to the chef.');
    slk_throttle('thread',8,600);
    $guests=(int)slk_text('guests');
    $occasion=mb_substr(slk_text('occasion'),0,60);
    $dietary=mb_substr(sanitize_textarea_field(slk_field('dietary')),0,400);
    $date='';$service='';$total=0;$address='';
    if($guests<1 || $guests>(int)slk_meta($p,'max_guests'))slk_error('This menu serves up to '.(int)slk_meta($p,'max_guests').' guests.');
    if($mode==='book'){
        $date=slk_text('date');$service=slk_text('service');
        $address=mb_substr(sanitize_textarea_field(slk_field('address')),0,300);
        if(!$address)slk_error('Add the address where the chef will cook. Only the chef sees it, after accepting.');
        if(!slk_available($p,$date,$service))slk_error('The chef isn’t free for that meal. Pick another date or meal.');
        $total=slk_quote($p,$guests)['total'];
    }elseif(($d=slk_text('date')) && slk_date($d)){
        $date=$d;
    }
    $instant=$mode==='book' && slk_meta($p,'instant');
    $state=$mode==='book'?'Requested':'Enquiry';
    $chef=(int)$p->post_author;
    $id=slk_save(['post_type'=>'slk_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,
        'post_title'=>$p->post_title.' – '.wp_get_current_user()->display_name]);
    foreach(compact('chef','state','date','service','guests','total','occasion','dietary','address') as $key=>$v)slk_set($id,$key,$v);
    slk_message($id,$text);
    if($instant){
        try{
            slk_reserve(get_post($id),true);
            slk_set($id,'state','Confirmed');
            slk_message($id,'Instant booking confirmed. The chef can now see your address. Agree the arrival time and payment here.',true);
        }catch(RuntimeException $e){
            wp_delete_post($id,true);
            throw $e;
        }
    }
    $url=slk_url('account',['thread'=>$id]);
    slk_notify($chef,$instant?'New instant booking':($mode==='book'?'New booking request':'New question about your menu'),wp_get_current_user()->display_name.' wrote: '.$text,$url);
    slk_go($url);
}
function slk_report($uid){
    $p=get_post((int)slk_field('menu'));
    $reason=slk_text('reason');
    $details=sanitize_textarea_field(slk_field('details'));
    if(!$p || $p->post_type!=='slk_menu' || $p->post_status!=='publish' || !in_array($reason,SLK_REPORT_REASONS,true))slk_error('Choose a reason for your report.');
    slk_throttle('report',5,3600);
    $id=slk_save(['post_type'=>'slk_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    slk_set($id,'reason',$reason);
    slk_set($id,'reporter',$uid);
    slk_go(add_query_arg('reported',1,get_permalink($p)));
}
function slk_conversation($uid,$mode,$text){
    $id=(int)slk_field('thread');
    $thread=get_post($id);
    if(!slk_access($thread,$uid))slk_error('This conversation isn’t available.');
    $is_chef=$uid===(int)slk_meta($thread,'chef');
    $other=$is_chef?(int)$thread->post_author:(int)slk_meta($thread,'chef');
    $state=slk_meta($thread,'state');
    $url=slk_url('account',['thread'=>$id]);
    $me=wp_get_current_user()->display_name;
    if($mode==='reply' && $text){
        slk_throttle('msg',20,600);
        slk_message($id,$text);
        slk_notify($other,'New message about '.get_the_title($thread->post_parent),$me.' wrote: '.$text,$url);
    }elseif($mode==='offer' && $is_chef && in_array($state,['Enquiry','Declined'],true)){
        // A custom quote: the chef proposes a date, meal, guest count and total. Nothing is reserved until the guest accepts.
        $date=slk_text('date');$service=slk_text('service');$guests=(int)slk_text('guests');$total=round((float)slk_text('total'),2);
        $d=slk_date($date);
        if(!$d || $d<=slk_today() || $d>slk_today()->modify('+'.SLK_HORIZON.' days') || !isset(SLK_SERVICES[$service]))slk_error('Choose a future date in the next '.SLK_HORIZON.' days and a meal.');
        if($guests<1 || $guests>SLK_MAX_GUESTS || $total<15 || $total>20000)slk_error('Enter the number of guests and a total between $15 and $20,000.');
        if(get_option(slk_slot($uid,$date,$service)))slk_error('You’re already booked or blocked for that meal.');
        foreach(compact('date','service','guests','total') as $k=>$v)slk_set($id,$k,$v);
        slk_set($id,'state','Offered');
        slk_message($id,'Quote: '.slk_money($total).' for '.$guests.' guest'.($guests>1?'s':'').', '.$d->format('D, M j').', '.strtolower($service).'.'.($text?' '.$text:''),true);
        slk_notify($other,'You have a quote from '.$me,slk_money($total).' for '.$guests.' guests on '.$d->format('M j'),$url);
    }elseif($mode==='change'){
        $next=slk_text('state');
        if(!isset(slk_transitions($state,$is_chef,$thread)[$next]))slk_error('That action isn’t available for this booking.');
        if($next==='Confirmed'){
            if($state==='Offered'){
                $address=mb_substr(sanitize_textarea_field(slk_field('address')),0,300);
                if(!$address && !slk_meta($thread,'address'))slk_error('Add the address where the chef will cook.');
                if($address)slk_set($id,'address',$address);
            }
            slk_reserve($thread,$state==='Requested');
        }
        if(!update_post_meta($id,'_slk_state',$next,$state)){
            if($next==='Confirmed')slk_release($thread);
            slk_error('This booking was just updated. Check its new status.');
        }
        if($next==='Cancelled' || $next==='Declined')slk_release($thread);
        $late=$next==='Cancelled' && slk_late_cancel($thread);
        $notes=[
            'Confirmed'=>$state==='Offered'?'Quote accepted. The date is booked and the chef can now see the address.':'Booking accepted. The chef can now see the address. Agree the arrival time and payment here.',
            'Declined'=>'The chef declined this request.',
            'Cancelled'=>$me.' cancelled this booking'.($late?', inside the menu’s cancellation window.':'.'),
            'Completed'=>'Meal marked as served. The guest can now leave a review.',
            'Enquiry'=>$is_chef?'The chef withdrew the quote.':'The guest declined the quote.'
        ];
        slk_message($id,$notes[$next],true);
        slk_notify($other,'Booking update: '.get_the_title($thread->post_parent),$notes[$next],$url);
    }elseif($mode==='review' && !$is_chef && $state==='Completed' && $text && in_array(slk_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_slk_review','pending',true))slk_error('You’ve already reviewed this meal.');
        $review=slk_save(['post_type'=>'slk_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>$me,'post_content'=>$text]);
        slk_set($review,'stars',(int)slk_field('stars'));
        slk_set($review,'booking',$id);
        slk_set($id,'review',$review);
    }else slk_error('Fill in the form, then send it again.');
    slk_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())slk_go(slk_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())slk_go(slk_url('account'));
    // Chef pages exist only for chefs with at least one published menu.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!slk_is_chef($uid) || !slk_chef_menus($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=slk_text('slk_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(slk_field('slk_nonce'),'slk_market'))slk_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))slk_authenticate($mode);
        if(!$uid)slk_go(slk_url('login'));
        match($mode){
            'menu'=>slk_submit_menu($uid),
            'menu_state'=>slk_menu_state($uid),
            'profile'=>slk_submit_profile($uid),
            'blocks'=>slk_blocks($uid),
            'report'=>slk_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(slk_field('message'));
        if(mb_strlen($text)>2000)slk_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['book','enquire'],true))slk_contact($uid,$mode,$text);
        slk_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['slk_notice']=$e->getMessage();
    }
});
