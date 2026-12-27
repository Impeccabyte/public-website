<?php

/**
 * @file
 * Adds software and gateway logos to Home's scrolling logo strip, next to the
 * hardware and gateways from 25-partner-logos.php, and updates the strip's
 * wording to match.
 *
 * Logos already on the Online and Integrations pages are reused. The rest are
 * created from scripts/content/assets/partner-logos. New logos alternate with
 * the ones already there, so visitors see both kinds without waiting for the
 * strip to come around.
 *
 * Safe to re-run: an existing logo is left alone, a strip that already shows
 * any of the new logos is not changed, and wording edited in the admin is
 * kept. Run it with
 *   ./scripts/drush php:script scripts/content/98-home-integration-logos.php
 */

use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\file\Entity\File;
use Drupal\media\Entity\Media;

require_once dirname(__DIR__) . '/setup/_helpers.php';

// In display order. A string is the name of a logo another script created; an
// array is [brand, file, width, height], sized to the artwork's proportions.
$logos = [
  ['Shopify', 'shopify.svg', 304, 87],
  'Integration logo: QuickBooks',
  ['KORONA POS', 'korona-pos.png', 1176, 330],
  'Integration logo: WooCommerce',
  ['Biller Genie', 'biller-genie.svg', 1284, 590],
  'Integration logo: Xero',
  ['WordPress', 'wordpress.svg', 1663, 339],
  'Gateway logo: accept.blue',
  ['Chargezoom', 'chargezoom-logo.svg', 250, 33],
  'Integration logo: BigCommerce',
  ['Authvia', 'authvia.png', 474, 90],
];

$file_system = \Drupal::service('file_system');
$directory = 'public://partner-logos';
$file_system->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
$media_storage = \Drupal::entityTypeManager()->getStorage('media');

$new_ids = [];
foreach ($logos as $logo) {
  $name = is_array($logo) ? 'Partner logo: ' . $logo[0] : $logo;
  $existing = $media_storage->loadByProperties(['bundle' => 'image', 'name' => $name]);
  $media = reset($existing);
  if (!$media && is_array($logo)) {
    [$brand, $filename, $width, $height] = $logo;
    $uri = $file_system->saveData(file_get_contents(__DIR__ . '/assets/partner-logos/' . $filename), $directory . '/' . $filename, FileExists::Replace);
    $file = File::create(['uri' => $uri, 'status' => 1, 'uid' => 1]);
    $file->save();
    $media = Media::create([
      'bundle' => 'image',
      'name' => $name,
      'uid' => 1,
      'status' => 1,
      'field_media_image' => ['target_id' => $file->id(), 'alt' => $brand, 'width' => $width, 'height' => $height],
    ]);
    $media->save();
  }
  if ($media) {
    $new_ids[] = $media->id();
  }
  else {
    print "Skipped \"$name\": not found.\n";
  }
}

$home = ib_node_by_alias('/home');
$changed = FALSE;
foreach ($home ? $home->get('field_sections')->referencedEntities() : [] as $section) {
  if ($section->bundle() !== 'logo_strip') {
    continue;
  }
  $current = array_column($section->get('field_logos')->getValue(), 'target_id');
  if (array_intersect($current, $new_ids)) {
    continue;
  }
  $mixed = [];
  for ($i = 0; $i < max(count($current), count($new_ids)); $i++) {
    foreach ([$current, $new_ids] as $list) {
      if (isset($list[$i])) {
        $mixed[] = ['target_id' => $list[$i]];
      }
    }
  }
  $section->set('field_logos', $mixed);
  if ($section->get('field_intro')->value === 'Hardware and partners we set up:') {
    $section->set('field_intro', 'Hardware and software we can connect:');
  }
  $section->save();
  $changed = TRUE;
}
if ($changed) {
  $home->save();
}

print $changed ? count($new_ids) . " logos added to Home's strip.\n" : "Home's strip already has the integration logos.\n";
