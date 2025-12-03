<?php

namespace App\DAO;

class barbeariaDAO
{
    private $tabela = 'barbearias';
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    

    public function buscarBarbeariaPorBarbeiro($id_barbeiro)
    {
        $dados = [];
        $sql = "SELECT * FROM {$this->tabela} WHERE id_bar = :id_bar";
        $conx = $this->conexao->prepare($sql);
        $conx->bindValue(":id_bar", $id_barbeiro);
        $conx->execute();

        if ($conx->rowCount() > 0) {
            return $conx->fetchAll(\PDO::FETCH_ASSOC);
        }

        return $dados;
    }

    public function buscarBarbeariaPorId($id_brs, $id_bar)
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE id_brs = :id_brs AND id_bar = :id_bar";
        $conx = $this->conexao->prepare($sql);
        $conx->bindValue(":id_brs", $id_brs);
        $conx->bindValue(":id_bar", $id_bar);

        $conx->execute();

        if ($conx->rowCount() > 0) {
            return $conx->fetch(\PDO::FETCH_ASSOC);
        }

        return false;
    }

    public function atualizarBarbearia($id_brs, $id_bar, $dados, $foto)
    {
        $sql = "UPDATE {$this->tabela} SET 
                nome_social = :nso, 
                razao_social = :rso, 
                cnpj = :cnpj, 
                cep = :cep, 
                endereco = :endereco, 
                cidade = :cidade, 
                estado = :estado,
                foto = :foto
                WHERE id_brs = :id_brs AND id_bar = :id_bar";

        $conx = $this->conexao->prepare($sql);

        $conx->bindValue(":nso", $dados['nome_social']);
        $conx->bindValue(":rso", $dados['razao_social']);
        $conx->bindValue(":cnpj", $dados['cnpj']);
        $conx->bindValue(":cep", $dados['cep']);
        $conx->bindValue(":endereco", $dados['endereco']);
        $conx->bindValue(":cidade", $dados['cidade']);
        $conx->bindValue(":estado", $dados['estado']);
        $conx->bindValue(":foto", $foto);
        $conx->bindValue(":id_brs", $id_brs);
        $conx->bindValue(":id_bar", $id_bar);

        return $conx->execute();
    }
}
