<?php
/*
Plugin Name: Tallyloop Billing
Description: Subscription billing dashboard for startups: workspaces, role permissions, customers, plans, subscriptions, renewal invoices, failed-payment recovery, MRR reporting, alerts, demo bookings and a billing-ready plan structure.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: tallyloop
*/
defined('ABSPATH') || exit;

// What the startup sells. Picked at signup; decides which starter plans a new workspace gets.
const TL_MODELS=[
    'saas'=>['B2B SaaS','building-2'],
    'consumer'=>['Consumer app','user'],
    'api'=>['API or developer tool','zap'],
    'service'=>['Productized service','hand-coins'],
    'media'=>['Membership or newsletter','mail'],
];
const TL_STAGES=['pre'=>'Not charging yet','early'=>'Under $10k MRR','growing'=>'$10k to $100k MRR','scaling'=>'Over $100k MRR'];
// Workspace role => [label, what it is for, permissions].
const TL_ROLES=[
    'owner'=>['Owner','Runs the workspace, the team and the Tallyloop plan.',['view','sub.manage','export','invoice.void','catalog.edit','automation.edit','team.manage','settings.edit','billing.manage']],
    'admin'=>['Admin','Manages everything except the Tallyloop plan.',['view','sub.manage','export','invoice.void','catalog.edit','automation.edit','team.manage','settings.edit']],
    'finance'=>['Finance','Runs day-to-day billing: customers, subscriptions, payments and exports.',['view','sub.manage','export']],
    'viewer'=>['Viewer','Sees the dashboard and every record without changing anything.',['view']],
];
const TL_PERMS=[
    'view'=>'See the dashboard, customers, subscriptions and invoices',
    'sub.manage'=>'Add customers, start, change, pause and cancel subscriptions, record payments',
    'export'=>'Export invoices to CSV for accounting',
    'invoice.void'=>'Void invoices and delete customers or subscriptions',
    'catalog.edit'=>'Create and change the plans you sell',
    'automation.edit'=>'Change payment recovery and alert automations',
    'team.manage'=>'Invite people and change roles',
    'settings.edit'=>'Change workspace and invoice settings',
    'billing.manage'=>'Change the Tallyloop plan',
];
// Tallyloop's own plans. 0 means no limit. "year" is the monthly price when billed yearly.
const TL_PLANS=[
    'seed'=>['name'=>'Seed','month'=>0,'year'=>0,'seats'=>2,'subs'=>50,'plans'=>3,'dunning'=>false,'export'=>false,'branding'=>false,
        'blurb'=>'For founders sending their first invoices.',
        'features'=>['Up to 50 live subscriptions','2 team members','3 plans in your catalog','MRR, churn and ARPA dashboard','Hosted invoice pages']],
    'growth'=>['name'=>'Growth','month'=>59,'year'=>47,'seats'=>6,'subs'=>1000,'plans'=>0,'dunning'=>true,'export'=>true,'branding'=>false,
        'blurb'=>'For a startup with paying customers every week.',
        'features'=>['Up to 1,000 live subscriptions','6 team members with roles','Automatic retries and reminders for failed payments','CSV export for your accountant','Unlimited plans']],
    'scale'=>['name'=>'Scale','month'=>149,'year'=>119,'seats'=>20,'subs'=>0,'plans'=>0,'dunning'=>true,'export'=>true,'branding'=>true,
        'blurb'=>'For a growing team with finance in the loop.',
        'features'=>['Unlimited subscriptions','20 team members','Your brand color and footer on invoices','Everything in Growth','Priority support with a named contact']],
];
const TL_TRIAL_DAYS=14;
const TL_SUB_STATES=['trialing'=>'Trial','active'=>'Active','past_due'=>'Past due','paused'=>'Paused','canceled'=>'Canceled'];
const TL_LIVE=['trialing','active','past_due','paused'];
const TL_INV_STATES=['open'=>'Open','paid'=>'Paid','failed'=>'Payment failed','uncollectible'=>'Uncollectible','void'=>'Void'];
const TL_CARDS=['ok'=>'Test card that pays','fails'=>'Test card that declines','none'=>'No card, pays by link'];
const TL_INTERVALS=['month'=>'Monthly','year'=>'Yearly'];
const TL_MOVES=['new'=>'New','expansion'=>'Expansion','reactivation'=>'Reactivation','contraction'=>'Contraction','churn'=>'Churn'];
const TL_DEMO_DAYS=21;
const TL_DEMO_TIMES=['09:00','09:30','10:30','11:00','13:00','14:00','14:30','15:30','16:00'];
const TL_PAGES=[
    'pricing'=>'Pricing','compare'=>'Compare billing tools','reviews'=>'Founder reviews','book-a-demo'=>'Book a demo',
    'metrics'=>'SaaS metric calculators','login'=>'Log in','signup'=>'Start free'
];
// Plans a new workspace starts with, by business model: [name, price, interval, trial days, description].
const TL_STARTER_PLANS=[
    'saas'=>[['Starter',29,'month',14,'For one team getting started.'],['Team',12,'month',14,'Priced per seat.'],['Team yearly',120,'year',14,'Priced per seat, two months free.']],
    'consumer'=>[['Plus',6,'month',7,'Everything unlocked.'],['Plus yearly',48,'year',7,'Four months free.'],['Family',12,'month',7,'Up to six people.']],
    'api'=>[['Hobby',19,'month',0,'10,000 requests a month.'],['Pro',99,'month',14,'250,000 requests a month.'],['Pro yearly',990,'year',14,'Pro, two months free.']],
    'service'=>[['Monthly retainer',1500,'month',0,'One active request at a time.'],['Priority retainer',2800,'month',0,'Two active requests.'],['Quarterly audit',900,'month',0,'Billed monthly, reviewed each quarter.']],
    'media'=>[['Member',8,'month',7,'Full archive and the weekly issue.'],['Member yearly',80,'year',7,'Two months free.'],['Supporter',20,'month',0,'Member perks and a thank-you.']],
];

