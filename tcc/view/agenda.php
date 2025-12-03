<?php

require '../vendor/autoload.php';
require_once '../config/config.php';

use App\conexaoDB;
use App\DAO\AgendamentoDAO;

$conexao = (new conexaoDB())->getConnection(); // retorna PDO
$agendamentoDAO = new AgendamentoDAO($conexao);
if(!isset($_SESSION['id_usu'])){
    header('Location: login_user.php');
    exit;
}
$idCliente = $_SESSION['id_usu'] ?? 0;

if ($idCliente === 0) {
    die("Erro: Cliente não logado.");
}


$agendamentos = $agendamentoDAO->buscarAgendamentosPorCliente($idCliente);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Minha Agenda de Agendamentos</title>
    <style>
        /* Estilos Modernos */
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-bg: #f8f9fa;
            --dark-text: #343a40;
            --border-color: #dee2e6;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            padding: 20px;
        }

        h1 {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Estilo da Tabela */
        table {
            width: 100%;
            border-collapse: separate; /* Para usar border-radius */
            border-spacing: 0;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden; /* Para o border-radius funcionar */
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        /* Estilo para a última linha da tabela */
        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Efeito de hover na linha */
        tbody tr:hover {
            background-color: #f1f1f1;
            transition: background-color 0.3s ease;
        }

        /* Estilos de Status (Tags/Badges) */
        .status-pendente,
        .status-concluido,
        .status-cancelado {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
        }

        .status-pendente {
            background-color: #fff3cd; /* Amarelo claro */
            color: var(--warning-color); /* Amarelo escuro */
            border: 1px solid var(--warning-color);
        }

        .status-concluido {
            background-color: #d4edda; /* Verde claro */
            color: var(--success-color); /* Verde escuro */
            border: 1px solid var(--success-color);
        }

        .status-cancelado {
            background-color: #f8d7da; /* Vermelho claro */
            color: var(--danger-color); /* Vermelho escuro */
            border: 1px solid var(--danger-color);
        }
        
        /* Mensagem de vazio */
        p {
            padding: 15px;
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: 5px;
        }
    </style>
</head>

<body>
     <a href="../index.php" style="text-decoration: none; width: 30px; display: inline-block;"><p style="padding: 10px; font-size: 20px"><</p></a>   
    <h1>Minha Agenda</h1>

    <?php if (empty($agendamentos)): ?>
        <p>Você não possui agendamentos registrados.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Data</th>
                    <th>Barbearia</th>
                    <th>Hora</th>
                    <th>Serviço</th>
                    <th>Situação</th>
                    <th>Cancelar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agendamentos as $agendamento): ?>
                    <tr>
                        <td><?= htmlspecialchars($agendamento['nome_cliente']); ?></td>
                        <td><?= date("d/m/Y", strtotime($agendamento['data_hora'])); ?></td>
                        <td><?= htmlspecialchars($agendamento['nome_barbearia']); ?></td>
                        <td><?= date("H:i", strtotime($agendamento['data_hora'])); ?></td>
                        <td><?= htmlspecialchars($agendamento['nome_servico']); ?></td>
                        <td>
                        <?php
                        $status = strtolower($agendamento['status']);
                        $classe_status = 'status-' . $status;
                        ?>
                        <span class="<?php echo $classe_status; ?>">
                            <?php echo htmlspecialchars(ucfirst($status)); ?>
                        </span>
                        </td>
                        <td>
                            <?php if ($agendamento['status'] !== 'cancelado'): ?>
                                <form method="POST" action="cancelar_agendamento.php" onsubmit="return confirm('Tem certeza que deseja cancelar este agendamento?');">
                                    <input type="hidden" name="id_agendamento" value="<?= htmlspecialchars($agendamento['id_agendamento']); ?>">
                                    <button type="submit" style="background:#a52a2a;color:#fff;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;">
                                        Cancelar
                                    </button>
                                </form>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>

</html>
