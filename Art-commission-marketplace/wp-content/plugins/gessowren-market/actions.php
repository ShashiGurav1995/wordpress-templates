<?php
defined('ABSPATH') || exit;

function gsw_field($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function gsw_text($key){
    return sanitize_text_field(gsw_field($key));
}
function gsw_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function gsw_error($message){
    throw new RuntimeException($message);
}
function gsw_save($data){
    $id=wp_insert_post(wp_slash($data),true);
    if(is_wp_error($id))gsw_error('Your changes weren’t saved. Try again.');
    return $id;
}
function gsw_throttle($bucket,$limit,$seconds){
    $key='gsw_rl_'.$bucket.'_'.get_current_user_id();
    $n=(int)get_transient($key);
    if($n>=$limit)gsw_error('You’ve sent a lot in a short time. Wait a few minutes, then send again.');
    set_transient($key,$n+1,$seconds);
}
function gsw_message($id,$text,$system=false,$img=''){
    $user=wp_get_current_user();
    $name=$system?'Gessowren':(gsw_is_artist($user->ID)?gsw_studio($user->ID):$user->display_name);
    $message=['name'=>$name,'uid'=>$system?0:$user->ID,'date'=>wp_date('M j, g:i a'),'text'=>$text,'img'=>$img];
    add_post_meta($id,'_gsw_message',wp_slash($message));
    if(!$system)update_post_meta($id,'_gsw_seen_'.$user->ID,count(get_post_meta($id,'_gsw_message')));
}
function gsw_image($field,$current=''){
    if(empty($_FILES[$field]['name']))return $current;
    $file=$_FILES[$field];
    if($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))gsw_error('The image didn’t upload. Choose a file under 5 MB and try again.');
    $mime=wp_get_image_mime($file['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp'],true) || $file['size']>5000000)gsw_error('Choose a JPG, PNG or WebP image up to 5 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    $file['name']=wp_generate_uuid4().'.'.['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $result=wp_handle_upload($file,['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(isset($result['error']))gsw_error($result['error']);
    return $result['url'];
}
function gsw_multiselect($key,$allowed){
    $input=$_POST[$key]??[];
    if(!is_array($input))return [];
    return array_values(array_filter($allowed,fn($v)=>in_array($v,$input,true)));
}
function gsw_money_field($key,$min,$max){
    $raw=gsw_text($key);
    if($raw==='')return 0.0;
    $v=round((float)$raw,2);
    return $v>=$min && $v<=$max ? $v : -1.0;
}

function gsw_authenticate($mode){
    $email=sanitize_email(gsw_field('email'));
    $pass=is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
    if(!is_email($email) || !$pass)gsw_error('Enter your email address and password.');
    $return=(int)gsw_field('return_id');
    if($mode==='join'){
        // A filled honeypot or a form sent within two seconds of loading is treated as automated.
        if(gsw_field('website')!=='' || time()-(int)gsw_field('loaded')<2)gsw_error('Your account wasn’t created. Reload the page and try again.');
        $name=mb_substr(gsw_text('your_name'),0,45);
        if(!$name || strlen($pass)<10)gsw_error('Enter your name and a password of at least 10 characters.');
        if(is_multisite())gsw_error('Sign-up is closed on this site.');
        $artist=gsw_field('role')==='artist';
        $id=wp_insert_user(['user_login'=>'gsw_'.wp_generate_password(14,false),'user_email'=>$email,'user_pass'=>$pass,
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-'.strtolower(wp_generate_password(4,false)),
            'role'=>$artist?'gsw_artist':'gsw_client']);
        if(is_wp_error($id))gsw_error('That email address already has an account. Log in instead.');
        wp_set_auth_cookie($id,true);
        if($artist)gsw_go(gsw_url('account',['tab'=>'profile','welcome'=>1]));
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true]);
        if(is_wp_error($user))gsw_error('The email address and password don’t match.');
    }
    $listing=$return && get_post_type($return)==='gsw_offer' && get_post_status($return)==='publish';
    gsw_go($listing?get_permalink($return).'#request':gsw_url('account'));
}

