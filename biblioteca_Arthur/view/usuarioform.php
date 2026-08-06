<?php
include 'view/include/cabecalho.php';
$editando = isset($usuario) && $usuario;
?>

<h2 class="titulo-pagina"><?= $editando ? 'Editar Leitor' : 'Cadastro de Leitor' ?></h2>

<div class="container-form">
    <form action="index.php?page=usuario&action=<?= $editando ? 'atualizar' : 'salvar' ?>" method="post" enctype="multipart/form-data" class="form-biblioteca">

        <?php if ($editando): ?>
            <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">
        <?php endif; ?>

        <label class="label-padrao">Nome Completo:</label>
        <input type="text" name="nomeUsuario" class="input-padrao"
               value="<?= $editando ? htmlspecialchars($usuario['nome_usuario']) : '' ?>" required>

        <label class="label-padrao">E-mail:</label>
        <input type="email" name="email" class="input-padrao"
               value="<?= $editando ? htmlspecialchars($usuario['email']) : '' ?>" required>

        <label class="label-padrao">Telefone:</label>
        <input type="text" name="telefone" class="input-padrao" maxlength="15" onkeyup="handlePhone(event)"
               value="<?= $editando ? htmlspecialchars($usuario['telefone']) : '' ?>" required>

        <label class="label-padrao">Foto do usuário:</label>
        <input type="file" id="foto" name="foto" accept="image/*" class="input-padrao">

        <?php if ($editando && !empty($usuario['foto'])): ?>
            <img src="<?= htmlspecialchars($usuario['foto']) ?>" alt="Foto do usuário" class="avatar-img">
        <?php endif; ?>

        <?php if (!$editando): ?>
            <label for="senha" class="label-padrao">Senha:</label>
            <input type="password" name="senha" class="input-padrao" id="senha" required>

            <div class="bloco-validacao">
                <div class="bloco-validacao-topo">
                    <label for="confirmarSenha" class="label-padrao">Confirmar Senha:</label>
                    <span class="bloco-validacao-tag">Seguranca</span>
                </div>
                <input type="password" name="confirmar-senha" class="input-padrao" id="confirmarSenha" oninput="validarSenha()" required>
                <span id="result-erro" class="mensagem-validacao"></span>
            </div>
        <?php endif; ?>

        <div class="bloco-validacao">
            <div class="bloco-validacao-topo">
                <label for="cpf" class="label-padrao">CPF:</label>
                <span class="bloco-validacao-tag">Validacao</span>
            </div>
            <input type="text" name="cpf" class="input-padrao" id="cpf"
                   maxlength="14" placeholder="000.000.000-00"
                   value="<?= $editando ? htmlspecialchars($usuario['cpf']) : '' ?>" required>
            <span id="cpf-status" class="mensagem-validacao"></span>
        </div>

        <button type="submit" class="btn-gravar">
            <?= $editando ? 'Salvar Alterações' : 'Gravar Leitor' ?>
        </button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>