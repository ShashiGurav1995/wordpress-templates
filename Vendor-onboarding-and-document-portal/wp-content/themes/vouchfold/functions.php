<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function vft_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function vft_ready(){ return function_exists('vf_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('vouchfold',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('vouchfold',vft_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(vft_view(),['app','portal'],true))wp_enqueue_script('vouchfold-app',vft_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Reveal animations only hide content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    foreach(['fraunces.woff2','instrument-sans.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(vft_asset($f)).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(vft_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#F6F4EF">'."\n";
    echo '<style>@font-face{font-family:"Fraunces";src:url('.esc_url(vft_asset('fraunces.woff2')).') format("woff2");font-weight:300 700;font-display:swap}@font-face{font-family:"Fraunces";font-style:italic;src:url('.esc_url(vft_asset('fraunces-italic.woff2')).') format("woff2");font-weight:300 600;font-display:swap}@font-face{font-family:"Instrument Sans";src:url('.esc_url(vft_asset('instrument-sans.woff2')).') format("woff2");font-weight:400 700;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function vft_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark inline, so the corner can fold, the lines can write themselves and the seal can stamp down.
function vft_mark($size=36){
    return '<svg class="mark" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="13" fill="#0E1A33"/>'
        .'<path class="m-doc" d="M13 8h14l8.5 8.5V37a2.5 2.5 0 0 1-2.5 2.5H13A2.5 2.5 0 0 1 10.5 37V10.5A2.5 2.5 0 0 1 13 8z" fill="#F6F4EF"/>'
        .'<path class="m-fold" d="M27 8v6.5a2 2 0 0 0 2 2h6.5z" fill="#AEB9D8"/>'
        .'<path class="m-line" pathLength="1" d="M15 21h10M15 26h13M15 31h6" fill="none" stroke="#2747E6" stroke-width="2.3" stroke-linecap="round"/>'
        .'<g class="m-seal"><path d="M33.5 26.2l1.6 1.2 2-.2.7 1.9 1.8.9-.3 2 1.1 1.7-1.4 1.4.1 2-1.9.6-.9 1.8-2-.4-1.7 1.1-1.4-1.5-2 .1-.6-1.9-1.8-.9.4-2-1.1-1.7 1.5-1.4-.1-2 1.9-.6.9-1.8 2 .4z" fill="#E2553A"/>'
        .'<circle cx="33.5" cy="34" r="5.6" fill="none" stroke="#F8C2B4" stroke-width=".9"/><path class="m-check" pathLength="1" d="M30.9 34.1l1.9 1.9 3.6-3.8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g></svg>';
}
function vft_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Vouchfold home"><?=vft_mark(34)?><span>vouchfold</span></a>
<?php }
function vft_nonce($action){
    wp_nonce_field('vf_form','vf_nonce',false);
    echo '<input type="hidden" name="vf_action" value="'.esc_attr($action).'">';
}
function vft_error($action){
    $e=vft_ready()?vf_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.vft_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function vft_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'V',0,1).mb_substr($parts[1]??'',0,1));
}
function vft_avatar($name,$seed=0,$size=32){
    $tones=['#2747E6','#0E7C66','#B4472E','#7A3FD1','#C2410C','#0F6E8C','#5A6B2E'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name.$seed))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(vft_initials($name)).'</span>';
}

