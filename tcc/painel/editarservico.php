<?php

// Inclusão de arquivos necessários
require '../vendor/autoload.php';
require '../config/config.php'; // Assume que este arquivo define BASE_URL e outras constantes

// Redirecionamento de segurança: exige que barbeiro esteja logado
if (!isset($_SESSION['barbeiro_id']) || empty($_SESSION['barbeiro_id'])) {
    header('Location: login.php');
    exit;
}

use App\conexaoDB;
use App\DAO\ServicoDAO;
use App\DAO\BarbeariaDAO; // Assumindo que BarbeariaDAO é necessário para buscar as barbearias do barbeiro

$conexao = (new conexaoDB())->getConnection();
$servicoDAO = new ServicoDAO($conexao);
$barbeariaDAO = new BarbeariaDAO($conexao);

$mensagem = '';
$erro = '';
$dadosServico = null;
$servicoId = $_GET['id'] ?? null;

// 1. Processamento do Formulário (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servicoId = $_POST['id_serv'] ?? null;
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(['.', ','], ['', '.'], $_POST['preco'] ?? '0'); // Converte R$ 1.234,56 para 1234.56
    $barbeariasSelecionadas = $_POST['barbearias'] ?? [];

    // Validação básica
    if (empty($servicoId) || !is_numeric($servicoId)) {
        $erro = 'ID do serviço inválido para edição.';
    } elseif (empty($nome)) {
        $erro = 'O nome do serviço é obrigatório.';
    } elseif (!is_numeric($preco) || $preco <= 0) {
        $erro = 'O preço deve ser um valor numérico positivo.';
    } else {
        // Dados para atualização
        $dadosAtualizacao = [
            'id_serv' => (int)$servicoId,
            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => (float)$preco
        ];

        // Tenta atualizar o serviço
        if ($servicoDAO->atualizar($dadosAtualizacao)) {

            // 2. Atualiza o relacionamento com as barbearias
            $idsBarbeariasDoBarbeiro = array_map(function ($b) {
                return (int)$b['id_brs'];
            }, $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id']));

            // Remove o serviço de todas as barbearias do barbeiro
            $servicoDAO->desassociarServicoDeBarbearias($servicoId, $idsBarbeariasDoBarbeiro);

            // Associa o serviço às barbearias selecionadas
            foreach ($barbeariasSelecionadas as $idBarbearia) {
                if (in_array((int)$idBarbearia, $idsBarbeariasDoBarbeiro)) {
                    $servicoDAO->associarServicoBarbearia($servicoId, (int)$idBarbearia);
                }
            }

            $mensagem = 'Serviço atualizado com sucesso!';
            // Recarrega os dados do serviço para refletir as alterações no formulário
            $dadosServico = $servicoDAO->buscarPorId((int)$servicoId);
            header("Location: " . BASE_URL . "/painel/painel.php");
        } else {
            $erro = 'Erro ao atualizar o serviço no banco de dados.';
        }
    }
}

// 2. Carregamento Inicial dos Dados (GET ou após POST)
if ($servicoId) {
    $dadosServico = $servicoDAO->buscarPorId((int)$servicoId);
    if (!$dadosServico) {
        $erro = 'Serviço não encontrado.';
        $servicoId = null; // Impede a exibição do formulário
    }
} else {
    $erro = 'ID do serviço não fornecido.';
}

// 3. Busca das Barbearias do Barbeiro e as Barbearias Atuais do Serviço
$barbeariasDoBarbeiro = $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id']);
$barbeariasAtuaisDoServico = $servicoDAO->buscarBarbeariasDoServico((int)$servicoId);
$idsBarbeariasAtuais = array_column($barbeariasAtuaisDoServico, 'id_brs');


// Se houver erro, tenta preencher o formulário com os dados POST para evitar perda de informação
if ($erro && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dadosServico = [
        'id_serv' => (int)$servicoId,
        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco,
    ];
    // Atualiza as barbearias selecionadas em caso de erro no POST
    $idsBarbeariasAtuais = array_map('intval', $barbeariasSelecionadas);
}

