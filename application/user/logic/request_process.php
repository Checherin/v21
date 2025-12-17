<?php
// Обработка создания заявки
// Этот файл подключается в profile.php, поэтому все необходимые зависимости уже загружены

if (isset($_POST['create_request'])) {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // функция для валидации
    $errors = ValidateRequest($title, $description);
    
    // Если есть ошибки
    if (!empty($errors)) {
        $error_message = '';
        foreach ($errors as $error) {
            $error_message .= "• " . $error . "<br>";
        }
        $_SESSION['error'] = $error_message;
        header('Location: ../user/profile.php#create_request_form');
        exit();
    }
    
    // Добавление заявки в БД
    $dbh = $conn->prepare("INSERT INTO requests (user_id, title, description, status) 
                        VALUES (:user_id, :title, :description, 'pending')");
    
    $dbh->execute([
        'user_id' => $user_id,
        'title' => $title,
        'description' => $description
    ]);
    
    if ($dbh->rowCount() > 0) {
        $_SESSION['success'] = "Заявка успешно создана!";
        header('Location: ../user/profile.php#my_requests');
        exit();
    } else {
        $_SESSION['error'] = "Ошибка при создании заявки";
        header('Location: ../user/profile.php');
        exit();
    }
}
?>