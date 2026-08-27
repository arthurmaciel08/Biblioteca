<?php
include 'view/include/cabecalho.php';
$emprestimo = $emprestimo ?? null;
$livros = $livros ?? [];
$usuarios = $usuarios ?? [];
$editando = !empty($emprestimo);
$usuarioLogado = $_SESSION['usuario_logado'] ?? [];
$isAdmin = (int)($usuarioLogado['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1;
?>

<h2 class="titulo-pagina"><?= $editando ? 'Editar Emprestimo' : ($isAdmin ? 'Cadastro de Emprestimo' : 'Solicitar Emprestimo') ?></h2>

<div class="container-form">
    <form action="index.php?page=emprestimo&action=<?= $editando ? 'atualizar' : 'salvar' ?>" method="post" class="form-biblioteca">
        <?php if ($editando): ?>
            <input type="hidden" name="id_emprestimo" value="<?= $emprestimo['id_emprestimo'] ?>">
        <?php endif; ?>

        <label for="DataEmprestimo" class="label-padrao">Data emprestimo:</label>
        <input
            type="date"
            id="DataEmprestimo"
            name="DataEmprestimo"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($emprestimo['data_emprestimo']) : '' ?>"
            required
        >

        <label for="DataDevolucao" class="label-padrao">Data devolucao:</label>
        <input
            type="date"
            id="DataDevolucao"
            name="DataDevolucao"
            class="input-padrao"
            value="<?= $editando ? htmlspecialchars($emprestimo['data_devolucao']) : '' ?>"
            required
        >

        <?php if ($isAdmin): ?>
            <label for="status_retorno" class="label-padrao">Status retorno:</label>
            <select id="status_retorno" name="status_retorno" class="input-padrao">
                <option value="0" <?= $editando && (int) $emprestimo['status_retorno'] === 0 ? 'selected' : '' ?>>Nao devolvido</option>
                <option value="1" <?= $editando && (int) $emprestimo['status_retorno'] === 1 ? 'selected' : '' ?>>Devolvido</option>
            </select>
        <?php endif; ?>

        <label for="id_livro" class="label-padrao">Livro:</label>
        <select id="id_livro" name="id_livro" class="input-padrao">
            <?php foreach ($livros as $livro): ?>
                <option value="<?= $livro['id_livro'] ?>" <?= $editando && (int) $emprestimo['id_livro'] === (int) $livro['id_livro'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($livro['titulo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($isAdmin): ?>
            <label for="id_usuario" class="label-padrao">Usuario:</label>
            <select id="id_usuario" name="id_usuario" class="input-padrao">
                <?php foreach ($usuarios as $user): ?>
                    <option value="<?= $user['id_usuario'] ?>" <?= $editando && (int) $emprestimo['id_usuario'] === (int) $user['id_usuario'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['nome_usuario']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>

        <button type="submit" class="btn-gravar">
            <?= $editando ? 'Salvar Alteracoes' : ($isAdmin ? 'Gravar Emprestimo' : 'Solicitar Emprestimo') ?>
        </button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>
