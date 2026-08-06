<?php
include 'view/include/cabecalho.php';
$editando = isset($categoria) && $categoria;
?>

<h2 class="titulo-pagina"><?= $editando ? 'Editar Categoria' : 'Cadastro de Categoria' ?></h2>

<div class="container-form">
    <form action="index.php?page=categoria&action=<?= $editando ? 'atualizar' : 'salvar' ?>" method="post" class="form-biblioteca">
        <?php if ($editando): ?>
            <input type="hidden" name="id_categoria" value="<?= $categoria['id_categoria'] ?>">
        <?php endif; ?>

        <label for="nomeCategoria" class="label-padrao">Nome da categoria:</label>
        <input
            type="text"
            id="nomeCategoria"
            name="nomeCategoria"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($categoria['nome_categoria']) : '' ?>"
            required
        >

        <button type="submit" class="btn-gravar">
            <?= $editando ? 'Salvar Alteracoes' : 'Gravar Categoria' ?>
        </button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>
