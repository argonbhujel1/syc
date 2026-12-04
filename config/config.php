<?php
declare(strict_types=1);
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $value = trim($value);
        if (strlen($value) >= 2 && (($value[0] === '"' && substr($value,-1) === '"') || ($value[0] === "'" && substr($value,-1) === "'"))) $value = substr($value,1,-1);
        $_ENV[trim($key)] = $value;
    }
}
function envv(string $key, string $default = ''): string { return (string)($_ENV[$key] ?? getenv($key) ?: $default); }
define('APP_NAME', envv('APP_NAME', 'Santi Yuwa Club'));
define('APP_URL', rtrim(envv('APP_URL', ''), '/'));
define('ROOT', dirname(__DIR__));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true,'secure'=>envv('SESSION_SECURE','false')==='true','samesite'=>'Lax']);
    session_start();
}