require __DIR__.'/guides.php';

function tl_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'tallyloop','show_in_rest'=>false,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true];
    register_post_type('tl_org',['label'=>'Workspaces']+$hidden);
    register_post_type('tl_customer',['label'=>'Customers']+$hidden);
    register_post_type('tl_plan',['label'=>'Plans']+$hidden);
    register_post_type('tl_sub',['label'=>'Subscriptions']+$hidden);
    register_post_type('tl_invoice',['label'=>'Invoices']+$hidden);
    register_post_type('tl_move',['label'=>'MRR movements','show_in_menu'=>false]+$hidden);
    register_post_type('tl_alert',['label'=>'Alerts']+$hidden);
    register_post_type('tl_demo',['label'=>'Demo bookings']+$hidden);
    add_rewrite_rule('^app/?$','index.php?tl_app=dashboard','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?tl_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?tl_app=$matches[1]&tl_id=$matches[2]','top');
    add_rewrite_rule('^pay/([A-Za-z0-9]{32})/?$','index.php?tl_token=$matches[1]','top');
}
add_action('init','tl_register');
add_filter('query_vars',fn($v)=>array_merge($v,['tl_app','tl_id','tl_token']));

register_activation_hook(__FILE__,function(){
    tl_register();
    add_role('tl_member','Tallyloop member',['read'=>true]);
    foreach(TL_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    $parent=get_page_by_path('metrics');
    foreach(TL_GUIDES as $slug=>$g){
        if(!get_page_by_path('metrics/'.$slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$g['title'],'post_parent'=>$parent->ID]);
    }
    if(!wp_next_scheduled('tl_daily'))wp_schedule_event(time()+300,'daily','tl_daily');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('tl_daily');
    flush_rewrite_rules();
});

// Members work in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(tl_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?tl_app_url():$to,10,3);

/* URLs and request helpers */
function tl_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function tl_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='dashboard'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),home_url($path));
}
function tl_pay_link($inv){ return home_url('/pay/'.tl_meta($inv,'token').'/'); }
function tl_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function tl_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function tl_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function tl_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v):[];
}
function tl_num($v,$min=0,$max=1e9){
    $n=is_numeric($v)?(float)$v:0.0;
    return max($min,min($max,round($n,2)));
}

/* Storage. Every record is a private post tagged with its workspace. */
function tl_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_tl_'.$key,true); }
function tl_set($post,$key,$value){ update_post_meta(is_object($post)?$post->ID:$post,'_tl_'.$key,is_string($value)?wp_slash($value):$value); }
function tl_posts($type,$org,$args=[]){
    $meta=[['key'=>'_tl_org','value'=>(int)$org]];
    if(isset($args['meta_query'])){$meta=array_merge($meta,$args['meta_query']);unset($args['meta_query']);}
    return get_posts($args+['post_type'=>'tl_'.$type,'post_status'=>'private','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$meta]);
}
function tl_insert($type,$org,$title,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'tl_'.$type,'post_status'=>'private','post_title'=>wp_slash($title)],true);
    if(is_wp_error($id))return 0;
    tl_set($id,'org',(int)$org);
    foreach($meta as $k=>$v)tl_set($id,$k,$v);
    return $id;
}
// Loads a record only when it belongs to the given (or current) workspace.
function tl_get($type,$id,$org=null){
    $org??=tl_org();
    $p=$id?get_post((int)$id):null;
    return ($p && $org && $p->post_type==='tl_'.$type && (int)tl_meta($p,'org')===(int)$org) ? $p : null;
}
// Raw title: get_the_title() would prefix private posts with "Private:".
function tl_name($id){ return get_post_field('post_title',$id); }

