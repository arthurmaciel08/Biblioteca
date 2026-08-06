<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Biblioteca</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="header-top">
                <a href="index.php" class="logo-link">
                    <div class="logo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </div>
                    <span class="logo-title">MVC <span class="logo-title-destaque">Biblioteca</span></span>
                </a>
                <nav class="nav-container">
                    <a href="index.php" class="home-btn">Home</a>

                    <div class="dropdown">
                        <button class="dropbtn">Cadastros</button>
                        <div class="dropdown-content">
                            <a href="index.php?page=usuario&action=UsuarioForm">
                                <span class="nav-item-icon">👤</span> Usuários
                            </a>
                            <a href="index.php?page=autor&action=AutorForm">
                                <span class="nav-item-icon">✍️</span> Autores
                            </a>
                            <a href="index.php?page=categoria&action=CategoriaForm">
                                <span class="nav-item-icon">🏷️</span> Categorias
                            </a>
                            <a href="index.php?page=livro&action=LivroForm">
                                <span class="nav-item-icon">📚</span> Livros
                            </a>
                            <a href="index.php?page=emprestimo&action=EmprestimoForm">
                                <span class="nav-item-icon">📋</span> Empréstimos
                            </a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="dropbtn">Consultas</button>
                        <div class="dropdown-content">
                            <a href="index.php?page=usuario&action=listar">
                                <span class="nav-item-icon">👥</span> Lista de Usuários
                            </a>
                            <a href="index.php?page=autor&action=listar">
                                <span class="nav-item-icon">📝</span> Lista de Autores
                            </a>
                            <a href="index.php?page=categoria&action=listar">
                                <span class="nav-item-icon">🗂️</span> Lista de Categorias
                            </a>
                            <a href="index.php?page=livro&action=listar">
                                <span class="nav-item-icon">📖</span> Lista de Livros
                            </a>
                            <a href="index.php?page=emprestimo&action=listar">
                                <span class="nav-item-icon">📋</span> Lista de Empréstimos
                            </a>
                        </div>
                    </div>

                    <div class="nav-user">
                        <?php if (isset($_SESSION['usuario_logado'])): ?>
                            <a href="index.php?page=usuario&action=perfil" class="user-link">
                                <img src="<?= !empty($_SESSION['usuario_logado']['foto']) ? htmlspecialchars($_SESSION['usuario_logado']['foto']) : 'img/galaxia.avif' ?>" alt="Avatar" class="user-avatar">
                                <span><?= htmlspecialchars($_SESSION['usuario_logado']['nome_usuario']) ?></span>
                            </a>
                            <a href="index.php?page=auth&action=logout" class="home-btn">Sair</a>
                        <?php else: ?>
                            <a href="index.php?page=auth&action=login" class="home-btn">Entrar</a>
                        <?php endif; ?>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <main>
