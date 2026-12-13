<?php
defined('ABSPATH') || exit;

function tkl_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function tkl_text($key){
    return sanitize_text_field(tkl_field($key));
}
function tkl_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function tkl_error($message){
    throw new RuntimeException($message);
}
function tkl_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))tkl_error('Your changes weren’t saved. Try again.');
    return $id;
}
function tkl_throttle($bucket,$limit,$seconds){
    $key='tkl_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)tkl_error('You’ve sent a lot in a short time. Wait a few minutes, then send again.');
    set_transient($key,$n+1,$seconds);
}
function tkl_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $name=$system?'Tuckleaf':(tkl_is_supplier($user->ID)?tkl_company($user->ID):(tkl_umeta($user->ID,'brand')?:$user->display_name));
    $message=['name'=>$name,'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text];
    add_post_meta($id,'_tkl_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_tkl_seen_'.$user->ID,count(get_post_meta($id,'_tkl_message')));
}
function tkl_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))tkl_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)tkl_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))tkl_error($result['error']);
    return $result['url'];
}
function tkl_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array((string)$v,$input,true)));
}

function tkl_authenticate($mode){
    $email=sanitize_email(tkl_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)tkl_error('Enter your email address and password.');
    $return=(int)tkl_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(tkl_field('website')!=='' || time()-(int)tkl_field('loaded')<2)tkl_error('Your account wasn’t created. Reload the page and try again.');
        $name=tkl_text('your_name');
        if(!$name || strlen($pass)<10)tkl_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())tkl_error('Sign-up is closed on this site.');
        $as=in_array(tkl_field('role'),['supplier','pro'],true)?tkl_field('role'):'buyer';
        $business=mb_substr(tkl_text('business'),0,80);
        if($as!=='buyer' && !$business)tkl_error('Enter your company or studio name.');
        $id=wp_insert_user(['user_login'=>'tkl_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($business?:$name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$as==='buyer'?'tkl_buyer':'tkl_supplier']);
        if(is_wp_error($id))tkl_error('That email address already has an account. Log in instead.');
        if($as==='buyer' && $business)update_user_meta($id,'tkl_brand',$business);
        if($as!=='buyer'){
            update_user_meta($id,'tkl_company',$business);
            update_user_meta($id,'tkl_type',$as==='pro'?'Design studio':'Manufacturer');
        }
        wp_set_auth_cookie($id,true);
        if($as!=='buyer')tkl_go(tkl_url('account',['tab'=>'profile','welcome'=>1]));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))tkl_error('The email address and password don’t match.');
    }
    $listing=$return && get_post_type($return)==='tkl_item' && get_post_status($return)==='publish';
    tkl_go($listing?get_permalink($return).'#order':tkl_url('account'));
}

