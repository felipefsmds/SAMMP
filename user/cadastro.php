<?php
  include_once('config.php');

  if(isset($_POST['submit'])) {
    $nome = $_POST['nomecompl'];
    $email = $_POST['email'];
    $user = $_POST['usuario'];
    $senha = $_POST['password'];

    // Preparar a query para evitar SQL injection
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome_completo, email, usuario, senha) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $user, $senha);

    // Verificar se a query foi executada com sucesso
    if($stmt->execute()) {
      $message = "Usuário cadastrado com sucesso!";
    } else {
      $message = "Erro ao cadastrar o usuário: " . $stmt->error;
    }

    // Fechar a statement
    $stmt->close();
  }
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro</title>
  <style>
    :root {
      --bg-primary: #1C1C1C;
      --bg-secondary: #2F2F2F;
      --highlight: #CBA135;
      --text-light: #F1F1F1;
      --accent-red: #8B1E1E;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Montserrat', sans-serif;
      background-color: var(--bg-primary);
      color: var(--text-light);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .register-container {
      background-color: var(--bg-secondary);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.6);
      animation: fadeIn 1s ease-out;
      width: 100%;
      max-width: 450px;
    }

    .register-container h2 {
      color: var(--highlight);
      text-align: center;
      margin-bottom: 24px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: var(--text-light);
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background-color: #444;
      color: var(--text-light);
      font-size: 16px;
      transition: background-color 0.3s;
    }

    .form-group input:focus {
      outline: none;
      background-color: #555;
    }

    .register-button {
      width: 100%;
      padding: 12px;
      background-color: var(--highlight);
      color: var(--bg-primary);
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
    }

    .register-button:hover {
      background-color: #a47f2b;
      transform: translateY(-2px);
    }

    .register-button:active {
      transform: scale(0.98);
    }

    .footer-text {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: var(--accent-red);
      opacity: 0.7;
      transition: opacity 0.3s;
    }

    .footer-text:hover {
      opacity: 1;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .voltar{
      background-color: #CBA135;
      position: fixed;
      top: 20px;
      left: 20px;
      padding: 20px;
      border-radius: 25px;

    }
  </style>
</head>
<body>
  <a href="index.php"><div class="voltar"> &#x2190; </div></a>
  

  <div class="register-container">
    <h2>Criar Conta</h2>
    <form action = "cadastro.php" method= "POST">
      <div class="form-group">
        <label for="nomecompl">Nome Completo</label>
        <input type="text" id="nomecompl" name="nomecompl" required />
      </div>
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required />
      </div>
      <div class="form-group">
        <label for="usuario">Usuário</label>
        <input type="text" id="usuario" name="usuario" required />
      </div>
      <div class="form-group">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" required />
      </div>
      <button type="submit" class="register-button" name="submit">Cadastrar</button>
    </form>
    <div class="footer-text">Já tem conta? <a href="login.php" style="color: var(--highlight); text-decoration: none;">Entrar</a></div>
  </div>
  <script type="text/javascript">
  <?php
    // Verificar se a variável $message foi definida (ou seja, o formulário foi enviado)
    if (isset($message)) {
      echo "alert('$message');";  // Exibe o alert com a mensagem
    }
  ?>
</script>

</body>
</html>
