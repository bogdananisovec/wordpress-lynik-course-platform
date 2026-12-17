# Lynik — WordPress Course Platform

A custom beauty-studio website with course purchasing and restricted learning content.

[Deutsch](README.de.md) · [Developer portfolio](https://bohdan-anisovets.com/) · [View project](https://bohdan-anisovets.com/projects/lynik/)

![Project preview](docs/preview-1.webp)

![Project preview](docs/preview-2.webp)

## My contribution

I implemented the custom WordPress development, course-access workflow and frontend integration.

## Features

- Custom course and account templates with student roles.
- WooCommerce product/variation data used for Stripe Checkout.
- Webhook-based course-access assignment.
- PDF invoice generation and course email workflow.

## Stack and structure

WordPress, PHP, WooCommerce, Stripe PHP SDK, Dompdf, JavaScript

`inc/checkout.php` handles Stripe events, `inc/course-access.php` manages student roles and `inc/receipt.php` sends PDFs. `woocommerce/` contains template overrides; `stripe-pdf-invoice/` holds invoice rendering templates.

## Local setup

1. Install WordPress, WooCommerce and the ACF fields/content required by the templates.
2. Install the theme and run `composer install` in its directory.
3. Create demo course products/pages and configure the `lynik_course_roles` filter with product or variation IDs. Variations take priority. Defaults: 22 basic, 25 advanced, 23 premium.
4. Configure `LYNIK_STRIPE_SECRET_KEY` and `LYNIK_STRIPE_WEBHOOK_SECRET` only in the server environment, using a Stripe test account. `.env.example` documents names; WordPress does not load it automatically.

## Validation

Run `php tests/checkout.php` (PHP 8.2) for isolated checks with stubbed WordPress and mail services. Live Stripe payments, invoice rendering and concurrent database sessions require a separate test environment.

## Fulfilment

Subscribe to `checkout.session.completed` and `checkout.session.async_payment_succeeded`. Only paid EUR purchases grant a course role. Access lasts one year from the paid event. Backfill `_lynik_access_until` (Unix seconds) from verified purchase history for existing students. Accounts without a recorded expiry are skipped.

For a completed WooCommerce order, the first mapped course item sets the single course tier for the registered buyer. Guest orders and unpaid orders are skipped.

MySQL/MariaDB advisory locks serialize work per account. A non-autoloaded option per checkout session records access and mail progress. A retry after a mail failure skips the grant. If a process stops between mail acceptance and saving the final marker, duplicate mail remains possible. Configure WooCommerce's own new-account notification for customer registration.

## Scope of this public copy

This is a legacy integration example, not a production-ready payment package. Payments are unavailable without credentials; the public webhook checks signatures. Verify product mappings, legacy access dates and invoice requirements before deployment. Third-party libraries are installed through Composer; they are not authored by me.

This is a standalone portfolio source copy. Production databases, credentials, customer records and local runtime data are excluded. Third-party packages and assets retain their respective rights; their inclusion does not imply authorship.
