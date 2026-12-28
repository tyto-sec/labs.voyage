<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'Horizonte Viagens';
$active = $active ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Horizonte Viagens</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="index.php" aria-label="Horizonte Viagens">
            <svg class="brand-mark" viewBox="0 0 64 64" role="img" aria-hidden="true">
                <circle cx="32" cy="32" r="30" fill="#0b6fb8"/>
                <path d="M14 38l36-17-9 21-8-7-6 10-2-9-11 2z" fill="#ffd23f"/>
                <path d="M41 21l-8 21-6-10 14-11z" fill="#ffffff" opacity=".85"/>
            </svg>
            <span>
                <strong>Horizonte Viagens</strong>
                <small>pacotes, destinos e lembrancas</small>
            </span>
        </a>
        <nav class="main-nav" aria-label="Navegacao principal">
            <a class="<?= $active === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
            <a class="<?= $active === 'destinos' ? 'active' : '' ?>" href="destinos.php">Destinos</a>
            <a class="<?= $active === 'pacotes' ? 'active' : '' ?>" href="pacotes.php">Pacotes</a>
            <a class="<?= $active === 'reserva' ? 'active' : '' ?>" href="reserva.php">Minha reserva</a>
            <a class="<?= $active === 'sobre' ? 'active' : '' ?>" href="sobre.php">Sobre</a>
            <a class="<?= $active === 'contato' ? 'active' : '' ?>" href="contato.php">Contato</a>
        </nav>
    </div>
</header>
<main class="wrap">
