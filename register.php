<?php
session_start();
$page_title = 'Регистрация — Корочки.есть';
$errors   = $_SESSION['registration_errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['registration_errors'], $_SESSION['old_data']);
include 'includes/header.php';
?>

<div class="auth-wrap" style="align-items:flex-start; padding-top:40px;">
    <div class="auth-card" style="max-width:500px;">
        <h1>Создать аккаунт</h1>
        <p class="auth-subtitle">Присоединитесь к платформе</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form action="register_handler.php" method="POST">
            <div class="form-group">
                <label for="full_name">ФИО</label>
                <input type="text" class="form-control" id="full_name" name="full_name" required
                    placeholder="Иванов Иван Иванович"
                    value="<?php echo htmlspecialchars($old_data['full_name'] ?? ''); ?>">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="login">Логин</label>
                        <input type="text" class="form-control" id="login" name="login" required
                            placeholder="mininum6chars"
                            value="<?php echo htmlspecialchars($old_data['login'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required
                            placeholder="8(999)123-45-67"
                            value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required
                    placeholder="example@mail.ru"
                    value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="Минимум 8 символов">
            </div>
            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Повторите пароль">
            </div>
            <button type="submit" class="btn btn-primary w-100" style="margin-top:8px;">
                <i class="fas fa-user-plus"></i> Зарегистрироваться
            </button>
        </form>

        <div class="divider"></div>
        <p class="auth-footer-text">Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
