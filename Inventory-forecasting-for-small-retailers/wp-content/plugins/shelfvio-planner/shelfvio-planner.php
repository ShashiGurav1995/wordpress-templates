<?php
/*
Plugin Name: Shelfvio Planner
Description: Inventory forecasting for small retailers: store workspaces with Owner, Manager and Clerk roles, weekly sales forecasts, reorder points, purchase orders, stock alerts, plan limits ready for a billing provider, setup-call booking and moderated reviews.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: shelfvio
*/
defined('ABSPATH') || exit;

const SVP_ROLES=['owner'=>'Owner','manager'=>'Manager','clerk'=>'Clerk'];
const SVP_ROLE_NOTES=[
    'owner'=>'Runs the workspace: billing, team and everything a manager can do.',
    'manager'=>'Plans stock: edits products, approves purchase orders and sets alert rules.',
    'clerk'=>'Works the floor: logs sales, counts stock, drafts and receives orders.',
];
// Permission => [label, roles allowed].
const SVP_PERMS=[
    'view'=>['See the dashboard, forecasts and alerts',['owner','manager','clerk']],
    'count'=>['Log weekly sales and stock counts',['owner','manager','clerk']],
    'draft'=>['Draft purchase orders',['owner','manager','clerk']],
    'receive'=>['Receive deliveries into stock',['owner','manager','clerk']],
    'products'=>['Add, edit, import and delete products',['owner','manager']],
    'approve'=>['Approve, send and cancel purchase orders',['owner','manager']],
    'alerts'=>['Change forecast and alert rules',['owner','manager']],
    'team'=>['Invite teammates and change roles',['owner']],
    'billing'=>['Change the plan and see billing history',['owner']],
];
// Plans. 0 in a limit means no limit. Prices in US dollars.
const SVP_PLANS=[
    'starter'=>['name'=>'Starter','month'=>0,'year'=>0,'blurb'=>'For a single shop testing forecasts on its best sellers.',
        'skus'=>40,'seats'=>2,'orders'=>3,'horizon'=>4,'digest'=>false],
    'growth'=>['name'=>'Growth','month'=>39,'year'=>390,'blurb'=>'For a busy shop that reorders every week.',
        'skus'=>750,'seats'=>6,'orders'=>0,'horizon'=>12,'digest'=>true],
    'pro'=>['name'=>'Pro','month'=>99,'year'=>990,'blurb'=>'For larger catalogues and bigger teams.',
        'skus'=>5000,'seats'=>25,'orders'=>0,'horizon'=>26,'digest'=>true],
];
const SVP_TRIAL_DAYS=14;
const SVP_SERVICE=[90=>1.28,95=>1.65,98=>2.05];   // Service level % => z score.
const SVP_STATUS=[
    'out'=>['Out of stock','danger'],
    'risk'=>['Stockout risk','danger'],
    'reorder'=>['Reorder now','warn'],
    'over'=>['Overstocked','info'],
    'ok'=>['Healthy','good'],
    'new'=>['Needs history','muted'],
];
const SVP_ORDER_STATUS=['draft'=>'Draft','approved'=>'Approved','sent'=>'Sent','received'=>'Received','cancelled'=>'Cancelled'];
const SVP_CATEGORIES=['Apparel','Footwear','Accessories','Home & gift','Kitchen','Electronics','Outdoor','Stationery','Food & drink','Other'];
const SVP_HISTORY=26;          // Weeks of sales used for a forecast.
const SVP_BOOK_DAYS=10;        // Setup calls can be booked this many weekdays ahead.
const SVP_SLOTS=['10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00'];
const SVP_PAGES=[
    'inventory-forecasting'=>'Inventory forecasting software for small retailers',
    'pricing'=>'Pricing',
    'compare'=>'Compare inventory planning tools',
    'shelfvio-vs-spreadsheets'=>'Shelfvio vs spreadsheets',
    'shelfvio-vs-pos-reports'=>'Shelfvio vs POS stock reports',
    'shelfvio-vs-erp'=>'Shelfvio vs an ERP',
    'reviews'=>'Reviews from retailers',
    'book-a-demo'=>'Book a setup call',
    'reorder-point-calculator'=>'Reorder point calculator',
    'demo'=>'Demo workspace',
    'signup'=>'Start your free trial',
    'login'=>'Log in',
    'app'=>'Workspace',
];
const SVP_PRIVATE_PAGES=['signup','login','app','demo'];

