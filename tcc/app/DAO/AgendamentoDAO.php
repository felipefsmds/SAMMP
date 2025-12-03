<?php

namespace App\DAO;

use PDO;
use PDOException;


class AgendamentoDAO
{

    private $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }


    public function contarAgendamentosPorBarbearias(array $idsBarbearias): int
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

        // Assumindo que a tabela de agendamentos se chama 'agendamentos' e tem a coluna 'id_brs'
        $sql = "
            SELECT 
                COUNT(*) as total
            FROM agendamentos a
            WHERE a.id_brs IN ($placeholders)
        ";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute($idsBarbearias);

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            return (int)($resultado['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Erro ao contar agendamentos: " . $e->getMessage());
            return 0;
        }
    }


    public function buscarAgendamentosPendentesPorBarbeiro(int $idBarbeiro): array
    {
        // Assumindo que a tabela de agendamentos se chama 'agendamentos', 
        // a coluna do barbeiro é 'id_barbeiro' e o status é 'status'
        // E que o status inicial é 'pendente'
        $sql = "
            SELECT 
                a.id, a.data_agendamento, a.hora_agendamento, a.id_cliente, a.id_servico, a.id_barbeiro,
                c.nome as nome_cliente, 
                s.nome as nome_servico
            FROM agendamentos a
            JOIN clientes c ON a.id_cliente = c.id
            JOIN servicos s ON a.id_servico = s.id
            WHERE a.id_barbeiro = :id_barbeiro AND a.status = 'pendente'
            ORDER BY a.data_agendamento ASC, a.hora_agendamento ASC
        ";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id_barbeiro', $idBarbeiro, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar agendamentos pendentes: " . $e->getMessage());
            return [];
        }
    }


    public function concluirAgendamento(int $idAgendamento): bool
    {
        // Assumindo que a tabela de agendamentos se chama 'agendamentos' e a coluna de status é 'status'
        $sql = "
            UPDATE agendamentos 
            SET status = 'concluido' 
            WHERE id = :id_agendamento
        ";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id_agendamento', $idAgendamento, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao concluir agendamento: " . $e->getMessage());
            return false;
        }
    }


    public function buscarAgendamentosConcluidosPorBarbeiro(int $idBarbeiro): array
    {
        // O SELECT é o mesmo, apenas o filtro de status muda para 'concluido'
        $sql = "
            SELECT 
                a.id, a.data_agendamento, a.hora_agendamento, a.id_cliente, a.id_servico, a.id_barbeiro,
                c.nome as nome_cliente, 
                s.nome as nome_servico
            FROM agendamentos a
            JOIN clientes c ON a.id_cliente = c.id
            JOIN servicos s ON a.id_servico = s.id
            WHERE a.id_barbeiro = :id_barbeiro AND a.status = 'concluido'
            ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC
        ";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id_barbeiro', $idBarbeiro, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar agendamentos concluídos: " . $e->getMessage());
            return [];
        }
    }


    public function buscarAgendamentosPorCliente(int $idCliente): array
{
    $sql = "
        SELECT 
            a.id_agendamento,
            a.data_hora,
            s.nome AS nome_servico,
            a.status,
            a.nome_cliente,
            a.telefone_cliente,
            b.nome_social AS nome_barbearia
        FROM agendamentos a
        LEFT JOIN servicos s ON a.id_serv = s.id_serv
        LEFT JOIN barbearias b ON a.id_brs = b.id_brs
        WHERE a.id_usu = :idCliente
        ORDER BY a.data_hora DESC
    ";

    try {
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(':idCliente', $idCliente, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erro ao buscar agendamentos do cliente: " . $e->getMessage());
        return [];
    }
}


    public function cancelarAgendamento(int $idAgendamento, int $idCliente): bool
    {
        try {
            $sql = "UPDATE agendamentos 
                SET status = 'cancelado' 
                WHERE id_agendamento = :id AND id_usu = :idCliente";

            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':id', $idAgendamento, PDO::PARAM_INT);
            $stmt->bindValue(':idCliente', $idCliente, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount() > 0; // Retorna TRUE se cancelou
        } catch (PDOException $e) {
            error_log("Erro ao cancelar agendamento: " . $e->getMessage());
            return false;
        }
    }
}
