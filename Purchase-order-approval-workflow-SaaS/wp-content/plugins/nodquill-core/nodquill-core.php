<?php
/*
Plugin Name: Nodquill Core
Description: Purchase order approvals for small and mid-sized businesses: workspaces, role permissions, purchase orders with line items, approval rules by amount and department, budgets, vendors, a vendor order link, receiving and invoice matching, alerts, CSV export, demo booking and a plan structure ready for billing.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: nodquill
*/
defined('ABSPATH') || exit;

// Workspace role => [label, what it is for, permissions]. "_own" permissions apply to orders the person requested.
const NQ_ROLES=[
    'owner'=>['Owner','Runs the workspace, its plan and its approval rules.',['po.view','po.create','po.edit','po.approve','po.issue','po.receive','po.cancel','vendors.edit','rules.edit','budgets.edit','team.manage','settings.edit','data.export','billing.manage']],
    'admin'=>['Finance admin','Sets rules and budgets, sends approved orders and matches invoices.',['po.view','po.create','po.edit','po.approve','po.issue','po.receive','po.cancel','vendors.edit','rules.edit','budgets.edit','team.manage','settings.edit','data.export']],
    'approver'=>['Approver','Approves the orders routed to them and sees every order.',['po.view','po.create','po.approve','po.receive','vendors.edit']],
    'requester'=>['Requester','Raises purchase requests and receives their own deliveries.',['po.view_own','po.create','po.receive_own']],
];
const NQ_PERMISSIONS=[
    'po.view_own'=>'See the orders they requested',
    'po.view'=>'See every order',
    'po.create'=>'Raise purchase requests',
    'po.edit'=>'Edit anyone\'s draft or returned order',
    'po.approve'=>'Approve orders routed to them',
    'po.issue'=>'Send approved orders to vendors',
    'po.receive_own'=>'Receive deliveries for their own orders',
    'po.receive'=>'Receive any delivery and match invoices',
    'po.cancel'=>'Cancel approved or sent orders',
    'vendors.edit'=>'Add and edit vendors',
    'rules.edit'=>'Change approval rules',
    'budgets.edit'=>'Change departments and budgets',
    'team.manage'=>'Invite teammates and change roles',
    'settings.edit'=>'Change workspace settings',
    'data.export'=>'Export orders as CSV',
    'billing.manage'=>'Change plan and billing',
];
// Plan => limits and flat monthly prices. "price_year" is the monthly price billed yearly. 0 means no limit.
const NQ_PLANS=[
    'starter'=>['name'=>'Starter','price'=>0,'price_year'=>0,'seats'=>3,'pos'=>20,'steps'=>1,'budgets'=>false,'csv'=>false,'nudge'=>false,'delegate'=>false,'brand'=>false,
        'blurb'=>'For a small team replacing email sign-offs.',
        'features'=>['3 teammates','20 purchase orders a month','1 approval step','Vendor order links','Receiving and invoice check']],
    'team'=>['name'=>'Team','price'=>39,'price_year'=>31,'seats'=>15,'pos'=>0,'steps'=>0,'budgets'=>true,'csv'=>true,'nudge'=>true,'delegate'=>false,'brand'=>false,
        'blurb'=>'For a business with departments and budgets.',
        'features'=>['15 teammates','Unlimited purchase orders','Multi-step rules by amount and department','Monthly department budgets','Reminders for late approvals','CSV export']],
    'business'=>['name'=>'Business','price'=>99,'price_year'=>79,'seats'=>60,'pos'=>0,'steps'=>0,'budgets'=>true,'csv'=>true,'nudge'=>true,'delegate'=>true,'brand'=>true,
        'blurb'=>'For finance teams with controls to prove.',
        'features'=>['Everything in Team','60 teammates','Out-of-office delegation','Your PO number prefix, terms and color','Approval deadline you set','Priority support']],
];
const NQ_TRIAL_DAYS=14;
const NQ_TRIAL_PLAN='team';
const NQ_STATUS=[
    'draft'=>'Draft','pending'=>'Waiting for approval','changes'=>'Changes requested','approved'=>'Approved','issued'=>'Sent to vendor',
    'partial'=>'Partly received','received'=>'Received','closed'=>'Closed','rejected'=>'Rejected','cancelled'=>'Cancelled',
];
const NQ_OPEN=['draft','pending','changes','approved','issued','partial','received'];
const NQ_COMMITTED=['approved','issued','partial','received','closed'];
const NQ_CATEGORIES=['Inventory & materials','Equipment','Software & subscriptions','Services & repairs','Office supplies','Marketing','Travel','Other'];
const NQ_DEPARTMENTS=['Operations'=>['budget'=>5000,'head'=>0],'Sales & marketing'=>['budget'=>2000,'head'=>0],'Office'=>['budget'=>1000,'head'=>0]];
const NQ_TERMS=['Due on receipt','Net 15','Net 30','Net 45','Net 60','Prepaid'];
const NQ_APPROVERS=['dept_head'=>'The department head','role:admin'=>'Any finance admin','role:owner'=>'Any owner','role:approver'=>'Any approver'];
const NQ_SIZES=['1-10'=>'1 to 10 people','11-50'=>'11 to 50','51-200'=>'51 to 200','201+'=>'More than 200'];
const NQ_UPLOAD_TYPES=['pdf'=>'application/pdf','jpg|jpeg'=>'image/jpeg','png'=>'image/png'];
const NQ_MAX_UPLOAD=10485760;
const NQ_MATCH_TOLERANCE=2; // percent an invoice may differ from the received value before it is held
const NQ_SLA_HOURS=24;
const NQ_DEMO_DAYS=21;
const NQ_DEMO_TIMES=['09:00','09:30','10:00','11:00','11:30','13:00','14:00','14:30','15:30','16:00'];
const NQ_COLORS=['#2747D9','#17885A','#C7353F','#0E7490','#B45309','#7C3AED','#16224F'];
const NQ_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare purchase order approval tools','reviews'=>'Customer reviews','book-a-demo'=>'Book a demo',
    'guides'=>'Purchase order guides','login'=>'Log in','signup'=>'Start free'
];

