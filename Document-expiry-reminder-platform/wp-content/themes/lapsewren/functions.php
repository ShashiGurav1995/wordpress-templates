<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function lwt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function lwt_ready(){ return function_exists('lw_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('lapsewren',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('lapsewren',lwt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(lwt_view(),['app','renew'],true))wp_enqueue_script('lapsewren-app',lwt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Reveal animations only hide content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    foreach(['bricolage.woff2','figtree.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(lwt_asset($f)).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(lwt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#17132E">'."\n";
    echo '<style>@font-face{font-family:"Bricolage Grotesque";src:url('.esc_url(lwt_asset('bricolage.woff2')).') format("woff2");font-weight:400 800;font-display:swap}@font-face{font-family:"Figtree";src:url('.esc_url(lwt_asset('figtree.woff2')).') format("woff2");font-weight:300 900;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function lwt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark inline, so the countdown ring can sweep, the wren can hop and flick its tail, and the chirp can sound.
function lwt_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="14" fill="#17132E"/>'
        .'<circle cx="24" cy="24.5" r="17.5" fill="none" stroke="#3B3463" stroke-width="3"/>'
        .'<circle class="m-arc" cx="24" cy="24.5" r="17.5" fill="none" stroke="#FF6B4A" stroke-width="3" stroke-linecap="round" pathLength="100" stroke-dasharray="74 100" transform="rotate(-90 24 24.5)"/>'
        .'<g class="m-chirp" fill="none" stroke="#FFD3C7" stroke-width="1.6" stroke-linecap="round"><path d="M10.6 19.4a3.5 3.5 0 0 1 .2-3"/><path d="M8 20.2a6.5 6.5 0 0 1 .4-5.6"/></g>'
        .'<g class="m-wren"><path class="m-tail" d="M30.2 26.2 35.8 16.6c.6-1 2-.6 1.9.6l-2.6 11.6z" fill="#C9C0F5"/>'
        .'<path d="M15.2 27.3c0-2.3.8-4.2 2.1-5.4a4.6 4.6 0 0 1 6.9-1.8c.8-.1 1.5-.1 2.2 0 4.2.6 6.8 3.7 6.8 7.6 0 4.4-3.6 7.3-8.4 7.3-5.6 0-9.6-3.1-9.6-7.7z" fill="#FFFFFF"/>'
        .'<path d="M21.6 26.6c2.6-3.1 7.6-3.4 10.4-.6-2.7 2.8-7.6 3.1-10.4.6z" fill="#FF6B4A"/>'
        .'<path d="M15.6 22.6 12 23.7l3.7 1z" fill="#FFB199"/><circle cx="18.7" cy="22.9" r="1.1" fill="#17132E"/>'
        .'<path d="M22.8 34.8v3M26.6 34.6v3.2" stroke="#C9C0F5" stroke-width="1.5" stroke-linecap="round"/></g></svg>';
}
function lwt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Lapsewren home"><?=lwt_mark(34)?><span>lapsewren</span></a>
<?php }
function lwt_nonce($action){
    wp_nonce_field('lw_form','lw_nonce',false);
    echo '<input type="hidden" name="lw_action" value="'.esc_attr($action).'">';
}
function lwt_error($action){
    $e=lwt_ready()?lw_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.lwt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function lwt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'L',0,1).mb_substr($parts[1]??'',0,1));
}
function lwt_avatar($name,$size=30){
    $tones=['#5B3DF5','#0F9F6E','#E8553D','#0E7AA6','#C2410C','#9333EA','#B4235A'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(lwt_initials($name)).'</span>';
}

/* Which screen this request renders. */
function lwt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('lw_renew'))return $view='renew';
    if(get_query_var('lw_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function lwt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(LW_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
const LWT_INDUSTRIES=[
    'care'=>['Home care & clinics','heart-pulse','Caregiver CPR cards, nursing licenses, TB tests, driver\'s licenses for home visits, the agency license and malpractice cover.',['CPR and first aid','Nursing licenses','TB test results','Driver\'s licenses','Agency license','Malpractice insurance']],
    'trades'=>['Construction & trades','hard-hat','Contractor registrations, trade licenses, subcontractor insurance certificates, forklift and aerial lift cards, and bonds.',['Contractor registration','Electrician licenses','Subcontractor COIs','Forklift evaluations','Aerial lift cards','Surety bonds']],
    'fleet'=>['Logistics & fleets','truck','Vehicle registrations, DOT medical cards, CDLs, commercial auto policies, permits and equipment inspections.',['Vehicle registrations','DOT medical cards','CDLs','Commercial auto policy','Annual inspections','Fuel tax permits']],
    'food'=>['Restaurants & food','utensils','Health permits, food handler and manager cards, the liquor license, hood and fire suppression inspections.',['Health permit','Food handler cards','Liquor license','Hood cleaning','Fire suppression check','Sign permit']],
    'property'=>['Property & facilities','building-2','Elevator and boiler certificates, fire alarm and sprinkler inspections, leases, and vendors\' insurance.',['Elevator certificates','Boiler inspections','Sprinkler tests','Fire alarm tests','Leases','Vendor COIs']],
    'office'=>['Agencies & offices','briefcase','Professional licenses, work visas, the office lease, domains, SSL certificates and software contracts.',['CPA and bar licenses','Work visas','Office lease','Domains','SSL certificates','Software contracts']],
];
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const LWT_REVIEWS=[
    ['Alicia Moreno','Owner, Moreno Home Care','care','El Paso, TX','We have 38 caregivers and every one has a CPR card, a TB test and a driver\'s license on file. Lapsewren emails each caregiver 60 days ahead, and I only step in when someone doesn\'t upload.','Caregivers renew their own cards'],
    ['Derek Hollis','Operations manager, Hollis Mechanical','trades','Tulsa, OK','Our state license, the city permits and the subs\' insurance certificates used to live in my head. Now they live on one board, and the Monday email tells me what to chase that week.','The Monday email I actually read'],
    ['Nadia Farouk','Fleet coordinator, Lakeshore Courier','fleet','Milwaukee, WI','Twenty-two vans and thirty drivers means registrations, DOT medical cards and licenses all over the calendar. The timeline showed us two medical cards expiring the same week as our audit.','We saw the audit week coming'],
    ['Tom Becker','Owner, Becker\'s Smokehouse','food','Asheville, NC','Health permit, food handler cards, the hood inspection, the liquor license. I put them in on a Sunday night from my old spreadsheet and haven\'t missed one since.','Set up on a Sunday night'],
    ['Grace Whitman','Property manager, Whitman Residential','property','Richmond, VA','Elevator certificates, boiler inspections and fire alarm tests for nine buildings. Each building is a category, and each superintendent owns the documents for their building.','Nine buildings, nine owners'],
    ['Kenji Sato','Office manager, Sato & Lane CPAs','office','Sacramento, CA','We track licenses for 14 accountants, plus the office lease and our domain. The free plan covered us until we passed 25 documents.','Free until we passed 25'],
    ['Marisol Vega','Director, Bright Path Early Learning','care','Albuquerque, NM','The licensing inspector asks for staff CPR dates. I export the CSV the morning of the visit and hand it over. Ten minutes instead of a day of digging.','Inspection day takes ten minutes'],
    ['Owen Pritchard','Safety lead, Pritchard Steel Erectors','trades','Pittsburgh, PA','Forklift evaluations every three years, aerial lift cards, crane certifications. The holder link is the best part: the crew photographs the new card and it lands on their record.','The crew uploads their own cards'],
    ['Lucia Ferraro','Owner, Ferraro Movers','fleet','Providence, RI','Our insurance broker gets an automatic heads-up 90 days before each policy renews, so the quotes arrive before I have to ask for them.','The broker hears first'],
    ['Ray Dunham','General manager, Dunham\'s Grill & Tap','food','Boise, ID','Two locations, two sets of permits. Each renewal goes to the manager at that location with a due date, and I can see who has done theirs.','Each manager owns their permits'],
    ['Hannah Kowal','Facilities coordinator, Northgate Medical Offices','property','Grand Rapids, MI','A sprinkler inspection lapsed once and our insurer noticed before we did. That hasn\'t happened since.','The insurer won\'t notice first'],
    ['Priya Raman','Founder, Raman Studio','office','Austin, TX','Domains, SSL certificates, software contracts and two work visas on the team. It isn\'t just paperwork for trades businesses.','Not only for the trades'],
];
const LWT_FAQ=[
    ['Is there a free plan?','Yes. Free covers up to 25 documents, 2 teammates and 2 reminder rules, with email and in-app reminders, file attachments and renewal history. Every new workspace also gets a 14-day trial of Team, with no card needed.'],
    ['What kinds of documents can I track?','Anything with an expiry date. Lapsewren has 17 ready-made types with suggested reminder days, including business licenses, permits, insurance, professional licenses, CPR cards, forklift evaluations, DOT medical cards, driver\'s licenses, vehicle registrations, inspections, contracts, leases, domains and SSL certificates. Anything else goes under "Other".'],
    ['Who gets the reminders?','You decide with reminder rules. A rule picks the documents (all of them, one type or one category), the days to send (anywhere from 730 days before to the day itself) and who hears about it: the document\'s owner, your owners and admins, the holder, or extra emails such as your insurance broker. Every reminder also appears in the app\'s alerts.'],
    ['Do holders need an account?','No. On Team and Business you can send the holder (the employee, subcontractor or driver the document belongs to) a private link. They upload the renewed copy and its new expiry date, and someone on your team checks it and records the renewal.'],
    ['Can I import my spreadsheet?','Yes, on Team and Business. Save your sheet as CSV with at least a title column and an expiry column. Lapsewren also reads the type, category, holder, holder email, issue date, reference number and owner email if you have them, and accepts dates written as 2027-03-31 or 3/31/2027.'],
    ['What happens when a document is renewed?','You record the new expiry date and attach the new file. The old dates and file are kept in the document\'s version history, and the reminder schedule starts again from the new date.'],
    ['Who can see what?','There are four roles. Owners and admins see and manage everything. Managers add, edit and renew every document. Members see only the documents assigned to them, so a forklift operator or a caregiver can renew their own card without seeing anyone else\'s.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Free. Your documents and history stay.'],
];
// Category comparison. The Lapsewren column describes this template; the others describe a category, not a named product.
const LWT_COMPARE_COLS=['Spreadsheet','Calendar reminders','HR and document suites','Lapsewren'];
const LWT_COMPARE=[
    ['Every expiry date in one list, with a live countdown',['partial',false,'partial',true]],
    ['Reminders go out without anyone remembering to look',[false,true,true,true]],
    ['Reminders to the owner, the holder and your broker',[false,'partial','partial',true]],
    ['The holder uploads the renewed copy, no account needed',[false,false,'partial',true]],
    ['Each renewal assigned to a person with a due date',[false,false,true,true]],
    ['Old versions kept with their dates and files',['partial',false,true,true]],
    ['People see only the documents assigned to them',['partial',false,true,true]],
    ['People, vehicles, permits, insurance and contracts in one place',[true,true,'partial',true]],
    ['Set up in an afternoon from a CSV',[true,true,false,true]],
    ['Free for your first 25 documents',[true,true,false,true]],
];
const LWT_DOC_CHIPS=[
    ['Business license','landmark'],['Liability insurance','shield-check'],['CPR card','heart-pulse'],['Forklift evaluation','truck'],['DOT medical card','stethoscope'],['Vehicle registration','car'],
    ['Health permit','scroll-text'],['Work visa','id-card'],['Passport','plane'],['Fire inspection','flame'],['Office lease','file-signature'],['SSL certificate','globe'],
    ['Nursing license','award'],['Food handler card','utensils'],['Subcontractor COI','badge-check'],['Boiler certificate','gauge'],['Aerial lift card','hard-hat'],['Domain renewal','link'],
];

/* SEO */
function lwt_meta(){
    $view=lwt_view();
    $g=$view==='guide' && lwt_guide_key()?LW_GUIDES[lwt_guide_key()]:null;
    return match($view){
        'home'=>['Document expiry reminder software for small businesses','Lapsewren keeps every license, insurance policy, permit and certificate in one list, reminds the right people before each one expires and lets holders upload the renewal. Free for 25 documents.'],
        'pricing'=>['Pricing for document expiry reminder software','Lapsewren is free for up to 25 documents. Team is $29 a month and Business is $79 a month, or 20% less billed yearly. 14-day trial, no card needed.'],
        'compare'=>['Compare document expiry tracking tools','How Lapsewren compares with spreadsheets, calendar reminders and HR or document suites for tracking license, insurance and certificate expiry dates at a small business.'],
        'reviews'=>['Document expiry reminder software reviews','What home care agencies, contractors, fleets, restaurants, property managers and offices say about tracking expiry dates and renewals with Lapsewren.'],
        'demo'=>['Book a demo of Lapsewren','Pick a 25-minute slot and we\'ll import your documents and set up your first reminder rules with you.'],
        'guides'=>['Document expiry and renewal guides','A reminder schedule planner, a guide to tracking employee certifications with a free matrix, and spreadsheet formulas for an expiry tracker.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=lwt_view();
    if($v==='renew' && lwt_ready()){
        $doc=lw_renew_doc();
        return $doc?'Upload your renewed document | '.lw_name((int)lw_meta($doc,'org')):'Link turned off | Lapsewren';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Lapsewren | Document expiry reminders for small businesses';
    if($v==='page' || $v==='404')return $title;
    return lwt_meta()[0].' | Lapsewren';
});
add_action('wp_head',function(){
    $view=lwt_view();
    if(in_array($view,['app','renew','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=lwt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Lapsewren"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(lwt_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Lapsewren','url'=>home_url('/'),'logo'=>lwt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(LW_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>lw_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Lapsewren','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Document expiry tracking and reminders','operatingSystem'=>'Web','description'=>lwt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],LWT_FAQ)];
    if($view==='guide' && ($key=lwt_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>LW_GUIDES[$key]['title'],'description'=>LW_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>lw_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>LW_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Lapsewren product demo','provider'=>['@id'=>home_url('/#org')],'description'=>lwt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!lwt_ready())return;
    $view=lwt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && lw_org() && !lw_query('invite')){
        wp_safe_redirect(lw_app_url());
        exit;
    }
    if($view==='app' && $logged && !lw_org()){
        wp_safe_redirect(lw_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['lw-'.lwt_view()]));

/* Shared bits */
function lwt_alert_icon($kind){
    $map=['expiring'=>'alarm-clock','expired'=>'triangle-alert','upload'=>'cloud-upload','renewed'=>'badge-check','assigned'=>'user-check','overdue'=>'clock',
        'team'=>'user-plus','billing'=>'credit-card','import'=>'file-spreadsheet'];
    return '<span class="a-ico a-'.esc_attr($kind).'">'.lwt_icon($map[$kind]??'bell',17).'</span>';
}
function lwt_alert_link($a){
    $d=(int)lw_meta($a,'doc');
    if($d && get_post_type($d)==='lw_doc')return lw_app_url('doc',$d);
    return lw_meta($a,'kind')==='billing'?lw_app_url('billing'):lw_app_url('alerts');
}
// The status cell: a solid color block with the countdown, the way a work board shows status.
function lwt_status($doc,$compact=false){
    $st=lw_status($doc);
    $days=lw_days_until(lw_meta($doc,'expires'));
    $text=$st==='archived'?'Archived':lw_countdown($days);
    $out='<span class="pill st-'.esc_attr($st).'" title="'.esc_attr(LW_STATUS[$st]).'">'.esc_html($compact?LW_STATUS[$st]:$text).'</span>';
    if(lw_meta($doc,'state')==='renewing')$out.=' <span class="pill st-renewing">'.lwt_icon('refresh-cw',12).'Renewing</span>';
    return $out;
}
// Remaining validity as a ring: how much of the document's life is left.
function lwt_life_ring($doc,$size=120){
    $days=lw_days_until(lw_meta($doc,'expires'));
    $issued=lw_date((string)lw_meta($doc,'issued'));
    $exp=lw_date((string)lw_meta($doc,'expires'));
    $total=$issued && $exp?max(1,(int)$issued->diff($exp)->format('%a')):365;
    $pct=$days===null?0:max(0,min(100,(int)round($days/$total*100)));
    $st=lw_status($doc);
    $big=$days===null?'—':($days<0?abs($days):$days);
    $small=$days===null?'':($days<0?(abs($days)===1?'day ago':'days ago'):($days===1?'day left':'days left'));
    return '<span class="life st-'.esc_attr($st).'" style="--p:'.$pct.';--rs:'.(int)$size.'px" role="img" aria-label="'.esc_attr(lw_countdown($days)).'"><svg viewBox="0 0 44 44" aria-hidden="true"><circle class="r-track" cx="22" cy="22" r="18"/><circle class="r-fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b>'.esc_html((string)$big).'<small>'.esc_html($small).'</small></b></span>';
}
function lwt_ring($pct,$size=56,$label=''){
    $pct=max(0,min(100,(int)$pct));
    return '<span class="ring" style="--p:'.$pct.';--rs:'.(int)$size.'px" role="img" aria-label="'.esc_attr($label?:$pct.'%').'"><svg viewBox="0 0 44 44" aria-hidden="true"><circle class="r-track" cx="22" cy="22" r="18"/><circle class="r-fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b>'.$pct.'<small>%</small></b></span>';
}
function lwt_check($v){
    if($v===true)return '<span class="yes">'.lwt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.lwt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.lwt_icon('x',18,'No').'</span>';
}
function lwt_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function lwt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(LW_PLANS as $key=>$p):
        $featured=$key==='team';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-plan="<?=esc_attr($key)?>" data-reveal>
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag"><?=lwt_icon('sparkles',14)?>Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(lwt_price($p['price']))?>" data-year="<?=esc_attr(lwt_price($p['price_year']))?>">$<span><?=esc_html(lwt_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 25 documents</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=lwt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=lwt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(lw_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php lwt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(lw_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function lwt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
// Splits a headline into words so they can rise in one after another. Words wrapped in *stars* get the accent.
function lwt_words($text){
    $out=[];$i=0;$in=false;
    foreach(preg_split('/\s+/',$text) as $w){
        if(str_starts_with($w,'*'))$in=true;
        $em=$in;
        if(str_ends_with(rtrim($w,'.,?!'),'*'))$in=false;
        $clean=str_replace('*','',$w);
        $out[]='<span class="w"><span style="--i:'.$i++.'"'.($em?' class="em"':'').'>'.esc_html($clean).'</span></span>';
    }
    return implode(' ',$out);
}
function lwt_faq($items=LWT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details data-reveal<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=lwt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
// The help launcher, a small chat-style panel that answers the common questions without leaving the page.
function lwt_helper(){ ?>
<div class="helper" data-helper>
    <button class="helper-btn" type="button" aria-expanded="false" aria-controls="helper-panel" data-helper-toggle>
        <span class="hb-open"><?=lwt_mark(30)?></span><span class="hb-close"><?=lwt_icon('x',22)?></span><span class="sr">Questions? Ask Lapsewren</span>
    </button>
    <div class="helper-panel" id="helper-panel" role="dialog" aria-label="Questions about Lapsewren" hidden>
        <header><?=lwt_mark(36)?><div><b>Hi there</b><span>Questions about tracking expiry dates? Most answers are right here.</span></div></header>
        <label class="helper-search"><?=lwt_icon('search',17)?><span class="sr">Search answers</span><input type="search" placeholder="Search, for example &quot;import&quot;" data-helper-search></label>
        <div class="helper-list" data-helper-list>
            <?php foreach(LWT_FAQ as [$q,$a]):?>
            <details class="bubble-q"><summary><?=esc_html($q)?></summary><p><?=esc_html($a)?></p></details>
            <?php endforeach?>
            <p class="helper-none" hidden data-helper-none>Nothing matched. Book a call and ask us directly.</p>
        </div>
        <footer>
            <a class="btn primary small" href="<?=esc_url(lw_url('book-a-demo'))?>"><?=lwt_icon('calendar-check',16)?>Book a 25-minute demo</a>
            <a class="btn ghost small" href="<?=esc_url(lw_url('pricing'))?>">See pricing</a>
        </footer>
    </div>
</div>
<?php }
