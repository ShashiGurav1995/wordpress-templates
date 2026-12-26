<?php
/*
Plugin Name: Replyfern Core
Description: WhatsApp-first shared support inbox: workspaces, role permissions, inboxes and routing, conversations with the 24-hour reply window, quick replies, message templates, assignment, internal notes, first-response targets, satisfaction ratings, contacts, alerts, reports, CSV export, demo booking and billing-ready plans. Needs the Replyfern theme.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: replyfern
*/
defined('ABSPATH') || exit;

// Workspace role => [label, what it is for, permissions].
const RF_ROLES=[
    'owner'=>['Owner','Runs the workspace, its numbers and its plan.',['conv.view','conv.note','conv.reply','conv.take','conv.assign','conv.delete','contacts.edit','replies.edit','inboxes.edit','reports.view','team.manage','settings.edit','data.export','billing.manage']],
    'admin'=>['Supervisor','Runs the inbox day to day: assigns work, keeps replies and templates tidy, watches response times.',['conv.view','conv.note','conv.reply','conv.take','conv.assign','conv.delete','contacts.edit','replies.edit','inboxes.edit','reports.view','team.manage','settings.edit','data.export']],
    'agent'=>['Agent','Answers customers, takes new conversations and hands them over with a note.',['conv.view','conv.note','conv.reply','conv.take','contacts.edit']],
    'viewer'=>['Viewer','Reads conversations and reports, and leaves notes for the team. Never messages customers.',['conv.view','conv.note','reports.view']],
];
const RF_PERMISSIONS=[
    'conv.view'=>'Read conversations in the shared inbox',
    'conv.note'=>'Add internal notes and @mention teammates',
    'conv.reply'=>'Reply to customers and send templates',
    'conv.take'=>'Take unassigned conversations and change their status',
    'conv.assign'=>'Assign anyone\'s conversations and move them between inboxes',
    'conv.delete'=>'Block contacts, mark spam and delete conversations',
    'contacts.edit'=>'Add and edit contacts',
    'replies.edit'=>'Manage quick replies and message templates',
    'inboxes.edit'=>'Set up inboxes, numbers, routing and business hours',
    'reports.view'=>'See reports on response times and ratings',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'data.export'=>'Export conversations and contacts as CSV',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices for the workspace. "price_year" is the monthly price billed yearly. 0 means no limit.
const RF_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'seats'=>3,'numbers'=>1,'inboxes'=>2,'replies'=>15,'templates'=>3,
        'sla'=>false,'csat'=>false,'reports'=>false,'hours'=>false,'csv'=>false,'auto'=>false,'hook'=>false,
        'blurb'=>'For a small business moving its WhatsApp off one shared phone.',
        'features'=>['3 teammates','1 WhatsApp number','2 inboxes','Assignment and internal notes','15 quick replies and 3 templates','24-hour window guard']],
    'growth'=>['name'=>'Growth','price'=>39,'price_year'=>31,'seats'=>10,'numbers'=>2,'inboxes'=>0,'replies'=>0,'templates'=>0,
        'sla'=>true,'csat'=>true,'reports'=>true,'hours'=>true,'csv'=>true,'auto'=>false,'hook'=>false,
        'blurb'=>'For a team that answers all day and wants to know how fast.',
        'features'=>['10 teammates','2 WhatsApp numbers','Unlimited inboxes, quick replies and templates','First-response targets and alerts','Business hours and away replies','Ratings, reports and CSV export']],
    'scale'=>['name'=>'Scale','price'=>99,'price_year'=>79,'seats'=>30,'numbers'=>5,'inboxes'=>0,'replies'=>0,'templates'=>0,
        'sla'=>true,'csat'=>true,'reports'=>true,'hours'=>true,'csv'=>true,'auto'=>true,'hook'=>true,
        'blurb'=>'For several locations or shifts sharing the load.',
        'features'=>['Everything in Growth','30 teammates','5 WhatsApp numbers','Automatic assignment by workload','Webhook for your WhatsApp provider','Priority support']],
];
const RF_TRIAL_DAYS=14;
const RF_TRIAL_PLAN='growth';
const RF_STATUSES=['open'=>'Open','pending'=>'Waiting on customer','resolved'=>'Resolved','spam'=>'Spam'];
const RF_PRIORITIES=['normal'=>'Normal','high'=>'High','urgent'=>'Urgent'];
const RF_WINDOW_HOURS=24;   // WhatsApp's customer service window: free-form replies only within 24 hours of the customer's last message
const RF_WINDOW_WARN=2;     // hours before the window closes when the assignee is alerted
const RF_SLA_TARGETS=[5=>'5 minutes',15=>'15 minutes',30=>'30 minutes',60=>'1 hour',240=>'4 hours'];
const RF_PENDING_DAYS=[0=>'Never',2=>'After 2 days',3=>'After 3 days',7=>'After 7 days'];
const RF_COLORS=['violet'=>'#5B3FD6','fern'=>'#1F8F5F','amber'=>'#C98212','coral'=>'#D2453A','sky'=>'#2B78C5','plum'=>'#9A3E8E','slate'=>'#56607A'];
const RF_INBOXES=[
    'Support'=>['color'=>'violet','about'=>'Questions, problems and anything that doesn\'t fit elsewhere.','auto'=>0,'keywords'=>''],
    'Sales'=>['color'=>'fern','about'=>'Prices, availability and orders.','auto'=>0,'keywords'=>'price, cost, buy, order, quote, stock'],
];
const RF_TEMPLATE_CATS=['utility'=>'Utility: confirmations, reminders and updates','marketing'=>'Marketing: offers and announcements'];
const RF_TEMPLATE_STATES=['draft'=>'Draft','pending'=>'Waiting for approval','approved'=>'Approved','rejected'=>'Rejected'];
const RF_SIZES=['1-5'=>'1 to 5 people','6-15'=>'6 to 15','16-50'=>'16 to 50','51+'=>'More than 50'];
const RF_DAYS=[1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',7=>'Sun'];
const RF_MAX_MSGS=400;      // newest messages kept per conversation
const RF_DEMO_DAYS=21;
const RF_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const RF_STARTER_REPLIES=[
    ['/hi','Greeting','Hi {name}, thanks for messaging {business}. This is {agent}. How can I help?'],
    ['/hours','Opening hours','We\'re open Monday to Friday, 9 am to 6 pm. Message us any time and we\'ll reply when we\'re back.'],
    ['/thanks','Closing','Glad we could help, {name}. Message us here any time.'],
];
const RF_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare WhatsApp support tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'WhatsApp support guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function rf_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'replyfern','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('rf_org',['label'=>'Workspaces']+$hidden);
    register_post_type('rf_conv',['label'=>'Conversations','delete_with_user'=>false]+$hidden);
    register_post_type('rf_contact',['label'=>'Contacts','delete_with_user'=>false]+$hidden);
    register_post_type('rf_alert',['label'=>'Alerts']+$hidden);
    register_post_type('rf_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?rf_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?rf_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?rf_app=$matches[1]&rf_id=$matches[2]','top');
    add_rewrite_rule('^rf-hook/([A-Za-z0-9]{32})/?$','index.php?rf_hook=$matches[1]','top');
}
add_action('init','rf_register');
add_filter('query_vars',fn($v)=>array_merge($v,['rf_app','rf_id','rf_hook']));

