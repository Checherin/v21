<!-- Мини-блок с информацией о пользователе -->
<div class="profile_info_mini">
    <h3>Ваши данные</h3>
    <div class="profile_data_mini">
        <p><b>Имя:</b><?php echo htmlspecialchars($user_name); ?></p>
        <p><b>Логин:</b><?php echo htmlspecialchars($user_nickname); ?></p>
        <p><b>Email:</b><?php echo htmlspecialchars($user_email); ?></p>
    </div>
</div>