require __DIR__.'/guides.php';

function nq_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'nodquill','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('nq_org',['label'=>'Workspaces']+$hidden);
    register_post_type('nq_po',['label'=>'Purchase orders','delete_with_user'=>false]+$hidden);
    register_post_type('nq_vendor',['label'=>'Vendors','delete_with_user'=>false]+$hidden);
    register_post_type('nq_alert',['label'=>'Alerts']+$hidden);
    register_post_type('nq_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?nq_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?nq_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?nq_app=$matches[1]&nq_id=$matches[2]','top');
    add_rewrite_rule('^po/([A-Za-z0-9]{32})/?$','index.php?nq_po=$matches[1]','top');
}
add_action('init','nq_register');
add_filter('query_vars',fn($v)=>array_merge($v,['nq_app','nq_id','nq_po']));

register_activation_hook(__FILE__,function(){
    nq_register();
    add_role('nq_member','Nodquill member',['read'=>true]);
    foreach(NQ_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('guides');
    foreach(NQ_GUIDES as $slug=>$g){
        if(!get_page_by_path('guides/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    nq_storage_dir();
    if(!wp_next_scheduled('nq_hourly'))wp_schedule_event(time()+300,'hourly','nq_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('nq_hourly');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(nq_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?nq_app_url():$to,10,3);

/* URLs and request helpers */
function nq_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)); }
function nq_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(nq_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function nq_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(nq_clean_args($args),home_url($path));
}
function nq_vendor_url($po){ return home_url('/po/'.nq_meta($po,'token').'/'); }
function nq_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function nq_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function nq_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function nq_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v)):[];
}
function nq_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function nq_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_nq_'.$key,true); }
function nq_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_nq_'.$key,is_string($value)?wp_slash($value):$value); }
function nq_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_nq_'.$key); }
function nq_posts($type,$org,$args=[]){
    $meta=[['key'=>'_nq_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'nq_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function nq_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'nq_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    nq_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)nq_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function nq_get($type,$id,$org=null){
    $org??=nq_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='nq_'.$type && (int)nq_meta($p,'org')===(int)$org) ? $p : null;
}
function nq_history($post,$text,$uid=0,$kind='event'){
    add_post_meta(is_object($post)?$post->ID:$post,'_nq_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]);
}
function nq_events($post){
    $e=get_post_meta(is_object($post)?$post->ID:$post,'_nq_event');
    return array_reverse(is_array($e)?$e:[]);
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function nq_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }

/* Workspace, membership and permissions */
function nq_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'nq_org',true):0;
    return $org && get_post_type($org)==='nq_org' ? $org : 0;
}
function nq_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'nq_role',true);
    return isset(NQ_ROLES[$r])?$r:'requester';
}
function nq_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid || !nq_org($uid))return false;
    return in_array($perm,NQ_ROLES[nq_role($uid)][2],true);
}
// Order-level checks: the full permission, or its "_own" form when the person requested the order.
function nq_can_po($po,$perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$po || (int)nq_meta($po,'org')!==nq_org($uid))return false;
    if(nq_can($perm,$uid))return true;
    $own=(int)nq_meta($po,'requester')===(int)$uid;
    if($perm==='po.view')return $own || nq_can_act($po,$uid) || nq_acted($po,$uid);
    if($perm==='po.edit')return $own && nq_can('po.create',$uid);
    return $own && nq_can($perm.'_own',$uid);
}
function nq_members($org){
    return get_users(['meta_key'=>'nq_org','meta_value'=>(int)$org,'orderby'=>'display_name','order'=>'ASC']);
}
function nq_member_name($uid){
    $u=$uid?get_userdata((int)$uid):null;
    return $u?$u->display_name:'Nobody';
}
function nq_is_member_of($uid,$org){ return $uid && nq_org((int)$uid)===(int)$org; }
function nq_oset($org,$key,$default=''){
    $v=nq_meta($org,$key);
    return $v===''?$default:$v;
}
function nq_departments($org){
    $d=nq_meta($org,'departments');
    return is_array($d) && $d?$d:NQ_DEPARTMENTS;
}
function nq_create_org($name,$owner,$size='1-10',$extra=[]){
    $org=nq_insert('org',0,$name,$extra+['size'=>$size,'color'=>NQ_COLORS[0],'prefix'=>'PO','terms_text'=>'','address'=>'','sla'=>NQ_SLA_HOURS,'departments'=>NQ_DEPARTMENTS,'rules'=>nq_default_rules(),'next_no'=>1001]);
    nq_set($org,'org',$org);
    nq_set($org,'plan',NQ_TRIAL_PLAN);
    nq_set($org,'cycle','month');
    nq_set($org,'status','trialing');
    nq_set($org,'trial_ends',gmdate('Y-m-d',time()+NQ_TRIAL_DAYS*DAY_IN_SECONDS));
    nq_set($org,'invoices',[]);
    update_user_meta($owner,'nq_org',$org);
    update_user_meta($owner,'nq_role','owner');
    $deps=nq_departments($org);
    foreach($deps as $k=>$d)$deps[$k]['head']=$owner;
    nq_set($org,'departments',$deps);
    return $org;
}

