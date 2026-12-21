# PrepKip

This standalone WordPress theme includes original starter content, the PrepKip logo, a pencil mascot and illustrated exam icons. It requires PHP 8.1 or newer and has been tested on WordPress 7.2. Fonts and graphics are local.

## Installation

1. On a fresh WordPress installation, select Post name in Settings → Permalinks and use a server that supports WordPress rewrite rules.
2. For open learner signup, select Anyone can register under Settings → General and use Subscriber as the default role. Keep registration disabled for invite-only use.
3. Upload the theme ZIP under Appearance → Themes → Add Theme. Activate PrepKip. First activation publishes eight starter courses and creates the courses, question-bank, progress, account, pricing, compare and instructors pages. Keep these slugs and use the default homepage setting. Reactivation leaves the seeded library alone.
4. Configure outgoing WordPress email and a real administrator email for password resets. Keep authenticated traffic and personalized pages out of shared full-page caches.

## Teaching

Give instructors the WordPress Author role to publish and maintain their own courses. Editors and administrators can manage the whole bank. In Exam courses, each post is one lesson with a practice set. Select Plus to restrict that set to paying learners and instructors. Lesson text stays public. The Order field controls catalogue order. The first free course with valid questions supplies the homepage quiz.

Enter one question per line, using vertical bars to separate the prompt, two to four options, correct letter and explanation.

```text
What is 2 + 2? | 3 | 4 | 5 | 6 | B | Two pairs make four.
```

Save a draft and check the valid question count before publishing. Use distinct questions. Rewriting a question creates a new progress entry. Guest bookmarks and results are local to one browser. Signed-in learners have a separate WordPress record. Accuracy uses the latest answer to each attempted question. Skipping a question gives no points for that attempt.

## Checkout

The example offer is a single USD 19 payment for all Plus question sets. It uses hosted Stripe Checkout for cards. Checkout remains unavailable until a key is supplied. Set the server environment variable PREPKIP_STRIPE_KEY and put this line above the final WordPress bootstrap in wp-config.php.

```php
define('PREPKIP_STRIPE_KEY', getenv('PREPKIP_STRIPE_KEY') ?: '');
```

Use Stripe test mode and a subscriber account first. Confirm the redirect, cancellation, payment, and access on the actual deployment over HTTPS. The theme stores the pending session ID on the learner account. It checks payment status, session ID, user, site, amount and currency with Stripe when the learner returns to Pricing or My progress. If checkout closes early, reopen either page. Fulfillment requires this return visit. There is no webhook or automatic refund revocation in this MVP. To revoke refunded access, remove the learner's pk_paid user metadata. Review pricing in pages.php and accounts.php together before changing the offer.

## Asset credits

DM Sans, Bricolage Grotesque and Kalam are distributed via [Fontsource](https://fontsource.org/) under the SIL Open Font License. Interface icons are from [Lucide](https://lucide.dev/). License files are included in assets. The exam questions are original examples for practice, independent of the named exam providers.
