<?php
function tv_icon($key) {
    static $paths=[
        'heart'=>'M20.8 4.8a5.5 5.5 0 0 0-7.8 0L12 6l-1.1-1.2a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.4a5.5 5.5 0 0 0 0-7.8Z',
        'pin'=>'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'date'=>'M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2ZM7 3v4m10-4v4M3 10h18',
        'guests'=>'M15 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM3 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1M18 4q5 3 0 7m1 3q4 1 4 6',
        'search'=>'M18 10.5a7.5 7.5 0 1 1-15 0 7.5 7.5 0 1 1 15 0Zm-2 5.5 5 5',
        'filter'=>'M3 7h4m4 0h10M3 17h10m4 0h4M11 7a2 2 0 1 1-4 0 2 2 0 1 1 4 0Zm6 10a2 2 0 1 1-4 0 2 2 0 1 1 4 0Z',
        'arrow'=>'M4 12h16m-7-7 7 7-7 7',
        'down'=>'m6 9 6 6 6-6','menu'=>'M3 6h18M3 12h18M3 18h18','close'=>'M5 5l14 14M5 19 19 5',
        'star'=>'m12 2 3 6.3 7 1-5 5 1.2 7-6.2-3.4-6.2 3.4 1.2-7-5-5 7-1Z',
        'award'=>'M18 9a6 6 0 1 1-12 0 6 6 0 0 1 12 0ZM8 14l-1 8 5-3 5 3-1-8M10 9l1 1 3-3',
        'All cuisines'=>'M4 3v5q0 3 3 3t3-3V3M7 3v18m12 0V3q-5 2-5 11h5',
        'Italian'=>'M3 21 9 2q9 2 13 12L3 21ZM8 6q7 1 10 10m-9-4h.1m3 3h.1M7 17h.1',
        'Japanese'=>'M3 12h18q-1 8-9 8t-9-8ZM9 21h6M6 12V8a2 2 0 0 1 4 0v4m-2 0V8m3-6 11 5M9 5l13 4',
        'Mexican'=>'M2 18a10 10 0 0 1 20 0H2Zm13 0q0-7-5-9M4 12q-3-6 3-5 2-5 6-2 5-3 6 3 5 0 3 7M6 15h.1m3-2h.1',
        'Indian'=>'M2 12h20q-1 8-10 8T2 12ZM4 12q1-4 4-3 4-4 8 0 3-1 4 3M9 21h6M10 5q-2-1 0-3m4 3q-2-1 0-3',
        'French'=>'M9 13 6 5Q12 2 18 5l-3 8q-3-1-6 0ZM6 6Q1 8 3 14l5-2m10-6q5 2 3 8l-5-2M3 14l2 6 3-7m13 1-2 6-3-7',
        'Mediterranean'=>'M2 13h20q-2 8-10 8T2 13Zm3 0Q0 10 5 6q3-1 5 2-1-6 5-6 2 5-2 8 4-6 8-2 1 3-2 5M7 10l3 3m7-3-3 3',
        'American'=>'M3 10q0-7 9-7t9 7H3ZM2 13h7l3 2 4-2h6M3 17h18q0 4-4 4H7q-4 0-4-4ZM9 6h.1m5 1h.1',
        'Korean'=>'M2 13h20q-2 8-10 8T2 13ZM5 13q-1-6 7-6t7 6M14 7l6-5m-3 7 5-3M8 10h.1m4 1h.1',
    ];
    return '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="'.($paths[$key]??$paths['All cuisines']).'"/></svg>';
}
