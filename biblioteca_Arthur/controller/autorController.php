<?php
require_once __DIR__ . '/../model/autorModel.php';

class AutorController
{
    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nome = $_POST['nomeAutor'];
            $nacionalidade = $_POST['nacionalidadeAutor'];

            $model = new AutorModel();
            if ($model->inserir($nome, $nacionalidade)) {
                header('location: index.php?page=autor&action=listar');
                exit;
            }
        }
    }

    public function listar()
    {
        $model = new AutorModel();
        $lista = $model->listar();
        include __DIR__ . '/../view/autorlista.php';
    }

    public function excluir()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new AutorModel();
            $model->excluir($id);
        }

        header('Location: index.php?page=autor&action=listar');
        exit;
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new AutorModel();
            $autor = $model->buscarPorId($id);
            include __DIR__ . '/../view/autorForm.php';
            return;
        }

        header('Location: index.php?page=autor&action=listar');
        exit;
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_autor'];
            $nome = $_POST['nomeAutor'];
            $nacionalidade = $_POST['nacionalidadeAutor'];

            $model = new AutorModel();
            $model->atualizar($id, $nome, $nacionalidade);

            header('Location: index.php?page=autor&action=listar');
            exit;
        }
    }
}
?>
