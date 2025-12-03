<?php
	
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;

$conexao = (new conexaoDB())->getConnection();

if (isset($_POST['nomecompl']) && !empty($_POST['nomecompl'])) {


 try{
 $sql = "INSERT INTO usuarios (nomecompl, email, usuario, senha) VALUES (:nomecompl, :email, :usuario, :senha)";
 $conx = $conexao->prepare($sql);
 $conx->bindValue(":nomecompl", $_POST['nomecompl']);
 $conx->bindValue(":email", $_POST['email']);
 $conx->bindValue(":usuario", $_POST['usuario']);
 $conx->bindValue(":senha", hash('sha256', $_POST['password']));
 $conx->execute();

 $id = $conexao->lastInsertId();

 if ($id) {
 $_SESSION['user_id'] = $id;
 $message = "Cadastro realizado com sucesso!";
 }
 header("Location: ../index.php");
 exit;
 
 } catch (\Exception $e) {
 $erro = "Erro ao cadastrar: " . $e->getMessage();
 $message = $erro; // Definir a mensagem de erro para exibir no alert
 }
 
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - Sistema Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Paleta Clara Aprimorada (Light Mode V2) */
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

        .register-container {
            background-color: var(--bg-secondary);
            padding: 40px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); 
            width: 100%;
            max-width: 450px; /* Levemente maior para mais campos */
            animation: fadeIn 0.8s ease-out;
        }

        .register-container h2 {
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 32px; /* Título maior */
        }
        
        .register-container p {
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
        
        /* Estilo para o botão de Cadastro */
        .register-button {
            width: 40%;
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

        .register-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .register-button:active {
            transform: scale(0.98);
        }

        /* Estilos para os links/textos de apoio */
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
        
        /* Estilo para a caixa de erro que você tentou usar */
        .alert-error {
            background-color: #f8d7da; /* Fundo vermelho suave */
            color: #721c24; /* Texto vermelho escuro */
            border: 1px solid #f5c6cb;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error svg {
            color: var(--error-color);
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
    
    <div class="register-container">
        <div style="text-align: center; margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto" style="width: 56px; height: 56px; color: var(--highlight);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        
        <h2>Crie sua Conta</h2>
        <p>Cadastre-se para gerenciar sua barbearia e agendamentos.</p>
        
        <?php if(!empty($erro)): ?>
            <div class="alert-error" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p><?= htmlspecialchars($erro) ?></p>
            </div>
        <?php endif; ?>
        
        <form action = "cadastro_user.php" method= "POST">
            <div class="form-group">
                <label for="nomecompl">Nome Completo</label>
                <input type="text" id="nomecompl" name="nomecompl" placeholder="Seu nome completo" value="<?= htmlspecialchars($_POST['nomecompl'] ?? '') ?>" required />
            </div>
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
            </div>
            
            <div class="form-group">
                <label for="usuario">Nome de Usuário</label>
                <input type="text" id="usuario" name="usuario" placeholder="Crie seu nome de usuário" value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" required />
            </div>
            
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="Crie sua senha" required />
            </div>
            
            <button type="submit" class="register-button" name="submit">
                <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: white;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Cadastrar
                </span>
            </button>
        </form>
        
        <div class="footer-text">
            Já tem conta? <a href="login_user.php">Entrar Agora</a>
        </div>
    </div>
    
    <script type="text/javascript">
    <?php
        // Verifica se a variável $message foi definida (ou seja, o formulário foi enviado)
        if (isset($message)) {
            // Usa htmlspecialchars para garantir que o conteúdo do alert seja seguro
            echo "alert('" . htmlspecialchars($message) . "');"; 
        }
    ?>
    </script>

</body>
</html>