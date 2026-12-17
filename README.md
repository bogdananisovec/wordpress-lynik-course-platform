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

`functions.php` contains the checkout/access workflow; `woocommerce/` contains template overrides; `stripe-pdf-invoice/` holds invoice rendering templates.

## Local setup

1. Install WordPress, WooCommerce and the ACF fields/content required by the templates.
2. Install the theme and run `composer install` in its directory.
3. Create demo course products/pages and map their IDs in the access-role logic.
4. Configure `LYNIK_STRIPE_SECRET_KEY` and `LYNIK_STRIPE_WEBHOOK_SECRET` only in the server environment, using a Stripe test account. `.env.example` documents names; WordPress does not load it automatically.

## Validation

PHP and JavaScript syntax were checked. Live payments and invoice rendering were not exercised during publication.

## Scope of this public copy

This is a legacy integration example, not a production-ready payment package. Payments are unavailable without credentials; the public webhook checks signatures. Review idempotency, payment-state handling, product mappings and invoice requirements before deployment. Third-party libraries are installed through Composer; they are not authored by me.

This is a standalone portfolio source copy. Production databases, credentials, customer records and local runtime data are excluded. Third-party packages and assets retain their respective rights; their inclusion does not imply authorship.
