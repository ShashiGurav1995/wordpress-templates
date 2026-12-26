<?php
defined('ABSPATH') || exit;

function vale_plans(){
    return [
        'free'=>['name'=>'Free','month'=>0,'year'=>0,'seats'=>3,'description'=>'For a business starting its first shared inbox.'],
        'team'=>['name'=>'Team','month'=>29,'year'=>24,'seats'=>10,'description'=>'For a growing team sharing reply duties.'],
        'business'=>['name'=>'Business','month'=>69,'year'=>57,'seats'=>30,'description'=>'For larger teams with multiple managers.']
    ];
}
function vale_prices(){
    return defined('REPLYVALE_PRICES') && is_array(REPLYVALE_PRICES)?REPLYVALE_PRICES:[];
}
function vale_stripe_ready(){
    return defined('REPLYVALE_STRIPE_KEY') && REPLYVALE_STRIPE_KEY && defined('REPLYVALE_WEBHOOK_SECRET') && REPLYVALE_WEBHOOK_SECRET && vale_prices();
}
function vale_stripe($path,$data=null,$idempotency=''){
    $headers=['Authorization'=>'Bearer '.REPLYVALE_STRIPE_KEY];
    if($idempotency) $headers['Idempotency-Key']=$idempotency;
    $args=['method'=>$data===null?'GET':'POST','headers'=>$headers,'timeout'=>15,'redirection'=>0];
    if($data!==null) $args['body']=$data;
    $response=wp_remote_request('https://api.stripe.com/v1/'.$path,$args);
    if(is_wp_error($response) || wp_remote_retrieve_response_code($response)!==200) vale_error('Billing is unavailable right now. Please try again later.');
    return json_decode(wp_remote_retrieve_body($response),true);
}
function vale_checkout($org){
    global $wpdb;
    $plan=vale_text('plan');$period=vale_text('period');
    $key=$plan.'_'.$period;
    $back=home_url('/workspace/?tab=billing');
    if(vale_stripe_ready() && $org->customer){
        $session=vale_stripe('billing_portal/sessions',['customer'=>$org->customer,'return_url'=>$back]);
    }else{
        if(!in_array($plan,['team','business'],true) || !in_array($period,['month','year'],true)) vale_error('Select a paid plan.');
        if(count(vale_team($org->id))>vale_plans()[$plan]['seats']) vale_error('Remove extra members before changing plans.');
        if(!vale_stripe_ready()){
            vale_limit('plan',10);
            if(!vale_request('Plan request · '.$org->name,'Workspace #'.$org->id."\nPlan: $key\nOwner: ".wp_get_current_user()->user_email)) vale_error('Could not save your request.');
            vale_redirect('billing',['notice'=>'requested']);
        }
        $price=vale_prices()[$key]??'';
        if(!$price) vale_error('This billing interval is unavailable.');
        // Keep a single open checkout per workspace, including retries.
        $table=vale_table('orgs');
        if($org->checkout && $org->checkout_until>time()){
            $session=vale_stripe('checkout/sessions/'.rawurlencode($org->checkout));
            if(($session['status']??'')!=='open') vale_error('Payment confirmation is pending. Refresh in a moment.');
            if(($session['metadata']['offer']??'')!==$key) vale_error('There is an open checkout for another plan. Retry that plan or wait 31 minutes for it to expire.');
        }else{
            if(!$wpdb->query($wpdb->prepare("UPDATE $table SET checkout_until=%d,checkout='' WHERE id=%d AND checkout_until<=%d AND customer=''",time()+30,$org->id,time()))) vale_error('A checkout is already being prepared.');
            $session=vale_stripe('checkout/sessions',[
                'mode'=>'subscription','customer_email'=>wp_get_current_user()->user_email,
                'line_items[0][price]'=>$price,'line_items[0][quantity]'=>1,'expires_at'=>time()+1860,
                'metadata[offer]'=>$key,'subscription_data[metadata][workspace]'=>$org->id,
                'success_url'=>$back.'&notice=pending','cancel_url'=>$back
            ],wp_generate_uuid4());
            $wpdb->update($table,['checkout'=>$session['id'],'checkout_until'=>$session['expires_at']],['id'=>$org->id]);
        }
    }
    if(!isset($session['url']) || !preg_match('~^https://(checkout|billing)\.stripe\.com/~',$session['url'])) vale_error('Unable to open Stripe.');
    wp_redirect($session['url'],303);exit;
}
add_action('rest_api_init',function(){
    register_rest_route('replyvale/v1','/billing',[
        'methods'=>'POST','permission_callback'=>'__return_true','callback'=>'vale_webhook'
    ]);
});
function vale_webhook(WP_REST_Request $request){
    global $wpdb;
    if(!vale_stripe_ready()) return new WP_Error('disabled','Payments disabled',['status'=>503]);
    $payload=$request->get_body();
    $header=$request->get_header('stripe-signature');
    preg_match('/(?:^|,)t=(\d+)/',$header,$time);
    preg_match_all('/(?:^|,)v1=([0-9a-f]{64})/',$header,$signatures);
    $valid=false;
    if(isset($time[1]) && abs(time()-(int)$time[1])<=300){
        $expected=hash_hmac('sha256',$time[1].'.'.$payload,REPLYVALE_WEBHOOK_SECRET);
        foreach($signatures[1] as $signature) if(hash_equals($expected,$signature)) $valid=true;
    }
    if(!$valid) return new WP_Error('signature','Invalid signature',['status'=>400]);
    $event=json_decode($payload,true);
    if(!in_array($event['type']??'',['customer.subscription.created','customer.subscription.updated','customer.subscription.deleted'],true)) return ['ignored'=>true];
    // Retrieve the latest subscription to tolerate out-of-order delivery.
    try {
        $sub=vale_stripe('subscriptions/'.rawurlencode($event['data']['object']['id']));
    } catch(RuntimeException $e){return new WP_Error('retry','Retry later',['status'=>503]);}
    $org=vale_org((int)($sub['metadata']['workspace']??0));
    if(!$org || ($org->subscription && $org->subscription!==$sub['id'])) return ['ignored'=>true];
    $offer=array_search($sub['items']['data'][0]['price']['id']??'',vale_prices(),true);
    if(!$offer) return ['ignored'=>true];
    [$plan,$period]=explode('_',$offer);
    $active=in_array($sub['status'],['active','trialing'],true);
    $closed=in_array($sub['status'],['canceled','incomplete_expired'],true);
    $data=['plan'=>$active?$plan:'free','period'=>$period,'customer'=>$closed?'':$sub['customer'],
        'subscription'=>$closed?'':$sub['id'],'billing_status'=>$sub['status'],'checkout'=>'','checkout_until'=>0];
    if(false===$wpdb->update(vale_table('orgs'),$data,['id'=>$org->id])) return new WP_Error('retry','Retry later',['status'=>503]);
    return ['received'=>true];
}
