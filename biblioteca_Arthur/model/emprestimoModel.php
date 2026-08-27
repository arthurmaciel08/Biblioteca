<?php
require_once __DIR__ . '/../config/conexao.php';

class EmprestimoModel
{
    public function inserir(
        $data_emprestimo,
        $data_devolucao,
        $status_retorno,
        $id_livro,
        $id_usuario
    ) {
        $sql =
            'insert into emprestimos (data_emprestimo, data_devolucao, status_retorno, id_livro, id_usuario) values (:dataE, :dataD, :statusR, :idL, :idU)';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':dataE', $data_emprestimo);
        $stmt->bindParam(':dataD', $data_devolucao);
        $stmt->bindParam(':statusR', $status_retorno);
        $stmt->bindParam(':idL', $id_livro);
        $stmt->bindParam(':idU', $id_usuario);
        return $stmt->execute();
    }

    public function listar()
    {
        $sql = "select e.id_emprestimo, e.id_livro, e.id_usuario, u.nome_usuario, l.titulo, e.data_emprestimo, e.data_devolucao,
                CASE e.status_retorno WHEN 1 THEN 'Devolvido' ELSE 'Nao devolvido' END AS status,
                e.status_retorno
                from emprestimos e
                join usuarios u on e.id_usuario = u.id_usuario
                join livros l on e.id_livro = l.id_livro
                order by e.data_emprestimo desc";
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contar()
    {
        return (int)Conexao::getConn()->query('select count(*) from emprestimos')->fetchColumn();
    }

    public function excluir($id)
    {
        $sql = 'delete from emprestimos where id_emprestimo = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id)
    {
        $sql = 'select * from emprestimos where id_emprestimo = ?';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $data_emprestimo, $data_devolucao, $status_retorno, $id_livro, $id_usuario)
    {
        $sql = 'update emprestimos
                set data_emprestimo = :dataE, data_devolucao = :dataD, status_retorno = :statusR, id_livro = :idL, id_usuario = :idU
                where id_emprestimo = :id';
        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(':dataE', $data_emprestimo);
        $stmt->bindParam(':dataD', $data_devolucao);
        $stmt->bindParam(':statusR', $status_retorno);
        $stmt->bindParam(':idL', $id_livro);
        $stmt->bindParam(':idU', $id_usuario);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
