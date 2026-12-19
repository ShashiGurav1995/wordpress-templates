<?php
defined('ABSPATH') || exit;
/* Guides on the marketing site. The text is in the theme's view-guides.php; these are the pages, titles and descriptions the plugin creates. */
const VF_GUIDES=[
    'vendor-onboarding-checklist'=>[
        'title'=>'Vendor onboarding checklist for small businesses',
        'short'=>'Onboarding checklist',
        'icon'=>'list-checks',
        'desc'=>'What to collect from a new vendor before the first payment: company details, a W-9, insurance, licenses, bank details and agreements. Build your own checklist and copy it.',
    ],
    'w9-and-1099'=>[
        'title'=>'Collecting W-9s and the 1099 threshold',
        'short'=>'W-9s and 1099s',
        'icon'=>'file-text',
        'desc'=>'When to ask a vendor for Form W-9, what the $2,000 Form 1099-NEC threshold means for 2026 payments, backup withholding and the W-8BEN for vendors outside the US.',
    ],
    'certificate-of-insurance'=>[
        'title'=>'How to check a vendor\'s certificate of insurance',
        'short'=>'Checking a COI',
        'icon'=>'shield-check',
        'desc'=>'Eight things to check on a certificate of insurance, plus an expiry planner that works out when to ask a vendor for the renewal.',
    ],
    'vendor-onboarding-email'=>[
        'title'=>'Vendor onboarding email template',
        'short'=>'Onboarding email',
        'icon'=>'mail',
        'desc'=>'A short, friendly email that asks a new vendor for their documents and details. Fill in the blanks, pick the documents and copy it.',
    ],
];
// Sources cited by the guides, shown at the foot of each one.
const VF_GUIDE_SOURCES=[
    'w9-and-1099'=>[
        ['IRS, About Form W-9, Request for Taxpayer Identification Number and Certification','https://www.irs.gov/forms-pubs/about-form-w-9'],
        ['IRS, Internal Revenue Bulletin 2025-48 (section 70433 of Public Law 119-21 raises the section 6041(a) threshold to $2,000)','https://www.irs.gov/irb/2025-48_IRB'],
        ['IRS, Instructions for Forms 1099-MISC and 1099-NEC','https://www.irs.gov/instructions/i1099mec'],
        ['IRS, Backup withholding','https://www.irs.gov/businesses/small-businesses-self-employed/backup-withholding'],
        ['IRS, Instructions for Form W-8BEN','https://www.irs.gov/instructions/iw8ben'],
    ],
    'certificate-of-insurance'=>[
        ['ACORD, standard forms including the ACORD 25 certificate of liability insurance','https://www.acord.org/standards-architecture/acord-forms'],
        ['National Association of Insurance Commissioners, Commercial insurance consumer resources','https://content.naic.org/consumer'],
    ],
    'vendor-onboarding-checklist'=>[
        ['IRS, About Form W-9','https://www.irs.gov/forms-pubs/about-form-w-9'],
        ['Wikipedia, ABA routing transit number (format and check digit)','https://en.wikipedia.org/wiki/ABA_routing_transit_number'],
        ['FBI, Business email compromise','https://www.fbi.gov/how-we-can-help-you/common-frauds-and-scams/business-email-compromise'],
        ['FBI Boston, FBI warns of dramatic increase in business e-mail compromise scams (verify vendor payment changes by phone)','https://www.fbi.gov/contact-us/field-offices/boston/news/press-releases/fbi-warns-of-dramatic-increase-in-business-e-mail-compromise-scams'],
    ],
];
