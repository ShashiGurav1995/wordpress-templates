<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function dst_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function dst_ready(){ return function_exists('ds_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('daysprig',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('daysprig',dst_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(dst_view(),['app','kiosk'],true))wp_enqueue_script('daysprig-app',dst_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Reveal animations only hide content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(dst_asset('bricolage.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="preload" href="'.esc_url(dst_asset('figtree.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(dst_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#FBF8F1">'."\n";
    echo '<style>@font-face{font-family:"Bricolage";src:url('.esc_url(dst_asset('bricolage.woff2')).') format("woff2");font-weight:500 800;font-stretch:87.5% 100%;font-display:swap}@font-face{font-family:"Figtree";src:url('.esc_url(dst_asset('figtree.woff2')).') format("woff2");font-weight:400 800;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function dst_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark inline, so the stem can draw itself and the leaves can open.
function dst_mark($size=36){
    return '<svg class="mark" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="14" fill="#173A2E"/><path d="M7 15h34" stroke="#2E5E4B" stroke-width="2.2" stroke-linecap="round"/><rect x="12" y="5" width="4" height="7.5" rx="2" fill="#2E5E4B"/><rect x="32" y="5" width="4" height="7.5" rx="2" fill="#2E5E4B"/>'
        .'<path class="m-stem" pathLength="1" d="M16.5 41c.6-8.4 4.2-15.6 12.8-22.6" fill="none" stroke="#F6F1E4" stroke-width="2.6" stroke-linecap="round"/>'
        .'<path class="m-leaf m-l1" d="M18.4 31.6c-5.9.7-9.8-2.5-10.4-7.4 5.4-.9 9.7 1.8 10.4 7.4z" fill="#8ED6A4"/><path class="m-leaf m-l2" d="M21.7 25.3c.4-5.8 4.6-9.3 9.7-9.1.1 5.2-3.6 9.1-9.7 9.1z" fill="#8ED6A4"/><path class="m-leaf m-l3" d="M29.6 18.2c1.3-5.6 5.9-8.5 10.6-7.6-.6 5.1-4.7 8.5-10.6 7.6z" fill="#FFB938"/></svg>';
}
function dst_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Daysprig home"><?=dst_mark(34)?><span>daysprig</span></a>
<?php }
function dst_nonce($action){
    wp_nonce_field('ds_form','ds_nonce',false);
    echo '<input type="hidden" name="ds_action" value="'.esc_attr($action).'">';
}
function dst_error($action){
    $e=dst_ready()?ds_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.dst_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function dst_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'D',0,1).mb_substr($parts[1]??'',0,1));
}
function dst_avatar($name,$seed=0,$size=32){
    $tones=['#1F6B4A','#3B78DE','#B9761A','#8B5CF6','#C9415F','#0F7F8A','#5B6B2E'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name.$seed))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(dst_initials($name)).'</span>';
}

