# Fizzloop

Fizzloop is a WordPress theme and companion plugin for virtual science lessons. The local [homepage](http://localhost/wordpress-templates/Interactive-science-experiments-website/), [experiments](http://localhost/wordpress-templates/Interactive-science-experiments-website/experiments/), and [WordPress dashboard](http://localhost/wordpress-templates/Interactive-science-experiments-website/wp-admin/) run under WampServer with database `wp_fizzloop`. The local administrator login is in `%USERPROFILE%\.wp-cli\fizzloop-local.txt`, outside the site directory. Change the administrator password and example email before deployment.

## Install elsewhere

1. Use a fresh WordPress site with PHP 8.1 or later. Set permalinks to Post name. Keep the default latest-posts homepage setting.
2. Upload and activate `fizzloop-core.zip` in Plugins. Upload and activate `fizzloop.zip` in Appearance → Themes. Alternatively, copy the two directories in wp-content to the equivalent WordPress folders. Use your site's own wp-config.php and rewrite rules.
3. Activation creates eight pages, including pricing and a comparison page, plus six example experiments. Keep the generated page slugs. Deactivation preserves content, user progress and roles.
4. Configure mail for password recovery and protect public signup against abuse. The site signup form creates WordPress Subscriber accounts independently of general WordPress registration. Exclude account pages, authenticated visitors, and pages containing time-limited form tokens from shared caches. Review registration, privacy and retention settings for your audience before opening to the public.

## Try a lesson

Open [Fizzing Volcano](http://localhost/wordpress-templates/Interactive-science-experiments-website/experiment/fizzing-volcano/), run the starting mix and double just the baking soda. The gas output stays at three units because acid runs out first. Raise the acid to six units and run again. The last three runs stay on the page until reset or navigation.

Visitors can run simulations and take the core quizzes. Signing in before a quiz saves a passing result, updates the relevant course, and enables bookmarks. My lab lists saved experiments and the next incomplete lesson in each course. A later incorrect attempt does not erase a pass. Motion respects the browser's reduced-motion preference.

## Teach and manage

- Under Science labs, edit any experiment's introduction, model, course, order, subject, lesson prompt, explanation, quiz options, answer and hints. Reuse a course name to group experiments. A custom featured image overrides the default artwork. New models require JavaScript in assets/models.js and a corresponding entry in the plugin model list.
- Create a user with the Science instructor role, then assign the instructor in the lab editor. Instructors edit assigned experiments or submit drafts. Administrators publish, assign and manage access. The Class progress screen counts unique signed-in learners who attempted or passed each quiz on a lab the instructor can edit. It does not group learners into separate cohorts.
- All core experiments, quizzes and bookmarks are free. The example Plus price is USD 12 once for an extra challenge in each lab. Instructors and administrators can use challenges automatically. An administrator can enable or revoke access for a learner under Users → Edit → Fizzloop.

## Payments

Stripe Checkout is optional. The local site has no configured key and displays checkout as unavailable. Set the server-side `FIZZLOOP_STRIPE_KEY` constant in wp-config.php from a secret environment variable. Start with a Stripe test key. Use the [Stripe Checkout documentation](https://docs.stripe.com/api/checkout/sessions/create) to check account configuration.

The plugin associates a pending session with the signed-in learner and verifies its ID, learner reference, USD currency, amount and paid status against Stripe. The return page and a scheduled WP-Cron task check payment status. Keep WP-Cron running and monitor pending purchases. Refunds and access revocation are manual. Test checkout, return and expiry with your own Stripe account over HTTPS before enabling real payments.

## Models and references

These are simplified browser simulations. They are designed for conceptual comparison, with illustrative colors and compressed time or distance scales.

- Fizzing Volcano uses unit pairs to illustrate a limiting ingredient and carbon dioxide generation. See the [American Chemical Society activity](https://www.acs.org/education/whatischemistry/adventures-in-chemistry/experiments/gas-sudsation.html).
- Light Up a Circuit uses a fixed resistance model and shows current in amperes. See [OpenStax on Ohm’s law](https://openstax.org/books/college-physics-2e/pages/20-2-ohms-law-resistance-and-simple-circuits).
- Moon in Orbit uses ideal circular orbits, with the small moon treated as a test mass. See [Kepler’s laws](https://openstax.org/books/university-physics-volume-1/pages/13-5-keplers-laws-of-planetary-motion).
- Rainbow in a Prism illustrates [dispersion](https://openstax.org/books/astronomy-2e/pages/5-3-spectroscopy-in-astronomy) with seven sample rays and exaggerated angles.
- Rocket Launch models an unpowered projectile after launch. It assumes level ground and zero drag. See [projectile range](https://openstax.org/books/calculus-volume-3/pages/3-4-motion-in-space).
- Pendulum Playground uses the [small-angle pendulum approximation](https://openstax.org/books/college-physics-2e/pages/16-4-the-simple-pendulum).

The catalogue and course browsing draw on [Coursera](https://www.coursera.org/) and [Udemy](https://www.udemy.com/). Lesson sequencing and completion feedback draw on the [Duolingo learning path](https://blog.duolingo.com/new-duolingo-home-screen-design/) and [Khan Academy mastery guide](https://support.khanacademy.org/hc/en-us/articles/115002552631-What-are-Course-and-Unit-Mastery). See the [artwork prompts and credits](wp-content/themes/fizzloop/CREDITS.md) for the locally bundled assets.

## Verification

Chrome checks covered the six simulations, filtering, account creation, bookmarks, wrong and correct quiz submissions, progress after login, instructor reports and mobile navigation. Stripe reconciliation was checked with simulated API responses for a paid session, expiry and an incorrect amount. No live charge was made. Preview the [desktop](desktop.png) and [mobile](mobile.png) layouts.
