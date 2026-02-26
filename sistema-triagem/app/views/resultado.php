<h2>Resultado da Avaliação</h2>

<?php if($dados): ?>
    <p><strong>Nome:</strong> <?= $dados['nome'] ?></p>
    <p><strong>Status:</strong> <?= $dados['resultado'] ?></p>
<?php else: ?>
    <p>Nenhum resultado encontrado.</p>
<?php endif; ?>

<a href="<?= BASE_URL ?>questionario">Nova Avaliação</a>
<br>
<a href="<?= BASE_URL ?>pessoas-identificadas">Lista de Pessoas identificadas</a>