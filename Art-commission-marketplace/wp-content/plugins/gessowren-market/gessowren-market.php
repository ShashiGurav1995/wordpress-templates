<?php
/*
Plugin Name: Gessowren Market
Description: Art commission marketplace: artist profiles, tiered commission listings, monthly commission slots, requests with reference images, sketch approval and revisions, private messages, moderated reviews, portfolio checks and reports.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: gessowren
*/
defined('ABSPATH') || exit;

// Style key => [label, icon].
const GSW_STYLES=[
    'pet'=>['Pet & animal portraits','paw-print'],
    'portrait'=>['People portraits','user-round'],
    'family'=>['Family & wedding scenes','heart-handshake'],
    'house'=>['House & place portraits','house'],
    'landscape'=>['Landscapes & seascapes','mountain'],
    'botanical'=>['Botanical & wildlife','flower-2'],
    'character'=>['Characters & fantasy','wand-sparkles'],
    'ink'=>['Ink & line illustration','pen-tool'],
];
const GSW_MEDIA=['Digital','Watercolour','Oil','Acrylic & gouache','Ink & pen','Graphite & charcoal','Pastel'];
// Format key => [label, shipping fee in USD]. Originals only exist for traditional media.
const GSW_FORMATS=[
    'file'=>['High-resolution digital file',0],
    'print'=>['Archival print, shipped',14],
    'original'=>['The original artwork, shipped',22],
];
// Tier key => [label, what it usually means]. Artists offer one, two or all three.
const GSW_TIERS=[
    'sketch'=>['Sketch','Clean sketch or line drawing'],
    'colour'=>['Colour study','Flat colour or a quick painted study'],
    'finished'=>['Finished piece','Fully rendered artwork'],
];
const GSW_COUNTRIES=['United States','Canada','United Kingdom','Ireland','Netherlands','Sweden','Portugal','Germany','Australia','Mexico'];
const GSW_REPLY=['within a few hours','within a day','within two days'];
const GSW_MAX_LISTINGS=8;
const GSW_MONTHS=3;        // Clients can book a slot in this month or the next two.
const GSW_RUSH=0.4;        // A rush adds 40% to the tier price and cuts the turnaround by 40%.
const GSW_DEPOSIT=0.5;     // Half is invoiced when the artist accepts, the rest on delivery.
const GSW_MAX_SUBJECTS=5;
const GSW_PAGES=[
    'commissions'=>'Browse art commissions','artists'=>'Find an artist','prices'=>'Art commission price guide',
    'compare'=>'Compare artists and prices','reviews'=>'Client reviews','how-it-works'=>'How commissioning works',
    'sell'=>'Open commissions on Gessowren','saved'=>'Saved','login'=>'Log in','join'=>'Sign up','account'=>'My studio'
];

