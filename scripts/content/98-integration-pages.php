<?php

/**
 * @file
 * One page per integration, under /integrations (2026-12-26).
 *
 * The copy is in scripts/content/assets/integration-pages, with a README on
 * where each fact comes from. The rules it follows:
 *
 * - No prices, and no other company's setup times.
 * - Nothing that promises a connection for every business.
 * - Brand names in plain text and no brand logos on these pages, because some
 *   brands ask for that. The Integrations page shows the logos.
 * - Slim CD and KORONA POS have no page yet; see docs/to-confirm.md.
 *
 * Safe to re-run: a page that already exists at its address is left alone.
 * Run it with
 *   ./scripts/drush php:script scripts/content/98-integration-pages.php
 */

require_once dirname(__DIR__) . '/setup/_helpers.php';

$assets = __DIR__ . '/assets/integration-pages/';

// Used by the copy files.
$step = fn(string $title, string $body) => ['_type' => 'step', 'title' => $title, 'body' => $body];
$row = fn(string $label, string ...$cells) => ['_type' => 'table_row', 'label' => $label, 'cells' => $cells];
$card = fn(string $icon, string $title, string $body, string $path = '', string $label = '') => ['_type' => 'feature_card', 'icon' => $icon, 'title' => $title, 'body' => $body] + ($path ? ['link' => ib_link($path, $label)] : []);
$faqs = fn(string $heading, array $questions) => ['faq', [
  'heading' => $heading,
  'layout' => 'centered',
  'items' => array_map(fn(array $item) => ['_type' => 'faq_item', 'question' => $item[0], 'answer' => ib_html('<p>' . $item[1] . '</p>')], $questions),
]];
$devices = fn(array $slugs) => array_values(array_filter(array_map(fn(string $slug) => ($node = ib_node_by_alias('/hardware/' . $slug)) ? ['target_id' => $node->id()] : NULL, $slugs)));

$summaries = array_merge(...array_values(require $assets . 'index.php'));
$pages = [];
foreach (['delivery-and-stores', 'books-and-billing', 'gateways-and-pos'] as $file) {
  $pages += require $assets . $file . '.php';
}

$created = 0;
foreach ($pages as $slug => $page) {
  $alias = '/integrations/' . $slug;
  if (ib_node_by_alias($alias)) {
    continue;
  }
  $more = [];
  foreach ($page['related'] as $related) {
    [$name, $icon, $line] = $summaries[$related];
    $more[] = $card($icon, $name, $line, '/integrations/' . $related, 'See ' . $name);
  }
  [$icon, $label, $path] = $page['industry'];
  $more[] = $card($icon, $label, $path === '/solutions/interchange-plus' ? 'The pricing that passes card costs straight through.' : ($path === '/solutions/online' ? 'Gateways, hosted checkout and payment links.' : 'Setups, hardware and answers for your kind of business.'), $path, 'Learn more');
  $sections = array_merge(
    [['hero', [
      'hero_variant' => 'compact',
      'eyebrow' => $page['eyebrow'],
      'heading' => $page['heading'],
      'accent_word' => $page['accent'],
      'intro' => $page['intro'],
      'link' => ib_link('/get-a-quote', 'Check my setup'),
      'link_secondary' => ib_link(...$page['link2']),
      'show_breadcrumb' => 1,
    ]]],
    $page['sections'],
    [
      ['feature_grid', [
        'heading' => 'Where to go next',
        'intro' => 'Product names belong to their owners.',
        'items' => $more,
      ]],
      ['cta_band', [
        'heading' => $page['cta'][0],
        'accent_word' => $page['cta'][1],
        'body' => $page['cta'][2],
        'link' => ib_link('/get-a-quote', 'Check my setup'),
        'link_secondary' => ib_link('/integrations', 'All integrations'),
      ]],
    ],
  );
  ib_page('landing_page', $page['name'], $alias, $sections, [
    'field_meta_description' => $page['meta'],
    'field_search_title' => $page['search_title'],
  ]);
  $created++;
}

print "Integration pages: $created created.\n";
