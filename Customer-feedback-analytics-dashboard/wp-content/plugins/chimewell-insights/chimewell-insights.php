<?php
/*
Plugin Name: Chimewell Insights
Description: Customer feedback analytics for small and mid-sized businesses: workspaces, role permissions, NPS and CSAT survey links, feedback triage with automatic sentiment and topic tagging, a closed-loop reply workflow, alert rules, demo booking and a plan structure ready for billing.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: chimewell
*/
defined('ABSPATH') || exit;

const CW_DB_VERSION='1';
const CW_INDUSTRIES=[
    'hospitality'=>['Cafés, restaurants & bars','coffee'],
    'retail'=>['Shops & e-commerce','shopping-bag'],
    'health'=>['Clinics, dental & wellness','heart-pulse'],
    'home'=>['Home & field services','house'],
    'software'=>['Software & apps','code'],
    'services'=>['Agencies & professional services','briefcase'],
    'beauty'=>['Salons, spas & studios','scissors'],
    'education'=>['Schools, tutors & nonprofits','graduation-cap'],
];
// Workspace role => [label, what it is for, permissions].
const CW_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and everything in it.',['feedback.view','customers.view','feedback.add','feedback.triage_own','feedback.triage','feedback.delete','surveys.manage','topics.manage','rules.manage','reports.export','team.manage','settings.edit','billing.manage']],
    'admin'=>['Admin','Manages the team, settings, surveys and every piece of feedback.',['feedback.view','customers.view','feedback.add','feedback.triage_own','feedback.triage','feedback.delete','surveys.manage','topics.manage','rules.manage','reports.export','team.manage','settings.edit']],
    'analyst'=>['Analyst','Builds surveys, topics and alert rules, and works any feedback.',['feedback.view','customers.view','feedback.add','feedback.triage_own','feedback.triage','surveys.manage','topics.manage','rules.manage','reports.export']],
    'agent'=>['Agent','Replies to customers and closes feedback assigned to them.',['feedback.view','customers.view','feedback.add','feedback.triage_own']],
    'viewer'=>['Viewer','Reads the dashboard and comments. Customer contact details stay hidden.',['feedback.view']],
];
const CW_PERMISSIONS=[
    'feedback.view'=>'See the dashboard and every comment',
    'customers.view'=>'See customer names and email addresses',
    'feedback.add'=>'Add feedback by hand',
    'feedback.triage_own'=>'Work feedback assigned to them or nobody',
    'feedback.triage'=>'Assign, tag and reply to any feedback',
    'feedback.delete'=>'Delete feedback',
    'surveys.manage'=>'Create and edit survey links',
    'topics.manage'=>'Edit topics and keywords',
    'rules.manage'=>'Edit alert rules',
    'reports.export'=>'Import and export CSV files',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices. "price_year" is the monthly price when billed yearly. 0 means no limit.
const CW_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'responses'=>150,'seats'=>3,'surveys'=>1,'rules'=>2,'csv'=>false,'email_alerts'=>false,'branding'=>false,
        'blurb'=>'For a single shop or clinic asking its first customers.',
        'features'=>['150 responses a month','3 teammates','1 survey link (NPS or CSAT)','Automatic sentiment and topic tags','Dashboard, triage and replies','2 alert rules, shown in the app']],
    'growth'=>['name'=>'Growth','price'=>39,'price_year'=>31,'responses'=>2500,'seats'=>10,'surveys'=>0,'rules'=>20,'csv'=>true,'email_alerts'=>true,'branding'=>false,
        'blurb'=>'For a growing business with a few locations or channels.',
        'features'=>['2,500 responses a month','10 teammates','Unlimited survey links','20 alert rules, by email too','CSV import of reviews and comment cards','CSV export for spreadsheets and BI tools']],
    'scale'=>['name'=>'Scale','price'=>99,'price_year'=>79,'responses'=>15000,'seats'=>30,'surveys'=>0,'rules'=>0,'csv'=>true,'email_alerts'=>true,'branding'=>true,
        'blurb'=>'For multi-site teams that read every comment.',
        'features'=>['Everything in Growth','15,000 responses a month','30 teammates','Unlimited alert rules','Your color on surveys, no Chimewell footer','Priority support']],
];
const CW_TRIAL_DAYS=14;
const CW_TRIAL_PLAN='growth';
const CW_STATUSES=['new'=>'New','triaged'=>'Triaged','progress'=>'In progress','closed'=>'Closed'];
const CW_OPEN=['new','triaged','progress'];
const CW_CHANNELS=['survey'=>['Survey link','link'],'email'=>['Email','mail'],'review'=>['Online review','star'],'chat'=>['Chat or social','message-circle'],'phone'=>['Phone call','phone'],'card'=>['Comment card','pen-line'],'inperson'=>['In person','user-round']];
const CW_KINDS=['nps'=>'NPS (0 to 10)','csat'=>'CSAT (1 to 5)','text'=>'Comment only'];
const CW_RULE_TYPES=[
    'detractor'=>['Low score','A customer gives a low score','gauge'],
    'keyword'=>['Urgent words','A comment uses one of your urgent words','siren'],
    'nps_below'=>['NPS drops','Your NPS falls below a number','trending-down'],
    'topic_spike'=>['Topic spike','A topic is mentioned more than usual','activity'],
    'negative_share'=>['Negative share','Too many comments are negative','frown'],
];
const CW_TOPIC_COLORS=['#0F6E6A','#E0546B','#F2A93B','#5B5BD6','#2F9E6B','#C2410C','#0E7490','#9D4EDD','#64748B','#B45309'];
const CW_DEMO_DAYS=21;
const CW_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const CW_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare feedback analytics tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Customer feedback guides','login'=>'Log in','signup'=>'Start free'
];
// Ready-made topics. A new workspace gets the shared ones plus the ones for its industry. "*" at the end of a keyword matches any ending.
const CW_TOPIC_PRESETS=[
    'service'=>['Staff & service',['staff','friendly','rude','helpful','barista','server','waiter','waitress','cashier','receptionist','manager','attitude','polite','welcoming','ignored','service']],
    'wait'=>['Wait time',['wait*','slow','queue','line','took forever','minutes','late','delay*','quick','fast','hour']],
    'price'=>['Prices & value',['price*','expensive','overpriced','cheap','value','worth','cost*','pricey','charge*','fee*','refund*']],
    'quality'=>['Product quality',['quality','broken','defect*','cold','burnt','stale','fresh','delicious','tasty','bland','perfect']],
    'clean'=>['Cleanliness',['clean*','dirty','messy','sticky','bathroom','restroom','toilet','smell*','hygiene','tidy']],
    'booking'=>['Booking & scheduling',['book*','appointment*','schedul*','reschedul*','cancel*','reservation*','calendar','slot*']],
    'billing'=>['Billing & payments',['bill*','invoice*','payment*','charged','card','receipt','overcharg*','insurance','tip*']],
    'app'=>['App & website',['app','website','online','login','log in','password','checkout','mobile order*','crash*','bug*','glitch*','update']],
    'drinks'=>['Coffee & drinks',['coffee','latte','espresso','cappuccino','tea','drink*','cold brew','milk','oat','syrup','americano','matcha']],
    'food'=>['Food & menu',['food','menu','pastry','pastries','croissant','sandwich','muffin','breakfast','lunch','vegan','gluten','bagel']],
    'atmosphere'=>['Atmosphere',['music','loud','noisy','cozy','vibe','seating','seat*','table*','wifi','outlet*','atmosphere','decor']],
    'rewards'=>['Loyalty & rewards',['reward*','points','loyalty','stamp*','punch card','discount*','coupon*','promo*']],
    'delivery'=>['Shipping & delivery',['ship*','deliver*','package','tracking','arriv*','courier','lost','damaged','return*']],
    'stock'=>['Stock & selection',['stock','sold out','out of','selection','range','size*','availab*','restock*']],
    'care'=>['Care & treatment',['doctor','dentist','nurse','hygienist','treatment','pain','gentle','explained','exam','checkup','therapist']],
    'onboarding'=>['Onboarding & setup',['setup','set up','onboard*','tutorial','getting started','confus*','documentation','docs','learn*']],
    'support'=>['Support',['support','help desk','ticket*','response time','reply','replied','answer*','email back','chat']],
    'features'=>['Features & requests',['feature*','wish','would love','please add','missing','integration*','export','report*','dark mode']],
    'technician'=>['Technician & visit',['technician','tech','plumber','electrician','arriv*','showed up','on time','window','visit','crew']],
    'results'=>['Results',['result*','haircut','color','colour','nails','massage','style','stylist','fixed','repair*','work']],
    'staff_teach'=>['Teachers & tutors',['teacher*','tutor*','instructor*','coach*','lesson*','class*','homework','progress']],
];
const CW_INDUSTRY_TOPICS=[
    'hospitality'=>['drinks','food','wait','service','price','clean','app','atmosphere','rewards'],
    'retail'=>['stock','delivery','service','price','quality','app','wait','rewards'],
    'health'=>['care','booking','wait','service','billing','clean','price'],
    'home'=>['technician','booking','price','quality','service','billing','clean'],
    'software'=>['app','onboarding','support','features','billing','price'],
    'services'=>['service','results','price','billing','support','booking'],
    'beauty'=>['results','booking','service','price','clean','wait','atmosphere'],
    'education'=>['staff_teach','booking','service','price','billing','app'],
];

