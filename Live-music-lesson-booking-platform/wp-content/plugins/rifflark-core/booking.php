<?php
defined('ABSPATH') || exit;

function rl_stripe(){
    return defined('RIFFLARK_STRIPE_KEY') && RIFFLARK_STRIPE_KEY;
}
function rl_tutor($d){
    return $d['owner']?'user-'.absint($d['owner']):substr(sanitize_title($d['teacher']),0,64);
}
function rl_slots($course){
    global $wpdb;
    $table=rl_table();
    $d=rl_data($course);
    $busy=$wpdb->get_col($wpdb->prepare("SELECT starts FROM $table WHERE starts>%d AND (tutor=%s OR learner=%d)",time(),rl_tutor($d),get_current_user_id()));
    $days=rl_numbers($d['days'],1,7);
    $hours=rl_numbers($d['hours'],0,23);
    $now=current_datetime();
    $slots=[];
    for($i=0;$i<14;$i++){
        $day=$now->modify("+$i days");
        if(!in_array($day->format('N'),$days)) continue;
        foreach($hours as $hour){
            $ts=$day->setTime($hour,0)->getTimestamp();
            if($ts>time()+HOUR_IN_SECONDS && !in_array($ts,$busy)) $slots[]=$ts;
        }
    }
    return $slots;
}
function rl_reserve($course,$ts,$rate){
    global $wpdb;
    $d=rl_data($course);
    if($rate!=$d['rate'] || !in_array($ts,rl_slots($course),true)) return false;
    $table=rl_table();
    // Both a teacher and a student may have only one reservation at a given hour.
    $old=$wpdb->suppress_errors();
    $ok=$wpdb->insert($table,['course'=>$course,'starts'=>$ts,'learner'=>get_current_user_id(),'tutor'=>rl_tutor($d),'price'=>$rate,'state'=>rl_stripe()?'pending':'reserved']);
    $wpdb->suppress_errors($old);
    if(!$ok) return false;
    $id=$wpdb->insert_id;
    if(!rl_stripe()) return true;
    $params=[
        'mode'=>'payment','payment_method_types'=>['card'],'expires_at'=>time()+2100,
        'customer_email'=>wp_get_current_user()->user_email,'client_reference_id'=>(string)$id,
        'success_url'=>add_query_arg('return_id',$id,rl_url('studio')),
        'cancel_url'=>rl_url('studio'),
        'line_items'=>[['quantity'=>1,'price_data'=>['currency'=>'usd','unit_amount'=>$rate*100,
            'product_data'=>['name'=>get_the_title($course).' · '.wp_date('M j, H:i T',$ts)]]]]
    ];
    $result=rl_stripe_request('', $params);
    if(empty($result['id']) || empty($result['url'])){
        $wpdb->delete($table,['id'=>$id,'state'=>'pending']);
        rl_go('book',['course'=>$course,'notice'=>'payment']);
    }
    $wpdb->update($table,['checkout'=>$result['id']],['id'=>$id]);
    wp_schedule_single_event(time()+2150,'rl_check_payment',[$id]);
    wp_redirect(esc_url_raw($result['url']),303);
    exit;
}
function rl_stripe_request($session,$params=[]){
    if(!rl_stripe()) return [];
    $request=['headers'=>['Authorization'=>'Bearer '.RIFFLARK_STRIPE_KEY],'timeout'=>15,'redirection'=>0];
    if($params){
        $request['method']='POST';
        $request['body']=http_build_query($params);
        $request['headers']['Content-Type']='application/x-www-form-urlencoded';
    }
    $res=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.($session?'/'.rawurlencode($session):''),$request);
    return wp_remote_retrieve_response_code($res)===200 ? json_decode(wp_remote_retrieve_body($res),true) : [];
}
function rl_check_payment($id){
    global $wpdb;
    $table=rl_table();
    $b=$wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d AND state='pending'",$id));
    if(!$b || !$b->checkout) return;
    $s=rl_stripe_request($b->checkout);
    if(($s['status']??'')==='expired'){
        $wpdb->delete($table,['id'=>$id,'state'=>'pending']);
    }elseif(($s['payment_status']??'')==='paid' && $s['client_reference_id']==$id && $s['currency']==='usd' && $s['amount_total']==$b->price*100){
        $wpdb->update($table,['state'=>'paid'],['id'=>$id,'state'=>'pending']);
    }else{
        if(!wp_next_scheduled('rl_check_payment',[$id])) wp_schedule_single_event(time()+300,'rl_check_payment',[$id]);
        return $s['url']??'';
    }
}
add_action('rl_check_payment','rl_check_payment');
function rl_bookings(){
    global $wpdb;
    $table=rl_table();
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE learner=%d ORDER BY starts ASC",get_current_user_id()));
}
