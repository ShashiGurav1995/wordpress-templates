<?php
/*
Plugin Name: Dayglint Leave
Description: Leave and attendance for small teams: workspaces, role permissions, leave requests with approvals and balances, clock in and out, a shared kiosk, team calendar, alerts, demo booking and a per-person plan structure ready for billing.
Version: 1.1.0
Requires PHP: 8.1
Text Domain: daysprig
*/
defined('ABSPATH') || exit;

const DS_INDUSTRIES=[
    'cafe'=>['Cafés & bakeries','coffee'],
    'restaurant'=>['Restaurants','utensils'],
    'salon'=>['Salons & studios','scissors'],
    'clinic'=>['Clinics & practices','stethoscope'],
    'retail'=>['Shops & retail','store'],
    'trades'=>['Workshops & trades','wrench'],
    'agency'=>['Agencies & offices','laptop'],
    'nonprofit'=>['Nonprofits','hand-heart'],
];
// Workspace role => [label, what it is for, permissions].
const DS_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its policies.',['leave.request','clock','leave.approve_any','attendance.view_all','attendance.edit','policy.edit','team.manage','settings.edit','reports.export','billing.manage']],
    'admin'=>['Admin','Approves leave for everyone, fixes timesheets and manages people and policies.',['leave.request','clock','leave.approve_any','attendance.view_all','attendance.edit','policy.edit','team.manage','settings.edit','reports.export']],
    'manager'=>['Manager','Approves leave and checks attendance for their own team.',['leave.request','clock','leave.approve_team','attendance.view_team']],
    'member'=>['Member','Requests leave, clocks in and out and sees who is off.',['leave.request','clock']],
];
const DS_PERMISSIONS=[
    'leave.request'=>'Request leave and see the team calendar',
    'clock'=>'Clock in and out',
    'leave.approve_team'=>'Approve leave for their own team',
    'leave.approve_any'=>'Approve leave for everyone',
    'attendance.view_team'=>'See their team\'s attendance',
    'attendance.view_all'=>'See everyone\'s attendance',
    'attendance.edit'=>'Fix timesheet entries',
    'policy.edit'=>'Edit leave types, allowances and holidays',
    'team.manage'=>'Invite people and change roles',
    'settings.edit'=>'Change workspace settings',
    'reports.export'=>'Export leave and timesheets',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and per-person prices. "seat_year" is the monthly price per person when billed yearly. 0 means no limit.
const DS_PLANS=[
    'sprout'=>['name'=>'Sprout','seat'=>0,'seat_year'=>0,'people'=>5,'types'=>3,'managers'=>false,'export'=>false,'kiosk'=>false,'carryover'=>false,
        'blurb'=>'For a crew of up to five moving leave off the paper calendar.',
        'features'=>['Up to 5 people','3 leave types with balances','Leave requests and approvals','Clock in and out from any phone','Shared team calendar']],
    'team'=>['name'=>'Team','seat'=>4,'seat_year'=>3.2,'people'=>50,'types'=>0,'managers'=>true,'export'=>true,'kiosk'=>false,'carryover'=>false,
        'blurb'=>'For a growing team with a manager or two.',
        'features'=>['Up to 50 people','Unlimited leave types','Managers approve for their own team','Managers see their team\'s timesheets','Payroll-ready CSV exports']],
    'grove'=>['name'=>'Grove','seat'=>7,'seat_year'=>5.6,'people'=>250,'types'=>0,'managers'=>true,'export'=>true,'kiosk'=>true,'carryover'=>true,
        'blurb'=>'For multi-site teams that clock in on a shared tablet.',
        'features'=>['Everything in Team','Up to 250 people','Shared kiosk with PIN clock-in','Carry unused vacation into next year','Priority support']],
];
const DS_TRIAL_DAYS=14;
const DS_TRIAL_PLAN='team';
const DS_STATES=['pending'=>'Pending','approved'=>'Approved','declined'=>'Declined','cancelled'=>'Cancelled'];
const DS_COLORS=['amber'=>'#E8A21A','sky'=>'#3B78DE','plum'=>'#8B5CF6','rose'=>'#DF4F78','mint'=>'#1E9E68','teal'=>'#0F93A0','slate'=>'#69737F'];
const DS_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const DS_DEFAULT_TYPES=[
    'vacation'=>['label'=>'Vacation','color'=>'amber','days'=>15,'paid'=>true,'approval'=>true,'icon'=>'tree-palm'],
    'sick'=>['label'=>'Sick','color'=>'sky','days'=>6,'paid'=>true,'approval'=>false,'icon'=>'thermometer'],
    'personal'=>['label'=>'Personal','color'=>'plum','days'=>3,'paid'=>true,'approval'=>true,'icon'=>'sun'],
    'unpaid'=>['label'=>'Unpaid','color'=>'slate','days'=>0,'paid'=>false,'approval'=>true,'icon'=>'briefcase'],
];
const DS_TYPE_ICONS=['tree-palm','thermometer','sun','briefcase','baby','heart-pulse','plane','book-open','umbrella','house','flag','sprout'];
const DS_DEMO_DAYS=21;
const DS_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const DS_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare leave and attendance tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Leave and attendance guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function ds_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'daysprig','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('ds_org',['label'=>'Workspaces']+$hidden);
    register_post_type('ds_leave',['label'=>'Leave requests','delete_with_user'=>true]+$hidden);
    register_post_type('ds_day',['label'=>'Timesheet days','delete_with_user'=>true]+$hidden);
    register_post_type('ds_alert',['label'=>'Alerts']+$hidden);
    register_post_type('ds_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?ds_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?ds_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?ds_app=$matches[1]&ds_id=$matches[2]','top');
    add_rewrite_rule('^kiosk/([A-Za-z0-9]{32})/?$','index.php?ds_kiosk=$matches[1]','top');
}
add_action('init','ds_register');
add_filter('query_vars',fn($v)=>array_merge($v,['ds_app','ds_id','ds_kiosk']));

