<?php
function lynik_course_role($product, $variation = 0) {
    $map = apply_filters('lynik_course_roles', [
        22 => 'basic_student', 25 => 'advanced_student', 23 => 'premium_student',
    ]);
    if ($product <= 0) return null;
    $role = $map[$variation] ?? $map[$product] ?? null;
    return in_array($role, lynik_student_roles(), true) ? $role : null;
}

function lynik_student_roles() {
    return ['basic_student', 'advanced_student', 'premium_student'];
}

function lynik_with_account_lock($email, $callback) {
    global $wpdb;
    $key = 'lynik_' . substr(hash('sha256', $wpdb->prefix . strtolower($email)), 0, 48);
    if ((int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 2)', $key)) !== 1) {
        return new WP_REST_Response(['error' => 'Account busy'], 503);
    }
    try {
        return $callback();
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key));
    }
}

function lynik_grant_course($user, $role, $paid) {
    if (!in_array($role, lynik_student_roles(), true) || !get_role($role)) return false;
    $expires = (new DateTimeImmutable('@' . $paid))->modify('+1 year')->getTimestamp();
    clean_user_cache($user->ID);
    $previous = (int) get_user_meta($user->ID, '_lynik_access_until', true);
    if ($expires < $previous || $expires <= time()) return true;
    if ($previous !== $expires && !update_user_meta($user->ID, '_lynik_access_until', $expires)) return false;
    foreach (array_merge(lynik_student_roles(), ['dostup_zakryt']) as $old) {
        if ($old !== $role && in_array($old, $user->roles, true)) $user->remove_role($old);
    }
    if (!in_array($role, $user->roles, true)) $user->add_role($role);
    return in_array($role, $user->roles, true);
}

function lynik_completed_order_access($order_id) {
    $order = wc_get_order($order_id);
    if (!$order || !$order->is_paid() || !$order->get_date_paid()) return;
    $user = $order->get_user();
    if (!$user) return;
    foreach ($order->get_items() as $item) {
        $role = lynik_course_role($item->get_product_id(), $item->get_variation_id());
        if (!$role) continue;
        $paid = $order->get_date_paid()->getTimestamp();
        return lynik_with_account_lock($user->user_email, function () use ($user, $role, $paid) {
            $current = get_user_by('id', $user->ID);
            return $current && lynik_grant_course($current, $role, $paid);
        });
    }
}

function change_student_roles_after_one_year() {
    $users = get_users([
        'role__in' => lynik_student_roles(),
        'meta_key' => '_lynik_access_until',
        'meta_value' => time(),
        'meta_compare' => '<=',
        'meta_type' => 'NUMERIC',
    ]);
    foreach ($users as $user) {
        lynik_with_account_lock($user->user_email, function () use ($user) {
            // A renewal may have finished while the cron query was running.
            clean_user_cache($user->ID);
            $expires = (int) get_user_meta($user->ID, '_lynik_access_until', true);
            if (!$expires || $expires > time()) return;
            $current = get_user_by('id', $user->ID);
            if (!$current) return;
            foreach (array_intersect(lynik_student_roles(), $current->roles) as $role) {
                $current->remove_role($role);
            }
            if (!$current->roles) $current->add_role('subscriber');
        });
    }
}

if (!wp_next_scheduled('check_students_for_expiration')) {
    wp_schedule_event(time(), 'daily', 'check_students_for_expiration');
}

// Хук задачи
add_action('check_students_for_expiration', 'change_student_roles_after_one_year');
