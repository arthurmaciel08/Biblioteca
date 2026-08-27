<?php
require_once __DIR__ . '/../config/conexao.php';

class AutorModel
{
    public function inserir($nome, $nacionalidade)
    {
        $sql = 'insert into autores(nome_autor, nacionalidade) values(:nome_autor, :nacionalidade)';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome_autor', $nome);
        $stmt->bindParam(':nacionalidade', $nacionalidade);
        return $stmt->execute();
    }

    public function listar()
    {
        $sql = 'select * from autores order by nome_autor asc';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar()
    {
        return (int)Conexao::getConn()->query('select count(*) from autores')->fetchColumn();
    }

    public function excluir($id)
    {
        $sql = 'delete from autores where id_autor = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id)
    {
        $sql = 'select * from autores where id_autor = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $nacionalidade)
    {
        $sql = 'update autores set nome_autor = :nome, nacionalidade = :nacionalidade where id_autor = :id';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':nacionalidade', $nacionalidade);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
