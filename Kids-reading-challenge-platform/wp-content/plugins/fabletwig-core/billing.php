<?php
defined('ABSPATH')||exit;
function ftw_live(){
 return defined('FABLETWIG_STRIPE_KEY') && preg_match('/^(sk|rk)_live_/',FABLETWIG_STRIPE_KEY);
}
function ftw_paid_key(){
 return ftw_live()?'_ftw_paid':'_ftw_test_paid';
}
function ftw_stripe($path='', $body=[]){
 if(!defined('FABLETWIG_STRIPE_KEY')||!FABLETWIG_STRIPE_KEY)return [];
 $response=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.$path,[
  'headers'=>['Authorization'=>'Bearer '.FABLETWIG_STRIPE_KEY],
  'method'=>$body?'POST':'GET','timeout'=>18,'body'=>$body?:null
 ]);
 return wp_remote_retrieve_response_code($response)===200?json_decode(wp_remote_retrieve_body($response),true):[];
}
function ftw_checkout(){
 $uid=get_current_user_id();
 $session=ftw_stripe('',[
  'mode'=>'payment','client_reference_id'=>(string)$uid,'customer_email'=>wp_get_current_user()->user_email,
  'success_url'=>ftw_url('pricing').(str_contains(ftw_url('pricing'),'?')?'&':'?').'ftw_session={CHECKOUT_SESSION_ID}',
  'cancel_url'=>ftw_url('pricing',['msg'=>'cancel']),
  'line_items[0][price_data][currency]'=>'usd','line_items[0][price_data][unit_amount]'=>1200,
  'line_items[0][price_data][product_data][name]'=>'Fabletwig Plus','line_items[0][quantity]'=>1,
 ]);
 if(empty($session['id'])||!str_starts_with($session['url']??'','https://checkout.stripe.com/'))ftw_go('pricing',['msg'=>'checkout']);
 add_user_meta($uid,'_ftw_session',$session['id']);
 foreach([5,60,1440,4320] as $minutes){
  wp_schedule_single_event(time()+$minutes*MINUTE_IN_SECONDS,'ftw_reconcile',[$uid,$session['id']]);
 }
 wp_redirect($session['url'],303);exit;
}
function ftw_verify(){
 $uid=get_current_user_id();
 $id=sanitize_text_field($_GET['ftw_session']);
 ftw_go('pricing',['msg'=>ftw_reconcile($uid,$id)?'paid':'pending']);
}
add_action('ftw_reconcile','ftw_reconcile',10,2);
function ftw_reconcile($uid,$id){
 if(get_user_meta($uid,ftw_paid_key(),true)===$id)return true;
 if(!$id || !in_array($id,get_user_meta($uid,'_ftw_session'),true))return false;
 $r=ftw_stripe('/'.rawurlencode($id));
 if(($r['payment_status']??'')!=='paid'||$r['id']!==$id||$r['livemode']!==ftw_live()
   ||$r['client_reference_id']!==(string)$uid||$r['amount_total']!==1200||$r['currency']!=='usd')return false;
 update_user_meta($uid,ftw_paid_key(),$id);
 delete_user_meta($uid,'_ftw_session',$id);
 return true;
}
