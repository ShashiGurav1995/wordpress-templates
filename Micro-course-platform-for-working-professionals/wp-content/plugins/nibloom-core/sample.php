<?php
defined('ABSPATH') || exit;
/* Sample data: fictional instructors, learners, a team and twelve courses with real lesson content.
 * Everything is tagged _nb_sample (posts) or nb_sample (users) so it can be removed in one step,
 * and it never appears in structured data or sitemaps. Dates are relative to the day it is loaded. */

const NB_SAMPLE_INSTRUCTORS=[
    'priya'=>['Priya Raman','demo_instructor','Analytics lead, 11 years in retail and logistics','Priya runs the analytics team at a regional grocery chain and has taught spreadsheet skills to more than two thousand store and warehouse managers. She believes most reporting problems are data cleaning problems wearing a disguise.'],
    'marcus'=>['Marcus Bell','marcus_bell','Engineering manager turned leadership coach','Marcus managed software teams for twelve years before coaching new managers full time. His courses are built from the questions people ask him in their first month.'],
    'elena'=>['Elena Duarte','elena_duarte','Former newsroom editor who now writes with product teams','Elena spent a decade cutting copy on a city news desk. Now she helps engineers, analysts and managers write updates that get read the first time.'],
    'tomoko'=>['Tomoko Hayashi','tomoko_hayashi','Product lead at a B2B software company','Tomoko has shipped products for logistics, payroll and healthcare software, and has run more than four hundred customer interviews.'],
    'femi'=>['Femi Adeyemi','femi_adeyemi','Chartered accountant and FP&A manager','Femi builds budgets for a manufacturing group and spends a lot of his week explaining numbers to people who are very good at things other than numbers.'],
    'hannah'=>['Hannah Kerr','hannah_kerr','Operations consultant who trains teams on AI assistants','Hannah helps operations and customer teams adopt AI assistants with clear rules about what to check and what never to paste in.'],
];
// Background learners for enrollments, reviews and sales. Email addresses end in .invalid, so nothing is ever sent.
const NB_SAMPLE_LEARNERS=[
    ['Ana Lucía Torres','Store operations manager'],['Ben Whitaker','Customer success lead'],['Chen Wei','Supply chain analyst'],['Daniel Okafor','Warehouse supervisor'],
    ['Emma Lindqvist','HR business partner'],['Farid Haddad','Field sales manager'],['Grace Muthoni','Clinic administrator'],['Hugo Martin','Junior product manager'],
    ['Isla Grant','Marketing coordinator'],['Jamal Wright','IT service desk lead'],['Keiko Sato','Finance assistant'],['Liam O\'Connor','Site engineer'],
    ['Maya Patel','Operations analyst'],['Noah Fischer','Account manager'],['Olivia Brooks','Nurse unit manager'],['Pablo Reyes','Logistics planner'],
    ['Rachel Kim','Program coordinator'],['Sven Larsen','Production planner'],['Tara Singh','Recruiter'],['Usman Ali','Data entry team lead'],
];
// Course key => [title, instructor, topic, level, price, pattern, subtitle, audience, outcomes, about, lessons, status]
// Lesson => [title, type, minutes, preview, body (slides separated by ---) or quiz [[q, [opts], [right], why]], section]
function nb_sample_courses(){ return [
'pivots'=>['Pivot tables in five lunch breaks','priya','data','beginner',24,'grid',
    'Turn a messy export into a one-page summary your manager can read in a minute.',
    'Anyone who gets sent spreadsheets: operations, retail, HR, finance and sales teams.',
    ['Check an export for the four problems that break pivot tables','Build a pivot with rows, values and filters','Group dates by month and show percent of total','Turn a pivot into a one-page summary with a clear headline'],
    "Most people learn pivot tables by clicking until something works. This course does it in the order that matters at work: clean data first, then one useful question at a time.\n\nEach lesson fits in a lunch break and ends with something you can use that afternoon. You'll practise on a sample sales export, but every step works on the data you already have.",
    [
    ['Why pivot tables, and why now','slides',6,1,"## A pivot table answers one question at a time\nWhich region sold most last month? Which product returns most often? Which store is behind on training?\n\nA pivot table counts, adds and averages rows for you, grouped however you ask.\n---\n## You don't need formulas\nIf you can drag a column name into a box, you can build a pivot.\n\n> The hard part isn't the pivot. It's the data you feed it. That's the next lesson.\n---\n## What we'll build\nBy lesson six you'll turn a 4,000-row sales export into a one-page summary:\n- sales by region and month\n- each region's share of the total\n- the three products driving the change\n---\n## How to take this course\n1. Open the sample file or your own export.\n2. Do each lesson in one sitting, 5 to 10 minutes.\n3. Don't skip the quiz. It's short, and it catches the mistakes that cost the most time.",'Getting started'],
    ['Clean data first: the four checks','reading',8,0,"Pivot tables are honest. If your data has problems, the pivot shows them to you, usually as a total that's slightly wrong in a way nobody notices until a meeting.\n\nBefore you build anything, run these four checks.\n\n## 1. One header row\nThe first row should hold column names and nothing else. Merged title rows, blank rows and notes above the table all confuse the pivot.\n\n## 2. No blank rows or columns inside the data\nA blank row makes the pivot think your data has ended. Sort by a key column to find them, then delete them.\n\n## 3. Numbers stored as numbers\nExports often store numbers as text, especially amounts with currency symbols. A quick test: numbers align right, text aligns left. Use Text to Columns, or multiply by 1, to convert them.\n\n## 4. One way to spell each thing\n\"North\", \"north \" and \"N. Region\" are three regions to a pivot. Filter each text column and look at the list of values. Fix spellings with Find and Replace.\n\n> Format your data as a table (Ctrl+T or Cmd+T) before you start. New rows are picked up automatically, and the pivot keeps working next month.",'Getting started'],
    ['Your first pivot: rows, values, filters','slides',9,0,"## Insert the pivot\nClick anywhere in your table, then Insert, PivotTable. Put it on a new sheet.\n---\n## Rows: what you're grouping by\nDrag **Region** into Rows. You now have one row per region.\n---\n## Values: what you're measuring\nDrag **Sales** into Values. Check it says Sum, not Count. Count means your numbers are still stored as text.\n---\n## Filters: what you're leaving out\nDrag **Channel** into Filters and choose Online. The whole pivot now answers one narrower question.\n---\n## Read it out loud\n\"Online sales by region.\" If you can't say what the pivot shows in one sentence, it's trying to do too much.",'Building pivots'],
    ['Group dates and show percent of total','slides',9,0,"## Dates come in as days\nDrag **Order date** into Columns and you'll get hundreds of columns. Right-click a date, choose Group, then Months.\n---\n## Percent of total\nRight-click a value, Show Values As, % of Grand Total. Now every region shows its share.\n---\n## Use both\nDrag Sales into Values a second time. Show one as a sum and one as a percentage, side by side.\n---\n## Sort by what matters\nSort regions by sales, largest first. The reader's eye goes to the top. Put the answer there.",'Building pivots'],
    ['Check yourself','quiz',5,0,[
        ['Your Sales column is summing to Count instead of Sum. What is the most likely cause?',['The pivot is broken','Some of the sales numbers are stored as text','There are too many rows','The column name has a space'],[1],'Pivots count text and add numbers. A column that mixes both falls back to Count.'],
        ['Which of these would stop a pivot from picking up all your data?',['A blank row in the middle of the table','A column of dates','Sorting the data first','Formatting amounts as currency'],[0],'A blank row looks like the end of the table, so everything below it is left out.'],
        ['You want each region\'s share of total sales. Which option do you use?',['Sort largest to smallest','Group by month','Show Values As, % of Grand Total','Add a filter'],[2],'Show Values As changes how the same numbers are displayed without changing the data.'],
        ['Which checks belong before you build a pivot? Choose all that apply.',['One header row','One spelling per value','Numbers stored as numbers','Bold the totals row'],[0,1,2],'Bold text has no effect on a pivot. The other three change the answer.'],
    ],'Building pivots'],
    ['Build a one-page summary','assignment',12,0,"Use the sample export or your own data.\n\n1. Build a pivot of sales (or your main measure) by region and month.\n2. Add a second value showing each region's share of the total.\n3. Write a two-sentence headline above it: what changed, and the one number that shows it.\n\nSubmit your headline and a short note on what you cleaned first. If you can share the file, paste a link.\n\n> Good work names one change and one number. \"North grew 14% in March, and is now a third of all sales\" beats \"Sales by region, Q1\".",'Putting it to work'],
    ]],
'dashboards'=>['Reading a dashboard without fooling yourself','priya','data','beginner',0,'rings',
    'Spot the five chart tricks that make numbers look better, or worse, than they are.',
    'Managers who are sent dashboards and need to act on them.',
    ['Tell when an average is hiding the story','Catch a truncated or stretched axis','Separate a trend from a seasonal pattern'],
    "Dashboards are everywhere and nobody teaches you how to read one. This free course is the checklist Priya uses before she believes any chart, including her own.",
    [
    ['Averages hide people','slides',6,1,"## The average shift is 7.5 hours\nBut nobody works 7.5 hours. Half the team works 6 and half works 9.\n---\n## Ask for the spread\nThe median, the range, or a simple histogram tells you what the average leaves out.\n---\n## One question to ask\n\"How many people are near this number?\" If the answer is \"almost nobody\", look at the split.",'Reading charts'],
    ['Axes that start at 42','slides',6,0,"## Look at the left edge first\nA bar chart whose axis starts at 42 makes a 3% change look like a doubling.\n---\n## Bars start at zero\nLines can zoom in, because they show change. Bars show size, so they need the whole bar.\n---\n## Two axes, one chart\nDual-axis charts can line up any two numbers to look related. Ask to see them separately.",'Reading charts'],
    ['Trend or season?','reading',7,0,"December is always busy in retail. Returns always spike in January. If you compare this month with last month, you'll see a trend that is really the calendar.\n\n## Compare like with like\nCompare this December with last December, or this week with the same week last year.\n\n## Look for the rolling line\nA 4-week or 12-week rolling average smooths out weekly noise. If the dashboard doesn't have one, ask for it.\n\n> If a number moved, ask \"compared with what?\" before you ask \"why?\"",'Reading charts'],
    ['Small numbers, big swings','reading',6,0,"A store that went from 2 complaints to 4 has \"doubled its complaints\". A store that went from 200 to 220 grew 10%. The second is the bigger problem.\n\n## Percentages need a count\nWhenever you see a percentage change, find the count behind it.\n\n## Rank tables reward luck\nThe top and bottom of a ranking are often the smallest sites, because small numbers swing most. Check whether the same names are at the top every month.",'Acting on numbers'],
    ['Check yourself','quiz',4,0,[
        ['A bar chart\'s axis starts at 90. What should you do?',['Trust it, the data is the same','Mentally rescale it, or ask for an axis from zero','Ignore the chart'],[1],'Bars show size, so a cut axis exaggerates differences.'],
        ['Sales are up 30% on last month in December. What is the first question?',['Who caused it?','Compared with last December?','Is the chart pretty?'],[1],'Seasonal months need a same-month comparison.'],
        ['Which numbers swing most from month to month?',['Large sites','Small sites','Neither'],[1],'Small counts move a lot from luck alone.'],
    ],'Acting on numbers'],
    ]],
'prompting'=>['Prompting for everyday work','hannah','ai-at-work','beginner',29,'petals',
    'Write briefs an AI assistant can act on, check what comes back, and keep confidential data out.',
    'Anyone using an AI assistant at work: operations, customer, HR, sales and finance teams.',
    ['Write a prompt with a role, a task, context and a format','Improve a weak answer in two follow-ups instead of ten','Check output for invented facts before you send it','Know what not to paste into an assistant'],
    "AI assistants are good at first drafts, summaries and rewording, and bad at facts they haven't been given. This course is about using them for the first kind of work and catching the second.\n\nThere are no tricks or magic phrases here, just the habits of people who get useful answers every day, and a short checklist for what to check before anything leaves your desk.",
    [
    ['What assistants are good at','slides',6,1,"## Good at\n- first drafts you will edit\n- summarising text you give them\n- rewriting for a different reader\n- turning notes into a structure\n---\n## Bad at\n- facts they weren't given\n- recent events\n- exact numbers and citations\n- knowing your company's rules\n---\n## The rule of thumb\nIf you could check the answer in two minutes, an assistant can save you time. If you can't check it, it can cost you a lot more.",'The basics'],
    ['The four-part brief','slides',8,1,"## Role\n\"You are an operations analyst writing for store managers.\"\n---\n## Task\n\"Summarise this incident report in five bullet points.\"\n---\n## Context\nPaste the report. Say who will read it and what they'll do with it.\n---\n## Format\n\"Plain English, no jargon, under 120 words, end with one recommended action.\"\n---\n## Put together\nRole, task, context, format. Most weak answers are missing the context.",'The basics'],
    ['Iterate in two moves, not ten','reading',7,0,"The first answer is a draft. The fastest way to a good second answer is to say exactly what's wrong with the first.\n\n## Move 1: name the problem\n\"This is too formal and too long. The readers are night-shift supervisors reading on a phone.\"\n\n## Move 2: show an example\n\"Here's a summary I liked last month. Match its tone and length.\"\n\nIf two moves don't get you there, the task is probably too big. Split it.\n\n> Keep a note of prompts that worked. Most work repeats, and a saved brief beats a clever one.",'Getting better answers'],
    ['Check before you send','reading',7,0,"Assistants write fluent, confident text even when they're wrong. Before anything leaves your desk, check:\n\n- **Names, numbers and dates.** Each one should come from something you gave it.\n- **Quotes and sources.** If it cites something, find the source. If you can't, delete it.\n- **Commitments.** Did it promise a refund, a deadline or a policy you can't keep?\n- **Tone.** Read it aloud as if you were the recipient.\n\n## What never goes in\nCustomer personal data, health information, passwords, contracts under NDA and anything your company's policy lists. If you're unsure, ask your IT or data protection lead first.",'Using it safely'],
    ['Check yourself','quiz',5,0,[
        ['Which part of a prompt is most often missing when answers are weak?',['Role','Context','Format','Politeness'],[1],'Without the material and the audience, the assistant guesses.'],
        ['The assistant quotes a statistic you didn\'t give it. What do you do?',['Use it, it sounds right','Find the source or delete it','Ask it if it is sure'],[1],'Asking the assistant to confirm its own claim doesn\'t check it.'],
        ['Which of these should never be pasted into a general AI assistant? Choose all that apply.',['A customer\'s health details','A published press release','A colleague\'s password','A meeting agenda you wrote'],[0,2],'Personal data and credentials stay out unless your company has approved a tool for them.'],
    ],'Using it safely'],
    ['Rewrite a real task as a brief','assignment',10,0,"Pick a task you did this week that took more than 20 minutes of writing: a summary, a reply, a report.\n\n1. Write a four-part brief for it: role, task, context (describe it, don't paste confidential material) and format.\n2. Note what you would check in the answer before using it.\n\nSubmit the brief and your checklist.\n\n> Good briefs are specific about the reader. \"For the regional director, who has two minutes\" beats \"for management\".",'Using it safely'],
    ]],
'first90'=>['Your first 90 days as a manager','marcus','leadership','beginner',39,'steps',
    'Go from being good at the work to being good at helping others do it, one week at a time.',
    'New and soon-to-be managers in any team.',
    ['Run a listening tour in your first two weeks','Agree what good looks like with your own manager','Set up one-to-ones and a weekly team rhythm','Give your first piece of hard feedback well'],
    "The skills that got you promoted aren't the ones you need now. This course walks through the first ninety days in order: what to do in week one, what to leave alone, and the conversations that set the tone for the next year.",
    [
    ['The job changed, even if the desk didn\'t','slides',6,1,"## You're measured differently now\nYour output is your team's output.\n---\n## The trap\nDoing the work yourself because it's faster. It is faster, this week.\n---\n## The shift\nFrom \"how do I do this?\" to \"who should do this, and what do they need?\"",'Weeks 1 to 2'],
    ['The listening tour','reading',9,0,"In your first two weeks, have a 30-minute conversation with every person on your team. Ask the same four questions:\n\n1. What's going well that I shouldn't break?\n2. What gets in the way of your work?\n3. What do you want to be doing in a year?\n4. How do you like to get feedback?\n\nWrite the answers down. Don't fix anything yet. People will tell you more when they can see you're collecting, not reacting.\n\n> Then ask your own manager the same four questions about the team.",'Weeks 1 to 2'],
    ['What good looks like','slides',7,0,"## Ask your manager directly\n\"In 90 days, what would make you say this was going well?\"\n---\n## Get three things\nAt most three outcomes. Write them down and send them back.\n---\n## Share them with the team\nNot as a speech. As context for why you'll ask the questions you ask.",'Weeks 3 to 6'],
    ['A weekly rhythm','reading',8,0,"A team rhythm is the set of meetings that happen without anyone organising them.\n\n## The minimum\n- A weekly team meeting of 30 minutes: priorities, blockers, one decision.\n- A one-to-one with each person, every week or every other week.\n- A written update to your manager each Friday: three lines.\n\n## What to cancel\nAny meeting where you are the only person who talks.",'Weeks 3 to 6'],
    ['Your first hard feedback','slides',8,0,"## Soon, private, specific\nFeedback loses value every day you wait.\n---\n## Situation, behaviour, impact\n\"In Tuesday's client call, you interrupted the client twice. They stopped sharing details after that.\"\n---\n## Then ask\n\"How did you see it?\" Listen before you suggest anything.\n---\n## Agree one change\nOne. Then notice when they do it.",'Weeks 7 to 12'],
    ['Check yourself','quiz',4,0,[
        ['What is the main goal of the listening tour?',['Fix the biggest problem quickly','Collect what is working and what is in the way before changing things','Tell the team your plans'],[1],'Changing things before you understand them breaks what was working.'],
        ['Which is the strongest piece of feedback?',['You need to be more professional','In Tuesday\'s call you interrupted the client twice, and they stopped sharing details','Everyone thinks you talk too much'],[1],'Situation, behaviour and impact make it specific and fair.'],
        ['How many outcomes should you agree with your manager for 90 days?',['One','At most three','As many as possible'],[1],'More than three and nothing is a priority.'],
    ],'Weeks 7 to 12'],
    ]],
'oneones'=>['One-to-ones that matter','marcus','leadership','intermediate',19,'waves',
    'Run one-to-ones your team looks forward to, with a simple agenda and notes that carry over.',
    'Managers who have one-to-ones that drift into status updates.',
    ['Hand the agenda to your report','Ask questions that get past "it\'s fine"','Keep notes that carry over between meetings'],
    "A one-to-one is the employee's meeting, not yours. This short course shows how to keep it that way without it turning into a chat with no point.",
    [
    ['Their meeting, not yours','slides',5,1,"## Status updates belong elsewhere\nIf it could be a message, make it a message.\n---\n## Their agenda first\nAsk them to bring two things. Your items go last.",'The format'],
    ['Questions past "it\'s fine"','reading',7,0,"\"How's it going?\" gets \"fine\". Try these instead:\n\n- What took more energy than it should have this week?\n- What would you change about how we work, if it were up to you?\n- What's something you've been meaning to ask me?\n- On a scale of one to ten, how was this week, and what would make it one higher?\n\nPick one per meeting. Wait through the silence. The second answer is usually the real one.",'The format'],
    ['Notes that carry over','reading',6,0,"Keep a shared document per person, newest meeting at the top. For each meeting write:\n\n- what they raised\n- what you agreed\n- who does what by when\n\nStart the next meeting by reading the last \"who does what\". It shows you remembered, and it shows you did your part.",'Making it stick'],
    ['When it gets difficult','slides',6,0,"## They're upset\nSlow down. Ask what happened before you ask what they want.\n---\n## They want something you can't give\nSay so, and say what you can do. A clear no beats a vague maybe.\n---\n## They're thinking of leaving\nThank them for telling you. Ask what would have to change.",'Making it stick'],
    ['Check yourself','quiz',3,0,[
        ['Whose agenda items come first in a one-to-one?',['The manager\'s','The report\'s','Whoever speaks first'],[1],'It is their meeting.'],
        ['What should open the next one-to-one?',['A new topic','Last time\'s agreed actions','Company news'],[1],'It shows follow-through on both sides.'],
    ],'Making it stick'],
    ]],
'emails'=>['Writing emails people actually answer','elena','communication','beginner',0,'petals',
    'Put the ask in the subject line, cut the first paragraph and get replies the same day.',
    'Everyone who sends email at work. That\'s everyone.',
    ['Write a subject line that says what you need','Lead with the ask and the deadline','Cut a long email in half without losing anything'],
    "Long emails get skimmed and vague emails get ignored. This free course is the editing routine Elena used on the news desk, adapted for the inbox.",
    [
    ['The subject line is the email','slides',5,1,"## Most people decide from the subject\nWhether to open, when to open, and whether to reply.\n---\n## Say the ask\n\"Approve March overtime by Thu\" beats \"Overtime\".\n---\n## Tag it\nAction, FYI, Decision. Pick one and put it first.",'Writing'],
    ['Lead with the ask','reading',6,0,"Write the email, then look at the last paragraph. That's usually where the ask is. Move it to the top.\n\n## The first two lines\nWhat you need, from whom, by when.\n\n## Then the why\nOne short paragraph of context, only as much as the reader needs to say yes.\n\n## Then the details\nBullets, attachments, links. People who need them will scroll.",'Writing'],
    ['Cut it in half','slides',7,0,"## Delete the warm-up\n\"I hope you're well. I wanted to reach out regarding...\" Start at \"regarding\".\n---\n## One idea per paragraph\nIf a paragraph needs a \"and also\", split it.\n---\n## Replace phrases with words\n\"At this point in time\" is \"now\". \"In order to\" is \"to\".\n---\n## Read it on your phone\nIf you have to scroll twice, it's too long.",'Editing'],
    ['Replies, threads and the cc line','reading',6,0,"Every person on the cc line is someone you've asked to read the email. Ask whether each one needs to.\n\n## Change the subject when the topic changes\nA thread called \"Q2 plan\" that is now about a hiring decision will be lost.\n\n## End threads\n\"No reply needed\" is a kindness.",'Editing'],
    ['Check yourself','quiz',4,0,[
        ['Which subject line is strongest?',['Quick question','Approve March overtime by Thu','Following up on our conversation'],[1],'It names the ask and the deadline.'],
        ['Where does the ask go?',['At the end, after the context','In the first two lines','In an attachment'],[1],'Busy readers decide in the first lines.'],
        ['Which phrases can be cut or shortened? Choose all that apply.',['I hope this email finds you well','In order to','Please approve by Thursday'],[0,1],'The third is the ask. Keep it.'],
    ],'Editing'],
    ]],
'scoping'=>['Scoping a project on one page','tomoko','projects','intermediate',29,'grid',
    'Agree the problem, the outcome and what\'s out of scope before anyone starts building.',
    'Project leads, product managers and anyone handed "a quick project".',
    ['Write a problem statement people agree with','Define done with a measurable outcome','List what is out of scope, out loud','Get sign-off in one meeting'],
    "Most projects that go wrong were vague on day one. This course gives you a one-page scope template and the conversations to fill it in.",
    [
    ['Why one page','slides',5,1,"## Long documents don't get read\nOne page does.\n---\n## The six boxes\nProblem, outcome, users, in scope, out of scope, risks.",'The page'],
    ['The problem statement','reading',8,0,"Write the problem as something that happens to a person, with a cost.\n\n\"Night-shift supervisors spend 40 minutes a shift re-keying orders into the warehouse system, and errors cause 3% of shipments to go out wrong.\"\n\nIf people argue about the problem, you've saved months. Better now than after the build.",'The page'],
    ['Done means a number','slides',7,0,"## Not \"improve\"\n\"Improve order entry\" can't be finished.\n---\n## A number and a date\n\"Re-keying time under 10 minutes a shift by June.\"\n---\n## And how you'll measure it\nIf you can't measure it today, measuring it is the first task.",'The page'],
    ['Out of scope, out loud','reading',6,0,"The out-of-scope list is the most useful box on the page. It's where you write the things people assume you're doing.\n\n- \"We won't change the warehouse system itself.\"\n- \"We won't cover the day shift until phase two.\"\n\nRead it aloud in the sign-off meeting. Silence is agreement; objections are a gift.",'Getting agreement'],
    ['Check yourself','quiz',4,0,[
        ['Which is a usable outcome?',['Improve order entry','Re-keying time under 10 minutes a shift by June','Make supervisors happier'],[1],'It has a number and a date.'],
        ['Why read the out-of-scope list aloud?',['To fill time','To surface assumptions while they are cheap to fix','Because it is required'],[1],'Objections now are cheaper than rework later.'],
    ],'Getting agreement'],
    ]],
'pnl'=>['Reading a P&L in 40 minutes','femi','finance','beginner',24,'steps',
    'Read a profit and loss statement line by line, and ask finance the questions that matter.',
    'Managers who own a budget and nod through finance meetings.',
    ['Read a P&L from revenue to net profit','Tell gross margin from operating margin','Spot the three lines that usually explain a bad month'],
    "You don't need to be an accountant to read a P&L. You need to know what each line means, what moves it, and which questions to ask. That's this course.",
    [
    ['The shape of a P&L','slides',6,1,"## Top to bottom\nRevenue, minus the cost of what you sold, minus running costs, equals profit.\n---\n## Each subtotal answers a question\nGross profit: is the product worth selling? Operating profit: is the business worth running?",'Reading it'],
    ['Revenue and cost of sales','reading',8,0,"**Revenue** is what customers were invoiced, not what they've paid. That's cash, and it's a different statement.\n\n**Cost of sales** is what it cost to make or buy what you sold: materials, direct labour, freight in.\n\n**Gross margin** is gross profit divided by revenue. If revenue rises and gross margin falls, you're selling more of something that earns less.",'Reading it'],
    ['Operating costs','reading',7,0,"Below gross profit sit the costs of running the business: salaries outside production, rent, software, marketing.\n\n## Fixed and variable\nSome costs move with sales, some don't. When sales drop, fixed costs are why profit drops faster.\n\n> Ask finance: \"Which of our costs would go down if volume fell 10%?\"",'Reading it'],
    ['A bad month in three lines','slides',7,0,"## Line 1: revenue vs plan\nWas it volume, or price?\n---\n## Line 2: gross margin\nDid mix or input costs change?\n---\n## Line 3: one-off costs\nIs there anything that won't repeat?",'Asking questions'],
    ['Check yourself','quiz',4,0,[
        ['Revenue on a P&L means...',['Cash received','Amounts invoiced in the period','Profit'],[1],'Cash is on the cash flow statement.'],
        ['Revenue rose but gross margin fell. What does it suggest?',['Rent went up','You sold more of lower-margin products, or input costs rose','Nothing'],[1],'Gross margin is about the cost of what was sold.'],
    ],'Asking questions'],
    ]],
'interviews'=>['Customer interviews that aren\'t sales pitches','tomoko','marketing','intermediate',19,'rings',
    'Ask about past behaviour, not future wishes, and leave with something you can act on.',
    'Marketers, founders, account managers and product people talking to customers.',
    ['Recruit the right five customers','Ask about what happened, not what they would do','Turn notes into one decision'],
    "Customers are polite. Ask them if they'd buy something and they'll say yes. This course is about the questions that get past politeness.",
    [
    ['Five interviews is plenty','slides',5,1,"## Five is enough to see a pattern\nTwenty is enough to see the same pattern twenty times.\n---\n## Pick people who did the thing recently\nMemory fades in weeks.",'Planning'],
    ['Ask about the past','reading',8,0,"\"Would you use a feature that...?\" gets a yes. \"Tell me about the last time you...\" gets a story.\n\n## Good questions\n- Tell me about the last time you had to do this.\n- What did you try first?\n- What did that cost you, in time or money?\n- What happened next?\n\n## Questions to avoid\nAnything starting with \"would you\", \"do you think\" or \"how much would you pay\".",'Asking'],
    ['Stay quiet','slides',5,0,"## Count to five\nAfter they answer, wait. The useful part comes after the pause.\n---\n## Don't demo\nIf you show the product, the interview is over and the sales call has started.",'Asking'],
    ['From notes to a decision','reading',6,0,"Within an hour of each interview, write three lines: what they did, what it cost them, what surprised you.\n\nAfter five, put the lines side by side. Look for the cost that came up three or more times. That's your decision.",'Using it'],
    ['Check yourself','quiz',3,0,[
        ['Which question gets the most reliable answer?',['Would you use this?','Tell me about the last time you did this','How much would you pay?'],[1],'Past behaviour beats predictions.'],
        ['What should you do right after a customer answers?',['Ask the next question','Pause','Show the product'],[1],'The pause invites the detail.'],
    ],'Using it'],
    ]],
'deepwork'=>['Deep work in a meeting-heavy week','elena','productivity','beginner',0,'waves',
    'Find two focused hours a day in a calendar that belongs to everyone else.',
    'People whose calendars fill up before they do.',
    ['Audit a week of meetings in fifteen minutes','Protect focus blocks your colleagues respect','End the day with a shutdown list'],
    "This free course is a handful of habits that make room for the work you were hired to do, without becoming the person who declines everything.",
    [
    ['Audit last week','slides',5,1,"## Open last week's calendar\nMark each meeting: needed me, could have been a message, didn't need me.\n---\n## Count the gaps\nHow many uninterrupted hours did you have? Most people find fewer than four.",'Making room'],
    ['Focus blocks people respect','reading',7,0,"Book focus time the way you'd book a meeting: with a name. \"Draft Q3 forecast\" gets declined less than \"Busy\".\n\n## Same time every day\nRoutine is easier to defend. Mornings work for most people.\n\n## Tell your team\nOne message: \"I'm offline 9 to 11 most days. Call me if it's urgent.\" Most things turn out not to be.",'Making room'],
    ['The shutdown list','slides',5,0,"## Five minutes before you stop\nWrite tomorrow's first task.\n---\n## Close the loops\nAnything still open goes on the list, not in your head.",'Keeping it'],
    ['Saying no to meetings','reading',6,0,"Ask for the agenda. Meetings without one are optional.\n\n\"I can't make this one. Could you send me the decision afterwards?\" works for most meetings where you aren't deciding anything.",'Keeping it'],
    ['Check yourself','quiz',3,0,[
        ['Which focus block is most likely to be respected?',['Busy','Draft Q3 forecast','Do not book'],[1],'A named task reads as real work.'],
        ['What goes on the shutdown list?',['Tomorrow\'s first task and open loops','Everything you did today','Nothing'],[0],'It lets you stop thinking about work.'],
    ],'Keeping it'],
    ]],
'execs'=>['Presenting numbers to executives','priya','data','intermediate',29,'steps',
    'Lead with the decision, show one chart, and handle the question you didn\'t prepare for.',
    'Analysts and managers who present to senior leaders.',
    ['Open with the decision you need','Cut a deck to one chart and one backup','Answer the unexpected question honestly'],
    "Executives have ten minutes and twelve topics. This course shows how to use your ten minutes so the decision gets made.",
    [
    ['Decision first','slides',6,1,"## Open with what you need\n\"We need a yes on extending the pilot to four more stores.\"\n---\n## Then the one number\nThe number that makes the case.",'Structure'],
    ['One chart','reading',8,0,"Pick the single chart that makes your case and put everything else in the appendix.\n\nA good executive chart has a title that states the conclusion, such as \"Pilot stores cut waste by 18%\", not \"Waste by store\".",'Structure'],
    ['The question you didn\'t prepare for','reading',6,0,"\"I don't know, I'll find out by Thursday\" is a strong answer. A guess that turns out wrong costs you the next meeting.",'Delivery'],
    ['Check yourself','quiz',3,0,[
        ['What should an executive chart title say?',['The measure name','The conclusion','The date range'],[1],'The title should do the reading for them.'],
    ],'Delivery'],
    ],'pending'],
'lookups'=>['Excel lookups without tears','priya','data','beginner',19,'grid',
    'XLOOKUP and its friends for matching lists from two systems.',
    'Anyone who matches lists by hand.',
    ['Match two lists with XLOOKUP'],
    'A draft course Priya is still writing.',
    [
    ['Why lookups break','slides',5,0,"## Extra spaces\nThe most common cause of a lookup that returns nothing.\n---\n## Numbers stored as text\nThe second most common.",'Basics'],
    ['Your first XLOOKUP','reading',8,0,"=XLOOKUP(what you have, where to look, what to bring back)\n\nStart with one column. Check three rows by hand before you trust the rest.",'Basics'],
    ],'draft'],
];}

