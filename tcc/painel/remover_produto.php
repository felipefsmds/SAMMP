<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;
use App\DAO\ProdutoDAO;
use App\DAO\barbeariaDAO;

$conexao = (new conexaoDB())->getConnection();

// Protege a página: exige que barbeiro esteja logado
if (!isset($_SESSION['barbeiro_id']) || empty($_SESSION['barbeiro_id'])) {
    header('Location: login.php');
    exit;
}

$produtoDAO = new ProdutoDAO($conexao);
$barbeariaDAO = new barbeariaDAO($conexao);

// Busca barbearias do barbeiro
$barbearias = $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id']);
$idsBarbearias = array_map(fn($b) => (int)$b['id_brs'], $barbearias);

// Verifica se o ID foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: painel.php?aba=produtos');
    exit;
}

$id_produto = (int)$_GET['id'];

// Busca o produto e suas barbearias associadas
$produto = $produtoDAO->buscarProdutoPorId($id_produto);

if (!$produto) {
    header('Location: painel.php?aba=produtos');
    exit;
}

// Busca as barbearias onde este produto está cadastrado
$barbeariasProduto = $produtoDAO->buscarBarbeariasAssociadas($id_produto, $idsBarbearias);

$erro = '';
$sucesso = '';

// Processa a remoção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    
    if ($acao === 'remover_especifica') {
        $id_barbearia = (int)($_POST['id_barbearia'] ?? 0);
        
        if (empty($id_barbearia)) {
            $erro = 'Selecione uma barbearia.';
        } elseif (!in_array($id_barbearia, $idsBarbearias)) {
            $erro = 'Você não tem permissão para remover desta barbearia.';
        } else {
            $sucesso_remocao = $produtoDAO->removerProdutoDaBarbearia($id_produto, $id_barbearia);
            
            if ($sucesso_remocao) {
                // Verifica se ainda há barbearias associadas
                $barbeariasProduto = $produtoDAO->buscarBarbeariasAssociadas($id_produto, $idsBarbearias);
                
                if (empty($barbeariasProduto)) {
                    // Se não há mais barbearias, remove o produto completamente
                    $produtoDAO->removerProduto($id_produto);
                    $sucesso = 'Produto removido completamente (não há mais barbearias associadas).';
                    header('Location: painel.php?aba=produtos');
                    exit;
                } else {
                    $sucesso = 'Produto removido da barbearia selecionada com sucesso!';
                }
            } else {
                $erro = 'Erro ao remover produto da barbearia.';
            }
        }
    } elseif ($acao === 'remover_todas') {
        $sucesso_remocao = $produtoDAO->removerProduto($id_produto);
        
        if ($sucesso_remocao) {
            $sucesso = 'Produto removido de todas as barbearias com sucesso!';
            header('Location: painel.php?aba=produtos');
            exit;
        } else {
            $erro = 'Erro ao remover produto.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remover Produto - SAMMP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <style>
        :root {
            --bg-primary: #0A0E1A;
            --bg-secondary: #0F1419;
            --bg-card: #1A1F2E;
            --accent-gold: #D4AF37;
            --accent-gold-hover: #F0C755;
            --text-primary: #F5F5F5;
            --text-secondary: #A0A0A0;
            --text-muted: #6B7280;
            --border-color: #2A2F3E;
            --error-color: #EF4444;
            --success-color: #22C55E;
            --danger-color: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-primary) 0%, #0D1117 100%);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 32px;
            text-align: center;
        }

        .header h1 {
            font-size: 32px;
            color: var(--danger-color);
            margin-bottom: 8px;
        }

        .header p {
            color: var(--text-secondary);
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: var(--error-color);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            color: var(--success-color);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .produto-info {
            background: var(--bg-secondary);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .produto-info h3 {
            color: var(--accent-gold);
            margin-bottom: 12px;
            font-size: 20px;
        }

        .produto-info p {
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .produto-info strong {
            color: var(--text-primary);
        }

        .opcoes-remocao {
            margin-top: 24px;
        }

        .opcao-card {
            background: var(--bg-secondary);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .opcao-card:hover {
            border-color: var(--accent-gold);
            transform: translateX(4px);
        }

        .opcao-card.danger:hover {
            border-color: var(--danger-color);
        }

        .opcao-card h4 {
            color: var(--text-primary);
            margin-bottom: 8px;
            font-size: 16px;
        }

        .opcao-card p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 12px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
        }

        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .form-group select:focus {
            outline: none;
            border-color: var(--accent-gold);
        }

        .btn {
            width: 100%;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-danger {
            background: var(--danger-color);
            color: #fff;
        }

        .btn-danger:hover {
            background: #B91C1C;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: var(--accent-gold);
            color: var(--bg-primary);
        }

        .btn-warning:hover {
            background: var(--accent-gold-hover);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            margin-top: 16px;
        }

        .btn-secondary:hover {
            background: var(--bg-primary);
        }

        .barbearias-list {
            list-style: none;
            margin-top: 12px;
        }

        .barbearias-list li {
            padding: 8px 12px;
            background: var(--bg-primary);
            border-radius: 6px;
            margin-bottom: 6px;
            color: var(--text-secondary);
        }

        .warning-box {
            background: rgba(239, 68, 68, 0.1);
            border: 2px solid var(--danger-color);
            border-radius: 8px;
            padding: 16px;
            margin-top: 20px;
            text-align: center;
        }

        .warning-box strong {
            color: var(--danger-color);
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ Remover Produto</h1>
            <p>Escolha como deseja remover o produto</p>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-error">❌ <?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <?php if (!empty($sucesso)): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="produto-info">
                <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                <p><strong>Preço:</strong> R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></p>
                <?php if (!empty($produto['descricao'])): ?>
                    <p><strong>Descrição:</strong> <?= htmlspecialchars($produto['descricao']) ?></p>
                <?php endif; ?>
                <p><strong>Situação:</strong> <?= $produto['situacao'] === 'disponivel' ? 'Disponível' : 'Indisponível' ?></p>
            </div>

            <?php if (count($barbeariasProduto) > 1): ?>
                <div class="opcoes-remocao">
                    <h3 style="color: var(--text-primary); margin-bottom: 16px;">Opções de Remoção:</h3>

                    <div class="opcao-card">
                        <h4>📍 Remover de uma barbearia específica</h4>
                        <p>O produto continuará disponível nas outras barbearias</p>
                        
                        <form method="POST">
                            <input type="hidden" name="acao" value="remover_especifica">
                            <div class="form-group">
                                <label for="id_barbearia">Selecione a barbearia:</label>
                                <select name="id_barbearia" id="id_barbearia" required>
                                    <option value="">-- Escolha uma barbearia --</option>
                                    <?php foreach ($barbeariasProduto as $barb): ?>
                                        <option value="<?= $barb['id_brs'] ?>">
                                            <?= htmlspecialchars($barb['nome_social']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-warning">Remover da Barbearia Selecionada</button>
                        </form>
                    </div>

                    <div class="opcao-card danger">
                        <h4>⚠️ Remover de todas as barbearias</h4>
                        <p>O produto será excluído completamente do sistema</p>
                        
                        <p style="color: var(--text-primary); margin-top: 12px;">Este produto está nas seguintes barbearias:</p>
                        <ul class="barbearias-list">
                            <?php foreach ($barbeariasProduto as $barb): ?>
                                <li>📍 <?= htmlspecialchars($barb['nome_social']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <form method="POST" onsubmit="return confirm('⚠️ ATENÇÃO! Esta ação removerá o produto de TODAS as barbearias e não pode ser desfeita. Confirmar?')">
                            <input type="hidden" name="acao" value="remover_todas">
                            <button type="submit" class="btn btn-danger">Remover de Todas as Barbearias</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="warning-box">
                    <strong>⚠️ Este produto está cadastrado em apenas uma barbearia</strong>
                    <p style="color: var(--text-secondary); margin-top: 8px;">Ao remover, o produto será excluído completamente do sistema.</p>
                </div>

                <form method="POST" onsubmit="return confirm('Tem certeza que deseja remover este produto? Esta ação não pode ser desfeita.')">
                    <input type="hidden" name="acao" value="remover_todas">
                    <button type="submit" class="btn btn-danger" style="margin-top: 20px;">Confirmar Remoção</button>
                </form>
            <?php endif; ?>

            <a href="painel.php?aba=produtos" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</body>
</html>