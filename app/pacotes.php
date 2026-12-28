<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Pacotes';
$active = 'pacotes';
$pacotes = db()->query(
    'SELECT p.titulo, p.preco, p.noites, d.nome AS destino, d.pais
     FROM pacotes p
     JOIN destinos d ON d.id = p.destino_id
     ORDER BY p.preco'
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/header.php';
?>
<section class="section">
    <div class="section-head">
        <div>
            <span class="eyebrow">Pacotes</span>
            <h1>Escolha a sua proxima viagem</h1>
        </div>
        <p class="muted">Valores por pessoa, em reais.</p>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pacote</th>
                    <th>Destino</th>
                    <th>Noites</th>
                    <th>Preco</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pacotes as $pacote): ?>
                <tr>
                    <td><?= h($pacote['titulo']) ?></td>
                    <td><?= h($pacote['destino']) ?> (<?= h($pacote['pais']) ?>)</td>
                    <td><?= (int)$pacote['noites'] ?></td>
                    <td>R$ <?= number_format((float)$pacote['preco'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="note">Para reservar, envie o codigo do pacote para <a href="mailto:atendente@voyage.local">atendente@voyage.local</a>.</p>
</section>
<?php include __DIR__ . '/footer.php'; ?>