require __DIR__.'/actions.php';
require __DIR__.'/samples.php';
if(is_admin())require __DIR__.'/admin.php';

/* ---------- Registration ---------- */
function svp_register(){
    $types=[
        'workspace'=>['Workspaces','dashicons-store',['title']],
        'product'=>['Products','dashicons-products',['title']],
        'order'=>['Purchase orders','dashicons-clipboard',['title']],
        'booking'=>['Setup calls','dashicons-calendar-alt',['title','editor']],
        'review'=>['Reviews','dashicons-star-filled',['title','editor']],
    ];
    foreach($types as $type=>[$label,$icon,$supports]){
        register_post_type('svp_'.$type,[
            'label'=>$label,'public'=>false,'show_ui'=>true,'show_in_menu'=>'shelfvio','show_in_rest'=>false,
            'supports'=>$supports,'menu_icon'=>$icon,'delete_with_user'=>in_array($type,['workspace','review'],true),
            'capability_type'=>'post','map_meta_cap'=>true,
            'capabilities'=>$type==='review'||$type==='booking'?[]:['create_posts'=>'do_not_allow'],
        ]);
    }
}
add_action('init','svp_register');

register_activation_hook(__FILE__,function(){
    svp_register();
    add_role('svp_member','Shelfvio member',['read'=>true]);
    foreach(SVP_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    if(get_option('svp_demo_billing')===false)add_option('svp_demo_billing',1);
    if(!wp_next_scheduled('svp_daily'))wp_schedule_event(strtotime('tomorrow 07:00'),'daily','svp_daily');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('svp_daily');
    flush_rewrite_rules();
});

// Members never see the admin bar or wp-admin; staff keep both.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('edit_posts'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(svp_url('app'));
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?svp_url('app'):$to,10,3);

// When a member account is deleted, remove the workspace it owns with everything in it.
add_action('delete_user',function($uid){
    $ws=svp_user_ws($uid);
    if($ws && svp_user_role($uid)==='owner'){
        foreach(svp_members($ws) as $m)if($m!==$uid){delete_user_meta($m,'_svp_ws');delete_user_meta($m,'_svp_role');}
        svp_delete_workspace($ws);
    }
});
function svp_delete_workspace($ws){
    foreach(['product','order'] as $t)foreach(get_posts(['post_type'=>'svp_'.$t,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_svp_ws','meta_value'=>$ws]) as $id)wp_delete_post($id,true);
    wp_delete_post($ws,true);
}

/* ---------- Small helpers ---------- */
function svp_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null)),$page?get_permalink($page):home_url('/'));
}
function svp_app_url($view='',$args=[]){
    $slug=svp_ctx('demo')?'demo':'app';
    return svp_url($slug,($view?['v'=>$view]:[])+$args);
}
function svp_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function svp_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_svp_'.$key,true);
}
function svp_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_svp_'.$key,$value);
}
function svp_num($n,$dec=0){ return number_format_i18n((float)$n,$dec); }
function svp_money($n,$dec=0){ return '$'.number_format((float)$n,$dec); }
function svp_week_start($ts=null){
    $d=new DateTime('@'.($ts??time()));
    $d->setTimezone(wp_timezone());
    $d->modify('monday this week');
    return $d->format('Y-m-d');
}
// The last fully completed week: the one sales are usually logged for.
function svp_last_week(){
    return svp_week_add(svp_week_start(),-1);
}
// Week keys are plain dates, so shift them in UTC to avoid timezone drift.
function svp_week_add($ymd,$weeks){
    return gmdate('Y-m-d',strtotime($ymd.' 00:00:00 UTC')+$weeks*7*DAY_IN_SECONDS);
}

/* ---------- Workspaces, membership and permissions ---------- */
function svp_user_ws($uid=null){ return (int)get_user_meta($uid??get_current_user_id(),'_svp_ws',true); }
function svp_user_role($uid=null){
    $r=get_user_meta($uid??get_current_user_id(),'_svp_role',true);
    return isset(SVP_ROLES[$r])?$r:'clerk';
}
function svp_members($ws){
    return array_map('intval',get_users(['meta_key'=>'_svp_ws','meta_value'=>(int)$ws,'fields'=>'ID','orderby'=>'registered']));
}
function svp_create_workspace($name,$owner){
    $ws=wp_insert_post(['post_type'=>'svp_workspace','post_status'=>'publish','post_title'=>$name,'post_author'=>$owner]);
    if(is_wp_error($ws) || !$ws)return 0;
    foreach(['plan'=>'growth','cycle'=>'month','status'=>'trialing','trial_end'=>time()+SVP_TRIAL_DAYS*DAY_IN_SECONDS,
        'service'=>95,'review_days'=>7,'over_days'=>90,'digest'=>1,'po_seq'=>1000,'log'=>[],'invites'=>[],'events'=>[],'ack'=>[]] as $k=>$v)svp_set($ws,$k,$v);
    svp_event($ws,'Started a '.SVP_TRIAL_DAYS.'-day Growth trial',0);
    update_user_meta($owner,'_svp_ws',$ws);
    update_user_meta($owner,'_svp_role','owner');
    return $ws;
}
/* Request context: which workspace this page shows and as whom.
 * The public demo shows the sample workspace read-only. */