function nb_sample_password(){ return wp_generate_password(14,false,false); }
function nb_sample_user($login,$name,$email,$pass,$meta=[]){
    $uid=username_exists($login);
    if(!$uid)$uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'nb_member']);
    else wp_set_password($pass,$uid);
    if(is_wp_error($uid))return 0;
    update_user_meta($uid,'nb_sample',1);
    update_user_meta($uid,'nb_plan','free');
    foreach($meta as $k=>$v)update_user_meta($uid,$k,$v);
    return (int)$uid;
}
function nb_sample_loaded(){ return (bool)get_users(['meta_key'=>'nb_sample','meta_value'=>1,'number'=>1,'fields'=>'ID']); }

// Back-dates a post (an enrollment, review or order) to $days ago.
function nb_sample_date($id,$days,$hour=12){
    $d=nb_now()->setTime($hour,wp_rand(0,59))->modify('-'.(int)$days.' days')->format('Y-m-d H:i:s');
    wp_update_post(['ID'=>$id,'post_date'=>$d,'post_date_gmt'=>get_gmt_from_date($d)]);
}
// Marks the first $n lessons done and logs minutes over the past days.
function nb_sample_progress($e,$course,$n,$start_days){
    $done=[];
    foreach(array_slice(nb_lessons($course),0,$n) as $i=>$l){
        if(in_array(nb_lesson_type($l),['quiz'],true)){
            $q=(array)nb_meta($e,'quiz');$q[$l->ID]=['best'=>100,'tries'=>1,'last'=>['score'=>100,'right'=>count(nb_quiz($l)),'total'=>count(nb_quiz($l)),'per'=>[],'at'=>current_time('mysql')]];nb_set($e,'quiz',$q);
        }
        $done[]=$l->ID;
    }
    nb_set($e,'done',$done);
    nb_set($e,'touched',nb_now()->modify('-'.max(0,$start_days-$n).' days')->format('Y-m-d H:i:s'));
}

