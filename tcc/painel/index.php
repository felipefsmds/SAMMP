<?php

require '../config/config.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Barbearia - Apresentação</title>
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
      --header-bg-start: #1A1A1A;
      --header-bg-end: #2A2520;
      --body-bg-end: #0D1117;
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
      --header-bg-start: #FFFFFF;
      --header-bg-end: #F0F2F5;
      --body-bg-end: #E5E7EB;
    }

    * {
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, var(--bg-primary) 0%, var(--body-bg-end) 100%);
      color: var(--text-primary);
      min-height: 100vh;
      transition: background-color 0.3s, color 0.3s; /* Adiciona transição suave */
    }

    .header-gradient {
      background: linear-gradient(135deg, var(--header-bg-start) 0%, var(--header-bg-end) 100%);
      border-bottom: 2px solid rgba(212, 175, 55, 0.2);
      box-shadow: 0 4px 15px var(--shadow-color);
      transition: background 0.3s, box-shadow 0.3s; /* Adiciona transição suave */
    }

    .feature-card {
      background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-secondary) 100%);
      border: 1px solid var(--border-color);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px var(--shadow-color);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at top left, rgba(212, 175, 55, 0.1) 0%, transparent 50%);
      opacity: 0;
      transition: opacity 0.5s ease;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      border-color: var(--accent-gold);
      box-shadow: 0 8px 30px var(--shadow-color); /* Usa a nova shadow-color */
    }

    .feature-card:hover::before {
      opacity: 1;
    }

    .feature-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-gold-hover) 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
      box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    }

    .feature-icon svg {
      width: 24px;
      height: 24px;
      color: var(--bg-primary); /* Usa o bg-primary do tema atual (claro ou escuro) */
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, var(--accent-gold) 0%, #B8941F 100%);
      color: var(--bg-primary);
      padding: 14px 30px;
      border: none;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
      margin: 0 10px;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, var(--accent-gold-hover) 0%, var(--accent-gold) 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    }

    .btn-secondary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: transparent;
      color: var(--accent-gold);
      padding: 14px 30px;
      border: 2px solid var(--accent-gold);
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      margin: 0 10px;
    }

    .btn-secondary:hover {
      background: rgba(212, 175, 55, 0.1);
      transform: translateY(-2px);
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

    .section-title {
      font-size: 32px;
      font-weight: 700;
      color: var(--accent-gold);
      text-shadow: 0 0 5px rgba(212, 175, 55, 0.2);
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

  <section class="py-20">
    <div class="container mx-auto px-4">
      <h2 class="section-title text-center mb-12">O que nosso sistema oferece</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
        
        <!-- Card 1: Agendamento Online -->
        <div class="feature-card text-center">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-[var(--text-primary)]">Agendamento Online</h3>
          <p class="text-[var(--text-secondary)]">Seus clientes podem agendar horários de forma prática e rápida, 24 horas por dia, 7 dias por semana.</p>
        </div>

        <!-- Card 2: Gestão de Agenda -->
        <div class="feature-card text-center">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-[var(--text-primary)]">Gestão de Agenda</h3>
          <p class="text-[var(--text-secondary)]">Controle sua agenda com facilidade, organizando horários e compromissos em um só lugar, sem conflitos.</p>
        </div>

        <!-- Card 3: Vitrine de Produtos -->
        <div class="feature-card text-center">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-[var(--text-primary)]">Vitrine de Produtos</h3>
          <p class="text-[var(--text-secondary)]">Exiba seus produtos de forma atraente com fotos e descrições, aumentando as vendas e o ticket médio.</p>
        </div>

        <!-- Card 4: Gestão de Funcionários -->
        <div class="feature-card text-center">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2a3 3 0 015.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 9a3 3 0 11-6 0 3 3 0 016 0zm6 3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold mb-3 text-[var(--text-primary)]">Gestão de Funcionários</h3>
          <p class="text-[var(--text-secondary)]">Adicione e gerencie barbeiros e outros funcionários, controlando suas agendas e permissões de acesso.</p>
        </div>
      </div>
      
      <div class="text-center mt-16">
        <a href="<?= BASE_URL ?>/painel/login.php" class="btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
          </svg>
          Acessar Painel (Login)
        </a>
        <a href="<?= BASE_URL ?>/painel/cadastro.php" class="btn-secondary">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
          </svg>
          Cadastre sua Barbearia
        </a>
      </div>
    </div>
  </section>

  <footer class="header-gradient py-6 mt-12">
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
