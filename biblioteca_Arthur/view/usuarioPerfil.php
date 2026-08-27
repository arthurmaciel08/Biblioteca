<?php
include 'view/include/cabecalho.php';
$usuario = $usuario ?? ($_SESSION['usuario_logado'] ?? null);
?>

<section class="perfil-usuario">
    <div class="perfil-card">
        <div class="perfil-avatar">
            <?php if (!empty($usuario['foto'])): ?>
                <img src="<?= htmlspecialchars($usuario['foto']) ?>" alt="Foto de <?= htmlspecialchars($usuario['nome_usuario']) ?>" class="avatar-img">
            <?php else: ?>
                <div class="avatar-placeholder"><?= strtoupper(substr($usuario['nome_usuario'] ?? 'U', 0, 1)) ?></div>
            <?php endif; ?>
        </div>

        <div class="perfil-detalhes">
            <h2><?= htmlspecialchars($usuario['nome_usuario'] ?? 'Usuário') ?></h2>
            <p><strong>E-mail:</strong> <?= htmlspecialchars($usuario['email'] ?? '-') ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($usuario['telefone'] ?? '-') ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($usuario['cpf'] ?? '-') ?></p>
            <p><strong>ID:</strong> <?= htmlspecialchars($usuario['id_usuario'] ?? '-') ?></p>
            <div class="perfil-acoes">
                <a href="index.php?page=usuario&action=editar&id=<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>" class="btn-editar-conta">Editar conta</a>
                <a href="index.php?page=auth&action=logout" class="btn-logout">Sair</a>
            </div>
        </div>
    </div>
</section>

<?php include 'view/include/rodape.php'; ?>