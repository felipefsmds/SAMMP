<?php

namespace App\DAO;

use PDO;
use PDOException;


class ServicoDAO {
    
    private $conexao;
    
    public function __construct(PDO $conexao) {
        $this->conexao = $conexao;
    }
    
    
    public function buscarServicos(array $idsBarbearias) {       
        error_log("ServicoDAO::buscarServicos() - IDs recebidos: " . print_r($idsBarbearias, true));
        // Se não houver IDs, retorna array vazio
        if (empty($idsBarbearias)) {
            error_log("ServicoDAO::buscarServicos() - Array de IDs vazio, retornando array vazio");
            return [];
        }
        
        // Validar e sanitizar os IDs
        $idsBarbearias = array_map('intval', $idsBarbearias);
        $idsBarbearias = array_filter($idsBarbearias, function($id) {
            return $id > 0;
        });
        
        if (empty($idsBarbearias)) {
            error_log("ServicoDAO::buscarServicos() - Nenhum ID válido após sanitização");
            return [];
        }
        
        // Criar placeholders para a query (?, ?, ?)
        $placeholders = implode(',', array_fill(0, count($idsBarbearias), '?'));
        
        // Query SQL
        $sql = "
            SELECT 
                s.id_serv,
                s.nome,
                s.descricao,
                s.preco,
                s.data_cadastro,
                sb.id_brs AS id_barbearia,
                b.nome_social AS nome_barbearia
            FROM servicos s
            INNER JOIN servicos_barbearias sb ON s.id_serv = sb.id_serv
            INNER JOIN barbearias b ON sb.id_brs = b.id_brs
            WHERE sb.id_brs IN ($placeholders)
            ORDER BY s.nome ASC
        ";
        
        
        error_log("ServicoDAO::buscarServicos() - Query: " . $sql);
        error_log("ServicoDAO::buscarServicos() - Parâmetros: " . implode(', ', $idsBarbearias));
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute($idsBarbearias);
            
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // ====================================================================
            // DEBUG: Log dos resultados
            // ====================================================================
            error_log("ServicoDAO::buscarServicos() - Total de resultados: " . count($resultados));
            
            if (empty($resultados)) {
                error_log("ServicoDAO::buscarServicos() - ATENÇÃO: Nenhum serviço encontrado!");
                error_log("ServicoDAO::buscarServicos() - Verifique se:");
                error_log("  1. Existem serviços cadastrados na tabela 'servicos'");
                error_log("  2. Existem relacionamentos na tabela 'servicos_barbearias'");
                error_log("  3. Os IDs de barbearia estão corretos: " . implode(', ', $idsBarbearias));
            }
            
            return $resultados;
            
        } catch (PDOException $e) {
            // ====================================================================
            // ERRO: Log do erro
            // ====================================================================
            error_log("ServicoDAO::buscarServicos() - ERRO PDO: " . $e->getMessage());
            error_log("ServicoDAO::buscarServicos() - Código do erro: " . $e->getCode());
            
            
            throw $e;
        }
    }
    
   
    
    
   
    public function buscarPorId(int $id) {
        $sql = "SELECT * FROM servicos WHERE id_serv = ?";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar serviço por ID: " . $e->getMessage());
            return false;
        }
    }
    
    
    public function cadastrar(array $dados) {
        $sql = "INSERT INTO servicos (nome, descricao, preco) VALUES (?, ?, ?)";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([
                $dados['nome'],
                $dados['descricao'] ?? null,
                $dados['preco']
            ]);
            
            return (int)$this->conexao->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar serviço: " . $e->getMessage());
            return false;
        }
    }
    
    
    public function associarServicoBarbearia(int $idServico, int $idBarbearia) {
        $sql = "INSERT INTO servicos_barbearias (id_serv, id_brs) VALUES (?, ?)";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([$idServico, $idBarbearia]);
        } catch (PDOException $e) {
            error_log("Erro ao associar serviço à barbearia: " . $e->getMessage());
            return false;
        }
    }
    
    
    public function listarTodos() {
        $sql = "SELECT * FROM servicos ORDER BY nome ASC";
        
        try {
            $stmt = $this->conexao->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao listar todos os serviços: " . $e->getMessage());
            return [];
        }
    }
    
   
    public function contarTotal() {
        $sql = "SELECT COUNT(*) as total FROM servicos";
        
        try {
            $stmt = $this->conexao->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$resultado['total'];
        } catch (PDOException $e) {
            error_log("Erro ao contar serviços: " . $e->getMessage());
            return 0;
        }
    }
    
   
    public function contarRelacionamentos() {
        $sql = "SELECT COUNT(*) as total FROM servicos_barbearias";
        
        try {
            $stmt = $this->conexao->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$resultado['total'];
        } catch (PDOException $e) {
            error_log("Erro ao contar relacionamentos: " . $e->getMessage());
            return 0;
        }
    }
    

    
    public function atualizar(array $dados) {
        $sql = "UPDATE servicos SET nome = ?, descricao = ?, preco = ? WHERE id_serv = ?";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([
                $dados['nome'],
                $dados['descricao'] ?? null,
                $dados['preco'],
                $dados['id_serv']
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao atualizar serviço: " . $e->getMessage());
            return false;
        }
    }

    
    public function desassociarServicoDeBarbearias(int $idServico, array $idsBarbearias) {
        if (empty($idsBarbearias)) {
            return true; // Nada para desassociar
        }
        
        $placeholders = implode(',', array_fill(0, count($idsBarbearias), '?'));
        $sql = "DELETE FROM servicos_barbearias WHERE id_serv = ? AND id_brs IN ($placeholders)";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $params = array_merge([$idServico], $idsBarbearias);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Erro ao desassociar serviço de barbearias: " . $e->getMessage());
            return false;
        }
    }

    
    public function buscarBarbeariasDoServico(int $idServico) {
        $sql = "
            SELECT 
                b.id_brs, 
                b.nome_social 
            FROM servicos_barbearias sb
            JOIN barbearias b ON sb.id_brs = b.id_brs
            WHERE sb.id_serv = ?
        ";
        
        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$idServico]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar barbearias do serviço: " . $e->getMessage());
            return [];
        }
    }
        
}