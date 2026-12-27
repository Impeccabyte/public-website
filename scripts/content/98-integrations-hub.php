<?php

/**
 * @file
 * Turns the Integrations page into a directory of the pages under it
 * (2026-12-26): five groups of cards, each with the brand's logo and a link.
 *
 * It replaces the "Four kinds of connections" cards and the three logo rows
 * from 61-integrations.php, and the questions, which now have fuller answers
 * on the new pages. The hero and "Keep the POS you already have" keep their
 * photos; only the hero's wording changes.
 *
 * Runs after 98-home-integration-logos.php, which creates some of the logos.
 *
 * Safe to re-run: only a page that still has the old sections, in their old
 * order, changes. Run it with
 *   ./scripts/drush php:script scripts/content/98-integrations-hub.php
 */

require_once dirname(__DIR__) . '/setup/_helpers.php';

$node = ib_node_by_alias('/integrations');
$old = $node ? $node->get('field_sections')->referencedEntities() : [];
$heading = fn($section) => $section->hasField('field_heading') ? (string) $section->get('field_heading')->value : '';
$expected = [
  'Payments that talk to your other tools.',
  'Four kinds of connections',
  'Delivery orders, straight to your Clover',
  'Checkout plugins for the carts you know',
  'Sales that land in your books on their own',
  'Keep the POS you already have',
  'No surprises after you switch',
  'Integration questions',
];
if (array_slice(array_map($heading, $old), 0, 8) !== $expected) {
  print "The Integrations page is already a directory, or was edited; left as it is.\n";
  return;
}

$media_storage = \Drupal::entityTypeManager()->getStorage('media');
$groups = require __DIR__ . '/assets/integration-pages/index.php';
$cards = function (string $group) use ($groups, $media_storage): array {
  $items = [];
  foreach ($groups[$group] as $slug => [$name, $icon, $line, $logo]) {
    $media = $media_storage->loadByProperties(['bundle' => 'image', 'name' => $logo]);
    $has_page = (bool) ib_node_by_alias('/integrations/' . $slug);
    $items[] = ['_type' => 'feature_card', 'icon' => $icon, 'title' => $name, 'body' => $line]
      + ($media ? ['media' => ['target_id' => reset($media)->id()]] : [])
      + ['link' => $has_page ? ib_link('/integrations/' . $slug, 'See ' . $name) : ib_link('/get-a-quote', 'Ask us')];
  }
  return $items;
};
$ask = fn(string $title, string $line, string $path = '/get-a-quote', string $label = 'Ask us', string $icon = 'message-circle') => ['_type' => 'feature_card', 'icon' => $icon, 'title' => $title, 'body' => $line, 'link' => ib_link($path, $label)];
$faq = fn(string $question, string $answer) => ['_type' => 'faq_item', 'question' => $question, 'answer' => ib_html('<p>' . $answer . '</p>')];

$directory = [
  ['feature_grid', [
    'anchor' => 'delivery',
    'eyebrow' => 'Delivery apps',
    'heading' => 'Delivery orders, straight to your Clover',
    'intro' => "On Clover's restaurant plans, delivery orders land on the same screen as everything else and print in your kitchen.",
    'items' => $cards('delivery'),
  ]],
  ['feature_grid', [
    'anchor' => 'online-store',
    'eyebrow' => 'Online stores',
    'heading' => 'Take payments on the site you have',
    'intro' => 'Each platform has its own way in. We match the plugin to your site and run a test order with you.',
    'items' => array_merge($cards('stores'), [$ask('Built on something else?', "Some site builders only take their own payments. Tell us yours and we'll check.")]),
  ]],
  ['feature_grid', [
    'anchor' => 'accounting',
    'eyebrow' => 'Accounting and invoicing',
    'heading' => 'Get paid, and get it into your books',
    'intro' => 'Send the bill, take the payment and skip the retyping.',
    'items' => array_merge($cards('billing'), [$ask('Using another system?', "Tell us your accounting software or ERP. We'll check whether it connects.")]),
  ]],
  ['feature_grid', [
    'anchor' => 'gateways',
    'eyebrow' => 'Payment gateways',
    'heading' => 'The link between your sale and your bank',
    'intro' => 'A gateway carries card details from your website or office to the processor. You may be able to keep the one you have.',
    'items' => $cards('gateways'),
  ]],
  ['feature_grid', [
    'anchor' => 'pos',
    'eyebrow' => 'POS and payment apps',
    'heading' => 'At the counter and on the go',
    'intro' => 'Names and logos on this page belong to their owners.',
    'items' => array_merge($cards('pos'), [$ask('Card terminals', 'Dejavoo, PAX, Valor and more, for counters that just need a terminal.', '/hardware', 'See all hardware', 'credit-card')]),
  ]],
];
$questions = ['faq', [
  'heading' => 'Integration questions',
  'layout' => 'centered',
  'items' => [
    $faq('Do I have to replace what I use now?', "Usually not. We start with what you have and look for a way to connect it. If something has to change, we tell you before you sign."),
    $faq('Which delivery apps work with Clover?', '<a href="/integrations/doordash">DoorDash</a>, <a href="/integrations/uber-eats">Uber Eats</a> and <a href="/integrations/grubhub">Grubhub</a>, on Clover\'s restaurant plans. Each delivery service charges its own fees on its orders.'),
    $faq('Can I use my own merchant account with Shopify?', 'Yes, through a checkout partner such as OpenPath or Checkout Champ. Shopify may charge an extra fee, so we compare the total first. See <a href="/integrations/shopify">how it works with Shopify</a>.'),
    $faq('Does it sync with QuickBooks automatically?', 'It can. Some tools post each payment for you and others sync when you ask. <a href="/integrations/quickbooks">Compare the QuickBooks options</a>.'),
    $faq("What if my software isn't listed?", "Ask us. Many tools connect through a gateway even when they don't appear here. If something won't connect, we'll say so."),
    $faq('Do integrations cost extra?', "Some do. Separate apps, gateways and plugins can carry their own fee. We list the ones we know about in your quote."),
  ],
]];

// The hero keeps its photo.
$old[0]->set('field_intro', "Delivery apps, your online store, your accounting and the POS you already run. Find yours below to see how it works with your payments, and what to know before you connect it.");
$old[0]->set('field_link_secondary', ib_link('/integrations#delivery', 'Browse integrations'));
$old[0]->set('field_checklist', ['Delivery orders on your Clover', 'Plugins for major carts', 'Checked before you switch']);
$old[0]->save();

$keep = fn($section) => ['target_id' => $section->id(), 'target_revision_id' => $section->getRevisionId()];
$build = fn(array $section) => ib_paragraph($section[0], $section[1]);
$node->set('field_sections', array_merge(
  [$keep($old[0])],
  array_map($build, $directory),
  [$keep($old[5]), $keep($old[6]), $build($questions)],
  array_map($keep, array_slice($old, 8)),
));
$meta = 'Connect payments to DoorDash, Shopify, WooCommerce, QuickBooks and the POS you already use. We confirm every connection before you switch.';
if ($node->get('field_meta_description')->value === $meta) {
  $node->set('field_meta_description', 'See how DoorDash, Shopify, WooCommerce, QuickBooks, Clover and more work with your card payments, and what to check before you connect them.');
}
if ($node->get('field_search_title')->value === 'POS, delivery and accounting integrations | Impeccabyte') {
  $node->set('field_search_title', 'Payment integrations: POS, online and accounting | Impeccabyte');
}
$node->save();
foreach ([1, 2, 3, 4, 7] as $index) {
  $old[$index]->delete();
}
print "The Integrations page is now a directory.\n";
