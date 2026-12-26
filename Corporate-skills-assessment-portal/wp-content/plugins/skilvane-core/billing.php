<?php
defined('ABSPATH')||exit;
function sv_live(){
 return defined('SKILVANE_STRIPE_KEY') && preg_match('/^(sk|rk)_live_/',SKILVANE_STRIPE_KEY);
}
function sv_paid_key(){
 return sv_live()?'_sv_paid':'_sv_test_paid';
}
function sv_stripe($path='', $body=[]){
 if(!defined('SKILVANE_STRIPE_KEY')||!SKILVANE_STRIPE_KEY)return [];
 $response=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.$path,[
  'headers'=>['Authorization'=>'Bearer '.SKILVANE_STRIPE_KEY],
  'method'=>$body?'POST':'GET','timeout'=>18,'body'=>$body?:null
 ]);
 return wp_remote_retrieve_response_code($response)===200?json_decode(wp_remote_retrieve_body($response),true):[];
}
function sv_checkout(){
 $uid=get_current_user_id();
 $session=sv_stripe('',[
  'mode'=>'payment','client_reference_id'=>(string)$uid,'customer_email'=>wp_get_current_user()->user_email,
  'success_url'=>sv_url('pricing').(str_contains(sv_url('pricing'),'?')?'&':'?').'sv_session={CHECKOUT_SESSION_ID}',
  'cancel_url'=>sv_url('pricing',['msg'=>'cancel']),
  'line_items[0][price_data][currency]'=>'usd','line_items[0][price_data][unit_amount]'=>2900,
  'line_items[0][price_data][product_data][name]'=>'Skilvane Pro','line_items[0][quantity]'=>1,
 ]);
 if(empty($session['id'])||!str_starts_with($session['url']??'','https://checkout.stripe.com/'))sv_go('pricing',['msg'=>'checkout']);
 add_user_meta($uid,'_sv_session',$session['id']);
 foreach([5,60,1440,4320] as $minutes){
  wp_schedule_single_event(time()+$minutes*MINUTE_IN_SECONDS,'sv_reconcile',[$uid,$session['id']]);
 }
 wp_redirect($session['url'],303);exit;
}
function sv_verify(){
 $uid=get_current_user_id();
 $id=sanitize_text_field($_GET['sv_session']);
 sv_go('pricing',['msg'=>sv_reconcile($uid,$id)?'paid':'pending']);
}
add_action('sv_reconcile','sv_reconcile',10,2);
function sv_reconcile($uid,$id){
 if(get_user_meta($uid,sv_paid_key(),true)===$id)return true;
 if(!$id || !in_array($id,get_user_meta($uid,'_sv_session'),true))return false;
 $r=sv_stripe('/'.rawurlencode($id));
 if(($r['payment_status']??'')!=='paid'||$r['id']!==$id||$r['livemode']!==sv_live()
   ||$r['client_reference_id']!==(string)$uid||$r['amount_total']!==2900||$r['currency']!=='usd')return false;
 update_user_meta($uid,sv_paid_key(),$id);
 delete_user_meta($uid,'_sv_session',$id);
 return true;
}
