<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\conexaoDB;

// Apenas barbeiros logados podem acessar
if (!isset($_SESSION['barbeiro_id'])) {
    header('Location: login.php');
    exit;
}

$id_serv = isset($_REQUEST['id_serv']) ? (int)$_REQUEST['id_serv'] : 0;
$id_brs = isset($_REQUEST['id_brs']) ? (int)$_REQUEST['id_brs'] : 0;

if ($id_serv <= 0 || $id_brs <= 0) {
    header('Location: painel.php?aba=servicos');
    exit;
}

$con = (new conexaoDB())->getConnection();

try {
    // Verifica se a barbearia pertence ao barbeiro logado
    $checkBr = $con->prepare('SELECT id_brs FROM barbearias WHERE id_brs = ? AND id_bar = ? LIMIT 1');
    $checkBr->execute([$id_brs, $_SESSION['barbeiro_id']]);
    if ($checkBr->rowCount() === 0) {
        // não autorizado
        header('Location: painel.php?aba=servicos');
        exit;
    }

    $con->beginTransaction();

    // Remove apenas a associação entre o serviço e esta barbearia
    $delAssoc = $con->prepare('DELETE FROM servicos_barbearias WHERE id_serv = :id_serv AND id_brs = :id_brs');
    $delAssoc->execute(['id_serv' => $id_serv, 'id_brs' => $id_brs]);

    // Verifica se ainda existem outras associações para este serviço
    $chk = $con->prepare('SELECT COUNT(*) FROM servicos_barbearias WHERE id_serv = ?');
    $chk->execute([$id_serv]);
    $remaining = (int)$chk->fetchColumn();

    // Se não houver mais associações, remove o próprio serviço
    if ($remaining === 0) {
        $del = $con->prepare('DELETE FROM servicos WHERE id_serv = ?');
        $del->execute([$id_serv]);
    }

    $con->commit();
} catch (Exception $e) {
    if ($con->inTransaction()) $con->rollBack();
    error_log('Erro removendo serviço: ' . $e->getMessage());
}

header('Location: painel.php?aba=servicos');
exit;
