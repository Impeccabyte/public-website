# Keyword research: Austin and nearby suburbs

Researched on 2026-11-23, as the follow-up to `seo-research.md`.

## How it was done, and its limits

- **What people type:** Google's public autocomplete, queried for 219 seed searches: card processing, merchant services, POS, card readers, dual pricing, surcharging, brands and devices. Each was paired with Austin, Austin TX, near me, Texas, Round Rock, Cedar Park, Georgetown and San Marcos, plus question and comparison phrasings. Autocomplete shows that people search a phrase, not how often.
- **Who ranks:** Bing's top organic results for ten main searches. Google answered with a CAPTCHA ("unusual traffic") and was not used. Bing is not Google, but it shows which kinds of sites own a search.
- **Not available:** search volumes, keyword difficulty and Google's local pack. Volumes need Google Keyword Planner (free with a Google Ads account) or a paid tool such as Semrush or Ahrefs. Treat every priority below as a judgment, to be checked against volumes and then against Search Console once the site has a few weeks of data.

## What people search

**City-level demand is thin; "near me" carries local intent.** "credit card processing austin tx" is a real phrase. Austin and suburb versions of most other terms return no payment suggestions at all; "card reader austin" mostly returns tarot readers. Searchers type "near me" (credit card processing near me, pos systems near me, clover pos systems near me, credit card machine near me) and let Google supply the location. That points to a strong Business Profile and few, well-chosen suburb pages.

**Business-type searches are the strongest buying signal.**
- POS: pos system for small business, restaurants, retail, food truck, bars, liquor store and nail salon.
- Processing: best credit card processing for small business, nonprofits, restaurants, medical office, dental office and contractors.
- Hardware: credit card machine for small business; mobile card reader for small business.

**Cost questions:**
- how much is a pos system for a small business, for a restaurant, per month
- how much is a clover pos system, and a toast pos system
- how much are credit card processing fees
- what is the going rate for credit card processing
- how to reduce credit card processing fees
- why are credit card processing fees so high

**Pricing models:**
- what is interchange plus pricing
- what is a good interchange plus rate
- interchange plus vs flat rate
- dual pricing vs cash discount
- dual pricing signage
- cash discount program legal
- cash discount program vs surcharge

**Texas compliance:**
- is dual pricing legal in texas
- is credit card surcharging legal in texas
- are debit card surcharges legal in texas
- can you surcharge in texas

**Switching and comparing:**
- clover vs square (and for small business, and fees)
- toast vs square vs clover
- switching from square to clover
- square alternatives for small business

**Brands and devices:**
- clover pos pricing, fees, reviews
- clover flex 4, clover flex price
- clover mini 3, clover mini price
- clover station duo price
- dejavoo p8, dejavoo qd4, dejavoo z8
- pax a920 pro price

These match the hardware catalog's device pages.

**New business owners:**
- how to start a business in austin texas
- food truck permit austin
- mobile food vendor permit austin
- austin public health food truck permit
- sales tax permit texas: how much, how long, do you need one
- business license austin tx

**Noise to avoid:** "merchant account" also brings up business banking (business bank account near me), which is out of scope for this site. "card reader" brings up tarot and SD cards. "surcharge" brings up ATM fees.

## Who ranks (Bing, 2026-11-23)

| Search | Top results | What it means |
|---|---|---|
| credit card processing austin tx | BBB, small local agents (authorizedccs, paymentusa, quadrapay, celermerchants, cyogate), Yelp | Winnable. Directory listings and small agents, no national brands. |
| merchant services austin | Small agents (valuedmerchants, authorizedccs, merchantheroservices, capitalmerchantservicestx), YellowPages, BBB | Winnable, and the same pattern. |
| credit card processing round rock tx | BBB, YellowPages, quadrapay, lonestarpayment, Round Rock Chamber | Chamber and directory listings rank directly. Join the Round Rock Chamber. |
| pos system austin | Local POS resellers and installers, chamberofcommerce.com | Winnable with a strong in-person page. |
| is surcharging legal in texas | Payment companies (nickel, merchantcostconsulting, celermerchants), Texas State Law Library, Star-Telegram | Winnable with a careful, sourced page. |
| dual pricing vs cash discount | Small payment companies (sleftpayments, spoton, merchantsbancard) | Winnable. Ties straight to the Dual Pricing page. |
| clover vs square | NerdWallet, Square, business.com, FitSmallBusiness | Not worth chasing head-on. |
| best pos system for food truck | Review sites (Software Advice, Expert Market) and POS vendors | Hard nationally. Win the local "near me" version through the Business Profile and the Food Trucks page. |
| how much is a pos system for a restaurant | POS vendors, Toast, review sites | Hard nationally. Answer it on the Restaurants page for local visitors. |
| food truck permit austin | austintexas.gov, Texas DSHS, permit services | Government owns it. Link to the official pages from a short "opening a food truck" checklist on the Food Trucks page; don't compete with them. |

## The biggest gap: page titles

The browser-tab titles carry no search terms. Examples: "Pricing | Impeccabyte", "Restaurants & Bars | Impeccabyte", "In Person | Impeccabyte", "Clover Flex | Impeccabyte". The H1s are creative headlines, such as "Faster tables, cleaner tips, smaller fees." Keep the headlines, and give each key page its own search title. Titles are in sentence case, and formal names stay as they are.

