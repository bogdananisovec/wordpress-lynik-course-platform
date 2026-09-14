<?php
/* Template Name: Custom Lost Password */

get_header(); ?>

<div class="lost-password-container">
    <h2>Восстановление пароля</h2>
    <p>Введите ваш адрес электронной почты, и мы отправим вам инструкции по восстановлению пароля.</p>
    
    <form method="post" action="<?php echo esc_url(wp_lostpassword_url()); ?>">
        <label for="user_login">Электронная почта или логин</label>
        <input type="text" name="user_login" id="user_login" required>
        
        <input type="submit" value="Восстановить пароль">
    </form>
</div>

<?php get_footer(); ?>
