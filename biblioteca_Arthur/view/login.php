<?php include 'view/include/cabecalho.php'; ?>

<h2 class="titulo-pagina">Login</h2>

<div class="container-form">
    <form action="index.php?page=auth&action=login" method="post" class="form-biblioteca">
        <label class="label-padrao">E-mail:</label>
        <input type="email" name="email" class="input-padrao" required>

        <label class="label-padrao">Senha:</label>
        <input type="password" name="senha" class="input-padrao" required>

        <?php if (isset($erro)): ?>
            <span class="mensagem-validacao mensagem-erro"><?= htmlspecialchars($erro) ?></span>
        <?php endif; ?>

        <button type="submit" class="btn-gravar">Entrar</button>
    </form>
</div>

<?php include 'view/include/rodape.php'; ?>