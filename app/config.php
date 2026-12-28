<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    $host = getenv('DB_HOST') ?: 'db';
    $user = getenv('DB_USER') ?: 'voyage';
    $pass = getenv('DB_PASS') ?: 'voyagepass';
    $name = getenv('DB_NAME') ?: 'voyage';

    try {
        $conn = new mysqli($host, $user, $pass, $name);
        $conn->set_charset('utf8mb4');
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Banco de dados indisponivel. Tente novamente em instantes.');
    }

    return $conn;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
