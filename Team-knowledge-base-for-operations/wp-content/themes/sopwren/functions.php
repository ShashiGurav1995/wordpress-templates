<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function swt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function swt_ready(){ return function_exists('sw_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('sopwren',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('sopwren',swt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(swt_view()==='app')wp_enqueue_script('sopwren-app',swt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion only hides content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(swt_asset('schibsted.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(swt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#1B2430">'."\n";
    echo '<style>@font-face{font-family:"Schibsted Grotesk";src:url('.esc_url(swt_asset('schibsted.woff2')).') format("woff2");font-weight:400 900;font-display:swap}'
        .'@font-face{font-family:"Source Serif 4";src:url('.esc_url(swt_asset('source-serif.woff2')).') format("woff2");font-weight:200 900;font-style:normal;font-display:swap}'
        .'@font-face{font-family:"Source Serif 4";src:url('.esc_url(swt_asset('source-serif-italic.woff2')).') format("woff2");font-weight:200 900;font-style:italic;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function swt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark: a procedure sheet with three index tabs, the top one orange, and a tick on its first step.
function swt_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="11" fill="#1B2430"/>'
        .'<g class="m-tabs"><rect x="29" y="10.5" width="10" height="7" rx="2" fill="#E8730C"/><rect x="29" y="19.5" width="8.5" height="7" rx="2" fill="#2BA597"/><rect x="29" y="28.5" width="7" height="7" rx="2" fill="#6A9BE8"/></g>'
        .'<rect x="9" y="8" width="23" height="32" rx="3.5" fill="#FFFFFF"/>'
        .'<path class="m-tick" d="M13.2 15.6 15.6 18 19.6 13.6" fill="none" stroke="#C2410C" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" pathLength="100"/>'
        .'<path d="M22 16h6M13.5 24h14.5M13.5 30h11" stroke="#1B2430" stroke-width="2.6" stroke-linecap="round"/></svg>';
}
function swt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Sopwren home"><?=swt_mark(34)?><span>Sopwren</span></a>
<?php }
function swt_nonce($action){
    wp_nonce_field('sw_form','sw_nonce',false);
    echo '<input type="hidden" name="sw_action" value="'.esc_attr($action).'">';
}
function swt_error($action){
    $e=swt_ready()?sw_error($action):'';
    if($e){$GLOBALS['swt_error_shown']=true;echo '<p class="form-error" role="alert">'.swt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';}
}
function swt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'N',0,1).mb_substr($parts[1]??'',0,1));
}
function swt_avatar($name,$size=30){
    $tones=['#C2410C','#0F766E','#2F5FB3','#7C4BB4','#A16207','#BE3455','#475569'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(swt_initials($name)).'</span>';
}

/* Which screen this request renders. */
function swt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('sw_share'))return $view='share';
    if(get_query_var('sw_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function swt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(SW_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
const SWT_INDUSTRIES=[
    'hospitality'=>['Restaurants and hotels','utensils','Opening and closing checklists, food safety, allergen handling and housekeeping standards, signed by every shift before they work it.',['Opening and closing','Food safety','Allergens','Housekeeping']],
    'clinic'=>['Clinics and care homes','stethoscope','Infection control, equipment cleaning, incident reporting and front-desk scripts, reviewed on a schedule an inspector can see.',['Infection control','Equipment cleaning','Incident reports','Front desk']],
    'logistics'=>['Warehouses and logistics','warehouse','Forklift checks, loading, receiving and cycle counts, with new pickers and drivers signing the ones that keep them safe.',['Forklift checks','Loading','Receiving','Cycle counts']],
    'facilities'=>['Property and facilities','building-2','Plant room checks, contractor sign-in, emergency procedures and tenant requests, shared with contractors through a link.',['Plant rooms','Contractors','Emergencies','Tenant requests']],
    'retail'=>['Shops and showrooms','store','Till procedures, stock counts, returns and visual standards that stay the same across every store and every new hire.',['Tills and cash','Stock counts','Returns','Visual standards']],
    'field'=>['Field services and trades','wrench','Job safety, van stock, customer handover and equipment procedures that technicians read on their phone at the job.',['Job safety','Van stock','Customer handover','Equipment']],
];
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const SWT_REVIEWS=[
    ['Dana Whitfield','Owner, Larkspur Linen Service','facilities','Sacramento, CA','Our washer start-up checklist lived on a laminated card that was three formulas out of date. Now Aisha changes it, I approve it, and the whole floor signs the new version before Monday.','The whole floor signs before Monday'],
    ['Marco Bellini','General manager, Osteria Nove','hospitality','Chicago, IL','Every server signs the allergen procedure when it changes. When a guest asked how we handle sesame, I could show who had read it and when.','I can show who read it'],
    ['Priya Raman','Practice manager, Northgate Dental','clinic','Raleigh, NC','The review dates did what our shared drive never could. I get a reminder two weeks before a protocol is due, and the inspector saw a current version of every one.','The inspector saw current versions'],
    ['Jordan Ames','Warehouse lead, Ames Cold Storage','logistics','Omaha, NE','A picker flagged that the forklift check still talked about propane on the electric trucks. It was fixed the same afternoon, and everyone re-signed.','Fixed the same afternoon'],
    ['Lena Okafor','Operations director, Brightway Property Group','facilities','Atlanta, GA','Contractors get a share link to the plant room procedure before they arrive. No accounts, no PDFs going stale in their inbox.','Contractors get a link, not a PDF'],
    ['Chris Dalton','Owner, Dalton Hardware','retail','Spokane, WA','We have four stores and they used to close the till four different ways. One procedure, one version, and the new hires read it on their phones.','Four stores, one way to close'],
    ['Rachel Kim','Service manager, Kim Heating & Air','field','Boise, ID','Our techs open the job safety procedure on site. When we changed the gas leak steps, I knew by Friday that all eleven had read them.','All eleven read it by Friday'],
    ['Tomás Herrera','Head chef, Cantina Roja','hospitality','San Antonio, TX','The opening checklist is short, clear and the same on every phone. The cooks stopped asking me which version is right.','The cooks stopped asking'],
    ['Angela Morris','Director of nursing, Willow Creek Care','clinic','Columbus, OH','Hand hygiene and fall prevention are required reading for every agency nurse. The read report is the first thing our auditor asks for.','The read report is what auditors ask for'],
    ['Sam Odukoya','Shift manager, Riverside Freight','logistics','Memphis, TN','The free plan held our first 40 procedures. We moved to Team when we wanted the drivers to sign the loading rules.','We upgraded for read-and-sign'],
    ['Hannah Strauss','Store operations, Fernhill Garden Centers','retail','Portland, OR','Writing in steps with the warnings marked changed how we write procedures. People actually follow them now.','People actually follow them'],
    ['Victor Lindqvist','Owner, Northline Electrical','field','Duluth, MN','Before an apprentice touches a panel, they have signed the lockout procedure. I don\'t have to remember to ask.','I don\'t have to remember to ask'],
];
const SWT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for up to 5 teammates, 50 documents and 3 spaces, with review before publishing and the last 3 versions of each document. Every new workspace also gets a 14-day trial of Team, with no card needed.'],
    ['How does review before publishing work?','Anyone can draft a change. It goes to a reviewer, usually the lead of that space, who publishes it or asks for changes. Until it is approved, everyone keeps reading the current version. Nobody reviews their own change.'],
    ['What is read-and-sign?','Make a document required reading for everyone or for chosen people. Each person reads it and ticks that they understood it. When the document changes, you choose whether to ask everyone to sign the new version. The read report shows who has and hasn\'t.'],
    ['How do review dates work?','Every document gets a review interval: monthly, every 3 or 6 months, or yearly. Its owner is reminded two weeks before the date and again when it passes. A document past its date shows as Due for review until someone confirms it or publishes a new version.'],
    ['Can people flag something that\'s out of date?','Yes. Anyone who reads a document can flag it with a note. The owner gets an alert, and the flag closes when a new version is published or the owner answers it.'],
    ['Who can see and change what?','There are four roles. Owners and knowledge managers run the workspace. Editors write and review documents. Members read, sign, flag and draft new documents for review.'],
    ['Can people outside the team read a document?','On Business, any published document can have a share link for temps, contractors or customers. It shows only the current version, needs no account, and can be turned off or replaced at any time.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Starter. Your documents and history stay.'],
];
// Category comparison. The Sopwren column describes this template; the others describe a category, not a named product.
const SWT_COMPARE_COLS=['Binders and shared drives','General-purpose wikis','Training platforms','Sopwren'];
const SWT_COMPARE=[
    ['One current version that everyone reads',[false,true,'partial',true]],
    ['Changes reviewed before they go live',[false,'partial','partial',true]],
    ['Written as steps, with warnings marked',['partial',false,'partial',true]],
    ['People sign that they read each version',['partial',false,true,true]],
    ['Review dates with reminders to the owner',[false,false,'partial',true]],
    ['Anyone can flag a document as out of date',[false,'partial',false,true]],
    ['Full version history with what changed',[false,true,'partial',true]],
    ['Share one document with a contractor, no account',['partial','partial',false,true]],
    ['Set up in an afternoon',[true,true,false,true]],
    ['Free for small teams',[true,'partial',false,true]],
];

/* SEO */
function swt_meta(){
    $view=swt_view();
    $g=$view==='guide' && swt_guide_key()?SW_GUIDES[swt_guide_key()]:null;
    return match($view){
        'home'=>['Team knowledge base for operations','Sopwren keeps your procedures, checklists and policies current: changes are reviewed before they go live, people sign what they must read, and every document has a review date. Free for small teams.'],
        'pricing'=>['Pricing for an operations knowledge base','Sopwren is free for 5 teammates and 50 documents. Team is $49 a month and Business is $129 a month for the workspace, or 20% less billed yearly. 14-day trial, no card needed.'],
        'compare'=>['Compare operations knowledge base tools','How Sopwren compares with binders and shared drives, general-purpose wikis and training platforms for keeping operating procedures current and read.'],
        'reviews'=>['Operations knowledge base reviews','What restaurants, clinics, warehouses, property teams, shops and field service businesses say about running their procedures on Sopwren.'],
        'demo'=>['Book a demo of Sopwren','Pick a 25-minute slot. Bring one procedure from a binder or a shared drive and we\'ll set it up with you, review and read-and-sign included.'],
        'guides'=>['Standard operating procedure guides','Free guides with tools: an SOP builder, a review schedule planner and an employee onboarding checklist builder.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=swt_view();
    if($v==='share' && swt_ready()){
        $d=sw_share_doc();
        return $d?sw_name($d->ID).' | '.sw_name((int)sw_meta($d,'org')):'Link no longer works | Sopwren';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Sopwren | Team knowledge base for operations';
    if($v==='page' || $v==='404')return $title;
    return swt_meta()[0].' | Sopwren';
});
add_action('wp_head',function(){
    $view=swt_view();
    if(in_array($view,['app','share','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=swt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Sopwren"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(swt_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Sopwren','url'=>home_url('/'),'logo'=>swt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(SW_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>sw_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Sopwren','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Knowledge base for operations teams','operatingSystem'=>'Web','description'=>swt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],SWT_FAQ)];
    if($view==='guide' && ($key=swt_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>SW_GUIDES[$key]['title'],'description'=>SW_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>sw_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>SW_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Sopwren product demo','provider'=>['@id'=>home_url('/#org')],'description'=>swt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!swt_ready())return;
    $view=swt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && sw_org() && !sw_query('invite')){
        wp_safe_redirect(sw_app_url());
        exit;
    }
    if($view==='app' && $logged && !sw_org()){
        wp_safe_redirect(sw_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['sw-'.swt_view()]));

/* Shared bits */
function swt_alert_icon($kind){
    $map=['review'=>'square-pen','published'=>'badge-check','changes'=>'undo-2','read'=>'book-check','signed'=>'signature','flag'=>'flag','stale'=>'hourglass','due'=>'calendar-clock',
        'comment'=>'message-square-text','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico a-'.esc_attr($kind).'">'.swt_icon($map[$kind]??'bell',17).'</span>';
}
function swt_alert_link($a){
    $d=(int)sw_meta($a,'doc');
    if($d && get_post_type($d)==='sw_doc')return sw_app_url('doc',$d);
    return sw_meta($a,'kind')==='billing'?sw_app_url('billing'):sw_app_url('alerts');
}
function swt_state($doc){
    $st=sw_state($doc);
    return '<span class="chip st-'.esc_attr($st).'">'.esc_html(SW_STATES[$st]).'</span>';
}
// The working copy's state, shown beside a published document's own state.
function swt_work_chip($doc){
    $w=sw_live($doc)?sw_work_state($doc):'';
    return $w?'<span class="chip st-'.esc_attr($w).' soft">v'.(sw_version($doc)+1).' '.esc_html(strtolower(SW_STATES[$w])).'</span>':'';
}
function swt_tab($org,$space,$label=true){
    $c=sw_space_color($org,$space);
    return '<span class="tab" style="--tab:'.esc_attr($c).'">'.($label?esc_html($space):'').'</span>';
}
function swt_type_icon($doc,$size=18){ $t=SW_TYPES[sw_type($doc)]; return swt_icon($t[1],$size,$t[0]); }
function swt_check($v){
    if($v===true)return '<span class="yes">'.swt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.swt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.swt_icon('x',18,'No').'</span>';
}
function swt_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Steps as an ordered list, warnings marked. Shared by the app, the share page and the guides.
function swt_steps($steps,$class='steps'){
    if(!$steps)return;
    echo '<ol class="'.esc_attr($class).'">';
    foreach($steps as $s){
        echo '<li'.(!empty($s['w'])?' class="warn"':'').'>'.(!empty($s['w'])?'<span class="warn-tag">'.swt_icon('triangle-alert',15).'Warning</span>':'').'<span class="step-t">'.esc_html($s['t']).'</span></li>';
    }
    echo '</ol>';
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function swt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(SW_PLANS as $key=>$p):
        $featured=$key==='team';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-plan="<?=esc_attr($key)?>">
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(swt_price($p['price']))?>" data-year="<?=esc_attr(swt_price($p['price_year']))?>">$<span><?=esc_html(swt_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to 5 teammates</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=swt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=swt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(sw_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php swt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(sw_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function swt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly, save 20%</button>
</div>
<?php }
function swt_faq($items=SWT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=swt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
// Step-level comparison of two versions: steps kept, added and removed, by longest common subsequence of their text.
function swt_step_diff($old,$new){
    $a=array_map(fn($s)=>$s['t'],$old);$b=array_map(fn($s)=>$s['t'],$new);
    $n=count($a);$m=count($b);
    $L=array_fill(0,$n+1,array_fill(0,$m+1,0));
    for($i=$n-1;$i>=0;$i--)for($j=$m-1;$j>=0;$j--)$L[$i][$j]=$a[$i]===$b[$j]?$L[$i+1][$j+1]+1:max($L[$i+1][$j],$L[$i][$j+1]);
    $out=[];$i=0;$j=0;
    while($i<$n && $j<$m){
        if($a[$i]===$b[$j]){$out[]=['op'=>((int)$old[$i]['w']!==(int)$new[$j]['w'])?'chg':'same']+$new[$j];$i++;$j++;}
        elseif($L[$i+1][$j]>=$L[$i][$j+1]){$out[]=['op'=>'del']+$old[$i];$i++;}
        else{$out[]=['op'=>'add']+$new[$j];$j++;}
    }
    for(;$i<$n;$i++)$out[]=['op'=>'del']+$old[$i];
    for(;$j<$m;$j++)$out[]=['op'=>'add']+$new[$j];
    return $out;
}