function svp_ctx($key=null){
    static $ctx;
    if($ctx===null){
        $ctx=['ws'=>0,'role'=>'','demo'=>false];
        if(is_page('demo')){
            $ctx=['ws'=>svp_sample_ws(),'role'=>'owner','demo'=>true];
        }elseif(is_user_logged_in() && ($ws=svp_user_ws()) && get_post_type($ws)==='svp_workspace'){
            $ctx=['ws'=>$ws,'role'=>svp_user_role(),'demo'=>false];
        }
    }
    return $key?$ctx[$key]:$ctx;
}
function svp_role_can($role,$perm){ return in_array($role,SVP_PERMS[$perm][1]??[],true); }
function svp_can($perm){
    if(svp_ctx('demo'))return $perm==='view';
    return svp_ctx('ws') && svp_role_can(svp_ctx('role'),$perm);
}
function svp_log($ws,$text){
    $log=(array)svp_meta($ws,'log');
    array_unshift($log,[time(),get_current_user_id(),$text]);
    svp_set($ws,'log',array_slice($log,0,60));
}
function svp_event($ws,$text,$amount=0){
    $e=(array)svp_meta($ws,'events');
    array_unshift($e,[time(),$text,$amount]);
    svp_set($ws,'events',array_slice($e,0,40));
}

/* ---------- Plans and billing ---------- */
function svp_plan_key($ws){
    $plan=svp_meta($ws,'plan');
    if(!isset(SVP_PLANS[$plan]))return 'starter';
    if(svp_meta($ws,'status')==='trialing' && (int)svp_meta($ws,'trial_end')<time())return 'starter';
    return $plan;
}
function svp_plan($ws){ return SVP_PLANS[svp_plan_key($ws)]; }
function svp_trial_days($ws){
    if(svp_meta($ws,'status')!=='trialing')return 0;
    return max(0,(int)ceil(((int)svp_meta($ws,'trial_end')-time())/DAY_IN_SECONDS));
}
function svp_usage($ws){
    $open=get_posts(['post_type'=>'svp_order','post_status'=>'publish','numberposts'=>-1,'fields'=>'ids',
        'meta_query'=>[['key'=>'_svp_ws','value'=>$ws],['key'=>'_svp_status','value'=>['draft','approved','sent'],'compare'=>'IN']]]);
    return ['skus'=>count(svp_products($ws,['fields'=>'ids'])),'seats'=>count(svp_members($ws))+count((array)svp_meta($ws,'invites')),'orders'=>count($open)];
}
// True when one more of $what fits the plan.
function svp_fits($ws,$what,$adding=1){
    $limit=svp_plan($ws)[$what];
    return !$limit || svp_usage($ws)[$what]+$adding<=$limit;
}
// The single place a plan changes. A payment integration calls this from its webhook.
function svp_set_plan($ws,$plan,$cycle,$source='demo'){
    if(!isset(SVP_PLANS[$plan]))return;
    $cycle=$cycle==='year'?'year':'month';
    $p=SVP_PLANS[$plan];
    svp_set($ws,'plan',$plan);
    svp_set($ws,'cycle',$cycle);
    svp_set($ws,'status','active');
    svp_set($ws,'renews',$p['month']?strtotime($cycle==='year'?'+1 year':'+1 month'):0);
    $amount=$p[$cycle];
    svp_event($ws,$p['name'].' plan'.($amount?', billed '.($cycle==='year'?'yearly':'monthly'):'').($source==='demo' && $amount?' (demo billing, not charged)':''),$amount);
    do_action('svp_subscription_changed',$ws,$plan,$cycle,$source);
}
// Daily: end lapsed trials and send alert digests.
add_action('svp_daily',function(){
    foreach(get_posts(['post_type'=>'svp_workspace','post_status'=>'publish','numberposts'=>-1]) as $w){
        if(svp_meta($w,'status')==='trialing' && (int)svp_meta($w,'trial_end')<time()){
            svp_set($w,'plan','starter');
            svp_set($w,'status','active');
            svp_event($w->ID,'Trial ended, moved to Starter',0);
        }
        if(svp_meta($w,'sample') || !svp_meta($w,'digest') || !svp_plan($w->ID)['digest'])continue;
        $alerts=svp_alerts($w->ID);
        if(!$alerts)continue;
        $lines=array_map(fn($a)=>'- '.$a['title'].': '.$a['text'],array_slice($alerts,0,25));
        foreach(svp_members($w->ID) as $uid){
            if(!svp_role_can(svp_user_role($uid),'alerts'))continue;
            $u=get_userdata($uid);
            wp_mail($u->user_email,sprintf('%d stock alerts for %s',count($alerts),$w->post_title),
                "Here is what needs attention today:\n\n".implode("\n",$lines)."\n\nOpen your dashboard: ".svp_url('app',['v'=>'alerts']));
        }
    }
});

