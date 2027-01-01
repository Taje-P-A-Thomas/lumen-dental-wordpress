# Lumen Dental Studio (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/lumen-dental-wordpress/actions/workflows/ci.yml/badge.svg)

A full WordPress block theme for **Lumen Dental Studio**, a modern dental clinic: treatment pages and a four-step online booking that knows each dentist's days, the length of each treatment and the bookings already made. It is a concept site: the clinic, team, prices and reviews are fictional, and every page says so. No paid plugins.

**Live site:** https://lumendental.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home: calm, modern dental care](docs/screenshots/home.jpg)<br>Home: calm, modern dental care | ![Book online: choose a treatment, a dentist and a time](docs/screenshots/book-online.jpg)<br>Book online: choose a treatment, a dentist and a time |
| ![Contact page with the check-your-status panel](docs/screenshots/status-check.jpg)<br>Contact page with the check-your-status panel | |

## Features

- A four-step booking: treatment, dentist (or first available), day and time, then contact details
- Times that respect treatment length, opening hours, lunch breaks, each dentist's working days and existing appointments, checked again on the server when the booking is sent, so two patients can't take the same slot
- Same-day urgent care slots and a live "next free time" card on the home page
- Treatment pages built from simple fields: steps, common questions and starting prices
- A team section with each dentist's qualifications, languages and days in the studio (initials portrait for anyone without a photo)
- An appointments inbox: Booked, Confirmed, Seen, Did not come, Cancelled; a cancel frees the time again
- A before and after slider, price list, reviews, a diary on the dashboard and clinic structured data
- A status check: every booking, order or message gets a reference (for example LUM-128) in its thank-you message and email, and visitors enter it with their email under the contact form to see where it stands
- An "at a glance" dashboard widget: for every list, how many are waiting, how many came in this week and in all
- Colours that mean the same thing everywhere: one main action colour for buttons, green for confirmed or done, amber for waiting, grey for closed, and red only for errors (all at WCAG AA contrast)

## Stack

WordPress block theme (full site editing) · PHP 7.4+ · JavaScript (vanilla) · CSS · MySQL · schema.org structured data · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** the whole `lumen/` block theme (templates, parts, patterns, styles, `theme.json`, scripts and every PHP file in `inc/`), and `mu-plugins/lumen-enhancements.php` (hidden footer social icons and an initials portrait for team members without a photo).
- **Stock (not in this repo's custom code):** WordPress itself, and `ipsum/`, the WordPress team's Ipsum theme (version 1.0), installed alongside as the shared base theme. Ipsum is not checked by PHPCS.

## Folder layout

```
lumen/                      the Lumen Dental Studio block theme
  functions.php              loads the code in inc/
  inc/
    clinic.php               loads the clinic code below
    clinic/                  treatments-and-team.php, booking-rules.php, booking-form.php,
                             cards.php, dashboard-and-seo.php
    core.php                 loads the shared core below
    core/                    shared core (nearly the same in all five showcase themes)
      setup.php              builds the demo site on activation
      settings.php           Business details screen (hours, contact, currency)
      fields.php             custom fields on posts
      blocks.php             dynamic blocks
      inbox.php, forms.php   working forms: dashboard inbox, REST endpoint, spam traps
      status-check.php       references and the visitor status check (POST /wp-json/<prefix>/v1/check)
      dashboard.php          the "at a glance" dashboard widget
      media.php, icons.php, helpers.php, seo.php
    content.php              the demo content built on activation
  templates/, parts/         block templates and template parts
  patterns/                  block patterns (page layouts)
  styles/, theme.json        colours, type and spacing
  assets/                    CSS, JavaScript, fonts and photos
ipsum/                       stock Ipsum theme (shared base, not custom)
mu-plugins/
  lumen-enhancements.php   site enhancements (loads on its own)
tests/                       PHP tests (php tests/run.php)
phpcs.xml.dist               PHPCS rules
composer.json, composer.lock PHPCS and the WordPress standard
```

## Install

1. Copy `lumen/` and `ipsum/` into `wp-content/themes/`.
2. Activate **Lumen Dental Studio** under Appearance > Themes. On activation it builds the whole demo site (pages, menu, sample content and photos).
3. Copy `mu-plugins/lumen-enhancements.php` into `wp-content/mu-plugins/`; it loads on its own.
4. Change opening hours, contact details and currency under **Business details** in the dashboard.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (block patterns, which only hold page layout, are left out) and that every file the theme loads by path exists.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