/* Workspace, membership and permissions */
function tl_org($uid=0){
    $uid=$uid?:get_current_user_id();
    $org=$uid?(int)get_user_meta($uid,'tl_org',true):0;
    return $org && get_post_type($org)==='tl_org' ? $org : 0;
}
function tl_role($uid=0){
    $uid=$uid?:get_current_user_id();
    $r=get_user_meta($uid,'tl_role',true);
    return isset(TL_ROLES[$r])?$r:'viewer';
}
function tl_can($perm,$uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid && tl_org($uid) && in_array($perm,TL_ROLES[tl_role($uid)][2],true);
}
function tl_members($org){
    return get_users(['meta_key'=>'tl_org','meta_value'=>(int)$org,'orderby'=>'registered','order'=>'ASC']);
}
function tl_oset($org,$key,$default=''){
    $v=tl_meta($org,$key);
    return $v===''?$default:$v;
}
function tl_workspace_defaults(){
    return ['tax'=>0,'net_days'=>7,'prefix'=>'INV-','color'=>'#0E766B','retry_days'=>[3,5,7],'auto_retry'=>1,'auto_remind'=>1,'final_action'=>'cancel','trial_alert_days'=>3,'renewal_alert'=>1];
}
function tl_create_org($name,$owner,$model,$extra=[]){
    $org=tl_insert('org',0,$name,$extra+tl_workspace_defaults()+['model'=>$model,'next_number'=>1001]);
    tl_set($org,'org',$org);
    tl_set($org,'plan','growth');
    tl_set($org,'cycle','month');
    tl_set($org,'status','trialing');
    tl_set($org,'trial_ends',gmdate('Y-m-d',time()+TL_TRIAL_DAYS*DAY_IN_SECONDS));
    tl_set($org,'invoices',[]);
    update_user_meta($owner,'tl_org',$org);
    update_user_meta($owner,'tl_role','owner');
    foreach(TL_STARTER_PLANS[$model]??TL_STARTER_PLANS['saas'] as [$label,$price,$interval,$trial,$desc]){
        tl_insert('plan',$org,$label,['price'=>$price,'interval'=>$interval,'trial_days'=>$trial,'desc'=>$desc,'active'=>1],['post_author'=>$owner]);
    }
    return $org;
}
// Next invoice number, taken atomically so two billing runs never share one.
function tl_next_number($org){
    global $wpdb;
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=LAST_INSERT_ID(CAST(meta_value AS UNSIGNED)+1) WHERE post_id=%d AND meta_key='_tl_next_number'",$org));
    $n=(int)$wpdb->get_var('SELECT LAST_INSERT_ID()');
    wp_cache_delete($org,'post_meta');
    return tl_oset($org,'prefix','INV-').($n-1);
}

