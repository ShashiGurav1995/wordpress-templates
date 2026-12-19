# Vouchfold design and credits

## Identity and motion

The original [Vouchfold mark](assets/mark.svg) is a document with a folded corner, three lines of text and a wax seal with a check, for a vendor file that has been checked and vouched for. The colours are ink navy, paper, cobalt and wax red. Headings use Fraunces, with italic accents, and the interface uses Instrument Sans. The fonts and icons are served from the theme. No external requests are needed to render a page.

The mark is drawn inline, so the corner folds in, the lines write themselves and the seal stamps down when the logo first appears. In the homepage hero, a vendor's onboarding packet fills itself in: a W-9 and a certificate of insurance fly into place, the NDA signs itself, the progress ring fills, a cursor presses *Approve* and the wax seal stamps the packet. A *Replay* button runs it again. Further down:

- A pile of email attachments sorts itself into one tidy checklist.
- The how-it-works phone changes screen as the visitor scrolls past each step.
- Feature tiles animate an expiry timeline, files dropping into an upload box, a signature writing itself, kickoff times being picked, a routing number check, a role grid, a CSV export typing out and an alert feed.
- Industry and review rails scroll slowly and pause on hover.
- Cards with a folded corner deepen the fold on hover.

In the app, approving a vendor stamps a large seal across the screen, and the alerts bell shakes when something new arrives.

Every motion respects *prefers-reduced-motion*: the page shows the finished state and the rails become scrollable lists.

## Third-party assets

| Asset | Source | Licence |
|---|---|---|
| Fraunces typeface (subset, roman and italic) | [undercasetype/Fraunces](https://github.com/undercasetype/Fraunces) | [SIL Open Font License 1.1](assets/Fraunces-OFL.txt) |
| Instrument Sans typeface (subset) | [Instrument/instrument-sans](https://github.com/Instrument/instrument-sans) | [SIL Open Font License 1.1](assets/InstrumentSans-OFL.txt) |
| Interface icons | [Lucide](https://lucide.dev) 1.94.0, stored as path data in `assets/icons.json` | [ISC](assets/lucide-LICENSE.txt) |
| `assets/photos/dock.webp` | [Warehouse loading dock exterior view](https://www.rawpixel.com/image/6082537/warehouse), rawpixel | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/photos/warehouse.webp` | [Forklift operator managing pallets](https://www.rawpixel.com/image/8731897/photo-image-public-domain-building), USDA via rawpixel | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/photos/produce.webp` | [Produce Delivery](https://commons.wikimedia.org/w/index.php?curid=28231189) by Visitor7, Wikimedia Commons | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) |
| `assets/photos/electrician.webp` | [Electrician at work (2)](https://commons.wikimedia.org/w/index.php?curid=147740735) by Sid Mbog, Wikimedia Commons | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |

The four photos were cropped to 4:5 and converted to WebP. The cropped produce and electrician photos are shared under the same CC BY-SA licences as the originals. The homepage credits all four photos under the photo row.

## Facts used on the site

| Claim | Source |
|---|---|
| A W-9 gives the payer your legal name and taxpayer ID number, which it needs to file information returns | [IRS, About Form W-9](https://www.irs.gov/forms-pubs/about-form-w-9) |
| The 1099-NEC reporting threshold is $2,000 for payments made in 2026, up from $600, and will be indexed for inflation after 2026 | [IRS, Internal Revenue Bulletin 2025-48](https://www.irs.gov/irb/2025-48_IRB) (section 70433 of Public Law 119-21) |
| Form 1099-NEC is due to the recipient and the IRS by January 31 | [IRS, Instructions for Forms 1099-MISC and 1099-NEC](https://www.irs.gov/instructions/i1099mec) |
| Backup withholding is 24% when a payee doesn't give a correct taxpayer ID | [IRS, Backup withholding](https://www.irs.gov/businesses/small-businesses-self-employed/backup-withholding) |
| A W-8BEN stays valid until the last day of the third calendar year after the year it is signed, unless something changes | [IRS, Instructions for Form W-8BEN](https://www.irs.gov/instructions/iw8ben) |
| The ACORD 25 certificate of liability insurance is issued as a matter of information only and doesn't change the policy | [ACORD forms](https://www.acord.org/standards-architecture/acord-forms) and [NAIC consumer resources](https://content.naic.org/consumer) |
| A US routing number has nine digits and a weighted (3, 7, 1) check digit | [ABA routing transit number](https://en.wikipedia.org/wiki/ABA_routing_transit_number) |
| Change requests for vendor payment details should be confirmed by phone with a number already on file | [FBI, Business email compromise](https://www.fbi.gov/how-we-can-help-you/common-frauds-and-scams/business-email-compromise) and [FBI Boston press release](https://www.fbi.gov/contact-us/field-offices/boston/news/press-releases/fbi-warns-of-dramatic-increase-in-business-e-mail-compromise-scams) |

The guides are general information, not tax or legal advice, and say so on each page.

## Fictional content

The reviews, names, companies, agreement texts and sample workspace are fictional. The reviews page labels its reviews as samples. The people in the photos do not endorse Vouchfold. Sample users and sample vendors have email addresses ending in .invalid, so nothing is ever sent to them. The sample documents are one-page PDFs stamped *SAMPLE ONLY*. Structured data on the site leaves out the reviews, the sample workspace and all user data.
