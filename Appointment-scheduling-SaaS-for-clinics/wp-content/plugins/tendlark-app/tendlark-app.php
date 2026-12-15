<?php
/**
 * Plugin Name: Tendlark App
 * Description: Appointment scheduling for clinics: sign-up and login, clinic workspaces, role permissions, a dashboard and calendar, appointment, patient, service and team management, alerts, online booking pages and a billing-ready plan structure.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Tendlark
 * License: GPL-2.0-or-later
 * Text Domain: tendlark
 */
defined('ABSPATH') || exit;

const TL_VERSION='1.0.0';
const TL_TRIAL_DAYS=14;
const TL_BLOCK=900; // Slots and locks use a 15-minute grid.

// Plans. seats = people who take appointments; bookings = appointments a month (0 = unlimited); staff = logins that don't take appointments.
const TL_PLANS=[
    'starter'=>['label'=>'Starter','month'=>29,'seats'=>1,'bookings'=>200,'staff'=>2,'export'=>false,'approval'=>false,
        'blurb'=>'For a solo practitioner replacing the paper diary.',
        'points'=>['1 practitioner calendar','2 front-desk or admin logins','200 appointments a month','Online booking page and email reminders','Dashboard, alerts and patient list']],
    'clinic'=>['label'=>'Clinic','month'=>79,'seats'=>5,'bookings'=>0,'staff'=>5,'export'=>true,'approval'=>true,
        'blurb'=>'For a small clinic with a shared front desk.',
        'points'=>['Up to 5 practitioner calendars','5 front-desk or admin logins','Unlimited appointments','Approve online requests before they are confirmed','CSV export of appointments']],
    'group'=>['label'=>'Group','month'=>159,'seats'=>15,'bookings'=>0,'staff'=>15,'export'=>true,'approval'=>true,
        'blurb'=>'For a busy practice with several rooms and rotas.',
        'points'=>['Up to 15 practitioner calendars','15 front-desk or admin logins','Unlimited appointments','Everything in Clinic','Priority onboarding help']],
];
const TL_ROLES=['owner'=>'Owner','admin'=>'Admin','frontdesk'=>'Front desk','practitioner'=>'Practitioner'];
const TL_ROLE_NOTES=[
    'owner'=>'Everything, including billing and closing the workspace.',
    'admin'=>'Runs the clinic: team, services, settings and every calendar. Sees billing but can\'t change the plan.',
    'frontdesk'=>'Books, moves and cancels appointments for everyone, and manages patients.',
    'practitioner'=>'Sees their own schedule, sets their hours and updates their own appointments.',
];
// Which workspace roles hold each permission.
const TL_PERMS=[
    'view_dashboard'      =>['owner','admin','frontdesk','practitioner'],
    'view_all_calendars'  =>['owner','admin','frontdesk'],
    'manage_appointments' =>['owner','admin','frontdesk'],
    'update_own'          =>['owner','admin','frontdesk','practitioner'],
    'manage_patients'     =>['owner','admin','frontdesk'],
    'manage_services'     =>['owner','admin'],
    'manage_team'         =>['owner','admin'],
    'manage_settings'     =>['owner','admin'],
    'view_billing'        =>['owner','admin'],
    'manage_billing'      =>['owner'],
    'export'              =>['owner','admin'],
];
const TL_PERM_LABELS=[
    'view_dashboard'=>'Dashboard and alerts','view_all_calendars'=>'See every calendar','manage_appointments'=>'Book, move and cancel any appointment',
    'update_own'=>'Update their own appointments','manage_patients'=>'Add and edit patients','manage_services'=>'Services and prices',
    'manage_team'=>'Invite and manage the team','manage_settings'=>'Clinic settings and booking rules','view_billing'=>'See plan and invoices',
    'manage_billing'=>'Change plan and billing','export'=>'Export appointments',
];
const TL_STATUSES=['requested'=>'Requested','confirmed'=>'Confirmed','checked_in'=>'Checked in','completed'=>'Completed','no_show'=>'No-show','cancelled'=>'Cancelled'];
const TL_FLOW=['requested'=>['confirmed','cancelled'],'confirmed'=>['checked_in','no_show','cancelled'],'checked_in'=>['completed','cancelled'],'completed'=>[],'no_show'=>[],'cancelled'=>[]];
const TL_SPECIALTIES=['physiotherapy'=>'Physiotherapy','dental'=>'Dental','chiropractic'=>'Chiropractic','counselling'=>'Counselling and therapy','family-practice'=>'Family practice','other'=>'Another kind of clinic'];
const TL_DURATIONS=[15,30,45,60,75,90,120];
const TL_COLORS=['#14A38B','#3D7BE0','#E0723D','#9B5BD6','#D6457A','#C79A1E','#2F8F4E','#5A6B7D'];
const TL_PAGES=['features'=>'Online booking for clinics','pricing'=>'Pricing','compare'=>'Compare','clinics'=>'Clinics','reviews'=>'Reviews','signup'=>'Start your free trial','login'=>'Log in','app'=>'Workspace','invite'=>'Join your team','book'=>'Book an appointment'];
const TL_PRIVATE_PAGES=['signup','login','app','invite','book'];
const TL_DEFAULT_SERVICES=[
    'physiotherapy'=>[['Initial assessment',60,95],['Follow-up treatment',30,65],['Sports massage',45,70]],
    'dental'=>[['Check-up and clean',30,85],['New patient exam',45,120],['Emergency appointment',30,110]],
    'chiropractic'=>[['First visit and assessment',45,90],['Adjustment',15,45],['Extended adjustment',30,65]],
    'counselling'=>[['Free 15-minute call',15,0],['Counselling session',60,90],['Couples session',75,120]],
    'family-practice'=>[['Standard consultation',15,60],['Long consultation',30,95],['Vaccination',15,40]],
    'other'=>[['First appointment',45,80],['Follow-up',30,55]],
];

