<?php

/**
 * Database configuration.
 *
 * In Docker the DB_* variables are provided by docker-compose; locally the
 * same defaults as before are used (localhost / test_db / root).
 */
$env = static function ($name, $default = null) {
    $value = getenv($name);

    return ($value === false || $value === '') ? $default : $value;
};

return [
    'class' => 'yii\db\Connection',
    'dsn' => sprintf(
        'mysql:host=%s;port=%s;dbname=%s',
        $env('DB_HOST', 'localhost'),
        $env('DB_PORT', '3306'),
        $env('DB_NAME', 'test_db')
    ),
    'username' => $env('DB_USER', 'root'),
    'password' => $env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
];
