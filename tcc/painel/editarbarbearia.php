<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;
use App\Utils;

$conexao = (new conexaoDB())->getConnection();

// Verifica login
if (!isset($_SESSION['barbeiro_id']) || empty($_SESSION['barbeiro_id'])) {
    header("Location: login.php");
    exit;
}

function validarCNPJ($cnpj)
{
    $cnpj = preg_replace('/[^0-9]/', '', $cnpj);

    if (strlen($cnpj) != 14) return false;
    if (preg_match('/^(\d)\1+$/', $cnpj)) return false;

    for ($t = 12; $t < 14; $t++) {
        $d = 0;
        $pos = $t - 7;

        for ($i = 0; $i < $t; $i++) {
            $d += $cnpj[$i] * $pos--;
            if ($pos < 2) $pos = 9;
        }

        $d = ($d % 11 < 2) ? 0 : 11 - ($d % 11);

        if ($cnpj[$i] != $d) return false;
    }

    return true;
}

$erro = "";
$barberiaDAO = new \App\DAO\barbeariaDAO($conexao);

// ID SEGURO
$idbrs = isset($_GET['idbrs']) ? intval($_GET['idbrs']) : 0;
if ($idbrs <= 0) {
    header("Location: painel.php?aba=barbearias");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cnpj = $_POST["cnpj"] ?? "";

    if (!validarCNPJ($cnpj)) {
        $erro = "CNPJ inválido. Verifique e tente novamente.";
    } else {
        try {
            $fotoNome = Utils::salvarImagem($_FILES, 'barbearia_img');
            $barberiaDAO->atualizarBarbearia($idbrs, $_SESSION['barbeiro_id'], $_POST, $fotoNome);
            $sucesso = "Barbearia atualizada com sucesso!";
        } catch (\Exception $e) {
            $erro = "Erro ao atualizar: " . $e->getMessage();
        }
    }
}

