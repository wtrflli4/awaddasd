<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$base = $is_admin ? '../' : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Корочки.есть'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Fraunces:ital,wght@0,700;0,800;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/3korochki/css/style.css?v=3">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo $base; ?>index.php" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    Корочки.<span>есть</span>
                </a>
                <nav class="nav-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $base; ?>index.php" class="<?php echo $current_page==='index.php'?'active':''; ?>">
                            <i class="fas fa-house"></i> Главная
                        </a>
                        <a href="<?php echo $base; ?>my_applications.php" class="<?php echo $current_page==='my_applications.php'?'active':''; ?>">
                            <i class="fas fa-layer-group"></i> Мои заявки
                        </a>
                        <a href="<?php echo $base; ?>new_application.php" class="<?php echo $current_page==='new_application.php'?'active':''; ?>">
                            <i class="fas fa-plus"></i> Новая заявка
                        </a>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role']==='admin'): ?>
                            <a href="<?php echo $base; ?>admin/dashboard.php" class="<?php echo $current_page==='dashboard.php'?'active':''; ?>">
                                <i class="fas fa-sliders"></i> Панель
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo $base; ?>logout.php">
                            <i class="fas fa-arrow-right-from-bracket"></i> Выйти
                        </a>
                    <?php else: ?>
                        <a href="<?php echo $base; ?>index.php" class="<?php echo $current_page==='index.php'?'active':''; ?>">
                            <i class="fas fa-house"></i> Главная
                        </a>
                        <a href="<?php echo $base; ?>login.php" class="<?php echo $current_page==='login.php'?'active':''; ?>">
                            <i class="fas fa-arrow-right-to-bracket"></i> Войти
                        </a>
                        <a href="<?php echo $base; ?>register.php" class="<?php echo $current_page==='register.php'?'active':''; ?>">
                            <i class="fas fa-user-plus"></i> Регистрация
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>
    <main class="main-content">
        <div class="container">
