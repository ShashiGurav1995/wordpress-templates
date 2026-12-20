<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','gallery','caption']);
});
function riff_asset($file) {
    return get_theme_file_uri('assets/'.$file);
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('riffloft',riff_asset('site.css'),[],filemtime(get_theme_file_path('assets/site.css')));
    wp_enqueue_script('riffloft',riff_asset('site.js'),[],filemtime(get_theme_file_path('assets/site.js')),true);
});
function riff_icon($name,$size=20) {
    $paths=[
      'pin'=>'<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/>',
      'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18"/>',
      'search'=>'<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>',
      'heart'=>'<path d="M20.4 5.6c-2.6-2.6-6.2-1.9-8.4.6-2.2-2.5-5.8-3.2-8.4-.6C1 8.2 1.9 12 4.2 14.2L12 21l7.8-6.8c2.3-2.2 3.2-6 .6-8.6Z"/>',
      'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1.7"/><rect x="14" y="3" width="7" height="7" rx="1.7"/><rect x="3" y="14" width="7" height="7" rx="1.7"/><rect x="14" y="14" width="7" height="7" rx="1.7"/>',
      'Recording'=>'<rect x="9" y="2" width="6" height="13" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2m-7 9v3m-3 0h6"/>',
      'Rehearsal'=>'<path d="M7 17V6l13-3v12M7 10l13-3"/><ellipse cx="4.5" cy="18" rx="3" ry="2.5"/><ellipse cx="17" cy="16" rx="3" ry="2.5"/>',
      'Photography'=>'<path d="M4 6h3l2-3h6l2 3h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/><circle cx="12" cy="13" r="4"/>',
      'Dance'=>'<circle cx="13" cy="4" r="2"/><path d="m4 7 8 2 4 5 5-1M12 9l6-2 3-4M12 9l-2 5 5 2-1 6m-4-8-3 4-5 2"/>',
      'Podcast'=>'<path d="M3 16v-4a9 9 0 0 1 18 0v4"/><rect x="3" y="12" width="5" height="9" rx="2"/><rect x="16" y="12" width="5" height="9" rx="2"/>',
      'Video'=>'<rect x="2" y="5" width="14" height="14" rx="3"/><path d="m16 10 6-4v12l-6-4"/>',
      'filter'=>'<path d="M3 7h5m4 0h9M3 17h10m4 0h4"/><circle cx="10" cy="7" r="2.4"/><circle cx="15" cy="17" r="2.4"/>',
      'star'=>'<path fill="currentColor" d="m12 2 3 6.6 7 1-5.2 5 1.3 7L12 18l-6.2 3.6 1.3-7L2 9.6l7-1Z"/>',
      'users'=>'<circle cx="9" cy="8" r="4"/><path d="M2 21v-1a7 6 0 0 1 14 0v1M16 5a4 4 0 0 1 0 7m2 3a6 6 0 0 1 4 6"/>',
      'left'=>'<path d="m15 6-6 6 6 6"/>','right'=>'<path d="m9 6 6 6-6 6"/>','down'=>'<path d="m6 9 6 6 6-6"/>',
      'arrow'=>'<path d="M3 12h17m-6-6 6 6-6 6"/>','close'=>'<path d="m6 6 12 12M6 18 18 6"/>',
      'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>','check'=>'<path d="m4 12 5 5L20 6"/>',
      'layers'=>'<path d="m12 2 10 5-10 5L2 7zM2 12l10 5 10-5M2 17l10 5 10-5"/>',
      'plus'=>'<path d="M12 4v16M4 12h16"/>'
    ];
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round">'.($paths[$name]??'').'</svg>';
}
function riff_logo(){
    echo '<a class="logo" href="'.esc_url(home_url('/')).'"><img src="'.esc_url(riff_asset('mark.svg')).'" alt="">Riffloft</a>';
}
function riff_fields($task,$values=[]){
    wp_nonce_field('riffloft');
    foreach(['action'=>'riffloft','task'=>$task]+$values as $key=>$val) echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($val).'">';
}
function riff_post($task,$values=[],$class='stack') {
    echo '<form method="post" enctype="multipart/form-data" class="'.esc_attr($class).'" action="'.esc_url(admin_url('admin-post.php')).'">';
    riff_fields($task,$values);
}
function riff_view(){
    return is_singular('rl_space')?'detail':rl_field('view','explore');
}
function riff_host_name($id) {
    return get_the_author_meta('display_name',$id) ?: 'Riffloft host';
}
function riff_time($h) {
    return ($h%12 ?: 12).($h>=12 && $h<24?' PM':' AM');
}
function riff_auth_button($label,$action='signup',$class='btn',$role='guest'){
    echo '<button type="button" class="'.esc_attr($class).'" data-auth="'.esc_attr($action).'" data-role="'.esc_attr($role).'">'.esc_html($label).'</button>';
}
function riff_save($id){
    echo '<button class="save" aria-label="Save '.esc_attr(get_the_title($id)).'" aria-pressed="false" data-save="'.intval($id).'">'.riff_icon('heart',21).'</button>';
}
function riff_card($post){
    $id=$post->ID;
    $data=rl_data($id);
    [$score,$count]=rl_score($id);
    $url=get_permalink($id);
    if(rl_day(rl_field('day'))) $url=add_query_arg('day',rl_field('day'),$url);
    ?>
    <article class="card" data-id="<?= $id ?>">
        <a href="<?= esc_url($url) ?>">
            <div class="photo"><img src="<?= esc_url(rl_image($id)) ?>" alt="<?= esc_attr($post->post_title) ?>" loading="lazy"></div>
            <div class="cardtitle"><h3><?= esc_html($post->post_title) ?></h3><span><?= riff_icon('star',14) ?> <?= $score ?: 'New' ?></span></div>
            <div class="muted"><?= esc_html($data['area'].', '.$data['city']) ?></div>
            <div class="terms"><b>$<?= (int)$data['rate'] ?></b> / hour <i>·</i> <?= riff_icon('users',16) ?> <?= (int)$data['guests'] ?> guests</div>
        </a>
        <?php riff_save($id); ?>
    </article>
    <?php
}
require_once __DIR__.'/seo.php';
// The marketplace date is not the day of a WordPress post archive.
add_filter('request',function($vars){
    if(isset($_GET['day']) && is_string($_GET['day']) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$_GET['day'])) unset($vars['day']);
    return $vars;
});