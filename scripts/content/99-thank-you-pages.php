<?php

/**
 * @file
 * The pages people land on after sending a form (2026-12-26).
 *
 * HubSpot redirects here once a form is sent. The redirect is set on each
 * form in HubSpot, so nothing on this site sends people here. The quote page
 * and one specialty page have the scheduler. The other specialty page is for
 * answers that need a review before a meeting.
 *
 * The redirect replaces HubSpot's own thank-you message, so both specialty
 * pages repeat who makes the final decision.
 *
 * Pages that already exist are left alone, so edits made in the admin are
 * kept. Safe to re-run. Run it with
 *   ./scripts/drush php:script scripts/content/99-thank-you-pages.php
 */

require_once dirname(__DIR__) . '/setup/_helpers.php';

$disclaimer = 'Sending this form is not an application or an approval. Maverick Payments and its sponsor banks make the final decision.';

$pages = [
  [
    'Quote request received',
    '/get-a-quote/thank-you',
    "Got it. Now let's get acquainted.",
    'acquainted',
    "This is where every merchant starts with us. Pick a time that works for you, and we'll talk through how you get paid today and what would make it easier.",
    '',
    [['meeting_scheduler', []]],
  ],
  [
    'Pick a time to talk',
    '/industries/specialty/pre-qualify/thank-you',
    "Thanks. Let's talk it through.",
    'talk',
    "Pick a time that works for you. We'll go over your business, answer your questions, and talk about next steps.",
    $disclaimer,
    [['meeting_scheduler', []]],
  ],
  [
    'Pre-qualification received',
    '/industries/specialty/pre-qualify/received',
    "Thanks. We've got it from here.",
    'here',
    "We'll review what you sent and get back to you by email.",
    $disclaimer,
    [],
  ],
];

foreach ($pages as [$title, $path, $heading, $accent, $body, $note, $sections]) {
  ib_page('landing_page', $title, $path, [
    ['hero', ['hero_variant' => 'centered', 'heading' => $heading, 'accent_word' => $accent, 'intro' => $body, 'note' => $note ?: NULL]],
    ...$sections,
  ], ['field_hide_from_search' => 1, 'field_meta_description' => $body]);
}

print "Thank-you pages are in place.\n";