/* Approval rules: an ordered list of steps. A step applies when the order total reaches its threshold
 * and, if set, the order's department matches. Steps run one after another in list order. */
function nq_default_rules(){
    return [
        's1'=>['id'=>'s1','name'=>'Department head','min'=>500,'dept'=>'','who'=>'dept_head','on'=>1],
        's2'=>['id'=>'s2','name'=>'Finance review','min'=>2500,'dept'=>'','who'=>'role:admin','on'=>1],
    ];
}
function nq_rules($org){ $r=nq_meta($org,'rules'); return is_array($r)?$r:[]; }
function nq_active_rules($org){ return array_filter(nq_rules($org),fn($r)=>!empty($r['on'])); }
function nq_rule_applies($rule,$total,$dept){
    if(empty($rule['on']))return false;
    if((float)$total<(float)$rule['min'])return false;
    return $rule['dept']==='' || $rule['dept']===$dept;
}
// Starter allows one step: only the first active step counts there.
function nq_route_rules($org){
    $rules=array_values(nq_active_rules($org));
    $cap=nq_limit($org,'steps');
    return $cap?array_slice($rules,0,$cap):$rules;
}
function nq_who_label($who,$org,$dept=''){
    if(str_starts_with($who,'u:'))return nq_member_name((int)substr($who,2));
    if($who==='dept_head'){
        $head=(int)(nq_departments($org)[$dept]['head']??0);
        return $dept && $head?nq_member_name($head).' ('.$dept.' head)':'The department head';
    }
    return NQ_APPROVERS[$who]??'Someone';
}
// Who may sign a step, before delegation and the no-self-approval rule.
function nq_step_people($org,$who,$dept){
    $ids=[];
    if(str_starts_with($who,'u:'))$ids=[(int)substr($who,2)];
    elseif($who==='dept_head')$ids=[(int)(nq_departments($org)[$dept]['head']??0)];
    elseif(str_starts_with($who,'role:')){
        $role=substr($who,5);
        foreach(nq_members($org) as $m)if(nq_role($m->ID)===$role)$ids[]=$m->ID;
    }
    return array_values(array_filter($ids,fn($id)=>$id && nq_is_member_of($id,$org) && nq_can('po.approve',$id)));
}
// The people who can sign a step right now: the assigned people (or their delegates while away), never the requester.
// When that leaves nobody, owners and finance admins other than the requester step in. Only a lone owner signs their own order.
function nq_step_signers($po,$step){
    $org=(int)nq_meta($po,'org');
    $req=(int)nq_meta($po,'requester');
    $out=[];
    foreach(nq_step_people($org,$step['who'],(string)nq_meta($po,'dept')) as $id){
        $d=nq_delegate($id);
        if($d && nq_is_member_of($d,$org) && nq_can('po.approve',$d))$out[]=$d;
        else $out[]=$id;
    }
    $out=array_values(array_unique(array_filter($out,fn($id)=>$id!==$req)));
    if(!$out){
        foreach(nq_members($org) as $m)if($m->ID!==$req && in_array(nq_role($m->ID),['owner','admin'],true))$out[]=$m->ID;
    }
    if(!$out && nq_role($req)==='owner')$out=[$req];
    return $out;
}
// Business plan: a teammate who is away hands their approvals to a delegate until a date.
function nq_delegate($uid){
    $org=nq_org($uid);
    if(!$org || !nq_limit($org,'delegate'))return 0;
    $until=(string)get_user_meta($uid,'nq_away_until',true);
    $to=(int)get_user_meta($uid,'nq_delegate',true);
    return $to && $until && $until>=nq_today()?$to:0;
}
function nq_build_chain($po){
    $org=(int)nq_meta($po,'org');
    $total=nq_total($po);
    $dept=(string)nq_meta($po,'dept');
    $chain=[];
    foreach(nq_route_rules($org) as $r){
        if(!nq_rule_applies($r,$total,$dept))continue;
        $chain[]=['rule'=>$r['id'],'name'=>$r['name'],'who'=>$r['who'],'state'=>'waiting','by'=>0,'at'=>'','sig'=>'','note'=>'','since'=>''];
    }
    return $chain;
}
function nq_chain($po){ $c=nq_meta($po,'chain'); return is_array($c)?$c:[]; }
function nq_current_step($po){
    foreach(nq_chain($po) as $i=>$s)if($s['state']==='waiting')return $i;
    return null;
}
function nq_can_act($po,$uid=0){
    $uid=$uid?:get_current_user_id();
    if(nq_meta($po,'status')!=='pending')return false;
    $i=nq_current_step($po);
    return $i!==null && in_array((int)$uid,nq_step_signers($po,nq_chain($po)[$i]),true);
}
function nq_acted($po,$uid){
    foreach(nq_chain($po) as $s)if((int)$s['by']===(int)$uid)return true;
    return false;
}
// Preview of a route for any amount: used by the form, the rules tester and the guide tool.
function nq_route_preview($org,$total,$dept){
    $out=[];
    foreach(nq_route_rules($org) as $r)if(nq_rule_applies($r,$total,$dept))$out[]=['name'=>$r['name'],'who'=>nq_who_label($r['who'],$org,$dept)];
    return $out;
}

