<?php
/**
 * Шаблон для страницы отдельного урока
 */
get_header(); ?>


<?php
$current_user = wp_get_current_user();

// Разрешаем доступ только администраторам, базовым и продвинутым студентам
if (!array_intersect(['administrator', 'basic_student', 'advanced_student', 'premium_student'], $current_user->roles)) {
    wp_redirect(home_url());
    exit;
}
?>

<header class="header header-lk">
    <div class="container">
        <div class="logo"><a href="https://lynik.eu/my-account/"><img src="<?php echo get_template_directory_uri(); ?>/inc/img/logo.webp" alt="Logo-lk"></a></div>
        <div class="welcome">
            <h3>Добро пожаловать</h3>
            <p><?php echo wp_get_current_user()->display_name; ?></p>
        </div>
        <p><strong>Электронная почта:</strong><br> <?php echo wp_get_current_user()->user_email; ?></p>
    </div>
</header>

<div class="container">

    <a href="https://lynik.eu/my-account/" class="btn-back btn">← Alle Module</a>
    <main class="content">
        <?php
        $current_user = wp_get_current_user();
        $user_id = $current_user->ID;
        $lesson_id = get_the_ID();

        $completed_lessons = get_user_meta($user_id, 'completed_lessons', true);
        if (!is_array($completed_lessons)) {
            $completed_lessons = [];
        }
        $is_lesson_completed = in_array($lesson_id, $completed_lessons);
        $next_lesson = get_next_lesson($lesson_id, $user_id);

        if (have_posts()) :
            while (have_posts()) : the_post(); ?>
                <article class="lesson-details">
                <?php
// Получаем текущий пост (урок)
$lesson_id = get_the_ID();

// Получаем модули, связанные с этим уроком
$lesson_modules = get_the_terms($lesson_id, 'module');

if ($lesson_modules && !is_wp_error($lesson_modules)) :
    echo '<div class="lesson-modules">';
    echo '<strong>Modul:</strong> ';
    $module_names = wp_list_pluck($lesson_modules, 'name');
    echo implode(', ', $module_names);
    echo '</div>';
else :
    echo '<div class="lesson-modules"><strong>Modul:</strong> Nicht angegeben</div>';
endif;
?>
                    <h1><?php the_title(); ?></h1>

                    <?php
                    $video_url = get_field('lesson_video');
                    if ($video_url) : ?>
                        <div class="lesson-video">
                            <video id="lesson-video" controls controlsList="nodownload">
                                <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                                Ваш браузер не поддерживает видео тег.
                            </video>
                        </div>
                    <?php endif; ?>

                    <div class="lesson-description">
                        <?php the_content(); ?>
                    </div>

                    <?php if ($is_lesson_completed) : ?>
                        <div id="next-lesson-wrapper">
                            <?php
                            if ($next_lesson) :
                            ?>
                                <a href="<?php echo get_permalink($next_lesson); ?>" class="next-lesson-button">Zum nächsten Unterricht fortfahren</a>
                            <?php else : ?>
                                <p>Dies ist die letzte Unterrichtseinheit im Kurs.</p>
                            <?php endif; ?>
                        </div>

                    <?php else : ?>
                        <!-- Кнопка завершения урока всегда видна -->
                        <div id="complete-lesson-wrapper">
                            <button
                                id="complete-lesson"
                                data-lesson-id="<?php echo esc_attr($lesson_id); ?>"
                                data-next-lesson-url="<?php echo esc_url($next_lesson ? get_permalink($next_lesson) : ''); ?>"
                            >
                                Unterricht abschließen
                            </button>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endwhile;
        else :
            echo '<p>Unterricht nicht gefunden.</p>';
        endif;
        ?>
    </main>
</div>

<script>
    jQuery(document).ready(function($) {
        $(document).on('click', '#complete-lesson', function() {
            var $button = $(this);
            var lessonId = $button.data('lesson-id');
            var nextLessonUrl = $button.data('next-lesson-url');
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'complete_lesson',
                    lesson_id: lessonId,
                    user_id: '<?php echo $user_id; ?>'
                },
                success: function(response) {
                    if (response.success) {
                        if (nextLessonUrl) {
                            window.location.href = nextLessonUrl;
                            return;
                        }

                        window.location.reload();
                    }
                }
            });
        });
    });

    function goBack() {
        window.history.back();
    }
</script>

<?php get_footer(); ?>


<style>
.popup-overlay {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
}
.popup-overlay img {
    max-width: 90%;
    max-height: 90%;
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
}
</style>

<div class="popup-overlay" id="popupOverlay">
    <img src="" alt="Popup Image">
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('popupOverlay');
    const popupImg = popup.querySelector('img');

    document.querySelectorAll('.popup-image').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            popupImg.src = this.href;
            popup.style.display = 'flex';
        });
    });

    popup.addEventListener('click', function () {
        popup.style.display = 'none';
        popupImg.src = '';
    });
});
</script>
