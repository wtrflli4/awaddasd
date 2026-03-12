<?php
// Файл: login_handler.php
session_start();
require_once 'php/user_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$login    = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    $_SESSION['login_error'] = 'Заполните все поля формы';
    header('Location: login.php');
    exit();
}

$user = findUserByLogin($login);

if (!$user) {
    $_SESSION['login_error'] = 'Неверный логин или пароль';
    header('Location: login.php');
    exit();
}

$storedPassword = $user['password'];
$passwordOk = false;

if (password_verify($password, $storedPassword)) {
    // bcrypt хеш
    $passwordOk = true;
} elseif ($password === $storedPassword) {
    // plain text (старые записи)
    $passwordOk = true;
    // Сразу обновляем на хеш
    upgradePlainTextPassword($user['id'], $password);
}

if (!$passwordOk) {
    $_SESSION['login_error'] = 'Неверный логин или пароль';
    header('Location: login.php');
    exit();
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_name'] = $user['full_name'];

header('Location: my_applications.php');
exit();
?>