/* Tallyloop's own plans and billing */
function tl_plan($org){
    $p=tl_meta($org,'plan');
    return isset(TL_PLANS[$p])?$p:'seed';
}
function tl_limit($org,$key){ return TL_PLANS[tl_plan($org)][$key]; }
function tl_live_subs($org){
    return count(tl_posts('sub',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_status','value'=>TL_LIVE,'compare'=>'IN']]]));
}
function tl_pending_invites($org){
    $inv=tl_meta($org,'invites');
    return is_array($inv)?$inv:[];
}
function tl_seats_used($org){ return count(tl_members($org))+count(tl_pending_invites($org)); }
function tl_charge($plan,$cycle){
    $p=TL_PLANS[$plan];
    return $cycle==='year'?$p['year']*12:$p['month'];
}
// A payment provider can take over checkout by returning a redirect URL from this filter.
// Without one the workspace runs in test mode and the change applies at once.
// The provider's webhook calls tl_change_plan($org,$plan,$cycle,true) once payment succeeds, which skips checkout.
function tl_change_plan($org,$plan,$cycle,$paid=false){
    $url=$paid?'':apply_filters('tallyloop_checkout_url','',$org,$plan,$cycle);
    if($url)return $url;
    $now=tl_now();
    tl_set($org,'plan',$plan);
    tl_set($org,'cycle',$cycle);
    tl_set($org,'status',$plan==='seed'?'free':'active');
    tl_set($org,'period_end',$plan==='seed'?'':$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
    delete_post_meta($org,'_tl_cancel_at');
    if($plan!=='seed'){
        $inv=(array)tl_meta($org,'invoices');
        array_unshift($inv,['date'=>$now->format('Y-m-d'),'plan'=>$plan,'cycle'=>$cycle,'amount'=>tl_charge($plan,$cycle),'number'=>'TL-'.$org.'-'.(count($inv)+1),'status'=>$paid?'Paid':'Paid (test mode)']);
        tl_set($org,'invoices',array_slice($inv,0,24));
    }
    do_action('tallyloop_plan_changed',$org,$plan,$cycle);
    return '';
}
function tl_status_label($org){
    $status=tl_meta($org,'status');
    if($status==='trialing')return 'Trial ends '.tl_date_label(tl_meta($org,'trial_ends'));
    if(tl_meta($org,'cancel_at'))return 'Cancels '.tl_date_label(tl_meta($org,'cancel_at'));
    if($status==='active')return 'Renews '.tl_date_label(tl_meta($org,'period_end'));
    return 'Free plan';
}
function tl_dunning_on($org){ return tl_limit($org,'dunning') && (int)tl_oset($org,'auto_retry',1)===1; }

/* Dates and money */
function tl_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function tl_today(){ return tl_now()->format('Y-m-d'); }
function tl_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function tl_date_label($date,$fmt='M j'){
    $d=tl_date((string)$date);
    return $d?$d->format($fmt):'';
}
function tl_add_period($date,$interval,$n=1){
    $d=tl_date($date)??tl_now()->setTime(0,0);
    return $d->modify('+'.$n.' '.($interval==='year'?'year':'month'))->format('Y-m-d');
}
function tl_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function tl_money($n,$cents=true){
    $n=round((float)$n,2);
    return ($n<0?'-':'').'$'.number_format(abs($n),$cents && floor(abs($n))!=abs($n)?2:0);
}

/* Subscriptions and MRR */
function tl_sub_amount($sub){
    return round((float)tl_meta($sub,'price')*max(1,(int)tl_meta($sub,'qty'))*(1-(float)tl_meta($sub,'discount')/100),2);
}
function tl_sub_mrr_now($sub){
    if(!in_array(tl_meta($sub,'status'),['active','past_due'],true))return 0.0;
    $amt=tl_sub_amount($sub);
    return round(tl_meta($sub,'interval')==='year'?$amt/12:$amt,2);
}
// Records the change in a subscription's MRR as a movement, so the dashboard can rebuild MRR for any past date.
function tl_move($org,$sub,$kind,$delta,$when=''){
    $args=$when?['post_date'=>$when]:[];
    return tl_insert('move',$org,TL_MOVES[$kind].' '.tl_money($delta),['sub'=>(int)$sub,'kind'=>$kind,'delta'=>round((float)$delta,2)],$args);
}
function tl_apply_mrr($sub,$when=''){
    $sub=is_object($sub)?$sub:get_post($sub);
    $old=(float)tl_meta($sub,'mrr');
    $new=tl_sub_mrr_now($sub);
    if(abs($new-$old)<0.005)return;
    $org=(int)tl_meta($sub,'org');
    if($old<=0)$kind=tl_meta($sub,'ever_paid')?'reactivation':'new';
    elseif($new<=0)$kind='churn';
    else $kind=$new>$old?'expansion':'contraction';
    tl_move($org,$sub->ID,$kind,$new-$old,$when);
    tl_set($sub,'mrr',$new);
    if($new>0)tl_set($sub,'ever_paid',1);
}
function tl_mrr($org){
    return round(array_sum(array_map(fn($s)=>(float)tl_meta($s,'mrr'),tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>['active','past_due'],'compare'=>'IN']]]))),2);
}
function tl_history($post,$text,$uid=0){
    add_post_meta(is_object($post)?$post->ID:$post,'_tl_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>$uid]);
}
function tl_sub_label($sub){
    return tl_name((int)tl_meta($sub,'customer')).', '.tl_meta($sub,'plan_name');
}

/* Invoices */
function tl_invoice_create($sub,$period_start,$period_end,$note=''){
    $org=(int)tl_meta($sub,'org');
    $cust=(int)tl_meta($sub,'customer');
    $price=(float)tl_meta($sub,'price');$qty=max(1,(int)tl_meta($sub,'qty'));$disc=(float)tl_meta($sub,'discount');
    $lines=[['label'=>tl_meta($sub,'plan_name').' ('.tl_date_label($period_start,'M j').' to '.tl_date_label($period_end,'M j, Y').')','qty'=>$qty,'unit'=>$price,'amount'=>round($price*$qty,2)]];
    if($disc>0)$lines[]=['label'=>'Discount '.rtrim(rtrim(number_format($disc,2),'0'),'.').'%','qty'=>1,'unit'=>-round($price*$qty*$disc/100,2),'amount'=>-round($price*$qty*$disc/100,2)];
    $sub_total=round(array_sum(array_column($lines,'amount')),2);
    $tax=round($sub_total*(float)tl_oset($org,'tax',0)/100,2);
    $num=tl_next_number($org);
    $id=tl_insert('invoice',$org,$num.' '.tl_name($cust),['number'=>$num,'customer'=>$cust,'sub'=>$sub->ID,'lines'=>$lines,'subtotal'=>$sub_total,'tax'=>$tax,
        'tax_rate'=>(float)tl_oset($org,'tax',0),'total'=>round($sub_total+$tax,2),'status'=>'open','issued'=>tl_today(),'due'=>tl_today(),'period'=>[$period_start,$period_end],
        'attempts'=>0,'token'=>wp_generate_password(32,false),'note'=>$note]);
    return $id?get_post($id):null;
}
// Tries to take payment. A provider answers through the filter with true (paid) or false (declined).
// In test mode the customer's test payment method decides: "ok" pays, "fails" declines, "none" waits for the pay link.
function tl_collect($inv,$retry=false){
    $result=apply_filters('tallyloop_collect',null,$inv);
    if($result===null){
        $card=tl_meta((int)tl_meta($inv,'customer'),'card');
        $result=$card==='ok'?true:($card==='fails'?false:null);
    }
    tl_set($inv,'attempts',(int)tl_meta($inv,'attempts')+($result===null?0:1));
    if($result===true)tl_invoice_paid($inv,'card');
    elseif($result===false)tl_invoice_failed($inv,'The card was declined');
    elseif(!$retry){
        tl_set($inv,'due',tl_now()->modify('+'.(int)tl_oset(tl_meta($inv,'org'),'net_days',7).' days')->format('Y-m-d'));
        tl_email_invoice($inv,'new');
    }
    return $result;
}
function tl_invoice_paid($inv,$how,$uid=0){
    $org=(int)tl_meta($inv,'org');
    $was=tl_meta($inv,'status');
    tl_set($inv,'status','paid');
    tl_set($inv,'paid_at',current_time('mysql'));
    tl_set($inv,'paid_by',$how);
    delete_post_meta($inv->ID,'_tl_next_retry');
    $how_label=['card'=>'Paid automatically by card','link'=>'Paid by the customer through the pay link','manual'=>'Marked paid by '.($uid?get_userdata($uid)->display_name:'the team')][$how]??'Paid';
    tl_history($inv,$how_label,$uid);
    $sub=get_post((int)tl_meta($inv,'sub'));
    if($was==='failed' || $was==='uncollectible'){
        tl_set($inv,'recovered',1);
        $msg='Recovered '.tl_money(tl_meta($inv,'total')).' from '.tl_name((int)tl_meta($inv,'customer')).' ('.tl_meta($inv,'number').')';
        tl_alert($org,'recovered',$msg,$inv->ID);
    }elseif($how!=='card'){
        tl_alert($org,'paid',tl_name((int)tl_meta($inv,'customer')).' paid '.tl_meta($inv,'number').' ('.tl_money(tl_meta($inv,'total')).')',$inv->ID);
    }
    if($sub && tl_meta($sub,'status')==='past_due'){
        // Anything else still unpaid keeps the subscription past due.
        $other=tl_posts('invoice',$org,['fields'=>'ids','numberposts'=>1,'post__not_in'=>[$inv->ID],'meta_query'=>[['key'=>'_tl_sub','value'=>$sub->ID],['key'=>'_tl_status','value'=>'failed']]]);
        if(!$other){
            tl_set($sub,'status','active');
            tl_history($sub,'Payment recovered, back to active');
            tl_apply_mrr($sub);
        }
    }elseif($sub && tl_meta($sub,'status')==='canceled' && $was==='uncollectible'){
        tl_history($sub,'Late payment received after cancellation');
    }
}
// Next retry date from the workspace schedule, counted in days from the invoice date. Empty when retries are used up.
function tl_next_retry($inv){
    $org=(int)tl_meta($inv,'org');
    if(!tl_dunning_on($org))return '';
    $days=array_values(array_filter(array_map('intval',(array)tl_oset($org,'retry_days',[3,5,7]))));
    sort($days);
    $attempts=(int)tl_meta($inv,'attempts');
    $d=$days[max(0,$attempts-1)]??null;
    if($d===null)return '';
    $at=tl_date(tl_meta($inv,'issued'))->modify('+'.$d.' days')->format('Y-m-d');
    return $at>tl_today()?$at:tl_now()->modify('+1 day')->format('Y-m-d');
}
function tl_invoice_failed($inv,$reason){
    $org=(int)tl_meta($inv,'org');
    $first=tl_meta($inv,'status')!=='failed';
    tl_set($inv,'status','failed');
    tl_set($inv,'fail_reason',$reason);
    $next=tl_next_retry($inv);
    if($next)tl_set($inv,'next_retry',$next); else delete_post_meta($inv->ID,'_tl_next_retry');
    tl_history($inv,$reason.($next?'. Next try '.tl_date_label($next,'D, M j'):'. No retries left'));
    $sub=get_post((int)tl_meta($inv,'sub'));
    if($sub && tl_meta($sub,'status')==='active'){
        tl_set($sub,'status','past_due');
        tl_history($sub,'Payment failed on '.tl_meta($inv,'number').', now past due');
    }
    $cust=tl_name((int)tl_meta($inv,'customer'));
    if($first)tl_alert($org,'failed','Payment failed: '.$cust.', '.tl_money(tl_meta($inv,'total')).' ('.tl_meta($inv,'number').')'.($next?'. Retrying '.tl_date_label($next,'M j'):''),$inv->ID);
    if((int)tl_oset($org,'auto_remind',1)===1 && tl_limit($org,'dunning'))tl_email_invoice($inv,'failed');
    if(!$next && tl_dunning_on($org) && !$first)tl_final_attempt($inv);
}
// After the last scheduled retry: cancel the subscription (involuntary churn) or leave it past due, as the workspace chose.
function tl_final_attempt($inv){
    $org=(int)tl_meta($inv,'org');
    tl_set($inv,'status','uncollectible');
    tl_history($inv,'Marked uncollectible after the last retry');
    $sub=get_post((int)tl_meta($inv,'sub'));
    if(!$sub)return;
    if(tl_oset($org,'final_action','cancel')==='cancel' && tl_meta($sub,'status')!=='canceled'){
        tl_cancel_now($sub,'Payment failed after every retry',true);
        tl_alert($org,'churned',tl_name((int)tl_meta($sub,'customer')).' churned after failed payments ('.tl_money(tl_meta($inv,'total')).' unpaid)',$inv->ID);
    }else{
        tl_alert($org,'failed','Retries used up for '.tl_meta($inv,'number').'. The subscription stays past due until someone acts.',$inv->ID);
    }
}
function tl_cancel_now($sub,$reason,$involuntary=false){
    tl_set($sub,'status','canceled');
    tl_set($sub,'canceled_at',tl_today());
    tl_set($sub,'cancel_reason',$reason);
    tl_set($sub,'involuntary',$involuntary?1:0);
    delete_post_meta($sub->ID,'_tl_cancel_at_end');
    tl_history($sub,'Canceled: '.$reason);
    tl_apply_mrr($sub);
}
function tl_email_invoice($inv,$why){
    $cust=(int)tl_meta($inv,'customer');
    $email=tl_meta($cust,'email');
    if(!$email || str_ends_with($email,'.invalid'))return;
    $org=(int)tl_meta($inv,'org');
    $company=tl_name($org);
    $amount=tl_money(tl_meta($inv,'total'));
    $subject=$why==='failed'?'Your payment to '.$company.' didn\'t go through':'Invoice '.tl_meta($inv,'number').' from '.$company;
    $body="Hi ".tl_name($cust).",\n\n".($why==='failed'?"We couldn't take $amount for invoice ".tl_meta($inv,'number').". You can pay it or update your card here:":"Invoice ".tl_meta($inv,'number')." for $amount is ready. View and pay it here:")."\n\n".tl_pay_link($inv)."\n\n".$company;
    wp_mail($email,$subject,$body);
    tl_history($inv,$why==='failed'?'Payment reminder emailed to '.$email:'Invoice emailed to '.$email);
}

/* The billing run: renews subscriptions that reached their period end, converts trials, ends scheduled cancellations. */
function tl_renew($sub){
    $status=tl_meta($sub,'status');
    $end=tl_meta($sub,'period_end');
    if(tl_meta($sub,'cancel_at_end')){
        tl_cancel_now($sub,'Canceled at the end of the period');
        tl_alert(tl_meta($sub,'org'),'canceled',tl_sub_label($sub).' ended as scheduled',$sub->ID);
        return null;
    }
    $next=tl_add_period($end,tl_meta($sub,'interval'));
    if($status==='trialing'){
        tl_set($sub,'status','active');
        tl_history($sub,'Trial ended, converted to paid');
        tl_alert(tl_meta($sub,'org'),'converted',tl_sub_label($sub).' converted from trial ('.tl_money(tl_sub_amount($sub)).' a '.(tl_meta($sub,'interval')==='year'?'year':'month').')',$sub->ID);
        tl_apply_mrr($sub);
    }
    tl_set($sub,'period_start',$end);
    tl_set($sub,'period_end',$next);
    $inv=tl_invoice_create($sub,$end,$next);
    if($inv){
        tl_history($sub,'Invoiced '.tl_meta($inv,'number').' for '.tl_money(tl_meta($inv,'total')));
        tl_collect($inv);
    }
    return $inv;
}
function tl_billing_run($org){
    $today=tl_today();
    $count=0;
    $due=tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>['trialing','active','past_due'],'compare'=>'IN'],['key'=>'_tl_period_end','value'=>$today,'compare'=>'<=']]]);
    foreach($due as $sub){
        // Catch up at most a year of missed renewals.
        for($i=0;$i<13 && tl_meta($sub,'period_end')<=$today && in_array(tl_meta($sub,'status'),['trialing','active','past_due'],true);$i++){
            if(tl_renew($sub))$count++;
        }
    }
    return $count;
}