register_activation_hook(__FILE__,function(){
    rf_register();
    add_role('rf_member','Replyfern teammate',['read'=>true]);
    foreach(RF_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(RF_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('rf_sweep'))wp_schedule_event(time()+300,'rf_ten','rf_sweep');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('rf_sweep');
    flush_rewrite_rules();
});
add_filter('cron_schedules',fn($s)=>$s+['rf_ten'=>['interval'=>600,'display'=>'Every 10 minutes']]);

// Teammates work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(rf_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?rf_app_url():$to,10,3);

/* URLs and request helpers */
function rf_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)); }
function rf_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(rf_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function rf_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(rf_clean_args($args),home_url($path));
}
function rf_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function rf_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function rf_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function rf_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v)):[];
}
function rf_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function rf_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_rf_'.$key,true); }
function rf_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_rf_'.$key,is_string($value)?wp_slash($value):$value); }
function rf_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_rf_'.$key); }
function rf_posts($type,$org,$args=[]){
    $meta=[['key'=>'_rf_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'rf_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function rf_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'rf_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    rf_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)rf_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function rf_get($type,$id,$org=null){
    $org??=rf_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='rf_'.$type && (int)rf_meta($p,'org')===(int)$org) ? $p : null;
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function rf_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function rf_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'rf_org',true):0;
    return $org && get_post_type($org)==='rf_org' ? $org : 0;
}
function rf_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'rf_role',true);
    return isset(RF_ROLES[$r])?$r:'viewer';
}
function rf_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !rf_org($uid))return false;
    return in_array($perm,RF_ROLES[rf_role($uid)][2],true);
}
function rf_members($org){
    return get_users(['meta_key'=>'rf_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function rf_member_name($uid){
    $u=$uid?get_userdata((int)$uid):null;
    return $u?$u->display_name:'Nobody';
}
function rf_first_name($uid){ return strtok(rf_member_name($uid),' '); }
function rf_is_member_of($uid,$org){ return $uid && rf_org((int)$uid)===(int)$org; }
function rf_oset($org,$key,$default=''){
    $v=rf_meta($org,$key);
    return $v===''?$default:$v;
}
// People who answer customers, for assignment lists.
function rf_agents($org){ return array_values(array_filter(rf_members($org),fn($m)=>rf_can('conv.reply',$m->ID))); }
function rf_away($uid){ return (bool)get_user_meta((int)$uid,'rf_away',true); }

function rf_inboxes($org){ $s=rf_meta($org,'inboxes'); return is_array($s) && $s?$s:RF_INBOXES; }
function rf_inbox_color($org,$name){ return RF_COLORS[rf_inboxes($org)[$name]['color']??'slate']??RF_COLORS['slate']; }
function rf_numbers($org){ $n=rf_meta($org,'numbers'); return is_array($n)?$n:[]; }
function rf_number($org,$id){ return rf_numbers($org)[(string)$id]??null; }
function rf_replies($org){ $r=rf_meta($org,'replies'); return is_array($r)?$r:[]; }
function rf_templates($org){ $t=rf_meta($org,'templates'); return is_array($t)?$t:[]; }
function rf_approved_templates($org){ return array_filter(rf_templates($org),fn($t)=>$t['status']==='approved'); }

function rf_create_org($name,$owner,$size='1-5',$extra=[]){
    $org=rf_insert('org',0,$name,$extra+['size'=>$size,'sla'=>15,'agent_scope'=>'all','pending_days'=>3,'csat_on'=>1,'away_on'=>1,
        'hours'=>['days'=>[1,2,3,4,5],'open'=>'09:00','close'=>'18:00'],
        'away_msg'=>'Thanks for your message. We\'re closed right now and will reply when we open. Our hours are Monday to Friday, 9 am to 6 pm.',
        'inboxes'=>RF_INBOXES,'numbers'=>[],'templates'=>[],'hook_token'=>rf_token(32),'hook_secret'=>rf_token(40)]);
    rf_set($org,'org',$org);
    rf_set($org,'plan',RF_TRIAL_PLAN);
    rf_set($org,'cycle','month');
    rf_set($org,'status','trialing');
    rf_set($org,'trial_ends',gmdate('Y-m-d',time()+RF_TRIAL_DAYS*DAY_IN_SECONDS));
    rf_set($org,'invoices',[]);
    $replies=[];
    foreach(RF_STARTER_REPLIES as $i=>[$short,$title,$text])$replies['q'.($i+1)]=['short'=>$short,'title'=>$title,'text'=>$text,'by'=>$owner,'uses'=>0];
    rf_set($org,'replies',$replies);
    rf_set($org,'seq',10);
    update_user_meta($owner,'rf_org',$org);
    update_user_meta($owner,'rf_role','owner');
    return $org;
}
// Short unique ids for numbers, replies and templates inside a workspace.
function rf_next_id($org,$prefix){
    $n=(int)rf_meta($org,'seq')+1;
    rf_set($org,'seq',$n);
    return $prefix.$n;
}

/* Phone numbers. Stored in E.164 form: a plus and 8 to 15 digits. */
function rf_phone($raw){
    $raw=trim((string)$raw);
    $plus=str_starts_with($raw,'+') || str_starts_with($raw,'00');
    $d=preg_replace('/\D+/','',$raw);
    if(str_starts_with($raw,'00'))$d=substr($d,2);
    if(!$plus && strlen($d)===10)$d='1'.$d; // a bare 10-digit number is read as North American
    return strlen($d)>=8 && strlen($d)<=15?'+'.$d:'';
}
function rf_phone_label($e164){
    $d=substr((string)$e164,1);
    if(strlen($d)===11 && $d[0]==='1')return '+1 '.substr($d,1,3).' '.substr($d,4,3).' '.substr($d,7);
    return '+'.trim(chunk_split($d,3,' '));
}

/* Contacts */
function rf_contact_by_phone($org,$phone){
    $found=rf_posts('contact',$org,['numberposts'=>1,'meta_query'=>[['key'=>'_rf_phone','value'=>$phone]]]);
    return $found[0]??null;
}
function rf_contact_name($c){ $c=is_object($c)?$c:get_post((int)$c); return $c?rf_name($c->ID):'Unknown contact'; }

/* Conversations. One thread per contact and number, as in WhatsApp itself: a resolved thread reopens when the customer writes again. */
function rf_msgs($conv){ $m=rf_meta($conv,'msgs'); return is_array($m)?$m:[]; }
function rf_status($conv){ $s=(string)rf_meta($conv,'status'); return isset(RF_STATUSES[$s])?$s:'open'; }
function rf_priority($conv){ $p=(string)rf_meta($conv,'priority'); return isset(RF_PRIORITIES[$p])?$p:'normal'; }
function rf_assignee($conv){ return (int)rf_meta($conv,'assignee'); }
function rf_conv_contact($conv){ return get_post((int)rf_meta($conv,'contact')); }
function rf_add_msg($conv,$msg){
    $msgs=rf_msgs($conv);
    $last=end($msgs);
    $msg+=['t'=>current_time('mysql'),'by'=>0,'text'=>''];
    $msg['id']=$last?(int)$last['id']+1:1;
    $msgs[]=$msg;
    if(count($msgs)>RF_MAX_MSGS)$msgs=array_slice($msgs,-RF_MAX_MSGS);
    rf_set($conv,'msgs',$msgs);
    if(in_array($msg['dir'],['in','out','auto'],true)){
        rf_set($conv,'last_at',$msg['t']);
        wp_update_post(['ID'=>is_object($conv)?$conv->ID:$conv,'post_content'=>wp_slash(mb_substr($msg['text'],0,300))]);
    }
    return $msg['id'];
}
function rf_sys($conv,$text,$uid=0){ return rf_add_msg($conv,['dir'=>'sys','text'=>$text,'by'=>(int)$uid]); }
function rf_last_msg($conv,$dirs=['in','out','auto']){
    foreach(array_reverse(rf_msgs($conv)) as $m)if(in_array($m['dir'],$dirs,true))return $m;
    return null;
}
// The customer service window: seconds left to send a free-form reply, or 0 when it is closed.
function rf_window_left($conv){
    $in=(string)rf_meta($conv,'last_in');
    if(!$in)return 0;
    $t=strtotime(get_gmt_from_date($in).' UTC');
    return max(0,$t+RF_WINDOW_HOURS*HOUR_IN_SECONDS-time());
}
function rf_window_label($left){
    if($left<=0)return 'Window closed';
    $h=intdiv($left,3600);$m=intdiv($left%3600,60);
    return $h?$h.'h '.$m.'m left':$m.'m left';
}
// Waiting time on the customer's oldest unanswered message, in seconds.
function rf_waiting($conv){
    $w=(string)rf_meta($conv,'wait_since');
    return $w?max(0,time()-strtotime(get_gmt_from_date($w).' UTC')):0;
}
function rf_sla_state($conv){
    $org=(int)rf_meta($conv,'org');
    $wait=rf_waiting($conv);
    if(!$wait || !rf_limit($org,'sla') || rf_status($conv)!=='open')return '';
    $target=(int)rf_oset($org,'sla',15)*60;
    if($wait>=$target)return 'breached';
    return $wait>=$target*0.6?'risk':'ok';
}
function rf_unread($conv,$uid){
    $seen=rf_meta($conv,'seen');
    $seen=is_array($seen)?(int)($seen[(int)$uid]??0):0;
    $last=rf_last_msg($conv,['in']);
    return $last && (int)$last['id']>$seen;
}
function rf_mark_seen($conv,$uid){
    $seen=rf_meta($conv,'seen');$seen=is_array($seen)?$seen:[];
    $msgs=rf_msgs($conv);$last=end($msgs);
    $seen[(int)$uid]=$last?(int)$last['id']:0;
    rf_set($conv,'seen',$seen);
}
function rf_can_conv($conv,$perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$conv || (int)rf_meta($conv,'org')!==rf_org($uid) || !rf_can('conv.view',$uid))return false;
    $org=(int)rf_meta($conv,'org');
    $mine=rf_assignee($conv)===(int)$uid;
    $free=!rf_assignee($conv);
    // On "own conversations only", agents see theirs and the unassigned ones.
    if(rf_role($uid)==='agent' && rf_oset($org,'agent_scope','all')==='mine' && !$mine && !$free)return false;
    $contact=rf_conv_contact($conv);
    switch($perm){
        case 'view': return true;
        case 'note': return rf_can('conv.note',$uid);
        case 'reply':
            if(!rf_can('conv.reply',$uid) || rf_status($conv)==='spam' || ($contact && rf_meta($contact,'blocked')))return false;
            return $mine || $free || rf_can('conv.assign',$uid);
        case 'status': return rf_status($conv)!=='spam' && (rf_can('conv.assign',$uid) || ($mine && rf_can('conv.take',$uid)));
        case 'take': return $free && rf_can('conv.take',$uid) && rf_status($conv)!=='spam';
        case 'assign': return rf_can('conv.assign',$uid);
        case 'delete': return rf_can('conv.delete',$uid);
    }
    return false;
}
function rf_convs($org,$args=[]){ return rf_posts('conv',$org,$args+['orderby'=>'modified','order'=>'DESC']); }
function rf_visible_convs($org,$uid=0){
    $uid=$uid?:get_current_user_id();
    return array_values(array_filter(rf_convs($org),fn($c)=>rf_can_conv($c,'view',$uid)));
}
// Newest activity first: sorts by the last customer or agent message, not the last internal change.
function rf_sort_convs($list){
    usort($list,fn($a,$b)=>strcmp((string)rf_meta($b,'last_at'),(string)rf_meta($a,'last_at')));
    return $list;
}
function rf_conv_for_contact($org,$contact,$number){
    $f=rf_posts('conv',$org,['numberposts'=>1,'meta_query'=>[['key'=>'_rf_contact','value'=>(int)$contact],['key'=>'_rf_number','value'=>(string)$number]]]);
    return $f[0]??null;
}
// Which inbox a new conversation lands in: the first inbox with a keyword in the message, else the number's inbox.
function rf_route($org,$number,$text){
    $text=' '.mb_strtolower($text).' ';
    foreach(rf_inboxes($org) as $name=>$b){
        foreach(array_filter(array_map('trim',explode(',',mb_strtolower((string)($b['keywords']??''))))) as $kw){
            if(preg_match('/(?<![\p{L}\p{N}])'.preg_quote($kw,'/').'(?![\p{L}\p{N}])/u',$text))return [$name,$kw];
        }
    }
    $n=rf_number($org,$number);
    $def=$n['inbox']??'';
    $all=rf_inboxes($org);
    return [isset($all[$def])?$def:array_key_first($all),''];
}
// Automatic assignment (Scale): the available teammate in the workspace with the fewest open conversations.
function rf_pick_agent($org){
    $best=0;$load=PHP_INT_MAX;
    foreach(rf_agents($org) as $m){
        if(rf_away($m->ID) || !in_array(rf_role($m->ID),['agent','admin','owner'],true))continue;
        $n=count(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_assignee','value'=>$m->ID],['key'=>'_rf_status','value'=>'open']]]));
        if($n<$load){$load=$n;$best=$m->ID;}
    }
    return $best;
}
function rf_assign($conv,$to,$by=0){
    $org=(int)rf_meta($conv,'org');
    $prev=rf_assignee($conv);
    if($prev===(int)$to)return;
    rf_set($conv,'assignee',(int)$to);
    $who=rf_contact_name(rf_conv_contact($conv));
    if($to){
        rf_sys($conv,($by?rf_member_name($by).' assigned this to '.rf_member_name($to):'Assigned to '.rf_member_name($to).' automatically').($by===(int)$to?' (took it)':''),$by);
        if((int)$to!==(int)$by)rf_alert($org,'assigned',($by?rf_member_name($by).' assigned you':'You were assigned').' the conversation with '.$who.'.',(string)$to,['conv'=>is_object($conv)?$conv->ID:$conv]);
    }else rf_sys($conv,rf_member_name($by).' unassigned this',$by);
}
function rf_set_status($conv,$status,$by=0){
    $org=(int)rf_meta($conv,'org');
    $was=rf_status($conv);
    if($was===$status)return;
    rf_set($conv,'status',$status);
    if($status==='resolved'){
        rf_unset($conv,'wait_since');
        rf_unset($conv,'pending_since');
        $log=rf_meta($conv,'res_log');$log=is_array($log)?$log:[];
        $log[]=['t'=>current_time('mysql'),'by'=>(int)$by];
        rf_set($conv,'res_log',array_slice($log,-50));
        rf_sys($conv,$by?rf_member_name($by).' resolved this':'Resolved automatically after waiting on the customer',$by);
        // A rating request is a free-form message, so it needs the window open.
        if(rf_limit($org,'csat') && rf_oset($org,'csat_on',1) && rf_window_left($conv)>0 && $by){
            rf_send($conv,'How did we do? Reply with a number from 1 (poor) to 5 (great).',0,['kind'=>'csat']);
            rf_set($conv,'csat_asked',1);
        }
    }elseif($status==='pending'){
        rf_set($conv,'pending_since',current_time('mysql'));
        rf_sys($conv,rf_member_name($by).' set this to waiting on the customer',$by);
    }elseif($status==='open'){
        rf_unset($conv,'pending_since');
        rf_sys($conv,$by?rf_member_name($by).' reopened this':'Reopened by a new message',$by);
    }elseif($status==='spam'){
        rf_unset($conv,'wait_since');
        rf_sys($conv,rf_member_name($by).' marked this as spam',$by);
    }
}
/* Sending. A WhatsApp provider sends the message by returning a status from this filter: "sent", or a WP_Error.
 * Without one, the workspace is in test mode and the message is recorded as sent in test mode. */
function rf_send($conv,$text,$uid,$extra=[]){
    $org=(int)rf_meta($conv,'org');
    $contact=rf_conv_contact($conv);
    $number=rf_number($org,rf_meta($conv,'number'));
    $status=apply_filters('replyfern_send_message',null,$org,$number,$contact?rf_meta($contact,'phone'):'',$text,$extra);
    if(is_wp_error($status))return $status;
    $msg=['dir'=>$uid||!empty($extra['kind'])?'out':'auto','text'=>$text,'by'=>(int)$uid,'status'=>is_string($status)?$status:'test']+$extra;
    if(($extra['kind']??'')==='away')$msg['dir']='auto';
    $id=rf_add_msg($conv,$msg);
    if($uid){
        $wait=rf_waiting($conv);
        if($wait){
            $resp=rf_meta($conv,'resp');$resp=is_array($resp)?$resp:[];
            $resp[]=['t'=>current_time('mysql'),'s'=>$wait,'by'=>(int)$uid];
            rf_set($conv,'resp',array_slice($resp,-80));
        }
        rf_unset($conv,'wait_since');
        rf_unset($conv,'sla_alerted');
    }
    return $id;
}
// Fills a template's {{1}} {{2}} placeholders.
function rf_fill_template($body,$vars){
    return preg_replace_callback('/\{\{(\d{1,2})\}\}/',fn($m)=>$vars[(int)$m[1]-1]??$m[0],$body);
}
function rf_template_vars($body){ preg_match_all('/\{\{(\d{1,2})\}\}/',$body,$m); return $m[1]?max(array_map('intval',$m[1])):0; }
// Quick reply placeholders.
function rf_fill_reply($text,$conv,$uid){
    $c=rf_conv_contact($conv);
    return strtr($text,['{name}'=>$c?strtok(rf_name($c->ID),' '):'there','{agent}'=>rf_first_name($uid),'{business}'=>rf_name((int)rf_meta($conv,'org'))]);
}

/* Plans and billing */
function rf_plan($org){ $p=rf_meta($org,'plan'); return isset(RF_PLANS[$p])?$p:'starter'; }
function rf_limit($org,$key){ return RF_PLANS[rf_plan($org)][$key]; }
function rf_pending_invites($org){ $inv=rf_meta($org,'invites'); return is_array($inv)?$inv:[]; }
function rf_seats_used($org){ return count(rf_members($org))+count(rf_pending_invites($org)); }
function rf_price($plan,$cycle){ return (float)($cycle==='year'?RF_PLANS[$plan]['price_year']:RF_PLANS[$plan]['price']); }
function rf_charge($plan,$cycle){ return round(rf_price($plan,$cycle)*($cycle==='year'?12:1),2); }
function rf_room($org,$key,$count){ $cap=rf_limit($org,$key); return !$cap || $count<$cap; }
// Whether the workspace fits inside a plan's limits.
function rf_plan_fits($org,$plan){
    $p=RF_PLANS[$plan];
    $checks=[
        ['seats',rf_seats_used($org),'teammates and invites','Remove some first.'],
        ['numbers',count(rf_numbers($org)),'WhatsApp numbers','Remove one first.'],
        ['inboxes',count(rf_inboxes($org)),'inboxes','Merge some first.'],
        ['replies',count(rf_replies($org)),'quick replies','Delete some first.'],
        ['templates',count(rf_templates($org)),'templates','Delete some first.'],
    ];
    foreach($checks as [$k,$n,$what,$fix])if($p[$k] && $n>$p[$k])return 'You have '.$n.' '.$what.'. '.$p['name'].' allows '.$p[$k].'. '.$fix;
    return '';
}
// A payment provider takes over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls rf_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function rf_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('replyfern_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=rf_now();
    rf_set($org,'plan',$plan);
    rf_set($org,'cycle',$cycle);
    rf_set($org,'status',$plan==='starter'?'free':'active');
    rf_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    rf_unset($org,'cancel_at');
    if($plan!=='starter'){
        $inv=(array)rf_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>rf_charge($plan,$cycle),'number'=>'RF-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        rf_set($org,'invoices',array_slice($inv,0,24));
    }
    if(!RF_PLANS[$plan]['auto']){
        $all=rf_inboxes($org);
        foreach($all as $k=>$b)$all[$k]['auto']=0;
        rf_set($org,'inboxes',$all);
    }
    do_action('replyfern_plan_changed',$org,$plan,$cycle);
    return '';
}
function rf_status_label($org){
    $status=rf_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.rf_date_label(rf_meta($org,'trial_ends'));
    if(rf_meta($org,'cancel_at'))return 'Ends '.rf_date_label(rf_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.rf_date_label(rf_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates and money */
function rf_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function rf_today(){ return rf_now()->format('Y-m-d'); }
function rf_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function rf_date_label($date,$fmt='M j'){
    $d=rf_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function rf_ts($mysql){ return $mysql?(int)strtotime(get_gmt_from_date((string)$mysql).' UTC'):0; }
function rf_ago($mysql){
    $t=rf_ts($mysql);
    if(!$t)return '';
    $d=time()-$t;
    if($d<60)return 'just now';
    return human_time_diff($t,time()).' ago';
}
function rf_clock($mysql){
    $t=rf_ts($mysql);
    if(!$t)return '';
    $d=(new DateTimeImmutable('@'.$t))->setTimezone(wp_timezone());
    if($d->format('Y-m-d')===rf_today())return $d->format('g:i a');
    if(time()-$t<6*DAY_IN_SECONDS)return $d->format('D g:i a');
    return $d->format('M j');
}
function rf_duration($s){
    $s=(int)round($s);
    if($s<60)return $s.'s';
    if($s<3600)return intdiv($s,60).'m';
    if($s<86400)return intdiv($s,3600).'h '.intdiv($s%3600,60).'m';
    return intdiv($s,86400).'d '.intdiv($s%86400,3600).'h';
}
function rf_money($n){ $n=(float)$n; return '$'.number_format($n,floor($n)==$n?0:2); }
function rf_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}
function rf_median($list){
    if(!$list)return null;
    sort($list);$n=count($list);
    return $n%2?$list[intdiv($n,2)]:($list[$n/2-1]+$list[$n/2])/2;
}
function rf_pct($list,$p){
    if(!$list)return null;
    sort($list);
    return $list[min(count($list)-1,(int)ceil($p/100*count($list))-1)];
}
// Whether the business is open at a moment, by its weekly hours.
function rf_is_open($org,$at=null){
    $h=rf_meta($org,'hours');
    if(!is_array($h) || empty($h['days']))return true;
    $at??=rf_now();
    if(!in_array((int)$at->format('N'),array_map('intval',$h['days']),true))return false;
    $hm=$at->format('H:i');
    return $hm>=($h['open']??'00:00') && $hm<($h['close']??'23:59');
}

/* Alerts. Audience: everyone, admins (team managers), agents (take new work), supervisors (assign), billing or one person (user id). */
function rf_alert($org,$kind,$text,$aud='all',$extra=[]){
    return rf_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function rf_alert_visible($a,$uid){
    $aud=(string)rf_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return rf_can('team.manage',$uid);
    if($aud==='agents')return rf_can('conv.take',$uid) && !rf_away($uid);
    if($aud==='supervisors')return rf_can('conv.assign',$uid);
    if($aud==='billing')return rf_can('billing.manage',$uid);
    return false;
}
function rf_alerts($org,$uid,$limit=40){
    $out=[];
    foreach(rf_posts('alert',$org,['numberposts'=>300]) as $a){
        if(rf_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function rf_unread_alerts($org,$uid){
    $seen=(int)get_user_meta($uid,'rf_seen_alert',true);
    return count(array_filter(rf_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function rf_mail($to,$subject,$text,$link='',$org=0){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    $prefix=$org?rf_name($org):'Replyfern';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent by Replyfern, the shared WhatsApp inbox");
}
function rf_mail_user($uid,$subject,$text,$link='',$org=0){
    $u=get_userdata((int)$uid);
    if(!$u || get_user_meta($u->ID,'rf_mute',true))return false;
    return rf_mail($u->user_email,$subject,$text,$link,$org);
}

/* Slot claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function rf_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function rf_demo_key($date,$time){ return 'rf_demo_'.$date.'_'.str_replace(':','',$time); }
function rf_demo_ok($date,$time){
    $d=rf_date($date);
    if(!$d || !in_array($time,RF_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>rf_now()->modify('+2 hours') && $start<=rf_now()->modify('+'.RF_DEMO_DAYS.' days');
}
function rf_demo_calendar(){
    $out=[];
    $d=rf_now()->setTime(0,0);
    for($i=0;$i<=RF_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(RF_DEMO_TIMES,fn($t)=>rf_demo_ok($ymd,$t) && !get_option(rf_demo_key($ymd,$t))));
    }
    return $out;
}

/* The sweep: alerts when a first-response target is missed and when a reply window is about to close,
 * resolves conversations left waiting on the customer, then ends trials and cancelled plans.
 * Runs every ten minutes and when an app screen loads. */
function rf_sweep_org($org,$force=false){
    if(!$force && get_transient('rf_swept_'.$org))return;
    set_transient('rf_swept_'.$org,1,2*MINUTE_IN_SECONDS);
    $today=rf_today();
    $pending_days=(int)rf_oset($org,'pending_days',3);
    foreach(rf_convs($org,['meta_query'=>[['key'=>'_rf_status','value'=>['open','pending'],'compare'=>'IN']]]) as $c){
        $who=rf_contact_name(rf_conv_contact($c));
        $to=rf_assignee($c);
        if(rf_sla_state($c)==='breached' && !rf_meta($c,'sla_alerted')){
            rf_set($c,'sla_alerted',1);
            rf_alert($org,'sla',$who.' has waited '.rf_duration(rf_waiting($c)).' for a reply, past the '.(RF_SLA_TARGETS[(int)rf_oset($org,'sla',15)]??'').' target.',$to?(string)$to:'supervisors',['conv'=>$c->ID]);
            if($to)rf_alert($org,'sla',$who.' is past the first-response target and assigned to '.rf_member_name($to).'.','supervisors',['conv'=>$c->ID]);
        }
        $left=rf_window_left($c);
        $in=(string)rf_meta($c,'last_in');
        $last=rf_last_msg($c);
        if(rf_status($c)==='open' && $to && $left>0 && $left<=RF_WINDOW_WARN*HOUR_IN_SECONDS && rf_meta($c,'window_alerted')!==$in && $last && $last['dir']==='in'){
            rf_set($c,'window_alerted',$in);
            rf_alert($org,'window','The reply window with '.$who.' closes in '.rf_duration($left).'. After that you can only send an approved template.',(string)$to,['conv'=>$c->ID]);
        }
        if(rf_status($c)==='pending' && $pending_days && rf_ts((string)rf_meta($c,'pending_since')) && time()-rf_ts((string)rf_meta($c,'pending_since'))>$pending_days*DAY_IN_SECONDS){
            rf_set_status($c,'resolved',0);
        }
    }
    if(rf_meta($org,'status')==='trialing' && rf_meta($org,'trial_ends')<$today){
        rf_set($org,'plan','starter');
        rf_set($org,'status','free');
        rf_alert($org,'billing','Your Growth trial ended and the workspace moved to Starter. Response targets, ratings and reports are paused. Choose a plan to turn them back on.','billing');
    }
    if(rf_meta($org,'cancel_at') && rf_meta($org,'cancel_at')<=$today){
        rf_unset($org,'cancel_at');
        rf_change_plan($org,'starter','month',true);
        rf_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('rf_sweep',function(){
    foreach(get_posts(['post_type'=>'rf_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)rf_sweep_org($org,true);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a workspace removes its conversations, contacts, alerts and memberships.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='rf_demo'){
        $key=rf_demo_key(rf_meta($id,'date'),rf_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='rf_contact'){
        foreach(get_posts(['post_type'=>'rf_conv','post_status'=>'private','numberposts'=>-1,'fields'=>'ids','meta_query'=>[['key'=>'_rf_contact','value'=>(int)$id]]]) as $c)wp_delete_post($c,true);
    }
    if($type!=='rf_org')return;
    foreach(['conv','contact','alert'] as $t)foreach(rf_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(rf_members($id) as $u)foreach(['rf_org','rf_role','rf_seen_alert','rf_mute','rf_away','rf_sample'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(rf_pending_invites($id)) as $token)delete_option('rf_invite_'.$token);
},5);
// When a teammate is deleted, their open conversations go back to the unassigned queue.
add_action('delete_user',function($uid){
    $org=rf_org($uid);
    if($org)rf_release($org,(int)$uid);
});
function rf_release($org,$uid){
    foreach(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_assignee','value'=>(int)$uid]]]) as $id){
        rf_set($id,'assignee',0);
        if(in_array(rf_status($id),['open','pending'],true))rf_sys($id,rf_member_name($uid).' left the workspace, so this went back to unassigned');
    }
}

require __DIR__.'/inbound.php';
require __DIR__.'/stats.php';
require __DIR__.'/actions.php';
if(is_admin() || defined('RF_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
