<?php
defined('ABSPATH') || exit;
// Guide pages under /guides/. The text and the tool for each live in the theme's view-guides.php.
const SW_GUIDES=[
    'how-to-write-an-sop'=>[
        'title'=>'How to write a standard operating procedure people follow',
        'short'=>'Writing an SOP',
        'desc'=>'A plain format for SOPs that works on the floor: one task, a trigger, numbered steps with the dangerous ones marked, and an owner. Includes a free SOP builder you can print.',
        'icon'=>'list-ordered',
        'tool'=>'SOP builder',
    ],
    'sop-review-schedule'=>[
        'title'=>'How often to review SOPs, and how to keep the schedule',
        'short'=>'SOP review schedule',
        'desc'=>'Review intervals by risk, what to check in a review, and a free planner that spreads your documents across the year so reviews never pile up in one month.',
        'icon'=>'calendar-clock',
        'tool'=>'Review schedule planner',
    ],
    'employee-onboarding-checklist'=>[
        'title'=>'Employee onboarding checklist for operations teams',
        'short'=>'Onboarding checklist',
        'desc'=>'What a new starter on an operations team needs on day one, in week one and by day thirty, which documents to make them read and sign, and a free checklist builder.',
        'icon'=>'clipboard-check',
        'tool'=>'Onboarding checklist builder',
    ],
];
