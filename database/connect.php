<?php

$conn = null;

$host = 'localhost';
$BD = 'ck278757_dekkodb';
$user = 'ck278757';
$password = 'admin';

try {
    $conn = new PDO("mysql:host=$host;dbname=$BD", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    echo 'Ошибка подключения! ' . $error->getMessage();
}

?>