/* ---------- Products and forecasts ---------- */
function svp_products($ws,$args=[]){
    return get_posts($args+['post_type'=>'svp_product','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC','meta_key'=>'_svp_ws','meta_value'=>(int)$ws]);
}
function svp_product_in($id,$ws){
    $p=get_post((int)$id);
    return $p && $p->post_type==='svp_product' && $p->post_status==='publish' && (int)svp_meta($p,'ws')===(int)$ws ? $p : null;
}
// Weekly units sold, oldest first, ending with the last completed week. Missing weeks count as zero.
function svp_series($p,$weeks=SVP_HISTORY){
    $sales=(array)svp_meta($p,'sales');
    if(!$sales)return [];
    $first=min(array_keys($sales));
    $out=[];
    $end=svp_last_week();
    for($i=$weeks-1;$i>=0;$i--){
        $k=svp_week_add($end,-$i);
        if($k<$first)continue;
        $out[$k]=(int)($sales[$k]??0);
    }
    return $out;
}
function svp_on_order($p){
    static $cache=[];
    $ws=(int)svp_meta($p,'ws');
    if(!isset($cache[$ws])){
        $cache[$ws]=[];
        foreach(svp_orders($ws,['approved','sent']) as $o)foreach((array)svp_meta($o,'lines') as $l)$cache[$ws][$l['pid']]=($cache[$ws][$l['pid']]??0)+(int)$l['qty'];
    }
    return $cache[$ws][is_object($p)?$p->ID:$p]??0;
}
/* Damped Holt smoothing on weekly sales. Returns the forecast with the numbers a buyer acts on:
 * reorder point, safety stock, suggested order, days of cover and a status. */
