<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function rft_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function rft_ready(){ return function_exists('rf_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('replyfern',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('replyfern',rft_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(rft_view()==='app')wp_enqueue_script('replyfern-app',rft_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion only hides content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(rft_asset('atkinson-400.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="preload" href="'.esc_url(rft_asset('bricolage.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(rft_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#1D1A33">'."\n";
    echo '<style>@font-face{font-family:"Bricolage Grotesque";src:url('.esc_url(rft_asset('bricolage.woff2')).') format("woff2");font-weight:200 800;font-stretch:75% 100%;font-display:swap}'
        .'@font-face{font-family:"Atkinson Hyperlegible";src:url('.esc_url(rft_asset('atkinson-400.woff2')).') format("woff2");font-weight:400;font-display:swap}'
        .'@font-face{font-family:"Atkinson Hyperlegible";src:url('.esc_url(rft_asset('atkinson-700.woff2')).') format("woff2");font-weight:700;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function rft_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark: a chat bubble holding a fern frond that grows up and to the right, the way a reply goes out.
function rft_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#1D1A33"/>'
        .'<path d="M12 9.5h24a5 5 0 0 1 5 5v14a5 5 0 0 1-5 5H20.5l-7.2 5.6c-.7.5-1.6 0-1.6-.8v-4.8A5 5 0 0 1 7 28.5v-14a5 5 0 0 1 5-5z" fill="#FBFAFF"/>'
        .'<g class="m-frond" fill="none" stroke="#1F8F5F" stroke-linecap="round"><path d="M15.5 29.5C21 25.3 27 20.2 33.5 14.2" stroke-width="2.2"/>'
        .'<path d="M20.3 25.6v-5M20.3 25.6l4.8 1.1M23.7 22.8v-4.3M23.7 22.8l4.2 1M27.1 19.9v-3.5M27.1 19.9l3.4.8M30 17.4v-2.5M30 17.4l2.4.6" stroke-width="2.4"/></g></svg>';
}
function rft_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Replyfern home"><?=rft_mark(34)?><span>Replyfern</span></a>
<?php }
function rft_nonce($action){
    wp_nonce_field('rf_form','rf_nonce',false);
    echo '<input type="hidden" name="rf_action" value="'.esc_attr($action).'">';
}
function rft_error($action){
    $e=rft_ready()?rf_error($action):'';
    if($e){$GLOBALS['rft_error_shown']=true;echo '<p class="form-error" role="alert">'.rft_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';}
}
function rft_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    $i=mb_strtoupper(mb_substr($parts[0]??'',0,1).mb_substr($parts[1]??'',0,1));
    return $i!==''?$i:'#';
}
function rft_avatar($name,$size=30,$class=''){
    $tones=['#5B3FD6','#1F8F5F','#C98212','#D2453A','#2B78C5','#9A3E8E','#56607A'];
    return '<span class="avatar '.esc_attr($class).'" style="--tone:'.$tones[abs(crc32($name))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(rft_initials($name)).'</span>';
}

/* Which screen this request renders. */
function rft_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('rf_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function rft_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(RF_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
const RFT_INDUSTRIES=[
    'salon'=>['Salons and spas','scissors','Bookings, changes and "are you open Sunday?" all arrive on WhatsApp. Bookings go to the front desk, aftercare questions to the stylist, and reminders go out as templates.',['Bookings','Reschedules','Aftercare','Gift cards']],
    'clinic'=>['Clinics and dental','stethoscope','Appointment requests, directions and "is this normal after a filling?" get to the right person, with a note for the clinician and nothing lost on a receptionist\'s phone.',['Appointments','Reminders','Directions','Follow-ups']],
    'retail'=>['Shops and online stores','shopping-bag','Stock questions, order status and returns, with the order number in a quick reply and a template to say the parcel has shipped after the window closes.',['Stock','Order status','Returns','Click and collect']],
    'food'=>['Restaurants and cafés','utensils','Table bookings, large groups, allergies and catering orders answered by whoever is on shift, with the away reply telling late-night messages when you open.',['Tables','Groups','Allergies','Catering']],
    'travel'=>['Tours and travel','map','Guests message from the road. Questions route to the right desk, the team sees every reply, and pickup reminders go out the day before as templates.',['Pickups','Itineraries','Changes','Reviews']],
    'home'=>['Home services','wrench','Quotes, photos of the problem and "when will the technician arrive?" land in one inbox the office and the van both see, assigned to whoever has the job.',['Quotes','Scheduling','On the way','Invoices']],
];
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const RFT_REVIEWS=[
    ['Nadia Brooks','Owner, Marigold Lane Salon & Spa','salon','Austin, TX','The salon phone used to sit at the front desk and whoever picked it up answered. Now bookings go to Leah and Sam, aftercare questions go to the stylist, and I can see nobody waits more than ten minutes.','Nobody waits more than ten minutes'],
    ['Dr. Aaron Feld','Practice manager, Brookside Dental','clinic','Madison, WI','Patients message us more than they call now. The countdown on each chat means we answer post-treatment questions the same day, and the reminders go out as a template the night before.','Answered the same day'],
    ['Carmen Ibarra','Founder, Tierra Ceramics','retail','Santa Fe, NM','Half our online orders start with a WhatsApp question. Quick replies with the order number filled in saved my two part-timers about an hour a day.','An hour a day back'],
    ['Joel Mensah','Manager, Harbor Street Kitchen','food','Baltimore, MD','Group bookings used to live in the chef\'s personal WhatsApp. Now they land in the Bookings inbox, and the away reply tells people at midnight that we\'ll answer at ten.','Bookings out of the chef\'s phone'],
    ['Lucía Ferreira','Operations, Sendero Tours','travel','San Diego, CA','Guests message from the trail with no signal for hours. The window ring tells our team when we can still reply freely and when we need the pickup template.','We know when we can still reply'],
    ['Mike Donnelly','Owner, Donnelly Plumbing & Heat','home','Providence, RI','Customers send photos of the leak on WhatsApp. The office assigns it to the tech on the job, he adds a note from the van, and the customer gets one answer, not three.','One answer, not three'],
    ['Sophie Laurent','Spa director, The Linden Rooms','salon','Charleston, SC','The ratings after each chat surprised us. Most were fives, and the two low ones told us exactly which treatment description confused people.','The low ratings told us what to fix'],
    ['Ravi Menon','Owner, Menon Family Pharmacy','clinic','Edison, NJ','Prescription-ready messages are a template, and questions go to whichever pharmacist is on. The Viewer role lets our accountant see the reports without touching a chat.','Our accountant sees reports, not chats'],
    ['Grace Oyelaran','Co-founder, Plume Kids Clothing','retail','Columbus, OH','We tried a big helpdesk built around email. Replyfern is built around WhatsApp, so the 24-hour window and templates just work the way WhatsApp works.','It works the way WhatsApp works'],
    ['Daniel Kim','Owner, Bao & Broth','food','Seattle, WA','Starter was enough for our first year: one number, three of us, and notes so the morning shift knows what the night shift promised.','Starter was enough for a year'],
    ['Amara Lewis','Guest experience, Bluff Point Kayak Co.','travel','Portland, ME','Two numbers, one for each launch site, and both land in the same inbox. Automatic assignment keeps it fair between the four of us.','Fair between the four of us'],
    ['Pete Alvarez','Office manager, Alvarez Landscaping','home','Tucson, AZ','I set the first-response target to 30 minutes. When a quote request sits too long I get an alert, and so does whoever it\'s assigned to.','An alert before a quote goes cold'],
];
const RFT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for 3 teammates and 1 WhatsApp number, with assignment, internal notes, 15 quick replies and 3 templates. New workspaces also get a 14-day trial of Growth, with no card needed.'],
    ['Do I need the WhatsApp Business Platform?','To send and receive real messages, you connect a number on the WhatsApp Business Platform, through a WhatsApp provider or your own connection. Until you do, Replyfern runs in test mode: a simulator plays the customer so you can set up inboxes, quick replies and templates and train the team first.'],
    ['What is the 24-hour window?','WhatsApp lets a business send any reply within 24 hours of the customer\'s last message. After that, you can only send a template WhatsApp has approved, until the customer writes again. Replyfern shows the time left on every conversation and switches the reply box to templates when it closes.'],
    ['Can several people answer the same number?','Yes. Everyone on the team works from the same inbox. Each conversation is assigned to one person so two people never answer the same customer, and anyone can leave an internal note the customer never sees.'],
    ['Who can see and change what?','There are four roles. Owners run the plan and the numbers, supervisors assign work and manage replies and templates, agents answer customers, and viewers read conversations and reports without messaging anyone. A workspace can also limit agents to their own conversations.'],
    ['Does Replyfern charge per message?','No. Plans are a flat price per workspace. Any charges for WhatsApp messages themselves, usually for templates, come from Meta or your WhatsApp provider and aren\'t included.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Starter. Your conversations and contacts stay.'],
];
// Category comparison. The Replyfern column describes this template; the others describe a category, not a named product.
const RFT_COMPARE_COLS=['One shared phone with the WhatsApp Business app','Email-first helpdesks','Website chat widget tools','Replyfern'];
const RFT_COMPARE=[
    ['Several people answer one number at the same time',['partial',true,'partial',true]],
    ['Each conversation assigned to one person',[false,true,true,true]],
    ['Internal notes and @mentions beside the chat',[false,true,'partial',true]],
    ['Time left in the 24-hour window on every chat',[false,false,'partial',true]],
    ['Approved templates once the window has closed',[false,'partial','partial',true]],
    ['Quick replies with the customer\'s name filled in',['partial',true,true,true]],
    ['First-response targets with alerts',[false,true,'partial',true]],
    ['A rating after each conversation',[false,true,'partial',true]],
    ['Built around WhatsApp rather than email',[true,false,'partial',true]],
    ['Free for small teams',[true,'partial','partial',true]],
];

/* SEO */
function rft_meta(){
    $view=rft_view();
    $g=$view==='guide' && rft_guide_key()?RF_GUIDES[rft_guide_key()]:null;
    return match($view){
        'home'=>['WhatsApp-first customer support inbox','Replyfern is the shared WhatsApp inbox for small teams: assign every message, reply inside the 24-hour window, send approved templates after it, and see how fast you answer. Free for 3 teammates.'],
        'pricing'=>['Pricing for a shared WhatsApp support inbox','Replyfern is free for 3 teammates and 1 WhatsApp number. Growth is $39 a month and Scale is $99 a month for the workspace, or 20% less billed yearly. 14-day trial, no card needed.'],
        'compare'=>['Compare WhatsApp customer support tools','How Replyfern compares with sharing one phone on the WhatsApp Business app, email-first helpdesks and website chat widget tools for answering customers on WhatsApp.'],
        'reviews'=>['WhatsApp support inbox reviews','What salons, clinics, shops, restaurants, tour operators and home service businesses say about answering their WhatsApp messages with Replyfern.'],
        'demo'=>['Book a demo of the Replyfern WhatsApp inbox','Pick a 20-minute slot. Bring a few real questions your customers send on WhatsApp and we\'ll set up the inboxes and quick replies for them with you.'],
        'guides'=>['WhatsApp customer support guides','Free guides with tools: a 24-hour window calculator, a quick reply builder and a support staffing planner.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=rft_view();
    if($v==='app')return $title;
    if($v==='home')return 'Replyfern | WhatsApp-first customer support inbox';
    if($v==='page' || $v==='404')return $title;
    return rft_meta()[0].' | Replyfern';
});
add_action('wp_head',function(){
    $view=rft_view();
    if(in_array($view,['app','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=rft_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Replyfern"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(rft_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Replyfern','url'=>home_url('/'),'logo'=>rft_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(RF_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>rf_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Replyfern','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Shared WhatsApp inbox for customer support','operatingSystem'=>'Web','description'=>rft_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],RFT_FAQ)];
    if($view==='guide' && ($key=rft_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>RF_GUIDES[$key]['title'],'description'=>RF_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>rf_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>RF_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Replyfern product demo','provider'=>['@id'=>home_url('/#org')],'description'=>rft_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: teammates land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!rft_ready())return;
    $view=rft_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && rf_org() && !rf_query('invite')){
        wp_safe_redirect(rf_app_url());
        exit;
    }
    if($view==='app' && $logged && !rf_org()){
        wp_safe_redirect(rf_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['rf-'.rft_view()]));

/* Shared bits */
function rft_alert_icon($kind){
    $map=['new'=>'message-circle-more','assigned'=>'user-round-plus','customer'=>'message-circle-reply','mention'=>'at-sign','sla'=>'clock-alert','window'=>'timer',
        'csat'=>'star','template'=>'file-badge','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico a-'.esc_attr($kind).'">'.rft_icon($map[$kind]??'bell',17).'</span>';
}
function rft_alert_link($a){
    $c=(int)rf_meta($a,'conv');
    if($c && get_post_type($c)==='rf_conv')return rf_app_url('c',$c);
    $k=rf_meta($a,'kind');
    if($k==='template')return rf_app_url('replies',0,['tab'=>'templates']);
    if($k==='team')return rf_app_url('team');
    return $k==='billing'?rf_app_url('billing'):rf_app_url('alerts');
}
function rft_status($conv){
    $st=rf_status($conv);
    return '<span class="chip st-'.esc_attr($st).'">'.esc_html(RF_STATUSES[$st]).'</span>';
}
function rft_inbox($org,$name,$label=true){
    return '<span class="ib" style="--ib:'.esc_attr(rf_inbox_color($org,$name)).'">'.($label?esc_html($name):'').'</span>';
}
// The reply window as a ring that empties over 24 hours.
function rft_ring($left,$size=34,$label=true){
    $frac=max(0,min(1,$left/(RF_WINDOW_HOURS*HOUR_IN_SECONDS)));
    $cls=$left<=0?'closed':($left<=RF_WINDOW_WARN*HOUR_IN_SECONDS?'end':($left<=6*HOUR_IN_SECONDS?'low':'ok'));
    $text=rf_window_label($left);
    return '<span class="ring r-'.$cls.'" style="--s:'.(int)$size.'px;--f:'.round($frac,3).'" '.($label?'title="'.esc_attr($text).'"':'').'><svg viewBox="0 0 36 36" aria-hidden="true"><circle class="r-bg" cx="18" cy="18" r="15.5"/><circle class="r-fg" cx="18" cy="18" r="15.5" pathLength="100"/></svg>'
        .($label?'<span class="sr">Reply window: '.esc_html($text).'</span>':'').'</span>';
}
function rft_window_class($left){ return $left<=0?'closed':($left<=RF_WINDOW_WARN*HOUR_IN_SECONDS?'end':($left<=6*HOUR_IN_SECONDS?'low':'ok')); }
function rft_check($v){
    if($v===true)return '<span class="yes">'.rft_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.rft_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.rft_icon('x',18,'No').'</span>';
}
function rft_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function rft_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(RF_PLANS as $key=>$p):
        $featured=$key==='growth';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-plan="<?=esc_attr($key)?>">
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(rft_price($p['price']))?>" data-year="<?=esc_attr(rft_price($p['price_year']))?>">$<span><?=esc_html(rft_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 3 teammates</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=rft_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=rft_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(rf_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php rft_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(rf_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function rft_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly, save 20%</button>
</div>
<?php }
function rft_faq($items=RFT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=rft_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
// A chat bubble, shared by the homepage, the guides and the app. Links in customer text stay plain text.
function rft_bubble($text,$dir='in',$meta='',$extra=''){
    return '<div class="bub b-'.esc_attr($dir).' '.esc_attr($extra).'"><p>'.nl2br(esc_html($text)).'</p>'.($meta?'<span class="bub-meta">'.$meta.'</span>':'').'</div>';
}
function rft_ticks($status){
    if($status==='read')return '<span class="ticks read" title="Read">'.rft_icon('check-check',15,'Read').'</span>';
    if($status==='delivered')return '<span class="ticks" title="Delivered">'.rft_icon('check-check',15,'Delivered').'</span>';
    if($status==='sent')return '<span class="ticks" title="Sent">'.rft_icon('check',15,'Sent').'</span>';
    return '<span class="ticks test" title="Recorded in test mode, not sent">'.rft_icon('check',15,'Test mode').'</span>';
}
