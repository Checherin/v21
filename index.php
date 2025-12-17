<?php
// index.php (корень проекта)
session_start();

// Проверяем авторизацию и роль
$is_login = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Выполняем редирект в зависимости от роли пользователя
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        // Админ - идет в админ-панель
        header('Location: ./application/admin/index.php');
    } else {
        // Пользователь - идет в свой профиль
        header('Location: ./application/user/profile.php');
    }
} else {
    // Гость - идет на главную страницу
    header('Location: ./application/guest/index.php');
}
exit();
?>