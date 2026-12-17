<?php
/**
 * lynik functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package lynik
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function lynik_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on lynik, use a find and replace
		* to change 'lynik' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'lynik', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'lynik' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'lynik_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'lynik_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function lynik_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'lynik_content_width', 640 );
}
add_action( 'after_setup_theme', 'lynik_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function lynik_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'lynik' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'lynik' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'lynik_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function lynik_scripts() {
    // Стили
    wp_enqueue_style('lynik-google-fonts', 'https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:wght@100..700&display=swap', [], null);
    wp_enqueue_style('lynik-bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', [], null);
    wp_enqueue_style('lynik-inputmask-css', 'https://cdn.jsdelivr.net/npm/inputmask/dist/inputmask.min.css', [], null);
    wp_enqueue_style('lynik-main-style', get_template_directory_uri() . '/inc/css/main.css', [], null);

    // Скрипты
    wp_enqueue_script('lynik-jquery', 'https://code.jquery.com/jquery-3.7.1.min.js', [], null, true);
    wp_enqueue_script('lynik-inputmask', 'https://cdn.jsdelivr.net/npm/inputmask/dist/inputmask.min.js', ['jquery'], null, true);
    wp_enqueue_script('lynik-slick-slider', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', ['jquery'], null, true);
    wp_enqueue_script('lynik-jquery-validation', 'https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js', ['jquery'], null, true);
    wp_enqueue_script('lynik-bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', ['jquery'], null, true);
    wp_enqueue_script('lynik-main-script', get_template_directory_uri() . '/inc/js/main.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'lynik_scripts');



/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}



function create_custom_post_type() {
    register_post_type('lesson', [
        'labels' => [
            'name' => 'Уроки',
            'singular_name' => 'Урок',
            'add_new' => 'Добавить новый урок',
            'add_new_item' => 'Добавить новый урок',
            'edit_item' => 'Редактировать урок',
            'new_item' => 'Новый урок',
            'view_item' => 'Просмотреть урок',
            'search_items' => 'Искать уроки',
            'not_found' => 'Уроки не найдены',
            'not_found_in_trash' => 'В корзине уроков не найдено',
        ],
        'public' => true,
        'has_archive' => false,  // Убираем архив для типа записи
        'rewrite' => [
            'slug' => 'my-account',  // Здесь указываем путь, который будет использоваться для уроков
            'with_front' => false,    // Убираем префикс (если он был)
            'pages' => false,         // Отключаем пагинацию, если не нужно
        ],
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => ['title', 'editor', 'thumbnail'],
    ]);
}
add_action('init', 'create_custom_post_type');

// Создание таксономии для курса
function create_course_taxonomy() {
    // Курсы как таксономия
    register_taxonomy('course', 'lesson', [
        'labels' => [
            'name' => 'Курсы',
            'singular_name' => 'Курс',
            'search_items' => 'Искать курсы',
            'all_items' => 'Все курсы',
            'parent_item' => 'Родительский курс',
            'parent_item_colon' => 'Родительский курс:',
            'edit_item' => 'Редактировать курс',
            'update_item' => 'Обновить курс',
            'add_new_item' => 'Добавить новый курс',
            'new_item_name' => 'Новое название курса',
            'menu_name' => 'Курсы',
        ],
        'hierarchical' => true,  // Поддержка иерархии, как у категорий
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => ['slug' => 'courses'],
    ]);
}
add_action('init', 'create_course_taxonomy');

// Создание таксономии для модуля
function create_module_taxonomy() {
    // Модули как таксономия
    register_taxonomy('module', 'lesson', [
        'labels' => [
            'name' => 'Модули',
            'singular_name' => 'Модуль',
            'search_items' => 'Искать модули',
            'all_items' => 'Все модули',
            'parent_item' => 'Родительский модуль',
            'parent_item_colon' => 'Родительский модуль:',
            'edit_item' => 'Редактировать модуль',
            'update_item' => 'Обновить модуль',
            'add_new_item' => 'Добавить новый модуль',
            'new_item_name' => 'Новое название модуля',
            'menu_name' => 'Модули',
        ],
        'hierarchical' => true,  // Поддержка иерархии, как у категорий
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => ['slug' => 'modules'],
    ]);
}
add_action('init', 'create_module_taxonomy');




function mark_lesson_as_completed($user_id, $lesson_id) {
    // Получаем уже пройденные уроки
    $completed_lessons = get_user_meta($user_id, 'completed_lessons', true);
    if (!is_array($completed_lessons)) {
        $completed_lessons = [];
    }

    // Если урок еще не отмечен, добавляем его
    if (!in_array($lesson_id, $completed_lessons)) {
        $completed_lessons[] = $lesson_id;
        update_user_meta($user_id, 'completed_lessons', $completed_lessons);
    }
}


// Убираем стандартные вкладки WooCommerce из личного кабинета
function remove_woocommerce_account_tabs( $tabs ) {
    // Убираем ненужные вкладки
    unset($tabs['dashboard']); // Панель управления
    unset($tabs['orders']); // Заказы
    unset($tabs['downloads']); // Загрузки
    unset($tabs['edit-address']); // Адреса
    unset($tabs['payment-methods']); // Способы оплаты
    unset($tabs['edit-account']); // Редактировать аккаунт
    unset($tabs['customer-logout']); // Выход

    return $tabs;
}
add_filter( 'woocommerce_account_menu_items', 'remove_woocommerce_account_tabs' );
// Отключаем вывод стандартной информации
// Убираем ссылку редактирования внизу страницы
remove_action( 'wp_footer', 'edit_post_link' );
// Убираем заголовок страницы "Мой аккаунт"
remove_action( 'woocommerce_account_content', 'woocommerce_account_dashboard' );

// Администраторы после входа должны попадать в wp-admin, а не в кабинет ученика.
function lynik_redirect_admin_after_login( $redirect_to, $requested_redirect_to, $user ) {
    if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) ) {
        return admin_url();
    }

    return $redirect_to;
}
add_filter( 'login_redirect', 'lynik_redirect_admin_after_login', 999, 3 );

function lynik_redirect_admin_after_woocommerce_login( $redirect, $user ) {
    if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) ) {
        return admin_url();
    }

    return $redirect;
}
add_filter( 'woocommerce_login_redirect', 'lynik_redirect_admin_after_woocommerce_login', 999, 2 );

function lynik_redirect_admin_from_account_page() {
    if ( is_admin() || ! is_user_logged_in() || wp_doing_ajax() ) {
        return;
    }

    if ( function_exists( 'is_account_page' ) && is_account_page() && current_user_can( 'manage_options' ) ) {
        wp_safe_redirect( admin_url() );
        exit;
    }
}
add_action( 'template_redirect', 'lynik_redirect_admin_from_account_page', 1 );


function add_custom_roles() {
    add_role('basic_student', 'Базовый студент', array('read' => true));
    add_role('advanced_student', 'Продвинутый студент', array('read' => true));
    add_role('premium_student', 'Премиум студент', array('read' => true));
}
add_action('init', 'add_custom_roles');




add_action('woocommerce_order_status_completed', 'lynik_completed_order_access');





function custom_add_to_cart() {
    if (isset($_POST['product_id'])) {
        $product_id = absint($_POST['product_id']);
        $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
        $quantity = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;

        // Проверка, что вариация принадлежит товару
        if ($variation_id) {
            $product = wc_get_product($product_id);
            if (!$product || !$product->is_type('variable')) {
                wp_send_json_error(['message' => 'Товар не является вариативным']);
            }

            $variation = wc_get_product($variation_id);
            if (!$variation || $variation->get_parent_id() !== $product_id) {
                wp_send_json_error(['message' => 'Некорректная вариация']);
            }
        }

        // Добавление товара в корзину
        if ($variation_id) {
            $added = WC()->cart->add_to_cart($product_id, $quantity, $variation_id);
        } else {
            $added = WC()->cart->add_to_cart($product_id, $quantity);
        }

        if ($added) {
            wp_send_json_success(['message' => 'Товар добавлен в корзину']);
        } else {
            wp_send_json_error(['message' => 'Ошибка при добавлении товара']);
        }
    } else {
        wp_send_json_error(['message' => 'Некорректные данные']);
    }
}

add_action('wp_ajax_add_to_cart', 'custom_add_to_cart');
add_action('wp_ajax_nopriv_add_to_cart', 'custom_add_to_cart');





// Передаем AJAX-URL в скрипт
function enqueue_custom_cart_script() {
    wp_localize_script('jquery', 'wc_cart_params', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('wp_enqueue_scripts', 'enqueue_custom_cart_script');



add_action('wp_footer', 'disable_right_click_script');
function disable_right_click_script() {
    ?>
    <script>
    document.addEventListener('contextmenu', function(e) {
        const target = e.target;

        // Разрешаем правый клик по .docx
        if (target.closest('a') && target.closest('a').href.endsWith('.docx')) {
            return;
        }

        e.preventDefault();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === "F12" || (e.ctrlKey && e.shiftKey && ["I", "J", "C"].includes(e.key))) {
            e.preventDefault();
        }
    });
    </script>
    <?php
}





add_action('wp_ajax_complete_lesson', 'complete_lesson_callback');

function complete_lesson_callback() {
    $user_id = intval($_POST['user_id']);
    $lesson_id = intval($_POST['lesson_id']);

    if (!$user_id || !$lesson_id) {
        wp_send_json_error('Неверные данные');
    }

    $completed = get_user_meta($user_id, 'completed_lessons', true);
    if (!is_array($completed)) {
        $completed = [];
    }

    if (!in_array($lesson_id, $completed)) {
        $completed[] = $lesson_id;
        update_user_meta($user_id, 'completed_lessons', $completed);
    }

    wp_send_json_success();
}



function get_next_lesson($current_lesson_id, $user_id) {
    // Получаем текущего пользователя
    $current_user = wp_get_current_user();

    // Определяем курс в зависимости от роли
    if (in_array('basic_student', $current_user->roles)) {
        $user_course = 'basic-course'; // Название курса для "Базового студента"
    } elseif (in_array('advanced_student', $current_user->roles)) {
        $user_course = 'advanced-course'; // Название курса для "Продвинутого студента"
    } elseif (in_array('premium_student', $current_user->roles)) {
        $user_course = 'premium-course'; // Название курса для "Премиум студента"
    } else {
        return false; // Если курс не установлен
    }

    // Получаем все уроки текущего курса
    $args = array(
        'post_type' => 'lesson',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'course',
                'field'    => 'slug',
                'terms'    => $user_course,
            ),
        ),
        'orderby' => 'menu_order',
        'order' => 'ASC',
    );

    $lessons = get_posts($args);

    // Находим текущий урок и возвращаем следующий
    foreach ($lessons as $index => $lesson) {
        if ($lesson->ID == $current_lesson_id) {
            if (isset($lessons[$index + 1])) {
                return $lessons[$index + 1]->ID; // Возвращаем следующий урок
            } else {
                return false; // Это последний урок
            }
        }
    }

    return false; // Урок не найден
}
function my_enqueue_scripts() {
    wp_localize_script('lynik-main-script', 'ajax_data', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'user_id'  => get_current_user_id(),
    ]);
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts');






add_action('template_redirect', 'clear_cart_on_exit_checkout');
function clear_cart_on_exit_checkout() {
    // Проверяем, находимся ли мы на странице оформления заказа
    if (function_exists('WC') && WC()->session && is_checkout() && !is_order_received_page()) {
        // Устанавливаем сессию, которая указывает, что корзина должна быть очищена
        WC()->session->set('clear_cart_on_exit', true);
    }
}

add_action('wp_footer', 'clear_cart_on_checkout_exit');
function clear_cart_on_checkout_exit() {
    // Проверяем, если сессия установлена и находимся не на странице оформления заказа
    if (function_exists('WC') && WC()->session && WC()->cart && WC()->session->get('clear_cart_on_exit') && !is_checkout()) {
        WC()->cart->empty_cart();  // Очищаем корзину
        WC()->session->__unset('clear_cart_on_exit'); // Удаляем сессию
    }
}

add_filter('upload_mimes', 'allow_svg_upload');
function allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

// --- Woo: завершение заказа ---
add_action('woocommerce_thankyou', 'auto_complete_paid_order');
function auto_complete_paid_order($order_id) {
    if (!$order_id) return;
    $order = wc_get_order($order_id);
    if ($order && $order->get_status() === 'processing') {
        $order->update_status('completed');
    }
}

require_once __DIR__ . '/inc/course-access.php';
require_once __DIR__ . '/inc/receipt.php';
require_once __DIR__ . '/inc/checkout.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// --- Генерация PDF-сертификата ---
function generate_certificate_pdf($name) {
    if (!class_exists(Dompdf::class)) return false;
    $templatePath = get_template_directory() . '/stripe-pdf-invoice/certificate-template.html';
    if (!file_exists($templatePath)) return false;

    $html = file_get_contents($templatePath);

    $replacements = [
        '{{name}}' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        '{{date}}' => date('d.m.Y'),
        '{{background}}' => 'https://lynik.eu/wp-content/uploads/2025/04/photo_2025-03-04_18-02-01.jpg'
    ];
    

    foreach ($replacements as $key => $value) {
        $html = str_replace($key, $value, $html);
    }

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->render();

    return $dompdf->output();
}

// --- Роут и отправка сертификата ---
add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/send-certificate', [
        'methods' => 'POST',
        'callback' => 'send_certificate_pdf',
        'permission_callback' => '__return_true',
    ]);
});

function send_certificate_pdf(WP_REST_Request $request) {
    $params = $request->get_json_params();
    $name = sanitize_text_field($params['name'] ?? '');
    $email = sanitize_email($params['email'] ?? '');

    if (!$name || !$email) {
        return new WP_REST_Response(['message' => 'Name und E-Mail erforderlich.'], 400);
    }

    $pdf = generate_certificate_pdf($name);
    if (!$pdf) {
        return new WP_REST_Response(['message' => 'Fehler bei der PDF-Erstellung'], 500);
    }

    $subject = 'Ihr Zertifikat';
    $message = "Sehr geehrte/r {$name},\n\nanbei finden Sie Ihr Zertifikat im Anhang.\n\nMit freundlichen Grüßen,\nLynik Team";

    $sent = lynik_mail_pdf($email, $subject, $message, $pdf, 'certificate');

    if ($sent) {
        return new WP_REST_Response(['message' => 'Zertifikat erfolgreich gesendet!'], 200);
    } else {
        return new WP_REST_Response(['message' => 'Fehler beim E-Mail-Versand.'], 500);
    }
}

// Добавляем колонку "Дата регистрации" в список пользователей
add_filter('manage_users_columns', 'add_user_registered_column');
function add_user_registered_column($columns) {
    $columns['user_registered'] = 'Дата регистрации';
    return $columns;
}

// Заполняем колонку "Дата регистрации"
add_action('manage_users_custom_column', 'show_user_registered_column', 10, 3);
function show_user_registered_column($value, $column_name, $user_id) {
    if ('user_registered' === $column_name) {
        $user = get_userdata($user_id);
        return date('d.m.Y H:i', strtotime($user->user_registered));
    }
    return $value;
}

// Делаем колонку сортируемой
add_filter('manage_users_sortable_columns', 'make_user_registered_sortable');
function make_user_registered_sortable($sortable_columns) {
    $sortable_columns['user_registered'] = 'user_registered';
    return $sortable_columns;
}
