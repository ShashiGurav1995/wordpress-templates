<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with tl_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['tl_form'] so the page re-renders with what was typed. */

function tl_fail($action,$message){
    $GLOBALS['tl_form']=['action'=>$action,'error'=>$message];
    return null;
}
function tl_error($action){
    $f=$GLOBALS['tl_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function tl_old($key,$default=''){
    return isset($GLOBALS['tl_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function tl_done($url,$key,$extra=[]){
    wp_safe_redirect(add_query_arg(['done'=>$key]+$extra,$url));
    exit;
}

add_action('template_redirect',function(){
    if(get_query_var('tl_app') && !is_user_logged_in()){
        $view=get_query_var('tl_app');
        wp_safe_redirect(tl_url('login',['next'=>tl_app_url($view==='dashboard'?'':$view,(int)get_query_var('tl_id'))]));
        exit;
    }
    if(get_query_var('tl_app')==='export')return tl_export_csv();
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['tl_action']))return;
    $action=tl_post('tl_action');
    if(!wp_verify_nonce($_POST['tl_nonce']??'','tl_form'))return tl_fail($action,'This form expired. Reload the page and try again.');
    $public=['signup','login','demo_book','pay_now','pay_decline'];
    if(in_array($action,$public,true)){
        $fn='tl_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return tl_fail($action,'Log in to continue.');
    if($action==='org_create')return tl_do_org_create();
    if($action==='invite_accept')return tl_do_invite_accept();
    if(!tl_org())return tl_fail($action,'You are not part of a workspace yet.');
    $fn='tl_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return tl_fail($action,'Unknown action.');
},5);

/* Authentication */
function tl_password_ok($pass){ return strlen($pass)>=10; }
function tl_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('tl_invite_'.$token);
    $inv=$org?(tl_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function tl_join($uid,$invite,$token){
    update_user_meta($uid,'tl_org',$invite['org']);
    update_user_meta($uid,'tl_role',$invite['role']);
    $all=tl_pending_invites($invite['org']);
    unset($all[$token]);
    tl_set($invite['org'],'invites',$all);
    delete_option('tl_invite_'.$token);
    tl_alert($invite['org'],'team',get_userdata($uid)->display_name.' joined the workspace as '.TL_ROLES[$invite['role']][0]);
}
function tl_do_signup(){
    if(tl_post('website')!=='')return tl_fail('signup','Signup could not be completed.');
    $name=tl_post('your_name');
    $email=sanitize_email(tl_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=tl_post('invite');
    $invite=tl_find_invite($token);
    if(mb_strlen($name)<2)return tl_fail('signup','Enter your name.');
    if(!is_email($email))return tl_fail('signup','Enter a valid work email.');
    if(email_exists($email))return tl_fail('signup','That email already has an account. Log in instead.');
    if(!tl_password_ok($pass))return tl_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return tl_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=tl_post('company');
        $model=tl_post('model');
        if(mb_strlen($company)<2)return tl_fail('signup','Enter your startup\'s name.');
        if(!isset(TL_MODELS[$model]))return tl_fail('signup','Choose what you sell.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'tl_member']);
    if(is_wp_error($uid))return tl_fail('signup',$uid->get_error_message());
    if($invite)tl_join($uid,$invite,$token);
    else {
        $org=tl_create_org($company,$uid,$model,['stage'=>isset(TL_STAGES[tl_post('stage')])?tl_post('stage'):'']);
        if(tl_query('plan')==='scale')tl_set($org,'plan','scale');
        if(tl_query('cycle')==='year')tl_set($org,'cycle','year');
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    tl_done(tl_app_url(),$invite?'joined':'welcome');
}
function tl_do_login(){
    $email=tl_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return tl_fail('login','That email and password don\'t match an account.');
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    // wp_validate_redirect() returns an empty string for an empty input, so the fallback must be applied here too.
    $next=$next?wp_validate_redirect($next,tl_app_url()):tl_app_url();
    if(user_can($signed,'manage_options') && !tl_org($signed->ID))$next=admin_url('admin.php?page=tallyloop');
    wp_safe_redirect($next);
    exit;
}
function tl_do_org_create(){
    if(tl_org())return tl_fail('org_create','You already belong to a workspace.');
    $company=tl_post('company');$model=tl_post('model');
    if(mb_strlen($company)<2)return tl_fail('org_create','Enter your startup\'s name.');
    if(!isset(TL_MODELS[$model]))return tl_fail('org_create','Choose what you sell.');
    tl_create_org($company,get_current_user_id(),$model);
    tl_done(tl_app_url(),'welcome');
}
function tl_do_invite_accept(){
    $token=tl_post('invite');
    $invite=tl_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return tl_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(tl_org())return tl_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return tl_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    tl_join($u->ID,$invite,$token);
    tl_done(tl_app_url(),'joined');
}

/* Customers */
function tl_customer_fields($prefix=''){
    $name=mb_substr(tl_post($prefix.'cust_name'),0,100);
    $email=sanitize_email(tl_post($prefix.'cust_email'));
    if(mb_strlen($name)<2)return 'Enter the customer\'s name.';
    if(!is_email($email))return 'Enter the customer\'s billing email.';
    $card=tl_post($prefix.'card');
    return ['name'=>$name,'meta'=>['email'=>$email,'company'=>mb_substr(tl_post($prefix.'cust_company'),0,100),'country'=>mb_substr(tl_post($prefix.'country'),0,60),
        'card'=>isset(TL_CARDS[$card])?$card:'ok']];
}
function tl_email_taken($org,$email,$except=0){
    foreach(tl_posts('customer',$org,['meta_query'=>[['key'=>'_tl_email','value'=>$email]]]) as $c)if($c->ID!==$except)return true;
    return false;
}
function tl_do_customer_save(){
    if(!tl_can('sub.manage'))return tl_fail('customer_save','Your role can\'t change customers.');
    $org=tl_org();
    $id=(int)tl_post('customer_id');
    $cust=$id?tl_get('customer',$id):null;
    if($id && !$cust)return tl_fail('customer_save','That customer no longer exists.');
    $f=tl_customer_fields();
    if(is_string($f))return tl_fail('customer_save',$f);
    if(tl_email_taken($org,$f['meta']['email'],$cust?$cust->ID:0))return tl_fail('customer_save','Another customer already uses that billing email.');
    $f['meta']['notes']=mb_substr(tl_post_text('cust_notes'),0,800);
    if($cust){
        $old=tl_meta($cust,'card');
        wp_update_post(['ID'=>$cust->ID,'post_title'=>wp_slash($f['name'])]);
        foreach($f['meta'] as $k=>$v)tl_set($cust,$k,$v);
        if($old!==$f['meta']['card'])tl_history($cust,'Payment method changed to: '.TL_CARDS[$f['meta']['card']],get_current_user_id());
    }else{
        $id=tl_insert('customer',$org,$f['name'],$f['meta'],['post_author'=>get_current_user_id()]);
        tl_history($id,'Added by '.wp_get_current_user()->display_name,get_current_user_id());
    }
    tl_done(tl_app_url('customers',0,['open'=>$id]),'customer_saved');
}
function tl_do_customer_delete(){
    $cust=tl_get('customer',(int)tl_post('customer_id'));
    if(!$cust || !tl_can('invoice.void'))return tl_fail('customer_delete','You can\'t delete this customer.');
    $live=tl_posts('sub',tl_org(),['fields'=>'ids','meta_query'=>[['key'=>'_tl_customer','value'=>$cust->ID],['key'=>'_tl_status','value'=>TL_LIVE,'compare'=>'IN']]]);
    if($live)return tl_fail('customer_delete','Cancel this customer\'s live subscriptions before deleting them.');
    foreach(tl_posts('sub',tl_org(),['fields'=>'ids','meta_query'=>[['key'=>'_tl_customer','value'=>$cust->ID]]]) as $sid)wp_delete_post($sid,true);
    wp_delete_post($cust->ID,true);
    tl_done(tl_app_url('customers'),'customer_deleted');
}

/* Plans the startup sells */
function tl_do_plan_save(){
    if(!tl_can('catalog.edit'))return tl_fail('plan_save','Your role can\'t change plans.');
    $org=tl_org();
    $id=(int)tl_post('plan_id');
    $plan=$id?tl_get('plan',$id):null;
    if($id && !$plan)return tl_fail('plan_save','That plan no longer exists.');
    $active=tl_post('plan_active','1')==='1';
    $max=tl_limit($org,'plans');
    if($active && $max && (!$plan || !tl_meta($plan,'active'))){
        $n=count(tl_posts('plan',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_active','value'=>1]]]));
        if($n>=$max)return tl_fail('plan_save','Seed includes '.$max.' active plans. Archive one or upgrade to Growth for unlimited plans.');
    }
    $label=mb_substr(tl_post('plan_label'),0,60);
    $interval=tl_post('interval');
    $price=tl_num(tl_post('price'),0,1000000);
    if(mb_strlen($label)<2)return tl_fail('plan_save','Name the plan.');
    if(!isset(TL_INTERVALS[$interval]))return tl_fail('plan_save','Choose monthly or yearly billing.');
    if($price<=0)return tl_fail('plan_save','Set a price above zero.');
    $meta=['price'=>$price,'interval'=>$interval,'trial_days'=>(int)tl_num(tl_post('trial_days'),0,90),'desc'=>mb_substr(tl_post('plan_desc'),0,140),'active'=>$active?1:0];
    if($plan){
        wp_update_post(['ID'=>$plan->ID,'post_title'=>wp_slash($label)]);
        foreach($meta as $k=>$v)tl_set($plan,$k,$v);
    }else tl_insert('plan',$org,$label,$meta,['post_author'=>get_current_user_id()]);
    tl_done(tl_app_url('plans'),'plan_saved');
}
function tl_do_plan_delete(){
    $plan=tl_get('plan',(int)tl_post('plan_id'));
    if(!$plan || !tl_can('catalog.edit'))return tl_fail('plan_delete','You can\'t delete this plan.');
    if(tl_posts('sub',tl_org(),['fields'=>'ids','numberposts'=>1,'meta_query'=>[['key'=>'_tl_plan','value'=>$plan->ID]]])){
        tl_set($plan,'active',0);
        tl_done(tl_app_url('plans'),'plan_archived');
    }
    wp_delete_post($plan->ID,true);
    tl_done(tl_app_url('plans'),'plan_deleted');
}

/* Subscriptions: the core workflow */
function tl_sub_for_action($action){
    $sub=tl_get('sub',(int)tl_post('sub_id'));
    if(!$sub || !tl_can('sub.manage')){ tl_fail($action,'You can\'t change this subscription.'); return null; }
    return $sub;
}
function tl_snapshot_plan($sub,$plan){
    tl_set($sub,'plan',$plan->ID);
    tl_set($sub,'plan_name',tl_name($plan->ID));
    tl_set($sub,'price',(float)tl_meta($plan,'price'));
    tl_set($sub,'interval',tl_meta($plan,'interval'));
}
function tl_do_sub_save(){
    if(!tl_can('sub.manage'))return tl_fail('sub_save','Your role can\'t change subscriptions.');
    $org=tl_org();$uid=get_current_user_id();
    $id=(int)tl_post('sub_id');
    $sub=$id?tl_get('sub',$id):null;
    if($id && !$sub)return tl_fail('sub_save','That subscription no longer exists.');
    if($sub && tl_meta($sub,'status')==='canceled')return tl_fail('sub_save','Reactivate this subscription before changing it.');
    $plan=tl_get('plan',(int)tl_post('plan_id'));
    if(!$plan || (!tl_meta($plan,'active') && (!$sub || (int)tl_meta($sub,'plan')!==$plan->ID)))return tl_fail('sub_save','Choose one of your active plans.');
    $qty=(int)tl_num(tl_post('qty'),1,10000);
    $discount=tl_num(tl_post('discount'),0,100);
    if($qty<1)return tl_fail('sub_save','Quantity must be at least 1.');
    if(!$sub){
        $max=tl_limit($org,'subs');
        if($max && tl_live_subs($org)>=$max)return tl_fail('sub_save',TL_PLANS[tl_plan($org)]['name'].' includes '.number_format($max).' live subscriptions. Upgrade your Recurveil plan to add more.');
        $cid=tl_post('customer_id');
        if($cid==='new'){
            $f=tl_customer_fields('new_');
            if(is_string($f))return tl_fail('sub_save',$f);
            if(tl_email_taken($org,$f['meta']['email']))return tl_fail('sub_save','A customer with that billing email already exists. Pick them from the list.');
            $cust_id=tl_insert('customer',$org,$f['name'],$f['meta'],['post_author'=>$uid]);
            tl_history($cust_id,'Added by '.wp_get_current_user()->display_name,$uid);
        }else{
            $cust=tl_get('customer',(int)$cid);
            if(!$cust)return tl_fail('sub_save','Choose a customer or add a new one.');
            $cust_id=$cust->ID;
        }
        $trial=tl_post('with_trial')==='1' && (int)tl_meta($plan,'trial_days')>0;
        $today=tl_today();
        $id=tl_insert('sub',$org,tl_name($cust_id).', '.tl_name($plan->ID),['customer'=>$cust_id,'qty'=>$qty,'discount'=>$discount,'started'=>$today,'mrr'=>0,
            'status'=>$trial?'trialing':'active','period_start'=>$today],['post_author'=>$uid]);
        if(!$id)return tl_fail('sub_save','The subscription could not be saved. Try again.');
        $sub=get_post($id);
        tl_snapshot_plan($sub,$plan);
        tl_set($sub,'period_end',$trial?tl_now()->modify('+'.(int)tl_meta($plan,'trial_days').' days')->format('Y-m-d'):tl_add_period($today,tl_meta($plan,'interval')));
        tl_history($sub,'Started by '.wp_get_current_user()->display_name.($trial?' with a '.(int)tl_meta($plan,'trial_days').'-day trial':''),$uid);
        tl_alert($org,'new','New subscription: '.tl_sub_label($sub).($trial?' (trial)':' ('.tl_money(tl_sub_amount($sub)).')'),$sub->ID);
        if(!$trial){
            tl_apply_mrr($sub);
            $inv=tl_invoice_create($sub,$today,tl_meta($sub,'period_end'));
            if($inv){ tl_history($sub,'Invoiced '.tl_meta($inv,'number')); tl_collect($inv); }
        }
        tl_done(tl_app_url('subscription',$sub->ID),'sub_started');
    }
    $before=tl_meta($sub,'plan_name').' x'.tl_meta($sub,'qty').(tl_meta($sub,'discount')>0?' less '.tl_meta($sub,'discount').'%':'');
    tl_snapshot_plan($sub,$plan);
    tl_set($sub,'qty',$qty);
    tl_set($sub,'discount',$discount);
    wp_update_post(['ID'=>$sub->ID,'post_title'=>wp_slash(tl_sub_label($sub))]);
    $after=tl_meta($sub,'plan_name').' x'.$qty.($discount>0?' less '.$discount.'%':'');
    if($before!==$after)tl_history($sub,'Changed by '.wp_get_current_user()->display_name.': '.$before.' to '.$after.'. Bills at the new price from the next renewal',$uid);
    tl_apply_mrr($sub);
    tl_done(tl_app_url('subscription',$sub->ID),'sub_saved');
}
function tl_do_sub_pause(){
    $sub=tl_sub_for_action('sub_pause');
    if(!$sub)return;
    if(!in_array(tl_meta($sub,'status'),['active','past_due'],true))return tl_fail('sub_pause','Only active subscriptions can be paused.');
    tl_set($sub,'status','paused');
    tl_set($sub,'paused_at',tl_today());
    tl_history($sub,'Paused by '.wp_get_current_user()->display_name,get_current_user_id());
    tl_apply_mrr($sub);
    tl_alert(tl_org(),'paused',tl_sub_label($sub).' paused',$sub->ID);
    tl_done(tl_app_url('subscription',$sub->ID),'sub_paused');
}
function tl_do_sub_resume(){
    $sub=tl_sub_for_action('sub_resume');
    if(!$sub)return;
    if(tl_meta($sub,'status')!=='paused')return tl_fail('sub_resume','This subscription isn\'t paused.');
    tl_set($sub,'status','active');
    tl_history($sub,'Resumed by '.wp_get_current_user()->display_name,get_current_user_id());
    tl_apply_mrr($sub);
    // A pause that ran past the renewal date starts a fresh period today.
    if(tl_meta($sub,'period_end')<=tl_today()){
        tl_set($sub,'period_end',tl_today());
        tl_renew($sub);
    }
    tl_done(tl_app_url('subscription',$sub->ID),'sub_resumed');
}
function tl_do_sub_cancel(){
    $sub=tl_sub_for_action('sub_cancel');
    if(!$sub)return;
    if(!in_array(tl_meta($sub,'status'),TL_LIVE,true))return tl_fail('sub_cancel','This subscription is already canceled.');
    $reasons=['price'=>'Too expensive','feature'=>'Missing a feature','switched'=>'Switched to another product','unused'=>'Not using it enough','closed'=>'Company closed','other'=>'Other'];
    $reason=$reasons[tl_post('reason')]??'Other';
    $note=mb_substr(tl_post_text('cancel_note'),0,400);
    tl_set($sub,'cancel_note',$note);
    if(tl_post('when')==='end' && tl_meta($sub,'status')!=='trialing'){
        tl_set($sub,'cancel_at_end',1);
        tl_set($sub,'cancel_reason',$reason);
        tl_history($sub,'Set to cancel on '.tl_date_label(tl_meta($sub,'period_end'),'M j, Y').' by '.wp_get_current_user()->display_name.' ('.$reason.')',get_current_user_id());
        tl_done(tl_app_url('subscription',$sub->ID),'sub_cancel_end');
    }
    tl_cancel_now($sub,$reason.($note?': '.$note:''));
    tl_alert(tl_org(),'canceled',tl_sub_label($sub).' canceled ('.$reason.')',$sub->ID);
    tl_done(tl_app_url('subscription',$sub->ID),'sub_canceled');
}
function tl_do_sub_uncancel(){
    $sub=tl_sub_for_action('sub_uncancel');
    if(!$sub)return;
    delete_post_meta($sub->ID,'_tl_cancel_at_end');
    tl_history($sub,'Scheduled cancellation removed by '.wp_get_current_user()->display_name,get_current_user_id());
    tl_done(tl_app_url('subscription',$sub->ID),'sub_kept');
}
function tl_do_sub_reactivate(){
    $sub=tl_sub_for_action('sub_reactivate');
    if(!$sub)return;
    $org=tl_org();
    if(tl_meta($sub,'status')!=='canceled')return tl_fail('sub_reactivate','Only canceled subscriptions can be reactivated.');
    $max=tl_limit($org,'subs');
    if($max && tl_live_subs($org)>=$max)return tl_fail('sub_reactivate','Your Recurveil plan is at its live subscription limit. Upgrade to add more.');
    tl_set($sub,'status','active');
    delete_post_meta($sub->ID,'_tl_canceled_at');
    tl_history($sub,'Reactivated by '.wp_get_current_user()->display_name,get_current_user_id());
    tl_apply_mrr($sub);
    tl_alert($org,'new','Reactivated: '.tl_sub_label($sub),$sub->ID);
    tl_set($sub,'period_end',tl_today());
    tl_renew($sub);
    tl_done(tl_app_url('subscription',$sub->ID),'sub_reactivated');
}
function tl_do_sub_delete(){
    $sub=tl_get('sub',(int)tl_post('sub_id'));
    if(!$sub || !tl_can('invoice.void'))return tl_fail('sub_delete','You can\'t delete this subscription.');
    wp_delete_post($sub->ID,true);
    tl_done(tl_app_url('subscriptions'),'sub_deleted');
}
function tl_do_billing_run(){
    if(!tl_can('sub.manage'))return tl_fail('billing_run','Your role can\'t run billing.');
    $n=tl_billing_run(tl_org());
    tl_done(tl_app_url('subscriptions'),'billing_run',['n'=>$n]);
}

/* Invoices */
function tl_inv_for_action($action,$perm='sub.manage'){
    $inv=tl_get('invoice',(int)tl_post('inv_id'));
    if(!$inv || !tl_can($perm)){ tl_fail($action,'You can\'t change this invoice.'); return null; }
    return $inv;
}
function tl_do_invoice_paid(){
    $inv=tl_inv_for_action('invoice_paid');
    if(!$inv)return;
    if(!in_array(tl_meta($inv,'status'),['open','failed','uncollectible'],true))return tl_fail('invoice_paid','Only unpaid invoices can be marked paid.');
    $note=mb_substr(tl_post('paid_note'),0,120);
    tl_invoice_paid($inv,'manual',get_current_user_id());
    if($note)tl_history($inv,'Payment note: '.$note,get_current_user_id());
    tl_done(tl_app_url('invoice',$inv->ID),'inv_paid');
}
function tl_do_invoice_retry(){
    $inv=tl_inv_for_action('invoice_retry');
    if(!$inv)return;
    if(!in_array(tl_meta($inv,'status'),['open','failed'],true))return tl_fail('invoice_retry','Only unpaid invoices can be retried.');
    $r=tl_collect($inv,true);
    if($r===null)return tl_fail('invoice_retry','This customer has no card on file. Send them the pay link instead.');
    tl_history($inv,'Retried by '.wp_get_current_user()->display_name,get_current_user_id());
    tl_done(tl_app_url('invoice',$inv->ID),$r?'inv_retry_ok':'inv_retry_failed');
}
function tl_do_invoice_remind(){
    $inv=tl_inv_for_action('invoice_remind');
    if(!$inv)return;
    if(!in_array(tl_meta($inv,'status'),['open','failed','uncollectible'],true))return tl_fail('invoice_remind','This invoice is already settled.');
    tl_email_invoice($inv,tl_meta($inv,'status')==='open'?'new':'failed');
    if(str_ends_with((string)tl_meta((int)tl_meta($inv,'customer'),'email'),'.invalid'))tl_history($inv,'Reminder skipped: sample customer email',get_current_user_id());
    tl_done(tl_app_url('invoice',$inv->ID),'inv_reminded');
}
function tl_do_invoice_void(){
    $inv=tl_inv_for_action('invoice_void','invoice.void');
    if(!$inv)return;
    if(tl_meta($inv,'status')==='paid' || tl_meta($inv,'status')==='void')return tl_fail('invoice_void','Paid or already void invoices can\'t be voided.');
    tl_set($inv,'status','void');
    delete_post_meta($inv->ID,'_tl_next_retry');
    tl_history($inv,'Voided by '.wp_get_current_user()->display_name,get_current_user_id());
    $sub=tl_get('sub',(int)tl_meta($inv,'sub'));
    if($sub && tl_meta($sub,'status')==='past_due' && !tl_posts('invoice',tl_org(),['fields'=>'ids','numberposts'=>1,'meta_query'=>[['key'=>'_tl_sub','value'=>$sub->ID],['key'=>'_tl_status','value'=>'failed']]])){
        tl_set($sub,'status','active');
        tl_history($sub,'Back to active after '.tl_meta($inv,'number').' was voided');
    }
    tl_done(tl_app_url('invoice',$inv->ID),'inv_voided');
}
function tl_export_csv(){
    $org=tl_org();
    if(!$org || !tl_can('export') || !wp_verify_nonce(tl_query('k'),'tl_export')){ status_header(403); wp_die('You can\'t export invoices.','Export',['response'=>403]); }
    if(!tl_limit($org,'export')){ wp_safe_redirect(tl_app_url('invoices',0,['locked'=>'export'])); exit; }
    $rows=tl_posts('invoice',$org,['orderby'=>'ID','order'=>'ASC']);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.sanitize_file_name(tl_name($org)).'-invoices-'.tl_today().'.csv"');
    $out=fopen('php://output','w');
    fputcsv($out,['Invoice','Issued','Customer','Email','Description','Subtotal','Tax','Total','Status','Paid on'],',','"','');
    $safe=fn($v)=>is_string($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v; // stop spreadsheets running formulas
    foreach($rows as $inv){
        $cust=(int)tl_meta($inv,'customer');
        $lines=(array)tl_meta($inv,'lines');
        fputcsv($out,array_map($safe,[tl_meta($inv,'number'),tl_meta($inv,'issued'),tl_name($cust),tl_meta($cust,'email'),$lines[0]['label']??'',
            number_format((float)tl_meta($inv,'subtotal'),2,'.',''),number_format((float)tl_meta($inv,'tax'),2,'.',''),number_format((float)tl_meta($inv,'total'),2,'.',''),
            TL_INV_STATES[tl_meta($inv,'status')]??'',substr((string)tl_meta($inv,'paid_at'),0,10)]),',','"','');
    }
    fclose($out);
    exit;
}

/* The customer's hosted invoice page */
function tl_invoice_by_token($token){
    if(!preg_match('/^[A-Za-z0-9]{32}$/',(string)$token))return null;
    $q=get_posts(['post_type'=>'tl_invoice','post_status'=>'private','numberposts'=>1,'meta_key'=>'_tl_token','meta_value'=>$token]);
    return $q?$q[0]:null;
}
function tl_payable_invoice(){
    $inv=tl_invoice_by_token(get_query_var('tl_token'));
    return $inv && in_array(tl_meta($inv,'status'),['open','failed','uncollectible'],true)?$inv:null;
}
// A provider returns its own hosted checkout URL from tallyloop_pay_url; its webhook then calls tl_invoice_paid($inv,'link').
function tl_do_pay_now(){
    $inv=tl_payable_invoice();
    if(!$inv)return tl_fail('pay_now','This invoice is already settled.');
    $url=apply_filters('tallyloop_pay_url','',$inv);
    if($url){ wp_redirect($url); exit; }
    tl_set($inv,'attempts',(int)tl_meta($inv,'attempts')+1);
    tl_invoice_paid($inv,'link');
    wp_safe_redirect(add_query_arg('done','paid',tl_pay_link($inv)));
    exit;
}
function tl_do_pay_decline(){
    $inv=tl_payable_invoice();
    if(!$inv || apply_filters('tallyloop_pay_url','',$inv))return tl_fail('pay_decline','This invoice is already settled.');
    tl_set($inv,'attempts',max(1,(int)tl_meta($inv,'attempts')));
    tl_invoice_failed($inv,'The customer\'s card was declined on the pay page (test)');
    wp_safe_redirect(add_query_arg('done','declined',tl_pay_link($inv)));
    exit;
}

/* Automations */
function tl_do_automation_save(){
    $org=tl_org();
    if(!tl_can('automation.edit'))return tl_fail('automation_save','Your role can\'t change automations.');
    $days=array_map(fn($d)=>(int)tl_num($d,0,60),tl_post_list('retry_days'));
    $days=array_values(array_unique(array_filter($days)));
    sort($days);
    $meta=['final_action'=>tl_post('final_action')==='keep'?'keep':'cancel','trial_alert_days'=>(int)tl_num(tl_post('trial_alert_days'),1,14),
        'renewal_alert'=>tl_post('renewal_alert')==='1'?1:0];
    // Retry settings are locked on Seed; keep whatever was saved so they come back on upgrade.
    if(tl_limit($org,'dunning')){
        if(tl_post('auto_retry')==='1' && !$days)return tl_fail('automation_save','Add at least one retry day.');
        $meta+=['auto_retry'=>tl_post('auto_retry')==='1'?1:0,'auto_remind'=>tl_post('auto_remind')==='1'?1:0,'retry_days'=>array_slice($days,0,4)];
    }
    foreach($meta as $k=>$v)tl_set($org,$k,$v);
    tl_done(tl_app_url('automations'),'automations');
}

/* Team */
function tl_do_invite(){
    $org=tl_org();
    if(!tl_can('team.manage'))return tl_fail('invite','Your role can\'t invite people.');
    $email=sanitize_email(tl_post('invite_email'));
    $role=tl_post('invite_role');
    if(!is_email($email))return tl_fail('invite','Enter a valid email.');
    if(!isset(TL_ROLES[$role]) || ($role==='owner' && tl_role()!=='owner'))return tl_fail('invite','Choose a role you are allowed to give.');
    foreach(tl_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return tl_fail('invite','That person is already on the team.');
    foreach(tl_pending_invites($org) as $inv)if(strcasecmp($inv['email'],$email)===0)return tl_fail('invite','That person already has an invite.');
    if(tl_seats_used($org)>=tl_limit($org,'seats'))return tl_fail('invite',TL_PLANS[tl_plan($org)]['name'].' includes '.tl_limit($org,'seats').' team members. Upgrade your plan to add more people.');
    $token=wp_generate_password(24,false);
    $all=tl_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'date'=>current_time('mysql')];
    tl_set($org,'invites',$all);
    add_option('tl_invite_'.$token,$org,'',false);
    $link=tl_url('signup',['invite'=>$token]);
    if(!str_ends_with($email,'.invalid'))wp_mail($email,wp_get_current_user()->display_name.' invited you to '.tl_name($org).' on Recurveil',
        "You've been invited to join ".tl_name($org).' as '.TL_ROLES[$role][0].".\n\nAccept the invite here:\n".$link);
    tl_done(tl_app_url('team'),'invited');
}
function tl_do_invite_revoke(){
    $org=tl_org();
    $token=tl_post('invite');
    $all=tl_pending_invites($org);
    if(!tl_can('team.manage') || !isset($all[$token]))return tl_fail('invite_revoke','That invite no longer exists.');
    unset($all[$token]);
    tl_set($org,'invites',$all);
    delete_option('tl_invite_'.$token);
    tl_done(tl_app_url('team'),'revoked');
}
function tl_owner_count($org){ return count(array_filter(tl_members($org),fn($u)=>tl_role($u->ID)==='owner')); }
function tl_member_target(){
    $uid=(int)tl_post('member');
    if(!tl_can('team.manage') || !$uid || tl_org($uid)!==tl_org())return null;
    if(tl_role($uid)==='owner' && tl_role()!=='owner')return null; // Only an owner can change another owner.
    return $uid;
}
function tl_do_member_role(){
    $uid=tl_member_target();
    $role=tl_post('member_role');
    if(!$uid || !isset(TL_ROLES[$role]) || ($role==='owner' && tl_role()!=='owner'))return tl_fail('member_role','You can\'t give that role.');
    if(tl_role($uid)==='owner' && $role!=='owner' && tl_owner_count(tl_org())<2)return tl_fail('member_role','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'tl_role',$role);
    tl_done(tl_app_url('team'),'role');
}
function tl_do_member_remove(){
    $uid=tl_member_target();
    if(!$uid || $uid===get_current_user_id())return tl_fail('member_remove','You can\'t remove this person.');
    if(tl_role($uid)==='owner' && tl_owner_count(tl_org())<2)return tl_fail('member_remove','A workspace needs at least one owner.');
    delete_user_meta($uid,'tl_org');
    delete_user_meta($uid,'tl_role');
    tl_done(tl_app_url('team'),'removed');
}

/* Settings and the Recurveil plan */
function tl_do_settings_save(){
    $org=tl_org();
    if(!tl_can('settings.edit'))return tl_fail('settings_save','Your role can\'t change settings.');
    $company=mb_substr(tl_post('company'),0,80);
    $model=tl_post('model');
    if(mb_strlen($company)<2)return tl_fail('settings_save','Enter the company name.');
    if(!isset(TL_MODELS[$model]))return tl_fail('settings_save','Choose what you sell.');
    $prefix=preg_replace('/[^A-Za-z0-9-]/','',tl_post('prefix'))?:'INV-';
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($company)]);
    $meta=['model'=>$model,'website'=>esc_url_raw(tl_post('site_url')),'address'=>mb_substr(tl_post_text('address'),0,300),'tax'=>tl_num(tl_post('tax'),0,30),
        'net_days'=>(int)tl_num(tl_post('net_days'),1,60),'prefix'=>mb_substr($prefix,0,8)];
    if(tl_limit($org,'branding')){
        $color=tl_post('color');
        $meta['color']=preg_match('/^#[0-9A-Fa-f]{6}$/',$color)?$color:'#0E766B';
        $meta['footer']=mb_substr(tl_post_text('footer'),0,300);
    }
    foreach($meta as $k=>$v)tl_set($org,$k,$v);
    tl_done(tl_app_url('settings'),'settings');
}
function tl_do_plan_change(){
    $org=tl_org();
    if(!tl_can('billing.manage'))return tl_fail('plan_change','Only an owner can change the plan.');
    $plan=tl_post('tl_plan');$cycle=tl_post('cycle')==='year'?'year':'month';
    if(!isset(TL_PLANS[$plan]))return tl_fail('plan_change','Choose a plan.');
    if(tl_plan($org)===$plan && tl_meta($org,'status')!=='trialing')return tl_fail('plan_change','This is already your active plan.');
    $p=TL_PLANS[$plan];
    if(tl_seats_used($org)>$p['seats'])return tl_fail('plan_change',$p['name'].' allows '.$p['seats'].' team members. Remove people or invites first.');
    if($p['subs'] && tl_live_subs($org)>$p['subs'])return tl_fail('plan_change',$p['name'].' allows '.number_format($p['subs']).' live subscriptions and you have '.number_format(tl_live_subs($org)).'.');
    if($p['plans'] && count(tl_posts('plan',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_active','value'=>1]]]))>$p['plans'])return tl_fail('plan_change',$p['name'].' allows '.$p['plans'].' active plans. Archive some first.');
    $url=tl_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    tl_alert($org,'billing','Recurveil plan changed to '.$p['name'].($plan!=='seed'?', billed '.($cycle==='year'?'yearly':'monthly'):'').' by '.wp_get_current_user()->display_name);
    tl_done(tl_app_url('billing'),'plan');
}
function tl_do_plan_cancel(){
    $org=tl_org();
    if(!tl_can('billing.manage') || tl_plan($org)==='seed')return tl_fail('plan_cancel','There is no paid plan to cancel.');
    $end=tl_meta($org,'status')==='trialing'?tl_meta($org,'trial_ends'):tl_meta($org,'period_end');
    tl_set($org,'cancel_at',$end?:tl_today());
    tl_alert($org,'billing','Recurveil plan set to cancel on '.tl_date_label($end,'M j, Y').' by '.wp_get_current_user()->display_name);
    tl_done(tl_app_url('billing'),'cancelled');
}
function tl_do_plan_resume(){
    $org=tl_org();
    if(!tl_can('billing.manage'))return tl_fail('plan_resume','Only an owner can change the plan.');
    delete_post_meta($org,'_tl_cancel_at');
    tl_done(tl_app_url('billing'),'resumed');
}
function tl_do_alerts_read(){
    $ids=tl_posts('alert',tl_org(),['fields'=>'ids','numberposts'=>1]);
    if($ids)update_user_meta(get_current_user_id(),'tl_seen_alert',max($ids));
    tl_done(tl_app_url('alerts'),'read');
}

/* Demo bookings from the marketing site */
function tl_do_demo_book(){
    if(tl_post('website')!=='')return tl_fail('demo_book','Booking could not be completed.');
    $date=tl_post('demo_date');$time=tl_post('demo_time');
    $name=tl_post('your_name');$email=sanitize_email(tl_post('work_email'));
    if(!tl_demo_ok($date,$time))return tl_fail('demo_book','Pick a day and time from the calendar.');
    if(mb_strlen($name)<2)return tl_fail('demo_book','Enter your name.');
    if(!is_email($email))return tl_fail('demo_book','Enter a valid work email.');
    $key=tl_demo_key($date,$time);
    if(!add_option($key,-1,'',false))return tl_fail('demo_book','Someone just booked that time. Pick another slot.');
    $id=tl_insert('demo',0,$name.', '.$date.' '.$time,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>mb_substr(tl_post('company'),0,80),
        'stage'=>isset(TL_STAGES[tl_post('stage')])?tl_post('stage'):'','note'=>mb_substr(tl_post_text('demo_note'),0,600)]);
    update_option($key,$id,false);
    $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    if(!str_ends_with($email,'.invalid'))wp_mail($email,'Your Recurveil demo is booked',"Hi $name,\n\nYour 30-minute Recurveil walkthrough is booked for ".$when->format('l, F j \a\t g:i a T').".\nBring your plan list and we'll set up your first renewal together.");
    $admin=get_option('admin_email');
    if($admin && !str_ends_with($admin,'.invalid'))wp_mail($admin,'New demo booking',"$name ($email) booked ".$when->format('D M j g:i a').'.');
    tl_done(tl_url('book-a-demo',['when'=>$date.' '.$time]),'booked');
}
