<?php

require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;

$conexao = (new conexaoDB())->getConnection();

// Se já estiver logado, redireciona para o painel
if(isset($_SESSION['barbeiro_id']) && !empty($_SESSION['barbeiro_id'])){
  header("Location: painel.php");
  exit;
}

$erro = ""; // Inicializa a variável de erro

if(isset($_POST['email'] ) && !empty($_POST['email'])){

  try{
    $barbeiroDAO = new \App\DAO\barbeiroDAO($conexao);
    $dados = $barbeiroDAO->login($_POST);

    if(is_array($dados) && count($dados) > 0){
      $_SESSION['barbeiro_id'] = $dados['id_bar'];
      header("Location: painel.php");
      exit;
    } else {
      $erro = "Email e/ou senha incorretos!";
    }

  } catch (\Exception $e) {
    $erro = "Erro ao logar: " . $e->getMessage();
  }

}

?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Barbeiro - Sistema Barbearia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Variáveis para o Tema Escuro (Padrão) */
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
      --header-bg-start: #1A1A1A;
      --header-bg-end: #2A2520;
      --body-bg-end: #0D1117;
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
      --shadow-color: rgba(0, 0, 0, 0.1); /* Sombra mais suave */
      --accent-red: #DC3545; /* Vermelho mais vibrante para o claro */
      --header-bg-start: #FFFFFF;
      --header-bg-end: #F0F2F5;
      --body-bg-end: #E5E7EB;
      --glass-bg: rgba(255, 255, 255, 0.9);
    }

    * {
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, var(--bg-primary) 0%, var(--body-bg-end) 100%);
      color: var(--text-primary);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: background-color 0.3s, color 0.3s; /* Adiciona transição suave */
    }

    .header-gradient {
      background: linear-gradient(135deg, var(--header-bg-start) 0%, var(--header-bg-end) 100%);
      border-bottom: 2px solid rgba(212, 175, 55, 0.2);
      box-shadow: 0 4px 15px var(--shadow-color);
      transition: background 0.3s, box-shadow 0.3s; /* Adiciona transição suave */
    }

    .glass-effect {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(212, 175, 55, 0.1);
      box-shadow: 0 10px 40px var(--shadow-color);
      transition: background 0.3s, box-shadow 0.3s; /* Adiciona transição suave */
    }

    .input-field {
      transition: all 0.3s ease;
      background: var(--bg-secondary);
      border: 2px solid var(--border-color);
      color: var(--text-primary);
    }

    .input-field:focus {
      outline: none;
      border-color: var(--accent-gold);
      box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--accent-gold) 0%, #B8941F 100%);
      color: var(--bg-primary);
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
      background: linear-gradient(135deg, var(--accent-gold-hover) 0%, var(--accent-gold) 100%);
    }

    .alert-error {
      background: linear-gradient(135deg, rgba(196, 30, 58, 0.2) 0%, rgba(196, 30, 58, 0.1) 100%);
      border-left: 4px solid var(--accent-red);
      animation: fadeIn 0.3s ease;
    }
    
    .light-theme .alert-error {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .logo-text {
      font-size: 36px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--accent-gold);
      text-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
    }

    .system-title {
      font-size: 36px;
      font-weight: 300;
      color: var(--text-primary);
    }
    
    .forgot-password-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
        color: var(--text-secondary);
        transition: color 0.3s;
    }
    
    .forgot-password-link a {
        color: var(--accent-gold);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .forgot-password-link a:hover {
        color: var(--accent-gold-hover);
        text-decoration: underline;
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

  <header class="header-gradient py-8">
    <div class="container mx-auto px-4 flex flex-col md:flex-row justify-center items-center gap-4">
      <h1 class="logo-text">SAMMP</h1>
      <span class="hidden md:block text-3xl text-gray-500">|</span>
      <h1 class="system-title">Sistema de Barbearia</h1>
    </div>
  </header>

  <main class="flex-grow flex items-center justify-center py-12">
    <div class="container mx-auto px-4 max-w-md">
      <div class="glass-effect p-10 rounded-2xl">
        
        <div class="text-center mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h2 class="text-3xl font-bold mt-3 text-[var(--text-primary)]">Acesso Barbeiro</h2>
            <p class="text-[var(--text-secondary)] mt-1">Entre com suas credenciais para acessar o painel.</p>
        </div>

        <?php if (!empty($erro)): ?>
          <div class="alert-error mb-6 p-4 rounded-lg">
            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--accent-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-medium text-[var(--text-primary)]"><?= htmlspecialchars($erro) ?></span>
            </div>
          </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
          
          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Email
                </span>
            </label>
            <input type="email" name="email" id="email" class="input-field w-full p-3 rounded-lg" placeholder="seu.email@exemplo.com" required>
          </div>
          
          <!-- Senha -->
          <div>
            <label for="senha" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v3h8z" />
                    </svg>
                    Senha
                </span>
            </label>
            <input type="password" name="senha" id="senha" class="input-field w-full p-3 rounded-lg" placeholder="••••••••" required>
          </div>
         
          <!-- Botão de Login -->
          <button type="submit" class="btn-primary w-full font-semibold py-3 px-4 rounded-lg flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            Entrar
          </button>
          
          <!-- Link Esqueci a Senha -->
          <div class="forgot-password-link">
              <a href="esqueci_senha_barbeiro.php">Esqueceu a senha?</a>
          </div>

          <div class="text-center pt-4 text-sm">
            <p class="text-[var(--text-secondary)]">Ainda não tem uma conta? 
                <a href="cadastro.php" class="text-[var(--accent-gold)] hover:text-[var(--accent-gold-hover)] font-medium transition">Cadastre-se aqui</a>
            </p>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer class="header-gradient py-6">
    <div class="container mx-auto px-4 text-center">
      <p class="text-[var(--text-secondary)]">
        &copy; 2025 <span class="text-[var(--accent-gold)] font-semibold">SAMMP - Sistema de Barbearia</span>. Todos os direitos reservados.
      </p>
    </div>
  </footer>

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