function svp_forecast($p,$horizon=null){
    $ws=(int)svp_meta($p,'ws');
    $horizon??=svp_plan($ws)['horizon'];
    $y=array_values(svp_series($p));
    $on=(int)svp_meta($p,'on_hand');
    $lead=max(1,(int)svp_meta($p,'lead'));
    $pack=max(1,(int)svp_meta($p,'pack'));
    $onorder=svp_on_order($p);
    $base=['history'=>$y,'fc'=>[],'weekly'=>0,'daily'=>0,'sigma'=>0,'safety'=>0,'rop'=>0,'suggest'=>0,'cover'=>INF,'stockout'=>null,
        'status'=>'new','accuracy'=>null,'trend'=>0,'on_hand'=>$on,'on_order'=>$onorder,'lead'=>$lead,'value'=>$on*(float)svp_meta($p,'cost')];
    if(count($y)<4)return $base;
    [$a,$b,$phi]=[0.35,0.15,0.9];
    $level=($y[0]+$y[1])/2;
    $trend=($y[2]+$y[3]-$y[0]-$y[1])/4;
    $err=[];$abs=0;$sum=0;
    foreach($y as $t=>$v){
        $pred=max(0,$level+$phi*$trend);
        if($t>=2){$err[]=$v-$pred; if($t>=count($y)-8){$abs+=abs($v-$pred);$sum+=$v;}}
        $prev=$level;
        $level=$a*$v+(1-$a)*($level+$phi*$trend);
        $trend=$b*($level-$prev)+(1-$b)*$phi*$trend;
    }
    $fc=[];$damp=0;
    for($h=1;$h<=$horizon;$h++){$damp+=pow($phi,$h);$fc[]=max(0,$level+$damp*$trend);}
    $sigma=$err?sqrt(array_sum(array_map(fn($e)=>$e*$e,$err))/count($err)):0;
    $z=SVP_SERVICE[(int)svp_meta($ws,'service')]??1.65;
    $review=max(1,(int)svp_meta($ws,'review_days')?:7);
    $over=max(14,(int)svp_meta($ws,'over_days')?:90);
    $L=$lead/7;$R=$review/7;
    $weekly=array_sum(array_slice($fc,0,max(1,(int)ceil($L+$R))))/max(1,(int)ceil($L+$R));
    $daily=$weekly/7;
    $safety=$z*$sigma*sqrt($L);
    $rop=$weekly*$L+$safety;
    $position=$on+$onorder;
    $suggest=0;
    if($position<=$rop){
        $need=$weekly*($L+$R)+$safety-$position;
        $suggest=$need>0?(int)(ceil($need/$pack)*$pack):0;
    }
    $cover=$daily>0?$on/$daily:INF;
    if($on<=0 && $daily>0)$status='out';
    elseif($daily>0 && $position/$daily<$lead)$status='risk';
    elseif($position<=$rop)$status='reorder';
    elseif($cover>$over)$status='over';
    else $status='ok';
    $recent=array_sum(array_slice($y,-4));$before=array_sum(array_slice($y,-8,4));
    return ['fc'=>$fc,'weekly'=>$weekly,'daily'=>$daily,'sigma'=>$sigma,'safety'=>(int)ceil($safety),'rop'=>(int)ceil($rop),
        'suggest'=>$suggest,'cover'=>$cover,'stockout'=>$daily>0?time()+(int)($cover*DAY_IN_SECONDS):null,'status'=>$status,
        'accuracy'=>$sum>0?max(0,min(100,round(100-$abs/$sum*100))):null,'trend'=>$before>0?round(($recent-$before)/$before*100):0]+$base;
}
// Forecasts for a whole workspace, computed once per request.
function svp_board($ws){
    static $cache=[];
    if(!isset($cache[$ws])){
        $cache[$ws]=[];
        foreach(svp_products($ws) as $p)$cache[$ws][$p->ID]=['p'=>$p,'f'=>svp_forecast($p)];
    }
    return $cache[$ws];
}
// Total units sold per week plus forecast, for the dashboard chart.
function svp_totals($ws,$weeks=12){
    $hist=array_fill(0,$weeks,0);$fc=[];$sig=[];
    foreach(svp_board($ws) as $row){
        $h=array_slice($row['f']['history'],-$weeks);
        $off=$weeks-count($h);
        foreach($h as $i=>$v)$hist[$off+$i]+=$v;
        foreach($row['f']['fc'] as $i=>$v){$fc[$i]=($fc[$i]??0)+$v;$sig[$i]=($sig[$i]??0)+$row['f']['sigma']**2;}
    }
    return ['history'=>$hist,'fc'=>array_map('round',$fc),'band'=>array_map(fn($s,$i)=>sqrt($s)*sqrt($i+1)*0.8,$sig,array_keys($sig))];
}

/* ---------- Alerts ---------- */
function svp_alerts($ws,$include_snoozed=false){
    $ack=(array)svp_meta($ws,'ack');
    $out=[];
    $rank=['out'=>0,'risk'=>1,'late'=>2,'reorder'=>3,'count'=>4,'over'=>5];
    foreach(svp_board($ws) as $id=>['p'=>$p,'f'=>$f]){
        $msg=match($f['status']){
            'out'=>'Out of stock. Forecast demand is '.svp_num($f['weekly']).' a week.',
            'risk'=>'Runs out in about '.svp_num(floor($f['cover'])).' days, before a new order could arrive ('.$f['lead'].'-day lead time).',
            'reorder'=>'Stock is at or below the reorder point of '.svp_num($f['rop']).'. Suggested order: '.svp_num($f['suggest']).' units.',
            'over'=>svp_num(floor($f['cover'])).' days of cover. Consider pausing reorders or a promotion.',
            default=>''
        };
        if($msg)$out[]=['key'=>$f['status'].':'.$id,'type'=>$f['status'],'id'=>$id,'title'=>$p->post_title,'text'=>$msg];
        $counted=(int)svp_meta($p,'counted');
        if($f['status']!=='new' && $counted && $counted<time()-45*DAY_IN_SECONDS)
            $out[]=['key'=>'count:'.$id,'type'=>'count','id'=>$id,'title'=>$p->post_title,'text'=>'Not counted for '.human_time_diff($counted).'. A quick count keeps forecasts honest.'];
    }
    foreach(svp_orders($ws,['sent']) as $o){
        $due=(int)svp_meta($o,'expected');
        if($due && $due<time()-DAY_IN_SECONDS)$out[]=['key'=>'late:'.$o->ID,'type'=>'late','id'=>$o->ID,'title'=>$o->post_title.' from '.svp_meta($o,'supplier'),'text'=>'Expected '.wp_date('M j',$due).'. Check with the supplier.'];
    }
    if(!$include_snoozed)$out=array_values(array_filter($out,fn($a)=>($ack[$a['key']]??0)<time()));
    usort($out,fn($x,$y)=>$rank[$x['type']]<=>$rank[$y['type']] ?: strcmp($x['title'],$y['title']));
    return $out;
}

