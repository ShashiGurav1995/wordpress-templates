<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function cmt_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function cmt_icon($key,$size=20,$class='icon'){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg class="'.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$key]??'').'</svg>';
}
add_action('wp_enqueue_scripts',function(){
    $dir=__DIR__.'/assets/';
    wp_enqueue_style('chalkmoth',cmt_asset('site.css'),[],filemtime($dir.'site.css'));
    wp_enqueue_style('chalkmoth-pages',cmt_asset('pages.css'),['chalkmoth'],filemtime($dir.'pages.css'));
    wp_enqueue_script('chalkmoth',cmt_asset('site.js'),[],filemtime($dir.'site.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');wp_dequeue_style('global-styles');wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    foreach(['bricolage.woff2','atkinson-400.woff2'] as $f)echo '<link rel="preload" href="'.esc_url(cmt_asset($f)).'" as="font" type="font/woff2" crossorigin>';
},1);

/* ---------- Page titles, descriptions and structured data ---------- */
function cmt_meta(){
    if(!function_exists('cm_units'))return ['Chalkmoth','Teacher-made worksheets.'];
    $pages=[
        'worksheets'=>['Teacher-made worksheets for every subject','Browse printable and interactive worksheet units written by classroom teachers. Filter by subject, grade and price, try a free sample sheet and get answers checked online.'],
        'teachers'=>['Book a session with a worksheet teacher','Meet the teachers behind Chalkmoth worksheets. Compare ratings and session prices, then book a 30-minute session to work through a unit together.'],
        'pricing'=>['Worksheet pricing: buy a unit or get the Classroom Pass','Buy single worksheet units from $4, or open every unit for a year with the $79 Classroom Pass. Free units, free sample sheets and clear session prices.'],
        'compare'=>['Worksheet marketplace vs free printables vs a course platform','Compare teacher-made worksheet units with free printable sites and full course platforms on checking answers, progress tracking, price and who writes the material.'],
        'reviews'=>['Worksheet reviews from teachers, parents and learners','Read reviews of Chalkmoth worksheet units. Reviews come only from people who completed at least one worksheet in the unit.'],
        'teach'=>['Sell your worksheets and earn 80% of every sale','Turn the worksheets you already use into units that check answers online. Keep 80% of each sale, mark written answers and take paid sessions.'],
    ];
    if(is_front_page())return ['Teacher-created worksheet marketplace','Worksheets written and tested by classroom teachers. Work online with instant answer checks or print them, track progress, and book a session with the teacher who wrote them.'];
    if($slug=get_query_var('cm_teacher')){
        $u=get_user_by('slug',sanitize_title($slug));
        return $u?[$u->display_name.', '.cm_umeta($u->ID,'headline',''),wp_trim_words(cm_umeta($u->ID,'bio',''),28)]:['Teacher not found',''];
    }
    $id=get_queried_object_id();
    if(is_singular('cm_unit')){$s=cm_term($id,'cm_subject');$g=cm_term($id,'cm_grade');return [get_the_title($id).' worksheets'.($g?' for '.$g->name:''),cm_meta($id,'intro').' '.count(cm_sheets($id)).' worksheets by '.cm_name(get_post_field('post_author',$id)).'.'];}
    if(is_singular('cm_sheet'))return [get_the_title($id).' worksheet',wp_trim_words(wp_strip_all_tags(get_post_field('post_content',$id)),28)];
    if(is_tax(['cm_subject','cm_grade'])){$t=get_queried_object();return [$t->name.' worksheets by teachers',$t->description?:'Teacher-made '.$t->name.' worksheet units with answers checked online, free samples and progress tracking.'];}
    $slug=get_post_field('post_name',$id);
    return $pages[$slug]??[is_404()?'Page not found':get_the_title($id),'Teacher-made worksheets on Chalkmoth.'];
}
add_filter('pre_get_document_title',fn()=>cmt_meta()[0].' | Chalkmoth');
add_action('wp_head',function(){
    [$title,$desc]=cmt_meta();
    echo '<meta name="description" content="'.esc_attr($desc).'">';
    echo '<meta property="og:title" content="'.esc_attr($title).'"><meta property="og:description" content="'.esc_attr($desc).'"><meta property="og:type" content="website"><meta property="og:site_name" content="Chalkmoth"><meta property="og:image" content="'.esc_url(cmt_asset('og.png')).'">';
    echo '<link rel="icon" href="'.esc_url(cmt_asset('mark.svg')).'" type="image/svg+xml"><meta name="theme-color" content="#23403a">';
    if(is_front_page())echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
    if($t=get_query_var('cm_teacher'))echo '<link rel="canonical" href="'.esc_url(home_url('/teacher/'.sanitize_title($t).'/')).'">';
    if(!function_exists('cm_units'))return;
    $graph=[];
    if(is_front_page())$graph[]=['@type'=>'WebSite','name'=>'Chalkmoth','url'=>home_url('/'),'potentialAction'=>['@type'=>'SearchAction','target'=>cm_url('worksheets').'?find={query}','query-input'=>'required name=query']];
    // Sample units are fictional, so they never appear in structured data.
    if(is_singular('cm_unit')&&!cm_meta(get_queried_object_id(),'sample')){
        $id=get_queried_object_id();[$avg,$n]=cm_rating($id);
        $course=['@type'=>'Course','name'=>get_the_title($id),'description'=>cm_meta($id,'intro'),'provider'=>['@type'=>'Organization','name'=>'Chalkmoth','url'=>home_url('/')],
            'author'=>['@type'=>'Person','name'=>cm_name(get_post_field('post_author',$id))],'isAccessibleForFree'=>!cm_price($id),
            'offers'=>['@type'=>'Offer','price'=>number_format(cm_price($id)/100,2,'.',''),'priceCurrency'=>'USD','category'=>cm_price($id)?'Paid':'Free'],
            'hasCourseInstance'=>['@type'=>'CourseInstance','courseMode'=>'Online','courseWorkload'=>'PT'.cm_unit_stats($id)[2].'M']];
        if($n)$course['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$avg,'reviewCount'=>$n];
        $graph[]=$course;
    }
    if(is_page('pricing'))$graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],cmt_faq())];
    if($graph)echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_SLASHES).'</script>';
});
add_filter('wp_robots',function($r){
    if(is_page(['desk','studio','login','signup','checkout'])||is_search()||(is_singular('cm_sheet')&&!cm_meta(get_queried_object_id(),'preview')))$r['noindex']=true;
    if(is_page('worksheets')&&array_intersect(array_keys($_GET),['find','sort','price','page_n']))$r['noindex']=true;
    return $r;
});
function cmt_faq(){
    return [
        ['Who writes the worksheets?','Classroom teachers, tutors and trainers. Each teacher applies with a profile, and moderators review every new unit before it is published.'],
        ['Can I print the worksheets?','Yes. Every worksheet page has a print layout with lines for answers, so you can hand out paper copies or work online.'],
        ['How are answers checked?','Choice and fill-in questions are checked as soon as you hand in. Written answers go to the teacher, who marks them with a note in their studio.'],
        ['What does the Classroom Pass include?','Every paid unit on Chalkmoth for 12 months from the day you buy it, for one person. It is a single payment that does not renew by itself.'],
        ['How much do teachers earn?','Teachers keep 80% of each unit sale and each session they teach. Chalkmoth keeps 20% to run the site and payments.'],
        ['Can I get a refund?','If a unit is not what its description said, contact us within 14 days of buying it. Sessions cancelled more than 24 hours ahead are refunded in full.'],
    ];
}

