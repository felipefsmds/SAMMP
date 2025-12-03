<?php

namespace App\DAO;

use PDO;
use PDOException;

class ProdutoDAO
{
    private $tabela = 'produtos';
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }


    public function cadastrarProduto(array $dados)
    {
        try {
            $sql = "INSERT INTO {$this->tabela} (nome, descricao, preco, situacao, imagem) VALUES (:nome, :descricao, :preco, :situacao, :imagem)";

            $conx = $this->conexao->prepare($sql);
            $conx->bindValue(":nome", $dados['nome']);
            $conx->bindValue(":descricao", $dados['descricao']);
            $conx->bindValue(":preco", $dados['preco']);
            // Converte para 1 (disponível) ou 0 (indisponível) se for tinyint
            $situacao_valor = ($dados['situacao'] === 'disponivel' || $dados['situacao'] == 1) ? 1 : 0;
            $conx->bindValue(":situacao", $situacao_valor, PDO::PARAM_INT);
            $conx->bindValue(":imagem", $dados['imagem']);
            $conx->execute();

            return $this->conexao->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar produto: " . $e->getMessage());
            return false;
        }
    }


    public function associarProdutoBarbearia($id_pdt, $id_brs)
    {
        try {
            $tabela = "produtos_barbearias";
            $sql = "INSERT INTO {$tabela} (id_pdt, id_brs) VALUES (:id_pdt, :id_brs)";
            $conx = $this->conexao->prepare($sql);
            $conx->bindValue(":id_pdt", $id_pdt);
            $conx->bindValue(":id_brs", $id_brs);
            $conx->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao associar produto à barbearia: " . $e->getMessage());
            return false;
        }
    }


    public function atualizarProduto(int $id_pdt, array $dados)
    {
        $sql = "
        UPDATE {$this->tabela}
        SET 
            nome = :nome,
            descricao = :descricao,
            preco = :preco,
            situacao = :situacao,
            imagem = :imagem
        WHERE id_pdt = :id_pdt
    ";

        try {
            $stmt = $this->conexao->prepare($sql);

            $stmt->bindValue(":nome", $dados['nome']);
            $stmt->bindValue(":descricao", $dados['descricao']);
            $stmt->bindValue(":preco", $dados['preco']);

            // Converte automaticamente para tinyint (1 ou 0)
            $situacaoValor = (
                isset($dados['situacao']) &&
                ($dados['situacao'] === 'disponivel' || $dados['situacao'] == 1)
            ) ? 1 : 0;

            $stmt->bindValue(":situacao", $situacaoValor, PDO::PARAM_INT);
            $stmt->bindValue(":imagem", $dados['imagem']);
            $stmt->bindValue(":id_pdt", $id_pdt, PDO::PARAM_INT);

            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar produto: " . $e->getMessage());
            return false;
        }
    }



    public function buscarProdutos(array $ids_brs): array
    {
        if (empty($ids_brs)) {
            return [];
        }

        // Sanitiza os IDs e cria placeholders
        $ids_brs_sanitized = array_map('intval', $ids_brs);
        $placeholders = implode(',', array_fill(0, count($ids_brs_sanitized), '?'));

        // Query corrigida - convertendo situacao para texto e usando GROUP_CONCAT
        $sql = "SELECT 
                    p.id_pdt,
                    p.nome,
                    p.descricao,
                    p.preco,
                    p.imagem,
                    p.situacao,
                    GROUP_CONCAT(DISTINCT pb.id_brs) as id_brs,
                    GROUP_CONCAT(DISTINCT b.nome_social SEPARATOR ', ') as barbearias
                FROM produtos_barbearias pb
                INNER JOIN {$this->tabela} p ON pb.id_pdt = p.id_pdt
                LEFT JOIN barbearias b ON pb.id_brs = b.id_brs
                WHERE pb.id_brs IN ({$placeholders})
                GROUP BY p.id_pdt
                ORDER BY p.nome ASC";

        try {
            $stmt = $this->conexao->prepare($sql);

            // Bind dos valores
            $stmt->execute($ids_brs_sanitized);

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Formata o resultado para o relatório (se necessário)
            $produtos_formatados = [];
            foreach ($result as $produto) {
                // Adiciona o campo id_barbearia para compatibilidade com o template do relatório
                $produto['id_barbearia'] = (int)explode(',', $produto['id_brs'])[0];
                $produtos_formatados[] = $produto;
            }

            return $produtos_formatados;
        } catch (PDOException $e) {
            error_log("Erro ao buscar produtos: " . $e->getMessage());
            return [];
        }
    }

    
    public function contarProdutosPorBarbearias(array $idsBarbearias): int
    {
        if (empty($idsBarbearias)) {
            return 0;
        }

        // Sanitizar os IDs
        $idsBarbearias = array_map('intval', $idsBarbearias);
        $idsBarbearias = array_filter($idsBarbearias, function ($id) {
            return $id > 0;
        });

        if (empty($idsBarbearias)) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($idsBarbearias), '?'));

        // Conta os produtos únicos associados às barbearias
        $sql = "
            SELECT 
                COUNT(DISTINCT pb.id_pdt) as total
            FROM produtos_barbearias pb
            WHERE pb.id_brs IN ($placeholders)
        ";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute($idsBarbearias);

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            return (int)($resultado['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Erro ao contar produtos: " . $e->getMessage());
            return 0;
        }
    }

   
    public function removerProduto($id_pdt)
    {
        try {
            // Primeiro remove as associações (ON DELETE CASCADE no DB é melhor, mas mantemos a lógica)
            $sql = "DELETE FROM produtos_barbearias WHERE id_pdt = :id_pdt";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id_pdt", $id_pdt);
            $stmt->execute();

            // Depois remove o produto
            $sql = "DELETE FROM {$this->tabela} WHERE id_pdt = :id_pdt";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id_pdt", $id_pdt);
            $stmt->execute();

            return true;
        } catch (PDOException $e) {
            error_log("Erro ao remover produto: " . $e->getMessage());
            return false;
        }
    }

    
    public function buscarProdutoPorId($id_pdt)
    {
        $sql = "SELECT 
    id_pdt,
    nome,
    descricao,
    preco,
    imagem,
    CASE 
        WHEN situacao = 1 THEN 'disponivel'
        ELSE 'indisponivel'
    END AS situacao
FROM produtos
WHERE id_pdt = :id_pdt
";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id_pdt", $id_pdt);
            $stmt->execute();

            $produto = $stmt->fetch(PDO::FETCH_ASSOC);

            // Retorna o produto ou null
            return $produto ?: null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar produto por ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Busca as barbearias associadas a um produto.
     */
    public function buscarBarbeariasAssociadas($id_pdt, $ids_brs)
    {
        if (empty($ids_brs)) {
            return [];
        }

        // Sanitiza os IDs e cria placeholders
        $ids_brs_sanitized = array_map('intval', $ids_brs);
        $placeholders = implode(',', array_fill(0, count($ids_brs_sanitized), '?'));

        $sql = "SELECT b.id_brs, b.nome_social
                FROM barbearias b
                INNER JOIN produtos_barbearias pb ON b.id_brs = pb.id_brs
                WHERE pb.id_pdt = :id_pdt 
                AND b.id_brs IN ({$placeholders})
                ORDER BY b.nome_social";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id_pdt', $id_pdt);

            // Bind dos valores
            $stmt->execute($ids_brs_sanitized);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar barbearias associadas: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Remove um produto de uma barbearia específica.
     */
    public function removerProdutoDaBarbearia($id_pdt, $id_brs)
    {
        try {
            $sql = "DELETE FROM produtos_barbearias 
                    WHERE id_pdt = :id_pdt AND id_brs = :id_brs";
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(":id_pdt", $id_pdt);
            $stmt->bindValue(":id_brs", $id_brs);
            $stmt->execute();

            return true;
        } catch (PDOException $e) {
            error_log("Erro ao remover produto da barbearia: " . $e->getMessage());
            return false;
        }
    }
}
