# The reference compliance platform's structure and choices

Research for issue #30 (map #2, milestone 7). It fills the "Not visible publicly" gaps left by #21.
Researched 2026-12-15 from a logged-in account. Every action was read-only: forms were opened and closed without saving, and nothing was added, edited or scanned. The platform, its product names and the account's site are not named here. The JSON payloads quoted are the platform's internal app API, as observed in the browser.

## 1. Per-service record

There are two layers: a **catalogue service** (2,917 of them; see #29) and a **site service**, which is a catalogue service added to one site's policy.

**Catalogue service**, as shown in the "Add a service" picker: id, name, exactly one purpose, a short "when to add this" note, a TCF flag and a paid-plan flag. A tool in the platform's MCP connector also returns, per catalogue service, "the personal data it handles and where it's processed".

**Site service**, as returned by the generator's info endpoint and shown in its edit form:

| Field | Meaning |
|---|---|
| `reference_id` | the catalogue service it comes from; `reference_service_deleted` flags a catalogue entry that was retired |
| `name`, `custom`, `totally_custom` | catalogue text, catalogue text with edits, or a hand-written service |
| `purposes[]` | `{id, name, description}`: the purpose heading and its fixed explanatory paragraph, in the policy language |
| provider (legal entity), description | shown when the entry is expanded, e.g. "Google Ireland Limited" |
| personal data types | controlled vocabulary, e.g. *Usage data*, *Trackers* |
| sensitive personal data | separate multi-select, used only in US-state disclosures |
| place of processing | multi-select of regions |
| `third_party_service` | "third-party service" or "service provider/processor or contractor" |
| `provided_by_this_application` | the owner runs it or a third party does |
| `in_pp`, `in_cp` | show the entry on the privacy policy, on the cookie policy, or on both |
| `purpose_stack_id_override` | the banner category: **Auto** (the catalogue default) or a forced Necessary 1 / Functionality 2 / Experience 3 / Measurement 4 / Marketing 5 |
| `cookie_lifetime` + `show_reference_lifetimes` | storage duration: **Auto** (from the catalogue), **Custom** or **Do not specify**. Custom is either one maximum across all the service's trackers or one value per tracker. Each value is a number with a unit (seconds to years), **session duration** or **indefinite** |
| `uses_ai`, `ai_interaction_subtype` | "AI-powered service" with subtypes: chatbot or virtual assistant, AI-generated content, emotion recognition, deepfake or synthetic media, other |
| `ccpa_*`, `vcdpa_*`, `cpa_*`, `ctdpa_*`, `ucpa_*`, `other_us_laws_*` | per US state law: whether the service counts as a "sale", as "sharing" or as "targeted advertising" |
| translations | optional per-language text for custom services |
| `filled_with_default_data` | the entry still holds the catalogue defaults |

## 2. Purposes and banner categories

- The custom-service form lists **61 purposes** (ids 5–74), plus 0 = "No specific purpose". 49 of them hold catalogue services. The catalogue's 50th group, *Further information about Personal Data*, is a policy section, not a purpose you can pick. The other 12 purposes are available only for hand-written services: *Communication*, *Handling compliance*, *Handling finance and accounting*, *Human resources*, *Information collection*, *Internal processing tools*, *Location processing*, *Offline processing*, *Operations*, *Product development*, *Productivity* and *Provision of the Service*.
- **The banner category is assigned per service, not per purpose.** The edit form says: "Each service … is assigned by default to one of the 5 available categories … Here, you can choose to change the default purpose categorization for the specific service." The account's published cookie policy confirms it. Two services from different purposes (reCAPTCHA under *Spam and bots protection*, a security plugin) sit under *Necessary*. Two services under *Displaying content from external platforms* (two web-font services) sit under *Experience*. No purpose-to-category table exists. The catalogue default per service is not shown in the UI.
- The cookie policy lists only services that use trackers. Services with no trackers (hosting, backup, a contact form) appear in the privacy policy only. Under each category, the cookie policy separates **trackers managed by the owner** (first-party `localStorage`/`sessionStorage`) from **trackers managed by third parties**, and lists the durations of the first-party trackers the scanner found.

## 3. Scanner

The scan record (`/json_api/scans`) is asynchronous. It is `status: completed` when done, and it runs automatically (`automatic_scan: true`, with a paid daily-scan add-on). Its output:

- `perfect_matches[]` and `other_matches[]`, which the UI labels "Suggestions". Each entry holds `{id, name, scripts[] (the evidence: script URLs found), details (e.g. the URL of the page with a contact form), before_consent, pp_mention, cp_mention, is_mentioned}`.
  - `before_consent`: the service loads before any consent is given.
  - `pp_mention`/`cp_mention`/`is_mentioned`: whether the site's policies already declare the service. This is the drift check that drives "something should be added" emails.
- `services_ignored[]` is persisted on the policy, so dismissed findings do not come back.
- **Site-level checks:** the privacy, cookie, terms and imprint pages detected and installed (`detected_pp`, `detected_cp`, `detected_tc`, `detected_impressum`, `*_installed`), whether the banner has a reject button (`cookie_notice_reject`), whether its boxes come pre-ticked (`cookie_notice_preflagged`), whether a competitor CMP is present, whether a TCF preferences link is missing, and stack hints (`is_wordpress`, `is_shopify`, `is_gtm`). It also runs axe accessibility checks.
- **Matching rules.** Matching is by evidence on the rendered page: script URLs, forms and the platform's stack. In the observed scan, generic CMS scripts produced a *suggestion* for the CMS itself, and a form produced *Contact form* with the page URL. The signatures and confidence thresholds are not exposed.

## 4. How adding a service propagates

"All changes are saved in real time." One site service feeds three outputs:

1. the privacy policy section under its purpose heading;
2. the cookie policy, if the service uses trackers, placed under its banner category;
3. the banner's category list, which reads the cookie policy.

Documents are hosted, so embeds update immediately. Retired catalogue entries are flagged on the sites that use them (`reference_service_deleted`).

## 5. MCP connector

It is a remote MCP server with OAuth and **28 tools** in 7 groups. Destructive tools ask for confirmation first.

- **Sites:** `list_sites`, `get_site`, `create_site` (business type, country, where users are), `update_site` (saving owner info finalises draft documents, irreversibly), `delete_site`, `get_pricing_package`.
- **Account:** `get_user`.
- **Scans:** `start_scan` (background, 1–2 minutes), `get_scan` (trackers, services, documents detected and installed).
- **Privacy and cookie policy** (one per site): `create_`/`get_`/`update_`/`delete_privacy_cookie_policy`. Update changes display settings only; the legal content comes from the site setup and its services.
- **Cookie banner:** `create_`/`get_`/`update_`/`delete_cookie_solution`.
- **Terms:** `create_`/`get_`/`update_`/`delete_terms_conditions`.
- **Services:** `list_pcp_services` (catalogue search by name), `get_pcp_service`, `list_site_pcp_services`, `create_site_pcp_service` (needs an active policy), `get_site_pcp_service`, `update_site_pcp_service` (data types and processing places only), `delete_site_pcp_service`.

The documented end-to-end flow is: register the site → confirm the owner → scan → generate the policy → add the services found → create the banner.

## 6. Banner configuration options (for comparison)

First-layer content toggles:

- explicit Accept/Customize buttons and an explicit Reject button;
- a "continue without accepting" exit;
- list the tracking purposes in the notice;
- mention the right to withdraw consent, and how to withdraw it;
- name the controller;
- mention third-party cookies;
- show **the total number of third-party providers**;
- granular control by category, for all users or EU users only.

Also offered:

- scope by country;
- consent signals: IAB TCF with purpose and legal-basis restrictions, Google Consent Mode, Google Additional Consent, Amazon consent signal, passing ad-click IDs through URLs, ad-data redaction;
- multi-device consent notice;
- banner formats and positions with an optional overlay;
- logo;
- a floating "privacy widget" trigger in eight anchor positions (icon, label or both), which reopens the preferences;
- custom HTML/CSS and z-index.

## 7. Checklist: what the map's decisions so far lack

Each item names the decision it touches. "Gap" means nothing on the map covers it. "Check" means a decision covers the area, but this detail may not be explicit.

1. **Gap: Google Consent Mode.** The platform treats it as a first-class consent signal. Hosts running Google Analytics or Ads in the EEA rely on it. No decision maps `consent.categories` to Consent Mode states or emits `gtag('consent', …)`.
2. **Check, [Cookie declaration shape](https://github.com/SimoneCerruti/laravel-consent/issues/19): session vs indefinite.** `duration` is "minutes or null". The platform distinguishes *session*, *indefinite* and *not specified*. `null` cannot say which, and `localStorage` is typically indefinite.
3. **Gap: an inventory of Services in the host.** The platform keeps a per-site list of services, including ones with no trackers that appear only in the privacy policy (hosting, mail, payments). Here, `consent.cookies` holds only trackers. Nothing on the map says where *align* records server-side Services, or the data each processes, its place of processing, provider role and purpose, so that legal pages can be generated and diffed.
4. **Gap: a persistent "ignored" list for *detect*.** The platform persists dismissed findings so they never come back. No decision says where *detect* stores dismissals.
5. **Gap: a "loads before consent" safeguard in *detect*.** The scanner flags each service with `before_consent`. *detect* should flag third-party scripts that are not wrapped in `<x-consent::script>`. In a codebase this is checkable statically.
6. **Gap: a drift check.** `pp_mention`/`cp_mention` compare what is detected with what is declared. *detect*/*align* should report both directions: detected but undeclared, and declared but no longer detected. The second is the scanner's documented "leftovers" problem.
7. **Gap: first-party storage keys.** The cookie policy lists the site's own `localStorage`/`sessionStorage` keys with durations. *detect* should find `localStorage.setItem`/cookie writes in the host's own JS and in its npm dependencies.
8. **Gap: per-service category, not per purpose.** The [Service catalog](https://github.com/SimoneCerruti/laravel-consent/issues/23) decision maps categories at runtime. It should map each **Service**, not each purpose: reCAPTCHA (Necessary) and YouTube (Experience) share no purpose logic. The owner can override the result, as the platform allows.
9. **Check, [Banner UX and accessibility](https://github.com/SimoneCerruti/laravel-consent/issues/12) and [Banner theming and copy from config](https://github.com/SimoneCerruti/laravel-consent/issues/28): first-layer copy.** The platform's checklist for the first layer covers the purposes listed, the right to withdraw and how, the controller's name, a mention of third-party cookies and the count of third-party providers. The default `lang/` strings should be checked against it, and *align* could fill in the provider count.
10. **Check: a floating reopen trigger.** The map has a settings link. The platform also offers an anchored floating button. A settings link alone relies on the host placing it.
11. **Gap: AI-powered services in legal pages.** The platform marks services as AI-powered by subtype (chatbot, generated content, emotion recognition, deepfake), which feeds AI-Act-style transparency text. The catalogue lists LLM APIs under hosting. *align* has no rule for this.
12. **Gap: provider role.** The platform separates "third-party service" from "processor/contractor", and "this application" from "a third party". The cookie declaration's `provider: null` covers only the second distinction.
13. **Check: site-level checks.** The scanner verifies that privacy, cookie and terms pages and an imprint exist and are linked, that a reject button is present and that nothing is pre-ticked. The package guarantees the last two by design. The first is a natural *align* or legal-pages check.
14. **Deliberately not covered** (candidates for Out of scope rather than gaps): US state-law flags (sale, sharing, targeted advertising, sensitive data), IAB TCF and Google Additional Consent, Amazon consent signal, geolocation-scoped banners, multi-device notice, ad-click ID passthrough, accessibility scanning, and plan limits.
