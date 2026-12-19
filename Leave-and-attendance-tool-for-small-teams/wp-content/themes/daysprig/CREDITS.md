# Daysprig design notes and credits

## Identity

A sprig is a small new shoot: it grows a leaf at a time. Daysprig grows the same way, a day off and a clock-in at a time, and the name puts the calendar day next to the green shoot. The [original logo](assets/mark.svg) is a rounded calendar tile in deep green, with two binder rings at the top and a cream stem growing across it. Two mint leaves and one sun-yellow leaf come off the stem: two ordinary days and a day off.

On the marketing site the stem draws itself and the leaves open one after another when the page loads, and the yellow leaf sways when you point at the logo.

The look comes from small workplaces rather than offices: the warm cream of a café's paper calendar, deep "back office" green for the app sidebar and footer, and sun yellow for the moments people care about most, such as days left and the "Start free" button.

| Color | Hex | Used for |
|---|---|---|
| Cream | `#FBF8F1` | Page background |
| Ink | `#14261F` | Text |
| Sprig green | `#1F6B4A` | Main buttons, links, approved leave and working status |
| Forest | `#173A2E` | Logo tile, app sidebar, kiosk, stats band and call-to-action band |
| Mint | `#8ED6A4` | Logo leaves, highlights on dark backgrounds, unread alerts |
| Sun | `#FFB938` | Balances, the "Most teams pick this" flag, pending and late states |
| Rose | `#C9415F` | Declined leave, coverage-limit warnings and destructive actions |

Each leave type has its own color from a fixed set of seven (amber, sky, plum, rose, mint, teal and slate), so the calendar, the balances, the request form and the chips always agree. Request states have fixed colors too: pending yellow, approved green, declined rose and cancelled grey.

## Type

