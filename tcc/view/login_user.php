<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use App\conexaoDB;

if (isset($_POST['email']) && isset($_POST['password'])) {
    // Inicia a sessão se ainda não estiver iniciada (boa prática em páginas com $_SESSION)
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = isset($_POST['password']) ? $_POST['password'] : null;

    if (!$email || !$senha) {
        echo "<script>alert('Preencha email e senha corretamente.');</script>";
    } else {
        try {
            // **ATENÇÃO DE SEGURANÇA**: O uso de hash('sha256', $senha) para armazenamento de senhas NÃO é seguro o suficiente.
            // Para produção, use sempre **password_hash()** e **password_verify()** do PHP, que são projetados para hashing de senhas.
            // O código abaixo mantém a sua lógica original de verificação, mas é um ponto de atenção.
            $pdo = (new conexaoDB())->getConnection();
            $stmt = $pdo->prepare("SELECT id_usu FROM usuarios WHERE email = ? AND senha = ?");
            $stmt->execute([$email, hash('sha256', $senha)]);

            if ($stmt->rowCount() > 0) {
                $id = $stmt->fetchColumn();
                // Normaliza duas chaves de sessão para compatibilidade com outras páginas
                $_SESSION['id_usu'] = $id;
                $_SESSION['user_id'] = $id;
                header("Location: " . BASE_URL);
                exit;
            }
            echo "<script>alert('Usuário não encontrado.');</script>";

        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            echo "<script>alert('Erro no servidor. Tente novamente mais tarde.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar na Sua Conta - Sistema Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Paleta Clara Aprimorada */
            --bg-primary: #F0F2F5; /* Fundo principal (cinza claro suave) */
            --bg-secondary: #FFFFFF; /* Fundo do container (branco puro) */
            --highlight: #D4AF37; /* Cor de destaque (Dourado) */
            --highlight-dark: #b8941f; /* Cor de destaque para hover */
            --text-dark: #1A1A1A; /* Texto principal escuro */
            --text-light: #6c757d; /* Texto secundário/Placeholder */
            --border-color: #E0E0E0; /* Cor da borda suave */
            --error-color: #C41E3A; /* Cor de erro/alerta */
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--bg-primary) 0%, #E8EAEF 100%);
            color: var(--text-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: auto;
        }

        .login-container {
            background-color: var(--bg-secondary);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); 
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s ease-out;
        }

        .login-container h2 {
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 32px; /* Título maior */
        }
        
        .login-container p {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px; /* Mais espaçamento */
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 600; /* Mais destaque */
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 14px; /* Maior padding */
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background-color: #fcfcfc;
            color: var(--text-dark);
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--highlight);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15); /* Sombra mais suave */
        }
        
        /* Estilo para o botão de Login */
        .login-button {
            width: 30%;
            padding: 16px; /* Botão maior */
            background: linear-gradient(135deg, var(--highlight) 0%, var(--highlight-dark) 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .login-button:active {
            transform: scale(0.98);
        }

        /* Estilos para os links/textos de apoio */
        .footer-text, .footer-cad {
            text-align: center;
            margin-top: 20px;
            font-size: 15px;
            color: var(--text-light);
        }
        
        .footer-cad a {
            color: var(--highlight);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .footer-cad a:hover {
            color: var(--highlight-dark);
            text-decoration: underline;
        }

        .footer-text {
             color: var(--text-light);
             cursor: pointer;
             transition: color 0.3s;
        }
        
        .footer-text:hover {
             color: var(--highlight);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Botão/Link de Voltar */
        .voltar {
            position: absolute;
            top: 30px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        
        .voltar:hover {
            background-color: #fcfcfc;
            color: var(--highlight);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
        
        .voltar svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>
<body>
    <a href="../index.php" class="voltar" aria-label="Voltar para a Página Inicial">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Voltar
    </a>
    
    <div class="login-container">
        <div style="text-align: center; margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="width: 56px; height: 56px; color: var(--highlight);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        
        <h2>Bem-vindo de Volta</h2>
        <p>Acesse sua área de agendamentos e serviços.</p>
        
        <form action="login_user.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required />
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="Insira sua senha" required />
            </div>

            <button type="submit" name="submit" class="login-button">
                <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: white;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Entrar
                </span>
            </button>
        </form>

        <div class="footer-text"><a href="esqueci_senha.php">Esqueceu a senha?</a></div>
        <div class="footer-cad">Não tem uma conta? <a href="cadastro_user.php">Cadastre-se</a></div>
    </div>
    </body>
</html>