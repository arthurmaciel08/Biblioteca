<?php
require_once __DIR__ . '/../model/categoriaModel.php';

class CategoriaController
{
    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nome = $_POST['nomeCategoria'];

            $model = new CategoriaModel();
            if ($model->inserir($nome)) {
                header('location: index.php?page=categoria&action=listar');
                exit;
            }
        }
    }

    public function listar()
    {
        $model = new CategoriaModel();
        $lista = $model->listar();
        include __DIR__ . '/../view/categorialista.php';
    }

    public function excluir()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new CategoriaModel();
            $model->excluir($id);
        }

        header('Location: index.php?page=categoria&action=listar');
        exit;
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new CategoriaModel();
            $categoria = $model->buscarPorId($id);
            include __DIR__ . '/../view/categoriaForm.php';
            return;
        }

        header('Location: index.php?page=categoria&action=listar');
        exit;
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_categoria'];
            $nome = $_POST['nomeCategoria'];

            $model = new CategoriaModel();
            $model->atualizar($id, $nome);

            header('Location: index.php?page=categoria&action=listar');
            exit;
        }
    }
}
?>
