<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

function verificarAdmin(){
    if(!isset($_SESSION['nivel']) || $_SESSION['nivel'] != 1){
    header("Location: index.php?action=home&erro=acessoNegado");
    exit;
    }
}

switch ($page) {
    case 'home':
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
                $controller->excluir();
                break;
            case 'editar':
                $controller->editar();
                break;
            case 'atualizar':
                $controller->atualizar();
                break;
            case 'perfil':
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

    default:
        include __DIR__ . '/../view/home.php';
}
?>
