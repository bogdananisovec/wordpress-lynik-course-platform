<?php
// --- Stripe: Checkout Session ---
if (file_exists(get_template_directory() . '/vendor/autoload.php')) {
    require_once get_template_directory() . '/vendor/autoload.php';
}
if (class_exists('\Stripe\Stripe')) { \Stripe\Stripe::setApiKey(getenv('LYNIK_STRIPE_SECRET_KEY') ?: ''); }

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/create-checkout/', [
        'methods'             => 'POST',
        'callback'            => 'custom_create_stripe_checkout_session',
        'permission_callback' => '__return_true'
    ]);
});

function custom_create_stripe_checkout_session($request) {
    if (!function_exists('wc_get_product') || !class_exists('\Stripe\Stripe') || !getenv('LYNIK_STRIPE_SECRET_KEY') || !getenv('LYNIK_STRIPE_WEBHOOK_SECRET')) {
        return new WP_Error('demo_payments_disabled', 'Payments are not configured in this portfolio copy.', ['status' => 503]);
    }
    $params       = $request->get_json_params();
    $email = sanitize_email($params['email'] ?? '');
    if (!is_email($email)) return new WP_Error('invalid_email', 'Invalid email', ['status' => 400]);
    $variation_id = intval($params['variation_id'] ?? 0);

    // Определяем ID основного продукта и объект товара
    if ( $variation_id && get_post_type($variation_id) === 'product_variation' ) {
        $product_id = wp_get_post_parent_id($variation_id);
        $product    = wc_get_product( $variation_id );
    } else {
        $product_id = $variation_id;
        $product    = wc_get_product( $product_id );
    }

    if ( ! $product || ! $product->is_purchasable() || ! lynik_course_role($product_id, $variation_id) ) {
        return new WP_Error('invalid_product', 'Продукт не найден', ['status' => 400]);
    }

    // Получаем цену (например "10.99") и переводим в центы
    $price_decimal    = (float) $product->get_price();
    $amount_in_cents  = (int) round( $price_decimal * 100 );

    if ($amount_in_cents <= 0) return new WP_Error('invalid_price', 'Invalid price', ['status' => 400]);
    $YOUR_DOMAIN = get_site_url();

    try {
        $session = \Stripe\Checkout\Session::create([
            'mode'                            => 'payment',
            'locale'                          => 'de',
            'line_items'                      => [[
                'price_data' => [
                    'currency'    => 'eur',
                    'unit_amount' => $amount_in_cents,
                    'product_data'=> [
                        'name'     => $product->get_name(),
                        'tax_code' => 'txcd_20030000',
                    ],
                ],
                'quantity'   => 1,
            ]],
            'automatic_tax'                   => ['enabled' => true],
            'shipping_address_collection'     => ['allowed_countries' => ['DE']],
            'customer_email'                  => $email,
            'metadata'                        => [
                'product_name' => $product->get_name(),
                'variation_id'=> $variation_id,
                'product_id'  => $product_id,
            ],
            'success_url' => $YOUR_DOMAIN . '/danke/?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => $YOUR_DOMAIN . '/',
        ]);

        return ['url' => $session->url];

    } catch (Exception $e) {
        return new WP_Error('stripe_error', 'Checkout unavailable', ['status' => 500]);
    }
}

// --- Stripe: Webhook ---
add_action('rest_api_init', function () {
    register_rest_route('stripe', '/webhook', [
        'methods'             => 'POST',
        'callback'            => 'handle_stripe_webhook',
        'permission_callback' => '__return_true',
    ]);
});
function handle_stripe_webhook(WP_REST_Request $request) {
    $payload = $request->get_body();
    if (!getenv('LYNIK_STRIPE_SECRET_KEY') || !class_exists('\Stripe\Webhook') || !getenv('LYNIK_STRIPE_WEBHOOK_SECRET')) {
        return new WP_REST_Response(['error' => 'Payments are not configured'], 503);
    }
    try {
        $event = \Stripe\Webhook::constructEvent($payload, $request->get_header('stripe-signature'), getenv('LYNIK_STRIPE_WEBHOOK_SECRET'));
    } catch (\Exception $error) {
        return new WP_REST_Response(['error' => 'Invalid webhook signature'], 400);
    }

    if (!$event || !isset($event->type)) {
        return new WP_REST_Response(['error' => 'Invalid payload'], 400);
    }

    return lynik_fulfil_checkout($event);
}

function lynik_fulfil_checkout($event) {
    $session = $event->data->object ?? null;
    if (!in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)
        || ($session->payment_status ?? '') !== 'paid' || ($session->mode ?? '') !== 'payment') {
        return new WP_REST_Response(['status' => 'ignored'], 200);
    }

    $email = sanitize_email($session->customer_email ?? $session->customer_details->email ?? '');
    $product = (int) ($session->metadata->product_id ?? 0);
    $variation = (int) ($session->metadata->variation_id ?? 0);
    $paid = (int) ($event->created ?? 0);
    if (!is_email($email) || empty($session->id) || !$paid || ($session->currency ?? '') !== 'eur') {
        return new WP_REST_Response(['error' => 'Invalid checkout data'], 400);
    }

    // One session may produce multiple events. Serialize purchases per account.
    return lynik_with_account_lock($email, function () use ($session, $email, $product, $variation, $paid) {
        $key = 'lynik_checkout_' . hash('sha256', $session->id);
        $state = get_option($key, '');
        if ($state === 'sent') {
            return new WP_REST_Response(['status' => 'duplicate'], 200);
        }
        try {
            if ($state !== 'granted') {
                $role = lynik_course_role($product, $variation);
                if (!$role) {
                    return new WP_REST_Response(['error' => 'Course mapping required'], 422);
                }
                $user = get_user_by('email', $email);
                if (!$user) {
                    $id = wp_create_user($email, wp_generate_password(32), $email);
                    if (is_wp_error($id)) throw new RuntimeException();
                    $user = get_user_by('id', $id);
                }
                if (!$user || !lynik_grant_course($user, $role, $paid)) throw new RuntimeException();
                if (!update_option($key, 'granted', false)) throw new RuntimeException();
            }
            if (!lynik_send_receipt($session, $email) || !update_option($key, 'sent', false)) {
                throw new RuntimeException();
            }
            return new WP_REST_Response(['status' => 'success'], 200);
        } catch (Throwable $e) {
            return new WP_REST_Response(['error' => 'Fulfilment incomplete'], 503);
        }
    });
}