/* Alerts. Each user tracks the highest alert id they've seen. */
function tl_alert($org,$kind,$text,$ref=0){
    return tl_insert('alert',$org,$text,['kind'=>$kind,'ref'=>(int)$ref]);
}
function tl_alerts($org,$limit=30){ return tl_posts('alert',$org,['numberposts'=>$limit]); }
function tl_unread($org,$uid){
    $seen=(int)get_user_meta($uid,'tl_seen_alert',true);
    return count(array_filter(tl_posts('alert',$org,['fields'=>'ids','numberposts'=>99]),fn($id)=>$id>$seen));
}
function tl_alert_link($a){
    $ref=(int)tl_meta($a,'ref');
    $type=$ref?get_post_type($ref):'';
    return $type==='tl_invoice'?tl_app_url('invoice',$ref):($type==='tl_sub'?tl_app_url('subscription',$ref):tl_app_url('alerts'));
}

/* Daily sweep: billing run, payment retries, trial warnings and Tallyloop's own trial. Also runs when a dashboard loads. */
function tl_sweep_org($org){
    $today=tl_today();
    // One sweep per workspace per day. The claim is a single conditional UPDATE, so two page loads
    // arriving together can't both renew the same subscriptions and issue duplicate invoices.
    global $wpdb;
    $key='tl_swept_'.(int)$org;
    add_option($key,'','',false);
    if(!$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=%s WHERE option_name=%s AND option_value<>%s",$today,$key,$today)))return;
    wp_cache_delete($key,'options');
    tl_billing_run($org);
    // Retries for failed invoices.
    if(tl_dunning_on($org)){
        foreach(tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'failed'],['key'=>'_tl_next_retry','value'=>$today,'compare'=>'<=']]]) as $inv){
            $r=tl_collect($inv,true);
            if($r===null){ // No card on file: the retry is a reminder, and counts as an attempt.
                tl_set($inv,'attempts',(int)tl_meta($inv,'attempts')+1);
                tl_invoice_failed($inv,'Still unpaid');
            }
        }
    }
    // Pay-by-link invoices that pass their due date are treated as failed payments.
    foreach(tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'open'],['key'=>'_tl_due','value'=>$today,'compare'=>'<']]]) as $inv){
        tl_set($inv,'attempts',max(1,(int)tl_meta($inv,'attempts')));
        tl_invoice_failed($inv,'Not paid by the due date');
    }
    // Trials ending soon.
    $soon=tl_now()->modify('+'.(int)tl_oset($org,'trial_alert_days',3).' days')->format('Y-m-d');
    foreach(tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'trialing'],['key'=>'_tl_period_end','value'=>$soon,'compare'=>'<=']]]) as $sub){
        if(tl_meta($sub,'trial_warned'))continue;
        tl_set($sub,'trial_warned',1);
        tl_alert($org,'trial',tl_sub_label($sub).' trial ends '.tl_date_label(tl_meta($sub,'period_end'),'D, M j').(tl_meta((int)tl_meta($sub,'customer'),'card')==='ok'?'. Card on file.':'. No card on file yet.'),$sub->ID);
    }
    // Yearly renewals coming up in a week.
    if((int)tl_oset($org,'renewal_alert',1)===1){
        $week=tl_now()->modify('+7 days')->format('Y-m-d');
        foreach(tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'active'],['key'=>'_tl_interval','value'=>'year'],['key'=>'_tl_period_end','value'=>$week,'compare'=>'<=']]]) as $sub){
            if(tl_meta($sub,'renew_warned')===tl_meta($sub,'period_end'))continue;
            tl_set($sub,'renew_warned',tl_meta($sub,'period_end'));
            tl_alert($org,'renewal',tl_sub_label($sub).' renews '.tl_date_label(tl_meta($sub,'period_end'),'M j').' for '.tl_money(tl_sub_amount($sub)),$sub->ID);
        }
    }
    if(tl_meta($org,'status')==='trialing' && tl_meta($org,'trial_ends')<$today){
        tl_set($org,'plan','seed');
        tl_set($org,'status','free');
        tl_alert($org,'billing','Your Growth trial ended and the workspace moved to Seed. Automatic payment retries are off until you choose a paid plan.');
    }
    if(tl_meta($org,'cancel_at') && tl_meta($org,'cancel_at')<=$today){
        delete_post_meta($org,'_tl_cancel_at');
        tl_set($org,'plan','seed');
        tl_set($org,'status','free');
        tl_alert($org,'billing','Your paid Tallyloop plan ended and the workspace moved to Seed.');
    }
}
add_action('tl_daily',function(){
    foreach(get_posts(['post_type'=>'tl_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids']) as $org)tl_sweep_org($org);
});

