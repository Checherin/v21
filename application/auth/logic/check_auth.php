<?php
session_start();

// Проверка авторизации
function isLogin() {
    return isset($_SESSION['user_id']);
}

// Проверка роли администратора
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Проверка роли пользователя
function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

// Редирект если не авторизован
function GoLogin() {
    if (!isLogin()) {
        header('Location: ../../auth/login.php');
        exit();
    }
}

// Редирект если не админ
function FuckYouGuest() {
    if (!isAdmin()) {
        header('Location: ../../guest/index.php');
        exit();
    }
}
?>