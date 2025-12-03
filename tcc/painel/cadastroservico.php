<?php
require '../vendor/autoload.php';
require '../config/config.php';

use App\conexaoDB;
use App\DAO\barbeariaDAO;
use App\DAO\ServicoDAO;

$conexao = (new conexaoDB())->getConnection();
$barbeariaDAO = new barbeariaDAO($conexao);
// Assumindo que a sessão já foi iniciada e 'barbeiro_id' está definido
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$barbearias = $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id'] ?? 0);
$servicosDAO = new ServicoDAO($conexao);


$message = '';
$nome = '';
$descricao = '';
$preco = '';
$barbeariasSelecionadas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $precoRaw = trim($_POST['preco'] ?? '');
    $barbeariasSelecionadas = $_POST['barbearias'] ?? [];

    // Normaliza preço (aceita vírgula ou ponto)
    $preco = str_replace(',', '.', $precoRaw);

    // Validações simples
    if ($nome === '' || $descricao === '' || $preco === '') {
        $message = 'Preencha nome, descrição e preço.';
    } elseif (!is_numeric($preco) || floatval($preco) < 0) {
        $message = 'Por favor, insira um preço válido.';
    } elseif (empty($barbeariasSelecionadas) || !is_array($barbeariasSelecionadas)) {
        $message = 'Selecione ao menos uma barbearia.';
    } else {
        try {
            // Mantém a chamada à DAO como você fez: cadastrarServico recebe os dados
            $servicoId = $servicosDAO->cadastrar([
                'nome' => $nome,
                'descricao' => $descricao,
                'preco' => number_format((float)$preco, 2, '.', '')
            ]);

            if (!$servicoId) {
                throw new Exception('Falha ao inserir serviço.');
            }

            // Associar o serviço a todas as barbearias selecionadas
            foreach ($barbeariasSelecionadas as $id_brs) {
                $id_brs = (int)$id_brs;
                if ($id_brs <= 0) continue;
                $servicosDAO->associarServicoBarbearia($servicoId, $id_brs);
            }

            header("Location: painel.php?aba=servicos");
            exit;
        } catch (\Exception $e) {
            $message = 'Erro ao cadastrar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Serviço - Sistema Barbearia</title>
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
            --accent-blue: #3B82F6;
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
            --accent-blue: #2563EB;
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
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(196, 30, 58, 0.2) 0%, rgba(196, 30, 58, 0.1) 100%);
            border-left: 4px solid var(--accent-red);
            animation: fadeIn 0.3s ease;
        }
        
        .light-theme .alert-error {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
        }

        .alert-info {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0.1) 100%);
            border-left: 4px solid var(--accent-blue);
        }
        
        .light-theme .alert-info {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(37, 99, 235, 0.05) 100%);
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
            background-color: var(--accent-gold);
            border-color: var(--accent-gold);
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

    <header class="header-gradient py-8">
        <div class="container mx-auto px-4 flex flex-col md:flex-row justify-center items-center gap-4">
            <h1 class="logo-text">SAMMP</h1>
            <span class="hidden md:block text-3xl text-gray-500">|</span>
            <h1 class="system-title">Sistema de Barbearia</h1>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="glass-effect p-10 rounded-2xl">

                <div class="text-center mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h2 class="text-3xl font-bold mt-3 text-[var(--text-primary)]">Cadastrar Novo Serviço</h2>
                    <p class="text-[var(--text-secondary)] mt-1">Detalhe o serviço e associe-o às suas barbearias.</p>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="alert-error mb-6 p-4 rounded-lg">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--accent-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium text-[var(--text-primary)]"><?= htmlspecialchars($message) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    
                    <!-- Nome do Serviço -->
                    <div>
                        <label for="nome" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                Nome do Serviço
                            </span>
                        </label>
                        <input id="nome" name="nome" type="text" value="<?= htmlspecialchars($nome ?? '') ?>" class="input-field w-full p-3 rounded-lg" placeholder="Ex: Corte Masculino Clássico" required />
                    </div>

                    <!-- Descrição -->
                    <div>
                        <label for="descricao" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-10H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2z" />
                                </svg>
                                Descrição
                            </span>
                        </label>
                        <textarea id="descricao" name="descricao" rows="4" class="input-field w-full p-3 rounded-lg resize-none" placeholder="Detalhes sobre o serviço, tempo de duração, etc." required><?= htmlspecialchars($descricao ?? '') ?></textarea>
                    </div>

                    <!-- Preço -->
                    <div>
                        <label for="preco" class="block text-sm font-semibold mb-2 text-[var(--text-primary)]">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--accent-gold)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Preço (R$)
                            </span>
                        </label>
                        <input id="preco" name="preco" type="text" value="<?= htmlspecialchars($preco ?? '') ?>" class="input-field w-full p-3 rounded-lg" placeholder="Ex: 49.90" required />
                    </div>

                    <!-- Seleção de Barbearias -->
                    <div class="checkbox-group">
                        <h3 class="text-lg font-semibold mb-4 text-[var(--accent-gold)] flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1" />
                            </svg>
                            Associar a Barbearias
                        </h3>
                        
                        <?php if (empty($barbearias)): ?>
                            <div class="alert-info p-3 rounded-lg">
                                <p class="text-sm text-[var(--text-primary)]">Você precisa cadastrar uma barbearia antes de adicionar serviços.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($barbearias as $b) : ?>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="barbearia_<?= $b['id_brs'] ?>" name="barbearias[]" value="<?= $b['id_brs'] ?>" <?= (isset($_GET['idbrs']) && $_GET['idbrs'] == $b['id_brs']) ? 'checked' : '' ?> />
                                    <label for="barbearia_<?= $b['id_brs'] ?>"><?= htmlspecialchars($b['nome_social']) ?></label>
                                </div>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button class="btn-primary flex-1 font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Cadastrar Serviço
                        </button>
                        <a class="btn-secondary font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2" href="painel.php?aba=servicos">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Voltar
                        </a>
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
