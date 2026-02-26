<h2>Pessoas Avaliadas</h2>

<?php if(empty($pessoas)): ?>
    <p>Nenhum registro encontrado.</p>
<?php else: ?>
    <ul>
        <?php foreach($pessoas as $p): ?>
            <li>
                <?= $p['nome'] ?> - <?= $p['resultado'] ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<a href="<?= BASE_URL ?>questionario">Voltar</a>