function tkl_submit_item($uid){
    if(!tkl_is_supplier())tkl_error('Only supplier accounts can list packaging or services.');
    if(!tkl_umeta($uid,'company') || !tkl_umeta($uid,'state'))tkl_error('Fill in your supplier profile before adding a listing.');
    $id=(int)tkl_field('item');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='tkl_item' || (int)$p->post_author!==$uid))tkl_error('That listing isn’t yours to edit.');
    if(!$p && count(tkl_supplier_items($uid))>=TKL_MAX_LISTINGS)tkl_error('Suppliers can have up to '.TKL_MAX_LISTINGS.' listings.');
    $kind=$p?tkl_meta($p,'kind'):(tkl_field('kind')==='service'?'service':'product');
    $title=tkl_text('item_title');
    $about=sanitize_textarea_field(tkl_field('about'));
    // Packaging and services use separate category menus in the form.
    $cat=tkl_text($kind==='service'?'service_category':'category');
    $cats=$kind==='service'?TKL_SERVICES:TKL_CATEGORIES;
    if(!$title || !$about || !isset($cats[$cat]))tkl_error('Add a title, a description and a category.');
    $fields=['kind'=>$kind,'cat'=>$cat];
    $certs=tkl_certs($uid);
    if($kind==='product'){
        $f=[
            'material'=>tkl_text('material'),'end'=>tkl_text('end'),'fsc'=>tkl_field('fsc')==='1'?1:0,'recycled'=>max(0,min(100,(int)tkl_text('recycled'))),
            'size'=>mb_substr(tkl_text('size'),0,60),'unit'=>mb_substr(tkl_text('unit'),0,30),'case_pack'=>(int)tkl_text('case_pack'),'lead'=>(int)tkl_text('lead'),
            'fulfil'=>tkl_multiselect('fulfil',array_keys(TKL_FULFIL)),'ship_fee'=>round((float)tkl_text('ship_fee'),2),
            'print'=>tkl_field('print')==='1'?1:0,'print_fee'=>round((float)tkl_text('print_fee'),2),'co2'=>(int)tkl_text('co2'),
            'specs'=>sanitize_textarea_field(mb_substr(tkl_field('specs'),0,600)),
        ];
        if(!in_array($f['material'],TKL_MATERIALS,true) || !isset(TKL_END[$f['end']]))tkl_error('Choose the main material and what happens to it after use.');
        // A claim that needs a certificate is only allowed when the supplier holds it.
        $need=TKL_END[$f['end']][2];
        if($need && !in_array($need,$certs,true))tkl_error('To call this '.strtolower(TKL_END[$f['end']][0]).', add your '.$need.' certificate to your supplier profile first.');
        if($f['fsc'] && !in_array(TKL_FSC,$certs,true))tkl_error('To mark this FSC certified, add your FSC Chain of Custody certificate to your supplier profile first.');
        if(!$f['size'] || !$f['unit'])tkl_error('Give the size and what one unit is, for example 10 × 13 in and mailer.');
        if($f['case_pack']<1 || $f['case_pack']>5000)tkl_error('Enter how many units come in a case, between 1 and 5,000.');
        if($f['lead']<1 || $f['lead']>60)tkl_error('Enter a lead time between 1 and 60 working days.');
        if(!$f['fulfil'])tkl_error('Choose at least one way to get the order to the buyer.');
        if(in_array('parcel',$f['fulfil'],true) && ($f['ship_fee']<0 || $f['ship_fee']>500))tkl_error('Enter a parcel shipping fee between $0 and $500.');
        if($f['print'] && ($f['print_fee']<0 || $f['print_fee']>2000))tkl_error('Enter a print setup fee between $0 and $2,000.');
        if(!$f['print'])$f['print_fee']=0;
        if($f['co2']<0 || $f['co2']>5000)$f['co2']=0;
        // Tiers arrive as parallel lists; empty rows are skipped.
        $qtys=(array)($_POST['tier_qty']??[]);$prices=(array)($_POST['tier_price']??[]);
        $tiers=[];
        foreach(array_slice($qtys,0,4,true) as $i=>$q){
            $q=(int)(is_string($q)?$q:0);$pr=round((float)(is_string($prices[$i]??null)?$prices[$i]:0),3);
            if($q<=0 && $pr<=0)continue;
            if($q<1 || $q>TKL_MAX_UNITS || $pr<0.01 || $pr>500)tkl_error('Each price tier needs a quantity up to '.tkl_num(TKL_MAX_UNITS).' and a unit price between $0.01 and $500.');
            if($q%$f['case_pack'])tkl_error('Tier quantities must be whole cases of '.$f['case_pack'].'. '.tkl_num($q).' isn’t.');
            $tiers[]=[$q,$pr];
        }
        if(!$tiers)tkl_error('Add at least one price tier. The first tier’s quantity is your minimum order.');
        usort($tiers,fn($a,$b)=>$a[0]<=>$b[0]);
        for($i=1;$i<count($tiers);$i++){
            if($tiers[$i][0]===$tiers[$i-1][0] || $tiers[$i][1]>=$tiers[$i-1][1])tkl_error('Each bigger tier needs a larger quantity and a lower unit price than the one before.');
        }
        $f['tiers']=$tiers;
        $samples=tkl_field('samples');
        $f['sample_price']=match($samples){'free'=>0,'paid'=>round((float)tkl_text('sample_fee'),2),default=>-1};
        if($samples==='paid' && ($f['sample_price']<1 || $f['sample_price']>100))tkl_error('Enter a sample price between $1 and $100, or offer samples free.');
        $stock=(int)tkl_text('stock');
        if($stock<0 || $stock>TKL_MAX_UNITS)tkl_error('Enter the units in stock, up to '.tkl_num(TKL_MAX_UNITS).'.');
        $fields+=$f;
    }else{
        $f=['rate'=>round((float)tkl_text('rate'),2),'length'=>(int)tkl_text('length'),'mode'=>tkl_multiselect('mode',array_keys(TKL_MODES)),
            'days'=>tkl_multiselect('days',TKL_DAYS),'starts'=>array_map('intval',tkl_multiselect('starts',array_map('strval',range(7,19)))),
            'includes'=>mb_substr(tkl_text('includes'),0,200),'meet'=>sanitize_textarea_field(mb_substr(tkl_field('meet'),0,300))];
        if($f['rate']<20 || $f['rate']>1000)tkl_error('Enter an hourly rate between $20 and $1,000.');
        if($f['length']<1 || $f['length']>4)tkl_error('A session runs for 1 to 4 hours.');
        if(!$f['mode'] || !$f['days'] || !$f['starts'])tkl_error('Choose how you meet, and at least one day and start time.');
        if(max($f['starts'])+$f['length']>21)tkl_error('Sessions need to finish by 9 pm. Choose earlier start times or a shorter session.');
        if(!$f['includes'])tkl_error('Say what the buyer gets from the session.');
        if(!$f['meet'])tkl_error('Add the video link or address. Buyers see it only after you confirm.');
        $fields+=$f;
    }
    $photo=tkl_image('photo',$p?tkl_meta($p,'photo'):'');
    if(!$photo)tkl_error('Add a photo.');
    $id=tkl_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'tkl_item','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    if($p && tkl_meta($p,'photo')!==$photo)tkl_delete_upload(tkl_meta($p,'photo'));
    foreach($fields+['photo'=>$photo] as $k=>$v)tkl_set($id,$k,$v);
    // Stock changes only when the supplier changed the number shown, so units held by open orders aren't overwritten.
    if($kind==='product' && (!$p || (string)$stock!==tkl_field('stock_was')))update_post_meta($id,'_tkl_left',$stock);
    delete_post_meta($id,'_tkl_reject_reason');
    delete_post_meta($id,'_tkl_paused');
    delete_post_meta($id,'_tkl_approved');
    tkl_go(tkl_url('account',['tab'=>'listings','saved'=>1]));
}
function tkl_item_state($uid){
    $p=get_post((int)tkl_field('item'));
    if(!$p || $p->post_type!=='tkl_item' || (int)$p->post_author!==$uid)tkl_error('That listing isn’t yours.');
    $op=tkl_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        tkl_set($p,'paused',1);
    }elseif($op==='resume' && tkl_meta($p,'paused')){
        // A paused listing returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>tkl_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_tkl_paused');
    }elseif($op==='delete'){
        $open=array_filter(tkl_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>in_array(tkl_meta($t,'state'),['Requested','Confirmed','Shipped'],true));
        if($open)tkl_error('This listing has open orders or bookings. Finish or cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else tkl_error('That action isn’t available for this listing.');
    tkl_go(tkl_url('account',['tab'=>'listings']));
}
function tkl_submit_profile($uid){
    if(!tkl_is_supplier())tkl_error('Only supplier accounts have a supplier profile.');
    $company=mb_substr(tkl_text('company'),0,60);
    $name=mb_substr(tkl_text('your_name'),0,45);
    $city=mb_substr(tkl_text('city'),0,40);
    $state=tkl_text('state');
    $type=tkl_text('type');
    $since=(int)tkl_text('since');
    $story=sanitize_textarea_field(tkl_field('story'));
    $reply=tkl_text('reply');
    $certs=tkl_multiselect('certs',array_keys(TKL_CERTS));
    $numbers=[];
    $input=is_array($_POST['cert_no']??null)?$_POST['cert_no']:[];
    foreach($certs as $i=>$c){
        $n=mb_substr(sanitize_text_field(wp_unslash(is_string($input[$i]??null)?$input[$i]:'')),0,40);
        if(!$n)tkl_error('Enter the certificate or licence number for '.$c.'. Only moderators see it.');
        $numbers[$c]=$n;
    }
    if(!$company || !$name || !$city)tkl_error('Enter your company name, your own name and your city.');
    if(!isset(TKL_STATES[$state]) || !in_array($type,TKL_TYPES,true))tkl_error('Choose your state and what kind of business you are.');
    if($since<1900 || $since>(int)wp_date('Y'))tkl_error('Enter the year the business started.');
    if(mb_strlen($story)>900)tkl_error('Keep your story under 900 characters.');
    // Changing certificates means a moderator checks them again.
    $old=tkl_umeta($uid,'cert_no');
    if($numbers!==(is_array($old)?$old:[]))delete_user_meta($uid,'tkl_verified');
    $photo=tkl_image('photo',tkl_umeta($uid,'photo'));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    if(tkl_umeta($uid,'photo')!==$photo)tkl_delete_upload(tkl_umeta($uid,'photo'));
    foreach(compact('company','city','state','type','since','story','certs','photo')+['cert_no'=>$numbers] as $k=>$v)update_user_meta($uid,'tkl_'.$k,$v);
    if(in_array($reply,TKL_REPLY,true))update_user_meta($uid,'tkl_reply',$reply);
    tkl_go(tkl_url('account',['tab'=>'profile','saved'=>1]));
}
function tkl_submit_brand($uid){
    $brand=mb_substr(tkl_text('brand'),0,80);
    update_user_meta($uid,'tkl_brand',$brand);
    tkl_go(tkl_url('account',['tab'=>'settings','saved'=>1]));
}
function tkl_become_supplier($uid){
    if(!tkl_role('buyer'))tkl_error('Your account can already sell, or isn’t a buyer account.');
    wp_get_current_user()->set_role('tkl_supplier');
    if(!tkl_umeta($uid,'company') && tkl_umeta($uid,'brand'))update_user_meta($uid,'tkl_company',tkl_umeta($uid,'brand'));
    tkl_go(tkl_url('account',['tab'=>'profile','welcome'=>1]));
}

function tkl_contact($uid,$mode,$text){
    $p=get_post((int)tkl_field('item'));
    if(!$p || $p->post_type!=='tkl_item' || $p->post_status!=='publish' || (int)$p->post_author===$uid)tkl_error('This listing isn’t taking requests right now.');
    $service=tkl_is_service($p);
    $kind=match(true){$mode==='enquire'=>'enquiry',$mode==='sample'=>'sample',$service=>'booking',default=>'order'};
    $supplier=(int)$p->post_author;
    $f=['kind'=>$kind,'supplier'=>$supplier,'state'=>$kind==='enquiry'?'Enquiry':'Requested'];
    $summary='';
    if($kind==='enquiry'){
        if(!$text)tkl_error('Write your question for the supplier.');
        $qty=(int)tkl_text('qty');$target=round((float)tkl_text('target'),3);
        if($qty && !$service){
            if($qty<1 || $qty>TKL_MAX_UNITS*5)tkl_error('Enter a quantity up to '.tkl_num(TKL_MAX_UNITS*5).'.');
            $f['qty']=$qty;
            $now=tkl_unit_price($p,$qty);
            if($target>0 && $target<500)$f['target']=$target;
            $summary='Quote request: '.tkl_num($qty).' '.tkl_meta($p,'unit').'s'.($target>0?', target '.tkl_money($target,true).' each':'').'. '.($now?'The listed tier price at that quantity is '.tkl_money($now,true).'.':'That is below the listed minimum of '.tkl_num(tkl_moq($p)).'.');
        }
    }elseif($kind==='sample'){
        if($service)tkl_error('Services don’t have samples. Book a session instead.');
        $fee=tkl_meta($p,'sample_price');
        if($fee==='' || (float)$fee<0)tkl_error('This supplier doesn’t send samples of this item. Ask them a question instead.');
        $f+=['qty'=>1,'unit_price'=>(float)$fee,'fee'=>0,'fulfil'=>'parcel','total'=>(float)$fee];
        $summary='Sample request: one sample of '.$p->post_title.', '.((float)$fee?tkl_money($fee,true).' including shipping':'free').'. One sample per buyer for each listing.';
    }elseif($kind==='booking'){
        // The slot picker sends "date|hour" in one field.
        [$date,$hour]=array_pad(explode('|',tkl_text('slot'),2),2,'');
        $hour=(int)$hour;
        if(!tkl_slot_ok($p,$date,$hour))tkl_error('Choose one of the open times shown on this listing.');
        $mode_pick=tkl_text('meet_mode');
        if(!in_array($mode_pick,(array)tkl_meta($p,'mode'),true))$mode_pick=((array)tkl_meta($p,'mode'))[0]??'video';
        $length=max(1,(int)tkl_meta($p,'length'));
        $rate=(float)tkl_meta($p,'rate');
        $f+=['date'=>$date,'hour'=>$hour,'hours'=>$length,'meet_mode'=>$mode_pick,'unit_price'=>$rate,'qty'=>$length,'fee'=>0,'total'=>round($rate*$length,2)];
        $summary='Booking request: '.tkl_date_label($date).' at '.tkl_hour_label($hour).', '.$length.' hour'.($length>1?'s':'').' by '.strtolower(TKL_MODES[$mode_pick]).', '.tkl_money($f['total']).' total. The time is held while the supplier confirms.';
    }else{
        $qty=(int)tkl_text('qty');
        $moq=tkl_moq($p);$case=tkl_case($p);
        if($qty<$moq)tkl_error('The minimum order is '.tkl_num($moq).'. Order more, or ask for a sample first.');
        if($qty%$case)tkl_error('This sells in cases of '.tkl_num($case).'. Choose a quantity in whole cases.');
        if($qty>TKL_MAX_UNITS)tkl_error('For more than '.tkl_num(TKL_MAX_UNITS).' units, request a quote.');
        $fulfil=tkl_text('fulfil');
        if(!in_array($fulfil,(array)tkl_meta($p,'fulfil'),true))tkl_error('Choose one of the delivery options this supplier offers.');
        $print=tkl_field('print')==='1' && tkl_meta($p,'print');
        $unit=(float)tkl_unit_price($p,$qty);
        $fee=tkl_ship_fee($p,$fulfil);
        $print_fee=$print?(float)tkl_meta($p,'print_fee'):0;
        $f+=['qty'=>$qty,'unit_price'=>$unit,'print'=>$print?1:0,'print_fee'=>$print_fee,'fulfil'=>$fulfil,'fee'=>$fee,'ship_by'=>tkl_ship_by($p),'total'=>round($unit*$qty+$print_fee+$fee,2)];
        $summary='Order request: '.tkl_num($qty).' × '.tkl_money($unit,true).($print?', custom print with '.tkl_money($print_fee).' setup':'').', '.TKL_FULFIL[$fulfil][0].', '.tkl_money($f['total']).' total. The units are held for you while the supplier confirms. Estimated to ship by '.tkl_date_label($f['ship_by']).'.';
    }
    tkl_throttle('thread',8,600);
    $who=tkl_umeta($uid,'brand')?:wp_get_current_user()->display_name;
    $id=tkl_save(['post_type'=>'tkl_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.' – '.$who]);
    foreach($f as $key=>$v)tkl_set($id,$key,$v);
    if(!in_array($kind,['enquiry'],true) && !tkl_hold(get_post($id))){
        wp_delete_post($id,true);
        if($kind==='booking')tkl_error('That time was just booked. Pick another one.');
        if($kind==='sample')tkl_error('You’ve already requested a sample of this item.');
        $left=tkl_left($p);
        tkl_error($left>=tkl_moq($p)?'Only '.tkl_num($left).' are in stock now. Order fewer.':'This item just sold out. Ask the supplier when it’s back.');
    }
    if($summary)tkl_message($id,$summary,true);
    if($text)tkl_message($id,$text);
    $url=tkl_url('account',['thread'=>$id]);
    tkl_notify($supplier,['enquiry'=>'New question','order'=>'New order request','sample'=>'New sample request','booking'=>'New booking request'][$kind].' for '.$p->post_title,$who.($text?' wrote: '.$text:' sent a request.'),$url);
    tkl_go($url);
}
function tkl_report($uid){
    $p=get_post((int)tkl_field('item'));
    $reason=tkl_text('reason');
    $details=sanitize_textarea_field(tkl_field('details'));
    if(!$p || $p->post_type!=='tkl_item' || $p->post_status!=='publish' || !in_array($reason,tkl_report_reasons(),true))tkl_error('Choose a reason for your report.');
    tkl_throttle('report',5,3600);
    $id=tkl_save(['post_type'=>'tkl_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    tkl_set($id,'reason',$reason);
    tkl_set($id,'reporter',$uid);
    tkl_go(add_query_arg('reported',1,get_permalink($p)));
}
function tkl_report_reasons(){
    return ['Environmental claim looks wrong','Not as described','Pricing or payment problem','Spam or fake listing','Something else'];
}
function tkl_conversation($uid,$mode,$text){
    $id=(int)tkl_field('thread');
    $thread=get_post($id);
    if(!tkl_access($thread,$uid))tkl_error('This conversation isn’t available.');
    $is_supplier=$uid===(int)tkl_meta($thread,'supplier');
    $other=$is_supplier?(int)$thread->post_author:(int)tkl_meta($thread,'supplier');
    $state=tkl_meta($thread,'state');
    $kind=tkl_meta($thread,'kind');
    $noun=['booking'=>'booking','sample'=>'sample request'][$kind]??'order';
    $url=tkl_url('account',['thread'=>$id]);
    $me=$is_supplier?tkl_company($uid):(tkl_umeta($uid,'brand')?:wp_get_current_user()->display_name);
    if($mode==='reply' && $text){
        tkl_throttle('msg',20,600);
        tkl_message($id,$text);
        tkl_notify($other,'New message about '.get_the_title($thread->post_parent),$me.' wrote: '.$text,$url);
    }elseif($mode==='change'){
        $next=tkl_text('state');
        if(!isset(tkl_transitions($state,$is_supplier,$kind)[$next]))tkl_error('That action isn’t available for this '.$noun.'.');
        // Compare-and-set on the state, so a buyer cancelling and a supplier confirming at once can't both win.
        if(!update_post_meta($id,'_tkl_state',$next,$state))tkl_error('This '.$noun.' was just updated. Check its new status.');
        if(in_array($next,['Cancelled','Declined'],true))tkl_release($thread);
        $tracking=mb_substr(tkl_text('tracking'),0,80);
        if($next==='Shipped' && $tracking)tkl_set($id,'tracking',$tracking);
        $notes=[
            'Confirmed'=>$kind==='booking'?'Booking confirmed. The meeting details are now visible to the buyer.':ucfirst($noun).' confirmed. The supplier will invoice you, and you pay on the terms you agree here.',
            'Declined'=>'The supplier declined this request. Anything held has been released.',
            'Cancelled'=>$me.' cancelled this '.$noun.'. Anything held has been released.',
            'Shipped'=>'Marked as shipped'.($tracking?': '.$tracking:'').'.',
            'Completed'=>($kind==='booking'?'Session marked as done.':'Marked as delivered.').' The buyer can now leave a review.'
        ];
        tkl_message($id,$notes[$next],true);
        tkl_notify($other,ucfirst($noun).' '.strtolower($next),$notes[$next],$url);
    }elseif($mode==='review' && !$is_supplier && $state==='Completed' && $text && in_array(tkl_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_tkl_review_lock',1,true))tkl_error('You’ve already reviewed this '.$noun.'.');
        $review=tkl_save(['post_type'=>'tkl_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>$me,'post_content'=>$text]);
        tkl_set($review,'stars',(int)tkl_field('stars'));
        tkl_set($review,'order',$id);
        tkl_set($id,'review',$review);
    }else tkl_error('Fill in the form, then send it again.');
    tkl_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())tkl_go(tkl_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())tkl_go(tkl_url('account'));
    // Supplier pages exist only for suppliers with at least one published listing.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!tkl_is_supplier($uid) || !tkl_supplier_items($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=tkl_text('tkl_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(tkl_field('tkl_nonce'),'tkl_market'))tkl_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))tkl_authenticate($mode);
        if(!$uid)tkl_go(tkl_url('login'));
        match($mode){
            'item'=>tkl_submit_item($uid),
            'item_state'=>tkl_item_state($uid),
            'profile'=>tkl_submit_profile($uid),
            'brand'=>tkl_submit_brand($uid),
            'become_supplier'=>tkl_become_supplier($uid),
            'report'=>tkl_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(tkl_field('message'));
        if(mb_strlen($text)>2000)tkl_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['order','sample','enquire'],true))tkl_contact($uid,$mode,$text);
        tkl_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['tkl_notice']=$e->getMessage();
    }
});
