<?php
session_start();
require_once '../../../database/connect.php';

// Получение данных из формы авторизации
if (isset($_POST['login'])) {
    $nickname = trim($_POST['nickname']);
    $password = $_POST['password'];
    
    // Валидация данных. Журнал ошибок
    $errors = [];
    
    // ПРОВЕРКА ДАННЫХ
    // Проверка логина
    if (empty($nickname)) {
        $errors[] = "Введите логин";
    }
    
    // Проверка пароля
    if (empty($password)) {
        $errors[] = "Введите пароль";
    }
    
    // Если есть ошибки, сохраняем их в сессию и производим редирект на страницу авторизации
    if (!empty($errors)) {
        $error_message = '';
        foreach ($errors as $error) {
            $error_message .= "• " . $error . "<br>";
        }
        $_SESSION['error'] = $error_message;
        header('Location: ../lgin.php');
        exit();
    }
    
    // Поиск пользователя в БД по nickname
    $dbh = $conn->prepare
    ("SELECT id, name, nickname, email, password, role FROM users WHERE nickname = :nickname");
    
    $dbh->execute(['nickname' => $nickname]);
    
    // Проверка существует пользователь или нет
    if ($dbh->rowCount() > 0) {
        $user = $dbh->fetch(PDO::FETCH_ASSOC);
        
        // Проверка правильности пароля
        if (password_verify($password, $user['password'])) {
            // Успешная авторизация - сохраняем данные в сессию. Пароль не нужен для сохранения
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_nickname'] = $user['nickname'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Редирект в зависимости от роли
            if ($user['role'] === 'admin') {
                header('Location: ../../admin/index.php');
            } else {
                header('Location: ../../user/profile.php');
            }
            exit();
        } else {
            // Неверный пароль
            $_SESSION['error'] = "Неверный пароль";
            header('Location: ../login.php');
            exit();
        }
    } else {
        // Пользователь не найден
        $_SESSION['error'] = "Неверный логин";
        header('Location: ../login.php');
        exit();
    }
}
?>