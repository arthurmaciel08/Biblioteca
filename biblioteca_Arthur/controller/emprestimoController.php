<?php
require_once __DIR__ . '/../model/emprestimoModel.php';

class EmprestimoController
{
    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuario = $_SESSION['usuario_logado'] ?? [];
            $isAdmin = (int)($usuario['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1;
            $data_emprestimo = $_POST['DataEmprestimo'] ?? date('Y-m-d');
            $data_devolucao = $_POST['DataDevolucao'] ?? '';
            $id_livro = $_POST['id_livro'] ?? null;
            $id_usuario = $isAdmin ? ($_POST['id_usuario'] ?? null) : ($usuario['id_usuario'] ?? null);
            $status_retorno = $isAdmin ? ($_POST['status_retorno'] ?? 0) : 0;

            if (!$id_livro || !$id_usuario || !$data_devolucao) {
                header('Location: index.php?page=emprestimo&action=EmprestimoForm');
                exit;
            }

            $model = new EmprestimoModel();
            if ($model->inserir($data_emprestimo, $data_devolucao, $status_retorno, $id_livro, $id_usuario)) {
                header('location: index.php?page=emprestimo&action=listar');
                exit;
            }
        }
    }

    public function form()
    {
        require_once __DIR__ . '/../model/livroModel.php';

        $livroModel = new LivroModel();
        $livros = $livroModel->listar();
        $usuario = $_SESSION['usuario_logado'] ?? [];
        $isAdmin = (int)($usuario['nivel'] ?? $_SESSION['nivel'] ?? 2) === 1;
        $usuarios = [];

        if ($isAdmin) {
            require_once __DIR__ . '/../model/usuarioModel.php';
            $usuarios = (new UsuarioModel())->listar();
        }

        include __DIR__ . '/../view/emprestimoform.php';
    }

    public function listar()
    {
        $model = new EmprestimoModel();
        $lista = $model->listar();
        include __DIR__ . '/../view/emprestimolista.php';
    }

    public function excluir()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new EmprestimoModel();
            $model->excluir($id);
        }

        header('Location: index.php?page=emprestimo&action=listar');
        exit;
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            require_once __DIR__ . '/../model/livroModel.php';
            require_once __DIR__ . '/../model/usuarioModel.php';

            $model = new EmprestimoModel();
            $emprestimo = $model->buscarPorId($id);

            $livroModel = new LivroModel();
            $usuarioModel = new UsuarioModel();
            $livros = $livroModel->listar();
            $usuarios = $usuarioModel->listar();

            include __DIR__ . '/../view/emprestimoform.php';
            return;
        }

        header('Location: index.php?page=emprestimo&action=listar');
        exit;
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_emprestimo'];
            $data_emprestimo = $_POST['DataEmprestimo'];
            $data_devolucao = $_POST['DataDevolucao'];
            $status_retorno = $_POST['status_retorno'];
            $id_livro = $_POST['id_livro'];
            $id_usuario = $_POST['id_usuario'];

            $model = new EmprestimoModel();
            $model->atualizar($id, $data_emprestimo, $data_devolucao, $status_retorno, $id_livro, $id_usuario);

            header('Location: index.php?page=emprestimo&action=listar');
            exit;
        }
    }
}
?>
