<?php
session_start();
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf'] = $csrf_token;

$title = "Authorization";
$footer = "Sign in to the system";
$nav = "<a href='main.php'>🏠 Main</a> <a href='auth.php'>🔐 Login / Sign Up</a> <a href='account.php'>👤 Personal Account</a>";
$content = "<h2>Login / Sign Up</h2>
<form method='POST' action='auth-handler.php'>
    <input name='login' placeholder='Login'><br>
    <input name='password' type='password' placeholder='Password'><br>
    <input type='hidden' name='csrf' value='$csrf_token'>
    <button type='submit' name='action' value='login'>Log in</button>
    <button type='submit' name='action' value='register'>Sign Up</button>
</form>
<form method='POST' action='vk-auth.php'>
    <input type='hidden' name='csrf' value='$csrf_token'>
    <button type='submit'>Log in with VK</button>
</form>";

$template = file_get_contents('layout.html');
echo str_replace(
    ['{{title}}', '{{content}}', '{{footer}}', '{{nav}}'],
    [$title, $content, $footer, $nav],
    $template
);
echo $page;