/* ---------- Purchase orders ---------- */
function svp_orders($ws,$status=null){
    $q=[['key'=>'_svp_ws','value'=>(int)$ws]];
    if($status)$q[]=['key'=>'_svp_status','value'=>(array)$status,'compare'=>'IN'];
    return get_posts(['post_type'=>'svp_order','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$q]);
}
function svp_order_in($id,$ws){
    $o=get_post((int)$id);
    return $o && $o->post_type==='svp_order' && (int)svp_meta($o,'ws')===(int)$ws ? $o : null;
}
function svp_order_total($o){
    return array_sum(array_map(fn($l)=>$l['qty']*$l['cost'],(array)svp_meta($o,'lines')));
}
function svp_new_order($ws,$supplier,$lines){
    $seq=(int)svp_meta($ws,'po_seq')+1;
    svp_set($ws,'po_seq',$seq);
    $o=wp_insert_post(['post_type'=>'svp_order','post_status'=>'publish','post_title'=>'PO-'.$seq,'post_author'=>get_current_user_id()]);
    svp_set($o,'ws',$ws);svp_set($o,'supplier',$supplier);svp_set($o,'lines',$lines);svp_set($o,'status','draft');
    svp_set($o,'history',[[time(),get_current_user_id(),'draft']]);
    return $o;
}
// The draft order for a supplier, so suggestions for the same supplier land on one order.
function svp_draft_for($ws,$supplier){
    foreach(svp_orders($ws,['draft']) as $o)if(strcasecmp(svp_meta($o,'supplier'),$supplier)===0)return $o;
    return null;
}

/* ---------- Setup-call booking ---------- */
function svp_slots(){
    $tz=wp_timezone();
    $out=[];
    $day=new DateTime('today',$tz);
    $added=0;
    while($added<SVP_BOOK_DAYS){
        $day->modify('+1 day');
        if((int)$day->format('N')>5)continue;
        $added++;
        $key=$day->format('Y-m-d');
        foreach(SVP_SLOTS as $t){
            $ts=(new DateTime($key.' '.$t,$tz))->getTimestamp();
            if($ts<time()+2*HOUR_IN_SECONDS)continue;
            $out[$key][$ts]=!get_option('svp_slot_'.$ts);
        }
    }
    return $out;
}

/* ---------- Reviews ---------- */
function svp_reviews(){
    return get_posts(['post_type'=>'svp_review','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC']);
}

/* ---------- SEO: keep app pages out of search ---------- */
add_filter('wp_robots',function($r){
    if(is_page(SVP_PRIVATE_PAGES))$r['noindex']=true;
    return $r;
});
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,SVP_PRIVATE_PAGES));
    return $args;
},10,2);
add_filter('wp_sitemaps_add_provider',fn($p,$name)=>$name==='users'?false:$p,10,2);
// Private member pages must never be cached for another visitor.
add_action('template_redirect',function(){
    if(is_page(['signup','login','app']))nocache_headers();
},1);

/* ---------- Access to member pages ---------- */
add_action('template_redirect',function(){
    if(($_SERVER['REQUEST_METHOD']??'')==='POST')return;
    if(is_page('app') && !is_user_logged_in()){
        wp_safe_redirect(svp_url('login'));
        exit;
    }
    if(is_page(['login','signup']) && is_user_logged_in() && svp_user_ws()){
        wp_safe_redirect(svp_url('app'));
        exit;
    }
},5);
