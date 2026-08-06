<?php include 'view/include/cabecalho.php'; ?>

<h2>Lista de Livros Cadastrados</h2>

<div class="livros-grid">
    <?php if (isset($lista)):
        foreach ($lista as $l): ?>
            <div class="livro-card">
                <img src="<?= htmlspecialchars($l['foto']) ?>" alt="Capa de <?= htmlspecialchars($l['titulo']) ?>" class="livro-card-imagem">
                <div class="livro-card-conteudo">
                    <span class="livro-card-id">#<?= $l['id_livro'] ?></span>
                    <h3><?= htmlspecialchars($l['titulo']) ?></h3>
                    <p><strong>Ano:</strong> <?= htmlspecialchars($l['ano_publicacao']) ?></p>
                    <p><strong>Autor:</strong> <?= htmlspecialchars($l['nome_autor']) ?></p>
                    <p><strong>Categoria:</strong> <?= htmlspecialchars($l['nome_categoria']) ?></p>
                    <div class="celula-acoes">
                        <a href="index.php?page=livro&action=excluir&id=<?= $l['id_livro'] ?>" class="excluir">Excluir</a>
                        <a href="index.php?page=livro&action=editar&id=<?= $l['id_livro'] ?>">Editar</a>
                    </div>
                </div>
            </div>
        <?php endforeach;
    endif; ?>
</div>

<div class="modal-confirmacao" id="modal-confirmacao" hidden>
    <div class="modal-confirmacao__backdrop" data-modal-fechar></div>
    <div class="modal-confirmacao__card" role="dialog" aria-modal="true" aria-labelledby="modal-confirmacao-titulo">
        <span class="modal-confirmacao__badge">Atencao</span>
        <h3 class="modal-confirmacao__titulo" id="modal-confirmacao-titulo">Confirmar exclusao</h3>
        <p class="modal-confirmacao__texto" id="modal-confirmacao-texto">Tem certeza que deseja excluir este livro?</p>
        <div class="modal-confirmacao__acoes">
            <button type="button" class="modal-confirmacao__botao modal-confirmacao__botao--secundario" id="cancelar-exclusao">Cancelar</button>
            <a href="#" class="modal-confirmacao__botao modal-confirmacao__botao--perigo" id="confirmar-exclusao">Excluir agora</a>
        </div>
    </div>
</div>

<?php include 'view/include/rodape.php'; ?>
