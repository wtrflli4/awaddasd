<?php
// Файл: php/user_functions.php
require_once 'config.php';

/**
 * Регистрация нового пользователя
 */
function registerUser($login, $password, $full_name, $phone, $email) {
    global $db_conn;

    if (!$db_conn) return ['error' => 'Ошибка подключения к базе данных'];

    // Проверяем уникальность логина
    if (userExists($login)) {
        return ['error' => 'Пользователь с таким логином уже существует'];
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $result = pg_query_params($db_conn,
        "INSERT INTO users (login, password, full_name, phone, email, role)
         VALUES ($1, $2, $3, $4, $5, 'user')",
        [$login, $hashed_password, $full_name, $phone, $email]
    );

    if ($result) {
        return true;
    }

    $error = pg_last_error($db_conn);
    if (strpos($error, 'duplicate key') !== false) {
        return ['error' => 'Пользователь с таким логином или email уже существует'];
    }
    return ['error' => 'Ошибка при регистрации. Попробуйте снова.'];
}

/**
 * Поиск пользователя по логину
 */
function findUserByLogin($login) {
    global $db_conn;

    if (!$db_conn) return false;

    $result = pg_query_params($db_conn,
        "SELECT * FROM users WHERE login = $1",
        [$login]
    );

    if ($result && pg_num_rows($result) > 0) {
        return pg_fetch_assoc($result);
    }

    return false;
}

/**
 * Проверка существования пользователя по логину
 */
function userExists($login) {
    global $db_conn;

    if (!$db_conn) return false;

    $result = pg_query_params($db_conn,
        "SELECT id FROM users WHERE login = $1",
        [$login]
    );

    return ($result && pg_num_rows($result) > 0);
}

/**
 * Обновление plain-text пароля на bcrypt хеш (при первом входе)
 */
function upgradePlainTextPassword($user_id, $plain_password) {
    global $db_conn;

    if (!$db_conn) return;

    $hash = password_hash($plain_password, PASSWORD_DEFAULT);
    pg_query_params($db_conn,
        "UPDATE users SET password = $1 WHERE id = $2",
        [$hash, (int)$user_id]
    );
}
?>
