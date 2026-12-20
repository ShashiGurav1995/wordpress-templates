<?php
defined('ABSPATH') || exit;
function bow_icon($name,$size=22){
    static $icons=[
        'down'=>'M6 9l6 6 6-6',
        'arrow'=>'M3 12h17m-6-6 6 6-6 6',
        'left'=>'M15 5l-7 7 7 7',
        'right'=>'M9 5l7 7-7 7',
        'heart'=>'M20.7 5.7a5.4 5.4 0 0 0-7.6 0L12 6.8l-1.1-1.1a5.4 5.4 0 0 0-7.6 7.6L12 21.5l8.7-8.2a5.4 5.4 0 0 0 0-7.6Z',
        'search'=>'M18.5 10.5a8 8 0 1 1-16 0 8 8 0 1 1 16 0ZM16.5 16.5l5 5',
        'menu'=>'M3 6h18M3 12h18M3 18h18',
        'close'=>'M5 5l14 14M5 19 19 5',
        'filter'=>'M3 7h3m5 0h10M3 17h10m5 0h3M11 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm7 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z',
        'all'=>'M3 4a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1ZM14 4a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1ZM3 15a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1ZM14 15a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1Z',
        'box'=>'M2 8h20v4H2zM4 12v9h16v-9M12 8v13M12 8C3 8 4 2 7 2q3 0 5 6c9 0 8-6 5-6q-3 0-5 6Z',
        'bottle'=>'M9 2h6v3H9zM10 5v2c0 2-3 2-3 5v8q0 2 2 2h6q2 0 2-2v-8c0-3-3-3-3-5V5M7 12h10M7 18h10',
        'bag'=>'M4 8h16l1.5 13h-19zM8 11V6a4 4 0 0 1 8 0v5',
        'tech'=>'M3 16v-4a9 9 0 0 1 18 0v4M3 14q0-2 2-2h2v9H5q-2 0-2-2zm18 0q0-2-2-2h-2v9h2q2 0 2-2z',
        'book'=>'M5 3h11v18H5ZM3 6h4M3 10h4M3 14h4M3 18h4M10 7h3M20 4v14l-1 2-1-2V4z',
        'shirt'=>'M8 3 2 6l2 6 3-1v10h10V11l3 1 2-6-6-3a4 4 0 0 1-8 0Z',
        'food'=>'M3 8h14v6a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6ZM17 9h2a3 3 0 0 1 0 6h-2M6 5V3m4 2V2m4 3V3M2 21h17',
        'spa'=>'M12 21C6 16 6 9 12 3c6 6 6 13 0 18ZM12 21C5 21 2 16 2 9c3 0 5 2 6 3m4 9c7 0 10-5 10-12-3 0-5 2-6 3',
        'leaf'=>'M4 17C1 10 7 6 13 6q5 0 8-4c1 10-1 20-13 17M2 22q3-7 13-11',
        'star'=>'M12 2l3 6.4 7 .9-5.2 5 1.4 7L12 18l-6.2 3.3 1.4-7-5.2-5 7-.9Z',
        'pin'=>'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'check'=>'M4 12l5 5L20 6',
        'fire'=>'M12 2c0 7-6 8-5 12q-2-1-2-4C0 22 17 27 20 16c2-6-2-11-8-14Z',
    ];
    return '<svg class="i i-'.esc_attr($name).'" width="'.$size.'" height="'.$size.'" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="'.($icons[$name]??'').'"/></svg>';
}
function bow_logo(){
    echo '<a class="logo" href="'.esc_url(home_url('/')).'"><img width="44" height="41" src="'.esc_url(get_template_directory_uri().'/assets/bow.svg').'" alt="">bowfolk</a>';
}