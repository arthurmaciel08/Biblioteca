<?php

class Conexao
{
    public static function getConn()
    {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $dbnames = ['dboBiblioteca', 'dbobiblioteca'];
        $ultimoErro = null;

        foreach ($dbnames as $dbname) {
            try {
                $conexao = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                    $user,
                    $pass
                );
                $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                return $conexao;
            } catch (PDOException $e) {
                $ultimoErro = $e;
            }
        }

        die('Erro na conexao: ' . $ultimoErro->getMessage());
    }
}