require __DIR__.'/actions.php';
require __DIR__.'/admin.php';
require __DIR__.'/demo.php';

/* ---------- Setup ---------- */
function tl_tables(){
    global $wpdb;
    return ['locks'=>$wpdb->prefix.'tl_locks','alerts'=>$wpdb->prefix.'tl_alerts'];
}
register_activation_hook(__FILE__,function(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $t=tl_tables();
    $c=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$t['locks']} (
 staff bigint(20) unsigned NOT NULL,
 block int(10) unsigned NOT NULL,
 appt bigint(20) unsigned NOT NULL,
 PRIMARY KEY  (staff,block),
 KEY appt (appt)
) $c;");
    dbDelta("CREATE TABLE {$t['alerts']} (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 ws bigint(20) unsigned NOT NULL,
 user_id bigint(20) unsigned NOT NULL,
 kind varchar(32) NOT NULL,
 msg varchar(255) NOT NULL,
 url varchar(255) NOT NULL DEFAULT '',
 created int(10) unsigned NOT NULL,
 seen tinyint(1) NOT NULL DEFAULT 0,
 PRIMARY KEY  (id),
 KEY user_seen (user_id,seen),
 KEY ws (ws)
) $c;");
    add_role('tl_member','Clinic member',['read'=>true]);
    add_role('tl_support','Tendlark support',['read'=>true,'tl_support'=>true]);
    get_role('administrator')?->add_cap('tl_support');
    foreach(TL_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>'','comment_status'=>'closed']);
    }
    add_option('tl_test_billing',1);
    tl_register();
    flush_rewrite_rules();
    if(!wp_next_scheduled('tl_reminders'))wp_schedule_event(time()+300,'hourly','tl_reminders');
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('tl_reminders');
    flush_rewrite_rules();
});

function tl_register(){
    $private=['public'=>false,'show_ui'=>false,'rewrite'=>false,'query_var'=>false,'supports'=>['title','editor','author'],'delete_with_user'=>false];
    register_post_type('tl_workspace',$private+['label'=>'Workspaces']);
    register_post_type('tl_service',$private+['label'=>'Services']);
    register_post_type('tl_patient',$private+['label'=>'Patients']);
    register_post_type('tl_appt',$private+['label'=>'Appointments']);
    register_post_type('tl_review',$private+['label'=>'Reviews']);
    add_rewrite_rule('^book/([a-z0-9-]+)/?$','index.php?pagename=book&tl_clinic=$matches[1]','top');
    add_rewrite_rule('^(compare|clinics)/([a-z0-9-]+)/?$','index.php?pagename=$matches[1]&tl_topic=$matches[2]','top');
}
add_action('init','tl_register');
add_filter('query_vars',fn($v)=>array_merge($v,['tl_clinic','tl_topic']));

