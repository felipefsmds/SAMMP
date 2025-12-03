<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;
use App\Utils;

$conexao = (new conexaoDB())->getConnection();

function validarCNPJ($cnpj)
{
  $cnpj = preg_replace('/\D/', '', $cnpj);

  if (strlen($cnpj) != 14) return false;
  if (preg_match('/(\d)\1{13}/', $cnpj)) return false;

  $peso1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
  $peso2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

  $sum = 0;
  for ($i = 0; $i < 12; $i++) $sum += $cnpj[$i] * $peso1[$i];
  $rest = $sum % 11;
  $dig1 = ($rest < 2) ? 0 : 11 - $rest;

  $sum = 0;
  for ($i = 0; $i < 13; $i++) $sum += $cnpj[$i] * $peso2[$i];
  $rest = $sum % 11;
  $dig2 = ($rest < 2) ? 0 : 11 - $rest;

  return ($cnpj[12] == $dig1 && $cnpj[13] == $dig2);
}

$erro = "";

if (isset($_POST['nome-social']) && !empty($_POST['nome-social'])) {

  $cnpj = preg_replace('/\D/', '', $_POST['cnpj']);
  $cep = $_POST['cep'];
  $endereco = $_POST['endereco'];
  $cidade = $_POST['cidade'];
  $estado = $_POST['estado'];

  if (!validarCNPJ($cnpj)) {
    $erro = "CNPJ inválido.";
  }

  if (empty($erro)) {
    $sqlCheck = "SELECT id_brs FROM barbearias WHERE cnpj = :cnpj LIMIT 1";
    $stmt = $conexao->prepare($sqlCheck);
    $stmt->bindValue(":cnpj", $cnpj);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
      $erro = "Este CNPJ já está cadastrado.";
    }
  }

  if (empty($erro)) {
    $sqlEnd = "SELECT id_brs FROM barbearias 
               WHERE cep = :cep AND endereco = :endereco
               AND cidade = :cidade AND estado = :estado LIMIT 1";

    $stmtEnd = $conexao->prepare($sqlEnd);
    $stmtEnd->bindValue(":cep", $cep);
    $stmtEnd->bindValue(":endereco", $endereco);
    $stmtEnd->bindValue(":cidade", $cidade);
    $stmtEnd->bindValue(":estado", $estado);
    $stmtEnd->execute();

    if ($stmtEnd->rowCount() > 0) {
      $erro = "Já existe uma barbearia cadastrada neste endereço.";
    }
  }

  // 🔥 PROCESSAR UPLOAD DA IMAGEM
  $fotoNome = null;

  if (empty($erro) && isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $permitidos = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];

    if (!in_array($_FILES['foto']['type'], $permitidos)) {
      return "A imagem deve ser PNG, JPG ou WEBP.";
    }

    $fotoNome = Utils::salvarImagem($_FILES, 'barbearia_img');
  }

  // 🔥 INSERIR NO BANCO
  if (empty($erro)) {
    try {
      $sql = "INSERT INTO barbearias 
      (id_bar, nome_social, razao_social, cnpj, cep, endereco, cidade, estado, foto) 
      VALUES 
      (:id_bar, :nso, :rso, :cnpj, :cep, :endereco, :cidade, :estado, :foto)";

      $stmt = $conexao->prepare($sql);

      $stmt->bindValue(":id_bar", $_SESSION['barbeiro_id'] ?? 0);
      $stmt->bindValue(":nso", $_POST['nome-social']);
      $stmt->bindValue(":rso", $_POST['razao-social']);
      $stmt->bindValue(":cnpj", $cnpj);
      $stmt->bindValue(":cep", $cep);
      $stmt->bindValue(":endereco", $endereco);
      $stmt->bindValue(":cidade", $cidade);
      $stmt->bindValue(":estado", $estado);
      $stmt->bindValue(":foto", $fotoNome);

      $stmt->execute();

      header("Location: painel.php");
      exit;
    } catch (\Exception $e) {
      $erro = "Erro ao cadastrar: " . $e->getMessage();
    }
  }
}
?>




<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Barbearia - Sistema Barbearia</title>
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
      /* Fundo principal claro */
      --bg-secondary: #FFFFFF;
      /* Fundo secundário (mais claro) */
      --bg-card: #FFFFFF;
      /* Fundo do card claro */
      --accent-gold: #D4AF37;
      /* Ouro permanece o mesmo */
      --accent-gold-hover: #B8941F;
      /* Ouro hover ligeiramente mais escuro */
      --text-primary: #1F2937;
      /* Texto principal escuro */
      --text-secondary: #6B7280;
      /* Texto secundário cinza */
      --border-color: #E5E7EB;
      /* Borda clara */
      --shadow-color: rgba(0, 0, 0, 0.1);
      /* Sombra mais suave */
      --accent-red: #DC3545;
      /* Vermelho mais vibrante para o claro */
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
      <a href="painel.php" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-[var(--text-secondary)] hover:text-[var(--accent-gold)] transition-colors flex items-center gap-1">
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          <h2 class="text-3xl font-bold mt-3 text-[var(--text-primary)]">Cadastro da Barbearia</h2>
          <p class="text-[var(--text-secondary)] mt-1">Preencha as informações do seu estabelecimento para começar a gerenciar.</p>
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

        <form action="cadastrobarbearia.php" method="POST" enctype="multipart/form-data" class="space-y-6">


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
              <input type="text" id="nome_social" name="nome-social" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Barbearia do Zé" required>
            </div>
            <div>
              <label for="razao-social" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                  </svg>
                  Razão Social
                </span>
              </label>
              <input type="text" id="razao-social" name="razao-social" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Zé Barbearia LTDA" required>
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
            <input
              type="text"
              id="cnpj"
              name="cnpj"
              class="input-field w-full p-3 rounded-lg"
              placeholder="00.000.000/0001-00"
              maxlength="18"
              required>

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
            <input type="text" id="endereco" name="endereco" class="input-field w-full p-3 rounded-lg" placeholder="Rua, número, bairro" required>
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
              <input type="text" id="cep" name="cep" class="input-field w-full p-3 rounded-lg" placeholder="XXXXX-XXX" required>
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
              <input type="text" id="cidade" name="cidade" class="input-field w-full p-3 rounded-lg" placeholder="Digite a cidade" required>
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
              <input type="text" id="estado" name="estado" class="input-field w-full p-3 rounded-lg" placeholder="Digite o estado (UF)" required>
            </div>
          </div>
          <div>
            <label class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
              Foto da Barbearia
            </label>
            <input type="file" name="foto" accept="image/*" class="input-field w-full p-3 rounded-lg">
          </div>


          <!-- Botão de Cadastro -->
          <button type="submit" class="btn-primary w-full font-semibold py-3 px-4 rounded-lg flex items-center justify-center gap-2 mt-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Cadastrar Barbearia
          </button>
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



    document.addEventListener('DOMContentLoaded', () => {
      const cnpjInput = document.querySelector('#cnpj');

      if (cnpjInput) {
        cnpjInput.addEventListener('input', () => {
          let value = cnpjInput.value.replace(/\D/g, '');

          if (value.length > 14) {
            value = value.slice(0, 14);
          }

          // Formato: 00.000.000/0001-00
          if (value.length > 2) {
            value = value.replace(/^(\d{2})(\d)/, '$1.$2');
          }
          if (value.length > 5) {
            value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
          }
          if (value.length > 8) {
            value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
          }
          if (value.length > 12) {
            value = value.replace(/(\d{4})(\d)/, '$1-$2');
          }

          cnpjInput.value = value;
        });
      }
    });
  </script>
</body>

</html>