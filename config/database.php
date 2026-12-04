<?php
require_once __DIR__ . '/config.php';
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = envv('DB_HOST'); $name = envv('DB_NAME'); $user = envv('DB_USER'); $pass = envv('DB_PASS');
    if (!$host || !$name || !$user) throw new RuntimeException('Database settings are missing. Configure .env first.');
    $dsn = 'pgsql:host='.$host.';port='.envv('DB_PORT','5432').';dbname='.$name.';sslmode='.envv('DB_SSLMODE','require');
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    return $pdo;
}