/* Orders */
function nq_status($po){ $s=nq_meta($po,'status'); return isset(NQ_STATUS[$s])?$s:'draft'; }
function nq_lines($po){ $l=nq_meta($po,'lines'); return is_array($l)?$l:[]; }
function nq_subtotal_of($lines){ return round(array_sum(array_map(fn($l)=>(float)$l['qty']*(float)$l['price'],$lines)),2); }
function nq_total_of($lines,$tax,$ship){ $s=nq_subtotal_of($lines); return round($s+$s*(float)$tax/100+(float)$ship,2); }
function nq_total($po){ return nq_total_of(nq_lines($po),(float)nq_meta($po,'tax'),(float)nq_meta($po,'shipping')); }
function nq_number($po){ return (string)nq_meta($po,'number'); }
function nq_label($po){ return nq_number($po).' '.nq_name($po->ID); }
// The next PO number. Each number is claimed with INSERT IGNORE so two people saving at once never share one.
function nq_next_number($org){
    $n=max(1001,(int)nq_meta($org,'next_no'));
    for($i=0;$i<50;$i++,$n++){
        if(nq_claim('nq_ponum_'.$org.'_'.$n,1)){
            nq_set($org,'next_no',$n+1);
            return nq_oset($org,'prefix','PO').'-'.$n;
        }
    }
    return nq_oset($org,'prefix','PO').'-'.$n.'-'.strtolower(nq_token(4));
}
function nq_visible_pos($org,$uid=0,$args=[]){
    $uid=$uid?:get_current_user_id();
    if(!nq_can('po.view',$uid)){
        $mine=nq_posts('po',$org,$args+['meta_query'=>[['key'=>'_nq_requester','value'=>(int)$uid]]]);
        $ids=wp_list_pluck($mine,'ID');
        foreach(nq_posts('po',$org,$args) as $p)if(!in_array($p->ID,$ids,true) && (nq_can_act($p,$uid) || nq_acted($p,$uid)))$mine[]=$p;
        usort($mine,fn($a,$b)=>$b->ID<=>$a->ID);
        return $mine;
    }
    return nq_posts('po',$org,$args);
}
function nq_month_po_count($org){
    $start=nq_now()->format('Y-m-01');
    return count(nq_posts('po',$org,['fields'=>'ids','date_query'=>[['after'=>$start,'inclusive'=>true]]]));
}
function nq_po_room($org){
    $cap=nq_limit($org,'pos');
    return $cap?max(0,$cap-nq_month_po_count($org)):PHP_INT_MAX;
}
function nq_approval_queue($org,$uid){
    return array_values(array_filter(nq_posts('po',$org,['meta_query'=>[['key'=>'_nq_status','value'=>'pending']]]),fn($p)=>nq_can_act($p,$uid)));
}
function nq_received_value($po){
    $sum=0;
    foreach(nq_lines($po) as $l)$sum+=min((float)($l['got']??0),(float)$l['qty'])*(float)$l['price'];
    $sub=nq_subtotal_of(nq_lines($po));
    $tax=(float)nq_meta($po,'tax');
    $ratio=$sub>0?$sum/$sub:0;
    return round($sum+$sum*$tax/100+(float)nq_meta($po,'shipping')*$ratio,2);
}
// Three-way check: what was ordered, what arrived, what the vendor billed.
function nq_match($po){
    $inv=nq_meta($po,'invoice');
    if(!is_array($inv))return null;
    $recv=nq_received_value($po);
    $diff=round((float)$inv['amount']-$recv,2);
    $pct=$recv>0?abs($diff)/$recv*100:100;
    return ['received'=>$recv,'billed'=>(float)$inv['amount'],'diff'=>$diff,'pct'=>$pct,'ok'=>$pct<=NQ_MATCH_TOLERANCE];
}

