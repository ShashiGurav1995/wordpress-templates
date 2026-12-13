<?php
defined('ABSPATH') || exit;
function pl_icon($name,$size=20){
    $path=match($name){
        'heart'=>'<path d="M12 21 3.6 13C-2 7 6 0 12 6.4 18 0 26 7 20.4 13Z"/>',
        'pin'=>'<circle cx="12" cy="10" r="3"/><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>',
        'book'=>'<path d="M12 6C9 4 6 3 2 4v15c4-1 7 0 10 2 3-2 6-3 10-2V4c-4-1-7 0-10 2v15"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 6 6"/>',
        'filters'=>'<path d="M3 7h6m5 0h7M3 17h10m5 0h3"/><circle cx="10" cy="7" r="2.5"/><circle cx="16" cy="17" r="2.5"/>',
        'star'=>'<path fill="currentColor" stroke-width="1" d="m12 2 3 6.5 7.2 1-5.3 5 1.3 7L12 18l-6.2 3.5 1.3-7-5.3-5 7.2-1Z"/>',
        'verified'=>'<path fill="#ffd144" stroke-width="1.5" d="M9 3q3-4 6 0 5-1 5 4 5 2 2 6 2 5-3 6-1 5-6 3-4 3-7-1-5 0-4-5-4-4 0-7-1-5 4-5Z"/><path d="m7.5 12 3 3 6-6"/>',
        'down'=>'<path d="m6 9 6 6 6-6"/>',
        'next'=>'<path d="m9 6 6 6-6 6"/>',
        'prev'=>'<path d="m15 6-6 6 6 6"/>',
        'arrow'=>'<path d="M3 12h18m-7-7 7 7-7 7"/>',
        'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
        'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
        'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'chat'=>'<path d="M21 11a9 9 0 0 1-12 9l-7 2 2-7A9 9 0 1 1 21 11Z"/>',
        default=>'',
    };
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}
function pl_subject($name){
    $path=match($name){
        'All subjects'=>'<rect x="3" y="3" width="11" height="11" rx="3" fill="#ffce32"/><rect x="19" y="3" width="11" height="11" rx="3"/><rect x="3" y="19" width="11" height="11" rx="3"/><rect x="19" y="19" width="11" height="11" rx="3" fill="#ffce32"/>',
        'Maths'=>'<g transform="rotate(-10 16 16)"><rect x="5" y="2" width="23" height="29" rx="4"/><rect x="9" y="6" width="15" height="6" rx="1" fill="#ffce32"/><path d="M10 17h1m5 0h1m5 0h1M10 22h1m5 0h1m5 0h1M10 26h1m5 0h1m5 0h1"/></g>',
        'English'=>'<path d="M2 8h29v21H2Z" fill="#ffce32"/><path d="M16.5 8Q10 3 4 4v20q7-1 12.5 4 5-5 12.5-4V4Q22 3 16.5 8Z" fill="white"/><path d="M16.5 8v20M8 11l5 2m-5 3 5 2m7-5 5-2m-5 7 5-2"/>',
        'Science'=>'<path d="M11 3h11m-9 0v9L4 26q-2 5 4 5h17q5 0 4-5l-9-14V3"/><path d="m9 19-5 8q-1 4 4 4h17q5 0 4-4l-5-8c-6 4-9-3-15 0Z" fill="#ffce32"/><path d="M12 25h.1m6-2h.1M9 9h.1m14 18h.1"/><circle cx="26" cy="9" r="2"/>',
        'Languages'=>'<path fill="#ffce32" d="M13 15h18v13h-3v4l-6-4h-9Z"/><path fill="white" d="M2 3h21v18H11l-6 5v-5H2Z"/><path d="m8 16 4-9 4 9m-7-3h6M23 21l3 4m-1-5-5 5"/>',
        'Music'=>'<path d="M11 25V7l17-4v18"/><path d="M11 12V7l17-4v5Z" fill="#ffce32"/><ellipse cx="7" cy="26" rx="5" ry="4" transform="rotate(-24 7 26)" fill="#ffce32"/><ellipse cx="24" cy="22" rx="5" ry="4" transform="rotate(-24 24 22)" fill="#ffce32"/>',
        'Coding'=>'<rect x="4" y="5" width="25" height="19" rx="2"/><path fill="#ffce32" d="M4 24h25l3 4-2 1H3l-2-1Z"/><path d="m12 11-4 4 4 3m9-7 4 4-4 3m-3-8-3 9"/>',
        'Art'=>'<path d="M30 14C30-1 3-2 2 16c-1 11 10 16 17 14 6-2-3-8 4-9 5 0 7-2 7-7Z"/><circle cx="9" cy="12" r="2.2" fill="#ffce32"/><circle cx="16" cy="8" r="2.2"/><circle cx="23" cy="12" r="2.2" fill="#ffce32"/><circle cx="9" cy="21" r="2.2"/>',
        default=>'<path fill="#ffce32" d="M7 15v9q9 7 19 0v-9Z"/><path fill="white" d="m1 12 16-8 15 8-15 8Z"/><path d="m17 12 13 2v10m-2 3 2-4 2 4"/>'
    };
    return '<svg aria-hidden="true" width="32" height="32" viewBox="0 0 33 33" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}