| Page | Main searches | Proposed title |
|---|---|---|
| Home | credit card processing austin tx, merchant services austin | Credit card processing and POS in Austin, TX \| Impeccabyte |
| Pricing | credit card processing fees, going rate, flat rate vs interchange plus | Credit card processing rates and fees \| Impeccabyte |
| In Person | pos system austin, credit card machine for small business | Card terminals and POS systems in Austin \| Impeccabyte |
| Dual Pricing | dual pricing vs cash discount, is dual pricing legal in texas | Dual pricing and cash discount in Texas \| Impeccabyte |
| Interchange Plus | what is interchange plus pricing, good interchange plus rate | Interchange plus pricing, explained \| Impeccabyte |
| On the Go | mobile card reader for small business, tap to pay on iphone for business | Mobile card readers and tap to pay \| Impeccabyte |
| Restaurants & Bars | pos system for restaurant, credit card processing for restaurants | Restaurant POS and card processing in Austin \| Impeccabyte |
| Food Trucks | pos system for food truck | Food truck POS and card readers in Austin \| Impeccabyte |
| Retail | retail pos system for small business | Retail POS and card processing in Austin \| Impeccabyte |
| Nonprofits | credit card processing for nonprofits | Card processing for nonprofits in Austin \| Impeccabyte |
| Healthcare & Dental | credit card processing for medical or dental office | Card processing for medical and dental offices \| Impeccabyte |
| Hardware | credit card machines, pos hardware | Credit card machines and POS hardware \| Impeccabyte |
| Device pages | [device] price, [device] specs | [Device]: price, specs and setup \| Impeccabyte |

The other industry and solution pages follow the same pattern.

**Applied 2026-11-23.** Each page has a "Search title" field, editable in the page's admin form (`scripts/content/98-search-titles.php` set the first ones). Device pages use the pattern "[Device]: price, specs and setup | Impeccabyte", and the hardware catalog uses "Credit card machines and POS hardware | Impeccabyte". Headlines are unchanged, and social sharing titles still use the page title.

### Integration pages (2026-12-26)

Each page under `/integrations` answers one search, and links to its closest neighbours, one industry or pricing page and the Integrations page. Titles name the integration first. None uses "Austin" just to add it: these searches aren't local, and repeating the city on every page would look like doorway pages. There are no search volumes behind this table yet.

| Page | The search it answers |
|---|---|
| Integrations | payment integrations, pos integrations |
| DoorDash, Uber Eats, Grubhub | [app] clover integration, connect [app] to clover |
| Shopify | use own merchant account with shopify, shopify third party payment provider |
| WooCommerce | woocommerce payment gateway, woocommerce subscriptions gateway |
| BigCommerce | bigcommerce payment gateway, open payment provider fee |
| Magento | magento payment extension, adobe commerce payment gateway |
| WordPress | take payments on wordpress without woocommerce |
| QuickBooks, Xero | [software] payment integration, credit card payments into [software] |
| Biller Genie, Chargezoom, Authvia | [brand], [brand] quickbooks, text to pay |
| Authorize.Net, NMI, accept.blue, PayTrace, iPOSPays | [gateway] payment gateway, change processor and keep [gateway] |
| Clover, SwipeSimple | clover pos plans, clover apps, swipesimple app |

Pages carry BreadcrumbList and FAQPage markup. They don't mark other companies' products up as our own.

## New content worth writing (in order)

1. **Texas surcharging and dual pricing rules.** A sourced section or FAQ on the Dual Pricing page. It answers "is surcharging legal in texas", "are debit card surcharges legal in texas" and "dual pricing vs cash discount". Small competitors and a state library page rank today. Keep the existing "not legal advice" line and cite Texas sources.
2. **Processing fees, in plain English.** Pricing FAQs for "what is the going rate for credit card processing", "why are credit card processing fees so high" and "how to reduce credit card processing fees", leading to the free statement review.
3. **Switching from Square.** A page for merchants outgrowing a flat rate: when it pays to switch, what moves over, and how dual pricing or interchange plus compares. It catches "square alternatives" and "switching from square to clover" with a local angle.
4. **Device price and spec answers.** The device pages already show prices and specs. With better titles, they can catch "clover flex price" and "pax a920 pro price" searches from local buyers.
5. **Opening a business in Austin.** A short checklist that links to the official city and state pages: sales tax permit, food truck and mobile food vendor permits, and business license. It ends at "your first merchant account". Keep it tied to payments, because AI Overviews will answer the general how-to.
6. **Suburb pages, only with local substance.** Autocomplete shows almost no suburb-level demand. Start with Round Rock, and Cedar Park or Georgetown, only once there are real local merchants to talk about. Skip the rest.

## Local listings that rank on their own

BBB, Yelp, YellowPages, chamberofcommerce.com and the Round Rock Chamber all appear in the top results for local payment searches. Listings there do double duty: they rank themselves and point to the site. Use the same name, website and service area everywhere. No street address can be shown, since the Houston mailbox is mail only.

## Next steps

1. Get search volumes from Google Keyword Planner for the phrases above, set to Austin and the suburbs, and re-rank this list.
2. ~~Apply the search titles~~ (done 2026-11-23).
3. Set up Search Console, then review real queries by page every month and adjust.
