<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with bw_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['bw_form'] so the page re-renders with what was typed. */

function bw_fail($action,$message){
    $GLOBALS['bw_form']=['action'=>$action,'error'=>$message];
    return null;
}
function bw_error($action){
    $f=$GLOBALS['bw_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function bw_old($key,$default=''){
    return isset($GLOBALS['bw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function bw_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

add_action('template_redirect',function(){
    // Opening a client link counts as a view unless the contractor's own team is looking.
    $token=get_query_var('bw_token');
    if($token && $_SERVER['REQUEST_METHOD']==='GET'){
        $q=bw_quote_by_token($token);
        if($q)bw_mark_viewed($q);
    }
    if(get_query_var('bw_app') && !is_user_logged_in()){
        wp_safe_redirect(bw_url('login',['next'=>bw_app_url(get_query_var('bw_app')==='dashboard'?'':get_query_var('bw_app'))]));
        exit;
    }
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['bw_action']))return;
    $action=bw_post('bw_action');
    if(!wp_verify_nonce($_POST['bw_nonce']??'','bw_form'))return bw_fail($action,'This form expired. Reload the page and try again.');
    $public=['signup','login','demo_book','quote_accept','quote_decline','quote_changes'];
    if(in_array($action,$public,true)){
        $fn='bw_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return bw_fail($action,'Log in to continue.');
    if($action==='org_create')return bw_do_org_create();
    if($action==='invite_accept')return bw_do_invite_accept();
    if(!bw_org())return bw_fail($action,'You are not part of a workspace yet.');
    $fn='bw_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn) && !in_array($action,$public,true))return $fn();
    return bw_fail($action,'Unknown action.');
},5);

/* Authentication */
function bw_password_ok($pass){ return strlen($pass)>=10; }
function bw_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('bw_invite_'.$token);
    $inv=$org?(bw_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function bw_join($uid,$invite,$token){
    update_user_meta($uid,'bw_org',$invite['org']);
    update_user_meta($uid,'bw_role',$invite['role']);
    $all=bw_pending_invites($invite['org']);
    unset($all[$token]);
    bw_set($invite['org'],'invites',$all);
    delete_option('bw_invite_'.$token);
    $u=get_userdata($uid);
    bw_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.BW_ROLES[$invite['role']][0]);
}
function bw_do_signup(){
    if(bw_post('website')!=='')return bw_fail('signup','Signup could not be completed.');
    $name=bw_post('your_name');
    $email=sanitize_email(bw_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=bw_post('invite');
    $invite=bw_find_invite($token);
    if(mb_strlen($name)<2)return bw_fail('signup','Enter your name.');
    if(!is_email($email))return bw_fail('signup','Enter a valid work email.');
    if(email_exists($email))return bw_fail('signup','That email already has an account. Log in instead.');
    if(!bw_password_ok($pass))return bw_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return bw_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=bw_post('company');
        $trade=bw_post('trade');
        if(mb_strlen($company)<2)return bw_fail('signup','Enter your company name.');
        if(!isset(BW_TRADES[$trade]))return bw_fail('signup','Choose your trade.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'bw_member']);
    if(is_wp_error($uid))return bw_fail('signup',$uid->get_error_message());
    if($invite)bw_join($uid,$invite,$token);
    else bw_create_org($company,$uid,$trade,['team_size'=>bw_post('team_size')]);
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    bw_done(bw_app_url(),$invite?'joined':'welcome');
}
function bw_do_login(){
    $email=bw_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return bw_fail('login','That email and password don\'t match an account.');
    $next=wp_validate_redirect(isset($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'',bw_app_url());
    if(user_can($signed,'manage_options') && !bw_org($signed->ID))$next=admin_url('admin.php?page=bidwren');
    wp_safe_redirect($next);
    exit;
}
function bw_do_org_create(){
    if(bw_org())return bw_fail('org_create','You already belong to a workspace.');
    $company=bw_post('company');$trade=bw_post('trade');
    if(mb_strlen($company)<2)return bw_fail('org_create','Enter your company name.');
    if(!isset(BW_TRADES[$trade]))return bw_fail('org_create','Choose your trade.');
    bw_create_org($company,get_current_user_id(),$trade);
    bw_done(bw_app_url(),'welcome');
}
function bw_do_invite_accept(){
    $token=bw_post('invite');
    $invite=bw_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return bw_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(bw_org())return bw_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return bw_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    bw_join($u->ID,$invite,$token);
    bw_done(bw_app_url(),'joined');
}

/* Quotes */
function bw_quote_by_token($token){
    if(!preg_match('/^[A-Za-z0-9]{32}$/',(string)$token))return null;
    $q=get_posts(['post_type'=>'bw_quote','post_status'=>'private','numberposts'=>1,'meta_key'=>'_bw_token','meta_value'=>$token]);
    return $q?$q[0]:null;
}
function bw_mark_viewed($q){
    $org=(int)bw_meta($q,'org');
    if(is_user_logged_in() && bw_org()===$org)return;
    if(bw_meta($q,'state')!=='sent')return;
    bw_set($q,'state','viewed');
    bw_set($q,'viewed_at',current_time('mysql'));
    bw_history($q,'Client opened the quote');
    bw_alert($org,'viewed',bw_meta($q,'client').' opened '.bw_meta($q,'number').' ('.bw_money(bw_meta($q,'total')).')',$q->ID);
}
function bw_lines_from_post($org){
    $labels=bw_post_list('line_label');$units=bw_post_list('line_unit');$qtys=bw_post_list('line_qty');
    $rates=bw_post_list('line_rate');$kinds=bw_post_list('line_kind');$items=bw_post_list('line_item');
    $out=[];
    foreach(array_slice($labels,0,60) as $i=>$label){
        $label=mb_substr(trim($label),0,140);
        if($label==='')continue;
        $item=bw_get('item',(int)($items[$i]??0),$org);
        $out[]=['item'=>$item?$item->ID:0,'label'=>$label,'unit'=>in_array($units[$i]??'',BW_UNITS,true)?$units[$i]:'each',
            'qty'=>bw_num($qtys[$i]??0,0,100000),'rate'=>bw_num($rates[$i]??0,0,1000000),
            'cost'=>$item?(float)bw_meta($item,'cost'):0,'kind'=>isset(BW_KINDS[$kinds[$i]??''])?$kinds[$i]:'labor'];
    }
    return $out;
}
function bw_do_quote_save(){
    $org=bw_org();$uid=get_current_user_id();
    $id=(int)bw_post('quote_id');
    $q=$id?bw_get('quote',$id):null;
    if($id && !$q)return bw_fail('quote_save','That quote no longer exists.');
    if($q && !bw_can_edit_quote($q))return bw_fail('quote_save','You can\'t edit this quote.');
    if(!$q && !bw_can('quote.create'))return bw_fail('quote_save','Your role can\'t create quotes.');
    if(!$q && bw_limit($org,'quotes') && bw_quotes_this_month($org)>=bw_limit($org,'quotes'))
        return bw_fail('quote_save','Starter includes '.bw_limit($org,'quotes').' quotes a month and you\'ve used them all. Upgrade to Crew for unlimited quotes.');
    $client=bw_post('client_name');
    $email=sanitize_email(bw_post('client_email'));
    $send=bw_post('send')==='1';
    $lines=bw_lines_from_post($org);
    // Without JavaScript the lines start empty; fill them from the template and measurement on save.
    $tpl_pick=bw_get('tpl',(int)bw_post('tpl'),$org);
    if(!$lines && $tpl_pick && (float)bw_post('measure')>0)$lines=bw_template_lines($tpl_pick,bw_num(bw_post('measure'),0,1000000));
    $until=bw_post('valid_until');
    if(mb_strlen($client)<2)return bw_fail('quote_save','Enter the client\'s name.');
    if(bw_post('client_email')!=='' && !is_email($email))return bw_fail('quote_save','The client email doesn\'t look right.');
    if($until!=='' && !bw_date($until))return bw_fail('quote_save','Pick a valid "valid until" date.');
    if($send){
        if(!$email)return bw_fail('quote_save','Add the client\'s email to send the quote.');
        if(!$lines)return bw_fail('quote_save','Add at least one line before sending.');
        if($until!=='' && $until<bw_now()->format('Y-m-d'))return bw_fail('quote_save','The "valid until" date has passed. Pick a later one.');
    }
    $tpl=bw_get('tpl',(int)bw_post('tpl'),$org);
    $meta=['client'=>$client,'email'=>$email,'phone'=>bw_post('client_phone'),'address'=>bw_post('site_address'),
        'job'=>bw_post('job_title')?:($tpl?$tpl->post_title:'Custom job'),'tpl'=>$tpl?$tpl->ID:0,'unit'=>$tpl?bw_meta($tpl,'unit'):'','measure'=>bw_num(bw_post('measure'),0,1000000),
        'lines'=>$lines,'discount'=>bw_num(bw_post('discount')),'tax'=>bw_num(bw_post('tax'),0,30),'deposit'=>bw_num(bw_post('deposit'),0,100),
        'notes'=>bw_post_text('notes'),'valid_until'=>$until?:bw_now()->modify('+'.(int)bw_oset($org,'valid_days',30).' days')->format('Y-m-d')];
    if(!$q){
        $num=bw_next_number($org);
        $id=bw_insert('quote',$org,$num.' '.$client,$meta+['number'=>$num,'state'=>'draft','token'=>wp_generate_password(32,false)],['post_author'=>$uid]);
        if(!$id)return bw_fail('quote_save','The quote could not be saved. Try again.');
        $q=get_post($id);
        bw_history($q,'Created by '.wp_get_current_user()->display_name,$uid);
    }else{
        foreach($meta as $k=>$v)bw_set($q,$k,$v);
        wp_update_post(['ID'=>$q->ID,'post_title'=>wp_slash(bw_meta($q,'number').' '.$client)]);
        bw_history($q,'Edited by '.wp_get_current_user()->display_name,$uid);
    }
    $t=bw_quote_totals($q);
    bw_set($q,'total',$t['total']);
    if($send)bw_send_quote($q);
    bw_done(bw_app_url('quote',$q->ID),$send?'sent':'saved');
}
function bw_send_quote($q){
    $org=(int)bw_meta($q,'org');
    $first=!bw_meta($q,'sent_at');
    if(bw_meta($q,'valid_until')<bw_now()->format('Y-m-d'))bw_set($q,'valid_until',bw_now()->modify('+'.(int)bw_oset($org,'valid_days',30).' days')->format('Y-m-d'));
    bw_set($q,'state','sent');
    bw_set($q,'sent_at',current_time('mysql'));
    delete_post_meta($q->ID,'_bw_warned');
    bw_history($q,($first?'Sent to ':'Sent again to ').bw_meta($q,'email'),get_current_user_id());
    $company=bw_name($org);
    if(!str_ends_with(bw_meta($q,'email'),'.invalid'))
        wp_mail(bw_meta($q,'email'),'Your quote from '.$company,"Hi ".bw_meta($q,'client').",\n\n".$company.' sent you quote '.bw_meta($q,'number').' for '.bw_meta($q,'job').' ('.bw_money(bw_meta($q,'total')).").\nReview it, accept it and pick a start date here:\n\n".bw_quote_link($q)."\n\nThe quote is valid until ".bw_date_label(bw_meta($q,'valid_until'),'F j, Y').'.');
}
function bw_quote_for_action($perm_edit=true){
    $q=bw_get('quote',(int)bw_post('quote_id'));
    if(!$q)return null;
    return !$perm_edit || bw_can_edit_quote($q) ? $q : null;
}
function bw_do_quote_send(){
    $q=bw_quote_for_action();
    if(!$q)return bw_fail('quote_send','You can\'t send this quote.');
    if(!bw_meta($q,'email') || !bw_meta($q,'lines'))return bw_fail('quote_send','Add the client email and at least one line before sending.');
    bw_send_quote($q);
    bw_done(bw_app_url('quote',$q->ID),'sent');
}
function bw_do_quote_duplicate(){
    $org=bw_org();
    $q=bw_get('quote',(int)bw_post('quote_id'));
    if(!$q || !bw_can('quote.create'))return bw_fail('quote_duplicate','You can\'t copy this quote.');
    if(bw_limit($org,'quotes') && bw_quotes_this_month($org)>=bw_limit($org,'quotes'))return bw_fail('quote_duplicate','You\'ve used this month\'s Starter quotes. Upgrade to Crew for unlimited quotes.');
    $num=bw_next_number($org);
    $meta=[];
    foreach(['client','email','phone','address','job','tpl','unit','measure','lines','discount','tax','deposit','notes'] as $k)$meta[$k]=bw_meta($q,$k);
    $id=bw_insert('quote',$org,$num.' '.$meta['client'],$meta+['number'=>$num,'state'=>'draft','token'=>wp_generate_password(32,false),
        'valid_until'=>bw_now()->modify('+'.(int)bw_oset($org,'valid_days',30).' days')->format('Y-m-d'),'total'=>bw_meta($q,'total')],['post_author'=>get_current_user_id()]);
    bw_history($id,'Copied from '.bw_meta($q,'number'),get_current_user_id());
    bw_done(bw_app_url('quote',$id),'copied');
}
function bw_do_quote_delete(){
    $q=bw_get('quote',(int)bw_post('quote_id'));
    $ok=$q && (bw_can('quote.edit_any') || ((int)$q->post_author===get_current_user_id() && bw_meta($q,'state')==='draft' && bw_can('quote.create')));
    if(!$ok)return bw_fail('quote_delete','You can\'t delete this quote.');
    wp_delete_post($q->ID,true);
    bw_done(bw_app_url('quotes'),'deleted');
}
function bw_do_quote_revert(){
    $q=bw_quote_for_action();
    if(!$q || !in_array(bw_meta($q,'state'),['declined','expired','changes','sent','viewed'],true))return bw_fail('quote_revert','This quote can\'t go back to draft.');
    bw_set($q,'state','draft');
    bw_history($q,'Moved back to draft by '.wp_get_current_user()->display_name,get_current_user_id());
    bw_done(bw_app_url('quote',$q->ID,['edit'=>1]),'reverted');
}

/* Client responses on the public quote page */
function bw_public_quote(){
    $q=bw_quote_by_token(get_query_var('bw_token'));
    if(!$q)return null;
    if(!in_array(bw_meta($q,'state'),BW_OPEN,true))return null;
    if(bw_meta($q,'valid_until')<bw_now()->format('Y-m-d'))return null;
    return $q;
}
function bw_do_quote_accept(){
    $q=bw_public_quote();
    if(!$q)return bw_fail('quote_accept','This quote can no longer be accepted. Contact the contractor for an updated quote.');
    $org=(int)bw_meta($q,'org');
    $signer=bw_post('signer');
    $start=bw_post('start_date');
    if(mb_strlen($signer)<3)return bw_fail('quote_accept','Type your full name to sign.');
    if(empty($_POST['agree']))return bw_fail('quote_accept','Tick the box to confirm you accept the quote and its terms.');
    if(bw_limit($org,'booking') && $start!==''){
        if(!bw_start_ok($org,$start))return bw_fail('quote_accept','Pick one of the listed start dates.');
        if(!bw_take_slot($org,$start))return bw_fail('quote_accept','That start date was just taken. Pick another one.');
        bw_set($q,'start',$start);
        bw_set($q,'start_held',1);
    }
    bw_set($q,'state','accepted');
    bw_set($q,'signer',$signer);
    bw_set($q,'accepted_at',current_time('mysql'));
    bw_set($q,'signed_ip',sanitize_text_field($_SERVER['REMOTE_ADDR']??''));
    bw_history($q,'Accepted and signed by '.$signer.($start?' with a start date of '.bw_date_label($start,'D, M j'):''));
    $msg=bw_meta($q,'client').' accepted '.bw_meta($q,'number').' ('.bw_money(bw_meta($q,'total')).')'.($start?' and picked '.bw_date_label($start,'D, M j').' to start':'');
    bw_alert($org,'accepted',$msg,$q->ID);
    bw_notify_org($org,'Quote accepted',$msg,'quote.edit_any',bw_app_url('quote',$q->ID));
    wp_safe_redirect(add_query_arg('done','accepted',bw_quote_link($q)));
    exit;
}
function bw_do_quote_decline(){
    $q=bw_public_quote();
    if(!$q)return bw_fail('quote_decline','This quote is no longer open.');
    $reason=mb_substr(bw_post_text('reason'),0,600);
    bw_set($q,'state','declined');
    bw_set($q,'decline_reason',$reason);
    bw_history($q,'Declined by the client'.($reason?': '.$reason:''));
    bw_alert(bw_meta($q,'org'),'declined',bw_meta($q,'client').' declined '.bw_meta($q,'number'),$q->ID);
    wp_safe_redirect(add_query_arg('done','declined',bw_quote_link($q)));
    exit;
}
function bw_do_quote_changes(){
    $q=bw_public_quote();
    if(!$q)return bw_fail('quote_changes','This quote is no longer open.');
    $note=mb_substr(bw_post_text('change_note'),0,1000);
    if(mb_strlen($note)<5)return bw_fail('quote_changes','Tell the contractor what you\'d like changed.');
    bw_set($q,'state','changes');
    bw_set($q,'change_note',$note);
    bw_history($q,'Client asked for changes: '.$note);
    bw_alert(bw_meta($q,'org'),'changes',bw_meta($q,'client').' asked for changes to '.bw_meta($q,'number'),$q->ID);
    bw_notify_org(bw_meta($q,'org'),'Changes requested',bw_meta($q,'client').' asked for changes to '.bw_meta($q,'number').":\n\n".$note,'quote.edit_any',bw_app_url('quote',$q->ID));
    wp_safe_redirect(add_query_arg('done','changes',bw_quote_link($q)));
    exit;
}

/* Price book and templates */
function bw_do_item_save(){
    if(!bw_can('pricebook.edit'))return bw_fail('item_save','Your role can\'t edit the price book.');
    $org=bw_org();
    $id=(int)bw_post('item_id');
    $item=$id?bw_get('item',$id):null;
    if($id && !$item)return bw_fail('item_save','That item no longer exists.');
    $label=mb_substr(bw_post('item_label'),0,120);
    $unit=bw_post('unit');$kind=bw_post('kind');
    if(mb_strlen($label)<2)return bw_fail('item_save','Name the item.');
    if(!in_array($unit,BW_UNITS,true) || !isset(BW_KINDS[$kind]))return bw_fail('item_save','Choose a unit and type.');
    $meta=['unit'=>$unit,'kind'=>$kind,'rate'=>bw_num(bw_post('rate'),0,1000000),'cost'=>bw_num(bw_post('cost'),0,1000000)];
    if($item){
        wp_update_post(['ID'=>$item->ID,'post_title'=>wp_slash($label)]);
        foreach($meta as $k=>$v)bw_set($item,$k,$v);
    }else bw_insert('item',$org,$label,$meta,['post_author'=>get_current_user_id()]);
    bw_done(bw_app_url('price-book'),'item_saved');
}
function bw_do_item_delete(){
    $item=bw_get('item',(int)bw_post('item_id'));
    if(!$item || !bw_can('pricebook.edit'))return bw_fail('item_delete','You can\'t delete this item.');
    // Templates that used the item drop that line; quotes keep their own copy of every line.
    foreach(bw_posts('tpl',bw_org()) as $t){
        $lines=array_values(array_filter((array)bw_meta($t,'lines'),fn($l)=>(int)$l['item']!==$item->ID));
        bw_set($t,'lines',$lines);
    }
    wp_delete_post($item->ID,true);
    bw_done(bw_app_url('price-book'),'item_deleted');
}
function bw_do_tpl_save(){
    if(!bw_can('pricebook.edit'))return bw_fail('tpl_save','Your role can\'t edit job templates.');
    $org=bw_org();
    $id=(int)bw_post('tpl_id');
    $tpl=$id?bw_get('tpl',$id):null;
    if($id && !$tpl)return bw_fail('tpl_save','That template no longer exists.');
    if(!$tpl && bw_limit($org,'templates') && count(bw_posts('tpl',$org,['fields'=>'ids']))>=bw_limit($org,'templates'))
        return bw_fail('tpl_save','Starter includes '.bw_limit($org,'templates').' job templates. Upgrade to Crew for unlimited templates.');
    $label=mb_substr(bw_post('tpl_label'),0,100);
    $measure=mb_substr(bw_post('measure_label'),0,60);
    $unit=bw_post('unit');
    if(mb_strlen($label)<2 || mb_strlen($measure)<2)return bw_fail('tpl_save','Name the template and what you measure.');
    if(!in_array($unit,BW_UNITS,true))return bw_fail('tpl_save','Choose a unit.');
    $items=bw_post_list('tpl_item');$factors=bw_post_list('tpl_factor');$fixed=bw_post_list('tpl_fixed');
    $lines=[];
    foreach($items as $i=>$iid){
        $it=bw_get('item',(int)$iid,$org);
        if(!$it)continue;
        $lines[]=['item'=>$it->ID,'factor'=>bw_num($factors[$i]??1,0,10000),'fixed'=>($fixed[$i]??'')==='1'];
    }
    if(!$lines)return bw_fail('tpl_save','Add at least one price book item.');
    $meta=['measure'=>$measure,'unit'=>$unit,'typical'=>bw_num(bw_post('typical'),0,1000000),'lines'=>$lines];
    if($tpl){
        wp_update_post(['ID'=>$tpl->ID,'post_title'=>wp_slash($label)]);
        foreach($meta as $k=>$v)bw_set($tpl,$k,$v);
    }else $id=bw_insert('tpl',$org,$label,$meta,['post_author'=>get_current_user_id()]);
    bw_done(bw_app_url('price-book',0,['tab'=>'templates']),'tpl_saved');
}
function bw_do_tpl_delete(){
    $tpl=bw_get('tpl',(int)bw_post('tpl_id'));
    if(!$tpl || !bw_can('pricebook.edit'))return bw_fail('tpl_delete','You can\'t delete this template.');
    wp_delete_post($tpl->ID,true);
    bw_done(bw_app_url('price-book',0,['tab'=>'templates']),'tpl_deleted');
}

/* Team */
function bw_do_invite(){
    $org=bw_org();
    if(!bw_can('team.manage'))return bw_fail('invite','Your role can\'t invite people.');
    $email=sanitize_email(bw_post('invite_email'));
    $role=bw_post('invite_role');
    if(!is_email($email))return bw_fail('invite','Enter a valid email.');
    if(!isset(BW_ROLES[$role]) || ($role==='owner' && bw_role()!=='owner'))return bw_fail('invite','Choose a role you are allowed to give.');
    foreach(bw_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return bw_fail('invite','That person is already on the team.');
    foreach(bw_pending_invites($org) as $inv)if(strcasecmp($inv['email'],$email)===0)return bw_fail('invite','That person already has an invite.');
    if(bw_seats_used($org)>=bw_limit($org,'seats'))return bw_fail('invite',BW_PLANS[bw_plan($org)]['name'].' includes '.bw_limit($org,'seats').' user'.(bw_limit($org,'seats')>1?'s':'').'. Upgrade your plan to add more people.');
    $token=wp_generate_password(24,false);
    $all=bw_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'date'=>current_time('mysql')];
    bw_set($org,'invites',$all);
    add_option('bw_invite_'.$token,$org,'',false);
    $link=bw_url('signup',['invite'=>$token]);
    if(!str_ends_with($email,'.invalid'))wp_mail($email,wp_get_current_user()->display_name.' invited you to '.bw_name($org).' on Bidwren',
        "You've been invited to join ".bw_name($org).' as '.BW_ROLES[$role][0].".\n\nAccept the invite here:\n".$link);
    bw_done(bw_app_url('team'),'invited');
}
function bw_do_invite_revoke(){
    $org=bw_org();
    $token=bw_post('invite');
    $all=bw_pending_invites($org);
    if(!bw_can('team.manage') || !isset($all[$token]))return bw_fail('invite_revoke','That invite no longer exists.');
    unset($all[$token]);
    bw_set($org,'invites',$all);
    delete_option('bw_invite_'.$token);
    bw_done(bw_app_url('team'),'revoked');
}
function bw_owner_count($org){ return count(array_filter(bw_members($org),fn($u)=>bw_role($u->ID)==='owner')); }
function bw_member_target(){
    $org=bw_org();
    $uid=(int)bw_post('member');
    if(!bw_can('team.manage') || !$uid || bw_org($uid)!==$org)return null;
    // Only an owner can change another owner.
    if(bw_role($uid)==='owner' && bw_role()!=='owner')return null;
    return $uid;
}
function bw_do_member_role(){
    $uid=bw_member_target();
    $role=bw_post('member_role');
    if(!$uid || !isset(BW_ROLES[$role]) || ($role==='owner' && bw_role()!=='owner'))return bw_fail('member_role','You can\'t give that role.');
    if(bw_role($uid)==='owner' && $role!=='owner' && bw_owner_count(bw_org())<2)return bw_fail('member_role','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'bw_role',$role);
    bw_done(bw_app_url('team'),'role');
}
function bw_do_member_remove(){
    $uid=bw_member_target();
    if(!$uid || $uid===get_current_user_id())return bw_fail('member_remove','You can\'t remove this person.');
    if(bw_role($uid)==='owner' && bw_owner_count(bw_org())<2)return bw_fail('member_remove','A workspace needs at least one owner.');
    delete_user_meta($uid,'bw_org');
    delete_user_meta($uid,'bw_role');
    bw_done(bw_app_url('team'),'removed');
}

/* Settings and billing */
function bw_do_settings_save(){
    $org=bw_org();
    if(!bw_can('settings.edit'))return bw_fail('settings_save','Your role can\'t change settings.');
    $company=mb_substr(bw_post('company'),0,80);
    $trade=bw_post('trade');
    $color=bw_post('color');
    if(mb_strlen($company)<2)return bw_fail('settings_save','Enter the company name.');
    if(!isset(BW_TRADES[$trade]))return bw_fail('settings_save','Choose a trade.');
    if(!preg_match('/^#[0-9A-Fa-f]{6}$/',$color))$color='#2354D3';
    $days=array_values(array_intersect(BW_DAYS,bw_post_list('work_days')));
    if(!$days)return bw_fail('settings_save','Pick at least one work day.');
    $prefix=preg_replace('/[^A-Za-z0-9-]/','',bw_post('prefix'))?:'Q-';
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($company)]);
    foreach(['trade'=>$trade,'phone'=>mb_substr(bw_post('phone'),0,30),'city'=>mb_substr(bw_post('city'),0,60),'license'=>mb_substr(bw_post('license_no'),0,40),
        'color'=>$color,'tax'=>bw_num(bw_post('tax'),0,30),'valid_days'=>(int)bw_num(bw_post('valid_days'),3,120),'deposit'=>bw_num(bw_post('deposit'),0,100),
        'work_days'=>$days,'jobs_per_day'=>(int)bw_num(bw_post('jobs_per_day'),1,20),'lead_days'=>(int)bw_num(bw_post('lead_days'),1,30),
        'prefix'=>mb_substr($prefix,0,6),'terms'=>mb_substr(bw_post_text('terms'),0,1200)] as $k=>$v)bw_set($org,$k,$v);
    bw_done(bw_app_url('settings'),'settings');
}
function bw_do_plan_change(){
    $org=bw_org();
    if(!bw_can('billing.manage'))return bw_fail('plan_change','Only an owner can change the plan.');
    $plan=bw_post('plan');$cycle=bw_post('cycle')==='year'?'year':'month';
    if(!isset(BW_PLANS[$plan]))return bw_fail('plan_change','Choose a plan.');
    if(bw_seats_used($org)>BW_PLANS[$plan]['seats'])return bw_fail('plan_change',BW_PLANS[$plan]['name'].' allows '.BW_PLANS[$plan]['seats'].' user'.(BW_PLANS[$plan]['seats']>1?'s':'').'. Remove people or invites first.');
    if($plan==='starter' && count(bw_posts('tpl',$org,['fields'=>'ids']))>BW_PLANS['starter']['templates'])return bw_fail('plan_change','Starter allows '.BW_PLANS['starter']['templates'].' job templates. Delete some first.');
    $url=bw_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    bw_alert($org,'billing','Plan changed to '.BW_PLANS[$plan]['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').' by '.wp_get_current_user()->display_name);
    bw_done(bw_app_url('billing'),'plan');
}
function bw_do_plan_cancel(){
    $org=bw_org();
    if(!bw_can('billing.manage') || bw_plan($org)==='starter')return bw_fail('plan_cancel','There is no paid plan to cancel.');
    $end=bw_meta($org,'status')==='trialing'?bw_meta($org,'trial_ends'):bw_meta($org,'period_end');
    bw_set($org,'cancel_at',$end?:bw_now()->format('Y-m-d'));
    bw_alert($org,'billing','Plan set to cancel on '.bw_date_label($end,'M j, Y').' by '.wp_get_current_user()->display_name);
    bw_done(bw_app_url('billing'),'cancelled');
}
function bw_do_plan_resume(){
    $org=bw_org();
    if(!bw_can('billing.manage'))return bw_fail('plan_resume','Only an owner can change the plan.');
    delete_post_meta($org,'_bw_cancel_at');
    bw_done(bw_app_url('billing'),'resumed');
}
function bw_do_alerts_read(){
    $ids=bw_posts('alert',bw_org(),['fields'=>'ids','numberposts'=>1]);
    if($ids)update_user_meta(get_current_user_id(),'bw_seen_alert',max($ids));
    bw_done(bw_app_url('alerts'),'read');
}

/* Demo bookings from the marketing site */
function bw_do_demo_book(){
    if(bw_post('website')!=='')return bw_fail('demo_book','Booking could not be completed.');
    $date=bw_post('demo_date');$time=bw_post('demo_time');
    $name=bw_post('your_name');$email=sanitize_email(bw_post('work_email'));
    if(!bw_demo_ok($date,$time))return bw_fail('demo_book','Pick a date and time from the calendar.');
    if(mb_strlen($name)<2)return bw_fail('demo_book','Enter your name.');
    if(!is_email($email))return bw_fail('demo_book','Enter a valid work email.');
    $key='bw_demo_'.$date.'_'.str_replace(':','',$time);
    if(!add_option($key,-1,'',false))return bw_fail('demo_book','Someone just booked that time. Pick another slot.');
    $id=bw_insert('demo',0,$name.', '.$date.' '.$time,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>mb_substr(bw_post('company'),0,80),
        'trade'=>isset(BW_TRADES[bw_post('trade')])?bw_post('trade'):'','team'=>bw_post('team_size'),'note'=>mb_substr(bw_post_text('demo_note'),0,600)]);
    update_option($key,$id,false);
    $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    if(!str_ends_with($email,'.invalid'))wp_mail($email,'Your Bidwren demo is booked',"Hi $name,\n\nYour 30 minute Bidwren demo is booked for ".$when->format('l, F j \a\t g:i a T').".\nBring one job you quoted recently and we'll build it as a template together.");
    wp_mail(get_option('admin_email'),'New demo booking',"$name ($email) booked ".$when->format('D M j g:i a').'.');
    bw_done(bw_url('book-a-demo',['when'=>$date.' '.$time]),'booked');
}
