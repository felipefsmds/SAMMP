<?php
// O erro indica que o caminho './vendor/autoload.php' está incorreto.
// Assumindo que o arquivo está em '.../tcc/painel/' e o 'vendor' está em '.../tcc/'
// O caminho correto deve ser '../vendor/autoload.php'

require '../vendor/autoload.php';
require '../config/config.php'; // Assumindo que config.php também está um nível acima

use App\conexaoDB;

// Inicia sessão e verifica se o barbeiro está logado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['barbeiro_id'])) {
    header('Location: login.php'); // Redireciona para o login se não estiver logado
    exit;
}

$idBarbeiro = $_SESSION['barbeiro_id'];
$idBrs = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mensagem = '';
$tipoMensagem = 'erro';

if ($idBrs <= 0) {
    $mensagem = 'ID da barbearia não fornecido ou inválido.';
} else {
    try {
        $conexao = (new conexaoDB())->getConnection();
        $conexao->beginTransaction();

        // 1. VERIFICAÇÃO DE PROPRIEDADE: Garante que o barbeiro logado é o dono da barbearia
        // CORREÇÃO FINAL: Usando 'id_bar' como a coluna de chave estrangeira do barbeiro,
        // conforme encontrado no arquivo de cadastro (pasted_content_31.txt, linha 15 e 23).
        $stmt = $conexao->prepare("SELECT id_bar FROM barbearias WHERE id_brs = ?");
        $stmt->execute([$idBrs]);
        $barbearia = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$barbearia) {
            $mensagem = 'Barbearia não encontrada.';
            $conexao->rollBack();
        } elseif ($barbearia['id_bar'] != $idBarbeiro) {
            $mensagem = 'Você não tem permissão para excluir esta barbearia.';
            $conexao->rollBack();
        } else {
            // 2. EXCLUSÃO CASCATA (Limpeza de dados associados)
            
            // A. Excluir associações de serviços (tabela N:N)
            $stmt = $conexao->prepare("DELETE FROM servicos_barbearias WHERE id_brs = ?");
            $stmt->execute([$idBrs]);

            // B. Excluir associações de produtos (tabela N:N)
            $stmt = $conexao->prepare("DELETE FROM produtos_barbearias WHERE id_brs = ?");
            $stmt->execute([$idBrs]);

            // C. Excluir agendamentos relacionados (se houver tabela 'agendamentos')
            // $stmt = $conexao->prepare("DELETE FROM agendamentos WHERE id_brs = ?");
            // $stmt->execute([$idBrs]);
            
            // D. Excluir a barbearia principal
            $stmt = $conexao->prepare("DELETE FROM barbearias WHERE id_brs = ?");
            $stmt->execute([$idBrs]);

            $conexao->commit();
            $mensagem = 'Barbearia excluída com sucesso!';
            $tipoMensagem = 'sucesso';
        }

    } catch (\PDOException $e) {
        if ($conexao->inTransaction()) {
            $conexao->rollBack();
        }
        error_log("Erro ao excluir barbearia: " . $e->getMessage());
        $mensagem = 'Erro interno ao tentar excluir a barbearia. Tente novamente.';
    }
}

// Redireciona de volta para o painel com a mensagem
header("Location: painel.php?aba=barbearias&mensagem=" . urlencode($mensagem) . "&tipo=" . $tipoMensagem);
exit;
?>
