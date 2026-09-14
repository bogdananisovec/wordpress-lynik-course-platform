<?php
/**
 * Template name: Шаблон для страницы личного кабинета
 */
get_header(); ?>



<main class="content">
    <div class="account-dashboard">
        <div class="dashboard-content">
            <div class="account-left">
                <h1 class="available_lessons">Verfügbare Module</h1>
                <div class="modules-tabs">
                    <ul class="tabs">
                        <li class="tab-item active" data-module="all">Alle Module</li>
                        <?php
                        $modules = get_terms([
                            'taxonomy' => 'module',
                            'hide_empty' => false,
                        ]);
                        if ($modules && !is_wp_error($modules)) :
                            foreach ($modules as $module) :
                        ?>
                                <li class="tab-item" data-module="<?php echo $module->term_id; ?>">
                                    <?php echo $module->name; ?>
                                </li>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </div>
            </div>

            <div class="account-right">
                <div class="user-lessons">
                    <h2>Ihre Lektionen</h2>
                    <div class="lesson__wrapper">
                    <?php
                    $current_user = wp_get_current_user();
                    $user_id = $current_user->ID;

                    if (in_array('basic_student', $current_user->roles)) {
                        $user_course = 'basic-course';
                    } elseif (in_array('advanced_student', $current_user->roles)) {
                        $user_course = 'advanced-course';
                    } elseif (in_array('premium_student', $current_user->roles)) {
                        $user_course = 'premium-course';
                    } else {
                        $user_course = '';
                    }

                    $completed_lessons = get_user_meta($user_id, 'completed_lessons', true);
                    if (!is_array($completed_lessons)) {
                        $completed_lessons = [];
                    }

                    if ($user_course) {
                        $tax_query = [
                            [
                                'taxonomy' => 'course',
                                'field'    => 'slug',
                                'terms'    => $user_course,
                            ]
                        ];

                        $args = array(
                            'post_type' => 'lesson',
                            'posts_per_page' => -1,
                            'tax_query' => $tax_query,
                            'orderby' => 'menu_order',
                            'order' => 'ASC',
                        );
                    } else {
                        echo '<p>Der Kurs ist nicht installiert. Bitte wenden Sie sich an den Administrator.</p>';
                        $args = array();
                    }

                    $lesson_query = new WP_Query($args);

                    if ($lesson_query->have_posts()) :
                        $lesson_index = 0;
                        while ($lesson_query->have_posts()) : $lesson_query->the_post();
                            $lesson_id = get_the_ID();

                            $lesson_modules = get_the_terms($lesson_id, 'module');
                            $module_ids = [];
                            if ($lesson_modules && !is_wp_error($lesson_modules)) {
                                foreach ($lesson_modules as $module) {
                                    $module_ids[] = $module->term_id;
                                }
                            }

                            $is_lesson_completed = in_array($lesson_id, $completed_lessons);
                            $is_lesson_available = ($lesson_index === 0) || in_array($lesson_query->posts[$lesson_index - 1]->ID, $completed_lessons);

                            $lesson_class = $is_lesson_available ? '' : 'lesson-blocked';
                            ?>
                            <div class="lesson-item__wrapper" data-module-id="<?php echo implode(' ', $module_ids); ?>">
                                <div class="lesson-item <?php echo $lesson_class; ?>" data-module-id="<?php echo implode(' ', $module_ids); ?>">
                                    <div class="lesson-thumbnail">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <a href="<?php echo $is_lesson_available ? get_the_permalink() : 'javascript:void(0);'; ?>">
                                                <?php the_post_thumbnail('medium'); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <h2>
                                        <a href="<?php echo $is_lesson_available ? get_the_permalink() : 'javascript:void(0);'; ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <div class="lesson-modules">
                                        <?php
                                        if ($lesson_modules && !is_wp_error($lesson_modules)) :
                                            $module_names = wp_list_pluck($lesson_modules, 'name');
                                            echo '' . implode(', ', $module_names);
                                        else :
                                            echo '<strong>Модуль:</strong> Не указан';
                                        endif;
                                        ?>
                                    </div>
                                    <?php if ($is_lesson_available) : ?>
                                        <a class="lesson-btn btn" href="<?php the_permalink(); ?>">Lektion ansehen</a>
                                    <?php else : ?>
                                        <p class="lesson-blocked-message">Die Lektion ist gesperrt.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php
                            $lesson_index++;
                        endwhile;
                    else :
                        echo '<p>Die Lektionen für Ihren Kurs wurden noch nicht hinzugefügt.</p>';
                    endif;

                    wp_reset_postdata();
                    ?>

                    </div>

                </div>
            </div>
        </div>
    </div>
</main>


<?php
$current_user = wp_get_current_user();
$user_id = $current_user->ID;

if (in_array('basic_student', $current_user->roles)) :
    // Получаем все уроки для базового курса
    $all_lessons = get_posts([
        'post_type' => 'lesson',
        'numberposts' => -1,
        'tax_query' => [
            [
                'taxonomy' => 'course',
                'field' => 'slug',
                'terms' => 'basic-course'
            ]
        ],
        'orderby' => 'menu_order',
        'order' => 'ASC'
    ]);

    $completed_lessons = get_user_meta($user_id, 'completed_lessons', true);
    if (!is_array($completed_lessons)) $completed_lessons = [];

    $last_lesson = end($all_lessons);
    $show_certificate_form = $last_lesson && in_array($last_lesson->ID, $completed_lessons);

    if ($show_certificate_form) :
?>

<form id="certificate-form" style="max-width:400px;margin:50px auto;text-align:center;">
    <h2>Zertifikat anfordern</h2>
    <input type="text" id="cert-name" placeholder="Ihr Name" required style="width:100%;padding:10px;margin:10px 0;" />
    <input type="email" id="cert-email" placeholder="Ihre E-Mail" required style="width:100%;padding:10px;margin:10px 0;" />
    <button type="submit" style="padding:10px 20px;">Zertifikat erhalten</button>
</form>

<script>
document.getElementById('certificate-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('cert-name').value;
    const email = document.getElementById('cert-email').value;

    fetch('/wp-json/custom/v1/send-certificate', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ name: name, email: email })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message || 'Gesendet!');
    })
    .catch(err => {
        console.error(err);
        alert('Fehler beim Senden.');
    });
});
</script>

<?php
    endif;
endif;
?>



<script>
    jQuery(document).ready(function($) {
        $('.tab-item').click(function() {
            $('.tab-item').removeClass('active');
            $(this).addClass('active');

            var moduleId = $(this).data('module');

            $('.lesson-item__wrapper').each(function() {
                var lessonModules = $(this).data('module-id').toString().split(' ');
                if (moduleId === 'all' || lessonModules.indexOf(moduleId.toString()) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    });
</script>