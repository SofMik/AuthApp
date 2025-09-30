<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$title = "Main";
$footer = "Welcome!";
$nav = "<a href='main.php'>🏠 Main</a> <a href='auth.php'>🔐 Login / Sign Up</a> <a href='account.php'>👤 Personal Account</a>";

$content = "<h2>Welcome to AuthAppProject</h2>
            <p>Sign up or log in to access the application</p>";

$template = file_get_contents('layout.html');
$page = str_replace(
    ['{{title}}', '{{content}}', '{{footer}}', '{{nav}}'],
    [$title, $content, $footer, $nav],
    $template
);
echo $page;
