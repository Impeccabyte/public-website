<?php

/**
 * @file
 * Page copy for delivery apps and online stores. Loaded by
 * 98-integration-pages.php; see the README here for the sources.
 */

return [

  'doordash' => [
    'name' => 'DoorDash',
    'icon' => 'truck',
    'search_title' => 'DoorDash and Clover POS integration | Impeccabyte',
    'meta' => 'Get DoorDash orders on your Clover and in your kitchen printer. What syncs, what stays in DoorDash, and how we help Austin restaurants set it up.',
    'eyebrow' => 'Delivery apps',
    'heading' => 'DoorDash orders, right on your Clover.',
    'accent' => 'right',
    'intro' => 'Connect DoorDash to your Clover and delivery orders arrive like any other ticket. Your menu, prices and sold-out items come from Clover too, so you keep one menu instead of two.',
    'link2' => ['/integrations/clover', 'See Clover'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'What syncs',
        'heading' => 'What moves between DoorDash and Clover',
        'items' => [
          $card('receipt', 'Orders', 'New DoorDash orders go straight to your Clover, and Clover confirms them for you.'),
          $card('printer', 'Kitchen tickets', 'Orders print from your POS or your connected kitchen printers. Item instructions can come through too, once DoorDash turns that on.'),
          $card('utensils', 'Your menu', 'Change your Clover online menu and DoorDash follows, including item photos that meet its photo rules.'),
          $card('circle-percent', 'Prices', 'Clover prices appear on DoorDash. You can also set different DoorDash prices.'),
          $card('x', 'Sold-out items', 'Mark an item unavailable in Clover, or run out of stock, and it comes off your DoorDash menu.'),
          $card('clock', 'Busy times', 'Pause DoorDash orders from your Clover account when the kitchen is buried.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Day to day',
        'heading' => 'Where you handle each job',
        'columns' => ['Where', 'Good to know'],
        'items' => [
          $row('Menu, prices and photos', 'Clover', 'Edit the online menu, not just the register menu.'),
          $row('Holiday and special hours', 'Clover', 'Update your online service hours.'),
          $row('Refunding a canceled order', 'Clover', 'Clover has already confirmed the order, so you reopen it there and refund it.'),
          $row('Canceling an order yourself', 'DoorDash', 'Contact DoorDash merchant support.'),
          $row('Prep times', 'DoorDash', 'DoorDash estimates them. Its support team can adjust them.'),
          $row('Where the driver is', 'DoorDash', "Driver status isn't sent to Clover. Check the DoorDash app or tablet."),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'Setting it up',
        'heading' => 'From sign-up to first ticket',
        'items' => [
          $step('Build your Clover online menu', 'DoorDash reads this menu, so it has to exist first. We help you check names, prices and photos.'),
          $step('Connect from Clover', 'In Clover, open Settings, then Online Ordering, and choose DoorDash. New to DoorDash? You sign up with them first.'),
          $step('Point tickets at the right printer', 'We make sure delivery orders print where your cooks will see them.'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'One menu at a time',
        'text' => ib_html("<p>The connection supports a single DoorDash menu. If you run separate breakfast, lunch and dinner menus on DoorDash today, talk to us before you connect, because timed menus won't carry over.</p>"),
      ]],
      $faqs('DoorDash and Clover questions', [
        ['Do I still need the DoorDash tablet?', "Not to receive orders, since they arrive on your Clover. Keep the DoorDash app handy, though, because that's where you can see where the driver is."],
        ['Which Clover plan do I need?', "One of Clover's restaurant plans. We confirm the right plan when we quote your setup, so you don't pay for features you won't use."],
        ['How do scheduled orders work?', 'DoorDash holds a scheduled order and sends it to your Clover close to the time it should be made. It shows up as an order to make now.'],
        ['Can customers tip on pickup orders?', 'Yes, if you opt in with DoorDash. Those tips then show in Clover.'],
        ['Does DoorDash charge its own fees?', 'Yes. DoorDash sets its own fees on its orders, separate from your card processing.'],
      ]),
    ],
    'related' => ['uber-eats', 'grubhub', 'clover'],
    'industry' => ['utensils', 'Restaurants & Bars', '/industries/restaurants'],
    'cta' => ['Bring delivery onto one screen.', 'one', "Tell us which delivery apps you use and what's at your counter today."],
  ],

  'uber-eats' => [
    'name' => 'Uber Eats',
    'icon' => 'truck',
    'search_title' => 'Uber Eats and Clover POS integration | Impeccabyte',
    'meta' => 'Run Uber Eats orders through your Clover. How your menu, hours and sold-out items carry over, and what to clean up before you connect.',
    'eyebrow' => 'Delivery apps',
    'heading' => 'Uber Eats, run from your Clover.',
    'accent' => 'run',
    'intro' => "Once Uber Eats is connected, your Clover becomes the place you manage it. Orders come to your POS, and your Clover inventory becomes your Uber Eats menu. That's handy, as long as your Clover menu is ready for customers to see.",
    'link2' => ['/integrations/clover', 'See Clover'],
    'sections' => [
      ['callout', [
        'callout_variant' => 'warning',
        'title' => 'Your Clover menu replaces your Uber Eats menu',
        'text' => ib_html('<p>If you already sell on Uber Eats, connecting swaps the menu you built there for the one in Clover. Item names, descriptions and prices all come from Clover from then on, so tidy up first.</p>'),
      ]],
      ['steps', [
        'eyebrow' => 'Before you connect',
        'heading' => 'Get your Clover menu ready for customers',
        'intro' => 'Register menus are written for staff. These three passes turn yours into one a customer can order from.',
        'items' => [
          $step('Spell things out', '"CHX SAND SPCY" works on a kitchen ticket. A customer needs "Spicy chicken sandwich" and a line about what comes with it.'),
          $step("Hide what shouldn't travel", "Decide what stays off delivery, such as the soup that doesn't survive a car ride or the button your staff uses for open items."),
          $step('Check choices and prices', 'Look at sizes, sides and extras the way a customer would see them, and settle your delivery prices.'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Once connected',
        'heading' => 'What Clover takes care of',
        'items' => [
          $card('receipt', 'Orders', 'Uber Eats orders show on your Clover with the rest of your sales.'),
          $card('utensils', 'Menu changes', 'Edit an item once in Clover instead of keeping a second menu up to date.'),
          $card('clock', 'Hours and stock', 'Your hours and out-of-stock items come from Clover as well.'),
        ],
      ]],
      $faqs('Uber Eats and Clover questions', [
        ['I already sell on Uber Eats. Can I connect my store?', "Yes. You connect an existing store or sign up for a new one from the Clover Dashboard. Save a copy of your current Uber Eats menu first, because Clover's menu takes its place."],
        ['Can I use DoorDash and Grubhub too?', 'Yes. All three connect to Clover on its restaurant plans, so you can run them side by side. See <a href="/integrations/doordash">DoorDash</a> and <a href="/integrations/grubhub">Grubhub</a>.'],
        ["I don't use Clover. What can I do?", "Tell us which POS you have. We'll check whether it connects to Uber Eats, and we'll tell you if switching isn't worth it."],
        ['What does Uber Eats charge?', 'Uber Eats sets its own fees for restaurants, separate from your card processing. Check your agreement with them for the current terms.'],
      ]),
    ],
    'related' => ['doordash', 'grubhub', 'clover'],
    'industry' => ['utensils', 'Restaurants & Bars', '/industries/restaurants'],
    'cta' => ['Want help getting your menu ready?', 'ready', "We'll look over your Clover menu with you before you connect."],
  ],

  'grubhub' => [
    'name' => 'Grubhub',
    'icon' => 'truck',
    'search_title' => 'Grubhub and Clover POS integration | Impeccabyte',
    'meta' => 'Take Grubhub orders on your Clover without another tablet on the counter. What to expect with menus, alcohol and activation.',
    'eyebrow' => 'Delivery apps',
    'heading' => 'Grubhub without another tablet.',
    'accent' => 'without',
    'intro' => 'With Grubhub connected to Clover, orders show up on the POS your team already watches. Nobody has to retype a ticket from a tablet in the middle of a rush.',
    'link2' => ['/integrations/clover', 'See Clover'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'What to expect',
        'heading' => 'How Grubhub works with Clover',
        'items' => [
          $card('receipt', 'Orders on your POS', 'Grubhub orders come into Clover next to your dine-in and pickup sales.'),
          $card('utensils', 'A menu built from Clover', "Grubhub builds your menu from your Clover items. Changes aren't always instant, so make big edits before service, not during it."),
          $card('badge-check', 'Grubhub checks it first', 'You turn the connection on in the Clover Dashboard. Grubhub then verifies your restaurant before orders start.'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'warning',
        'title' => 'Alcohol comes off the menu',
        'text' => ib_html("<p>Beer, wine and cocktails are left out of a Grubhub menu that's connected to Clover. If alcohol is a real part of your delivery sales, factor that in before you switch.</p>"),
      ]],
      ['comparison_table', [
        'eyebrow' => 'Compare',
        'heading' => 'Three delivery apps on Clover',
        'columns' => ['DoorDash', 'Uber Eats', 'Grubhub'],
        'items' => [
          $row('Orders on your Clover', 'Yes', 'Yes', 'Yes'),
          $row('Where the menu comes from', 'Your Clover online menu', 'Your Clover inventory', 'Your Clover items'),
          $row('Watch for', 'One menu only, no timed menus', 'Clover replaces the menu you built there', 'No alcohol on the connected menu'),
        ],
      ]],
      $faqs('Grubhub and Clover questions', [
        ['Do I need a Grubhub account first?', "Yes, you need your own agreement with Grubhub. If you don't have one yet, sign up with them, then connect it to Clover."],
        ['Which Clover plan includes it?', "Grubhub, DoorDash and Uber Eats come with Clover's restaurant plans. We confirm the plan in your quote."],
        ['Who handles sales tax on Grubhub orders?', "Settle that with Grubhub and your accountant before your first order. Tax handling isn't the same on every delivery app."],
        ['Can I start with one app and add others later?', "Yes. Start with the app that brings you the most orders, get the menu right, then add the next one."],
      ]),
    ],
    'related' => ['doordash', 'uber-eats', 'clover'],
    'industry' => ['truck', 'Food Trucks', '/industries/food-trucks'],
    'cta' => ['Clear the tablets off your counter.', 'Clear', "Tell us which apps you use. We'll check them against your POS."],
  ],

  'shopify' => [
    'name' => 'Shopify',
    'icon' => 'store',
    'search_title' => 'Use your own merchant account with Shopify | Impeccabyte',
    'meta' => 'You can keep your Shopify store and use your own merchant account through a checkout partner. How it works, and when it pays off.',
    'eyebrow' => 'Online stores',
    'heading' => 'Keep Shopify. Bring your own merchant account.',
    'accent' => 'own',
    'intro' => "Shopify's own payments are the default, not the only choice. A checkout partner can link your store to a separate merchant account. Whether that saves you money depends on your sales, so we do the math with you first.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'Two ways in',
        'heading' => 'How a merchant account connects to Shopify',
        'intro' => 'Both routes are separate companies with their own terms. We recommend one after we see how you sell.',
        'items' => [
          $card('plug', 'OpenPath', "An app in the Shopify App Store. It links your store to your processing account, works with gateways such as Authorize.Net and NMI, and lets you set fraud rules. It also supports discount codes, shipping and tax rates and the Buy It Now button."),
          $card('repeat', 'Checkout Champ', 'A hosted checkout with its own customer records. It suits stores that sell subscriptions or build their own checkout pages.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Is it worth it?',
        'heading' => 'When a separate account makes sense',
        'columns' => ['Shopify Payments', 'Your own merchant account'],
        'items' => [
          $row('Setup', 'Built in', 'An extra app and a test order'),
          $row('Fees to compare', "Shopify's card rate", "Your card rate, the app's charges and Shopify's fee for using another provider"),
          $row('Processing accounts', 'One, run by Shopify', 'One or more. OpenPath can manage several and route between them.'),
          $row('In-store and online together', "Best with Shopify's own POS", 'One provider for your terminals and your store'),
          $row('Often suits', 'New or small stores that want the least setup', 'Stores with steady volume, or that need more control'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'Count the Shopify fee',
        'text' => ib_html("<p>Shopify charges its own fee on orders that don't use Shopify Payments, and the rate depends on your Shopify plan. Sometimes that fee wipes out the savings. If it does for you, we'll say so.</p>"),
      ]],
      ['steps', [
        'eyebrow' => 'How we do it',
        'heading' => 'Check the math, then switch',
        'items' => [
          $step('Share a recent month', 'Your Shopify plan, monthly sales, average order and what you pay today.'),
          $step('See the full comparison', 'Card rate, app charges and the Shopify fee side by side.'),
          $step('Connect and test', 'We set up the account with your checkout partner and place a test order with you before customers see it.'),
        ],
      ]],
      $faqs('Shopify payment questions', [
        ['Will my store look different?', "Your storefront stays the same. The payment step can change a little depending on the partner. You'll see it in testing before you go live."],
        ['Can I keep Shopify Payments as a backup?', "Shopify decides which payment options can run together. Tell us how you'd like it to work and we'll check before you change anything."],
        ['I sell regulated products. Does this help?', 'It can. Some products need an account approved for that category. Start with <a href="/industries/specialty">specialty industries</a>, where we list what each one needs.'],
        ['Do you build Shopify stores?', "No. We handle the payments side and work with whoever built your store."],
      ]),
    ],
    'related' => ['woocommerce', 'bigcommerce', 'authorize-net'],
    'industry' => ['store', 'Retail', '/industries/retail'],
    'cta' => ['See if switching pays off.', 'pays', "Send us a recent Shopify payout report and we'll run the comparison."],
  ],

  'woocommerce' => [
    'name' => 'WooCommerce',
    'icon' => 'store',
    'search_title' => 'WooCommerce payment gateway options | Impeccabyte',
    'meta' => 'Which payment gateway plugin fits your WooCommerce store? Compare Authorize.Net, NMI, iPOSPays, Valor and more, including subscriptions.',
    'eyebrow' => 'Online stores',
    'heading' => 'Pick the right gateway for WooCommerce.',
    'accent' => 'right',
    'intro' => "WooCommerce lets you choose who handles your payments, which is great until you see how many plugins there are. The right one mostly comes down to whether you sell subscriptions, take bank payments or already have a gateway.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['comparison_table', [
        'eyebrow' => 'Compare plugins',
        'heading' => 'Gateways that work with WooCommerce',
        'columns' => ['Subscriptions', 'Bank payments', 'Good to know'],
        'items' => [
          $row('Authorize.Net', 'Yes', 'Yes, once eCheck is turned on', "Saved cards and subscriptions need its Customer Information Manager feature."),
          $row('NMI', 'Yes, in a paid version', 'Yes, in a paid version', 'Made by an independent developer. The free version takes one-time card payments and refunds.'),
          $row('Valor', 'Yes', 'Yes', 'Can send the extra purchase details that business cards ask for.'),
          $row('iPOSPays', 'No', 'Yes', 'Takes Apple Pay and Google Pay, on your page or on a hosted one.'),
          $row('PayTrace', 'Existing users only', 'Existing users only', "WooCommerce no longer sells its PayTrace extension to new buyers."),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Which one is yours?',
        'heading' => 'Start with how you sell',
        'items' => [
          $card('repeat', 'You sell subscriptions', 'Look at Authorize.Net or NMI first. Rule out iPOSPays, which does not support WooCommerce Subscriptions today.', '/integrations/authorize-net', 'See Authorize.Net'),
          $card('store', 'You also have a counter', 'If you use a Dejavoo or Valor terminal, its own plugin keeps store and online sales in one portal.', '/integrations/ipospays', 'See iPOSPays'),
          $card('briefcase', 'You sell to businesses', 'accept.blue has its own WooCommerce plugin and handles Level 2 and Level 3 card data.', '/integrations/accept-blue', 'See accept.blue'),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'Switching safely',
        'heading' => 'Change gateways without losing orders',
        'items' => [
          $step('Take stock', 'List your active subscriptions, saved cards and any plugins that touch checkout.'),
          $step('Test on a copy', 'Install the new gateway in test mode, on a staging site if you have one, and run a sale and a refund.'),
          $step('Switch, then watch', 'Go live at a quiet hour. Keep the old gateway available until its last refunds and renewals are done.'),
        ],
      ]],
      $faqs('WooCommerce payment questions', [
        ['Will I lose my saved cards if I switch?', 'Not always, but plan for it. Saved cards live with your current gateway, and moving them takes cooperation from both companies. Ask before you cancel anything.'],
        ['Do card numbers touch my website?', "With hosted fields or a hosted payment page, card details go straight to the gateway. How much PCI paperwork you have depends on the option you pick, and we'll point out the simpler ones."],
        ['Can I take Apple Pay and Google Pay?', 'Yes, with several of these gateways. Apple Pay needs extra setup, such as registering your domain, and with iPOSPays you also need an Apple Developer account.'],
        ['Do the plugins cost money?', "Some are free and some aren't. We list any plugin or gateway fee we know about in your quote."],
      ]),
    ],
    'related' => ['wordpress', 'authorize-net', 'nmi'],
    'industry' => ['store', 'Retail', '/industries/retail'],
    'cta' => ['Not sure which plugin fits?', 'fits', "Tell us what you sell and which plugins you run. We'll narrow it down to one."],
  ],

  'bigcommerce' => [
    'name' => 'BigCommerce',
    'icon' => 'store',
    'search_title' => 'BigCommerce payments and gateway fees | Impeccabyte',
    'meta' => "Thinking about your own merchant account on BigCommerce? Know its fee for outside payment providers first, and when a switch still makes sense.",
    'eyebrow' => 'Online stores',
    'heading' => 'BigCommerce payments, with the fee in plain sight.',
    'accent' => 'plain',
    'intro' => "You can connect an outside merchant account to BigCommerce. In 2026 it also began charging many stores for doing that. Here's what to check before you move.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['callout', [
        'callout_variant' => 'warning',
        'title' => 'The Open Payment Provider Fee',
        'text' => ib_html("<p>BigCommerce keeps a list of embedded payment providers. Orders paid through any other provider can carry an extra monthly fee, based on those sales and your BigCommerce plan. The gateways we usually set up, including Valor, Authorize.Net and NMI, weren't on the embedded list when we checked in December 2026.</p>"),
      ]],
      ['feature_grid', [
        'eyebrow' => 'What it means',
        'heading' => 'Three things to know about the fee',
        'items' => [
          $card('receipt', "It's on your BigCommerce bill", "BigCommerce charges it, not your processor, so it won't show on your card statement. Add the two together when you compare."),
          $card('sliders-horizontal', 'Your plan sets the rate', "Higher plans pay less, and the top plan doesn't pay it. BigCommerce lists the current rates."),
          $card('users', "You can't pass it to shoppers", 'BigCommerce says the fee must not be added at checkout.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Your choices',
        'heading' => 'Embedded provider or your own account',
        'columns' => ['Embedded provider', 'Your own merchant account'],
        'items' => [
          $row('BigCommerce fee', 'No', 'Yes, on most plans'),
          $row('How it connects', 'Inside your BigCommerce dashboard', 'Through an app such as Valor or Checkout Champ'),
          $row('Terminals and online together', 'Depends on the provider', 'One account team for both'),
          $row('Often suits', 'Stores that only sell online', 'Stores with a counter too, or whose category needs a specific account'),
        ],
      ]],
      $faqs('BigCommerce payment questions', [
        ['Should I switch away from my embedded provider?', "Often not, if you only sell online and your current rate is fair. We'll compare the totals and tell you if staying put is cheaper."],
        ['What if I also sell in person?', "Then it's worth a look. Lower costs at the counter may outweigh the BigCommerce fee online, or you might keep the two separate."],
        ['Do phone or offline orders count?', 'BigCommerce says offline orders count as outside-provider sales when it works out the fee. Include them in your math.'],
        ['Is the fee likely to change?', 'It might, and the provider list can change too. Check BigCommerce for the current terms before you decide.'],
      ]),
    ],
    'related' => ['shopify', 'woocommerce', 'magento'],
    'industry' => ['store', 'Retail', '/industries/retail'],
    'cta' => ['Run the numbers before you move.', 'before', "Send us your BigCommerce plan and monthly sales. We'll compare both options."],
  ],

  'magento' => [
    'name' => 'Magento',
    'icon' => 'store',
    'search_title' => 'Magento and Adobe Commerce payments | Impeccabyte',
    'meta' => 'Connect a merchant account to Magento Open Source or Adobe Commerce with an extension. What changed in 2.4, and what to ask your developer.',
    'eyebrow' => 'Online stores',
    'heading' => 'Magento payments that survive the next upgrade.',
    'accent' => 'survive',
    'intro' => "Magento Open Source and Adobe Commerce connect to a merchant account through a payment extension. Choosing one is partly about payments and partly about how much upkeep your developer signs up for.",
    'link2' => ['/solutions/online', 'See online payments'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'Extensions',
        'heading' => 'Ways to connect your store',
        'items' => [
          $card('credit-card', 'Valor', 'A payment extension from the company behind our Valor terminals, so online and in-person sales can share a portal.', '/hardware/valor-vl550', 'See a Valor terminal'),
          $card('file-text', 'accept.blue', 'A gateway with its own Magento plugin. Shoppers stay in your checkout, and it handles Level 2 and Level 3 card data.', '/integrations/accept-blue', 'See accept.blue'),
          $card('link', 'OpenPath', 'Links your store to one or more processing accounts, with rules for fraud and for which account takes which order.'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'On an older version?',
        'text' => ib_html("<p>Adobe removed several built-in payment connections in version 2.4 and moved them to its marketplace. If your store still runs on one of those, sort out the replacement extension before you upgrade, or checkout can stop working.</p>"),
      ]],
      ['steps', [
        'eyebrow' => 'With your developer',
        'heading' => 'Questions to settle first',
        'items' => [
          $step('Which version are you on?', "Check that the extension supports your exact version, and the one you're upgrading to."),
          $step('Has checkout been customized?', 'One-page checkouts and heavy themes are the usual reason a payment form misbehaves.'),
          $step('Who keeps it updated?', 'Decide now who installs security updates for the extension. Payment code is a poor place to fall behind.'),
        ],
      ]],
      $faqs('Magento payment questions', [
        ['Is Magento the same as Adobe Commerce?', 'Adobe Commerce is the paid version and Magento Open Source is the free one. They share the same core, so many payment extensions support both. Check the listing for yours.'],
        ['Can business customers pay by purchase order?', 'Yes. Purchase orders are one of the offline payment methods built into both versions. You can offer them next to card payments.'],
        ['What is Level 3 data, and do I need it?', "It's extra detail, such as item codes and tax, sent with a sale. On some business and government cards it can lower the interchange cost. It's worth it if you sell to companies, and rarely matters if you don't."],
        ['Will you work with our developer?', "Yes. We set up the merchant account and gateway and give your developer the credentials and test details they need."],
      ]),
    ],
    'related' => ['accept-blue', 'woocommerce', 'authorize-net'],
    'industry' => ['chart-line', 'Interchange Plus', '/solutions/interchange-plus'],
    'cta' => ['Bring your developer along.', 'along', "Tell us your Magento version and what's installed today."],
  ],

  'wordpress' => [
    'name' => 'WordPress',
    'icon' => 'globe',
    'search_title' => 'Take payments on a WordPress site | Impeccabyte',
    'meta' => 'Take a deposit, a donation or an invoice payment on WordPress without building a store. Compare payment links, forms and WooCommerce.',
    'eyebrow' => 'Online stores',
    'heading' => 'Take payments on WordPress without a store.',
    'accent' => 'without',
    'intro' => "Not every site needs a shopping cart. If you want to collect a deposit, a donation or an invoice payment, a button or a form does the job with far less to look after.",
    'link2' => ['/integrations/woocommerce', 'I need a full store'],
    'sections' => [
      ['comparison_table', [
        'eyebrow' => 'Pick your route',
        'heading' => 'Button, form or full store',
        'columns' => ['Payment link or button', 'Payment form', 'WooCommerce store'],
        'items' => [
          $row('Best for', 'Deposits and invoices', 'Donations, registrations and custom orders', 'Selling products with stock and shipping'),
          $row('What you install', 'Nothing. You paste a link.', 'A form plugin and its payment add-on', 'WooCommerce and a gateway plugin'),
          $row('Where people pay', 'On a secure hosted page', 'On your page', 'At your checkout'),
          $row('Upkeep', 'Very little', 'Plugin updates', 'Plugin, theme and order upkeep'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Form plugins',
        'heading' => 'Forms that can take a card',
        'intro' => 'Each of these connects to a gateway we can set up with your merchant account.',
        'items' => [
          $card('file-text', 'Gravity Forms', 'Has an Authorize.Net add-on, and accept.blue makes a plugin for it too.'),
          $card('list-checks', 'WPForms and Ninja Forms', 'Both offer Authorize.Net on their higher plans, for one-time or repeat payments.'),
          $card('gift', 'GiveWP', 'Built for donations. accept.blue has a plugin for one-time and monthly gifts, with no redirect.'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'success',
        'title' => 'Start with a link',
        'text' => ib_html('<p>If you\'re not sure, put a payment link on your site this month and see how people use it. You can move to a form or a store later.</p>'),
      ]],
      $faqs('WordPress payment questions', [
        ['Is it safe to take cards on my WordPress site?', "It can be, if the card details go straight to the gateway instead of through your site. Hosted pages are the simplest way to do that. Whatever you choose, use HTTPS and keep WordPress and its plugins updated."],
        ['Can I collect recurring payments?', 'Yes. Several form plugins support repeat payments through Authorize.Net. For ongoing billing with card updates and reminders, look at <a href="/solutions/recurring-billing">recurring billing</a>.'],
        ['Can people pay an amount they type in?', 'Yes. Form plugins can take a custom amount, which works well for invoices and donations. Ask for an invoice number or name so you can match the payment.'],
        ['My site is on WordPress.com. Does this work?', "That depends on your plan, because not every plan lets you add plugins. A payment link works on any site."],
      ]),
    ],
    'related' => ['woocommerce', 'authorize-net', 'accept-blue'],
    'industry' => ['users', 'Nonprofits', '/industries/nonprofits'],
    'cta' => ['Add a pay button to your site.', 'pay', "Send us your site and what you want to collect. We'll suggest the simplest way."],
  ],

];
