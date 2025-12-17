<form action="" method="POST" id="create_request_form" class="request_form">
    <div class="form_group">
        <label for="title">Название проекта:</label>
        <input type="text" id="title" name="title" maxlength="50" placeholder="Например: Кухонная мебель на заказ" required>
    </div>
    <div class="form_group">
        <label for="description">Описание проекта мебели:</label>
        <textarea id="description" name="description" rows="6" maxlength="1000"
        placeholder="Опишите какую мебель вы хотите заказать: размеры, материалы, пожелания по дизайну (убедительна просьба писать текст" required></textarea>
    </div>
    
    <button type="submit" name="create_request" class="form_submit_button">Отправить заявку</button>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
</form>