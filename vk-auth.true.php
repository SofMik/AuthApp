<?php
session_start();
$client_id = 'ТВОЙ_CLIENT_ID';
$redirect_uri = 'https://localhost/AuthAppProject/vk-callback.php';

$state = bin2hex(random_bytes(16));
$_SESSION['vk_csrf'] = $state;

$params = [
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => 'openid',
    'state' => $state
];

header('Location: https://id.vk.com/oauth/authorize?' . http_build_query($params));
exit;