<?php
// Controla o cadastro e a listagem dos usuários.
require_once __DIR__ . '/../model/usuarioModel.php';

class UsuarioController
{
    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nome = trim($_POST['nomeUsuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $cpf = trim($_POST['cpf'] ?? '');
            $nivel = $this->adminLogado() && isset($_POST['nivel']) ? (int) $_POST['nivel'] : 2;
            $foto = $this->processarFoto();

            $model = new UsuarioModel();
            if ($model->inserir($nome, $email, $telefone, $senha, $cpf, $foto, $nivel)) {
                header('Location: index.php?page=auth&action=login');
                exit;
            }
        }
    }

    public function listar()
    {
        $model = new UsuarioModel();
        $lista = $model->listar();
        include __DIR__ . '/../view/usuariolista.php';
    }

    public function excluir()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new UsuarioModel();
            $model->excluir($id);
        }

        header('Location: index.php?page=usuario&action=listar');
        exit;
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model = new UsuarioModel();
            $usuario = $model->buscarPorId($id);
            include __DIR__ . '/../view/usuarioform.php';
        } else {
            header('Location: index.php?page=usuario&action=listar');
            exit;
        }
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuarioLogado = $_SESSION['usuario_logado'] ?? [];
            $isAdmin = $this->adminLogado();
            $id = $isAdmin ? ($_POST['id_usuario'] ?? null) : ($usuarioLogado['id_usuario'] ?? null);
            $nome = trim($_POST['nomeUsuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $cpf = trim($_POST['cpf'] ?? '');
            $nivel = $isAdmin && isset($_POST['nivel']) ? (int) $_POST['nivel'] : (int)($usuarioLogado['nivel'] ?? 2);
            $foto = $this->processarFoto();

            $model = new UsuarioModel();
            $model->atualizar($id, $nome, $email, $telefone, $cpf, $foto, $nivel);
            if (!$isAdmin) {
                $_SESSION['usuario_logado'] = $model->buscarPorId($id);
                $_SESSION['nivel'] = (int)($_SESSION['usuario_logado']['nivel'] ?? 2);
                header('Location: index.php?page=usuario&action=perfil');
            } else {
                header('Location: index.php?page=usuario&action=listar');
            }
            exit;
        }
    }

    public function trocarNivel()
    {
        $id = $_GET['id'] ?? null;
        $nivel = isset($_GET['nivel']) ? (int) $_GET['nivel'] : null;

        if ($id !== null && $nivel !== null) {
            $model = new UsuarioModel();
            $model->atualizarNivel($id, $nivel);
        }

        header('Location: index.php?page=usuario&action=listar');
        exit;
    }

    public function perfil()
    {
        if (!isset($_SESSION['usuario_logado'])) {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $usuario = $_SESSION['usuario_logado'];
        include __DIR__ . '/../view/usuarioPerfil.php';
    }

    private function adminLogado()
    {
        $usuario = $_SESSION['usuario_logado'] ?? [];
        return (int)($usuario['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1;
    }

    private function processarFoto()
    {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmpName = $_FILES['foto']['tmp_name'];
        if (!is_uploaded_file($tmpName)) {
            return null;
        }

        $imageInfo = getimagesize($tmpName);
        if ($imageInfo === false) {
            return null;
        }

        $extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($extension, $allowed, true)) {
            return null;
        }

        $targetDir = __DIR__ . '/../uploads/usuarios/';
        $filename = uniqid('usuario_', true) . '.' . $extension;
        $destination = $targetDir . $filename;

        if (move_uploaded_file($tmpName, $destination)) {
            return 'uploads/usuarios/' . $filename;
        }

        return null;
    }
}