function gsw_submit_offer($uid){
    if(!gsw_is_artist())gsw_error('Only artist accounts can open commissions.');
    if(!gsw_umeta($uid,'studio') || !gsw_umeta($uid,'portfolio'))gsw_error('Fill in your artist profile, including a portfolio link, before adding a listing.');
    $id=(int)gsw_field('offer');
    $p=$id?get_post($id):null;
    if($id && (!$p || $p->post_type!=='gsw_offer' || (int)$p->post_author!==$uid))gsw_error('That listing isn’t yours to edit.');
    if(!$p && count(gsw_artist_offers($uid))>=GSW_MAX_LISTINGS)gsw_error('Artists can have up to '.GSW_MAX_LISTINGS.' listings.');
    $title=mb_substr(gsw_text('offer_title'),0,80);
    $about=sanitize_textarea_field(mb_substr(gsw_field('about'),0,2000));
    $style=gsw_text('style');
    $medium=gsw_text('medium');
    if(!$title || !$about || !isset(GSW_STYLES[$style]) || !in_array($medium,GSW_MEDIA,true))gsw_error('Add a title, a description, a style and a medium.');
    $tiers=[];
    foreach(GSW_TIERS as $key=>[$label]){
        $price=gsw_money_field('price_'.$key,10,5000);
        if($price===0.0)continue;
        $days=(int)gsw_text('days_'.$key);
        $revisions=(int)gsw_text('rev_'.$key);
        $desc=mb_substr(gsw_text('desc_'.$key),0,140);
        if($price<0)gsw_error('Set the '.$label.' price between $10 and $5,000, or leave it blank to skip that tier.');
        if($days<1 || $days>90)gsw_error('Set the '.$label.' turnaround between 1 and 90 days.');
        if($revisions<0 || $revisions>5)gsw_error('Offer between 0 and 5 revisions on the '.$label.' tier.');
        if(!$desc)gsw_error('Say what the '.$label.' tier includes.');
        $tiers[$key]=[$price,$days,$revisions,$desc];
    }
    if(!$tiers)gsw_error('Offer at least one tier with a price.');
    // Higher tiers can't cost less than lower ones, so the commission sheet reads left to right.
    $prices=array_column($tiers,0);
    $sorted=$prices;sort($sorted);
    if($prices!==$sorted)gsw_error('Price each tier at least as much as the one before it.');
    $extra=gsw_money_field('extra',0,2000);
    $commercial=gsw_money_field('commercial',0,5000);
    if($extra<0 || $commercial<0)gsw_error('Enter add-on prices between $0 and $2,000 for extra subjects and up to $5,000 for a commercial licence.');
    $formats=gsw_multiselect('formats',array_keys(GSW_FORMATS));
    if($medium==='Digital')$formats=array_values(array_diff($formats,['original']));
    if(!$formats)gsw_error('Choose at least one way to deliver the artwork.');
    $size=mb_substr(gsw_text('size'),0,60);
    if(!$size)gsw_error('Give the size, for example 9 × 12 in or 3000 × 4000 px.');
    if(gsw_field('human')!=='1')gsw_error('Confirm that you make this artwork yourself, without generative AI.');
    $photo=gsw_image('photo',$p?gsw_meta($p,'photo'):'');
    if(!$photo)gsw_error('Add an example of your work in this style.');
    $id=gsw_save(['ID'=>$p->ID??0,'post_author'=>$uid,'post_type'=>'gsw_offer','post_title'=>$title,'post_content'=>$about,'post_status'=>'pending']);
    if($p && gsw_meta($p,'photo')!==$photo)gsw_delete_upload(gsw_meta($p,'photo'));
    $fields=['style'=>$style,'medium'=>$medium,'tiers'=>$tiers,'extra'=>$extra,'commercial'=>$commercial,'rush'=>gsw_field('rush')==='1'?1:0,
        'formats'=>$formats,'size'=>$size,'photo'=>$photo,'human'=>1,'country'=>gsw_umeta($uid,'country')];
    foreach($fields as $k=>$v)gsw_set($id,$k,$v);
    delete_post_meta($id,'_gsw_reject_reason');
    delete_post_meta($id,'_gsw_paused');
    gsw_go(gsw_url('account',['tab'=>'listings','saved'=>1]));
}
function gsw_offer_state($uid){
    $p=get_post((int)gsw_field('offer'));
    if(!$p || $p->post_type!=='gsw_offer' || (int)$p->post_author!==$uid)gsw_error('That listing isn’t yours.');
    $op=gsw_text('op');
    if($op==='pause' && $p->post_status==='publish'){
        wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
        gsw_set($p,'paused',1);
    }elseif($op==='resume' && gsw_meta($p,'paused')){
        // A paused listing returns without review only if it was approved and not edited since.
        wp_update_post(['ID'=>$p->ID,'post_status'=>gsw_meta($p,'approved')?'publish':'pending']);
        delete_post_meta($p->ID,'_gsw_paused');
    }elseif($op==='delete'){
        $open=array_filter(gsw_posts('thread',['post_status'=>'private','post_parent'=>$p->ID]),fn($t)=>in_array(gsw_meta($t,'state'),GSW_OPEN_STATES,true));
        if($open)gsw_error('This listing has commissions in progress. Finish or cancel them first, then delete it.');
        wp_trash_post($p->ID);
    }else gsw_error('That action isn’t available for this listing.');
    gsw_go(gsw_url('account',['tab'=>'listings']));
}
function gsw_submit_profile($uid){
    if(!gsw_is_artist())gsw_error('Only artist accounts have an artist profile.');
    $studio=mb_substr(gsw_text('studio'),0,60);
    $name=mb_substr(gsw_text('your_name'),0,45);
    $country=gsw_text('country');
    $city=mb_substr(gsw_text('city'),0,50);
    $portfolio=esc_url_raw(gsw_field('portfolio'),['https','http']);
    $bio=sanitize_textarea_field(gsw_field('bio'));
    $will=mb_substr(gsw_text('will'),0,240);
    $wont=mb_substr(gsw_text('wont'),0,240);
    $slots=(int)gsw_text('slots');
    $reply=gsw_text('reply');
    $media=gsw_multiselect('media',GSW_MEDIA);
    if(!$studio || !$name)gsw_error('Enter your studio name and your own name.');
    if(!in_array($country,GSW_COUNTRIES,true) || !$city)gsw_error('Choose your country and enter your city.');
    if(!$portfolio)gsw_error('Add a link to your portfolio or social profile, so a moderator can check the work is yours.');
    if(mb_strlen($bio)>900)gsw_error('Keep your bio under 900 characters.');
    if($slots<0 || $slots>30)gsw_error('Take between 0 and 30 commissions a month. Choose 0 to close commissions.');
    if(!$media)gsw_error('Choose at least one medium you work in.');
    // A new portfolio link means a moderator checks the work again.
    if($portfolio!==gsw_umeta($uid,'portfolio'))delete_user_meta($uid,'gsw_verified');
    $photo=gsw_image('photo',gsw_umeta($uid,'photo'));
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'nickname'=>$name]);
    if(gsw_umeta($uid,'photo')!==$photo)gsw_delete_upload(gsw_umeta($uid,'photo'));
    foreach(compact('studio','country','city','portfolio','bio','will','wont','slots','media','photo') as $k=>$v)update_user_meta($uid,'gsw_'.$k,$v);
    if(in_array($reply,GSW_REPLY,true))update_user_meta($uid,'gsw_reply',$reply);
    if(!gsw_umeta($uid,'since'))update_user_meta($uid,'gsw_since',wp_date('Y'));
    foreach(gsw_artist_offers($uid) as $p)gsw_set($p,'country',$country);
    gsw_go(gsw_url('account',['tab'=>'profile','saved'=>1]));
}
function gsw_become_artist($uid){
    $user=wp_get_current_user();
    if(!gsw_role('client'))gsw_error('Your account can already take commissions, or isn’t a client account.');
    $user->set_role('gsw_artist');
    gsw_go(gsw_url('account',['tab'=>'profile','welcome'=>1]));
}