- Headlines: [Bricolage Grotesque](https://github.com/ateliertriay/bricolage), a variable font with width and weight axes. It's subset to Latin and cut to widths 87.5% to 100% and weights 500 to 800, which brings it down to 110 KB. Headlines use 88% width at weight 800.
- Body and interface: [Figtree](https://github.com/erikdkennedy/figtree), weights 400 to 800, 18 KB.

Hours and balances use tabular figures so they line up in timesheets.

## Motion

- **Hero.** A "Who's off this week" board shows the current week. Its leave bars grow in, then one sequence plays once: Jonah's vacation request slides up, a cursor moves to *Approve* and presses it, an *Approved* stamp lands, a new bar grows on Thursday and Friday, the vacation ring counts down from 12 to 10 and a notification drops in. A *Play again* button appears at the end. A clock chip counts up a live shift, and the board tilts gently towards the mouse.
- **How a request moves.** Four steps scroll past while a phone stays pinned beside them. The phone screen follows the step being read: the request form with two days picked, alerts arriving, the balance ring counting from 15 to 13, then a clock face showing Monday's clock-in.
- **Feature tiles.** Balance rings fill and count up, the month of dots pops in day by day, the teammate who would break the coverage rule shakes, the clock face shows the real time, the kiosk keypad taps a PIN in a loop, alerts stack up and fade, the role grid crosses out what each role can't do, and the CSV types itself out. Tiles lift on hover with a soft mint spotlight that follows the pointer.
- **Elsewhere on the site.** Headlines rise in word by word. A marquee of business types and a rail of reviews scroll slowly and pause on hover. The photos drift at different speeds as you scroll. Leaves fall behind the call-to-action band and the footer. Stats count up once. The monthly and yearly toggle flips every price on the page, the price calculator updates as you drag, review filters glide cards into their new places, and demo time slots pop in when you pick a day.
- **In the app.** The sidebar count and the bell badge pop in, and the bell wiggles now and then while something is unread. The request form counts working days, skips weekends and holidays, shows the balance after the request and warns about coverage as you type. Shift timers tick, the "working" status pulses, calendar days fade in, and meters fill. Toasts confirm each saved change and close themselves; errors shake once.
- **Kiosk.** Keys flash as they are tapped, the four dots fill, a wrong PIN shakes them, and the greeting pops in before the keypad resets for the next person.
- **Reduced motion.** When the system asks for reduced motion, none of this plays: every reveal, count and sequence is shown in its final state, the marquee and review rail become scrollable rows, and the floating shapes are hidden.

## Third-party assets

| Asset | Source | Licence |
|---|---|---|
| Bricolage Grotesque typeface | [ateliertriay/bricolage](https://github.com/ateliertriay/bricolage) | [SIL Open Font License 1.1](assets/Bricolage-OFL.txt) |
| Figtree typeface | [erikdkennedy/figtree](https://github.com/erikdkennedy/figtree) | [SIL Open Font License 1.1](assets/Figtree-OFL.txt) |
| Interface icons | [Lucide](https://lucide.dev) 1.92.0, stored as path data in `assets/icons.json` | [ISC](assets/Lucide-LICENSE.txt) |
| `assets/photos/cafe.webp` | [Baristas serve espresso and cappuccino at a busy cafe](https://commons.wikimedia.org/w/index.php?curid=188972155) by Shixart1985, Wikimedia Commons | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |
| `assets/photos/kitchen.webp` | [Staff in a kitchen restaurant, Goa](https://commons.wikimedia.org/w/index.php?curid=104742765) by Fredericknoronha, Wikimedia Commons | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |
| `assets/photos/salon.webp` | [Braider at a hair salon](https://commons.wikimedia.org/w/index.php?curid=63764800) by Adaku Nwakanma, Wikimedia Commons | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |
| `assets/photos/workshop.webp` | [Crafting precision in woodworking at a workshop with a bandsaw during daylight hours](https://commons.wikimedia.org/w/index.php?curid=196497984) by Shixart1985, Wikimedia Commons | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |

The photos were cropped to 4:3 and converted to WebP. The cropped kitchen and salon photos are shared under the same CC BY-SA 4.0 licence. The home page credits all four photos under the business cards.

## Facts used on the site

| Claim | Source |
|---|---|
| US private industry workers with paid vacation got an average of 10 days after 1 year, 15 after 5, 17 after 10 and 20 after 20 years (March 2017) | [BLS, The Economics Daily, 2018](https://www.bls.gov/opub/ted/2018/private-industry-workers-received-average-of-15-paid-vacation-days-after-5-years-of-service-in-2017.htm) |
| The FLSA doesn't require payment for time not worked, such as vacations and holidays; there's no federal paid sick leave requirement for most private employers | US Department of Labor pages on [vacation leave](https://www.dol.gov/general/topic/workhours/vacation_leave) and [sick leave](https://www.dol.gov/general/topic/workhours/sickleave) |
| The eleven federal holidays, and Saturday holidays observed on Friday and Sunday holidays on Monday | [5 U.S.C. 6103](https://www.law.cornell.edu/uscode/text/5/6103) and [OPM federal holidays](https://www.opm.gov/policy-data-oversight/pay-leave/federal-holidays/) |
| What attendance records to keep, any complete and accurate timekeeping method is acceptable, payroll records kept 3 years and time cards 2 years | [DOL Fact Sheet #21](https://www.dol.gov/agencies/whd/fact-sheets/21-flsa-recordkeeping) and [29 CFR Part 516](https://www.ecfr.gov/current/title-29/subtitle-B/chapter-V/subchapter-B/part-516) |

Federal holiday dates are worked out in code for any year, so the holidays guide and new workspaces never go out of date.

## Fictional content

The reviews and the people quoted in them, the crew in the hero animation, the sample workspace *Bramble & Bean Café* and its nine people are all invented. Sample email addresses end in `.invalid`, so nothing can be sent to them. None of this appears in structured data or the sitemap, and the reviews page and footer say the reviews and businesses are fictional.
