<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    remove_action('wp_head','rel_canonical');
    add_theme_support('html5',['style','script','search-form']);
});
function tlt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function tlt_ready(){ return function_exists('tl_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('tallyloop',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('tallyloop',tlt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(tlt_view()==='home'){
        wp_enqueue_script('recurveil-preview',tlt_asset('preview.js'),[],filemtime($dir.'/assets/preview.js'),['strategy'=>'defer','in_footer'=>true]);
    }
    if(tlt_view()==='app')wp_enqueue_script('tallyloop-app',tlt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion-dependent styles only apply once this class is set, so the page is complete without JavaScript.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    echo '<link rel="preload" href="'.esc_url(tlt_asset('inter.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(tlt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#08091b">'."\n";
},1);
add_action('wp',function(){
    if(in_array(tlt_view(),['app','pay'],true))remove_action('wp_head','_wp_render_title_tag');
});
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function tlt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function tlt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Recurveil home"><img src="<?=esc_url(tlt_asset('mark.svg'))?>" width="34" height="34" alt=""><span>Recurveil</span></a>
<?php }
function tlt_nonce($action){
    wp_nonce_field('tl_form','tl_nonce',false);
    echo '<input type="hidden" name="tl_action" value="'.esc_attr($action).'">';
}
function tlt_error($action){
    $e=tlt_ready()?tl_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.tlt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function tlt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'T',0,1).mb_substr($parts[1]??'',0,1));
}
function tlt_avatar($name,$seed=0,$size=32){
    $tones=['#0E766B','#3B5BDB','#B45309','#7C3AED','#C2255C','#0B7285'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name.$seed))%6].';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html(tlt_initials($name)).'</span>';
}

