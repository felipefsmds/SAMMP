<?php
require '../vendor/autoload.php';
require_once '../config/config.php';

use App\conexaoDB;
use App\DAO\AgendamentoDAO;


// Verifica se o usuário está logado
$idCliente = $_SESSION['id_usu'] ?? 0;
if ($idCliente === 0) {
    die("Erro: Cliente não logado.");
}

// Verifica se o ID do agendamento foi enviado
if (!isset($_POST['id_agendamento'])) {
    die("Erro: Agendamento inválido.");
}

$idAgendamento = intval($_POST['id_agendamento']);

$conexao = (new conexaoDB())->getConnection();
$agendamentoDAO = new AgendamentoDAO($conexao);

// Tenta cancelar
$cancelado = $agendamentoDAO->cancelarAgendamento($idAgendamento, $idCliente);

if ($cancelado) {
    header("Location: agenda.php?sucesso=1");
    exit;
} else {
    header("Location: agenda.php?erro=1");
    exit;
}