/* Dashboard numbers */
// MRR at the end of a given day, rebuilt from movements.
function tl_mrr_series($org,$months=12){
    $moves=tl_posts('move',$org,['orderby'=>'date','order'=>'ASC']);
    $out=[];
    $start=tl_now()->modify('first day of this month')->setTime(0,0);
    for($i=$months-1;$i>=0;$i--){
        $m=$start->modify("-$i months");
        $end=$i===0?tl_now()->format('Y-m-d H:i:s'):$m->modify('last day of this month')->setTime(23,59,59)->format('Y-m-d H:i:s');
        $sum=0.0;
        foreach($moves as $mv)if($mv->post_date<=$end)$sum+=(float)tl_meta($mv,'delta');
        $out[$m->format('Y-m')]=round($sum,2);
    }
    return $out;
}
function tl_movements($org,$from,$to){
    $out=array_fill_keys(array_keys(TL_MOVES),0.0);
    foreach(tl_posts('move',$org,['date_query'=>[['after'=>$from,'before'=>$to,'inclusive'=>true]]]) as $mv){
        $k=tl_meta($mv,'kind');
        if(isset($out[$k]))$out[$k]+=(float)tl_meta($mv,'delta');
    }
    return array_map(fn($v)=>round($v,2),$out);
}

/* Demo calls booked from the marketing site. Each time slot is one option row, so add_option() can only succeed once. */
function tl_demo_ok($date,$time){
    $d=tl_date($date);
    if(!$d || !in_array($time,TL_DEMO_TIMES,true) || in_array($d->format('D'),['Sat','Sun'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>tl_now()->modify('+2 hours') && $start<=tl_now()->modify('+'.TL_DEMO_DAYS.' days');
}
function tl_demo_key($date,$time){ return 'tl_demo_'.$date.'_'.str_replace(':','',$time); }
function tl_demo_taken($date,$time){ return (bool)get_option(tl_demo_key($date,$time)); }
function tl_demo_calendar(){
    $out=[];
    $d=tl_now()->setTime(0,0);
    for($i=0;$i<=TL_DEMO_DAYS;$i++){
        $day=$d->modify('+'.$i.' days');
        if(in_array($day->format('D'),['Sat','Sun'],true))continue;
        $ymd=$day->format('Y-m-d');
        $out[$ymd]=array_values(array_filter(TL_DEMO_TIMES,fn($t)=>tl_demo_ok($ymd,$t) && !tl_demo_taken($ymd,$t)));
    }
    return $out;
}

/* Sitemaps list marketing pages and calculators only. */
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
    if($type==='tl_org'){
        foreach(['customer','plan','sub','invoice','move','alert'] as $t)foreach(tl_posts($t,$id,['fields'=>'ids']) as $child)wp_delete_post($child,true);
        foreach(tl_members($id) as $u){delete_user_meta($u->ID,'tl_org');delete_user_meta($u->ID,'tl_role');}
        foreach(array_keys(tl_pending_invites($id)) as $token)delete_option('tl_invite_'.$token);
        delete_option('tl_swept_'.$id);
    }
    if($type==='tl_sub'){
        // A deleted subscription takes its invoices and movements with it, so MRR history stays consistent.
        $org=(int)tl_meta($id,'org');
        foreach(['invoice','move'] as $t)foreach(tl_posts($t,$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_sub','value'=>$id]]]) as $child)wp_delete_post($child,true);
    }
    if($type==='tl_demo'){
        $key=tl_demo_key(tl_meta($id,'date'),tl_meta($id,'time'));
        if((int)get_option($key)===$id)delete_option($key);
    }
},5);
// Records a member created stay with the workspace when that member's account is deleted.
add_action('delete_user',function($uid){
    $org=tl_org($uid);
    if(!$org)return;
    $owners=array_values(array_filter(tl_members($org),fn($u)=>$u->ID!==$uid && tl_role($u->ID)==='owner'));
    if(!$owners)return;
    foreach(['customer','plan','sub'] as $t)foreach(tl_posts($t,$org,['author'=>$uid,'fields'=>'ids']) as $pid)wp_update_post(['ID'=>$pid,'post_author'=>$owners[0]->ID]);
});

require __DIR__.'/actions.php';
if(is_admin() || defined('TL_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
