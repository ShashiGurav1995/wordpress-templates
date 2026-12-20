<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('html5',['style','script','search-form']);
});
function svt_asset($name){ return get_template_directory_uri().'/assets/'.$name; }
add_action('wp_enqueue_scripts',function(){
    $dir=get_template_directory();
    wp_enqueue_style('shelfvio',get_stylesheet_uri(),[],filemtime($dir.'/style.css'));
    wp_enqueue_script('shelfvio',svt_asset('site.js'),[],filemtime($dir.'/assets/site.js'),['strategy'=>'defer','in_footer'=>true]);
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
},20);
add_action('wp_head',function(){
    echo '<link rel="preload" href="'.esc_url(svt_asset('dm-sans.woff2')).'" as="font" type="font/woff2" crossorigin>'."\n";
    echo '<link rel="icon" href="'.esc_url(svt_asset('mark.svg')).'" type="image/svg+xml">'."\n";
    echo '<meta name="theme-color" content="#16163a">'."\n";
    echo '<script>document.documentElement.classList.add("js")</script>'."\n";
},1);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

function svt_icon($name,$size=20,$class='icon'){
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" class="'.esc_attr($class).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function svt_brand($light=false){ ?>
<a class="brand<?=$light?' light':''?>" href="<?=esc_url(home_url('/'))?>" aria-label="Shelfvio home">
<svg class="mark" width="36" height="36" viewBox="0 0 40 40" aria-hidden="true"><defs><linearGradient id="svmark" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7457ff"/><stop offset="1" stop-color="#3a27b8"/></linearGradient></defs><rect width="40" height="40" rx="11" fill="url(#svmark)"/><rect class="m1" x="8" y="21" width="5.5" height="11" rx="1.8" fill="#fff" opacity=".55"/><rect class="m2" x="16" y="16" width="5.5" height="16" rx="1.8" fill="#fff" opacity=".8"/><rect class="m3" x="24" y="12.5" width="5.5" height="19.5" rx="1.8" fill="#fff"/><path class="m4" d="M27 9.2 31.4 5.6" stroke="#ffb38a" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="1.6 2.6"/><circle class="m5" cx="33.2" cy="5.2" r="2.8" fill="#ff6a2b"/></svg>
<span>shelfvio</span></a>
<?php }
function svt_nonce($do,$scope='svp_app'){
    wp_nonce_field($scope,'svp_nonce',false);
    echo '<input type="hidden" name="svp_do" value="'.esc_attr($do).'">';
}
function svt_initials($name){
    $parts=preg_split('/\s+/',trim(preg_replace('/[^\p{L}\s]/u','',$name)));
    return mb_strtoupper(mb_substr($parts[0]??'S',0,1).mb_substr($parts[1]??'',0,1));
}
function svt_avatar($name,$size=36){
    $tones=['#6c4cf1','#ff6a2b','#16a37a','#e0a21b','#2f7ee6','#c0459a'];
    return '<span class="avatar" style="--tone:'.$tones[crc32($name)%6].';--s:'.(int)$size.'px" aria-hidden="true">'.esc_html(svt_initials($name)).'</span>';
}
function svt_stars($n){
    $out='<span class="stars" role="img" aria-label="'.(int)$n.' out of 5">';
    for($i=1;$i<=5;$i++)$out.='<i class="'.($i<=$n?'on':'').'">'.svt_icon('star',15).'</i>';
    return $out.'</span>';
}
function svt_val($key,$default=''){
    return esc_attr(isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : $default);
}
// A word-by-word animated heading. Words stay real text for screen readers and search.
function svt_split($text){
    $words=preg_split('/\s+/',trim($text));
    $out='';
    foreach($words as $i=>$w)$out.='<span class="w" style="--i:'.$i.'">'.$w.'</span> ';
    return trim($out);
}

