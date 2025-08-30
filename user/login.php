<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tela de Login</title>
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
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg-primary);
      color: var(--text-light);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    .login-container {
      background-color: var(--bg-secondary);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.6);
      animation: fadeIn 1s ease-out;
      width: 100%;
      max-width: 400px;
    }

    .login-container h2 {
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

    .login-button {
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

    .login-button:hover {
      background-color: #a47f2b;
      transform: translateY(-2px);
    }

    .login-button:active {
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
      text-decoration: none ;

    }
  </style>
</head>
<body>
  <a href="index.php"><div class="voltar"> &#x2190; </div></a>
  <div class="login-container">
    <h2>Login</h2>

    <form action="testelogin.php" method="POST">
  <div class="form-group">
    <label for="username">Usuário</label>
    <input type="text" id="username" name="username" required />
  </div>

  <div class="form-group">
    <label for="password">Senha</label>
    <input type="password" id="password" name="password" required />
  </div>

  <button type="submit" name="submit" class="login-button">Entrar</button>
</form>


    <div class="footer-text">Esqueceu a senha?</div>
    <div class="footer-cad">Não tenho conta <a href="cadastro.php">Cadastrar</a></div>
  </div>
  <script src="script.js"></script>

</body>
</html>
