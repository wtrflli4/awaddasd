<?php
session_start();
$page_title = 'Мои заявки — Корочки.есть';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
require_once 'php/application_functions.php';
$user_id      = $_SESSION['user_id'];
$user_role    = $_SESSION['user_role'] ?? 'user';
$applications = getUserApplications($user_id);
$success = $_SESSION['application_success'] ?? '';
$error   = $_SESSION['application_error'] ?? '';
unset($_SESSION['application_success'], $_SESSION['application_error']);
include 'includes/header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;flex-wrap:wrap;gap:16px;">
    <div>
        <h1 style="margin-bottom:4px;">Мои заявки</h1>
        <p style="color:var(--muted);font-size:.9rem;">История ваших заявок на обучение</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php if ($user_role === 'admin'): ?>
            <a href="admin/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-sliders"></i> Панель администратора
            </a>
        <?php endif; ?>
        <a href="new_application.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Новая заявка
        </a>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($applications)): ?>
    <div class="card" style="text-align:center;padding:60px 32px;">
        <div class="feature-icon" style="margin:0 auto 20px;width:64px;height:64px;font-size:1.6rem;">
            <i class="fas fa-inbox"></i>
        </div>
        <h3 style="margin-bottom:10px;">Заявок пока нет</h3>
        <p style="margin-bottom:24px;max-width:360px;margin-left:auto;margin-right:auto;">
            Подайте первую заявку на курс — мы поможем выбрать подходящую программу
        </p>
        <a href="new_application.php" class="btn btn-primary" style="display:inline-flex;">
            <i class="fas fa-plus"></i> Создать заявку
        </a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Подана</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                    <tr>
                        <td style="color:var(--muted);font-size:.82rem;"><?php echo $app['id']; ?></td>
                        <td style="font-weight:500;color:var(--cream);"><?php echo htmlspecialchars($app['course_name']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($app['desired_start_date'])); ?></td>
                        <td><?php echo htmlspecialchars($app['payment_method_name']); ?></td>
                        <td>
                            <span class="status-badge status-<?php
                                echo $app['status'] === 'Новая' ? 'new' :
                                    ($app['status'] === 'Идет обучение' ? 'progress' : 'completed');
                            ?>">
                                <?php echo htmlspecialchars($app['status']); ?>
                            </span>
                        </td>
                        <td style="color:var(--muted);font-size:.85rem;"><?php echo date('d.m.Y', strtotime($app['created_at'])); ?></td>
                        <td>
                            <?php if (!empty($app['review'])): ?>
                                <span style="color:var(--gold);font-size:.85rem;" title="<?php echo htmlspecialchars($app['review']); ?>">
                                    <i class="fas fa-star"></i> Есть
                                </span>
                            <?php elseif ($app['status'] === 'Обучение завершено'): ?>
                                <button class="btn btn-sm btn-secondary" onclick="showReviewForm(<?php echo $app['id']; ?>)">
                                    <i class="fas fa-pen"></i> Написать
                                </button>
                                <div id="review-form-<?php echo $app['id']; ?>" style="display:none;margin-top:10px;">
                                    <form action="review_handler.php" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                                        <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                        <input type="text" name="review" class="form-control" placeholder="Ваш отзыв..." required maxlength="500" style="flex:1;min-width:180px;">
                                        <button type="submit" class="btn btn-sm btn-success">Отправить</button>
                                        <button type="button" class="btn btn-sm btn-secondary" onclick="hideReviewForm(<?php echo $app['id']; ?>)">✕</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span style="color:var(--muted);font-size:.82rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<script>
function showReviewForm(id) { document.getElementById('review-form-'+id).style.display='flex'; }
function hideReviewForm(id) { document.getElementById('review-form-'+id).style.display='none'; }
</script>

<?php include 'includes/footer.php'; ?>
