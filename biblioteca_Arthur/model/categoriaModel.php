<?php
require_once __DIR__ . '/../config/conexao.php';

class CategoriaModel
{
    public function inserir($nome)
    {
        $sql = 'insert into categorias(nome_categoria) values(:nome_categoria)';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome_categoria', $nome);
        return $stmt->execute();
    }

    public function listar()
    {
        $sql = 'select * from categorias order by nome_categoria asc';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function excluir($id)
    {
        $sql = 'delete from categorias where id_categoria = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id)
    {
        $sql = 'select * from categorias where id_categoria = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome)
    {
        $sql = 'update categorias set nome_categoria = :nome where id_categoria = :id';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
