<?php
session_start();
$page_title = 'Вход — Корочки.есть';
$error   = $_SESSION['login_error'] ?? '';
$success = $_SESSION['registration_success'] ?? '';
unset($_SESSION['login_error'], $_SESSION['registration_success']);
include 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="auth-card">
        <h1>С возвращением</h1>
        <p class="auth-subtitle">Войдите в свой аккаунт</p>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login_handler.php" method="POST">
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" class="form-control" id="login" name="login" required placeholder="Введите логин">
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary w-100" style="margin-top:8px;">
                <i class="fas fa-arrow-right-to-bracket"></i> Войти
            </button>
        </form>

        <div class="divider"></div>
        <p class="auth-footer-text">
            Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
