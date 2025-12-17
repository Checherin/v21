<?php
session_start();

// Удаляем все данные из сессии
session_unset();
session_destroy();

// Удаляем cookies
setcookie("user_id", "", time() -3600*24*30, '/');
setcookie("user_nickname", "", time() -3600*24*30, '/');

// Редирект на главную страницу
header('Location: ../guest/index.php');
exit();
?>