function gsw_contact($uid,$mode,$text){
    $p=get_post((int)gsw_field('offer'));
    if(!$p || $p->post_type!=='gsw_offer' || $p->post_status!=='publish' || (int)$p->post_author===$uid)gsw_error('This listing isn’t taking requests right now.');
    if($mode==='enquire' && !$text)gsw_error('Write your question for the artist.');
    gsw_throttle('thread',8,600);
    $artist=(int)$p->post_author;
    $f=['kind'=>$mode==='enquire'?'enquiry':'request','artist'=>$artist,'state'=>$mode==='enquire'?'Enquiry':'Requested'];
    $img='';
    if($mode==='request'){
        if(mb_strlen($text)<20)gsw_error('Describe what you’d like painted in at least a sentence or two: the subject, the mood and any must-haves.');
        if(!gsw_slots_total($artist))gsw_error('This artist has closed commissions for now. Save the listing and check back.');
        $tier=gsw_text('tier');
        $subjects=(int)gsw_text('subjects');
        $commercial=gsw_field('commercial')==='1';
        $rush=gsw_field('rush')==='1';
        $format=gsw_text('format');
        $month=gsw_text('month');
        if(!isset(gsw_tiers($p)[$tier]))gsw_error('Choose one of the tiers this artist offers.');
        if($subjects<1 || $subjects>GSW_MAX_SUBJECTS || ($subjects>1 && !(float)gsw_meta($p,'extra')))gsw_error((float)gsw_meta($p,'extra')?'Choose between 1 and '.GSW_MAX_SUBJECTS.' subjects.':'This listing is for one subject. Ask the artist about more.');
        if($commercial && !(float)gsw_meta($p,'commercial'))gsw_error('This artist doesn’t offer a commercial licence on this listing.');
        if($rush && !gsw_meta($p,'rush'))gsw_error('This artist doesn’t take rush commissions on this listing.');
        if(!in_array($format,(array)gsw_meta($p,'formats'),true))gsw_error('Choose a delivery format this artist offers.');
        if(!gsw_month_ok($month))gsw_error('Choose one of the months shown on this listing.');
        $q=gsw_quote($p,$tier,$subjects,$commercial,$rush,$format);
        $f+=['tier'=>$tier,'subjects'=>$subjects,'commercial'=>$commercial?1:0,'rush'=>$rush?1:0,'format'=>$format,'month'=>$month,
            'total'=>$q['total'],'deposit'=>$q['deposit'],'days'=>$q['days'],'revisions'=>$q['revisions'],'rev_used'=>0];
        $img=gsw_image('reference');
    }
    $who=wp_get_current_user()->display_name;
    $id=gsw_save(['post_type'=>'gsw_thread','post_status'=>'private','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.' – '.$who]);
    foreach($f as $key=>$v)gsw_set($id,$key,$v);
    if($mode==='request'){
        if(!gsw_hold(get_post($id))){
            wp_delete_post($id,true);
            gsw_delete_upload($img);
            $next=gsw_next_open($artist);
            gsw_error('The last slot in '.gsw_month_label($f['month']).' was just taken.'.($next?' '.gsw_month_label($next).' still has room.':' This artist is fully booked for now.'));
        }
        $summary='Commission request: '.GSW_TIERS[$f['tier']][0].', '.$f['subjects'].' subject'.($f['subjects']>1?'s':'').', '.GSW_FORMATS[$f['format']][0].($f['commercial']?', with a commercial licence':'').($f['rush']?', rush':'')
            .'. Slot held in '.gsw_month_label($f['month']).'. '.gsw_money($f['total']).' total, about '.$f['days'].' days of work, '.$f['revisions'].' revision'.($f['revisions']===1?'':'s').' included.';
        gsw_message($id,$summary,true);
    }
    gsw_message($id,$text,false,$img);
    $url=gsw_url('account',['thread'=>$id]);
    gsw_notify($artist,($mode==='enquire'?'New question':'New commission request').' for '.$p->post_title,$who.' wrote: '.$text,$url);
    gsw_go($url);
}
function gsw_report($uid){
    $p=get_post((int)gsw_field('offer'));
    $reason=gsw_text('reason');
    $details=sanitize_textarea_field(mb_substr(gsw_field('details'),0,1500));
    if(!$p || $p->post_type!=='gsw_offer' || $p->post_status!=='publish' || !in_array($reason,gsw_report_reasons(),true))gsw_error('Choose a reason for your report.');
    gsw_throttle('report',5,3600);
    $id=gsw_save(['post_type'=>'gsw_report','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$p->ID,'post_title'=>$p->post_title.': '.$reason,'post_content'=>$details]);
    gsw_set($id,'reason',$reason);
    gsw_set($id,'reporter',$uid);
    gsw_go(add_query_arg('reported',1,get_permalink($p)));
}
function gsw_report_reasons(){
    return ['Stolen or traced artwork','Generative AI presented as hand-made','Inappropriate or harmful content','Misleading prices or examples','Spam or fake listing','Something else'];
}
function gsw_conversation($uid,$mode,$text){
    $id=(int)gsw_field('thread');
    $thread=get_post($id);
    if(!gsw_access($thread,$uid))gsw_error('This conversation isn’t available.');
    $is_artist=$uid===(int)gsw_meta($thread,'artist');
    $other=$is_artist?(int)$thread->post_author:(int)gsw_meta($thread,'artist');
    $state=gsw_meta($thread,'state');
    $url=gsw_url('account',['thread'=>$id]);
    $title=get_the_title($thread->post_parent);
    if($mode==='reply'){
        $img=gsw_image('attach');
        if(!$text && !$img)gsw_error('Write a message or attach an image.');
        gsw_throttle('msg',20,600);
        gsw_message($id,$text,false,$img);
        gsw_notify($other,'New message about '.$title,($is_artist?gsw_studio($uid):wp_get_current_user()->display_name).' wrote: '.($text?:'(image)'),$url);
    }elseif($mode==='change'){
        $next=gsw_text('state');
        $options=gsw_transitions($thread,$is_artist);
        if(!isset($options[$next]))gsw_error('That step isn’t available for this commission.');
        $img=gsw_needs_image($next)?gsw_image('attach'):'';
        if(gsw_needs_image($next) && !$img)gsw_error($next==='Delivered'?'Attach a preview of the finished artwork.':'Attach the sketch for the client to approve.');
        $target=$next==='Revision'?'In progress':$next;
        // Compare-and-set on the state, so a client withdrawing and an artist accepting at once can’t both win.
        if(!update_post_meta($id,'_gsw_state',$target,$state)){
            gsw_delete_upload($img);
            gsw_error('This commission was just updated. Check its new status.');
        }
        if(in_array($target,['Cancelled','Declined'],true))gsw_release($thread);
        $q=['total'=>(float)gsw_meta($thread,'total'),'deposit'=>(float)gsw_meta($thread,'deposit')];
        $balance=gsw_money($q['total']-$q['deposit']);
        if($next==='In progress' && $state==='Sketch review')gsw_set($id,'sketch_ok',1);
        $used=(int)gsw_meta($thread,'rev_used');
        $allowed=(int)gsw_meta($thread,'revisions');
        if($next==='Revision')gsw_set($id,'rev_used',$used+1);
        $notes=[
            'In progress'=>$state==='Requested'
                ? 'Commission accepted. '.gsw_studio((int)gsw_meta($thread,'artist')).' will send an invoice for the '.gsw_money($q['deposit']).' deposit. Work starts once it’s paid.'
                : 'Sketch approved. The artist is now working on the final piece.',
            'Sketch review'=>'The artist shared a sketch. Approve it, or reply with the changes you’d like first.',
            'Delivered'=>'The final artwork is delivered. Accept it to complete the commission, then pay the '.$balance.' balance as agreed'.($allowed>$used?', or ask for a revision.':'.'),
            'Revision'=>'The client asked for a revision. Revision '.($used+1).' of '.$allowed.'.',
            'Completed'=>'The client accepted the artwork. They can now leave a review.',
            'Declined'=>'The artist declined this request. The slot has been released.',
            'Cancelled'=>($is_artist?gsw_studio($uid):wp_get_current_user()->display_name).' cancelled this commission. The slot has been released. Settle any deposit in messages.'
        ];
        $note=$notes[$next==='Revision'?'Revision':$target];
        gsw_message($id,$note,true);
        if($text || $img)gsw_message($id,$text,false,$img);
        gsw_notify($other,'Commission update: '.$title,$note,$url);
    }elseif($mode==='review' && !$is_artist && $state==='Completed' && $text && in_array(gsw_field('stars'),['1','2','3','4','5'],true)){
        if(!add_post_meta($id,'_gsw_review_lock',1,true))gsw_error('You’ve already reviewed this commission.');
        $review=gsw_save(['post_type'=>'gsw_review','post_status'=>'pending','post_author'=>$uid,'post_parent'=>$thread->post_parent,
            'post_title'=>wp_get_current_user()->display_name,'post_content'=>$text]);
        gsw_set($review,'stars',(int)gsw_field('stars'));
        gsw_set($review,'order',$id);
        gsw_set($id,'review',$review);
    }else gsw_error('Fill in the form, then send it again.');
    gsw_go($url);
}

add_action('template_redirect',function(){
    if(is_page(['account','join','login']) || is_user_logged_in())nocache_headers();
    if(is_page('account') && !is_user_logged_in())gsw_go(gsw_url('login'));
    if(is_page(['join','login']) && is_user_logged_in())gsw_go(gsw_url('account'));
    // Artist pages exist only for artists with at least one published listing.
    if(is_author()){
        $uid=(int)get_queried_object_id();
        if(!gsw_is_artist($uid) || !gsw_artist_offers($uid,'publish')){
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
        }
    }
    $mode=gsw_text('gsw_action');
    if(!$mode)return;
    try{
        if(!wp_verify_nonce(gsw_field('gsw_nonce'),'gsw_market'))gsw_error('This form expired. Reload the page and send it again.');
        $uid=get_current_user_id();
        if(!$uid && in_array($mode,['join','login'],true))gsw_authenticate($mode);
        if(!$uid)gsw_go(gsw_url('login'));
        match($mode){
            'offer'=>gsw_submit_offer($uid),
            'offer_state'=>gsw_offer_state($uid),
            'profile'=>gsw_submit_profile($uid),
            'become_artist'=>gsw_become_artist($uid),
            'report'=>gsw_report($uid),
            default=>null
        };
        $text=sanitize_textarea_field(gsw_field('message'));
        if(mb_strlen($text)>2000)gsw_error('Keep messages under 2,000 characters.');
        if(in_array($mode,['request','enquire'],true))gsw_contact($uid,$mode,$text);
        gsw_conversation($uid,$mode,$text);
    }catch(RuntimeException $e){
        $GLOBALS['gsw_notice']=$e->getMessage();
    }
});