/* Budgets: monthly per department. Committed is approved and later; pending is still in approval. */
function nq_month_key($mysql=''){ return substr($mysql?:current_time('mysql'),0,7); }
function nq_spend($org,$month=''){
    $month=$month?:nq_month_key();
    $out=[];
    foreach(array_keys(nq_departments($org)) as $d)$out[$d]=['committed'=>0,'pending'=>0];
    foreach(nq_posts('po',$org) as $p){
        $st=nq_status($p);
        $d=(string)nq_meta($p,'dept');
        if(!isset($out[$d]))continue;
        if(in_array($st,NQ_COMMITTED,true) && nq_month_key((string)nq_meta($p,'approved_at'))===$month)$out[$d]['committed']+=nq_total($p);
        if($st==='pending' && nq_month_key((string)nq_meta($p,'submitted_at'))===$month)$out[$d]['pending']+=nq_total($p);
    }
    return $out;
}
function nq_budget_note($org,$dept,$amount,$exclude=0){
    if(!nq_limit($org,'budgets'))return '';
    $b=(float)(nq_departments($org)[$dept]['budget']??0);
    if($b<=0)return '';
    $spent=nq_spend($org)[$dept]['committed']??0;
    if($exclude && in_array(nq_status($exclude),NQ_COMMITTED,true))$spent-=nq_total($exclude);
    $after=$spent+$amount;
    if($after<=$b)return '';
    return 'This takes '.$dept.' to '.round($after/$b*100).'% of its '.nq_now()->format('F').' budget ('.nq_money($after).' of '.nq_money($b).').';
}

/* Vendors */
function nq_vendors($org,$active_only=false){
    $v=nq_posts('vendor',$org,['orderby'=>'title','order'=>'ASC']);
    return $active_only?array_values(array_filter($v,fn($x)=>!nq_meta($x,'archived'))):$v;
}
function nq_vendor_spend($vendor){
    $sum=0;
    foreach(nq_posts('po',(int)nq_meta($vendor,'org'),['meta_query'=>[['key'=>'_nq_vendor','value'=>$vendor->ID]]]) as $p)if(in_array(nq_status($p),NQ_COMMITTED,true))$sum+=nq_total($p);
    return $sum;
}

