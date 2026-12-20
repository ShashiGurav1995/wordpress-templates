<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function cwt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function cwt_ready(){ return function_exists('cw_org'); }

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('chimewell',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('chimewell',cwt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(in_array(cwt_view(),['app','survey'],true))wp_enqueue_script('chimewell-app',cwt_asset('app.js'),[],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Reveal animations only hide content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    foreach(['bricolage.woff2','figtree.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(cwt_asset($f)).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(cwt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#F7F5F0">'."\n";
    echo '<style>@font-face{font-family:"Bricolage Grotesque";src:url('.esc_url(cwt_asset('bricolage.woff2')).') format("woff2");font-weight:400 800;font-display:swap}@font-face{font-family:"Figtree";src:url('.esc_url(cwt_asset('figtree.woff2')).') format("woff2");font-weight:400 800;font-display:swap}@font-face{font-family:"Figtree";font-style:italic;src:url('.esc_url(cwt_asset('figtree-italic.woff2')).') format("woff2");font-weight:400 600;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function cwt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    if(!isset($icons[$name]) && defined('WP_DEBUG') && WP_DEBUG)error_log('Chimewell: no icon named "'.$name.'" in assets/icons.json');
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark inline, so its bars can rise and its chime can ring: a speech bubble holding a small bar chart, with two sound arcs.
function cwt_mark($size=36){
    return '<svg class="mark" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="13" fill="#0B3B3A"/>'
        .'<path class="m-bubble" d="M10 13.5A4.5 4.5 0 0 1 14.5 9h15A4.5 4.5 0 0 1 34 13.5v12a4.5 4.5 0 0 1-4.5 4.5H19l-6.2 5.4c-.7.6-1.8.1-1.8-.8V30.2A4.5 4.5 0 0 1 10 26z" fill="#F7F5F0"/>'
        .'<rect class="m-bar b1" x="15" y="20" width="3.6" height="6" rx="1.4" fill="#0F6E6A"/><rect class="m-bar b2" x="20.2" y="16.5" width="3.6" height="9.5" rx="1.4" fill="#0F6E6A"/><rect class="m-bar b3" x="25.4" y="13" width="3.6" height="13" rx="1.4" fill="#F2A93B"/>'
        .'<path class="m-ring r1" d="M36.5 17.5a6 6 0 0 1 0 8" fill="none" stroke="#F2A93B" stroke-width="2.4" stroke-linecap="round"/><path class="m-ring r2" d="M39.6 14.2a10.5 10.5 0 0 1 0 14.6" fill="none" stroke="#7FC8BE" stroke-width="2.2" stroke-linecap="round"/></svg>';
}
function cwt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Chimewell home"><?=cwt_mark(34)?><span>chimewell</span></a>
<?php }
function cwt_nonce($action){
    wp_nonce_field('cw_form','cw_nonce',false);
    echo '<input type="hidden" name="cw_action" value="'.esc_attr($action).'">';
}
function cwt_error($action){
    $e=cwt_ready()?cw_error($action):'';
    if($e)echo '<p class="form-error" role="alert">'.cwt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';
}
function cwt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',(string)$name)));
    return mb_strtoupper(mb_substr($parts[0]??'C',0,1).mb_substr($parts[1]??'',0,1));
}
function cwt_avatar($name,$seed=0,$size=32){
    $tones=['#0F6E6A','#E0546B','#B45309','#5B5BD6','#2F9E6B','#0E7490','#9D4EDD'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name.$seed))%7].';--s:'.(int)$size.'px" title="'.esc_attr($name).'" aria-hidden="true">'.esc_html(cwt_initials($name)?:'?').'</span>';
}

/* Which screen this request renders. */
function cwt_view(){
    static $view;
    if($view)return $view;
    if(get_query_var('cw_survey'))return $view='survey';
    if(get_query_var('cw_app'))return $view='app';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_parent && get_post_field('post_name',$p->post_parent)==='guides')return $view='guide';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','book-a-demo'=>'demo','guides'=>'guides','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function cwt_guide_key(){
    $p=get_queried_object();
    return $p instanceof WP_Post && isset(CW_GUIDES[$p->post_name])?$p->post_name:'';
}

/* Marketing content */
// Fictional testimonials written for this template. They are labelled on the page and never sent to structured data.
const CWT_REVIEWS=[
    ['Hannah Ito','Two Kettles Café, two locations','hospitality','Tacoma, WA','We had a QR code on every receipt and a spreadsheet nobody opened. Now the dashboard tells me which café had a slow Saturday before the regulars stop coming.','The spreadsheet nobody opened'],
    ['Marcus Bell','Bell & Sons Plumbing','home','Columbus, OH','Every job ends with a text asking for a score. If anyone answers 6 or lower, my phone buzzes and I call them that afternoon. Our Google rating went from 4.1 to 4.7 in a year.','A call the same afternoon'],
    ['Dr. Leila Haddad','Juniper Family Dental','health','Boise, ID','The wait time topic lit up in March. We moved two hygienist shifts, and you can see the line on the chart go back down. That chart went into our partner meeting as is.','The chart that went to the partners'],
    ['Owen Price','Fieldnote Books','retail','Asheville, NC','I import our online reviews once a month with the CSV. Shipping complaints get tagged on their own, so I finally know it\'s the courier and not us.','It was the courier'],
    ['Ana Souza','Lumen Studio Salon','beauty','San Diego, CA','The agent role is perfect for my front desk. They reply to every unhappy client, but they can\'t touch billing or delete anything.','Front desk replies, nothing more'],
    ['Raj Mehta','Tallow & Thread, online shop','retail','Austin, TX','Starter was free for our first few months of surveys. When we added a second warehouse we upgraded, and nothing had to be set up again.','Free until we grew'],
    ['Claire Dubois','Northwind Tutoring','education','Minneapolis, MN','Parents fill in a CSAT after each month. The topic list shows that homework help matters more to them than price, which changed how we sell.','Parents care about homework'],
    ['Ben Carter','Carter HVAC','home','Raleigh, NC','Our top complaint was "technician arrived late" and I had no idea. We now text an arrival window and the complaints stopped within six weeks.','The late-technician problem'],
    ['Sofia Romano','Pane Bakery','hospitality','Providence, RI','The urgent words rule caught an allergy comment on a Sunday. I saw it within minutes and called the customer before lunch. That alone paid for the year.','Caught on a Sunday'],
    ['Tom Nguyen','Brightpath Apps','software','Denver, CO','We send NPS in the app every quarter. Feature requests get their own topic, and the export goes straight into our roadmap sheet.','Feature requests, sorted'],
    ['Grace Kim','Kim Physical Therapy','health','Portland, OR','Viewers can read the dashboard but not see patient emails. That made our privacy officer happy and let the whole clinic see the numbers.','The whole clinic sees the numbers'],
    ['Diego Ramos','Ramos Landscaping','home','Phoenix, AZ','I closed the loop on every detractor last year. Eleven of them hired us again. I keep the reply templates from the guides pinned on my phone.','Eleven came back'],
];
const CWT_FAQ=[
    ['Is there a free plan?','Yes. Starter is free for up to 150 responses a month, 3 teammates and one NPS or CSAT survey link, with automatic tagging, the dashboard and replies. Every new workspace also gets a 14-day Growth trial, with no card needed.'],
    ['What counts as a response?','Any piece of feedback received in a calendar month: a survey answer, a comment you add by hand or a row you import with a date in that month. Older imported rows don\'t count. If you run out, survey links pause politely until the next month or an upgrade.'],
    ['How does the tagging work?','Each comment gets a sentiment (positive, neutral or negative) from a word list that understands "not good" and "really slow", blended with the score. Topics come from keywords you control, like "wait*" or "mobile order". It runs on your own site, so comments never go to an outside AI service, and anyone can correct a tag by hand.'],
    ['Do customers need an account to answer?','No. A survey link opens on any phone. Put it on receipts, in a text after a visit, or as 0 to 10 buttons in an email; each button opens the survey with that score already picked.'],
    ['Can I bring in Google or Yelp reviews?','On Growth and Scale you can import any CSV with a comment or score column, such as a review export or a typed-up stack of comment cards. Chimewell tags and charts them with everything else.'],
    ['Who can see customer emails?','Owners, admins, analysts and agents. The Viewer role sees the dashboard and every comment, but customer names and email addresses are hidden, which suits investors, area managers and part-time staff.'],
    ['Can I cancel?','Owners can change plans or cancel from Billing at any time. A cancelled plan stays active until the end of the period you paid for, then moves to Starter. Your feedback stays.'],
    ['Is NPS a trademark?','Yes. Net Promoter, NPS and Net Promoter Score are trademarks of Bain & Company, Inc., NICE Systems, Inc. and Fred Reichheld. Chimewell isn\'t affiliated with them; it calculates the score the standard way.'],
];
// Category comparison. The Chimewell column describes this template; the others describe a category, not a named product.
const CWT_COMPARE=[
    ['NPS and CSAT survey links that work on any phone',['partial',true,true,true]],
    ['Comments tagged by topic and sentiment as they arrive',[false,false,true,true]],
    ['Topics and keywords you can read and change',[true,false,'partial',true]],
    ['Alerts for low scores, urgent words and topic spikes',[false,'partial',true,true]],
    ['Assign, reply and close the loop with the customer',[false,false,true,true]],
    ['Trend charts by location and channel',['partial','partial',true,true]],
    ['Roles, including read-only viewers without customer emails',[false,'partial',true,true]],
    ['Online reviews and comment cards in the same place',['partial',false,true,true]],
    ['Set up in an afternoon',[true,true,false,true]],
    ['Free for your first 150 responses a month',[true,'partial',false,true]],
];
const CWT_COMPARE_COLS=['Spreadsheets','Survey form builders','Enterprise CX suites','Chimewell'];

/* SEO */
function cwt_meta(){
    $view=cwt_view();
    $g=$view==='guide' && cwt_guide_key()?CW_GUIDES[cwt_guide_key()]:null;
    return match($view){
        'home'=>['Customer feedback analytics dashboard','Chimewell collects NPS and CSAT feedback, tags every comment by topic and sentiment, alerts you when a customer is unhappy and helps you reply. Built for small and mid-sized businesses. Free for 150 responses a month.'],
        'pricing'=>['Pricing for customer feedback analytics','Chimewell is free for 150 responses a month. Growth is $39 a month and Scale is $99 a month, or 20% less billed yearly. 14-day trial, no card.'],
        'compare'=>['Compare customer feedback analytics tools','How Chimewell compares with spreadsheets, survey form builders and enterprise customer experience suites for a small or mid-sized business.'],
        'reviews'=>['Customer feedback software reviews','What cafés, clinics, home service companies, shops, salons and software teams say about measuring NPS and acting on feedback with Chimewell.'],
        'demo'=>['Book a demo','Pick a 25-minute slot and we\'ll set up your first survey link and tag your real customer comments with you, live.'],
        'guides'=>['Customer feedback guides','Free NPS, CSAT and survey sample size calculators, plus a guide and reply writer for answering negative customer feedback.'],
        'guide'=>$g?[$g['title'],$g['desc']]:['Guide',''],
        'login'=>['Log in',''],
        'signup'=>['Start free',''],
        default=>[wp_get_document_title(),'']
    };
}
add_filter('pre_get_document_title',function($title){
    $v=cwt_view();
    if($v==='survey' && cwt_ready()){
        $s=cw_survey_by_token();
        return $s?cw_name((int)cw_meta($s,'org')).' | Quick survey':'Survey not found';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Chimewell | Customer feedback analytics dashboard';
    if($v==='page' || $v==='404')return $title;
    return cwt_meta()[0].' | Chimewell';
});
add_action('wp_head',function(){
    $view=cwt_view();
    if(in_array($view,['app','survey','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=cwt_meta();
    $url=$view==='home'?home_url('/'):get_permalink();
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Chimewell"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(cwt_asset('og.jpg')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Chimewell','url'=>home_url('/'),'logo'=>cwt_asset('mark.svg')]];
    if(in_array($view,['home','pricing'],true)){
        $offers=[];
        foreach(CW_PLANS as $p){
            $o=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['price'],'priceCurrency'=>'USD','description'=>$p['blurb'],'url'=>cw_url('pricing')];
            if($p['price'])$o['priceSpecification']=['@type'=>'UnitPriceSpecification','price'=>(string)$p['price'],'priceCurrency'=>'USD','unitText'=>'per workspace per month'];
            $offers[]=$o;
        }
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Chimewell','applicationCategory'=>'BusinessApplication','applicationSubCategory'=>'Customer feedback analytics','operatingSystem'=>'Web','description'=>cwt_meta()[1],'offers'=>$offers,'publisher'=>['@id'=>home_url('/#org')]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],CWT_FAQ)];
    if($view==='guide' && ($key=cwt_guide_key())){
        $graph[]=['@type'=>'Article','headline'=>CW_GUIDES[$key]['title'],'description'=>CW_GUIDES[$key]['desc'],'author'=>['@id'=>home_url('/#org')],'publisher'=>['@id'=>home_url('/#org')],'dateModified'=>get_post_modified_time('c',true),'mainEntityOfPage'=>get_permalink()];
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Guides','item'=>cw_url('guides')],
            ['@type'=>'ListItem','position'=>2,'name'=>CW_GUIDES[$key]['short'],'item'=>get_permalink()]]];
    }
    if($view==='demo')$graph[]=['@type'=>'Service','name'=>'Chimewell product demo','provider'=>['@id'=>home_url('/#org')],'description'=>cwt_meta()[1]];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards: members land in the app, people without a workspace land on signup. */
add_action('template_redirect',function(){
    if(!cwt_ready())return;
    $view=cwt_view();
    $logged=is_user_logged_in();
    if(in_array($view,['login','signup'],true) && $logged && cw_org() && !cw_query('invite')){
        wp_safe_redirect(cw_app_url());
        exit;
    }
    if($view==='app' && $logged && !cw_org()){
        wp_safe_redirect(cw_url('signup'));
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['cw-'.cwt_view()]));

/* Shared bits */
function cwt_alert_icon($kind){
    $map=['rule'=>'bell-ring','assigned'=>'user-round-check','team'=>'user-plus','billing'=>'credit-card'];
    return '<span class="a-ico">'.cwt_icon($map[$kind]??'bell',17).'</span>';
}
function cwt_alert_link($a){
    $i=(int)cw_meta($a,'item');
    if($i)return cw_app_url('item',$i);
    return match((string)cw_meta($a,'kind')){'billing'=>cw_app_url('billing'),'team'=>cw_app_url('team'),default=>cw_app_url('alerts')};
}
function cwt_status($status){
    return '<span class="status st-'.esc_attr($status).'">'.esc_html(CW_STATUSES[$status]??$status).'</span>';
}
function cwt_score($row){
    if($row->score===null)return '<span class="score s-none" title="Comment only">'.cwt_icon('message-square-text',15).'</span>';
    $seg=cw_segment($row);
    return '<span class="score s-'.esc_attr($seg).'" title="'.esc_attr(ucfirst($seg)).'"><b>'.(int)$row->score.'</b><small>/'.($row->kind==='nps'?10:5).'</small></span>';
}
function cwt_sentiment($s,$label=true){
    $s=(int)$s;
    [$cls,$ico,$txt]=$s>0?['pos','smile','Positive']:($s<0?['neg','frown','Negative']:['neu','meh','Neutral']);
    return '<span class="senti se-'.$cls.'" title="'.$txt.'">'.cwt_icon($ico,15).($label?'<span>'.$txt.'</span>':'').'</span>';
}
function cwt_topic_chips($keys,$topics,$link=false){
    $out='';
    foreach($keys as $k){
        if(!isset($topics[$k]))continue;
        $t=$topics[$k];
        $chip='<span class="chip" style="--c:'.esc_attr($t['color']).'">'.esc_html($t['name']).'</span>';
        $out.=$link?'<a href="'.esc_url(cw_app_url('feedback',0,['topic'=>$k])).'">'.$chip.'</a>':$chip;
    }
    return $out;
}
function cwt_channel($ch){
    $c=CW_CHANNELS[$ch]??['Other','circle-dot'];
    return '<span class="chan">'.cwt_icon($c[1],14).esc_html($c[0]).'</span>';
}
// Comment text with topic keywords marked, so people see why it was tagged.
function cwt_highlight($text,$topics,$keys){
    $words=[];
    foreach($keys as $k)if(isset($topics[$k]))foreach($topics[$k]['words'] as $w)$words[]=$w;
    $hits=$words?cw_word_hits($text,$words):[];
    $out='';$pos=0;
    foreach($hits as [$s,$l]){
        $out.=esc_html(substr($text,$pos,$s-$pos)).'<mark>'.esc_html(substr($text,$s,$l)).'</mark>';
        $pos=$s+$l;
    }
    return $out.esc_html(substr($text,$pos));
}
function cwt_delta($n,$suffix='',$invert=false){
    if($n===null)return '';
    $good=$invert?$n<0:$n>0;
    $cls=$n==0?'flat':($good?'up':'down');
    return '<span class="delta d-'.$cls.'">'.cwt_icon($n>0?'trending-up':($n<0?'trending-down':'minus'),14).($n>0?'+':'').esc_html($n.$suffix).'</span>';
}
/* Charts are SVG drawn on the server; CSS draws the lines in and grows the bars. */
function cwt_trend_chart($points,$opts=[]){
    $w=$opts['w']??720;$h=$opts['h']??230;$pad=[18,14,30,36];
    $vals=array_values(array_filter(array_map(fn($p)=>$p['nps'],$points),fn($v)=>$v!==null));
    $maxN=max(1,...array_map(fn($p)=>$p['n'],$points));
    if(!$points)return '';
    $lo=$vals?min(0,floor((min($vals)-10)/20)*20):-20;$hi=$vals?min(100,max(40,ceil((max($vals)+10)/20)*20)):60;
    $gs=20;
    if($hi-$lo>120){$gs=50;$lo=floor($lo/50)*50;$hi=ceil($hi/50)*50;}
    $lo=max(-100,$lo);$hi=min(100,$hi);
    $cw=$w-$pad[3]-$pad[1];$ch=$h-$pad[0]-$pad[2];
    $n=count($points);
    $x=fn($i)=>$pad[3]+($n===1?$cw/2:$i*$cw/($n-1));
    $y=fn($v)=>$pad[0]+($hi-$v)/($hi-$lo)*$ch;
    $svg='<svg class="trend" viewBox="0 0 '.$w.' '.$h.'" role="img" aria-label="'.esc_attr($opts['label']??'NPS over time').'" preserveAspectRatio="none">';
    for($g=$lo;$g<=$hi;$g+=$gs){
        $svg.='<line class="grid'.($g===0?' zero':'').'" x1="'.$pad[3].'" x2="'.($w-$pad[1]).'" y1="'.round($y($g),1).'" y2="'.round($y($g),1).'"/><text class="ax" x="'.($pad[3]-8).'" y="'.round($y($g)+4,1).'" text-anchor="end">'.$g.'</text>';
    }
    $bw=max(3,min(22,$cw/$n*0.55));
    foreach($points as $i=>$p){
        $bh=$p['n']/$maxN*($ch*0.42);
        $svg.='<rect class="vol" style="--i:'.$i.'" x="'.round($x($i)-$bw/2,1).'" y="'.round($pad[0]+$ch-$bh,1).'" width="'.round($bw,1).'" height="'.round(max(0,$bh),1).'" rx="2"><title>'.esc_html($p['label'].': '.$p['n'].' responses').'</title></rect>';
    }
    $d='';$dots='';$area='';$first=null;$last=null;
    foreach($points as $i=>$p){
        if($p['nps']===null)continue;
        $px=round($x($i),1);$py=round($y($p['nps']),1);
        $d.=($d===''?'M':'L').$px.' '.$py.' ';
        $first??=$px;$last=$px;
        $dots.='<circle class="dot" style="--i:'.$i.'" cx="'.$px.'" cy="'.$py.'" r="3.6"><title>'.esc_html($p['label'].': NPS '.$p['nps'].' ('.$p['nps_n'].')').'</title></circle>';
    }
    if($d){
        $base=round($y(max($lo,0)),1);
        $svg.='<path class="area" d="'.$d.'L'.$last.' '.$base.' L'.$first.' '.$base.' Z"/>';
        $svg.='<path class="line" pathLength="1" d="'.trim($d).'"/>'.$dots;
    }
    $step=max(1,(int)ceil($n/8));
    foreach($points as $i=>$p)if(($i%$step===0 && ($i===$n-1 || $n-1-$i>=$step*0.6)) || $i===$n-1)$svg.='<text class="ax" x="'.round($x($i),1).'" y="'.($h-8).'" text-anchor="middle">'.esc_html($p['label']).'</text>';
    return $svg.'</svg>';
}
function cwt_donut($parts,$center='',$sub=''){
    $total=max(1,array_sum(array_column($parts,'n')));
    $svg='<div class="donut"><svg viewBox="0 0 42 42" aria-hidden="true"><circle class="d-track" cx="21" cy="21" r="15.9"/>';
    $off=0;
    foreach($parts as $i=>$p){
        $len=$p['n']/$total*100;
        if($len<=0)continue;
        $svg.='<circle class="d-seg" style="--c:'.$p['color'].';--len:'.round($len,2).';--off:'.round(-$off,2).';--i:'.$i.'" cx="21" cy="21" r="15.9" pathLength="100"/>';
        $off+=$len;
    }
    return $svg.'</svg><p><b>'.esc_html($center).'</b><span>'.esc_html($sub).'</span></p></div>';
}
function cwt_spark($vals,$w=96,$h=28){
    $vals=array_values(array_filter($vals,fn($v)=>$v!==null));
    if(count($vals)<2)return '';
    $lo=min($vals);$hi=max($vals);$span=max(1,$hi-$lo);
    $pts=[];
    foreach($vals as $i=>$v)$pts[]=round($i*$w/(count($vals)-1),1).','.round($h-2-($v-$lo)/$span*($h-4),1);
    return '<svg class="spark" viewBox="0 0 '.$w.' '.$h.'" aria-hidden="true"><polyline pathLength="1" points="'.implode(' ',$pts).'"/></svg>';
}
function cwt_check($v){
    if($v===true)return '<span class="yes">'.cwt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.cwt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.cwt_icon('x',18,'No').'</span>';
}
function cwt_price($n){
    $n=(float)$n;
    return floor($n)==$n?number_format($n):number_format($n,2);
}
// Plan cards are shared by the homepage, the pricing page and Billing.
function cwt_plan_cards($current='',$form=false){ ?>
<div class="plans" data-plans>
    <?php foreach(CW_PLANS as $key=>$p):
        $featured=$key==='growth';?>
    <article class="plan<?=$featured?' featured':''?><?=$current===$key?' current':''?>" data-reveal>
        <header>
            <h3><?=esc_html($p['name'])?></h3>
            <?php if($featured):?><span class="plan-flag"><?=cwt_icon('sparkles',14)?>Most teams pick this</span><?php endif?>
            <p><?=esc_html($p['blurb'])?></p>
        </header>
        <p class="price">
            <?php if($p['price']):?>
                <b data-month="<?=esc_attr(cwt_price($p['price']))?>" data-year="<?=esc_attr(cwt_price($p['price_year']))?>">$<span><?=esc_html(cwt_price($p['price']))?></span></b>
                <span class="per">a month for the workspace<br><span data-cycle-note>billed monthly</span></span>
            <?php else:?><b>$0</b><span class="per">forever<br>for 150 responses a month</span><?php endif?>
        </p>
        <ul><?php foreach($p['features'] as $f):?><li><?=cwt_icon('check',17)?><?=esc_html($f)?></li><?php endforeach?></ul>
        <?php if($form):?>
            <?php if($current===$key):?><p class="plan-current"><?=cwt_icon('circle-check',18)?>Your current plan</p>
            <?php elseif(cw_can('billing.manage')):?>
            <form method="post" class="plan-form">
                <?php cwt_nonce('plan_change')?>
                <input type="hidden" name="plan" value="<?=esc_attr($key)?>">
                <input type="hidden" name="cycle" value="month" data-cycle-input>
                <button class="btn <?=$featured?'primary':'ghost'?>" type="submit">Switch to <?=esc_html($p['name'])?></button>
            </form>
            <?php endif?>
        <?php else:?>
            <a class="btn <?=$featured?'primary':'ghost'?>" href="<?=esc_url(cw_url('signup',['plan'=>$key]))?>"><?=$p['price']?'Start 14-day trial':'Start free'?></a>
        <?php endif?>
    </article>
    <?php endforeach?>
</div>
<?php }
function cwt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="true" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="false" data-cycle="year">Yearly <span>save 20%</span></button>
</div>
<?php }
// Splits a headline into words so they can rise in one after another. Words wrapped in *stars* get the highlight.
function cwt_words($text){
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
