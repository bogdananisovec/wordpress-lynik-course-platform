<?php
// Isolated domain checks. No external services or WordPress database.
function check($ok, $label) {
    if (!$ok) throw new RuntimeException($label);
    echo "PASS $label\n";
}
class WP_REST_Response {
    public function __construct(public $data, public $status) {}
}
class FakeStudent {
    public $ID = 7;
    public $user_email = 'student@example.test';
    public $user_registered = '2018-01-01';
    public $roles = ['customer'];
    function add_role($role) { $this->roles[] = $role; }
    function remove_role($role) { $this->roles = array_diff($this->roles, [$role]); }
}
$wpdb = new class {
    public $prefix = 'wp_';
    public $busy = false;
    function prepare($sql, $key) { return $sql; }
    function get_var($sql) { return $this->busy ? 0 : 1; }
};
$user = new FakeStudent();
$expires = 0;
$options = [];
$mails = 0;
function get_template_directory() { return __DIR__; }
function add_action() {}
function wp_next_scheduled() { return true; }
function clean_user_cache() {}
function get_users() { return [$GLOBALS['user']]; }
function get_user_by() { return $GLOBALS['user']; }
function get_role($role) { return $role; }
function get_user_meta() { return $GLOBALS['expires']; }
function update_user_meta($id, $key, $value) { return $GLOBALS['expires'] = $value; }
function get_option($key, $default) { return $GLOBALS['options'][$key] ?? $default; }
function update_option($key, $value) { return $GLOBALS['options'][$key] = $value; }
function sanitize_email($s) { return $s; }
function is_email($s) { return (bool) filter_var($s, FILTER_VALIDATE_EMAIL); }
function apply_filters($name, $value) { return $value; }
function lynik_send_receipt() { return ++$GLOBALS['mails'] > 1; }
require __DIR__ . '/../inc/course-access.php';
require __DIR__ . '/../inc/checkout.php';

$session = (object) [
    'mode' => 'payment', 'payment_status' => 'unpaid', 'currency' => 'eur',
    'customer_email' => $user->user_email, 'id' => 'sample',
    'metadata' => (object) ['product_id' => 23],
];
$event = (object) ['type' => 'checkout.session.completed', 'created' => time() - 300,
    'data' => (object) ['object' => $session]];
check(lynik_fulfil_checkout($event)->data['status'] === 'ignored' && !$expires, 'unpaid');
$session->payment_status = 'paid';
$wpdb->busy = true;
check(lynik_fulfil_checkout($event)->status === 503 && !$expires, 'concurrent purchase');
$wpdb->busy = false;
check(lynik_fulfil_checkout($event)->status === 503 && $mails === 1, 'mail failure');
$first = $expires;
check($expires === strtotime('+1 year', $event->created), 'expiry from purchase');
$event->created += 60;
check(lynik_fulfil_checkout($event)->status === 200 && $expires === $first, 'mail retry');
check(lynik_fulfil_checkout($event)->data['status'] === 'duplicate' && $mails === 2, 'duplicate');
change_student_roles_after_one_year();
check(in_array('premium_student', $user->roles), 'old account retains access');
$session->id = 'renewal';
$session->metadata->product_id = 999;
check(lynik_fulfil_checkout($event)->status === 422 && in_array('premium_student', $user->roles), 'unknown product');
$session->metadata->product_id = 23;
$event->type = 'checkout.session.async_payment_succeeded';
check(lynik_fulfil_checkout($event)->status === 200 && $expires > $first, 'renewal');
$expires = 0;
change_student_roles_after_one_year();
check(in_array('premium_student', $user->roles), 'missing purchase history');
$expires = time() - 1;
change_student_roles_after_one_year();
check(array_values($user->roles) === ['customer'], 'expiry preserves other roles');

function wc_get_order($id) {
    return new class {
        function is_paid() { return true; }
        function get_date_paid() { return new DateTimeImmutable('-1 day'); }
        function get_user() { return get_user_by('id', 7); }
        function get_items() { return [$this]; }
        function get_product_id() { return 22; }
        function get_variation_id() { return 25; }
    };
}
check(lynik_completed_order_access(1) && in_array('advanced_student', $user->roles), 'WooCommerce variation overrides parent');
