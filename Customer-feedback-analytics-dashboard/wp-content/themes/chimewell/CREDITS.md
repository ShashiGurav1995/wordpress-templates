# Chimewell design and credits

## Identity and motion

The original [Chimewell mark](assets/mark.svg) is a speech bubble holding a small bar chart, with two sound rings beside it: a customer speaking, and the business hearing it as data. The colours are paper, ink, deep teal and citrus, with berry for detractors, leaf for promoters and violet for neutral accents. Headings use Bricolage Grotesque and the interface uses Figtree. The fonts and icons are served from the theme. No external requests are needed to render a page.

The mark is drawn inline, so its bars grow and its rings chime when the logo first appears. In the homepage hero, a live dashboard fills itself in: feedback cards arrive one at a time, get their sentiment and topic chips, move the NPS needle and bump the topic bars. When a detractor arrives, the bell rings and an alert toast slides in. Further down:

- A marquee of business types scrolls slowly and pauses on hover.
- The three how-it-works steps animate a score being picked, a comment being tagged with highlighted words, and a status moving from New to Closed.
- Feature tiles lift on hover and their icons spring.
- A board preview shows feedback in its four status columns.
- The dark dashboard section draws the NPS line week by week, with notes for the dip and the recovery.
- Numbers count up as they scroll into view, and the footer's bar-chart wave rises.

In the app, the dashboard gauge sweeps to the current NPS and the charts draw in. Board cards can be dragged between columns. The bell rings when there are unread alerts, toasts slide in after each save and a form with an error gives a short shake. Opening a comment highlights the words that set its topics. On a public survey, the thank-you screen bursts with confetti.

Every motion respects *prefers-reduced-motion*: the page shows the finished state, and nothing loops.

## Third-party assets

| Asset | Source | Licence |
|---|---|---|
| Bricolage Grotesque typeface (variable, roman) | [ateliertriay/bricolage](https://github.com/ateliertriay/bricolage) | [SIL Open Font License 1.1](assets/licenses/Bricolage-OFL.txt) |
| Figtree typeface (variable, roman and italic) | [erikdkennedy/figtree](https://github.com/erikdkennedy/figtree) | [SIL Open Font License 1.1](assets/licenses/Figtree-OFL.txt) |
| Interface icons | [Lucide](https://lucide.dev) 1.94.0, stored as path data in `assets/icons.json` | [ISC](assets/licenses/lucide-LICENSE.txt) |
| `assets/photos/barista.webp` | [Barista prepares espresso at coffee shop](https://commons.wikimedia.org/wiki/File:Barista_prepares_espresso_at_coffee_shop.jpg) by Shixart1985, Wikimedia Commons | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |
| `assets/photos/kitchen.webp` | [Restaurant kitchen](https://stocksnap.io/photo/restaurant-kitchen-0HCMIT272C) by Michael Browning, StockSnap | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/photos/books.webp` | [Addyman Books 21](https://commons.wikimedia.org/wiki/File:Addyman_Books_21.jpg) by Immanuel Giel, Wikimedia Commons | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |

The three photos were resized to 1,100 pixels wide, converted to WebP and are cropped by the page layout. The homepage credits all three under the photo row.

## Facts used on the site

| Claim | Source |
|---|---|
| NPS asks how likely a customer is to recommend you on a 0 to 10 scale and was first published by Fred Reichheld in 2003 | [Reichheld, "The One Number You Need to Grow", Harvard Business Review](https://hbr.org/2003/12/the-one-number-you-need-to-grow) |
| Promoters answer 9 or 10, passives 7 or 8 and detractors 0 to 6; NPS is the percentage of promoters minus the percentage of detractors | [Bain & Company, Measuring your Net Promoter Score](https://www.netpromotersystem.com/about/measuring-your-net-promoter-score/) |
| National satisfaction benchmarks by industry | [American Customer Satisfaction Index](https://www.theacsi.org/) |
| Sample size and margin of error for a proportion, with the finite population correction | [NIST/SEMATECH e-Handbook of Statistical Methods](https://www.itl.nist.gov/div898/handbook/) and Cochran, *Sampling Techniques*, 3rd edition (Wiley, 1977) |
| Since October 2024 the FTC rule on consumer reviews bans offering anything in return for a review that expresses a particular sentiment | [FTC, Consumer Reviews and Testimonials Rule: questions and answers](https://www.ftc.gov/business-guidance/resources/consumer-reviews-testimonials-rule-questions-answers) and [FTC press release, August 2024](https://www.ftc.gov/news-events/news/press-releases/2024/08/federal-trade-commission-announces-final-rule-banning-fake-reviews-testimonials) |
| A dental practice paid $10,000 for disclosing patient information in replies to online reviews | [HHS, HIPAA enforcement agreement, 2019](https://www.hhs.gov/hipaa/for-professionals/compliance-enforcement/agreements/elite/index.html) |

Net Promoter, NPS and Net Promoter Score are trademarks of Bain & Company, Inc., NICE Systems, Inc. and Fred Reichheld. The site says so in the footer and on the NPS guide. The guides are general information, not legal advice.

## Fictional content

The reviews, names, businesses and sample workspace are fictional. The reviews page and the homepage label the reviews as samples. The people in the photos do not endorse Chimewell. Sample users and sample customers have email addresses ending in .invalid, so nothing is ever sent to them. Structured data on the site leaves out the reviews, the sample workspace and all customer feedback.
