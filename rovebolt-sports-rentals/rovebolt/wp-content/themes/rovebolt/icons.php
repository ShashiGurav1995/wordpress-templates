<?php
defined('ABSPATH') || exit;
function rv_icon($name,$size=20){
    $path=match($name){
        'heart'=>'<path d="M12 21 3.6 13C-2 7 6 0 12 6.4 18 0 26 7 20.4 13Z"/>',
        'pin'=>'<circle cx="12" cy="10" r="3"/><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>',
        'date'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18M8 14h1m3 0h1m3 0h1m-9 3h1m3 0h1"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 6 6"/>',
        'filters'=>'<path d="M3 7h5m5 0h8M3 17h10m5 0h3"/><circle cx="10" cy="7" r="2.5"/><circle cx="15" cy="17" r="2.5"/>',
        'star'=>'<path fill="currentColor" stroke-width="1" d="m12 2 3 6.5 7.2 1-5.3 5 1.3 7L12 18l-6.2 3.5 1.3-7-5.3-5 7.2-1Z"/>',
        'plus'=>'<path d="M5 12h14M12 5v14"/>',
        'down'=>'<path d="m6 9 6 6 6-6"/>',
        'prev'=>'<path d="m15 6-6 6 6 6"/>',
        'arrow'=>'<path d="M3 12h18m-7-7 7 7-7 7"/>',
        'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
        'chat'=>'<path d="M21 11a9 9 0 0 1-12 9l-7 2 2-7A9 9 0 1 1 21 11Z"/>',
        'All gear'=>'<rect x="2.5" y="2.5" width="7.5" height="7.5" rx="1.6"/><rect x="14" y="2.5" width="7.5" height="7.5" rx="1.6"/><rect x="2.5" y="14" width="7.5" height="7.5" rx="1.6"/><rect x="14" y="14" width="7.5" height="7.5" rx="1.6"/>',
        'Cycling'=>'<circle cx="5" cy="16" r="4"/><circle cx="19" cy="16" r="4"/><path d="m5 16 4-8 4 8H5m8 0 3-8H9L8 5M6 5h4m9 11L15 4h3q4 0 2 3"/>',
        'Water sports'=>'<path d="M3 17c7-2 7-14 18-14-1 8-4 11-8 14M2 20q2-2 5 0t5 0 5 0 5 0M11 14l4-4"/>',
        'Camping'=>'<path d="m10 3 11 17H3L14 3m-7 17 5-8 5 8M1 20h22"/>',
        'Racket sports'=>'<ellipse cx="14.5" cy="9" rx="6.2" ry="8" transform="rotate(40 14.5 9)"/><path d="M8 11 7 17l6-2M3 21l5-5M12 6l6 6m-7-2 5-5m-2 8 5-5"/><circle cx="18.8" cy="19.6" r="2.4"/>',
        'Snow sports'=>'<path d="M12 2v20M3 7l18 10M3 17 21 7M9 3l3 3 3-3M9 21l3-3 3 3M3 11l4-2-1-4m12 14-1-4 4-2M6 19l1-4-4-2m18-2-4-2 1-4"/>',
        'Golf'=>'<path d="M7 16V2l11 4-11 4M4 15c-6 2-2 6 7 6s16-6 0-7"/><circle cx="15" cy="17" r="1"/>',
        'Climbing'=>'<path d="M1 20 10 4l9 16H1Zm13-9 3-5 6 14h-5M6 11l3 2 2-3 3 2"/>',
        'Fitness'=>'<path d="M2 9v6m20-6v6M8 11h8m-8 2h8"/><rect x="4" y="6" width="4" height="12" rx="1"/><rect x="16" y="6" width="4" height="12" rx="1"/>',
        default=>''
    };
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="'.($size>=25?'1.55':'1.85').'" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}
