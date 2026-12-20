<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function tt_asset($name){
    return get_template_directory_uri().'/assets/'.$name;
}
function tt_is_app(){
    return is_page(['app','login','signup','invite','book']);
}
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('tendlark',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('tendlark',tt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(tt_is_app())wp_enqueue_style('tendlark-app',tt_asset('app.css'),['tendlark'],filemtime($dir.'/assets/app.css'));
    if(is_page(['app','book'])){
        wp_enqueue_script('tendlark-app',tt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
        wp_localize_script('tendlark-app','TL',['nonce'=>wp_create_nonce('tendlark'),'url'=>tl_url('app')]);
    }
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    echo '<script>document.documentElement.classList.add("js")</script>';
    echo '<link rel="preload" href="'.esc_url(tt_asset('instrument-sans.woff2')).'" as="font" type="font/woff2" crossorigin>';
    echo '<link rel="icon" href="'.esc_url(tt_asset('mark.svg')).'" type="image/svg+xml">';
    echo '<meta name="theme-color" content="#0B5C55">';
},1);

/* ---------- Small view helpers ---------- */
function tt_icon($name,$size=20){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function tt_mark($size=36){
    return '<svg class="mark" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="12" fill="var(--mark-bg,#0B5C55)"/><path d="M4 9.5h32" stroke="#13A08A" stroke-width="1.6" stroke-linecap="round" opacity=".55"/><path class="mark-wing" d="M9.5 22 16.4 28.4 29.4 14.6" fill="none" stroke="#FFB13D" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.6 22 5.8 19.6M9.6 22l-3.1 3.2" stroke="#FFB13D" stroke-width="2.2" stroke-linecap="round"/><circle cx="30" cy="13.8" r="3.7" fill="#FFB13D"/><path d="m33.3 12.4 3.3 1.3-3.2 1.6z" fill="#FFB13D"/><circle cx="30.9" cy="13.1" r=".95" fill="var(--mark-bg,#0B5C55)"/></svg>';
}
function tt_brand($class='brand'){
    echo '<a class="'.esc_attr($class).'" href="'.esc_url(home_url('/')).'" aria-label="Tendlark home">'.tt_mark(34).'<span>tendlark</span></a>';
}
function tt_nonce($do=''){
    echo '<input type="hidden" name="tl_nonce" value="'.esc_attr(wp_create_nonce('tendlark')).'">';
    if($do)echo '<input type="hidden" name="tl_do" value="'.esc_attr($do).'">';
}
function tt_old($key,$default=''){
    return isset($_POST[$key])?esc_attr(sanitize_text_field(wp_unslash($_POST[$key]))):esc_attr($default);
}
function tt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'T',0,1).mb_substr($parts[1]??'',0,1));
}
function tt_avatar($uid,$size=32){
    $name=get_the_author_meta('display_name',$uid)?:'?';
    $c=tl_umeta($uid,'color','#13A08A');
    return '<span class="avatar" style="--c:'.esc_attr($c).';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html(tt_initials($name)).'</span>';
}
function tt_face($initials,$color,$size=32){
    return '<span class="avatar" style="--c:'.esc_attr($color).';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html($initials).'</span>';
}
function tt_stars($n){
    $n=(int)round($n);
    return '<span class="stars" role="img" aria-label="'.$n.' out of 5 stars">'.str_repeat(tt_icon('star',15),$n).'<span class="dim">'.str_repeat(tt_icon('star',15),5-$n).'</span></span>';
}
function tt_cta($label='Start your free trial',$class='btn btn-primary'){
    return '<a class="'.esc_attr($class).' magnetic" href="'.esc_url(tl_url('signup')).'"><span>'.esc_html($label).'</span>'.tt_icon('arrow-right',18).'</a>';
}
function tt_faq($items,$id='faq'){
    echo '<div class="faq" id="'.esc_attr($id).'">';
    foreach($items as $i=>[$q,$a])echo '<details class="faq-item reveal" style="--i:'.$i.'"><summary>'.esc_html($q).tt_icon('plus',20).'</summary><div><p>'.esc_html($a).'</p></div></details>';
    echo '</div>';
}