require __DIR__.'/analytics.php';
require __DIR__.'/guides.php';

/* Database. Feedback lives in its own table so the dashboard can count, group and chart it in SQL. */
function cw_table(){ global $wpdb; return $wpdb->prefix.'cw_feedback'; }
function cw_install_table(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $t=cw_table();
    $c=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE $t (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 org bigint(20) unsigned NOT NULL,
 survey bigint(20) unsigned NOT NULL DEFAULT 0,
 kind varchar(8) NOT NULL DEFAULT 'nps',
 score smallint(6) DEFAULT NULL,
 sentiment tinyint(4) NOT NULL DEFAULT 0,
 polarity decimal(4,3) NOT NULL DEFAULT 0.000,
 topics varchar(255) NOT NULL DEFAULT '',
 channel varchar(20) NOT NULL DEFAULT 'survey',
 location varchar(80) NOT NULL DEFAULT '',
 status varchar(12) NOT NULL DEFAULT 'new',
 priority tinyint(4) NOT NULL DEFAULT 0,
 assignee bigint(20) unsigned NOT NULL DEFAULT 0,
 cust_name varchar(120) NOT NULL DEFAULT '',
 cust_email varchar(190) NOT NULL DEFAULT '',
 comment text NOT NULL,
 reply text NOT NULL,
 created datetime NOT NULL,
 first_touch datetime DEFAULT NULL,
 closed_at datetime DEFAULT NULL,
 author bigint(20) unsigned NOT NULL DEFAULT 0,
 events longtext NOT NULL,
 PRIMARY KEY  (id),
 KEY org_created (org,created),
 KEY org_status (org,status),
 KEY org_assignee (org,assignee)
) $c;");
    update_option('cw_db_version',CW_DB_VERSION);
}
add_action('plugins_loaded',function(){ if(get_option('cw_db_version')!==CW_DB_VERSION)cw_install_table(); });

