<?php include 'view/include/cabecalho.php'; ?>

<h2>Lista de Emprestimos Cadastrados</h2>

<table class="tabela-relatorio">
    <thead class="cabecalho-tabela">
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Livro</th>
            <th>Data Emprestimo</th>
            <th>Data Devolucao</th>
            <th>Status</th>
            <th class="coluna-acoes">Acoes</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($lista)):
            foreach ($lista as $e): ?>
                <tr>
                    <td class="celula-id">#<?= $e['id_emprestimo'] ?></td>
                    <td class="celula-nome"><?= htmlspecialchars($e['nome_usuario']) ?></td>
                    <td><?= htmlspecialchars($e['titulo']) ?></td>
                    <td><?= date('d/m/Y', strtotime($e['data_emprestimo'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($e['data_devolucao'])) ?></td>
                    <td><?= htmlspecialchars($e['status']) ?></td>
                    <td class="celula-acoes">
                        <a href="index.php?page=emprestimo&action=excluir&id=<?= $e['id_emprestimo'] ?>" class="excluir">Excluir</a>
                        <a href="index.php?page=emprestimo&action=editar&id=<?= $e['id_emprestimo'] ?>">Editar</a>
                    </td>
                </tr>
            <?php endforeach;
        endif; ?>
    </tbody>
</table>

<div class="modal-confirmacao" id="modal-confirmacao" hidden>
    <div class="modal-confirmacao__backdrop" data-modal-fechar></div>
    <div class="modal-confirmacao__card" role="dialog" aria-modal="true" aria-labelledby="modal-confirmacao-titulo">
        <span class="modal-confirmacao__badge">Atencao</span>
        <h3 class="modal-confirmacao__titulo" id="modal-confirmacao-titulo">Confirmar exclusao</h3>
        <p class="modal-confirmacao__texto" id="modal-confirmacao-texto">Tem certeza que deseja excluir este emprestimo?</p>
        <div class="modal-confirmacao__acoes">
            <button type="button" class="modal-confirmacao__botao modal-confirmacao__botao--secundario" id="cancelar-exclusao">Cancelar</button>
            <a href="#" class="modal-confirmacao__botao modal-confirmacao__botao--perigo" id="confirmar-exclusao">Excluir agora</a>
        </div>
    </div>
</div>

<?php include 'view/include/rodape.php'; ?>
