<?php
defined('ABSPATH') || exit;
// Guide pages under /guides/. The text and the tool for each live in the theme's view-guides.php.
const RF_GUIDES=[
    'whatsapp-24-hour-window'=>[
        'title'=>'The WhatsApp 24-hour customer service window, explained',
        'short'=>'The 24-hour window',
        'desc'=>'When a business can send any reply on WhatsApp, when it needs an approved template, and how support teams plan around the window. Includes a free window calculator.',
        'icon'=>'timer',
        'tool'=>'Reply window calculator',
    ],
    'whatsapp-quick-replies'=>[
        'title'=>'WhatsApp quick replies for customer support, with examples',
        'short'=>'Quick reply examples',
        'desc'=>'How to write quick replies and message templates customers don\'t mind receiving, 24 examples by situation, and a free builder that previews the message and checks it.',
        'icon'=>'message-circle-reply',
        'tool'=>'Quick reply builder',
    ],
    'whatsapp-response-time'=>[
        'title'=>'How fast to answer WhatsApp support messages, and how many people you need',
        'short'=>'Response time and staffing',
        'desc'=>'What customers expect on WhatsApp, how to set a first-response target you can keep, and a free planner that works out how many people you need on shift.',
        'icon'=>'gauge',
        'tool'=>'Staffing planner',
    ],
];