/* Private file storage. Quotes and invoices live under uploads/nodquill-private, which the web server refuses to serve. */
function nq_storage_dir($sub=''){
    $base=trailingslashit(wp_upload_dir(null,false)['basedir']).'nodquill-private';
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
function nq_upload_limit(){ return (int)min(NQ_MAX_UPLOAD,wp_max_upload_size()); }
function nq_size_label($bytes){
    $b=(int)$bytes;
    if($b>=1048576)return rtrim(rtrim(number_format($b/1048576,1),'0'),'.').' MB';
    return max(1,(int)round($b/1024)).' KB';
}
// Checks and stores one uploaded file. Returns the file record, null when none was sent, or a string error.
function nq_store_upload($field,$org,$po){
    $f=$_FILES[$field]??null;
    if(!$f || !is_array($f) || ($f['error']??4)===UPLOAD_ERR_NO_FILE)return null;
    if(is_array($f['name']))return 'Upload one file at a time.';
    if($f['error']===UPLOAD_ERR_INI_SIZE || $f['error']===UPLOAD_ERR_FORM_SIZE || $f['size']>nq_upload_limit())return 'That file is larger than '.nq_size_label(nq_upload_limit()).'.';
    if($f['error']!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']))return 'The upload didn\'t finish. Try again.';
    $check=wp_check_filetype_and_ext($f['tmp_name'],$f['name'],NQ_UPLOAD_TYPES);
    $mime=function_exists('finfo_open')?(string)finfo_file(finfo_open(FILEINFO_MIME_TYPE),$f['tmp_name']):'';
    if(!$check['ext'] || !in_array($mime,NQ_UPLOAD_TYPES,true) || $mime!==$check['type'])return 'Upload a PDF, JPG or PNG file.';
    $rel=(int)$org.'/'.(int)$po.'/'.strtolower(nq_token(24)).'.'.$check['ext'];
    nq_storage_dir((int)$org.'/'.(int)$po);
    if(!move_uploaded_file($f['tmp_name'],nq_storage_dir().'/'.$rel))return 'The file couldn\'t be saved. Try again.';
    return ['file'=>$rel,'name'=>sanitize_file_name($f['name']),'mime'=>$mime,'size'=>(int)$f['size'],'at'=>current_time('mysql')];
}
function nq_delete_file($rel){
    $rel=(string)$rel;
    if($rel==='' || str_contains($rel,'..'))return;
    $path=nq_storage_dir().'/'.$rel;
    if(is_file($path))wp_delete_file($path);
}
function nq_send_file($file){
    $rel=(string)($file['file']??'');
    $path=nq_storage_dir().'/'.$rel;
    if($rel==='' || str_contains($rel,'..') || !is_file($path))wp_die('This file is no longer available.','Not found',404);
    $name=sanitize_file_name((string)($file['name']??''))?:'file';
    $mime=(string)($file['mime']??'')?:'application/octet-stream';
    nocache_headers();
    header('Content-Type: '.$mime);
    header('X-Content-Type-Options: nosniff');
    header('Content-Security-Policy: default-src \'none\'; sandbox');
    $inline=in_array($mime,['application/pdf','image/jpeg','image/png'],true) && nq_query('dl')!=='1';
    header('Content-Disposition: '.($inline?'inline':'attachment').'; filename="'.$name.'"');
    header('Content-Length: '.filesize($path));
    readfile($path);
    exit;
}

/* Plans and billing */
function nq_plan($org){ $p=nq_meta($org,'plan'); return isset(NQ_PLANS[$p])?$p:'starter'; }
function nq_limit($org,$key){ return NQ_PLANS[nq_plan($org)][$key]; }
function nq_pending_invites($org){ $inv=nq_meta($org,'invites'); return is_array($inv)?$inv:[]; }
function nq_seats_used($org){ return count(nq_members($org))+count(nq_pending_invites($org)); }
function nq_price($plan,$cycle){ return (float)($cycle==='year'?NQ_PLANS[$plan]['price_year']:NQ_PLANS[$plan]['price']); }
function nq_charge($plan,$cycle){ return round(nq_price($plan,$cycle)*($cycle==='year'?12:1),2); }
// Whether the workspace fits inside a plan's limits.
function nq_plan_fits($org,$plan){
    $p=NQ_PLANS[$plan];
    if($p['seats'] && nq_seats_used($org)>$p['seats'])return 'You have '.nq_seats_used($org).' teammates and invites. '.$p['name'].' allows '.$p['seats'].'. Remove some first.';
    $active=count(nq_active_rules($org));
    if($p['steps'] && $active>$p['steps'])return 'You have '.$active.' approval steps turned on. '.$p['name'].' allows '.$p['steps'].'. Turn the others off first.';
    return '';
}
// A payment provider takes over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls nq_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function nq_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('nodquill_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=nq_now();
    nq_set($org,'plan',$plan);
    nq_set($org,'cycle',$cycle);
    nq_set($org,'status',$plan==='starter'?'free':'active');
    nq_set($org,'period_end',$plan==='starter'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    nq_unset($org,'cancel_at');
    if($plan!=='starter'){
        $inv=(array)nq_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>nq_charge($plan,$cycle),'number'=>'NQ-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        nq_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('nodquill_plan_changed',$org,$plan,$cycle);
    return '';
}
function nq_status_label($org){
    $status=nq_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.nq_date_label(nq_meta($org,'trial_ends'));
    if(nq_meta($org,'cancel_at'))return 'Ends '.nq_date_label(nq_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.nq_date_label(nq_meta($org,'period_end'));
    return 'Free plan';
}

/* Dates and money */
function nq_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function nq_today(){ return nq_now()->format('Y-m-d'); }
function nq_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function nq_date_label($date,$fmt='M j'){
    $d=nq_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function nq_days_until($date){
    $d=nq_date((string)$date);
    if(!$d)return null;
    return (int)nq_now()->setTime(0,0)->diff($d)->format('%r%a');
}
function nq_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function nq_hours_since($mysql){
    $t=$mysql?strtotime(get_gmt_from_date($mysql).' UTC'):0;
    return $t?max(0,(time()-$t)/3600):0;
}
function nq_duration($hours){
    if($hours<1)return max(1,(int)round($hours*60)).' min';
    if($hours<48)return round($hours,$hours<10?1:0).' h';
    return round($hours/24,1).' days';
}
function nq_money($n,$cents=null){
    $n=(float)$n;
    $cents??=floor($n)!=$n;
    return ($n<0?'-':'').'$'.number_format(abs($n),$cents?2:0);
}
function nq_amount($v){
    $v=str_replace([',','$',' '],'',(string)$v);
    return is_numeric($v)?round((float)$v,2):null;
}
function nq_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}

/* Alerts. Audience: everyone, admins, billing, one person (user id), or "po" (people who see every order plus the requester). */
function nq_alert($org,$kind,$text,$aud='all',$extra=[]){
    if(isset($extra['po']) && !isset($extra['req']))$extra['req']=(int)nq_meta((int)$extra['po'],'requester');
    return nq_insert('alert',$org,$text,['kind'=>$kind,'aud'=>(string)$aud]+$extra);
}
function nq_alert_visible($a,$uid){
    $aud=(string)nq_meta($a,'aud');
    if($aud==='all')return true;
    if(ctype_digit($aud))return (int)$aud===(int)$uid;
    if($aud==='admins')return nq_can('team.manage',$uid);
    if($aud==='billing')return nq_can('billing.manage',$uid);
    if($aud==='po')return nq_can('po.view',$uid) || (int)nq_meta($a,'req')===(int)$uid;
    return false;
}
function nq_alerts($org,$uid,$limit=40){
    $out=[];
    foreach(nq_posts('alert',$org,['numberposts'=>300]) as $a){
        if(nq_alert_visible($a,$uid))$out[]=$a;
        if(count($out)>=$limit)break;
    }
    return $out;
}
function nq_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'nq_seen_alert',true);
    return count(array_filter(nq_alerts($org,$uid,99),fn($a)=>$a->ID>$seen));
}
function nq_mail($to,$subject,$text,$link='',$org=0){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    $prefix=$org?nq_name($org):'Nodquill';
    return wp_mail($to,'['.$prefix.'] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nSent by Nodquill purchase order approvals");
}
function nq_mail_user($uid,$subject,$text,$link='',$org=0){
    $u=get_userdata((int)$uid);
    if(!$u || get_user_meta($u->ID,'nq_mute',true))return false;
    return nq_mail($u->user_email,$subject,$text,$link,$org);
}
// Tells the people who can sign the current step that an order is waiting for them.
function nq_notify_step($po,$reminder=false){
    $i=nq_current_step($po);
    if($i===null)return;
    $org=(int)nq_meta($po,'org');
    $step=nq_chain($po)[$i];
    $req=nq_member_name((int)nq_meta($po,'requester'));
    foreach(nq_step_signers($po,$step) as $uid){
        $text=($reminder?'Reminder: ':'').nq_label($po).' for '.nq_money(nq_total($po)).' from '.$req.' needs your approval ('.$step['name'].').';
        nq_alert($org,$reminder?'overdue':'submitted',$text,(string)$uid,['po'=>$po->ID]);
        nq_mail_user($uid,($reminder?'Still waiting: ':'Approve ').nq_number($po).' for '.nq_money(nq_total($po)),$text,nq_app_url('order',$po->ID),$org);
    }
}

/* Slot claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function nq_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}
function nq_demo_key($date,$time){ return 'nq_demo_'.$date.'_'.str_replace(':','',$time); }
function nq_demo_ok($date,$time){
    $d=nq_date($date);
    if(!$d || !in_array($time,NQ_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>nq_now()->modify('+2 hours') && $start<=nq_now()->modify('+'.NQ_DEMO_DAYS.' days');
}
function nq_demo_calendar(){
    $out=[];
    $d=nq_now()->setTime(0,0);
    for($i=0;$i<=NQ_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(NQ_DEMO_TIMES,fn($t)=>nq_demo_ok($ymd,$t) && !get_option(nq_demo_key($ymd,$t))));
    }
    return $out;
}

/* The sweep: reminds approvers about orders that waited past the deadline (Team and Business, up to three times, a day apart),
 * flags late deliveries, then ends trials and cancelled plans. Runs hourly and whenever an app screen loads. */
function nq_sweep_org($org,$force=false){
    if(!$force && get_transient('nq_swept_'.$org))return;
    set_transient('nq_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $today=nq_today();
    $sla=nq_limit($org,'brand')?max(1,(int)nq_oset($org,'sla',NQ_SLA_HOURS)):NQ_SLA_HOURS;
    foreach(nq_posts('po',$org,['meta_query'=>[['key'=>'_nq_status','value'=>['pending','issued','partial'],'compare'=>'IN']]]) as $po){
        $st=nq_status($po);
        if($st==='pending' && nq_limit($org,'nudge')){
            $i=nq_current_step($po);
            if($i===null)continue;
            $chain=nq_chain($po);
            $since=$chain[$i]['since']?:(string)nq_meta($po,'submitted_at');
            $nudges=(int)($chain[$i]['nudges']??0);
            $last=(string)($chain[$i]['nudged']??'');
            if(nq_hours_since($since)>=$sla && $nudges<3 && (!$last || nq_hours_since($last)>=24)){
                $chain[$i]['nudges']=$nudges+1;
                $chain[$i]['nudged']=current_time('mysql');
                nq_set($po,'chain',$chain);
                nq_history($po,'Reminder sent: '.$chain[$i]['name'].' has waited '.nq_duration(nq_hours_since($since)),0,'reminder');
                nq_notify_step($po,true);
            }
        }
        if(in_array($st,['issued','partial'],true) && ($need=(string)nq_meta($po,'needed_by')) && $need<$today && !nq_meta($po,'late_flag')){
            nq_set($po,'late_flag',1);
            nq_history($po,'Delivery is late. It was needed by '.nq_date_label($need,'M j'),0,'late');
            nq_alert($org,'late',nq_label($po).' from '.nq_name((int)nq_meta($po,'vendor')).' was needed by '.nq_date_label($need).' and hasn\'t been fully received.','po',['po'=>$po->ID]);
        }
    }
    if(nq_meta($org,'status')==='trialing' && nq_meta($org,'trial_ends')<$today){
        nq_set($org,'plan','starter');
        nq_set($org,'status','free');
        nq_alert($org,'billing','Your Team trial ended and the workspace moved to Starter. Only the first approval step now applies. Choose a plan to keep multi-step rules and budgets.','billing');
    }
    if(nq_meta($org,'cancel_at') && nq_meta($org,'cancel_at')<=$today){
        nq_unset($org,'cancel_at');
        nq_set($org,'plan','starter');
        nq_set($org,'status','free');
        nq_alert($org,'billing','Your paid plan ended and the workspace moved to Starter.','billing');
    }
}
add_action('nq_hourly',function(){
    foreach(get_posts(['post_type'=>'nq_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)nq_sweep_org($org,true);
});

/* Sitemaps list marketing pages and guides only. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');

// Deleting a record removes what hangs off it: an order's files, a workspace's orders, vendors, alerts and memberships.
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='nq_demo'){
        $key=nq_demo_key(nq_meta($id,'date'),nq_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='nq_po'){
        foreach(['quote','invoice_file'] as $k){$f=nq_meta($id,$k);if(is_array($f))nq_delete_file($f['file']??'');}
        $dir=nq_storage_dir().'/'.(int)nq_meta($id,'org').'/'.$id;
        if(is_dir($dir))@rmdir($dir);
    }
    if($type!=='nq_org')return;
    foreach(['po','vendor','alert'] as $t)foreach(nq_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
    foreach(nq_members($id) as $u)foreach(['nq_org','nq_role','nq_seen_alert','nq_mute','nq_away_until','nq_delegate'] as $k)delete_user_meta($u->ID,$k);
    foreach(array_keys(nq_pending_invites($id)) as $token)delete_option('nq_invite_'.$token);
    global $wpdb;
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('nq_ponum_'.$id.'_').'%'));
    $dir=nq_storage_dir().'/'.$id;
    if(is_dir($dir))@rmdir($dir);
},5);
// When a member is deleted, their orders pass to a workspace owner instead of disappearing.
add_action('delete_user',function($uid){
    $org=nq_org($uid);
    if(!$org)return;
    $owner=0;
    foreach(nq_members($org) as $m)if($m->ID!==(int)$uid && nq_role($m->ID)==='owner'){$owner=$m->ID;break;}
    foreach(nq_posts('po',$org,['fields'=>'ids','meta_query'=>[['key'=>'_nq_requester','value'=>(int)$uid]]]) as $id)nq_set($id,'requester',$owner);
    $deps=nq_departments($org);
    foreach($deps as $k=>$d)if((int)$d['head']===(int)$uid)$deps[$k]['head']=$owner;
    nq_set($org,'departments',$deps);
});

require __DIR__.'/actions.php';
if(is_admin() || defined('NQ_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
