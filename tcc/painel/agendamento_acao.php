<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;


if (!isset($_SESSION['barbeiro_id'])) {
    exit("Acesso negado.");
}

if (!isset($_POST['acao'], $_POST['id'])) {
    exit("Dados inválidos.");
}

$acao = $_POST['acao'];
$id = intval($_POST['id']);

if ($id <= 0) exit("ID inválido.");

try {
    $con = (new conexaoDB())->getConnection();

    if ($acao === "confirmar") {
        $sql = "UPDATE agendamentos SET status = 'confirmado' WHERE id_agendamento = ?";
    } elseif ($acao === "cancelar") {
        $sql = "UPDATE agendamentos SET status = 'cancelado' WHERE id_agendamento = ?";
    } else {
        exit("Ação inválida.");
    }

    $stmt = $con->prepare($sql);
    $stmt->execute([$id]);

    echo "Status atualizado com sucesso.";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
