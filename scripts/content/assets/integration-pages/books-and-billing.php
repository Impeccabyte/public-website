<?php

/**
 * @file
 * Page copy for accounting, invoicing and text-to-pay. Loaded by
 * 98-integration-pages.php; see the README here for the sources.
 */

return [

  'quickbooks' => [
    'name' => 'QuickBooks',
    'icon' => 'file-text',
    'search_title' => 'QuickBooks payment integration options | Impeccabyte',
    'meta' => 'Get card payments into QuickBooks without retyping. Compare Biller Genie, Chargezoom, Valor, iPOSPays and SwipeSimple for Online and Desktop.',
    'eyebrow' => 'Accounting',
    'heading' => 'Card payments that land in QuickBooks.',
    'accent' => 'land',
    'intro' => "There's more than one way to connect QuickBooks to your merchant account. If you send invoices, you want a different tool than a shop that rings up sales all day. Here's how to tell them apart.",
    'link2' => ['/solutions/recurring-billing', 'See recurring billing'],
    'sections' => [
      ['comparison_table', [
        'eyebrow' => 'Compare',
        'heading' => 'Tools that connect to QuickBooks',
        'columns' => ['QuickBooks version', 'Best for', 'What it does'],
        'items' => [
          $row('Biller Genie', 'Online and Desktop', 'Businesses that chase invoices', 'Sends your invoices, follows up, takes the payment and marks the invoice paid.'),
          $row('Chargezoom', 'Online and Desktop', 'Offices with a lot of open invoices', 'Adds pay links and a customer portal, plus recurring billing.'),
          $row('RECUR360', 'Online and Desktop', 'Repeat billing', 'Runs recurring invoices and subscriptions, with late fees or early-pay discounts.'),
          $row('Valor', 'Online', 'Counters with a Valor terminal', 'Records terminal and virtual terminal sales, and keeps customers and items in step.'),
          $row('iPOSPays', 'Online', 'Counters with a Dejavoo terminal', 'Syncs sales from the iPOSPays portal.'),
          $row('SwipeSimple', 'Online', 'Mobile and service businesses', 'Sends sales over as sales receipts when you press sync. A paid add-on.'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Start here',
        'heading' => 'Which one sounds like you?',
        'items' => [
          $card('mail', 'I send invoices and wait', 'Look at Biller Genie or Chargezoom. You keep writing invoices in QuickBooks, and they handle the asking.', '/integrations/biller-genie', 'See Biller Genie'),
          $card('store', 'I take cards at a counter', "Start with the sync that comes with your terminal's portal before you pay for a separate app.", '/integrations/ipospays', 'See iPOSPays'),
          $card('truck', 'I get paid on the job', 'SwipeSimple takes the card in the field, then sends the sale to your books.', '/integrations/swipesimple', 'See SwipeSimple'),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'Ask your bookkeeper one question',
        'text' => ib_html("<p>Should each sale show up on its own, or as one total per day? Invoicing businesses usually want every payment matched to its invoice. A busy shop may not want hundreds of receipts in its books. The answer rules out some tools right away.</p>"),
      ]],
      $faqs('QuickBooks payment questions', [
        ['Do I have to use QuickBooks Payments?', "No. The tools on this page let you use a separate merchant account and still get your payments into QuickBooks."],
        ['Does this work with QuickBooks Desktop?', "Yes, with some tools. Biller Genie, Chargezoom and RECUR360 list Desktop support. The terminal portals and SwipeSimple connect to QuickBooks Online only. Tell us your exact version and we'll check it."],
        ['Will my deposits match my books?', "Biller Genie has an add-on that matches bank deposits for QuickBooks Online. With other setups, keep in mind that fees and batch times can make a deposit differ from the day's sales. We go over how yours will look."],
        ['What happens when I refund someone?', "It depends on the tool. Test a refund during setup, not just a sale, so you know how it shows up in QuickBooks."],
      ]),
    ],
    'related' => ['biller-genie', 'chargezoom', 'xero'],
    'industry' => ['briefcase', 'Professional Services', '/industries/professional-services'],
    'cta' => ['Stop typing payments in twice.', 'twice', "Tell us your QuickBooks version and how you get paid. We'll suggest the simplest fit."],
  ],

  'xero' => [
    'name' => 'Xero',
    'icon' => 'file-text',
    'search_title' => 'Xero payment integration: what syncs | Impeccabyte',
    'meta' => "Connect card and ACH payments to Xero through Biller Genie. See what syncs, and what you'll still do by hand, before you commit.",
    'eyebrow' => 'Accounting',
    'heading' => 'Xero payments, and what still takes a hand.',
    'accent' => 'hand',
    'intro' => 'Biller Genie connects Xero to your merchant account, so customers can pay an invoice online and Xero shows it as paid. It does less with Xero than with QuickBooks Online, and we would rather you know that now.',
    'link2' => ['/integrations/biller-genie', 'See Biller Genie'],
    'sections' => [
      ['comparison_table', [
        'eyebrow' => 'Side by side',
        'heading' => 'What Biller Genie does with each',
        'columns' => ['With Xero', 'With QuickBooks Online'],
        'items' => [
          $row('Customers and invoices', 'Syncs', 'Syncs'),
          $row('Paid invoices', 'Marked paid for you', 'Marked paid for you'),
          $row('Refunds', 'You record them in Xero', 'Syncs'),
          $row('Matching bank deposits', 'You match them in Xero', 'Can be automatic, with an add-on'),
          $row('Tips', 'Not available', 'Available as an add-on'),
          $row('Invoice attachments', 'Not passed along', 'Passed along'),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'When you refund a customer',
        'heading' => 'Keep Xero right after a refund',
        'intro' => 'This is the step people miss. Xero keeps showing the invoice as paid until you change it.',
        'items' => [
          $step('Refund in Biller Genie', "The money goes back to your customer's card or bank account from there."),
          $step('Reopen the invoice in Xero', 'Find the invoice, open its payment line and remove the payment.'),
          $step('Add a credit note if needed', "If the sale is off for good, create a credit note and apply it, so the invoice doesn't sit open."),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Is it a fit?',
        'heading' => 'Who gets along fine with it',
        'items' => [
          $card('circle-check', 'A good match', 'You send invoices, rarely refund, and get paid by card or ACH. Consultants, agencies and trades often look like this.'),
          $card('triangle-alert', 'Think twice', 'You refund often, take tips or count on automatic deposit matching. The hand work adds up.'),
          $card('users', 'You track Xero Projects', 'They come across as sub-customers under the main contact, one level deep. Create them in Xero first.'),
        ],
      ]],
      $faqs('Xero payment questions', [
        ['How fast does Xero update after a payment?', 'Biller Genie describes the sync as real time. A paid invoice is marked paid in Xero without you touching it.'],
        ['Is there another option for Xero?', "Our partner material lists Chargezoom as working with Xero, but its website doesn't mention Xero today. We'd confirm that with them before we recommend it."],
        ['Can customers pay by bank transfer?', 'Yes. Biller Genie takes ACH as well as cards, if ACH is set up on your account.'],
        ['Should I move to QuickBooks for this?', "Not for this alone. Changing accounting software is a big job. If you're already thinking about it, the table above is one more thing to weigh."],
      ]),
    ],
    'related' => ['biller-genie', 'quickbooks', 'authvia'],
    'industry' => ['briefcase', 'Professional Services', '/industries/professional-services'],
    'cta' => ['Ask us the awkward questions.', 'awkward', "Tell us how you use Xero today and we'll tell you what would change."],
  ],

  'biller-genie' => [
    'name' => 'Biller Genie',
    'icon' => 'mail',
    'search_title' => 'Biller Genie invoicing and payments | Impeccabyte',
    'meta' => 'Biller Genie sends your invoices, follows up and takes the payment, then updates QuickBooks or Xero. See how it works with a merchant account.',
    'eyebrow' => 'Invoicing',
    'heading' => 'Let something else chase the invoice.',
    'accent' => 'else',
    'intro' => "You write the invoice in QuickBooks or Xero like you do now. Biller Genie sends it, reminds the customer, takes the payment and closes it out in your books. It works with your merchant account, so you don't need a new processor to use it.",
    'link2' => ['/solutions/recurring-billing', 'See recurring billing'],
    'sections' => [
      ['steps', [
        'eyebrow' => 'The life of an invoice',
        'heading' => 'What happens after you hit save',
        'items' => [
          $step('It goes out', 'Your customer gets a branded invoice by email or on paper, on the schedule you set.'),
          $step('It gets followed up', 'Reminders go out until the invoice is paid, then stop.'),
          $step('It gets paid', 'Customers pay in a portal with your logo, by card, ACH or Apple Pay.'),
          $step('It closes itself', 'The payment goes back to QuickBooks or Xero and the invoice is marked paid.'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Worth setting up',
        'heading' => 'Small settings that do a lot',
        'items' => [
          $card('repeat', 'Autopay', 'Regular customers save a card or bank account and pay without being asked.'),
          $card('calendar', 'Payment plans', 'Split a large balance into payments instead of having the same awkward call every month.'),
          $card('clock', 'Late fees', 'Add them automatically, by your rules. Tell customers about them before the first one lands.'),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Before you choose',
        'heading' => 'Which accounting software do you use?',
        'columns' => ['How well it works'],
        'items' => [
          $row('QuickBooks Online', 'The fullest connection, including refunds and optional deposit matching.'),
          $row('QuickBooks Desktop', 'Supported. Tell us your version so we can check the details.'),
          $row('Xero', 'Invoices, customers and payments sync. You record refunds and match deposits by hand.'),
        ],
      ]],
      $faqs('Biller Genie questions', [
        ['Do my customers need an account to pay?', "They pay through a secure portal with your branding. During setup we send you a test invoice, so you see exactly what they'll see."],
        ['Will the reminders annoy my customers?', "You choose the timing and the wording. Start gentle: one note before the due date, one on the day and one a week later."],
        ['Is there a separate fee?', "Yes. Biller Genie is its own service with its own subscription. We list it in your quote next to your processing costs."],
        ['Is it worth it for a few invoices a month?', 'Maybe not. If you send a handful, the invoicing tools that come with your payment account may be enough. We can show you both.'],
      ]),
    ],
    'related' => ['quickbooks', 'xero', 'chargezoom'],
    'industry' => ['plug', 'Home Services', '/industries/home-services'],
    'cta' => ['Get paid without the follow-up calls.', 'without', "Tell us how many invoices you send and what you use for your books."],
  ],

  'chargezoom' => [
    'name' => 'Chargezoom',
    'icon' => 'mail',
    'search_title' => 'Chargezoom for QuickBooks and ERP billing | Impeccabyte',
    'meta' => 'Chargezoom adds pay links, a customer portal and automated collections to QuickBooks and larger accounting systems. See who it suits.',
    'eyebrow' => 'Invoicing',
    'heading' => 'For offices with a stack of open invoices.',
    'accent' => 'open',
    'intro' => "Chargezoom is built for businesses that bill other businesses. It works from the invoices already in your accounting system, gives customers an easy way to pay and helps your team keep after what's overdue.",
    'link2' => ['/solutions/interchange-plus', 'See interchange plus'],
    'sections' => [
      ['feature_grid', [
        'eyebrow' => 'What it does',
        'heading' => 'Less time on receivables',
        'items' => [
          $card('link', 'Pay links on invoices', 'Customers click and pay by card, ACH or eCheck.'),
          $card('user', 'A customer portal', 'They see what they owe and pay it without calling your office.'),
          $card('repeat', 'Recurring billing', 'Charge retainers, service plans and memberships on a schedule.'),
          $card('list-checks', 'Bulk payments', 'Run a batch of invoices together instead of keying them one by one.'),
          $card('briefcase', 'Business card data', 'It sends Level 2 and Level 3 details, which can lower the interchange cost on some business cards.'),
          $card('sparkles', 'An AI assistant', "Its assistant, AVA, writes the follow-ups. You can have it wait for your approval on everything it sends."),
        ],
      ]],
      ['comparison_table', [
        'eyebrow' => 'Compare',
        'heading' => 'Chargezoom or Biller Genie?',
        'columns' => ['Chargezoom', 'Biller Genie'],
        'items' => [
          $row('Works with', 'QuickBooks, NetSuite, Sage Intacct and Dynamics 365', 'QuickBooks and Xero'),
          $row('Often suits', 'Businesses that bill other businesses, with a billing team', 'Smaller offices and service companies'),
          $row('Paper invoices', 'Ask us', 'Yes, it can mail them'),
          $row('Following up', 'AI-written, with your approval if you want it', 'Reminders on a schedule you set'),
        ],
      ]],
      ['steps', [
        'eyebrow' => 'Getting started',
        'heading' => 'Start small, then turn up the automation',
        'items' => [
          $step('Clean up your customer list', 'Old email addresses are the main reason invoices go unread. Fix the top fifty first.'),
          $step('Add pay links', 'Let customers get used to paying online before you change how you follow up.'),
          $step('Then automate', 'Turn on reminders for one group of customers, read the replies, and expand from there.'),
        ],
      ]],
      $faqs('Chargezoom questions', [
        ['Which accounting systems does it work with?', "Its website lists QuickBooks, NetSuite, Sage Intacct and Dynamics 365. If you use something else, including Xero or FreshBooks, we'll confirm with Chargezoom first."],
        ['Can the AI send emails without me seeing them?', "Only if you let it. There's a mode where every message waits for your approval, and you can set that customer by customer."],
        ['Does it replace my accounting software?', 'No. Your books stay where they are. Chargezoom works on top of them.'],
        ['Does it cost extra?', 'Yes, it is a separate subscription. It goes in your quote as its own line.'],
      ]),
    ],
    'related' => ['quickbooks', 'biller-genie', 'paytrace'],
    'industry' => ['briefcase', 'Professional Services', '/industries/professional-services'],
    'cta' => ["Let's look at what's overdue.", 'overdue', "Tell us your accounting system and how many invoices you send in a month."],
  ],

  'authvia' => [
    'name' => 'Authvia',
    'icon' => 'message-circle',
    'search_title' => 'Text-to-pay with Authvia | Impeccabyte',
    'meta' => 'Send a payment request by text and let customers pay from their phone, with no app or login. How Authvia works, and who gets the most from it.',
    'eyebrow' => 'Text-to-pay',
    'heading' => 'Send a text. Get paid.',
    'accent' => 'text',
    'intro' => 'Authvia sends payment requests to the place your customers already look. They tap the message, pay by card, bank account or digital wallet, and get on with their day. There is no app to download and no password to forget.',
    'link2' => ['/solutions/on-the-go', 'See mobile payments'],
    'sections' => [
      ['steps', [
        'eyebrow' => 'How it works',
        'heading' => 'Three taps for your customer',
        'items' => [
          $step('You send a request', 'Enter the amount and a short note. It goes out by text, email, web chat or QR code.'),
          $step('They open it and pay', 'By card, ACH or a wallet such as Apple Pay.'),
          $step('Next time is easier', 'With their permission, the payment method is stored securely for next time.'),
        ],
      ]],
      ['feature_grid', [
        'eyebrow' => 'Where it helps',
        'heading' => 'Good for customers who are not standing in front of you',
        'items' => [
          $card('plug', 'Service calls', 'Text the total when the job is done, before the van leaves the driveway.', '/industries/home-services', 'Home services'),
          $card('zap', 'Repair shops', "Send the bill when the car is ready, so pickup is only a matter of keys.", '/industries/auto-repair', 'Auto repair'),
          $card('heart-pulse', 'Medical and dental offices', 'Send a balance after insurance pays its part, instead of mailing a statement.', '/industries/healthcare', 'Healthcare'),
          $card('phone', 'Phone orders', "Stop asking people to read card numbers aloud. Text them the request while you're on the line."),
        ],
      ]],
      ['callout', [
        'callout_variant' => 'info',
        'title' => 'Ask before you text',
        'text' => ib_html("<p>Business texts have rules about consent and opting out. Get permission when you collect the phone number, and keep health details out of the message. In a medical office, ask your compliance adviser before you start.</p>"),
      ]],
      $faqs('Text-to-pay questions', [
        ["How do customers know the text isn't a scam?", "Tell them it's coming. Say it at the counter or on the phone, use your business name in the message and send only what they expect."],
        ['Does it work with my current gateway?', "Authvia works through your gateway, and it supports a long list of processors. We check yours before you sign up."],
        ['Can I take a deposit this way?', 'Yes. Send the deposit amount first and the balance when the work is done.'],
        ['Do I need Authvia to text a payment link?', "Not always. SwipeSimple, for example, can text an invoice. Authvia makes sense when texting is a main way you collect."],
      ]),
    ],
    'related' => ['swipesimple', 'biller-genie', 'nmi'],
    'industry' => ['heart-pulse', 'Healthcare & Dental', '/industries/healthcare'],
    'cta' => ['Try it on your own phone.', 'own', "Ask us for a walk-through and we'll show you what your customers would see."],
  ],

];
