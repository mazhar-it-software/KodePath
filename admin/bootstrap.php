<?php
declare(strict_types=1);
function kp_config(): array {
    static $config;
    if ($config === null) {
        $path = dirname(__DIR__, 2) . '/private/config.php';
        if (!is_readable($path)) { throw new RuntimeException('Configuration unavailable'); }
        $config = require $path;
        if (!is_array($config)) { throw new RuntimeException('Invalid configuration'); }
    }
    return $config;
}
function kp_db(): PDO {
    static $pdo;
    if ($pdo === null) {
        $c = kp_config();
        $pdo = new PDO('mysql:host='.$c['db_host'].';port='.(int)$c['db_port'].';dbname='.$c['db_name'].';charset=utf8mb4', $c['db_user'], $c['db_password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    return $pdo;
}
