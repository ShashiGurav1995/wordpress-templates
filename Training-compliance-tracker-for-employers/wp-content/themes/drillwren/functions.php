<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function dwt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function dwt_ready(){ return function_exists('dw_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('drillwren',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('drillwren',dwt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(dwt_view(),['app','passport'],true))wp_enqueue_script('drillwren-app',dwt_asset('app.js'),['drillwren'],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion only hides content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(dwt_asset('bricolage.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="preload" href="'.esc_url(dwt_asset('instrument.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(dwt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#12262B">'."\n";
    echo '<style>@font-face{font-family:"Bricolage";src:url('.esc_url(dwt_asset('bricolage.woff2')).') format("woff2");font-weight:200 800;font-stretch:75% 100%;font-display:swap}@font-face{font-family:"Instrument";src:url('.esc_url(dwt_asset('instrument.woff2')).') format("woff2");font-weight:400 700;font-stretch:75% 100%;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function dwt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark: an ID badge with a lanyard slot, holding a wren whose cocked tail and body make a tick.
function dwt_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="13" fill="#0F5257"/><rect x="18" y="5.5" width="12" height="3" rx="1.5" fill="#F4F1EA" opacity=".45"/>'
        .'<g class="m-wren"><path class="m-tail" d="M23.2 28.4 35.6 11.6c1.4-1.7 3.9-.2 3 1.8L28.4 33.6z" fill="#F4F1EA"/><ellipse cx="20" cy="31" rx="8.6" ry="6.6" fill="#F4F1EA"/><circle cx="13.8" cy="25.4" r="4.7" fill="#F4F1EA"/>'
        .'<path d="M9.4 24.4 5.4 26.1l4.3 1z" fill="#FF6A3D"/><circle cx="13.1" cy="24.7" r="1.15" fill="#12262B"/></g></svg>';
}
function dwt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Drillwren home"><?=dwt_mark(34)?><span>Drillwren</span></a>
<?php }
function dwt_nonce($action){
    wp_nonce_field('dw_form','dw_nonce',false);
    echo '<input type="hidden" name="dw_action" value="'.esc_attr($action).'">';
}
function dwt_error($action){
    $e=dwt_ready()?dw_error($action):'';
    if($e){$GLOBALS['dwt_error_shown']=true;echo '<p class="form-error" role="alert">'.dwt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';}
}
function dwt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'D',0,1).mb_substr($parts[1]??'',0,1));
}
function dwt_avatar($name,$size=30){
    $tones=['#0F5257','#2B59C3','#B4235A','#1F7A5C','#8A3FFC','#C2410C','#475569'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(dwt_initials($name)).'</span>';
}
// A compliance ring: the stroke draws to the rate when it scrolls into view.
function dwt_ring($rate,$size=120,$label='compliant'){
    $r=44;$c=2*M_PI*$r;$rate=max(0,min(100,(int)$rate));
    $tone=$rate>=95?'good':($rate>=80?'warn':'bad');
    return '<div class="ring ring-'.$tone.'" style="--s:'.(int)$size.'px" data-ring="'.$rate.'"><svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="'.$r.'" class="ring-bg"/><circle cx="50" cy="50" r="'.$r.'" class="ring-fg" stroke-dasharray="'.round($c,2).'" stroke-dashoffset="'.round($c*(1-$rate/100),2).'" style="--c:'.round($c,2).'"/></svg><span><b data-count="'.$rate.'">'.$rate.'</b><i>%</i><small>'.esc_html($label).'</small></span></div>';
}

/* Which screen this request renders. */
function dwt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('dw_pass'))return $view='passport';
    if(get_query_var('dw_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function dwt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(DW_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
const DWT_INDUSTRIES=[
    'warehouse'=>['Warehouses and logistics','warehouse','Forklift cards, dock safety, manual handling and driver training, by shift and by site, with the three-year forklift evaluation counted down for every operator.',['Forklift operator','Loading dock safety','Manual handling','Defensive driving']],
    'construction'=>['Construction and trades','hard-hat','Site inductions, working at height, scaffold and equipment tickets, first aid and toolbox talks, with a passport link to show the general contractor at the gate.',['Site induction','Fall protection','Scaffold user','First aid']],
    'food'=>['Restaurants and food production','utensils-crossed','Food handler cards, allergen awareness and the manager certificate, tracked for every new hire from their first shift.',['Food handler','Allergen awareness','Food protection manager','Fire extinguisher']],
    'care'=>['Clinics and care homes','heart-pulse','CPR, bloodborne pathogens, infection control and safeguarding, with the yearly refreshers booked before anyone lapses.',['CPR and BLS','Bloodborne pathogens','Infection control','Safeguarding']],
    'manufacturing'=>['Manufacturing','factory','Lockout tagout, machine guarding, hazard communication and PPE, signed off by the line lead on the job.',['Lockout tagout','Hazard communication','PPE','Machine guarding']],
    'facilities'=>['Cleaning and facilities','spray-can','Chemical safety, ladder use, lone working and site-specific inductions for crews that move between clients every week.',['Chemical handling','Ladder safety','Lone working','Client site induction']],
];
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const DWT_REVIEWS=[
    ['Grace Lindqvist','HR and safety coordinator, Fernhaven Freight & Storage','warehouse','Tacoma, WA','Our forklift cards used to live in a binder in the shift office. Now I get a list every Monday of who expires in the next 30 days, and the refresher is booked before anyone asks.','The refresher is booked before anyone asks'],
    ['Darnell Pruitt','Owner, Pruitt Framing & Roofing','construction','Columbus, OH','The general contractor wanted proof of fall protection for every man on the crew. I sent them the passport links from the truck. They stopped asking.','I sent the passport links from the truck'],
    ['Lena Szabo','Operations manager, Paprika & Rye','food','Cleveland, OH','Every new hire gets their food handler card inside 30 days or I hear about it. Before, I found out at the inspection.','I hear about it before the inspection'],
    ['Dr. Anita Rao','Practice manager, Northgate Family Practice','care','Raleigh, NC','CPR and bloodborne pathogens renew every year for everyone clinical. Drillwren books the session, takes attendance and the records update themselves.','Attendance updates the records'],
    ['Marco Bellini','Plant supervisor, Bellini Precision Parts','manufacturing','Rockford, IL','Our line leads accept lockout tagout sign-offs on the floor. I see the whole plant on one matrix and the red cells are gone.','The red cells are gone'],
    ['Joy Mensah','Founder, Brightside Commercial Cleaning','facilities','Atlanta, GA','My crews sign their own certificates in from their phones. I check them once, and I never chase a photo of a card again.','I never chase a photo of a card'],
    ['Kevin O\'Hara','Warehouse lead, Lakeshore Cold Storage','warehouse','Milwaukee, WI','I manage twelve people and I only see my twelve. It takes me five minutes on a Friday to know nobody is out of date.','Five minutes on a Friday'],
    ['Teresa Gomez','Safety lead, Ridgeview Electric','construction','Phoenix, AZ','We moved off a spreadsheet with forty tabs. The audit CSV gave our insurer everything they wanted in one file.','Our insurer got one file'],
    ['Sam Whitfield','General manager, Tidewater Oyster Bar','food','Charleston, SC','The free plan covered our first restaurant. When we opened the second we moved to Team for the second site and the reminders.','Free until the second site'],
    ['Hannah Cole','Director of nursing, Willow Bend Care Home','care','Boise, ID','The training passport goes to the agency we hire from, and they see our requirements before they send anyone.','Agencies see our requirements first'],
    ['Raj Patel','EHS manager, Northline Plastics','manufacturing','Grand Rapids, MI','Three sites, 180 people, one compliance number on the dashboard that I report to the owners every month.','One number for the owners'],
    ['Olivia Brandt','Office manager, Clearview Property Services','facilities','Denver, CO','New starters get a list of what they need on day one. Most of them finish it before their manager remembers to ask.','New starters finish before anyone asks'],
];
const DWT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for up to 15 people, 5 required courses and 2 staff logins, with certificate storage and expiry alerts in the app. Every new workspace also gets a 14-day trial of Team, with no card needed.'],
    ['Do my employees need a login?','No. You can track everyone from a roster without giving them an account. On Team and Business you can invite employees to log in, see their own training, upload certificates and book sessions. Employee logins are free and never count against your staff logins.'],
    ['How does Drillwren know when training expires?','Each course has a renewal interval, such as every year or every three years. When a record is accepted, the expiry is set from the completion date, and you can correct it to match the certificate. Training enters the warning window 30 days before it expires (your own window on Business), and alerts go to the person\'s manager.'],
    ['Who checks the certificates?','When an employee uploads a certificate, it waits for their manager or a compliance admin to accept it or send it back with a note. Records added by a manager for their team are accepted at once. Nobody can accept their own certificate.'],
    ['What is a training passport?','A private link for one person that shows their in-date training, with expiry dates, to a client, a general contractor or an inspector, without an account. You can replace or turn off the link at any time.'],
    ['Does Drillwren tell me which training the law requires?','No. You decide which positions need which courses. The course library includes common renewal intervals and points to the rule to check, but requirements vary by state, industry and insurer, so confirm them with your safety advisor.'],
    ['Can I get my data out?','Yes. On Team and Business the audit CSV exports one row per person and course with the status, completion and expiry dates, provider, certificate number and who accepted it. Certificates stay downloadable from each record.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Starter. Your records and certificates stay.'],
];
// Category comparison. The Drillwren column describes this template; the others describe a category, not a named product.
const DWT_COMPARE_COLS=['Spreadsheets and binders','Learning management systems','HR and payroll suites','Drillwren'];
const DWT_COMPARE=[
    ['Required courses set by position and site',['partial',true,'partial',true]],
    ['Tracks certificates from outside providers',[true,'partial','partial',true]],
    ['Expiry dates worked out from renewal intervals',[false,true,'partial',true]],
    ['Warns the right manager before training lapses',[false,'partial','partial',true]],
    ['Managers check uploaded certificates',[false,false,'partial',true]],
    ['In-person sessions with seat booking and attendance',[false,'partial',false,true]],
    ['A link to show a client or inspector, no account needed',[false,false,false,true]],
    ['Employees who don\'t need a login can still be tracked',[true,false,true,true]],
    ['Set up in an afternoon without a consultant',[true,false,false,true]],
    ['Free for small teams',[true,false,false,true]],
];

/* SEO */
function dwt_meta(){
    $view=dwt_view();
    $g=$view==='guide' && dwt_guide_key()?DW_GUIDES[dwt_guide_key()]:null;
    return match($view){
        'home'=>['Training compliance tracker for employers','Drillwren tracks every employee\'s required training and certificates, warns managers before anything expires, books the renewal session and gives you an audit-ready record. Free for small teams.'],
        'pricing'=>['Pricing for training compliance software','Drillwren is free for 15 people and 5 courses. Team is $49 a month and Business is $129 a month for the whole workspace, or 20% less billed yearly. Employee logins are free. 14-day trial, no card needed.'],
        'compare'=>['Compare training compliance software','How Drillwren compares with spreadsheets and binders, learning management systems and HR suites for tracking employee training, certificates and expiry dates.'],
        'reviews'=>['Training compliance tracker reviews','What warehouses, contractors, restaurants, clinics, manufacturers and cleaning companies say about tracking employee training with Drillwren.'],
        'demo'=>['Book a demo of Drillwren','Pick a 30-minute slot. Bring your training spreadsheet and we\'ll set up your positions, courses and first expiry alerts with you.'],
        'guides'=>['Training compliance guides for employers','Free guides with tools: a training matrix builder, a training expiry date calculator and a training records audit checklist.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=dwt_view();
    if($v==='passport' && dwt_ready()){
        $p=dw_passport_person();
        return $p?'Training passport: '.dw_name($p->ID).' | '.dw_name((int)dw_meta($p,'org')):'Link no longer works | Drillwren';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Drillwren | Training compliance tracker for employers';
    if($v==='page' || $v==='404')return $title;
    return dwt_meta()[0].' | Drillwren';
});
add_action('wp_head',function(){
    $view=dwt_view();
    if(in_array($view,['app','passport','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        if($view==='passport')echo '<meta name="referrer" content="no-referrer">'."\n";
        return;
    }
    [$title,$desc]=dwt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Drillwren"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(dwt_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Drillwren','url'=>home_url('/'),'logo'=>dwt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(DW_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>dw_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Drillwren','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Training compliance tracking','operatingSystem'=>'Web','description'=>dwt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],DWT_FAQ)];
    if($view==='guide' && ($key=dwt_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>DW_GUIDES[$key]['title'],'description'=>DW_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>dw_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>DW_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Drillwren product demo','provider'=>['@id'=>home_url('/#org')],'description'=>dwt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!dwt_ready())return;
    $view=dwt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && dw_org() && !dw_query('invite')){
        wp_safe_redirect(dw_app_url());
        exit;
    }
    if($view==='app' && $logged && !dw_org()){
        wp_safe_redirect(dw_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['dw-'.dwt_view()]));

/* Shared bits */
function dwt_state($state,$small=false){
    return '<span class="chip st-'.esc_attr($state).($small?' sm':'').'">'.esc_html(DW_STATES[$state][0]??$state).'</span>';
}
// The short line under a requirement: when it expires, or when it was due.
function dwt_req_note($r){
    return match($r['state']){
        'valid'=>$r['expires']?'Valid to '.dw_date_label($r['expires']):'Done, never expires',
        'expiring'=>'Expires '.dw_date_label($r['expires']).', '.dw_when($r['days']),
        'expired'=>'Expired '.dw_date_label($r['expires']).', '.dw_when($r['days']),
        'pending'=>'Uploaded '.dw_date_label(substr((string)$r['pending']->post_date,0,10)).', waiting for a check',
        'due'=>'Due by '.dw_date_label($r['due']).', '.dw_when($r['days']),
        default=>'Was due '.dw_date_label($r['due']).', '.dw_when($r['days']),
    };
}
function dwt_alert_icon($kind){
    $map=['expiring'=>'hourglass','expired'=>'shield-alert','overdue'=>'circle-alert','submitted'=>'file-up','verified'=>'badge-check','rejected'=>'undo-2','booked'=>'calendar-check','cancelled'=>'calendar-x','session'=>'calendar-clock','completed'=>'clipboard-check','newhire'=>'user-plus','team'=>'users','billing'=>'credit-card'];
    return '<span class="a-ico a-'.esc_attr($kind).'">'.dwt_icon($map[$kind]??'bell',17).'</span>';
}
function dwt_alert_link($a){
    $s=(int)dw_meta($a,'session');
    if($s && get_post_type($s)==='dw_session')return dw_app_url('session',$s);
    $p=(int)dw_meta($a,'person');
    if($p && get_post_type($p)==='dw_person' && dw_is_staff())return dw_app_url('person',$p);
    if(dw_meta($a,'kind')==='submitted' && dw_is_staff())return dw_app_url('review');
    return dw_meta($a,'kind')==='billing'?dw_app_url('billing'):dw_app_url('alerts');
}
function dwt_check($v){
    if($v===true)return '<span class="yes">'.dwt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.dwt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.dwt_icon('x',18,'No').'</span>';
}
function dwt_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function dwt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(DW_PLANS as $key=>$p):
        $featured=$key==='team';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-plan="<?=esc_attr($key)?>">
        <span class="plan-slot" aria-hidden="true"></span>
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(dwt_price($p['price']))?>" data-year="<?=esc_attr(dwt_price($p['price_year']))?>">$<span><?=esc_html(dwt_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 15 people</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=dwt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=dwt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(dw_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php dwt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(dw_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function dwt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly, save 20%</button>
</div>
<?php }
function dwt_faq($items=DWT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=dwt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
// The reflective band from a hi-vis vest, used between sections and above the footer.
function dwt_tape($class=''){ echo '<div class="tape '.esc_attr($class).'" aria-hidden="true"><i></i></div>'; }
