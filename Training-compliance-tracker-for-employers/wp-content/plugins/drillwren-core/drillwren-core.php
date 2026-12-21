<?php
/*
Plugin Name: Drillwren Core
Description: Training compliance tracking for small and mid-sized employers: workspaces, role permissions, a roster of people by position and site, required courses with renewal intervals, certificates checked by a manager, expiry alerts, training sessions with seat booking, a shareable training passport, CSV audit export, demo booking and a plan structure ready for billing.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: drillwren
*/
defined('ABSPATH') || exit;

// Workspace role => [label, what it is for, permissions]. "_team" permissions cover the people a manager is responsible for, "_own" the person's own record.
const DW_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its training requirements.',['train.view','records.add','records.verify','people.edit','courses.edit','sessions.edit','sessions.book','team.manage','settings.edit','data.export','billing.manage']],
    'admin'=>['Compliance admin','Sets the requirements, keeps the roster and checks certificates for everyone.',['train.view','records.add','records.verify','people.edit','courses.edit','sessions.edit','sessions.book','team.manage','settings.edit','data.export']],
    'manager'=>['Manager','Looks after the training of the people on their team.',['train.view_team','records.add_team','records.verify_team','people.edit_team','sessions.edit','sessions.book_team']],
    'employee'=>['Employee','Sees their own training, uploads certificates and books sessions.',['records.add_own','sessions.book_own']],
];
const DW_PERMISSIONS=[
    'train.view'=>'See everyone\'s training',
    'train.view_team'=>'See their team\'s training',
    'records.add'=>'Record training for anyone',
    'records.add_team'=>'Record training for their team',
    'records.add_own'=>'Upload their own certificates',
    'records.verify'=>'Check and accept certificates',
    'records.verify_team'=>'Check certificates for their team',
    'people.edit'=>'Add, edit and remove people',
    'people.edit_team'=>'Add and edit people on their team',
    'courses.edit'=>'Change required courses and renewal intervals',
    'sessions.edit'=>'Schedule training sessions and take attendance',
    'sessions.book'=>'Book anyone onto a session',
    'sessions.book_team'=>'Book their team onto a session',
    'sessions.book_own'=>'Book themselves onto a session',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'data.export'=>'Export the audit CSV',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices. "price_year" is the monthly price billed yearly. 0 means no limit.
// "people" is the roster size; "seats" is staff logins (owners, admins, managers). Employee logins never use a seat.
const DW_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'people'=>15,'seats'=>2,'courses'=>5,'sites'=>1,'sessions'=>false,'self'=>false,'remind'=>false,'csv'=>false,'passport'=>false,'custom'=>false,
        'blurb'=>'For a small crew moving off a spreadsheet.',
        'features'=>['Track 15 people','5 required courses','2 staff logins','Certificate storage','Expiry alerts in the app']],
    'team'=>['name'=>'Team','price'=>49,'price_year'=>39,'people'=>75,'seats'=>10,'courses'=>0,'sites'=>3,'sessions'=>true,'self'=>true,'remind'=>true,'csv'=>true,'passport'=>true,'custom'=>false,
        'blurb'=>'For a business with managers and several sites.',
        'features'=>['Track 75 people','Unlimited courses, 3 sites','10 staff logins, free employee logins','Training sessions with seat booking','Email reminders before expiry','Training passports and audit CSV']],
    'business'=>['name'=>'Business','price'=>129,'price_year'=>103,'people'=>300,'seats'=>40,'courses'=>0,'sites'=>0,'sessions'=>true,'self'=>true,'remind'=>true,'csv'=>true,'passport'=>true,'custom'=>true,
        'blurb'=>'For operations with audits to pass.',
        'features'=>['Everything in Team','Track 300 people','40 staff logins, unlimited sites','Your own warning window','Printable audit report with your color','Priority support']],
];
const DW_TRIAL_DAYS=14;
const DW_TRIAL_PLAN='team';
// Requirement states, worst first. "Compliant" means valid or expiring.
const DW_STATES=[
    'expired'=>['Expired','Lapsed. Renew before this person does the work again.'],
    'overdue'=>['Overdue','Never completed, and past the date it was due.'],
    'pending'=>['Waiting for check','A certificate was uploaded and needs a manager to check it.'],
    'due'=>['Due','Not done yet, still inside the new-starter window.'],
    'expiring'=>['Expiring soon','Valid, but expires inside the warning window.'],
    'valid'=>['Valid','Completed and in date.'],
];
const DW_COMPLIANT=['valid','expiring'];
const DW_RECORD_STATES=['pending'=>'Waiting for check','verified'=>'Accepted','rejected'=>'Sent back'];
const DW_CATEGORIES=['Health & safety','Equipment & licences','First aid','Food safety','HR & conduct','Fire & emergency','Industry specific'];
const DW_DELIVERY=['classroom'=>'In person','online'=>'Online course','external'=>'External provider','onthejob'=>'On the job'];
const DW_RENEWALS=[0=>'Once, never expires',6=>'Every 6 months',12=>'Every year',24=>'Every 2 years',36=>'Every 3 years',48=>'Every 4 years',60=>'Every 5 years'];
const DW_POSITIONS=['Supervisor','Team member','Driver'];
const DW_SITES=['Main site'];
const DW_SIZES=['1-10'=>'1 to 10 people','11-50'=>'11 to 50','51-200'=>'51 to 200','201+'=>'More than 200'];
const DW_WARN_DAYS=30;
const DW_NEW_HIRE_DAYS=30;
// Courses a new workspace can add in one click. The intervals are common practice; each one says where to check the rule that applies to you.
const DW_LIBRARY=[
    'forklift'=>['Forklift operator','Equipment & licences',36,'classroom',7,'US OSHA 29 CFR 1910.178(l) requires an operator evaluation at least every three years, and refresher training after an incident or near miss.'],
    'firstaid'=>['First aid, CPR and AED','First aid',24,'classroom',60,'Common certifying bodies issue two-year certificates. Check the provider and your state for workplace first aid rules.'],
    'foodhandler'=>['Food handler','Food safety',36,'online',30,'Food handler cards usually last two to five years, depending on the state or county. Check your local health department.'],
    'harassment'=>['Harassment prevention','HR & conduct',24,'online',180,'California requires this every two years for employers with five or more employees; New York requires it every year. Check your state.'],
    'bloodborne'=>['Bloodborne pathogens','Health & safety',12,'online',10,'US OSHA 29 CFR 1910.1030 requires training at assignment and at least once a year for workers with occupational exposure.'],
    'hazcom'=>['Hazard communication (GHS)','Health & safety',0,'onthejob',10,'US OSHA 29 CFR 1910.1200 requires training at initial assignment and whenever a new chemical hazard is introduced.'],
    'fire'=>['Fire extinguisher use','Fire & emergency',12,'classroom',30,'US OSHA 29 CFR 1910.157(g) requires training on hire and at least once a year where employees are expected to use extinguishers.'],
    'hazwoper'=>['HAZWOPER 8-hour refresher','Industry specific',12,'external',365,'US OSHA 29 CFR 1910.120 requires eight hours of refresher training every year after the initial course.'],
];
const DW_UPLOAD_TYPES=['pdf'=>'application/pdf','jpg|jpeg'=>'image/jpeg','png'=>'image/png'];
const DW_MAX_UPLOAD=10485760;
const DW_DEMO_DAYS=21;
const DW_DEMO_MINUTES=30;
const DW_DEMO_TIMES=['09:00','09:30','10:30','11:00','13:00','13:30','14:30','15:00','16:00'];
const DW_COLORS=['#0F5257','#FF6A3D','#2B59C3','#1F9D63','#8A3FFC','#B4235A','#12262B'];
const DW_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare training compliance software','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Training compliance guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function dw_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'drillwren','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('dw_org',['label'=>'Workspaces']+$hidden);
    register_post_type('dw_person',['label'=>'People','delete_with_user'=>false]+$hidden);
    register_post_type('dw_course',['label'=>'Courses','delete_with_user'=>false]+$hidden);
    register_post_type('dw_record',['label'=>'Training records','delete_with_user'=>false]+$hidden);
    register_post_type('dw_session',['label'=>'Sessions','delete_with_user'=>false]+$hidden);
    register_post_type('dw_alert',['label'=>'Alerts']+$hidden);
    register_post_type('dw_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?dw_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?dw_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?dw_app=$matches[1]&dw_id=$matches[2]','top');
    add_rewrite_rule('^passport/([A-Za-z0-9]{32})/?$','index.php?dw_pass=$matches[1]','top');
}
add_action('init','dw_register');
add_filter('query_vars',fn($v)=>array_merge($v,['dw_app','dw_id','dw_pass']));