/* ---------- Small helpers ---------- */
function tl_url($slug='',$args=[]){
    $base=$slug?home_url('/'.trim($slug,'/').'/'):home_url('/');
    return $args?add_query_arg(array_map(fn($v)=>is_string($v)?rawurlencode($v):$v,$args),$base):$base;
}
function tl_app_url($view='dashboard',$args=[]){
    return tl_url('app',($view==='dashboard'?[]:['view'=>$view])+$args);
}
function tl_meta($post,$key,$default=''){
    $id=is_object($post)?$post->ID:(int)$post;
    $v=get_post_meta($id,'_tl_'.$key,true);
    return $v===''||$v===false?$default:$v;
}
function tl_set($id,$key,$value){
    update_post_meta($id,'_tl_'.$key,$value);
}
function tl_umeta($uid,$key,$default=''){
    $v=get_user_meta($uid,'tl_'.$key,true);
    return $v===''||$v===false?$default:$v;
}
function tl_money($amount){
    $amount=(float)$amount;
    return $amount<=0?'Free':'$'.(floor($amount)==$amount?number_format($amount):number_format($amount,2));
}
function tl_query($key,$default=''){
    return isset($_GET[$key])?sanitize_text_field(wp_unslash($_GET[$key])):$default;
}
function tl_post($key,$default=''){
    return isset($_POST[$key])?sanitize_text_field(wp_unslash($_POST[$key])):$default;
}
function tl_is_sample($post){
    return (bool)tl_meta($post,'sample');
}
function tl_has_samples(){
    return (bool)get_option('tl_sample_ids');
}

/* ---------- Workspaces, members and permissions ---------- */
function tl_ws($uid=null){
    $uid??=get_current_user_id();
    $id=(int)get_user_meta($uid,'tl_ws',true);
    if(!$id)return null;
    $p=get_post($id);
    return $p && $p->post_type==='tl_workspace' && $p->post_status==='publish'?$p:null;
}
function tl_role($uid=null){
    $uid??=get_current_user_id();
    $r=get_user_meta($uid,'tl_role',true);
    return isset(TL_ROLES[$r])?$r:'';
}
function tl_can($perm,$uid=null){
    $uid??=get_current_user_id();
    if(!$uid||!tl_ws($uid))return false;
    return in_array(tl_role($uid),TL_PERMS[$perm]??[],true);
}
function tl_members($ws,$bookable_only=false){
    $args=['meta_key'=>'tl_ws','meta_value'=>(int)(is_object($ws)?$ws->ID:$ws),'orderby'=>'display_name','number'=>200];
    $users=get_users($args);
    if($bookable_only)$users=array_values(array_filter($users,fn($u)=>tl_umeta($u->ID,'bookable')));
    $order=array_flip(array_keys(TL_ROLES));
    usort($users,fn($a,$b)=>[$order[tl_role($a->ID)]??9,$a->display_name]<=>[$order[tl_role($b->ID)]??9,$b->display_name]);
    return $users;
}
function tl_in_ws($post,$ws){
    return $post && (int)$post->post_parent===(int)$ws->ID;
}
function tl_member_of($uid,$ws){
    return $uid && (int)get_user_meta($uid,'tl_ws',true)===(int)$ws->ID;
}
function tl_tz($ws){
    try{return new DateTimeZone(tl_meta($ws,'tz','UTC'));}catch(Exception $e){return new DateTimeZone('UTC');}
}
function tl_fmt($ts,$ws,$format='D j M, g:i a'){
    return wp_date($format,(int)$ts,tl_tz($ws));
}
function tl_today($ws){
    return wp_date('Y-m-d',time(),tl_tz($ws));
}
function tl_day_start($ymd,$ws){
    try{return (new DateTimeImmutable($ymd.' 00:00',tl_tz($ws)))->getTimestamp();}catch(Exception $e){return 0;}
}
function tl_valid_date($ymd){
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$ymd);
    return $d && $d->format('Y-m-d')===$ymd;
}
function tl_shift_date($ymd,$days){
    return (new DateTimeImmutable($ymd))->modify(($days>=0?'+':'').$days.' days')->format('Y-m-d');
}
function tl_minutes_label($m){
    $h=intdiv($m,60);$i=$m%60;
    return date('g:i a',mktime($h,$i));
}
function tl_duration_label($m){
    if($m<60)return $m.' min';
    return intdiv($m,60).' hr'.($m%60?' '.($m%60).' min':'');
}
// Opening hours: [weekday 0=Sunday..6 => [open minute, close minute]] or null when closed.
function tl_default_hours(){
    return [0=>null,1=>[540,1020],2=>[540,1020],3=>[540,1020],4=>[540,1020],5=>[540,1020],6=>null];
}
function tl_clinic_hours($ws){
    $h=tl_meta($ws,'hours');
    return is_array($h)?$h+tl_default_hours():tl_default_hours();
}
function tl_staff_hours($uid,$ws){
    $own=get_user_meta($uid,'tl_hours',true);
    $clinic=tl_clinic_hours($ws);
    $out=[];
    for($d=0;$d<7;$d++){
        $c=$clinic[$d]??null;
        $o=is_array($own)&&array_key_exists($d,$own)?$own[$d]:$c;
        $out[$d]=($c&&$o)?[max($c[0],$o[0]),min($c[1],$o[1])]:null;
        if($out[$d]&&$out[$d][0]>=$out[$d][1])$out[$d]=null;
    }
    return $out;
}

