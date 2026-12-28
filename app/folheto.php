<?php
$arquivo = $_GET['arquivo'] ?? 'folhetos/paris.pdf';

if (!is_string($arquivo) || $arquivo === '') {
    http_response_code(400);
    exit('Parametro invalido.');
}

$extensao = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));

if ($extensao === 'pdf') {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . basename($arquivo) . '"');
} else {
    header('Content-Type: text/plain; charset=utf-8');
}

include($arquivo);
