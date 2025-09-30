<?php
session_start();
$users = json_decode(file_get_contents('users.json'), true) ?? [];
$logFile = 'log.txt';

$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';
$action = $_POST['action'] ?? '';
$csrf = $_POST['csrf'] ?? '';

if ($csrf !== ($_SESSION['csrf'] ?? '')) {
    die("CSRF token mismatch");
}

if ($action === 'login') {
    if (!isset($users[$login]) || !password_verify($password, $users[$login]['password'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] Failed login attempt: $login, IP: $ip\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        die("Invalid login or password");
    }
    $_SESSION['user'] = $login;
    header('Location: account.php');
    exit;
}

if ($action === 'register') {
    if (isset($users[$login])) {
        die("User already exists");
    }
    $users[$login] = [
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'regular user'
    ];
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $_SESSION['user'] = $login;
    header('Location: account.php');
    exit;
}
