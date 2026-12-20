<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function bwt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function bwt_ready(){ return function_exists('bw_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('bidwren',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('bidwren',bwt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(bwt_view()==='app')wp_enqueue_script('bidwren-app',bwt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(bwt_asset('archivo.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(bwt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#F6F7F3">'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function bwt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function bwt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Bidwren home"><img src="<?=esc_url(bwt_asset('mark.svg'))?>" width="34" height="34" alt=""><span>bidwren</span></a>
<?php }
function bwt_nonce($action){
    wp_nonce_field('bw_form','bw_nonce',false);
    echo '<input type="hidden" name="bw_action" value="'.esc_attr($action).'">';
}
function bwt_error($action){
    $e=bwt_ready()?bw_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.bwt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function bwt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'B',0,1).mb_substr($parts[1]??'',0,1));
}
function bwt_avatar($name,$seed=0,$size=32){
    $tones=['#2354D3','#1F8A5B','#B7791F','#7A4FB5','#C2412D','#2F6F7E'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name.$seed))%6].';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html(bwt_initials($name)).'</span>';
}
function bwt_money($n){ return bwt_ready()?bw_money($n):'$'.number_format((float)$n); }

/* Which screen this request renders. */
function bwt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('bw_token'))return $view='quote';
    if(get_query_var('bw_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='cost-guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','cost-guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function bwt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(BW_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const BWT_REVIEWS=[
    ['Renée Castillo','Castillo Coatings','painting','San Antonio, TX','I used to type quotes at the kitchen table after dinner. Now I measure the rooms, pick the painting template and the client has it before I back out of the driveway.','Quotes out the same day'],
    ['Darnell Hughes','Hughes Deck & Fence','decks','Raleigh, NC','The price book is the part I didn\'t know I needed. When lumber went up I changed one rate and every new deck quote was right the next morning.','One rate change, every quote updated'],
    ['Kristin Albers','Albers Roofing','roofing','Omaha, NE','Seeing that a homeowner opened the quote twice is the best follow-up cue we have. We call that afternoon and close more of them.','Called back while it\'s still fresh'],
    ['Miguel Serrano','Serrano Concrete','concrete','Phoenix, AZ','Clients sign and pick a pour date from my open days. My calendar fills itself and nobody gets double-booked.','Start dates booked when they sign'],
    ['Joy Nakamura','Northline Electric','electrical','Spokane, WA','My estimators send their own quotes but can\'t touch the price book. That one rule ended a lot of awkward conversations about margins.','Estimators can\'t change rates'],
    ['Aaron Feld','Feld Drywall','drywall','Columbus, OH','I tried three invoicing apps that bolted quoting on. This one starts from the measurement, which is how we actually think about a job.','Built around the measurement'],
];
const BWT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for one user and 15 quotes a month. Every new workspace also gets a 14-day trial of Crew, with no card needed. When the trial ends you stay on Starter unless you choose a paid plan.'],
    ['How does the automatic pricing work?','You keep a price book of your own rates per square foot, linear foot, hour or item. A job template says which items a job uses and how much of each per unit measured. Enter the measurement and Bidwren fills in every line. You can still edit any line before sending.'],
    ['Can my client sign on their phone?','Yes. Each quote has a private link. Your client can read it, type their name to sign, and pick a start date from the days you work. They can also decline or ask for changes, and you get an alert either way.'],
    ['What can each team member do?','Owners run billing and the team. Admins manage every quote, the price book and settings. Estimators build and send their own quotes but can\'t change your rates. Viewers can look but not change anything.'],
    ['Can I change or cancel my plan?','Owners can switch plans or billing cycles from the Billing page at any time. Cancelling keeps your paid plan until the end of the period you paid for, then moves the workspace to Starter. Your quotes stay where they are.'],
    ['Do you take a cut of my jobs?','No. Plans are a flat monthly price. Bidwren never charges a percentage of the jobs you win.'],
];
// Category comparison. Bidwren rows describe this template; the other columns describe the category, not a named product.
const BWT_COMPARE=[
    ['Price lines from one measurement',[false,'partial',true,true]],
    ['Your own price book with costs and margins',['partial','partial',true,true]],
    ['Client signs on a phone',[false,true,'partial',true]],
    ['Client picks a start date when they accept',[false,false,false,true]],
    ['Alert when a client opens the quote',[false,'partial','partial',true]],
    ['Expiry reminders before a quote goes stale',[false,'partial',false,true]],
    ['Roles that stop estimators changing rates',[false,false,true,true]],
    ['Set up in an afternoon',[true,true,false,true]],
    ['Free plan for a solo contractor',[true,'partial',false,true]],
];
const BWT_COMPARE_COLS=['Spreadsheet and email','Invoicing app with quotes','Enterprise estimating suite','Bidwren'];

/* SEO */
function bwt_meta(){
    $view=bwt_view();
    $g=$view==='guide'?BW_GUIDES[bwt_guide_key()]??null:null;
    return match($view){
        'home'=>['Automated quotation tool for contractors','Bidwren builds contractor quotes from one measurement and your own price book, sends a link clients sign on their phone, and books the start date when they accept. Free for one user.'],
        'pricing'=>['Pricing for contractor quoting software','Bidwren pricing: Starter is free for one user, Crew is $49 a month for up to 5 users, Company is $119 a month for up to 15. Save 20% billed yearly. 14-day trial, no card.'],
        'compare'=>['Compare contractor quoting tools','How Bidwren compares with spreadsheets, invoicing apps that bolt on quotes, and enterprise estimating suites for small and mid-sized contractors.'],
        'reviews'=>['Contractor quoting software reviews','What painters, roofers, deck builders and electricians say about quoting with Bidwren.'],
        'demo'=>['Book a demo','Pick a 30 minute slot and we\'ll build one of your recent jobs as a Bidwren template with you.'],
        'guides'=>['Contractor cost guides for 2026','2026 cost guides for interior painting, drywall, decks, roofs, concrete patios and fences, with per-unit ranges and a calculator built on a real price book.'],
        'guide'=>$g?[$g['title'].' in 2026',$g['range_note']]:['Cost guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=bwt_view();
    if(in_array($v,['app','quote'],true))return $title;
    if($v==='home')return 'Bidwren | Automated quotation tool for contractors';
    if($v==='page' || $v==='404')return $title;
    return bwt_meta()[0].' | Bidwren';
});
add_action('wp_head',function(){
    $view=bwt_view();
    if(in_array($view,['app','quote','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=bwt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Bidwren"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(bwt_asset('photos/roofer.webp')).'"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Bidwren','url'=>home_url('/'),'logo'=>bwt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(BW_PLANS as $key=>$p)$offers[]=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['month'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>bw_url('pricing')];
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Bidwren','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','description'=>bwt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing'){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],BWT_FAQ)];
    }
    if($view==='guide' && ($key=bwt_guide_key())){
        $g=BW_GUIDES[$key];
        $graph[]=['@type'=>'Article','headline'=>$g['title'].' in 2026','description'=>$g['range_note'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Cost guides','item'=>bw_url('cost-guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>$g['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Bidwren product demo','provider'=>['@id'=>home_url('/#org')],'description'=>bwt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!bwt_ready())return;
    $view=bwt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && bw_org() && !bw_query('invite')){
        wp_safe_redirect(bw_app_url());
        exit;
    }
    if($view==='app' && $logged && !bw_org()){
        wp_safe_redirect(bw_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['bw-'.bwt_view()]));

// One editable quote line. The same markup is cloned by app.js for new lines.
function bwt_line_row($l){ ?>
<tr class="line" data-line>
    <td><input type="hidden" name="line_item[]" value="<?=(int)($l['item']??0)?>" data-f="item"><label><span class="sr">Description</span><input name="line_label[]" value="<?=esc_attr($l['label'])?>" data-f="label" required></label></td>
    <td><label><span class="sr">Quantity</span><input type="number" name="line_qty[]" min="0" step="any" inputmode="decimal" value="<?=esc_attr((float)$l['qty'])?>" data-f="qty"></label></td>
    <td><label><span class="sr">Unit</span><select name="line_unit[]" data-f="unit"><?php foreach(BW_UNITS as $u):?><option <?=selected($l['unit'],$u,false)?>><?=esc_html($u)?></option><?php endforeach?></select></label></td>
    <td><label><span class="sr">Rate</span><input type="number" name="line_rate[]" min="0" step="0.01" inputmode="decimal" value="<?=esc_attr((float)$l['rate'])?>" data-f="rate"></label></td>
    <td><label><span class="sr">Type</span><select name="line_kind[]" data-f="kind"><?php foreach(BW_KINDS as $k=>$label):?><option value="<?=esc_attr($k)?>" <?=selected($l['kind'],$k,false)?>><?=esc_html($label)?></option><?php endforeach?></select></label></td>
    <td class="num" data-amount><?=esc_html(bw_money(round((float)$l['qty']*(float)$l['rate'],2)))?></td>
    <td><button type="button" class="icon-btn" data-remove title="Remove line"><?=bwt_icon('x',17)?><span class="sr">Remove line</span></button></td>
</tr>
<?php }

/* Shared bits */
function bwt_alert_icon($kind){
    $map=['viewed'=>'eye','accepted'=>'circle-check','declined'=>'circle-x','changes'=>'message-square','expiring'=>'clock','expired'=>'triangle-alert','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico">'.bwt_icon($map[$kind]??'bell',17).'</span>';
}
function bwt_status($state){
    return '<span class="status s-'.esc_attr($state).'">'.esc_html(BW_STATES[$state]??$state).'</span>';
}
function bwt_check($v){
    if($v===true)return '<span class="yes">'.bwt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.bwt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.bwt_icon('x',18,'No').'</span>';
}
function bwt_guide_range($g){
    $fmt=fn($v)=>'$'.(floor($v)==$v?number_format($v):number_format($v,2));
    return $fmt($g['low']).' to '.$fmt($g['high']);
}
function bwt_guide_unit($g){ return $g['unit']==='job'?($g['per_label']??''):'per '.$g['unit']; }
// Plan cards are shared by the homepage, the pricing page and Billing.
function bwt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(BW_PLANS as $key=>$p):
        $featured=$key==='crew';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>">
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag">Most crews pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['month']):?>
                <b data-month="<?=(int)$p['month']?>" data-year="<?=(int)$p['year']?>">$<span><?=(int)$p['month']?></span></b>
                <span class="per">a month, flat<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for one user</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=bwt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=bwt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(bw_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php bwt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(bw_url('signup',['plan'=>$key]))?>"><?=$p['month']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function bwt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
