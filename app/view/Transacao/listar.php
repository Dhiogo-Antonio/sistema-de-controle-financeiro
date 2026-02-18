<h2>Transações</h2>

<a href="app/view/Transacao/cadastrar.php">Nova Transação</a>

<?php if(empty($transacoes)): ?>
    <p>Nenhuma transação encontrada.</p>
<?php else: ?>

<table border="1" cellpadding="6">
    <tr>
        <th>Data</th>
        <th>Descrição</th>
        <th>Categoria</th>
        <th>Tipo</th>
        <th>Valor</th>
        <th>Ações</th>
    </tr>

    <?php foreach($transacoes as $t): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($t['data'])) ?></td>
            <td><?= htmlspecialchars($t['descricao']) ?></td>
            <td><?= htmlspecialchars($t['categoria']) ?></td>
            <td><?= ucfirst($t['tipo']) ?></td>
            <td>R$ <?= number_format($t['valor'], 2, ',', '.') ?></td>
            <td>
                <a href="deletar.php?id=<?= $t['id'] ?>"
                   onclick="return confirm('Excluir transação?')">
                   Excluir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>
