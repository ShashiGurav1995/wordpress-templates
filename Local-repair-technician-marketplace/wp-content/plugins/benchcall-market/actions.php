<?php
defined('ABSPATH') || exit;

function bcl_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function bcl_text($key){
    return sanitize_text_field(bcl_field($key));
}
function bcl_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function bcl_error($message){
    throw new RuntimeException($message);
}
function bcl_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))bcl_error('Your changes weren’t saved. Try again.');
    return $id;
}
function bcl_throttle($bucket,$limit,$seconds){
    $key='bcl_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)bcl_error('You’ve sent a lot in a short time. Wait a few minutes, then try again.');
    set_transient($key,$n+1,$seconds);
}
function bcl_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $message=['name'=>$system?'Benchcall':$user->display_name,'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text];
    add_post_meta($id,'_bcl_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_bcl_seen_'.$user->ID,count(get_post_meta($id,'_bcl_message')));
}
function bcl_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))bcl_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)bcl_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))bcl_error($result['error']);
    // A replaced photo is removed from the uploads folder.
    if($current && ($old=bcl_upload_path($current)))wp_delete_file($old);
    return $result['url'];
}
// Search context carried from results to a listing and through sign-up.
function bcl_context(){
    $values=[];
    foreach(['date','window','items','mode','intent'] as $key)$values[$key]=bcl_text($key)?:bcl_query($key);
    return array_filter($values);
}
function bcl_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}

function bcl_authenticate($mode){
    $email=sanitize_email(bcl_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)bcl_error('Enter your email address and password.');
    $return=(int)bcl_field('return_id');
    if($mode==='join'){
        // A filled honeypot, or a form sent within three seconds of loading, is treated as automated. The load time is signed so it can't be backdated.
        [$t,$sig]=array_pad(explode('-',bcl_field('loaded'),2),2,'');
        $age=time()-(int)$t;
        if(bcl_field('website')!=='' || !hash_equals(substr(wp_hash('bcl_join'.(int)$t),0,12),$sig) || $age<3 || $age>DAY_IN_SECONDS)bcl_error('Your account wasn’t created. Reload the page and try again.');
        $name=bcl_text('your_name');
        if(!$name || strlen($pass)<10)bcl_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())bcl_error('Sign-up is closed on this site.');
        $tech=bcl_field('role')==='tech';
        $id=wp_insert_user(['user_login'=>'bcl_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$tech?'bcl_tech':'bcl_customer']);
        if(is_wp_error($id))bcl_error('That email address already has an account. Log in instead.');
        wp_set_auth_cookie($id,true);
        if($tech)bcl_go(bcl_url('account',['tab'=>'profile','welcome'=>1]));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))bcl_error('The email address and password don’t match.');
    }
    $svc=$return && get_post_type($return)==='bcl_service' && get_post_status($return)==='publish';
    bcl_go($svc?add_query_arg(urlencode_deep(bcl_context()),get_permalink($return)).'#book':bcl_url('account'));
}

