<?php
include 'view/include/cabecalho.php';
$usuarioAtual = $_SESSION['usuario_logado'] ?? null;
$isAdmin = !empty($usuarioAtual) && ((int)($usuarioAtual['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1);
?>

<?php if ($isAdmin): ?>
<section class="dashboard-panel">
    <div class="dashboard-header">
        <div>
            <span class="dashboard-badge">Painel administrativo</span>
            <h1 class="dashboard-title">Bem-vindo, <?= htmlspecialchars($usuarioAtual['nome_usuario'] ?? 'admin') ?>!</h1>
        </div>
        <span class="dashboard-pill <?= $isAdmin ? 'dashboard-pill--admin' : 'dashboard-pill--user' ?>">
            <?= $isAdmin ? 'Administrador' : 'Leitor' ?>
        </span>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-stat">
            <span class="dashboard-stat-label">Usuários</span>
            <strong class="dashboard-stat-value"><?= $totalUsuarios ?></strong>
        </div>
        <div class="dashboard-stat">
            <span class="dashboard-stat-label">Livros</span>
            <strong class="dashboard-stat-value"><?= $totalLivros ?></strong>
        </div>
        <div class="dashboard-stat">
            <span class="dashboard-stat-label">Empréstimos</span>
            <strong class="dashboard-stat-value"><?= $totalEmprestimos ?></strong>
        </div>
        <div class="dashboard-stat">
            <span class="dashboard-stat-label">Autores</span>
            <strong class="dashboard-stat-value"><?= $totalAutores ?></strong>
        </div>
    </div>
</section>
<?php else: ?>
<section class="dashboard-panel">
    <div class="dashboard-header">
        <div>
            <span class="dashboard-badge">Área do leitor</span>
            <h1 class="dashboard-title">Olá, <?= htmlspecialchars($usuarioAtual['nome_usuario'] ?? 'leitor') ?>!</h1>
        </div>
        <a href="index.php?page=emprestimo&action=EmprestimoForm" class="home-btn">Solicitar empréstimo</a>
    </div>
</section>
<?php endif; ?>

<?php if ($isAdmin): ?>
<section class="home-cards-section">
    <h2 class="home-section-label">Cadastros</h2>
    <div class="home-cards">

        <a href="index.php?page=usuario&action=UsuarioForm" class="home-card">
            <div class="home-card-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>
            <div class="home-card-body"><span class="home-card-title">Usuários</span><span class="home-card-desc">Cadastrar leitores do sistema</span></div>
            <span class="home-card-arrow">→</span>
        </a>

        <a href="index.php?page=autor&action=AutorForm" class="home-card">
            <div class="home-card-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div>
            <div class="home-card-body"><span class="home-card-title">Autores</span><span class="home-card-desc">Gerenciar autores cadastrados</span></div>
            <span class="home-card-arrow">→</span>
        </a>

        <a href="index.php?page=categoria&action=CategoriaForm" class="home-card">
            <div class="home-card-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>
            <div class="home-card-body"><span class="home-card-title">Categorias</span><span class="home-card-desc">Organizar categorias de livros</span></div>
            <span class="home-card-arrow">→</span>
        </a>

        <a href="index.php?page=livro&action=LivroForm" class="home-card">
            <div class="home-card-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
            <div class="home-card-body"><span class="home-card-title">Livros</span><span class="home-card-desc">Adicionar títulos ao acervo</span></div>
            <span class="home-card-arrow">→</span>
        </a>

        <a href="index.php?page=emprestimo&action=EmprestimoForm" class="home-card">
            <div class="home-card-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg></div>
            <div class="home-card-body"><span class="home-card-title">Empréstimos</span><span class="home-card-desc">Registrar saída de livros</span></div>
            <span class="home-card-arrow">→</span>
        </a>
    </div>
</section>
<?php endif; ?>

<section class="home-cards-section">
    <h2 class="home-section-label">Consultas</h2>
    <div class="home-cards home-cards--consultas">
        <a href="index.php?page=usuario&action=listar" class="home-card home-card--outline"><div class="home-card-icon home-card-icon--sm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></div><span class="home-card-title">Lista de Usuários</span></a>
        <a href="index.php?page=autor&action=listar" class="home-card home-card--outline"><div class="home-card-icon home-card-icon--sm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></div><span class="home-card-title">Lista de Autores</span></a>
        <a href="index.php?page=categoria&action=listar" class="home-card home-card--outline"><div class="home-card-icon home-card-icon--sm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></div><span class="home-card-title">Lista de Categorias</span></a>
        <a href="index.php?page=livro&action=listar" class="home-card home-card--outline"><div class="home-card-icon home-card-icon--sm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></div><span class="home-card-title">Lista de Livros</span></a>
        <a href="index.php?page=emprestimo&action=listar" class="home-card home-card--outline"><div class="home-card-icon home-card-icon--sm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></div><span class="home-card-title">Lista de Empréstimos</span></a>
    </div>
</section>

<?php include 'view/include/rodape.php'; ?>
