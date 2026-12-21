<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function nbt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
function nbt_ready(){ return function_exists('nb_app_url'); }
require __DIR__.'/lesson-render.php';

add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('nibloom',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('nibloom',nbt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    if(nbt_view()==='app')wp_enqueue_script('nibloom-app',nbt_asset('app.js'),['nibloom'],filemtime($dir.'/assets/app.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    // Motion only hides content once we know scripts run.
    echo "<script>document.documentElement.classList.add('js')</script>\n";
    foreach(['fraunces.woff2','figtree.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(nbt_asset($f)).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(nbt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#1E1B3A">'."\n";
    echo '<style>@font-face{font-family:"Fraunces";src:url('.esc_url(nbt_asset('fraunces.woff2')).') format("woff2");font-weight:300 900;font-display:swap}@font-face{font-family:"Fraunces";src:url('.esc_url(nbt_asset('fraunces-italic.woff2')).') format("woff2");font-weight:300 900;font-style:italic;font-display:swap}@font-face{font-family:"Figtree";src:url('.esc_url(nbt_asset('figtree.woff2')).') format("woff2");font-weight:300 900;font-display:swap}</style>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function nbt_icon($name,$size=20,$label=''){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    $a11y=$label?'role="img" aria-label="'.esc_attr($label).'"':'aria-hidden="true"';
    return '<svg '.$a11y.' class="icon" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
// The mark: a fountain-pen nib whose slit grows into a stem, with two leaves and a bud. Small lessons, growing skills.
function nbt_mark($size=36,$class=''){
    return '<svg class="mark '.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="13" fill="#1E1B3A"/>'
        .'<path d="M24 43.5 14.2 28.4c-.9-1.4-.6-3.3.8-4.3l3-2.2h12l3 2.2c1.4 1 1.7 2.9.8 4.3z" fill="#FBF6EE"/><rect x="17.2" y="18.6" width="13.6" height="3.9" rx="1.3" fill="#FBF6EE"/>'
        .'<circle cx="24" cy="29.6" r="2.4" fill="#1E1B3A"/><path d="M24 32v10.4" stroke="#1E1B3A" stroke-width="1.7" stroke-linecap="round"/>'
        .'<g class="m-sprout"><path d="M24 18.6v-6.4" stroke="#5FCB94" stroke-width="2.1" stroke-linecap="round"/><path class="m-leaf-l" d="M23.6 16.4c-3.4.3-5.6-1.4-6.3-4.3 3.1-.4 5.6 1 6.3 4.3z" fill="#5FCB94"/><path class="m-leaf-r" d="M24.4 14.2c3.2.2 5.2-1.4 5.8-4.1-2.9-.3-5.2.9-5.8 4.1z" fill="#5FCB94"/>'
        .'<circle class="m-bud" cx="24" cy="8.6" r="3.5" fill="#E8457A"/><circle cx="24" cy="8.6" r="1.3" fill="#F6B93B"/></g></svg>';
}
function nbt_brand($class='brand'){ ?>
<a class="<?=esc_attr($class)?>" href="<?=esc_url(home_url('/'))?>" aria-label="Nibloom home"><?=nbt_mark(34)?><span>Nibloom</span></a>
<?php }
function nbt_nonce($action){
    wp_nonce_field('nb_form','nb_nonce',false);
    echo '<input type="hidden" name="nb_action" value="'.esc_attr($action).'">';
}
function nbt_error($action){
    $e=nbt_ready()?nb_error($action):'';
    if($e){$GLOBALS['nbt_error_shown']=true;echo '<p class="form-error" role="alert">'.nbt_icon('triangle-alert',18).'<span>'.esc_html($e).'</span></p>';}
}
function nbt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'N',0,1).mb_substr($parts[1]??'',0,1));
}
function nbt_avatar($name,$size=32){
    $tones=['#6D4AFF','#1C7C6B','#C2410C','#D6336C','#2563EB','#0E7490','#B45309','#4D7C0F'];
    return '<span class="avatar" style="--tone:'.$tones[abs(crc32($name))%8].';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html(nbt_initials($name)).'</span>';
}
// "3 slide decks", "1 quiz", "2 quizzes": the count of one lesson type, for course summaries.
function nbt_type_count($type,$n){
    $w=['slides'=>['slide deck','slide decks'],'reading'=>['reading','readings'],'video'=>['video','videos'],'quiz'=>['quiz','quizzes'],'assignment'=>['assignment','assignments']][$type]??[$type,$type];
    return $n.' '.$w[$n===1?0:1];
}
function nbt_topic_color($topic){ return NB_TOPICS[$topic][3]??'#1E1B3A'; }
function nbt_stars($rating,$size=15){
    $r=max(0,min(5,(float)$rating));
    $d="M12 2.6l2.9 6 6.5.8-4.8 4.5 1.2 6.5L12 17.3l-5.8 3.1 1.2-6.5L2.6 9.4l6.5-.8z";
    $out='<span class="stars" role="img" aria-label="'.esc_attr(number_format($r,1)).' out of 5 stars">';
    for($i=0;$i<5;$i++){
        $f=$r-$i;$cls=$f>=.75?'on':($f>=.25?'half':'');
        $out.='<svg class="'.$cls.'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/>'.($cls==='half'?'<path class="hf" d="'.$d.'"/>':'').'</svg>';
    }
    return $out.'</span>';
}
function nbt_star_svg($size){ return '<svg width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.9 6 6.5.8-4.8 4.5 1.2 6.5L12 17.3l-5.8 3.1 1.2-6.5L2.6 9.4l6.5-.8z"/></svg>'; }

/* The bloom: one petal per lesson, filled as lessons are completed. It opens when it scrolls into view. */
function nbt_bloom($done,$total,$size=64,$color='#E8457A',$label=true){
    $total=max(1,(int)$total);$done=max(0,min($total,(int)$done));
    $pct=(int)floor($done/$total*100);
    $petals='';
    for($i=0;$i<$total;$i++){
        $a=360/$total*$i;
        $petals.='<g transform="rotate('.round($a,2).' 50 50)"><ellipse class="petal'.($i<$done?' on':'').'" cx="50" cy="27" rx="'.($total>8?7:10).'" ry="19" style="--i:'.$i.'"/></g>';
    }
    $text=$label?'<span class="bloom-pct"><b>'.$pct.'</b>%</span>':'';
    return '<span class="bloom'.($pct===100?' full':'').'" style="--s:'.(int)$size.'px;--c:'.esc_attr($color).'" role="img" aria-label="'.esc_attr($done.' of '.$total.' lessons done').'" data-bloom><svg viewBox="0 0 100 100" aria-hidden="true">'.$petals.'<circle class="core" cx="50" cy="50" r="13"/></svg>'.$text.'</span>';
}
/* Course covers are drawn, not photographed: the topic colour, the instructor's chosen pattern and the topic icon. */
function nbt_cover($course,$class='cover'){
    $topic=nb_topic($course);
    $c=nbt_topic_color($topic);
    $pattern=nb_meta($course,'pattern');
    $pattern=isset(NB_PATTERNS[$pattern])?$pattern:'petals';
    $seed=abs(crc32((string)$course->ID));
    $shapes=match($pattern){
        'grid'=>implode('',array_map(fn($i)=>'<rect x="'.(($i%8)*40+8).'" y="'.(intdiv($i,8)*40+8).'" width="26" height="26" rx="6" opacity="'.(($i*7+$seed)%5===0?'.55':'.16').'"/>',range(0,39))),
        'waves'=>implode('',array_map(fn($i)=>'<path d="M-20 '.(30+$i*28).' q40 -22 80 0 t80 0 t80 0 t80 0 t80 0" fill="none" stroke="#fff" stroke-width="7" opacity="'.($i%3?'.16':'.4').'"/>',range(0,7))),
        'rings'=>implode('',array_map(fn($i)=>'<circle cx="'.(240+$seed%40).'" cy="40" r="'.(26+$i*26).'" fill="none" stroke="#fff" stroke-width="8" opacity="'.(.42-$i*.05).'"/>',range(0,6))),
        'steps'=>implode('',array_map(fn($i)=>'<rect x="'.($i*44-10).'" y="'.(170-$i*24).'" width="46" height="'.(40+$i*24).'" rx="6" opacity="'.(.14+$i*.05).'"/>',range(0,7))),
        default=>implode('',array_map(fn($i)=>'<ellipse cx="250" cy="70" rx="24" ry="66" transform="rotate('.($i*45+$seed%20).' 250 70) translate(0 -46)" opacity="'.($i%2?'.2':'.38').'"/>',range(0,7))),
    };
    return '<span class="'.esc_attr($class).'" style="--c:'.esc_attr($c).'"><svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="'.esc_attr($c).'"/><g fill="#fff">'.$shapes.'</g></svg>'
        .'<span class="cover-ico">'.nbt_icon(NB_TOPICS[$topic][1],30).'</span><span class="cover-min">'.nbt_icon('clock',13).esc_html(nb_minutes_label(nb_course_minutes($course))).'</span></span>';
}
function nbt_price_tag($course){
    return nb_is_free($course)?'<span class="price-tag free">Free</span>':'<span class="price-tag">'.esc_html(nb_money(nb_price($course))).'</span>';
}
// The course card is shared by the homepage, catalogue, topic pages, instructor profiles and the app.
function nbt_course_card($course,$extra=''){
    $topic=nb_topic($course);
    $ls=nb_lessons($course);
    $data='data-topic="'.esc_attr($topic).'" data-level="'.esc_attr(nb_level($course)).'" data-min="'.nb_course_minutes($course).'" data-free="'.(nb_is_free($course)?1:0).'" data-rating="'.esc_attr((string)nb_rating($course)).'" data-pop="'.nb_learner_count($course).'" data-date="'.esc_attr(get_post_time('U',false,$course)).'" data-text="'.esc_attr(mb_strtolower(nb_name($course->ID).' '.nb_meta($course,'subtitle').' '.nb_user_name($course->post_author).' '.NB_TOPICS[$topic][0])).'"';
    ob_start();?>
<article class="ccard" <?=$data?> data-card>
    <a class="ccard-link" href="<?=esc_url(nb_course_url($course))?>">
        <?=nbt_cover($course)?>
        <span class="ccard-body">
            <span class="ccard-topic" style="--c:<?=esc_attr(nbt_topic_color($topic))?>"><?=esc_html(NB_TOPICS[$topic][0])?></span>
            <span class="ccard-title"><?=esc_html(nb_name($course->ID))?></span>
            <span class="ccard-by"><?=esc_html(nb_user_name($course->post_author))?></span>
            <span class="ccard-meta">
                <?php if(nb_review_count($course)):?><span class="rate"><b><?=esc_html(number_format(nb_rating($course),1))?></b><?=nbt_stars(nb_rating($course),13)?><small>(<?=nb_review_count($course)?>)</small></span><?php else:?><span class="rate new">New</span><?php endif?>
                <span><?=count($ls)?> lessons</span><span><?=esc_html(NB_LEVELS[nb_level($course)])?></span>
            </span>
            <span class="ccard-foot"><?=nbt_price_tag($course)?><?php if(!nb_is_free($course)):?><small>or with Plus</small><?php endif?></span>
        </span>
    </a>
    <?=$extra?>
</article>
<?php return ob_get_clean();
}

/* Which screen this request renders. */
function nbt_view(){
    static $view;
    if($view)return $view;
    if(!nbt_ready())return $view='page';
    if(get_query_var('nb_cert'))return $view='cert';
    if(get_query_var('nb_app'))return $view='app';
    if(is_singular('nb_course'))return $view='course';
    if(is_front_page())return $view='home';
    if(is_page()){
        $p=get_queried_object();
        if($p->post_name==='courses')return $view=nbt_topic_key()?'topic':'catalog';
        $map=['pricing'=>'pricing','compare'=>'compare','reviews'=>'reviews','teams'=>'teams','teach'=>'teach','login'=>'login','signup'=>'signup'];
        return $view=$map[$p->post_name]??'page';
    }
    return $view=is_404()?'404':'page';
}
function nbt_topic_key(){ $t=(string)get_query_var('nb_topic'); return isset(NB_TOPICS[$t])?$t:''; }
// An unknown topic slug is a 404, not the full catalogue.
add_action('template_redirect',function(){
    if(!nbt_ready())return;
    if(get_query_var('nb_topic') && !nbt_topic_key()){
        global $wp_query;$wp_query->set_404();status_header(404);
    }
},1);

/* Marketing content */
const NBT_FAQ=[
    ['How long is a micro-course?','Most Nibloom courses take 30 to 60 minutes in total, split into lessons of 5 to 10 minutes. You can finish one in a week of lunch breaks, or in a single afternoon.'],
    ['Do I get a certificate?','Yes. Finish every lesson, pass the quizzes and have any assignment marked, and you get a certificate with a public link anyone can check. Add it to your LinkedIn profile in one click.'],
    ['What is Plus?','Plus opens every course in the catalogue, plus office hours: two 20-minute video calls a month with the instructors of courses you are taking. It is $24 a month, or $16 a month billed yearly. New members can try it free for 7 days.'],
    ['Should I buy a course or get Plus?','If you want one or two courses a year, buy them: each one is yours for good. If you plan to take more than one paid course every couple of months, Plus costs less. The calculator on the pricing page works it out.'],
    ['Can I get a refund?','Course purchases can be refunded within 30 days if you have done less than 30% of the course. Plus can be cancelled at any time and stays open until the end of the period you paid for.'],
    ['Can my employer pay?','Yes. Teams gives everyone on a team the same access as Plus, with assigned courses, due dates and a progress report for managers. It is $14 per person per month, or $11 billed yearly, from 3 seats.'],
    ['Are free courses really free?','Yes. Free courses have every lesson, quiz and certificate, with no trial and no card.'],
    ['Who teaches on Nibloom?','People who do the job: analysts, managers, editors, accountants and product leads. Every course is checked by a moderator before it is published.'],
];
// Category comparison. The Nibloom column describes this template; the others describe a category, not a named product.
const NBT_COMPARE_COLS=['University course platforms','Video course marketplaces','Free learning libraries','Gamified learning apps','Nibloom'];
const NBT_COMPARE=[
    ['Built for working professionals, not students',[ 'partial','partial',false,false,true]],
    ['A whole course in under an hour',[false,'partial','partial',true,true]],
    ['Lessons of 5 to 10 minutes',['partial','partial',true,true,true]],
    ['Quizzes marked straight away, with explanations',[true,'partial',true,true,true]],
    ['Assignments marked by a person',[true,false,false,false,true]],
    ['A certificate with a public check link',[true,true,false,false,true]],
    ['Office hours with the instructor',[false,false,false,false,true]],
    ['Buy one course, or subscribe to all',['partial',true,'partial','partial',true]],
    ['Managers assign courses with due dates',[true,true,'partial',false,true]],
    ['Free courses with every feature',['partial','partial',true,'partial',true]],
];
const NBT_STEPS=[
    ['Pick one skill','compass','Search by what you need this month: a report to build, a team to lead, an email to write. Every course says who it is for and how long it takes.'],
    ['Learn in nibs','presentation','Lessons are 5 to 10 minutes: cards you tap through, short readings and videos. Your place is saved, so a lesson fits between meetings.'],
    ['Check yourself','list-checks','Quizzes mark straight away and explain every answer. Some courses end with a short assignment that the instructor reads and marks.'],
    ['Show it','award','Finish and you get a certificate with a public link anyone can check. Your streak and weekly goal keep the next course going.'],
];

/* SEO */
function nbt_meta(){
    $view=nbt_view();
    $count=nbt_ready()?count(nb_public_courses(['fields'=>'ids'])):0;
    switch($view){
        case 'home': return ['Micro-courses for working professionals','Short online courses for working professionals: '.$count.' courses in 5 to 10 minute lessons, with quizzes, office hours and a certificate you can share. Free courses, single courses from $9, or Plus for everything.'];
        case 'catalog': return ['Short online courses with certificates','Browse micro-courses in AI at work, data and spreadsheets, leadership, writing, project management, finance, marketing and productivity. Filter by length, level and price.'];
        case 'topic': $t=NB_TOPICS[nbt_topic_key()]; return [$t[0].' courses for working professionals','Short '.mb_strtolower($t[0]).' courses: '.rtrim($t[2],'.').'. Lessons of 5 to 10 minutes with quizzes and a certificate.'];
        case 'course':
            $c=get_queried_object();
            return [nb_name($c->ID).': a '.nb_minutes_label(nb_course_minutes($c)).' course',wp_html_excerpt((string)nb_meta($c,'subtitle').' '.count(nb_lessons($c)).' lessons with '.nb_user_name($c->post_author).', '.(nb_is_free($c)?'free':nb_money(nb_price($c))).', certificate included.',158,'…')];
        case 'pricing': return ['Pricing: free courses, single courses or Plus','Take free courses at no cost, buy a single course from $9, or get every course with Plus for $24 a month ($16 billed yearly). Teams from $11 per person. 7-day free trial.'];
        case 'compare': return ['Compare online learning platforms for professionals','How Nibloom micro-courses compare with university course platforms, video course marketplaces, free learning libraries and gamified apps for people learning at work.'];
        case 'reviews': return ['Nibloom reviews from learners','What operations, HR, sales, finance and product people say about Nibloom micro-courses, with ratings for every course.'];
        case 'teams': return ['Micro-courses for teams','Give your team every Nibloom course, assign courses with due dates and see who finished. $14 per person a month, or $11 billed yearly, from 3 seats.'];
        case 'teach': return ['Teach a micro-course on Nibloom','Turn what you know from work into a short course. Keep 70% of every sale, earn from Plus and Teams learners, and hold office hours.'];
        case 'login': return ['Log in',''];
        case 'signup': return ['Join Nibloom',''];
        default: return [wp_get_document_title(),''];
    }
}
add_filter('pre_get_document_title',function($title){
    $v=nbt_view();
    if($v==='cert' && nbt_ready()){
        $e=nb_cert_enrollment(get_query_var('nb_cert'));
        return $e?'Certificate: '.nb_user_name((int)nb_meta($e,'user')).', '.nb_name((int)nb_meta($e,'course')).' | Nibloom':'Certificate not found | Nibloom';
    }
    if($v==='app')return $title;
    if($v==='home')return 'Nibloom | Micro-courses for working professionals';
    if($v==='page' || $v==='404')return $title;
    return nbt_meta()[0].' | Nibloom';
});
add_action('wp_head',function(){
    if(!nbt_ready())return;
    $view=nbt_view();
    if(in_array($view,['app','cert','login','signup','404'],true)){
        echo '<meta name="robots" content="noindex, nofollow">'."\n";
        return;
    }
    [$title,$desc]=nbt_meta();
    $url=match($view){'home'=>home_url('/'),'topic'=>nb_topic_url(nbt_topic_key()),default=>get_permalink()};
    if($desc)echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
    echo '<meta property="og:type" content="website"><meta property="og:site_name" content="Nibloom"><meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url(nbt_asset('og.png')).'"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta name="twitter:card" content="summary_large_image">'."\n";
    $org=['@id'=>home_url('/#org')];
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Nibloom','url'=>home_url('/'),'logo'=>nbt_asset('mark.svg')]];
    if($view==='home')$graph[]=['@type'=>'WebSite','name'=>'Nibloom','url'=>home_url('/'),'potentialAction'=>['@type'=>'SearchAction','target'=>nb_url('courses').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
    if(in_array($view,['home','pricing'],true)){
        $graph[]=['@type'=>'Product','name'=>'Nibloom Plus','description'=>'Every Nibloom course, certificates and office hours with instructors.','brand'=>$org,
            'offers'=>[['@type'=>'Offer','price'=>(string)NB_PLUS['month'],'priceCurrency'=>'USD','priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>(string)NB_PLUS['month'],'priceCurrency'=>'USD','unitText'=>'per month'],'url'=>nb_url('pricing')],
                ['@type'=>'Offer','price'=>(string)(NB_PLUS['year']*12),'priceCurrency'=>'USD','priceSpecification'=>['@type'=>'UnitPriceSpecification','price'=>(string)(NB_PLUS['year']*12),'priceCurrency'=>'USD','unitText'=>'per year'],'url'=>nb_url('pricing')]]];
    }
    if($view==='pricing')$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],NBT_FAQ)];
    if(in_array($view,['catalog','topic'],true)){
        $list=$view==='topic'?array_filter(nb_public_courses(),fn($c)=>nb_topic($c)===nbt_topic_key()):nb_public_courses();
        $list=array_values(array_filter($list,fn($c)=>!nb_is_sample($c)));
        if($list)$graph[]=['@type'=>'ItemList','itemListElement'=>array_map(fn($c,$i)=>['@type'=>'ListItem','position'=>$i+1,'url'=>nb_course_url($c)],$list,array_keys($list))];
        if($view==='topic')$graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Courses','item'=>nb_url('courses')],['@type'=>'ListItem','position'=>2,'name'=>NB_TOPICS[nbt_topic_key()][0],'item'=>nb_topic_url(nbt_topic_key())]]];
    }
    // Sample courses and their reviews are fictional, so they never reach structured data.
    if($view==='course' && ($c=get_queried_object()) && !nb_is_sample($c)){
        $course=['@type'=>'Course','name'=>nb_name($c->ID),'description'=>(string)nb_meta($c,'subtitle'),'url'=>nb_course_url($c),'provider'=>$org,'inLanguage'=>'en',
            'educationalLevel'=>NB_LEVELS[nb_level($c)],'teaches'=>nb_outcomes($c),'about'=>NB_TOPICS[nb_topic($c)][0],
            'instructor'=>['@type'=>'Person','name'=>nb_user_name($c->post_author),'description'=>nb_headline($c->post_author)],
            'hasCourseInstance'=>['@type'=>'CourseInstance','courseMode'=>'Online','courseWorkload'=>'PT'.nb_course_minutes($c).'M'],
            'offers'=>['@type'=>'Offer','category'=>nb_is_free($c)?'Free':'Paid','price'=>(string)nb_price($c),'priceCurrency'=>'USD','availability'=>'https://schema.org/InStock','url'=>nb_course_url($c)]];
        $real=array_filter(nb_course_reviews($c),fn($r)=>!nb_is_sample($r));
        if($real){
            $avg=array_sum(array_map(fn($r)=>(int)nb_meta($r,'rating'),$real))/count($real);
            $course['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>round($avg,1),'ratingCount'=>count($real),'bestRating'=>5];
        }
        $graph[]=$course;
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Courses','item'=>nb_url('courses')],['@type'=>'ListItem','position'=>2,'name'=>NB_TOPICS[nb_topic($c)][0],'item'=>nb_topic_url(nb_topic($c))],['@type'=>'ListItem','position'=>3,'name'=>nb_name($c->ID),'item'=>nb_course_url($c)]]];
    }
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},2);

/* Routing guards */
add_action('template_redirect',function(){
    if(!nbt_ready())return;
    $view=nbt_view();
    if(in_array($view,['login','signup'],true) && is_user_logged_in() && !nb_query('invite')){
        wp_safe_redirect(nb_app_url());
        exit;
    }
},20);
add_filter('body_class',fn($c)=>array_merge($c,['nb-'.nbt_view()]));

/* Shared pieces */
function nbt_check($v){
    if($v===true)return '<span class="yes">'.nbt_icon('circle-check',20,'Yes').'</span>';
    if($v==='partial')return '<span class="part">'.nbt_icon('minus',20,'Partly').'<small>Partly</small></span>';
    return '<span class="no">'.nbt_icon('x',18,'No').'</span>';
}
function nbt_faq($items=NBT_FAQ){ ?>
<div class="faq">
    <?php foreach($items as $i=>[$q,$a]):?>
    <details<?=$i===0?' open':''?>><summary><?=esc_html($q)?><?=nbt_icon('plus',18)?></summary><p><?=esc_html($a)?></p></details>
    <?php endforeach?>
</div>
<?php }
function nbt_cycle_toggle(){ ?>
<div class="cycle" role="group" aria-label="Billing cycle">
    <button type="button" aria-pressed="false" data-cycle="month">Monthly</button>
    <button type="button" aria-pressed="true" data-cycle="year">Yearly <em>save 33%</em></button>
</div>
<?php }
// The three ways to learn, shared by the homepage and the pricing page.
function nbt_plans(){
    $paid=array_filter(nb_public_courses(),fn($c)=>!nb_is_free($c));
    $prices=array_map('nb_price',$paid);
    ?>
<div class="plans" data-plans>
    <article class="plan">
        <header><h3>Free</h3><p>Every free course, start to finish.</p></header>
        <p class="price"><b>$0</b><span class="per">no card, no trial</span></p>
        <ul><li><?=nbt_icon('check',17)?>All free courses</li><li><?=nbt_icon('check',17)?>Quizzes, progress and streaks</li><li><?=nbt_icon('check',17)?>Certificates with a public link</li><li><?=nbt_icon('check',17)?>Preview lessons of every course</li></ul>
        <a class="btn ghost" href="<?=esc_url(nb_url('signup'))?>">Join free</a>
    </article>
    <article class="plan">
        <header><h3>One course</h3><p>Buy a course and keep it.</p></header>
        <p class="price"><?php if($prices):?><small>from</small><b><?=esc_html(nb_money(min($prices)))?></b><span class="per">once, yours for good</span><?php else:?><b>$9+</b><span class="per">once</span><?php endif?></p>
        <ul><li><?=nbt_icon('check',17)?>Lifetime access to that course</li><li><?=nbt_icon('check',17)?>Assignments marked by the instructor</li><li><?=nbt_icon('check',17)?>Certificate</li><li><?=nbt_icon('check',17)?>30-day refund before 30% progress</li></ul>
        <a class="btn ghost" href="<?=esc_url(nb_url('courses'))?>">Browse courses</a>
    </article>
    <article class="plan featured">
        <span class="plan-flag"><?=nbt_icon('sparkles',14)?>Best value from 2 courses</span>
        <header><h3>Plus</h3><p>Every course, plus time with instructors.</p></header>
        <p class="price"><b data-month="<?=NB_PLUS['month']?>" data-year="<?=NB_PLUS['year']?>">$<span><?=NB_PLUS['year']?></span></b><span class="per">a month<br><span data-cycle-note>billed $<?=NB_PLUS['year']*12?> yearly</span></span></p>
        <ul><li><?=nbt_icon('check',17)?>Every course in the catalogue</li><li><?=nbt_icon('check',17)?>Office hours: 2 video calls a month</li><li><?=nbt_icon('check',17)?>Certificates on everything</li><li><?=nbt_icon('check',17)?>Cancel any time</li></ul>
        <a class="btn bloom" href="<?=esc_url(is_user_logged_in()?nb_app_url('account',0,['plan'=>'plus']).'#plan':nb_url('signup',['plan'=>'plus']))?>">Try Plus free for <?=NB_PLUS['trial']?> days</a>
    </article>
</div>
<?php }
function nbt_section_head($kicker,$title,$lead=''){ ?>
<header class="sec-head" data-reveal>
    <?php if($kicker):?><p class="kicker"><?=esc_html($kicker)?></p><?php endif?>
    <h2 class="h-sec"><?=wp_kses($title,['em'=>[]])?></h2>
    <?php if($lead):?><p class="lead"><?=esc_html($lead)?></p><?php endif?>
</header>
<?php }
