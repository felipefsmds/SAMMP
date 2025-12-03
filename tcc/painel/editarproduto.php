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

// Busca o produto
$produto = $produtoDAO->buscarProdutoPorId($id_produto);

if (!$produto) {
    header('Location: painel.php?aba=produtos');
    exit;
}

$erro = '';
$sucesso = '';

// Processa o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $situacao = $_POST['situacao'] ?? 'disponivel';
    $imagem_atual = $produto['imagem'];
    $imagem_nova = $imagem_atual;

    // Validações
    if (empty($nome)) {
        $erro = 'O nome do produto é obrigatório.';
    } elseif (empty($preco) || !is_numeric($preco) || $preco <= 0) {
        $erro = 'O preço deve ser um valor válido maior que zero.';
    } else {
        // Upload de nova imagem (se fornecida)
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($extensao, $extensoes_permitidas)) {
                $erro = 'Formato de imagem não permitido. Use: jpg, jpeg, png, gif ou webp.';
            } else {
                $pasta_destino = '../uploads/produtos_img/';
                if (!is_dir($pasta_destino)) {
                    mkdir($pasta_destino, 0777, true);
                }
                
                $nome_arquivo = uniqid() . '_' . time() . '.' . $extensao;
                $caminho_completo = $pasta_destino . $nome_arquivo;
                
                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_completo)) {
                    $imagem_nova = '/uploads/produtos_img/' . $nome_arquivo;
                    
                    // Remove imagem antiga se existir
                    if (!empty($imagem_atual) && file_exists('..' . $imagem_atual)) {
                        unlink('..' . $imagem_atual);
                    }
                }
            }
        }

        if (empty($erro)) {
            $dados = [
                'nome' => $nome,
                'descricao' => $descricao,
                'preco' => $preco,
                'situacao' => $situacao,
                'imagem' => $imagem_nova
            ];

            $produtoDAO->atualizarProduto($id_produto, $dados);
            $sucesso = 'Produto atualizado com sucesso!';
            
            // Atualiza os dados para exibir
            $produto = $produtoDAO->buscarProdutoPorId($id_produto);
        }
    }
    header("Location: painel.php?aba=produtos");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - SAMMP</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 32px;
            text-align: center;
        }

        .header h1 {
            font-size: 32px;
            color: var(--accent-gold);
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

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .preview-image {
            margin-top: 12px;
            text-align: center;
        }

        .preview-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid var(--border-color);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background: var(--accent-gold);
            color: var(--bg-primary);
        }

        .btn-primary:hover {
            background: var(--accent-gold-hover);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: var(--bg-primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Editar Produto</h1>
            <p>Atualize as informações do produto</p>
        </div>

        <div class="card">
            <?php if (!empty($erro)): ?>
                <div class="alert alert-error">❌ <?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success">✅ <?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nome">Nome do Produto *</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao"><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="preco">Preço (R$) *</label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?= htmlspecialchars($produto['preco']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="situacao">Situação</label>
                    <select id="situacao" name="situacao">
                        <option value="disponivel" <?= $produto['situacao'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                        <option value="indisponivel" <?= $produto['situacao'] === 'indisponivel' ? 'selected' : '' ?>>Indisponível</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="imagem">Imagem do Produto</label>
                    <input type="file" id="imagem" name="imagem" accept="image/*">
                    
                    <?php if (!empty($produto['imagem'])): ?>
                        <div class="preview-image">
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 8px;">Imagem atual:</p>
                            <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="Imagem atual">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <a href="painel.php?aba=produtos" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>