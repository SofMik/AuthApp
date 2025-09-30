<?php
session_start();
$client_id = 'ТВОЙ_CLIENT_ID';
$client_secret = 'ТВОЙ_CLIENT_SECRET';
$redirect_uri = 'https://localhost/AuthAppProject/vk-callback.php';

if ($_GET['state'] !== ($_SESSION['vk_csrf'] ?? '')) {
    die("CSRF-token error");
}

if (isset($_GET['code'])) {
    $params = [
        'grant_type' => 'authorization_code',
        'code' => $_GET['code'],
        'redirect_uri' => $redirect_uri,
        'client_id' => $client_id,
        'client_secret' => $client_secret
    ];

    $options = ['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded",
        'content' => http_build_query($params)
    ]];

    $response = file_get_contents('https://id.vk.com/oauth/token', false, stream_context_create($options));
    $data = json_decode($response, true);

    if (isset($data['id_token'])) {
        $payload = explode('.', $data['id_token'])[1];
        $decoded = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);
        $vk_id = $decoded['sub'] ?? null;

        if ($vk_id) {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
            $login = 'vk_' . $vk_id;

            if (!isset($users[$login])) {
                $users[$login] = [
                    'password' => null,
                    'role' => 'VK user'
                ];
                file_put_contents('users.json', json_encode($users));
            }

            $_SESSION['user'] = $login;
            header('Location: account.php');
            exit;
        }
    }
    echo "Error";
}
