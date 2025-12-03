<?php
require_once __DIR__ . '../vendor/autoload.php';
require_once __DIR__ . '../config/config.php';

use App\conexaoDB;

$error = '';
$message = '';
$token_valido = false;
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = 'Token de recuperação não fornecido.';
} else {
    try {
        $conexao = (new conexaoDB())->getConnection();
        
        // 1. Verifica se o token é válido e não expirou na TABELA BARBEIROS
        // Assumindo que a coluna de ID do barbeiro é 'id_bar'
        $stmt = $conexao->prepare("SELECT id_bar FROM barbeiros WHERE reset_token = ? AND token_expira_em > NOW()");
        $stmt->execute([$token]);
        $barbeiro = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($barbeiro) {
            $token_valido = true;
            $barbeiro_id = $barbeiro['id_bar'];
        } else {
            $error = "Token inválido ou expirado. Por favor, solicite uma nova recuperação.";
        }
    } catch (Exception $e) {
        error_log('Validação de Token Barbeiro error: ' . $e->getMessage());
        $error = 'Erro no servidor ao validar o token.';
    }
}

if ($token_valido && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (empty($nova_senha) || empty($confirma_senha)) {
        $error = 'Preencha todos os campos de senha.';
    } elseif ($nova_senha !== $confirma_senha) {
        $error = 'As senhas não coincidem.';
    } else {
        try {
            // 2. Atualiza a senha e invalida o token na TABELA BARBEIROS
            // **ATENÇÃO: MANTENDO O SEU PADRÃO DE HASHING (SHA256)**
            $nova_senha_hash = hash('sha256', $nova_senha);
            
            $stmt_update = $conexao->prepare("UPDATE barbeiros SET senha = ?, reset_token = NULL, token_expira_em = NULL WHERE id_bar = ?");
            $stmt_update->execute([$nova_senha_hash, $barbeiro_id]);
            
            $message = "Senha redefinida com sucesso! Você pode fazer login agora.";
            // Redireciona para o login após 3 segundos
            header("Refresh: 3; url=login_barbeiro.php");
            
        } catch (Exception $e) {
            error_log('Redefinição de Senha Barbeiro error: ' . $e->getMessage());
            $error = 'Erro ao redefinir a senha.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha Barbeiro - Sistema Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Paleta Escura Premium (Dark Mode) */
            --bg-primary: #0A0E1A;
            /* Fundo principal (azul escuro) */
            --bg-secondary: #0F1419;
            /* Fundo do container (quase preto) */
            --bg-card: #1A1F2E;
            /* Fundo do card com glass effect */
            --accent-gold: #D4AF37;
            /* Cor de destaque (Dourado) */
            --accent-gold-hover: #F0C755;
            /* Cor de destaque para hover */
            --text-primary: #F5F5F5;
            /* Texto principal claro */
            --text-secondary: #A0A0A0;
            /* Texto secundário/Placeholder */
            --border-color: #2A2F3E;
            /* Cor da borda suave */
            --error-color: #C41E3A;
            /* Cor de erro/alerta */
            --success-color: #10B981; /* Verde esmeralda */
            --success-bg: rgba(16, 185, 129, 0.2);
            --success-border: #10B981;
            --shadow-color: rgba(0, 0, 0, 0.5);
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--bg-primary) 0%, #0D1117 100%);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: auto;
        }

        .container {
            /* Glass Effect */
            background: rgba(26, 31, 46, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.1);
            box-shadow: 0 10px 40px var(--shadow-color);
            
            padding: 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s ease-out;
        }

        .container h2 {
            color: var(--text-primary);
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 32px;
        }
        
        .container p {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
        }
        
        .main-button {
            width: 40%;
            padding: 16px;
            background: linear-gradient(135deg, var(--accent-gold) 0%, #B8941F 100%);
            color: var(--bg-primary);
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
        }

        .main-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .main-button:active {
            transform: scale(0.98);
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 15px;
            color: var(--text-secondary);
        }
        
        .footer-text a {
            color: var(--accent-gold);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .footer-text a:hover {
            color: var(--accent-gold-hover);
            text-decoration: underline;
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(196, 30, 58, 0.2) 0%, rgba(196, 30, 58, 0.1) 100%);
            border-left: 4px solid var(--error-color);
            color: var(--text-primary);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.1) 100%);
            border-left: 4px solid var(--success-color);
            color: var(--text-primary);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error svg, .alert-success svg {
            width: 20px;
            height: 20px;
            color: var(--accent-gold);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .voltar {
            position: absolute;
            top: 30px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: rgba(26, 31, 46, 0.8);
            backdrop-filter: blur(5px);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .voltar:hover {
            background: rgba(26, 31, 46, 0.9);
            color: var(--accent-gold);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }
        
        .voltar svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>
<body>
    <a href="painel/esqueci_senha_barbeiro.php" class="voltar" aria-label="Voltar para o Login">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Voltar
    </a>
    
    <div class="container">
        <div style="text-align: center; margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="width: 56px; height: 56px; color: var(--accent-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2v5a2 2 0 01-2 2h-2m-2 0h-2m-2 0H7a2 2 0 01-2-2V9a2 2 0 012-2h2m4 0V5a2 2 0 00-2-2h-2a2 2 0 00-2 2v2m4 0h-4" />
            </svg>
        </div>
        
        <h2>Redefinir Senha Barbeiro</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($message)): ?>
            <div class="alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?= $message ?></span>
            </div>
        <?php endif; ?>
        
        <?php if ($token_valido && empty($message)): ?>
            <p>Insira sua nova senha para a conta de barbeiro associada a este link.</p>
            <form action="redefinir_senha_barbeiro.php?token=<?= urlencode($token) ?>" method="POST">
                <div class="form-group">
                    <label for="nova_senha">Nova Senha</label>
                    <input type="password" id="nova_senha" name="nova_senha" placeholder="Mínimo 6 caracteres" required />
                </div>

                <div class="form-group">
                    <label for="confirma_senha">Confirme a Nova Senha</label>
                    <input type="password" id="confirma_senha" name="confirma_senha" placeholder="Repita a nova senha" required />
                </div>

                <button type="submit" class="main-button">
                    <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--bg-primary);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Redefinir Senha
                    </span>
                </button>
            </form>
        <?php elseif (empty($message)): ?>
            <p>Ocorreu um erro. Por favor, volte para a página de login e solicite a recuperação novamente.</p>
        <?php endif; ?>

        <div class="footer-text">
            <a href="painel/login.php">Voltar para o Login</a>
        </div>
    </div>
</body>
</html>