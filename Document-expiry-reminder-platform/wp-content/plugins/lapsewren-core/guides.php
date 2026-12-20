<?php
defined('ABSPATH') || exit;
// Guide pages under /guides/. The text and the tool for each live in the theme's view-guides.php.
const LW_GUIDES=[
    'expiry-reminder-schedule'=>[
        'title'=>'How far ahead to set document expiry reminders',
        'short'=>'Reminder schedule planner',
        'desc'=>'Plan reminders for licenses, insurance, certifications and permits: how much notice each document needs, and a calculator that turns an expiry date into reminder dates.',
        'icon'=>'alarm-clock',
        'tool'=>'Reminder date calculator',
    ],
    'employee-certification-tracking'=>[
        'title'=>'How to track employee licenses and certifications',
        'short'=>'Employee certification tracking',
        'desc'=>'What to record for each employee license and certificate, how often common ones renew, and a free matrix that colors your team\'s certifications by how soon they expire.',
        'icon'=>'graduation-cap',
        'tool'=>'Certification matrix',
    ],
    'expiry-tracking-spreadsheet'=>[
        'title'=>'Document expiry tracking spreadsheet: formulas and limits',
        'short'=>'Expiry tracking spreadsheet',
        'desc'=>'Build a document expiry tracker in Excel or Google Sheets with a days-left formula, a status column and color rules, plus the point where a spreadsheet stops being enough.',
        'icon'=>'file-spreadsheet',
        'tool'=>'Formula builder and CSV starter',
    ],
];
// Primary sources the guides rely on, listed under each guide.
const LW_GUIDE_SOURCES=[
    'expiry-reminder-schedule'=>[
        ['U.S. Department of State: passport FAQ, six months of validity','https://travel.state.gov/en/passports/contact-support/faq.html'],
        ['USCIS I-9 Central: reverification','https://www.uscis.gov/i-9-central/form-i-9-resources/handbook-for-employers-m-274/60-completing-supplement-b-reverification-and-rehire-of-form-i-9/61-reverifying-employment-authorization-for-current-employees'],
        ['FMCSA: medical examiner\'s certificate (49 CFR 391.45)','https://www.ecfr.gov/current/title-49/subtitle-B/chapter-III/subchapter-B/part-391/subpart-E/section-391.45'],
    ],
    'employee-certification-tracking'=>[
        ['OSHA 29 CFR 1910.178(l): powered industrial truck operator training','https://www.osha.gov/laws-regs/regulations/standardnumber/1910/1910.178'],
        ['American Red Cross: certification validity','https://www.redcross.org/take-a-class/digital-certificate'],
        ['FMCSA: medical examiner\'s certificate (49 CFR 391.45)','https://www.ecfr.gov/current/title-49/subtitle-B/chapter-III/subchapter-B/part-391/subpart-E/section-391.45'],
        ['USCIS I-9 Central: reverification','https://www.uscis.gov/i-9-central/form-i-9-resources/handbook-for-employers-m-274/60-completing-supplement-b-reverification-and-rehire-of-form-i-9/61-reverifying-employment-authorization-for-current-employees'],
    ],
    'expiry-tracking-spreadsheet'=>[
        ['Microsoft Support: TODAY function','https://support.microsoft.com/en-us/office/today-function-5eb3078d-a82c-4736-8930-2f51a028fdd9'],
        ['Microsoft Support: use conditional formatting to highlight information','https://support.microsoft.com/en-us/office/use-conditional-formatting-to-highlight-information-in-excel-fed60dfa-1d3f-4e13-9ecb-f1951ff89d7f'],
        ['Google Docs Editors Help: TODAY function','https://support.google.com/docs/answer/3092984'],
    ],
];