/* ---------- Shared pieces ---------- */
function cmt_brand(){ ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>" aria-label="Chalkmoth home"><img src="<?=esc_url(cmt_asset('mark.svg'))?>" width="40" height="40" alt=""><span>Chalkmoth</span></a>
<?php }
function cmt_stars($avg,$size=15){
    $out='<span class="stars" role="img" aria-label="'.esc_attr(number_format($avg,1).' out of 5').'">';
    for($i=1;$i<=5;$i++)$out.='<span class="'.($avg>=$i-0.25?'on':($avg>=$i-0.75?'half':'')).'">'.cmt_icon('star',$size).'</span>';
    return $out.'</span>';
}
function cmt_avatar($uid,$size=''){
    $hue=(int)cm_umeta($uid,'hue',(crc32((string)$uid)%360));
    return '<span class="avatar '.esc_attr($size).'" style="--h:'.$hue.'" aria-hidden="true">'.esc_html(cm_initials($uid)).'</span>';
}
const CMT_HUES=['math'=>212,'reading'=>350,'science'=>150,'esl'=>265,'history'=>32,'computing'=>190];
/* A worksheet cover drawn in CSS: ruled paper, punched holes and a small motif for the subject. */
function cmt_paper($unit,$extra=''){
    $s=cm_term($unit,'cm_subject');$slug=$s?$s->slug:'math';
    $g=cm_term($unit,'cm_grade');
    $tilt=((crc32((string)$unit)%7)-3)*0.45;
    $sheets=count(cm_sheets($unit));
    ob_start();?>
    <div class="paper <?=esc_attr($extra)?><?=$sheets>1?' stack':''?>" style="--h:<?=CMT_HUES[$slug]??212?>;--tilt:<?=$tilt?>deg" aria-hidden="true">
        <span class="holes"><i></i><i></i></span>
        <span class="paper-top"><span>Name</span><b></b><span>Date</span><b></b></span>
        <span class="paper-title"><?=esc_html(get_the_title($unit))?></span>
        <?=cmt_motif($slug)?>
        <span class="paper-lines"><i></i><i></i><i></i></span>
        <span class="paper-foot"><?=esc_html($g?$g->name:'')?><span><?=$sheets?> sheets</span></span>
    </div>
    <?php return ob_get_clean();
}
function cmt_motif($slug){
    $m=[
        'math'=>'<line x1="8" y1="30" x2="112" y2="30"/><line x1="12" y1="24" x2="12" y2="36"/><line x1="38" y1="26" x2="38" y2="34"/><line x1="64" y1="24" x2="64" y2="36"/><line x1="90" y1="26" x2="90" y2="34"/><line x1="108" y1="24" x2="108" y2="36"/><circle class="fill" cx="64" cy="14" r="5"/><path d="M64 19v5"/>',
        'reading'=>'<rect x="10" y="8" width="70" height="7" rx="2" class="hl"/><line x1="10" y1="12" x2="104" y2="12"/><line x1="10" y1="24" x2="96" y2="24"/><line x1="10" y1="36" x2="80" y2="36"/><path d="M98 32l6 6 10-14" class="pen"/>',
        'science'=>'<path d="M42 6h18M46 6v12l-12 22h34L56 18V6"/><circle class="fill" cx="49" cy="33" r="3"/><circle cx="58" cy="29" r="2"/><path d="M80 38c6-6 6-14 0-20m10 22c9-9 9-21 0-30" class="pen"/>',
        'esl'=>'<path d="M10 8h50v20H28l-8 8v-8H10z"/><path d="M68 18h42v18h-8v7l-8-7H68z" class="fill-soft"/><line x1="18" y1="16" x2="50" y2="16"/><line x1="76" y1="27" x2="100" y2="27"/>',
        'history'=>'<path d="M18 8h70c6 0 6 10 0 10H22v18c0 5-8 5-8 0V12c0-3 2-4 4-4z"/><line x1="30" y1="26" x2="80" y2="26"/><circle class="seal" cx="98" cy="32" r="8"/>',
        'computing'=>'<path d="M10 30h14l-4-4m4 4l-4 4M34 30h14l-4-4m4 4l-4 4M58 30V14l-4 4m4-4l4 4M70 10h14l-4-4m4 4l-4 4"/><rect x="92" y="6" width="20" height="20" rx="3" class="fill-soft"/>',
    ];
    return '<svg class="motif" viewBox="0 0 120 44" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">'.($m[$slug]??$m['math']).'</svg>';
}
function cmt_card($unit){
    $u=is_object($unit)?$unit:get_post($unit);$id=$u->ID;
    [$avg,$n]=cm_rating($id);[$count,$done]=cm_unit_stats($id);
    $s=cm_term($id,'cm_subject');?>
    <article class="unit-card">
        <a class="unit-link" href="<?=esc_url(get_permalink($id))?>">
            <?=cmt_paper($id)?>
            <span class="unit-body">
                <span class="unit-subject"><?=esc_html($s?$s->name:'')?></span>
                <span class="unit-title"><?=esc_html($u->post_title)?></span>
                <span class="unit-by">by <?=esc_html(cm_name($u->post_author))?></span>
                <span class="unit-meta"><?php if($n):?><?=cmt_stars($avg,13)?><span class="muted"><?=number_format($avg,1)?> (<?=$n?>)</span><?php else:?><span class="muted">New</span><?php endif;?>
                <strong class="price <?=cm_price($id)?'':'free'?>"><?=esc_html(cm_money(cm_price($id)))?></strong></span>
                <?php if($done&&is_user_logged_in()):?><span class="mini-bar" style="--p:<?=round(100*$done/max(1,$count))?>%"><span></span></span><?php endif;?>
            </span>
        </a>
    </article>
<?php }
function cmt_bar($done,$count){
    $p=$count?round(100*$done/$count):0;
    echo '<div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="'.$p.'" aria-label="Progress"><span style="--p:'.$p.'%"></span></div>';
}
/* Show the current form error here instead of as a toast. */
function cmt_error(){
    global $cm_error;
    if(!$cm_error)return;
    $GLOBALS['cmt_error_shown']=true;
    echo '<p class="form-error" role="alert">'.cmt_icon('circle-x',18).'<span>'.esc_html($cm_error).'</span></p>';
}
function cmt_done_message($key){
    return [
        'welcome'=>'Your account is ready.','passed'=>'Worksheet complete. Nice work.','tried'=>'Handed in. Check your marks and try again when you are ready.',
        'enrolled'=>'Added to your desk.','reviewed'=>'Thanks. Your review is published.','cancelled'=>'Session cancelled. The time is free again.',
        'bought'=>'Unit unlocked. It is on your desk.','pass'=>'Classroom Pass active. Every unit is open.','booked'=>'Session booked. It is on your desk.',
        'applied'=>'Application sent. Moderators usually reply within two days.','teacher'=>'You are already a teacher.',
        'saved'=>'Unit saved.','sent'=>'Unit sent for review.','sheet'=>'Worksheet saved.','removed'=>'Worksheet removed.','marked'=>'Feedback sent to the learner.',
        'hours'=>'Session times saved.','profile'=>'Profile saved.',
    ][$key]??'';
}
