<form action="../auth/logic/login_process.php" method="POST">
    <div class="form-group">
        <label for="nickname">Логин:</label>
        <input type="text" id="nickname" name="nickname" required>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" name="login">Войти</button>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</form>