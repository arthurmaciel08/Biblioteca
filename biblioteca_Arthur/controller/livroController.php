<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../model/livroModel.php';

use Cloudinary\Cloudinary;

class LivroController
{
    private function enviarFotoSeExistir()
    {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== 0) {
            return '';
        }

        $tmpName = $_FILES['foto']['tmp_name'];
        if (!is_uploaded_file($tmpName) || getimagesize($tmpName) === false) {
            return '';
        }

        $extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($extension, $allowed, true)) {
            return '';
        }

        $targetDir = __DIR__ . '/../uploads/livros/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = uniqid('livro_', true) . '.' . $extension;
        $localPath = $targetDir . $filename;
        $localUrl = 'uploads/livros/' . $filename;

        if (!copy($tmpName, $localPath)) {
            return '';
        }

        try {
            $env = parse_ini_file(__DIR__ . '/../.env');
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => $env['CLOUDINARY_CLOUD_NAME'],
                    'api_key' => $env['CLOUDINARY_API_KEY'],
                    'api_secret' => $env['CLOUDINARY_API_SECRET'],
                ],
                'url' => [
                    'secure' => true,
                ],
            ]);

            $upload = $cloudinary->uploadApi()->upload($tmpName);
            return $upload['secure_url'];
        } catch (Throwable $exception) {
            return $localUrl;
        }
    }

    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $titulo = $_POST['titulo'];
            $anoPublicacao = $_POST['anoPublicacao'];
            $id_autor = $_POST['id_autor'];
            $id_categoria = $_POST['id_categoria'];
            $foto = $this->enviarFotoSeExistir();

            $model = new LivroModel();
            if ($model->inserir($titulo, $anoPublicacao, $foto, $id_autor, $id_categoria)) {
                header('location: index.php?page=livro&action=listar');
                exit();
            }
        }
    }

    public function form()
    {
        require_once __DIR__ . '/../model/autorModel.php';
        require_once __DIR__ . '/../model/categoriaModel.php';

        $autorModel = new AutorModel();
        $categoriaModel = new CategoriaModel();

        $autores = $autorModel->listar();
        $categorias = $categoriaModel->listar();

        include __DIR__ . '/../view/livroform.php';
    }

    public function listar()
    {
        $model = new LivroModel();
        $lista = $model->listar();
        include __DIR__ . '/../view/livrolista.php';
    }

    public function excluir()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $model = new LivroModel();
            $model->excluir($id);
        }

        header('Location: index.php?page=livro&action=listar');
        exit;
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            require_once __DIR__ . '/../model/autorModel.php';
            require_once __DIR__ . '/../model/categoriaModel.php';

            $model = new LivroModel();
            $livro = $model->buscarPorId($id);

            $autorModel = new AutorModel();
            $categoriaModel = new CategoriaModel();
            $autores = $autorModel->listar();
            $categorias = $categoriaModel->listar();

            include __DIR__ . '/../view/livroform.php';
            return;
        }

        header('Location: index.php?page=livro&action=listar');
        exit;
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_livro'];
            $titulo = $_POST['titulo'];
            $anoPublicacao = $_POST['anoPublicacao'];
            $id_autor = $_POST['id_autor'];
            $id_categoria = $_POST['id_categoria'];
            $foto = $this->enviarFotoSeExistir();

            $model = new LivroModel();
            $model->atualizar($id, $titulo, $anoPublicacao, $foto, $id_autor, $id_categoria);

            header('Location: index.php?page=livro&action=listar');
            exit;
        }
    }
}
?>