/* ---------- Plans and billing ---------- */
function tl_plan($ws){
    $p=tl_meta($ws,'plan','clinic');
    return isset(TL_PLANS[$p])?$p:'clinic';
}
function tl_plan_price($plan,$cycle){
    $m=TL_PLANS[$plan]['month'];
    return $cycle==='year'?$m*10:$m;
}
// Moves a lapsed test-mode subscription forward and ends trials and cancellations once their date passes.
function tl_billing_tick($ws){
    $status=tl_meta($ws,'status','trialing');
    $now=time();
    if($status==='trialing' && (int)tl_meta($ws,'trial_end')<$now){
        tl_set($ws->ID,'status','past_due');
        tl_alert_roles($ws,['owner','admin'],'billing','Your free trial has ended. Choose a plan to reopen online booking.',tl_app_url('billing'));
        return;
    }
    if($status==='active' && (int)tl_meta($ws,'period_end')<$now){
        if(tl_meta($ws,'cancel_at_end')){tl_set($ws->ID,'status','cancelled');return;}
        if(get_option('tl_test_billing'))tl_charge($ws,tl_plan($ws),tl_meta($ws,'cycle','month'),true);
        else tl_set($ws->ID,'status','past_due');
    }
}
function tl_state($ws){
    return tl_meta($ws,'status','trialing');
}
function tl_booking_open($ws){
    return tl_meta($ws,'booking_on','1')==='1' && in_array(tl_state($ws),['trialing','active'],true);
}
// Records a paid period. A payment provider would call this from its webhook; test mode calls it directly.
function tl_charge($ws,$plan,$cycle,$renewal=false){
    $start=$renewal?max(time(),(int)tl_meta($ws,'period_end')):time();
    $end=(new DateTimeImmutable('@'.$start))->modify($cycle==='year'?'+1 year':'+1 month')->getTimestamp();
    $inv=(array)tl_meta($ws,'invoices',[]);
    $n=count($inv)+1;
    array_unshift($inv,['no'=>'TL-'.$ws->ID.'-'.str_pad((string)$n,4,'0',STR_PAD_LEFT),'date'=>time(),'plan'=>$plan,'cycle'=>$cycle,'amount'=>tl_plan_price($plan,$cycle),'test'=>(bool)get_option('tl_test_billing')]);
    tl_set($ws->ID,'invoices',array_slice($inv,0,24));
    tl_set($ws->ID,'plan',$plan);
    tl_set($ws->ID,'cycle',$cycle);
    tl_set($ws->ID,'status','active');
    tl_set($ws->ID,'period_end',$end);
    tl_set($ws->ID,'cancel_at_end','');
    do_action('tendlark_plan_changed',$ws->ID,$plan,$cycle);
}
function tl_seats_used($ws){
    return count(tl_members($ws,true));
}
function tl_staff_used($ws){
    return count(tl_members($ws))-tl_seats_used($ws);
}
function tl_month_bounds($ws){
    $tz=tl_tz($ws);
    $first=new DateTimeImmutable('first day of this month 00:00',$tz);
    return [$first->getTimestamp(),$first->modify('+1 month')->getTimestamp()];
}
function tl_bookings_this_month($ws){
    [$a,$b]=tl_month_bounds($ws);
    return count(get_posts(['post_type'=>'tl_appt','post_parent'=>$ws->ID,'post_status'=>'publish','numberposts'=>-1,'fields'=>'ids',
        'meta_query'=>[['key'=>'_tl_start','value'=>[$a,$b-1],'compare'=>'BETWEEN','type'=>'NUMERIC'],['key'=>'_tl_status','value'=>'cancelled','compare'=>'!=']]]));
}
// True when another appointment starting at $ts would go over the plan's monthly allowance.
function tl_over_limit($ws,$ts){
    $cap=TL_PLANS[tl_plan($ws)]['bookings'];
    if(!$cap)return false;
    [$a,$b]=tl_month_bounds($ws);
    if($ts<$a||$ts>=$b)return false; // Only the current month is metered.
    return tl_bookings_this_month($ws)>=$cap;
}