/* ---------- Content shared by several pages ---------- */
function tt_specialties(){
    return [
        'physiotherapy'=>['label'=>'Physiotherapy','icon'=>'bone','photo'=>'physio.webp','photo_alt'=>'A physiotherapist guides a patient through a resistance-band exercise',
            'h1'=>'Appointment scheduling software for physiotherapy clinics',
            'desc'=>'Online booking, practitioner calendars and reminders for physiotherapy clinics. Assessments, follow-ups and classes in one schedule. 14-day free trial.',
            'intro'=>'Physio clinics live on follow-ups. Tendlark keeps each physio\'s week visible, lets patients book their next treatment online, and fills the gaps cancellations leave.',
            'pains'=>[['Long assessments, short follow-ups','Set a 60-minute initial assessment and 30-minute follow-ups. The booking page only offers times that fit the full length.'],
                ['Treatment plans of six sessions','The front desk books the series in a minute from the patient\'s record, with each physio\'s real availability.'],
                ['Sports massage and Pilates on other rotas','Limit each service to the people who deliver it, so a massage can only land in a massage therapist\'s hours.']],
            'rules'=>['2 hours minimum notice for online bookings','15-minute buffer after assessments for notes','24-hour cancellation window']],
        'dental'=>['label'=>'Dental','icon'=>'smile','photo'=>'consult.webp','photo_alt'=>'A clinician talks with a patient in a consulting room',
            'h1'=>'Appointment scheduling software for dental practices',
            'desc'=>'Let patients book check-ups and cleans online, keep each chair\'s day organised and send reminders that cut no-shows. Built for small dental practices.',
            'intro'=>'Check-ups and cleans fill most of a dental day. Tendlark lets patients book them online, while emergencies and new-patient exams stay under the front desk\'s control.',
            'pains'=>[['Recall season floods the phones','Send patients your booking link with their recall letter. They choose a time and the calendar fills without a call.'],
                ['Emergencies need a held slot','Turn off online booking for the emergency service so only the front desk can place those appointments.'],
                ['Hygienists and dentists on different days','Each clinician sets their own hours inside the practice\'s opening times.']],
            'rules'=>['Online requests approved by the front desk','24-hour cancellation window','30-day booking horizon']],
        'chiropractic'=>['label'=>'Chiropractic','icon'=>'activity','photo'=>'frontdesk.webp','photo_alt'=>'Front desk staff at a therapy clinic',
            'h1'=>'Appointment scheduling software for chiropractic clinics',
            'desc'=>'Fast online booking for chiropractic adjustments, first visits and care plans. Short slots, busy days and a front desk that stays calm.',
            'intro'=>'Fifteen-minute adjustments make for a packed day. Tendlark\'s 15-minute grid fits them exactly, and the dashboard shows when the day is running full.',
            'pains'=>[['Short visits, lots of them','Fifteen-minute services slot together without gaps, and patients see every free time at once.'],
                ['First visits take longer','A 45-minute first visit only shows up where 45 minutes are free.'],
                ['Walk-ins and phone calls','The front desk books from the day calendar in two clicks, and the time disappears from the booking page at once.']],
            'rules'=>['1 hour minimum notice','No buffer between adjustments','12-hour cancellation window']],
        'counselling'=>['label'=>'Counselling and therapy','icon'=>'brain','photo'=>'consult.webp','photo_alt'=>'A clinician and a client in a counselling session',
            'h1'=>'Appointment scheduling software for counselling and therapy practices',
            'desc'=>'Calm, private online booking for counsellors and therapists. Free intro calls, regular sessions, reminders and a simple calendar for small practices.',
            'intro'=>'Clients should be able to book a session without explaining themselves to a receptionist. Tendlark asks only for what booking needs, and nothing clinical.',
            'pains'=>[['A free first call','Offer a 15-minute intro call at no charge, then regular 60-minute sessions.'],
                ['Time to reset between clients','A 15-minute buffer after every session keeps the room and your head clear.'],
                ['Privacy first','Booking asks for a name, email and phone. The note field tells clients not to include health details.']],
            'rules'=>['Approve new clients\' requests before they are confirmed','15-minute buffer','48-hour cancellation window']],
        'family-practice'=>['label'=>'Family practice','icon'=>'stethoscope','photo'=>'phone-call.webp','photo_alt'=>'A doctor speaks with a patient on the phone while taking notes',
            'h1'=>'Appointment scheduling software for family practices',
            'desc'=>'Online appointment booking for small family practices and GP clinics. Standard and long consultations, vaccinations and a front desk that sees every calendar.',
            'intro'=>'A small family practice needs the phones for patients who really need to call. Tendlark moves routine bookings online and leaves the front desk in charge of the rest.',
            'pains'=>[['Morning phone rush','Routine consultations and vaccinations can be booked online the night before.'],
                ['Long consultations','Offer a 30-minute long consultation that only appears where the time exists.'],
                ['Who saw what','The dashboard shows today\'s list per physician and who has checked in.']],
            'rules'=>['Same-day booking from 2 hours ahead','Online requests reviewed by the front desk','24-hour cancellation window']],
    ];
}
function tt_compare_topics(){
    $yes='yes';$no='no';$part='part';
    return [
        'paper-appointment-book'=>['title'=>'Tendlark vs a paper appointment book','short'=>'Paper appointment book','other'=>'Paper book','icon'=>'notebook-pen',
            'desc'=>'Moving a clinic from a paper appointment diary to online scheduling: what changes, what stays the same, and when paper is still fine.',
            'intro'=>'A paper diary is fast to write in and never crashes. It also can\'t take a booking at 10pm, remind anyone, or be in two rooms at once.',
            'rows'=>[['Patients book online at any hour',$yes,$no],['Reminders sent automatically',$yes,$no],['Two people can see the calendar at once',$yes,$no],['Double bookings prevented',$yes,$part],['Works during a power or internet cut',$part,$yes],['Reports on no-shows and busy days',$yes,$no],['Set-up cost',$yes,$yes]],
            'fine'=>'Paper still works for a solo practitioner with a handful of regulars who always call.',
            'switch'=>['Enter the next four weeks of appointments into Tendlark.','Share your booking link on your website and voicemail message.','Keep the paper book for one week as a backup, then retire it.']],
        'spreadsheet-scheduling'=>['title'=>'Tendlark vs a shared spreadsheet','short'=>'Shared spreadsheet','other'=>'Spreadsheet','icon'=>'file-spreadsheet',
            'desc'=>'Clinic scheduling on a shared spreadsheet compared with purpose-built appointment software: locking, reminders, permissions and online booking.',
            'intro'=>'A shared spreadsheet is free and flexible, until two people edit the same cell, or a patient\'s phone number sits in a file the whole team can download.',
            'rows'=>[['Patients book online',$yes,$no],['A time can only be booked once',$yes,$no],['Each person sees only what their role allows',$yes,$part],['Reminders and confirmations',$yes,$no],['Free to start',$part,$yes],['Custom columns and formulas',$no,$yes],['Export to CSV',$yes,$yes]],
            'fine'=>'A spreadsheet is fine for planning rotas. It struggles as the place where patients\' appointments live.',
            'switch'=>['Export the next month from your sheet.','Add your services and team in Tendlark, then book the appointments in.','Point patients to your booking link and lock the old sheet.']],
        'practice-management-suite'=>['title'=>'Tendlark vs an all-in-one practice management suite','short'=>'All-in-one practice suite','other'=>'Practice suite','icon'=>'layers',
            'desc'=>'Scheduling-first software compared with full practice management systems for small clinics: scope, set-up time, price and when you need the bigger tool.',
            'intro'=>'Full practice management suites handle clinical notes, claims and billing patients. Tendlark only does scheduling, and tries to do it very well.',
            'rows'=>[['Online booking and reminders',$yes,$yes],['Set up in an afternoon',$yes,$part],['Clinical notes and charting',$no,$yes],['Insurance claims and patient invoicing',$no,$yes],['Simple per-clinic pricing',$yes,$part],['Role permissions',$yes,$yes],['Training needed for the front desk',$yes,$part]],
            'fine'=>'If you need clinical records and claims in one place, a full suite is the right call. Many clinics start with Tendlark and add notes software alongside.',
            'switch'=>['Decide whether scheduling is your bottleneck, or records are.','Trial Tendlark for scheduling alone for 14 days.','Keep clinical notes in the system you already use.']],
        'phone-only-booking'=>['title'=>'Online booking vs phone-only booking','short'=>'Phone-only booking','other'=>'Phone only','icon'=>'phone',
            'desc'=>'Should your clinic take bookings online, or keep them on the phone? A fair comparison of the two, and how to run both at once.',
            'intro'=>'The phone is personal and flexible. It is also only open when someone can answer, and every call takes the front desk away from the patient in front of them.',
            'rows'=>[['Bookings outside opening hours',$yes,$no],['Patient chooses from every free time',$yes,$part],['Front desk free for patients in the room',$yes,$no],['Good for complex or urgent cases',$part,$yes],['Confirmation in writing',$yes,$part],['No extra software',$no,$yes]],
            'fine'=>'Keep the phone for urgent cases and people who prefer it. Online booking takes the routine ones.',
            'switch'=>['Turn on online booking for routine services only.','Keep urgent services staff-only.','Add the booking link to your voicemail greeting.']],
    ];
}
function tt_home_faq(){
    return [
        ['What is Tendlark?','Tendlark is appointment scheduling software for small and mid-sized clinics. It gives your clinic an online booking page, a shared calendar for every practitioner, reminders, alerts and role-based logins for your team.'],
        ['Who is it for?','Clinics with one to fifteen practitioners: physiotherapy, dental, chiropractic, counselling, family practice and similar. If your front desk juggles a diary, a phone and a spreadsheet, it\'s for you.'],
        ['Do patients need an account to book?','No. Patients choose a service, a time and enter their name, email and phone. They get a confirmation email with a link to cancel.'],
        ['Can two people book the same time?','No. Every practitioner\'s time is reserved in 15-minute blocks the moment a booking is saved, so a second booking for the same time is refused, even if both are sent in the same second.'],
        ['Does Tendlark store clinical notes?','No. Tendlark is for scheduling. Booking notes are for logistics only, and the booking form asks patients not to include health details.'],
        ['What happens after the free trial?','Choose a plan in Billing. If you don\'t, your team can still log in and see the calendar, but the online booking page pauses until a plan is active.'],
    ];
}
function tt_pricing_faq(){
    return [
        ['Is there a free trial?','Yes. Every new clinic gets 14 days of the Clinic plan with no card needed.'],
        ['What counts as a practitioner seat?','Anyone who takes appointments has a calendar and uses a seat. Front-desk staff and admins who don\'t see patients use a staff login instead.'],
        ['Can I change plans later?','Yes, at any time from Billing. Upgrades apply straight away. You can\'t drop to a plan with fewer seats than the practitioners you have.'],
        ['How does yearly billing work?','Pay for ten months and get twelve. That\'s two months free on any plan.'],
        ['What happens if we go over 200 appointments on Starter?','New bookings that month are paused until you upgrade or the month ends. You get an alert at 80% so it\'s never a surprise.'],
        ['Do you charge patients a booking fee?','No. Patients never pay Tendlark anything.'],
    ];
}
function tt_features_faq(){
    return [
        ['How do patients find my booking page?','Each clinic gets a page at /book/your-clinic/. Link to it from your website, Google Business Profile, emails and voicemail greeting.'],
        ['Can I approve bookings before they are confirmed?','Yes, on the Clinic and Group plans. Online bookings arrive as requests and the front desk confirms them with one click.'],
        ['How far ahead can patients book?','You choose: from 7 to 90 days ahead, with a minimum notice from none to two days.'],
        ['Can patients cancel online?','Yes, from the link in their confirmation, up to the cancellation window you set. After that they are asked to call.'],
        ['Do reminders go out automatically?','Yes. Patients with a confirmed appointment get an email reminder about 24 hours before.'],
    ];
}

