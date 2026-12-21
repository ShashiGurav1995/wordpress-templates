<?php
defined('ABSPATH') || exit;
// Guide pages under /guides/. The text and the tool for each live in the theme's view-guides.php.
const DW_GUIDES=[
    'training-matrix'=>[
        'title'=>'How to build a training matrix for your team',
        'short'=>'Training matrix template',
        'desc'=>'What a training matrix is, how to decide which positions need which courses, and a free builder that turns your positions and courses into a matrix you can print or download as CSV.',
        'icon'=>'grid-3x3',
        'tool'=>'Training matrix builder',
    ],
    'renewal-intervals'=>[
        'title'=>'Training renewal intervals: how often common certifications expire',
        'short'=>'Renewal intervals',
        'desc'=>'Common renewal intervals for forklift, first aid, food handler, harassment prevention, bloodborne pathogens and fire extinguisher training, where to check the rule for your state, and a free expiry date calculator.',
        'icon'=>'calendar-clock',
        'tool'=>'Expiry date calculator',
    ],
    'training-records-audit'=>[
        'title'=>'Training records audit checklist for employers',
        'short'=>'Training records audit',
        'desc'=>'What an inspector or client auditor asks to see about employee training, how long to keep records, and a free checklist that scores how ready you are and lists what to fix first.',
        'icon'=>'clipboard-check',
        'tool'=>'Audit readiness checklist',
    ],
];
