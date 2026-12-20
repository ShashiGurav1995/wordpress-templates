<?php
defined('ABSPATH') || exit;

function rf_stripe_enabled() {
    return defined('RF_STRIPE_SECRET') && defined('RF_STRIPE_WEBHOOK') && defined('RF_PRICE_TEAM') && defined('RF_PRICE_BUSINESS')
        && RF_STRIPE_SECRET && RF_STRIPE_WEBHOOK && RF_PRICE_TEAM && RF_PRICE_BUSINESS;
}
function rf_stripe($endpoint, $body=null, $key='') {
    $headers=['Authorization'=>'Bearer '.RF_STRIPE_SECRET];
    if ($key) $headers['Idempotency-Key']=$key;
    $response=wp_remote_request('https://api.stripe.com/v1/'.$endpoint,[
        'method'=>$body===null?'GET':'POST', 'headers'=>$headers,'body'=>$body,'timeout'=>15,'redirection'=>0,
    ]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response)!==200) rf_fail('Unable to connect to Stripe. Try again later.');
    return json_decode(wp_remote_retrieve_body($response),true);
}
function rf_billing($wid) {
    if (rf_role()!=='Owner') rf_fail();
    rf_lock($wid);
    $plan=rf_value('plan');
    if (!isset(RF_PLANS[$plan])) rf_fail('Select a plan.');
    if (!rf_stripe_enabled()) {
        if (count(rf_team($wid))>RF_PLANS[$plan][2]) rf_fail('This plan is too small for your current team.');
        update_option('rf_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Preview'],false);
        rf_go('workspace',['tab'=>'billing','notice'=>'preview']);
    }
    $url=rf_url('workspace',['tab'=>'billing']);
    $customer=get_option('rf_customer_'.$wid);
    if (!$customer) {
        $record=rf_stripe('customers',['email'=>wp_get_current_user()->user_email,'metadata'=>['workspace'=>$wid]],'rf-'.md5(home_url()).'-'.$wid);
        $customer=$record['id'];
        update_option('rf_customer_'.$wid,$customer,false);
        update_option('rf_owner_'.$customer,$wid,false);
    }
    if ($plan==='starter' || rf_plan($wid)['status']==='Stripe') {
        $session=rf_stripe('billing_portal/sessions',['customer'=>$customer,'return_url'=>$url]);
    } else {
        $session=rf_stripe('checkout/sessions',[
            'mode'=>'subscription','customer'=>$customer,'line_items'=>[['price'=>$plan==='team'?RF_PRICE_TEAM:RF_PRICE_BUSINESS,'quantity'=>1]],
            'success_url'=>add_query_arg('notice','checkout',$url),'cancel_url'=>$url,
        ],'rf-checkout-'.$customer.'-'.$plan.'-'.floor(time()/900));
    }
    if (!in_array(wp_parse_url($session['url'],PHP_URL_HOST),['checkout.stripe.com','billing.stripe.com'],true)) rf_fail('Unexpected billing link.');
    wp_redirect($session['url'],303);
    exit;
}

// Re-read current subscriptions so a delayed delivery cannot restore an old plan.
function rf_webhook(WP_REST_Request $request) {
    if (!rf_stripe_enabled()) return new WP_REST_Response(null,404);
    $raw=$request->get_body();
    $signature=$request->get_header('stripe-signature');
    preg_match('/(?:^|,)t=(\d+)/',$signature,$time);
    preg_match_all('/(?:^|,)v1=([a-f0-9]+)/',$signature,$signatures);
    $valid=false;
    if (isset($time[1]) && abs(time()-$time[1])<=300) {
        $expected=hash_hmac('sha256',$time[1].'.'.$raw,RF_STRIPE_WEBHOOK);
        foreach ($signatures[1] as $sig) if (hash_equals($expected,$sig)) $valid=true;
    }
    if (!$valid) return new WP_REST_Response(null,400);
    $event=json_decode($raw,true);
    $customer=$event['data']['object']['customer']??'';
    $wid=(int)get_option('rf_owner_'.$customer);
    if (!$wid || !str_starts_with($event['type'],'customer.subscription.')) return ['received'=>true];
    try {
        rf_lock($wid);
        $subs=rf_stripe('subscriptions?customer='.rawurlencode($customer).'&status=all&limit=100');
        $plan='starter';
        foreach ($subs['data'] as $sub) {
            if (!in_array($sub['status'],['active','trialing'],true)) continue;
            $price=$sub['items']['data'][0]['price']['id']??'';
            if ($price===RF_PRICE_BUSINESS) { $plan='business'; break; }
            if ($price===RF_PRICE_TEAM) $plan='team';
        }
        update_option('rf_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Stripe'],false);
    } catch (RuntimeException $e) {
        return new WP_REST_Response(null,503);
    }
    return ['received'=>true];
}
add_action('rest_api_init',function(){
    register_rest_route('routefinch/v1','/stripe',['methods'=>'POST','callback'=>'rf_webhook','permission_callback'=>'__return_true']);
});
