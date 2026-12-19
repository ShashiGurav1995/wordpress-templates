<?php
defined('ABSPATH') || exit;
/* Public guides that target the searches around "leave and attendance tool for small teams".
 * Each guide is a child page of /guides/; the theme renders its body and calculator. */

const DS_GUIDES=[
    'pto-accrual-calculator'=>[
        'title'=>'PTO accrual calculator','short'=>'PTO accrual calculator','icon'=>'hourglass',
        'desc'=>'Work out how many hours of paid time off an employee earns each pay period from days a year, hours a day and how often you run payroll. Free calculator with worked examples.',
        'lead'=>'Turn "15 days a year" into the hours an employee earns every payday, so the balance on each payslip is right.',
        'sources'=>[
            ['U.S. Bureau of Labor Statistics, "Private industry workers received average of 15 paid vacation days after 5 years of service in 2017"','https://www.bls.gov/opub/ted/2018/private-industry-workers-received-average-of-15-paid-vacation-days-after-5-years-of-service-in-2017.htm'],
            ['U.S. Bureau of Labor Statistics, "Paid leave in private industry over the past 20 years"','https://www.bls.gov/opub/btn/volume-2/paid-leave-in-private-industry-over-the-past-20-years.htm'],
        ]],
    'leave-policy-template'=>[
        'title'=>'Leave policy template for small teams','short'=>'Leave policy template','icon'=>'file-text',
        'desc'=>'A plain-English leave policy template for teams of 3 to 50: vacation, sick and personal days, how to ask for time off, approvals, carry-over and holidays. Fill in the blanks and copy it.',
        'lead'=>'Fill in five blanks and copy a one-page policy your team can actually read. It matches how Daysprig handles requests, so you can paste it straight into your handbook.',
        'sources'=>[
            ['U.S. Department of Labor, "Vacation Leave"','https://www.dol.gov/general/topic/workhours/vacation_leave'],
            ['U.S. Department of Labor, "Sick Leave"','https://www.dol.gov/general/topic/workhours/sickleave'],
        ]],
    'federal-holidays'=>[
        'title'=>'US federal holidays calendar','short'=>'Federal holidays','icon'=>'flag',
        'desc'=>'Every US federal holiday with the date it is observed when it falls on a weekend, for this year and next. Add them to your team calendar so nobody books leave they don\'t need.',
        'lead'=>'The eleven federal holidays, the day each one is observed, and a note on what that means for a private employer.',
        'sources'=>[
            ['5 U.S.C. § 6103, Holidays','https://www.law.cornell.edu/uscode/text/5/6103'],
            ['U.S. Office of Personnel Management, Federal Holidays','https://www.opm.gov/policy-data-oversight/pay-leave/federal-holidays/'],
        ]],
    'attendance-tracking'=>[
        'title'=>'How to track employee attendance in a small business','short'=>'Attendance tracking','icon'=>'clock',
        'desc'=>'What attendance records US employers have to keep, for how long, and a simple clock-in routine for a team without an HR department. Based on the Department of Labor\'s Fact Sheet #21.',
        'lead'=>'What the law asks you to record, how long to keep it, and a routine that takes your team ten seconds a day.',
        'sources'=>[
            ['U.S. Department of Labor, Fact Sheet #21: Recordkeeping Requirements under the FLSA','https://www.dol.gov/agencies/whd/fact-sheets/21-flsa-recordkeeping'],
            ['29 CFR Part 516, Records to be kept by employers','https://www.ecfr.gov/current/title-29/subtitle-B/chapter-V/subchapter-B/part-516'],
        ]],
];
// Pay frequencies for the accrual calculator: label => pay periods a year.
const DS_PAY_PERIODS=['weekly'=>['Weekly',52],'biweekly'=>['Every two weeks',26],'semimonthly'=>['Twice a month',24],'monthly'=>['Monthly',12]];

// Hours of PTO earned per pay period.
function ds_accrual($days,$hours_per_day,$periods){
    $periods=max(1,(int)$periods);
    return round((float)$days*(float)$hours_per_day/$periods,2);
}
function ds_guide_year(){
    $now=ds_now();
    return (int)$now->format('n')>=11?(int)$now->format('Y')+1:(int)$now->format('Y');
}