register_activation_hook(__FILE__,function(){
    dw_register();
    add_role('dw_member','Drillwren member',['read'=>true]);
    foreach(DW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(DW_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    dw_storage_dir();
    if(!wp_next_scheduled('dw_hourly'))wp_schedule_event(time()+300,'hourly','dw_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('dw_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(dw_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?dw_app_url():$to,10,3);

/* URLs and request helpers */
function dw_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)); }
function dw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(dw_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function dw_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(dw_clean_args($args),home_url($path));
}
function dw_passport_url($person){ return home_url('/passport/'.dw_meta($person,'token').'/'); }
function dw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function dw_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function dw_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function dw_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v)):[];
}
function dw_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function dw_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_dw_'.$key,true); }
// Changing a training record drops the cached compliance index, so the next read sees it.
function dw_set($post,$key,$value){
    $id=is_object($post)?$post->ID:(int)$post;
    update_post_meta($id,'_dw_'.$key,is_string($value)?wp_slash($value):$value);
    if(in_array(get_post_type($id),['dw_record','dw_course','dw_person'],true))$GLOBALS['dw_idx']=[];
}
function dw_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_dw_'.$key); $GLOBALS['dw_idx']=[]; }
function dw_posts($type,$org,$args=[]){
    $meta=[['key'=>'_dw_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'dw_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function dw_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'dw_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    dw_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)dw_set($id,$k,$v);
    dw_flush($org);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function dw_get($type,$id,$org=null){
    $org??=dw_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='dw_'.$type && (int)dw_meta($p,'org')===(int)$org) ? $p : null;
}
function dw_history($post,$text,$uid=0,$kind='event'){
    add_post_meta(is_object($post)?$post->ID:$post,'_dw_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]);
}
function dw_events($post){
    $e=get_post_meta(is_object($post)?$post->ID:$post,'_dw_event');
    return array_reverse(is_array($e)?$e:[]);
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function dw_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function dw_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'dw_org',true):0;
    return $org && get_post_type($org)==='dw_org' ? $org : 0;
}
function dw_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'dw_role',true);
    return isset(DW_ROLES[$r])?$r:'employee';
}
function dw_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !dw_org($uid))return false;
    return in_array($perm,DW_ROLES[dw_role($uid)][2],true);
}
function dw_is_staff($uid=0){ return dw_role($uid)!=='employee'; }
// The roster entry a login belongs to, if any. Staff can be on the roster too.
function dw_my_person($uid=0){
    $uid=$uid?:get_current_user_id();
    $p=(int)get_user_meta($uid,'dw_person',true);
    $p=$p?dw_get('person',$p,dw_org($uid)):null;
    return $p && (int)dw_meta($p,'user')===(int)$uid?$p:null;
}
// Person-level checks. $level is view, add (record training), verify, edit or book.
function dw_can_person($person,$level='view',$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$person || (int)dw_meta($person,'org')!==dw_org($uid))return false;
    $own=(int)dw_meta($person,'user')===(int)$uid;
    $team=(int)dw_meta($person,'manager')===(int)$uid;
    $map=['view'=>'train.view','add'=>'records.add','verify'=>'records.verify','edit'=>'people.edit','book'=>'sessions.book'];
    $perm=$map[$level]??'';
    if(!$perm)return false;
    if($level==='verify' && $own)return false; // nobody accepts their own certificate
    if(dw_can($perm,$uid))return true;
    if($level==='view'){
        if($own)return true;
        return $team && dw_can('train.view_team',$uid);
    }
    if($team && dw_can($perm.'_team',$uid))return true;
    // Anyone on the roster can upload their own certificate (it waits for a check) and book their own seat.
    if($own && $level==='add')return true;
    if($own && $level==='book')return (bool)dw_limit(dw_org($uid),'sessions');
    return false;
}
function dw_members($org){
    return get_users(['meta_key'=>'dw_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function dw_staff($org){ return array_values(array_filter(dw_members($org),fn($m)=>dw_is_staff($m->ID))); }
function dw_managers($org){ return array_values(array_filter(dw_members($org),fn($m)=>in_array(dw_role($m->ID),['owner','admin','manager'],true))); }
function dw_member_name($uid){
    $u=$uid?get_userdata((int)$uid):null;
    return $u?$u->display_name:'Nobody';
}
function dw_is_member_of($uid,$org){ return $uid && dw_org((int)$uid)===(int)$org; }
function dw_oset($org,$key,$default=''){
    $v=dw_meta($org,$key);
    return $v===''?$default:$v;
}
function dw_sites($org){ $s=dw_meta($org,'sites'); return is_array($s) && $s?$s:DW_SITES; }
function dw_positions($org){ $p=dw_meta($org,'positions'); return is_array($p) && $p?$p:DW_POSITIONS; }
function dw_warn_days($org){ return dw_limit($org,'custom')?max(7,min(120,(int)dw_oset($org,'warn_days',DW_WARN_DAYS))):DW_WARN_DAYS; }
function dw_create_org($name,$owner,$size='1-10',$extra=[]){
    $org=dw_insert('org',0,$name,$extra+['size'=>$size,'color'=>DW_COLORS[0],'sites'=>DW_SITES,'positions'=>DW_POSITIONS,'warn_days'=>DW_WARN_DAYS,'address'=>'']);
    dw_set($org,'org',$org);
    dw_set($org,'plan',DW_TRIAL_PLAN);
    dw_set($org,'cycle','month');
    dw_set($org,'status','trialing');
    dw_set($org,'trial_ends',gmdate('Y-m-d',time()+DW_TRIAL_DAYS*DAY_IN_SECONDS));
    dw_set($org,'invoices',[]);
    update_user_meta($owner,'dw_org',$org);
    update_user_meta($owner,'dw_role','owner');
    return $org;
}

/* Courses: what has to be done, by which positions, and how often. */
function dw_courses($org,$active_only=true){
    $c=dw_posts('course',$org,['orderby'=>'title','order'=>'ASC']);
    return $active_only?array_values(array_filter($c,fn($x)=>!dw_meta($x,'archived'))):$c;
}
function dw_course_positions($course){ $a=dw_meta($course,'applies'); return is_array($a)?$a:[]; }
function dw_course_applies($course,$person){
    if(dw_meta($course,'archived') || dw_meta($person,'left'))return false;
    $a=dw_course_positions($course);
    return !$a || in_array((string)dw_meta($person,'position'),$a,true);
}
function dw_renew_label($months){
    $m=(int)$months;
    return DW_RENEWALS[$m]??($m?'Every '.$m.' months':'Once, never expires');
}
function dw_course_room($org){
    $cap=dw_limit($org,'courses');
    return $cap?max(0,$cap-count(dw_courses($org))):PHP_INT_MAX;
}

/* People */
function dw_people($org,$active_only=true){
    $p=dw_posts('person',$org,['orderby'=>'title','order'=>'ASC']);
    return $active_only?array_values(array_filter($p,fn($x)=>!dw_meta($x,'left'))):$p;
}
function dw_visible_people($org,$uid=0,$active_only=true){
    $uid=$uid?:get_current_user_id();
    return array_values(array_filter(dw_people($org,$active_only),fn($p)=>dw_can_person($p,'view',$uid)));
}
function dw_people_room($org){
    $cap=dw_limit($org,'people');
    return $cap?max(0,$cap-count(dw_people($org))):PHP_INT_MAX;
}

/* Dates */
function dw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function dw_today(){ return dw_now()->format('Y-m-d'); }
function dw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function dw_date_label($date,$fmt='M j, Y'){
    $d=dw_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function dw_days_until($date){
    $d=dw_date((string)$date);
    if(!$d)return null;
    return (int)dw_now()->setTime(0,0)->diff($d)->format('%r%a');
}
// Adds months without spilling over: Jan 31 plus one month is Feb 28 (or 29), not Mar 3.
function dw_add_months($ymd,$months){
    $d=dw_date($ymd);
    if(!$d)return '';
    $first=$d->modify('first day of this month')->modify(($months>=0?'+':'').(int)$months.' months');
    $day=min((int)$d->format('j'),(int)$first->format('t'));
    return $first->setDate((int)$first->format('Y'),(int)$first->format('n'),$day)->format('Y-m-d');
}
function dw_add_days($ymd,$days){
    $d=dw_date($ymd);
    return $d?$d->modify(($days>=0?'+':'').(int)$days.' days')->format('Y-m-d'):'';
}
function dw_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function dw_when($days){
    if($days===null)return '';
    if($days===0)return 'today';
    if($days===1)return 'tomorrow';
    if($days===-1)return 'yesterday';
    return $days>0?'in '.$days.' days':abs($days).' days ago';
}
function dw_money($n){
    $n=(float)$n;
    return '$'.number_format($n,floor($n)!=$n?2:0);
}
function dw_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}

/* The compliance engine. Each (person, course) pair the course applies to is a requirement, and its state comes from
 * the latest accepted record: valid, expiring inside the warning window, or expired. With no accepted record it is due
 * within the new-starter window, then overdue. A certificate waiting to be checked shows as pending unless the person is already valid. */
function dw_flush($org){ unset($GLOBALS['dw_idx'][(int)$org]); }
function dw_index($org){
    $org=(int)$org;
    if(isset($GLOBALS['dw_idx'][$org]))return $GLOBALS['dw_idx'][$org];
    $idx=['latest'=>[],'pending'=>[],'all'=>[]];
    $recs=dw_posts('record',$org);
    usort($recs,fn($a,$b)=>strcmp((string)dw_meta($b,'done'),(string)dw_meta($a,'done')) ?: $b->ID<=>$a->ID);
    foreach($recs as $r){
        $p=(int)dw_meta($r,'person');$c=(int)dw_meta($r,'course');
        $idx['all'][$p][$c][]=$r;
        $st=(string)dw_meta($r,'state');
        if($st==='verified' && !isset($idx['latest'][$p][$c]))$idx['latest'][$p][$c]=$r;
        if($st==='pending' && !isset($idx['pending'][$p][$c]))$idx['pending'][$p][$c]=$r;
    }
    return $GLOBALS['dw_idx'][$org]=$idx;
}
function dw_due_date($person,$course){
    $start=(string)dw_meta($person,'start');
    $added=substr((string)get_post_field('post_date',$course->ID),0,10);
    $from=max($start?:$added,$added);
    return dw_add_days($from,(int)dw_oset($course,'grace',DW_NEW_HIRE_DAYS));
}
function dw_requirement($person,$course){
    $org=(int)dw_meta($person,'org');
    $idx=dw_index($org);
    $p=$person->ID;$c=$course->ID;
    $rec=$idx['latest'][$p][$c]??null;
    $pend=$idx['pending'][$p][$c]??null;
    $out=['person'=>$p,'course'=>$c,'record'=>$rec,'pending'=>$pend,'expires'=>'','due'=>'','days'=>null];
    if($rec){
        $exp=(string)dw_meta($rec,'expires');
        $out['expires']=$exp;
        if($exp===''){$out['state']='valid';return $out;}
        $days=dw_days_until($exp);
        $out['days']=$days;
        $out['state']=$days<0?'expired':($days<=dw_warn_days($org)?'expiring':'valid');
        if($pend && $out['state']!=='valid')$out['state']='pending';
        return $out;
    }
    $due=dw_due_date($person,$course);
    $out['due']=$due;
    $out['days']=dw_days_until($due);
    $out['state']=$pend?'pending':($out['days']<0?'overdue':'due');
    return $out;
}
function dw_requirements_for($person,$courses=null){
    $courses??=dw_courses((int)dw_meta($person,'org'));
    $out=[];
    foreach($courses as $c)if(dw_course_applies($c,$person))$out[$c->ID]=dw_requirement($person,$c);
    return $out;
}
// Counts by state and the compliance rate for a set of people, optionally one course.
function dw_summary($org,$people,$courses=null){
    $courses??=dw_courses($org);
    $n=array_fill_keys(array_keys(DW_STATES),0);
    $total=0;
    foreach($people as $p)foreach($courses as $c){
        if(!dw_course_applies($c,$p))continue;
        $n[dw_requirement($p,$c)['state']]++;
        $total++;
    }
    $ok=$n['valid']+$n['expiring'];
    return ['n'=>$n,'total'=>$total,'ok'=>$ok,'rate'=>$total?(int)floor($ok/$total*100):100];
}
function dw_person_rate($person,$courses=null){
    $r=dw_requirements_for($person,$courses);
    if(!$r)return null;
    return (int)floor(count(array_filter($r,fn($x)=>in_array($x['state'],DW_COMPLIANT,true)))/count($r)*100);
}
function dw_next_expiry($person){
    $best=null;
    foreach(dw_requirements_for($person) as $r)if($r['expires'] && ($best===null || $r['expires']<$best['expires']))$best=$r;
    return $best;
}
function dw_record_label($rec){ return dw_name((int)dw_meta($rec,'course')).' for '.dw_name((int)dw_meta($rec,'person')); }
function dw_expiry_for($course,$done){
    $m=(int)dw_meta($course,'renew');
    return $m?dw_add_months($done,$m):'';
}
// Records waiting for this person to check.
function dw_review_queue($org,$uid=0){
    $uid=$uid?:get_current_user_id();
    return array_values(array_filter(dw_posts('record',$org,['meta_query'=>[['key'=>'_dw_state','value'=>'pending']]]),function($r)use($uid){
        $p=get_post((int)dw_meta($r,'person'));
        return $p && dw_can_person($p,'verify',$uid) && (int)dw_meta($r,'by')!==(int)$uid;
    }));
}

/* Sessions: a date, a time, a place and a number of seats. Each seat is an option row claimed with INSERT IGNORE,
 * so two people booking the last seat at once can't both get it. */
function dw_session_start($s){ return DateTimeImmutable::createFromFormat('Y-m-d H:i',dw_meta($s,'date').' '.dw_meta($s,'time'),wp_timezone()) ?: dw_now(); }
function dw_session_state($s){
    $st=(string)dw_meta($s,'state');
    if($st==='done' || $st==='cancelled')return $st;
    return dw_session_start($s)<dw_now()?'past':'open';
}
function dw_seat_key($s,$n){ return 'dw_seat_'.(int)(is_object($s)?$s->ID:$s).'_'.(int)$n; }
function dw_bookings($s){
    global $wpdb;
    $id=(int)(is_object($s)?$s->ID:$s);
    $rows=$wpdb->get_results($wpdb->prepare("SELECT option_name,option_value FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('dw_seat_'.$id.'_').'%'));
    $out=[];
    foreach($rows as $r){
        $n=(int)substr($r->option_name,strlen('dw_seat_'.$id.'_'));
        $out[$n]=(int)$r->option_value;
    }
    ksort($out);
    return $out;
}
function dw_booked_people($s){ return array_values(dw_bookings($s)); }
function dw_seats_left($s){ return max(0,(int)dw_meta($s,'seats')-count(dw_bookings($s))); }
// Books a person: one claim stops the same person being booked twice, then the first free seat is claimed.
function dw_book($s,$person){
    if(!dw_claim('dw_hold_'.$s->ID.'_'.$person->ID,1))return 'already';
    $seats=(int)dw_meta($s,'seats');
    for($n=1;$n<=$seats;$n++)if(dw_claim(dw_seat_key($s,$n),$person->ID))return '';
    delete_option('dw_hold_'.$s->ID.'_'.$person->ID);
    return 'full';
}
function dw_unbook($s,$person){
    foreach(dw_bookings($s) as $n=>$pid)if($pid===$person->ID)delete_option(dw_seat_key($s,$n));
    delete_option('dw_hold_'.$s->ID.'_'.$person->ID);
}
function dw_sessions($org,$upcoming=null){
    $all=dw_posts('session',$org);
    usort($all,fn($a,$b)=>dw_session_start($a)<=>dw_session_start($b));
    if($upcoming===null)return $all;
    return array_values(array_filter($all,fn($s)=>$upcoming?dw_session_state($s)==='open':dw_session_state($s)!=='open'));
}
// Upcoming sessions for a course that a person could still book.
function dw_open_sessions_for($org,$course_id){
    return array_values(array_filter(dw_sessions($org,true),fn($s)=>(int)dw_meta($s,'course')===(int)$course_id));
}
function dw_person_sessions($org,$person){
    return array_values(array_filter(dw_sessions($org,true),fn($s)=>in_array($person->ID,dw_booked_people($s),true)));
}

/* Private file storage. Certificates live under uploads/drillwren-private, which the web server refuses to serve. */
function dw_storage_dir($sub=''){
    $base=trailingslashit(wp_upload_dir(null,false)['basedir']).'drillwren-private';
    if(!is_dir($base))wp_mkdir_p($base);
    // Apache 2.4 without mod_access_compat rejects a bare "Deny from all" with a 500, so each rule is wrapped in its module check.
    $deny="<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n";
    if(!file_exists($base.'/.htaccess') || file_get_contents($base.'/.htaccess')!==$deny)file_put_contents($base.'/.htaccess',$deny);
    if(!file_exists($base.'/index.php'))file_put_contents($base.'/index.php',"<?php\n// Silence.\n");
    if($sub){
        $dir=$base.'/'.$sub;
        if(!is_dir($dir))wp_mkdir_p($dir);
        return $dir;
    }
    return $base;
}
function dw_upload_limit(){ return (int)min(DW_MAX_UPLOAD,wp_max_upload_size()); }
function dw_size_label($bytes){
    $b=(int)$bytes;
    if($b>=1048576)return rtrim(rtrim(number_format($b/1048576,1),'0'),'.').' MB';
    return max(1,(int)round($b/1024)).' KB';
}
// Checks and stores one uploaded file. Returns the file record, null when none was sent, or a string error.
function dw_store_upload($field,$org,$person){
    $f=$_FILES[$field]??null;
    if(!$f || !is_array($f) || ($f['error']??4)===UPLOAD_ERR_NO_FILE)return null;
    if(is_array($f['name']))return 'Upload one file at a time.';
    if($f['error']===UPLOAD_ERR_INI_SIZE || $f['error']===UPLOAD_ERR_FORM_SIZE || $f['size']>dw_upload_limit())return 'That file is larger than '.dw_size_label(dw_upload_limit()).'.';
    if($f['error']!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']))return 'The upload didn\'t finish. Try again.';
    $check=wp_check_filetype_and_ext($f['tmp_name'],$f['name'],DW_UPLOAD_TYPES);
    $mime=function_exists('finfo_open')?(string)finfo_file(finfo_open(FILEINFO_MIME_TYPE),$f['tmp_name']):'';
    if(!$check['ext'] || !in_array($mime,DW_UPLOAD_TYPES,true) || $mime!==$check['type'])return 'Upload a PDF, JPG or PNG file.';
    $rel=(int)$org.'/'.(int)$person.'/'.strtolower(dw_token(24)).'.'.$check['ext'];
    dw_storage_dir((int)$org.'/'.(int)$person);
    if(!move_uploaded_file($f['tmp_name'],dw_storage_dir().'/'.$rel))return 'The file couldn\'t be saved. Try again.';
    return ['file'=>$rel,'name'=>sanitize_file_name($f['name']),'mime'=>$mime,'size'=>(int)$f['size'],'at'=>current_time('mysql')];
}
function dw_delete_file($rel){
    $rel=(string)$rel;
    if($rel==='' || str_contains($rel,'..'))return;
    $path=dw_storage_dir().'/'.$rel;
    if(is_file($path))wp_delete_file($path);
}
function dw_send_file($file){
    $rel=(string)($file['file']??'');
    $path=dw_storage_dir().'/'.$rel;
    if($rel==='' || str_contains($rel,'..') || !is_file($path))wp_die('This file is no longer available.','Not found',404);
    $name=sanitize_file_name((string)($file['name']??''))?:'certificate';
    $mime=(string)($file['mime']??'')?:'application/octet-stream';
    nocache_headers();
    header('Content-Type: '.$mime);
    header('X-Content-Type-Options: nosniff');
    header('Content-Security-Policy: default-src \'none\'; sandbox');
    $inline=in_array($mime,['application/pdf','image/jpeg','image/png'],true) && dw_query('dl')!=='1';
    header('Content-Disposition: '.($inline?'inline':'attachment').'; filename="'.$name.'"');
    header('Content-Length: '.filesize($path));
    readfile($path);
    exit;
}

/* Plans and billing */
function dw_plan($org){ $p=dw_meta($org,'plan'); return isset(DW_PLANS[$p])?$p:'starter'; }
function dw_limit($org,$key){ return DW_PLANS[dw_plan($org)][$key]; }
function dw_pending_invites($org){ $inv=dw_meta($org,'invites'); return is_array($inv)?$inv:[]; }
// Staff seats: owners, admins and managers, plus open staff invites. Employee logins are free.
function dw_seats_used($org){ return count(dw_staff($org))+count(array_filter(dw_pending_invites($org),fn($i)=>$i['role']!=='employee')); }
function dw_price($plan,$cycle){ return (float)($cycle==='year'?DW_PLANS[$plan]['price_year']:DW_PLANS[$plan]['price']); }
function dw_charge($plan,$cycle){ return round(dw_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// Whether the workspace fits inside a plan's limits.
function dw_plan_fits($org,$plan){
    $p=DW_PLANS[$plan];
    $people=count(dw_people($org));
    if($p['people'] && $people>$p['people'])return 'You track '.$people.' people. '.$p['name'].' tracks '.$p['people'].'. Mark leavers as left first.';
    if($p['seats'] && dw_seats_used($org)>$p['seats'])return 'You have '.dw_seats_used($org).' staff logins and invites. '.$p['name'].' includes '.$p['seats'].'. Remove some first.';
    $courses=count(dw_courses($org));
    if($p['courses'] && $courses>$p['courses'])return 'You have '.$courses.' required courses. '.$p['name'].' allows '.$p['courses'].'. Archive some first.';
    $sites=count(dw_sites($org));
    if($p['sites'] && $sites>$p['sites'])return 'You have '.$sites.' sites. '.$p['name'].' allows '.$p['sites'].'. Merge some in Settings first.';
    if(!$p['sessions'] && dw_sessions($org,true))return 'You have upcoming training sessions. '.$p['name'].' doesn\'t include sessions. Cancel or finish them first.';
    return '';
}
// A payment provider takes over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls dw_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function dw_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('drillwren_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=dw_now();
    dw_set($org,'plan',$plan);
    dw_set($org,'cycle',$cycle);
    dw_set($org,'status',$plan==='starter'?'free':'active');
    dw_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    dw_unset($org,'cancel_at');
    if($plan!=='starter'){
        $inv=(array)dw_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>dw_charge($plan,$cycle),'number'=>'DW-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        dw_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('drillwren_plan_changed',$org,$plan,$cycle);
    return '';
}
function dw_status_label($org){
    $status=dw_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.dw_date_label(dw_meta($org,'trial_ends'),'M j');
    if(dw_meta($org,'cancel_at'))return 'Ends '.dw_date_label(dw_meta($org,'cancel_at'),'M j');
    if($status==='active')return 'Renews '.dw_date_label(dw_meta($org,'period_end'),'M j');
    return 'Free plan';
}

/* Alerts. Audience: everyone, admins (people who see all training), billing, one user (id), or "p:<person id>"
 * (admins, the person's manager and the person's own login). */
function dw_alert($org,$kind,$text,$aud='all',$extra=[]){
    return dw_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function dw_alert_visible($a,$uid){
    $aud=(string)dw_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return dw_can('train.view',$uid);
    if($aud==='billing')return dw_can('billing.manage',$uid);
    if(str_starts_with($aud,'p:')){
        $p=get_post((int)substr($aud,2));
        return $p && $p->post_type==='dw_person' && dw_can_person($p,'view',$uid);
    }
    return false;
}
function dw_alerts($org,$uid,$limit=40){
    $out=[];
    foreach(dw_posts('alert',$org,['numberposts'=>400]) as $a){
        if(dw_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function dw_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'dw_seen_alert',true);
    return count(array_filter(dw_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function dw_mail($to,$subject,$text,$link='',$org=0){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    $prefix=$org?dw_name($org):'Drillwren';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent by Drillwren training compliance");
}
function dw_mail_user($uid,$subject,$text,$link='',$org=0){
    $u=get_userdata((int)$uid);
    if(!$u || get_user_meta($u->ID,'dw_mute',true))return false;
    return dw_mail($u->user_email,$subject,$text,$link,$org);
}
// Emails about a person go to their manager and, on plans with reminders, to the person.
function dw_mail_person($person,$subject,$text,$link=''){
    $org=(int)dw_meta($person,'org');
    $mgr=(int)dw_meta($person,'manager');
    if($mgr)dw_mail_user($mgr,$subject,$text,$link?:dw_app_url('person',$person->ID),$org);
    if(!dw_limit($org,'remind'))return;
    $user=(int)dw_meta($person,'user');
    if($user && $user!==$mgr)dw_mail_user($user,$subject,$text,dw_app_url(),$org);
    elseif(!$user && is_email((string)dw_meta($person,'email')))dw_mail((string)dw_meta($person,'email'),$subject,$text,'',$org);
}

/* Slot claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function dw_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function dw_demo_key($date,$time){ return 'dw_demo_'.$date.'_'.str_replace(':','',$time); }
function dw_demo_ok($date,$time){
    $d=dw_date($date);
    if(!$d || !in_array($time,DW_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>dw_now()->modify('+2 hours') && $start<=dw_now()->modify('+'.DW_DEMO_DAYS.' days');
}
function dw_demo_calendar(){
    $out=[];
    $d=dw_now()->setTime(0,0);
    for($i=0;$i<=DW_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(DW_DEMO_TIMES,fn($t)=>dw_demo_ok($ymd,$t) && !get_option(dw_demo_key($ymd,$t))));
    }
    return $out;
}

/* The sweep: tells managers (and people, on plans with reminders) once when training enters the warning window,
 * once when it lapses and once when a new starter goes overdue; reminds people booked on tomorrow's sessions;
 * then ends trials and cancelled plans. Runs hourly and whenever an app screen loads. */
function dw_sweep_org($org,$force=false){
    if(!$force && get_transient('dw_swept_'.$org))return;
    set_transient('dw_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=dw_today();
    $courses=dw_courses($org);
    foreach(dw_people($org) as $p){
        $flags=dw_meta($p,'flags');$flags=is_array($flags)?$flags:[];
        $changed=false;
        foreach($courses as $c){
            if(!dw_course_applies($c,$p))continue;
            $r=dw_requirement($p,$c);
            $key=$c->ID;
            $sig=$r['state'].'|'.($r['record']?$r['record']->ID:0);
            if(!in_array($r['state'],['expiring','expired','overdue'],true)){if(isset($flags[$key])){unset($flags[$key]);$changed=true;}continue;}
            if(($flags[$key]??'')===$sig)continue;
            $flags[$key]=$sig;$changed=true;
            $course=dw_name($c->ID);$who=dw_name($p->ID);
            $text=match($r['state']){
                'expiring'=>$who.'\'s '.$course.' expires '.dw_date_label($r['expires']).' ('.dw_when($r['days']).').',
                'expired'=>$who.'\'s '.$course.' expired on '.dw_date_label($r['expires']).'.',
                default=>$who.' hasn\'t completed '.$course.'. It was due '.dw_date_label($r['due']).'.',
            };
            dw_alert($org,$r['state'],$text,'p:'.$p->ID,['person'=>$p->ID,'course'=>$c->ID]);
            $sessions=dw_open_sessions_for($org,$c->ID);
            dw_mail_person($p,($r['state']==='expiring'?'Renew soon: ':'Action needed: ').$course,$text.($sessions?"\n\nThe next session is ".dw_date_label(dw_meta($sessions[0],'date'),'l, F j').' at '.dw_time_label(dw_meta($sessions[0],'time')).'.':''));
        }
        if($changed)dw_set($p,'flags',$flags);
    }
    foreach(dw_sessions($org,true) as $s){
        $days=dw_days_until((string)dw_meta($s,'date'));
        if($days!==1 || dw_meta($s,'reminded'))continue;
        dw_set($s,'reminded',1);
        foreach(dw_booked_people($s) as $pid){
            $p=dw_get('person',$pid,$org);
            if(!$p)continue;
            $text=dw_name($p->ID).' is booked on '.dw_name($s->ID).' tomorrow at '.dw_time_label(dw_meta($s,'time')).', '.dw_meta($s,'location').'.';
            dw_alert($org,'session',$text,'p:'.$p->ID,['session'=>$s->ID,'person'=>$p->ID]);
            dw_mail_person($p,'Tomorrow: '.dw_name($s->ID),$text,dw_app_url('session',$s->ID));
        }
    }
    if(dw_meta($org,'status')==='trialing' && dw_meta($org,'trial_ends')<$today){
        dw_set($org,'plan','starter');
        dw_set($org,'status','free');
        dw_alert($org,'billing','Your Team trial ended and the workspace moved to Starter. Sessions, reminders and passports are paused. Choose a plan to keep them.','billing');
    }
    if(dw_meta($org,'cancel_at') && dw_meta($org,'cancel_at')<=$today){
        dw_unset($org,'cancel_at');
        dw_set($org,'plan','starter');
        dw_set($org,'status','free');
        dw_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('dw_hourly',function(){
    foreach(get_posts(['post_type'=>'dw_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)dw_sweep_org($org,true);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a record removes what hangs off it: a record's certificate, a person's records and bookings, a workspace's everything.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='dw_demo'){
        $key=dw_demo_key(dw_meta($id,'date'),dw_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='dw_record'){
        $f=dw_meta($id,'file');
        if(is_array($f))dw_delete_file($f['file']??'');
    }
    if($type==='dw_session' || $type==='dw_person'){
        global $wpdb;
        if($type==='dw_session'){
            $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",$wpdb->esc_like('dw_seat_'.$id.'_').'%',$wpdb->esc_like('dw_hold_'.$id.'_').'%'));
        }else{
            $org=(int)dw_meta($id,'org');
            foreach(dw_posts('session',$org) as $s){$p=get_post($id);if($p)dw_unbook($s,$p);}
            foreach(dw_posts('record',$org,['fields'=>'ids','meta_query'=>[['key'=>'_dw_person','value'=>$id]]]) as $r)wp_delete_post($r,true);
            $u=(int)dw_meta($id,'user');
            if($u && (int)get_user_meta($u,'dw_person',true)===(int)$id)delete_user_meta($u,'dw_person');
            $dir=dw_storage_dir().'/'.$org.'/'.$id;
            if(is_dir($dir))@rmdir($dir);
        }
    }
    if($type!=='dw_org')return;
    foreach(['session','record','person','course','alert'] as $t)foreach(dw_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(dw_members($id) as $u)foreach(['dw_org','dw_role','dw_person','dw_seen_alert','dw_mute'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(dw_pending_invites($id)) as $token)delete_option('dw_invite_'.$token);
    $dir=dw_storage_dir().'/'.$id;
    if(is_dir($dir))@rmdir($dir);
},5);
// When a login is deleted, the people they managed pass to a workspace owner, and their roster entry stays.
add_action('delete_user',function($uid){
    $org=dw_org($uid);
    if(!$org)return;
    $owner=0;
    foreach(dw_members($org) as $m)if($m->ID!==(int)$uid && dw_role($m->ID)==='owner'){$owner=$m->ID;break;}
    foreach(dw_posts('person',$org,['fields'=>'ids','meta_query'=>[['key'=>'_dw_manager','value'=>(int)$uid]]]) as $id)dw_set($id,'manager',$owner);
    foreach(dw_posts('person',$org,['fields'=>'ids','meta_query'=>[['key'=>'_dw_user','value'=>(int)$uid]]]) as $id)dw_unset($id,'user');
});

require __DIR__.'/actions.php';
if(is_admin() || defined('DW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
