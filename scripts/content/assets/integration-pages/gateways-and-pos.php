<?php

/**
 * @file
 * Page copy for gateways, POS systems and payment apps. Loaded by
 * 98-integration-pages.php; see the README here for the sources.
 */

return [

  'authorize-net' => [
    'name' => 'Authorize.Net',
    'icon' => 'globe',
    'search_title' => 'Authorize.Net gateway setup and support | Impeccabyte',
    'meta' => 'Keep or add Authorize.Net with a new merchant account. What the gateway does, what to turn on, and how to switch processors without a new cart.',
    'eyebrow' => 'Gateways',
    'heading' => 'Keep Authorize.Net. Change what is behind it.',
    'accent' => 'behind',
    'intro' => "Authorize.Net is the gateway: it passes card details from your website or office to the processor. The merchant account behind it is a separate thing. That means you can often change processors and leave your website alone.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'What it covers',
        'heading' => 'More than a checkout button',
        'items' => [
          $card('monitor', 'Virtual Terminal', 'Key in phone and mail orders from any computer.'),
          $card('file-text', 'Invoices', 'Email an invoice and get paid online.'),
          $card('repeat', 'Recurring payments', 'Charge a subscription or installment plan on a schedule.'),
          $card('shield-check', 'Fraud filters', 'Set rules for orders that look off, such as many small charges in a row.'),
          $card('credit-card', 'Account Updater', 'Refresh saved cards when the bank replaces them, so fewer renewals fail.'),
          $card('landmark', 'eCheck', 'Take bank payments as well as cards.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Turn on the right parts',
        'heading' => 'Features people forget to enable',
        'columns' => ['What you need', 'Why it matters'],
        'items' => [
          $row('Saving cards in WooCommerce', 'Customer Information Manager', 'Without it, subscriptions and saved cards do not work in the WooCommerce extension.'),
          $row('Taking bank payments', 'eCheck, which needs its own approval', 'It is not switched on with card payments.'),
          $row('Keeping saved cards current', 'Account Updater', 'Expired and replaced cards are a common reason renewals fail.'),
          $row('Testing safely', 'A sandbox account', 'It is separate from your live account, with its own login.'),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'Switching processors',
        'heading' => 'Move the account, keep the website',
        'items' => [
          $step('We check your setup', 'Which features you use, where your saved cards are and who provides your gateway today.'),
          $step('We link the new account', 'Sometimes your gateway login stays the same. Sometimes a new one is needed, and then your developer updates the keys.'),
          $step('We test a sale and a refund', 'Then you go live. Keep the old account open until its last batches and refunds have cleared.'),
        ],
      ]],
      $faqs('Authorize.Net questions', [
        ['Do I have to change gateways to work with you?', "Often you don't. Authorize.Net connects to the processing networks we use. We check your account before you decide."],
        ['Which website platforms work with it?', 'Many do, including <a href="/integrations/woocommerce">WooCommerce</a> and the form plugins for <a href="/integrations/wordpress">WordPress</a>. For <a href="/integrations/shopify">Shopify</a> it runs through a checkout partner.'],
        ['Is the gateway fee separate?', "Yes, a gateway usually has its own fee next to your processing. We show both in your quote."],
        ['Can I use it in person?', 'It supports some card readers and mobile payments. For a busy counter, a <a href="/hardware">terminal</a> is usually quicker.'],
      ]),
    ],
    'related' => ['nmi', 'accept-blue', 'woocommerce'],
    'industry' => ['globe', 'Online payments', '/solutions/online'],
    'cta' => ['Already on Authorize.Net?', 'Already', "Send us a statement and we'll see what changes and what stays."],
  ],

  'nmi' => [
    'name' => 'NMI',
    'icon' => 'globe',
    'search_title' => 'NMI payment gateway for merchants | Impeccabyte',
    'meta' => 'NMI is a flexible gateway for online, recurring and in-person payments. See its main add-ons and when it beats a simpler option.',
    'eyebrow' => 'Gateways',
    'heading' => 'A gateway with room to grow.',
    'accent' => 'grow',
    'intro' => "NMI starts as a plain online gateway and adds parts as you need them: bank payments, fraud tools, extra card checks, card readers. It's a good fit when you expect your setup to change and don't want to start over when it does.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'Add as you go',
        'heading' => 'Pieces you can turn on',
        'intro' => 'Each add-on has its own cost, so begin with what you need now.',
        'items' => [
          $card('landmark', 'eCheck', 'Bank payments for rent, tuition, dues and other large bills.'),
          $card('shield-check', 'Fraud protection', 'Rules that block or flag orders before they turn into chargebacks.'),
          $card('lock', '3-D Secure', "Asks the shopper's bank to confirm who they are. It's useful on large online orders."),
          $card('nfc', 'Encrypted card readers', 'Bring in-person sales into the same gateway as your online ones.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'On WooCommerce',
        'heading' => 'Free or paid NMI plugin?',
        'columns' => ['Free version', 'Top paid version'],
        'items' => [
          $row('One-time card payments', 'Yes', 'Yes'),
          $row('Refunds from WordPress', 'Yes', 'Yes'),
          $row('Card details stay off your server', "Yes, with NMI's hosted fields turned on", 'Yes'),
          $row('Subscriptions and saved cards', 'No', 'Yes'),
          $row('Bank payments and 3-D Secure', 'No', 'Yes'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'Know who supports the plugin',
        'text' => ib_html("<p>This WooCommerce plugin comes from an independent developer, not from NMI. That's common and works fine. It just means plugin problems go to one company and gateway problems to another.</p>"),
      ]],
      $faqs('NMI questions', [
        ['How do I know if I already use NMI?', "Many payment companies resell it under their own name, so your login page may show a different logo. Send us a screenshot of your gateway and we'll take a look."],
        ['Can I keep my NMI account if I change processors?', "Sometimes. It depends on who issued it. If it came with your current processor, you may need a new one, and we'd ask about moving your saved cards."],
        ['NMI or Authorize.Net?', 'If your cart has a good plugin for one of them, start there. NMI tends to suit businesses that expect to add pieces over time. <a href="/integrations/authorize-net">Authorize.Net</a> is well established and has plugins for many website platforms.'],
        ['Does 3-D Secure stop chargebacks?', 'It can help with some fraud claims, not with complaints about the product or delivery. See <a href="/solutions/chargeback-protection">chargeback protection</a>.'],
      ]),
    ],
    'related' => ['authorize-net', 'accept-blue', 'woocommerce'],
    'industry' => ['shield-check', 'Specialty Industries', '/industries/specialty'],
    'cta' => ['Plan for the business you are building.', 'building', "Tell us what you sell now and what's next. We'll map the gateway to it."],
  ],

  'accept-blue' => [
    'name' => 'accept.blue',
    'icon' => 'globe',
    'search_title' => 'accept.blue gateway for B2B payments | Impeccabyte',
    'meta' => 'accept.blue is a gateway with Level 2 and Level 3 data, invoicing and plugins for WooCommerce, Magento, NetSuite and Salesforce. Who it fits.',
    'eyebrow' => 'Gateways',
    'heading' => 'A gateway for businesses that sell to businesses.',
    'accent' => 'to',
    'intro' => 'When customers pay with company cards, the details you send with each sale can change what it costs you. accept.blue fills in much of that detail for you, and it plugs into the systems that larger sellers tend to run.',
    'link2' => ['/solutions/interchange-plus', 'See interchange plus'],
    'sections' => [
      ['callout', [
        'callout_variant' => 'brand',
        'title' => 'What Level 2 and Level 3 mean',
        'text' => ib_html('<p>They are extra lines of information sent with a card sale: tax, a customer code, item details. On some business and government cards, sending them earns a lower interchange rate. You only see that saving on pricing that passes interchange through, such as <a href="/solutions/interchange-plus">interchange plus</a>.</p>'),
      ]],
      ['feature_grid', [
        'eyebrow' => 'Plugins',
        'heading' => 'Where it connects',
        'items' => [
          $card('store', 'Online stores', 'Its own plugins for WooCommerce and Magento, with shoppers staying in your checkout.', '/integrations/magento', 'See Magento'),
          $card('briefcase', 'NetSuite and other ERPs', 'The NetSuite plugin sends Level 2 and Level 3 details straight from the order.'),
          $card('users', 'Salesforce', 'Take a payment from the customer record your sales team already has open.'),
          $card('gift', 'Donation and form plugins', 'Works with GiveWP and Gravity Forms on WordPress.', '/integrations/wordpress', 'See WordPress'),
          $card('file-text', 'QuickBooks', 'Connects through partners such as Biller Genie.', '/integrations/quickbooks', 'See QuickBooks'),
          $card('receipt', 'Built-in invoicing', 'Send an invoice by email or text and let customers pay with a card or wallet.'),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'Is it worth it?',
        'heading' => 'How to tell if the extra data pays off',
        'items' => [
          $step('Look at who pays you', 'You need a real share of business, purchasing or government cards. Consumer cards gain nothing.'),
          $step('Look at your pricing', 'On a flat rate, any interchange saving stays with the processor.'),
          $step('Let us check a statement', "We look at how your business card sales are priced now and tell you whether there's anything to gain."),
        ],
      ]],
      $faqs('accept.blue questions', [
        ['Do I have to type the Level 3 details myself?', 'Mostly not. The gateway and its plugins fill in much of it from the order. Some fields depend on how clean your item list is.'],
        ['Can it take bank payments?', 'Yes. It supports ACH alongside cards, with its own approval.'],
        ['Can I save customer cards?', "Yes, in a secure vault, and you can bill them again on a schedule. Get each customer's written permission first."],
        ['How is it different from PayTrace?', 'They serve similar businesses. accept.blue has a longer list of cart plugins, and <a href="/integrations/paytrace">PayTrace</a> leans toward accounts receivable. Your software usually decides it.'],
      ]),
    ],
    'related' => ['paytrace', 'magento', 'nmi'],
    'industry' => ['chart-line', 'Interchange Plus', '/solutions/interchange-plus'],
    'cta' => ['Find out if Level 3 would help you.', 'help', "Send us a recent statement and we'll check your business card sales."],
  ],

  'paytrace' => [
    'name' => 'PayTrace',
    'icon' => 'globe',
    'search_title' => 'PayTrace gateway for B2B companies | Impeccabyte',
    'meta' => 'PayTrace is a gateway for companies that invoice other companies. What it does well, and the WooCommerce catch to know before you pick it.',
    'eyebrow' => 'Gateways',
    'heading' => 'Made for companies that invoice companies.',
    'accent' => 'invoice',
    'intro' => "Wholesalers, distributors and manufacturers don't have a checkout line. They have an accounts receivable desk. PayTrace is built around that desk, with keyed payments, payment links and automatic Level 2 and Level 3 data.",
    'link2' => ['/solutions/interchange-plus', 'See interchange plus'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'At the billing desk',
        'heading' => 'What your team would use',
        'items' => [
          $card('monitor', 'Virtual terminal', 'Enter a card a customer gives you by phone or on a purchase order.'),
          $card('link', 'Payment links', "Send a link so customers enter their own card, and you never handle the number."),
          $card('briefcase', 'Level 2 and Level 3 data', 'PayTrace adds the extra detail that some business and government cards reward with lower interchange.'),
          $card('repeat', 'Recurring payments', 'Charge standing orders and service contracts on schedule.'),
          $card('plug', 'Accounting and ERP connections', "It has dozens of ready-made connections, and an API for the rest. Tell us your system and we'll look it up."),
          $card('nfc', 'Card readers', 'Take chip cards at a will-call counter or in the warehouse.'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'warning',
        'title' => 'Not for a new WooCommerce store',
        'text' => ib_html('<p>WooCommerce has stopped selling its PayTrace extension to new buyers, though stores that already have it can keep using it. Starting fresh? Compare the other <a href="/integrations/woocommerce">WooCommerce gateways</a>.</p>'),
      ]],
      ['comparison_table', [
        'eyebrow' => 'Two packages',
        'heading' => 'Which level would you need?',
        'columns' => ['Basic', 'Professional'],
        'items' => [
          $row('Virtual terminal', 'Yes', 'Yes'),
          $row('Payment links', 'No', 'Yes'),
          $row('Recurring payments', 'No', 'Yes'),
          $row('Level 2 and Level 3 data', 'No', 'Yes'),
          $row('API and chip card readers', 'No', 'Yes'),
        ],
      ]],
      $faqs('PayTrace questions', [
        ['Can we take cards without storing numbers on paper?', "Yes, and you should. Use a payment link or save the card in the gateway's vault. Card numbers on order forms and in email are a risk you don't need."],
        ['Does it help with very large orders?', "Tell us your largest typical order when you apply. Big one-off charges can be held for review if your account wasn't set up to expect them."],
        ['Can customers pay by ACH?', "PayTrace supports bank payments. ACH needs its own approval, so let us know if you want it from the start."],
        ['We already have PayTrace. Can we keep it?', "Quite possibly. We'd check whether your PayTrace account can point to a new merchant account, and tell you if anything has to change."],
      ]),
    ],
    'related' => ['accept-blue', 'chargezoom', 'quickbooks'],
    'industry' => ['chart-line', 'Interchange Plus', '/solutions/interchange-plus'],
    'cta' => ['Make life easier at the billing desk.', 'easier', "Tell us how orders and payments reach you today."],
  ],

  'ipospays' => [
    'name' => 'iPOSPays',
    'icon' => 'globe',
    'search_title' => 'iPOSPays gateway for Dejavoo terminals | Impeccabyte',
    'meta' => 'iPOSPays is the online side of your Dejavoo terminal: virtual terminal, invoices, payment links and QuickBooks Online sync in one portal.',
    'eyebrow' => 'Gateways',
    'heading' => 'Everything behind your Dejavoo terminal.',
    'accent' => 'behind',
    'intro' => "If you have a Dejavoo terminal on the counter, iPOSPays is where you see its sales. The same portal can send invoices, take payments online and turn a phone into a card reader.",
    'link2' => ['/hardware/dejavoo-p8', 'See a Dejavoo terminal'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'In the portal',
        'heading' => 'Tools beyond the terminal',
        'items' => [
          $card('monitor', 'Virtual terminal', 'Key in a phone order from your computer.'),
          $card('file-text', 'Invoices and payment links', 'Send a bill or a link and get paid online.'),
          $card('repeat', 'Saved cards and recurring billing', 'Charge members or repeat customers on a schedule.'),
          $card('smartphone', 'iPOSGo', 'Take a tap on a supported iPhone or Android phone, with no reader.'),
          $card('nfc', 'QR codes', 'Print a code for a table, a flyer or a job site, and customers pay from their own phone.'),
          $card('file-check', 'QuickBooks Online', 'Send your sales to your books without retyping them.', '/integrations/quickbooks', 'See QuickBooks'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'For online stores',
        'heading' => 'The WooCommerce plugin',
        'columns' => ['Supported', 'Good to know'],
        'items' => [
          $row('Cards and bank payments', 'Yes', 'On your own checkout page or a hosted one.'),
          $row('Google Pay', 'Yes', 'Shoppers need a supported browser, such as Chrome.'),
          $row('Apple Pay', 'Yes', 'You need an Apple Developer account and must register your domain.'),
          $row('Checkout on your own page', 'Yes', 'Your domain has to be approved in the portal first.'),
          $row('WooCommerce Subscriptions', 'No', 'Pick another gateway if you sell subscriptions.'),
        ],
      ]],
      ['card_grid', [
        'eyebrow' => 'Terminals',
        'heading' => 'Dejavoo devices that pair with it',
        'link' => ib_link('/hardware', 'See all hardware'),
        'source' => 'manual',
        'devices' => $devices(['dejavoo-p1', 'dejavoo-p8', 'dejavoo-qd4']),
      ]],
      $faqs('iPOSPays questions', [
        ['Do I need a Dejavoo terminal to use it?', "No. You can use the online tools alone. It makes the most sense when you have a Dejavoo terminal too, because everything ends up in one place."],
        ['Which phones work with iPOSGo?', "iPhone XS or later on iOS 16 or later, and Android phones on version 9 or later with NFC and Google Play."],
        ['Can I show a cash price and a card price?', 'Dejavoo terminals support <a href="/solutions/dual-pricing">dual pricing</a>. There are rules for how it is shown, and we set it up with you.'],
        ['Can my staff have their own logins?', "Ask us when we set up your portal. We'll go over who should be able to see reports and who should be able to refund."],
      ]),
    ],
    'related' => ['quickbooks', 'woocommerce', 'swipesimple'],
    'industry' => ['store', 'Retail', '/industries/retail'],
    'cta' => ['Get more from the terminal you have.', 'more', "Already on Dejavoo? Tell us what you'd like it to do."],
  ],

  'clover' => [
    'name' => 'Clover',
    'icon' => 'store',
    'search_title' => 'Clover POS: apps, plans and devices | Impeccabyte',
    'meta' => 'What connects to Clover, how its plans differ and which device fits your counter. Set up in person for businesses in the Austin area.',
    'eyebrow' => 'POS systems',
    'heading' => 'One system for the counter, the kitchen and the books.',
    'accent' => 'One',
    'intro' => 'Clover is a register, a card reader and an app store in one. It suits businesses that want delivery orders, staff logins and sales reports in the same place.',
    'link2' => ['/hardware', 'See Clover devices'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'What connects',
        'heading' => 'Add what you need to the register',
        'items' => [
          $card('truck', 'Delivery apps', 'DoorDash, Uber Eats and Grubhub orders arrive on your Clover, on its restaurant plans.', '/integrations/doordash', 'See DoorDash'),
          $card('printer', 'Kitchen', 'Send tickets to kitchen printers or a Clover kitchen display.', '/hardware/clover-kds-14', 'See the kitchen display'),
          $card('gift', 'Gift cards', 'Sell and redeem gift cards at the register.'),
          $card('globe', 'Online orders', 'Take pickup orders through a Clover online menu.'),
          $card('file-text', 'Email invoices', 'Send a bill from Clover and get paid online.'),
          $card('repeat', 'Recurring payments', 'Charge memberships and regular customers on a schedule.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Plans',
        'heading' => 'Pick the plan by how you run',
        'columns' => ['Built for', 'Look for'],
        'items' => [
          $row('Starter and Essentials', 'Simple counters', 'Card payments, tips, invoices and basic reports'),
          $row('Services', 'Appointments', 'Booking and no-show tools'),
          $row('Growth Retail', 'Shops with stock', 'Deeper item and stock tools'),
          $row('Growth Restaurant', 'Kitchens and tables', 'Delivery apps, table management, bill splitting and kitchen printing'),
          $row('Clover for Healthcare', 'Medical and dental offices', 'Clover assigns it to medical businesses. It runs on Mini, Flex and Go.'),
        ],
      ]],
      ['card_grid', [
        'eyebrow' => 'Devices',
        'heading' => 'Three good places to start',
        'link' => ib_link('/hardware', 'See all hardware'),
        'source' => 'manual',
        'devices' => $devices(['clover-station-duo', 'clover-mini', 'clover-flex']),
      ]],
      $faqs('Clover questions', [
        ['I already own a Clover. Can I use it with you?', "Ask us before you count on it. A Clover is tied to the account it was sold with, so we need to look at your device first."],
        ['Is the Clover software billed separately?', "Yes. Clover bills its software plan itself, on your Clover statement. We show it in your quote so you see the full monthly cost."],
        ['Can Clover show a cash price and a card price?', 'Clover supports a cash discount through an app. If you want full <a href="/solutions/dual-pricing">dual pricing</a>, a Dejavoo or Valor terminal is a better match.'],
        ['What if the internet goes down?', "Clover has an offline mode that stores card sales and sends them later. A stored sale can still be declined when it goes through, so set a limit you're comfortable with."],
      ]),
    ],
    'related' => ['doordash', 'uber-eats', 'grubhub'],
    'industry' => ['utensils', 'Restaurants & Bars', '/industries/restaurants'],
    'cta' => ['See Clover at your own counter.', 'own', "We meet Austin-area businesses by appointment and set everything up with you."],
  ],

  'swipesimple' => [
    'name' => 'SwipeSimple',
    'icon' => 'smartphone',
    'search_title' => 'SwipeSimple mobile payments and invoices | Impeccabyte',
    'meta' => 'Take cards on a phone, text an invoice and sync to QuickBooks Online. How SwipeSimple works for service pros and small shops.',
    'eyebrow' => 'Payment apps',
    'heading' => 'Get paid before you leave the driveway.',
    'accent' => 'before',
    'intro' => 'SwipeSimple is an app for people who work away from a counter. Take a card on your phone, send an invoice from the truck, and look at the week from your computer when you get home.',
    'link2' => ['/hardware/swipesimple-b350', 'See the card reader'],
    'sections' => [
      ['comparison_table', [
        'eyebrow' => 'Ways to get paid',
        'heading' => 'Which one for which moment',
        'columns' => ['When to use it', 'What you need'],
        'items' => [
          $row('Tap to Pay on iPhone', "You're with the customer and they have a contactless card or phone", 'A supported iPhone'),
          $row('Card reader', 'Chip cards, and customers who would rather not tap', 'The B350 reader'),
          $row('Invoice by text or email', "The customer isn't home, or an office pays the bill", 'Their phone number or email'),
          $row('Payment link', 'Deposits, and a pay button on your website', 'Somewhere to share the link'),
          $row('Virtual terminal', 'Phone orders', 'A computer'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Add-ons',
        'heading' => 'Extras for your books and calendar',
        'intro' => 'These are optional, and some have their own monthly cost.',
        'items' => [
          $card('file-check', 'QuickBooks Online sync', 'Press sync and sales go to QuickBooks as sales receipts. Invoices can match up too.', '/integrations/quickbooks', 'See QuickBooks'),
          $card('calendar', 'Appointments', 'Customers book online, and you take payment for the visit in the same place.'),
          $card('message-circle', 'Text offers and reviews', "Bring regulars back with a text, and ask happy customers for a review. Get their permission first."),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'First day',
        'heading' => 'Set it up so it is quick on the job',
        'items' => [
          $step('Load your common jobs', 'Add your usual services and prices so you tap instead of type.'),
          $step('Save repeat customers', 'With their permission, keep a card on file for regular visits.'),
          $step('Practice once', 'Run a small sale and a refund at your kitchen table, not in front of a customer.'),
        ],
      ]],
      $faqs('SwipeSimple questions', [
        ['Can I try the app first?', 'Yes. The app has a demo mode that works without an account.'],
        ['Does QuickBooks update on its own?', "You start the sync yourself when you want it. If you need invoices sent and closed out for you, look at <a href=\"/integrations/biller-genie\">Biller Genie</a>."],
        ['Can I use it at a counter too?', 'Yes. It also runs on certain countertop and handheld terminals, such as the <a href="/hardware/pax-a920-pro">PAX A920 Pro</a>, so a shop and a van can share one account.'],
        ['Can I get SwipeSimple on my own?', "It's sold through payment providers, not directly, so it comes with a merchant account like ours."],
      ]),
    ],
    'related' => ['quickbooks', 'authvia', 'ipospays'],
    'industry' => ['plug', 'Home Services', '/industries/home-services'],
    'cta' => ['Take your next payment on the spot.', 'spot', "Tell us how you work and we'll set up the app and the reader."],
  ],

];
