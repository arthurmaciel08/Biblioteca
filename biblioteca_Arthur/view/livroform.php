<?php
include 'view/include/cabecalho.php';
$editando = isset($livro) && $livro;
?>

<h2 class="titulo-pagina"><?= $editando ? 'Editar Livro' : 'Cadastro de Livros' ?></h2>

<div class="container-form">
    <form action="index.php?page=livro&action=<?= $editando ? 'atualizar' : 'salvar' ?>" method="post" enctype="multipart/form-data" class="form-biblioteca">
        <?php if ($editando): ?>
            <input type="hidden" name="id_livro" value="<?= $livro['id_livro'] ?>">
        <?php endif; ?>

        <label for="titulo" class="label-padrao">Titulo do livro:</label>
        <input
            type="text"
            id="titulo"
            name="titulo"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($livro['titulo']) : '' ?>"
            required
        >

        <label for="anoPublicacao" class="label-padrao">Ano de publicacao do livro:</label>
        <input
            type="text"
            id="anoPublicacao"
            name="anoPublicacao"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($livro['ano_publicacao']) : '' ?>"
        >

        <label for="foto" class="label-padrao">
            <?= $editando ? 'Nova foto da capa (opcional):' : 'Foto da capa:' ?>
        </label>
        <label for="foto" class="upload-area" id="uploadArea">
            <input type="file" id="foto" name="foto" class="input-file" accept="image/*" <?= $editando ? '' : 'required' ?>>
            <div class="upload-content">
                <p class="upload-text">Clique ou arraste uma imagem</p>
            </div>
            <div class="file-name" id="fileName"></div>
        </label>

        <?php if ($editando && !empty($livro['foto'])): ?>
            <img src="<?= htmlspecialchars($livro['foto']) ?>" alt="Capa atual" class="livro-card-imagem">
        <?php endif; ?>

        <label for="id_autor" class="label-padrao">Autor:</label>
        <select id="id_autor" name="id_autor" class="input-padrao">
            <?php foreach ($autores as $autor): ?>
                <option value="<?= $autor['id_autor'] ?>" <?= $editando && (int) $livro['id_autor'] === (int) $autor['id_autor'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($autor['nome_autor']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="id_categoria" class="label-padrao">Categoria:</label>
        <select id="id_categoria" name="id_categoria" class="input-padrao">
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['id_categoria'] ?>" <?= $editando && (int) $livro['id_categoria'] === (int) $cat['id_categoria'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nome_categoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-gravar">
            <?= $editando ? 'Salvar Alteracoes' : 'Gravar Livro' ?>
        </button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>
