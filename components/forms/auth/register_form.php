<form action="../auth/logic/register_process.php" method="POST">
    <div class="form-group">
        <label for="name">Имя:</label>
        <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
        <label for="nickname">Логин:</label>
        <input type="text" id="nickname" name="nickname" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password">
    </div>
    <div class="form-group">
        <label for="password_confirm">Подтвердите пароль:</label>
        <input type="password" id="password_confirm" name="password_confirm">
    </div>
    
    <button type="submit" name="register">Зарегистрироваться</button>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</form>