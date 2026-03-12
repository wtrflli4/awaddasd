<?php
// Файл: register_handler.php
session_start();
require_once 'php/user_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

$login            = trim($_POST['login'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$full_name        = trim($_POST['full_name'] ?? '');
$phone            = trim($_POST['phone'] ?? '');
$email            = trim($_POST['email'] ?? '');

$_SESSION['old_data'] = [
    'login'     => $login,
    'full_name' => $full_name,
    'phone'     => $phone,
    'email'     => $email,
];

$errors = [];

if (empty($login)) {
    $errors[] = 'Введите логин';
} elseif (strlen($login) < 6) {
    $errors[] = 'Логин должен содержать не менее 6 символов';
} elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
    $errors[] = 'Логин может содержать только латиницу, цифры и символ подчёркивания';
}

if (empty($password)) {
    $errors[] = 'Введите пароль';
} elseif (strlen($password) < 8) {
    $errors[] = 'Пароль должен содержать не менее 8 символов';
}

if ($password !== $confirm_password) {
    $errors[] = 'Пароли не совпадают';
}

if (empty($full_name)) {
    $errors[] = 'Введите ФИО';
} elseif (strlen($full_name) < 5) {
    $errors[] = 'Введите полное ФИО';
}

if (empty($phone)) {
    $errors[] = 'Введите номер телефона';
}

if (empty($email)) {
    $errors[] = 'Введите email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email';
}

if (!empty($errors)) {
    $_SESSION['registration_errors'] = $errors;
    header('Location: register.php');
    exit();
}

$result = registerUser($login, $password, $full_name, $phone, $email);

if ($result === true) {
    unset($_SESSION['old_data']);
    $_SESSION['registration_success'] = 'Регистрация прошла успешно! Войдите в аккаунт.';
    header('Location: login.php');
    exit();
} else {
    $_SESSION['registration_errors'] = [$result['error']];
    header('Location: register.php');
    exit();
}
?>