function bcl_submit_service($uid){
    if(!bcl_is_tech())bcl_error('Only technician accounts can publish a repair listing.');
    $id=(int)bcl_field('service');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='bcl_service' || (int)$p->post_author!==$uid))bcl_error('That listing isn’t yours to edit.');
    if(!$p && count(bcl_tech_services($uid))>=BCL_MAX_SERVICES)bcl_error('Technicians can publish up to '.BCL_MAX_SERVICES.' listings.');
    $title=bcl_text('item_title');
    $about=sanitize_textarea_field(bcl_field('about'));
    $fixes=sanitize_textarea_field(bcl_field('fixes'));
    $category=bcl_text('category');
    $price=round((float)bcl_text('price'),2);
    $multi_price=round((float)bcl_text('multi_price'),2);
    $callout=round((float)bcl_text('callout'),2);
    $max_items=(int)bcl_text('max_items');
    $hours=round((float)bcl_text('hours'),1);
    $lead=(int)bcl_text('lead');
    $warranty=(int)bcl_text('warranty');
    $modes=bcl_multiselect('modes',array_keys(BCL_MODES));
    $includes=bcl_multiselect('includes',array_keys(BCL_INCLUDES));
    $windows=bcl_multiselect('windows',array_keys(BCL_WINDOWS));
    $days=bcl_multiselect('days',BCL_DAYS);
    $areas=bcl_multiselect('areas',BCL_AREAS);
    $policy=bcl_text('policy');
    $instant=bcl_field('instant')==='1'?1:0;
    if(!$title || !$about || !$fixes || !isset(BCL_CATEGORIES[$category]) || !isset(BCL_POLICIES[$policy]) || !in_array($warranty,BCL_WARRANTIES,true))bcl_error('Fill in every field in the listing details.');
    if(!$modes || !$windows || !$days || !$areas)bcl_error('Choose at least one way to repair, one time window, one day and one neighborhood you cover.');
    if($price<10 || $price>2000)bcl_error('Enter a price per device between $10 and $2,000.');
    if($multi_price && ($multi_price>=$price || $multi_price<5))bcl_error('A multi-device price must be lower than the regular price per device.');
    if($callout<0 || $callout>150)bcl_error('Enter a callout fee between $0 and $150.');
    if($max_items<1 || $max_items>BCL_MAX_ITEMS || $hours<0.5 || $hours>8 || $lead<0 || $lead>14)bcl_error('Check the devices per job, how long a repair takes and the notice you need.');
    $photo=bcl_image('photo',$p?bcl_meta($p,'photo'):'');
    if(!$photo)bcl_error('Add a photo of your work or your bench.');
    $id=bcl_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'bcl_service','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    foreach(compact('fixes','category','price','multi_price','callout','max_items','hours','lead','warranty','modes','includes','windows','days','areas','policy','instant','photo') as $k=>$v)bcl_set($id,$k,$v);
    delete_post_meta($id,'_bcl_reject_reason');
    delete_post_meta($id,'_bcl_paused');
    bcl_set($id,'approved',0);
    bcl_go(bcl_url('account',['tab'=>'listings','saved'=>1]));
}
function bcl_service_state($uid){
    $p=get_post((int)bcl_field('service'));
    if(!$p || $p->post_type!=='bcl_service' || (int)$p->post_author!==$uid)bcl_error('That listing isn’t yours.');
    $op=bcl_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        bcl_set($p,'paused',1);
    }elseif($op==='resume' && bcl_meta($p,'paused')){
        // A paused listing returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>bcl_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_bcl_paused');
    }elseif($op==='delete'){
        $upcoming=array_filter(bcl_posts('job',['post_status'=>'private','post_parent'=>$p->ID]),fn($j)=>in_array(bcl_meta($j,'state'),['Confirmed','Repaired'],true));
        if($upcoming)bcl_error('This listing has open jobs. Finish or cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else bcl_error('That action isn’t available for this listing.');
    bcl_go(bcl_url('account',['tab'=>'listings']));
}
function bcl_submit_profile($uid){
    $bio=sanitize_textarea_field(bcl_field('bio'));
    $name=bcl_text('your_name');
    $response=bcl_text('response');
    $specialty=mb_substr(bcl_text('specialty'),0,80);
    $cert=mb_substr(bcl_text('cert'),0,80);
    $bench=bcl_text('bench');
    $bench_address=mb_substr(sanitize_textarea_field(bcl_field('bench_address')),0,200);
    if(!$name)bcl_error('Enter the name customers will see.');
    if(mb_strlen($bio)>900)bcl_error('Keep your introduction under 900 characters.');
    $photo=bcl_image('photo',get_user_meta($uid,'bcl_photo',true));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    update_user_meta($uid,'bcl_bio',$bio);
    update_user_meta($uid,'bcl_photo',$photo);
    update_user_meta($uid,'bcl_specialty',$specialty);
    if(in_array($bench,BCL_AREAS,true))update_user_meta($uid,'bcl_bench',$bench);
    update_user_meta($uid,'bcl_bench_address',$bench_address);
    // Changing the stated certification clears the moderator's check.
    if($cert!==get_user_meta($uid,'bcl_cert',true))delete_user_meta($uid,'bcl_verified');
    update_user_meta($uid,'bcl_cert',$cert);
    if(in_array($response,['within an hour','within a few hours','within a day'],true))update_user_meta($uid,'bcl_response',$response);
    $has=(bool)bcl_tech_services($uid);
    bcl_go(bcl_url('account',['tab'=>$has?'profile':'listings','saved'=>1]+($has?[]:['edit'=>'new'])));
}
// Technicians block windows they can't work. A blocked window holds the value "blocked" and is never taken by a booking.
function bcl_blocks($uid){
    if(!bcl_is_tech())bcl_error('Only technicians can block time.');
    $date=bcl_text('date');
    $d=bcl_date($date);
    if(!$d || $d<bcl_today() || $d>bcl_today()->modify('+'.BCL_HORIZON.' days'))bcl_error('Choose a date in the next '.BCL_HORIZON.' days.');
    $windows=bcl_multiselect('windows',array_keys(BCL_WINDOWS));
    if(!$windows)bcl_error('Choose at least one time window.');
    $unblock=bcl_text('op')==='unblock';
    foreach($windows as $w){
        $key=bcl_slot($uid,$date,$w);
        if($unblock){ if(get_option($key)==='blocked')delete_option($key); }
        elseif(!add_option($key,'blocked','',false) && get_option($key)!=='blocked')bcl_error('You already have a job in the '.strtolower($w).' on '.$d->format('M j').'.');
    }
    bcl_go(bcl_url('account',['tab'=>'calendar']));
}

// Taking a window is a single atomic insert, so two customers can never confirm the same technician, date and window.
function bcl_reserve($job,$check_rules){
    $svc=get_post($job->post_parent);
    $date=bcl_meta($job,'date');$window=bcl_meta($job,'window');
    $start=bcl_window_start($date,$window);
    if(!$svc || $svc->post_status!=='publish' || !$start || $start<=bcl_now())bcl_error('That time can no longer be booked.');
    if($check_rules && !bcl_bookable($svc,$date,$window))bcl_error('That date or time window isn’t open on this listing any more.');
    if(!add_option(bcl_slot(bcl_meta($job,'tech'),$date,$window),$job->ID,'',false))bcl_error('The technician is already booked in that window. Pick another time.');
}
function bcl_contact($uid,$mode,$text){
    $p=get_post((int)bcl_field('service'));
    if(!$p || $p->post_type!=='bcl_service' || $p->post_status!=='publish' || (int)$p->post_author===$uid)bcl_error('This listing isn’t taking requests right now.');
    if(!$text)bcl_error('Write a short message to the technician.');
    bcl_throttle('job',8,600);
    $items=(int)bcl_text('items');
    $device=mb_substr(bcl_text('device'),0,80);
    $issue=mb_substr(sanitize_textarea_field(bcl_field('issue')),0,600);
    $repair_mode=bcl_text('mode');
    $date='';$window='';$total=0;$address='';
    if($items<1 || $items>(int)bcl_meta($p,'max_items'))bcl_error('This listing takes up to '.(int)bcl_meta($p,'max_items').' devices per job.');
    if(!in_array($repair_mode,(array)bcl_meta($p,'modes'),true))bcl_error('Choose how you’d like the repair done.');
    if($mode==='book'){
        if(!$device || !$issue)bcl_error('Tell the technician which device it is and what’s wrong with it.');
        $date=bcl_text('date');$window=bcl_text('window');
        if(bcl_needs_address($repair_mode)){
            $address=mb_substr(sanitize_textarea_field(bcl_field('address')),0,300);
            if(!$address)bcl_error('Add the address for the visit or pickup. Only the technician sees it, after accepting.');
        }
        if(!bcl_available($p,$date,$window))bcl_error('The technician isn’t free in that window. Pick another date or time.');
        $total=bcl_quote($p,$items,$repair_mode)['total'];
    }elseif(($d=bcl_text('date')) && bcl_date($d)){
        $date=$d;
    }
    $instant=$mode==='book' && bcl_meta($p,'instant');
    $state=$mode==='book'?'Requested':'Enquiry';
    $tech=(int)$p->post_author;
    $warranty=(int)bcl_meta($p,'warranty');
    $id=bcl_save(['post_type'=>'bcl_job','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,
        'post_title'=>$p->post_title.' – '.wp_get_current_user()->display_name]);
    $repair=$repair_mode;
    foreach(compact('tech','state','date','window','items','total','device','issue','address','warranty')+['mode'=>$repair] as $key=>$v)bcl_set($id,$key,$v);
    bcl_message($id,$text);
    if($instant){
        try{
            bcl_reserve(get_post($id),true);
            bcl_set($id,'state','Confirmed');
            bcl_message($id,'Instant booking confirmed.'.(bcl_needs_address($repair_mode)?' The technician can now see your address.':'').' Agree the details and payment here.',true);
        }catch(RuntimeException $e){
            wp_delete_post($id,true);
            throw $e;
        }
    }
    $url=bcl_url('account',['job'=>$id]);
    bcl_notify($tech,$instant?'New instant booking':($mode==='book'?'New repair request':'New question about your listing'),wp_get_current_user()->display_name.' wrote: '.$text,$url);
    bcl_go($url);
}
function bcl_report($uid){
    $p=get_post((int)bcl_field('service'));
    $reason=bcl_text('reason');
    $details=sanitize_textarea_field(bcl_field('details'));
    if(!$p || $p->post_type!=='bcl_service' || $p->post_status!=='publish' || !in_array($reason,BCL_REPORT_REASONS,true))bcl_error('Choose a reason for your report.');
    bcl_throttle('report',5,3600);
    $id=bcl_save(['post_type'=>'bcl_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    bcl_set($id,'reason',$reason);
    bcl_set($id,'reporter',$uid);
    bcl_go(add_query_arg('reported',1,get_permalink($p)));
}
function bcl_conversation($uid,$mode,$text){
    $id=(int)bcl_field('job');
    $job=get_post($id);
    if(!bcl_access($job,$uid))bcl_error('This conversation isn’t available.');
    $is_tech=$uid===(int)bcl_meta($job,'tech');
    $other=$is_tech?(int)$job->post_author:(int)bcl_meta($job,'tech');
    $state=bcl_meta($job,'state');
    $url=bcl_url('account',['job'=>$id]);
    $me=wp_get_current_user()->display_name;
    $svc=get_post($job->post_parent);
    if($mode==='reply' && $text){
        bcl_throttle('msg',20,600);
        bcl_message($id,$text);
        bcl_notify($other,'New message about '.get_the_title($job->post_parent),$me.' wrote: '.$text,$url);
    }elseif($mode==='offer' && $is_tech && $svc && in_array($state,['Enquiry','Declined'],true)){
        // A custom quote: the technician proposes a date, window, device count and total. Nothing is reserved until the customer accepts.
        $date=bcl_text('date');$window=bcl_text('window');$items=(int)bcl_text('items');$total=round((float)bcl_text('total'),2);
        $repair=bcl_text('mode');
        $start=bcl_window_start($date,$window);
        if(!$start || $start<=bcl_now() || bcl_date($date)>bcl_today()->modify('+'.BCL_HORIZON.' days'))bcl_error('Choose a future date in the next '.BCL_HORIZON.' days and a time window.');
        if(!in_array($repair,(array)bcl_meta($svc,'modes'),true))bcl_error('Choose how the repair will be done.');
        if($items<1 || $items>BCL_MAX_ITEMS || $total<10 || $total>20000)bcl_error('Enter the number of devices and a total between $10 and $20,000.');
        if(get_option(bcl_slot($uid,$date,$window)))bcl_error('You’re already booked or blocked in that window.');
        foreach(compact('date','window','items','total')+['mode'=>$repair] as $k=>$v)bcl_set($id,$k,$v);
        bcl_set($id,'state','Offered');
        bcl_message($id,'Quote: '.bcl_money($total).' for '.$items.' device'.($items>1?'s':'').', '.$start->format('D, M j').', '.strtolower($window).', '.strtolower($repair).'.'.($text?' '.$text:''),true);
        bcl_notify($other,'You have a quote from '.$me,bcl_money($total).' on '.$start->format('M j'),$url);
    }elseif($mode==='change'){
        $next=bcl_text('state');
        if(!isset(bcl_transitions($state,$is_tech,$job)[$next]))bcl_error('That action isn’t available for this job.');
        if($next==='Confirmed' && in_array($state,['Requested','Offered'],true)){
            if($state==='Offered' && bcl_needs_address(bcl_meta($job,'mode'))){
                $address=mb_substr(sanitize_textarea_field(bcl_field('address')),0,300);
                if(!$address && !bcl_meta($job,'address'))bcl_error('Add the address for the visit or pickup.');
                if($address)bcl_set($id,'address',$address);
            }
            bcl_reserve($job,$state==='Requested');
        }
        if(!update_post_meta($id,'_bcl_state',$next,$state)){
            if($next==='Confirmed' && in_array($state,['Requested','Offered'],true))bcl_release($job);
            bcl_error('This job was just updated. Check its new status.');
        }
        if($next==='Cancelled' || $next==='Declined')bcl_release($job);
        if($next==='Completed')bcl_set($id,'completed_on',bcl_today()->format('Y-m-d'));
        $late=$next==='Cancelled' && bcl_late_cancel($job);
        $where=bcl_needs_address(bcl_meta($job,'mode'))?' The technician can now see the address.':'';
        $warranty=(int)bcl_meta($job,'warranty');
        $notes=[
            'Confirmed'=>match($state){
                'Offered'=>'Quote accepted. The time window is booked.'.$where,
                'Repaired'=>'The customer says the fault isn’t fixed yet. The job is open again: agree next steps here.',
                default=>'Job accepted.'.$where.' Agree the details and payment here.'
            },
            'Declined'=>'The technician declined this request.',
            'Cancelled'=>$me.' cancelled this job'.($late?', inside the listing’s cancellation window.':'.'),
            'Repaired'=>'Marked as repaired. The customer can now confirm the repair works, or say it’s still faulty.',
            'Completed'=>'Repair confirmed by the customer.'.($warranty?' The '.$warranty.'-day repair warranty starts today.':'').' The customer can now leave a review.',
            'Enquiry'=>$is_tech?'The technician withdrew the quote.':'The customer declined the quote.'
        ];
        bcl_message($id,$notes[$next],true);
        bcl_notify($other,'Job update: '.get_the_title($job->post_parent),$notes[$next],$url);
    }elseif($mode==='review' && !$is_tech && $state==='Completed' && $text && in_array(bcl_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_bcl_review','pending',true))bcl_error('You’ve already reviewed this repair.');
        $review=bcl_save(['post_type'=>'bcl_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$job->post_parent,
            'post_title'=>$me,'post_content'=>$text]);
        bcl_set($review,'stars',(int)bcl_field('stars'));
        bcl_set($review,'job',$id);
        bcl_set($id,'review',$review);
    }else bcl_error('Fill in the form, then send it again.');
    bcl_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())bcl_go(bcl_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())bcl_go(bcl_url('account'));
    // Technician pages exist only for technicians with at least one published listing.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!bcl_is_tech($uid) || !bcl_tech_services($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=bcl_text('bcl_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(bcl_field('bcl_nonce'),'bcl_market'))bcl_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))bcl_authenticate($mode);
        if(!$uid)bcl_go(bcl_url('login'));
        match($mode){
            'listing'=>bcl_submit_service($uid),
            'listing_state'=>bcl_service_state($uid),
            'profile'=>bcl_submit_profile($uid),
            'blocks'=>bcl_blocks($uid),
            'report'=>bcl_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(bcl_field('message'));
        if(mb_strlen($text)>2000)bcl_error('Keep messages under 2,000 characters.');
        // Without JavaScript the submit button always says "book": the intent radio decides.
        if($mode==='book' && bcl_text('intent')==='enquire')$mode='enquire';
        if(in_array($mode,['book','enquire'],true))bcl_contact($uid,$mode,$text);
        bcl_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['bcl_notice']=$e->getMessage();
    }
});