/* Which screen this request renders. */
function vft_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('vf_portal'))return $view='portal';
    if(get_query_var('vf_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function vft_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(VF_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const VFT_REVIEWS=[
    ['Rosa Delgado','Delgado\'s Cocina, three locations','hospitality','San Antonio, TX','Every January I spent a week emailing produce and linen suppliers for new insurance certificates. Now Vouchfold asks them a month ahead and I just approve what comes in.','January used to be certificate month'],
    ['Mark Jensen','Jensen Build & Remodel','construction','Boise, ID','Subs don\'t set foot on a job until their COI and license are approved. The crew lead can see who\'s cleared from their phone, and nobody has to dig through my inbox.','No COI, no site access'],
    ['Dr. Aisha Bello','Northgate Family Clinic','healthcare','Raleigh, NC','The software vendor checklist asks for the security questionnaire and NDA before anyone gets a login. Our office manager runs the whole thing and I approve with one click.','Security paperwork before logins'],
    ['Tim Okoro','Okoro Metal Works','manufacturing','Toledo, OH','Half our steel and tooling suppliers are in Canada and Mexico. The international checklist asks for the W-8BEN instead of a W-9, and it tells us when one is about to run out.','W-8BENs that don\'t lapse'],
    ['Julia Park','Pine & Pixel Studio','services','Portland, OR','We pay about forty freelancers a year. Every one of them has a W-9 on file before their first invoice, so 1099 season is an export, not a scavenger hunt.','1099 season is now an export'],
    ['Sam Whitfield','Whitfield Freight','logistics','Kansas City, MO','Carrier insurance expires constantly. The documents page shows what lapses this month, and the reminders go out without me lifting a finger.','Carrier insurance, tracked'],
    ['Grace Liu','Lantern Bookshop','retail','Madison, WI','We have eleven publishers and distributors, so the free plan covers us. Having every bank letter and W-9 in one place made switching bookkeepers painless.','Free for our eleven suppliers'],
    ['Ruth Mensah','Riverside Youth League','nonprofit','Columbus, OH','Our board wanted two people to sign off on every new vendor. Vouchfold won\'t let the person who invited a vendor approve it too, which is exactly the rule we wrote.','Two signatures, built in'],
    ['Nate Alvarez','Harbor Street Hospitality Group','hospitality','Charleston, SC','The fish market owner did the whole thing from his phone between deliveries, signed the code of conduct with his thumb and booked a call for Tuesday. That used to take three weeks of email.','Set up between deliveries'],
    ['Dana Kowalski','Kowalski Property Services','construction','Grand Rapids, MI','We manage forty buildings and every plumber, roofer and snow crew needs a current COI. The expiring list on the dashboard is the first thing I open on Monday.','Forty buildings, one Monday list'],
    ['Priya Nair','Brightside Dental Partners','healthcare','Tempe, AZ','Our lab, our linen service and our IT company each needed different paperwork. One checklist per kind of vendor means nobody gets asked for something that doesn\'t apply to them.','A checklist for each kind of vendor'],
    ['Leo Brandt','Brandt Outdoor Supply','retail','Bozeman, MT','A "new bank details" email came in from a supplier we\'d paid for years. Their payment details were locked after approval, so we called the number on file. It was a scam.','The scam email that didn\'t work'],
];
const VFT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for up to 15 vendors, 2 teammates and one onboarding checklist, with the vendor portal, uploads, e-signatures and document review. Every new workspace also gets a 14-day trial of Growth, with no card needed.'],
    ['Do vendors need an account?','No. Each vendor gets a private link. They fill in their company and payment details, upload documents, sign agreements and book a kickoff call from any phone or computer, and can stop and come back with the same link.'],
    ['What can vendors upload?','PDFs, JPG and PNG photos, and Word or Excel files, up to 10 MB each. Checklists come with ten ready-made items (W-9, W-8BEN, certificate of insurance, business license, bank letter, safety program, food safety certificate, security questionnaire, NDA and code of conduct) and you can add your own.'],
    ['Do you keep full bank account and tax ID numbers?','No. Vouchfold keeps only the last four digits of the account number and taxpayer ID, plus the routing number, which it checks digit by digit. The full numbers are on the W-9 and bank letter the vendor uploads, which are stored privately and open only to your team.'],
    ['Can a vendor change their bank details after approval?','Not by themselves. Once a vendor sends their setup for review, their details lock. To change a bank account, your team reopens the setup, so a hacked email account can\'t quietly redirect payments.'],
    ['How do expiry reminders work?','When a reviewer approves a document that expires, such as a certificate of insurance, they confirm its expiry date. Vouchfold alerts your team 30 days before (you can change that), emails the vendor a link to upload the renewal on Growth and Scale, and marks the document expired if the date passes.'],
    ['Does it replace our accounting software?','No. Vouchfold gets vendors ready to pay. On Growth and Scale you export approved vendors as a CSV with the columns accounting software asks for when importing vendors: name, address, tax ID type, 1099 tracking and payment terms.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Starter. Your vendors and documents stay.'],
];
// Category comparison. The Vouchfold column describes this template; the others describe a category, not a named product.
const VFT_COMPARE=[
    ['One private link per vendor, no account needed',[false,'partial',true,true]],
    ['A checklist of documents for each kind of vendor',[false,false,true,true]],
    ['Uploads land on the vendor\'s record, not in an inbox',[false,'partial',true,true]],
    ['NDAs and codes of conduct signed in the same place',[false,false,'partial',true]],
    ['Expiry dates tracked and renewals chased',[false,false,true,true]],
    ['Kickoff call booked during onboarding',[false,false,false,true]],
    ['Two-person approval for new vendors',['partial',false,true,true]],
    ['Routing numbers checked, full bank numbers never stored',[false,false,'partial',true]],
    ['Approved vendors exported for your accounting software',['partial',false,true,true]],
    ['Set up in an afternoon',[true,true,false,true]],
    ['Free for your first 15 vendors',[true,'partial',false,true]],
];
const VFT_COMPARE_COLS=['Email and spreadsheets','Shared drive folders','Procurement suites','Vouchfold'];

