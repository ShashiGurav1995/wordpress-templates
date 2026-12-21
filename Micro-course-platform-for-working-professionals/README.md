# Nibloom micro-course platform for working professionals

Nibloom is a WordPress theme and companion plugin for a micro-course platform. It is built for people learning alongside a job: analysts, new managers, coordinators, nurses, salespeople and anyone else with ten spare minutes between meetings. It also serves the instructors who teach from their own work, and the managers who buy seats for a team. Prices are in US dollars.

Each course teaches one work skill in under an hour, in lessons of 5 to 10 minutes: slides, short readings, videos, quizzes that are marked straight away, and assignments that the instructor marks. Learners keep a weekly goal and a streak, see each course fill in as a flower with one petal per lesson, and get a certificate with a public check link at the end. Free courses are free for good. A course can be bought once and kept, or every course is open with Plus. Plus and Teams learners can also book short office-hours calls with their instructors.

[Open the local site](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/) · [Log in to the app](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/login/) · [WordPress admin](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/wp-admin/admin.php?page=nibloom) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](nibloom.zip) · [Plugin archive](nibloom-core.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_nibloom` with the table prefix `nb_`. The credentials are in `%USERPROFILE%\nibloom-local-admin.txt`, outside the repository. That file holds the administrator login and the four sample logins.

The sample catalogue has 12 courses across 8 topics, taught by six fictional instructors:

| State | Courses |
|---|---|
| Live, free | Writing emails people actually answer, Deep work in a meeting-heavy week, Reading a dashboard without fooling yourself |
| Live, paid ($19 to $39) | Pivot tables in five lunch breaks (featured), Prompting for everyday work, Your first 90 days as a manager, One-to-ones that matter, Reading a P&L in 40 minutes, Scoping a project on one page, Customer interviews that aren't sales pitches |
| Waiting for review | Presenting numbers to executives |
| Draft | Excel lookups without tears |

The sample also has 59 lessons of every type, 82 enrollments at different stages, 39 reviews, certificates, two assignments waiting to be marked, an office-hours booking and a team, *Larkfield Logistics*, with 6 people on 8 yearly seats and three assigned courses (one overdue). Sample dates are relative to the day the sample data was loaded.

| Login | Person | Role |
|---|---|---|
| `demo_learner` | Riya Kapoor | Learner on the Larkfield Logistics team seat, with a 6-day streak, courses in progress and an office-hours call booked |
| `demo_instructor` | Priya Raman | Instructor with two live courses, one in review and one draft, and work to mark |
| `demo_manager` | Malik Osei | Team manager for Larkfield Logistics |
| `demo_moderator` | Nora Fitzgerald | Moderator, with one course waiting in the review queue |

Log in as `demo_learner` to carry on a course, take a quiz and book office hours. Log in as `demo_instructor` to mark an assignment, edit a lesson or reply to a review. Log in as `demo_manager` to see the team's progress and assign a course, or as `demo_moderator` to review the waiting course. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Join free** in a private window and sign up as a learner.
2. Enroll in a free course, finish two lessons, pass the quiz and leave a review.
3. Buy a paid course in test mode, then refund it from **Account and plan**.
4. Start the 7-day Plus trial and book office hours with an instructor.
5. Sign up again as an instructor, build a three-lesson course with a quiz and send it for review. Approve it as `demo_moderator`.

| Path | What it is |
|---|---|
| [wp-content/themes/nibloom/](wp-content/themes/nibloom/) | Theme: the marketing pages, catalogue, course pages, certificate page, the app screens, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/nibloom-core/](wp-content/plugins/nibloom-core/) | Plugin: courses and lessons, enrollments and progress, quizzes, assignments and marking, reviews, certificates, streaks and goals, office hours, teams, moderation, orders, Plus and Teams billing, alerts and email, the wp-admin overview and sample data. |
| `nibloom.zip`, `nibloom-core.zip` | Installable copies of the theme and plugin. |

## Design references

Nibloom is an original name and mark: a fountain-pen nib on an ink tile, with a small flower sprouting from its tip. The idea is that learning grows a little at a time. Each course is a flower with one petal per lesson, and petals fill in as lessons are done. Course covers are drawn, not photographed: the topic's colour with a pattern the instructor picks (petals, grid, waves, rings or steps) and the topic icon. The palette is warm paper, deep ink, bloom pink, pollen yellow, leaf green and sky blue. Fraunces is used for headings and Figtree for the interface.

The four reference sites were observed for features and patterns only. No text, images or code were copied from them.

- [Coursera](https://www.coursera.org): the course page with outcomes, a lesson syllabus grouped by section, the instructor card, shareable certificates, and team plans with assigned learning.
- [Udemy](https://www.udemy.com): buying one course and keeping it, the sticky purchase card, rating summaries and filterable reviews, the catalogue filters and sort, and the instructor side (course builder, students, earnings).
- [Khan Academy](https://www.khanacademy.org): practice that is marked straight away with an explanation for each answer, mastery shown per lesson, and a free tier that stays free.
- [Duolingo](https://www.duolingo.com): the streak, a weekly goal, small celebrations when a lesson is done, and the playful but calm tone.

Motion is kept to a few moments:

- **The homepage hero.** A lesson plays out in a phone: two slide cards pass, a quiz question appears, the cursor picks the right answer, petals burst, the course flower fills its sixth petal, the streak goes up and a verified certificate stamps in. *Play again* replays it.
- **The mark** sprouts on load, and its leaves and bud move on hover.
- **How it works.** The screen beside the steps changes as each step reaches the middle of the window.
- **The time planner** fills a week of lunch breaks as you choose minutes per day, and counts the courses you could finish.
- **Price flip** when switching between monthly and yearly prices, and the calculators bump their answer when it changes.
- **The catalogue** reshuffles its cards smoothly when you filter or sort.
- **In the app:** petals fall when you finish a lesson or pass a quiz, confetti when you finish a course, the course flower fills, notes save as you type, and confirmations and refusals appear as a toast.

Everything respects the browser's reduced-motion setting, which shows each final state at once. Without JavaScript the hero shows its final state.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Course catalogue | `/courses/` lists every live course with search, topic, length, level and price filters, and sorting by popularity, rating, newest or shortest. Filters update the address, so a filtered list can be shared. Each topic has its own page at `/courses/topic/<topic>/`. Each course page has the outcomes, a syllabus grouped by section with lesson types and times, free preview lessons, the instructor, office hours, reviews and a purchase card. |
| Lessons | `/app/learn/<course>/` is the lesson viewer, with the syllabus on the side. Slides step through with buttons, arrow keys or a swipe. Reading lessons are a short article. Video lessons use a YouTube or Vimeo embed that only loads when played. Every lesson has private notes that save as you type. Preview lessons open without buying. |
| Learner accounts | `/signup/` creates a learner, instructor or team-manager account in one step, with a honeypot against bots. `/login/` accepts an email or username and returns people to the page they asked for. Learners never see wp-admin or the admin bar. **Account and plan** holds the profile, weekly goal, email preference, password, plan and order history. |
| Progress tracking | The dashboard shows the course to pick up, assigned courses with due dates, courses in progress and finished, the streak, and minutes against the weekly goal for each day. Each course shows its flower, the percentage done and the next lesson. Finishing every lesson issues a certificate with a public page at `/certificate/<code>/` that anyone can check, print or share. |
| Quizzes and assignments | Quizzes are marked as soon as they are sent, with the right answer and an explanation for each question. A quiz can have several right answers, and the learner needs the pass mark (70% unless the instructor changes it) to complete the lesson. Every attempt and the best score are kept. Assignments are written work with an optional link. The instructor marks them *Passed* or *Needs another try* with feedback, and the learner can resubmit. |
| Instructor tools | **Your courses** shows learners, earnings, work waiting to be marked and office hours. The course editor has the title, subtitle, topic, level, price, outcomes, audience, description and cover pattern, plus a checklist of what is still missing before review. The lesson editor has all five lesson types, with a question builder for quizzes. Lessons can be moved up and down. **Students** shows each course's learners, where they stopped, and the reviews to reply to. **Marking** is the assignment queue. **Earnings** has a six-month chart and the sales list. Instructors set their office-hours days and times. |
| Admin and moderation | Every new course goes to a moderator, who previews it as a learner would and either publishes it or sends it back with a note. A published course can't be pulled back while learners are enrolled. Moderators feature courses and hide reviews with a reason. In wp-admin, **Nibloom → Overview** lists every course with its instructor, status, price, learners, finish count and rating, the recent orders, and the sample data controls. |
| Payments | Single courses ($9 to $49, or free), Plus ($24 a month, or $16 a month billed yearly, with a 7-day trial) and Teams ($14 per seat a month, or $11 billed yearly, from 3 seats). Course purchases can be refunded within 30 days, before 30% of the course is done. Plus can be cancelled at the end of the period and resumed. Team managers change seats and billing cycle, cancel and see invoices. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Learner | Instructor | Team manager | Moderator |
|---|---|---|---|---|
| Learn free courses, take quizzes, write notes, earn certificates | ✓ | ✓ | ✓ | ✓ |
| Buy courses, start Plus, review a course after two lessons | ✓ | ✓ | ✓ | ✓ |
| Book office hours (with Plus or a team seat) | ✓ | ✓ | ✓ | ✓ |
| Build courses and lessons, send them for review | | ✓ | | |
| Mark assignments, reply to reviews, see students and earnings, hold office hours | | ✓ | | |
| Invite people, assign courses with due dates, see team progress, export CSV | | | ✓ | |
| Change team seats and billing | | | ✓ | |
| Publish or return courses, feature courses, hide reviews | | | | ✓ |

An instructor is a learner who has turned teaching on, at sign-up or in **Account and plan**. A team manager is any team member made a manager. Permissions are checked on the server for every action, not only by hiding buttons. Instructors only see and change their own courses, students, marking and earnings.

### How a course gets made and taken

1. **Build.** An instructor creates a course, adds at least three lessons with one free preview, and lists two or more outcomes. Quizzes need at least one question with a right answer marked.
2. **Review.** Sending it for review alerts the moderators. The moderator previews every lesson, then publishes the course or sends it back with a note, which the instructor sees on their course.
3. **Enroll.** A learner enrolls in a free course, buys a paid one, or opens any course with Plus or a team seat. A learner who refunds a course or ends Plus keeps their progress but loses access to paid lessons.
4. **Learn.** Each lesson is marked done, passed as a quiz, or marked by the instructor as an assignment. Minutes count toward the weekly goal and the streak.
5. **Finish.** The last lesson issues a certificate, alerts the learner by email and on the bell, and opens the review form. The instructor gets alerts for sales, submissions, reviews and bookings.

**Office hours** are 20-minute video calls, booked up to 14 days ahead in the times the instructor offers. Learners can book instructors of courses they are taking, up to 2 calls a month. Each time can only be taken once, and both sides get a calendar file and can cancel. An instructor who cancels must leave a note for the learner.

**Teams.** A manager buys seats, invites people by email (an invite only works for the address it was sent to), assigns courses to everyone or to chosen people with a due date, and follows progress in a grid that marks finished, in-progress, overdue and not-started courses. The grid exports as CSV.

**Instructor pay.** Instructors get 70% of each direct sale, plus $0.04 for every lesson minute that Plus and Teams learners complete in their courses.

An hourly check renews or ends Plus, trials and team plans on time, reminds both people the day before an office-hours call, and warns team members once when an assigned course is due within three days.

## Search visibility

The public pages target "micro-course platform for working professionals", "short online courses for professionals" and "online courses for busy professionals" searches, plus the pricing, reviews, comparison and team-booking searches around them:

- [Home](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/): the product, with the animated lesson, topics, how it works, a time planner, popular courses, the team band, reviews and an FAQ.
- [Courses](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/courses/) and eight topic pages, such as [Data and spreadsheets](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/courses/topic/data/).
- [Pricing](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/pricing/): free, one course and Plus with a monthly and yearly toggle, a calculator that compares buying courses with Plus for the number you plan to take, the Teams price, a feature table and a billing FAQ.
- [Compare online learning platforms](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/compare/): Nibloom against university course platforms, video course marketplaces, free learning libraries and gamified learning apps. Grouped by kind of platform, not named competitors.
- [Learner reviews](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/reviews/): filterable by topic and rating, and labelled as samples.
- [Nibloom for teams](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/teams/): seat pricing with a calculator, assigning and tracking, and setting up a team.
- [Teach on Nibloom](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/teach/): how courses are built and reviewed, and an earnings calculator.

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Every public page: Organization.
- Home: WebSite with a course search action.
- Home and pricing: Product for Plus, with the monthly and yearly offers.
- Pricing: FAQPage.
- Catalogue and topic pages: ItemList of courses, and BreadcrumbList on topic pages.
- Course pages: Course with its instructor, workload, price and, once real reviews exist, AggregateRating, plus BreadcrumbList.

The sitemap lists the public pages, the topic pages and real courses. The app, certificates, log-in and sign-up are marked noindex and left out of the sitemap. Sample courses and sample reviews never appear in structured data or the sitemap.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Los Angeles). Office-hours times, streaks and due dates use this time zone.
2. Upload and activate **nibloom-core.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `courses`, `pricing`, `compare`, `reviews`, `teams`, `teach`, `login` and `signup`. The app lives at `/app/`, topics at `/courses/topic/<topic>/` and certificates at `/certificate/<12-character code>/`.
3. Upload and activate **nibloom.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Nibloom → Overview → Sample data → Load sample data**. The four sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. To make someone a moderator, tick *Moderator* on their profile in **Users**. Administrators are always moderators.

## Connecting payments

Purchases and plan changes take effect immediately in test mode. Each one creates an order marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, refunds, cancellation, verified webhooks and duplicate events with your provider. The plugin has these hooks for that:

```php
// 1. Send the buyer to your provider's checkout instead of applying the change.
//    $kind is 'course', 'plus' or 'team'; $args holds the course, cycle or seats.
add_filter('nibloom_checkout_url', function ($url, $kind, $args, $user_id) {
    return my_provider_checkout_url($kind, $args, $user_id); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
nb_buy_course($user_id, get_post($course_id), true);         // a course
nb_start_plus($user_id, $cycle, true);                       // Plus
nb_create_team($user_id, $team_name, $seats, $cycle, true);  // Teams
```

The `nibloom_course_bought`, `nibloom_refunded`, `nibloom_plan_changed` and `nibloom_team_changed` actions fire after each change, for refunds and syncing with the provider.

## Local verification

Every PHP file passes `php -l` on PHP 8.2 and 8.5. **Scripted HTTP checks** were run against the local site:

- Every public page, course, topic and certificate, and every app screen, course, lesson and calendar file as each of the four sample roles and the administrator (549 responses), scanned for PHP warnings. Learners get 403 on moderation and on courses they don't teach, and see a *turn on teaching* screen on the instructor pages. Unknown app pages and certificates return 404.
- Refusals:
  - a forged form token, a wrong password, a duplicate or weak sign-up
  - a learner running a moderator action, and an instructor approving a course with a valid token
  - another user marking an assignment, or replying to someone else's review
- A learner's run:
  - sign up, enroll in a free course and finish a lesson
  - a paid course is refused without buying; buy it, refund it, a second refund is refused, and the course locks again
  - start the Plus trial, a second trial is refused, cancel it, start paid Plus without a new trial, cancel at period end and resume
  - an unanswered quiz is refused, wrong answers fail, Try again, right answers pass
  - a too-short assignment is refused, submit it, resubmitting while it waits is refused; the instructor asks for another try, the learner resubmits and the instructor passes it
  - review the course after two lessons, an out-of-range rating is refused, the instructor's reply shows on the public course page
  - notes autosave, alerts are marked read, the profile saves, and a wrong current password is refused
- Office hours:
  - two bookings of the same time sent at once: exactly one wins
  - the calendar file downloads for the learner and is refused for anyone else
  - an instructor can't cancel without a note; the learner cancels and the time can be booked again
  - a learner who isn't taking that instructor's course can't book
- A course's run: an empty course can't be sent for review; the instructor adds three lessons and a quiz and sends it; the moderator previews it (a learner can't, and it isn't public); the moderator returns it with a note, which the instructor sees; it is sent again, approved and goes public.
- A team's run: the manager invites a person, a repeat invite changes nothing, the invitee signs up from the link and joins, the manager assigns a course to everyone, exports CSV (a non-manager can't) and removes the member.
- The sitemap was checked with indexing turned on: it lists the public pages and topic pages and leaves out sample courses, log-in and sign-up.

**Headless Chrome** loads every public page, app screen and a certificate at 1440 and 390 pixels wide, and checks for JavaScript errors and horizontal overflow. The sample data was reloaded after testing.

Test mail uses addresses ending in .invalid. Live email delivery, payments and video calls need setting up before launch.

## Adapting it and launching

- **Topics, levels and lesson types:** `NB_TOPICS` (name, icon, blurb and colour), `NB_LEVELS` and `NB_TYPES` at the top of [nibloom-core.php](wp-content/plugins/nibloom-core/nibloom-core.php).
- **Prices and plans:** `NB_PRICES` (the prices an instructor can choose), `NB_PLUS`, `NB_TEAM`, `NB_REFUND_DAYS` and `NB_REFUND_PROGRESS`.
- **Instructor pay:** `NB_SHARE` (share of a direct sale) and `NB_MINUTE_RATE` (paid per lesson minute completed by Plus and Teams learners).
- **Learning rules:** `NB_PASS_MARK`, `NB_REVIEW_AFTER` (lessons before a learner can review) and `NB_GOALS` (weekly goal choices).
- **Office hours:** `NB_HOUR_DAYS`, `NB_HOUR_LIMIT`, `NB_HOUR_MINUTES` and `NB_HOUR_TIMES`.
- **Page copy:** the FAQ and comparison table are `NBT_FAQ`, `NBT_COMPARE` and `NBT_COMPARE_COLS` in the theme's [functions.php](wp-content/themes/nibloom/functions.php).
- **Before public launch:**
  - Set up HTTPS, working email (certificates, marking, bookings and invites are sent with `wp_mail`), backups, and a real cron trigger for the hourly check.
  - The front-end forms limit consecutive failed attempts per network address to 15 for login and 12 for signup, with a one-minute cooldown. Review these limits for shared networks and configure protection for the WordPress login endpoint separately.
  - Have your terms, privacy policy and refund policy reviewed by a lawyer, and decide how instructors are paid out.
  - Connect a payment provider and a video-call service for office hours, and replace the sample courses and reviews with real ones.
  - Keep `/app/` out of full-page caching, and turn indexing back on.

[Asset credits](wp-content/themes/nibloom/CREDITS.md)
