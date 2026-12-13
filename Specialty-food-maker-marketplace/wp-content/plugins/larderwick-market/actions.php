<?php
defined('ABSPATH') || exit;

function lwk_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function lwk_text($key){
    return sanitize_text_field(lwk_field($key));
}
function lwk_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function lwk_error($message){
    throw new RuntimeException($message);
}
function lwk_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))lwk_error('Your changes weren’t saved. Try again.');
    return $id;
}
function lwk_throttle($bucket,$limit,$seconds){
    $key='lwk_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)lwk_error('You’ve sent a lot in a short time. Wait a few minutes, then send again.');
    set_transient($key,$n+1,$seconds);
}
function lwk_message($id,$text,$system=false){
    $user=wp_get_current_user();
    $message=['name'=>$system?'Larderwick':lwk_kitchen($user->ID),'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text];
    add_post_meta($id,'_lwk_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_lwk_seen_'.$user->ID,count(get_post_meta($id,'_lwk_message')));
}
function lwk_image($field,$current){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))lwk_error('The photo didn’t upload. Choose a file under 3 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>3000000)lwk_error('Choose a JPG, PNG or WebP photo up to 3 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))lwk_error($result['error']);
    return $result['url'];
}
function lwk_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}

function lwk_authenticate($mode){
    $email=sanitize_email(lwk_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)lwk_error('Enter your email address and password.');
    $return=(int)lwk_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(lwk_field('website')!=='' || time()-(int)lwk_field('loaded')<2)lwk_error('Your account wasn’t created. Reload the page and try again.');
        $name=lwk_text('your_name');
        if(!$name || strlen($pass)<10)lwk_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())lwk_error('Sign-up is closed on this site.');
        $as=lwk_field('role');
        $shop=$as==='shop'?mb_substr(lwk_text('shop'),0,80):'';
        if($as==='shop' && !$shop)lwk_error('Enter the name of your shop, café or restaurant.');
        $id=wp_insert_user(['user_login'=>'lwk_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$as==='maker'?'lwk_maker':'lwk_buyer']);
        if(is_wp_error($id))lwk_error('That email address already has an account. Log in instead.');
        if($shop){
            update_user_meta($id,'lwk_shop',$shop);
            update_user_meta($id,'lwk_shop_status','pending');
        }
        wp_set_auth_cookie($id,true);
        if($as==='maker')lwk_go(lwk_url('account',['tab'=>'profile','welcome'=>1]));
        if($shop)lwk_go(lwk_url('account',['tab'=>'shop','welcome'=>1]));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))lwk_error('The email address and password don’t match.');
    }
    $listing=$return && get_post_type($return)==='lwk_item' && get_post_status($return)==='publish';
    lwk_go($listing?get_permalink($return).'#order':lwk_url('account'));
}

