# Integration page copy

Copy for the pages under `/integrations`, built by `98-integration-pages.php`. `index.php` holds the one-line summaries used on the Integrations page and in each page's "Where to go next" cards.

All sources were checked on 2026-12-26. "Maverick" means `docs/maverick-offerings.md`.

| Page | Sources |
|---|---|
| DoorDash | DoorDash's merchant help article on Clover; Maverick |
| Uber Eats, Grubhub | Search summaries of the Clover and Grubhub help pages (the pages themselves refused an automated visit); Maverick |
| Shopify | OpenPath's Shopify page and App Store listing; Maverick. Shopify's own fee page could not be opened, so no rate is given |
| WooCommerce | WordPress.org pages for the iPOSPays, Valor Pay and NMI plugins; WooCommerce pages for Authorize.Net and PayTrace |
| BigCommerce | BigCommerce's embedded payment provider page; Maverick |
| Magento | Adobe Commerce payment documentation; accept.blue's integrations page; Maverick |
| WordPress | accept.blue's integrations page; form plugin add-on listings |
| QuickBooks | Biller Genie, Valor and SwipeSimple pages; Maverick |
| Xero | Biller Genie's help article on Xero and its Xero App Store listing |
| Biller Genie, Chargezoom, Authvia | Each company's website; Maverick |
| Authorize.Net | Authorize.Net's website; WooCommerce's Authorize.Net documentation |
| NMI | The WooCommerce plugin's page; Maverick |
| accept.blue, PayTrace | Each company's website; Maverick |
| iPOSPays, Clover, SwipeSimple | Maverick; SwipeSimple's website; the iPOSPays plugin page |

## Rules for this copy

- No prices, and no other company's setup times. Fees are described, not quoted.
- Never promise a connection for every business.
- Plain-text brand names and no logos. Don't suggest a partnership or an endorsement.
- Each page needs something only that page says. If there isn't enough verified material, don't publish the page.

## Changing a page

The script leaves a page that already exists alone, so editing these files does not change a live page. Edit the page in the admin, or add a small script that replaces the old wording, like the other `98-` scripts.
