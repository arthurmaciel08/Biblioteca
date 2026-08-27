<?php
require_once __DIR__ . '/../config/conexao.php';

class LivroModel
{
    public function inserir($titulo, $anoPublicacao, $foto, $id_autor, $id_categorias)
    {
        $sql =
            'insert into livros(titulo, ano_publicacao, foto, id_autor, id_categoria) values (:titulo, :anoP, :foto, :id_autor, :id_cat)';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':anoP', $anoPublicacao);
        $stmt->bindParam(':foto', $foto);
        $stmt->bindParam(':id_autor', $id_autor);
        $stmt->bindParam(':id_cat', $id_categorias);
        return $stmt->execute();
    }

    public function listar()
    {
        $sql = 'select l.*, a.nome_autor, c.nome_categoria
                from livros l
                join autores a on l.id_autor = a.id_autor
                join categorias c on l.id_categoria = c.id_categoria
                order by l.id_livro desc';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar()
    {
        return (int)Conexao::getConn()->query('select count(*) from livros')->fetchColumn();
    }

    public function excluir($id)
    {
        $sql = 'delete from livros where id_livro = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id)
    {
        $sql = 'select * from livros where id_livro = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $titulo, $anoPublicacao, $foto, $id_autor, $id_categoria)
    {
        if ($foto) {
            $sql = 'update livros
                    set titulo = :titulo, ano_publicacao = :anoP, foto = :foto, id_autor = :id_autor, id_categoria = :id_categoria
                    where id_livro = :id';
        } else {
            $sql = 'update livros
                    set titulo = :titulo, ano_publicacao = :anoP, id_autor = :id_autor, id_categoria = :id_categoria
                    where id_livro = :id';
        }

        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':anoP', $anoPublicacao);
        $stmt->bindParam(':id_autor', $id_autor);
        $stmt->bindParam(':id_categoria', $id_categoria);
        $stmt->bindParam(':id', $id);

        if ($foto) {
            $stmt->bindParam(':foto', $foto);
        }

        return $stmt->execute();
    }
}
?>