$barbearia = $barberiaDAO->buscarBarbeariaPorId($idbrs, $_SESSION['barbeiro_id']);
if (!$barbearia) {
    header("Location: painel.php?aba=barbearias");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Barbearia - Sistema Barbearia</title>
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
      --bg-primary: #F0F2F5;
      --bg-secondary: #FFFFFF;
      --bg-card: #FFFFFF;
      --accent-gold: #D4AF37;
      --accent-gold-hover: #B8941F;
      --text-primary: #1F2937;
      --text-secondary: #6B7280;
      --border-color: #E5E7EB;
      --shadow-color: rgba(0, 0, 0, 0.1);
      --accent-red: #DC3545;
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
      transition: background-color 0.3s, color 0.3s;
    }

    .header-gradient {
      background: linear-gradient(135deg, var(--header-bg-start) 0%, var(--header-bg-end) 100%);
      border-bottom: 2px solid rgba(212, 175, 55, 0.2);
      box-shadow: 0 4px 15px var(--shadow-color);
      transition: background 0.3s, box-shadow 0.3s;
    }

    .glass-effect {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(212, 175, 55, 0.1);
      box-shadow: 0 10px 40px var(--shadow-color);
      transition: background 0.3s, box-shadow 0.3s;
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

    .btn-secondary {
      transition: all 0.3s ease;
      border: 2px solid var(--border-color);
      color: var(--text-primary);
      background: var(--bg-secondary);
    }

    .btn-secondary:hover {
      background: var(--bg-card);
      transform: translateY(-2px);
      box-shadow: 0 4px 15px var(--shadow-color);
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
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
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

  <header class="header-gradient py-8 relative">
    <div class="container mx-auto px-4 flex flex-col md:flex-row justify-center items-center gap-4">
      <a href="painel.php?aba=barbearias" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-[var(--text-secondary)] hover:text-[var(--accent-gold)] transition-colors flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Voltar
      </a>
      <h1 class="logo-text">SAMMP</h1>
      <span class="hidden md:block text-3xl text-gray-500">|</span>
      <h1 class="system-title">Sistema de Barbearia</h1>
    </div>
  </header>

  <main class="flex-grow flex items-center justify-center py-12">
    <div class="container mx-auto px-4 max-w-3xl">
      <div class="glass-effect p-10 rounded-2xl">

        <div class="text-center mb-8">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          <h2 class="text-3xl font-bold mt-3 text-[var(--text-primary)]">Editar Barbearia</h2>
          <p class="text-[var(--text-secondary)] mt-1">Atualize as informações de <strong><?= htmlspecialchars($barbearia['nome_social']) ?></strong></p>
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
        <?php if (!empty($sucesso)): ?>
          <div class="mb-6 p-4 rounded-lg bg-green-100 border-l-4 border-green-500">
            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span class="font-medium text-[var(--bg-primary)]"><?= htmlspecialchars($sucesso) ?></span>
            </div>
          </div>
        <?php endif; ?>

        <form action="editarbarbearia.php?idbrs=<?= urlencode($_GET['idbrs']) ?>" method="POST" class="space-y-6" enctype="multipart/form-data">

          <!-- Nome Social e Razão Social em grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label for="nome_social" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                  </svg>
                  Nome Social
                </span>
              </label>
              <input type="text" id="nome_social" name="nome_social" value="<?= htmlspecialchars($barbearia['nome_social']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Barbearia do Zé" required>
            </div>
            <div>
              <label for="razao_social" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                  </svg>
                  Razão Social
                </span>
              </label>
              <input type="text" id="razao_social" name="razao_social" value="<?= htmlspecialchars($barbearia['razao_social']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Zé Barbearia LTDA" required>
            </div>
          </div>

          <!-- CNPJ -->
          <div>
            <label for="cnpj" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
              <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0h4" />
                </svg>
                CNPJ
              </span>
            </label>
            <input type="text" id="cnpj" name="cnpj" value="<?= htmlspecialchars($barbearia['cnpj']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="XX.XXX.XXX/0001-XX" required>
          </div>

          <!-- Endereço -->
          <div>
            <label for="endereco" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
              <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Endereço
              </span>
            </label>
            <input type="text" id="endereco" name="endereco" value="<?= htmlspecialchars($barbearia['endereco']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="Rua, número, bairro" required>
          </div>

          <!-- CEP, Cidade e Estado em grid -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
              <label for="cep" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                  </svg>
                  CEP
                </span>
              </label>
              <input type="text" id="cep" name="cep" value="<?= htmlspecialchars($barbearia['cep']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="XXXXX-XXX" required>
            </div>
            <div>
              <label for="cidade" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                  </svg>
                  Cidade
                </span>
              </label>
              <input type="text" id="cidade" name="cidade" value="<?= htmlspecialchars($barbearia['cidade']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="Digite a cidade" required>
            </div>
            <div>
              <label for="estado" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                  </svg>
                  Estado
                </span>
              </label>
              <input type="text" id="estado" name="estado" value="<?= htmlspecialchars($barbearia['estado']) ?>" class="input-field w-full p-3 rounded-lg" placeholder="Digite o estado (UF)" required>
            </div>
          </div>
          <img src="<?= PATH_IMG_BARBEARIA . $barbearia['foto'] ?>" alt="" width="150px">
          <input type="file" name="foto" accept="image/*"
            class="input-field w-full p-3 rounded-lg cursor-pointer">

          <!-- Botões de ação -->
          <div class="flex flex-col sm:flex-row gap-4 mt-8">
            <a href="painel.php?aba=barbearias" class="btn-secondary w-full sm:w-auto font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Cancelar
            </a>

            <button type="submit" class="btn-primary w-full sm:flex-1 font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Salvar Alterações
            </button>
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
      applyTheme('dark');
    }

    // 4. Adicionar o evento de clique ao botão
    themeToggle.addEventListener('click', toggleTheme);
  </script>
</body>

</html>