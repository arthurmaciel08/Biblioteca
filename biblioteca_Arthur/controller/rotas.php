<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

function verificarLogin()
{
    if (!isset($_SESSION['usuario_logado'])) {
        header('Location: index.php?page=auth&action=login');
        exit;
    }
}

function verificarAdmin()
{
    verificarLogin();
    $nivel = (int)($_SESSION['usuario_logado']['nivel'] ?? $_SESSION['nivel'] ?? 2);
    if ($nivel !== 1) {
        header('Location: index.php?page=home');
        exit;
    }
}

function verificarAdminOuProprio($id)
{
    verificarLogin();
    $usuario = $_SESSION['usuario_logado'];
    $isAdmin = (int)($usuario['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1;
    if (!$isAdmin && (int)$id !== (int)($usuario['id_usuario'] ?? 0)) {
        header('Location: index.php?page=usuario&action=perfil');
        exit;
    }
}

switch ($page) {
    case 'home':
        verificarLogin();
        if ((int)($_SESSION['usuario_logado']['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1) {
            require_once __DIR__ . '/../model/usuarioModel.php';
            require_once __DIR__ . '/../model/livroModel.php';
            require_once __DIR__ . '/../model/autorModel.php';
            require_once __DIR__ . '/../model/emprestimoModel.php';

            $totalUsuarios = (new UsuarioModel())->contar();
            $totalLivros = (new LivroModel())->contar();
            $totalAutores = (new AutorModel())->contar();
            $totalEmprestimos = (new EmprestimoModel())->contar();
        }
        include __DIR__ . '/../view/home.php';
        break;

    case 'usuario':
        require_once __DIR__ . '/usuarioController.php';
        $controller = new UsuarioController();
        switch ($action) {
            case 'UsuarioForm':
                include __DIR__ . '/../view/usuarioform.php';
                break;
            case 'salvar':
                $controller->salvar();
                break;
            case 'listar':
                verificarAdmin();
                $controller->listar();
                break;
            case 'excluir':
                verificarAdmin();
                $controller->excluir();
                break;
            case 'editar':
                verificarAdminOuProprio($_GET['id'] ?? 0);
                $controller->editar();
                break;
            case 'atualizar':
                verificarAdminOuProprio($_POST['id_usuario'] ?? 0);
                $controller->atualizar();
                break;
            case 'trocarNivel':
                verificarAdmin();
                $controller->trocarNivel();
                break;
            case 'perfil':
                verificarLogin();
                $controller->perfil();
                break;
            default:
                include __DIR__ . '/../view/usuarioform.php';
        }
        break;

    case 'auth':
        require_once __DIR__ . '/authController.php';
        $controller = new AuthController();
        switch ($action) {
            case 'login':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->login();
                } else {
                    $controller->loginForm();
                }
                break;
            case 'logout':
                $controller->logout();
                break;
            default:
                $controller->loginForm();
        }
        break;

    case 'autor':
        require_once __DIR__ . '/autorController.php';
        $controller = new AutorController();
        switch ($action) {
            case 'AutorForm':
                verificarAdmin();
                include __DIR__ . '/../view/autorForm.php';
                break;
            case 'salvar':
                verificarAdmin();
                $controller->salvar();
                break;
            case 'listar':
                verificarAdmin();
                $controller->listar();
                break;
            case 'excluir':
                verificarAdmin();
                $controller->excluir();
                break;
            case 'editar':
                verificarAdmin();
                $controller->editar();
                break;
            case 'atualizar':
                verificarAdmin();
                $controller->atualizar();
                break;
            default:
                include __DIR__ . '/../view/autorForm.php';
        }
        break;

    case 'categoria':
        require_once __DIR__ . '/categoriaController.php';
        $controller = new CategoriaController();
        switch ($action) {
            case 'CategoriaForm':
                verificarAdmin();
                include __DIR__ . '/../view/categoriaForm.php';
                break;
            case 'salvar':
                verificarAdmin();
                $controller->salvar();
                break;
            case 'listar':
                verificarAdmin();
                $controller->listar();
                break;
            case 'excluir':
                verificarAdmin();
                $controller->excluir();
                break;
            case 'editar':
                verificarAdmin();
                $controller->editar();
                break;
            case 'atualizar':
                verificarAdmin();
                $controller->atualizar();
                break;
            default:
                include __DIR__ . '/../view/categoriaForm.php';
        }
        break;

    case 'livro':
        require_once __DIR__ . '/livroController.php';
        $controller = new LivroController();
        switch ($action) {
            case 'LivroForm':
                verificarAdmin();
                $controller->form();
                break;
            case 'salvar':
                verificarAdmin();
                $controller->salvar();
                break;
            case 'listar':
                verificarAdmin();
                $controller->listar();
                break;
            case 'excluir':
                verificarAdmin();
                $controller->excluir();
                break;
            case 'editar':
                verificarAdmin();
                $controller->editar();
                break;
            case 'atualizar':
                verificarAdmin();
                $controller->atualizar();
                break;
            default:
                $controller->form();
        }
        break;

    case 'emprestimo':
        require_once __DIR__ . '/emprestimoController.php';
        $controller = new EmprestimoController();
        switch ($action) {
            case 'EmprestimoForm':
                verificarLogin();
                $controller->form();
                break;
            case 'salvar':
                verificarLogin();
                $controller->salvar();
                break;
            case 'listar':
                verificarAdmin();
                $controller->listar();
                break;
            case 'excluir':
                verificarAdmin();
                $controller->excluir();
                break;
            case 'editar':
                verificarAdmin();
                $controller->editar();
                break;
            case 'atualizar':
                verificarAdmin();
                $controller->atualizar();
                break;
            default:
                $controller->form();
        }
        break;

    default:
        verificarLogin();
        include __DIR__ . '/../view/home.php';
}
?>
