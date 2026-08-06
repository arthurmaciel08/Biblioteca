<?php
include 'view/include/cabecalho.php';
$editando = isset($autor) && $autor;
?>

<h2 class="titulo-pagina"><?= $editando ? 'Editar Autor' : 'Cadastro de Autor' ?></h2>

<div class="container-form">
    <form action="index.php?page=autor&action=<?= $editando ? 'atualizar' : 'salvar' ?>" method="post" class="form-biblioteca">
        <?php if ($editando): ?>
            <input type="hidden" name="id_autor" value="<?= $autor['id_autor'] ?>">
        <?php endif; ?>

        <label for="nomeAutor" class="label-padrao">Nome do autor:</label>
        <input
            type="text"
            id="nomeAutor"
            name="nomeAutor"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($autor['nome_autor']) : '' ?>"
            required
        >

        <label for="nacionalidadeAutor" class="label-padrao">Nacionalidade do autor:</label>
        <input
            type="text"
            id="nacionalidadeAutor"
            name="nacionalidadeAutor"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($autor['nacionalidade']) : '' ?>"
        >

        <button type="submit" class="btn-gravar">
            <?= $editando ? 'Salvar Alteracoes' : 'Gravar Autor' ?>
        </button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>
