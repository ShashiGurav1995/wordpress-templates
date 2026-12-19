<?php
defined('ABSPATH') || exit;
// Guides are child pages of /guides/. Their text and working tool live in the theme (view-guides.php); this is the index.
const CW_GUIDES=[
    'nps-calculator'=>[
        'title'=>'How to calculate Net Promoter Score, with a free NPS calculator',
        'short'=>'NPS calculator',
        'icon'=>'gauge',
        'desc'=>'Count promoters, passives and detractors, subtract, and you have your NPS. Paste your 0 to 10 scores or type the counts into the calculator, then read what moves the number.',
        'minutes'=>6,
    ],
    'csat-score'=>[
        'title'=>'CSAT score: how to measure customer satisfaction',
        'short'=>'CSAT calculator',
        'icon'=>'smile',
        'desc'=>'CSAT is the share of customers who pick the top two answers on a 1 to 5 scale. How to word the question, when to send it, and a calculator that turns your answers into a score.',
        'minutes'=>5,
    ],
    'survey-sample-size'=>[
        'title'=>'How many survey responses do you need?',
        'short'=>'Sample size calculator',
        'icon'=>'target',
        'desc'=>'Work out how many responses make an NPS or satisfaction result trustworthy for a small customer base, with the margin of error explained in plain words and a calculator.',
        'minutes'=>7,
    ],
    'reply-to-negative-feedback'=>[
        'title'=>'How to reply to negative customer feedback',
        'short'=>'Reply writer',
        'icon'=>'reply',
        'desc'=>'A five-part reply that turns an unhappy customer into a second chance, with examples for cafés, clinics, shops and home services, and a writer that drafts your reply.',
        'minutes'=>6,
    ],
];
