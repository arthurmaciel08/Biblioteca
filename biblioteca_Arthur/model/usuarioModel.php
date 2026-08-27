<?php
require_once __DIR__ . '/../config/conexao.php';

class UsuarioModel
{
    public function inserir($nome, $email, $telefone, $senha, $cpf, $foto = null, $nivel = 2)
    {
        $sql = 'insert into usuarios(nome_usuario, email, telefone, senha, cpf, foto, nivel) values (:nome, :email, :telefone, :senha, :cpf, :foto, :nivel)';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':cpf', $cpf);
        $stmt->bindParam(':foto', $foto);
        $stmt->bindParam(':nivel', $nivel, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "select id_usuario, nome_usuario, email, telefone, cpf, foto, nivel from usuarios order by nome_usuario asc";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar()
    {
        return (int)Conexao::getConn()->query('select count(*) from usuarios')->fetchColumn();
    }

    public function excluir($id)
    {
        $sql = "Delete from usuarios where id_usuario = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id)
    {
        $sql = "select id_usuario, nome_usuario, email, telefone, cpf, foto, nivel from usuarios where id_usuario = ?";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $email, $telefone, $cpf, $foto = null, $nivel = 2)
    {
        $sql = "UPDATE usuarios SET nome_usuario = :nome, email = :email, telefone = :telefone, cpf = :cpf, nivel = :nivel";
        if ($foto !== null) {
            $sql .= ", foto = :foto";
        }
        $sql .= " WHERE id_usuario = :id";

        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':cpf', $cpf);
        $stmt->bindParam(':nivel', $nivel, PDO::PARAM_INT);
        if ($foto !== null) {
            $stmt->bindParam(':foto', $foto);
        }
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function atualizarNivel($id, $nivel)
    {
        $sql = "UPDATE usuarios SET nivel = :nivel WHERE id_usuario = :id";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':nivel', $nivel, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function autenticar($email, $senha)
    {
        $sql = "select id_usuario, nome_usuario, email, telefone, cpf, foto, nivel from usuarios where email = :email and senha = :senha limit 1";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
