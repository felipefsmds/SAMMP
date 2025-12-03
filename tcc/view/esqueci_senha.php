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

            // 1. Verifica se o usuário existe
            $stmt = $conexao->prepare("SELECT id_usu FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario) {
                $user_id = $usuario['id_usu'];

                // 2. Gera um token único e data de expiração (1 hora)
                $token = bin2hex(random_bytes(32));
                $expira_em = date('Y-m-d H:i:s', strtotime('+1 hour'));

                // 3. Salva o token no banco de dados
                $stmt_token = $conexao->prepare("UPDATE usuarios SET reset_token = ?, token_expira_em = ? WHERE id_usu = ?");
                $stmt_token->execute([$token, $expira_em, $user_id]);

                // 4. Envia o e-mail
                // **PASSO 2: Configure e use o PHPMailer AQUI**

                $link_redefinicao = BASE_URL . '/redefinir_senha.php?token=' . $token;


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

                // Conteúdo
                $mail->isHTML(true);
                $mail->Subject = 'Recuperação de Senha - Sistema SAMMP';
                $mail->Body    = "Olá,  
  
Você solicitou a redefinição de senha. Clique no link abaixo para continuar:  
  
<a href='{$link_redefinicao}'>Redefinir Minha Senha</a>  
  
Se você não solicitou, ignore este e-mail.";
                $mail->AltBody = "Para redefinir sua senha, acesse o link: {$link_redefinicao}";

                $mail->send();


                // Mensagem de sucesso (mantida para fins de teste/feedback)
                $message = "Um link de recuperação foi enviado para o seu e-mail. Por favor, verifique sua caixa de entrada.";
            } else {
                // Por segurança, é melhor não informar se o e-mail existe ou não
                $message = "Se o e-mail estiver cadastrado, um link de recuperação será enviado.";
            }
        } catch (Exception $e) {
            error_log('Recuperação de Senha error: ' . $e->getMessage());
            $error = 'Erro ao enviar e-mail: ' . $mail->ErrorInfo;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - Sistema Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Paleta Clara Aprimorada (Light Mode V2 ) */
            --bg-primary: #F0F2F5;
            /* Fundo principal (cinza claro suave) */
            --bg-secondary: #FFFFFF;
            /* Fundo do container (branco puro) */
            --highlight: #D4AF37;
            /* Cor de destaque (Dourado) */
            --highlight-dark: #b8941f;
            /* Cor de destaque para hover */
            --text-dark: #1A1A1A;
            /* Texto principal escuro */
            --text-light: #6c757d;
            /* Texto secundário/Placeholder */
            --border-color: #E0E0E0;
            /* Cor da borda suave */
            --error-color: #C41E3A;
            /* Cor de erro/alerta */
            --success-color: #155724;
            --success-bg: #d4edda;
            --success-border: #c3e6cb;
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

        .container {
            background-color: var(--bg-secondary);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s ease-out;
        }

        .container h2 {
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 32px;
        }

        .container p {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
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
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
        }

        .main-button {
            width: 20%;
            padding: 16px;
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
            color: var(--text-light);
        }

        .footer-text a {
            color: var(--highlight);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .footer-text a:hover {
            color: var(--highlight-dark);
            text-decoration: underline;
        }

        .alert-error {
            background-color: #f8d7da;
            color: var(--error-color);
            border: 1px solid #f5c6cb;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-color);
            border: 1px solid var(--success-border);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error svg,
        .alert-success svg {
            width: 20px;
            height: 20px;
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
    <a href="login_user.php" class="voltar" aria-label="Voltar para o Login">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Voltar
    </a>

    <div class="container">
        <div style="text-align: center; margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="width: 56px; height: 56px; color: var(--highlight );" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>

        <h2>Recuperar Senha</h2>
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

        <form action="esqueci_senha.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required />
            </div>

            <button type="submit" class="main-button">
                <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: white;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-10 12h10a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Enviar Link de Recuperação
                </span>
            </button>
        </form>

        <div class="footer-text">
            Lembrou da senha? <a href="login_user.php">Voltar para o Login</a>
        </div>
    </div>
</body>

</html>