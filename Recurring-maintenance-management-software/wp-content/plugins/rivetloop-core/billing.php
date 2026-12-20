<?php
defined('ABSPATH') || exit;

function rl_plans() {
    return [
        'starter'=>['label'=>'Starter','price'=>0,'seats'=>3,'jobs'=>10,'description'=>'For a small crew getting organized.'],
        'team'=>['label'=>'Team','price'=>29,'seats'=>12,'jobs'=>150,'description'=>'For teams managing multiple sites.'],
        'business'=>['label'=>'Business','price'=>79,'seats'=>40,'jobs'=>1000,'description'=>'For busy operations across locations.'],
    ];
}
function rl_plan($org) {
    $key = get_user_meta($org,'rl_plan',true) ?: 'starter';
    return ['key'=>$key]+rl_plans()[$key];
}
function rl_stripe_ready() {
    return defined('RL_STRIPE_SECRET') && RL_STRIPE_SECRET && defined('RL_STRIPE_WEBHOOK') && RL_STRIPE_WEBHOOK &&
        defined('RL_PRICE_TEAM') && RL_PRICE_TEAM && defined('RL_PRICE_BUSINESS') && RL_PRICE_BUSINESS;
}
function rl_stripe($path,$params=[],$key='') {
    $headers = ['Authorization'=>'Bearer '.RL_STRIPE_SECRET];
    if ($key) $headers['Idempotency-Key']=$key;
    $response = wp_remote_request('https://api.stripe.com/v1/'.$path,[
        'method'=>$params?'POST':'GET','headers'=>$headers,'timeout'=>15,'body'=>$params?:null
    ]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response)!==200) return false;
    return json_decode(wp_remote_retrieve_body($response),true);
}
// Read Stripe's current state even when events arrive out of order.
function rl_sync($org,$customer) {
    $list = rl_stripe('subscriptions?customer='.rawurlencode($customer).'&status=all');
    if (!isset($list['data'])) return false;
    $plan = 'starter';
    $prices = [RL_PRICE_TEAM=>'team',RL_PRICE_BUSINESS=>'business'];
    foreach ($list['data'] as $sub) {
        $id = $sub['items']['data'][0]['price']['id']??'';
        if (isset($prices[$id]) && in_array($sub['status'],['active','trialing','past_due'],true)) {
            $plan = $prices[$id];
            break;
        }
    }
    update_user_meta($org,'rl_plan',$plan);
    return true;
}
function rl_billing($op) {
    $back = rl_app('billing');
    $org = rl_org();
    $key = rl_post('plan');
    if (!rl_stripe_ready()) rl_go($back,'offline');
    $customer = get_user_meta($org,'rl_customer',true);
    if (!$customer) {
        $new = rl_stripe('customers',['email'=>wp_get_current_user()->user_email,'name'=>get_user_meta($org,'rl_name',true)],'rl-'.md5(home_url()).'-'.$org);
        if (empty($new['id'])) rl_go($back,'stripe');
        $customer = $new['id'];
        update_user_meta($org,'rl_customer',$customer);
    }
    if (!rl_sync($org,$customer)) rl_go($back,'stripe');
    if ($op==='portal' || rl_plan($org)['key']!=='starter') {
        $session = rl_stripe('billing_portal/sessions',['customer'=>$customer,'return_url'=>$back]);
    } else {
        if (!in_array($key,['team','business'],true)) rl_go($back,'invalid');
        $session = rl_stripe('checkout/sessions',[
            'customer'=>$customer,'mode'=>'subscription','success_url'=>add_query_arg('return','1',$back),
            'cancel_url'=>$back,'line_items[0][price]'=>$key==='team'?RL_PRICE_TEAM:RL_PRICE_BUSINESS,
            'line_items[0][quantity]'=>1
        ],'checkout-'.$customer.'-'.$key.'-'.floor(time()/300));
    }
    if (empty($session['url']) || !in_array(wp_parse_url($session['url'],PHP_URL_HOST),['checkout.stripe.com','billing.stripe.com'],true)) rl_go($back,'stripe');
    wp_redirect($session['url'],303);
    exit;
}
add_action('rest_api_init',function(){
    register_rest_route('rivetloop/v1','/stripe',[
        'methods'=>'POST','permission_callback'=>'__return_true',
        'callback'=>function($request) {
            if (!rl_stripe_ready()) return new WP_REST_Response(null,503);
            $fields = [];
            foreach (explode(',',$request->get_header('stripe-signature')??'') as $pair) {
                $part = explode('=',trim($pair),2);
                if (count($part)===2) $fields[$part[0]][]=$part[1];
            }
            $timestamp=(int)($fields['t'][0]??0);
            $mac=hash_hmac('sha256',$timestamp.'.'.$request->get_body(),RL_STRIPE_WEBHOOK);
            $valid=false;
            foreach ($fields['v1']??[] as $signature) if (hash_equals($mac,$signature)) $valid=true;
            if (!$valid || abs(time()-$timestamp)>300) return new WP_REST_Response(null,400);
            $event = json_decode($request->get_body(),true);
            $customer = $event['data']['object']['customer']??'';
            if ($customer && str_starts_with($event['type'],'customer.subscription.')) {
                $users = get_users(['meta_key'=>'rl_customer','meta_value'=>$customer,'fields'=>'ID']);
                foreach ($users as $org) if (!rl_sync($org,$customer)) return new WP_REST_Response(null,503);
            }
            return ['received'=>true];
        }
    ]);
});
