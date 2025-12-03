<?php
// Endpoint para alternar favorito. Quando o usuário estiver logado, grava em tabela 'favoritos' (se existir).
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();


$barberId = isset($_POST['barber_id']) ? trim($_POST['barber_id']) : null;
$action = isset($_POST['action']) ? trim($_POST['action']) : null;

if (empty($barberId) || !in_array($action, ['add','remove'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Parâmetros inválidos']);
    exit;
}

// Se o usuário estiver autenticado, tenta persistir no banco
$userId = $_SESSION['id_usu'] ?? null;
if (!empty($userId)) {
    try {
    
    $conexao = (new \App\conexaoDB())->getConnection();

        if ($action === 'add') {
            // evita duplicatas se já existir
            $ins = $conexao->prepare('INSERT IGNORE INTO favoritos (id_usu, id_brs) VALUES (?, ?)');
            $ins->execute([$userId, $barberId]);
        } else {
            $del = $conexao->prepare('DELETE FROM favoritos WHERE id_usu = ? AND id_brs = ?');
            $del->execute([$userId, $barberId]);
        }

        // retorna lista atualizada de favoritos do usuário
        $list = [];
        $q = $conexao->prepare('SELECT id_brs FROM favoritos WHERE id_usu = ?');
        $q->execute([$userId]);
        $list = $q->fetchAll(PDO::FETCH_COLUMN, 0);

        echo json_encode(['status' => 'success', 'action' => $action, 'favorites' => $list]);
        exit;
    } catch (Exception $e) {
        // em caso de erro de BD, cai para fallback em sessão
        error_log('toggle_favorite DB error: ' . $e->getMessage());
    }
}

// Fallback: armazenar na sessão para usuários não logados ou se tabela não existir
if (!isset($_SESSION['favorites']) || !is_array($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

if ($action === 'add') {
    if (!in_array($barberId, $_SESSION['favorites'])) {
        $_SESSION['favorites'][] = $barberId;
    }
    echo json_encode(['status' => 'success', 'action' => 'add', 'favorites' => $_SESSION['favorites']]);
    exit;
} else {
    // remove
    $_SESSION['favorites'] = array_values(array_filter($_SESSION['favorites'], function($v) use ($barberId) { return $v != $barberId; }));
    echo json_encode(['status' => 'success', 'action' => 'remove', 'favorites' => $_SESSION['favorites']]);
    exit;
}

?>
