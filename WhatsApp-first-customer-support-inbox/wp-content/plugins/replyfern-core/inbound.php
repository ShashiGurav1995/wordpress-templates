<?php
defined('ABSPATH') || exit;
/* Incoming WhatsApp messages. Every route in (the webhook, the test-mode simulator and the sample data) goes through rf_receive(). */

/**
 * Records a customer's message and does what follows from it: finds or creates the contact and the thread,
 * routes and assigns a new thread, reopens a resolved one, records ratings and opt-outs, and sends the away reply.
 * Returns the conversation ID, or a string saying why the message was refused.
 */
function rf_receive($org,$number_id,$phone,$name,$text,$at=null){
    $phone=rf_phone($phone);
    $text=trim(mb_substr((string)$text,0,4000));
    if(!$phone)return 'The sender\'s phone number isn\'t valid. Use the international format, such as +1 512 555 0123.';
    if($text==='')return 'The message is empty.';
    if(!rf_number($org,$number_id))return 'That WhatsApp number isn\'t connected to this workspace.';
    $at??=current_time('mysql');
    $name=mb_substr(trim((string)$name),0,80);
    $contact=rf_contact_by_phone($org,$phone);
    if(!$contact){
        $cid=rf_insert('contact',$org,$name?:rf_phone_label($phone),['phone'=>$phone,'created'=>$at,'source'=>'WhatsApp']);
        $contact=get_post($cid);
    }
    if(rf_meta($contact,'blocked'))return 'blocked';
    $conv=rf_conv_for_contact($org,$contact->ID,$number_id);
    $new=!$conv;
    $kw='';
    if($new){
        [$inbox,$kw]=rf_route($org,$number_id,$text);
        $id=rf_insert('conv',$org,rf_name($contact->ID),['contact'=>$contact->ID,'number'=>(string)$number_id,'inbox'=>$inbox,'assignee'=>0,'status'=>'open','priority'=>'normal','tags'=>'','msgs'=>[],'opened_at'=>$at]);
        $conv=get_post($id);
    }
    $word=mb_strtoupper(trim($text,". !\t\n"));
    // A bare 1 to 5 right after a rating request is the rating, not a new question.
    if(!$new && rf_meta($conv,'csat_asked') && preg_match('/^[1-5]$/',$word)){
        rf_add_msg($conv,['dir'=>'in','text'=>$text,'t'=>$at]);
        rf_set($conv,'last_in',$at);
        rf_unset($conv,'csat_asked');
        rf_set($conv,'csat',(int)$word);
        rf_set($conv,'csat_at',$at);
        rf_sys($conv,'Rated '.$word.' out of 5');
        $to=rf_assignee($conv);
        if($to)rf_alert($org,'csat',rf_name($contact->ID).' rated your help '.$word.' out of 5.',(string)$to,['conv'=>$conv->ID]);
        return $conv->ID;
    }
    rf_unset($conv,'csat_asked');
    rf_add_msg($conv,['dir'=>'in','text'=>$text,'t'=>$at]);
    rf_set($conv,'last_in',$at);
    if(!rf_meta($conv,'wait_since'))rf_set($conv,'wait_since',$at);
    if(in_array($word,['STOP','UNSUBSCRIBE','STOP ALL'],true) && !rf_meta($contact,'opted_out')){
        rf_set($contact,'opted_out',$at);
        rf_sys($conv,'The customer opted out of marketing messages. Marketing templates are blocked for this contact');
    }elseif($word==='START' && rf_meta($contact,'opted_out')){
        rf_unset($contact,'opted_out');
        rf_sys($conv,'The customer opted back in to marketing messages');
    }
    $was=rf_status($conv);
    if(in_array($was,['resolved','pending'],true))rf_set_status($conv,'open',0);
    if($new)rf_sys($conv,'New conversation in '.rf_meta($conv,'inbox').($kw?', routed by the word "'.$kw.'"':''));
    $who=rf_name($contact->ID);
    $to=rf_assignee($conv);
    if(!$to){
        $inbox=rf_inboxes($org)[(string)rf_meta($conv,'inbox')]??[];
        if(!empty($inbox['auto']) && rf_limit($org,'auto') && ($pick=rf_pick_agent($org)))rf_assign($conv,$pick,0);
        elseif($new || $was!=='open')rf_alert($org,'new',$who.' messaged '.rf_meta($conv,'inbox').': "'.mb_strimwidth($text,0,80,'...').'"','agents',['conv'=>$conv->ID]);
    }else{
        rf_alert($org,'customer',$who.' replied: "'.mb_strimwidth($text,0,80,'...').'"',(string)$to,['conv'=>$conv->ID]);
    }
    // Away reply outside business hours, at most once every 12 hours per thread.
    if(rf_limit($org,'hours') && rf_oset($org,'away_on',0) && !rf_is_open($org) && rf_oset($org,'away_msg','')!==''){
        $last=(string)rf_meta($conv,'away_at');
        if(!$last || time()-rf_ts($last)>12*HOUR_IN_SECONDS){
            rf_send($conv,(string)rf_oset($org,'away_msg',''),0,['kind'=>'away']);
            rf_set($conv,'away_at',current_time('mysql'));
        }
    }
    wp_update_post(['ID'=>$conv->ID]); // bumps the modified date
    return $conv->ID;
}