// Se não houver ID de serviço válido, exibe a mensagem de erro e para
if (!$servicoId) {
    // Aqui você pode incluir o cabeçalho e rodapé do painel, se existirem
    // Por simplicidade, apenas exibe a mensagem
    echo "<!DOCTYPE html><html lang='pt-BR'><head><title>Erro</title></head><body>";
    echo "<h1>Erro</h1><p>{$erro}</p>";
    echo "<p><a href='servicos.php'>Voltar para a lista de serviços</a></p>";
    echo "</body></html>";
    exit;
}

// Função auxiliar para formatar preço para exibição no formulário (ex: 12.50 -> 12,50)
function formatarPreco($preco)
{
    return number_format((float)$preco, 2, ',', '');
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Serviço - <?= htmlspecialchars($dadosServico['nome'] ?? 'Serviço') ?></title>
    <!-- Inclua aqui seus links de CSS (Ex: Poppins, CSS do Painel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos base do painel (Adaptados do Anexo 3) */
        :root {
            --bg-primary: #0A0E1A;
            --bg-secondary: #0F1419;
            --bg-card: #1A1F2E;
            --accent-gold: #D4AF37;
            --accent-gold-hover: #F0C755;
            --text-primary: #F5F5F5;
            --text-secondary: #A0A0A0;
            --border-color: #2A2F3E;
            --shadow-color: rgba(0, 0, 0, 0.5);
            --accent-red: #C41E3A;
            --success-color: #10B981;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--bg-primary);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px var(--shadow-color);
            border: 1px solid var(--border-color);
        }

        h1 {
            color: var(--accent-gold);
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: var(--accent-gold);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-secondary);
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--accent-gold);
        }

        .checkbox-item label {
            margin-bottom: 0;
            font-weight: 400;
        }

        .btn-submit {
            display: inline-block;
            padding: 12px 25px;
            background-color: var(--accent-gold);
            color: var(--bg-primary);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-submit:hover {
            background-color: var(--accent-gold-hover);
            transform: translateY(-1px);
        }

        .message-success {
            background-color: #10b98133;
            /* green-500 com transparência */
            color: var(--success-color);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid var(--success-color);
        }

        .message-error {
            background-color: #ef444433;
            /* red-500 com transparência */
            color: var(--accent-red);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid var(--accent-red);
        }

        .back-link {
            display: block;
            margin-top: 20px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--accent-gold);
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Editar Serviço: <?= htmlspecialchars($dadosServico['nome'] ?? '') ?></h1>

        <?php if ($mensagem): ?>
            <div class="message-success"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="message-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="editarservico.php?id=<?= urlencode($servicoId) ?>">
            <input type="hidden" name="id_serv" value="<?= htmlspecialchars($servicoId) ?>">

            <div class="form-group">
                <label for="nome">Nome do Serviço</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($dadosServico['nome'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição (Opcional)</label>
                <textarea id="descricao" name="descricao"><?= htmlspecialchars($dadosServico['descricao'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="preco">Preço (R$)</label>
                <input type="text" id="preco" name="preco" value="<?= htmlspecialchars(formatarPreco($dadosServico['preco'] ?? 0)) ?>" required pattern="[0-9]+([,\.][0-9]{1,2})?" title="Use vírgula ou ponto para separar centavos. Ex: 50,00 ou 50.00">
            </div>

            <div class="form-group">
                <label>Barbearias que Oferecem este Serviço (Selecione as suas barbearias)</label>
                <div class="checkbox-group">
                    <?php if (!empty($barbeariasDoBarbeiro)): ?>
                        <?php foreach ($barbeariasDoBarbeiro as $barbearia): ?>
                            <div class="checkbox-item">
                                <input
                                    type="checkbox"
                                    id="barbearia_<?= $barbearia['id_brs'] ?>"
                                    name="barbearias[]"
                                    value="<?= htmlspecialchars($barbearia['id_brs']) ?>"
                                    <?= in_array((int)$barbearia['id_brs'], $idsBarbeariasAtuais) ? 'checked' : '' ?>>
                                <label for="barbearia_<?= $barbearia['id_brs'] ?>"><?= htmlspecialchars($barbearia['nome_social']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--accent-red);">Você precisa ter barbearias cadastradas para vincular serviços.</p>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-submit">Salvar Alterações</button>
        </form>

        <a href="painel.php?aba=servicos" class="back-link">← Voltar para a lista de serviços</a>
    </div>
</body>

</html>