register_activation_hook(__FILE__,function(){
    ds_register();
    add_role('ds_member','Dayglint member',['read'=>true]);
    foreach(DS_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(DS_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('ds_daily'))wp_schedule_event(time()+300,'hourly','ds_daily');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('ds_daily');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(ds_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?ds_app_url():$to,10,3);

/* URLs and request helpers */
function ds_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function ds_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url($path));
}
function ds_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function ds_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function ds_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function ds_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v):[];
}
function ds_num($v,$min=0,$max=1e9){
    $n=is_numeric($v)?(float)$v:0.0;
    return max($min,min($max,round($n,2)));
}

/* Storage */
function ds_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_ds_'.$key,true); }
function ds_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_ds_'.$key,is_string($value)?wp_slash($value):$value); }
function ds_posts($type,$org,$args=[]){
    $meta=[['key'=>'_ds_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'ds_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function ds_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'ds_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    ds_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)ds_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the current workspace.
function ds_get($type,$id,$org=null){
    $org??=ds_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='ds_'.$type && (int)ds_meta($p,'org')===(int)$org) ? $p : null;
}

/* Workspace, membership and permissions */
// Raw title: get_the_title() would prefix private posts with "Private:".
function ds_name($id){ return get_post_field('post_title',$id); }
function ds_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'ds_org',true):0;
    return $org && get_post_type($org)==='ds_org' ? $org : 0;
}
function ds_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'ds_role',true);
    return isset(DS_ROLES[$r])?$r:'member';
}
function ds_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !($org=ds_org($uid)))return false;
    if(!in_array($perm,DS_ROLES[ds_role($uid)][2],true))return false;
    // Managers only exist on plans that include them; on Sprout they act as members.
    if(in_array($perm,['leave.approve_team','attendance.view_team'],true) && !ds_limit($org,'managers'))return false;
    return true;
}
function ds_members($org){
    return get_users(['meta_key'=>'ds_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function ds_team_of($uid){ return (string)get_user_meta($uid,'ds_team',true); }
// Who this user may approve leave for, and whose attendance they may see.
function ds_can_approve_for($author,$uid=0){
    $uid=$uid?:get_current_user_id();
    $org=ds_org($uid);
    if(!$org || ds_org($author)!==$org)return false;
    if((int)$author===(int)$uid){
        // Nobody approves their own leave, unless no one else in the workspace could.
        foreach(ds_members($org) as $m)if($m->ID!==(int)$uid && ds_can('leave.approve_any',$m->ID))return false;
        return ds_can('leave.approve_any',$uid);
    }
    if(ds_can('leave.approve_any',$uid))return true;
    return ds_can('leave.approve_team',$uid) && ds_team_of($uid)!=='' && ds_team_of($uid)===ds_team_of($author);
}
function ds_can_see_attendance($member,$uid=0){
    $uid=$uid?:get_current_user_id();
    if((int)$member===(int)$uid)return true;
    if(ds_org($member)!==ds_org($uid))return false;
    if(ds_can('attendance.view_all',$uid))return true;
    return ds_can('attendance.view_team',$uid) && ds_team_of($uid)!=='' && ds_team_of($uid)===ds_team_of($member);
}
function ds_is_approver($uid=0){ return ds_can('leave.approve_any',$uid) || ds_can('leave.approve_team',$uid); }
function ds_oset($org,$key,$default=''){
    $v=ds_meta($org,$key);
    return $v===''?$default:$v;
}
function ds_workspace_defaults(){
    return ['work_days'=>['Mon','Tue','Wed','Thu','Fri'],'start_time'=>'09:00','end_time'=>'17:00','grace'=>10,'max_off'=>2,'carry_cap'=>5,
        'types'=>DS_DEFAULT_TYPES,'teams'=>['Everyone']];
}
function ds_create_org($name,$owner,$industry,$extra=[]){
    $org=ds_insert('org',0,$name,$extra+ds_workspace_defaults()+['industry'=>$industry]);
    ds_set($org,'org',$org);
    ds_set($org,'plan',DS_TRIAL_PLAN);
    ds_set($org,'cycle','month');
    ds_set($org,'status','trialing');
    ds_set($org,'trial_ends',gmdate('Y-m-d',time()+DS_TRIAL_DAYS*DAY_IN_SECONDS));
    ds_set($org,'invoices',[]);
    ds_set($org,'kiosk',wp_generate_password(32,false));
    $y=(int)ds_now()->format('Y');
    ds_set($org,'holidays',array_merge(ds_federal_holidays($y),ds_federal_holidays($y+1)));
    update_user_meta($owner,'ds_org',$org);
    update_user_meta($owner,'ds_role','owner');
    update_user_meta($owner,'ds_team',ds_teams($org)[0]);
    return $org;
}
function ds_teams($org){
    $t=ds_meta($org,'teams');
    return is_array($t) && $t?array_values($t):['Everyone'];
}

/* Leave types and holidays */
function ds_types($org){
    $t=ds_meta($org,'types');
    return is_array($t) && $t?$t:DS_DEFAULT_TYPES;
}
function ds_type($org,$key){ return ds_types($org)[$key]??null; }
function ds_color($key){ return DS_COLORS[$key]??DS_COLORS['slate']; }
function ds_holidays($org){
    $h=ds_meta($org,'holidays');
    $h=is_array($h)?$h:[];
    usort($h,fn($a,$b)=>strcmp($a['date'],$b['date']));
    return $h;
}
function ds_holiday_map($org){
    $out=[];
    foreach(ds_holidays($org) as $h)$out[$h['date']]=$h['name'];
    return $out;
}
function ds_is_workday($org,$ymd,$map=null){
    $d=ds_date($ymd);
    if(!$d || !in_array($d->format('D'),(array)ds_oset($org,'work_days',DS_DAYS),true))return false;
    $map??=ds_holiday_map($org);
    return !isset($map[$ymd]);
}
// Working days a request uses: work days that aren't holidays, or half a day.
function ds_leave_days($org,$start,$end,$half=''){
    $s=ds_date($start);$e=ds_date($end);
    if(!$s || !$e || $e<$s)return 0.0;
    $map=ds_holiday_map($org);
    if($half && $start===$end)return ds_is_workday($org,$start,$map)?0.5:0.0;
    $n=0;
    for($d=$s;$d<=$e;$d=$d->modify('+1 day'))if(ds_is_workday($org,$d->format('Y-m-d'),$map))$n++;
    return (float)$n;
}

/* Balances. Nothing is stored: each balance is recomputed from the policy and the requests, so it can't drift. */
function ds_leave_in_year($org,$uid,$year,$states=['approved','pending'],$type=''){
    $mq=[['key'=>'_ds_year','value'=>(int)$year],['key'=>'_ds_state','value'=>$states,'compare'=>'IN']];
    if($type)$mq[]=['key'=>'_ds_type','value'=>$type];
    return ds_posts('leave',$org,['author'=>(int)$uid,'meta_query'=>$mq]);
}
function ds_adjustment($uid,$year,$type){
    $a=get_user_meta($uid,'ds_adjust',true);
    return (float)($a[$year][$type]??0);
}
function ds_carryover($org,$uid,$year,$type){
    if($type!=='vacation' || !ds_limit($org,'carryover'))return 0.0;
    $t=ds_type($org,$type);
    if(!$t || !$t['days'])return 0.0;
    $taken=array_sum(array_map(fn($l)=>(float)ds_meta($l,'days'),ds_leave_in_year($org,$uid,$year-1,['approved'],$type)));
    $left=(float)$t['days']+ds_adjustment($uid,$year-1,$type)-$taken;
    return max(0.0,min((float)ds_oset($org,'carry_cap',5),$left));
}
function ds_balance($org,$uid,$type,$year=null){
    $year??=(int)ds_now()->format('Y');
    $t=ds_type($org,$type);
    $taken=0.0;$pending=0.0;
    foreach(ds_leave_in_year($org,$uid,$year,['approved','pending'],$type) as $l){
        if(ds_meta($l,'state')==='approved')$taken+=(float)ds_meta($l,'days');
        else $pending+=(float)ds_meta($l,'days');
    }
    if(!$t || !(float)$t['days'])return ['limited'=>false,'allowance'=>0,'taken'=>$taken,'pending'=>$pending,'left'=>null,'available'=>null,'carry'=>0];
    $carry=ds_carryover($org,$uid,$year,$type);
    $allow=(float)$t['days']+ds_adjustment($uid,$year,$type)+$carry;
    return ['limited'=>true,'allowance'=>$allow,'taken'=>$taken,'pending'=>$pending,'left'=>$allow-$taken,'available'=>$allow-$taken-$pending,'carry'=>$carry];
}
function ds_days_label($n){
    $n=(float)$n;
    $s=floor($n)==$n?number_format($n):rtrim(rtrim(number_format($n,1),'0'),'.');
    return $s.' '.(abs($n)==1.0?'day':'days');
}

/* Who is off. Approved leave on a date, optionally across a range. */
function ds_off_between($org,$from,$to,$states=['approved']){
    return ds_posts('leave',$org,['orderby'=>'meta_value','meta_key'=>'_ds_start','order'=>'ASC','meta_query'=>[
        ['key'=>'_ds_state','value'=>$states,'compare'=>'IN'],
        ['key'=>'_ds_start','value'=>$to,'compare'=>'<='],
        ['key'=>'_ds_end','value'=>$from,'compare'=>'>='],
    ]]);
}
// For each work day in a request, how many other people are already off. Used for the coverage rule.
function ds_coverage($org,$leave){
    $start=ds_meta($leave,'start');$end=ds_meta($leave,'end');
    $counts=[];
    $map=ds_holiday_map($org);
    foreach(ds_off_between($org,$start,$end) as $o){
        if($o->ID===$leave->ID || (int)$o->post_author===(int)$leave->post_author)continue;
        $s=max($start,ds_meta($o,'start'));$e=min($end,ds_meta($o,'end'));
        for($d=ds_date($s);$d && $d<=ds_date($e);$d=$d->modify('+1 day')){
            $k=$d->format('Y-m-d');
            if(ds_is_workday($org,$k,$map))$counts[$k][]=(int)$o->post_author;
        }
    }
    foreach($counts as $k=>$v)$counts[$k]=array_values(array_unique($v));
    return $counts;
}
function ds_coverage_clash($org,$leave){
    $max=(int)ds_oset($org,'max_off',0);
    if($max<1)return [];
    return array_filter(ds_coverage($org,$leave),fn($people)=>count($people)>=$max);
}
function ds_history($post,$text,$uid=0){
    add_post_meta($post->ID??$post,'_ds_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>$uid]);
}

/* Per-user locks, so two approvals for the same person can't both pass the balance check. */
function ds_lock($key){
    $name='ds_lock_'.$key;
    if(add_option($name,time(),'',false))return $name;
    if((int)get_option($name)<time()-30){ delete_option($name); return add_option($name,time(),'',false)?$name:''; }
    return '';
}
function ds_unlock($name){ if($name)delete_option($name); }

/* Attendance. One record per person per day; clocking back in after clocking out counts the gap as a break. */
function ds_day_record($org,$uid,$ymd){
    $r=ds_posts('day',$org,['author'=>(int)$uid,'numberposts'=>1,'meta_query'=>[['key'=>'_ds_date','value'=>$ymd]]]);
    return $r?$r[0]:null;
}
function ds_minutes($hm){
    if(!is_string($hm) || !preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/',$hm,$m))return null;
    return (int)$m[1]*60+(int)$m[2];
}
function ds_worked($day){
    $in=ds_minutes(ds_meta($day,'in'));
    $out=ds_meta($day,'out');
    if($in===null)return 0;
    $end=$out!==''?ds_minutes($out):null;
    if($end===null){
        // Still clocked in: count up to now if the record is today's.
        if(ds_meta($day,'date')!==ds_now()->format('Y-m-d'))return 0;
        $end=(int)ds_now()->format('G')*60+(int)ds_now()->format('i');
    }
    return max(0,$end-$in-(int)ds_meta($day,'break'));
}
function ds_hm($minutes){
    $m=max(0,(int)round($minutes));
    return intdiv($m,60).'h '.str_pad((string)($m%60),2,'0',STR_PAD_LEFT).'m';
}
function ds_time_label($hm){
    $m=ds_minutes($hm);
    if($m===null)return '';
    return (new DateTimeImmutable('today '.$hm,wp_timezone()))->format('g:i a');
}
function ds_is_late($org,$ymd,$hm){
    if(!ds_is_workday($org,$ymd))return false;
    $start=ds_minutes(ds_oset($org,'start_time','09:00'));
    $in=ds_minutes($hm);
    return $in!==null && $start!==null && $in>$start+(int)ds_oset($org,'grace',10);
}
function ds_clock($org,$uid,$source='web'){
    $now=ds_now();
    $ymd=$now->format('Y-m-d');$hm=$now->format('H:i');
    $lock=ds_lock('clock_'.$uid);
    if(!$lock)return ['error'=>'Hold on, your last tap is still being saved.'];
    $day=ds_day_record($org,$uid,$ymd);
    $u=get_userdata($uid);
    if(!$day){
        $late=ds_is_late($org,$ymd,$hm);
        $id=ds_insert('day',$org,$u->display_name.', '.$ymd,['date'=>$ymd,'in'=>$hm,'out'=>'','break'=>0,'late'=>$late?1:0,'source'=>$source],['post_author'=>$uid]);
        ds_unlock($lock);
        if($late){
            $mins=ds_minutes($hm)-ds_minutes(ds_oset($org,'start_time','09:00'));
            ds_alert($org,'late',$u->display_name.' clocked in '.$mins.' minutes late at '.ds_time_label($hm),'approvers',['member'=>$uid,'link'=>'attendance']);
        }
        return ['state'=>'in','day'=>$id,'at'=>$hm,'late'=>$late];
    }
    if(ds_meta($day,'out')===''){
        ds_set($day,'out',$hm);
        ds_set($day,'source_out',$source);
        ds_unlock($lock);
        return ['state'=>'out','day'=>$day->ID,'at'=>$hm,'worked'=>ds_worked($day)];
    }
    // Back from a break.
    $gap=max(0,ds_minutes($hm)-ds_minutes(ds_meta($day,'out')));
    ds_set($day,'break',(int)ds_meta($day,'break')+$gap);
    ds_set($day,'out','');
    ds_unlock($lock);
    return ['state'=>'in','day'=>$day->ID,'at'=>$hm,'resumed'=>true];
}

/* Plans and billing */
function ds_plan($org){
    $p=ds_meta($org,'plan');
    return isset(DS_PLANS[$p])?$p:'sprout';
}
function ds_limit($org,$key){ return DS_PLANS[ds_plan($org)][$key]; }
function ds_pending_invites($org){
    $inv=ds_meta($org,'invites');
    return is_array($inv)?$inv:[];
}
function ds_seats_used($org){ return count(ds_members($org))+count(ds_pending_invites($org)); }
function ds_seat_price($plan,$cycle){ return (float)($cycle==='year'?DS_PLANS[$plan]['seat_year']:DS_PLANS[$plan]['seat']); }
function ds_charge($plan,$cycle,$people){
    $people=max(1,(int)$people);
    return round(ds_seat_price($plan,$cycle)*$people*($cycle==='year'?12:1),2);
}
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls ds_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function ds_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('daysprig_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=ds_now();
    ds_set($org,'plan',$plan);
    ds_set($org,'cycle',$cycle);
    ds_set($org,'status',$plan==='sprout'?'free':'active');
    ds_set($org,'period_end',$plan==='sprout'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    delete_post_meta($org,'_ds_cancel_at');
    if($plan!=='sprout'){
        $people=count(ds_members($org));
        $inv=(array)ds_meta($org,'invoices');
        $serial=max(count($inv),(int)ds_meta($org,'invoice_serial'))+1;
        ds_set($org,'invoice_serial',$serial);
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'people'=>$people,'amount'=>ds_charge($plan,$cycle,$people),'number'=>'DG-'.$org.'-'.$serial,'status'=>$paid?'Paid':'Paid (test mode)']);
        ds_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('daysprig_plan_changed',$org,$plan,$cycle);
    return '';
}
function ds_status_label($org){
    $status=ds_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.ds_date_label(ds_meta($org,'trial_ends'));
    if(ds_meta($org,'cancel_at'))return 'Cancels '.ds_date_label(ds_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.ds_date_label(ds_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates */
function ds_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function ds_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function ds_date_label($date,$fmt='M j'){
    $d=ds_date((string)$date);
    return $d?$d->format($fmt):'';
}
function ds_range_label($start,$end,$half=''){
    if($start===$end)return ds_date_label($start,'D, M j').($half?' ('.($half==='am'?'morning':'afternoon').')':'');
    $s=ds_date($start);$e=ds_date($end);
    if(!$s || !$e)return '';
    return $s->format('M')===$e->format('M')?$s->format('M j').' to '.$e->format('j'):$s->format('M j').' to '.$e->format('M j');
}
function ds_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function ds_money($n){
    $n=(float)$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),floor($n)!=$n?2:0);
}
// US federal holidays as observed (Saturday moves to Friday, Sunday to Monday), from 5 U.S.C. 6103.
function ds_federal_holidays($year){
    $y=(int)$year;
    $fixed=fn($m,$d)=>new DateTimeImmutable(sprintf('%04d-%02d-%02d',$y,$m,$d),wp_timezone());
    $rel=fn($s)=>new DateTimeImmutable($s.' '.$y,wp_timezone());
    $list=[
        ["New Year's Day",$fixed(1,1),true],
        ['Birthday of Martin Luther King, Jr.',$rel('third monday of january'),false],
        ["Washington's Birthday",$rel('third monday of february'),false],
        ['Memorial Day',$rel('last monday of may'),false],
        ['Juneteenth National Independence Day',$fixed(6,19),true],
        ['Independence Day',$fixed(7,4),true],
        ['Labor Day',$rel('first monday of september'),false],
        ['Columbus Day',$rel('second monday of october'),false],
        ['Veterans Day',$fixed(11,11),true],
        ['Thanksgiving Day',$rel('fourth thursday of november'),false],
        ['Christmas Day',$fixed(12,25),true],
    ];
    $next=new DateTimeImmutable(($y+1).'-01-01',wp_timezone());
    if($next->format('D')==='Sat')$list[]=["New Year's Day",$next,true];
    $out=[];
    foreach($list as [$name,$d,$movable]){
        $obs=$d;
        if($movable && $d->format('D')==='Sat')$obs=$d->modify('-1 day');
        if($movable && $d->format('D')==='Sun')$obs=$d->modify('+1 day');
        if((int)$obs->format('Y')!==$y)continue;
        $out[]=['date'=>$obs->format('Y-m-d'),'name'=>$name.($obs!=$d?' (observed)':''),'actual'=>$d->format('Y-m-d')];
    }
    return $out;
}

/* Alerts. Each alert has an audience: everyone, approvers, admins or one person. Each user tracks the highest alert id they've seen. */
function ds_alert($org,$kind,$text,$aud='all',$extra=[]){
    if(isset($extra['member']) && !isset($extra['team']))$extra['team']=ds_team_of($extra['member']);
    return ds_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function ds_alert_visible($a,$uid){
    $aud=(string)ds_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return ds_can('team.manage',$uid);
    if($aud==='billing')return ds_can('billing.manage',$uid);
    if($aud==='approvers'){
        if((int)ds_meta($a,'member')===(int)$uid)return false;
        if(ds_can('leave.approve_any',$uid))return true;
        return ds_can('leave.approve_team',$uid) && ds_meta($a,'team')!=='' && ds_meta($a,'team')===ds_team_of($uid) && (int)ds_meta($a,'member')!==(int)$uid;
    }
    return false;
}
function ds_alerts($org,$uid,$limit=30){
    $out=[];
    foreach(ds_posts('alert',$org,['numberposts'=>200]) as $a){
        if(ds_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function ds_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'ds_seen_alert',true);
    return count(array_filter(ds_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function ds_mail($to,$subject,$text,$link=''){
    if(!$to || str_ends_with($to,'.invalid'))return;
    wp_mail($to,'[Dayglint] '.$subject,$text.($link?"\n\n".$link:''));
}
function ds_approvers_for($author){
    $org=ds_org($author);
    return array_filter(ds_members($org),fn($m)=>$m->ID!==(int)$author && ds_can_approve_for($author,$m->ID));
}

/* Demo calls booked from the marketing site. Each time slot is one option row, so add_option() can only succeed once. */
function ds_demo_ok($date,$time){
    $d=ds_date($date);
    if(!$d || !in_array($time,DS_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>ds_now()->modify('+2 hours') && $start<=ds_now()->modify('+'.DS_DEMO_DAYS.' days');
}
function ds_demo_taken($date,$time){ return (bool)get_option('ds_demo_'.$date.'_'.str_replace(':','',$time)); }
function ds_demo_calendar(){
    $out=[];
    $d=ds_now()->setTime(0,0);
    for($i=0;$i<=DS_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(DS_DEMO_TIMES,fn($t)=>ds_demo_ok($ymd,$t) && !ds_demo_taken($ymd,$t)));
    }
    return $out;
}

/* Sweeps: close shifts nobody clocked out of, end trials and cancelled plans. Runs hourly and when an app screen loads. */
function ds_sweep_org($org){
    if(get_transient('ds_swept_'.$org))return;
    set_transient('ds_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=ds_now()->format('Y-m-d');
    foreach(ds_posts('day',$org,['meta_query'=>[['key'=>'_ds_out','value'=>''],['key'=>'_ds_date','value'=>$today,'compare'=>'<']]]) as $day){
        $end=ds_oset($org,'end_time','17:00');
        if(ds_minutes($end)<=ds_minutes(ds_meta($day,'in')))$end=ds_meta($day,'in');
        ds_set($day,'out',$end);
        ds_set($day,'auto_out',1);
        $uid=(int)$day->post_author;
        $who=get_userdata($uid);
        if(!$who)continue;
        $when=ds_date_label(ds_meta($day,'date'),'D, M j');
        ds_alert($org,'missed','You didn\'t clock out on '.$when.'. Dayglint closed the shift at '.ds_time_label($end).'; ask an admin to fix it if that\'s wrong.',$uid,['link'=>'attendance']);
        ds_alert($org,'missed',$who->display_name.' didn\'t clock out on '.$when.'. The shift was closed at '.ds_time_label($end).'.','approvers',['member'=>$uid,'link'=>'attendance']);
    }
    if(ds_meta($org,'status')==='trialing' && ds_meta($org,'trial_ends')<$today){
        ds_set($org,'plan','sprout');
        ds_set($org,'status','free');
        ds_alert($org,'billing','Your Team trial ended and the workspace moved to Sprout. Choose a plan to keep managers, exports and more than five people.','billing');
    }
    if(ds_meta($org,'cancel_at') && ds_meta($org,'cancel_at')<=$today){
        delete_post_meta($org,'_ds_cancel_at');
        ds_set($org,'plan','sprout');
        ds_set($org,'status','free');
        ds_alert($org,'billing','Your paid plan ended and the workspace moved to Sprout.','billing');
    }
}
add_action('ds_daily',function(){
    foreach(get_posts(['post_type'=>'ds_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)ds_sweep_org($org);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a workspace removes everything stored under it.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='ds_demo'){
        $key='ds_demo_'.ds_meta($id,'date').'_'.str_replace(':','',ds_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type!=='ds_org')return;
    foreach(['leave','day','alert'] as $t)foreach(ds_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(ds_members($id) as $u)foreach(['ds_org','ds_role','ds_team','ds_pin','ds_adjust','ds_seen_alert'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(ds_pending_invites($id)) as $token)delete_option('ds_invite_'.$token);
},5);

require __DIR__.'/actions.php';
if(is_admin() || defined('DS_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