/* ---------- Titles, descriptions and structured data ---------- */
function svt_seo(){
    $d=[
        'front'=>['Inventory forecasting for small retailers','Shelfvio forecasts weekly demand for every product, tells you what to reorder and when, and turns suggestions into purchase orders your team can approve. Free for 40 products.'],
        'inventory-forecasting'=>['Inventory forecasting software for small retailers','How Shelfvio forecasts demand from weekly sales, sets reorder points with safety stock, flags stockout risk and overstock, and drafts purchase orders by supplier.'],
        'pricing'=>['Pricing: Starter free, Growth $39, Pro $99','Shelfvio pricing for small retailers. Start free with 40 products, or try Growth free for 14 days. Monthly or yearly billing, cancel any time, no setup fee.'],
        'compare'=>['Compare inventory planning tools for small shops','Spreadsheets, POS stock reports, ERP or a forecasting tool: an honest comparison of how small retailers plan reorders, with what each does well.'],
        'shelfvio-vs-spreadsheets'=>['Shelfvio vs spreadsheets for inventory forecasting','When a reorder spreadsheet is enough and when it starts costing you stockouts. A side-by-side comparison with Shelfvio, plus how to move your sheet over.'],
        'shelfvio-vs-pos-reports'=>['Shelfvio vs POS stock reports','Your POS knows what sold. Shelfvio predicts what will sell and when to reorder. Compare low-stock reports with forecasts, reorder points and purchase orders.'],
        'shelfvio-vs-erp'=>['Shelfvio vs an ERP for small retailers','An ERP runs a whole business; Shelfvio only plans stock. Compare cost, setup time and forecasting for shops with up to a few thousand products.'],
        'reviews'=>['Shelfvio reviews from independent retailers','What shop owners, managers and staff say about forecasting, alerts and purchase orders in Shelfvio, and how to leave your own review.'],
        'book-a-demo'=>['Book a free 25-minute setup call','Pick a time to import your products, check your first forecasts and set reorder rules with a Shelfvio specialist. Free, no card needed.'],
        'reorder-point-calculator'=>['Reorder point and safety stock calculator','Free calculator for small retailers: enter weekly sales, lead time and service level to get your reorder point, safety stock and order quantity, with the formulas explained.'],
    ];
    if(is_front_page())return $d['front'];
    $slug=get_post_field('post_name',get_queried_object_id());
    return $d[$slug]??['',get_bloginfo('description')];
}
add_filter('pre_get_document_title',function($t){
    $slug=is_front_page()?'front':get_post_field('post_name',get_queried_object_id());
    if(in_array($slug,['signup','login','app','demo'],true))return get_the_title(get_queried_object_id()).' · Shelfvio';
    [$title]=svt_seo();
    if($title==='')return $t;
    return is_front_page()?'Shelfvio · '.$title:$title.' · Shelfvio';
});
add_action('wp_head',function(){
    [$title,$desc]=svt_seo();
    if($title==='')$title=is_404()?'Page not found':single_post_title('',false);
    $url=is_front_page()?home_url('/'):get_permalink();
    $img=svt_asset('og.png');
    echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    foreach(['og:type'=>'website','og:site_name'=>'Shelfvio','og:title'=>$title,'og:description'=>$desc,'og:url'=>$url,'og:image'=>$img] as $k=>$v)
        echo '<meta property="'.$k.'" content="'.esc_attr($v).'">'."\n";
    echo '<meta name="twitter:card" content="summary_large_image">'."\n";
    $graph=[['@type'=>'Organization','@id'=>home_url('/#org'),'name'=>'Shelfvio','url'=>home_url('/'),'logo'=>svt_asset('mark.svg')]];
    if(defined('SVP_PLANS') && (is_front_page() || is_page(['pricing','inventory-forecasting']))){
        $offers=[];
        foreach(SVP_PLANS as $k=>$p)$offers[]=['@type'=>'Offer','name'=>$p['name'],'price'=>(string)$p['month'],'priceCurrency'=>'USD',
            'description'=>$p['blurb'].' Up to '.number_format($p['skus']).' products.'];
        $graph[]=['@type'=>'SoftwareApplication','name'=>'Shelfvio','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web',
            'description'=>$desc,'url'=>home_url('/'),'publisher'=>['@id'=>home_url('/#org')],'offers'=>$offers];
    }
    if(!empty($GLOBALS['svt_faq'])){
        $graph[]=['@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],$GLOBALS['svt_faq'])];
    }
    if(is_page() && !is_front_page() && !is_page(['signup','login','app','demo'])){
        $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>[
            ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>home_url('/')],
            ['@type'=>'ListItem','position'=>2,'name'=>get_the_title(),'item'=>get_permalink()]]];
    }
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES).'</script>'."\n";
},5);
// FAQ blocks register their questions before wp_head runs, so FAQPage data matches what is on the page.
function svt_faq_data(){
    $slug=get_post_field('post_name',get_queried_object_id());
    $faq=[
        'pricing'=>[
            ['Is there a free plan?','Yes. Starter is free for up to 40 products, 2 teammates and 3 open purchase orders, with a 4-week forecast. It has no time limit.'],
            ['How does the free trial work?','Every new workspace gets 14 days of Growth with no card. When the trial ends you move to Starter unless you choose a paid plan. Nothing is deleted.'],
            ['Can I switch plans or cancel any time?','Yes. Upgrades apply straight away. You can move down to Starter whenever your product and team counts fit its limits.'],
            ['What counts as a product?','Each SKU you forecast, so a T-shirt in three sizes is three products. Archived and deleted products do not count.'],
            ['Do you offer yearly billing?','Yes. Paying yearly costs ten months instead of twelve: $390 for Growth and $990 for Pro.'],
        ],
        'reorder-point-calculator'=>[
            ['What is a reorder point?','The stock level at which you place a new order, so the delivery arrives before you run out. It equals expected demand during the lead time plus safety stock.'],
            ['How do I calculate safety stock?','A common formula is z × σ × √L: the z score for your service level, times the standard deviation of weekly demand, times the square root of the lead time in weeks.'],
            ['What service level should a small shop use?','95% is a good default for steady sellers. Use 98% for products customers expect you to always have, and 90% for slow, expensive or seasonal lines.'],
            ['How often should I review reorder points?','Recalculate whenever sales or lead times change. Shelfvio recalculates every product each time you log a week of sales.'],
        ],
        'inventory-forecasting'=>[
            ['How much sales history do I need?','Four weeks to start. Forecasts get steadier with 12 to 26 weeks. Products with less history show "needs history" instead of a guess.'],
            ['Does it connect to my POS?','You can paste a CSV export from any POS today. Direct POS connections are on the roadmap; the importer accepts SKU, name, stock, lead time, cost, supplier and weekly sales.'],
            ['How does Shelfvio handle trends?','It uses damped trend smoothing, so a product that is growing gets a higher forecast without assuming growth continues forever.'],
            ['Can staff use it without seeing costs or billing?','Yes. Clerks log sales, count stock and receive deliveries. Only owners see billing, and only owners and managers change products or approve orders.'],
        ],
    ];
    return $faq[$slug]??[];
}
add_action('template_redirect',function(){ $GLOBALS['svt_faq']=svt_faq_data(); },20);
function svt_faq($title='Questions'){
    $faq=$GLOBALS['svt_faq']??[];
    if(!$faq)return; ?>
<section class="section faq-wrap"><div class="wrap narrow">
<h2 class="reveal"><?=esc_html($title)?></h2>
<div class="faq">
<?php foreach($faq as $i=>[$q,$a]):?>
<details class="reveal" style="--d:<?=$i?>"><summary><?=esc_html($q)?><?=svt_icon('plus',20)?></summary><p><?=esc_html($a)?></p></details>
<?php endforeach?>
</div></div></section>
<?php }

