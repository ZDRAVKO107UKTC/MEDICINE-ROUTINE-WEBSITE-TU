<?php
/**
 * A setting from config.local.php (kept out of git), else the environment, else the default.
 * config.local.php returns an array, for example:
 *   <?php return ['DB_PASS' => '...', 'SMTP_USER' => 'you@gmail.com', 'SMTP_PASS' => 'app password'];
 */
function config(string $key, string $default = ''): string
{
    static $local;
    $local ??= is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
    return (string)($local[$key] ?? (getenv($key) ?: $default));
}

// Scheduled times are entered in local time.
date_default_timezone_set(config('APP_TIMEZONE', 'Europe/Sofia'));

try {
    $conn = new mysqli(
        config('DB_HOST', 'localhost'),
        config('DB_USER', 'root'),
        config('DB_PASS'),
        config('DB_NAME', 'medicine_db'),
        (int)config('DB_PORT', '3306')
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}
?>
