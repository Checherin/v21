<?php
// application/admin/logic/edit_requests.php

// Одобряем
if (isset($_GET['request_accept'])) {
    $dbh = $conn->prepare("UPDATE requests SET status = 'accepted' WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_accept'])]);
}

// Отклоняем
if (isset($_GET['request_reject'])) {
    $dbh = $conn->prepare("UPDATE requests SET status = 'rejected' WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_reject'])]);
}

// Удаляем
if (isset($_GET['request_delete'])) {
    $dbh = $conn->prepare("DELETE FROM requests WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_delete'])]);
}
?>