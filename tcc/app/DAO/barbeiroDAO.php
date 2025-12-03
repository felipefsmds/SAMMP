<?php

namespace App\DAO;

class barbeiroDAO 
{
    private $tabela = 'barbeiros';
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    public function login($dados)
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE email = :email AND senha = :senha";
        $conx = $this->conexao->prepare($sql);
        $conx->bindValue(":email", $dados['email']);
        $conx->bindValue(":senha", hash("sha256", $dados[('senha')]));
        $conx->execute();

        if($conx->rowCount() > 0){
            return $conx->fetch(\PDO::FETCH_ASSOC);
        }

        return false;
    }

}
