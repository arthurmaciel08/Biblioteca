<?php
require_once __DIR__ . '/../model/usuarioModel.php';

class AuthController
{
    public function loginForm()
    {
        include __DIR__ . '/../view/login.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $model = new UsuarioModel();
        $usuario = $model->autenticar($email, $senha);

        if ($usuario) {
            $_SESSION['usuario_logado'] = $usuario;
            $_SESSION['nivel'] = (int)($usuario['nivel'] ?? 2);
            $_SESSION['usuario_logado']['nivel'] = (int)($_SESSION['nivel']);

            if ((int)$_SESSION['nivel'] === 1) {
                header('Location: index.php?page=home');
                exit;
            }

            header('Location: index.php?page=usuario&action=perfil');
            exit;
        }

        $erro = 'E-mail ou senha inválidos';
        include __DIR__ . '/../view/login.php';
    }

    public function logout()
    {
        unset($_SESSION['usuario_logado']);
        unset($_SESSION['nivel']);
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        exit;
    }
}
