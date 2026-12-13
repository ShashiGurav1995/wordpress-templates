<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','search-form']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('rovefold',get_stylesheet_uri(),[],filemtime(get_theme_file_path('style.css')));
    wp_enqueue_script('rovefold',get_theme_file_uri('market.js'),[],filemtime(get_theme_file_path('market.js')),true);
});
function rv_page() {
    if (is_front_page()) return 'home';
    if (is_singular(['rf_piece','rf_closet'])) return substr(get_post_type(),3);
    if (is_page() && defined('RF_PAGES')) {
        foreach (RF_PAGES as $slug=>$title) if (is_page((int)get_option('rf_page_'.$slug))) return $slug;
    }
    return 'content';
}
function rv_get($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
}
function rv_link($page,$args=[]) {return esc_url(rf_url($page,$args));}
function rv_asset($file) {return esc_url(get_theme_file_uri('assets/'.$file));}
function rv_icon($name,$size=20) {
    $icons=[
        'search'=>'<circle cx="10.8" cy="10.8" r="7.6"/><path d="m16.4 16.4 5 5"/>',
        'heart'=>'<path d="M20.6 5.7a5.4 5.4 0 0 0-7.7 0L12 6.6l-.9-.9a5.4 5.4 0 0 0-7.7 7.7L12 22l8.6-8.6a5.4 5.4 0 0 0 0-7.7Z" transform="translate(0 -1)"/>',
        'chat'=>'<path d="M21.5 11.6c0 5.1-4.2 9-9.5 9-1.6 0-3.2-.3-4.5-1L2.7 21l1.4-4.5a8.7 8.7 0 0 1-1.6-5C2.5 6.6 6.8 3 12 3s9.5 3.6 9.5 8.6Z"/><path d="M8 12h.1M12 12h.1M16 12h.1" stroke-width="2.4"/>',
        'arrow'=>'<path d="M3 12h18m-7-7 7 7-7 7"/>','back'=>'<path d="M21 12H3m7-7-7 7 7 7"/>',
        'down'=>'<path d="m6 9 6 6 6-6"/>','up'=>'<path d="M5 19 19 5M5 5h14v14"/>',
        'plus'=>'<path d="M12 4v16M4 12h16"/>','user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/>',
        'menu'=>'<path d="M2 6h20M2 12h20M2 18h20"/>',
        'spark'=>'<path d="M12 0v24M0 12h24M3.5 3.5l17 17m-17 0 17-17" stroke-width="3.6" stroke-linecap="butt"/>',
    ];
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.$icons[$name].'</svg>';
}
function rv_brand(){ ?>
    <a class="brand" href="<?= esc_url(home_url('/')) ?>"><img src="<?= rv_asset('mark.svg') ?>" alt="">rovefold</a>
<?php }
function rv_form($action,$id=0) { ?>
    <form class="stack" method="post" <?= $action==='list'?'enctype="multipart/form-data"':'' ?>>
    <?php wp_nonce_field('rf_'.$action); ?>
    <input type="hidden" name="rf_action" value="<?= esc_attr($action) ?>"><input type="hidden" name="id" value="<?= absint($id) ?>">
<?php }
function rv_select($name,$label,$items,$filter=false) { ?>
    <label><?= esc_html($label) ?><select name="<?= esc_attr($name) ?>" <?= $filter?'':'required' ?>>
    <?php if ($filter) echo '<option value="">All</option>';
    foreach($items as $value): ?><option <?= selected(rv_get($name),$value,false) ?>><?= esc_html($value) ?></option><?php endforeach; ?>
    </select></label>
<?php }
function rv_field($name,$label,$type='text',$max=100,$attrs='') { ?>
    <label><?= esc_html($label) ?><input required name="<?= esc_attr($name) ?>" type="<?= esc_attr($type) ?>" maxlength="<?= $max ?>" <?= $attrs ?>></label>
<?php }
require_once __DIR__.'/cards.php';
require_once __DIR__.'/seo.php';
