<?php
/*
Plugin Name: Supperlark Market
Description: Home chef booking marketplace: chef menus, date and meal bookings, custom quotes, private messages, moderated reviews and reports.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: supperlark
*/
defined('ABSPATH') || exit;

const SLK_CITY='Chicago, IL';
const SLK_CUISINES=['Italian','Mexican','Chinese','Spanish','Indian','Korean','Ethiopian','Southern & BBQ','Japanese','Mediterranean','French','Desserts & baking'];
const SLK_FORMATS=[
    'Private dinner'=>'utensils','Family-style feast'=>'hand-platter','Cooking class'=>'graduation-cap','Weekly meal prep'=>'shopping-basket'
];
const SLK_DIETS=['Vegetarian','Vegan','Gluten-free','Dairy-free','Nut-free','Halal','Pescatarian'];
const SLK_INCLUDES=[
    'Groceries included'=>'shopping-basket','Kitchen cleanup'=>'brush-cleaning','Table service'=>'hand-platter',
    'Wine pairing available'=>'wine','Recipe cards to keep'=>'list','Brings own cookware'=>'cooking-pot'
];
// Each chef cooks at most one lunch and one dinner a day.
const SLK_SERVICES=['Lunch'=>'Lunch, from 11 am','Dinner'=>'Dinner, from 6 pm'];
const SLK_POLICIES=[
    'Flexible'=>'Free to cancel up to 48 hours before the meal.',
    'Moderate'=>'Free to cancel up to 5 days before the meal.',
    'Firm'=>'Free to cancel up to 14 days before the meal.'
];
const SLK_POLICY_DAYS=['Flexible'=>2,'Moderate'=>5,'Firm'=>14];
const SLK_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const SLK_AREAS=['Logan Square','Wicker Park','Lincoln Park','Lakeview','Andersonville','Pilsen','West Loop','Hyde Park','Bronzeville','Rogers Park','Bridgeport','Evanston'];
const SLK_GROUP_FROM=8;
const SLK_MAX_GUESTS=24;
const SLK_HORIZON=90;
const SLK_MAX_MENUS=6;
const SLK_PAGES=[
    'chefs'=>'Find a home chef','pricing'=>'Private chef prices','compare'=>'Private chef vs catering',
    'reviews'=>'Guest reviews','how-it-works'=>'How booking works','cook-with-us'=>'Cook with Supperlark',
    'saved'=>'Saved menus','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];
const SLK_REPORT_REASONS=['Menu or chef doesn’t match the listing','Food safety concern','Pricing or payment problem','Spam or fake listing','Something else'];

function slk_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'slk_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'menu'=>['Chef menus','dashicons-food'],
        'thread'=>['Bookings & messages','dashicons-format-chat'],
        'review'=>['Guest reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='menu';
        register_post_type('slk_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'supperlark',
            'rewrite'=>$public?['slug'=>'menu','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Chef profiles live at /chef/<name>/.
    $GLOBALS['wp_rewrite']->author_base='chef';
}
add_action('init','slk_register');

register_activation_hook(__FILE__,function(){
    slk_register();
    add_role('slk_guest','Guest',['read'=>true]);
    add_role('slk_chef','Chef',['read'=>true]);
    add_role('slk_moderator','Moderator',['read'=>true,'slk_moderate'=>true]);
    get_role('administrator')?->add_cap('slk_moderate');
    foreach(SLK_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('slk_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('slk_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(slk_url('account'));
    exit;
});

function slk_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[] && $v!==0)),$page?get_permalink($page):home_url('/'));
}
function slk_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function slk_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function slk_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'slk_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function slk_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_slk_'.$key,true);
}
function slk_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_slk_'.$key,wp_slash($value));
}
function slk_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('slk_'.$role,(array)$user->roles,true);
}
function slk_is_chef($uid=0){ return slk_role('chef',$uid); }
function slk_chef_menus($uid,$status=['publish','pending','draft']){
    return slk_posts('menu',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function slk_sample($post){ return (bool)slk_meta($post,'sample'); }
function slk_chef_sample($uid){ return (bool)get_user_meta($uid,'slk_sample',true); }

function slk_media($post){
    $file=slk_meta($post,'photo');
    if(!$file)return '';
    if(slk_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function slk_chef_photo($uid){
    return slk_chef_sample($uid)?'':get_user_meta($uid,'slk_photo',true);
}
function slk_money($n){
    $n=(float)$n;
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
// Guests are billed at the per-guest price, never below the menu minimum. From SLK_GROUP_FROM guests the group price applies.
function slk_quote($menu,$guests){
    $guests=max(1,(int)$guests);
    $billed=max($guests,(int)slk_meta($menu,'min_guests'));
    $group=(float)slk_meta($menu,'group_price');
    $each=$group && $billed>=SLK_GROUP_FROM?$group:(float)slk_meta($menu,'price');
    return ['billed'=>$billed,'each'=>$each,'total'=>round($each*$billed,2),'group'=>$group && $billed>=SLK_GROUP_FROM];
}
function slk_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(slk_posts('menu'),'ID');
        foreach(slk_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function slk_rating($id){
    $reviews=slk_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)slk_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample menus and never reach structured data.
    if(slk_sample($id)){
        $extra=(int)slk_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)slk_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
function slk_chef_rating($uid){
    $count=0;$sum=0;
    foreach(slk_chef_menus($uid,'publish') as $m){
        [$score,$n]=slk_rating($m->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
function slk_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='slk_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)slk_meta($thread,'chef')],true);
}
function slk_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function slk_today(){ return slk_now()->setTime(0,0); }
function slk_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function slk_earliest($menu){
    return slk_today()->modify('+'.max(1,(int)slk_meta($menu,'lead')).' days');
}
function slk_slot($chef,$date,$service){
    return 'slk_slot_'.(int)$chef.'_'.$date.'_'.strtolower($service);
}
// A menu can be booked on its open days and services, after its lead time, inside the booking horizon.
function slk_bookable($menu,$date,$service){
    $d=slk_date($date);
    if(!$d || !isset(SLK_SERVICES[$service]))return false;
    if(!in_array($service,(array)slk_meta($menu,'services'),true))return false;
    if(!in_array($d->format('D'),(array)slk_meta($menu,'days'),true))return false;
    return $d>=slk_earliest($menu) && $d<=slk_today()->modify('+'.SLK_HORIZON.' days');
}
function slk_available($menu,$date,$service){
    return slk_bookable($menu,$date,$service) && !get_option(slk_slot(get_post_field('post_author',$menu),$date,$service));
}
// Every taken or blocked slot for one chef, in a single query.
function slk_taken($chef){
    global $wpdb;
    static $cache=[];
    return $cache[$chef]??=array_flip($wpdb->get_col($wpdb->prepare("SELECT option_name FROM $wpdb->options WHERE option_name LIKE %s",$wpdb->esc_like('slk_slot_'.(int)$chef.'_').'%')));
}
// Open meals per date for the booking calendar: ['Y-m-d'=>['Lunch','Dinner']].
function slk_open_map($menu,$days=SLK_HORIZON){
    $chef=(int)get_post_field('post_author',$menu);
    $taken=slk_taken($chef);
    $map=[];
    for($i=1;$i<=$days;$i++){
        $date=slk_today()->modify("+$i days")->format('Y-m-d');
        $open=array_values(array_filter(array_keys(SLK_SERVICES),fn($s)=>slk_bookable($menu,$date,$s) && !isset($taken[slk_slot($chef,$date,$s)])));
        if($open)$map[$date]=$open;
    }
    return $map;
}
function slk_free_services($menu,$date){
    return array_values(array_filter(array_keys(SLK_SERVICES),fn($s)=>slk_available($menu,$date,$s)));
}
function slk_release($thread){
    if(!$thread || $thread->post_type!=='slk_thread')return;
    $date=slk_meta($thread,'date');
    $key=slk_slot(slk_meta($thread,'chef'),$date,slk_meta($thread,'service'));
    if($date && (int)get_option($key)===$thread->ID)delete_option($key);
}
add_action('before_delete_post',fn($id)=>slk_release(get_post($id)));
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='slk_thread' && slk_meta($p,'state')==='Confirmed'){
        slk_set($id,'state','Cancelled');
        slk_release($p);
    }
});
function slk_service_label($service){
    return strtolower(SLK_SERVICES[$service]??$service);
}
function slk_meal_label($thread){
    $d=slk_date(slk_meta($thread,'date'));
    if(!$d)return '';
    $guests=(int)slk_meta($thread,'guests');
    return $d->format('D, M j').', '.strtolower((string)slk_meta($thread,'service')).' for '.$guests.' guest'.($guests===1?'':'s');
}
function slk_transitions($state,$is_chef,$thread){
    $d=slk_date(slk_meta($thread,'date'));
    if($is_chef){
        if($state==='Requested')return ['Confirmed'=>'Accept booking','Declined'=>'Decline'];
        if($state==='Offered')return ['Enquiry'=>'Withdraw quote'];
        if($state==='Confirmed')return ($d && $d<=slk_today()?['Completed'=>'Mark meal served']:[])+['Cancelled'=>'Cancel booking'];
        return [];
    }
    if($state==='Offered')return ['Confirmed'=>'Accept quote and book','Enquiry'=>'Decline quote'];
    if(in_array($state,['Requested','Confirmed'],true))return ['Cancelled'=>'Cancel booking'];
    return [];
}
function slk_late_cancel($thread){
    $d=slk_date(slk_meta($thread,'date'));
    $menu=get_post($thread->post_parent);
    if(!$d || !$menu)return false;
    return $d<slk_today()->modify('+'.(SLK_POLICY_DAYS[slk_meta($menu,'policy')]??2).' days');
}
// Unread messages are counted per thread against the last count each participant opened.
function slk_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(slk_posts('thread',$common+['author'=>$uid]),slk_posts('thread',$common+['meta_key'=>'_slk_chef','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function slk_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_slk_message');
    $seen=(int)get_post_meta($thread_id,'_slk_seen_'.$uid,true);
    $n=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$n++;
    return $n;
}
function slk_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>slk_unread($id,$uid),slk_thread_ids($uid)));
}
function slk_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Supperlark] '.$subject,$text."\n\n".$url);
}
function slk_moderation_counts(){
    $count=fn($type)=>count(slk_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['menu'=>$count('menu'),'review'=>$count('review'),'report'=>$count('report')];
}
function slk_median($values){
    if(!$values)return 0;
    sort($values);
    $n=count($values);
    return $n%2?$values[intdiv($n,2)]:($values[$n/2-1]+$values[$n/2])/2;
}

// Sample menus stay out of the sitemap, and so do member accounts and private pages.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='slk_menu')$args['meta_query']=[['key'=>'_slk_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['menu','review','thread','report'] as $type){
        add_meta_box('slk_details','Supperlark details',function($post){
            $keys=match($post->post_type){
                'slk_menu'=>['cuisine','format','price','group_price','min_guests','max_guests','courses','dishes','diets','includes','services','days','lead','areas','instant','policy','photo','reject_reason'],
                'slk_review'=>['stars','booking'],
                'slk_report'=>['reason','reporter'],
                default=>['state','chef','date','service','guests','total','occasion','dietary','address']
            };
            if($post->post_parent)echo '<p><strong>Menu</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=slk_meta($post,$key);
                if($v==='' || $v===[] || $v===0)continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['chef','reporter'],true))$v=get_the_author_meta('display_name',(int)$v);
                if(in_array($key,['price','group_price','total'],true))$v=slk_money($v);
                if($key==='instant')$v='Instant booking';
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(slk_media($post)).'">Open photo</a>';
                else echo nl2br(esc_html($v));
                echo '</p>';
            }
            if(slk_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['slk_menu','slk_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=supperlark')).'">Supperlark → Moderation</a> to approve, or to reject with a reason.</p>';
            foreach(get_post_meta($post->ID,'_slk_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'slk_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI)){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