/* Which screen this request renders. */
function dst_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('ds_kiosk'))return $view='kiosk';
    if(get_query_var('ds_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function dst_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(DS_GUIDES[$p->post_name])?$p->post_name:'';
}
function dst_guide_title($key){
    $g=DS_GUIDES[$key];
    return $key==='federal-holidays'?'US federal holidays '.ds_guide_year():$g['title'];
}

/* Marketing content */
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const DST_REVIEWS=[
    ['Maribel Ortega','Ortega Family Bakery','cafe','San Antonio, TX','We had a paper calendar taped inside the flour closet. Now the bakers ask for days off on their phones and I approve them between batches. Nobody has double-booked Christmas week since.','No more calendar in the flour closet'],
    ['Dr. Samuel Price','Lakeside Family Dental','clinic','Madison, WI','The coverage rule is the feature I didn\'t know I needed. We can\'t have three hygienists off on the same day, and Daysprig warns me before I approve the request that would do it.','Coverage checked before I say yes'],
    ['Tasha Greene','Copper & Comb Studio','salon','Atlanta, GA','My stylists are booked months out, so they plan time off early. They can see their balance and the team calendar themselves, which ended a lot of "can I check something with you" messages.','Balances people can see for themselves'],
    ['Will Brandt','Brandt Cabinetry','trades','Spokane, WA','The shop tablet by the door is the time clock. Four digits in, four digits out. At the end of the month I export the CSV and hand it to our bookkeeper.','Shop tablet as the time clock'],
    ['Noor Haddad','Fig Leaf Kitchen','restaurant','Dearborn, MI','Line cooks call in sick at 6am. My kitchen manager logs it from her phone and it\'s on the calendar before service. The missed clock-out alerts alone saved us an afternoon of timesheet fixes every week.','Sick calls logged before service'],
    ['Jess Moreno','Northwind Books','retail','Burlington, VT','Five of us, so it\'s free, and it still does more than the spreadsheet did. Holidays came pre-filled and the day count skips weekends on its own.','Free for our five-person shop'],
    ['Ellie Park','Paper Kite Studio','agency','Austin, TX','Half of us are remote. I wanted something lighter than an HR suite that still showed who is working today. That\'s the dashboard, right at the top.','Who\'s working today, at a glance'],
    ['Ruth Adeyemi','Eastside Food Pantry','nonprofit','Columbus, OH','Our staff and long-term volunteers clock in at the front desk kiosk. Grant reports need hours, and now I have them by person and by week without chasing anyone.','Hours ready for grant reports'],
];
const DST_FAQ=[
    ['Is there a free plan?','Yes. Sprout is free for up to five people, with three leave types, requests and approvals, a shared calendar and clocking in from a phone. Every new workspace also gets a 14-day trial of Team, with no card needed.'],
    ['How does per-person pricing work?','You pay for each person who has joined your workspace, at the plan\'s price per person. Invites are free until they\'re accepted. Billed yearly, every plan costs 20% less.'],
    ['Do we need a time clock?','No. People clock in and out from their own phone or computer. On Grove you can also turn any tablet into a shared kiosk where people clock in with a four-digit PIN.'],
    ['Can sick days skip the approval step?','Yes. Each leave type has its own allowance, color and approval setting. Sick leave starts without approval, so a sick call goes straight on the calendar and the approvers get an alert.'],
    ['Can managers approve only their own team?','On Team and Grove, yes. Owners and admins approve anyone. A manager approves requests from people on their own team and sees that team\'s timesheets.'],
    ['Does Daysprig handle state leave laws for us?','No. Daysprig tracks the policy you set: allowances, holidays and who approves. Paid sick leave rules differ by state and city, so check what applies where you are and set your allowances to match.'],
    ['Can I cancel?','Owners can switch plans or cancel from the Billing page at any time. A cancelled plan stays active until the end of the period you paid for, then the workspace moves to Sprout. Your history stays.'],
];
// Category comparison. The Daysprig column describes this template; the others describe a category, not a named product.
const DST_COMPARE=[
    ['Request leave from a phone, approve in one tap',[false,'partial',true,true]],
    ['Balances that update themselves',[false,'partial',true,true]],
    ['Calendar of who\'s off, shared with the team',['partial',false,true,true]],
    ['Clock in and out from any phone',[false,true,true,true]],
    ['Shared tablet kiosk with PINs',[false,true,'partial',true]],
    ['Limit how many people are off at once',[false,false,'partial',true]],
    ['Managers approve only their own team',[false,false,true,true]],
    ['Late and missed clock-out alerts',[false,'partial','partial',true]],
    ['Set up in under an hour',[true,'partial',false,true]],
    ['Free for up to five people',[true,false,false,true]],
];
const DST_COMPARE_COLS=['Paper calendar and spreadsheet','Payroll add-on time clock','Full HR suite','Daysprig'];

/* SEO */
function dst_meta(){
    $view=dst_view();
    $g=$view==='guide' && dst_guide_key()?DS_GUIDES[dst_guide_key()]:null;
    return match($view){
        'home'=>['Leave and attendance tool for small teams','Daysprig lets small teams request time off, approve it in one tap and clock in from a phone or a shared tablet. Balances, holidays and a who\'s-off calendar update themselves. Free for up to 5 people.'],
        'pricing'=>['Pricing for leave and attendance software','Daysprig is free for up to 5 people. Team is $4 per person a month and Grove is $7 per person a month, or 20% less billed yearly. 14-day trial, no card.'],
        'compare'=>['Compare leave and attendance tools for small teams','How Daysprig compares with a paper calendar and spreadsheet, a payroll add-on time clock and a full HR suite for teams of 3 to 50.'],
        'reviews'=>['Leave and attendance software reviews','What cafés, clinics, salons, workshops and shops say about tracking time off and attendance with Daysprig.'],
        'demo'=>['Book a demo','Pick a 20-minute slot and we\'ll set up your leave types, holidays and team in Daysprig with you.'],
        'guides'=>['Leave and attendance guides for small businesses','A PTO accrual calculator, a leave policy template, the US federal holiday calendar and a plain guide to attendance records for small teams.'],
        'guide'=>$g?[dst_guide_title(dst_guide_key()),$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=dst_view();
    if(in_array($v,['app','kiosk'],true))return $title;
    if($v==='home')return 'Daysprig | Leave and attendance tool for small teams';
    if($v==='page' || $v==='404')return $title;
    return dst_meta()[0].' | Daysprig';
});
add_action('wp_head',function(){
    $view=dst_view();
    if(in_array($view,['app','kiosk','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=dst_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Daysprig"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(dst_asset('photos/cafe.webp')).'"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Daysprig','url'=>home_url('/'),'logo'=>dst_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(DS_PLANS as $key=>$p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['seat'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>ds_url('pricing')];
            if($p['seat'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['seat'],'priceCurrency'=>'USD','unitText'=>'per person per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Daysprig','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Leave and attendance management','operatingSystem'=>'Web','description'=>dst_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],DST_FAQ)];
    if($view==='guide' && ($key=dst_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>dst_guide_title($key),'description'=>DS_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>ds_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>DS_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Daysprig product demo','provider'=>['@id'=>home_url('/#org')],'description'=>dst_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!dst_ready())return;
    $view=dst_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && ds_org() && !ds_query('invite')){
        wp_safe_redirect(ds_app_url());
        exit;
    }
    if($view==='app' && $logged && !ds_org()){
        wp_safe_redirect(ds_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['ds-'.dst_view()]));

/* Shared bits */
function dst_alert_icon($kind){
    $map=['requested'=>'inbox','approved'=>'circle-check','declined'=>'circle-x','cancelled'=>'calendar-x','logged'=>'thermometer','late'=>'clock','missed'=>'triangle-alert','timesheet'=>'pencil','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico">'.dst_icon($map[$kind]??'bell',17).'</span>';
}
function dst_alert_link($a){
    if(ds_meta($a,'leave'))return ds_app_url('leave',ds_meta($a,'leave'));
    $l=ds_meta($a,'link');
    return $l?ds_app_url($l):ds_app_url('alerts');
}
function dst_state($state){
    return '<span class="state st-'.esc_attr($state).'">'.esc_html(DS_STATES[$state]??$state).'</span>';
}
function dst_type_chip($org,$key,$short=false){
    $t=ds_type($org,$key);
    if(!$t)return '<span class="chip">'.esc_html($key).'</span>';
    return '<span class="chip" style="--c:'.esc_attr(ds_color($t['color'])).'">'.dst_icon($t['icon']??'sun',14).($short?'':esc_html($t['label'])).'</span>';
}
function dst_check($v){
    if($v===true)return '<span class="yes">'.dst_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.dst_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.dst_icon('x',18,'No').'</span>';
}
function dst_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function dst_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(DS_PLANS as $key=>$p):
        $featured=$key==='team';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-reveal>
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['seat']):?>
                <b data-month="<?=esc_attr(dst_price($p['seat']))?>" data-year="<?=esc_attr(dst_price($p['seat_year']))?>">$<span><?=esc_html(dst_price($p['seat']))?></span></b>
                <span class="per">per person a month<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for up to five people</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=dst_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=dst_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(ds_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php dst_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(ds_url('signup',['plan'=>$key]))?>"><?=$p['seat']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function dst_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
// Splits a headline into words so they can rise in one after another.
function dst_words($text){
    $out=[];
    foreach(preg_split('/(\s+)/',$text) as $i=>$w)$out[]='<span class="w"><span style="--i:'.$i.'">'.esc_html($w).'</span></span>';
    return implode(' ',$out);
}