function nb_sample_load(){
    if(nb_sample_loaded())return [];
    $pw=[];
    $ids=[];
    // Instructors
    foreach(NB_SAMPLE_INSTRUCTORS as $key=>[$name,$login,$head,$bio]){
        $pass=nb_sample_password();
        $ids[$key]=nb_sample_user($login,$name,$login.'@nibloom-sample.invalid',$pass,['nb_instructor'=>1,'nb_headline'=>$head,'nb_bio'=>$bio]);
        if($login==='demo_instructor')$pw['demo_instructor']=[$name,'Instructor',$pass];
    }
    update_user_meta($ids['priya'],'nb_hours',['days'=>['Tue','Thu'],'times'=>['12:00','12:30','17:30'],'link'=>'https://meet.example.com/priya-office-hours','note'=>'Bring the spreadsheet you are stuck on. Screen sharing works best.']);
    update_user_meta($ids['marcus'],'nb_hours',['days'=>['Mon','Wed'],'times'=>['08:00','08:30','18:00'],'link'=>'https://meet.example.com/marcus-bell','note'=>'Come with one situation you are facing this week.']);
    update_user_meta($ids['hannah'],'nb_hours',['days'=>['Fri'],'times'=>['12:00','12:30','13:00'],'link'=>'https://meet.example.com/hannah-kerr','note'=>'']);
    // Moderator, team manager, learner
    $pass=nb_sample_password();
    $mod=nb_sample_user('demo_moderator','Nora Fitzgerald','demo_moderator@nibloom-sample.invalid',$pass,['nb_moderator'=>1,'nb_headline'=>'Course quality, Nibloom']);
    $pw['demo_moderator']=['Nora Fitzgerald','Moderator',$pass];
    $pass=nb_sample_password();
    $mgr=nb_sample_user('demo_manager','Malik Osei','demo_manager@nibloom-sample.invalid',$pass,['nb_headline'=>'Head of operations, Larkfield Logistics','nb_goal'=>30]);
    $pw['demo_manager']=['Malik Osei','Team manager',$pass];
    $pass=nb_sample_password();
    $me=nb_sample_user('demo_learner','Riya Kapoor','demo_learner@nibloom-sample.invalid',$pass,['nb_headline'=>'Operations analyst, Larkfield Logistics','nb_goal'=>90]);
    $pw['demo_learner']=['Riya Kapoor','Learner on a team seat',$pass];
    $people=[];
    foreach(NB_SAMPLE_LEARNERS as $i=>[$name,$head]){
        $login='sample_'.sanitize_user(strtolower(str_replace([' ','\''],['_',''],remove_accents($name))),true);
        $people[]=nb_sample_user($login,$name,$login.'@nibloom-sample.invalid',nb_sample_password(),['nb_headline'=>$head]);
    }
    // Courses and lessons
    $courses=[];
    $age=['pivots'=>120,'dashboards'=>150,'prompting'=>75,'first90'=>200,'oneones'=>110,'emails'=>180,'scoping'=>95,'pnl'=>130,'interviews'=>60,'deepwork'=>160,'execs'=>2,'lookups'=>1];
    foreach(nb_sample_courses() as $key=>$c){
        [$title,$who,$topic,$level,$price,$pattern,$sub,$aud,$out,$about,$lessons]=$c;
        $status=$c[11]??'publish';
        $cid=wp_insert_post(['post_type'=>'nb_course','post_status'=>$status,'post_title'=>wp_slash($title),'post_name'=>sanitize_title($title),'post_author'=>$ids[$who]]);
        foreach(['sample'=>1,'subtitle'=>$sub,'topic'=>$topic,'level'=>$level,'price'=>(float)$price,'outcomes'=>$out,'audience'=>$aud,'about'=>$about,'pattern'=>$pattern] as $k=>$v)nb_set($cid,$k,$v);
        if($status==='publish')nb_sample_date($cid,$age[$key],9);
        foreach($lessons as $n=>[$lt,$type,$min,$prev,$body,$section]){
            $meta=['sample'=>1,'course'=>$cid,'order'=>$n+1,'type'=>$type,'minutes'=>$min,'preview'=>$prev,'section'=>$section,'pass'=>NB_PASS_MARK];
            if($type==='quiz'){$meta['quiz']=array_map(fn($q)=>['q'=>$q[0],'opts'=>$q[1],'ok'=>$q[2],'why'=>$q[3]],$body);$body='';}
            nb_insert('lesson',$lt,$ids[$who],$meta,['post_content'=>wp_slash($body)]);
        }
        unset($GLOBALS['nb_lessons']);
        $courses[$key]=get_post($cid);
    }
    foreach(['pivots','prompting','first90'] as $k)nb_set($courses[$k],'featured',1);
    // Team
    $team=nb_insert('team','Larkfield Logistics',$mgr,['sample'=>1,'owner'=>$mgr,'managers'=>[$mgr],'seats'=>8,'cycle'=>'year','status'=>'active','invites'=>[],'assign'=>[],'period_end'=>nb_now()->modify('+9 months')->format('Y-m-d')]);
    $crew=[$me,$people[3],$people[12],$people[15],$people[17]];
    foreach(array_merge([$mgr],$crew) as $u)update_user_meta($u,'nb_team',$team);
    $tok=nb_token(24);
    nb_set($team,'invites',[$tok=>['email'=>'new.starter@larkfield-sample.invalid','at'=>current_time('mysql'),'by'=>$mgr]]);
    update_option('nb_invite_'.$tok,$team,false);
    $o=nb_order($mgr,'team',nb_team_charge(8,'year'),'Larkfield Logistics: 8 Teams seats, yearly',['sample'=>1,'team'=>$team,'seats'=>8,'cycle'=>'year']);
    nb_sample_date($o,92);
    $due=fn($d)=>nb_now()->modify(($d>=0?'+':'').$d.' days')->format('Y-m-d');
    nb_set($team,'assign',[
        'a1'=>['course'=>$courses['prompting']->ID,'due'=>$due(5),'users'=>'all','by'=>$mgr,'at'=>nb_now()->modify('-9 days')->format('Y-m-d H:i:s')],
        'a2'=>['course'=>$courses['first90']->ID,'due'=>$due(12),'users'=>[$me,$people[12]],'by'=>$mgr,'at'=>nb_now()->modify('-4 days')->format('Y-m-d H:i:s')],
        'a3'=>['course'=>$courses['pivots']->ID,'due'=>$due(-3),'users'=>'all','by'=>$mgr,'at'=>nb_now()->modify('-30 days')->format('Y-m-d H:i:s')],
    ]);
    // Riya: four pivot lessons done and a failed quiz attempt, a finished email course, two prompting lessons, one deep work lesson.
    $e=nb_enroll($me,$courses['pivots'],'pass');nb_sample_date($e->ID,24);nb_sample_progress($e,$courses['pivots'],4,10);
    $quiz=nb_lessons($courses['pivots'])[4];
    $q=(array)nb_meta($e,'quiz');$q[$quiz->ID]=['best'=>50,'tries'=>1,'last'=>nb_grade_quiz($quiz,[[0],[0],[2],[0,1,2]])];nb_set($e,'quiz',$q);
    nb_set($e,'notes',[nb_lessons($courses['pivots'])[1]->ID=>"Check the Region column in the depot export, it has 'North ' with a space.\nAsk Malik for the March file."]);
    nb_set($e,'touched',nb_now()->modify('-1 day')->format('Y-m-d H:i:s'));
    $e2=nb_enroll($me,$courses['emails'],'free');nb_sample_date($e2->ID,40);nb_sample_progress($e2,$courses['emails'],5,40);nb_check_finish(get_post($e2->ID));
    nb_set($e2,'finished',nb_now()->modify('-31 days')->format('Y-m-d H:i:s'));
    $e3=nb_enroll($me,$courses['prompting'],'pass');nb_sample_date($e3->ID,8);nb_sample_progress($e3,$courses['prompting'],2,3);
    $e4=nb_enroll($me,$courses['deepwork'],'free');nb_sample_date($e4->ID,15);nb_sample_progress($e4,$courses['deepwork'],1,15);
    $days=[];
    foreach([0=>12,1=>9,2=>15,3=>6,4=>11,5=>8,8=>14,9=>7,12=>10,13=>9,16=>18,20=>6,23=>12,31=>15,33=>9,38=>11] as $ago=>$m)$days[nb_now()->modify('-'.$ago.' days')->format('Y-m-d')]=$m;
    ksort($days);
    update_user_meta($me,'nb_days',$days);
    // Office hours: Riya with Priya on the next open Tuesday or Thursday.
    $slots=nb_hour_slots($ids['priya']);
    if($slots){
        $date=array_key_first($slots);$time=$slots[$date][0];
        if(nb_claim(nb_hour_key($ids['priya'],$date,$time),0)){
            $h=nb_insert('hour','Office hours: Riya Kapoor with Priya Raman',$me,['sample'=>1,'learner'=>$me,'instructor'=>$ids['priya'],'date'=>$date,'time'=>$time,'course'=>$courses['pivots']->ID,'topic'=>'My pivot keeps counting instead of summing on the depot export, even after Text to Columns. Can we look at it together?','state'=>'booked']);
            update_option(nb_hour_key($ids['priya'],$date,$time),$h,false);
        }
    }
    // Other learners: enrollments, purchases, Plus, progress, submissions and reviews.
    $plan=[ // course => [learner indexes, lessons done for each (99 = finished)]
        'pivots'=>[[0,1,2,4,6,9,10,13,16,19,3,12,15,17],[99,99,6,99,3,99,2,99,5,99,4,6,1,0]],
        'dashboards'=>[[0,2,5,7,8,11,14,18,19],[99,99,3,99,99,2,99,1,99]],
        'prompting'=>[[1,4,6,8,9,13,16,3,12,15,17],[99,99,4,99,3,99,6,2,5,1,0]],
        'first90'=>[[5,7,11,14,18,12],[99,99,4,99,2,1]],
        'oneones'=>[[5,11,14,18],[99,99,3,99]],
        'emails'=>[[0,1,2,3,4,6,8,9,10,13,15,16,17],[99,99,99,4,99,99,2,99,99,3,99,99,1]],
        'scoping'=>[[7,13,16,19,2],[99,99,3,99,2]],
        'pnl'=>[[10,4,6,18,0],[99,99,2,99,3]],
        'interviews'=>[[8,13,7],[99,3,99]],
        'deepwork'=>[[2,4,9,10,14,16,19,1],[99,99,2,99,3,99,1,99]],
    ];
    $plus=[1,6,9,13,16]; // Plus subscribers
    foreach($plus as $i){
        update_user_meta($people[$i],'nb_plan','plus');update_user_meta($people[$i],'nb_status','active');update_user_meta($people[$i],'nb_cycle',$i%2?'month':'year');
        update_user_meta($people[$i],'nb_period_end',nb_now()->modify('+'.(10+$i).' days')->format('Y-m-d'));
        $o=nb_order($people[$i],'plus',nb_plus_charge($i%2?'month':'year'),'Nibloom Plus, '.($i%2?'monthly':'yearly'),['sample'=>1,'cycle'=>$i%2?'month':'year']);
        nb_sample_date($o,20+$i);
    }
    $quotes=nb_sample_reviews();
    foreach($plan as $key=>[$who,$prog]){
        $c=$courses[$key];
        foreach($who as $n=>$i){
            $uid=$people[$i];
            $onteam=in_array($uid,$crew,true);
            $source=nb_is_free($c)?'free':(in_array($i,$plus,true) || $onteam?'pass':'purchase');
            $ago=wp_rand(6,70);
            if($source==='purchase'){
                $o=nb_order($uid,'course',nb_price($c),nb_name($c->ID),['sample'=>1,'course'=>$c->ID,'instructor'=>(int)$c->post_author,'share'=>round(nb_price($c)*NB_SHARE,2)]);
                nb_sample_date($o,$ago);
            }
            $e=nb_enroll($uid,$c,$source);
            nb_set($e,'sample',1);
            nb_sample_date($e->ID,$ago);
            $count=count(nb_lessons($c));
            $done=$prog[$n]===99?$count:min($prog[$n],$count-1);
            nb_sample_progress($e,$c,$done,$ago);
            if($source==='pass' && !nb_is_free($c)){
                $mins=array_sum(array_map(fn($l)=>(int)nb_meta($l,'minutes'),array_slice(nb_lessons($c),0,$done)));
                nb_set($e,'pass_minutes',[nb_now()->format('Y-m')=>(int)ceil($mins*0.6),nb_now()->modify('-1 month')->format('Y-m')=>(int)floor($mins*0.4)]);
            }
            if($done===$count){
                nb_check_finish(get_post($e->ID));
                nb_set($e,'finished',nb_now()->modify('-'.max(1,$ago-wp_rand(2,8)).' days')->format('Y-m-d H:i:s'));
            }
            if($done>=NB_REVIEW_AFTER && isset($quotes[$key][$n])){
                [$stars,$text]=$quotes[$key][$n];
                $r=nb_insert('review',nb_user_name($uid).' on '.nb_name($c->ID),$uid,['sample'=>1,'user'=>$uid,'course'=>$c->ID,'rating'=>$stars,'text'=>$text,'role'=>NB_SAMPLE_LEARNERS[$i][1]]);
                nb_claim('nb_rev_'.$uid.'_'.$c->ID,1);
                nb_sample_date($r,max(1,$ago-wp_rand(1,5)));
            }
        }
        nb_refresh_stats($c);
    }
    // Riya's own review of the email course.
    $r=nb_insert('review','Riya Kapoor on '.nb_name($courses['emails']->ID),$me,['sample'=>1,'user'=>$me,'course'=>$courses['emails']->ID,'rating'=>5,'text'=>'The subject line lesson alone changed how my depot updates go out. Our night supervisors actually reply now.','role'=>'Operations analyst']);
    nb_claim('nb_rev_'.$me.'_'.$courses['emails']->ID,1);nb_sample_date($r,30);
    // An instructor reply, and one review hidden by the moderator.
    $first=nb_course_reviews($courses['pivots']);
    if($first){nb_set($first[0],'reply','Thank you! The grouping trick is my favourite too. Bring your next export to office hours if anything looks odd.');nb_set($first[0],'reply_at',current_time('mysql'));}
    $hide=nb_insert('review','Usman Ali on '.nb_name($courses['dashboards']->ID),$people[19],['sample'=>1,'user'=>$people[19],'course'=>$courses['dashboards']->ID,'rating'=>1,'text'=>'Call me on 555 0143 for a better course at half the price, I teach this too.','role'=>'Data entry team lead','hidden'=>'Advertising and personal details']);
    nb_sample_date($hide,4);
    nb_refresh_stats($courses['dashboards']);
    // Assignment submissions for Priya and Hannah to mark.
    $pivot_task=nb_lessons($courses['pivots'])[5];
    $subs=[[$people[2],"North grew 14% in March and is now a third of all online sales. I cleaned three spellings of North and converted the amount column from text before building the pivot.",'submitted',6],
        [$people[16],"Online sales fell 6% in Q1, almost all of it in the South region's homeware line. I removed two blank rows from the export and grouped order dates by month.",'submitted',2],
        [$people[13],"Returns doubled in the West after the January price change: 11% of orders against 5% elsewhere. Cleaned the region names first.",'passed',20]];
    foreach($subs as [$uid,$text,$state,$ago]){
        $s=nb_insert('submit',nb_name($pivot_task->ID).' by '.nb_user_name($uid),$uid,['sample'=>1,'user'=>$uid,'course'=>$courses['pivots']->ID,'lesson'=>$pivot_task->ID,'text'=>$text,'link'=>'','state'=>$state,'at'=>nb_now()->modify('-'.$ago.' days')->format('Y-m-d H:i:s')]);
        if($state==='passed'){nb_set($s,'feedback','Excellent headline: one change, one number, and the cause. Next time put the comparison period in the first sentence.');nb_set($s,'graded_by',$ids['priya']);nb_set($s,'graded_at',nb_now()->modify('-18 days')->format('Y-m-d H:i:s'));}
        $e=nb_enrollment($uid,$courses['pivots']);
        if($e && $state==='submitted')nb_set($e,'done',array_map(fn($l)=>$l->ID,array_slice(nb_lessons($courses['pivots']),0,5)));
    }
    nb_refresh_stats($courses['pivots']);
    $ptask=nb_lessons($courses['prompting'])[5];
    nb_insert('submit',nb_name($ptask->ID).' by '.nb_user_name($people[8]),$people[8],['sample'=>1,'user'=>$people[8],'course'=>$courses['prompting']->ID,'lesson'=>$ptask->ID,'text'=>"Role: you are a marketing coordinator writing for regional store managers. Task: turn my campaign notes into a one-page brief. Context: the managers have five minutes on Monday morning and need to know what changes in store. Format: three headings, under 200 words.\n\nI'd check every date and discount percentage against the campaign sheet before sending.",'link'=>'','state'=>'submitted','at'=>nb_now()->modify('-1 day')->format('Y-m-d H:i:s')]);
    // Notifications created while loading count as read; the ones below are new.
    global $wpdb;
    $last=(int)$wpdb->get_var("SELECT MAX(ID) FROM {$wpdb->posts} WHERE post_type='nb_alert'");
    foreach(get_users(['meta_key'=>'nb_sample','meta_value'=>1,'fields'=>'ID']) as $u)update_user_meta($u,'nb_seen_alert',$last);
    // Notifications for the demo logins.
    nb_alert($me,'assigned','Larkfield Logistics assigned you Your first 90 days as a manager, due '.nb_date_label($due(12),'M j').'.',nb_learn_url($courses['first90']));
    nb_alert($me,'quiz','You scored 50% on Check yourself in Pivot tables. You need 70% to pass. Try again when you are ready.',nb_learn_url($courses['pivots'],$quiz));
    nb_alert($ids['priya'],'submitted',nb_user_name($people[16]).' submitted Build a one-page summary in Pivot tables in five lunch breaks.',nb_app_url('grading'));
    nb_alert($ids['priya'],'review_queue','Presenting numbers to executives is waiting for review.',nb_app_url('course',$courses['execs']->ID));
    nb_alert($mod,'review_queue','Priya Raman sent Presenting numbers to executives for review.',nb_app_url('moderate'));
    nb_alert($mgr,'team','Pivot tables in five lunch breaks is overdue for 2 people on your team.',nb_app_url('team',0,['tab'=>'progress']));
    foreach($courses as $c)if($c->post_status==='publish')nb_refresh_stats($c);
    return $pw;
}
// Two to four reviews per course, matched to the learners in the plan above by position.
function nb_sample_reviews(){ return [
    'pivots'=>[[5,'I finally understand why my pivots counted instead of summed. The cleaning checklist is now taped to my monitor.'],[5,'Five lunch breaks is accurate. I built our weekly store report in the last lesson and my manager uses it as is.'],[4,'Very practical. I would have liked one more lesson on slicers, but the basics are all here.'],[5,'The grouping dates trick saved me an hour a week. Clear, short and no filler.'],[4,'Good pace for a beginner. The quiz caught two mistakes I make all the time.'],[5,'Priya explains things the way a good colleague would. I recommended it to my whole team.']],
    'dashboards'=>[[5,'Should be required for anyone who gets sent a dashboard. The axis lesson changed how I read our weekly pack.'],[5,'Short, free and genuinely useful. I now ask "compared with what?" in every meeting.'],[4,'Great checklist. A couple more real examples would make it perfect.'],[5,'I caught a truncated axis in a board slide the day after taking this.']],
    'prompting'=>[[5,'The four-part brief made our customer replies twice as fast, and the checking list keeps us out of trouble.'],[4,'Sensible and calm, which is rare for AI training. Good for the whole team.'],[5,'I liked that it covers what not to paste in. Our compliance lead approved it for everyone.'],[5,'Practical from the first lesson. The two-move iteration is how I work now.']],
    'first90'=>[[5,'I took this the week before I started managing. The listening tour questions were gold.'],[5,'Honest about the trap of doing the work yourself. I needed to hear that.'],[4,'Very useful structure. I would have liked more on managing former peers.']],
    'oneones'=>[[5,'My one-to-ones stopped being status updates within two weeks.'],[4,'Short and to the point. The question list is the best part.']],
    'emails'=>[[5,'Everyone in our office should take this. Free and it takes less time than a long email.'],[5,'The subject line lesson alone was worth it.'],[4,'Simple advice, well explained. I already did some of it, but the cutting exercise helped.'],[5,'I cut my weekly update from 600 words to 180 and got more replies.'],[5,'Clear, friendly and no fluff, exactly what it teaches.'],[4,'Good refresher. I share the cut-it-in-half lesson with new starters.']],
    'scoping'=>[[5,'The out-of-scope box saved my project from three surprise requests.'],[4,'Solid template. I use it for every new piece of work now.'],[5,'We adopted the one-page scope across our department.']],
    'pnl'=>[[5,'I finally understand the monthly finance pack. Femi makes it simple without being patronising.'],[5,'The three-line bad month check is now how I start every budget review.'],[4,'Exactly the right level for a manager. Short and clear.']],
    'interviews'=>[[5,'I stopped asking "would you use this?" and the interviews got ten times more useful.'],[4,'Good, short course. The note-taking routine is the hidden gem.']],
    'deepwork'=>[[5,'Named focus blocks work. Nobody books over "Draft Q3 forecast".'],[4,'Simple habits that stuck. Free and worth an hour of your week.'],[5,'The shutdown list has changed my evenings.'],[5,'I got two hours a day back in a very meeting-heavy job.']],
];}

function nb_sample_remove(){
    $types=['nb_course','nb_lesson','nb_enroll','nb_submit','nb_review','nb_order','nb_hour','nb_team','nb_alert'];
    $users=get_users(['meta_key'=>'nb_sample','meta_value'=>1,'fields'=>'ID']);
    // Teams first, so members are released before their accounts go.
    foreach(get_posts(['post_type'=>'nb_team','post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_nb_sample']) as $t)wp_delete_post($t,true);
    foreach(get_posts(['post_type'=>$types,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_nb_sample']) as $p)wp_delete_post($p,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach($users as $u){
        foreach(get_posts(['post_type'=>$types,'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','author'=>(int)$u]) as $p)wp_delete_post($p,true);
        wp_delete_user((int)$u);
    }
    wp_cache_flush();
}