function cw_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'chimewell','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('cw_org',['label'=>'Workspaces']+$hidden);
    register_post_type('cw_survey',['label'=>'Surveys']+$hidden);
    register_post_type('cw_alert',['label'=>'Alerts']+$hidden);
    register_post_type('cw_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?cw_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?cw_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?cw_app=$matches[1]&cw_id=$matches[2]','top');
    add_rewrite_rule('^s/([A-Za-z0-9]{20})/?$','index.php?cw_survey=$matches[1]','top');
}
add_action('init','cw_register');
add_filter('query_vars',fn($v)=>array_merge($v,['cw_app','cw_id','cw_survey']));

register_activation_hook(__FILE__,function(){
    cw_install_table();
    cw_register();
    add_role('cw_member','Chimewell member',['read'=>true]);
    foreach(CW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(CW_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('cw_hourly'))wp_schedule_event(time()+300,'hourly','cw_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('cw_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(cw_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?cw_app_url():$to,10,3);

/* URLs and request helpers */
function cw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function cw_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url($path));
}
function cw_survey_url($survey,$args=[]){
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url('/s/'.cw_meta($survey,'token').'/'));
}
function cw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function cw_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function cw_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function cw_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v)):[];
}
function cw_token($len){
    $chars='ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $out='';
    for($i=0;$i<$len;$i++)$out.=$chars[random_int(0,strlen($chars)-1)];
    return $out;
}

