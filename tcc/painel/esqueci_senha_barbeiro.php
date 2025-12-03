<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use App\conexaoDB;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$error = '';

if (isset($_POST['email']) && !empty($_POST['email'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $error = 'Por favor, insira um e-mail válido.';
    } else {
        try {
            $conexao = (new conexaoDB())->getConnection();

            // 1. Verifica se o barbeiro existe na TABELA BARBEIROS
            $stmt = $conexao->prepare("SELECT id_bar FROM barbeiros WHERE email = ?");
            $stmt->execute([$email]);
            $barbeiro = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($barbeiro) {
                $barbeiro_id = $barbeiro['id_bar'];

                // 2. Gera um token único e data de expiração (1 hora)
                $token = bin2hex(random_bytes(32));
                $expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));

                // 3. Salva o token no banco de dados (TABELA BARBEIROS)
                $stmt_token = $conexao->prepare("UPDATE barbeiros SET reset_token = ?, token_expira_em = ? WHERE id_bar = ?");
                $stmt_token->execute([$token, $expira_em, $barbeiro_id]);

                // 4. Envia o e-mail
                // **ATENÇÃO: Configure o envio de e-mail aqui**

                // O link aponta para a página de redefinição de barbeiro
                $link_redefinicao = BASE_URL . '/redefinir_senha_barbeiro.php?token=' . $token;


                // Exemplo de integração com PHPMailer (descomente e configure)
                $mail = new PHPMailer(true);


                $mail->isSMTP();
                $mail->CharSet = 'UTF-8';
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'incrivelcontrole2@gmail.com';
                $mail->Password   = 'pcwbgzlsjvfbfeud';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('incrivelcontrole2@gmail.com', 'Sistema SAMMP');
                $mail->addAddress('' . $email . '');
                $mail->isHTML(true);

                $mail->Subject = 'Redefinição de Senha Barbeiro';
                $mail->Body    = "Olá,<br><br>Você solicitou a redefinição de senha. Clique no link abaixo para continuar:<br><br><a href='{$link_redefinicao}'>Redefinir Minha Senha</a><br><br>Se você não solicitou, ignore este e-mail.";
                try {
                    $mail->send();
                    $message = "Um link de recuperação foi enviado!";
                } catch (Exception $e) {
                    $error = "Erro ao enviar e-mail: " . $mail->ErrorInfo;
                }



                // Mensagem de sucesso (para fins de teste/feedback)
                $message = "Um link de recuperação foi enviado para o seu e-mail. Por favor, verifique sua caixa de entrada.";
            } else {
                // Por segurança, é melhor não informar se o e-mail existe ou não
                $message = "O e-mail não está cadastrado. 🤔";
            }
        } catch (Exception $e) {
            error_log('Recuperação de Senha Barbeiro error: ' . $e->getMessage());
            $error = 'Erro no servidor. Tente novamente mais tarde.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha Barbeiro - Sistema Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Variáveis para o Tema Escuro (Padrão) */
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
            --success-color: #10B981;
            /* Verde esmeralda */
            --shadow-color: rgba(0, 0, 0, 0.5);
            --glass-bg: rgba(26, 31, 46, 0.8);
        }

        /* Variáveis para o Tema Claro */
        .light-theme {
            --bg-primary: #F0F2F5; /* Fundo principal claro */
            --bg-secondary: #FFFFFF; /* Fundo secundário (mais claro) */
            --bg-card: #FFFFFF; /* Fundo do card claro */
            --accent-gold: #D4AF37; /* Ouro permanece o mesmo */
            --accent-gold-hover: #B8941F; /* Ouro hover ligeiramente mais escuro */
            --text-primary: #1F2937; /* Texto principal escuro */
            --text-secondary: #6B7280; /* Texto secundário cinza */
            --border-color: #E5E7EB; /* Borda clara */
            --error-color: #DC3545; /* Vermelho mais vibrante para o claro */
            --success-color: #00A86B; /* Verde mais escuro para o claro */
            --shadow-color: rgba(0, 0, 0, 0.1); /* Sombra mais suave */
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%); /* Ajustado para usar var(--bg-secondary) como cor final para o gradiente */
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: auto;
            transition: background-color 0.3s, color 0.3s;
        }

        .container {
            /* Glass Effect */
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.1);
            box-shadow: 0 10px 40px var(--shadow-color);

            padding: 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s ease-out;
            transition: background 0.3s, box-shadow 0.3s;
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
            transition: border-color 0.3s, box-shadow 0.3s, background-color 0.3s, color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
        }

        .main-button {
            width: 50%;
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
        
        .light-theme .alert-error {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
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
        
        .light-theme .alert-success {
            background: linear-gradient(135deg, rgba(0, 168, 107, 0.1) 0%, rgba(0, 168, 107, 0.05) 100%);
        }

        .alert-error svg,
        .alert-success svg {
            width: 20px;
            height: 20px;
            color: var(--accent-gold);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .voltar {
            position: absolute;
            top: 30px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: var(--glass-bg);
            backdrop-filter: blur(5px);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 10px var(--shadow-color);
        }

        .voltar:hover {
            background: var(--bg-card);
            color: var(--accent-gold);
            box-shadow: 0 6px 15px var(--shadow-color);
        }

        .voltar svg {
            width: 20px;
            height: 20px;
        }
        
        /* Estilo do botão de tema */
        #theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--bg-card);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            transition: background 0.3s, color 0.3s, border-color 0.3s;
        }

        #theme-toggle:hover {
            background: var(--bg-secondary);
        }

        #theme-toggle svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>

<body class="dark-theme">
    <button id="theme-toggle" aria-label="Alternar Tema">
        <!-- Ícone do Sol (Tema Claro) - Visível no tema escuro -->
        <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <!-- Ícone da Lua (Tema Escuro) - Visível no tema claro -->
        <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
    </button>

    <a href="painel.php" class="voltar" aria-label="Voltar para o Login">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Voltar
    </a>

    <div class="container">
        <div style="text-align: center; margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="width: 56px; height: 56px; color: var(--accent-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>

        <h2>Recuperar Senha Barbeiro</h2>
        <p>Informe seu e-mail para receber o link de redefinição.</p>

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

        <form action="esqueci_senha_barbeiro.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required />
            </div>

            <button type="submit" class="main-button">
                <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--bg-primary);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-10 12h10a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Enviar Link de Recuperação
                </span>
            </button>
        </form>

        <div class="footer-text">
            Lembrou da senha? <a href="login.php">Voltar para o Login</a>
        </div>
    </div>
    
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        // 1. Função para aplicar o tema
        function applyTheme(theme) {
            if (theme === 'light') {
                body.classList.add('light-theme');
                body.classList.remove('dark-theme');
                sunIcon.style.display = 'block';
                moonIcon.style.display = 'none';
            } else {
                body.classList.add('dark-theme');
                body.classList.remove('light-theme');
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'block';
            }
            localStorage.setItem('theme', theme);
        }

        // 2. Função para alternar o tema
        function toggleTheme() {
            const currentTheme = body.classList.contains('light-theme') ? 'light' : 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            applyTheme(newTheme);
        }

        // 3. Carregar o tema preferido do usuário
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (savedTheme) {
            applyTheme(savedTheme);
        } else if (prefersDark) {
            applyTheme('dark');
        } else {
            // Se não houver preferência salva e o sistema não preferir escuro, use o tema padrão (escuro, como no CSS original)
            applyTheme('dark');
        }

        // 4. Adicionar o evento de clique ao botão
        themeToggle.addEventListener('click', toggleTheme);
    </script>
</body>

</html>
