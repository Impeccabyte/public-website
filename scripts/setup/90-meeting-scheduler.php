<?php

/**
 * @file
 * The "Meeting scheduler" section, "Hide from search engines" and small print
 * for heroes (2026-12-26).
 *
 * The section shows the HubSpot scheduling page inside a page. It has no
 * fields: the address is a site setting (HubSpot scheduler address, at
 * /admin/config/system/impeccabyte), so every scheduler changes together.
 * The meeting-scheduler component renders it.
 *
 * "Hide from search engines" adds noindex and keeps the page out of the XML
 * sitemap. impeccabyte_site_metatags_alter() and
 * impeccabyte_site_simple_sitemap_links_alter() apply it.
 *
 * Both are added to landing pages only, which is what the thank-you pages are.
 *
 * Heroes get an optional line of small print under the lead.
 *
 * Safe to re-run. Run it with
 *   ./scripts/drush php:script scripts/setup/90-meeting-scheduler.php
 * then export config.
 */

use Drupal\field\Entity\FieldConfig;

require_once __DIR__ . '/_helpers.php';

ib_paragraph_type('meeting_scheduler', 'Meeting scheduler', 'The HubSpot calendar for booking a meeting. Its address is in the Impeccabyte settings.');

$field = FieldConfig::loadByName('node', 'landing_page', 'field_sections');
$settings = $field->getSetting('handler_settings');
if (empty($settings['target_bundles']['meeting_scheduler'])) {
  $settings['target_bundles']['meeting_scheduler'] = 'meeting_scheduler';
  $field->setSetting('handler_settings', $settings)->save();
}

ib_field('node', 'landing_page', 'field_hide_from_search', 'boolean', 'Hide from search engines', [
  'description' => 'Asks search engines not to list this page and leaves it out of the sitemap. For pages people should only reach from a form or a link, such as a thank-you page.',
  'widget' => 'boolean_checkbox',
  'widget_settings' => ['display_label' => TRUE],
  'weight' => 91,
  'hide' => TRUE,
]);

ib_field('paragraph', 'hero', 'field_note', 'string', 'Small print', [
  'storage' => ['max_length' => 255],
  'description' => 'An optional small line under the lead, such as a disclaimer.',
  'weight' => 3,
]);

print "Meeting scheduler section and search and small print settings are in place.\n";
