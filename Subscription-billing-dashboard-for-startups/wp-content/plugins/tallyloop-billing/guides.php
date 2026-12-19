<?php
defined('ABSPATH') || exit;
/* SaaS metric calculators: public pages under /metrics/. Each one has a working calculator (assets/site.js, by "calc" key),
 * the formula, a worked example and cited benchmarks. Fields: [key, label, default, step, prefix, suffix]. */
const TL_GUIDES=[
    'mrr-calculator'=>[
        'title'=>'MRR calculator','short'=>'MRR','card'=>'Monthly and yearly plans in; MRR, ARR and revenue per account out.','calc'=>'mrr','icon'=>'chart-line',
        'lede'=>'Monthly recurring revenue is the subscription revenue you can count on every month. Yearly plans count at one twelfth of their price, and trials and one-off fees don\'t count at all.',
        'fields'=>[['monthly_customers','Customers on monthly plans',120,1,'',''],['monthly_price','Average monthly price',49,1,'$',''],['yearly_customers','Customers on yearly plans',30,1,'',''],['yearly_price','Average yearly price',490,1,'$',''],['discount','Average discount',5,0.5,'','%']],
        'outputs'=>[['mrr','MRR'],['arr','ARR'],['arpa','Average revenue per account']],
        'formula'=>'MRR = (monthly customers × monthly price + yearly customers × yearly price ÷ 12) × (1 − discount)',
        'body'=>[
            ['What counts as MRR','Count every paying subscription at its monthly value after discounts. A $490 yearly plan adds $40.83, not $490. Leave out trials that haven\'t converted, setup fees, usage overages you can\'t predict, and refunds. Past-due subscriptions usually stay in MRR until they are canceled, which is why failed payments are worth watching closely.'],
            ['ARR and ARPA','Annual recurring revenue is MRR × 12. Average revenue per account is MRR divided by paying customers. ARPA tells you whether growth comes from more customers or from customers paying more, and it is the starting point for lifetime value.'],
            ['How Tallyloop tracks it','Every time a subscription starts, changes, pauses or ends, Tallyloop records the change in MRR as a movement: new, expansion, reactivation, contraction or churn. The dashboard adds them up for any month, so your MRR chart is never a guess.'],
        ],
        'sources'=>[['Lighter Capital: 2025 B2B SaaS startup benchmarks','https://www.lightercapital.com/blog/2025-b2b-saas-startup-benchmarks']],
        'meta'=>'Free MRR calculator: work out monthly recurring revenue, ARR and ARPA from monthly and yearly plans, with discounts, and see what to leave out.',
    ],
    'churn-rate-calculator'=>[
        'title'=>'Churn rate calculator','short'=>'Churn rate','card'=>'Customer and revenue churn for a month, and what it adds up to over a year.','calc'=>'churn','icon'=>'trending-down',
        'lede'=>'Churn is the share of customers, or of revenue, you lose in a period. Track both: losing ten small customers and losing one large one feel very different in the bank.',
        'fields'=>[['customers_start','Customers at the start of the month',400,1,'',''],['customers_lost','Customers who canceled',14,1,'',''],['mrr_start','MRR at the start of the month',24000,100,'$',''],['mrr_lost','MRR lost to cancellations and downgrades',900,10,'$','']],
        'outputs'=>[['customer_churn','Customer churn'],['revenue_churn','Gross revenue churn'],['yearly_keep','Customers left after 12 months at this rate']],
        'formula'=>'Customer churn = customers lost ÷ customers at the start. Revenue churn = MRR lost ÷ MRR at the start.',
        'body'=>[
            ['Monthly or yearly','Monthly churn compounds. 3% a month sounds small but keeps only about 69% of customers after a year (0.97¹²). Always say which period a churn number covers before comparing it with anyone else\'s.'],
            ['What the benchmarks say','Lighter Capital\'s 2025 study of 155 private B2B startups found a median yearly revenue churn of 12.5% and customer churn of 16.25%. Startups selling to small businesses usually churn faster than that, and consumer apps faster still.'],
            ['Voluntary and involuntary churn','Some customers choose to leave. Others leave because a card expired or a payment failed. Paddle puts failed payments at 20% to 40% of all churn, and that part can be won back with retries and reminders. Tallyloop records the two separately, so you can see how much churn your retry schedule is saving.'],
        ],
        'sources'=>[['Lighter Capital: 2025 B2B SaaS startup benchmarks','https://www.lightercapital.com/blog/2025-b2b-saas-startup-benchmarks'],['Paddle: failed payments and chargebacks','https://www.paddle.com/blog/failed-payments-chargebacks-fltr']],
        'meta'=>'Free churn rate calculator for startups: customer churn, gross revenue churn and what monthly churn means over a year, with 2025 benchmarks.',
    ],
    'ltv-calculator'=>[
        'title'=>'Customer lifetime value calculator','short'=>'LTV and payback','card'=>'Lifetime value, LTV to CAC, and the months it takes to earn back CAC.','calc'=>'ltv','icon'=>'hand-coins',
        'lede'=>'Lifetime value estimates the gross profit one customer brings in before they leave. Set against what it costs to win that customer, it tells you how much you can afford to spend on growth.',
        'fields'=>[['arpa','Average revenue per account, monthly',80,1,'$',''],['margin','Gross margin',78,1,'','%'],['churn','Monthly customer churn',2.5,0.1,'','%'],['cac','Cost to acquire a customer',900,10,'$','']],
        'outputs'=>[['ltv','Lifetime value'],['ratio','LTV to CAC'],['payback','Months to earn back CAC']],
        'formula'=>'LTV = ARPA × gross margin ÷ monthly churn. Payback = CAC ÷ (ARPA × gross margin).',
        'body'=>[
            ['Why margin matters','Use gross profit, not revenue. A customer paying $80 a month at a 78% margin contributes $62.40 a month towards paying back what you spent to win them.'],
            ['Reading the ratio','A ratio near 3 is a common rule of thumb for healthy growth. Well below 1 means each new customer loses money; far above 5 can mean you are underspending on growth. Payback under 12 months keeps a young startup\'s cash from being tied up for long.'],
            ['Keep churn honest','The formula assumes churn stays flat, so a very low churn figure gives an enormous LTV. With fewer than a year of data, use the churn you see in your weakest recent months.'],
        ],
        'sources'=>[['Lighter Capital: 2025 B2B SaaS startup benchmarks','https://www.lightercapital.com/blog/2025-b2b-saas-startup-benchmarks']],
        'meta'=>'Free customer lifetime value calculator: LTV from ARPA, gross margin and churn, LTV to CAC ratio and CAC payback months for subscription startups.',
    ],
    'net-revenue-retention-calculator'=>[
        'title'=>'Net revenue retention calculator','short'=>'NRR and GRR','card'=>'How much revenue existing customers kept, with and without upgrades.','calc'=>'nrr','icon'=>'repeat',
        'lede'=>'Net revenue retention shows how much revenue your existing customers bring this period compared with last, counting upgrades, downgrades and cancellations but not new customers.',
        'fields'=>[['start_mrr','MRR from existing customers at the start',50000,100,'$',''],['expansion','Expansion: upgrades and added seats',4200,50,'$',''],['contraction','Contraction: downgrades',1100,50,'$',''],['churned','Churned MRR',2300,50,'$','']],
        'outputs'=>[['nrr','Net revenue retention'],['grr','Gross revenue retention'],['end_mrr','MRR from the same customers now']],
        'formula'=>'NRR = (start MRR + expansion − contraction − churn) ÷ start MRR. GRR leaves out expansion, so it can never pass 100%.',
        'body'=>[
            ['Above or below 100%','Over 100% means customers who stay are spending more than leavers took with them, so revenue grows even with no new sales. SaaS Capital\'s 2025 survey of private B2B SaaS companies found a median net retention of 101% and a median gross retention of 91%.'],
            ['Use the same window','Measure every input over the same period, usually a month or a year, and only for customers who were paying at the start. Revenue from customers who signed up during the period belongs in new MRR, not here.'],
            ['Where to find the inputs','Tallyloop\'s MRR movements give you expansion, contraction and churn for any month, so these numbers come straight from the dashboard instead of a spreadsheet.'],
        ],
        'sources'=>[['SaaS Capital: retention benchmarks for private B2B SaaS companies','https://www.saas-capital.com/research/saas-retention-benchmarks-for-private-b2b-companies/'],['Stripe: net revenue retention explained','https://stripe.com/us/resources/more/net-revenue-retention']],
        'meta'=>'Free net revenue retention calculator: NRR and GRR from expansion, contraction and churn, with 2025 SaaS benchmarks (median NRR 101%).',
    ],
    'failed-payment-recovery-calculator'=>[
        'title'=>'Failed payment recovery calculator','short'=>'Failed payments','card'=>'What failed renewals cost you each year, and how much retries win back.','calc'=>'dunning','icon'=>'refresh-cw',
        'lede'=>'Cards expire, banks decline and customers move money around. Without a plan for failed renewals, some of your best customers churn without ever deciding to leave.',
        'fields'=>[['mrr','MRR',30000,500,'$',''],['fail_rate','Renewals that fail on the first try',6,0.5,'','%'],['recovery','Failed payments you win back',50,1,'','%']],
        'outputs'=>[['at_risk','MRR at risk each month'],['recovered','Recovered each year'],['lost','Lost each year']],
        'formula'=>'At risk = MRR × failure rate. Lost each year = at risk × (1 − recovery rate) × 12.',
        'body'=>[
            ['How big the leak is','Paddle estimates that failed payments, expired cards and processing errors cause 20% to 40% of all subscription churn. Stripe reported that its recovery tools won back 57% of failed payments in 2023. The gap between doing nothing and having a retry plan is often the cheapest growth a startup has.'],
            ['What a retry plan looks like','Retry the card a few days apart, email the customer a link to pay or update their card each time, and decide in advance what happens after the last try. Tallyloop runs this schedule every day: by default it retries on day 3, 5 and 7, then cancels the subscription and records the loss as involuntary churn.'],
            ['Talk to the customer','A failed payment is rarely a decision to leave. A short, plain reminder with a working pay link recovers more than a stern one.'],
        ],
        'sources'=>[['Paddle: failed payments and chargebacks','https://www.paddle.com/blog/failed-payments-chargebacks-fltr'],['Stripe: subscription business leaders and churn','https://stripe.com/blog/subscription-business-leaders-are-looking-for-a-better-way-to-combat-churn']],
        'meta'=>'Free failed payment calculator: how much MRR failed renewals put at risk each month and how much a retry and reminder schedule wins back.',
    ],
];