/* The webhook. A WhatsApp provider (or your own bridge to the WhatsApp Business Platform) posts each incoming message as JSON:
 *   POST /rf-hook/<workspace token>/
 *   X-Replyfern-Signature: sha256=<HMAC-SHA256 of the raw body with the workspace secret>
 *   {"number":"+15125550142","from":"+15125550199","name":"Ana","text":"Hi, are you open Saturday?"}
 * "number" is the business number the message was sent to. Scale plan only. */
add_action('template_redirect',function(){
    $token=(string)get_query_var('rf_hook');
    if($token==='')return;
    nocache_headers();
    $reply=function($code,$body){ status_header($code); header('Content-Type: application/json; charset=utf-8'); echo wp_json_encode($body); exit; };
    if($_SERVER['REQUEST_METHOD']!=='POST')$reply(405,['error'=>'Use POST.']);
    $orgs=get_posts(['post_type'=>'rf_org','post_status'=>'private','numberposts'=>1,'fields'=>'ids','meta_query'=>[['key'=>'_rf_hook_token','value'=>$token]]]);
    $org=(int)($orgs[0]??0);
    if(!$org || !hash_equals((string)rf_meta($org,'hook_token'),$token))$reply(404,['error'=>'Unknown webhook.']);
    if(!rf_limit($org,'hook'))$reply(403,['error'=>'The webhook is on the Scale plan.']);
    $raw=(string)file_get_contents('php://input');
    if(strlen($raw)>65536)$reply(413,['error'=>'Body too large.']);
    $sig=(string)($_SERVER['HTTP_X_REPLYFERN_SIGNATURE']??'');
    $want='sha256='.hash_hmac('sha256',$raw,(string)rf_meta($org,'hook_secret'));
    if(!hash_equals($want,$sig))$reply(401,['error'=>'Bad signature.']);
    $data=json_decode($raw,true);
    if(!is_array($data))$reply(400,['error'=>'Send a JSON object.']);
    $number=rf_phone((string)($data['number']??''));
    $nid='';
    foreach(rf_numbers($org) as $id=>$n)if($n['phone']===$number){$nid=(string)$id;break;}
    if(!$nid)$reply(422,['error'=>'That business number isn\'t connected to this workspace.']);
    $r=rf_receive($org,$nid,(string)($data['from']??''),(string)($data['name']??''),(string)($data['text']??''));
    if($r==='blocked')$reply(202,['ok'=>true,'ignored'=>'blocked contact']);
    if(is_string($r))$reply(422,['error'=>$r]);
    $reply(200,['ok'=>true,'conversation'=>$r]);
},1);
