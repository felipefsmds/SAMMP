<?php

require '../vendor/autoload.php';
require '../config/config.php';

if (isset($_GET['sair']) && $_GET['sair'] === 'true') {
    session_destroy();
    $base_url = BASE_URL;
    header("Location: {$base_url}/painel/index.php");
    exit;
}

if (isset($_GET['aba']) && in_array($_GET['aba'], ['inicio', 'barbearias', 'agendamentos', 'servicos', 'produtos', 'relatorio'])) {
    $aba = $_GET['aba'];
} else {
    $aba = 'inicio';
}

use App\conexaoDB;
use App\DAO\barbeariaDAO;
use App\DAO\AgendamentoDAO;
use App\DAO\ProdutoDAO;


$conexao = (new conexaoDB())->getConnection();

// Protege o painel: exige que barbeiro esteja logado
if (!isset($_SESSION['barbeiro_id']) || empty($_SESSION['barbeiro_id'])) {
    header('Location: login.php');
    exit;
}

$barbeariaDAO = new barbeariaDAO($conexao);
$barbearias = $barbeariaDAO->buscarBarbeariaPorBarbeiro($_SESSION['barbeiro_id']);

$idsBarbearias = array_map(function ($b) {
    return (int)$b['id_brs'];
}, $barbearias);


// 1. Contagem de Agendamentos
$agendamentoDAO = new AgendamentoDAO($conexao);
$totalAgendamentos = $agendamentoDAO->contarAgendamentosPorBarbearias($idsBarbearias);

// 2. Contagem de Produtos
$produtoDAO = new ProdutoDAO($conexao);
$totalProdutos = $produtoDAO->contarProdutosPorBarbearias($idsBarbearias);



