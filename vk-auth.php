<?php
session_start();

$csrf = $_POST['csrf'] ?? '';
if ($csrf !== ($_SESSION['csrf'] ?? '')) {
    die("CSRF token mismatch");
}

$users = json_decode(file_get_contents('users.json'), true) ?? [];

$vkLogin = 'vk-user'; // фиктивный логин
$vkPassword = '';     // пароль не нужен

// Если пользователь ещё не существует — создаём
if (!isset($users[$vkLogin])) {
    $users[$vkLogin] = [
        'password' => password_hash($vkPassword, PASSWORD_DEFAULT),
        'role' => 'VK user'
    ];
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Авторизуем
$_SESSION['user'] = $vkLogin;
header('Location: account.php');
exit;

