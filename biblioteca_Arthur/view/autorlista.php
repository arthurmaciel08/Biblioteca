<?php include 'view/include/cabecalho.php'; ?>

<h2>Lista de Autores Cadastrados</h2>

<table class="tabela-relatorio">
    <thead class="cabecalho-tabela">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Nacionalidade</th>
            <th class="coluna-acoes">Acoes</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($lista)):
            foreach ($lista as $a): ?>
                <tr>
                    <td class="celula-id">#<?= $a['id_autor'] ?></td>
                    <td class="celula-nome"><?= htmlspecialchars($a['nome_autor']) ?></td>
                    <td><?= htmlspecialchars($a['nacionalidade']) ?></td>
                    <td class="celula-acoes">
                        <a href="index.php?page=autor&action=excluir&id=<?= $a['id_autor'] ?>" class="excluir">Excluir</a>
                        <a href="index.php?page=autor&action=editar&id=<?= $a['id_autor'] ?>">Editar</a>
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
        <p class="modal-confirmacao__texto" id="modal-confirmacao-texto">Tem certeza que deseja excluir este autor?</p>
        <div class="modal-confirmacao__acoes">
            <button type="button" class="modal-confirmacao__botao modal-confirmacao__botao--secundario" id="cancelar-exclusao">Cancelar</button>
            <a href="#" class="modal-confirmacao__botao modal-confirmacao__botao--perigo" id="confirmar-exclusao">Excluir agora</a>
        </div>
    </div>
</div>

<?php include 'view/include/rodape.php'; ?>