?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAMMP - Painel Administrativo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="tcc/favicons/fav painel.png" type="image/x-icon">
    <style>
        /* Variáveis para o Tema Escuro (Padrão) */
        :root {
            --bg-primary: #0A0E1A;
            --bg-secondary: #0F1419;
            --bg-sidebar: #13171F;
            --bg-card: #1A1F2E;
            --accent-gold: #D4AF37;
            --accent-gold-hover: #F0C755;
            --text-primary: #F5F5F5;
            --text-secondary: #A0A0A0;
            --text-muted: #6B7280;
            --border-color: #2A2F3E;
            --shadow-color: rgba(0, 0, 0, 0.5);
            --logout-bg: rgba(220, 38, 38, 0.15);
            --logout-color: #FCA5A5;
            --logout-border: rgba(220, 38, 38, 0.3);
            --logout-hover-bg: rgba(220, 38, 38, 0.25);
            --logout-hover-border: rgba(220, 38, 38, 0.5);
            --body-bg-end: #0D1117;
        }

        /* Variáveis para o Tema Claro */
        .light-theme {
            --bg-primary: #F0F2F5;
            /* Fundo principal claro */
            --bg-secondary: #FFFFFF;
            /* Fundo do conteúdo principal */
            --bg-sidebar: #FFFFFF;
            /* Fundo da sidebar */
            --bg-card: #F9FAFB;
            /* Fundo do card claro */
            --accent-gold: #D4AF37;
            /* Ouro permanece o mesmo */
            --accent-gold-hover: #B8941F;
            /* Ouro hover ligeiramente mais escuro */
            --text-primary: #1F2937;
            /* Texto principal escuro */
            --text-secondary: #6B7280;
            /* Texto secundário cinza */
            --text-muted: #9CA3AF;
            /* Texto mudo */
            --border-color: #E5E7EB;
            /* Borda clara */
            --shadow-color: rgba(0, 0, 0, 0.1);
            /* Sombra mais suave */
            --logout-bg: rgba(220, 38, 38, 0.05);
            --logout-color: #DC2626;
            --logout-border: rgba(220, 38, 38, 0.2);
            --logout-hover-bg: rgba(220, 38, 38, 0.1);
            --logout-hover-border: rgba(220, 38, 38, 0.3);
            --body-bg-end: #E5E7EB;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--body-bg-end) 100%);
            color: var(--text-primary);
            line-height: 1.6;
            transition: background-color 0.3s, color 0.3s;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        aside {
            width: 280px;
            background: linear-gradient(180deg, var(--bg-sidebar) 0%, var(--body-bg-end) 100%);
            padding: 32px 24px;
            box-shadow: 4px 0 20px var(--shadow-color);
            border-right: 1px solid var(--border-color);
            position: relative;
            transition: all 0.3s ease;
        }

        aside::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(180deg, var(--accent-gold) 0%, transparent 100%);
        }

        .sidebar-header {
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--border-color);
        }

        .sidebar-header h2 {
            color: var(--accent-gold);
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-gold-hover) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }

        .logo-icon svg {
            color: var(--bg-primary);
            /* Cor do ícone dentro do logo */
        }

        .sidebar-subtitle {
            color: var(--text-muted);
            font-size: 13px;
            margin-top: 8px;
            font-weight: 400;
        }

        /* Navigation Styles */
        nav {
            margin-bottom: 32px;
        }

        nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-secondary);
            padding: 14px 16px;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--accent-gold) 0%, transparent 100%);
            transition: width 0.3s ease;
            opacity: 0.1;
        }

        nav a:hover::before {
            width: 100%;
        }

        nav a:hover {
            background: rgba(212, 175, 55, 0.12);
            color: var(--accent-gold);
            transform: translateX(4px);
        }

        nav a.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.2) 0%, rgba(212, 175, 55, 0.05) 100%);
            color: var(--accent-gold);
            border-left: 3px solid var(--accent-gold);
            padding-left: 13px;
        }

        nav a svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Divider */
        .sidebar-divider {
            margin: 24px 0;
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border-color) 50%, transparent 100%);
        }

        /* Logout Button */
        .logout-section {
            margin-top: auto;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: var(--logout-bg);
            color: var(--logout-color);
            padding: 14px 20px;
            border: 1px solid var(--logout-border);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: var(--logout-hover-bg);
            border-color: var(--logout-hover-border);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
        }

        .btn-logout svg {
            width: 18px;
            height: 18px;
        }

        /* Main Content Styles */
        main {
            flex: 1;
            padding: 40px;
            background: var(--bg-secondary);
            overflow-y: auto;
            transition: background 0.3s;
        }

        .main-header {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .main-header-left {
            flex: 1;
        }

        .main-header h1 {
            font-size: 36px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .main-header p {
            color: var(--text-muted);
            font-size: 16px;
        }

        /* Theme Toggle Button */
        #theme-toggle {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--accent-gold);
        }

        #theme-toggle:hover {
            background: var(--bg-primary);
            border-color: var(--accent-gold);
        }

        #theme-toggle svg {
            width: 20px;
            height: 20px;
        }

        /* Card Styles */
        .card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-secondary) 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 12px var(--shadow-color);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 6px 20px var(--shadow-color);
            transform: translateY(-4px);
        }

        .card h3 {
            color: var(--accent-gold);
            font-size: 20px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .card p {
            color: var(--text-secondary);
            line-height: 1.8;
        }

        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-primary) 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            margin-bottom: 32px;
            text-align: center;
            box-shadow: 0 8px 24px var(--shadow-color);
        }

        .welcome-section h2 {
            color: var(--accent-gold);
            font-size: 32px;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .welcome-section p {
            color: var(--text-secondary);
            font-size: 18px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-top: 32px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-primary) 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px var(--shadow-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 6px 20px var(--shadow-color);
            transform: translateY(-4px);
            border-color: var(--accent-gold);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-gold-hover) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }

        .stat-icon svg {
            width: 30px;
            height: 30px;
            color: var(--bg-primary);
        }

        .stat-content h3 {
            font-size: 32px;
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-content p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .layout {
                flex-direction: column;
            }

            aside {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }

            main {
                padding: 24px;
            }

            .main-header h1 {
                font-size: 28px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="layout">
        <aside>
            <div class="sidebar-header">
                <h2>
                    <div class="logo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z" />
                        </svg>
                    </div>
                    SAMMP
                </h2>
                <p class="sidebar-subtitle">Sistema de Gerenciamento</p>
            </div>

            <nav>
                <a href="painel.php?aba=inicio" class="<?= $aba === 'inicio' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Início
                </a>

                <a href="painel.php?aba=barbearias" class="<?= $aba === 'barbearias' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Barbearias
                </a>

                <a href="painel.php?aba=agendamentos" class="<?= $aba === 'agendamentos' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Agendamentos
                </a>

                <a href="painel.php?aba=servicos" class="<?= $aba === 'servicos' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Serviços
                </a>

                <a href="painel.php?aba=produtos" class="<?= $aba === 'produtos' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Produtos
                </a>

                <a href="painel.php?aba=relatorio" class="<?= $aba === 'relatorio' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Relatório
                </a>
            </nav>

            <hr class="sidebar-divider">

            <div class="logout-section">
                <a class="btn-logout" href="painel.php?sair=true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sair
                </a>
            </div>
        </aside>

        <main>
            <div class="main-header">
                <div class="main-header-left">
                    <h1>
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px; color: var(--accent-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <?php
                            $icon_path = '';
                            $title = '';
                            $subtitle = '';
                            switch ($aba) {
                                case 'inicio':
                                    $icon_path = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
                                    $title = 'Início';
                                    $subtitle = 'Bem-vindo ao painel de controle do sistema';
                                    break;
                                case 'barbearias':
                                    $icon_path = 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4';
                                    $title = 'Barbearias';
                                    $subtitle = 'Gerencie suas unidades de barbearia';
                                    break;
                                case 'agendamentos':
                                    $icon_path = 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z';
                                    $title = 'Agendamentos';
                                    $subtitle = 'Visualize e gerencie seus agendamentos';
                                    break;
                                case 'servicos':
                                    $icon_path = 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                                    $title = 'Serviços';
                                    $subtitle = 'Cadastre e edite os serviços oferecidos';
                                    break;
                                case 'produtos':
                                    $icon_path = 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4';
                                    $title = 'Produtos';
                                    $subtitle = 'Gerencie os produtos para venda';
                                    break;
                                case 'relatorio':
                                    $icon_path = 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
                                    $title = 'Relatório';
                                    $subtitle = 'Visão geral de serviços e produtos';
                                    break;
                                default:
                                    $icon_path = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
                                    $title = 'Início';
                                    $subtitle = 'Bem-vindo ao painel de controle do sistema';
                                    break;
                            }
                            ?>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $icon_path ?>" />
                        </svg>
                        <?= $title ?>
                    </h1>
                    <p><?= $subtitle ?></p>
                </div>
                <div id="theme-toggle">
                    <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </div>
            </div>

            <?php if ($aba == "inicio"): ?>
                <div class="welcome-section">
                    <h2>Bem-vindo de volta!</h2>
                    <p>Gerencie suas barbearias, agendamentos, serviços e produtos de forma simples e eficiente.</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?= count($barbearias) ?></h3>
                            <p>Barbearias</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?= $totalAgendamentos ?></h3>
                            <p>Agendamentos</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?= $totalProdutos ?></h3>
                            <p>Produtos</p>
                        </div>
                    </div>
                </div>

            <?php elseif ($aba == "barbearias"): ?>
                <?php include 'templates/barbearias.php'; ?>
            <?php elseif ($aba == "agendamentos"): ?>
                <?php include 'templates/agendamentos.php'; ?>
            <?php elseif ($aba == "servicos"): ?>
                <?php include 'templates/servicos.php'; ?>
            <?php elseif ($aba == "produtos"): ?>
                <?php include 'templates/produtos.php'; ?>
            <?php elseif ($aba == "relatorio"): ?>
                <?php include 'templates/relatorio.php'; ?>
            <?php endif; ?>

        </main>
    </div>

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