/* Which screen this request renders. */
function tlt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('tl_token'))return $view='pay';
    if(get_query_var('tl_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='metrics')return $view='metric';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','metrics'=>'metrics','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function tlt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(TL_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
// Fictional reviews written for this template. They are labelled on the page and never sent to structured data.
const TLT_REVIEWS=[
    ['Maya Okonkwo','Co-founder','Pathlight','saas','Austin, TX','We ran billing from a spreadsheet and a payment dashboard for two years. Recurveil gave us one number for MRR that the whole team agrees on.','One MRR number everyone trusts'],
    ['Daniel Ferreira','Founder','Grainbox','consumer','Lisbon','The first month with retries switched on, we won back eleven subscriptions that would have quietly cancelled. That paid for the year.','Eleven saves in the first month'],
    ['Priya Natarajan','Head of finance','Relaykit','api','Bengaluru','I give support people the Finance role and they can fix a customer\'s billing without touching our plans or prices. That was the whole reason we switched.','Roles that match how we work'],
    ['Sam Whitlock','Founder','Brief & Co.','service','Leeds','Our retainers renew on the 1st and the board shows me who hasn\'t paid by lunchtime. I used to find out a week later.','Late payers spotted the same day'],
    ['Lena Hoffmann','CEO','Fieldnote','media','Berlin','Members pay by link when they don\'t want to store a card. The hosted invoice page looks like ours, not like a payment company\'s.','Invoices that look like us'],
    ['Marcus Bell','COO','Stackwise','saas','Toronto','Board meetings used to start with an argument about churn. Now I export the movements and the conversation is about what to do next.','Churn the board can check'],
];
const TLT_FAQ=[
    ['Do you take a percentage of our revenue?','No. Recurveil is a flat monthly price per workspace. Your payment provider charges its own processing fees, but Recurveil never adds a percentage on top.'],
    ['Does Recurveil move money?','Recurveil runs the billing: your plans, subscriptions, renewal invoices, retries, reminders and MRR reporting. The money is taken by your payment provider once a developer connects it. Until then, everything runs in test mode, so you can try the whole flow safely.'],
    ['What happens when a customer\'s card fails?','The subscription moves to past due and the invoice is retried on the days you choose, 3, 5 and 7 days later by default. Each time, the customer gets an email with a link to pay. After the last try, Recurveil cancels the subscription or leaves it past due, whichever you prefer.'],
    ['Is there a free plan?','Yes. Seed is free for up to 50 live subscriptions and two team members. New workspaces include a 14-day Growth trial by default. You can also try Scale for 14 days. No card needed.'],
    ['Who on my team can do what?','Owners manage the team and the Recurveil plan. Admins manage everything else. Finance can add customers, change subscriptions and record payments, but not change your prices. Viewers can see everything and change nothing.'],
    ['Can I get the numbers into my accounting software?','On Growth and Scale you can export every invoice to CSV, ready to import into your accounting software or hand to your accountant.'],
];
// Category comparison. The other columns describe a kind of tool, not a named product.
const TLT_COMPARE_COLS=['Spreadsheet and manual invoices','Your payment processor\'s billing add-on','Enterprise revenue platform','Recurveil'];
const TLT_COMPARE=[
    ['MRR, churn and net retention without formulas',[false,'partial',true,true]],
    ['Retries and reminders for failed payments',[false,true,true,true]],
    ['A board of every subscription by status',[false,false,'partial',true]],
    ['Roles that keep finance, support and founders apart',['partial','partial',true,true]],
    ['A hosted invoice page customers pay from',[false,true,true,true]],
    ['A flat price with no cut of your revenue',[true,false,false,true]],
    ['CSV export for your accountant',[true,true,true,true]],
    ['Set up in an afternoon',[true,'partial',false,true]],
    ['A free plan before you have revenue',[true,true,false,true]],
];

/* SEO */
function tlt_meta(){
    $view=tlt_view();
    $g=$view==='metric'?TL_GUIDES[tlt_guide_key()]??null:null;
    return match($view){
        'home'=>['Subscription billing dashboard for startups','Recurveil runs subscription billing for startups: plans, renewals, invoices, failed-payment retries and an MRR dashboard your whole team can use. Free up to 50 subscriptions.'],
        'pricing'=>['Pricing for subscription billing software','Recurveil pricing: Seed is free up to 50 subscriptions, Growth is $59 a month, Scale is $149 a month. Save 20% billed yearly. No percentage of your revenue, 14-day trial, no card.'],
        'compare'=>['Compare subscription billing tools for startups','How Recurveil compares with spreadsheets, payment processor billing add-ons and enterprise revenue platforms for small and mid-sized startups.'],
        'reviews'=>['Subscription billing software reviews from founders','Read sample reviews about using Recurveil for SaaS, agencies and membership businesses.'],
        'demo'=>['Book a subscription billing demo','Pick a 30-minute slot and we\'ll set up your plans and first renewal in Recurveil with you.'],
        'metrics'=>['SaaS metric calculators: MRR, churn, LTV and NRR','Free calculators for subscription startups: MRR and ARR, churn rate, customer lifetime value, net revenue retention and failed payment recovery, with formulas and 2025 benchmarks.'],
        'metric'=>$g?[$g['title'],$g['meta']]:['SaaS metric calculator',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=tlt_view();
    if(in_array($v,['app','pay'],true))return $title;
    if($v==='home')return 'Recurveil | Subscription billing dashboard for startups';
    if($v==='page' || $v==='404')return $title;
    return tlt_meta()[0].' | Recurveil';
});
add_action('wp_head',function(){
    $view=tlt_view();
    if(in_array($view,['app','pay','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=tlt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Recurveil"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(tlt_asset('photos/summit.webp')).'"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Recurveil','url'=>home_url('/'),'logo'=>tlt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(TL_PLANS as $p)$offers[]=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['month'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>tl_url('pricing')];
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Recurveil','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Subscription billing','operatingSystem'=>'Web','description'=>tlt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],TLT_FAQ)];
    if($view==='metric' && ($key=tlt_guide_key())){
        $g=TL_GUIDES[$key];
        $graph[]=['@type'=>'WebApplication','name'=>$g['title'],'applicationCategory'=>'FinanceApplication','operatingSystem'=>'Web','offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD'],'url'=>get_permalink(),'publisher'=>['@id'=>home_url('/#org')]];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'SaaS metric calculators','item'=>tl_url('metrics')],
            ['@type'=>'ListItem','position'=>2,'name'=>$g['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Recurveil product walkthrough','provider'=>['@id'=>home_url('/#org')],'description'=>tlt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!tlt_ready())return;
    $view=tlt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && tl_org() && !tl_query('invite')){
        wp_safe_redirect(tl_app_url());
        exit;
    }
    if($view==='app' && $logged && !tl_org()){
        wp_safe_redirect(tl_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['tl-'.tlt_view()]));

/* Shared bits */
function tlt_status($state){
    return '<span class="pill s-'.esc_attr($state).'">'.esc_html(TL_SUB_STATES[$state]??$state).'</span>';
}
function tlt_inv_status($state){
    return '<span class="pill i-'.esc_attr($state).'">'.esc_html(TL_INV_STATES[$state]??$state).'</span>';
}
function tlt_alert_icon($kind){
    $map=['new'=>'sparkles','converted'=>'circle-check','paid'=>'banknote','recovered'=>'rotate-ccw','failed'=>'triangle-alert','churned'=>'trending-down','canceled'=>'circle-x',
        'paused'=>'circle-pause','trial'=>'timer','renewal'=>'calendar-clock','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico">'.tlt_icon($map[$kind]??'bell',17).'</span>';
}
function tlt_check($v){
    if($v===true)return '<span class="yes">'.tlt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.tlt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.tlt_icon('x',18,'No').'</span>';
}
function tlt_feed($alerts,$seen,$empty){ ?>
<ul class="feed">
<?php foreach($alerts as $a):?>
    <li class="k-<?=esc_attr(tl_meta($a,'kind'))?><?=$a->ID>$seen?' unread':''?>"><?=tlt_alert_icon(tl_meta($a,'kind'))?><a href="<?=esc_url(tl_alert_link($a))?>"><?=esc_html($a->post_title)?></a><time datetime="<?=esc_attr(get_post_time('c',true,$a))?>"><?=esc_html(tl_ago($a->post_date))?></time></li>
<?php endforeach; if(!$alerts):?><li class="empty"><?=esc_html($empty)?></li><?php endif?>
</ul>
<?php }
// Plan cards are shared by the homepage, the pricing page and Billing.
function tlt_plan_cards($current='',$form=false){
    $trial=$form && tl_meta(tl_org(),'status')==='trialing';
    $member=is_user_logged_in() && tl_org();
    ?>
<div class="plans">
    <?php foreach(TL_PLANS as $key=>$p):
        $featured=$key==='growth';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>">
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Automatic retries</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['month']):?>
                <b data-month="<?=(int)$p['month']?>" data-year="<?=(int)$p['year']?>">$<span><?=(int)$p['month']?></span></b>
                <span class="per">a month, flat<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">free while<br>you're small</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=tlt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key && (!$trial || !tl_can('billing.manage'))):?><p class="plan-current"><?=tlt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(tl_can('billing.manage')):?>
            <form method="post">
                <?php tlt_nonce('plan_change')?>
                <input type="hidden" name="tl_plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit"><?=$trial && $current===$key?'Activate':'Switch to'?> <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" data-plan-link href="<?=esc_url($member?tl_app_url('billing'):tl_url('signup',['plan'=>$key]))?>"><?=$member?'Manage billing':($p['month']?'Start 14-day trial':'Start free')?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function tlt_cycle_toggle($cycle="month"){ ?>
<div class="cycle" data-initial="<?=esc_attr($cycle)?>" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
// An SVG line for a series of numbers, used by the dashboard chart and the homepage.
function tlt_line_path($values,$w,$h,$pad=6){
    $values=array_values($values);
    $n=count($values);
    $max=max(1,max($values));$min=0;
    $pts=[];
    foreach($values as $i=>$v){
        $x=$n>1?$pad+($w-2*$pad)*$i/($n-1):$w/2;
        $y=$h-$pad-($h-2*$pad)*(($v-$min)/($max-$min));
        $pts[]=[round($x,1),round($y,1)];
    }
    $d='M'.implode(' L',array_map(fn($p)=>$p[0].' '.$p[1],$pts));
    $area=$d.' L'.end($pts)[0].' '.($h-$pad).' L'.$pts[0][0].' '.($h-$pad).' Z';
    return [$d,$area,$pts];
}