/* ---------- Services, patients and appointments ---------- */
function tl_services($ws,$online_only=false){
    $all=get_posts(['post_type'=>'tl_service','post_parent'=>$ws->ID,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'menu_order title','order'=>'ASC']);
    return $online_only?array_values(array_filter($all,fn($s)=>tl_meta($s,'online','1')==='1')):$all;
}
function tl_service_staff($service,$ws){
    $chosen=array_map('intval',(array)tl_meta($service,'staff',[]));
    $bookable=tl_members($ws,true);
    return array_values(array_filter($bookable,fn($u)=>!$chosen||in_array($u->ID,$chosen,true)));
}
function tl_appt($id){
    $p=get_post((int)$id);
    return $p && $p->post_type==='tl_appt'?$p:null;
}
function tl_appts($ws,$args=[]){
    $mq=[];
    if(isset($args['from']))$mq[]=['key'=>'_tl_start','value'=>[(int)$args['from'],(int)$args['to']-1],'compare'=>'BETWEEN','type'=>'NUMERIC'];
    if(!empty($args['staff']))$mq[]=['key'=>'_tl_staff','value'=>(int)$args['staff']];
    if(!empty($args['patient']))$mq[]=['key'=>'_tl_patient','value'=>(int)$args['patient']];
    if(!empty($args['status']))$mq[]=['key'=>'_tl_status','value'=>(array)$args['status'],'compare'=>'IN'];
    if(!empty($args['not_status']))$mq[]=['key'=>'_tl_status','value'=>(array)$args['not_status'],'compare'=>'NOT IN'];
    return get_posts(['post_type'=>'tl_appt','post_parent'=>$ws->ID,'post_status'=>'publish','numberposts'=>$args['limit']??-1,
        'meta_query'=>$mq,'meta_key'=>'_tl_start','orderby'=>'meta_value_num','order'=>$args['order']??'ASC']);
}
function tl_appt_view($a){
    return [
        'id'=>$a->ID,'start'=>(int)tl_meta($a,'start'),'end'=>(int)tl_meta($a,'end'),'staff'=>(int)tl_meta($a,'staff'),
        'service'=>(int)tl_meta($a,'service'),'patient'=>(int)tl_meta($a,'patient'),'status'=>tl_meta($a,'status','confirmed'),
        'source'=>tl_meta($a,'source','staff'),'note'=>tl_meta($a,'note'),'price'=>(float)tl_meta($a,'price',0),
    ];
}
function tl_find_patient($ws,$email){
    if(!$email)return null;
    $hit=get_posts(['post_type'=>'tl_patient','post_parent'=>$ws->ID,'post_status'=>'publish','numberposts'=>1,'meta_key'=>'_tl_email','meta_value'=>strtolower($email)]);
    return $hit[0]??null;
}
function tl_patients($ws,$search=''){
    $args=['post_type'=>'tl_patient','post_parent'=>$ws->ID,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC'];
    if($search)$args['s']=$search;
    return get_posts($args);
}

/* ---------- Slot locks: one row per practitioner per 15-minute block, so two bookings can't take the same time ---------- */
function tl_lock($appt,$staff,$start,$end){
    global $wpdb;
    $t=tl_tables()['locks'];
    $first=intdiv($start,TL_BLOCK);$last=intdiv($end-1,TL_BLOCK);
    $new=[];
    for($b=$first;$b<=$last;$b++){
        if($wpdb->query($wpdb->prepare("INSERT IGNORE INTO $t (staff,block,appt) VALUES (%d,%d,%d)",$staff,$b,$appt))){$new[]=$b;continue;}
        $owner=(int)$wpdb->get_var($wpdb->prepare("SELECT appt FROM $t WHERE staff=%d AND block=%d",$staff,$b));
        if($owner!==(int)$appt){
            if($new)$wpdb->query($wpdb->prepare("DELETE FROM $t WHERE staff=%d AND appt=%d AND block BETWEEN %d AND %d",$staff,$appt,min($new),max($new)));
            return false;
        }
    }
    // Let go of whatever this appointment held before (its old time or practitioner).
    $wpdb->query($wpdb->prepare("DELETE FROM $t WHERE appt=%d AND NOT (staff=%d AND block BETWEEN %d AND %d)",$appt,$staff,$first,$last));
    return true;
}
function tl_unlock($appt){
    global $wpdb;
    $wpdb->delete(tl_tables()['locks'],['appt'=>(int)$appt],['%d']);
}
function tl_busy_blocks($staff,$from,$to){
    global $wpdb;
    $t=tl_tables()['locks'];
    $rows=$wpdb->get_col($wpdb->prepare("SELECT block FROM $t WHERE staff=%d AND block BETWEEN %d AND %d",$staff,intdiv($from,TL_BLOCK),intdiv($to,TL_BLOCK)));
    return array_flip(array_map('intval',$rows));
}
// Open start times for one practitioner and service on a date in the clinic's timezone.
function tl_free_slots($ws,$service,$staff,$ymd,$respect_lead=true){
    if(!tl_valid_date($ymd))return [];
    $day=tl_day_start($ymd,$ws);
    $wd=(int)wp_date('w',$day+43200,tl_tz($ws));
    $hours=tl_staff_hours($staff,$ws)[$wd]??null;
    if(!$hours)return [];
    $dur=(int)tl_meta($service,'duration',30)*60;
    $buffer=(int)tl_meta($ws,'buffer',0)*60;
    $need=(int)ceil(($dur+$buffer)/TL_BLOCK);
    $earliest=$respect_lead?time()+(int)tl_meta($ws,'lead',120)*60:time();
    // Days that cross a daylight-saving change are built from wall-clock times, not by adding seconds.
    $tz=tl_tz($ws);
    $open=(new DateTimeImmutable($ymd.' 00:00',$tz))->modify('+'.$hours[0].' minutes')->getTimestamp();
    $close=(new DateTimeImmutable($ymd.' 00:00',$tz))->modify('+'.$hours[1].' minutes')->getTimestamp();
    $busy=tl_busy_blocks($staff,$open,$close+$buffer+TL_BLOCK);
    $out=[];
    for($t=$open;$t+$dur<=$close;$t+=TL_BLOCK){
        if($t<$earliest)continue;
        $b=intdiv($t,TL_BLOCK);
        $ok=true;
        for($i=0;$i<$need;$i++)if(isset($busy[$b+$i])){$ok=false;break;}
        if($ok)$out[]=$t;
    }
    return $out;
}
// Free slots across everyone who offers the service: [ts => [staff ids]].
function tl_any_slots($ws,$service,$ymd){
    $map=[];
    foreach(tl_service_staff($service,$ws) as $u)foreach(tl_free_slots($ws,$service,$u->ID,$ymd) as $t)$map[$t][]=$u->ID;
    ksort($map);
    return $map;
}
function tl_horizon_dates($ws){
    $days=max(1,min(90,(int)tl_meta($ws,'horizon',30)));
    $out=[];$d=tl_today($ws);
    for($i=0;$i<$days;$i++)$out[]=tl_shift_date($d,$i);
    return $out;
}

/**
 * Creates or reschedules an appointment. Returns the appointment ID or a WP_Error.
 * $f: service, staff, patient, start, note, status, source, editing (appointment ID).
 */
function tl_save_appointment($ws,$f){
    $service=get_post((int)$f['service']);
    if(!$service||$service->post_type!=='tl_service'||$service->post_status!=='publish'||!tl_in_ws($service,$ws))return new WP_Error('svc','Choose a service.');
    $staff=(int)$f['staff'];
    if(!tl_member_of($staff,$ws)||!tl_umeta($staff,'bookable'))return new WP_Error('staff','Choose a practitioner who takes appointments.');
    if(!in_array($staff,array_map(fn($u)=>$u->ID,tl_service_staff($service,$ws)),true))return new WP_Error('staff',get_the_author_meta('display_name',$staff).' doesn\'t offer '.$service->post_title.'.');
    $patient=get_post((int)$f['patient']);
    if(!$patient||$patient->post_type!=='tl_patient'||!tl_in_ws($patient,$ws))return new WP_Error('patient','Choose a patient.');
    $start=(int)$f['start'];
    if($start%TL_BLOCK)return new WP_Error('time','Appointments start on the quarter hour.');
    if($start<tl_day_start(tl_today($ws),$ws))return new WP_Error('time','That time has already passed.');
    $dur=(int)tl_meta($service,'duration',30)*60;
    $end=$start+$dur;
    $editing=(int)($f['editing']??0);
    if(!$editing && tl_over_limit($ws,$start))return new WP_Error('limit','This month\'s '.TL_PLANS[tl_plan($ws)]['bookings'].' appointments on the '.TL_PLANS[tl_plan($ws)]['label'].' plan are used up. Upgrade to keep booking.');
    $title=$service->post_title.' with '.$patient->post_title;
    if($editing){
        $id=$editing;
        wp_update_post(['ID'=>$id,'post_title'=>$title]);
    }else{
        $id=wp_insert_post(['post_type'=>'tl_appt','post_status'=>'publish','post_parent'=>$ws->ID,'post_title'=>$title,'post_author'=>get_current_user_id()],true);
        if(is_wp_error($id))return $id;
    }
    $buffer=(int)tl_meta($ws,'buffer',0)*60;
    if(!tl_lock($id,$staff,$start,$end+$buffer)){
        if(!$editing)wp_delete_post($id,true);
        return new WP_Error('taken',get_the_author_meta('display_name',$staff).' is already booked at '.tl_fmt($start,$ws,'g:i a').'. Pick another time.');
    }
    tl_set($id,'start',$start);
    tl_set($id,'end',$end);
    tl_set($id,'staff',$staff);
    tl_set($id,'service',$service->ID);
    tl_set($id,'patient',$patient->ID);
    if(isset($f['note']))tl_set($id,'note',$f['note']);
    if(!$editing){
        tl_set($id,'status',$f['status']??'confirmed');
        tl_set($id,'source',$f['source']??'staff');
        tl_set($id,'price',(float)tl_meta($service,'price',0));
        tl_set($id,'token',wp_generate_password(32,false));
    }else{
        delete_post_meta($id,'_tl_reminded');
    }
    return $id;
}
function tl_set_status($appt,$to,$ws){
    $from=tl_meta($appt,'status','confirmed');
    if(!in_array($to,TL_FLOW[$from]??[],true))return new WP_Error('flow','A '.strtolower(TL_STATUSES[$from]).' appointment can\'t be marked '.strtolower(TL_STATUSES[$to]??$to).'.');
    tl_set($appt->ID,'status',$to);
    if($to==='cancelled')tl_unlock($appt->ID);
    return true;
}

/* ---------- Alerts ---------- */
function tl_alert($ws,$users,$kind,$msg,$url=''){
    global $wpdb;
    $users=array_unique(array_filter(array_map('intval',(array)$users)));
    foreach($users as $u){
        if($u===get_current_user_id() && $kind!=='billing' && $kind!=='welcome')continue; // Nobody needs an alert about what they just did.
        $wpdb->insert(tl_tables()['alerts'],['ws'=>$ws->ID,'user_id'=>$u,'kind'=>$kind,'msg'=>mb_substr($msg,0,255),'url'=>$url,'created'=>time(),'seen'=>0],['%d','%d','%s','%s','%s','%d','%d']);
    }
}
function tl_alert_roles($ws,$roles,$kind,$msg,$url='',$also=[]){
    $ids=array_map(fn($u)=>$u->ID,array_filter(tl_members($ws),fn($u)=>in_array(tl_role($u->ID),$roles,true)));
    tl_alert($ws,array_merge($ids,(array)$also),$kind,$msg,$url);
}
function tl_alerts($uid,$limit=8){
    global $wpdb;
    $t=tl_tables()['alerts'];
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM $t WHERE user_id=%d ORDER BY id DESC LIMIT %d",$uid,$limit));
}
function tl_unseen($uid){
    global $wpdb;
    $t=tl_tables()['alerts'];
    return (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE user_id=%d AND seen=0",$uid));
}
// Tells the front desk and the practitioner about a booking change.
function tl_alert_booking($ws,$appt_id,$kind,$msg){
    tl_alert_roles($ws,['owner','admin','frontdesk'],$kind,$msg,tl_app_url('calendar',['date'=>tl_fmt(tl_meta($appt_id,'start'),$ws,'Y-m-d'),'open'=>$appt_id]),[(int)tl_meta($appt_id,'staff')]);
}

/* ---------- Email ---------- */
function tl_mail($to,$subject,$lines){
    if(!is_email($to))return false;
    return wp_mail($to,$subject,implode("\n\n",$lines)."\n\n— Sent by Tendlark");
}
function tl_patient_email($appt_id,$ws,$kind){
    $a=tl_appt_view(get_post($appt_id));
    $p=get_post($a['patient']);
    $email=tl_meta($p,'email');
    $when=tl_fmt($a['start'],$ws,'l j F, g:i a');
    $what=get_the_title($a['service']).' with '.get_the_author_meta('display_name',$a['staff']);
    $manage=tl_url('book/'.$ws->post_name,['manage'=>tl_meta($appt_id,'token')]);
    $clinic=$ws->post_title;
    $msgs=[
        'booked'=>[$clinic.': appointment '.($a['status']==='requested'?'requested':'confirmed'),[ 'Hi '.$p->post_title.',',($a['status']==='requested'?'We\'ve received your request for ':'You\'re booked in for ').$what.' on '.$when.'.',$a['status']==='requested'?'The clinic will confirm it shortly.':'','View or cancel: '.$manage]],
        'confirmed'=>[$clinic.': appointment confirmed',['Hi '.$p->post_title.',','Your '.$what.' on '.$when.' is confirmed.','View or cancel: '.$manage]],
        'moved'=>[$clinic.': appointment moved',['Hi '.$p->post_title.',','Your appointment is now '.$what.' on '.$when.'.','View or cancel: '.$manage]],
        'cancelled'=>[$clinic.': appointment cancelled',['Hi '.$p->post_title.',','Your '.$what.' on '.$when.' has been cancelled.','Book again: '.tl_url('book/'.$ws->post_name)]],
        'reminder'=>[$clinic.': reminder for tomorrow',['Hi '.$p->post_title.',','A reminder of your '.$what.' on '.$when.'.',tl_meta($ws,'address')?'Address: '.tl_meta($ws,'address'):'','Can\'t make it? Cancel here so someone else can have the time: '.$manage]],
    ];
    if(!isset($msgs[$kind])||tl_is_sample($p))return false;
    return tl_mail($email,$msgs[$kind][0],array_filter($msgs[$kind][1]));
}
// Hourly: email patients whose appointment starts in the next 24 hours.
add_action('tl_reminders',function(){
    $now=time();
    $due=get_posts(['post_type'=>'tl_appt','post_status'=>'publish','numberposts'=>200,'fields'=>'ids','meta_query'=>[
        ['key'=>'_tl_start','value'=>[$now,$now+DAY_IN_SECONDS],'compare'=>'BETWEEN','type'=>'NUMERIC'],
        ['key'=>'_tl_status','value'=>'confirmed'],
        ['key'=>'_tl_reminded','compare'=>'NOT EXISTS'],
    ]]);
    foreach($due as $id){
        $ws=get_post(wp_get_post_parent_id($id));
        if(!$ws)continue;
        tl_set($id,'reminded',$now);
        tl_patient_email($id,$ws,'reminder');
    }
});

/* ---------- Reviews of Tendlark ---------- */
function tl_reviews($with_samples=true){
    $args=['post_type'=>'tl_review','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC'];
    $rows=get_posts($args);
    return $with_samples?$rows:array_values(array_filter($rows,fn($r)=>!tl_is_sample($r)));
}
function tl_review_summary($with_samples=true){
    $rows=tl_reviews($with_samples);
    if(!$rows)return [0,0,[5=>0,4=>0,3=>0,2=>0,1=>0]];
    $dist=[5=>0,4=>0,3=>0,2=>0,1=>0];
    foreach($rows as $r)$dist[max(1,min(5,(int)tl_meta($r,'stars',5)))]++;
    $sum=array_sum(array_map(fn($k,$v)=>$k*$v,array_keys($dist),$dist));
    return [round($sum/count($rows),1),count($rows),$dist];
}

/* ---------- Access, cleanup and search visibility ---------- */
add_action('admin_init',function(){
    if(wp_doing_ajax()||current_user_can('edit_posts')||current_user_can('tl_support'))return;
    if(tl_ws()){wp_safe_redirect(tl_app_url());exit;}
});
add_filter('show_admin_bar',fn($show)=>(current_user_can('edit_posts')||current_user_can('tl_support'))?$show:false);
add_filter('login_redirect',function($to,$req,$user){
    return ($user instanceof WP_User && tl_ws($user->ID) && !user_can($user,'edit_posts'))?tl_app_url():$to;
},10,3);

// Deleting a workspace takes its services, patients, appointments, locks and alerts with it, and frees its members.
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='tl_appt'){tl_unlock($id);return;}
    if($p->post_type==='tl_patient'){
        foreach(get_posts(['post_type'=>'tl_appt','post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_tl_patient','meta_value'=>$id]) as $a)wp_delete_post($a,true);
        return;
    }
    if($p->post_type!=='tl_workspace')return;
    global $wpdb;
    foreach(['tl_service','tl_patient','tl_appt'] as $type){
        foreach(get_posts(['post_type'=>$type,'post_parent'=>$id,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
    }
    $wpdb->delete(tl_tables()['alerts'],['ws'=>$id],['%d']);
    foreach(get_users(['meta_key'=>'tl_ws','meta_value'=>$id,'fields'=>'ID']) as $u){
        foreach(['ws','role','bookable','hours','title','color'] as $k)delete_user_meta($u,'tl_'.$k);
    }
});
// When a member is deleted, their upcoming appointments are cancelled. A workspace whose only owner goes is closed.
add_action('delete_user',function($uid){
    global $wpdb;
    $ws=tl_ws($uid);
    $wpdb->delete(tl_tables()['alerts'],['user_id'=>$uid],['%d']);
    if(!$ws)return;
    if(tl_role($uid)==='owner'){
        $owners=array_filter(tl_members($ws),fn($u)=>$u->ID!==$uid && tl_role($u->ID)==='owner');
        if(!$owners){wp_delete_post($ws->ID,true);return;}
    }
    foreach(tl_appts($ws,['staff'=>$uid,'from'=>time(),'to'=>time()+400*DAY_IN_SECONDS,'not_status'=>['cancelled','completed','no_show']]) as $a){
        tl_set($a->ID,'status','cancelled');
        tl_unlock($a->ID);
    }
});

add_filter('wp_sitemaps_add_provider',fn($p,$name)=>$name==='users'?false:$p,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type!=='page')return $args;
    $skip=[];
    foreach(TL_PRIVATE_PAGES as $slug)if($p=get_page_by_path($slug))$skip[]=$p->ID;
    $args['post__not_in']=array_merge($args['post__not_in']??[],$skip);
    return $args;
},10,2);
