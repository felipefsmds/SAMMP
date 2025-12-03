<?php

namespace App;

class conexaoDB
{
    public $dbHost = 'localhost';
    public $dbUsername = 'root';
    public $dbPassword = '';
    public $dbName = 'realeza';
    public $conexao;

    public function __construct()
    {
        try {
            $this->conexao = new \PDO("mysql:host=$this->dbHost;dbname=$this->dbName;charset=utf8", $this->dbUsername, $this->dbPassword);
            // Definir o modo de erro do PDO para exceção
            $this->conexao->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            echo "Falha ao conectar: " . $e->getMessage();
            exit;
        }
    }

    public function getConnection()
    {
        return $this->conexao;
    }

}