function lwk_submit_item($uid){
    if(!lwk_is_maker())lwk_error('Only maker accounts can list food.');
    if(!lwk_umeta($uid,'kitchen') || !lwk_umeta($uid,'licence'))lwk_error('Fill in your maker profile, including your licence, before adding a listing.');
    $id=(int)lwk_field('item');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='lwk_item' || (int)$p->post_author!==$uid))lwk_error('That listing isn’t yours to edit.');
    if(!$p && count(lwk_maker_items($uid))>=LWK_MAX_LISTINGS)lwk_error('Makers can have up to '.LWK_MAX_LISTINGS.' listings.');
    $kind=lwk_field('kind')==='tasting'?'tasting':'product';
    $title=lwk_text('item_title');
    $about=sanitize_textarea_field(lwk_field('about'));
    $cat=lwk_text('category');
    $price=round((float)lwk_text('price'),2);
    $dietary=lwk_multiselect('dietary',LWK_DIETARY);
    $allergens=mb_substr(lwk_text('allergens'),0,160);
    if(!$title || !$about || !isset(LWK_CATEGORIES[$cat]))lwk_error('Add a title, a description and a category.');
    $need=LWK_CATEGORIES[$cat][2];
    $licence=lwk_umeta($uid,'licence');
    if($need && $licence!==$need)lwk_error(LWK_CATEGORIES[$cat][0].' needs a maker with this licence: '.$need.'. Update your maker profile or choose another category.');
    if($price<1 || $price>500)lwk_error('Enter a price between $1 and $500.');
    $fields=compact('kind','cat','price','dietary','allergens');
    if($kind==='product'){
        $fields['unit']=mb_substr(lwk_text('unit'),0,40);
        $fields['oz']=round((float)lwk_text('oz'),1);
        $fields['batch']=mb_substr(lwk_text('batch'),0,20);
        $fields['made']=lwk_date(lwk_text('made'))?lwk_text('made'):'';
        $fields['batch_size']=(int)lwk_text('batch_size');
        $fields['fulfil']=lwk_multiselect('fulfil',array_keys(LWK_FULFIL));
        $fields['ingredients']=sanitize_textarea_field(mb_substr(lwk_field('ingredients'),0,600));
        $fields['keeps']=mb_substr(lwk_text('keeps'),0,80);
        $fields['wholesale']=round((float)lwk_text('wholesale'),2);
        $fields['case_qty']=(int)lwk_text('case_qty');
        if(!$fields['unit'] || $fields['oz']<=0 || $fields['oz']>400)lwk_error('Describe the pack, for example 8 oz jar, and enter its weight in ounces.');
        if($fields['batch_size']<1 || $fields['batch_size']>2000)lwk_error('Enter how many units this batch made, between 1 and 2,000.');
        if(!$fields['fulfil'])lwk_error('Choose at least one way buyers can get this food.');
        if(!$fields['ingredients'])lwk_error('List the ingredients. Buyers need them to check for allergens.');
        if($fields['wholesale']>0 && ($fields['wholesale']>=$price || $fields['case_qty']<2 || $fields['case_qty']>96))lwk_error('A wholesale price must be below the retail price, with a case of 2 to 96 units.');
        if($fields['wholesale']<=0){$fields['wholesale']=0;$fields['case_qty']=0;}
        $made=lwk_date($fields['made']);
        if(!$made || $made>lwk_now())lwk_error('Enter the date this batch was made. It can’t be in the future.');
    }else{
        $fields['seats']=(int)lwk_text('seats');
        $fields['days']=lwk_multiselect('days',LWK_DAYS);
        $fields['start']=(int)lwk_text('start');
        $fields['duration']=(int)lwk_text('duration');
        $fields['includes']=mb_substr(lwk_text('includes'),0,200);
        $fields['address']=sanitize_textarea_field(mb_substr(lwk_field('address'),0,300));
        if($fields['seats']<1 || $fields['seats']>30)lwk_error('Offer between 1 and 30 seats per session.');
        if(!$fields['days'])lwk_error('Choose at least one day the session runs.');
        if($fields['start']<7 || $fields['start']>21 || $fields['duration']<30 || $fields['duration']>300)lwk_error('Start between 7 am and 9 pm, and run for 30 minutes to 5 hours.');
        if(!$fields['address'])lwk_error('Add the address. Guests see it only after you confirm their booking.');
    }
    $photo=lwk_image('photo',$p?lwk_meta($p,'photo'):'');
    if(!$photo)lwk_error('Add a photo of the food.');
    $old_batch=$p?lwk_meta($p,'batch'):null;
    $id=lwk_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'lwk_item','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    if($p && lwk_meta($p,'photo')!==$photo)lwk_delete_upload(lwk_meta($p,'photo'));
    foreach($fields+['photo'=>$photo,'town'=>lwk_umeta($uid,'town')] as $k=>$v)lwk_set($id,$k,$v);
    // A new batch number resets the jars left. Editing the same batch keeps what has already sold.
    if($kind==='product' && ($old_batch!==$fields['batch'] || get_post_meta($id,'_lwk_left',true)===''))update_post_meta($id,'_lwk_left',$fields['batch_size']);
    delete_post_meta($id,'_lwk_reject_reason');
    delete_post_meta($id,'_lwk_paused');
    lwk_go(lwk_url('account',['tab'=>'listings','saved'=>1]));
}
function lwk_item_state($uid){
    $p=get_post((int)lwk_field('item'));
    if(!$p || $p->post_type!=='lwk_item' || (int)$p->post_author!==$uid)lwk_error('That listing isn’t yours.');
    $op=lwk_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        lwk_set($p,'paused',1);
    }elseif($op==='resume' && lwk_meta($p,'paused')){
        // A paused listing returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>lwk_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_lwk_paused');
    }elseif($op==='delete'){
        $open=array_filter(lwk_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>in_array(lwk_meta($t,'state'),['Requested','Confirmed'],true));
        if($open)lwk_error('This listing has open orders or bookings. Finish or cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else lwk_error('That action isn’t available for this listing.');
    lwk_go(lwk_url('account',['tab'=>'listings']));
}
function lwk_submit_profile($uid){
    if(!lwk_is_maker())lwk_error('Only maker accounts have a maker profile.');
    $kitchen=mb_substr(lwk_text('kitchen'),0,60);
    $name=mb_substr(lwk_text('your_name'),0,45);
    $town=lwk_text('town');
    $licence=lwk_text('licence');
    $licence_no=mb_substr(lwk_text('licence_no'),0,40);
    $story=sanitize_textarea_field(lwk_field('story'));
    $reply=lwk_text('reply');
    $days=lwk_multiselect('days',LWK_DAYS);
    if(!$kitchen || !$name)lwk_error('Enter your kitchen name and your own name.');
    if(!in_array($town,LWK_TOWNS,true) || !isset(LWK_LICENCES[$licence]))lwk_error('Choose your town and the licence your kitchen holds.');
    if(!$licence_no)lwk_error('Enter your licence or registration number. Only moderators see it.');
    if(mb_strlen($story)>900)lwk_error('Keep your story under 900 characters.');
    if(!$days)lwk_error('Choose at least one pickup day.');
    // Changing the licence means a moderator checks it again.
    if($licence!==lwk_umeta($uid,'licence') || $licence_no!==lwk_umeta($uid,'licence_no'))delete_user_meta($uid,'lwk_verified');
    $photo=lwk_image('photo',lwk_umeta($uid,'photo'));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    if(lwk_umeta($uid,'photo')!==$photo)lwk_delete_upload(lwk_umeta($uid,'photo'));
    foreach(compact('kitchen','town','licence','licence_no','story','days','photo') as $k=>$v)update_user_meta($uid,'lwk_'.$k,$v);
    if(in_array($reply,LWK_REPLY,true))update_user_meta($uid,'lwk_reply',$reply);
    if(!lwk_umeta($uid,'since'))update_user_meta($uid,'lwk_since',wp_date('Y'));
    foreach(lwk_maker_items($uid) as $p)lwk_set($p,'town',$town);
    lwk_go(lwk_url('account',['tab'=>'profile','saved'=>1]));
}
function lwk_submit_shop($uid){
    $shop=mb_substr(lwk_text('shop'),0,80);
    $type=lwk_text('shop_type');
    $town=mb_substr(lwk_text('shop_town'),0,60);
    $site=esc_url_raw(lwk_field('shop_site'));
    if(!$shop || !$town || !in_array($type,['Shop or grocer','Café or bakery','Restaurant','Caterer or events'],true))lwk_error('Enter your business name, type and town.');
    if(lwk_umeta($uid,'shop_status')==='verified' && $shop===lwk_umeta($uid,'shop'))lwk_go(lwk_url('account',['tab'=>'shop']));
    foreach(['shop'=>$shop,'shop_type'=>$type,'shop_town'=>$town,'shop_site'=>$site,'shop_status'=>'pending'] as $k=>$v)update_user_meta($uid,'lwk_'.$k,$v);
    delete_user_meta($uid,'lwk_shop_note');
    lwk_go(lwk_url('account',['tab'=>'shop','saved'=>1]));
}
function lwk_become_maker($uid){
    $user=wp_get_current_user();
    if(!lwk_role('buyer'))lwk_error('Your account can already sell, or isn’t a buyer account.');
    $user->set_role('lwk_maker');
    lwk_go(lwk_url('account',['tab'=>'profile','welcome'=>1]));
}

function lwk_contact($uid,$mode,$text){
    $p=get_post((int)lwk_field('item'));
    if(!$p || $p->post_type!=='lwk_item' || $p->post_status!=='publish' || (int)$p->post_author===$uid)lwk_error('This listing isn’t taking orders right now.');
    if(!$text && $mode==='enquire')lwk_error('Write your question for the maker.');
    lwk_throttle('thread',8,600);
    $tasting=lwk_is_tasting($p);
    $kind=$mode==='enquire'?'enquiry':($tasting?'booking':'order');
    $maker=(int)$p->post_author;
    $f=['kind'=>$kind,'maker'=>$maker,'state'=>$kind==='enquiry'?'Enquiry':'Requested'];
    if($kind==='order'){
        if($tasting)lwk_error('Book a date for this tasting.');
        $wholesale=lwk_field('wholesale')==='1';
        if($wholesale && (!lwk_is_shop() || !(float)lwk_meta($p,'wholesale')))lwk_error('Wholesale cases are for verified shops on listings that offer them.');
        $qty=(int)lwk_text('qty');
        if($qty<1 || $qty>($wholesale?10:12))lwk_error($wholesale?'Order between 1 and 10 cases.':'Order between 1 and 12.');
        $fulfil=lwk_text('fulfil');
        if(!in_array($fulfil,(array)lwk_meta($p,'fulfil'),true))lwk_error('Choose pickup, delivery or shipping from the options this maker offers.');
        $date=$fulfil==='ship'?'':lwk_text('date');
        if($fulfil!=='ship' && !lwk_handover_ok($p,$date))lwk_error('Choose one of the maker’s '.($fulfil==='pickup'?'pickup':'delivery').' days in the next three weeks.');
        $case=$wholesale?(int)lwk_meta($p,'case_qty'):0;
        $unit=$wholesale?(float)lwk_meta($p,'wholesale')*$case:(float)lwk_meta($p,'price');
        $fee=LWK_FULFIL[$fulfil][1];
        $f+=['qty'=>$qty,'case_qty'=>$case,'fulfil'=>$fulfil,'date'=>$date,'unit_price'=>$unit,'fee'=>$fee,'total'=>round($unit*$qty+$fee,2)];
    }elseif($kind==='booking'){
        $date=lwk_text('date');
        $qty=(int)lwk_text('qty');
        if(!lwk_session_ok($p,$date))lwk_error('Choose one of the session dates shown on this listing.');
        if($qty<1 || $qty>min(8,(int)lwk_meta($p,'seats')))lwk_error('Book between 1 and '.min(8,(int)lwk_meta($p,'seats')).' seats.');
        $unit=(float)lwk_meta($p,'price');
        $f+=['qty'=>$qty,'date'=>$date,'unit_price'=>$unit,'fee'=>0,'total'=>round($unit*$qty,2)];
    }
    $who=wp_get_current_user()->display_name;
    $id=lwk_save(['post_type'=>'lwk_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.' – '.$who]);
    foreach($f as $key=>$v)lwk_set($id,$key,$v);
    if($kind!=='enquiry' && !lwk_hold(get_post($id))){
        wp_delete_post($id,true);
        if($kind==='booking'){
            $left=max(0,(int)lwk_meta($p,'seats')-lwk_seats_taken($p->ID,$date));
            lwk_error($left?'Only '.$left.' seat'.($left>1?'s are':' is').' left on that date. Book fewer seats or pick another date.':'That session just filled up. Pick another date.');
        }
        $left=lwk_left($p);
        lwk_error($left?'Only '.$left.' left in this batch. Order fewer.':'This batch just sold out.');
    }
    if($kind!=='enquiry'){
        $summary=$kind==='booking'
            ? 'Booking request: '.$f['qty'].' seat'.($f['qty']>1?'s':'').' on '.lwk_date_label($f['date']).', '.lwk_money($f['total']).' total.'
            : 'Order request: '.$f['qty'].($f['case_qty']?' case'.($f['qty']>1?'s':'').' of '.$f['case_qty']:' × '.lwk_meta($p,'unit')).', '.LWK_FULFIL[$f['fulfil']][0].($f['date']?' on '.lwk_date_label($f['date']):'').', '.lwk_money($f['total']).' total. The '.($f['case_qty']?'units are':'food is').' held for you while the maker confirms.';
        lwk_message($id,$summary,true);
    }
    if($text)lwk_message($id,$text);
    $url=lwk_url('account',['thread'=>$id]);
    lwk_notify($maker,['enquiry'=>'New question','order'=>'New order request','booking'=>'New booking request'][$kind].' for '.$p->post_title,$who.($text?' wrote: '.$text:' sent a request.'),$url);
    lwk_go($url);
}
function lwk_report($uid){
    $p=get_post((int)lwk_field('item'));
    $reason=lwk_text('reason');
    $details=sanitize_textarea_field(lwk_field('details'));
    if(!$p || $p->post_type!=='lwk_item' || $p->post_status!=='publish' || !in_array($reason,lwk_report_reasons(),true))lwk_error('Choose a reason for your report.');
    lwk_throttle('report',5,3600);
    $id=lwk_save(['post_type'=>'lwk_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    lwk_set($id,'reason',$reason);
    lwk_set($id,'reporter',$uid);
    lwk_go(add_query_arg('reported',1,get_permalink($p)));
}
function lwk_report_reasons(){
    return ['Food safety concern','Missing ingredient or allergen information','Not as described','Pricing or payment problem','Spam or fake listing','Something else'];
}
function lwk_conversation($uid,$mode,$text){
    $id=(int)lwk_field('thread');
    $thread=get_post($id);
    if(!lwk_access($thread,$uid))lwk_error('This conversation isn’t available.');
    $is_maker=$uid===(int)lwk_meta($thread,'maker');
    $other=$is_maker?(int)$thread->post_author:(int)lwk_meta($thread,'maker');
    $state=lwk_meta($thread,'state');
    $kind=lwk_meta($thread,'kind');
    $url=lwk_url('account',['thread'=>$id]);
    if($mode==='reply' && $text){
        lwk_throttle('msg',20,600);
        lwk_message($id,$text);
        lwk_notify($other,'New message about '.get_the_title($thread->post_parent),lwk_kitchen($uid).' wrote: '.$text,$url);
    }elseif($mode==='change'){
        $next=lwk_text('state');
        if(!isset(lwk_transitions($state,$is_maker,$kind)[$next]))lwk_error('That action isn’t available for this '.($kind==='booking'?'booking':'order').'.');
        // Compare-and-set on the state, so a buyer cancelling and a maker confirming at once can’t both win.
        if(!update_post_meta($id,'_lwk_state',$next,$state))lwk_error('This '.($kind==='booking'?'booking':'order').' was just updated. Check its new status.');
        if(in_array($next,['Cancelled','Declined'],true))lwk_release($thread);
        $noun=$kind==='booking'?'booking':'order';
        $notes=[
            'Confirmed'=>$kind==='booking'?'Booking confirmed. The address is now visible to the guest.':'Order confirmed. Pay the maker at '.($thread && lwk_meta($thread,'fulfil')==='pickup'?'pickup':'handover').' using the method you agree here.',
            'Declined'=>'The maker declined this request. Anything held has been released.',
            'Cancelled'=>lwk_kitchen($uid).' cancelled this '.$noun.'. Anything held has been released.',
            'Completed'=>($kind==='booking'?'Marked as attended.':'Marked as handed over.').' The buyer can now leave a review.'
        ];
        lwk_message($id,$notes[$next],true);
        lwk_notify($other,ucfirst($noun).' '.strtolower($next),$notes[$next],$url);
    }elseif($mode==='review' && !$is_maker && $state==='Completed' && $text && in_array(lwk_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_lwk_review_lock',1,true))lwk_error('You’ve already reviewed this '.($kind==='booking'?'booking':'order').'.');
        $review=lwk_save(['post_type'=>'lwk_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        lwk_set($review,'stars',(int)lwk_field('stars'));
        lwk_set($review,'order',$id);
        lwk_set($id,'review',$review);
    }else lwk_error('Fill in the form, then send it again.');
    lwk_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())lwk_go(lwk_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())lwk_go(lwk_url('account'));
    // Maker pages exist only for makers with at least one published listing.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!lwk_is_maker($uid) || !lwk_maker_items($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=lwk_text('lwk_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(lwk_field('lwk_nonce'),'lwk_market'))lwk_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))lwk_authenticate($mode);
        if(!$uid)lwk_go(lwk_url('login'));
        match($mode){
            'item'=>lwk_submit_item($uid),
            'item_state'=>lwk_item_state($uid),
            'profile'=>lwk_submit_profile($uid),
            'shop'=>lwk_submit_shop($uid),
            'become_maker'=>lwk_become_maker($uid),
            'report'=>lwk_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(lwk_field('message'));
        if(mb_strlen($text)>2000)lwk_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['order','enquire'],true))lwk_contact($uid,$mode,$text);
        lwk_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['lwk_notice']=$e->getMessage();
    }
});
