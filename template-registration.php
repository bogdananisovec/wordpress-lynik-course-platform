<?php
/**
*Template name: Шаблон страницы регистрации
 */

get_header(); ?>

<main class="content">
    <h1>Регистрация</h1>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
        // Проверка данных
        $username = sanitize_text_field($_POST['username']);
        $email = sanitize_email($_POST['email']);
        $password = $_POST['password'];

        // Проверка на пустые поля
        if (empty($username) || empty($email) || empty($password)) {
            echo '<p>Пожалуйста, заполните все поля.</p>';
        } else {
            // Создание пользователя
            $userdata = array(
                'user_login'    => $username,
                'user_email'    => $email,
                'user_pass'     => $password,
                'role'          => 'subscriber', // Роль пользователя
            );

            $user_id = wp_insert_user($userdata);

            // Проверка на успешную регистрацию
            if (!is_wp_error($user_id)) {
                echo '<p>Регистрация прошла успешно. Вы можете войти в свою учетную запись.</p>';
            } else {
                echo '<p>Ошибка регистрации: ' . $user_id->get_error_message() . '</p>';
            }
        }
    }
    ?>

    <!-- Форма регистрации -->
    <form method="POST">
        <label for="username">Имя пользователя</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="register">Зарегистрироваться</button>
    </form>
</main>

<?php get_footer(); ?>
