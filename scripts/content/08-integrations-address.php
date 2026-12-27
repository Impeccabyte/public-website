<?php

/**
 * @file
 * Moves the Integrations page from /solutions/integrations to /integrations
 * (2026-12-26), so each integration's own page can sit under it, such as
 * /integrations/doordash.
 *
 * The page itself is kept: only its address changes. The old address
 * redirects (301), and links inside other pages follow. This runs before
 * 10-chrome.php and 61-integrations.php, which use the new address.
 *
 * Safe to re-run: once moved, it changes nothing. Run it with
 *   ./scripts/drush php:script scripts/content/08-integrations-address.php
 */

use Drupal\redirect\Entity\Redirect;

require_once dirname(__DIR__) . '/setup/_helpers.php';

$old = '/solutions/integrations';
$new = '/integrations';
$moved = FALSE;

$node = ib_node_by_alias($old);
if ($node && !ib_node_by_alias($new)) {
  // Pathauto would put the page back under /solutions, so it stays off.
  $path = $node->get('path')->first()->getValue();
  $node->set('path', ['alias' => $new, 'pid' => $path['pid'] ?? NULL, 'langcode' => $path['langcode'] ?? $node->language()->getId(), 'pathauto' => 0]);
  $node->save();
  $moved = TRUE;
}

// The Redirect module may have added this one itself when the address changed.
$redirects = \Drupal::entityTypeManager()->getStorage('redirect');
if (!ib_node_by_alias($old) && !$redirects->loadByProperties(['redirect_source__path' => ltrim($old, '/')])) {
  $redirect = Redirect::create(['status_code' => 301]);
  $redirect->setSource(ltrim($old, '/'));
  $redirect->setRedirect(ltrim($new, '/'));
  $redirect->setLanguage('und');
  $redirect->save();
}

// Links in page sections that still use the old address.
$links = 0;
$paragraphs = \Drupal::entityTypeManager()->getStorage('paragraph');
foreach (['field_link', 'field_link_secondary'] as $field) {
  $ids = $paragraphs->getQuery()->accessCheck(FALSE)->condition($field . '.uri', 'internal:' . $old . '%', 'LIKE')->execute();
  foreach ($paragraphs->loadMultiple($ids) as $paragraph) {
    $link = $paragraph->get($field)->first()->getValue();
    $link['uri'] = str_replace('internal:' . $old, 'internal:' . $new, $link['uri']);
    $paragraph->set($field, $link)->save();
    $links++;
  }
}

print $moved ? "Integrations moved to $new; $links links updated.\n" : "Integrations is at its new address; $links links updated.\n";
