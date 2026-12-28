<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Inicio';
$active = 'home';
$q = trim((string)($_GET['q'] ?? ''));
$resultados = [];

if ($q !== '') {
    $stmt = db()->prepare('SELECT id, nome, pais, descricao FROM destinos WHERE nome LIKE ? OR pais LIKE ? ORDER BY nome');
    $like = '%' . $q . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $resultados = db()->query('SELECT id, nome, pais, descricao FROM destinos ORDER BY nome')->fetch_all(MYSQLI_ASSOC);
}

include __DIR__ . '/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Temporada 2026</span>
        <h1>Seu proximo destino comeca aqui.</h1>
        <p>Pacotes completos, folhetos oficiais e atendimento humano. Escolha o destino, baixe o folheto e fale com a nossa equipe.</p>
        <form class="search" method="get" action="index.php">
            <label class="sr-only" for="q">Buscar destino</label>
            <input id="q" name="q" type="search" value="<?= h($q) ?>" placeholder="Busque por cidade ou pais">
            <button type="submit">Buscar</button>
        </form>
    </div>
    <div class="hero-card">
        <h2>Atendimento</h2>
        <p>Seg a sex, 09h as 18h</p>
        <p><a href="mailto:atendente@voyage.local">atendente@voyage.local</a></p>
        <p class="muted">Operacoes: <a href="mailto:ops@voyage.local">ops@voyage.local</a></p>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2><?= $q !== '' ? 'Resultados para "' . h($q) . '"' : 'Destinos em destaque' ?></h2>
        <a href="destinos.php">Ver todos os destinos</a>
    </div>
    <?php if (count($resultados) === 0): ?>
        <p class="empty">Nenhum destino encontrado. Tente Paris, Rio ou Lisboa.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($resultados as $destino): ?>
                <article class="card">
                    <span class="tag"><?= h($destino['pais']) ?></span>
                    <h3><?= h($destino['nome']) ?></h3>
                    <p><?= h($destino['descricao']) ?></p>
                    <a class="text-link" href="destinos.php">Ver folheto</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/footer.php'; ?>
