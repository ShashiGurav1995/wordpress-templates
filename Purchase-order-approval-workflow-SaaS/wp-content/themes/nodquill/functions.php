<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function nqt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function nqt_ready(){ return function_exists('nq_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('nodquill',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('nodquill',nqt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(nqt_view(),['app','vendor'],true))wp_enqueue_script('nodquill-app',nqt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion only hides content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(nqt_asset('archivo.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(nqt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#16224F">'."\n";
    echo '<style>@font-face{font-family:"Archivo";src:url('.esc_url(nqt_asset('archivo.woff2')).') format("woff2");font-weight:100 900;font-stretch:62% 125%;font-display:swap}@font-face{font-family:"Caveat";src:url('.esc_url(nqt_asset('caveat.woff2')).') format("woff2");font-weight:400 700;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function nqt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark inline: a quill whose stroke ends in a tick, so the tick can draw itself and the quill can nod.
function nqt_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#2747D9"/>'
        .'<path class="m-tick" d="M11.5 26.5 18.5 33.5 31 20" fill="none" stroke="#F7DE5C" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" pathLength="100"/>'
        .'<g class="m-quill"><path d="M31 20c1.2-6 5.2-10.4 10.6-12.6-.4 6.4-4.2 11.4-10.6 12.6z" fill="#FFFFFF"/><path d="M31 20 38.2 11.4" stroke="#2747D9" stroke-width="1.3" stroke-linecap="round"/><circle cx="31" cy="20" r="1.6" fill="#16224F"/></g></svg>';
}
function nqt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Nodquill home"><?=nqt_mark(34)?><span>Nodquill</span></a>
<?php }
function nqt_nonce($action){
    wp_nonce_field('nq_form','nq_nonce',false);
    echo '<input type="hidden" name="nq_action" value="'.esc_attr($action).'">';
}
function nqt_error($action){
    $e=nqt_ready()?nq_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.nqt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function nqt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'N',0,1).mb_substr($parts[1]??'',0,1));
}
function nqt_avatar($name,$size=30){
    $tones=['#2747D9','#17885A','#C7353F','#0E7490','#B45309','#7C3AED','#9D174D'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(nqt_initials($name)).'</span>';
}

/* Which screen this request renders. */
function nqt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('nq_po'))return $view='vendor';
    if(get_query_var('nq_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function nqt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(NQ_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
const NQT_INDUSTRIES=[
    'food'=>['Breweries, restaurants and food makers','utensils','Ingredients on contract, kitchen and brewhouse equipment, glassware and repairs, each signed off by the head of that kitchen or cellar before the order goes out.',['Raw ingredients','Equipment and parts','Smallwares','Repair visits']],
    'trades'=>['Contractors and trades','hard-hat','Materials for each job, tool and equipment rentals and subcontracted work, with the project manager approving and the owner signing anything large.',['Job materials','Equipment rental','Subcontractors','Safety gear']],
    'clinic'=>['Clinics and care providers','stethoscope','Medical and office supplies, equipment service contracts and software, with the practice manager approving and finance checking the bill.',['Clinical supplies','Service contracts','Office supplies','Software']],
    'retail'=>['Shops and small manufacturers','store','Stock reorders, packaging, fixtures and outside services, kept inside each department\'s monthly budget.',['Stock reorders','Packaging','Store fixtures','Outside services']],
    'agency'=>['Agencies and offices','briefcase','Freelancers, printing, software seats and event costs, approved by the account lead and checked against the client budget.',['Freelancers','Printing','Software seats','Events and travel']],
    'nonprofit'=>['Nonprofits and schools','landmark','Program supplies, venue bookings and grant-funded purchases, with a clear record of who approved each one for the board and auditors.',['Program supplies','Venues','Grant purchases','Classroom materials']],
];
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const NQT_REVIEWS=[
    ['Rosa Delgado','Owner, Copperline Brewing Co.','food','Portland, OR','Anything over $10,000 used to need me in the room. Now it waits in my queue with the quote attached, and I sign it from my phone between brew days.','I sign big orders from my phone'],
    ['Andre Lucas','Operations manager, Lucas & Sons Mechanical','trades','Columbus, OH','Each job has its materials list and the project manager approves it before the supplier hears a word. We stopped finding surprise invoices at the end of the month.','No more surprise invoices'],
    ['Dr. Helen Park','Practice manager, Eastside Family Clinic','clinic','Madison, WI','Supply orders under $500 go straight through. Above that, I approve, and above $2,500 our accountant does too. It took ten minutes to set up those rules.','Ten minutes to set the rules'],
    ['Tom Reyes','Founder, Reyes Ceramics','retail','Santa Fe, NM','We make about 40 purchase orders a month. The vendor link was the surprise hit: suppliers acknowledge the order and give a ship date without another email.','Suppliers confirm without email'],
    ['Lauren Whitfield','Finance lead, Fieldnote Creative','agency','Denver, CO','The three-way check caught a printer billing us for 1,200 brochures when 1,000 arrived. It paid for the year in one invoice.','It paid for itself in one invoice'],
    ['Marcus Green','Director, Riverbend Youth League','nonprofit','Louisville, KY','Our auditors ask who approved each grant purchase. I export the CSV and every approver, time and amount is in it.','The auditors get a CSV'],
    ['Sofia Marin','Kitchen manager, Olive & Ash','food','Phoenix, AZ','I raise orders, the chef approves, and I can see the moment it\'s signed. No more chasing anyone in the walk-in.','No chasing in the walk-in'],
    ['Will Chen','Project manager, Chen Build Co.','trades','Sacramento, CA','When I\'m on vacation my approvals go to our site lead for those dates. Nothing sits waiting for me to get back.','Approvals don\'t wait for vacations'],
    ['Nadia Brooks','Office manager, Harbor Dental Group','clinic','Charleston, SC','Each of our three offices has its own monthly budget. I see when an order would take an office over before I approve it.','I see the budget before I sign'],
    ['Ben Ortiz','Owner, Ortiz Outdoor Supply','retail','Boise, ID','The free plan covered us for the first year. We moved to Team when we added a second store and wanted department budgets.','Free until the second store'],
    ['Amara Osei','Studio director, Kinfolk Digital','agency','Atlanta, GA','Freelancer purchase orders were a mess of Slack messages. Now the brief, the quote and the approval live on one page.','Quote and approval on one page'],
    ['Grace Hoffman','Business manager, Northside Montessori','nonprofit','Minneapolis, MN','The board treasurer is a finance admin and approves anything over $1,000. Everyone else just raises requests.','The treasurer signs over $1,000'],
];
const NQT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for up to 3 teammates and 20 purchase orders a month, with one approval step, vendor order links, receiving and invoice checks. Every new workspace also gets a 14-day trial of Team, with no card needed.'],
    ['How do approval rules work?','A rule is a step: from an amount, optionally for one department, someone approves. For example, the department head approves from $500, finance reviews from $2,500 and an owner signs from $10,000. An order runs through every step it reaches, one after another. Orders under every threshold are approved automatically.'],
    ['Can someone approve their own purchase order?','No. The person who raised an order is never one of its approvers. If they would have been, the step goes to the other owners and finance admins instead. The only exception is a one-person workspace.'],
    ['What happens when an approver is away?','On Business, approvers set the dates they\'re away and pick a teammate. Their approvals go to that person until they\'re back. On Team and Business, approvers who sit on an order past the deadline get a reminder, up to three times.'],
    ['Do vendors need an account?','No. When an approved order is sent, the vendor gets a private link. They can open and print the PO, and acknowledge it with an expected ship date. Their reply shows up on the order.'],
    ['What is the invoice check?','When a delivery arrives, whoever receives it records the quantities. When the bill comes in, finance enters its number and total. Nodquill compares the bill to what was actually received and holds it if they differ by more than 2%.'],
    ['Who can see what?','There are four roles. Owners and finance admins manage everything. Approvers see every order and sign the ones routed to them. Requesters raise orders and see their own, plus any they were asked about.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Starter. Your orders and history stay.'],
];
// Category comparison. The Nodquill column describes this template; the others describe a category, not a named product.
const NQT_COMPARE_COLS=['Email and spreadsheets','Accounting software purchase orders','Enterprise procurement suites','Nodquill'];
const NQT_COMPARE=[
    ['Requests go to the right approver by amount and department',[false,'partial',true,true]],
    ['Several approval steps, one after another',[false,false,true,true]],
    ['Requesters can\'t approve their own orders',[false,'partial',true,true]],
    ['Monthly budgets by department, checked before approval',[false,'partial',true,true]],
    ['Vendors open and acknowledge the order without an account',[false,'partial','partial',true]],
    ['Receiving and an invoice check against what arrived',[false,'partial',true,true]],
    ['A full record of who approved what, and when',['partial','partial',true,true]],
    ['Approvals handed to a teammate during time off',[false,false,true,true]],
    ['Set up in an afternoon without a consultant',[true,'partial',false,true]],
    ['Free for small teams',[true,false,false,true]],
];

/* SEO */
function nqt_meta(){
    $view=nqt_view();
    $g=$view==='guide' && nqt_guide_key()?NQ_GUIDES[nqt_guide_key()]:null;
    return match($view){
        'home'=>['Purchase order approval software for small businesses','Nodquill routes every purchase request to the right approvers by amount and department, checks it against budget, sends the PO to the vendor and matches the invoice. Free for small teams.'],
        'pricing'=>['Pricing for purchase order approval software','Nodquill is free for 3 teammates and 20 purchase orders a month. Team is $39 a month and Business is $99 a month, or 20% less billed yearly. 14-day trial, no card needed.'],
        'compare'=>['Compare purchase order approval tools','How Nodquill compares with email and spreadsheets, accounting software purchase orders and enterprise procurement suites for approving purchases at a small business.'],
        'reviews'=>['Purchase order approval software reviews','What breweries, contractors, clinics, shops, agencies and nonprofits say about approving purchase orders with Nodquill.'],
        'demo'=>['Book a demo of Nodquill','Pick a 25-minute slot and we\'ll turn your approval limits into rules and send your first purchase order with you.'],
        'guides'=>['Purchase order and approval guides','Free guides with tools: an approval matrix builder, a three-way match checker and a purchase order generator.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=nqt_view();
    if($v==='vendor' && nqt_ready()){
        $po=nq_vendor_po();
        return $po?'Purchase order '.nq_number($po).' | '.nq_name((int)nq_meta($po,'org')):'Link no longer works | Nodquill';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Nodquill | Purchase order approvals for small businesses';
    if($v==='page' || $v==='404')return $title;
    return nqt_meta()[0].' | Nodquill';
});
add_action('wp_head',function(){
    $view=nqt_view();
    if(in_array($view,['app','vendor','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=nqt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Nodquill"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(nqt_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Nodquill','url'=>home_url('/'),'logo'=>nqt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(NQ_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>nq_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Nodquill','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Purchase order approval workflow','operatingSystem'=>'Web','description'=>nqt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],NQT_FAQ)];
    if($view==='guide' && ($key=nqt_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>NQ_GUIDES[$key]['title'],'description'=>NQ_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>nq_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>NQ_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Nodquill product demo','provider'=>['@id'=>home_url('/#org')],'description'=>nqt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!nqt_ready())return;
    $view=nqt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && nq_org() && !nq_query('invite')){
        wp_safe_redirect(nq_app_url());
        exit;
    }
    if($view==='app' && $logged && !nq_org()){
        wp_safe_redirect(nq_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['nq-'.nqt_view()]));

/* Shared bits */
function nqt_alert_icon($kind){
    $map=['submitted'=>'stamp','approved'=>'badge-check','rejected'=>'ban','changes'=>'undo-2','overdue'=>'hourglass','budget'=>'piggy-bank','issued'=>'send','ack'=>'handshake',
        'received'=>'package-check','late'=>'truck','held'=>'scale','cancelled'=>'circle-x','comment'=>'message-square-text','team'=>'user-plus','billing'=>'credit-card','delegate'=>'palmtree'];
    return '<span class="a-ico a-'.esc_attr($kind).'">'.nqt_icon($map[$kind]??'bell',17).'</span>';
}
function nqt_alert_link($a){
    $p=(int)nq_meta($a,'po');
    if($p && get_post_type($p)==='nq_po')return nq_app_url('order',$p);
    return nq_meta($a,'kind')==='billing'?nq_app_url('billing'):nq_app_url('alerts');
}
function nqt_status($po){
    $st=nq_status($po);
    return '<span class="chip st-'.esc_attr($st).'">'.esc_html(NQ_STATUS[$st]).'</span>';
}
function nqt_check($v){
    if($v===true)return '<span class="yes">'.nqt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.nqt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.nqt_icon('x',18,'No').'</span>';
}
function nqt_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function nqt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(NQ_PLANS as $key=>$p):
        $featured=$key==='team';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-plan="<?=esc_attr($key)?>">
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(nqt_price($p['price']))?>" data-year="<?=esc_attr(nqt_price($p['price_year']))?>">$<span><?=esc_html(nqt_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 3 teammates</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=nqt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=nqt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(nq_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php nqt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(nq_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function nqt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly, save 20%</button>
</div>
<?php }
function nqt_faq($items=NQT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=nqt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
// The perforated tear line used between the page and the footer, like the edge of a carbon PO pad.
function nqt_perf($class=''){ echo '<div class="perf '.esc_attr($class).'" aria-hidden="true"></div>'; }
