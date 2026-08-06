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
            header('Location: index.php?page=usuario&action=perfil');
            exit;
        }

        $erro = 'E-mail ou senha inválidos';
        include __DIR__ . '/../view/login.php';
    }

    public function logout()
    {
        unset($_SESSION['usuario_logado']);
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        exit;
    }
}
