# Service coverage compared with the Open Cookie Database

Research for issue #29 (map #2, milestone 7: the AI skills *detect* and *align*).
Researched 2026-12-15. The platform is not named here on purpose. The catalogue itself is not reproduced: this file gives only counts, kinds and examples.

## Sources

- **Reference platform catalogue**: the "Add a service" picker of its privacy policy generator, read from a logged-in account (read-only, nothing added). It lists **2,917 services** under **50 purposes**. Each service sits under exactly one purpose and carries a name, a one-paragraph description and a TCF flag. The picker exposes no cookie names and no provider domains.
- **Open Cookie Database (OCD)**: `open-cookie-database.csv`, commit `ef51847` (2026-12-14). It has 2,302 cookie or storage-key rows across 363 `Platform` values (357 once names are normalised). Its categories are Functional 997, Marketing 871, Analytics 395, Security 24, Necessary 9 and Personalization 6.

## Method

OCD is keyed by `Platform` (a product or vendor), not by service, so the two are compared at that level. A catalogue service counts as **covered** when an OCD platform name appears as whole words in the service name, or when the service's own name begins the platform name. For example, *Google Analytics 4* matches *Google Analytics*, and *Plausible* matches *Plausible Analytics*. Three aliases are added by hand: Meta → Facebook, X → X and VWO → Visual Website Optimizer.

Coverage is therefore an **upper bound**. Of the 451 matches, only 145 match at name level. The other 306 match on the vendor only, for example *Google App Engine* → *Google* or *Salesforce Marketing Cloud Personalization* → *Salesforce*. In those cases OCD has some cookies for that vendor, not necessarily for that product. There is at least one outright false positive (a hosting brand containing the word "Blue"). Where a service sets no cookie at all, such as a mail API, a "match" just means OCD knows the vendor.

## Answer

Only **451 of 2,917 services (15%)** have a vendor or product in the OCD at all, and only **145 (5%)** match at product level. The rest, **2,466 services**, are gaps. They fall into four kinds:

| Kind | Services | Covered by OCD | Gaps | Of which TCF vendors |
|---|---:|---:|---:|---:|
| A. Browser-side trackers: advertising, remarketing, analytics, heat maps, A/B testing, tag managers, affiliate networks, ad servers | 1,899 | 230 | 1,669 | 957 of 1,041 |
| B. Embedded widgets and third-party UI: maps, video, fonts, chat, comments, social buttons, captchas, OAuth sign-in, CDNs, consent tools | 288 | 115 | 173 | 0 of 1 |
| C. Server-side processors: email/SMS, hosting, CRM, payments, monitoring, productivity, support desks, backups | 676 | 105 | 571 | 1 of 1 |
| D. Disclosures that are not third-party services: contact form, newsletter, phone contact, `localStorage`/`sessionStorage`, profiling, fingerprinting, children's data, data transfers | 54 | 1 | 53 | 0 |

**What this means for the Service catalog decision.** The OCD covers cookie *facts* for the big, common services: Google, Meta, Microsoft, LinkedIn, HubSpot, Hotjar, Matomo, YouTube, Vimeo, Stripe and PayPal. It does not cover the long tail:

- **Kind A is the real gap.** Most of it is the ad-tech long tail. 1,041 services are IAB TCF vendors, and 957 of them have no OCD entry. Well-known non-TCF trackers are also missing: KISSmetrics, FullStory, Mouseflow, Smartlook, PostHog, Pendo, Segment, Tealium, AdRoll, Quora pixel and CJ Affiliate. *detect* will meet services here whose cookies it cannot source from the OCD.
- **Kind B gaps matter for the banner.** Calendly, Gravatar, Font Awesome, Adobe Fonts, Mapbox, Tidio, Olark, Smartsupp, JivoChat, hCaptcha, Friendly Captcha, Akismet, jsDelivr, Fastly and Sign in with Apple are missing. These run in the page and may store data on the device, so a missing OCD entry leaves the cookie table incomplete.
- **Kind C gaps matter for the legal pages, not for cookies.** Brevo, AWeber, Campaign Monitor, Braintree, Klarna, Mollie, Apple Pay, Netlify, Heroku, DigitalOcean, Firebase, the OpenAI API and the Claude API usually set no cookie in the host's pages. For *align* they need a privacy-policy paragraph, not a cookie declaration. The OCD is the wrong source for them by design, so their facts (provider entity, place of processing, data categories) must come from provider docs or the model.
- **Kind D is policy text, not services.** It belongs to the host's legal pages, and no service catalogue covers it.

### Gaps by purpose (largest first)

Counts are "covered / total". Every purpose with no OCD match at all has fewer than 40 services.

| Purpose | Covered / total | Gap examples |
|---|---:|---|
| Advertising (1,043 TCF entries live here) | 139 / 1,644 | Criteo, the TCF long tail |
| Managing contacts and sending messages | 12 / 145 | Brevo, AWeber, Campaign Monitor, Constant Contact, push and SMS providers |
| Analytics | 44 / 128 | KISSmetrics, FullStory, Mouseflow, PostHog, Pendo, Clicky, Countly, Appsflyer |
| Hosting and backend infrastructure | 14 / 100 | DigitalOcean, Heroku, Netlify, Hetzner, OVHcloud, Firebase, OpenAI API |
| Platform services and hosting | 9 / 86 | site builders and managed platforms |
| User database management | 19 / 81 | CRMs beyond HubSpot, Salesforce and Zoho |
| Handling payments | 10 / 80 | Braintree, Klarna, Mollie, Apple Pay, Square, GoCardless, Paddle |
| Displaying content from external platforms | 21 / 69 | Calendly, Gravatar, Font Awesome, Adobe Fonts, Mapbox, SoundCloud |
| Commercial affiliation | 3 / 47 | CJ Affiliate, Impact, Rakuten, eBay Partner Network |
| Remarketing and behavioral targeting | 21 / 33 | AdRoll, Quora, OpenAI pixel |
| Interaction with live chat platforms | 14 / 31 | Tidio, Olark, Smartsupp, JivoChat, Pure Chat |
| Heat mapping and session recording | 8 / 14 | Smartlook, PostHog session replay, SessionCam, Decibel Insight |
| Tag management | 10 / 14 | Segment, Tealium, Adobe DTM, TagCommander |
| Spam and bots protection | 6 / 12 | hCaptcha, Friendly Captcha, Akismet |
| Traffic optimization and distribution | 11 / 23 | jsDelivr, unpkg, cdnjs, Fastly, Bunny CDN |

### The other direction

184 of the 357 OCD platforms match some catalogue service. Most of the other 173 are **first-party software**: frameworks (Laravel, Django, Rails/Devise, Next.js, CakePHP), CMSs and shops (WordPress plugins, Joomla, Magento, Shopify themes), consent tools (Cookiebot, OneTrust, Didomi, CookieYes), load balancers and WAFs (HAProxy, F5 BIG-IP, Imperva), plus spelling variants of matched platforms. The catalogue does not list these as services. For *detect* this OCD-only set is still useful: it names the host's own session, CSRF and framework cookies that belong under `necessary`.

## Caveats and open points

- The match is by name and errs toward over-counting (see Method). The gap counts are therefore a floor, and the coverage counts a ceiling.
- The A–D grouping is by purpose, not per service. A few purposes are mixed: some payment and support services ship a client-side widget, and some monitoring tools ship browser RUM.
- Not checked: whether the IAB Global Vendor List's per-vendor device-storage disclosures could fill the TCF gap, and under what terms. That would be a separate research question.