/* Post storage for workspaces, surveys, alerts and demo bookings */
function cw_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_cw_'.$key,true); }
function cw_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_cw_'.$key,is_string($value)?wp_slash($value):$value); }
function cw_posts($type,$org,$args=[]){
    $meta=[['key'=>'_cw_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'cw_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function cw_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'cw_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    cw_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)cw_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function cw_get($type,$id,$org=null){
    $org??=cw_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='cw_'.$type && (int)cw_meta($p,'org')===(int)$org) ? $p : null;
}
// Raw, decoded title: get_the_title() prefixes private posts with "Private:" and stores & as &amp;. Escape on output.
function cw_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function cw_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'cw_org',true):0;
    return $org && get_post_type($org)==='cw_org' ? $org : 0;
}
function cw_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'cw_role',true);
    return isset(CW_ROLES[$r])?$r:'viewer';
}
function cw_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !cw_org($uid))return false;
    return in_array($perm,CW_ROLES[cw_role($uid)][2],true);
}
function cw_members($org){
    return get_users(['meta_key'=>'cw_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function cw_member_ids($org){ return array_map(fn($u)=>(int)$u->ID,cw_members($org)); }
function cw_oset($org,$key,$default=''){
    $v=cw_meta($org,$key);
    return $v===''?$default:$v;
}
// Can this person change a piece of feedback? Anyone with feedback.triage, or an agent when it's theirs or nobody's.
function cw_can_work($row,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$row || (int)$row->org!==cw_org($uid))return false;
    if(cw_can('feedback.triage',$uid))return true;
    return cw_can('feedback.triage_own',$uid) && in_array((int)$row->assignee,[0,(int)$uid],true);
}
function cw_workspace_defaults(){
    return ['locations'=>[],'color'=>'#0F6E6A','reply_from'=>'','reply_sign'=>''];
}
function cw_create_org($name,$owner,$industry,$extra=[]){
    $org=cw_insert('org',0,$name,$extra+cw_workspace_defaults()+['industry'=>$industry]);
    cw_set($org,'org',$org);
    cw_set($org,'plan',CW_TRIAL_PLAN);
    cw_set($org,'cycle','month');
    cw_set($org,'status','trialing');
    cw_set($org,'trial_ends',gmdate('Y-m-d',time()+CW_TRIAL_DAYS*DAY_IN_SECONDS));
    cw_set($org,'invoices',[]);
    cw_set($org,'topics',cw_topics_for_industry($industry));
    cw_set($org,'rules',[
        ['id'=>'r1','type'=>'detractor','value'=>6,'words'=>'','topic'=>'','window'=>7,'email'=>1,'on'=>1,'last'=>''],
        ['id'=>'r2','type'=>'keyword','value'=>0,'words'=>'refund, cancel, lawyer, allergic, sick, unsafe','topic'=>'','window'=>7,'email'=>1,'on'=>1,'last'=>''],
    ]);
    update_user_meta($owner,'cw_org',$org);
    update_user_meta($owner,'cw_role','owner');
    return $org;
}
function cw_topics_for_industry($industry){
    $out=[];$i=0;
    foreach(CW_INDUSTRY_TOPICS[$industry]??CW_INDUSTRY_TOPICS['services'] as $key){
        [$name,$words]=CW_TOPIC_PRESETS[$key];
        $out['t'.(++$i)]=['name'=>$name,'color'=>CW_TOPIC_COLORS[($i-1)%count(CW_TOPIC_COLORS)],'words'=>$words];
    }
    return $out;
}
function cw_topics($org){
    $t=cw_meta($org,'topics');
    return is_array($t)?$t:[];
}
function cw_rules($org){
    $r=cw_meta($org,'rules');
    return is_array($r)?$r:[];
}
function cw_locations($org){
    $l=cw_meta($org,'locations');
    return is_array($l)?$l:[];
}

/* Feedback rows */
function cw_row($id,$org=null){
    global $wpdb;
    $org??=cw_org();
    if(!$org || !$id)return null;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.cw_table().' WHERE id=%d AND org=%d',(int)$id,(int)$org)) ?: null;
}
function cw_row_topics($row){ return array_values(array_filter(explode(',',(string)$row->topics))); }
function cw_events($row){
    $e=json_decode((string)$row->events,true);
    return is_array($e)?$e:[];
}
// Adds an entry to a row's timeline. $who is shown when there is no user (a customer or the system).
function cw_log($id,$text,$uid=0,$who='',$at=''){
    global $wpdb;
    $row=$wpdb->get_row($wpdb->prepare('SELECT events FROM '.cw_table().' WHERE id=%d',(int)$id));
    if(!$row)return;
    $e=json_decode((string)$row->events,true);
    $e=is_array($e)?$e:[];
    $e[]=['t'=>$at?:current_time('mysql'),'text'=>$text,'uid'=>(int)$uid,'who'=>$who];
    $wpdb->update(cw_table(),['events'=>wp_json_encode(array_slice($e,-80))],['id'=>(int)$id]);
}
function cw_update_row($id,$data){
    global $wpdb;
    return $wpdb->update(cw_table(),$data,['id'=>(int)$id])!==false;
}
// Saves a new piece of feedback, tags it, and runs the alert rules that react to a single response.
function cw_add_feedback($org,$data,$run_rules=true){
    global $wpdb;
    $kind=isset(CW_KINDS[$data['kind']??''])?$data['kind']:'text';
    $score=null;
    if($kind==='nps' && isset($data['score']) && $data['score']!=='' && $data['score']!==null)$score=max(0,min(10,(int)$data['score']));
    if($kind==='csat' && isset($data['score']) && $data['score']!=='' && $data['score']!==null)$score=max(1,min(5,(int)$data['score']));
    $comment=trim((string)($data['comment']??''));
    $a=cw_analyze($comment,$kind,$score,cw_topics($org));
    $row=[
        'org'=>(int)$org,'survey'=>(int)($data['survey']??0),'kind'=>$kind,'score'=>$score,
        'sentiment'=>$a['sentiment'],'polarity'=>$a['polarity'],'topics'=>$a['topics']?','.implode(',',$a['topics']).',':'',
        'channel'=>isset(CW_CHANNELS[$data['channel']??''])?$data['channel']:'survey',
        'location'=>mb_substr((string)($data['location']??''),0,80),'status'=>'new','priority'=>$a['urgent']?1:0,
        'assignee'=>(int)($data['assignee']??0),'cust_name'=>mb_substr((string)($data['cust_name']??''),0,120),'cust_email'=>mb_substr((string)($data['cust_email']??''),0,190),
        'comment'=>$comment,'reply'=>'','created'=>$data['created']??current_time('mysql'),'author'=>(int)($data['author']??0),'events'=>'[]',
    ];
    if($wpdb->insert(cw_table(),$row)===false)return 0;
    $id=(int)$wpdb->insert_id;
    $src=$row['author']?'':($row['survey']?'Survey "'.cw_name($row['survey']).'"':'Import');
    cw_log($id,$row['author']?'Added by hand':'Received from '.($src?:'a survey'),$row['author'],$row['author']?'':'Chimewell',$row['created']);
    if($run_rules)cw_rules_on_new($org,$id);
    return $id;
}
// Rows that match a filter. $f keys: status, sentiment, topic, channel, kind, assignee, q, from, to, location, segment.
function cw_feedback_where($org,$f){
    global $wpdb;
    $w=[$wpdb->prepare('org=%d',(int)$org)];
    if(!empty($f['status'])){
        if($f['status']==='open')$w[]="status IN ('new','triaged','progress')";
        elseif(isset(CW_STATUSES[$f['status']]))$w[]=$wpdb->prepare('status=%s',$f['status']);
    }
    if(isset($f['sentiment']) && in_array($f['sentiment'],['-1','0','1'],true))$w[]=$wpdb->prepare('sentiment=%d',(int)$f['sentiment']);
    if(!empty($f['topic']) && preg_match('/^t\d+$/',$f['topic']))$w[]=$wpdb->prepare('topics LIKE %s','%,'.$wpdb->esc_like($f['topic']).',%');
    if(!empty($f['channel']) && isset(CW_CHANNELS[$f['channel']]))$w[]=$wpdb->prepare('channel=%s',$f['channel']);
    if(!empty($f['kind']) && isset(CW_KINDS[$f['kind']]))$w[]=$wpdb->prepare('kind=%s',$f['kind']);
    if(!empty($f['location']))$w[]=$wpdb->prepare('location=%s',$f['location']);
    if(isset($f['assignee']) && $f['assignee']!==''){
        if($f['assignee']==='none')$w[]='assignee=0';
        else $w[]=$wpdb->prepare('assignee=%d',(int)$f['assignee']);
    }
    if(!empty($f['segment'])){
        // The standard segments, matching cw_segment(): NPS 0-6 / 7-8 / 9-10, CSAT 1-2 / 3-4 / 5.
        if($f['segment']==='detractors')$w[]="((kind='nps' AND score<=6) OR (kind='csat' AND score<=2))";
        if($f['segment']==='promoters')$w[]="((kind='nps' AND score>=9) OR (kind='csat' AND score>=5))";
        if($f['segment']==='passives')$w[]="((kind='nps' AND score IN (7,8)) OR (kind='csat' AND score IN (3,4)))";
    }
    if(!empty($f['q']))$w[]=$wpdb->prepare('(comment LIKE %s OR cust_name LIKE %s OR location LIKE %s)','%'.$wpdb->esc_like($f['q']).'%','%'.$wpdb->esc_like($f['q']).'%','%'.$wpdb->esc_like($f['q']).'%');
    if(!empty($f['from']) && cw_date($f['from']))$w[]=$wpdb->prepare('created>=%s',$f['from'].' 00:00:00');
    if(!empty($f['to']) && cw_date($f['to']))$w[]=$wpdb->prepare('created<=%s',$f['to'].' 23:59:59');
    return implode(' AND ',$w);
}
function cw_feedback($org,$f=[],$limit=50,$offset=0,$order='created DESC'){
    global $wpdb;
    $order=in_array($order,['created DESC','created ASC','score ASC','score DESC'],true)?$order:'created DESC';
    return $wpdb->get_results('SELECT * FROM '.cw_table().' WHERE '.cw_feedback_where($org,$f).' ORDER BY '.$order.', id DESC LIMIT '.(int)$offset.','.(int)$limit);
}
function cw_feedback_count($org,$f=[]){
    global $wpdb;
    return (int)$wpdb->get_var('SELECT COUNT(*) FROM '.cw_table().' WHERE '.cw_feedback_where($org,$f));
}

