<?php

class Conexao{
    private static $instancia;
    
    private function __construct(){}
    
    public static function getConexao()
    {
        if (!isset(self::$instancia))
        {
            // fazer a conexão do banco de dados
        $servername = "localhost";  // servidor do banco
        $username = "root";   // usuário do banco
        $password = "";     // senha do banco
        $bdname = "bd_distribuidora";   // nome do banco de dados

        $dsn = "mysql:host=$servername;dbname=$bdname";

        // Criar conexão
        $conn = new PDO( "mysql:host=$servername;dbname=$bdname", $username, $password);

        try {
            self::$instancia = new PDO($dsn, $username, $password);
            self::$instancia->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
        }
        return self::$instancia;
    }
}


?>