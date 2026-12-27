<?php

/**
 * @file
 * Moves the QuickBooks and Xero logos to files whose white parts are real
 * cut-outs. The earlier files used an SVG mask, which Safari can draw as a
 * solid block. The new files have new names, so browsers don't keep showing
 * a cached copy of the old ones.
 *
 * Safe to re-run: a logo already on its new file, or replaced in the admin,
 * is left alone. Run it with
 *   ./scripts/drush php:script scripts/content/98-cutout-logo-files.php
 */

use Drupal\Core\File\FileExists;
use Drupal\file\Entity\File;

$file_system = \Drupal::service('file_system');
$media_storage = \Drupal::entityTypeManager()->getStorage('media');
$changed = 0;
foreach (['QuickBooks' => 'quickbooks', 'Xero' => 'xero'] as $brand => $slug) {
  foreach ($media_storage->loadByProperties(['bundle' => 'image', 'name' => 'Integration logo: ' . $brand]) as $media) {
    $image = $media->get('field_media_image')->first();
    if ($image?->entity?->getFileUri() !== "public://integration-logos/$slug.svg") {
      continue;
    }
    $filename = $slug . '-cutout.svg';
    $uri = $file_system->saveData(file_get_contents(__DIR__ . '/assets/integration-logos/' . $filename), 'public://integration-logos/' . $filename, FileExists::Replace);
    $file = File::create(['uri' => $uri, 'status' => 1, 'uid' => 1]);
    $file->save();
    $media->set('field_media_image', ['target_id' => $file->id()] + $image->getValue());
    $media->save();
    // A new file renames the media item after it. The other scripts look the
    // logo up by its old name, so put that back.
    $media->setName('Integration logo: ' . $brand)->save();
    $changed++;
  }
}

print "Cut-out logo files: $changed updated.\n";
