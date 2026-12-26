# Impeccabyte marketing site (Drupal 11 in Docker)

The Impeccabyte marketing site, built from the approved wireframes in `design/wireframes/`.

## What is here

| Path | What it is |
|---|---|
| `docker-compose.yml`, `docker/Dockerfile`, `docker/php.ini` | Drupal 11 (PHP 8.4, Apache) and MariaDB |
| `scripts/setup.sh` | Builds, starts and installs the site from `config/sync`, then adds the first content. Safe to run again. |
| `scripts/drush` | Runs drush inside the container |
| `scripts/setup/` | Re-runnable scripts that build the site's structure, one per build phase |
| `scripts/content/` | Re-runnable scripts that add the first content |
| `scripts/favicon/build-icons.py` | Builds the favicon and touch icon from the logo mark |
| `scripts/claude-build.sh` | Opens Claude Code with the build prompt loaded |
| `CLAUDE.md` | Standing project rules Claude Code reads every session |
| `docs/BUILD_BRIEF.md` | The build plan: content model, page mapping, phases |
| `docs/KICKOFF_PROMPT.md` | The prompt that started the build |
| `design/wireframes/` | Source of the 9 screens plus header, footer and mobile boards |
| `web/themes/custom/impeccabyte/` | The theme: design tokens and one single directory component per design system component or page section |
| `web/modules/custom/impeccabyte_site/` | Site settings (show prices, contact details, disclosure), the recommended sort and the lead handlers |
| `web/modules/custom/impeccabyte_compare/` | The device compare toggle, tray and comparison page |
| `config/sync/` | Exported Drupal configuration |
| `private/` | Uploaded statements, local only, not committed |

## Quick start

You need Docker Desktop (or Docker Engine with Compose v2).

```bash
./scripts/setup.sh
```

The site runs at the port in `.env` (`WEB_PORT`, 8080 unless you change it). `setup.sh` prints a one-time admin login link and stores generated passwords in `.env`.

## Everyday commands

```bash
docker compose up -d        # start
docker compose down         # stop (data is kept)
./scripts/drush cr          # clear caches
./scripts/drush cex -y      # export config to config/sync
./scripts/drush uli         # new admin login link
docker compose down -v      # stop and delete the database and files (start over)
```

## Changing the site

Structure changes (content types, fields, views, forms) go in a script under `scripts/setup/`, and first content in a script under `scripts/content/`. Both kinds leave existing things alone, so they can be run again at any time:

```bash
./scripts/drush php:script scripts/setup/40-devices.php
./scripts/drush cex -y
```

A script only creates what is missing. To rebuild a view or form from its script, delete it first, run the script, then export. After a re-run, check `git status` and revert any URL pattern (`pathauto.pattern.*`) whose only change is its UUID.

## Prices

Merchant prices from the pricing playbook (November 2026) are loaded: the three program rates and monthly fees on Pricing, the chargeback fee, Clover's monthly fees and Reg-tier hardware prices. They are set by `scripts/content/96-pricing-programs.php` and the source content scripts.

The "Show prices" setting at `/admin/config/system/impeccabyte` is on in the exported config since 2026-11-23, after Maverick approved the merchant-facing pricing in writing and counsel reviewed the dual pricing wording. Untick it, run `./scripts/drush cex -y` and commit to hide every price again; while it is off each price shows "Pricing coming soon" with a Get a quote link.

## Leads

The Get a quote page and the statement review on Pricing show the HubSpot quote form in place of the Drupal forms, so those requests arrive in HubSpot, not in Drupal. The specialty industry pages and `/industries/specialty/pre-qualify` show the HubSpot specialty pre-qualification form the same way. The HubSpot account ID, region and form IDs, and the app's form IDs and address, are site settings (Embedded forms, at `/admin/config/system/impeccabyte`). The newsletter signup in the footer is a HubSpot form too, so signups arrive in HubSpot. Clear a HubSpot form ID to go back to the form it replaced: the app's quote or specialty form (`app.impeccabyte.com`), or the Drupal newsletter form. The app only serves its forms to impeccabyte.com, so a local site shows "This form can't be shown on this site" inside them.

Every page outside the admin also loads the HubSpot tracking code for the same account, so HubSpot records visits and ties them to the people who fill in its forms. "Load the HubSpot tracking code" in the same settings turns it off.

After a form is sent, HubSpot redirects to a thank-you page. That redirect is set on the form in HubSpot, not here:

| Page | For |
| --- | --- |
| `/get-a-quote/thank-you` | The quote form, on Get a quote and Pricing. Has the scheduler. |
| `/industries/specialty/pre-qualify/thank-you` | Specialty answers that can book a meeting right away. Has the scheduler. |
| `/industries/specialty/pre-qualify/received` | Specialty answers that need a review first. No scheduler. |

The scheduler is the "Meeting scheduler" page section. Its address is the "HubSpot scheduler address" in the same settings, so it changes in one place. The three pages have "Hide from search engines" ticked, which adds noindex and keeps them out of the sitemap.

Every form saves its submissions in Drupal (`/admin/structure/webform`). Each also has an Intercom handler and an Apollo placeholder, both off.

To turn Intercom on, put the access token in `.env` as `INTERCOM_ACCESS_TOKEN` and recreate the container, or add this to `web/sites/default/settings.local.php` inside the container:

```php
$settings['impeccabyte_intercom']['access_token'] = '...';
```

Then enable the "Intercom lead" handler on each form. The token is never stored in config. The Apollo handler does nothing yet; that account does not exist.

## Production

Production runs on a Vultr server behind Caddy, and every push to `main` deploys automatically. See [docs/DEPLOY.md](docs/DEPLOY.md).

## Before this goes anywhere public

The Docker setup above is for local development. `docker-compose.prod.yml` adds the production pieces: HTTPS through Caddy, read-only code and an optional password lock, with backups from `scripts/deploy.sh` and `scripts/server/backup.sh`. Mail delivery is not set up yet. Still to do for launch: fill every `[bracketed]` placeholder, replace the placeholder testimonials and customer stories with real, approved ones, and have the disclosure and pricing copy reviewed.
