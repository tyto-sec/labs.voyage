<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Sobre';
$active = 'sobre';

include __DIR__ . '/header.php';
?>
<section class="section narrow">
    <span class="eyebrow">Quem somos</span>
    <h1>Horizonte Viagens</h1>
    <p>Somos uma agencia de turismo focada em pacotes curtos e bem organizados. Nosso portal reune destinos, folhetos oficiais e o acompanhamento da sua reserva.</p>
    <p>Atendemos de segunda a sexta, das 09h as 18h. Para assuntos operacionais, fale com a equipe de operacoes.</p>

    <div class="grid two">
        <article class="card">
            <span class="tag">Operacoes</span>
            <h2>ops@voyage.local</h2>
            <p>Responsavel pela infraestrutura do portal, deploys e rotinas de backup.</p>
        </article>
        <article class="card">
            <span class="tag">Atendimento</span>
            <h2>atendente@voyage.local</h2>
            <p>Responsavel por reservas, duvidas sobre pacotes e envio de folhetos.</p>
        </article>
    </div>

    <p class="note">Servidor web: <strong>web01</strong>. Dominio interno: <strong>voyage.local</strong>.</p>
</section>
<?php include __DIR__ . '/footer.php'; ?>
