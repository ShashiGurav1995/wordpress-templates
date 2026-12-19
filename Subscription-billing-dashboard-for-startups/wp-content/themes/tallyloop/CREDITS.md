# Tallyloop design notes and credits

## Identity

Subscription billing is a loop that runs every month, and a founder still keeps a tally of who paid. Tallyloop puts the two together. The [original logo](assets/mark.svg) is a navy rounded tile with a teal arrow running almost all the way round, and inside it four tally marks with a tangerine stroke across them: a month's count, closed.

The look comes from a renewal calendar and a ledger rather than a generic dashboard. Pale mist backgrounds with faint ledger lines, a ring of twelve months on the homepage, and a stamp that lands on paid invoices.

| Color | Hex | Used for |
|---|---|---|
| Mist | `#EEF3F1` | Page background and the ledger lines |
| Ink | `#14213D` | Text, the app sidebar, the footer and the logo tile |
| Loop teal | `#0E766B` | Main buttons, links, active subscriptions and paid invoices |
| Bright teal | `#3FD0AE` | The logo's arrow, highlights on dark backgrounds and chart accents |
| Tangerine | `#FF7A3D` | Past-due subscriptions, failed payments and the logo's tally stroke |
| Mint | `#BDEFD9` | Paid and active status pills |
| Rose | `#D6455D` | Canceled subscriptions, churn and destructive actions |

Every subscription and invoice state has a fixed color, used for status pills, the board columns and the alerts: trialing violet, active teal, past due tangerine, paused grey and canceled rose. Invoices: open blue, paid mint, failed tangerine, uncollectible rose and void grey.

## Type

[Bricolage Grotesque](https://github.com/ateliertriay/bricolage) for everything, as one variable file with optical-size, width and weight axes. Headlines use the large optical size at a narrower width; body text uses the small optical size. [JetBrains Mono](https://github.com/JetBrains/JetBrainsMono) is used only where figures must line up: invoice numbers and amounts.

## Motion

- On load, the homepage hero plays one sequence: twelve month segments fill around the renewal ring while a dot travels round it, the MRR in the centre counts up, tonight's receipts arrive, one is declined and then turns into *Recovered on retry*, and the current month starts pulsing. This is the only motion that plays without anyone doing anything.
- In *One renewal, five steps*, a sticky dial follows the step being read: the arc fills to that step and the card in the middle shows what is happening to the sample subscription.
- The MRR waterfall bars grow from the baseline in order when they scroll into view, and the *Paid* stamp lands on the sample invoice.
- *Run tonight's billing* on the homepage board moves each card to its new column with a FLIP animation: a trial converts, a renewal is paid, a failed card recovers and the last one is canceled after its final retry.
- The monthly and yearly toggle flips the prices. Calculator results tick as you type. The quick-answers helper shows a typing indicator before each answer.
- In the app, dashboard figures count up, the MRR chart draws itself, the movement bars grow, the alert bell rings when there is something unread, the subscription form previews the price and MRR as you type, and toasts confirm each saved change.
- When the system asks for reduced motion, all of this is turned off and everything appears in its final state. Without JavaScript every page is complete, and the hero ring fills in after a short delay.

## Third-party assets

| Asset | Source | Licence |
|---|---|---|
| Bricolage Grotesque typeface | [ateliertriay/bricolage](https://github.com/ateliertriay/bricolage) | [SIL Open Font License 1.1](assets/Bricolage-OFL.txt) |
| JetBrains Mono typeface | [JetBrains/JetBrainsMono](https://github.com/JetBrains/JetBrainsMono) | [SIL Open Font License 1.1](assets/JetBrainsMono-OFL.txt) |
| Interface icons | [Lucide](https://lucide.dev), stored as path data in `assets/icons.json` | [ISC](assets/Lucide-LICENSE.txt) |
| `assets/photos/cofounders.webp` | [Coworker working](https://stocksnap.io/photo/coworker-working-QEUHCFGQNP) by Burst, StockSnap | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/photos/standup.webp` | [Team meeting](https://stocksnap.io/photo/team-meeting-JBW2PXDOL6) by Startup Stock Photos, StockSnap | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |

The photos were found through [Openverse](https://openverse.org), cropped to 600 × 400 and converted to WebP. Neither shows a brand logo. The pages credit each photo in a caption.

## Metric guide sources

The benchmark figures quoted on the five metric calculator pages come from these public sources. They are medians and ranges for comparison, not targets.

| Figure | Source |
|---|---|
| Median annual revenue churn of 12.5% and customer churn of 16.25% for early-stage B2B SaaS | [Lighter Capital: 2025 B2B SaaS startup benchmarks](https://www.lightercapital.com/blog/2025-b2b-saas-startup-benchmarks) |
| Median net revenue retention of 101% and gross revenue retention of 91% for private B2B SaaS | [SaaS Capital: retention benchmarks](https://www.saas-capital.com/research/saas-retention-benchmarks-for-private-b2b-companies/) |
| How net revenue retention is calculated | [Stripe: net revenue retention explained](https://stripe.com/us/resources/more/net-revenue-retention) |
| Failed payments cause 20% to 40% of subscription churn | [Paddle: failed payments and chargebacks](https://www.paddle.com/blog/failed-payments-chargebacks-fltr) |
| 57% of failed recurring payments recovered with automatic retries in 2023 | [Stripe: combating churn](https://stripe.com/blog/subscription-business-leaders-are-looking-for-a-better-way-to-combat-churn) |

## Fictional content

The reviews, the people quoted in them, the sample workspace *Quillstack Labs*, its four users and its 29 customers are invented. Sample email addresses end in `.invalid`, so nothing can be sent to them. None of this appears in structured data or the sitemap, and the reviews page says the reviews are samples.
