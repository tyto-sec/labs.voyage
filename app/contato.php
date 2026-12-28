<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Contato';
$active = 'contato';

include __DIR__ . '/header.php';
?>
<section class="section narrow">
    <span class="eyebrow">Fale com a gente</span>
    <h1>Contato</h1>
    <p>Para reservas e duvidas sobre destinos, escreva para <a href="mailto:atendente@voyage.local">atendente@voyage.local</a>.</p>
    <p>Para assuntos de infraestrutura e operacoes, escreva para <a href="mailto:ops@voyage.local">ops@voyage.local</a>.</p>
    <div class="card">
        <h2>Horario</h2>
        <p>Segunda a sexta, 09h as 18h.</p>
        <p>Telefone: +55 11 4000-2026</p>
        <p>Endereco: Av. do Horizonte, 120 - Sao Paulo/SP</p>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