/* ---------- Forecast chart ----------
 * Solid line for weekly history, dashed line for the forecast with a shaded range,
 * and a "this week" marker. site.js draws the lines in when the chart scrolls into view. */
function svt_path($pts){
    if(!$pts)return '';
    $d='M'.round($pts[0][0],1).' '.round($pts[0][1],1);
    for($i=1;$i<count($pts);$i++){
        [$x0,$y0]=$pts[$i-1];[$x1,$y1]=$pts[$i];
        $cx=($x0+$x1)/2;
        $d.=' C'.round($cx,1).' '.round($y0,1).' '.round($cx,1).' '.round($y1,1).' '.round($x1,1).' '.round($y1,1);
    }
    return $d;
}
function svt_chart($hist,$fc,$band=[],$opts=[]){
    $w=$opts['w']??640;$h=$opts['h']??260;$pad=[18,14,30,40];   // top,right,bottom,left
    $n=count($hist)+count($fc);
    if($n<2)return '<p class="muted">Not enough sales history to chart yet.</p>';
    $max=1;
    foreach($hist as $v)$max=max($max,$v);
    foreach($fc as $i=>$v)$max=max($max,$v+($band[$i]??0));
    $max=ceil($max*1.12/5)*5;
    $X=fn($i)=>$pad[3]+($w-$pad[1]-$pad[3])*$i/($n-1);
    $Y=fn($v)=>$pad[0]+($h-$pad[0]-$pad[2])*(1-$v/$max);
    $hp=[];foreach(array_values($hist) as $i=>$v)$hp[]=[$X($i),$Y($v)];
    $last=count($hist)-1;
    $fp=[[$X($last),$Y(end($hist))]];
    $up=[];$lo=[];
    foreach(array_values($fc) as $i=>$v){
        $x=$X($last+1+$i);$fp[]=[$x,$Y($v)];
        $b=$band[$i]??0;$up[]=[$x,$Y($v+$b)];$lo[]=[$x,$Y(max(0,$v-$b))];
    }
    $id='c'.wp_rand(1000,9999);
    ob_start(); ?>
<svg class="chart" viewBox="0 0 <?=$w?> <?=$h?>" role="img" aria-label="<?=esc_attr($opts['label']??'Weekly units sold and forecast')?>" preserveAspectRatio="none">
<defs><linearGradient id="<?=$id?>a" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6c4cf1" stop-opacity=".22"/><stop offset="1" stop-color="#6c4cf1" stop-opacity="0"/></linearGradient></defs>
<?php for($g=0;$g<=4;$g++):$gy=$pad[0]+($h-$pad[0]-$pad[2])*$g/4;?>
<line class="grid" x1="<?=$pad[3]?>" x2="<?=$w-$pad[1]?>" y1="<?=round($gy,1)?>" y2="<?=round($gy,1)?>"/><text class="axis" x="<?=$pad[3]-8?>" y="<?=round($gy+4,1)?>" text-anchor="end"><?=esc_html(svp_num($max*(1-$g/4)))?></text>
<?php endfor?>
<?php if($up):?><path class="band" d="M<?=round($fp[0][0],1)?> <?=round($fp[0][1],1)?> <?=implode(' ',array_map(fn($p)=>'L'.round($p[0],1).' '.round($p[1],1),$up))?> <?=implode(' ',array_map(fn($p)=>'L'.round($p[0],1).' '.round($p[1],1),array_reverse($lo)))?> Z"/><?php endif?>
<path class="area" fill="url(#<?=$id?>a)" d="<?=svt_path($hp)?> L<?=round(end($hp)[0],1)?> <?=$h-$pad[2]?> L<?=round($hp[0][0],1)?> <?=$h-$pad[2]?> Z"/>
<path class="line-hist draw" pathLength="1" d="<?=svt_path($hp)?>"/>
<?php if(count($fp)>1):?><path class="line-fc draw" pathLength="1" d="<?=svt_path($fp)?>"/><?php endif?>
<line class="today" x1="<?=round($X($last),1)?>" x2="<?=round($X($last),1)?>" y1="<?=$pad[0]?>" y2="<?=$h-$pad[2]?>"/>
<text class="axis today-label" x="<?=round($X($last),1)?>" y="<?=$h-10?>" text-anchor="middle">Last week</text>
<text class="axis" x="<?=$pad[3]?>" y="<?=$h-10?>"><?=count($hist)?> weeks ago</text>
<?php if($fc):?><text class="axis" x="<?=$w-$pad[1]?>" y="<?=$h-10?>" text-anchor="end">+<?=count($fc)?> weeks</text><?php endif?>
<circle class="dot" cx="<?=round($X($last),1)?>" cy="<?=round(end($hp)[1],1)?>" r="5"/>
</svg>
<?php return ob_get_clean();
}
