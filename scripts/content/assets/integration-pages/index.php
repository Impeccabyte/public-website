<?php

/**
 * @file
 * One line per integration, used on the Integrations page and in the "More
 * integrations" cards. Slug => [name, icon, line, logo media name].
 *
 * A slug of NULL is an integration without a page yet.
 */

return [
  'delivery' => [
    'doordash' => ['DoorDash', 'truck', 'Orders and your menu, in step with your Clover.', 'Integration logo: DoorDash'],
    'uber-eats' => ['Uber Eats', 'truck', 'Run your Uber Eats menu and hours from Clover.', 'Integration logo: Uber Eats'],
    'grubhub' => ['Grubhub', 'truck', 'Delivery orders on your POS, without another tablet.', 'Integration logo: Grubhub'],
  ],
  'stores' => [
    'shopify' => ['Shopify', 'store', 'Use your own merchant account through a checkout partner.', 'Integration logo: Shopify'],
    'woocommerce' => ['WooCommerce', 'store', 'Compare gateways, including which ones take subscriptions.', 'Integration logo: WooCommerce'],
    'bigcommerce' => ['BigCommerce', 'store', 'Know the outside-provider fee before you switch.', 'Integration logo: BigCommerce'],
    'magento' => ['Magento', 'store', 'Payment extensions for Magento and Adobe Commerce.', 'Integration logo: Magento'],
    'wordpress' => ['WordPress', 'globe', 'Take a payment with a link or a form, no store needed.', 'Partner logo: WordPress'],
  ],
  'billing' => [
    'quickbooks' => ['QuickBooks', 'file-text', 'Six ways to get card payments into your books.', 'Integration logo: QuickBooks'],
    'xero' => ['Xero', 'file-text', "What syncs with Xero, and what you'll do by hand.", 'Integration logo: Xero'],
    'biller-genie' => ['Biller Genie', 'mail', 'Sends invoices, follows up and marks them paid.', 'Partner logo: Biller Genie'],
    'chargezoom' => ['Chargezoom', 'mail', 'Pay links and follow-up for a stack of open invoices.', 'Partner logo: Chargezoom'],
    'authvia' => ['Authvia', 'message-circle', 'Payment requests by text, with no app or login.', 'Partner logo: Authvia'],
  ],
  'gateways' => [
    'authorize-net' => ['Authorize.Net', 'globe', 'Often stays put when you change processors.', 'Partner logo: Authorize.Net'],
    'nmi' => ['NMI', 'globe', 'Start simple and add fraud tools, ACH or readers.', 'Partner logo: NMI'],
    'accept-blue' => ['accept.blue', 'globe', 'Level 3 data and plugins for business sellers.', 'Gateway logo: accept.blue'],
    'paytrace' => ['PayTrace', 'globe', 'Made for companies that invoice other companies.', 'Partner logo: PayTrace'],
    'ipospays' => ['iPOSPays', 'globe', 'The online side of your Dejavoo terminal.', 'Partner logo: iPOSPays'],
    'slim-cd' => ['Slim CD', 'globe', 'Hosted payment pages and chip card terminals. Ask us how it fits.', 'Partner logo: Slim CD'],
  ],
  'pos' => [
    'clover' => ['Clover', 'store', 'Register, card reader and apps in one system.', 'Partner logo: Clover'],
    'swipesimple' => ['SwipeSimple', 'smartphone', 'Cards, invoices and links from your phone.', 'Partner logo: SwipeSimple'],
    'korona-pos' => ['KORONA POS', 'store', "Store software that lets you pick your processor. We'll check yours.", 'Partner logo: KORONA POS'],
  ],
];
