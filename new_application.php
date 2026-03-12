<?php
session_start();
$page_title = 'Новая заявка — Корочки.есть';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
require_once 'php/application_functions.php';
$payment_methods = getPaymentMethods();
$error    = $_SESSION['application_error'] ?? '';
$old_data = $_SESSION['old_application_data'] ?? [];
unset($_SESSION['application_error'], $_SESSION['old_application_data']);
include 'includes/header.php';
?>

<div style="max-width:640px; margin:0 auto;">
    <div style="margin-bottom:28px;">
        <a href="my_applications.php" style="color:var(--muted);font-size:.88rem;display:inline-flex;align-items:center;gap:6px;">
            <i class="fas fa-arrow-left"></i> Назад к заявкам
        </a>
    </div>

    <h1 style="margin-bottom:6px;">Новая заявка</h1>
    <p style="color:var(--muted);margin-bottom:32px;">Заполните форму — мы свяжемся с вами для подтверждения</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <form action="application_handler.php" method="POST">
            <div class="form-group">
                <label for="course_name">Наименование курса</label>
                <input type="text" class="form-control" id="course_name" name="course_name" required
                    placeholder="Введите название курса"
                    value="<?php echo htmlspecialchars($old_data['course_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="start_date">Желаемая дата начала</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required
                    value="<?php echo htmlspecialchars($old_data['start_date'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Способ оплаты</label>
                <div class="radio-group">
                    <?php foreach ($payment_methods as $method): ?>
                        <div class="radio-option">
                            <input type="radio" id="payment_<?php echo $method['id']; ?>"
                                name="payment_method" value="<?php echo $method['id']; ?>" required
                                <?php echo (isset($old_data['payment_method']) && $old_data['payment_method'] == $method['id']) ? 'checked' : ''; ?>>
                            <label for="payment_<?php echo $method['id']; ?>">
                                <?php echo htmlspecialchars($method['name']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    <i class="fas fa-paper-plane"></i> Отправить заявку
                </button>
                <a href="my_applications.php" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
