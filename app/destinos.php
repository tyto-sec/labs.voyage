<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Destinos';
$active = 'destinos';
$destinos = db()->query('SELECT id, nome, pais, descricao, folheto FROM destinos ORDER BY nome')->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/header.php';
?>
<section class="section">
    <div class="section-head">
        <div>
            <span class="eyebrow">Catalogo</span>
            <h1>Destinos disponiveis</h1>
        </div>
        <p class="muted">Folhetos em PDF servidos pelo portal.</p>
    </div>
    <div class="grid">
        <?php foreach ($destinos as $destino): ?>
            <article class="card">
                <span class="tag"><?= h($destino['pais']) ?></span>
                <h2><?= h($destino['nome']) ?></h2>
                <p><?= h($destino['descricao']) ?></p>
                <a class="button" href="folheto.php?arquivo=<?= h($destino['folheto']) ?>">Baixar folheto PDF</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
