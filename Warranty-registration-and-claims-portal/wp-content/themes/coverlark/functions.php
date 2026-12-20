<?php
defined('ABSPATH') || exit;
add_theme_support('title-tag');
add_theme_support('html5',['style','script']);
function cl_asset($file) { return esc_url(get_template_directory_uri().'/assets/'.$file); }
function cl_icon($name,$size=20) {
    static $icons;
    $icons??=json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function cl_brand() { ?>
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img width="37" height="39" src="<?=cl_asset('mark.svg')?>" alt="">Coverlark</a>
<?php }
function cl_link($page='', $args=[]) {return esc_url(clk_url($page,$args));}
function cl_app($tab='dashboard',$args=[]) {return cl_link('workspace',['tab'=>$tab]+$args);}
function cl_form($action,$values=[],$class='') {
    echo '<form method="post" '.($class==='remove'?'data-confirm="This will permanently delete the record or remove access. Continue?" ':'').'class="'.esc_attr($class).'"><input type="hidden" name="clk_do" value="'.esc_attr($action).'">';
    wp_nonce_field('portal_'.$action,'_clk',false);
    foreach($values as $key=>$value) echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
}
function cl_error(){
    if (!empty($GLOBALS['clk_error'])) echo '<p class="message error" role="alert">'.esc_html($GLOBALS['clk_error']).'</p>';
}
function cl_field($name,$label,$type='text',$default='',$extra='') {
    $v=$type==='password'?'':(isset($_POST[$name]) && is_string($_POST[$name])?wp_unslash($_POST[$name]):$default);
    echo '<label>'.esc_html($label);
    if ($type==='textarea') echo '<textarea maxlength="3000" rows="4" name="'.$name.'" '.$extra.'>'.esc_textarea($v).'</textarea>';
    else echo '<input type="'.$type.'" name="'.$name.'" value="'.esc_attr($v).'" required '.$extra.'>';
    echo '</label>';
}
function cl_start($text='Get started free',$class='') { ?>
<a href="<?=cl_link(is_user_logged_in()?'workspace':'signup')?>" class="btn <?=$class?>"><?=is_user_logged_in()?'Open dashboard':esc_html($text)?> <?=cl_icon('arrow-right',20)?></a>
<?php }
function cl_meta(){
    if (is_front_page()) return ['Warranty Registration and Claims Portal | Coverlark','Register products, verify coverage, and manage warranty claims in one shared portal for small and mid-sized businesses.'];
    if (is_page('pricing')) return ['Warranty Management Software Pricing | Coverlark','Compare Coverlark warranty portal plans, staff seats and monthly pricing. Start free with two staff members and a customer portal.'];
    if (is_page('compare')) return ['Warranty Portal vs Spreadsheets | Coverlark','Compare warranty tracking in spreadsheets with a dedicated registration and claims portal for product teams.'];
    return [is_404()?'Page not found | Coverlark':get_the_title().' | Coverlark','Access your Coverlark warranty workspace.'];
}
add_filter('pre_get_document_title',fn()=>cl_meta()[0]);
add_action('wp_head',function(){
    echo '<link rel="icon" type="image/svg+xml" href="'.cl_asset('mark.svg').'"><meta name="description" content="'.esc_attr(cl_meta()[1]).'"><meta property="og:title" content="'.esc_attr(cl_meta()[0]).'"><meta property="og:image" content="'.cl_asset('headphones.png').'">';
    if(is_front_page()) {
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Coverlark','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']]).'</script>';
    }
});
add_filter('wp_robots',function($robots){
    if(is_page(['login','workspace','signup','join'])) $robots['noindex']=true;
    return $robots;
});
add_action('wp_enqueue_scripts',function(){
    wp_dequeue_style('wp-block-library');
    wp_enqueue_style('coverlark',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    if(!is_front_page()) wp_enqueue_style('coverlark-ui',cl_asset('portal.css'),['coverlark'],filemtime(__DIR__.'/assets/portal.css'));
    wp_enqueue_script('coverlark',cl_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
},100);