function gsw_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'gsw_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'offer'=>['Commission listings','dashicons-art'],
        'thread'=>['Commissions & messages','dashicons-format-chat'],
        'review'=>['Client reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='offer';
        register_post_type('gsw_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'gessowren','delete_with_user'=>true,
            'rewrite'=>$public?['slug'=>'commission','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Artist profiles live at /artist/<name>/.
    $GLOBALS['wp_rewrite']->author_base='artist';
}
add_action('init','gsw_register');

register_activation_hook(__FILE__,function(){
    gsw_register();
    add_role('gsw_client','Client',['read'=>true]);
    add_role('gsw_artist','Artist',['read'=>true]);
    add_role('gsw_moderator','Moderator',['read'=>true,'gsw_moderate'=>true]);
    get_role('administrator')?->add_cap('gsw_moderate');
    foreach(GSW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('gsw_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('gsw_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(gsw_url('account'));
    exit;
});

function gsw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[])),$page?get_permalink($page):home_url('/'));
}
function gsw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function gsw_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function gsw_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'gsw_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function gsw_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_gsw_'.$key,true);
}
function gsw_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_gsw_'.$key,wp_slash($value));
}
function gsw_umeta($uid,$key){
    return get_user_meta($uid,'gsw_'.$key,true);
}
function gsw_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('gsw_'.$role,(array)$user->roles,true);
}
function gsw_is_artist($uid=0){ return gsw_role('artist',$uid); }
function gsw_artist_offers($uid,$status=['publish','pending','draft']){
    return gsw_posts('offer',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function gsw_live_offers(){
    static $offers;
    return $offers??=gsw_posts('offer');
}
function gsw_live_artists(){
    static $ids;
    return $ids??=array_values(array_unique(array_map(fn($p)=>(int)$p->post_author,gsw_live_offers())));
}
function gsw_sample($post){ return (bool)gsw_meta($post,'sample'); }
function gsw_studio($uid){
    return gsw_umeta($uid,'studio')?:get_the_author_meta('display_name',$uid);
}
function gsw_media($post){
    $file=gsw_meta($post,'photo');
    if(!$file)return '';
    if(gsw_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function gsw_artist_photo($uid){
    $photo=gsw_umeta($uid,'photo');
    if($photo && gsw_umeta($uid,'sample'))return plugins_url('samples/'.basename($photo),__FILE__);
    return $photo;
}
function gsw_money($n){
    $n=(float)$n;
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
function gsw_style($p){ return GSW_STYLES[gsw_meta($p,'style')][0]??''; }

/* Tiers.
 * A listing stores the tiers it offers as key => [price, days, revisions, description].
 */
function gsw_tiers($p){
    $t=gsw_meta($p,'tiers');
    return is_array($t)?array_intersect_key($t,GSW_TIERS):[];
}
function gsw_from($p){
    $prices=array_column(gsw_tiers($p),0);
    return $prices?(float)min($prices):0.0;
}
function gsw_top($p){
    $prices=array_column(gsw_tiers($p),0);
    return $prices?(float)max($prices):0.0;
}
function gsw_fastest($p){
    $days=array_column(gsw_tiers($p),1);
    return $days?(int)min($days):0;
}
function gsw_rush_days($days){ return max(1,(int)ceil($days*(1-GSW_RUSH))); }
function gsw_traditional($p){ return gsw_meta($p,'medium')!=='Digital'; }

// The price a client sees before sending a request. The server recalculates it from the listing on submit.
function gsw_quote($p,$tier,$subjects=1,$commercial=false,$rush=false,$format='file'){
    $tiers=gsw_tiers($p);
    if(!isset($tiers[$tier]))return null;
    [$price,$days,$revisions]=$tiers[$tier];
    $extra=max(0,$subjects-1)*(float)gsw_meta($p,'extra');
    $licence=$commercial?(float)gsw_meta($p,'commercial'):0;
    $rush_fee=$rush?round(($price+$extra)*GSW_RUSH,2):0;
    $fee=GSW_FORMATS[$format][1]??0;
    $total=round($price+$extra+$licence+$rush_fee+$fee,2);
    return ['base'=>(float)$price,'extra'=>$extra,'licence'=>$licence,'rush'=>$rush_fee,'fee'=>(float)$fee,'total'=>$total,
        'deposit'=>round($total*GSW_DEPOSIT,2),'days'=>$rush?gsw_rush_days($days):(int)$days,'revisions'=>(int)$revisions];
}

function gsw_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(gsw_live_offers(),'ID');
        foreach(gsw_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function gsw_rating($id){
    $reviews=gsw_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)gsw_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample listings and never reach structured data.
    if(gsw_sample($id)){
        $extra=(int)gsw_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)gsw_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function gsw_artist_rating($uid){
    $count=0;$sum=0;
    foreach(gsw_artist_offers($uid,'publish') as $p){
        [$score,$n]=gsw_rating($p->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function gsw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function gsw_date_label($ymd){
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',(string)$ymd,wp_timezone());
    return $d?$d->format('M j'):'';
}

/* Commission slots.
 * Each artist takes a set number of commissions a month. A request takes one slot in its month
 * with a single conditional UPDATE on an option row, so two clients can never take the last slot.
 */
function gsw_months(){
    $first=gsw_now()->modify('first day of this month');
    return array_map(fn($i)=>$first->modify('+'.$i.' months')->format('Y-m'),range(0,GSW_MONTHS-1));
}
function gsw_month_ok($ym){ return is_string($ym) && in_array($ym,gsw_months(),true); }
function gsw_month_label($ym,$short=false){
    $d=DateTimeImmutable::createFromFormat('!Y-m',(string)$ym,wp_timezone());
    return $d?$d->format($short?'M':'F Y'):'';
}
function gsw_slot_key($uid,$ym){ return 'gsw_slot_'.(int)$uid.'_'.$ym; }
function gsw_slots_total($uid){ return max(0,(int)gsw_umeta($uid,'slots')); }
function gsw_slots_taken($uid,$ym){ return (int)get_option(gsw_slot_key($uid,$ym),0); }
function gsw_slots_left($uid,$ym){ return max(0,gsw_slots_total($uid)-gsw_slots_taken($uid,$ym)); }
function gsw_take_slot($uid,$ym){
    global $wpdb;
    $key=gsw_slot_key($uid,$ym);
    add_option($key,0,'',false);
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=CAST(option_value AS UNSIGNED)+1 WHERE option_name=%s AND CAST(option_value AS UNSIGNED)+1<=%d",$key,gsw_slots_total($uid)));
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $done===1;
}
function gsw_give_slot($uid,$ym){
    global $wpdb;
    $key=gsw_slot_key($uid,$ym);
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=GREATEST(0,CAST(option_value AS SIGNED)-1) WHERE option_name=%s",$key));
    wp_cache_delete($key,'options');
}
// The first month with an open slot, for cards and sorting.
function gsw_next_open($uid){
    foreach(gsw_months() as $ym)if(gsw_slots_left($uid,$ym))return $ym;
    return '';
}
function gsw_hold($thread){
    $ok=gsw_take_slot((int)gsw_meta($thread,'artist'),gsw_meta($thread,'month'));
    if($ok)gsw_set($thread,'held',1);
    return $ok;
}
function gsw_release($thread){
    if(!$thread || $thread->post_type!=='gsw_thread' || !gsw_meta($thread,'held'))return;
    // Deleting the held flag first means a double submit can't return a slot twice.
    if(!delete_post_meta($thread->ID,'_gsw_held'))return;
    gsw_give_slot((int)gsw_meta($thread,'artist'),gsw_meta($thread,'month'));
}
const GSW_OPEN_STATES=['Requested','In progress','Sketch review','Delivered'];

// Removes an image a member uploaded. Sample images live in the plugin and are never touched.
function gsw_delete_upload($url){
    $dir=wp_get_upload_dir();
    if(!$url || !str_starts_with($url,$dir['baseurl'].'/'))return;
    $path=realpath($dir['basedir'].substr($url,strlen($dir['baseurl'])));
    if($path && str_starts_with($path,realpath($dir['basedir'])) && is_file($path))wp_delete_file($path);
}
add_action('delete_user',function($uid){
    global $wpdb;
    gsw_delete_upload(gsw_umeta($uid,'photo'));
    // Slot counters live in options, one per artist and month.
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('gsw_slot_'.(int)$uid.'_').'%'));
});
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='gsw_thread'){
        if(in_array(gsw_meta($p,'state'),GSW_OPEN_STATES,true))gsw_release($p);
        foreach(get_post_meta($id,'_gsw_message') as $m)if(!empty($m['img']))gsw_delete_upload($m['img']);
    }
    // A deleted listing takes its conversations, reviews, reports and uploaded image with it.
    if($p->post_type==='gsw_offer'){
        foreach(get_posts(['post_parent'=>$p->ID,'post_type'=>['gsw_thread','gsw_review','gsw_report'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        if(!gsw_sample($p))gsw_delete_upload(gsw_meta($p,'photo'));
    }
});
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='gsw_thread' && in_array(gsw_meta($p,'state'),GSW_OPEN_STATES,true)){
        gsw_set($id,'state','Cancelled');
        gsw_release($p);
    }
});

/* Commission states.
 * Requested -> In progress (accepted, deposit invoiced) -> Sketch review -> In progress -> Delivered -> Completed,
 * with Declined and Cancelled as exits. A delivered piece can go back to In progress while revisions remain.
 */
function gsw_transitions($thread,$is_artist){
    $state=gsw_meta($thread,'state');
    $left=(int)gsw_meta($thread,'revisions')-(int)gsw_meta($thread,'rev_used');
    if($is_artist){
        return match($state){
            'Requested'=>['In progress'=>'Accept commission','Declined'=>'Decline'],
            'In progress'=>(gsw_meta($thread,'sketch_ok')?[]:['Sketch review'=>'Send sketch for approval'])+['Delivered'=>'Deliver final artwork','Cancelled'=>'Cancel commission'],
            'Sketch review'=>['Cancelled'=>'Cancel commission'],
            default=>[]
        };
    }
    return match($state){
        'Requested'=>['Cancelled'=>'Withdraw request'],
        'Sketch review'=>['In progress'=>'Approve sketch'],
        'Delivered'=>['Completed'=>'Accept artwork']+($left>0?['Revision'=>'Ask for a revision ('.$left.' left)']:[]),
        default=>[]
    };
}
// Changes that need an image of the work attached.
function gsw_needs_image($next){ return in_array($next,['Sketch review','Delivered'],true); }
function gsw_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='gsw_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)gsw_meta($thread,'artist')],true);
}
// Unread messages are counted per thread against the last count each participant opened.
function gsw_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(gsw_posts('thread',$common+['author'=>$uid]),gsw_posts('thread',$common+['meta_key'=>'_gsw_artist','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function gsw_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_gsw_message');
    $seen=(int)get_post_meta($thread_id,'_gsw_seen_'.$uid,true);
    $mine=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$mine++;
    return $mine;
}
function gsw_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>gsw_unread($id,$uid),gsw_thread_ids($uid)));
}
function gsw_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Gessowren] '.$subject,$text."\n\n".$url);
}
function gsw_unchecked_artists(){
    return array_values(array_filter(get_users(['role'=>'gsw_artist']),fn($u)=>gsw_umeta($u->ID,'studio') && !gsw_umeta($u->ID,'verified')
        && gsw_artist_offers($u->ID,['publish','pending'])));
}
function gsw_moderation_counts(){
    $count=fn($type)=>count(gsw_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['offer'=>$count('offer'),'review'=>$count('review'),'report'=>$count('report'),'artist'=>count(gsw_unchecked_artists())];
}

// Sample listings stay out of the sitemap, and so do member accounts.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='gsw_offer')$args['meta_query']=[['key'=>'_gsw_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['offer','review','thread','report'] as $type){
        add_meta_box('gsw_details','Gessowren details',function($post){
            $keys=match($post->post_type){
                'gsw_offer'=>['style','medium','tiers','extra','commercial','rush','formats','size','photo','reject_reason'],
                'gsw_review'=>['stars','order'],
                'gsw_report'=>['reason','reporter'],
                default=>['state','kind','artist','tier','subjects','commercial','rush','format','month','total','deposit','revisions','rev_used','held']
            };
            if($post->post_parent)echo '<p><strong>Listing</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=gsw_meta($post,$key);
                if($v==='' || $v===[])continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['artist','reporter'],true))$v=gsw_studio((int)$v);
                if($key==='tiers')$v=implode('; ',array_map(fn($k,$t)=>GSW_TIERS[$k][0].' '.gsw_money($t[0]).', '.$t[1].' days, '.$t[2].' revisions',array_keys($v),$v));
                if($key==='commercial' && $post->post_type==='gsw_offer')$v=(float)$v?gsw_money($v):'not offered';
                elseif(in_array($key,['commercial','rush'],true))$v=$v?'Yes':'No';
                elseif(in_array($key,['extra','total','deposit'],true))$v=gsw_money($v);
                if($key==='style')$v=GSW_STYLES[$v][0]??$v;
                if($key==='format')$v=GSW_FORMATS[$v][0]??$v;
                if($key==='month')$v=gsw_month_label($v);
                if(is_array($v))$v=implode(', ',array_map(fn($f)=>GSW_FORMATS[$f][0]??$f,$v));
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(gsw_media($post)).'">Open image</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(gsw_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['gsw_offer','gsw_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=gessowren')).'">Gessowren → Moderation</a> to approve, or to return with a reason.</p>';
            foreach(get_post_meta($post->ID,'_gsw_message') as $m){
                echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']);
                if(!empty($m['img']))echo ' <a target="_blank" rel="noopener noreferrer" href="'.esc_url($m['img']).'">Attached image</a>';
                echo '</p>';
            }
        },'gsw_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI) || defined('GSW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
