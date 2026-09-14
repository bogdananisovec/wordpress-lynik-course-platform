
<?php
/**
 *Template name: Шаблон для страницы уроков с фильтрацией по модулям (в виде табов)
 */
get_header(); ?>

<?php
// Получаем текущего пользователя
$current_user = wp_get_current_user();

// Проверяем роль пользователя
if (in_array('basic_student', $current_user->roles)) {
    // Если роль "basic_student", показываем уроки для базового тарифа
    $args = array(
        'post_type' => 'lesson',
        'tax_query' => array(
            array(
                'taxonomy' => 'module',
                'field'    => 'slug',
                'terms'    => 'basic-module',
            ),
        ),
    );
} elseif (in_array('advanced_student', $current_user->roles)) {
    // Если роль "advanced_student", показываем уроки для продвинутого тарифа
    $args = array(
        'post_type' => 'lesson',
        'tax_query' => array(
            array(
                'taxonomy' => 'module',
                'field'    => 'slug',
                'terms'    => 'advanced-module',
            ),
        ),
    );
} elseif (in_array('premium_student', $current_user->roles)) {
    // Если роль "premium_student", показываем уроки для премиум тарифа
    $args = array(
        'post_type' => 'lesson',
        'tax_query' => array(
            array(
                'taxonomy' => 'module',
                'field'    => 'slug',
                'terms'    => 'premium-module',
            ),
        ),
    );
} else {
    // Для остальных пользователей показываем уроки для базового тарифа
    $args = array(
        'post_type' => 'lesson',
        'tax_query' => array(
            array(
                'taxonomy' => 'module',
                'field'    => 'slug',
                'terms'    => 'basic-module',
            ),
        ),
    );
}


// Запрос уроков
$lesson_query = new WP_Query($args);

if ($lesson_query->have_posts()) :
    while ($lesson_query->have_posts()) : $lesson_query->the_post();
        // Выводим уроки
        the_title('<h2>', '</h2>');
        the_content();
    endwhile;
else :
    echo 'Уроки не найдены';
endif;

wp_reset_postdata();
?>


<!-- Здесь выводится контент страницы с уроками -->
<main class="content">
    <h1>Все уроки</h1>

    <div class="modules-tabs">
        <ul class="tabs">
            <li class="tab-item active" data-module="all">Все модули</li>
            <?php
            // Получаем все доступные модули
            $modules = get_terms([
                'taxonomy' => 'module',
                'hide_empty' => false, // Показывать даже пустые модули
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

    <div class="lessons-list">
        <?php
        // Настройки запроса
        $args = [
            'post_type' => 'lesson',   // Тип записи 'lesson'
            'posts_per_page' => -1,    // Показываем все уроки
        ];

        // Если выбран фильтр модуля
        if (isset($_GET['module_filter']) && !empty($_GET['module_filter'])) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'module',
                    'field' => 'term_id',
                    'terms' => $_GET['module_filter'],
                    'operator' => 'IN',
                ],
            ];
        }

        // Создаем новый WP_Query
        $lessons = new WP_Query($args);

        // Проверка, есть ли уроки
        if ($lessons->have_posts()) :
            while ($lessons->have_posts()) : $lessons->the_post();
                ?>
                <div class="lesson-item" data-module-id="<?php
                    // Получаем ID всех модулей, связанных с уроком
                    $lesson_modules = get_the_terms(get_the_ID(), 'module');
                    $module_ids = [];
                    if ($lesson_modules && !is_wp_error($lesson_modules)) {
                        foreach ($lesson_modules as $module) {
                            $module_ids[] = $module->term_id;
                        }
                    }
                    echo implode(' ', $module_ids); // Добавляем ID модулей в data атрибут
                ?>">
                    <!-- Превью (миниатюра) урока -->
                    <div class="lesson-thumbnail">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); // Размер миниатюры, можно настроить ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Заголовок урока -->
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>


                    <!-- Вывод модулей (таксономия) -->
                    <div class="lesson-modules">
                        <?php
                        $modules = get_the_terms(get_the_ID(), 'module');
                        if ($modules && !is_wp_error($modules)) :
                            $module_names = wp_list_pluck($modules, 'name');
                            echo '<strong>Модуль:</strong> ' . implode(', ', $module_names);
                        else :
                            echo '<strong>Модуль:</strong> Не указан';
                        endif;
                        ?>
                    </div>
                </div>
                <?php
            endwhile;
        else :
            echo '<p>Уроки пока не добавлены.</p>';
        endif;

        // Сбрасываем данные поста после запроса
        wp_reset_postdata();
        ?>
    </div>
</main>

<?php get_footer(); ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Выбираем все элементы табов
        const tabs = document.querySelectorAll('.tab-item');
        const lessons = document.querySelectorAll('.lesson-item');

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Активируем выбранный таб
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                // Получаем ID модуля
                const moduleId = tab.getAttribute('data-module');

                // Показываем/скрываем уроки в зависимости от выбранного модуля
                lessons.forEach(lesson => {
                    if (moduleId === 'all' || lesson.getAttribute('data-module-id').includes(moduleId)) {
                        lesson.style.display = 'block'; // Показываем урок
                    } else {
                        lesson.style.display = 'none'; // Скрываем урок
                    }
                });
            });
        });
    });
</script>

<style>
    .tabs {
        list-style-type: none;
        padding: 0;
        margin: 0;
        display: flex;
    }

    .tab-item {
        padding: 10px 20px;
        margin-right: 10px;
        background-color: #f0f0f0;
        cursor: pointer;
        border-radius: 5px;
    }

    .tab-item.active {
        background-color: #0073e6;
        color: white;
    }

    .lesson-item {
        display: block;
        margin-bottom: 20px;
    }
</style>
