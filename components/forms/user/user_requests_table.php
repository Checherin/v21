<?php
// Вывод заявок пользователя
$dbh = $conn->prepare("SELECT * FROM requests WHERE user_id = :user_id ORDER BY created_at DESC");
$dbh->execute(['user_id' => $user_id]);

if ($dbh->rowCount() > 0) {
    $applications = $dbh->fetchAll(PDO::FETCH_ASSOC);

    echo '<br>';
    echo '<h2 class="flex">Ваши заявки</h2>';
    echo '<div class="flex">';
    echo '<table>';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Название проекта</th>
                <th>Описание</th>
                <th>Дата создания</th>
                <th>Статус</th>
            </tr>
          </thead>';
    
    foreach ($applications as $app) {
        echo '<tr>';
        echo '<td>' . htmlentities($app['id']) . '</td>';
        echo '<td>' . htmlentities($app['title']) . '</td>';
        echo '<td>' . htmlentities(mb_substr($app['description'], 0, 1000)) . '</td>';
        echo '<td>' . date('d.m.Y H:i', strtotime($app['created_at'])) . '</td>';

        // Покрасим статус
        if ($app['status'] == 'pending') {
            echo '<td style="background:rgba(238, 255, 0, 0.47)">На рассмотрении</td>';
        } else if ($app['status'] == 'accepted') {
            echo '<td style="background:rgba(78, 248, 89, 0.45)">Одобрено</td>';
        } else if ($app['status'] == 'rejected') {
            echo '<td style="background:rgba(252, 120, 120, 0.45)">Отклонено</td>';
        } else {
            echo '<td>Неизвестно</td>';
        }

        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
} else {
    echo '<p style="text-align:center;">У вас пока нет заявок.</p>';
}

echo "<link rel='stylesheet' href='../../css/tables/tables.css'>";
?>