/* ---------- Search: titles, descriptions, canonicals and structured data ---------- */
function tt_topic(){
    return sanitize_title(get_query_var('tl_topic'));
}
function tt_booking_ws(){
    static $ws=false;
    if($ws===false)$ws=get_query_var('tl_clinic')?tl_ws_by_slug(get_query_var('tl_clinic')):null;
    return $ws;
}
add_action('template_redirect',function(){
    global $wp_query;
    if(!defined('TL_VERSION'))return;
    $topic=tt_topic();
    $bad=(is_page('compare')&&$topic&&!isset(tt_compare_topics()[$topic]))||(is_page('clinics')&&$topic&&!isset(tt_specialties()[$topic]))||(is_page('book')&&get_query_var('tl_clinic')&&!tt_booking_ws());
    if($bad){$wp_query->set_404();status_header(404);nocache_headers();return;}
    if(is_page('app')&&!is_user_logged_in()){wp_safe_redirect(tl_url('login'));exit;}
    if(is_page(['login','signup'])&&tl_ws()&&($_SERVER['REQUEST_METHOD']??'')!=='POST'){wp_safe_redirect(tl_app_url());exit;}
    if(is_page('book')&&!get_query_var('tl_clinic')){
        $sample=get_option('tl_sample_ids');
        if(!empty($sample['ws'][0])&&($ws=get_post($sample['ws'][0]))){wp_safe_redirect(tl_url('book/'.$ws->post_name));exit;}
    }
},20);
function tt_meta(){
    $topic=tt_topic();
    $site='Tendlark';
    if(is_front_page())return ['Appointment Scheduling Software for Clinics | Tendlark','Online booking, shared calendars, reminders and role-based logins for small and mid-sized clinics. Replace the phone-and-diary routine. 14-day free trial, no card.'];
    if(is_page('features'))return ['Online Booking Software for Clinics: Features | Tendlark','A booking page for your clinic, real-time availability per practitioner, approval rules, reminders, alerts and a dashboard. See how Tendlark\'s booking works.'];
    if(is_page('pricing'))return ['Pricing: Clinic Scheduling Software from $29/month | Tendlark','Starter, Clinic and Group plans for clinic appointment scheduling. Per-clinic pricing, two months free yearly, 14-day free trial with no card.'];
    if(is_page('reviews'))return ['Tendlark Reviews from Clinics | Tendlark','What clinic owners, practice managers and front desks say about scheduling with Tendlark.'];
    if(is_page('compare')){
        if($topic&&($t=tt_compare_topics()[$topic]??null))return [$t['title'].' | '.$site,$t['desc']];
        return ['Compare Clinic Scheduling Options | Tendlark','Tendlark compared with paper diaries, shared spreadsheets, phone-only booking and full practice management suites. Fair comparisons for small clinics.'];
    }
    if(is_page('clinics')){
        if($topic&&($s=tt_specialties()[$topic]??null))return [$s['h1'].' | '.$site,$s['desc']];
        return ['Scheduling Software by Clinic Type | Tendlark','Appointment scheduling set up for physiotherapy, dental, chiropractic, counselling and family practices.'];
    }
    if(is_page('book')&&($ws=tt_booking_ws()))return ['Book an appointment with '.$ws->post_title,'Book online with '.$ws->post_title.'. Choose a service and a time that suits you.'];
    if(is_page('signup'))return ['Start your free trial | Tendlark','Create your clinic\'s Tendlark workspace. 14 days free, no card needed.'];
    if(is_page('login'))return ['Log in | Tendlark',''];
    if(is_page('invite'))return ['Join your clinic on Tendlark',''];
    if(is_page('app'))return ['Workspace | Tendlark',''];
    if(is_404())return ['Page not found | Tendlark',''];
    return ['',get_bloginfo('description')];
}
add_filter('pre_get_document_title',fn($t)=>defined('TL_VERSION')&&($m=tt_meta()[0])?$m:$t);
function tt_noindex(){
    if(is_404()||is_page(['app','login','signup','invite'])||is_search())return true;
    if(is_page('book')){$ws=tt_booking_ws();return !$ws||tl_is_sample($ws)||!tl_booking_open($ws);}
    return false;
}
function tt_canonical(){
    if(is_front_page())return home_url('/');
    $topic=tt_topic();
    if(is_page(['compare','clinics'])&&$topic)return tl_url(get_post_field('post_name',get_queried_object_id()).'/'.$topic);
    if(is_page('book')&&($ws=tt_booking_ws()))return tl_url('book/'.$ws->post_name);
    if(is_page())return get_permalink();
    return '';
}
remove_action('wp_head','rel_canonical');
add_filter('wp_robots',function($r){
    if(tt_noindex()){unset($r['max-image-preview']);$r['noindex']=true;$r['nofollow']=true;}
    return $r;
});
add_action('wp_head',function(){
    if(!defined('TL_VERSION'))return;
    [$title,$desc]=tt_meta();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    if(!tt_noindex()&&($c=tt_canonical()))echo '<link rel="canonical" href="'.esc_url($c).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Tendlark"><meta property="og:title" content="'.esc_attr($title?:wp_get_document_title()).'">';
    if($desc)echo '<meta property="og:description" content="'.esc_attr($desc).'">';
    if($c=tt_canonical())echo '<meta property="og:url" content="'.esc_url($c).'">';
    echo '<meta property="og:image" content="'.esc_url(get_template_directory_uri().'/screenshot.png').'"><meta name="twitter:card" content="summary_large_image">'."\n";
    tt_schema();
},2);
function tt_software_schema(){
    [$score,$count]=tl_review_summary(false); // Sample reviews never count.
    $prices=array_map(fn($p)=>$p['month'],TL_PLANS);
    $s=['@type'=>'SoftwareApplication','name'=>'Tendlark','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Appointment scheduling','operatingSystem'=>'Web browser',
        'description'=>'Appointment scheduling software for clinics: online booking, shared calendars, reminders, alerts and role-based access.','url'=>home_url('/'),
        'offers'=>['@type'=>'AggregateOffer','priceCurrency'=>'USD','lowPrice'=>min($prices),'highPrice'=>max($prices),'offerCount'=>count($prices)]];
    if($count)$s['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$score,'reviewCount'=>$count,'bestRating'=>5,'worstRating'=>1];
    return $s;
}
function tt_schema(){
    $graph=[];
    $org=['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Tendlark','url'=>home_url('/'),'logo'=>tt_asset('mark.svg')];
    $faq=fn($items)=>['@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]],$items)];
    $crumbs=function($trail){$out=[];foreach($trail as $i=>[$n,$u])$out[]=['@type'=>'ListItem','position'=>$i+1,'name'=>$n,'item'=>$u];return ['@type'=>'BreadcrumbList','itemListElement'=>$out];};
    $topic=tt_topic();
    if(is_front_page()){
        $graph[]=$org;
        $graph[]=['@type'=>'WebSite','@id'=>home_url('/#site'),'name'=>'Tendlark','url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')]];
        $graph[]=tt_software_schema();
        $graph[]=$faq(tt_home_faq());
    }elseif(is_page('pricing')){
        $s=tt_software_schema();
        $s['offers']=array_values(array_map(fn($k,$p)=>['@type'=>'Offer','name'=>$p['label'],'price'=>$p['month'],'priceCurrency'=>'USD','priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>$p['month'],'priceCurrency'=>'USD','unitCode'=>'MON'],'url'=>tl_url('pricing')],array_keys(TL_PLANS),TL_PLANS));
        $graph[]=$s;$graph[]=$faq(tt_pricing_faq());
    }elseif(is_page('features')){
        $graph[]=$faq(tt_features_faq());
    }elseif(is_page('reviews')){
        $s=tt_software_schema();
        $real=tl_reviews(false);
        if($real)$s['review']=array_map(fn($r)=>['@type'=>'Review','author'=>['@type'=>'Person','name'=>$r->post_title],'reviewRating'=>['@type'=>'Rating','ratingValue'=>(int)tl_meta($r,'stars'),'bestRating'=>5],'reviewBody'=>$r->post_content,'datePublished'=>get_the_date('c',$r)],array_slice($real,0,20));
        $graph[]=$s;
    }elseif(is_page('compare')&&$topic&&($t=tt_compare_topics()[$topic]??null)){
        $graph[]=$crumbs([['Home',home_url('/')],['Compare',tl_url('compare')],[$t['short'],tt_canonical()]]);
    }elseif(is_page('clinics')&&$topic&&($sp=tt_specialties()[$topic]??null)){
        $graph[]=$crumbs([['Home',home_url('/')],['Clinics',tl_url('clinics')],[$sp['label'],tt_canonical()]]);
    }
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'."\n";
}
// Topic pages and real clinics' open booking pages go in the sitemap. Sample clinics never do.
add_action('init',function(){
    if(!defined('TL_VERSION')||!function_exists('wp_register_sitemap_provider'))return;
    wp_register_sitemap_provider('tendlark',new class extends WP_Sitemaps_Provider{
        public function __construct(){$this->name='tendlark';$this->object_type='tendlark';}
        public function get_url_list($page_num,$subtype=''){
            $urls=[];
            foreach(array_keys(tt_compare_topics()) as $t)$urls[]=['loc'=>tl_url('compare/'.$t)];
            foreach(array_keys(tt_specialties()) as $t)$urls[]=['loc'=>tl_url('clinics/'.$t)];
            foreach(get_posts(['post_type'=>'tl_workspace','post_status'=>'publish','numberposts'=>500]) as $ws)if(!tl_is_sample($ws)&&tl_booking_open($ws))$urls[]=['loc'=>tl_url('book/'.$ws->post_name)];
            return $urls;
        }
        public function get_max_num_pages($subtype=''){return 1;}
    });
});

/* ---------- Workspace view helpers ---------- */
function tt_status($s){
    return '<em class="st st-'.esc_attr($s).'">'.esc_html(TL_STATUSES[$s]??$s).'</em>';
}
// Buttons for the next steps an appointment can take, each a small form.
function tt_appt_actions($a,$compact=false){
    $v=tl_appt_view($a);
    $uid=get_current_user_id();
    if(!tl_can('manage_appointments') && !($v['staff']===$uid && tl_can('update_own')))return;
    $labels=['confirmed'=>['Confirm','check'],'checked_in'=>['Check in','user-check'],'completed'=>['Complete','circle-check'],'no_show'=>['No-show','user-x'],'cancelled'=>['Cancel','x']];
    echo '<div class="acts">';
    foreach(TL_FLOW[$v['status']]??[] as $to){
        [$l,$ic]=$labels[$to];
        echo '<form method="post"'.($to==='cancelled'?' data-confirm="Cancel this appointment? The patient will be emailed."':'').'>';
        tt_nonce('appt_status');
        echo '<input type="hidden" name="appt" value="'.(int)$a->ID.'"><input type="hidden" name="to" value="'.esc_attr($to).'">';
        echo '<button class="act act-'.esc_attr($to).'" title="'.esc_attr($l).'">'.tt_icon($ic,15).($compact?'<span class="sr">'.esc_html($l).'</span>':'<span>'.esc_html($l).'</span>').'</button></form>';
    }
    echo '</div>';
}
function tt_meter($used,$total,$label){
    $pct=$total?min(100,round($used/$total*100)):0;
    echo '<div class="meter-row"><p><span>'.esc_html($label).'</span><b>'.esc_html($used.($total?' of '.$total:'')).'</b></p><span class="ubar'.($pct>=80?' hot':'').'"><i style="--w:'.($total?$pct:12).'%"></i></span></div>';
}
function tt_hours_editor($hours,$limit=null){
    $days=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',0=>'Sunday'];
    $fmt=fn($m)=>sprintf('%02d:%02d',intdiv($m,60),$m%60);
    echo '<div class="hours">';
    foreach($days as $d=>$label){
        $h=$hours[$d]??null;
        $lim=$limit?($limit[$d]??null):null;
        echo '<div class="hours-row'.($h?'':' off').'"><label class="switch"><input type="checkbox" name="h['.$d.'][on]" value="1" '.checked((bool)$h,true,false).' data-day-toggle><i></i><span>'.esc_html($label).'</span></label>';
        echo '<input type="time" step="900" name="h['.$d.'][from]" value="'.esc_attr($fmt($h[0]??540)).'" aria-label="'.esc_attr($label).' from"><span class="dash">to</span><input type="time" step="900" name="h['.$d.'][to]" value="'.esc_attr($fmt($h[1]??1020)).'" aria-label="'.esc_attr($label).' to">';
        if($limit!==null)echo '<small class="muted">'.($lim?'Clinic open '.esc_html(tl_minutes_label($lim[0]).' to '.tl_minutes_label($lim[1])):'Clinic closed').'</small>';
        echo '</div>';
    }
    echo '</div>';
}
