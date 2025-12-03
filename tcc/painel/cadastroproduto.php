<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\DAO\barbeariaDAO;
use App\conexaoDB;
use App\DAO\ProdutoDAO;

$conexao = (new conexaoDB())->getConnection();
$produtoDAO = new ProdutoDAO($conexao);
$barbeariaDAO = new barbeariaDAO($conexao);

$barbearias = $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id'] ?? 0);

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
    $barbeariasSelecionadas = $_POST['barbearias'] ?? [];

    // VALIDAÇÕES
    if (empty($nome) || empty($preco)) {
        $erro = 'Nome e preço são obrigatórios.';
    } else {

        
        $caminhoImagem = null;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {

            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($ext, $permitidas)) {
                $erro = "Formato de imagem inválido. Use JPG, JPEG, PNG, GIF ou WEBP.";
            } else {

                $pasta = "../uploads/produtos_img/";
                if (!is_dir($pasta)) {
                    mkdir($pasta, 0777, true);
                }

                $nomeArquivo = uniqid("prod_", true) . "." . $ext;
                $destino = $pasta . $nomeArquivo;

                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                    // Caminho salvo no banco (sem o "../")
                    $caminhoImagem = "/uploads/produtos_img/" . $nomeArquivo;
                } else {
                    $erro = "Erro ao salvar imagem no servidor.";
                }
            }
        }

        // Se não houve erro até aqui, cadastra
        if (empty($erro)) {

            try {
                $dados = [
                    'nome' => $nome,
                    'descricao' => $descricao,
                    'preco' => $preco,
                    'imagem' => $caminhoImagem,  // imagem nova ou NULL
                ];

                // CADASTRA O PRODUTO
                $idProduto = $produtoDAO->cadastrarProduto($dados);

                // ASSOCIA ÀS BARBEARIAS
                foreach ($barbeariasSelecionadas as $id_brs) {
                    $produtoDAO->associarProdutoBarbearia($idProduto, $id_brs);
                }

                header('Location: ../painel/painel.php?aba=produtos');
                exit;

            } catch (PDOException $e) {
                $erro = 'Erro ao cadastrar produto: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastro de Produto - Sistema Barbearia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Variáveis para o Tema Escuro (Padrão) */
    :root {
      --bg-primary: #0F0F0F;
      --bg-secondary: #1A1A1A;
      --bg-card: #252525;
      --highlight: #D4AF37;
      --highlight-hover: #F0C755;
      --text-light: #F5F5F5;
      --text-muted: #A0A0A0;
      --accent-red: #C41E3A;
      --border-color: #3A3A3A;
      --header-bg-start: #1A1A1A;
      --header-bg-end: #2A2520;
      --body-bg-end: #1a1510;
      --glass-bg: rgba(37, 37, 37, 0.7);
      --accent-green: #22C55E;
    }
    
    /* Variáveis para o Tema Claro */
    .light-theme {
      --bg-primary: #F0F2F5;
      --bg-secondary: #FFFFFF;
      --bg-card: #FFFFFF;
      --highlight: #D4AF37;
      --highlight-hover: #B8941F;
      --text-light: #1F2937;
      --text-muted: #6B7280;
      --accent-red: #DC3545;
      --border-color: #E5E7EB;
      --header-bg-start: #FFFFFF;
      --header-bg-end: #F0F2F5;
      --body-bg-end: #E5E7EB;
      --glass-bg: rgba(255, 255, 255, 0.9);
      --accent-green: #10B981;
    }
    
    * {
      font-family: 'Poppins', sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, var(--bg-primary) 0%, var(--body-bg-end) 100%);
      min-height: 100vh;
      transition: background-color 0.3s, color 0.3s;
    }
    
    .glass-effect {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(212, 175, 55, 0.1);
      transition: background 0.3s, box-shadow 0.3s;
    }
    
    .input-field {
      transition: all 0.3s ease;
      background: var(--bg-secondary);
      border: 2px solid var(--border-color);
      color: var(--text-light); /* Adicionado para garantir a cor do texto */
    }
    
    .input-field:focus {
      outline: none;
      border-color: var(--highlight);
      box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
      transform: translateY(-2px);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--highlight) 0%, #B8941F 100%);
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
      color: var(--bg-primary); /* Cor do texto do botão primário */
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
      background: linear-gradient(135deg, var(--highlight-hover) 0%, var(--highlight) 100%);
    }
    
    .btn-secondary {
      transition: all 0.3s ease;
      border: 2px solid var(--border-color);
      color: var(--text-light); /* Cor do texto do botão secundário */
      background: var(--bg-secondary);
    }
    
    .btn-secondary:hover {
      background: var(--bg-card);
      transform: translateY(-2px);
    }
    
    .header-gradient {
      background: linear-gradient(135deg, var(--header-bg-start) 0%, var(--header-bg-end) 100%);
      border-bottom: 2px solid rgba(212, 175, 55, 0.2);
      transition: background 0.3s, box-shadow 0.3s;
    }
    
    .alert-error {
      background: linear-gradient(135deg, rgba(196, 30, 58, 0.2) 0%, rgba(196, 30, 58, 0.1) 100%);
      border-left: 4px solid var(--accent-red);
      animation: slideIn 0.3s ease;
      color: var(--text-light); /* Cor do texto do alerta de erro */
    }
    
    .light-theme .alert-error {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
    }
    
    .alert-success {
      background: linear-gradient(135deg, rgba(34, 197, 94, 0.2) 0%, rgba(34, 197, 94, 0.1) 100%);
      border-left: 4px solid var(--accent-green);
      animation: slideIn 0.3s ease;
      color: var(--text-light); /* Cor do texto do alerta de sucesso */
    }
    
    .light-theme .alert-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
    }
    
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    .card-shadow {
      box-shadow: 0 10px 40px var(--shadow-color);
    }
    
    .icon-wrapper {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, var(--highlight) 0%, #B8941F 100%);
      border-radius: 12px;
      margin-bottom: 1rem;
    }
    
    label {
      color: var(--text-light);
      font-weight: 500;
    }
    
    .file-input {
      padding: 0.75rem;
      background: var(--bg-secondary);
      border: 2px dashed var(--border-color);
      border-radius: 8px;
      transition: all 0.3s ease;
      color: var(--text-light); /* Cor do texto do input file */
    }
    
    .file-input:hover {
      border-color: var(--highlight);
      background: var(--bg-card);
    }
    
    .checkbox-group {
        margin-top: 1.5rem;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: var(--bg-secondary);
    }
    
    .checkbox-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
    }
    
    .checkbox-item input[type="checkbox"] {
        /* Esconde o checkbox nativo */
        appearance: none;
        -webkit-appearance: none;
        height: 20px;
        width: 20px;
        border: 2px solid var(--border-color);
        border-radius: 4px;
        margin-right: 10px;
        cursor: pointer;
        position: relative;
        transition: all 0.2s ease;
        background: var(--bg-card);
    }
    
    .checkbox-item input[type="checkbox"]:checked {
        background-color: var(--highlight);
        border-color: var(--highlight);
    }
    
    .checkbox-item input[type="checkbox"]:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: var(--bg-primary);
        font-size: 14px;
        font-weight: bold;
    }
    
    .checkbox-item label {
        margin: 0;
        cursor: pointer;
        font-weight: 400;
        color: var(--text-light);
    }
    
    /* Estilo do botão de tema */
    #theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--bg-card);
      color: var(--text-light);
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
<body class="text-[var(--text-light)] dark-theme">
  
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
  
  <!-- Header -->
  <header class="header-gradient py-8 shadow-lg">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-center gap-4">
        <div class="icon-wrapper">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--bg-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
        </div>
        <div>
          <h1 class="text-4xl font-bold tracking-tight text-[var(--text-light)]">Cadastro de Produto</h1>
          <p class="text-lg mt-1 text-[var(--text-muted)]">Adicione produtos à sua vitrine com facilidade</p>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="py-16">
    <div class="container mx-auto px-4 max-w-3xl">
      <div class="glass-effect p-10 rounded-2xl card-shadow">

        <!-- Alerts -->
        <?php if (!empty($erro)): ?>
          <div class="alert-error mb-6 p-4 rounded-lg">
            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--accent-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-medium"><?= htmlspecialchars($erro) ?></span>
            </div>
          </div>
        <?php endif; ?>
        
        <?php if (!empty($sucesso)): ?>
          <div class="alert-success mb-6 p-4 rounded-lg">
            <div class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--accent-green)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-medium"><?= htmlspecialchars($sucesso) ?></span>
            </div>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="cadastroproduto.php" method="POST" enctype="multipart/form-data" class="space-y-6">

          <!-- Nome do Produto -->
          <div>
            <label class="block text-sm font-semibold mb-2">
              <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--highlight)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Nome do Produto
              </span>
            </label>
            <input type="text" name="nome" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Pomada Modeladora" required>
          </div>

          <!-- Descrição -->
          <div>
            <label class="block text-sm font-semibold mb-2">
              <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--highlight)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
                Descrição
              </span>
            </label>
            <textarea name="descricao" class="input-field w-full p-3 rounded-lg" rows="4" placeholder="Descreva o produto..."></textarea>
          </div>

          <!-- Preço -->
          <div>
            <label class="block text-sm font-semibold mb-2">
              <span class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--highlight)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" />
                </svg>
                Preço (R$)
              </span>
            </label>
            <input type="text" name="preco" class="input-field w-full p-3 rounded-lg" placeholder="Ex: 45,90" required>
          </div>

          <!-- Imagem -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
            <div>
              <label class="block text-sm font-semibold mb-2">
                <span class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--highlight)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  Upload de Imagem
                </span>
              </label>
              <input type="file" name="imagem" class="file-input w-full text-sm">
            </div>
            <div class="text-center">
              <span class="text-sm text-[var(--text-muted)]">ou</span>
            </div>
            <div>
              

          <!-- Seleção de Barbearias -->
          <div class="checkbox-group">
            <h3 class="text-lg font-semibold mb-4 text-[var(--highlight)] flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                </svg>
                Associar a Barbearias
            </h3>
            
            <?php if (empty($barbearias)): ?>
                <div class="alert-error mb-6 p-4 rounded-lg">
                    <p class="text-sm text-[var(--text-light)]">Você precisa cadastrar uma barbearia antes de adicionar produtos.</p>
                </div>
            <?php else: ?>
                <?php foreach($barbearias as $b) : ?>
                    <div class="checkbox-item">
                        <input type="checkbox" 
                          id="barbearia_<?= $b['id_brs'] ?>"
                          name="barbearias[]"
                          value="<?= $b['id_brs'] ?>"
                        />
                        <label for="barbearia_<?= $b['id_brs'] ?>">
                          <?= htmlspecialchars($b['nome_social']) ?>
                        </label>
                    </div>
                <?php endforeach ?>
            <?php endif; ?>
          </div>


          <!-- Botões -->
          <div class="flex justify-end gap-4 pt-6">
            <a href="../painel/painel.php?aba=produtos" class="btn-secondary font-semibold py-3 px-6 rounded-lg flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Voltar
            </a>
            <button type="submit" class="btn-primary font-semibold py-3 px-6 rounded-lg flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Cadastrar Produto
            </button>
          </div>

        </form>
      </div>
    </div>
  </main>
  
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
