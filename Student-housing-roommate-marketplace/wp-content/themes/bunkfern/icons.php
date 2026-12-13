<?php
defined('ABSPATH') || exit;
function bk_icon($name,$size=20){
    $path=match($name){
        'heart'=>'<path d="M12 20.5 4.2 13C-.6 8.2 5.6 1.4 12 7.4c6.4-6 12.6.8 7.8 5.6Z"/>',
        'pin'=>'<circle cx="12" cy="10" r="2.8"/><path d="M19.5 10c0 5.2-7.5 11.5-7.5 11.5S4.5 15.2 4.5 10a7.5 7.5 0 0 1 15 0Z"/>',
        'cap'=>'<path d="m2 9 10-5 10 5-10 5Z"/><path d="M6 11v5c3 2.6 9 2.6 12 0v-5M22 9v6"/>',
        'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4m8-4v4"/>',
        'wallet'=>'<path d="M4 7h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6a2 2 0 0 1 2-2h11"/><circle cx="16.5" cy="14" r="1.3" fill="currentColor"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5.5 5.5"/>',
        'filters'=>'<path d="M3 7h6m5 0h7M3 17h10m5 0h3"/><circle cx="11.5" cy="7" r="2.5"/><circle cx="15.5" cy="17" r="2.5"/>',
        'star'=>'<path fill="currentColor" stroke-width="1" d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5-4.8-4.6 6.6-.9Z"/>',
        'shield'=>'<path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.2 7.5 9.5 4.4-1.3 7.5-4.9 7.5-9.5V6Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
        'verified'=>'<path fill="#FFD86B" stroke-width="1.5" d="M9 3q3-4 6 0 5-1 5 4 5 2 2 6 2 5-3 6-1 5-6 3-4 3-7-1-5 0-4-5-4-4 0-7-1-5 4-5Z"/><path d="m7.5 12 3 3 6-6"/>',
        'down'=>'<path d="m6 9 6 6 6-6"/>',
        'next'=>'<path d="m9 6 6 6-6 6"/>',
        'prev'=>'<path d="m15 6-6 6 6 6"/>',
        'arrow'=>'<path d="M4 12h16m-6-6 6 6-6 6"/>',
        'menu'=>'<path d="M3 7h18M3 12h18M3 17h18"/>',
        'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
        'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'chat'=>'<path d="M20.5 11.5a8.5 8.5 0 0 1-12.3 7.6L3 20.5l1.4-4.9A8.5 8.5 0 1 1 20.5 11.5Z"/>',
        'users'=>'<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.8 3.1-6 6.5-6s5.9 2.2 6.5 6"/><path d="M15.5 4.8a3.5 3.5 0 0 1 0 6.4M18 14.4c2 .8 3.2 2.8 3.5 5.6"/>',
        'walk'=>'<circle cx="13" cy="4" r="2"/><path d="m10 21 2-6 3 3v4M8 11l2.5-3.5 3 .5 2 3.5 2.5 1M10.5 7.5 9 14"/>',
        'video'=>'<rect x="3" y="6" width="13" height="12" rx="3"/><path d="m16 10.5 5-3v9l-5-3"/>',
        'key'=>'<circle cx="8" cy="15" r="4.5"/><path d="m11.5 11.5 8-8M16 7l2.5 2.5M18.5 4.5 21 7"/>',
        'flag'=>'<path d="M5 21V4m0 0h11l-2 4 2 4H5"/>',
        'sparkle'=>'<path d="M12 3c.7 4.6 2.4 6.3 7 7-4.6.7-6.3 2.4-7 7-.7-4.6-2.4-6.3-7-7 4.6-.7 6.3-2.4 7-7Z"/><path d="M19 15.5c.3 1.9 1 2.6 2.5 3-1.5.4-2.2 1.1-2.5 3-.3-1.9-1-2.6-2.5-3 1.5-.4 2.2-1.1 2.5-3Z"/>',
        'home'=>'<path d="M3.5 11 12 4l8.5 7v8.5a1.5 1.5 0 0 1-1.5 1.5H5a1.5 1.5 0 0 1-1.5-1.5Z"/><path d="M9.5 21v-6h5v6"/>',
        'check'=>'<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        // perks
        'furnished'=>'<path d="M4 12V8a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v4"/><path d="M2.5 13a2 2 0 0 1 4 0v2h11v-2a2 2 0 0 1 4 0v5h-19ZM5 18v2m14-2v2"/>',
        'bills'=>'<path d="M13 2 5 13.5h6L10 22l8-11.5h-6Z"/>',
        'wifi'=>'<path d="M2.5 9a14 14 0 0 1 19 0M5.5 12.5a9.5 9.5 0 0 1 13 0M8.6 16a5 5 0 0 1 6.8 0"/><circle cx="12" cy="19.3" r="1" fill="currentColor"/>',
        'laundry'=>'<rect x="4" y="2.5" width="16" height="19" rx="3"/><circle cx="12" cy="13.5" r="4.5"/><path d="M7.5 6h.1m3 0h.1"/>',
        'desk'=>'<path d="M3 9h18M5 9v11m14-11v11M14 9v6h5"/><rect x="7" y="3" width="7" height="5" rx="1"/>',
        'ac'=>'<path d="M12 2v20M4 6.5l16 11M4 17.5l16-11"/><path d="m9.5 3.5 2.5 2 2.5-2M9.5 20.5l2.5-2 2.5 2"/>',
        'bike'=>'<circle cx="6" cy="16" r="3.8"/><circle cx="18" cy="16" r="3.8"/><path d="m6 16 4-7h6l2 7M9 6h3m-2 3 2.5 7"/>',
        'transit'=>'<rect x="5" y="3" width="14" height="14" rx="4"/><path d="M5 10.5h14M9 14h.1m5.8 0h.1M8 21l2-4m6 4-2-4"/>',
        default=>'',
    };
    return '<svg class="ico" aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}
/** Two-tone illustrated icons for room-type chips. */
function bk_type_icon($type){
    $path=match($type){
        'Private room'=>'<path d="M4 15h28v12H4Z" fill="#FFD86B"/><path d="M4 27v3m28-3v3M4 15V8a3 3 0 0 1 3-3h22a3 3 0 0 1 3 3v7"/><rect x="8" y="9.5" width="8" height="5.5" rx="2.5" fill="#fff"/><rect x="20" y="9.5" width="8" height="5.5" rx="2.5" fill="#fff"/>',
        'Ensuite room'=>'<path d="M3 21h16v7H3Z" fill="#FFD86B"/><path d="M3 28v3m16-3v3M3 21v-6a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6"/><path d="M24 31V9a4 4 0 0 1 8 0v1" /><path d="M29 13.5h6" /><path d="M31 17v1.5m-3 1v1.5m6-1.5v1.5" stroke="#1F6B4C"/>',
        'Shared room'=>'<path d="M5 4v28M31 4v28" /><path d="M5 12h26M5 25h26" /><path d="M5 9h26v3H5ZM5 22h26v3H5Z" fill="#FFD86B"/><rect x="8" y="6" width="7" height="3" rx="1.5" fill="#fff"/><rect x="8" y="19" width="7" height="3" rx="1.5" fill="#fff"/><path d="M26 12v10" />',
        'Studio sublet'=>'<path d="M3 15 18 4l15 11v15a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" fill="#fff"/><path d="M8 32V20h8v12" fill="#FFD86B"/><rect x="21" y="19" width="7" height="6" rx="1.5" fill="#D7EFE0"/><circle cx="14" cy="26.5" r=".6" fill="currentColor"/>',
        default=>'<rect x="3" y="3" width="13" height="13" rx="4" fill="#FFD86B"/><rect x="20" y="3" width="13" height="13" rx="4"/><rect x="3" y="20" width="13" height="13" rx="4"/><rect x="20" y="20" width="13" height="13" rx="4" fill="#D7EFE0"/>',
    };
    return '<svg aria-hidden="true" width="34" height="34" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}
function bk_logo($size=40){
    $svg=file_get_contents(get_theme_file_path('assets/mark.svg'));
    return str_replace('<svg ','<svg class="mark" aria-hidden="true" width="'.(int)$size.'" height="'.(int)$size.'" ',$svg);
}
