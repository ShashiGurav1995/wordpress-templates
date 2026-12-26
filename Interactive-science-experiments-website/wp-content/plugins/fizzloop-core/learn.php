<?php
defined('ABSPATH') || exit;
function fz_input($key,$default=''){
    $v=$_POST[$key]??$_GET[$key]??$default;
    return is_string($v)?sanitize_text_field(wp_unslash($v)):'';
}
function fz_go($slug,$args=[]){
    wp_safe_redirect(fz_url($slug,$args),303);
    exit;
}
function fz_has($id,$flag){
    return get_current_user_id() && get_user_meta(get_current_user_id(),'_fz_'.$flag.'_'.absint($id),true);
}
function fz_grade(){
    check_ajax_referer('fz_learn','nonce');
    $p=fz_get(fz_input('lab'));
    if(!$p) wp_send_json_error('This lab is unavailable.',404);
    $uid=get_current_user_id();
    $op=fz_input('op');
    if($op==='save'){
        if(!$uid) wp_send_json_error('Please log in to save a lab.',401);
        $key='_fz_saved_'.$p->ID;
        $save=fz_input('value')==='1';
        if($save) update_user_meta($uid,$key,1);
        else delete_user_meta($uid,$key);
        wp_send_json_success(['saved'=>$save]);
    }
    if(!in_array($op,['quiz','challenge'],true)) wp_send_json_error('Unknown exercise.',400);
    $d=fz_data($p->ID);
    $plus=$op==='challenge';
    if($plus && !fz_plus()) wp_send_json_error('This challenge needs Plus access.',403);
    $k=$plus?'plus_':'';
    $answer=fz_input('answer');
    $correct=in_array($answer,['a','b','c'],true) && $d[$k.'correct']===$answer;
    if($uid){
        update_user_meta($uid,'_fz_tried_'.$p->ID,1);
        if($correct) update_user_meta($uid,'_fz_'.$op.'_'.$p->ID,time());
    }
    wp_send_json_success(['correct'=>$correct,'message'=>$correct?($uid?'Correct! Progress saved.':'Correct! Log in to record future results.'):'Try again. '.$d[$k.'hint']]);
}
add_action('wp_ajax_fz_learn','fz_grade');
add_action('wp_ajax_nopriv_fz_learn','fz_grade');
function fz_next(){
    $lab=fz_get(fz_input('lab'));
    if($lab) return ['lab'=>$lab->ID];
    return fz_input('from')==='pricing'?['from'=>'pricing']:[];
}
add_action('template_redirect',function(){
    $op=fz_input('fz_action');
    if(!$op || $_SERVER['REQUEST_METHOD']!=='POST') return;
    check_admin_referer('fz_'.$op);
    if($op==='upgrade'){
        if(!is_user_logged_in()) fz_go('login',['from'=>'pricing']);
        fz_checkout();
        exit;
    }
    if(!in_array($op,['login','join'],true)) return;
    if(is_user_logged_in()) fz_go('dashboard');
    $next=fz_next();
    $email=sanitize_email(fz_input('email'));
    $password=isset($_POST['password']) && is_string($_POST['password'])?wp_unslash($_POST['password']):'';
    if($op==='join'){
        $name=fz_input('display');
        if(!$name || !is_email($email) || strlen($password)<10) fz_go('join',$next+['error'=>'invalid']);
        $id=wp_insert_user(['user_login'=>'student_'.wp_generate_password(16,false),'user_email'=>$email,'display_name'=>$name,'user_pass'=>$password,'role'=>'subscriber']);
        if(is_wp_error($id)) fz_go('join',$next+['error'=>'exists']);
    }
    $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
    if(is_wp_error($user)) fz_go('login',$next+['error'=>'credentials']);
    if(isset($next['lab'])){
        wp_safe_redirect(get_permalink($next['lab']),303);
        exit;
    }
    fz_go(isset($next['from'])?'pricing':'dashboard');
});