/* Plans and billing */
function cw_plan($org){
    $p=cw_meta($org,'plan');
    return isset(CW_PLANS[$p])?$p:'starter';
}
function cw_limit($org,$key){ return CW_PLANS[cw_plan($org)][$key]; }
function cw_pending_invites($org){
    $inv=cw_meta($org,'invites');
    return is_array($inv)?$inv:[];
}
function cw_seats_used($org){ return count(cw_members($org))+count(cw_pending_invites($org)); }
function cw_survey_count($org){ return count(cw_posts('survey',$org,['fields'=>'ids'])); }
// Responses counted against the plan: everything received this calendar month, in the workspace's time zone.
function cw_month_responses($org){
    global $wpdb;
    return (int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.cw_table().' WHERE org=%d AND created>=%s',(int)$org,cw_now()->format('Y-m-01 00:00:00')));
}
function cw_room_for($org,$n=1){
    $max=(int)cw_limit($org,'responses');
    return !$max || cw_month_responses($org)+$n<=$max;
}
function cw_price($plan,$cycle){ return (float)($cycle==='year'?CW_PLANS[$plan]['price_year']:CW_PLANS[$plan]['price']); }
function cw_charge($plan,$cycle){ return round(cw_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls cw_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function cw_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('chimewell_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=cw_now();
    cw_set($org,'plan',$plan);
    cw_set($org,'cycle',$cycle);
    cw_set($org,'status',$plan==='starter'?'free':'active');
    cw_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    delete_post_meta($org,'_cw_cancel_at');
    if($plan!=='starter'){
        $inv=(array)cw_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>cw_charge($plan,$cycle),'number'=>'CW-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        cw_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('chimewell_plan_changed',$org,$plan,$cycle);
    return '';
}
function cw_status_label($org){
    $status=cw_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.cw_date_label(cw_meta($org,'trial_ends'));
    if(cw_meta($org,'cancel_at'))return 'Cancels '.cw_date_label(cw_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.cw_date_label(cw_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates */
function cw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function cw_today(){ return cw_now()->format('Y-m-d'); }
function cw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function cw_date_label($date,$fmt='M j'){
    $d=cw_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function cw_ago($mysql){
    $t=strtotime(get_gmt_from_date((string)$mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function cw_money($n){
    $n=(float)$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),floor($n)!=$n?2:0);
}
function cw_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}
function cw_hours($from,$to){
    $a=strtotime((string)$from);$b=strtotime((string)$to);
    return ($a && $b && $b>=$a)?($b-$a)/3600:null;
}
function cw_duration_label($hours){
    if($hours===null)return '–';
    if($hours<1)return max(1,(int)round($hours*60)).' min';
    if($hours<48)return rtrim(rtrim(number_format($hours,1),'0'),'.').' h';
    return (int)round($hours/24).' days';
}

/* Alerts. Each alert has an audience: everyone, triagers, admins, billing, or one person (a user ID). */
function cw_alert($org,$kind,$text,$aud='all',$extra=[]){
    return cw_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra,isset($extra['at'])?['post_date'=>$extra['at']]:[]);
}
function cw_alert_visible($a,$uid){
    $aud=(string)cw_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return cw_can('team.manage',$uid);
    if($aud==='billing')return cw_can('billing.manage',$uid);
    if($aud==='triage')return cw_can('feedback.triage_own',$uid);
    return false;
}
function cw_alerts($org,$uid,$limit=30){
    $out=[];
    foreach(cw_posts('alert',$org,['numberposts'=>300,'orderby'=>'date']) as $a){
        if(cw_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function cw_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'cw_seen_alert',true);
    return count(array_filter(cw_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function cw_mail($to,$subject,$text,$link='',$from_org=0){
    if(!$to || str_ends_with($to,'.invalid'))return false;
    $prefix=$from_org?cw_name($from_org):'Chimewell';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent with Chimewell");
}

/* Alert rules. Single-response rules (low score, urgent words) run when feedback arrives;
 * rolling rules (NPS drops, topic spikes, negative share) run in the hourly sweep, at most once a day each. */
function cw_rule_label($rule,$org){
    $topics=cw_topics($org);
    return match($rule['type']){
        'detractor'=>'Score of '.(int)$rule['value'].' or lower (NPS), or 1–2 (CSAT)',
        'keyword'=>'Comment mentions: '.$rule['words'],
        'nps_below'=>'NPS below '.(int)$rule['value'].' over '.(int)$rule['window'].' days',
        'topic_spike'=>'"'.($topics[$rule['topic']]['name']??'A topic').'" mentioned '.(int)$rule['value'].'+ times in '.(int)$rule['window'].' days',
        'negative_share'=>'Over '.(int)$rule['value'].'% negative comments in '.(int)$rule['window'].' days',
        default=>'Rule',
    };
}
function cw_rule_fire($org,$rule,$text,$item=0){
    $alert=cw_alert($org,'rule',$text,'triage',['item'=>(int)$item,'rule'=>$rule['id']]);
    if(!empty($rule['email']) && cw_limit($org,'email_alerts')){
        foreach(cw_members($org) as $m){
            if(get_user_meta($m->ID,'cw_mute',true) || !cw_can('feedback.triage_own',$m->ID))continue;
            cw_mail($m->user_email,'Alert: '.CW_RULE_TYPES[$rule['type']][0],$text,$item?cw_app_url('item',$item):cw_app_url('alerts'),$org);
        }
    }
    $all=cw_rules($org);
    foreach($all as &$r)if($r['id']===$rule['id'])$r['last']=current_time('mysql');
    unset($r);
    cw_set($org,'rules',$all);
    return $alert;
}
function cw_rules_on_new($org,$id){
    $row=cw_row($id,$org);
    if(!$row)return;
    foreach(cw_rules($org) as $rule){
        if(empty($rule['on']))continue;
        $who=$row->cust_name?:'A customer';
        $where=$row->location?' at '.$row->location:'';
        if($rule['type']==='detractor' && $row->score!==null){
            $low=($row->kind==='nps' && (int)$row->score<=(int)$rule['value']) || ($row->kind==='csat' && (int)$row->score<=2);
            if($low){
                cw_rule_fire($org,$rule,$who.' gave '.(int)$row->score.($row->kind==='nps'?'/10':'/5').$where.': "'.wp_trim_words($row->comment?:'No comment',14,'…').'"',$id);
                cw_update_row($id,['priority'=>1]);
            }
        }
        if($rule['type']==='keyword' && $row->comment!==''){
            $hit=cw_match_words($row->comment,array_map('trim',explode(',',$rule['words'])));
            if($hit){
                cw_rule_fire($org,$rule,'Urgent word "'.$hit.'" in feedback from '.$who.$where.': "'.wp_trim_words($row->comment,14,'…').'"',$id);
                cw_update_row($id,['priority'=>1]);
            }
        }
    }
}
function cw_rules_rolling($org){
    $today=cw_now();
    foreach(cw_rules($org) as $rule){
        if(empty($rule['on']) || !in_array($rule['type'],['nps_below','topic_spike','negative_share'],true))continue;
        if($rule['last'] && strtotime($rule['last'])>current_time('timestamp')-DAY_IN_SECONDS)continue;
        $from=$today->modify('-'.max(1,(int)$rule['window']).' days')->format('Y-m-d');
        $m=cw_metrics($org,$from,$today->format('Y-m-d'));
        if($rule['type']==='nps_below' && $m['nps_n']>=10 && $m['nps']<(int)$rule['value']){
            cw_rule_fire($org,$rule,'NPS is '.$m['nps'].' over the last '.(int)$rule['window'].' days, below your line of '.(int)$rule['value'].' ('.$m['nps_n'].' responses).');
        }
        if($rule['type']==='topic_spike' && $rule['topic']){
            $n=cw_feedback_count($org,['topic'=>$rule['topic'],'from'=>$from]);
            if($n>=(int)$rule['value']){
                $name=cw_topics($org)[$rule['topic']]['name']??'A topic';
                cw_rule_fire($org,$rule,'"'.$name.'" came up '.$n.' times in the last '.(int)$rule['window'].' days.');
            }
        }
        if($rule['type']==='negative_share' && $m['total']>=10 && $m['neg_pct']>(int)$rule['value']){
            cw_rule_fire($org,$rule,$m['neg_pct'].'% of comments were negative over the last '.(int)$rule['window'].' days ('.$m['total'].' responses).');
        }
    }
}

/* Demo slots. Each demo time is one option row. add_option() isn't safe here: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function cw_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function cw_demo_key($date,$time){ return 'cw_demo_'.$date.'_'.str_replace(':','',$time); }
function cw_demo_ok($date,$time){
    $d=cw_date($date);
    if(!$d || !in_array($time,CW_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>cw_now()->modify('+2 hours') && $start<=cw_now()->modify('+'.CW_DEMO_DAYS.' days');
}
function cw_demo_taken($date,$time){ return (bool)get_option(cw_demo_key($date,$time)); }
function cw_demo_calendar(){
    $out=[];
    $d=cw_now()->setTime(0,0);
    for($i=0;$i<=CW_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(CW_DEMO_TIMES,fn($t)=>cw_demo_ok($ymd,$t) && !cw_demo_taken($ymd,$t)));
    }
    return $out;
}

/* Sweep: rolling alert rules, usage warnings, trial and cancellation ends. Runs hourly and whenever an app screen loads. */
function cw_sweep_org($org,$force=false){
    if(!$force && get_transient('cw_swept_'.$org))return;
    set_transient('cw_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=cw_today();
    cw_rules_rolling($org);
    $max=(int)cw_limit($org,'responses');
    if($max){
        $used=cw_month_responses($org);
        $month=cw_now()->format('Y-m');
        foreach([100,80] as $pct){
            if($used>=$max*$pct/100 && cw_meta($org,'usage_warned_'.$pct)!==$month){
                cw_set($org,'usage_warned_'.$pct,$month);
                cw_alert($org,'billing',$pct===100?'You\'ve used all '.number_format($max).' responses on your plan this month. Survey links pause until next month or an upgrade.':'You\'ve used '.$pct.'% of this month\'s '.number_format($max).' responses.','billing');
                break;
            }
        }
    }
    if(cw_meta($org,'status')==='trialing' && cw_meta($org,'trial_ends')<$today){
        cw_set($org,'plan','starter');
        cw_set($org,'status','free');
        cw_alert($org,'billing','Your Growth trial ended and the workspace moved to Starter. Choose a plan to keep email alerts, CSV import and more than one survey link.','billing');
    }
    if(cw_meta($org,'cancel_at') && cw_meta($org,'cancel_at')<=$today){
        delete_post_meta($org,'_cw_cancel_at');
        cw_set($org,'plan','starter');
        cw_set($org,'status','free');
        cw_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('cw_hourly',function(){
    foreach(get_posts(['post_type'=>'cw_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)cw_sweep_org($org);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a workspace removes its feedback, surveys, alerts and memberships. Deleting a demo frees its slot.
add_action('before_delete_post',function($id){
    global $wpdb;
    $type=get_post_type($id);
    if($type==='cw_demo'){
        $key=cw_demo_key(cw_meta($id,'date'),cw_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type!=='cw_org')return;
    $wpdb->delete(cw_table(),['org'=>(int)$id]);
    foreach(['survey','alert'] as $t)foreach(cw_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(cw_members($id) as $u)foreach(['cw_org','cw_role','cw_seen_alert','cw_mute'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(cw_pending_invites($id)) as $token)delete_option('cw_invite_'.$token);
},5);
// A deleted member's feedback stays; it just becomes unassigned, and what they added is credited to nobody.
add_action('delete_user',function($uid){
    global $wpdb;
    $org=cw_org($uid);
    if(!$org)return;
    $wpdb->update(cw_table(),['assignee'=>0],['org'=>$org,'assignee'=>(int)$uid]);
    $wpdb->update(cw_table(),['author'=>0],['org'=>$org,'author'=>(int)$uid]);
});

require __DIR__.'/actions.php';
require __DIR__.'/survey.php';
if(is_admin() || defined('CW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
