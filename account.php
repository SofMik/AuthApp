<?php
session_start();
$users = json_decode(file_get_contents('users.json'), true) ?? [];

if (!isset($_SESSION['user'])) {
    header('Location: auth.php');
    exit;
}

$username = $_SESSION['user'];
$role = $users[$username]['role'] ?? 'regular user';

$title = "Personal Account";
$footer = "You are logged in as $username ($role)";
$content = "<p>Welcome to your personal account!</p>";

if ($role === 'VK user') {
    $content .= "<img src='vk-user.jpg' alt='VK User' width='300'>";
}

// 👋 Приветствие вместо навигации
$nav = "Hello, $username! <a href='logout.php'>Log out</a>";

$template = file_get_contents('layout.html');
$page = str_replace(
    ['{{title}}', '{{content}}', '{{footer}}', '{{nav}}'],
    [$title, $content, $footer, $nav],
    $template
);
echo $page;
