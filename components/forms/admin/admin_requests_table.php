<?php
// Получаем все заявки
$dbh = $conn->prepare("SELECT requests.*, users.name as user_name, users.email as user_email 
                       FROM requests 
                       JOIN users ON requests.user_id = users.id 
                       ORDER BY requests.created_at DESC");
$dbh->execute([]);

if ($dbh->rowCount() > 0) {
    $requests = $dbh->fetchAll(PDO::FETCH_ASSOC);

    echo '<br>';
    echo '<h1 class="flex">Таблица заявок</h1>';
    echo '<div class="flex">';
    echo '<table>';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Email</th>
                <th>Название проекта</th>
                <th>Описание</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действия</th>
                <th>Удалить</th>
            </tr>
          </thead>';

    foreach ($requests as $req) {
        echo '<tr>';
        echo '<td>' . htmlentities($req['id']) . '</td>';
        echo '<td>' . htmlentities($req['user_name']) . '</td>';
        echo '<td>' . htmlentities($req['user_email']) . '</td>';
        echo '<td>' . htmlentities($req['title']) . '</td>';
        echo '<td>' . htmlentities(mb_substr($req['description'], 0, 100)) . '</td>';
        echo '<td>' . date('d.m.Y H:i', strtotime($req['created_at'])) . '</td>';

        // Покрасим статус
        if ($req['status'] == 'pending') {
            echo '<td style="background:rgb(238, 255, 0)">На рассмотрении</td>';
        } else if ($req['status'] == 'accepted') {
            echo '<td style="background:rgb(78, 248, 90)">Одобрено</td>';
        } else if ($req['status'] == 'rejected') {
            echo '<td style="background:rgb(252, 120, 120)">Отклонено</td>';
        } else {
            echo '<td>Неизвестно</td>';
        }

        echo '<td>
                <div class="button-container">
                    <a style="text-decoration:none" href="?request_accept=' . $req['id'] . '">
                        <button class="gbutton-container">Одобрить</button>
                    </a>
                    <a style="text-decoration:none" href="?request_reject=' . $req['id'] . '">
                        <button class="rbutton-container">Отклонить</button>
                    </a>
                </div>
              </td>';

        echo '<td>
                <a style="text-decoration:none" href="?request_delete=' . $req['id'] . '" onclick="return confirm(\'Подтверди удаление заявки\')">
                    <button class="dbutton-container">Удалить</button>
                </a>
              </td>';

        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
    echo '<br>';
} else {
    echo '<br>';
    echo 'Заявки не найдены';
}

echo "<link rel='stylesheet' href='../../css/tables/tables.css'>";
?>