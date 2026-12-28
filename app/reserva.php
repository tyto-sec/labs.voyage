<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Minha reserva';
$active = 'reserva';
$codigo = trim((string)($_GET['codigo'] ?? ''));
$reserva = null;

if ($codigo !== '') {
    $stmt = db()->prepare(
        'SELECT r.codigo, r.cliente, r.email, r.status, p.titulo, p.noites, d.nome AS destino
         FROM reservas r
         JOIN pacotes p ON p.id = r.pacote_id
         JOIN destinos d ON d.id = p.destino_id
         WHERE r.codigo = ?'
    );
    $stmt->bind_param('s', $codigo);
    $stmt->execute();
    $reserva = $stmt->get_result()->fetch_assoc();
}

include __DIR__ . '/header.php';
?>
<section class="section narrow">
    <span class="eyebrow">Consulta</span>
    <h1>Minha reserva</h1>
    <p>Informe o codigo enviado por e-mail para consultar o status.</p>
    <form class="search" method="get" action="reserva.php">
        <label class="sr-only" for="codigo">Codigo da reserva</label>
        <input id="codigo" name="codigo" type="text" value="<?= h($codigo) ?>" placeholder="VYG-2026-0001">
        <button type="submit">Consultar</button>
    </form>
    <p class="muted">Demonstracao: use o codigo <strong>VYG-2026-0001</strong>.</p>

    <?php if ($codigo !== ''): ?>
        <?php if ($reserva): ?>
            <article class="card result">
                <span class="tag"><?= h($reserva['status']) ?></span>
                <h2><?= h($reserva['titulo']) ?></h2>
                <p><strong>Destino:</strong> <?= h($reserva['destino']) ?></p>
                <p><strong>Noites:</strong> <?= (int)$reserva['noites'] ?></p>
                <p><strong>Cliente:</strong> <?= h($reserva['cliente']) ?></p>
                <p><strong>E-mail:</strong> <?= h($reserva['email']) ?></p>
            </article>
        <?php else: ?>
            <p class="empty">Reserva nao encontrada. Confira o codigo e tente novamente.</p>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/footer.php'; ?>
