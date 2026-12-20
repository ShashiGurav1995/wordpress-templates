<?php
defined('ABSPATH') || exit;
// Guide pages under /guides/. The text and the tool for each live in the theme's view-guides.php.
const NQ_GUIDES=[
    'purchase-approval-limits'=>[
        'title'=>'How to set purchase order approval limits',
        'short'=>'Approval limits and matrix',
        'desc'=>'Pick approval thresholds that fit a small or mid-sized business, decide who signs at each level, and build your own approval matrix with a free tool you can download as CSV.',
        'icon'=>'git-branch',
        'tool'=>'Approval matrix builder',
    ],
    'three-way-match'=>[
        'title'=>'Three-way matching: purchase order, receipt and invoice',
        'short'=>'Three-way matching',
        'desc'=>'What three-way matching checks, why it stops overpaying and duplicate bills, how to set a price tolerance, and a free checker that compares your PO, receipt and invoice line by line.',
        'icon'=>'scale',
        'tool'=>'Three-way match checker',
    ],
    'purchase-order-template'=>[
        'title'=>'What to put on a purchase order, with a free template',
        'short'=>'Purchase order template',
        'desc'=>'The fields every purchase order needs, how to number them, and a free generator that totals your lines, tax and shipping and prints a clean PO.',
        'icon'=>'file-pen-line',
        'tool'=>'Purchase order generator',
    ],
];
