<?php
$localConfigPath = __DIR__ . '/google.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
if (!is_array($localConfig)) {
    $localConfig = [];
}

return [
    'client_id' => getenv('GOOGLE_CLIENT_ID') ?: ($localConfig['client_id'] ?? ''),
    'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: ($localConfig['client_secret'] ?? ''),
    'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: ($localConfig['redirect_uri'] ?? ''),
];