/* SEO */
function vft_meta(){
    $view=vft_view();
    $g=$view==='guide' && vft_guide_key()?VF_GUIDES[vft_guide_key()]:null;
    return match($view){
        'home'=>['Vendor onboarding and document portal','Vouchfold gives every new vendor one private link to send their W-9, insurance, licenses and bank details, sign your agreements and book a kickoff call. Review it in one place and get reminded before documents expire. Free for 15 vendors.'],
        'pricing'=>['Pricing for vendor onboarding software','Vouchfold is free for up to 15 vendors. Growth is $49 a month and Scale is $129 a month, or 20% less billed yearly. 14-day trial, no card.'],
        'compare'=>['Compare vendor onboarding tools','How Vouchfold compares with email and spreadsheets, shared drive folders and procurement suites for collecting vendor documents at a small or mid-sized business.'],
        'reviews'=>['Vendor onboarding software reviews','What restaurants, contractors, clinics, manufacturers, agencies and nonprofits say about onboarding vendors and tracking their documents with Vouchfold.'],
        'demo'=>['Book a demo','Pick a 25-minute slot and we\'ll build your first vendor onboarding checklist in Vouchfold with you.'],
        'guides'=>['Vendor onboarding guides','A vendor onboarding checklist builder, a plain guide to W-9s and the 1099 threshold, how to check a certificate of insurance, and an onboarding email template.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=vft_view();
    if($v==='portal' && vft_ready()){
        $vendor=vf_portal_vendor();
        return $vendor?'Vendor setup for '.vf_name((int)vf_meta($vendor,'org')).' | Vouchfold':'Link not found | Vouchfold';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Vouchfold | Vendor onboarding and document portal';
    if($v==='page' || $v==='404')return $title;
    return vft_meta()[0].' | Vouchfold';
});
add_action('wp_head',function(){
    $view=vft_view();
    if(in_array($view,['app','portal','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=vft_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Vouchfold"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(vft_asset('og.jpg')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Vouchfold','url'=>home_url('/'),'logo'=>vft_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(VF_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>vf_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Vouchfold','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Vendor onboarding and document management','operatingSystem'=>'Web','description'=>vft_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],VFT_FAQ)];
    if($view==='guide' && ($key=vft_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>VF_GUIDES[$key]['title'],'description'=>VF_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>vf_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>VF_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Vouchfold product demo','provider'=>['@id'=>home_url('/#org')],'description'=>vft_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!vft_ready())return;
    $view=vft_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && vf_org() && !vf_query('invite')){
        wp_safe_redirect(vf_app_url());
        exit;
    }
    if($view==='app' && $logged && !vf_org()){
        wp_safe_redirect(vf_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['vf-'.vft_view()]));

/* Shared bits */
function vft_alert_icon($kind){
    $map=['invited'=>'send','opened'=>'eye','submitted'=>'inbox','renewal'=>'refresh-cw','ready'=>'badge-check','approved'=>'stamp','changes'=>'message-square','rejected'=>'circle-x',
        'expiring'=>'hourglass','expired'=>'triangle-alert','overdue'=>'clock','kickoff'=>'calendar-check','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico">'.vft_icon($map[$kind]??'bell',17).'</span>';
}
function vft_alert_link($a){
    $v=(int)vf_meta($a,'vendor');
    if($v && get_post_type($v)==='vf_vendor')return vf_app_url('vendor',$v);
    return vf_meta($a,'kind')==='billing'?vf_app_url('billing'):vf_app_url('alerts');
}
function vft_state($state){
    return '<span class="state st-'.esc_attr($state).'">'.esc_html(VF_STATES[$state]??$state).'</span>';
}
function vft_doc_state($doc,$org,$item=null){
    $st=vf_doc_state($doc);
    if($item && $item['kind']==='sign')return $st==='approved'?'<span class="dstate ds-signed">'.vft_icon('signature',14).'Signed</span>':'<span class="dstate ds-missing">Not signed</span>';
    if(vf_doc_expiring($doc,$org)){
        $d=vf_days_until(vf_meta($doc,'expires'));
        return '<span class="dstate ds-expiring">'.vft_icon('hourglass',14).'Expires in '.$d.' '.($d===1?'day':'days').'</span>';
    }
    $ico=['missing'=>'circle-help','uploaded'=>'eye','approved'=>'circle-check','rejected'=>'circle-x','expired'=>'triangle-alert'][$st]??'circle-help';
    return '<span class="dstate ds-'.esc_attr($st).'">'.vft_icon($ico,14).esc_html(VF_DOC_STATES[$st]??$st).'</span>';
}
// A progress ring that fills itself in; --p is the percentage.
function vft_ring($pct,$size=56,$label=''){
    $pct=max(0,min(100,(int)$pct));
    return '<span class="ring'.($pct>=100?' full':'').'" style="--p:'.$pct.';--rs:'.(int)$size.'px" role="img" aria-label="'.esc_attr($label?:$pct.'% complete').'"><svg viewBox="0 0 44 44" aria-hidden="true"><circle class="r-track" cx="22" cy="22" r="18"/><circle class="r-fill" cx="22" cy="22" r="18" pathLength="100"/></svg><b>'.$pct.'<small>%</small></b></span>';
}
function vft_check($v){
    if($v===true)return '<span class="yes">'.vft_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.vft_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.vft_icon('x',18,'No').'</span>';
}
function vft_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function vft_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(VF_PLANS as $key=>$p):
        $featured=$key==='growth';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-reveal>
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag"><?=vft_icon('sparkles',14)?>Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(vft_price($p['price']))?>" data-year="<?=esc_attr(vft_price($p['price_year']))?>">$<span><?=esc_html(vft_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 15 vendors</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=vft_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=vft_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(vf_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php vft_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(vf_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function vft_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
// Splits a headline into words so they can rise in one after another. Words wrapped in *stars* are set in italic.
function vft_words($text){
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
